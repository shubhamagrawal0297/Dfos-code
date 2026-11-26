<?php

Class FormViaFormDashboardModel extends CI_Model
{
    protected $table_form_via_form_field_types = 'form_via_form_field_types';
    
    protected $table_form_via_form_main_forms = 'form_via_form_main_forms';
    protected $table_form_via_form_main_fields = 'form_via_form_main_fields';
    protected $table_form_via_form_main_field_options = 'form_via_form_main_field_options';

    protected $table_form_via_form_main_audits = 'form_via_form_main_audits';
    protected $table_form_via_form_sub_audits = 'form_via_form_sub_audits';
    protected $table_form_via_form_sub_forms = 'form_via_form_sub_forms';
    protected $table_form_via_form_main_audit_answers = 'form_via_form_main_audit_answers';

    public function formViaFormApproverCount($post = array())
    {
        $sql = "SELECT count(aan.fvf_main_ans_id) as approvers_count FROM form_via_form_main_audit_answers as aan join form_via_form_main_audits fa on fa.fvf_main_audit_id=aan.fvf_main_audit_id where fa.approve_status = 1 and fa.deleted_at = '0000-00-00 00:00:00' and fa.module_id = ".$this->dashboardSqlIds($post['module_id']);
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(fa.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            return $result->row();
        }else{
            return false;
        }
    }
    public function mainFormFieldKpi($post = array(),$kpi_type = "mainform"){
        $this->db->select("*");
        $this->db->from("tbl_form_via_form_main_fields_kpi");
        $this->db->where("module_id",$post['module_id']);
        $this->db->where("kpi_status","1");
        $this->db->where("kpi_type",$kpi_type);
        $this->db->order_by("kpi_order","asc");
        $res = $this->db->get();
        // echo $this->db->last_query();exit();
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }

    }
    public function mainFormFieldGraph($post = array(),$graph_type = "mainform"){
        $this->db->select("*");
        $this->db->from("tbl_form_via_form_main_fields_graph");
        $this->db->where("module_id",$post['module_id']);
        $this->db->where("graph_status","1");
        // $this->db->where("kpi_type",$graph_type);
        $this->db->order_by("graph_order","asc");
        $res = $this->db->get();
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }

    }
    public function getMainFormFieldValue($post = array(),$fvf_main_field_id = 0){
        $sql = "SELECT sum(answer) as total_sum FROM form_via_form_main_audit_answers where fvf_main_field_id = ".$this->dashboardSqlIds($fvf_main_field_id);

        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(created_at) = ".$this->dashboardSqlText($month)." AND YEAR(created_at) = ".$this->dashboardSqlText($year).") ";
        }
        // echo $sql;exit();
        $res = $this->db->query($sql);
        if($res->num_rows() > 0){
            return $res->row()->total_sum;
        }else{
            return false;
        }
    }
    public function getMainFormQuestionList($post = array(), $fvf_main_field_id = 0){
        $sql = "SELECT fd.fvf_main_field_name,ans.answer,ans.created_at FROM form_via_form_main_audit_answers  as ans join form_via_form_main_fields as fd on fd.fvf_main_field_id =  ans.fvf_main_field_id where ans.fvf_main_field_id = ".$this->dashboardSqlIds($fvf_main_field_id);

        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(ans.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(ans.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(ans.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(ans.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(ans.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $res = $this->db->query($sql);
        // echo $this->db->last_query();exit();
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    public function getsubFormFieldValue($post = array(),$fvf_sub_field_id = 0){
        $sql = "SELECT sum(answer) as total_sum FROM form_via_form_sub_audit_answers where fvf_sub_field_id = ".$this->dashboardSqlIds($fvf_sub_field_id);

        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(created_at) = ".$this->dashboardSqlText($month)." AND YEAR(created_at) = ".$this->dashboardSqlText($year).") ";
        }
        // echo $sql;exit();
        $res = $this->db->query($sql);
        if($res->num_rows() > 0){
            return $res->row()->total_sum;
        }else{
            return false;
        }
    }
    public function formViaFormTaskStatusCount($post = array(),$task_status = "0")
    {    
        $sql = "SELECT count(aan.fvf_main_ans_id) as task_status_count FROM form_via_form_main_audit_answers as aan join form_via_form_main_audits fa on fa.fvf_main_audit_id=aan.fvf_main_audit_id where aan.task_status =".$this->dashboardSqlText($task_status)." and fa.deleted_at = '0000-00-00 00:00:00' and fa.module_id = ".$this->dashboardSqlIds($post['module_id']);
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(fa.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($year).") ";
        }

        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            return $result->row();
        }else{
            return false;
        }
    }
    public function formViaFormNCMarkedCount($post = array(),$nc_marked_status = "0")
    {
        $sql = "SELECT count(aan.fvf_main_ans_id) as nc_marked FROM form_via_form_main_audit_answers as aan join form_via_form_main_audits fa on fa.fvf_main_audit_id=aan.fvf_main_audit_id where aan.is_nc_marked = ".$this->dashboardSqlText($nc_marked_status)." and fa.deleted_at = '0000-00-00 00:00:00' and  fa.module_id = ".$this->dashboardSqlIds($post['module_id']);

        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(fa.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($year).") ";
        }

        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            return $result->row();
        }else{
            return false;
        }
    } 
    public function formViaFormRNCCount($post = array())
    {
        $sql = "SELECT count(ans.fvf_main_ans_id) as total_rnc FROM form_via_form_main_audit_answers as ans join form_via_form_main_audits fa on fa.fvf_main_audit_id = ans.fvf_main_audit_id  where ans.is_rnc = '1' and fa.deleted_at = '0000-00-00 00:00:00' and fa.module_id = ".$this->dashboardSqlIds($post['module_id']);
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(fa.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            return $result->row();
        }else{
            return false;
        }
    }
    public function subFormNotSubmited($post = array())
    {
        $sql = "SELECT count(fvf_sub_form_id) as notsubmited FROM form_via_form_sub_forms where module_id = ".$this->dashboardSqlIds($post['module_id'])." and fvf_sub_form_id not in(SELECT fvf_sub_form_id FROM form_via_form_sub_audits) ";

        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }
        else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }
        else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(created_at) = ".$this->dashboardSqlText($month)." AND YEAR(created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            return $result->row();
        }else{
            return false;
        }
    }
    public function formViaFormCriticalNCCount($post = array())
    {
        $sql = "SELECT count(ff.fvf_main_field_id) as critical_nc FROM form_via_form_main_fields as ff join form_via_form_main_audits fa on fa.fvf_main_form_id = ff.fvf_main_form_id where ff.is_critical_point_mapping = '1' and fa.deleted_at = '0000-00-00 00:00:00' and fa.module_id = ".$this->dashboardSqlIds($post['module_id']);
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(fa.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            return $result->row();
        }else{
            return false;
        }
    }
    public function checksheetWiseNCTrend($post = array()){
        $sql = "select mf.fvf_main_form_id,mf.fvf_main_form_name from form_via_form_main_forms as mf join form_via_form_main_audits as ma on ma.fvf_main_form_id = mf.fvf_main_form_id where mf.deleted_at = '0000-00-00 00:00:00'";
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(ma.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(ma.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(ma.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(ma.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(ma.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $sql .= " group by mf.fvf_main_form_id";
        // echo $sql;exit;
        $res = $this->db->query($sql);
        if($res->num_rows() > 0){
            return $res->result_array();
        }else{
            return false;
        }
    }
    public function graphNCCount($post = array(),$fvf_main_form_id = 0){
        $sql = "SELECT count(ans.fvf_main_ans_id) as open_nc FROM form_via_form_main_audit_answers as ans join form_via_form_main_audits fa on fa.fvf_main_audit_id = ans.fvf_main_audit_id  where ans.is_nc_marked = '1' and fa.deleted_at = '0000-00-00 00:00:00' and  fa.module_id = ".$this->dashboardSqlIds($post['module_id']);
        // and ans.task_status = '1'

        if(!empty($fvf_main_form_id) && $fvf_main_form_id > 0){
            $sql .= " AND fa.fvf_main_form_id = ".$this->dashboardSqlIds($fvf_main_form_id);
        }
        
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(fa.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        // echo $sql;exit
        $result = $this->db->query($sql);
        // echo $this->db->last_query();exit();
        if($result->num_rows() > 0){
            return $result->row();
        }else{
            return false;
        }
    }
    public function formViaFormOpenNCCount($post = array())
    {
        $sql = "SELECT count(ans.fvf_main_ans_id) as open_nc FROM form_via_form_main_audit_answers as ans join form_via_form_main_audits fa on fa.fvf_main_audit_id = ans.fvf_main_audit_id  where ans.is_nc_marked = '1' and ans.task_status = '1' and fa.deleted_at = '0000-00-00 00:00:00' and  fa.module_id = ".$this->dashboardSqlIds($post['module_id']);
        // and ans.task_status = '1'
        
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(fa.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        // echo $sql;exit
        $result = $this->db->query($sql);
        // echo $this->db->last_query();exit();
        if($result->num_rows() > 0){
            return $result->row();
        }else{
            return false;
        }
    }
    public function formViaFormClosedNCCount($post = array(),$fvf_main_form_id = 0)
    {
        $sql = "SELECT count(ans.fvf_main_ans_id) as closed_nc FROM form_via_form_main_audit_answers as ans join form_via_form_main_audits fa on fa.fvf_main_audit_id = ans.fvf_main_audit_id  where ans.is_nc_marked = '1' and ans.task_status = '2' and fa.deleted_at = '0000-00-00 00:00:00' and fa.module_id = ".$this->dashboardSqlIds($post['module_id']);
        if(!empty($fvf_main_form_id) && $fvf_main_form_id > 0){
            $sql .= " AND fa.fvf_main_form_id = ".$this->dashboardSqlIds($fvf_main_form_id);
        }

        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(fa.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $result = $this->db->query($sql);
        // echo $this->db->last_query();exit();
        if($result->num_rows() > 0){
            return $result->row();
        }else{
            return false;
        }
    }
    public function formViaFormPendingNCCount($post = array(),$fvf_main_form_id = 0)
    {
        $sql = "SELECT count(ans.fvf_main_ans_id) as pending_nc FROM form_via_form_main_audit_answers as ans join form_via_form_main_audits fa on fa.fvf_main_audit_id = ans.fvf_main_audit_id  where ans.is_nc_marked = '1' and ans.task_status = '1' and fa.deleted_at = '0000-00-00 00:00:00' and fa.module_id = ".$this->dashboardSqlIds($post['module_id']);
        if(!empty($fvf_main_form_id) && $fvf_main_form_id > 0){
            $sql .= " AND fa.fvf_main_form_id = ".$this->dashboardSqlIds($fvf_main_form_id);
        }
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(fa.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $result = $this->db->query($sql);
        // echo $this->db->last_query();exit();
        if($result->num_rows() > 0){
            return $result->row();
        }else{
            return false;
        }
    }
    public function formViaFormNCOpencount($post = array())
    {

        $todate = date("Y-m-d");
        $fromdate = date("Y-m-d", strtotime("-15 day"));
        $sql = "SELECT count(ans.fvf_main_ans_id) as nc_opend FROM form_via_form_main_audit_answers as ans join form_via_form_main_audits fa on fa.fvf_main_audit_id = ans.fvf_main_audit_id  where ans.is_nc_marked = '1' and ans.task_status = '1' and fa.deleted_at = '0000-00-00 00:00:00' and fa.module_id = ".$this->dashboardSqlIds($post['module_id'])." and (DATE(ans.created_at) BETWEEN ".$this->dashboardSqlText($fromdate)." AND ".$this->dashboardSqlText($todate).")";
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(fa.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            return $result->row();
        }else{
            return false;
        }
    }
    public function approvedStatusCount($post = array(),$approve_status = '0'){
        $sql = "SELECT count(fvf_main_audit_id) as approve_count FROM form_via_form_main_audits where approve_status = ".$this->dashboardSqlText($approve_status)." and deleted_at = '0000-00-00 00:00:00' and module_id = ".$this->dashboardSqlIds($post['module_id']);

        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(created_at) = ".$this->dashboardSqlText($month)." AND YEAR(created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            return $result->row();
        }else{
            return false;
        }
    }
    public function scheduleCount($post = array()){
        $sql = "SELECT count(fs.fvf_schedule_id) as total_schedule FROM form_via_form_schedules as fs where fs.module_id = ".$this->dashboardSqlIds($post['module_id'])." and fs.deleted_at = '0000-00-00 00:00:00';";
        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            return $result->row()->total_schedule;
        }else{
            return false;
        }

    }

    public function activeUserCount($post = array()){
        $sql = "SELECT count(distinct(user_id)) as total_user FROM form_via_form_main_audits where deleted_at = '0000-00-00 00:00:00' and module_id = ".$this->dashboardSqlIds($post['module_id']);

        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(created_at) = ".$this->dashboardSqlText($month)." AND YEAR(created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            return $result->row();
        }else{
            return false;
        }
    }
    public function approverCount($post = array()){
        $sql = "SELECT count(distinct(approver_id)) as total_approver FROM form_via_form_main_audits where deleted_at = '0000-00-00 00:00:00' and module_id = ".$this->dashboardSqlIds($post['module_id']);
      
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(created_at) = ".$this->dashboardSqlText($month)." AND YEAR(created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            return $result->row();
        }else{
            return false;
        }
    }

    public function getUserAuditList($post = array())
    {
        // $sql = "SELECT concat(u.firstname,' ',u.lastname) as username,(select count(fvf_main_audit_id) from form_via_form_main_audits where user_id = au.user_id and deleted_at = '0000-00-00 00:00:00') as total_audit,au.fvf_main_audit_id,au.module_id,au.user_id FROM form_via_form_main_audits as au join users u on u.user_id = au.user_id where au.module_id = ".$this->dashboardSqlIds($post['module_id'])." and au.deleted_at = '0000-00-00 00:00:00' group by au.user_id ";
        $sql = "SELECT concat(u.firstname,' ',u.lastname) as username,(select count(ad.fvf_main_audit_id) from form_via_form_main_audits as ad where ad.module_id = ".$this->dashboardSqlIds($post['module_id'])." and ad.deleted_at = '0000-00-00 00:00:00' and ad.user_id =  ma.user_id ";

        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(ad.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(ad.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(ad.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(ad.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(ad.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $sql .= " ) as total_audit,ma.fvf_main_audit_id,ma.module_id,ma.user_id FROM form_via_form_main_audits as ma join users u on u.user_id = ma.user_id  where ma.module_id = ".$this->dashboardSqlIds($post['module_id'])." and ma.deleted_at = '0000-00-00 00:00:00' ";
       
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(ma.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(ma.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(ma.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(ma.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(ma.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $sql .= "group by ma.user_id;";

        // echo $sql;exit;

        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            return $result->result();
        }else{
            return false;
        }
    }
    public function getDashboardGraphLabel($module_id = 0, $div_id = 0){
        $this->db->select("*");
        $this->db->from('dashboard_div_reports');
        $this->db->where('div_id',$div_id);
        $this->db->where('module_id',$module_id);
        $res = $this->db->get();
        if($res->num_rows() > 0){
            return $res->row();
        }else{
            return false;
        }
    }
    public function userbreakdownAudit($post = array())
    {
        // $sql = "SELECT concat(u.firstname,' ',u.lastname) as username,(select count(distinct(audit.fvf_main_audit_id)) from form_via_form_main_audits as audit join form_via_form_main_audit_answers as man on man.fvf_main_audit_id = audit.fvf_main_audit_id where audit.user_id = au.user_id and man.task_status = '2') as total_audit,au.fvf_main_audit_id,au.module_id,au.user_id FROM form_via_form_main_audits as au join form_via_form_main_audit_answers as ans on ans.fvf_main_audit_id = au.fvf_main_audit_id join users u on u.user_id = ans.task_responsibility_id where au.module_id = ".$this->dashboardSqlIds($post['module_id'])." and ans.task_status = '2' and au.deleted_at = '0000-00-00 00:00:00' group by ans.task_responsibility_id;";
        $sql = "SELECT t4.task_responsibility_id,t4.created_at, users.user_id,concat(users.firstname,' ',users.lastname) as username,count(t4.task_responsibility_id) as total_audit FROM form_via_form_main_audit_answers t4 join form_via_form_main_audits as fa on fa.fvf_main_audit_id=t4.fvf_main_audit_id JOIN users ON users.user_id=t4.task_responsibility_id WHERE fa.module_id= ".$this->dashboardSqlIds($post['module_id'])." AND t4.task_status=2 and fa.deleted_at = '0000-00-00 00:00:00' ";

        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(fa.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($year).") ";
        }

        $sql .= "GROUP BY t4.task_responsibility_id;";
        $result = $this->db->query($sql);
        // echo $this->db->last_query();exit();
        if($result->num_rows() > 0){
            return $result->result();
        }else{
            return false;
        }
    }
    public function monthYearWiseAuditList($post = array())
    {
        $sql = "SELECT count(au.fvf_main_audit_id) as total_audit FROM form_via_form_main_audits as au where au.module_id = ".$this->dashboardSqlIds($post['module_id'])." and au.deleted_at = '0000-00-00 00:00:00' and (YEAR(au.created_at) = ".$this->dashboardSqlText($post['year_name'])." and MONTH(au.created_at) = ".$this->dashboardSqlText($post['month_name'])." );";
        // echo $sql;exit();
        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            return $result->row()->total_audit;
        }else{
            return false;
        }
    }
    public function dateWiseAuditList($post = array()){
        $sql = "SELECT DATE(au.created_at) as date_list,(select count(ma.fvf_main_audit_id) from form_via_form_main_audits as ma where ma.module_id = ".$this->dashboardSqlIds($post['module_id'])." and ma.deleted_at = '0000-00-00 00:00:00'";
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(ma.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else{
            $sql .= " AND (YEAR(ma.created_at) = ".$this->dashboardSqlText($post['year_name'])." and MONTH(ma.created_at) = ".$this->dashboardSqlText($post['month_name'])." ) ";
        }

        $sql .= "  and DATE(ma.created_at) = DATE(au.created_at)) as total_audit FROM form_via_form_main_audits as au where au.module_id = ".$this->dashboardSqlIds($post['module_id'])." and au.deleted_at = '0000-00-00 00:00:00'  ";
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(au.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else{
            $sql .= " and (YEAR(au.created_at) = ".$this->dashboardSqlText($post['year_name'])." and MONTH(au.created_at) = ".$this->dashboardSqlText($post['month_name']).") ";
        }
        $sql .= "group by DATE(au.created_at);";
        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            return $result->result();
        }else{
            return false;
        }

    }
    public function mainFormSKU($post = array()){
        $dataArray = array();
        $total_uni_sku = 0;
        $total_sku = 0;
        $sql = "select  sum(is_value) as total_sku_main_form from (SELECT oqa.fvf_main_op_quest_answer,oqa.is_value FROM form_via_form_main_opt_quest_audits as oqa join form_via_form_main_fields_opt_questions as foq on foq.opt_question_id = oqa.opt_question_id join form_via_form_main_fields as mf on mf.fvf_main_field_id = foq.question_id join form_via_form_main_forms as fvf on fvf.fvf_main_form_id = mf.fvf_main_form_id where oqa.deleted_at = '0000-00-00 00:00:00' and oqa.answer_type = 'Material' and oqa.is_value is not null and fvf.module_id = ".$this->dashboardSqlIds($post['module_id']); 
        
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(oqa.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(oqa.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(oqa.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(oqa.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(oqa.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $sql .= " union SELECT ans.answer as fvf_main_op_quest_answer,ans.is_value FROM form_via_form_main_audit_answers as ans join form_via_form_main_audits as ad on ad.fvf_main_audit_id = ans.fvf_main_audit_id WHERE ans.fvf_main_field_type = 'Material' AND ans.is_value != 0 AND ans.is_value IS NOT NULL AND ans.is_value != '' AND ans.answer != 'NA' AND ans.answer != 'Repaired' AND ad.deleted_at = '0000-00-00 00:00:00' AND ad.module_id = ".$this->dashboardSqlIds($post['module_id']); 
       
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(ad.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(ad.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(ad.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(ad.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(ad.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $sql .= " ) as test";

        // $sql = "SELECT sum(oqa.is_value) as total_sku_main_form FROM form_via_form_main_opt_quest_audits as oqa join form_via_form_main_fields_opt_questions as foq on foq.opt_question_id = oqa.opt_question_id join form_via_form_main_fields as mf on mf.fvf_main_field_id = foq.question_id join form_via_form_main_forms as fvf on fvf.fvf_main_form_id = mf.fvf_main_form_id  where oqa.deleted_at = '0000-00-00 00:00:00' and oqa.answer_type = 'Material' and oqa.is_value is not null and fvf.module_id = ".$this->dashboardSqlIds($post['module_id']);
        // if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
        //     $sql .= " AND (DATE(oqa.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        // }
        // echo $sql;exit;
        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            $dataArray['total_sku_main_form'] = $result->row()->total_sku_main_form;
        }

        // $sql_uni = "SELECT sum(ans.is_value) as total_sku_main_form FROM form_via_form_main_audit_answers as ans join form_via_form_main_audits as ad on ad.fvf_main_audit_id = ans.fvf_main_audit_id WHERE ans.fvf_main_field_type = 'Material' AND ans.is_value != 0 AND ans.is_value IS NOT NULL AND ans.is_value != '' AND ans.answer != 'NA'  AND ans.answer != 'Repaired' AND ad.deleted_at = '0000-00-00 00:00:00' AND ad.module_id = ".$this->dashboardSqlIds($post['module_id']);
        // if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
        //     $sql_uni .= " AND (DATE(ad.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        // }
        // $result_uni = $this->db->query($sql_uni);
        // if($result_uni->num_rows() > 0){
        //     $total_uni_sku = $result_uni->row()->total_sku_main_form;
        // }
        // $dataArray['total_sku_main_form'] = $total_sku + $total_uni_sku;
        $sql2 = "select  fvf_main_op_quest_answer,sum(is_value) as total_val from (SELECT oqa.fvf_main_op_quest_answer,oqa.is_value FROM form_via_form_main_opt_quest_audits as oqa join form_via_form_main_fields_opt_questions as foq on foq.opt_question_id = oqa.opt_question_id join form_via_form_main_fields as mf on mf.fvf_main_field_id = foq.question_id join form_via_form_main_forms as fvf on fvf.fvf_main_form_id = mf.fvf_main_form_id where oqa.deleted_at = '0000-00-00 00:00:00' and oqa.answer_type = 'Material' and oqa.is_value is not null and fvf.module_id = ".$this->dashboardSqlIds($post['module_id']);

        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql2 .= " AND (DATE(oqa.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql2 .= " AND (MONTH(oqa.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(oqa.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql2 .= " AND (MONTH(oqa.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(oqa.created_at) = ".$this->dashboardSqlText($year).") ";
        }

        $sql2 .= " group by oqa.fvf_main_op_quest_answer union SELECT ans.answer as fvf_main_op_quest_answer,ans.is_value FROM form_via_form_main_audit_answers as ans join form_via_form_main_audits as ad on ad.fvf_main_audit_id = ans.fvf_main_audit_id WHERE ans.fvf_main_field_type = 'Material' AND ans.is_value != 0 AND ans.is_value IS NOT NULL AND ans.is_value != '' AND ans.answer != 'NA' AND ans.answer != 'Repaired' AND ad.deleted_at = '0000-00-00 00:00:00' AND ad.module_id = ".$this->dashboardSqlIds($post['module_id']); 
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql2 .= " AND (DATE(ad.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql2 .= " AND (MONTH(ad.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(ad.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql2 .= " AND (MONTH(ad.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(ad.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $sql2 .= " group by ans.answer) as test group by fvf_main_op_quest_answer";

        // $sql2 = "SELECT oqa.fvf_main_op_quest_answer,sum(oqa.is_value) as total_val FROM form_via_form_main_opt_quest_audits as oqa join form_via_form_main_fields_opt_questions as foq on foq.opt_question_id = oqa.opt_question_id join form_via_form_main_fields as mf on mf.fvf_main_field_id = foq.question_id join form_via_form_main_forms as fvf on fvf.fvf_main_form_id = mf.fvf_main_form_id  where oqa.deleted_at = '0000-00-00 00:00:00' and oqa.answer_type = 'Material' and oqa.is_value is not null and fvf.module_id = ".$this->dashboardSqlIds($post['module_id']);

        // if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
        //     $sql2 .= " AND (DATE(oqa.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        // }
        // $sql2 .= " group by oqa.fvf_main_op_quest_answer union SELECT ans.answer as fvf_main_op_quest_answer,sum(ans.is_value) as total_val FROM form_via_form_main_audit_answers as ans join form_via_form_main_audits as ad on ad.fvf_main_audit_id = ans.fvf_main_audit_id WHERE ans.fvf_main_field_type = 'Material' AND ans.is_value != 0 AND ans.is_value IS NOT NULL AND ans.is_value != '' AND ans.answer != 'NA'  AND ans.answer != 'Repaired' AND ad.deleted_at = '0000-00-00 00:00:00' AND ad.module_id = ".$this->dashboardSqlIds($post['module_id']); 
        // if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
        //     $sql2 .= " AND (DATE(ad.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        // }

        // $sql2 .= " group by ans.answer"; 
        // echo $sql2;exit();
        $result2 = $this->db->query($sql2);
         if($result2->num_rows() > 0){
            $dataArray['sku_list'] = $result2->result();
        }
        return $dataArray;
    }
    public function getChecksheetCount($post = array()){
        $sql = "SELECT count(fvf.fvf_main_form_id) as total_checksheet FROM form_via_form_main_forms as fvf where fvf.module_id = ".$this->dashboardSqlIds($post['module_id'])." and fvf.deleted_at = '0000-00-00 00:00:00';";
        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            return $result->row()->total_checksheet;
        }else{
            return false;
        }
    }
    public function subFormSKUCount($post = array())
    {
        $skuDataArray = array();
        $fsku = 0;
        $sku = 0;

        $sql = "select sum(is_value) as total_sku_sub_form from ( SELECT sopt.fvf_sub_op_quest_answer,sum(sopt.is_value) as is_value FROM form_via_form_sub_opt_quest_audits as sopt join form_via_form_sub_fields_opt_questions as optq on optq.opt_question_id = sopt.opt_question_id join form_via_form_sub_fields as subf on subf.fvf_sub_field_id = optq.question_id join form_via_form_sub_forms as sfvf on sfvf.fvf_sub_form_id = subf.fvf_sub_form_id where sopt.answer_type = 'Material' and sfvf.module_id = ".$this->dashboardSqlIds($post['module_id'])." and sopt.is_value is not null and sopt.deleted_at = '0000-00-00 00:00:00'"; 
       
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(sopt.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(sopt.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(sopt.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(sopt.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(sopt.created_at) = ".$this->dashboardSqlText($year).") ";
        }

        $sql .=  " union SELECT ans.answer as fvf_sub_op_quest_answer,sum(ans.is_value) as is_value FROM form_via_form_sub_audit_answers as ans join form_via_form_sub_audits as ad on ad.fvf_sub_audit_id = ans.fvf_sub_audit_id WHERE ans.fvf_sub_field_type = 'Material' AND ans.is_value != 0 AND ans.is_value IS NOT NULL AND ans.is_value != '' AND ans.answer != 'NA' AND ans.answer != 'Repaired' AND ad.deleted_at = '0000-00-00 00:00:00' AND ad.module_id = ".$this->dashboardSqlIds($post['module_id']);
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(ad.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(ad.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(ad.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(ad.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(ad.created_at) = ".$this->dashboardSqlText($year).") ";
        }

        $sql .= " ) as all_data";
        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            $skuDataArray['total_sku_sub_form'] = $result->row()->total_sku_sub_form;
        }
        // $sql = "SELECT sum(sopt.is_value) as total_sku_sub_form FROM form_via_form_sub_opt_quest_audits as sopt join form_via_form_sub_fields_opt_questions as optq on optq.opt_question_id = sopt.opt_question_id join form_via_form_sub_fields as subf on subf.fvf_sub_field_id = optq.question_id join form_via_form_sub_forms as sfvf on sfvf.fvf_sub_form_id = subf.fvf_sub_form_id  where sopt.answer_type = 'Material' and sopt.deleted_at = '0000-00-00 00:00:00' and sfvf.module_id = ".$this->dashboardSqlIds($post['module_id'])." and sopt.is_value is not null ";

        
        // $result = $this->db->query($sql);
        // if($result->num_rows() > 0){
        //     $sku = $result->row()->total_sku_sub_form;
        // }

        // $sql_uniuan = "SELECT sum(ans.is_value) as total_sku_sub_form FROM form_via_form_sub_audit_answers as ans join form_via_form_sub_audits as ad on ad.fvf_sub_audit_id = ans.fvf_sub_audit_id WHERE ans.fvf_sub_field_type = 'Material' AND ans.is_value != 0 AND ans.is_value IS NOT NULL AND ans.is_value != '' AND ans.answer != 'NA'  AND ans.answer != 'Repaired' AND ad.deleted_at = '0000-00-00 00:00:00' AND ad.module_id = ".$this->dashboardSqlIds($post['module_id']);

        // if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
        //     $sql .= " AND (DATE(ad.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        // }
        // $result_uniun = $this->db->query($sql_uniuan);

        // if($result_uniun->num_rows() > 0){
        //     $fsku = $result_uniun->row()->total_sku_sub_form;
        // }
        // $skuDataArray['total_sku_sub_form'] = $fsku + $sku;

        $sql2 = "select fvf_sub_op_quest_answer, sum(is_value) as total_sku from ( SELECT sopt.fvf_sub_op_quest_answer,sum(sopt.is_value) as is_value FROM form_via_form_sub_opt_quest_audits as sopt join form_via_form_sub_fields_opt_questions as optq on optq.opt_question_id = sopt.opt_question_id join form_via_form_sub_fields as subf on subf.fvf_sub_field_id = optq.question_id join form_via_form_sub_forms as sfvf on sfvf.fvf_sub_form_id = subf.fvf_sub_form_id where sopt.answer_type = 'Material' and sfvf.module_id = ".$this->dashboardSqlIds($post['module_id'])." and sopt.is_value is not null and sopt.deleted_at = '0000-00-00 00:00:00'"; 
        
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql2 .= " AND (DATE(sopt.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql2 .= " AND (MONTH(sopt.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(sopt.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql2 .= " AND (MONTH(sopt.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(sopt.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $sql2 .= " group by sopt.fvf_sub_op_quest_answer union SELECT ans.answer as fvf_sub_op_quest_answer,sum(ans.is_value) as is_value FROM form_via_form_sub_audit_answers as ans join form_via_form_sub_audits as ad on ad.fvf_sub_audit_id = ans.fvf_sub_audit_id WHERE ans.fvf_sub_field_type = 'Material' AND ans.is_value != 0 AND ans.is_value IS NOT NULL AND ans.is_value != '' AND ans.answer != 'NA' AND ans.answer != 'Repaired' AND ad.deleted_at = '0000-00-00 00:00:00' AND ad.module_id = ".$this->dashboardSqlIds($post['module_id']);
      
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql2 .= " AND (DATE(ad.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql2 .= " AND (MONTH(ad.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(ad.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql2 .= " AND (MONTH(ad.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(ad.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $sql2 .= " group by ans.answer ) as all_data where fvf_sub_op_quest_answer != '' and is_value != '' group by fvf_sub_op_quest_answer";
        // $sql2 = "SELECT sopt.fvf_sub_op_quest_answer,sum(sopt.is_value) as total_sku FROM form_via_form_sub_opt_quest_audits as sopt join form_via_form_sub_fields_opt_questions as optq on optq.opt_question_id = sopt.opt_question_id join form_via_form_sub_fields as subf on subf.fvf_sub_field_id = optq.question_id join form_via_form_sub_forms as sfvf on sfvf.fvf_sub_form_id = subf.fvf_sub_form_id  where sopt.answer_type = 'Material' and sfvf.module_id = ".$this->dashboardSqlIds($post['module_id'])." and sopt.is_value is not null and sopt.deleted_at = '0000-00-00 00:00:00'";
        // if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
        //     $sql2 .= " AND (DATE(sopt.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        // }
        // $sql2 .= "group by sopt.fvf_sub_op_quest_answer union SELECT ans.answer as fvf_sub_op_quest_answer,sum(ans.is_value) as total_sku FROM form_via_form_sub_audit_answers as ans join form_via_form_sub_audits as ad on ad.fvf_sub_audit_id = ans.fvf_sub_audit_id WHERE ans.fvf_sub_field_type = 'Material' AND ans.is_value != 0 AND ans.is_value IS NOT NULL AND ans.is_value != '' AND ans.answer != 'NA' AND ans.answer != 'Repaired' AND ad.deleted_at = '0000-00-00 00:00:00' AND ad.module_id = ".$this->dashboardSqlIds($post['module_id']); 
        // if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
        //     $sql2 .= " AND (DATE(ad.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        // }
        // $sql2 .= " group by ans.answer;"; 
        // echo $sql2;exit;
        $result2 = $this->db->query($sql2);
        if($result2->num_rows() > 0){
            $skuDataArray['skuList'] = $result2->result();
        }
        return $skuDataArray;
    }
    
    public function machineWiseAuditList($post = array())
    {
        $sql = "SELECT ls.location_id,ls.location_name,(select count(fvf_main_audit_id) as total_audit from form_via_form_main_audits where resource_id in(ls.location_id) and deleted_at = '0000-00-00 00:00:00' and module_id = ".$this->dashboardSqlIds($post['module_id']); 

        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(created_at) = ".$this->dashboardSqlText($month)." AND YEAR(created_at) = ".$this->dashboardSqlText($year).") ";
        }


        $sql .= ") as total_audit FROM form_via_form_main_audits as au join locations ls on ls.location_id = au.resource_id where au.module_id = ".$this->dashboardSqlIds($post['module_id'])." and au.deleted_at = '0000-00-00 00:00:00' ";

        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(au.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(au.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(au.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(au.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(au.created_at) = ".$this->dashboardSqlText($year).") ";
        }

        $sql .= "group by au.resource_id ;";
        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            return $result->result();
        }else{
            return false;
        }
    }
    public function areaWiseAuditList($post = array())
    {
        $sql = "SELECT dt.department_name,dt.department_id,(select count(fvf_main_audit_id) as total_audit from form_via_form_main_audits where area_id in (dt.department_id) and deleted_at = '0000-00-00 00:00:00' and module_id = ".$this->dashboardSqlIds($post['module_id']); 
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(created_at) = ".$this->dashboardSqlText($month)." AND YEAR(created_at) = ".$this->dashboardSqlText($year).") ";
        }

        $sql .= ") as total_audit FROM form_via_form_main_audits as au join departments dt on dt.department_id = au.area_id where au.module_id = ".$this->dashboardSqlIds($post['module_id'])." and au.deleted_at = '0000-00-00 00:00:00' ";
       
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(au.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(au.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(au.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(au.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(au.created_at) = ".$this->dashboardSqlText($year).") ";
        }

        $sql .= "group by au.area_id;";
        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            return $result->result();
        }else{
            return false;
        }
    }
    public function dashboardDetailedReportFormAuditAnswers($array_arg){

        $this->db->select("ans.*,ma.user_id,ma.resource_id");
        $this->db->join('form_via_form_main_audits ma','ma.fvf_main_audit_id = ans.fvf_main_audit_id');
        $this->db->join('form_via_form_main_fields field','field.fvf_main_field_id = ans.fvf_main_field_id');
        $this->db->where("ans.fvf_main_form_id",$array_arg['fvf_main_form_id']);
        if(isset($array_arg['form_type']) && $array_arg['form_type'] == 'open_nc'){
            $this->db->where("ans.task_status = ",1);
            $this->db->where("ans.is_nc_marked = ",1);
        }
        if(isset($array_arg['global_tag_id']) && $array_arg['global_tag_id'] != '' && isset($array_arg['answer']) && $array_arg['answer'] != ''){
            $this->db->where("ans.answer = ",$array_arg['answer']);
            $this->db->where("field.global_tag_id = ",$array_arg['global_tag_id']);
        }
        if(isset($array_arg['form_type']) && $array_arg['form_type'] == 'close_nc'){
            $this->db->where("ans.task_status",2);
            $this->db->where("ans.is_nc_marked = ",1);
        } 
        // if(isset($array_arg['fvf_schedule_id']) && $array_arg['fvf_schedule_id'] != ''){
        //     $this->db->where("ma.fvf_schedule_id",$array_arg['fvf_schedule_id']);
        // }
        if(isset($array_arg['resource_id']) && $array_arg['resource_id'] != ''){
            $this->db->where("ma.resource_id",$array_arg['resource_id']);
        }
        if(isset($array_arg['audit_user_id']) && $array_arg['audit_user_id'] > 0){
            $this->db->where("ma.user_id",$array_arg['audit_user_id']);
            // $this->db->where("ans.task_responsibility_id",$array_arg['audit_user_id']);
            // $this->db->where("ans.task_status",2);
        }
        if(isset($array_arg['department_id']) && $array_arg['department_id'] > 0){
            $this->db->where("ma.area_id",$array_arg['department_id']);
        }if(isset($array_arg['task_responsibility_id']) && $array_arg['task_responsibility_id'] > 0){
            $this->db->where("ans.task_responsibility_id",$array_arg['task_responsibility_id']);
            $this->db->where("ans.task_status",2);
        }
        if(isset($array_arg['monthYear']) && $array_arg['monthYear'] != ''){
            $month=date("m",strtotime($array_arg['monthYear']));
            $year=date("Y",strtotime($array_arg['monthYear']));
            $this->db->where('MONTH(ans.created_at)',$month);
            $this->db->where('YEAR(ans.created_at)',$year);
        }else if(isset($array_arg['filter_date']) && $array_arg['filter_date'] != ''){
            $this->db->where('DATE(ans.created_at)',date('Y-m-d',strtotime($array_arg['filter_date'])));
        }else{
            if(isset($array_arg['start_date'])){
                $this->db->where('DATE(ans.created_at) BETWEEN "'.date('Y-m-d',strtotime($array_arg['start_date'])).'" AND "'.date('Y-m-d',strtotime($array_arg['end_date'])).'" ');    
            }
        }
        
        $this->db->where("ma.deleted_at","0000-00-00 00:00:00");
        $this->db->group_by('ans.fvf_main_audit_id');
        $this->db->order_by('ans.created_at','desc');
        $res = $this->db->get("form_via_form_main_audit_answers ans");
        // echo $this->db->last_query();exit;
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return "";
        }   
    }
    public function getLastClosedNCDetail($fvf_main_audit_id){
        $this->db->select("task_responsibility_id,fvf_main_field_name,task_assigned_at,task_completion_at,task_remark,task_completion_image");
        $this->db->where("fvf_main_audit_id",$fvf_main_audit_id);
        $this->db->where("is_nc_marked",1);
        $this->db->where("task_status",2);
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
    public function dashboardReportSubFormQuestions($array_arg){
        if(isset($array_arg['fvf_sub_form_id']) && $array_arg['fvf_sub_form_id'] != ''){

            $this->db->where('fvf_sub_form_id',$array_arg['fvf_sub_form_id']);
        }else{
            $this->db->where("fvf_sub_form_id IN (SELECT fvf_sub_form_id FROM form_via_form_sub_forms WHERE fvf_main_form_id = ".$this->dashboardSqlIds($array_arg['fvf_main_form_id'])." AND deleted_at = '0000-00-00 00:00:00')");
        }
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("form_via_form_sub_fields");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function detailedReportFormAudits($array_arg){

        $sql = "SELECT ma.* FROM form_via_form_main_audits as ma join form_via_form_main_audit_answers ans on ans.fvf_main_audit_id = ma.fvf_main_audit_id where ma.fvf_main_form_id = ".$this->dashboardSqlIds($array_arg['fvf_main_form_id'])." and ma.deleted_at = '0000-00-00 00:00:00'";

        if(isset($array_arg['form_type']) && $array_arg['form_type'] == 'open_nc'){
            // $sql .= " and ans.task_completion_at is null ";
            $sql .= " and ans.task_status != 2 ";
            // and ans.task_status = '1'
        }
        if(isset($array_arg['form_type']) && $array_arg['form_type'] == 'close_nc'){
            // $sql .= " and ans.task_completion_at is not null ";
            $sql .= " and ans.task_status = 2 ";
            // and ans.task_status = '2'
        }
        if(isset($array_arg['form_type']) && $array_arg['form_type'] == 'total_nc'){
            $sql .= " and (ans.task_status = '1'  or ans.task_status = '2') ";
        }
        if(isset($array_arg['start_date'])){
            $sql .= ' and DATE(ma.created_at) BETWEEN "'.date('Y-m-d',strtotime($array_arg['start_date'])).'" AND "'.date('Y-m-d',strtotime($array_arg['end_date'])).'" ';
        }
        
        $sql .= "group by ma.fvf_main_audit_id order by ma.created_at desc;";

        $res = $this->db->query($sql);
        // $this->db->where("fvf_main_form_id",$array_arg['fvf_main_form_id']);
        // if(isset($array_arg['start_date'])){
        //     $this->db->where('DATE(created_at) BETWEEN "'.date('Y-m-d',strtotime($array_arg['start_date'])).'" AND "'.date('Y-m-d',strtotime($array_arg['end_date'])).'" ');    
        // }
        // $this->db->where("deleted_at","0000-00-00 00:00:00");

        // $this->db->order_by("created_at","desc");
        // $res = $this->db->get("form_via_form_main_audits");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function globalTagList($post = array())
    {
        //$sql = "SELECT fd.global_tag_id,gt.global_tag_name FROM form_via_form_main_audit_answers as ans join form_via_form_main_audits as aud on aud.fvf_main_audit_id = ans.fvf_main_audit_id join form_via_form_main_fields as fd on fd.fvf_main_field_id = ans.fvf_main_field_id join global_tags as gt on gt.global_tag_id = fd.global_tag_id where aud.module_id = ".$this->dashboardSqlIds($post['module_id'])." and fd.global_tag_id != '0' and aud.deleted_at = '0000-00-00 00:00:00' group by fd.global_tag_id;";

        //@pravesh@13062024-Multiple selection of module in Tag creations
        $sql = "SELECT fd.global_tag_id,gt.global_tag_name FROM form_via_form_main_audit_answers as ans join form_via_form_main_audits as aud on aud.fvf_main_audit_id = ans.fvf_main_audit_id join form_via_form_main_fields as fd on fd.fvf_main_field_id = ans.fvf_main_field_id join global_tags as gt on gt.global_tag_id = fd.global_tag_id where aud.module_id IN (".$this->dashboardSqlIds($post['module_id']).") and fd.global_tag_id != '0' and aud.deleted_at = '0000-00-00 00:00:00' group by fd.global_tag_id;";
        $res = $this->db->query($sql);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function getTagWiseAudit($post = array())
    {
        $sql = "SELECT ma.fvf_main_audit_id,ans.answer,ans.fvf_main_ans_id,ans.fvf_main_field_id,ans.fvf_main_form_id,fd.global_tag_id,( select count(main_ans.answer) as total_audit from form_via_form_main_audits as main_audit join form_via_form_main_audit_answers as main_ans on main_ans.fvf_main_audit_id = main_audit.fvf_main_audit_id join form_via_form_main_fields as main_field on main_field.fvf_main_field_id = main_ans.fvf_main_field_id where main_ans.answer = ans.answer and main_field.global_tag_id= ".$this->dashboardSqlIds($post['global_tag_id'])." and main_audit.deleted_at = '0000-00-00 00:00:00' and main_audit.module_id = ".$this->dashboardSqlIds($post['module_id']); 

        // if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
        //     $sql .= " AND (DATE(main_audit.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        // }

        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(main_audit.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(main_audit.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(main_audit.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(main_audit.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(main_audit.created_at) = ".$this->dashboardSqlText($year).") ";
        }

        $sql .= " ) as total_audit FROM form_via_form_main_audits as ma join form_via_form_main_audit_answers as ans on ans.fvf_main_audit_id = ma.fvf_main_audit_id join form_via_form_main_fields as fd on fd.fvf_main_field_id = ans.fvf_main_field_id where fd.global_tag_id= ".$this->dashboardSqlIds($post['global_tag_id'])." and ma.deleted_at = '0000-00-00 00:00:00' and ma.module_id = ".$this->dashboardSqlIds($post['module_id']);

        // if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
        //     $sql .= " AND (DATE(ma.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        // }
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(ma.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(ma.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(ma.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(ma.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(ma.created_at) = ".$this->dashboardSqlText($year).") ";
        }

        $sql .= " group by ans.answer;";
        $res = $this->db->query($sql);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function tatScoreList($post = array()){
        
        $sql = "SELECT task_responsibility_id,t4.created_at, users.user_id,concat(users.firstname,' ',users.lastname) as username,CEIL(AVG(TIME_TO_SEC(TIMEDIFF(`t4`.`task_completion_at`,`t4`.`task_assigned_at`)) / 60)) AS time_avg FROM form_via_form_main_audit_answers t4 join form_via_form_main_audits as fa on fa.fvf_main_audit_id=t4.fvf_main_audit_id JOIN users ON users.user_id=t4.task_responsibility_id WHERE fa.module_id= ".$this->dashboardSqlIds($post['module_id'])." AND t4.task_status=2 and fa.deleted_at = '0000-00-00 00:00:00' ";
        // if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
        //     $sql .= " AND (DATE(fa.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        // }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
        //     $sql .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        // }else{
        //     $month = date('m');
        //     $year = date('Y');
        //     $sql .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($year).") ";
        // }

        $sql .= "GROUP BY t4.task_responsibility_id;";
        // echo $sql;exit();
        $res = $this->db->query($sql);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function dashboardLableList($post = array(),$type = "KPI",$meter = ""){
        if(!empty($meter)){
            $sql = "SELECT rp.* FROM dashboard_div_reports as rp join dashboard_div_labels as lb on lb.div_id = rp.div_id where lb.div_status = 0 and lb.element_type = '".$type."' and rp.module_id = ".$this->dashboardSqlIds($post['module_id'])." and rp.div_id = '23' and rp.div_status = 0 order by rp.div_order asc;";
        }else{

            $sql = "SELECT rp.* FROM dashboard_div_reports as rp join dashboard_div_labels as lb on lb.div_id = rp.div_id where lb.div_status = 0 and lb.element_type = '".$type."' and rp.module_id = ".$this->dashboardSqlIds($post['module_id'])." and rp.div_status = 0 order by rp.div_order asc;";
        }
        // echo $sql;exit;
        $res = $this->db->query($sql);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function DashboardMttr($post =array()){
        $sql = "SELECT avg(ROUND((TIME_TO_SEC(TIMEDIFF(ans.task_completion_at,ans.task_assigned_at)) / 60),0)) AS total_mttr FROM form_via_form_main_audit_answers as ans join form_via_form_main_audits as ad on ad.fvf_main_audit_id = ans.fvf_main_audit_id where ad.module_id = ".$this->dashboardSqlIds($post['module_id'])." and ad.deleted_at = '0000-00-00 00:00:00'";
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(ad.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(ad.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(ad.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(ad.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(ad.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            return $result->row()->total_mttr;
        }else{
            return false;
        }
    }
    public function DashboardMtta($post =array()){
        $sql = "SELECT avg(ROUND((TIME_TO_SEC(TIMEDIFF(ans.task_accepted_date,ans.task_assigned_at)) / 60), 0)) AS time_duration_assigned_acceptance  FROM form_via_form_main_audit_answers as ans join form_via_form_main_audits as ad on ad.fvf_main_audit_id = ans.fvf_main_audit_id where ad.module_id = ".$this->dashboardSqlIds($post['module_id'])." and ad.deleted_at = '0000-00-00 00:00:00' ";
        
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(ad.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(ad.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(ad.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(ad.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(ad.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            return $result->row()->time_duration_assigned_acceptance;
        }else{
            return false;
        }
    }
    public function dashboardDetailedReportFormMachines($array_arg){
        $dataArray = array();
        $total_second = 0;
        $total_row = 0;
        $sql = "SELECT ans.answer,GROUP_CONCAT(ans.created_at) as created_at FROM form_via_form_main_audit_answers as ans join form_via_form_main_audits as ad on ad.fvf_main_audit_id = ans.fvf_main_audit_id where ad.module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." and ans.fvf_main_field_type = 'Resource' and ad.deleted_at = '0000-00-00 00:00:00'";
       
        if(isset($array_arg['start_date']) && $array_arg['start_date'] != '' && isset($array_arg['end_date']) && $array_arg['end_date'] != ''){
            $sql .= " AND (DATE(ad.created_at) BETWEEN ".$this->dashboardSqlText($array_arg['start_date'])." AND ".$this->dashboardSqlText($array_arg['end_date']).") ";
        }else if(isset($array_arg['month']) && $array_arg['month'] != '' && isset($array_arg['year']) && $array_arg['year'] != ''){
            $sql .= " AND (MONTH(ad.created_at) = ".$this->dashboardSqlText($array_arg['month'])." AND YEAR(ad.created_at) = ".$this->dashboardSqlText($array_arg['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(ad.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(ad.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $sql .= "group by ans.answer;";
        $res = $this->db->query($sql);
        if ($res->num_rows() > 0){
            $dataArray =  $res->result();
            $total_row = count($dataArray); 
        }else{
            $dataArray = array();
        }
        if(!empty($dataArray)){
            function date_sort($a, $b) {
                return strtotime($a) - strtotime($b);
            }
            foreach ($dataArray as $key => $value) {
                $dates = explode(',', $value->created_at);
                usort($dates, "date_sort");
                $seconds = 0;
                $previous_date = "";
                foreach ($dates as $keyD => $value_date) {
                    if(!$previous_date){
                        $previous_date = $value_date;
                    }
                    if($previous_date){
                        $seconds += strtotime($value_date) - strtotime($previous_date);
                        $previous_date = $value_date;
                    }
                }
                if($seconds){
                    $total_second += $seconds / count($dates);
                }
            }
        }
        if(!empty($total_second) && $total_second > 0)
        {
            return round(($total_second / 60)/$total_row,2);
        }else{
            return false;
        }

    }
    public function totalSubmission($array_arg = array(),$filter_type = true){
        $sql = "SELECT fa.user_id, fa.fvf_main_audit_id, fa.fvf_main_form_id, fa.created_at, fvf.fvf_main_form_name,fa.approve_status, (CASE WHEN fa.approve_status = 0 THEN 'Pending' WHEN fa.approve_status = 1 THEN 'Approved' ELSE 'Rejected' END) as approve_status_name, fa.approver_remark, (SELECT answer FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = fa.fvf_main_audit_id AND fvf_main_field_id = fvf.fvf_form_main_question) as answer, fvf.approver_users, fvf.fvf_form_main_image_question, fa.is_draft_save FROM form_via_form_main_audits as fa JOIN form_via_form_main_forms fvf ON fa.fvf_main_form_id = fvf.fvf_main_form_id WHERE fa.module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." AND fa.deleted_at = '0000-00-00 00:00:00' ";
        if($filter_type == true){
            if(isset($array_arg['start_date']) && $array_arg['start_date'] != '' && isset($array_arg['end_date']) && $array_arg['end_date'] != ''){
                $sql .= " AND (DATE(fa.created_at) BETWEEN ".$this->dashboardSqlText($array_arg['start_date'])." AND ".$this->dashboardSqlText($array_arg['end_date']).") ";
            }else if(isset($array_arg['month']) && $array_arg['month'] != '' && isset($array_arg['year']) && $array_arg['year'] != ''){
                $sql .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($array_arg['month'])." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($array_arg['year']).") ";
            }else{
                $month = date('m');
                $year = date('Y');
                $sql .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($year).") ";
            }
        }

        $sql .= "GROUP BY fa.fvf_main_audit_id ORDER BY fa.created_at DESC";
//         if($_SERVER['REMOTE_ADDR'] == '124.123.16.138'){
//             echo $sql;
//     exit;
// }
        // echo $sql;exit;        

        $res = $this->db->query($sql);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function subAuditCountList($array_arg = array()){
        $sql = "select dd.fvf_sub_form_id,dd.div_display_label,dd.link_report,(SELECT count(fvf_sub_audit_id) FROM form_via_form_sub_audits where fvf_sub_form_id = sf.fvf_sub_form_id and deleted_at = '0000-00-00 00:00:00' and module_id = ".$this->dashboardSqlIds($array_arg['module_id']);

        if(isset($array_arg['start_date']) && $array_arg['start_date'] != '' && isset($array_arg['end_date']) && $array_arg['end_date'] != ''){
            $sql .= " AND (DATE(created_at) BETWEEN ".$this->dashboardSqlText($array_arg['start_date'])." AND ".$this->dashboardSqlText($array_arg['end_date']).") ";
        }else if(isset($array_arg['month']) && $array_arg['month'] != '' && isset($array_arg['year']) && $array_arg['year'] != ''){
            $sql .= " AND (MONTH(created_at) = ".$this->dashboardSqlText($array_arg['month'])." AND YEAR(created_at) = ".$this->dashboardSqlText($array_arg['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(created_at) = ".$this->dashboardSqlText($month)." AND YEAR(created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $sql .= " ) as total_audit from dashboard_div_reports_subforms as dd join form_via_form_sub_forms as sf on sf.fvf_sub_form_id = dd.fvf_sub_form_id where sf.module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." and sf.deleted_at = '0000-00-00 00:00:00' and dd.div_status = '0' and dd.report_type = 'submitted' group by sf.fvf_sub_form_id order by div_order asc";

        $res = $this->db->query($sql);
        
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }

    }
    public function subFormAudit($array_arg = array())
    {
        // $sql = "SELECT sfa.fvf_sub_audit_id,sfa.fvf_sub_form_id,sfvf.fvf_sub_form_name,(SELECT count(fvf_sub_audit_id) FROM form_via_form_sub_audits where fvf_sub_form_id = sfa.fvf_sub_form_id) as total_audit FROM form_via_form_sub_audits as sfa join form_via_form_sub_forms as sfvf on sfvf.fvf_sub_form_id = sfa.fvf_sub_form_id where sfa.module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." and sfa.deleted_at = '0000-00-00 00:00:00' and sfvf.deleted_at = '0000-00-00 00:00:00' group by sfvf.fvf_sub_form_id;";
        
        $sql = "SELECT df.div_display_label,df.link_report,df.div_order,df.div_status,sfa.fvf_sub_audit_id,sfa.fvf_sub_form_id,sfvf.fvf_sub_form_name,(SELECT count(fvf_sub_audit_id) FROM form_via_form_sub_audits where fvf_sub_form_id = sfa.fvf_sub_form_id and deleted_at = '0000-00-00 00:00:00' and module_id = ".$this->dashboardSqlIds($array_arg['module_id']); 

        if(isset($array_arg['start_date']) && $array_arg['start_date'] != '' && isset($array_arg['end_date']) && $array_arg['end_date'] != ''){
            $sql .= " AND (DATE(created_at) BETWEEN ".$this->dashboardSqlText($array_arg['start_date'])." AND ".$this->dashboardSqlText($array_arg['end_date']).") ";
        }else if(isset($array_arg['month']) && $array_arg['month'] != '' && isset($array_arg['year']) && $array_arg['year'] != ''){
            $sql .= " AND (MONTH(created_at) = ".$this->dashboardSqlText($array_arg['month'])." AND YEAR(created_at) = ".$this->dashboardSqlText($array_arg['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(created_at) = ".$this->dashboardSqlText($month)." AND YEAR(created_at) = ".$this->dashboardSqlText($year).") ";
        }

        $sql .= ") as total_audit FROM form_via_form_sub_audits as sfa join form_via_form_sub_forms as sfvf on sfvf.fvf_sub_form_id = sfa.fvf_sub_form_id join dashboard_div_reports_subforms as df on df.fvf_sub_form_id = sfvf.fvf_sub_form_id where sfa.module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." and df.div_status = 0 and sfa.deleted_at = '0000-00-00 00:00:00' and sfvf.deleted_at = '0000-00-00 00:00:00' and df.report_type = 'submitted' ";

        if(isset($array_arg['start_date']) && $array_arg['start_date'] != '' && isset($array_arg['end_date']) && $array_arg['end_date'] != ''){
            $sql .= " AND (DATE(sfa.created_at) BETWEEN ".$this->dashboardSqlText($array_arg['start_date'])." AND ".$this->dashboardSqlText($array_arg['end_date']).") ";
        }else if(isset($array_arg['month']) && $array_arg['month'] != '' && isset($array_arg['year']) && $array_arg['year'] != ''){
            $sql .= " AND (MONTH(sfa.created_at) = ".$this->dashboardSqlText($array_arg['month'])." AND YEAR(sfa.created_at) = ".$this->dashboardSqlText($array_arg['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(sfa.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(sfa.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $sql .= "group by sfvf.fvf_sub_form_id order by df.div_order asc;";

        $res = $this->db->query($sql);
        // echo $this->db->last_query();exit();
        
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function subFormNotAudit($array_arg = array())
    {
        $sql = "SELECT  df.div_display_label,df.link_report,df.div_order,df.div_status,fvfs.fvf_sub_form_id,fvfs.fvf_sub_form_name, (select count(fvf_sub_audit_id) as total_sub_audit FROM form_via_form_sub_audits where fvf_sub_form_id = fvfs.fvf_sub_form_id "; 

        if(isset($array_arg['start_date']) && $array_arg['start_date'] != '' && isset($array_arg['end_date']) && $array_arg['end_date'] != ''){
            $sql .= " AND (DATE(created_at) BETWEEN ".$this->dashboardSqlText($array_arg['start_date'])." AND ".$this->dashboardSqlText($array_arg['end_date']).") ";
        }else if(isset($array_arg['month']) && $array_arg['month'] != '' && isset($array_arg['year']) && $array_arg['year'] != ''){
            $sql .= " AND (MONTH(created_at) = ".$this->dashboardSqlText($array_arg['month'])." AND YEAR(created_at) = ".$this->dashboardSqlText($array_arg['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(created_at) = ".$this->dashboardSqlText($month)." AND YEAR(fvfs.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $sql .= " and deleted_at = '0000-00-00 00:00:00') as total_sub_audit,(SELECT count(fvf_main_audit_id) as total_main_audit FROM form_via_form_main_audits where fvf_main_form_id = fvfs.fvf_main_form_id"; 
        if(isset($array_arg['start_date']) && $array_arg['start_date'] != '' && isset($array_arg['end_date']) && $array_arg['end_date'] != ''){
            $sql .= " AND (DATE(created_at) BETWEEN ".$this->dashboardSqlText($array_arg['start_date'])." AND ".$this->dashboardSqlText($array_arg['end_date']).") ";
        }else if(isset($array_arg['month']) && $array_arg['month'] != '' && isset($array_arg['year']) && $array_arg['year'] != ''){
            $sql .= " AND (MONTH(created_at) = ".$this->dashboardSqlText($array_arg['month'])." AND YEAR(created_at) = ".$this->dashboardSqlText($array_arg['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(created_at) = ".$this->dashboardSqlText($month)." AND YEAR(fvfs.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $sql .= " and deleted_at = '0000-00-00 00:00:00') as total_main_audit FROM form_via_form_sub_forms as fvfs join dashboard_div_reports_subforms as df on df.fvf_sub_form_id = fvfs.fvf_sub_form_id where fvfs.module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." and fvfs.deleted_at = '0000-00-00 00:00:00' and df.div_status = '0' and df.report_type = 'notsubmitted' ";
        $sql .= "group by fvfs.fvf_sub_form_id order by df.div_order asc;";

        $res = $this->db->query($sql);

        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function subFormclosureAudit($array_arg = array(),$report_type = "form_closure"){
        $sql = "SELECT  df.div_display_label,df.link_report,df.div_order,df.div_status,fvfs.fvf_sub_form_id,fvfs.fvf_sub_form_name FROM form_via_form_sub_forms as fvfs join dashboard_div_reports_subforms as df on df.fvf_sub_form_id = fvfs.fvf_sub_form_id where fvfs.module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." and fvfs.deleted_at = '0000-00-00 00:00:00' and df.report_type = '".$report_type."' and df.div_status = '0' group by fvfs.fvf_sub_form_id order by df.div_order asc;";
        $res = $this->db->query($sql);
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function subFromCloserAuditList($post = array())
    {
        $sql = "SELECT fvf.*,mfvf.created_at as main_created_at FROM form_via_form_sub_audits as fvf join form_via_form_main_audits as mfvf on mfvf.fvf_main_audit_id = fvf.fvf_main_audit_id where fvf.fvf_sub_form_id = ".$this->dashboardSqlIds($post['fvf_sub_form_id'])." and fvf.deleted_at = '0000-00-00 00:00:00' and mfvf.deleted_at = '0000-00-00 00:00:00' ";
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(fvf.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(fvf.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(fvf.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(fvf.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(fvf.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(mfvf.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(mfvf.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(mfvf.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(mfvf.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(mfvf.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $res = $this->db->query($sql);
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    public function subFromTaskAuditList($post = array())
    {
        $sql = "SELECT fvf.*,mfvf.fvf_main_audit_id FROM form_via_form_sub_audits as fvf join form_via_form_main_audits as mfvf on mfvf.fvf_main_audit_id = fvf.fvf_main_audit_id where fvf.fvf_sub_form_id = ".$this->dashboardSqlIds($post['fvf_sub_form_id'])." and fvf.deleted_at = '0000-00-00 00:00:00' and mfvf.deleted_at = '0000-00-00 00:00:00' ";
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(fvf.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(fvf.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(fvf.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(fvf.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(fvf.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(mfvf.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(mfvf.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(mfvf.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(mfvf.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(mfvf.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $res = $this->db->query($sql);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    public function getLastClosedformData($fvf_main_audit_id){
        $this->db->select("task_responsibility_id,fvf_main_field_name,task_assigned_at,task_completion_at,task_remark,task_completion_image");
        $this->db->where("fvf_main_audit_id",$fvf_main_audit_id);
        $this->db->where("is_nc_marked",1);
        $this->db->where("task_status",2);
        $this->db->where("task_completion_at !=",NULL);
        $this->db->order_by("task_completion_at","desc");
        $this->db->limit(1,0);
        $res = $this->db->get("form_via_form_main_audit_answers");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }
    public function scoringDateWise($array_arg = array())
    {
        // $sql = "select sum(actual_score_ans) as actual_score_ans,sum(target_score_ans) as target_score_ans, round((sum(actual_score_ans) / sum(target_score_ans)) * 100,2) as score_percent,updated_at from (SELECT ad.fvf_main_audit_id,ad.module_id,ad.area_id,dt.department_name,sum(ans.answer) actual_score_ans,sum(mf.fvf_max_question_number) target_score_ans,ad.created_at, ad.updated_at FROM form_via_form_main_audit_answers AS ans JOIN form_via_form_main_audits AS ad ON ad.fvf_main_audit_id = ans.fvf_main_audit_id JOIN departments AS dt ON dt.department_id = ad.area_id join form_via_form_main_fields as mf on mf.fvf_main_field_id = ans.fvf_main_field_id WHERE ad.deleted_at = '0000-00-00 00:00:00' AND ans.answer !='N/A' AND ad.module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." AND (ad.fvf_main_audit_id) IN ( SELECT max(fvf_main_audit_id) FROM form_via_form_main_audits GROUP BY fvf_main_form_id,area_id ) group by ad.fvf_main_form_id,area_id)  as datalist group by MONTH(updated_at)";
        
        // $sql = "select sum(actual_score_ans) as actual_score_ans,sum(target_score_ans) as target_score_ans, round((sum(actual_score_ans) / sum(target_score_ans)) * 100,2) as score_percent,updated_at from (SELECT ad.fvf_main_audit_id,ad.module_id,ad.area_id,sum(ans.answer) actual_score_ans,sum(mf.fvf_max_question_number) target_score_ans,ad.created_at, ad.updated_at FROM form_via_form_main_audit_answers AS ans JOIN form_via_form_main_audits AS ad ON ad.fvf_main_audit_id = ans.fvf_main_audit_id join form_via_form_main_fields as mf on mf.fvf_main_field_id = ans.fvf_main_field_id WHERE ad.deleted_at = '0000-00-00 00:00:00' AND ans.answer !='N/A' AND ad.module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." AND (ad.fvf_main_audit_id) IN ( SELECT max(fvf_main_audit_id) FROM form_via_form_main_audits GROUP BY fvf_main_form_id,area_id ) group by ad.fvf_main_form_id,area_id)  as datalist group by MONTH(updated_at)";
        if(isset($array_arg['start_date']) && $array_arg['start_date'] != ''){
            $selected_year = date("Y",strtotime($array_arg['start_date'])); 
        }else if(isset($array_arg['year_name']) && $array_arg['year_name'] != ''){
            $selected_year = $array_arg['year_name'];
        }else{
            $selected_year = date('Y');
        }
        $sql = "SELECT sum(ans.answer) as actual_score_ans,sum(mf.fvf_max_question_number) as target_score_ans,round(sum(ans.answer) / sum(mf.fvf_max_question_number) * 100,2) as score_percent, ad.created_at, ad.updated_at FROM form_via_form_main_audit_answers AS ans JOIN form_via_form_main_audits AS ad ON ad.fvf_main_audit_id = ans.fvf_main_audit_id JOIN departments AS dt ON dt.department_id = ad.area_id JOIN form_via_form_main_fields as mf on mf.fvf_main_field_id = ans.fvf_main_field_id WHERE ad.deleted_at = '0000-00-00 00:00:00' AND dt.deleted_at = '0000-00-00 00:00:00' AND FIND_IN_SET(".$this->dashboardSqlText($array_arg['module_id']).",dt.area_modules) AND ans.answer !='N/A' AND ans.answer !='NA' AND (YEAR(ad.created_at) = '".$selected_year."') AND ad.module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." AND ad.fvf_main_audit_id IN (SELECT  fvf_main_audit_id FROM form_via_form_main_audits GROUP BY area_id) group by  month(ad.created_at)";
        $res = $this->db->query($sql);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }


    public function subAuditList($post = array()){
        $sql = "SELECT madit.resource_id,madit.user_id,fa.*,sub.fvf_sub_audit_id FROM form_via_form_main_audit_answers as fa join form_via_form_main_audits as madit on madit.fvf_main_audit_id = fa.fvf_main_audit_id join form_via_form_sub_audits as sub on sub.fvf_main_audit_id = fa.fvf_main_audit_id WHERE fa.fvf_main_form_id = ".$this->dashboardSqlIds($post['fvf_main_form_id'])." and sub.fvf_sub_form_id = ".$this->dashboardSqlIds($post['fvf_sub_form_id'])." and sub.deleted_at = '0000-00-00 00:00:00' GROUP BY sub.fvf_sub_audit_id ORDER BY fa.created_at DESC";
        $res = $this->db->query($sql);
        // echo $this->db->last_query();exit;
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function reportFormlist($array_arg){
        if(!empty($array_arg['formlistnotsubmitted']) && $array_arg['formlistnotsubmitted'] == 'view'){
            $month = date('m');
            $year = date('Y');
            $sql = "SELECT fvf.fvf_main_form_id, fvf.fvf_main_form_name, fvf.module_id FROM form_via_form_sub_forms as fvfs join form_via_form_main_forms as fvf on fvf.fvf_main_form_id = fvfs.fvf_main_form_id WHERE fvf.company_id = ".$this->dashboardSqlIds($array_arg['company_id'])." AND fvf.module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." AND fvfs.fvf_sub_form_id not in (select fvf_sub_form_id from form_via_form_sub_audits) AND fvf.fvf_main_form_id IN (SELECT fvf_main_form_id FROM form_via_form_main_audits) AND fvf.deleted_at = '0000-00-00 00:00:00' AND (MONTH(fvfs.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(fvfs.created_at) = ".$this->dashboardSqlText($year).")  group by fvf.fvf_main_form_id";


            // $sql .= " AND (MONTH(fvfs.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(fvfs.created_at) = ".$this->dashboardSqlText($year).") ";
            $res = $this->db->query($sql);
        // echo "<pre>";print_r($res->result());exit();
            if ($res->num_rows() > 0){
                return $res->result();
            }else{
                return array();
            }
        }else{
            $this->db->select("fvf_main_form_id,fvf_main_form_name,module_id");
            $this->db->where("company_id",$array_arg['company_id']);
            $this->db->where("module_id",$array_arg['module_id']);
            $this->db->where("fvf_main_form_id IN (SELECT fvf_main_form_id FROM form_via_form_main_audits)");
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $res = $this->db->get("form_via_form_main_forms");
            if ($res->num_rows() > 0){
                return $res->result();
            }else{
                return array();
            }
        }
        
    }
    public function subFormTagWiseAudit($post = array())
    {
        
        $sql = "SELECT fa.fvf_sub_audit_id,fd.global_tag_id,fa.module_id,ans.answer,(select count(main_ans.answer) as total_audit from form_via_form_sub_audits as main_audit join form_via_form_sub_audit_answers as main_ans on main_ans.fvf_sub_audit_id = main_audit.fvf_sub_audit_id join form_via_form_sub_fields as main_field on main_field.fvf_sub_field_id = main_ans.fvf_sub_field_id where main_ans.answer = ans.answer and main_field.global_tag_id= ".$this->dashboardSqlIds($post['global_tag_id'])." and main_audit.deleted_at = '0000-00-00 00:00:00' ";
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(main_audit.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }
        $sql .= " and main_audit.module_id = ".$this->dashboardSqlIds($post['module_id']).") as total_audit FROM form_via_form_sub_audits as fa join form_via_form_sub_audit_answers as ans on ans.fvf_sub_audit_id = fa.fvf_sub_audit_id join form_via_form_sub_fields as fd on fd.fvf_sub_field_id = ans.fvf_sub_field_id where fd.global_tag_id = ".$this->dashboardSqlIds($post['global_tag_id'])." and fa.module_id = ".$this->dashboardSqlIds($post['module_id'])." and fa.deleted_at = '0000-00-00 00:00:00' ";

        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(fa.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $sql .= "group by ans.answer;";
        $res = $this->db->query($sql);
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function subFormglobalTagList($post = array())
    {
        // $sql = "SELECT fd.global_tag_id,gt.global_tag_name  FROM form_via_form_sub_audit_answers as ans  join form_via_form_sub_audits as aud on aud.fvf_sub_audit_id = ans.fvf_sub_audit_id  join form_via_form_sub_fields as fd on fd.fvf_sub_field_id = ans.fvf_sub_field_id join global_tags as gt on gt.global_tag_id = fd.global_tag_id where aud.module_id = ".$this->dashboardSqlIds($post['module_id'])." and fd.global_tag_id != '0' and aud.deleted_at = '0000-00-00 00:00:00' group by fd.global_tag_id;";
        
        //@pravesh@13062024-Multiple selection of module in Tag creations
        $sql = "SELECT fd.global_tag_id,gt.global_tag_name  FROM form_via_form_sub_audit_answers as ans  join form_via_form_sub_audits as aud on aud.fvf_sub_audit_id = ans.fvf_sub_audit_id  join form_via_form_sub_fields as fd on fd.fvf_sub_field_id = ans.fvf_sub_field_id join global_tags as gt on gt.global_tag_id = fd.global_tag_id where aud.module_id IN (".$this->dashboardSqlIds($post['module_id']).") and fd.global_tag_id != '0' and aud.deleted_at = '0000-00-00 00:00:00' group by fd.global_tag_id;";
        $res = $this->db->query($sql);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
     /* Checksheet audit report*/
    public function dashboardChecksheetAuditList($array_arg){
        $this->db->select('fa.fvf_main_audit_id,fa.fvf_main_form_id,fa.created_at,fvf.fvf_main_form_name,fa.user_id,fa.approve_status,fa.auditor_signature,(CASE WHEN fa.approve_status = 0 THEN "Pending" WHEN fa.approve_status = 1 THEN "Approved" WHEN fa.approve_status = 2 THEN "Rejected" END) as approve_status_name,fvf.approver_users,(SELECT department_name FROM departments WHERE department_id = fa.area_id) as area_name');
        $this->db->from($this->table_form_via_form_main_audits." fa");
        $this->db->join($this->table_form_via_form_main_forms." fvf", 'fa.fvf_main_form_id = fvf.fvf_main_form_id');
        $this->db->join($this->table_form_via_form_main_audit_answers." ans", 'ans.fvf_main_audit_id = fa.fvf_main_audit_id');
        $this->db->join('form_via_form_main_fields field','field.fvf_main_field_id = ans.fvf_main_field_id');

        if(isset($array_arg['global_tag_id']) && $array_arg['global_tag_id'] != '' && isset($array_arg['answer']) && $array_arg['answer'] != ''){
            $this->db->where("ans.answer = ",$array_arg['answer']);
            $this->db->where("field.global_tag_id = ",$array_arg['global_tag_id']);
        }
        if(isset($array_arg['audit_user_id']) && $array_arg['audit_user_id'] > 0){
            $this->db->where('fa.user_id',$array_arg['audit_user_id']);
        } 
        // if(isset($array_arg['fvf_schedule_id']) && $array_arg['fvf_schedule_id'] != ''){
        //     $this->db->where("fa.fvf_schedule_id",$array_arg['fvf_schedule_id']);
        // }
        if(isset($array_arg['fvf_main_form_id']) && $array_arg['fvf_main_form_id'] != ''){
            $this->db->where("fa.fvf_main_form_id",$array_arg['fvf_main_form_id']);
        }
        if(isset($array_arg['resource_id']) && $array_arg['resource_id'] > 0){
            $this->db->where('fa.resource_id',$array_arg['resource_id']);
        }
        if(isset($array_arg['task_responsibility_id']) && $array_arg['task_responsibility_id'] > 0){
            $this->db->where('ans.task_responsibility_id',$array_arg['task_responsibility_id']);
            $this->db->where('ans.task_status','2');
        }
        if(isset($array_arg['department_id']) && $array_arg['department_id'] > 0){
            $this->db->where('fa.area_id',$array_arg['department_id']);
        }
        $this->db->where("fa.module_id",$array_arg['module_id']);
        $this->db->where("fa.deleted_at",'0000-00-00 00:00:00');
        $this->db->where("fvf.company_id",$array_arg['company_id']);
        if(isset($array_arg['monthYear']) && $array_arg['monthYear'] != ''){
            $month=date("m",strtotime($array_arg['monthYear']));
            $year=date("Y",strtotime($array_arg['monthYear']));
            $this->db->where('MONTH(fa.created_at)',$month);
            $this->db->where('YEAR(fa.created_at)',$year);
        }else if(isset($array_arg['filter_date']) && $array_arg['filter_date'] != ''){
            $this->db->where('DATE(fa.created_at)',date('Y-m-d',strtotime($array_arg['filter_date'])));
        }else{
            if($array_arg['fromdate'] && $array_arg['todate']){
                $this->db->where("(DATE(fa.created_at) BETWEEN ".$this->dashboardSqlText($array_arg['fromdate'])." AND ".$this->dashboardSqlText($array_arg['todate']).")");
            }
        }
        
        $this->db->group_by("fa.fvf_main_audit_id");
        $this->db->order_by("fa.created_at","desc");
        $res = $this->db->get($this->table_form_via_form_main_audits);
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0){
            $result = $res->result();
            $data = array();
            foreach ($result as $key => $value) {
                $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->user_id);
                $value->audited_by = $user_data ? $user_data->firstname." ".$user_data->lastname : "";
                $nc_status = $this->checkAnyNCinAudit($value->fvf_main_audit_id);
                $value->nc_status = $nc_status ? "contain_nc" : "allok";
                $value->nc_status_name = $nc_status ? "Contain NC" : "AllOk";
                $data[] = $value;
            }
            return $data;
        }else{
            return array();
        }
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
    public function dashboardReportDetailedReportFormAuditAnswers($array_arg){
        $this->db->where("fvf_main_audit_id",$array_arg['fvf_main_audit_id']);
        $this->db->where("fvf_main_field_id",$array_arg['question_id']);
        if(isset($array_arg['form_type']) && $array_arg['form_type'] == 'open_nc'){
            // $this->db->where("task_status",'1');
            // $this->db->where("is_nc_marked = ",'1');
        }
        if(isset($array_arg['form_type']) && $array_arg['form_type'] == 'close_nc'){
            // $this->db->where("task_status",'2');
            // $this->db->where("is_nc_marked = ",'1');
        }
        if(isset($array_arg['form_type']) && $array_arg['form_type'] == 'total_nc'){
            $where = '(task_status="2" or task_status = "1")';
            $this->db->where($where);
        }
        $res = $this->db->get("form_via_form_main_audit_answers");
        // echo $this->db->last_query();exit;
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }   
    }
    public function getAreaListFromSchedule($array_arg){
        $res = $this->db->query("select dt.department_id,dt.department_name from departments as dt join form_via_form_schedules as fs on fs.area_id = dt.department_id where dt.deleted_at = '0000-00-00 00:00:00' and fs.module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." and fs.company_id = ".$this->dashboardSqlIds($array_arg['company_id'])." and (date(fs.fvf_schedule_startdate) >= ".$this->dashboardSqlText($array_arg['fromdate'])." and date(fs.fvf_schedule_startdate) <= ".$this->dashboardSqlText($array_arg['todate'])." ) group by dt.department_id");
        // echo $this->db->last_query();exit();
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    public function getAreaListFromScheduleData($array_arg){
        $res = $this->db->query("select dt.department_id,dt.department_name from departments as dt join form_via_form_schedules as fs on fs.area_id = dt.department_id where dt.deleted_at = '0000-00-00 00:00:00' and fs.module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." and fs.company_id = ".$this->dashboardSqlIds($array_arg['company_id'])." and (date(fs.fvf_schedule_startdate) >= ".$this->dashboardSqlText($array_arg['fromdate'])." and date(fs.fvf_schedule_startdate) <= ".$this->dashboardSqlText($array_arg['todate']).") group by dt.department_id");
       // echo $this->db->last_query();exit();
        if($res->num_rows() > 0){
            $dataarray = $res->result();
            foreach ($dataarray as $key => $row) {
                $arr_arg = array("module_id"=>$array_arg['module_id'],"company_id"=>$array_arg['company_id'],"area_id"=>$row->department_id,"fromdate"=>$array_arg['fromdate'],"todate"=>$array_arg['todate']);
                $dataarray[$key]->planned_audit = $this->plannedAuditCountUsingArea($arr_arg);
                $dataarray[$key]->actual_audit = $this->actualAuditCountUsingArea($arr_arg);
            }
            return $dataarray;
        }else{
            return false;
        }
    }
    public function getResourceListfromSchedule($array_arg){
        $sql = "";
        if(!empty($array_arg['area_id']) && $array_arg['area_id'] > 0 ){
            $sql = "and fs.area_id = ".$this->dashboardSqlIds($array_arg['area_id']);
        } 
        $res = $this->db->query("select ls.location_id,ls.location_name from locations as ls join form_via_form_schedules as fs on fs.resource_id = ls.location_id join form_via_form_main_forms as mf on mf.fvf_main_form_id = fs.fvf_main_form_id where ls.deleted_at = '0000-00-00 00:00:00' and fs.deleted_at = '0000-00-00 00:00:00' and mf.deleted_at = '0000-00-00 00:00:00' and fs.module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." and fs.company_id = ".$this->dashboardSqlIds($array_arg['company_id'])." ".$sql." and (date(fs.fvf_schedule_startdate) >= ".$this->dashboardSqlText($array_arg['fromdate'])." and date(fs.fvf_schedule_startdate) <= ".$this->dashboardSqlText($array_arg['todate']).") group by ls.location_id");
        if($res->num_rows() > 0){
            $dataarray = $res->result();
            foreach ($dataarray as $key => $row) {
                $arr_arg = array("resource_id"=>$row->location_id,"module_id"=>$array_arg['module_id'],"company_id"=>$array_arg['company_id'],"area_id"=>$array_arg['area_id'],"fromdate"=>$array_arg['fromdate'],"todate"=>$array_arg['todate']);
                $dataarray[$key]->planned_audit = $this->getPlannedAuditCount($arr_arg);
                $dataarray[$key]->actual_audit = $this->totalAuditedScheduleNew($arr_arg);
            }
            return $dataarray;
        }else{
            return false;
        }
    }
    public function getUserWiseScheduleVsActual($array_arg){
        $sql = "";
        if(!empty($array_arg['site_id']) && $array_arg['site_id'] > 0 ){
            $sql = " AND fs.site_id = ".$this->dashboardSqlIds($array_arg['site_id']);
        } 
        if(!empty($array_arg['plant_id']) && $array_arg['plant_id'] > 0 ){
            $sql .= " AND fs.plant_id = ".$this->dashboardSqlIds($array_arg['plant_id']);
        } 
        if(!empty($array_arg['area_id']) && $array_arg['area_id'] > 0 ){
            $sql .= " AND fs.area_id = ".$this->dashboardSqlIds($array_arg['area_id']);
        } 
        if(!empty($array_arg['resource_id']) && $array_arg['resource_id'] > 0 ){
            $sql .= " AND fs.resource_id = ".$this->dashboardSqlIds($array_arg['resource_id']);
        } 
        if(!empty($array_arg['sub_resource_id']) && $array_arg['sub_resource_id'] > 0 ){
            $sql .= " AND fs.subresource_id = ".$this->dashboardSqlIds($array_arg['sub_resource_id']);
        } 

        if(!empty($array_arg['fromdate']) && !empty($array_arg['todate'])){
            $fromdate = date('Y-m-d',strtotime($array_arg['fromdate'].'-01'));
            $todate = date("Y-m-t", strtotime($array_arg['todate'].'-01'));

        }else{
            $month = date('m');
            $year = date('Y');
            $starttime = '01-'.$month.'-'.$year;
            $fromdate = date('Y-m-d',strtotime($starttime));
            $todate = date("Y-m-t", strtotime($starttime));
        }
       

        $res = $this->db->query("select u.user_id,concat(u.firstname,' ',u.lastname) as username from users as u join form_via_form_schedules as fs on fs.fvf_schedule_users = u.user_id join form_via_form_main_forms as mf on mf.fvf_main_form_id = fs.fvf_main_form_id where u.deleted_at = '0000-00-00 00:00:00' and fs.deleted_at = '0000-00-00 00:00:00' and mf.deleted_at = '0000-00-00 00:00:00' and fs.module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." and fs.company_id = ".$this->dashboardSqlIds($array_arg['company_id'])." ".$sql." and (date(fs.fvf_schedule_startdate) >= ".$this->dashboardSqlText($fromdate)." and date(fs.fvf_schedule_startdate) <= ".$this->dashboardSqlText($todate).") group by u.user_id");
        // echo $this->db->last_query();exit();
        if($res->num_rows() > 0){
            $dataarray = $res->result();
            // echo "<pre>";print_r($dataarray);exit();
            foreach ($dataarray as $key => $row) {
                $arr_arg = array(
                    "user_id"=>$row->user_id,
                    "module_id"=>$array_arg['module_id'],
                    "company_id"=>$array_arg['company_id'],
                    "site_id"=>$array_arg['site_id'],
                    "plant_id"=>$array_arg['plant_id'],
                    "area_id"=>$array_arg['area_id'],
                    "resource_id"=>$array_arg['resource_id'],
                    "sub_resource_id"=>$array_arg['sub_resource_id'],
                    "fromdate"=>$fromdate,
                    "todate"=>$todate
                );
                $planned_count = $this->userWisePlannedAuditCount($arr_arg);
                $actual_count = $this->userAuditedScheduleNew($arr_arg);
                $dataarray[$key]->planned_audit = $planned_count;
                $dataarray[$key]->actual_audit = $actual_count;
                $dataarray[$key]->compliance = round(($actual_count / $planned_count) * 100 ,2);

            }
            return $dataarray;
        }else{
            return false;
        }
    }
    public function getPlantWiseScheduleVsActual($array_arg){
        $sql = "";
        if(!empty($array_arg['site_id']) && $array_arg['site_id'] > 0 ){
            $sql = " AND fs.site_id = ".$this->dashboardSqlIds($array_arg['site_id']);
        } 
        // if(!empty($array_arg['plant_id']) && $array_arg['plant_id'] > 0 ){
        //     $sql .= " AND fs.plant_id = ".$this->dashboardSqlIds($array_arg['plant_id']);
        // } 
        // if(!empty($array_arg['area_id']) && $array_arg['area_id'] > 0 ){
        //     $sql .= " AND fs.area_id = ".$this->dashboardSqlIds($array_arg['area_id']);
        // } 
        // if(!empty($array_arg['resource_id']) && $array_arg['resource_id'] > 0 ){
        //     $sql .= " AND fs.resource_id = ".$this->dashboardSqlIds($array_arg['resource_id']);
        // } 

        if(!empty($array_arg['fromdate']) && !empty($array_arg['todate'])){
            $fromdate = date('Y-m-d',strtotime($array_arg['fromdate'].'-01'));
            $todate = date("Y-m-t", strtotime($array_arg['todate'].'-01'));

        }else{
            $month = date('m');
            $year = date('Y');
            $starttime = '01-'.$month.'-'.$year;
            $fromdate = date('Y-m-d',strtotime($starttime));
            $todate = date("Y-m-t", strtotime($starttime));
        }
       

        $res = $this->db->query("SELECT pt.plant_id,pt.plant_name from plants as pt join form_via_form_schedules as fs on fs.plant_id = pt.plant_id join form_via_form_main_forms as mf on mf.fvf_main_form_id = fs.fvf_main_form_id where pt.deleted_at = '0000-00-00 00:00:00' and fs.deleted_at = '0000-00-00 00:00:00' and mf.deleted_at = '0000-00-00 00:00:00' and fs.module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." and fs.company_id = ".$this->dashboardSqlIds($array_arg['company_id'])." ".$sql." and (date(fs.fvf_schedule_startdate) >= ".$this->dashboardSqlText($fromdate)." and date(fs.fvf_schedule_startdate) <= ".$this->dashboardSqlText($todate).") group by pt.plant_id");
        // echo $this->db->last_query();exit();
        if($res->num_rows() > 0){
            $dataarray = $res->result();
            foreach ($dataarray as $key => $row) {
                $arr_arg = array(
                    // "user_id"=>$row->user_id,
                    "module_id"=>$array_arg['module_id'],
                    "company_id"=>$array_arg['company_id'],
                    "site_id"=>$array_arg['site_id'],
                    "plant_id"=>$row->plant_id,
                    // "area_id"=>$array_arg['area_id'],
                    // "resource_id"=>$array_arg['resource_id'],
                    "fromdate"=>$fromdate,
                    "todate"=>$todate
                );
                // $dataarray[$key]->planned_audit = $this->userWisePlannedAuditCount($arr_arg);
                // $dataarray[$key]->actual_audit = $this->userAuditedScheduleNew($arr_arg);

                $planned_count = $this->userWisePlannedAuditCount($arr_arg);
                $actual_count = $this->userAuditedScheduleNew($arr_arg);
                $dataarray[$key]->planned_audit = $planned_count;
                $dataarray[$key]->actual_audit = $actual_count;
                $dataarray[$key]->compliance = round(($actual_count / $planned_count) * 100 ,2);
            }
            return $dataarray;
        }else{
            return false;
        }
    }
     public function planned_vs_acutal_userwise($array_arg){
        $sql = "";
        if(!empty($array_arg['site_id']) && $array_arg['site_id'] > 0 ){
            $sql = " AND fs.site_id = ".$this->dashboardSqlIds($array_arg['site_id']);
        } 
        if(!empty($array_arg['plant_id']) && $array_arg['plant_id'] > 0 ){
            $sql .= " AND fs.plant_id = ".$this->dashboardSqlIds($array_arg['plant_id']);
        } 
        if(!empty($array_arg['area_id']) && $array_arg['area_id'] > 0 ){
            $sql .= " AND fs.area_id = ".$this->dashboardSqlIds($array_arg['area_id']);
        } 
        if(!empty($array_arg['fromdate']) && !empty($array_arg['todate'])){
            $fromdate = date('Y-m-d',strtotime($array_arg['fromdate'].'-01'));
            $todate = date("Y-m-t", strtotime($array_arg['todate'].'-01'));
        }else{
            $month = date('m');
            $year = date('Y');
            $starttime = '01-'.$month.'-'.$year;
            $fromdate = date('Y-m-d',strtotime($starttime));
            $todate = date("Y-m-t", strtotime($starttime));
        }
        $res = $this->db->query("select u.user_id,concat(u.firstname,' ',u.lastname) as username from users as u join form_via_form_schedules as fs on fs.fvf_schedule_users = u.user_id join form_via_form_main_forms as mf on mf.fvf_main_form_id = fs.fvf_main_form_id where u.deleted_at = '0000-00-00 00:00:00' and fs.deleted_at = '0000-00-00 00:00:00' and mf.deleted_at = '0000-00-00 00:00:00' and fs.module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." and fs.company_id = ".$this->dashboardSqlIds($array_arg['company_id'])." ".$sql." and (date(fs.fvf_schedule_startdate) >= ".$this->dashboardSqlText($fromdate)." and date(fs.fvf_schedule_startdate) <= ".$this->dashboardSqlText($todate).") group by u.user_id");
        // echo $this->db->last_query();exit();
        if($res->num_rows() > 0){
            $dataarray = $res->result();
            // echo "<pre>";print_r($dataarray);exit();
            foreach ($dataarray as $key => $row) {
                $arr_arg = array(
                    "user_id"=>$row->user_id,
                    "module_id"=>$array_arg['module_id'],
                    "company_id"=>$array_arg['company_id'],
                    "site_id"=>$array_arg['site_id'],
                    "plant_id"=>$array_arg['plant_id'],
                    "area_id"=>$array_arg['area_id'],
                    "fromdate"=>$fromdate,
                    "todate"=>$todate
                );
                $planned_count = $this->plant_audit_count($arr_arg);
                $actual_count = $this->plant_actual_count($arr_arg);
                $dataarray[$key]->planned_audit = $planned_count;
                $dataarray[$key]->actual_audit = $actual_count;
                $dataarray[$key]->compliance = round(($actual_count / $planned_count) * 100 ,2);

            }
            return $dataarray;
        }else{
            return false;
        }
    }
    public function schedule_vs_acual_using_plant($array_arg){
        $sql = "";
        if(!empty($array_arg['site_id']) && $array_arg['site_id'] > 0 ){
            $sql = " AND fs.site_id = ".$this->dashboardSqlIds($array_arg['site_id']);
        } 
        if(!empty($array_arg['fromdate']) && !empty($array_arg['todate'])){
            $fromdate = date('Y-m-d',strtotime($array_arg['fromdate'].'-01'));
            $todate = date("Y-m-t", strtotime($array_arg['todate'].'-01'));

        }else{
            $month = date('m');
            $year = date('Y');
            $starttime = '01-'.$month.'-'.$year;
            $fromdate = date('Y-m-d',strtotime($starttime));
            $todate = date("Y-m-t", strtotime($starttime));
        }
        $res = $this->db->query("SELECT pt.plant_id,pt.plant_name from plants as pt join form_via_form_schedules as fs on fs.plant_id = pt.plant_id join form_via_form_main_forms as mf on mf.fvf_main_form_id = fs.fvf_main_form_id where pt.deleted_at = '0000-00-00 00:00:00' and fs.deleted_at = '0000-00-00 00:00:00' and mf.deleted_at = '0000-00-00 00:00:00' and fs.module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." and fs.company_id = ".$this->dashboardSqlIds($array_arg['company_id'])." ".$sql." and (date(fs.fvf_schedule_startdate) >= ".$this->dashboardSqlText($fromdate)." and date(fs.fvf_schedule_startdate) <= ".$this->dashboardSqlText($todate).") group by pt.plant_id");
        // echo $this->db->last_query();exit();
        if($res->num_rows() > 0){
            $dataarray = $res->result();
            foreach ($dataarray as $key => $row) {
                $arr_arg = array(
                    "module_id"=>$array_arg['module_id'],
                    "company_id"=>$array_arg['company_id'],
                    "site_id"=>$array_arg['site_id'],
                    "plant_id"=>$row->plant_id,
                    "fromdate"=>$fromdate,
                    "todate"=>$todate
                );
                $planned_count = $this->plant_audit_count($arr_arg);
                $actual_count = $this->plant_actual_count($arr_arg);
                $dataarray[$key]->planned_audit = $planned_count;
                $dataarray[$key]->actual_audit = $actual_count;
                $dataarray[$key]->compliance = round(($actual_count / $planned_count) * 100 ,2);
            }
            return $dataarray;
        }else{
            return false;
        }
    }
    public function plant_audit_count($array_arg){
        $sql = "";
        if(!empty($array_arg['site_id']) && $array_arg['site_id'] > 0 ){
            $sql = " AND fs.site_id = ".$this->dashboardSqlIds($array_arg['site_id']);
        } 
        if(!empty($array_arg['plant_id']) && $array_arg['plant_id'] > 0 ){
            $sql .= " AND fs.plant_id = ".$this->dashboardSqlIds($array_arg['plant_id']);
        } 
        if(!empty($array_arg['area_id']) && $array_arg['area_id'] > 0 ){
            $sql .= " AND fs.area_id = ".$this->dashboardSqlIds($array_arg['area_id']);
        } 
        if(!empty($array_arg['user_id']) && $array_arg['user_id'] > 0 ){
            $sql .= " AND fs.fvf_schedule_users = ".$this->dashboardSqlIds($array_arg['user_id']);
        }
        $res = $this->db->query("select fs.* from form_via_form_schedules as fs join form_via_form_main_forms as mf on mf.fvf_main_form_id = fs.fvf_main_form_id where fs.module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." and fs.deleted_at = '0000-00-00 00:00:00' and mf.deleted_at = '0000-00-00 00:00:00' AND fs.resource_id IS NOT NULL AND fs.resource_id != 0  and fs.company_id = ".$this->dashboardSqlIds($array_arg['company_id'])." ".$sql." and (date(fs.fvf_schedule_startdate) >= ".$this->dashboardSqlText($array_arg['fromdate'])." and date(fs.fvf_schedule_startdate) <= ".$this->dashboardSqlText($array_arg['todate'])." ) GROUP BY fs.resource_id");
        // echo $this->db->last_query();exit();
        if($res->num_rows() > 0){
            return $res->num_rows();
        }else{
            return false;
        }
    }
    public function plant_actual_count($array_arg = array()){
        if(!empty($array_arg['module_id'])){
            $this->db->where("module_id",$array_arg['module_id']);
        }
        if(!empty($array_arg['plant_id']) && $array_arg['plant_id'] > 0 ){
            $this->db->where("plant_id",$array_arg['plant_id']);
        }
        if(!empty($array_arg['user_id']) && $array_arg['user_id'] > 0 ){
            $this->db->where("user_id",$array_arg['user_id']);
        }
        if(!empty($array_arg['site_id']) && $array_arg['site_id'] > 0 ){
            $this->db->where("site_id",$array_arg['site_id']);
        }
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("resource_id IS NOT NULL AND resource_id != 0");
        if(isset($array_arg['fromdate']) && $array_arg['fromdate'] != '' && isset($array_arg['todate']) && $array_arg['todate'] != ''){
            $this->db->where("(DATE(created_at) BETWEEN ".$this->dashboardSqlText($array_arg['fromdate'])." AND ".$this->dashboardSqlText($array_arg['todate']).")");
        }
        $this->db->group_by("resource_id");
        $res = $this->db->get("form_via_form_main_audits");
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0){
            return $res->num_rows();
        }else{
            return 0;
        }
    }
    public function schedule_vs_planned_monthwise($module_id,$company_id){
        $dataarray = array();
        for ($i = 11; $i >= 0; $i--) {
            $fromdate = date('Y-m-d',strtotime(date( 'Y-m-01' )." -$i months"));
            $todate = date("Y-m-t", strtotime($fromdate));
            $dataarray[$i]->month_list = date("Y-m", strtotime( date( 'Y-m-01' )." -$i months"));
            $arr_arg = array(
                "module_id"=>$module_id,
                "company_id"=>$company_id,
                "fromdate"=>$fromdate,
                "todate"=>$todate
            );
            $planned_count = $this->plant_audit_count($arr_arg);
            $actual_count = $this->plant_actual_count($arr_arg);
            $compliance_count = !empty($actual_count) && !empty($planned_count) ? round(($actual_count / $planned_count) * 100 ,2) : 0;
            $dataarray[$i]->planned_audit = $planned_count;
            $dataarray[$i]->actual_audit = $actual_count;
            $dataarray[$i]->compliance = $compliance_count;

        }
        return $dataarray;
    }

    public function getMonthWiseSchedVsActual($module_id,$company_id){
        $dataarray = array();
        for ($i = 11; $i >= 0; $i--) {
            $fromdate = date('Y-m-d',strtotime(date( 'Y-m-01' )." -$i months"));
            $todate = date("Y-m-t", strtotime($fromdate));
            $dataarray[$i]->month_list = date("Y-m", strtotime( date( 'Y-m-01' )." -$i months"));
            $arr_arg = array(
                "module_id"=>$module_id,
                "company_id"=>$company_id,
                "fromdate"=>$fromdate,
                "todate"=>$todate
            );
            $planned_count = $this->userWisePlannedAuditCount($arr_arg);
            $actual_count = $this->userAuditedScheduleNew($arr_arg);
            $compliance_count = !empty($actual_count) && !empty($planned_count) ? round(($actual_count / $planned_count) * 100 ,2) : 0;
            $dataarray[$i]->planned_audit = $planned_count;
            $dataarray[$i]->actual_audit = $actual_count;
            $dataarray[$i]->compliance = $compliance_count;

        }
        return $dataarray;
    }
    public function userAuditedScheduleNew($array_arg = array()){
       /* $sql = "";
        if(!empty($array_arg['site_id']) && $array_arg['site_id'] > 0 ){
            $sql = " AND fs.site_id = ".$this->dashboardSqlIds($array_arg['site_id']);
        } 
        if(!empty($array_arg['plant_id']) && $array_arg['plant_id'] > 0 ){
            $sql .= " AND fs.plant_id = ".$this->dashboardSqlIds($array_arg['plant_id']);
        } 
        if(!empty($array_arg['area_id']) && $array_arg['area_id'] > 0 ){
            $sql .= " AND fs.area_id = ".$this->dashboardSqlIds($array_arg['area_id']);
        } 
        if(!empty($array_arg['resource_id']) && $array_arg['resource_id'] > 0 ){
            $sql .= " AND fs.resource_id = ".$this->dashboardSqlIds($array_arg['resource_id']);
        } 
        if(!empty($array_arg['sub_resource_id']) && $array_arg['sub_resource_id'] > 0 ){
            $sql .= " AND fs.subresource_id = ".$this->dashboardSqlIds($array_arg['sub_resource_id']);
        } 
        if(!empty($array_arg['user_id']) && $array_arg['user_id'] > 0 ){
            $sql .= " AND fs.fvf_schedule_users = ".$this->dashboardSqlIds($array_arg['user_id']);
        } 
        $main_fvf = $this->db->query("select fs.fvf_main_form_id from form_via_form_schedules as fs join form_via_form_main_forms as mf on mf.fvf_main_form_id = fs.fvf_main_form_id where fs.deleted_at = '0000-00-00 00:00:00' and mf.deleted_at = '0000-00-00 00:00:00' and fs.module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." and fs.company_id = ".$this->dashboardSqlIds($array_arg['company_id'])." ".$sql." and (date(fs.fvf_schedule_startdate) >= ".$this->dashboardSqlText($array_arg['fromdate'])." and date(fs.fvf_schedule_startdate) <= ".$this->dashboardSqlText($array_arg['todate'])." ) group by fs.fvf_main_form_id");
        $fvf_ids = $main_fvf->num_rows() > 0 ? $main_fvf->result() : 0;*/
        // $mainformIds = array();
        
        // if(!empty($mainformIds)){
        //     $fvf_main_form_id = implode(',',$mainformIds);
        // }else{
        //     $fvf_main_form_id = 0;
        // }
         // if(!empty($fvf_ids)){
        //     foreach ($fvf_ids as $key => $fvf_id) {
        //         $mainformIds[] = $fvf_id->fvf_main_form_id;
        //     }
        // }
        // $this->db->where_in("fvf_main_form_id",$fvf_main_form_id);
        if(!empty($array_arg['module_id'])){
            $this->db->where("module_id",$array_arg['module_id']);
        }
        if(!empty($array_arg['user_id']) && $array_arg['user_id'] > 0 ){
            $this->db->where("user_id",$array_arg['user_id']);
        }
        if(!empty($array_arg['plant_id']) && $array_arg['plant_id'] > 0 ){
            $this->db->where("plant_id",$array_arg['plant_id']);
        }
        if(!empty($array_arg['site_id']) && $array_arg['site_id'] > 0 ){
            $this->db->where("site_id",$array_arg['site_id']);
        }
        if(!empty($array_arg['sub_resource_id']) && $array_arg['sub_resource_id'] > 0 ){
            $this->db->where("subresource_id",$array_arg['sub_resource_id']);
        }
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        if(isset($array_arg['fromdate']) && $array_arg['fromdate'] != '' && isset($array_arg['todate']) && $array_arg['todate'] != ''){
            $this->db->where("(DATE(created_at) BETWEEN ".$this->dashboardSqlText($array_arg['fromdate'])." AND ".$this->dashboardSqlText($array_arg['todate']).")");
        }
       
        $res = $this->db->get("form_via_form_main_audits");
        if ($res->num_rows() > 0){
            return $res->num_rows();
        }else{
            return 0;
        }
    }
    public function userWisePlannedAuditCount($array_arg){
        $sql = "";
        if(!empty($array_arg['site_id']) && $array_arg['site_id'] > 0 ){
            $sql = " AND fs.site_id = ".$this->dashboardSqlIds($array_arg['site_id']);
        } 
        if(!empty($array_arg['plant_id']) && $array_arg['plant_id'] > 0 ){
            $sql .= " AND fs.plant_id = ".$this->dashboardSqlIds($array_arg['plant_id']);
        } 
        if(!empty($array_arg['area_id']) && $array_arg['area_id'] > 0 ){
            $sql .= " AND fs.area_id = ".$this->dashboardSqlIds($array_arg['area_id']);
        } 
        if(!empty($array_arg['resource_id']) && $array_arg['resource_id'] > 0 ){
            $sql .= " AND fs.resource_id = ".$this->dashboardSqlIds($array_arg['resource_id']);
        } 
        if(!empty($array_arg['user_id']) && $array_arg['user_id'] > 0 ){
            $sql .= " AND fs.fvf_schedule_users = ".$this->dashboardSqlIds($array_arg['user_id']);
        }
        if(!empty($array_arg['sub_resource_id']) && $array_arg['sub_resource_id'] > 0 ){
            $sql .= " AND fs.subresource_id = ".$this->dashboardSqlIds($array_arg['sub_resource_id']);
        } 

        $res = $this->db->query("select count(fs.fvf_schedule_id) as planned_audit from form_via_form_schedules as fs join form_via_form_main_forms as mf on mf.fvf_main_form_id = fs.fvf_main_form_id where fs.module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." and fs.deleted_at = '0000-00-00 00:00:00' and mf.deleted_at = '0000-00-00 00:00:00' and fs.company_id = ".$this->dashboardSqlIds($array_arg['company_id'])." ".$sql." and (date(fs.fvf_schedule_startdate) >= ".$this->dashboardSqlText($array_arg['fromdate'])." and date(fs.fvf_schedule_startdate) <= ".$this->dashboardSqlText($array_arg['todate'])." )");
        if($res->num_rows() > 0){
            return $res->row()->planned_audit;
        }else{
            return false;
        }
    }
    public function plannedAuditCountUsingArea($array_arg){
        $sql = "";
        if(!empty($array_arg['area_id']) && $array_arg['area_id'] > 0 ){
            $sql = "and area_id = ".$this->dashboardSqlIds($array_arg['area_id']);
        } 
        $res = $this->db->query("select count(fvf_schedule_id) as planned_audit from form_via_form_schedules where module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." and company_id = ".$this->dashboardSqlIds($array_arg['company_id'])." and area_id = ".$this->dashboardSqlIds($array_arg['area_id'])." and (date(fvf_schedule_startdate) >= ".$this->dashboardSqlText($array_arg['fromdate'])." and date(fvf_schedule_startdate) <= ".$this->dashboardSqlText($array_arg['todate']).")");
        if($res->num_rows() > 0){
            return $res->row()->planned_audit;
        }else{
            return false;
        }
    }
    public function actualAuditCountUsingArea($post = array()){
        $sql = "";
        if(!empty($post['area_id']) && $post['area_id'] > 0 ){
            $sql = "and fs.area_id = ".$this->dashboardSqlIds($post['area_id']);
        } 
        $main_fvf = $this->db->query("select fs.fvf_main_form_id from form_via_form_schedules as fs where fs.deleted_at = '0000-00-00 00:00:00' and fs.module_id = ".$this->dashboardSqlIds($post['module_id'])." and fs.company_id = ".$this->dashboardSqlIds($post['company_id'])." and fs.area_id = ".$this->dashboardSqlIds($post['area_id'])." and (date(fs.fvf_schedule_startdate) >= ".$this->dashboardSqlText($post['fromdate'])." and date(fs.fvf_schedule_startdate) <= ".$this->dashboardSqlText($post['todate'])." ) group by fs.fvf_main_form_id");

        $fvf_ids = $main_fvf->num_rows() > 0 ? $main_fvf->result() : 0;
        $mainformIds = array();
        if(!empty($fvf_ids)){
            foreach ($fvf_ids as $key => $fvf_id) {
                $mainformIds[] = $fvf_id->fvf_main_form_id;
            }
        }
        if(!empty($mainformIds)){
            $fvf_main_form_id = str_replace("'", "",implode(',',$mainformIds));
        }else{
            $fvf_main_form_id = 0;
        }
        $where_conditon = " fvf_main_form_id IN(".$this->dashboardSqlIds($fvf_main_form_id).") ";
        $this->db->where($where_conditon);
        $this->db->where("area_id",$post['area_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        if(isset($post['fromdate']) && $post['fromdate'] != '' && isset($post['todate']) && $post['todate'] != ''){
            $this->db->where("(DATE(created_at) BETWEEN ".$this->dashboardSqlText($post['fromdate'])." AND ".$this->dashboardSqlText($post['todate']).")");
         }
        $res = $this->db->get("form_via_form_main_audits");
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0){
            return $res->num_rows();
        }else{
            return 0;
        }
    }
    public function getPlannedAuditCount($array_arg){
        $sql = "";
        if(!empty($array_arg['area_id']) && $array_arg['area_id'] > 0 ){
            $sql = "and fs.area_id = ".$this->dashboardSqlIds($array_arg['area_id']);
        } 
        $res = $this->db->query("select count(fs.fvf_schedule_id) as planned_audit from form_via_form_schedules as fs join form_via_form_main_forms as mf on mf.fvf_main_form_id = fs.fvf_main_form_id where fs.module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." and fs.deleted_at = '0000-00-00 00:00:00' and mf.deleted_at = '0000-00-00 00:00:00' and fs.company_id = ".$this->dashboardSqlIds($array_arg['company_id'])." ".$sql." and (date(fs.fvf_schedule_startdate) >= ".$this->dashboardSqlText($array_arg['fromdate'])." and date(fs.fvf_schedule_startdate) <= ".$this->dashboardSqlText($array_arg['todate'])." ) and fs.resource_id = ".$this->dashboardSqlIds($array_arg['resource_id']));
        if($res->num_rows() > 0){
            return $res->row()->planned_audit;
        }else{
            return false;
        }
    }
    public function totalAuditedScheduleNew($post = array()){
        $sql = "";
        if(!empty($post['area_id']) && $post['area_id'] > 0 ){
            $sql = "and fs.area_id = ".$this->dashboardSqlIds($post['area_id']);
        } 
        $main_fvf = $this->db->query("select fs.fvf_main_form_id from form_via_form_schedules as fs join form_via_form_main_forms as mf on mf.fvf_main_form_id = fs.fvf_main_form_id where fs.deleted_at = '0000-00-00 00:00:00' and mf.deleted_at = '0000-00-00 00:00:00' and fs.module_id = ".$this->dashboardSqlIds($post['module_id'])." and fs.company_id = ".$this->dashboardSqlIds($post['company_id'])." and fs.resource_id = ".$this->dashboardSqlIds($post['resource_id'])." ".$sql." and (date(fs.fvf_schedule_startdate) >= ".$this->dashboardSqlText($post['fromdate'])." and date(fs.fvf_schedule_startdate) <= ".$this->dashboardSqlText($post['todate'])." ) group by fs.fvf_main_form_id");
        $fvf_ids = $main_fvf->num_rows() > 0 ? $main_fvf->result() : 0;
        $mainformIds = array();
        if(!empty($fvf_ids)){
            foreach ($fvf_ids as $key => $fvf_id) {
                $mainformIds[] = $fvf_id->fvf_main_form_id;
            }
        }
        if(!empty($mainformIds)){
            $fvf_main_form_id = implode(',',$mainformIds);
        }else{
            $fvf_main_form_id = 0;
        }
        $this->db->where_in("fvf_main_form_id",$fvf_main_form_id);
        $this->db->where("resource_id",$post['resource_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        if(isset($post['fromdate']) && $post['fromdate'] != '' && isset($post['todate']) && $post['todate'] != ''){
            $this->db->where("(DATE(created_at) BETWEEN ".$this->dashboardSqlText($post['fromdate'])." AND ".$this->dashboardSqlText($post['todate']).")");
         }
        $res = $this->db->get("form_via_form_main_audits");
        if ($res->num_rows() > 0){
            return $res->num_rows();
        }else{
            return 0;
        }
    }
    public function getActualAuditCount($array_arg){
        $sql = "";
        if(!empty($array_arg['area_id']) && $array_arg['area_id'] > 0 ){
            $sql = "and fs.area_id = ".$this->dashboardSqlIds($array_arg['area_id']);
        } 
        $res = $this->db->query("select count(fs.fvf_schedule_id) as actual_audit from form_via_form_schedules as fs join form_via_form_main_audits as ad on ad.fvf_schedule_id = fs.fvf_schedule_id where fs.deleted_at = '0000-00-00 00:00:00' and ad.deleted_at = '0000-00-00 00:00:00' and fs.module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." and fs.company_id = ".$this->dashboardSqlIds($array_arg['company_id'])." and fs.resource_id = ".$this->dashboardSqlIds($array_arg['resource_id'])." ".$sql." and (date(fs.fvf_schedule_startdate) >= ".$this->dashboardSqlText($array_arg['fromdate'])." and date(fs.fvf_schedule_startdate) <= ".$this->dashboardSqlText($array_arg['todate'])." );");
        if($res->num_rows() > 0){
            return $res->row()->actual_audit;
        }else{
            return false;
        }
    }
    public function schedulingReportList($array_arg)
    {
        $dataArray = array();
        $dataList = array();
        $filter_start_date = "";
        $filter_end_date = "";
        $this->db->select("fvf.fvf_main_form_id,fvf.fvf_main_form_name,fs.*");
        $this->db->from("form_via_form_schedules fs");
        $this->db->join($this->table_form_via_form_main_forms." fvf", 'fvf.fvf_main_form_id = fs.fvf_main_form_id');
        $this->db->where("fs.module_id",$array_arg['module_id']);

        if(isset($array_arg['start_date']) && $array_arg['start_date'] != '' && isset($array_arg['end_date']) && $array_arg['end_date'] != ''){
             // $this->db->where("(DATE(fs.fvf_schedule_startdate) BETWEEN ".$this->dashboardSqlText($array_arg['start_date'])." AND ".$this->dashboardSqlText($array_arg['end_date']).")");

            $this->db->where("(date(fs.fvf_schedule_startdate) >= ".$this->dashboardSqlText($array_arg['start_date'])." AND date(fs.fvf_schedule_startdate) <= ".$this->dashboardSqlText($array_arg['end_date']).")");

            // $this->db->where(" ".$this->dashboardSqlText($array_arg['start_date'])." BETWEEN date(fs.fvf_schedule_startdate)  AND date(fs.fvf_schedule_enddate) ");
            // $this->db->where(" ".$this->dashboardSqlText($array_arg['end_date'])." BETWEEN date(fs.fvf_schedule_startdate)  AND date(fs.fvf_schedule_enddate) ");
            $filter_start_date = $array_arg['start_date'];
            $filter_end_date = $array_arg['end_date'];

             // $this->db->where("(DATE(fs.fvf_schedule_enddate) BETWEEN ".$this->dashboardSqlText($array_arg['start_date'])." AND ".$this->dashboardSqlText($array_arg['end_date']).")");
        }else if(isset($array_arg['month']) && $array_arg['month'] != '' && isset($array_arg['year']) && $array_arg['year'] != ''){
            $d=cal_days_in_month(CAL_GREGORIAN,$array_arg['month'],$array_arg['year']);
            $first_day = date($array_arg['year'].'-'.$array_arg['month'].'-01'); // hard-coded '01' for first day
            $last_day  = date($array_arg['year'].'-'.$array_arg['month'].'-'.$d);

            $current_date  = date($array_arg['year'].'-'.$array_arg['month'].'-d');
            $this->db->where("(date(fs.fvf_schedule_startdate) >= '".$first_day."' AND date(fs.fvf_schedule_startdate) <= '".$last_day."')");
            // $current_date = date('Y-m-d');
            // $this->db->where(" '".$first_day."' BETWEEN date(fs.fvf_schedule_startdate)  AND date(fs.fvf_schedule_enddate) ");
            // $this->db->where(" '".$last_day."' BETWEEN date(fs.fvf_schedule_startdate)  AND date(fs.fvf_schedule_enddate) ");

            $filter_start_date = $first_day;
            $filter_end_date = $last_day;
            // $this->db->where(" ".$this->dashboardSqlText($array_arg['month'])." BETWEEN month(fvf_schedule_startdate)  AND month(fvf_schedule_enddate) ");
            // $this->db->where(" ".$this->dashboardSqlText($array_arg['year'])." BETWEEN year(fvf_schedule_startdate)  AND year(fvf_schedule_enddate) ");
            // $this->db->where("MONTH(fs.fvf_schedule_startdate)",$array_arg['month']);
            // $this->db->where("YEAR(fs.fvf_schedule_startdate)",$array_arg['year']);
        }else{
            $month = date('m');
            $year = date('Y');
            $current_date = date('Y-m-d');
            $first_day = date('Y-m-01'); // hard-coded '01' for first day
            $last_day = date('Y-m-t'); // hard-coded '01' for first day
            $this->db->where("(date(fs.fvf_schedule_startdate) >= '".$first_day."' AND date(fs.fvf_schedule_startdate) <= '".$last_day."')");
            // $this->db->where(" '".$first_day."' BETWEEN date(fs.fvf_schedule_startdate)  AND date(fs.fvf_schedule_enddate) ");
            // $this->db->where(" '".$last_day."' BETWEEN date(fs.fvf_schedule_startdate)  AND date(fs.fvf_schedule_enddate) ");

            $filter_start_date = $first_day;
            $filter_end_date = $last_day;
            // $this->db->where(" ".$this->dashboardSqlText($month)." BETWEEN month(fvf_schedule_startdate)  AND month(fvf_schedule_enddate) ");
            // $this->db->where(" ".$this->dashboardSqlText($year)." BETWEEN year(fvf_schedule_startdate)  AND year(fvf_schedule_enddate) ");

            // $this->db->where("MONTH(fs.fvf_schedule_startdate)",$month);
            // $this->db->where("YEAR(fs.fvf_schedule_startdate)",$year);
        }

        $this->db->where("fs.fvf_schedule_frequency != ","Custom");
        $this->db->where("fs.deleted_at","0000-00-00 00:00:00");
        $this->db->where("fvf.deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("fs.created_at","desc");
        $this->db->group_by("fvf.fvf_main_form_id");
        $res = $this->db->get();
        // echo $this->db->last_query();exit;
        if ($res->num_rows() > 0){
            $dataList = $res->result();
        }
        // echo "<pre>";print_r($dataList);exit;
        if(!empty($dataList)){
            $scheduleList = array();
            $total_schedule_count = 0;
            foreach ($dataList as $key => $value) {
                $array_sd = array(
                    "filter_start_date" => $filter_start_date,
                    "filter_end_date" => $filter_end_date,
                    "start_date"=>$value->fvf_schedule_startdate,
                    "end_date"=>$value->fvf_schedule_enddate,
                    "frequency"=>$value->fvf_schedule_frequency,
                    "frequency_days"=>$value->fvf_schedule_frequency_days,
                    "fvf_schedule_id"=>$value->fvf_schedule_id
                );
                // echo "<pre>";print_r($array_sd);exit();
                $total_schedule = $this->totalScheduleBetweenDate($array_sd);
                // $total_audited = $this->totalAuditedSchedule($value->fvf_schedule_id);
                $post = $array_arg;
                $post['fvf_main_form_id'] = $value->fvf_main_form_id;
                $total_audited = $this->totalAuditedSchedule($post);
                $scheduleList[] = array(
                    "fvf_main_form_id"=>$value->fvf_main_form_id,
                    "fvf_main_form_name"=>$value->fvf_main_form_name,
                    "total_schedule" => $total_schedule,
                    "total_submition" => $total_audited,
                    "fvf_schedule_id"=> $value->fvf_schedule_id,
                ); 
                $total_schedule_count = $total_schedule_count + $total_schedule;
            }
            // echo "<pre>";print_r($scheduleList);exit;
            $dataArray['scheduleList'] = $scheduleList;
            $dataArray['total_schedule_count'] = $total_schedule_count;
        }
        return $dataArray;
    }
    public function getChecksheetSubmissionList($post = array()){
        $where_date1 = "";
        $where_date2 = "";
        if($post['start_date'] && $post['end_date']) { 
            $where_date1 .= " AND (DATE(ad.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).")";
            $where_date2 .= " AND (DATE(fa.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).")";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $where_date1 .= " AND (MONTH(ad.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(ad.created_at) = ".$this->dashboardSqlText($post['year']).") ";
            $where_date2 .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $where_date1 .= " AND (MONTH(ad.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(ad.created_at) = ".$this->dashboardSqlText($year).") ";
            $where_date2 .= " AND (MONTH(fa.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($year).") ";
        }

        $sql = "SELECT mf.fvf_main_form_id,mf.fvf_main_form_name,(select count(ad.fvf_main_audit_id) from form_via_form_main_audits as ad where ad.fvf_main_form_id = mf.fvf_main_form_id AND ad.deleted_at = '0000-00-00 00:00:00' ".$where_date1.") as total_submission FROM form_via_form_main_audits as fa join form_via_form_main_forms as mf on mf.fvf_main_form_id = fa.fvf_main_form_id where fa.module_id = ".$this->dashboardSqlIds($post['module_id'])." AND fa.deleted_at = '0000-00-00 00:00:00' ".$where_date2." GROUP BY mf.fvf_main_form_id ORDER BY fa.created_at DESC;";
        $res = $this->db->query($sql);
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }

    }
    public function totalScheduleBetweenDate($array_arg){    
        $start_date = $array_arg['filter_start_date'];
        $end_date = $array_arg['filter_end_date'];

        $frequency = $array_arg['frequency'];
        $frequency_days = $array_arg['frequency_days'];
        $fvf_schedule_id = $array_arg['fvf_schedule_id'];
        $total_schedule = 0;

        if($frequency == "Monthly"){
            $months = ((strtotime($end_date) - strtotime($start_date))/(60*60*24*30));
            $total_schedule = $months && $months > 0 ? ceil($months) : 1;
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
    public function totalAuditedSchedule($post = array()){
        // echo "<pre>";print_r($post);exit();
        $this->db->where("fvf_main_form_id",$post['fvf_main_form_id']);
        // $this->db->where("fvf_schedule_id",$schedule_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
             $this->db->where("(DATE(created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).")");
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $this->db->where("MONTH(created_at)",$post['month']);
            $this->db->where("YEAR(created_at)",$post['year']);
        }else{
            $month = date('m');
            $year = date('Y');
            $this->db->where("MONTH(created_at)",$month);
            $this->db->where("YEAR(created_at)",$year);
        }
        $res = $this->db->get("form_via_form_main_audits");
        if ($res->num_rows() > 0){
            return $res->num_rows();
        }else{
            return 0;
        }
    }
    public function getMainFormWiseAuditsData($post = array()){
        $sql = "SELECT fa.fvf_main_audit_id,fa.user_id,concat(u.firstname,' ',u.lastname) as username,(select count(au.fvf_main_audit_id) from form_via_form_main_audits as au where au.fvf_main_form_id = ".$this->dashboardSqlIds($post['fvf_main_form_id'])." and au.deleted_at = '0000-00-00 00:00:00'";
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND DATE(au.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date'])." ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND MONTH(au.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(au.created_at) = ".$this->dashboardSqlText($post['year'])." ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND MONTH(au.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(au.created_at) = ".$this->dashboardSqlText($year)." ";
        }
        $sql .= " and au.user_id = fa.user_id ) as total_user_audit FROM form_via_form_main_audits as fa join users u on u.user_id = fa.user_id where fa.fvf_main_form_id = ".$this->dashboardSqlIds($post['fvf_main_form_id'])." and fa.deleted_at = '0000-00-00 00:00:00'";
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND DATE(fa.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date'])." ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND MONTH(fa.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($post['year'])." ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND MONTH(fa.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(fa.created_at) = ".$this->dashboardSqlText($year)." ";
        }
        if(!empty($post['audit_user_id'])){
            $sql .= "AND fa.user_id = ".$this->dashboardSqlIds($post['audit_user_id']);
        }else{
            $sql .= " group by fa.user_id;";
        }
        $res = $this->db->query($sql);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    public function subFormNotAuditCount($post = array()){
        $sql = "SELECT count(fvf_sub_form_id) as total_subForm  FROM form_via_form_sub_forms where fvf_sub_form_id not in(select fvf_sub_form_id from form_via_form_sub_audits) and module_id = ".$this->dashboardSqlIds($post['module_id'])." and deleted_at = '0000-00-00 00:00:00';";

        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            return $result->row()->total_subForm;
        }else{
            return false;
        }
    }

    public function getSubFormListNotAudit($post = array()){
        $sql = "SELECT sfvf.fvf_main_form_id,sfvf.fvf_sub_form_id,sfvf.fvf_sub_form_name,(select count(fvf_sub_audit_id) from form_via_form_sub_audits where fvf_sub_form_id = sfvf.fvf_sub_form_id and deleted_at = '0000-00-00 00:00:00') as total_sub_audit,(select count(fvf_main_audit_id) from form_via_form_main_audits where fvf_main_form_id = mfvf.fvf_main_form_id and deleted_at = '0000-00-00 00:00:00') as total_main_audit FROM form_via_form_sub_forms as sfvf join form_via_form_main_forms as mfvf on mfvf.fvf_main_form_id = sfvf.fvf_main_form_id where sfvf.module_id = ".$this->dashboardSqlIds($post['module_id'])." and mfvf.module_id = ".$this->dashboardSqlIds($post['module_id'])." and sfvf.deleted_at = '0000-00-00 00:00:00' group by sfvf.fvf_sub_form_id having total_main_audit > 0 and total_main_audit > total_sub_audit;";
        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            return $result->result();
        }else{
            return false;
        }
    }
    public function getMainFormAuditList($array_arg = array()){
        // echo "<pre>";print_r($array_arg);exit();
        $sql = "select ans.*,ma.user_id,ma.resource_id from form_via_form_main_audit_answers as ans join form_via_form_main_audits as ma on ma.fvf_main_audit_id = ans.fvf_main_audit_id join form_via_form_main_fields as field on field.fvf_main_field_id = ans.fvf_main_field_id where ans.fvf_main_form_id = ".$this->dashboardSqlIds($array_arg['fvf_main_form_id'])." and ma.fvf_main_audit_id not in (select fvf_main_audit_id from form_via_form_sub_audits where fvf_sub_form_id = ".$this->dashboardSqlIds($array_arg['fvf_sub_form_id'])." and module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." and deleted_at = '0000-00-00 00:00:00') and ma.deleted_at = '0000-00-00 00:00:00' and ma.module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." group by ans.fvf_main_audit_id order by ans.created_at desc;";


        $res = $this->db->query($sql);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }   
    }
    public function getPoNumberList($fvf_main_form_id = 0){
        $this->db->select("*");
        $this->db->where("fvf_main_field_name","PO Number");
        $this->db->where("fvf_main_field_type","Api");
        $this->db->where("fvf_main_form_id",$fvf_main_form_id);
        $res = $this->db->get($this->table_form_via_form_main_audit_answers);
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }
    public function getPartyName($company_id = 0,$po_number = 0){
        $party_name = "";
        $servername = THIRD_PARTY_SERVER;
        $database = THIRD_PARTY_DB;
        $username = THIRD_PARTY_USER;
        $password = THIRD_PARTY_PASSWORD;
        $conn = new mysqli($servername, $username, $password, $database);
        if ($conn->connect_error) {
            return false;
        }
        else
        {
            $sql = "SELECT * FROM po_details_2020 WHERE company_id = ".$company_id." AND PoNo = ".$po_number." UNION ALL SELECT * FROM po_details_2021 WHERE company_id = ".$company_id." AND PoNo = ".$po_number."";
            if ($row_result = $conn -> query($sql)) {
                $dataArray = $row_result -> fetch_row();
                $party_name = !empty($dataArray[4]) ? $dataArray[4] : '';
                $row_result -> free_result();
            }
            $conn -> close();
        }
        return $party_name;
    }
     public function getMainAuditDataReport($fvf_main_audit_id)
    {
        $this->db->select('fa.fvf_main_audit_id,fa.fvf_main_form_id,fa.created_at,fvf.fvf_main_form_name,fvf.view_score_form,CONCAT(ur.firstname," ",ur.lastname) audited_by')
            ->from($this->table_form_via_form_main_audits." fa")
            ->join($this->table_form_via_form_main_forms." fvf", 'fa.fvf_main_form_id = fvf.fvf_main_form_id')
            ->join("users ur", 'fa.user_id = ur.user_id')
            ->where("fa.fvf_main_audit_id",$fvf_main_audit_id);
        $this->db->group_by("fa.fvf_main_audit_id");
        $res = $this->db->get($this->table_form_via_form_main_audits);
        if ($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return "";
        }
    }
    
    public function getMainFormDataReport($array_arg)
    {
        $this->db->select("fvf_section_name,fvf_main_field_id,fvf_main_field_name,fvf_main_field_type,answer,answer_image,is_nc_marked,nc_remark");
        $res = $this->db->get_where($this->table_form_via_form_main_audit_answers, $array_arg);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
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
        // $this->table_form_via_form_sub_audits
        $res = $this->db->get();

        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }
    public function mtbfAdvancedAuditsMtbf($array_arg){
        $this->db->select("fvf_main_audit_id,created_at,fvf_main_form_id");
        // $this->db->where("fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $this->db->where("module_id",$array_arg['module_id']);
        $this->db->where("resource_id",$array_arg['resource_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE is_nc_marked = 1 AND task_status = 2 AND deleted_at = '0000-00-00 00:00:00' AND task_completion_at IS NOT NULL)");
        if($array_arg['start_date'] && $array_arg['end_date']){
            $this->db->where("(DATE(created_at) BETWEEN ".$this->dashboardSqlText($array_arg['start_date'])." AND ".$this->dashboardSqlText($array_arg['end_date']).")");
        }else if(isset($array_arg['month']) && $array_arg['month'] != '' && isset($array_arg['year']) && $array_arg['year'] != ''){
            $this->db->where("MONTH(created_at)",$array_arg['month']);
            $this->db->where("YEAR(created_at)",$array_arg['year']);
        }else{
            $month = date('m');
            $year = date('Y');
            $this->db->where("MONTH(created_at)",$month);
            $this->db->where("YEAR(created_at)",$year);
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
                $lastclosedNc = $this->closureTimeReportLastClosedNC($array_nc);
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
            // echo "<pre>";print_r($data_array);exit();
            // $data_array['avg']->avg_value = false;
            if($avg_array){
                $data_array['avg']['avg_value'] = number_format(array_sum($avg_array) / count($avg_array),2);
            }
            
            return $data_array;

        }else{
            return array();
        }
    }
    public function mtbfAdvancedMachines($array_arg){
        $date_check = "";
        if($array_arg['start_date'] && $array_arg['end_date']) { 
            $date_check .= " AND (DATE(created_at) BETWEEN ".$this->dashboardSqlText($array_arg['start_date'])." AND ".$this->dashboardSqlText($array_arg['end_date']).")";
        }else if(isset($array_arg['month']) && $array_arg['month'] != '' && isset($array_arg['year']) && $array_arg['year'] != ''){
            $date_check .= " AND (MONTH(created_at) = ".$this->dashboardSqlText($array_arg['month'])." AND YEAR(created_at) = ".$this->dashboardSqlText($array_arg['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $date_check .= " AND (MONTH(created_at) = ".$this->dashboardSqlText($month)." AND YEAR(created_at) = ".$this->dashboardSqlText($year).") ";
        }

        $this->db->select("location_id as machine_id,location_name as machine_name");
        $this->db->where("location_id IN (SELECT resource_id FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00' ".$date_check." AND module_id = ".$this->dashboardSqlText($array_arg['module_id'])." AND fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE is_nc_marked = 1 AND task_status = 2 AND deleted_at = '0000-00-00 00:00:00' AND task_completion_at IS NOT NULL))");
        $this->db->where("company_id",$array_arg['company_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("locations");
        // echo $this->db->last_query();exit();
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
        if($array_arg['start_date'] && $array_arg['end_date']){
            $this->db->where("(DATE(task_completion_at) BETWEEN ".$this->dashboardSqlText($array_arg['start_date'])." AND ".$this->dashboardSqlText($array_arg['end_date']).")");
        }else if(isset($array_arg['month']) && $array_arg['month'] != '' && isset($array_arg['year']) && $array_arg['year'] != ''){
            $this->db->where("MONTH(task_completion_at)",$array_arg['month']);
            $this->db->where("YEAR(task_completion_at)",$array_arg['year']);
        }else{
            $month = date('m');
            $year = date('Y');
            $this->db->where("MONTH(task_completion_at)",$month);
            $this->db->where("YEAR(task_completion_at)",$year);
        }
        $this->db->limit(1,0);
        $res = $this->db->get("form_via_form_main_audit_answers");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }
    public function getMachineLastRow($module_id = 0){
        $this->db->where("module_id",$module_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("hours_id","desc");
        // $this->db->limit(1);
        $res = $this->db->get("machine_planned_hours");
        if ($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return array();
        }   
    }
    public function getOptionAuditCount($post = array()){
        $sql = "SELECT kpi.fvf_main_field_option_id,kpi.kpi_label as div_display_label,kpi.module_id,'' as link_report,(select count(ans.fvf_main_ans_id) from form_via_form_main_audit_answers as ans where ans.fvf_main_field_option_id = kpi.fvf_main_field_option_id and ans.deleted_at = '0000-00-00 00:00:00'"; 
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(ans.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(ans.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(ans.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(ans.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(ans.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $sql .= ") as total_audit FROM tbl_option_kpi_label as kpi where kpi.kpi_status = '1' and kpi.kpi_type = 'mainform' and kpi.deleted_at = '0000-00-00 00:00:00' and kpi.module_id = ".$this->dashboardSqlIds($post['module_id'])." order by kpi.kpi_order asc";
        $res = $this->db->query($sql);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function getOptionAuditSubCount($post = array()){
        $sql = "SELECT kpi.fvf_main_field_option_id,kpi.kpi_label as div_display_label,kpi.module_id,'' as link_report,(select count(ans.fvf_sub_ans_id) from form_via_form_sub_audit_answers as ans where ans.fvf_sub_field_option_id = kpi.fvf_sub_field_option_id and ans.deleted_at = '0000-00-00 00:00:00'"; 
        if(isset($post['start_date']) && $post['start_date'] != '' && isset($post['end_date']) && $post['end_date'] != ''){
            $sql .= " AND (DATE(ans.created_at) BETWEEN ".$this->dashboardSqlText($post['start_date'])." AND ".$this->dashboardSqlText($post['end_date']).") ";
        }else if(isset($post['month']) && $post['month'] != '' && isset($post['year']) && $post['year'] != ''){
            $sql .= " AND (MONTH(ans.created_at) = ".$this->dashboardSqlText($post['month'])." AND YEAR(ans.created_at) = ".$this->dashboardSqlText($post['year']).") ";
        }else{
            $month = date('m');
            $year = date('Y');
            $sql .= " AND (MONTH(ans.created_at) = ".$this->dashboardSqlText($month)." AND YEAR(ans.created_at) = ".$this->dashboardSqlText($year).") ";
        }
        $sql .= ") as total_audit FROM tbl_option_kpi_label as kpi where kpi.kpi_status = '1' and kpi.kpi_type = 'subform' and kpi.deleted_at = '0000-00-00 00:00:00' and kpi.module_id = ".$this->dashboardSqlIds($post['module_id'])." order by kpi.kpi_order asc";
        $res = $this->db->query($sql);
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function getUserModule($company_id = 0,$user_type = ""){

        if(!empty($user_type) && $user_type != ""){
            $sql = "SELECT u.user_id,u.email,u.firstname,u.lastname,u.user_modules,u.Authorization,u.is_email_notification FROM users as u where u.company_id = ".$company_id." and (u.user_role = '5' OR u.user_role = '3') and u.deleted_at = '0000-00-00 00:00:00'";
        }else{
            $sql = "SELECT u.user_id,u.email,u.firstname,u.lastname,u.user_modules,u.Authorization,u.is_email_notification FROM users as u where u.company_id = ".$company_id." and u.user_role = '5' and u.deleted_at = '0000-00-00 00:00:00'";
        }



        $res = $this->db->query($sql);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    /* Kiran work for count api 02-08-2021 */
    public function countApiTotalAudit($array_arg){
        $this->db->where("module_id",$array_arg['module_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        if(!$array_arg['is_admin']){ 
            $this->db->where("user_id",$array_arg['user_id']); 
        }
        $this->db->from('form_via_form_main_audits');
        return $total_submission = $this->db->count_all_results();
    }
    public function countApiTask($array_arg){
        
        $usercheck = "";
        if(!$array_arg['is_admin']){ 
            $usercheck = " AND user_id = ".$this->dashboardSqlText($array_arg['user_id'])."";
        }
        $module_check = "";
        if($array_arg['module_id']){
            $module_check = " AND module_id = ".$this->dashboardSqlText($array_arg['module_id'])."";
        }

        $this->db->where("fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE 1=1 ".$module_check." ".$usercheck." AND deleted_at = '0000-00-00 00:00:00')");
        
        $this->db->where("is_nc_marked",1);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        
        if($array_arg['task_type'] == "open"){
            $this->db->where("task_status !=",2);
        }
        if($array_arg['task_type'] == "closed"){
            $this->db->where("task_status",2);
        }
        
        if($array_arg['taskto'] == "tome"){
            $this->db->where("(task_responsibility_id = ".$this->dashboardSqlIds($array_arg['user_id'])." OR FIND_IN_SET(".$this->dashboardSqlText($array_arg['user_id']).", workflow_userids)) !=",0);
        }

        $this->db->from('form_via_form_main_audit_answers');
        return $total_task = $this->db->count_all_results();
    }
    public function getHiraChecksheet($module_id){
        $this->db->select("*");
        $this->db->from("form_via_form_main_forms");
        $this->db->where("module_id",$module_id);
        $this->db->where("is_hira_checksheet","1");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get();
        if($res->num_rows() > 0){
            return $res->row();
        }else{
            return false;
        }
    }
    public function getAreaListModuleWise($module_id){

        $result = $this->db->query("SELECT * FROM departments where find_in_set(".$module_id.",area_modules) and deleted_at = '0000-00-00 00:00:00'");
        if($result->num_rows() > 0){
            return $result->result();
        }else{
            return false;
        }
    }

    public function getAreaSceduleCount($array_arg){

        if(!empty($array_arg['start_date']) && !empty($array_arg['end_date'])){
            $fromdate = date("Y-m-d",strtotime($array_arg['start_date']));
            $todate = date("Y-m-d",strtotime($array_arg['end_date']));
        }else if(!empty($array_arg['month']) && !empty($array_arg['year'])){
            $startmonth = $array_arg['year'].'-'.$array_arg['month']."-01";
            $fromdate = date("Y-m-d",strtotime($startmonth));
            $todate = date("Y-m-t",strtotime($startmonth));
        }else{
            $current_date = date('Y-m-d');
            $fromdate = date("Y-m-01",strtotime($current_date));
            $todate = date("Y-m-t",strtotime($current_date));
        }

        $sql = "";
        if(isset($fromdate) && $fromdate != '' && isset($todate) && $todate != ''){
            // $sql .= " AND (DATE(fvf_schedule_startdate) BETWEEN ".$this->dashboardSqlText($fromdate)." AND ".$this->dashboardSqlText($todate).") ";
            $sql .= " AND (date(fs.fvf_schedule_startdate) >= ".$this->dashboardSqlText($fromdate)." and date(fs.fvf_schedule_startdate) <= ".$this->dashboardSqlText($todate)." ) ";
        }
        $res = $this->db->query("select fs.* from form_via_form_schedules as fs join form_via_form_main_forms as mf on mf.fvf_main_form_id = fs.fvf_main_form_id where fs.module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." and fs.company_id = ".$this->dashboardSqlIds($array_arg['company_id'])." ".$sql." and fs.deleted_at = '0000-00-00 00:00:00' and mf.deleted_at='0000-00-00 00:00:00' group by fs.fvf_main_form_id,fs.area_id");
        // echo $this->db->last_query();exit();
        if($res->num_rows() > 0){
            return $res->num_rows();
        }else{
            return false;
        }
    }
    public function areaAcutalAudit($array_arg){

        if(!empty($array_arg['start_date']) && !empty($array_arg['end_date'])){
            $fromdate = date("Y-m-d",strtotime($array_arg['start_date']));
            $todate = date("Y-m-d",strtotime($array_arg['end_date']));
        }else if(!empty($array_arg['month']) && !empty($array_arg['year'])){
            $startmonth = $array_arg['year'].'-'.$array_arg['month']."-01";
            $fromdate = date("Y-m-d",strtotime($startmonth));
            $todate = date("Y-m-t",strtotime($startmonth));
        }else{
            $current_date = date('Y-m-d');
            $fromdate = date("Y-m-01",strtotime($current_date));
            $todate = date("Y-m-t",strtotime($current_date));
        }

        $main_fvf = $this->db->query("select fs.fvf_main_form_id from form_via_form_schedules as fs where fs.deleted_at = '0000-00-00 00:00:00' and fs.module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." and fs.company_id = ".$this->dashboardSqlIds($array_arg['company_id'])." and (date(fs.fvf_schedule_startdate) >= ".$this->dashboardSqlText($fromdate)." and date(fs.fvf_schedule_startdate) <= ".$this->dashboardSqlText($todate)." ) group by fs.fvf_main_form_id");

        $fvf_ids = $main_fvf->num_rows() > 0 ? $main_fvf->result() : 0;
        $mainformIds = array();
        if(!empty($fvf_ids)){
            foreach ($fvf_ids as $key => $fvf_id) {
                $mainformIds[] = $fvf_id->fvf_main_form_id;
            }
        }
        if(!empty($mainformIds)){
            $fvf_main_form_id = str_replace("'", "",implode(',',$mainformIds));
        }else{
            $fvf_main_form_id = 0;
        }
        $where_conditon = " fvf_main_form_id IN(".$this->dashboardSqlIds($fvf_main_form_id).") ";
        $this->db->where($where_conditon);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        if(isset($fromdate) && $fromdate != '' && isset($todate) && $todate != ''){
            $this->db->where("(DATE(created_at) BETWEEN ".$this->dashboardSqlText($fromdate)." AND ".$this->dashboardSqlText($todate).")");
         }
        $res = $this->db->get("form_via_form_main_audits");
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0){
            return $res->num_rows();
        }else{
            return 0;
        }

        // $sql = "";
        // if(isset($fromdate) && $fromdate != '' && isset($todate) && $todate != ''){
        //     // $sql .= " AND (DATE(fvf_schedule_startdate) BETWEEN ".$this->dashboardSqlText($fromdate)." AND ".$this->dashboardSqlText($todate).") ";
        //     $sql .= " AND (date(fvf_schedule_startdate) >= ".$this->dashboardSqlText($fromdate)." and date(fvf_schedule_startdate) <= ".$this->dashboardSqlText($todate)." ) ";
        // }
        // $res = $this->db->query("select * from form_via_form_schedules where module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." and company_id = ".$this->dashboardSqlIds($array_arg['company_id'])." ".$sql." and deleted_at = '0000-00-00 00:00:00' group by fvf_main_form_id,area_id");
        // // echo $this->db->last_query();exit();
        // if($res->num_rows() > 0){
        //     return $res->num_rows();
        // }else{
        //     return false;
        // }
    }
    public function getResourceSceduleCount($array_arg){

        if(!empty($array_arg['start_date']) && !empty($array_arg['end_date'])){
            $fromdate = date("Y-m-d",strtotime($array_arg['start_date']));
            $todate = date("Y-m-d",strtotime($array_arg['end_date']));
        }else if(!empty($array_arg['month']) && !empty($array_arg['year'])){
            $startmonth = $array_arg['year'].'-'.$array_arg['month']."-01";
            $fromdate = date("Y-m-d",strtotime($startmonth));
            $todate = date("Y-m-t",strtotime($startmonth));
        }else{
            $current_date = date('Y-m-d');
            $fromdate = date("Y-m-01",strtotime($current_date));
            $todate = date("Y-m-t",strtotime($current_date));
        }

        $sql = "";
        if(isset($fromdate) && $fromdate != '' && isset($todate) && $todate != ''){
            // $sql .= " AND (DATE(fvf_schedule_startdate) BETWEEN ".$this->dashboardSqlText($fromdate)." AND ".$this->dashboardSqlText($todate).") ";
            $sql .= " AND (date(fvf_schedule_startdate) >= ".$this->dashboardSqlText($fromdate)." and date(fvf_schedule_startdate) <= ".$this->dashboardSqlText($todate)." ) ";
        }
        $res = $this->db->query("select * from form_via_form_schedules where module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." and company_id = ".$this->dashboardSqlIds($array_arg['company_id'])." ".$sql." and deleted_at = '0000-00-00 00:00:00' group by fvf_main_form_id,area_id,resource_id");
        // echo $this->db->last_query();exit();
        if($res->num_rows() > 0){
            return $res->num_rows();
        }else{
            return false;
        }
    }
    public function resourceActualAudit($array_arg = array()){

        if(!empty($array_arg['start_date']) && !empty($array_arg['end_date'])){
            $fromdate = date("Y-m-d",strtotime($array_arg['start_date']));
            $todate = date("Y-m-d",strtotime($array_arg['end_date']));
        }else if(!empty($array_arg['month']) && !empty($array_arg['year'])){
            $startmonth = $array_arg['year'].'-'.$array_arg['month']."-01";
            $fromdate = date("Y-m-d",strtotime($startmonth));
            $todate = date("Y-m-t",strtotime($startmonth));
        }else{
            $current_date = date('Y-m-d');
            $fromdate = date("Y-m-01",strtotime($current_date));
            $todate = date("Y-m-t",strtotime($current_date));
        }
        $main_fvf = $this->db->query("select fs.fvf_main_form_id from form_via_form_schedules as fs where fs.deleted_at = '0000-00-00 00:00:00' and fs.module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." and fs.company_id = ".$this->dashboardSqlIds($array_arg['company_id'])." and (date(fs.fvf_schedule_startdate) >= ".$this->dashboardSqlText($fromdate)." and date(fs.fvf_schedule_startdate) <= ".$this->dashboardSqlText($todate)." ) group by fs.fvf_main_form_id");
        // echo $this->db->last_query();exit();
        $fvf_ids = $main_fvf->num_rows() > 0 ? $main_fvf->result() : 0;
        $mainformIds = array();
        if(!empty($fvf_ids)){
            foreach ($fvf_ids as $key => $fvf_id) {
                $mainformIds[] = $fvf_id->fvf_main_form_id;
            }
        }
        if(!empty($mainformIds)){
            $fvf_main_form_id = str_replace("'", "",implode(',',$mainformIds));
        }else{
            $fvf_main_form_id = 0;
        }
        $where_conditon = " fvf_main_form_id IN(".$this->dashboardSqlIds($fvf_main_form_id).") ";
        $this->db->where($where_conditon);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("(DATE(created_at) BETWEEN ".$this->dashboardSqlText($fromdate)." AND ".$this->dashboardSqlText($todate).")");
        $res = $this->db->get("form_via_form_main_audits");
        if ($res->num_rows() > 0){
            return $res->num_rows();
        }else{
            return 0;
        }
    }
    public function getEsgCompliedAudits($arg){
        $data = array();
        $data_answers = array();
        $question = !empty($arg['question_list']) ? $arg['question_list'] : '';
        if(!empty($question)){
            $return_data = (object) array("section"=>$question);
            $ans_object = array();
            foreach($arg['months'] as $mkey => $month):
                
                if($arg['type'] == 'ytd'){

                    $audit_query = $this->db->query("SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE fvf_main_form_id = '".$arg['form_id']."' AND (DATE_FORMAT(created_at, '%m-%y') = '".$mkey."') AND deleted_at = '0000-00-00 00:00:00' ORDER BY created_at DESC LIMIT 1");
                    $audit_data = $audit_query->row();

                    if(!$audit_data){
                        $ans_object[] = (object) array("answer"=>"","month_year"=>$month,"question_id"=>$question->question_id);
                        continue;
                    }

                    $ans_res = $this->db->query("SELECT fvf_main_ans_id,answer,fvf_main_field_id FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = '".$audit_data->fvf_main_audit_id."' AND fvf_main_field_id = '".$question->question_id."' AND deleted_at = '0000-00-00 00:00:00'");
                    $ans_data = $ans_res->row();
                    $ans_data->month_year = $month;

                }

                if($arg['type'] == 'yoy'){
                    
                    $year_ex = explode('-',$mkey);
                    $year_ex[0] = $year_ex[0]."-04-01";
                    $year_ex[1] = $year_ex[1]."-03-31";

                    $audit_check = " AND fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE ( DATE(created_at) >= '".$year_ex[0]."' AND DATE(created_at) <= '".$year_ex[1]."' )  AND fvf_main_form_id = '".$arg['form_id']."' AND deleted_at = '0000-00-00 00:00:00' )";

                    $ans_res = $this->db->query("SELECT fvf_main_ans_id,SUM(answer) as answer,fvf_main_field_id,fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE fvf_main_field_id = '".$question->question_id."' ".$audit_check." AND deleted_at = '0000-00-00 00:00:00' ORDER BY created_at DESC");
                    $ans_data = $ans_res->row();
                    $ans_data->month_year = $month;
                    if(!$ans_data && !$question->is_hide_question){
                        $ans_object[] = (object) array("answer"=>"","month_year"=>$month,"question_id"=>$question->question_id);
                        continue;
                    }

                    $audit_data = (object) array("fvf_main_audit_id"=>$ans_data->fvf_main_audit_id);

                    if($question->is_hide_question){
                        $audit_query = $this->db->query("SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE fvf_main_form_id = '".$arg['form_id']."' AND ( DATE(created_at) >= '".$year_ex[0]."' AND DATE(created_at) <= '".$year_ex[1]."' ) AND deleted_at = '0000-00-00 00:00:00'");
                        $audit_data = $audit_query->row();
                        if(!$audit_data){
                            $ans_object[] = (object) array("answer"=>"","question_id"=>$question->question_id);
                            continue;
                        }
                        $ans_data = (object) array("answer"=>"","month_year"=>$month,"question_id"=>$question->question_id.$audit_data->fvf_main_audit_id);
                    }

                }
                $esg_answer_formula_new = $question->esg_answer_formula;

                if($esg_answer_formula_new){
                        
                    $pttn='@([()-/+\*])@';
                    $formula_split=preg_split( $pttn, preg_replace( '@\s@', '', $esg_answer_formula_new ), -1, PREG_SPLIT_DELIM_CAPTURE );
                    foreach($formula_split as $fsplit){
                        if(strpos($fsplit, "}") !=false){
                            $fsplit_1 = preg_replace("@([{}])@","",$fsplit);
                            $matched_key = array_search($fsplit_1.$audit_data->fvf_main_audit_id, array_column($data_answers, 'question_id'));
                            $fsplit_new = $data_answers[$matched_key]->answer ?? 0;

                            if($question->is_hide_question && $fsplit_1){
                                $res_ans = $this->db->query("SELECT sum(answer) as answer FROM form_via_form_main_audit_answers WHERE fvf_main_field_id = ".$fsplit_1." AND deleted_at ='0000:00:00 00:00:00' ".$audit_check." ")->row();
                                $fsplit_new = $res_ans->answer ?? 0;
                            }
                            $fsplit_new = $fsplit_new == 'NA' ? 0 : $fsplit_new;
                            if($fsplit_1 == $question->question_id){
                                $fsplit_new = $ans_data->answer;
                            }
                            $esg_answer_formula_new = str_replace($fsplit,$fsplit_new,$esg_answer_formula_new);
                        }
                    }

                    //library created for string calculation
                    if($esg_answer_formula_new):
                        try {
                            $mathCls = new Math();
                            $answer_new = $mathCls->evaluate($esg_answer_formula_new);
                            if(is_nan($answer_new) != true && is_infinite($answer_new) !=true){
                                $ans_data->answer =  $answer_new;
                            }else{
                                $ans_data->answer = "";
                            }
                        }catch (Exception $e) {
                            //print error here
                            $ans_data->answer = "";
                        }catch (Error $e) {
                            $ans_data->answer = "";
                        }
                    endif;
                }
                if($ans_data->answer || $ans_data->answer == 0){
                    $ans_data->answer = is_float($ans_data->answer) ? number_format($ans_data->answer,2,'.', '') : round($ans_data->answer);
                }else{
                    $ans_data->answer = "-";
                }
                // echo "<pre>";print_r($ans_data);exit();
                // $store_arr = (object) array("answer"=>$ans_data->answer,"month_year"=>$ans_data->month_year,"question_id"=>$question->fvf_main_field_id.$audit_data->fvf_main_audit_id);
                // $ans_object[] = $store_arr;
                // $data_answers[] = $store_arr;

                $store_arr = (object) array("answer"=>$ans_data->answer,"month_year"=>$ans_data->month_year,"question_id"=>$question->question_id.$audit_data->fvf_main_audit_id);
                $ans_object[] = $store_arr;
                $data_answers[] = $store_arr;
                
            endforeach;
            $question->ans_object = $ans_object;

            $data = $question;
        }
        return $data;
    }

    public function getEsgCompliedReportAudits_new($arg){
        
        $section_questions = $arg['rpt_clms'];

        $data = array();

        $data_answers = array();

        foreach($section_questions as $section):

            $return_data = (object) array("section"=>$section);

            foreach($section->questions as $question):
                // if($question->question_id == 48331) :
                    $ans_object = array();

                    foreach($arg['months'] as $mkey => $month):
                        
                        if($arg['type'] == 'ytd'){

                            $audit_query = $this->db->query("SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE fvf_main_form_id = '".$arg['form_id']."' AND (DATE_FORMAT(created_at, '%m-%y') = '".$mkey."') AND deleted_at = '0000-00-00 00:00:00' ORDER BY created_at DESC LIMIT 1");
                            $audit_data = $audit_query->row();

                            if(!$audit_data){
                                $ans_object[] = (object) array("answer"=>"-","month_year"=>$month,"question_id"=>$question->question_id);
                                continue;
                            }

                            $ans_res = $this->db->query("SELECT fvf_main_ans_id,answer,fvf_main_field_id FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = '".$audit_data->fvf_main_audit_id."' AND fvf_main_field_id = '".$question->question_id."' AND deleted_at = '0000-00-00 00:00:00'");
                            $ans_data = $ans_res->row();
                            $ans_data->month_year = $month;
                        }

                        if($arg['type'] == 'yoy'){
                            
                            $year_ex = explode('-',$mkey);
                            $year_ex[0] = $year_ex[0]."-04-01";
                            $year_ex[1] = $year_ex[1]."-03-31";

                            $audit_check = " AND fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE ( DATE(created_at) >= '".$year_ex[0]."' AND DATE(created_at) <= '".$year_ex[1]."' )  AND fvf_main_form_id = '".$arg['form_id']."' AND deleted_at = '0000-00-00 00:00:00' )";

                            $ans_res = $this->db->query("SELECT fvf_main_ans_id,SUM(answer) as answer,fvf_main_field_id,fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE fvf_main_field_id = '".$question->question_id."' ".$audit_check." AND deleted_at = '0000-00-00 00:00:00' ORDER BY created_at DESC");
                            $ans_data = $ans_res->row();
                            $ans_data->month_year = $month;
                            if(!$ans_data && !$question->is_hide_question){
                                $ans_object[] = (object) array("answer"=>"-","month_year"=>$month,"question_id"=>$question->question_id);
                                continue;
                            }

                            $audit_data = (object) array("fvf_main_audit_id"=>$ans_data->fvf_main_audit_id);

                            if($question->is_hide_question){
                                $audit_query = $this->db->query("SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE fvf_main_form_id = '".$arg['form_id']."' AND ( DATE(created_at) >= '".$year_ex[0]."' AND DATE(created_at) <= '".$year_ex[1]."' ) AND deleted_at = '0000-00-00 00:00:00'");
                                $audit_data = $audit_query->row();
                                if(!$audit_data){
                                    $ans_object[] = (object) array("answer"=>"-","question_id"=>$question->question_id);
                                    continue;
                                }
                                $ans_data = (object) array("answer"=>"","month_year"=>$month,"question_id"=>$question->question_id.$audit_data->fvf_main_audit_id);
                            }
                        }

                        $esg_answer_formula_new = $question->esg_answer_formula;

                        if($esg_answer_formula_new){
                            
                            $pttn='@([()-/+\*])@';
                            $formula_split=preg_split( $pttn, preg_replace( '@\s@', '', $esg_answer_formula_new ), -1, PREG_SPLIT_DELIM_CAPTURE );
                            foreach($formula_split as $fsplit){
                                if(strpos($fsplit, "}") !=false){
                                    $fsplit_1 = preg_replace("@([{}])@","",$fsplit);
                                    $matched_key = array_search($fsplit_1.$audit_data->fvf_main_audit_id, array_column($data_answers, 'question_id'));
                                    $fsplit_new = $data_answers[$matched_key]->answer ?? 0;
                                    $fsplit_new = $fsplit_new == 'NA' ? 0 : $fsplit_new;
                                    if($fsplit_1 == $question->question_id){
                                        $fsplit_new = $ans_data->answer;
                                    }
                                    $esg_answer_formula_new = str_replace($fsplit,$fsplit_new,$esg_answer_formula_new);
                                }
                            }

                            //library created for string calculation
                            if($esg_answer_formula_new):
                                try {
                                    $mathCls = new Math();
                                    $answer_new = $mathCls->evaluate($esg_answer_formula_new);
                                    if(is_nan($answer_new) != true && is_infinite($answer_new) !=true){
                                        $ans_data->answer =  $answer_new;
                                    }else{
                                        $ans_data->answer = "";
                                    }
                                }catch (Exception $e) {
                                    //print error here
                                    $ans_data->answer = "";
                                }catch (Error $e) {
                                    $ans_data->answer = "";
                                }
                            endif;
                        }

                        //$ans_data->answer =  ($ans_data->answer || $ans_data->answer == 0) ? number_format($ans_data->answer,2,'.', '') : "-";

                        if($ans_data->answer || $ans_data->answer == 0){
                            $ans_data->answer = is_float($ans_data->answer) ? number_format($ans_data->answer,2,'.', '') : round($ans_data->answer);
                        }else{
                            $ans_data->answer = "-";
                        }
                        $store_arr = (object) array("answer"=>$ans_data->answer,"month_year"=>$ans_data->month_year,"question_id"=>$question->question_id.$audit_data->fvf_main_audit_id);
                        $ans_object[] = $store_arr;
                        $data_answers[] = $store_arr;
                        
                    endforeach;
                    // 4833112577
                    
                    $question->ans_object = $ans_object;

                // endif;
            endforeach;

            $data[] = $return_data;

        endforeach;
        
        /*echo "<pre>";
        print_r($data_answers);
        print_r($data);die();*/

        return $data;
    }

    public function getAuditSiteList($module_id,$company_id){
        $res = $this->db->query("SELECT st.* FROM sites AS st JOIN form_via_form_main_audits AS ad ON ad.site_id = st.site_id WHERE st.company_id = ".$company_id." AND st.deleted_at = '0000-00-00 00:00:00' AND ad.deleted_at = '0000-00-00 00:00:00' AND ad.module_id = ".$module_id." GROUP BY st.site_id");
        //  
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    public function getAuditPlantList($site_id,$module_id){
        $res = $this->db->query("SELECT pl.* FROM plants AS pl JOIN form_via_form_main_audits  AS ad ON ad.plant_id = pl.plant_id WHERE pl.site_id = ".$site_id." AND ad.module_id = ".$module_id." AND pl.deleted_at = '0000-00-00 00:00:00' AND ad.deleted_at = '0000-00-00 00:00:00' GROUP BY pl.plant_id");
        // AND ad.module_id = ".$module_id."
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    public function getAuditAreaList($plant_id,$module_id){
        $res = $this->db->query("SELECT dt.* FROM departments AS dt JOIN form_via_form_main_audits AS ad ON ad.area_id = dt.department_id WHERE dt.plant_id = ".$plant_id." AND dt.deleted_at = '0000-00-00 00:00:00' AND ad.deleted_at = '0000-00-00 00:00:00' AND ad.module_id = ".$module_id." GROUP BY dt.department_id;");
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    public function getAuditLocationList($department_id,$module_id){
        $res = $this->db->query("SELECT ls.* FROM locations AS ls JOIN form_via_form_main_audits AS ad ON ad.resource_id = ls.location_id WHERE ls.department_id = ".$department_id." AND ls.deleted_at = '0000-00-00 00:00:00' AND ad.deleted_at = '0000-00-00 00:00:00' AND ad.module_id = ".$module_id." GROUP BY ls.location_id;");
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    public function gettotalAuditSumitted($array_arg = array()){
        $where_arr = "";
        if(!empty($array_arg['site_id']) && $array_arg['site_id'] > 0 ){
            $where_arr = " AND fa.site_id = ".$this->dashboardSqlIds($array_arg['site_id']);
        } 
        if(!empty($array_arg['plant_id']) && $array_arg['plant_id'] > 0 ){
            $where_arr .= " AND fa.plant_id = ".$this->dashboardSqlIds($array_arg['plant_id']);
        } 
        if(!empty($array_arg['area_id']) && $array_arg['area_id'] > 0 ){
            $where_arr .= " AND fa.area_id = ".$this->dashboardSqlIds($array_arg['area_id']);
        } 
        if(!empty($array_arg['resource_id']) && $array_arg['resource_id'] > 0 ){
            $where_arr .= " AND fa.resource_id = ".$this->dashboardSqlIds($array_arg['resource_id']);
        } 
        if(!empty($array_arg['sub_resource_id']) && $array_arg['sub_resource_id'] > 0 ){
            $where_arr .= " AND fa.subresource_id = ".$this->dashboardSqlIds($array_arg['sub_resource_id']);
        } 
        if(!empty($array_arg['fromdate']) && !empty($array_arg['todate'])){
            $fromdate = date('Y-m-d',strtotime($array_arg['fromdate'].'-01'));
            $todate = date("Y-m-t", strtotime($array_arg['todate'].'-01'));

        }else{
            $month = date('m');
            $year = date('Y');
            $starttime = '01-'.$month.'-'.$year;
            $fromdate = date('Y-m-d',strtotime($starttime));
            $todate = date("Y-m-t", strtotime($starttime));
        }
       

        $sql = "SELECT fa.user_id, fa.fvf_main_audit_id, fa.fvf_main_form_id, fa.created_at, fvf.fvf_main_form_name,fa.approve_status, (CASE WHEN fa.approve_status = 0 THEN 'Pending' WHEN fa.approve_status = 1 THEN 'Approved' ELSE 'Rejected' END) as approve_status_name, fa.approver_remark, (SELECT answer FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = fa.fvf_main_audit_id AND fvf_main_field_id = fvf.fvf_form_main_question) as answer, fvf.approver_users, fvf.fvf_form_main_image_question, fa.is_draft_save FROM form_via_form_main_audits as fa JOIN form_via_form_main_forms fvf ON fa.fvf_main_form_id = fvf.fvf_main_form_id WHERE fa.module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." AND fa.deleted_at = '0000-00-00 00:00:00' " .$where_arr. " AND (DATE(fa.created_at) BETWEEN ".$this->dashboardSqlText($fromdate)." AND ".$this->dashboardSqlText($todate).") GROUP BY fa.fvf_main_audit_id ORDER BY fa.created_at DESC";

        $res = $this->db->query($sql);
        // echo $this->db->last_query();
        // exit();
        if ($res->num_rows() > 0){
            return $res->num_rows();
        }else{
            return array();
        }
    }
    public function schedulePlannedAudit($array_arg)
    {
        if(!empty($array_arg['fromdate']) && !empty($array_arg['todate'])){
            $fromdate = date('Y-m-d',strtotime($array_arg['fromdate'].'-01'));
            $todate = date("Y-m-t", strtotime($array_arg['todate'].'-01'));

        }else{
            $month = date('m');
            $year = date('Y');
            $starttime = '01-'.$month.'-'.$year;
            $fromdate = date('Y-m-d',strtotime($starttime));
            $todate = date("Y-m-t", strtotime($starttime));
        }

        $arr_arg = array(
            "module_id"=>$array_arg['module_id'],
            "company_id"=>$array_arg['company_id'],
            "fromdate"=>$fromdate,
            "todate"=>$todate
        );
        if(!empty($array_arg['site_id']) && $array_arg['site_id'] > 0 ){
            $arr_arg['site_id'] = $array_arg['site_id'];
        } 
        if(!empty($array_arg['plant_id']) && $array_arg['plant_id'] > 0 ){
            $arr_arg['plant_id'] = $array_arg['plant_id'];
        } 
        if(!empty($array_arg['area_id']) && $array_arg['area_id'] > 0 ){
            $arr_arg['area_id'] = $array_arg['area_id'];
        } 
        if(!empty($array_arg['resource_id']) && $array_arg['resource_id'] > 0 ){
            $arr_arg['resource_id'] = $array_arg['resource_id'];
        } 
        if(!empty($array_arg['sub_resource_id']) && $array_arg['sub_resource_id'] > 0 ){
            $arr_arg['sub_resource_id'] = $array_arg['sub_resource_id'];
        } 

        
        $planned_count = $this->userWisePlannedAuditCount($arr_arg);
        return $planned_count;

        // $dataList = array();
        // if(!empty($array_arg['fromdate']) && !empty($array_arg['todate'])){
        //     $fromdate = date('Y-m-d',strtotime($array_arg['fromdate'].'-01'));
        //     $todate = date("Y-m-t", strtotime($array_arg['todate'].'-01'));

        // }else{
        //     $month = date('m');
        //     $year = date('Y');
        //     $starttime = '01-'.$month.'-'.$year;
        //     $fromdate = date('Y-m-d',strtotime($starttime));
        //     $todate = date("Y-m-t", strtotime($starttime));
        // }

        // $this->db->select("fvf.fvf_main_form_id,fvf.fvf_main_form_name,fs.*");
        // $this->db->from("form_via_form_schedules fs");
        // $this->db->join($this->table_form_via_form_main_forms." fvf", 'fvf.fvf_main_form_id = fs.fvf_main_form_id');
        // $this->db->where("fs.module_id",$array_arg['module_id']);

        // if(!empty($array_arg['site_id']) && $array_arg['site_id'] > 0 ){
        //     $this->db->where("fs.site_id",$array_arg['site_id']);
        // } 
        // if(!empty($array_arg['plant_id']) && $array_arg['plant_id'] > 0 ){
        //     $this->db->where("fs.plant_id",$array_arg['plant_id']);
        // } 
        // if(!empty($array_arg['area_id']) && $array_arg['area_id'] > 0 ){
        //     $this->db->where("fs.area_id",$array_arg['area_id']);
        // } 
        // if(!empty($array_arg['resource_id']) && $array_arg['resource_id'] > 0 ){
        //     $this->db->where("fs.resource_id",$array_arg['resource_id']);
        // } 
        // if(!empty($array_arg['sub_resource_id']) && $array_arg['sub_resource_id'] > 0 ){
        //     $this->db->where("fs.subresource_id",$array_arg['sub_resource_id']);
        // } 

        // $this->db->where("(date(fs.fvf_schedule_startdate) >= ".$this->dashboardSqlText($fromdate)." AND date(fs.fvf_schedule_startdate) <= ".$this->dashboardSqlText($todate).")");
        // // $this->db->where("fs.fvf_schedule_frequency != ","Custom");
        // $this->db->where("fs.deleted_at","0000-00-00 00:00:00");
        // $this->db->where("fvf.deleted_at","0000-00-00 00:00:00");
        // $this->db->order_by("fs.created_at","desc");
        // $this->db->group_by("fvf.fvf_main_form_id");
        // $res = $this->db->get();
        // // echo $this->db->last_query();exit();
        // if ($res->num_rows() > 0){
        //     // return $res->num_rows();
        //     $dataList = $res->result();
        // }
        // if(!empty($dataList)){
        //     $scheduleList = array();
        //     $total_schedule_count = 0;
        //     foreach ($dataList as $key => $value) {
        //         $array_sd = array(
        //             "filter_start_date" => $fromdate,
        //             "filter_end_date" => $todate,
        //             "start_date"=>$value->fvf_schedule_startdate,
        //             "end_date"=>$value->fvf_schedule_enddate,
        //             "frequency"=>$value->fvf_schedule_frequency,
        //             "frequency_days"=>$value->fvf_schedule_frequency_days,
        //             "fvf_schedule_id"=>$value->fvf_schedule_id
        //         );
        //         $total_schedule = $this->totalScheduleBetweenDate($array_sd);
        //         $total_schedule_count = $total_schedule_count + $total_schedule;
        //     }
        //     return $total_schedule_count;
        // }else{
        //     return 0;
        // }
    }
    public function total_planned_machinewise($array_arg){
        // plant_audit_count
        if(!empty($array_arg['fromdate']) && !empty($array_arg['todate'])){
            $fromdate = date('Y-m-d',strtotime($array_arg['fromdate'].'-01'));
            $todate = date("Y-m-t", strtotime($array_arg['todate'].'-01'));

        }else{
            $month = date('m');
            $year = date('Y');
            $starttime = '01-'.$month.'-'.$year;
            $fromdate = date('Y-m-d',strtotime($starttime));
            $todate = date("Y-m-t", strtotime($starttime));
        }

        $arr_arg = array(
            "module_id"=>$array_arg['module_id'],
            "company_id"=>$array_arg['company_id'],
            "fromdate"=>$fromdate,
            "todate"=>$todate
        );
        if(!empty($array_arg['site_id']) && $array_arg['site_id'] > 0 ){
            $arr_arg['site_id'] = $array_arg['site_id'];
        } 
        if(!empty($array_arg['plant_id']) && $array_arg['plant_id'] > 0 ){
            $arr_arg['plant_id'] = $array_arg['plant_id'];
        } 
        if(!empty($array_arg['area_id']) && $array_arg['area_id'] > 0 ){
            $arr_arg['area_id'] = $array_arg['area_id'];
        } 
        
        $planned_count = $this->plant_audit_count($arr_arg);
        return $planned_count;
    }
    public function total_sumission_machinewise($array_arg = array()){
        $where_arr = "";
        if(!empty($array_arg['site_id']) && $array_arg['site_id'] > 0 ){
            $where_arr = " AND fa.site_id = ".$this->dashboardSqlIds($array_arg['site_id']);
        } 
        if(!empty($array_arg['plant_id']) && $array_arg['plant_id'] > 0 ){
            $where_arr .= " AND fa.plant_id = ".$this->dashboardSqlIds($array_arg['plant_id']);
        } 
        if(!empty($array_arg['area_id']) && $array_arg['area_id'] > 0 ){
            $where_arr .= " AND fa.area_id = ".$this->dashboardSqlIds($array_arg['area_id']);
        } 
        if(!empty($array_arg['resource_id']) && $array_arg['resource_id'] > 0 ){
            $where_arr .= " AND fa.resource_id = ".$this->dashboardSqlIds($array_arg['resource_id']);
        } 
        if(!empty($array_arg['sub_resource_id']) && $array_arg['sub_resource_id'] > 0 ){
            $where_arr .= " AND fa.subresource_id = ".$this->dashboardSqlIds($array_arg['sub_resource_id']);
        } 
        if(!empty($array_arg['fromdate']) && !empty($array_arg['todate'])){
            $fromdate = date('Y-m-d',strtotime($array_arg['fromdate'].'-01'));
            $todate = date("Y-m-t", strtotime($array_arg['todate'].'-01'));

        }else{
            $month = date('m');
            $year = date('Y');
            $starttime = '01-'.$month.'-'.$year;
            $fromdate = date('Y-m-d',strtotime($starttime));
            $todate = date("Y-m-t", strtotime($starttime));
        }
       

        $sql = "SELECT fa.user_id, fa.fvf_main_audit_id, fa.fvf_main_form_id, fa.created_at, fvf.fvf_main_form_name,fa.approve_status, (CASE WHEN fa.approve_status = 0 THEN 'Pending' WHEN fa.approve_status = 1 THEN 'Approved' ELSE 'Rejected' END) as approve_status_name, fa.approver_remark, (SELECT answer FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = fa.fvf_main_audit_id AND fvf_main_field_id = fvf.fvf_form_main_question) as answer, fvf.approver_users, fvf.fvf_form_main_image_question, fa.is_draft_save FROM form_via_form_main_audits as fa JOIN form_via_form_main_forms fvf ON fa.fvf_main_form_id = fvf.fvf_main_form_id WHERE fa.module_id = ".$this->dashboardSqlIds($array_arg['module_id'])." AND fa.deleted_at = '0000-00-00 00:00:00' " .$where_arr. " AND fa.resource_id IS NOT NULL AND fa.resource_id != 0 AND (DATE(fa.created_at) BETWEEN ".$this->dashboardSqlText($fromdate)." AND ".$this->dashboardSqlText($todate).") GROUP BY fa.resource_id ORDER BY fa.created_at DESC";
        // fa.fvf_main_audit_id

        $res = $this->db->query($sql);
        if ($res->num_rows() > 0){
            return $res->num_rows();
        }else{
            return array();
        }
    }

    private function dashboardSqlText($value)
    {
        if ($value === null) {
            return "''";
        }
        return $this->db->escape((string) $value);
    }

    private function dashboardSqlIds($value)
    {
        $ids = array();
        foreach (explode(',', (string) $value) as $part) {
            $part = trim($part);
            if ($part !== '' && ctype_digit($part)) {
                $ids[] = (string) (int) $part;
            }
        }
        return count($ids) === 0 ? '0' : implode(',', $ids);
    }
}
