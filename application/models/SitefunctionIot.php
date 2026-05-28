<?php
/**
  * 
  */
class SitefunctionIot extends CI_Model
{
	function __construct()
	{
		parent::__construct();
	}
    function checkTableExists($tablename){
        if ($this->db->table_exists($tablename)){
            return true;
        }else{
            return false;
        }
    }
    function tableFieldList($table_name = ""){

        if ($this->db->table_exists($table_name)){
            $fields = $this->db->list_fields($table_name);
            return $fields;
        }else{
            return false;
        }
    }
    public function dropTable($tablename){
        $this->load->dbforge();
        if ($this->db->table_exists($tablename)){
            $this->dbforge->drop_table($tablename);
            return true;
        }else{
            return false;
        }
    }
	public function get_data_by_id($table_name = '', $column_name = '', $column_value = '', $data = '*', $condition_array = array(), $order_by = '', $sort_by = 'ASC', $limit = '', $result = 'array', $use_like = false)
    {

    	if ($this->db->table_exists($table_name)){

	        $this->db->select($data);
	        $this->db->from($table_name);
            if ($use_like) {
                $this->db->like($column_name, $column_value, 'after');
            } else {
                $this->db->where($column_name, $column_value);
            }
	        //$this->db->where($column_name, $column_value);

	        if (!empty($condition_array)) {
	            $this->db->where($condition_array);
	        }

	        if ($order_by != '' && $sort_by != '') {
	            $this->db->order_by($order_by, $sort_by);
	        }else{
	            $this->db->order_by('created_at','DESC');
	        }

	        if (!empty($limit)){
	            $this->db->limit($limit);
	        }

	        if ($result == 'row') {
	            return $this->db->get()->row();
	        } elseif ($result == "number") {
	            return $this->db->get()->num_rows();
	        } else {
	            return $this->db->get()->result();
	        }

	    }else{
	    	return false;
	    }
    }
    public function deleteData($table, $id_field_name, $id)
    {
        if($this->db->table_exists($table)){
            $this->db->where($id_field_name, $id);
            return $this->db->delete($table);
        }else{
            return false;
        }
    }
    
    public function getIdWiseData($table, $fieldname, $id)
    {
        $this->db->where($fieldname, $id);
        $res = $this->db->get($table)->row();
        return $res;
    }
    public function insertData($table, $data1)
    {
        //remove html js tags
        $data = array();
        $exclude_fields = array("flowdata","trigger_condition");
        foreach ($data1 as $key => $value):
            if($key == "csrf_token"){
                continue;
            }
            if(!in_array($key, $exclude_fields)):
                $value = trim(strip_tags($value));
            endif;
            $data[$key] = $value;
        endforeach;

        $this->db->set($data);
        $this->db->insert($table, $data);
        return $this->db->insert_id();
    }

    public function updateData($table, $id_field_name, $id, $data1,$condition_array = array())
    {
        //remove html js tags
        $data = array();
        $exclude_fields = array("flowdata","trigger_condition");
        foreach ($data1 as $key => $value):
            if($key == "csrf_token"){
                continue;
            }
            if(!in_array($key, $exclude_fields)):
                $value = trim(strip_tags($value));
            endif;
            $data[$key] = $value;
        endforeach;
        
        $this->db->where($id_field_name, $id);
        if (!empty($condition_array)) {
            $this->db->where($condition_array);
        }
        $this->db->update($table, $data);
        return true;
    }
    public function getIdWiseDataAllData($table, $fieldname, $id)
    {
        $this->db->where($fieldname, $id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->select('*');
        $res_login = $this->db->get($table);
        if ($res_login->num_rows() > 0)
        {
                return $res_login->result();
        }
        else
        {
                return false;
        }
    }
    public function getModuleResourceList($module_id,$resource_ids,$batch_status = false) {
        $where_in = "";
        if(!empty($resource_ids)){
            $where_in = " AND la.location_id IN (".implode(",",$resource_ids).") ";
        }
        if($batch_status == true){
            $where_in .= " AND(la.compatibility_status = '1' || la.batch_compatible = '1') ";   
        }else{
            $where_in .= " AND la.compatibility_status = '1' ";
        }
        $res = $this->db->query("SELECT la.location_id,la.location_name,la.resource_photo,la.resource_qrcode,la.asset_current_location,la.compatibility_status,la.default_image_status,la.plc_table_name,la.batch_id,la.batch_status,la.planning_status,m.module_id, m.machine_order,m.machine_map_id,m.form_id,m.form_status FROM machine_maps m left join locations as la on m.location_id = la.location_id where m.module_id = ".$module_id." and la.location_status = '1' ".$where_in." and la.dashboard_status = '1' and m.deleted_at = '0000-00-00 00:00:00' and la.deleted_at = '0000-00-00 00:00:00' order by m.machine_order asc ");
        echo $this->db->last_query();
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }
    public function iotDashboardResourceTopFillParameters($array_arg) {
        $this->db->select("lb.tag_id,lb.tag_dashboard,lb.default_label,ank.tag_type as default_label,ank.parameter_name");
        $this->db->join("ank_tags as ank","ank.tag_id = lb.tag_id");
        $this->db->where("lb.resource_id",$array_arg['resource_id']);
        if(!empty($array_arg['module_id'])){
            $this->db->where("lb.module_id",$array_arg['module_id']);
        }
        $this->db->where("lb.topfill","1");
        $this->db->where("lb.deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("lb.order","ASC");
        $res = $this->db->get("ank_tags_label as lb");
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }   
    }
    public function checkResourceStatus($resource_id){
        $table_name_temp = 'plc_floattable_'.$resource_id;
        if($this->db->table_exists($table_name_temp)){
            $current_time = CURRENT_DATETIME;
            $convertedTime = date('Y-m-d H:i:s', strtotime('-20 minutes', strtotime(CURRENT_DATETIME)));
            $sql = "SELECT id FROM ".$table_name_temp." where timestamp(created_at)  BETWEEN '".$convertedTime."' and '".$current_time."' ;";
            $res = $this->db->query($sql);
            if($res->num_rows() > 0){
                return $res->row();
            }else{
                return false;
            }
        }else{
            return false;
        }
    }
    public function checkLastSeenData($resource_id){
        $table_name_temp = 'plc_floattable_'.$resource_id;
        if ($this->db->table_exists($table_name_temp)){
            $this->db->select("created_at");
            $this->db->from($table_name_temp);
            $this->db->order_by("created_at","DESC");
            $this->db->limit(1);
            $res = $this->db->get();
            if($res->num_rows() > 0){
                return $res->row();
            }else{
                return false;
            }
        }else{
            return false;
        }
    }
    public function linespeedGivenHourDataNew($array_arg)
    {
        $table_name = "plc_floattable_".$array_arg['resource_id']."_dashboard";

        if ($this->db->table_exists($table_name)){

	        $res = $this->db->query("SELECT limit_count,total_count FROM ".$table_name." where shift_date = '".$array_arg['date']."' and shift_hour = ".$array_arg['hour']." order by id desc");

	        // echo $this->db->last_query();
	        // echo "<br>";

	        if($res->num_rows() > 0){
	            return $res->row();
	        }else{
	            return false;
	        } 
	    }else{
	    	return false;
	    }
    }
    public function getRowTableAllData($where_array){
        $table_name = "plc_floattable_".$where_array['resource_id'];
        if ($this->db->table_exists($table_name)){
            $this->db->select("*");
            $this->db->from($table_name);
            if(!empty($where_array['limit'])){
                $this->db->limit($where_array['limit']);
            }else{
                $this->db->limit(1000);
            }
            $this->db->order_by("created_at","DESC");
            $res = $this->db->get();
            if($res->num_rows() > 0){
                return $res->result();
            }else{
                return false;
            }
        }else{
            return false;
        }
    }

    public function get_id_wise_shift($company_id,$order_by = "desc"){
        $this->db->select("*");
        $this->db->from("tbl_shift");
        $this->db->where("company_id",$company_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("shift_id",$order_by);
        $this->db->limit(1);
        $res = $this->db->get();
        if($res->num_rows() > 0){
            return $res->row();
        }else{
            return false;
        }
    }
    public function rejected_qty($array_arg){
        $this->db->select("sum(rejection_quantity) as rejected_qty");
        $this->db->from("tbl_up_down_time_reason");
        $this->db->where("resource_id",$array_arg['resource_id']);
        $this->db->where("tag_id",$array_arg['tag_id']);
        $this->db->where("reason_id != ",123456);
        $this->db->where("date(reason_date)",$array_arg['reason_date']);
        if(!empty($array_arg['reason_hour'])){
            // $this->db->where("reason_hour",$array_arg['reason_hour']);
        }
        if(!empty($array_arg['hour_id'])){
            $this->db->where("hour_id",$array_arg['hour_id']);
        }
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->limit(1);
        $res = $this->db->get();
        if($res->num_rows() > 0){
            return $res->row()->rejected_qty;
        }else{
            return 0;
        }
    }
    public function rejected_weight($array_arg){
        $this->db->select("sum(rejection_weight) as rejection_weight");
        $this->db->from("tbl_up_down_time_reason");
        $this->db->where("resource_id",$array_arg['resource_id']);
        $this->db->where("tag_id",$array_arg['tag_id']);
        $this->db->where("reason_id != ",123456);
        $this->db->where("date(reason_date)",$array_arg['reason_date']);
        if(!empty($array_arg['reason_hour'])){
            $this->db->where("reason_hour",$array_arg['reason_hour']);
        }
        if(!empty($array_arg['hour_id'])){
            $this->db->where("hour_id",$array_arg['hour_id']);
        }
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->limit(1);
        $res = $this->db->get();
        if($res->num_rows() > 0){
            return $res->row()->rejection_weight;
        }else{
            return 0;
        }
    }
    public function rejected_data($array_arg){
        $this->db->select("dt.*,rm.reason");
        $this->db->from("tbl_up_down_time_reason AS dt");
        $this->db->join("tbl_reason_master AS rm","rm.id = dt.reason_id");
        $this->db->where("dt.resource_id",$array_arg['resource_id']);
        $this->db->where("dt.tag_id",$array_arg['tag_id']);
        $this->db->where("date(dt.reason_date)",$array_arg['reason_date']);
        if(!empty($array_arg['reason_hour'])){
            $this->db->where("dt.reason_hour",$array_arg['reason_hour']);
        }
        if(!empty($array_arg['hour_id'])){
            $this->db->where("dt.hour_id",$array_arg['hour_id']);
        }
        $this->db->where("dt.deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get();
        if($res->num_rows() > 0){
            $data = $res->result();
            $rejection_reason_list = "";
            foreach ($data as $key => $value) {
                if(count($data) > 1){
                    $rejection_reason_list .= $value->reason.',';
                }else{
                    $rejection_reason_list .= $value->reason;
                }
            }
            return $rejection_reason_list;
        }else{
            return 0;
        }
    }
    public function master_data($array_arg){
        $this->db->select("group_concat(sm.master_name) AS station_master");
        $this->db->from("tbl_up_down_time_reason AS dt");
        $this->db->join("tbl_station_master AS sm","sm.id = dt.station_master_id");
        $this->db->where("dt.resource_id",$array_arg['resource_id']);
        $this->db->where("dt.tag_id",$array_arg['tag_id']);
        $this->db->where("date(dt.reason_date)",$array_arg['reason_date']);
        if(!empty($array_arg['reason_hour'])){
            $this->db->where("dt.reason_hour",$array_arg['reason_hour']);
        }
        if(!empty($array_arg['hour_id'])){
            $this->db->where("dt.hour_id",$array_arg['hour_id']);
        }
        $this->db->where("dt.deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get();
        if($res->num_rows() > 0){
            return $res->row()->station_master;
        }else{
            return false;
        }
    }
    public function get_reason_list($reason_ids =  array()){
        if(!empty($reason_ids)){
            $this->db->select("*");
            $this->db->from("tbl_reason_master");
            $this->db->where_in("id",$reason_ids);
            // $this->db->where("deleted_at","0000-00-00 00:00:00");
            $res = $this->db->get();
            if($res->num_rows() > 0){
                $data = $res->result();
                $rejection_reason_list = "";
                foreach ($data as $key => $value) {
                    if(count($data) > 1){
                        $rejection_reason_list .= $value->reason.',';
                    }else{
                        $rejection_reason_list .= $value->reason;
                    }
                }
                return $rejection_reason_list;
            }else{
                return "";
            }
        }
    }
    public function get_station_master($resource_id,$hid,$fromdate){
        $res = $this->db->query("SELECT GROUP_CONCAT(mt.master_name) AS station_master FROM tbl_hourly_downtime_reason AS dt JOIN tbl_station_master AS mt ON mt.id = dt.station_master_id WHERE dt.resource_id = ".$resource_id." AND dt.hour_id = ".$hid." AND DATE(dt.rejection_date) = '".$fromdate."' AND dt.deleted_at = '0000-00-00 00:00:00'");
        return $res->num_rows() > 0 ? $res->row()->station_master : "";
    }
    public function get_downtime_reason($resource_id,$downtime_date){
        $res = $this->db->query("SELECT GROUP_CONCAT(reason) AS downtime_reason FROM tbl_reason_master WHERE id IN(SELECT rejection_id FROM tbl_hourly_downtime_reason WHERE resource_id = ".$resource_id." AND DATE(rejection_date) = '".$downtime_date."')");

        if($res->num_rows() > 0){
            return $res->row()->downtime_reason;
        }else{
            return false;
        }
    }
    public function get_downtime_reason_list($resource_id,$downtime_date){
        $res = $this->db->query("SELECT dt.downtime_minutes,rj.reason FROM tbl_reason_master AS rj JOIN tbl_hourly_downtime_reason AS dt ON dt.rejection_id = rj.id WHERE dt.resource_id = ".$resource_id." AND DATE(dt.rejection_date) = '".$downtime_date."'");
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    public function get_downtime_count($resource_id,$downtime_date,$hour_id = 0){
        $wh = "";
        if($hour_id > 0){
            $wh = " AND dt.hour_id = ".$hour_id;
        }
        $res = $this->db->query("SELECT SUM(dt.downtime_minutes) as total_downtime FROM tbl_reason_master AS rj JOIN tbl_hourly_downtime_reason AS dt ON dt.rejection_id = rj.id WHERE dt.resource_id = ".$resource_id." ".$wh." AND DATE(dt.rejection_date) = '".$downtime_date."'");
        if($res->num_rows() > 0){
            return $res->row()->total_downtime;
        }else{
            return false;
        }
    }
    public function get_rejection_reason($resource_id,$tag_id,$downtime_date){
        $res = $this->db->query("SELECT GROUP_CONCAT(rj.reason) as rejection_reason FROM tbl_up_down_time_reason AS dt JOIN tbl_reason_master AS rj ON rj.id = dt.reason_id WHERE dt.resource_id = ".$resource_id." AND dt.tag_id = ".$tag_id." AND DATE(dt.reason_date) = '".$downtime_date."'");
        if($res->num_rows() > 0){
            return $res->row()->rejection_reason;
        }else{
            return false;
        }
    }
    public function get_rejection_reason_new($resource_id,$tag_id,$downtime_date){
        $res = $this->db->query("SELECT rj.reason as rejection_reason,dt.rejection_quantity FROM tbl_up_down_time_reason AS dt JOIN tbl_reason_master AS rj ON rj.id = dt.reason_id WHERE dt.resource_id = ".$resource_id." AND dt.tag_id = ".$tag_id." AND DATE(dt.reason_date) = '".$downtime_date."'");
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    public function rejectionReasonListNew($array_arg){
        $start_date = date('Y-m-d',strtotime($array_arg['fromdate']));
        $end_date = date('Y-m-d',strtotime($array_arg['todate']));
        $res = $this->db->query("SELECT rj.reason as rejection_reason,dt.rejection_quantity,th.hour_start_time,th.hour_end_time,th.shift_hours,dt.reason_date FROM tbl_up_down_time_reason AS dt JOIN tbl_reason_master AS rj ON rj.id = dt.reason_id JOIN tbl_shift_hours AS th on th.id = dt.hour_id WHERE dt.resource_id = ".$array_arg['resource_id']." AND dt.tag_id = ".$array_arg['tag_id']." AND DATE(dt.reason_date) = '".$array_arg['reason_date']."' AND ((CONCAT('".$start_date." ',th.hour_start_time) BETWEEN '".$array_arg['fromdate']."' AND '".$array_arg['todate']."') OR (CONCAT('".$end_date." ',th.hour_start_time) BETWEEN '".$array_arg['fromdate']."' AND '".$array_arg['todate']."'))");
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    public function rejectionQtyNEW($array_arg){
        $start_date = date('Y-m-d',strtotime($array_arg['fromdate']));
        $end_date = date('Y-m-d',strtotime($array_arg['todate']));
        $res = $this->db->query("SELECT SUM(dt.rejection_quantity) as rejection_quantity FROM tbl_up_down_time_reason AS dt JOIN tbl_reason_master AS rj ON rj.id = dt.reason_id JOIN tbl_shift_hours AS th on th.id = dt.hour_id WHERE dt.resource_id = ".$array_arg['resource_id']." AND dt.tag_id = ".$array_arg['tag_id']." AND DATE(dt.reason_date) = '".$array_arg['reason_date']."' AND ((CONCAT('".$start_date." ',th.hour_start_time) BETWEEN '".$array_arg['fromdate']."' AND '".$array_arg['todate']."') OR (CONCAT('".$end_date." ',th.hour_start_time) BETWEEN '".$array_arg['fromdate']."' AND '".$array_arg['todate']."'))");
        // echo $this->db->last_query().'<br>';
        if($res->num_rows() > 0){
            return $res->row()->rejection_quantity;
        }else{
            return false;
        }
    }
    public function getPlannedDowntime($booean_dashboard_id){
        $this->db->select("SUM(downtime_minutes) as planned_downtime");
        $this->db->from("tbl_up_down_time_reason");
        $this->db->where("booean_dashboard_id",$booean_dashboard_id);
        $this->db->where_in("reason_id",array(123456,123457,123458,123459));
        $res = $this->db->get();
        if($res->num_rows() > 0){
            return $res->row()->planned_downtime;
        }else{
            return 0;
        }
    }
    public function getShiftNPA($company_id){
        $res = $this->db->query("SELECT SUM(sh.npa_time) as total_npa FROM tbl_shift_hours as sh JOIN tbl_shift as sf on sf.shift_id = sh.shift_id WHERE sf.company_id = ".$company_id." AND sh.deleted_at = '0000-00-00 00:00:00' AND sf.deleted_at = '0000-00-00 00:00:00'");
        if($res->num_rows() > 0){
            return $res->row()->total_npa;
        }else{
            return 0;
        }
    }
    public function getIOTReportIdWise($report_id){

        $this->db->select("lb.id,lb.report_id,lb.module_id,lb.report_name,st.report_name as static_name,st.report_url");
        $this->db->from("tbl_iot_report_label as lb");
        $this->db->join("tbl_iot_report_list as st","st.id = lb.report_id");
        $this->db->where("lb.report_id",$report_id);
        $this->db->where("st.report_status","1");
        $this->db->where("lb.report_status","1");
        $this->db->where("lb.deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("id","desc");
        $res = $this->db->get();
        // echo $this->db->last_query();
        if ($res->num_rows() > 0){
            return $res->row();
        }
        else{
            return false;
        }
    }
    public function get_production_data($location_id,$fromdate,$todate){
        $res = $this->db->query("SELECT m.mould_id,m.location_id,m.mould_name,m.no_of_cavities,m.active_cavities,m.ideal_cycle_time,tp.report_date FROM tbl_mould_planning AS m JOIN tbl_production_planning_data AS tp ON tp.model_id = m.mould_id WHERE FIND_IN_SET(".$location_id.",m.resource_ids) AND m.deleted_at = '0000-00-00 00:00:00' AND DATE(tp.report_date) BETWEEN '".$fromdate."' AND '".$todate."' GROUP BY m.mould_id");
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    public function get_production_row($location_id,$model_id,$report_date){
        $res = $this->db->query("SELECT m.mould_id,m.location_id,m.mould_name,m.no_of_cavities,m.active_cavities,m.ideal_cycle_time,tp.report_date,min(tp.starttime_working) as starttime,max(tp.endtime_working) as endtime FROM tbl_mould_planning AS m JOIN tbl_production_planning_data AS tp ON tp.model_id = m.mould_id WHERE FIND_IN_SET(".$location_id.",m.resource_ids) AND m.deleted_at = '0000-00-00 00:00:00' AND tp.model_id = ".$model_id." AND DATE(report_date) = '".$report_date."' GROUP BY tp.model_id");
        if($res->num_rows() > 0){
            return $res->row();
        }else{
            return false;
        }
    }
    public function get_shift_date($shift_date,$shift_id = 0){
        $sql = "SELECT shift_id,company_id,shift_name,start_time,start_day,end_time,end_day,total_hours,working_days,(CASE WHEN start_day = '0' THEN concat('".$shift_date."',' ',start_time) ELSE concat('".$shift_date."' + interval 1 day,' ',start_time) END) AS startdate,(CASE WHEN end_day = '0' THEN concat('".$shift_date."',' ',end_time)ELSE concat('".$shift_date."' + interval 1 day,' ',end_time) END) as enddate FROM tbl_shift WHERE company_id = ".$this->company_id;
        // $sql = "SELECT shift_id,company_id,shift_name,start_time,end_time,total_hours,working_days,concat('".$shift_date."',' ',start_time) as startdate,(CASE WHEN concat('".$shift_date."',' ',start_time) > concat('".$shift_date."',' ',end_time) THEN concat('".$shift_date."' + interval 1 day,' ',end_time)ELSE concat('".$shift_date."',' ',end_time) END) as enddate FROM tbl_shift WHERE company_id = ".$this->company_id;
        if($shift_id > 0){
            $sql .= " AND shift_id = ".$shift_id;
        }
        // echo $sql.'<br>';
        $res = $this->db->query($sql);
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    public function get_users($company_id){
        $this->db->select("user_id,firstname,lastname,email,user_role,device_android,device_iphone");
        $this->db->from("users");
        $this->db->where("company_id",$company_id);
        $this->db->where("(user_role = '2' || user_role = '5')");
        $this->db->where("is_email_notification","1");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get();
        return $res->num_rows() > 0 ? $res->result() : false;
    }
    public function userModuleWise($module_id){
        $this->db->select("user_id,CONCAT(firstname,' ',lastname) AS username,user_role");
        $this->db->from("users");
        // $this->db->where("company_id",$company_id);
        $this->db->where("(user_role = '3' || user_role = '5' || user_role = '8' || user_role = '7')");
        // $this->db->where("is_email_notification","1");
        $this->db->where("FIND_IN_SET('".$module_id."',user_modules) !=", 0);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get();
        return $res->num_rows() > 0 ? $res->result() : false;
    }
    public function get_planner_list($company_id){
        $res = $this->db->query("SELECT us.user_id,ls.operator_user_id,ls.location_id,us.firstname,us.lastname,us.email,us.user_role,us.device_android,us.device_iphone FROM users AS us JOIN location_user_assign AS ls ON ls.operator_user_id = us.user_id WHERE us.company_id  = ".$company_id." AND ls.planning_role = 1 AND us.is_email_notification = 1 AND us.deleted_at = '0000-00-00 00:00:00' GROUP BY ls.operator_user_id");
        return $res->num_rows() > 0 ? $res->result() : false;

    }
    public function get_plnnner_location_list($company_id,$user_id){
        $res = $this->db->query("SELECT ls.* FROM locations AS ls JOIN location_user_assign AS lu ON lu.location_id = ls.location_id WHERE ls.company_id = ".$company_id." AND ls.deleted_at = '0000-00-00 00:00:00' AND ls.compatibility_status = '1' AND lu.operator_user_id = ".$user_id." GROUP BY ls.location_id");
        return $res->num_rows() > 0 ? $res->result() : false;
    }
    public function get_audit_reports($module_id = 0,$notIn,$report_type_status = 0){
        $this->db->select("lb.id,lb.report_id,lb.module_id,lb.report_name,st.report_name as static_name,st.report_url");
        $this->db->from("tbl_iot_report_label as lb");
        $this->db->join("tbl_iot_report_list as st","st.id = lb.report_id");
        if(!empty($notIn)){
            $this->db->where_not_in('st.id',$notIn);
        }
        $this->db->where("lb.module_id",$module_id);
        if(!empty($report_type_status)){
            $this->db->where("st.report_version","1");
        }else{
            $this->db->where("st.report_version","0");
        }
        // $this->db->where("lb.report_type",$report_type);
        // $this->db->where("st.module_type",$report_type);
        $this->db->where("st.report_status","1");
        $this->db->where("lb.report_status","1");
        $this->db->where("lb.deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("lb.id","asc");
        $res = $this->db->get();
        // echo $this->db->last_query();
        if ($res->num_rows() > 0){
            return $res->result();
        }
        else{
            return false;
        }
    }
    /*
    * Nilesh 25/04/2023
    * get location wise model mapped list 
    */
    public function get_model_mapped_list($location_id){
        $res = $this->db->query("SELECT mp.* FROM tbl_mould_planning AS mp JOIN tbl_model_mapping AS mm ON mm.model_id = mp.mould_id WHERE mm.location_id = ".$location_id." AND mp.deleted_at = '0000-00-00 00:00:00'");
        return $res->num_rows() > 0 ? $res->result() : "";

    }
    public function get_resource_wise_model($resource_id,$model_status = ""){
        $wh = "";
        if($model_status != ""){
            $wh = "AND model_status = ".$model_status;
        }
        $res = $this->db->query("SELECT * FROM tbl_mould_planning WHERE find_in_set(".$resource_id.",resource_ids) AND deleted_at = '0000-00-00 00:00:00' ".$wh." ORDER BY mould_id DESC");
        return $res->num_rows() > 0 ? $res->result() : "";
    }
    // end

    /*@Nilesh 04/10/2023 */
    /*plan production calclulation for time base */
    public function planProductionCalculation($array_arg)
    {
        $model_id = $array_arg['model_id'] ?? '';
        $start_time = $array_arg['start_time'] ?? '';
        $start_date = $array_arg['start_date'] ?? '';
        $end_time = $array_arg['end_time'] ?? '';
        $end_date = $array_arg['end_date'] ?? '';
        $company_id = $array_arg['company_id'] ?? '';
        $plan_production = 0;
        if($model_id != '' && $start_time != '' && $start_date != '' && $end_time != '' && $end_date != '' && $company_id != ''){
            $total_minutes_diff = 0;
            if(!empty($model_id) && $model_id > 0){
                $moulddata = $this->Sitefunction->getIdWiseData("tbl_mould_planning","mould_id",$model_id);
                $ideal_cycle_time = !empty($moulddata->ideal_cycle_time) ? $moulddata->ideal_cycle_time / 60000 : 1; 
                $active_cavities = !empty($moulddata->active_cavities) ? $moulddata->active_cavities : 1; 

                $startdate = !empty($start_date) ? date('Y-m-d',strtotime($start_date)) : date('Y-m-d');
                $stime = !empty($start_time) ? $start_time : '00:00:00';

                $enddate = !empty($end_date) ? date('Y-m-d',strtotime($end_date)) : date('Y-m-d');
                $etime = !empty($end_time) ? $end_time : '00:00:00';

                // 12/07/2023
                // $enddate = date('Y-m-d', strtotime("+6 months", strtotime($startdate)));
                // $etime = date("H:i:s",strtotime("+10 minutes", strtotime($stime)));

                $to_time = strtotime($enddate.' '.$etime);
                $from_time = strtotime($startdate.' '.$stime);

                $shiftdays = $this->get_id_wise_shift($company_id,"asc");
                $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
                $working_days = !empty($shiftdays->working_days) ? explode(",", $shiftdays->working_days) : array();

                $shiftEnd = $this->get_id_wise_shift($company_id,"desc");
                $end_time_shift = !empty($shiftEnd->end_time) ? $shiftEnd->end_time : '00:00:00';

                $total_hours = $this->get_data_by_id("tbl_shift","company_id",$company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
                $working_hor = !empty($total_hours) && !empty($total_hours->total_hours) ? round($total_hours->total_hours) : 0;
                $totlahour = round(abs($to_time - $from_time) / 3600);
                $shift_starttime = strtotime($startdate.' '.$startTimett);
                $shift_endtime_n = strtotime($enddate.' '.$end_time_shift);
                $shift_endtime = date("Y-m-d H:i:s", strtotime('+'.$working_hor.' hours', $shift_starttime));
                $enddatenew = strtotime($shift_endtime);

                $holiday_list = $this->get_data_by_id("tbl_shift_holidays","company_id",$company_id,"GROUP_CONCAT(holiday_date) as holiday_date",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
                $holiday_date = !empty($holiday_list->holiday_date) ? explode(",", $holiday_list->holiday_date) : array();
                if(($from_time >= $shift_starttime || $from_time <= $enddatenew)  && ($to_time <= $enddatenew || $to_time >= $shift_starttime) && $totlahour <= 24){
                    $working_date = date('Y-m-d',strtotime($from_time));
                    $selected_day = date('l', $from_time);
                    if(in_array($selected_day,$working_days) && !in_array($working_date,$holiday_date)){
                        $day_timestart = date('H:i:s',$from_time);
                        $day_timeend = date('H:i:s',$to_time);
                        $sql = "SELECT SUM(npa_time) as total_npa FROM tbl_shift_hours WHERE shift_id in (SELECT shift_id FROM tbl_shift WHERE company_id = ".$company_id.")";
                        if(strtotime($day_timeend) <= strtotime($day_timestart)){
                            $sql .= " AND (hour_start_time BETWEEN '".$day_timestart."' AND '23:59:59' OR hour_start_time BETWEEN '00:00:00' AND '".$day_timeend."')";
                        }else{
                            $sql .= " AND (hour_start_time BETWEEN '".$day_timestart."' AND '".$day_timeend."')";
                        }
                        $res = $this->db->query($sql);
                        $total_npa = $res->num_rows() > 0 ? $res->row()->total_npa : 0;
                        $minutesDiff = round(abs($to_time - $from_time) / 60);
                        $total_minutes_diff = $total_minutes_diff + ($minutesDiff - $total_npa);
                    }
                }else{
                    if($from_time < $shift_starttime){
                        $shift_starttime = date('Y-m-d H:i:s', strtotime('-1 day', $shift_starttime));
                        $shift_starttime = strtotime($shift_starttime);
                    }else{
                        if($to_time > $shift_endtime_n){
                            $shift_endtime_n = date('Y-m-d H:i:s', strtotime('+1 day', $shift_endtime_n));
                            $shift_endtime_n = strtotime($shift_endtime_n);
                        }
                    }
                    for ( $i = $shift_starttime; $i <= $shift_endtime_n; $i = $i + 86400 ) {
                        // echo $shift_date.'<br>';
                        $shift_date = date('Y-m-d H:i:s', $i);
                        $working_date = date('Y-m-d', $i);
                        $selected_day = date('l', strtotime($shift_date));
                        if(in_array($selected_day,$working_days) && !in_array($working_date,$holiday_date)){
                            $shift_start_date = strtotime($shift_date);
                            $shift_end_date = date("Y-m-d H:i:s", strtotime('+'.$working_hor.' hours', $shift_start_date));
                            $shift_end_date = strtotime($shift_end_date);
                            $current_day_start = "";
                            $current_day_end = "";
                            $day_timestart = "";
                            $day_timeend = "";
                            if($from_time > $shift_start_date){
                                $current_day_start = $from_time;
                                $day_timestart = date('H:i:s',$from_time);
                            }else{
                                $current_day_start = $shift_start_date;
                                $day_timestart = date('H:i:s',$shift_start_date);
                            }
                            if($to_time < $shift_end_date){
                                $current_day_end = $to_time;
                                $day_timeend = date('H:i:s',$to_time);
                            }else{
                                $current_day_end = $shift_end_date;
                                $day_timeend = date('H:i:s',$shift_end_date);
                            }
                            $sql = "SELECT SUM(npa_time) as total_npa FROM tbl_shift_hours WHERE shift_id in (SELECT shift_id FROM tbl_shift WHERE company_id = ".$company_id.")";
                            if(strtotime($day_timeend) <= strtotime($day_timestart)){
                                $sql .= " AND (hour_start_time BETWEEN '".$day_timestart."' AND '23:59:59' OR hour_start_time BETWEEN '00:00:00' AND '".$day_timeend."')";
                            }else{
                                $sql .= " AND (hour_start_time BETWEEN '".$day_timestart."' AND '".$day_timeend."')";
                            }
                            $res = $this->db->query($sql);
                            $total_npa = $res->num_rows() > 0 ? $res->row()->total_npa : 0;
                            $minutesDiff = round(abs($current_day_end - $current_day_start) / 60);
                            $total_minutes_diff = $total_minutes_diff + ($minutesDiff - $total_npa);
                        }
                    }
                }
                // echo "total_minutes_diff = ".$total_minutes_diff." ideal_cycle_time = ".$ideal_cycle_time." active_cavities = ".$active_cavities;
                $plan_production = round(($total_minutes_diff / $ideal_cycle_time) * $active_cavities); 
            }
        }
        return $plan_production;
    }
    /*get total npa */
    public function planNPACalculation($array_arg){
        $model_id = $array_arg['model_id'] ?? '';
        $start_time = $array_arg['start_time'] ?? '';
        $start_date = $array_arg['start_date'] ?? '';
        $end_time = $array_arg['end_time'] ?? '';
        $end_date = $array_arg['end_date'] ?? '';
        $company_id = $array_arg['company_id'] ?? '';
        $plan_production = 0;
        $total_minutes_diff = 0;
        if($model_id != '' && $start_time != '' && $start_date != '' && $end_time != '' && $end_date != '' && $company_id != '')
        {
            $startdate = !empty($start_date) ? date('Y-m-d',strtotime($start_date)) : date('Y-m-d');
            $enddate = !empty($end_date) ? date('Y-m-d',strtotime($end_date)) : date('Y-m-d');

            $stime = !empty($start_time) ? $start_time : '00:00:00';
            $etime = !empty($end_time) ? $end_time : '00:00:00';

            $to_time = strtotime($enddate.' '.$etime);
            $from_time = strtotime($startdate.' '.$stime);

            $shiftdays = $this->get_id_wise_shift($company_id,"asc");
            $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
            $working_days = !empty($shiftdays->working_days) ? explode(",", $shiftdays->working_days) : array();

            $shiftEnd = $this->get_id_wise_shift($company_id,"desc");
            $end_time_shift = !empty($shiftEnd->end_time) ? $shiftEnd->end_time : '00:00:00';

            $total_hours = $this->get_data_by_id("tbl_shift","company_id",$company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
            $working_hor = !empty($total_hours) && !empty($total_hours->total_hours) ? round($total_hours->total_hours) : 0;
            $totlahour = round(abs($to_time - $from_time) / 3600);
            // echo $totlahour;
            $shift_starttime = strtotime($startdate.' '.$startTimett);
            $shift_endtime_n = strtotime($enddate.' '.$end_time_shift);
            $shift_endtime = date("Y-m-d H:i:s", strtotime('+'.$working_hor.' hours', $shift_starttime));
            $enddatenew = strtotime($shift_endtime);
            if(($from_time >= $shift_starttime || $from_time <= $enddatenew)  && ($to_time <= $enddatenew || $to_time >= $shift_starttime) && $totlahour <= 24){
                $selected_day = date('l', $from_time);
                if(in_array($selected_day,$working_days)){
                    $day_timestart = date('H:i:s',$from_time);
                    $day_timeend = date('H:i:s',$to_time);
                    $sql = "SELECT SUM(npa_time) as total_npa FROM tbl_shift_hours WHERE shift_id in (SELECT shift_id FROM tbl_shift WHERE company_id = ".$company_id.")";
                    if(strtotime($day_timeend) <= strtotime($day_timestart)){
                        $sql .= " AND (hour_start_time BETWEEN '".$day_timestart."' AND '23:59:59' OR hour_start_time BETWEEN '00:00:00' AND '".$day_timeend."')";
                    }else{
                        $sql .= " AND (hour_start_time BETWEEN '".$day_timestart."' AND '".$day_timeend."')";
                    }
                    // echo $sql.'<br>';
                    $res = $this->db->query($sql);
                    $total_npa = $res->num_rows() > 0 ? $res->row()->total_npa : 0;
                    $minutesDiff = round(abs($to_time - $from_time) / 60);
                    $total_minutes_diff = $total_minutes_diff + $total_npa;
                }
            }else{
                if($from_time < $shift_starttime){
                    $shift_starttime = date('Y-m-d H:i:s', strtotime('-1 day', $shift_starttime));
                    $shift_starttime = strtotime($shift_starttime) - 1;
                }else{
                    if($to_time > $shift_endtime_n){
                        $shift_endtime_n = date('Y-m-d H:i:s', strtotime('+1 day', $shift_endtime_n));
                        $shift_endtime_n = strtotime($shift_endtime_n);
                    }
                }
                // echo 'Start Date : '.date('Y-m-d H:i:s',$shift_starttime).'<br>';
                // echo 'End Date : '.date('Y-m-d H:i:s',$shift_endtime_n).'<br>';
                for ( $i = $shift_starttime; $i <= $shift_endtime_n; $i = $i + 86400 ) {

                    $shift_date = date('Y-m-d H:i:s', $i);
                    // echo $shift_date.'<br>';
                    $selected_day = date('l', strtotime($shift_date));
                    if(in_array($selected_day,$working_days)){
                        $shift_start_date = strtotime($shift_date);
                        $shift_end_date = date("Y-m-d H:i:s", strtotime('+'.$working_hor.' hours', $shift_start_date));
                        $shift_end_date = strtotime($shift_end_date);
                        $current_day_start = "";
                        $current_day_end = "";
                        $day_timestart = "";
                        $day_timeend = "";
                        if($from_time > $shift_start_date){
                            $current_day_start = $from_time;
                            $day_timestart = date('H:i:s',$from_time);
                        }else{
                            $current_day_start = $shift_start_date;
                            $day_timestart = date('H:i:s',$shift_start_date);
                        }
                        if($to_time < $shift_end_date){
                            $current_day_end = $to_time;
                            $day_timeend = date('H:i:s',$to_time);
                        }else{
                            $current_day_end = $shift_end_date;
                            $day_timeend = date('H:i:s',$shift_end_date);
                        }
                        $sql = "SELECT SUM(npa_time) as total_npa FROM tbl_shift_hours WHERE shift_id in (SELECT shift_id FROM tbl_shift WHERE company_id = ".$company_id.")";
                        if(strtotime($day_timeend) <= strtotime($day_timestart)){
                            $sql .= " AND (hour_start_time BETWEEN '".$day_timestart."' AND '23:59:59' OR hour_start_time BETWEEN '00:00:00' AND '".$day_timeend."')";
                        }else{
                            $sql .= " AND (hour_start_time BETWEEN '".$day_timestart."' AND '".$day_timeend."')";
                        }
                        $res = $this->db->query($sql);
                        $total_npa = $res->num_rows() > 0 ? $res->row()->total_npa : 0;
                        $minutesDiff = round(abs($current_day_end - $current_day_start) / 60);
                        $total_minutes_diff = $total_minutes_diff + $total_npa;
                    }
                }
            }
            
        }
        return $total_minutes_diff;
    }
    /*end*/

     /*@Nilesh @06/12/2023 get NPA*/
    public function get_total_npa($starttime,$endtime){

        $this->db->query("SET @todayDate = CURDATE();");
        $res = $this->db->query("SELECT SUM(qd.npa_time) AS total_NPA FROM (SELECT id,shift_id,hour_start_time,hour_end_time,npa_time,CONCAT(@todayDate,' ',hour_start_time) AS startdate,CASE WHEN TIME(hour_start_time) >= TIME(hour_end_time) OR TIME(hour_end_time) = '23:59:59' THEN  @todayDate := date_add(@todayDate , INTERVAL 1 DAY) ELSE @todayDate END AS today_date,CASE WHEN TIME(hour_start_time) >= TIME(hour_end_time) OR TIME(hour_end_time) = '23:59:59'  THEN 1 ELSE 0 END AS day_status,CASE WHEN TIME(hour_end_time) = '23:59:59' THEN CONCAT(CURDATE(),' ',hour_end_time) ELSE CONCAT(@todayDate,' ',hour_end_time) END  AS enddate FROM tbl_shift_hours WHERE shift_id in (SELECT shift_id FROM tbl_shift WHERE company_id = ".$this->company_id." AND deleted_at = '0000-00-00 00:00:00') ORDER BY shift_id,id ASC) AS qd WHERE qd.startdate >= '".$starttime."' AND qd.enddate <= '".$endtime."'");
        // echo $this->db->last_query();exit();
        return $res->num_rows() > 0 ? $res->row()->total_NPA : 0;
    }
    public function get_npa_count($array_arg){
        $today = !empty($array_arg['today']) ? date('Y-m-d',strtotime($array_arg['today'])) : date('Y-m-d');
        $res = $this->db->query("SELECT SUM(q.npa_time) AS TOTAL_NPA FROM (SELECT sf.shift_id,shift_name,sh.id,sh.npa_time,(CASE WHEN (SELECT HOUR(start_time) AS start_hour FROM tbl_shift WHERE company_id = ".$array_arg['company_id']." AND deleted_at = '0000-00-00 00:00:00' ORDER BY shift_id ASC LIMIT 1) > HOUR(sh.hour_start_time) THEN CONCAT(DATE('".$today."' + INTERVAL 1 DAY ),' ',sh.hour_start_time) ELSE CONCAT(DATE('".$today."'),' ',sh.hour_start_time) END) AS starttime,(CASE WHEN (SELECT HOUR(st.hour_end_time) AS start_hour FROM tbl_shift_hours AS st WHERE st.shift_id IN(SELECT shift_id FROM tbl_shift WHERE company_id = ".$array_arg['company_id']." AND deleted_at = '0000-00-00 00:00:00' ORDER BY shift_id ASC) AND st.deleted_at = '0000-00-00 00:00:00' ORDER BY st.id ASC LIMIT 1) > HOUR(sh.hour_end_time) THEN CONCAT(DATE('".$today."' + INTERVAL 1 DAY ),' ',sh.hour_end_time) ELSE CONCAT(DATE('".$today."'),' ',sh.hour_end_time) END) AS endtime FROM tbl_shift AS sf JOIN tbl_shift_hours AS sh ON sh.shift_id = sf.shift_id WHERE sf.company_id = ".$array_arg['company_id']." AND sf.deleted_at = '0000-00-00 00:00:00' AND sh.deleted_at = '0000-00-00 00:00:00' ORDER BY sf.shift_id ASC ) AS q WHERE q.starttime BETWEEN '".$array_arg['fromdate']."' AND  '".$array_arg['todate']."'");
            /*AND q.endtime BETWEEN '".$array_arg['fromdate']."' AND  '".$array_arg['todate']."'*/
        // echo $this->db->last_query();exit();
        return $res->num_rows() > 0 ? $res->row()->TOTAL_NPA : 0;
    }
    /*End*/
    /*@Nilesh @10/01/2024*/
    /*check machine wise model exists or not */
    public function checkModel($array_arg){ 
        $coud .= !empty($array_arg['id']) ? " AND mould_id != ".$array_arg['id'] : "";
        $res = $this->db->query("SELECT * FROM tbl_mould_planning WHERE mould_name = '".$array_arg['name']."' AND FIND_IN_SET('".$array_arg['resource_id']."', resource_ids) AND deleted_at = '0000-00-00 00:00:00' ".$coud);
        return $res->num_rows() > 0 ? $res->row() : "";
    }
    /*end*/

    // @Nilesh @27/02/2024 @shift hourl list company wise 
    public function get_shift_hours($company_id,$todate,$current_hour = false){
        $wh = "";
        if($current_hour == true) :
            $wh = " WHERE '".$current_hour."' BETWEEN mt.starttime AND mt.endtime"; 
        endif;
        $res = $this->db->query("SELECT mt.hour_id,mt.shift_id,mt.shift_name,mt.hour_start_time,mt.hour_end_time,mt.npa_time,mt.starttime,mt.endtime,mt.available_minutes FROM (SELECT q.id AS hour_id,q.shift_id,q.shift_name,q.hour_start_time,q.hour_end_time,q.npa_time,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END) AS starttime,q.endtime,ROUND(((TIMESTAMPDIFF(SECOND,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END),q.endtime)) / 60) - q.npa_time) AS available_minutes FROM(SELECT sh.id,sh.shift_id,sf.shift_name,sh.hour_start_time,sh.hour_end_time,sh.npa_time,CASE WHEN sh.hour_start_time >= '00:00:00' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$todate."' + INTERVAL 1 DAY, ' ', sh.hour_start_time) ELSE CONCAT('".$todate."', ' ', sh.hour_start_time) END AS starttime,CASE WHEN sh.hour_end_time >= '00:00:00' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$todate."' + INTERVAL 1 DAY, ' ', sh.hour_end_time)ELSE CONCAT('".$todate."', ' ', sh.hour_end_time) END AS endtime FROM tbl_shift_hours AS sh JOIN tbl_shift AS sf ON sf.shift_id = sh.shift_id WHERE sf.company_id = ".$company_id." AND sh.deleted_at = '0000-00-00 00:00:00' AND sf.deleted_at = '0000-00-00 00:00:00') AS q ) AS mt ".$wh." ORDER BY mt.starttime ASC");
        // echo $this->db->last_query();exit;
        if($current_hour == true) :
            return $res->num_rows() > 0 ? $res->row() : array();
        else:
            return $res->num_rows() > 0 ? $res->result() : array();
        endif;
    }
    /*end*/
    /*@Nilesh @07/02/2024 call json formate api*/
    public function callJSONAPI($method,$url,$data){
        $json_data = json_encode($data);
        // Create HTTP headers
        $headers = array(
            'Content-Type: application/json',
            'Content-Length: ' . strlen($json_data)
        );

        // Create stream context options
        $options = array(
            'http' => array(
                'method'  => $method,
                'header'  => implode("\r\n", $headers),
                'content' => $json_data,
                'ignore_errors' => true
            )
        );

        // Create stream context
        $context  = stream_context_create($options);

        // Send the request
        $response = file_get_contents($url, false, $context);

        // Handle the response
        if ($response === false) {
            // Failed to fetch the response
            return $response;
        } else {
            // Successful response
            $result_data = json_decode($response);
            return $result_data;
        }
    }
    // end

    // @Nilesh@05062024 npa calculation query 
    public function npaCount($company_id,$fromdate,$todate,$today_date,$status = false){
        $result = $this->db->query("SELECT mt.shift_name,mt.starttime,mt.endtime,(CASE 
		WHEN mt.npa_start_Time != '00:00:00' THEN CONCAT((CASE WHEN mt.npa_start_Time >= '00:00:00' THEN DATE(mt.endtime) ELSE DATE(mt.starttime) END), ' ', mt.npa_start_Time) ELSE '0000-00-00 00:00:00'END) AS npa_start_time,(CASE WHEN mt.npa_end_time != '00:00:00' THEN CONCAT(DATE(mt.endtime),' ',mt.npa_end_time) ELSE '0000-00-00 00:00:00' END) AS npa_end_time,mt.available_minutes,mt.npa_time FROM (SELECT q.shift_name,q.npa_time,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END) AS starttime,q.endtime,q.npa_start_Time,q.npa_end_time,ROUND(((TIMESTAMPDIFF(SECOND, (CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END), q.endtime)) / 60) - q.npa_time) AS available_minutes FROM(SELECT sf.shift_name,sh.npa_time,CASE WHEN sh.hour_start_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." AND deleted_at = '0000-00-00 00:00:00' ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$today_date."' + INTERVAL 1 DAY, ' ', sh.hour_start_time) ELSE CONCAT('".$today_date."', ' ', sh.hour_start_time) END AS starttime,CASE WHEN sh.hour_end_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." AND deleted_at = '0000-00-00 00:00:00' ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$today_date."' + INTERVAL 1 DAY, ' ', sh.hour_end_time) ELSE CONCAT('".$today_date."', ' ', sh.hour_end_time) END AS endtime,sh.npa_start_Time,sh.npa_end_time FROM tbl_shift_hours AS sh JOIN tbl_shift AS sf ON sf.shift_id = sh.shift_id WHERE sf.company_id = ".$company_id." AND sh.npa_start_Time != '00:00:00' AND sh.deleted_at = '0000-00-00 00:00:00' AND sf.deleted_at = '0000-00-00 00:00:00') AS q) AS mt WHERE mt.starttime BETWEEN '".$fromdate."' AND '".$todate."' OR mt.endtime BETWEEN '".$fromdate."' AND '".$todate."' OR '".$fromdate."' BETWEEN mt.starttime AND mt.endtime OR '".$todate."' BETWEEN mt.starttime AND mt.endtime ORDER BY mt.starttime ASC")->result() ?? array();

        if($status == true){
            // echo $this->db->last_query();exit;
        }

        $npa_count = 0;
        $fromTime = strtotime($fromdate);
        $toTime = strtotime($todate);

        foreach ($result as $key => $value) {
            $npa_start = strtotime($value->npa_start_time);
            $npa_end = strtotime($value->npa_end_time);

            if($npa_start >= $fromTime && $npa_start <= $toTime || $toTime >= $npa_end && $fromTime <= $npa_end){
                $npaStart = $fromTime > $npa_start ? $fromTime : $npa_start;
                $npaEnd = $toTime > $npa_end ? $npa_end : $toTime;
                $npa_minutes = round(abs($npaEnd - $npaStart) / 60);
                $npa_count = $npa_count + $npa_minutes;
            }
        }
        return $npa_count;
    }
    // @Nilesh@25062024##Shift Hours data with NPA starttime endtime
    public function get_shift_data($company_id,$todate,$current_hour = ""){
        $wh = "";
        if($current_hour != "") :
            $wh = " WHERE '".$current_hour."' BETWEEN mt.starttime AND mt.endtime"; 
        endif;
        $result = $this->db->query("SELECT mt.shift_id,mt.shift_name,mt.hour_start_time,mt.hour_end_time,mt.starttime,mt.endtime,(CASE WHEN mt.npa_start_Time != '00:00:00' THEN CONCAT((CASE WHEN mt.npa_start_Time >= '00:00:00' THEN DATE(mt.endtime) ELSE DATE(mt.starttime) END), ' ', mt.npa_start_Time) ELSE '0000-00-00 00:00:00'END) AS npa_start_time,(CASE WHEN mt.npa_end_time != '00:00:00' THEN CONCAT(DATE(mt.endtime),' ',mt.npa_end_time) ELSE '0000-00-00 00:00:00' END) AS npa_end_time,mt.available_minutes,mt.npa_time FROM (SELECT q.shift_id,q.shift_name,q.npa_time,q.hour_start_time,q.hour_end_time,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END) AS starttime,q.endtime,q.npa_start_Time,q.npa_end_time,ROUND(((TIMESTAMPDIFF(SECOND,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END),q.endtime)) / 60) - q.npa_time) AS available_minutes FROM(SELECT sf.shift_id,sf.shift_name,sh.npa_time,sh.hour_start_time,sh.hour_end_time,CASE WHEN sh.hour_start_time >= '00:00:00' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$todate."' + INTERVAL 1 DAY, ' ', sh.hour_start_time) ELSE CONCAT('".$todate."', ' ', sh.hour_start_time) END AS starttime,CASE WHEN sh.hour_end_time >= '00:00:00' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$todate."' + INTERVAL 1 DAY, ' ', sh.hour_end_time)ELSE CONCAT('".$todate."', ' ', sh.hour_end_time) END AS endtime,sh.npa_start_Time,sh.npa_end_time FROM tbl_shift_hours AS sh JOIN tbl_shift AS sf ON sf.shift_id = sh.shift_id WHERE sf.company_id = ".$company_id." AND sh.deleted_at = '0000-00-00 00:00:00' AND sf.deleted_at = '0000-00-00 00:00:00') AS q) AS mt ".$wh." ORDER BY mt.starttime ASC");

        if($current_hour != "") :
            return $result->num_rows() > 0 ? $result->row() : array();
        else:
            return $result->num_rows() > 0 ? $result->result() : array();
        endif;
    }
    // end

    // @Nilesh@09072024##get quarterly table from date and location id
    public function get_table($location_id,$date,$type="row"){
        $current_quarter = ceil(date('n') / 3);
        $first_date = date('Y-m-d', strtotime(date('Y') . '-' . (($current_quarter * 3) - 2) . '-1'));
        $last_date = date('Y-m-t', strtotime(date('Y') . '-' . (($current_quarter * 3)) . '-1'));

        if($type == "countbool"){
            if(strtotime($date) >= strtotime($first_date) && strtotime($date) <= strtotime($last_date)){
                return "plc_floattable_".$location_id."_countbool";
            }else{
                $current_quarter = ceil(date('n',strtotime($date)) / 3);
                $year = date('Y',strtotime($date));
                $tablename = "plc_floattable_".$location_id."_processed_q".$current_quarter."_".$year;
                if(!$this->db->table_exists($tablename)){
                    $tablename = "plc_floattable_".$location_id."_countbool";
                }
                return $tablename;
            }
        }else{
            if(strtotime($date) >= strtotime($first_date) && strtotime($date) <= strtotime($last_date)){
                return "plc_floattable_".$location_id;
            }else{
                $current_quarter = ceil(date('n',strtotime($date)) / 3);
                $year = date('Y',strtotime($date));
                $tablename = "plc_floattable_".$location_id."_q".$current_quarter."_".$year;
                if(!$this->db->table_exists($tablename)){
                    $tablename = "plc_floattable_".$location_id;
                }
                return $tablename;
            }
        }

        // echo "quarter ".$current_quarter." start date : ".$first_date." end date : ".$last_date;

    }
    // @Nilesh@10072024##modules wise resources list 
    public function get_modules_wise_resource($modules_ids){
        $res = $this->db->query("SELECT l.location_id,l.location_name,l.company_id FROM locations AS l JOIN machine_maps AS mp ON mp.location_id = l.location_id WHERE l.deleted_at = '0000-00-00 00:00:00'  AND mp.module_id IN(".implode(',',$modules_ids).") AND l.location_status = '1' AND l.compatibility_status = '1' GROUP BY l.location_id ORDER BY l.location_id");
        // echo $this->db->last_query();
        return $res->num_rows() > 0 ? $res->result() : array();
    }
    // @Nilesh@15072024##check plan status 
    public function get_plan_status($location_id,$plan_id){
        return $this->db->query("SELECT q.* FROM (SELECT id,location_id,mould_id,plan_date,total_plan_production,CONCAT(start_date,' ',start_time) AS plan_start,CONCAT(end_date,' ',end_time) AS plan_end FROM tbl_production_planning WHERE location_id = ".$location_id." ) AS q WHERE q.id= ".$plan_id." AND ('".CURRENT_DATETIME."' BETWEEN q.plan_start AND q.plan_end OR '".CURRENT_DATETIME."' <=  q.plan_start)")->result() ?? "";
    }
    // end
    // @Nilesh@15072024##-check plan expiry minutes 
    public function plan_expiry_minutes($location_id){
        return $this->db->query("SELECT q.* FROM (SELECT id,location_id,mould_id,plan_date,total_plan_production,CONCAT(start_date,' ',start_time) AS plan_start,CONCAT(end_date,' ',end_time) AS plan_end,TIMESTAMPDIFF(MINUTE, '".CURRENT_DATETIME."',CONCAT(end_date,' ',end_time)) AS minute_difference,production_status FROM tbl_production_planning WHERE location_id = ".$location_id.") AS q WHERE '".CURRENT_DATETIME."' BETWEEN q.plan_start AND q.plan_end AND q.production_status = 1")->row() ?? "";
    }
    // end
    // @Nilesh@19072024##-created plan production data tranfer table dynamic on module and date basis
    public function get_production_table($model_id,$fromdate,$prefix = "combined_oee"){
        $month = date('m',strtotime($fromdate));
        $year = date('Y',strtotime($fromdate));
        $tablename = "tbl_".$prefix."_".$model_id."_".$month."_".$year;
        if($this->db->table_exists($tablename)){
            return $tablename;
        }else{
            $this->db->query("CREATE TABLE `".$tablename."` (`id` int NOT NULL AUTO_INCREMENT,`company_id` int DEFAULT '0',`module_id` int DEFAULT '0',`countbool_id` int DEFAULT NULL,`report_date` date DEFAULT NULL,`report_time` time DEFAULT NULL,`shift_date` date DEFAULT '0000-00-00',`starttime_working` datetime DEFAULT NULL,`endtime_working` datetime DEFAULT NULL,`shift` varchar(255) DEFAULT NULL,`machine_id` int DEFAULT NULL,`machine_name` varchar(255) DEFAULT NULL,`model_id` int DEFAULT NULL,`model_name` varchar(255) DEFAULT NULL,`ideal_cycle_time` double(16,2) DEFAULT NULL,`per_min_ideal_cycle_time_min` double(16,2) DEFAULT NULL,`available_minutes` double(16,2) DEFAULT NULL,`npa` double(16,2) DEFAULT NULL,`uptime` double(16,2) DEFAULT NULL,`downtime` double(16,2) DEFAULT NULL,`plan_production` double(16,2) DEFAULT NULL,`active_multipler` double(16,2) DEFAULT NULL,`ict_frequency` int DEFAULT '0',`cavity_weight` double(16,2) DEFAULT NULL,`machine_production` double(16,2) DEFAULT NULL,`actual_production` double(16,2) DEFAULT NULL,`performance` double(16,2) DEFAULT NULL,`availability` double(16,2) DEFAULT NULL,`quality` double(16,2) DEFAULT NULL,`oee` double(16,2) DEFAULT NULL,`created_at` datetime DEFAULT NULL,PRIMARY KEY (`id`))");
            
            return $tablename;
        }
        // echo $tablename;
    }
    // end

    // @Nilesh@29072024##- check already name exists 
    public function checkAlreadyExitsName($array_arg)
    {
        $tablename = $array_arg['table'];
        $this->db->select("*",false);
        $this->db->where($array_arg['fieldname'], $array_arg['id']);
        if(isset($array_arg['fieldname2']) && isset($array_arg['id2']) && $array_arg['fieldname2'] !=null && $array_arg['id2'] !=null){
            $this->db->where($array_arg['fieldname2'], $array_arg['id2']);
        }
        if($array_arg['fieldnotequal'] !=null && $array_arg['fieldnotid'] !=null && $array_arg['fieldnotid'] !=''){
            $this->db->where($array_arg['fieldnotequal']."!=", $array_arg['fieldnotid']);
        }

        
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get($tablename)->row();
        // echo $this->db->last_query();exit;
        return $res;
    }
    // end

    // @Nilesh@14082024 ## -  check model plan exists 
    public function checkModelPlanExits($model_id){
        return $this->db->query("SELECT mould_id,CONCAT(start_date,' ',start_time) AS startdate,CONCAT(end_date,' ',end_time) AS enddate FROM tbl_production_planning WHERE mould_id = ".$model_id." AND '".CURRENT_DATETIME."' BETWEEN CONCAT(start_date,' ',start_time) AND CONCAT(end_date,' ',end_time)")->row() ?? "";
    }
    // end

    // @Nilesh@19112024##-Line wise model list 
    public function get_model_list($line_id){
        return $this->db->query("SELECT * FROM tbl_mould_planning WHERE FIND_IN_SET(".$line_id.",line_id) AND deleted_at = '0000-00-00 00:00:00' ORDER BY mould_id DESC")->result() ?? array();
    }
    // end

    // @Nilesh@03122024##-line map list model wise  
    public function line_name_list($line_id){
        $db_name = $this->db->database;
        return $this->db->query("SELECT GROUP_CONCAT(line_name) AS line_name FROM ".$db_name.".lines WHERE deleted_at = '0000-00-00 00:00:00' AND line_id IN (".$line_id.")")->row()->line_name ?? "";
    }
    // end
    // @Nilesh@16122024##check machine planning enable 
    public function check_machine_planning_status($ids){
        $this->db->select("GROUP_CONCAT(location_id) AS location_id");
        $this->db->from("locations");
        $this->db->where("compatibility_status",'1');
        $this->db->where("planning_required_status",1);
        $this->db->where("location_status",1);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where_in("location_id",explode(",",$ids));
        return $this->db->get()->row()->location_id ?? "";
        
    }
    // @Nilesh@@260325##-module base report data
    public function get_module_report_data($module_id,$report_type){
        $this->db->select("lb.id, lb.report_name");
        $this->db->from("tbl_iot_report_label AS lb");
        $this->db->join("tbl_iot_report_list AS ir", "ir.id = lb.report_id");
        $this->db->where([
            "lb.module_id"    => $module_id,
            "lb.report_status" => 1,
            "ir.report_status" => '1',
            "ir.report_type"   => $report_type
        ]);

        $result = $this->db->get()->row_array();
        return $result['report_name'] ?? "";

    }

    // @Nilesh@06102025#- get data model list module wise 
    public function get_data_model_list($module_id,$company_id){
        $this->db->select('*');
        $this->db->from('data_model');
        $this->db->where("FIND_IN_SET('".$module_id."', module_id) !=", 0, FALSE); 
        $this->db->where("company_id",$company_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $result = $this->db->get();
        return $result->num_rows() > 0 ? $result->result() : array();
    }

    // @Nilesh@05032026##- get module  or company base system report with user access 
    public function get_system_report($arg){

        return true; //@kiran@13032026 - Functionality removed related to report access

        $this->db->select("
            mt.id, 
            mt.report_name, 
            mt.report_type, 
            mt.report_url, 
            mt.module_type, 
            rp.user_ids, 
            rp.module_id, 
            rp.company_id,
            COALESCE(rp.report_name, mt.report_name) AS display_report_name
        ", FALSE); // FALSE prevents escaping of the COALESCE function

        $this->db->from('tbl_iot_report_list AS mt');

        // Joining the tables
        $this->db->join('tbl_iot_report_label AS rp', 'rp.report_id = mt.id');

        // Adding the WHERE conditions
        $this->db->where('mt.module_type', $arg['module_type']);
        $this->db->where('mt.report_version', 0);
        $this->db->where('mt.report_status', '1');
        $this->db->where('rp.company_id', $arg['company_id']);
        $this->db->where('rp.module_id', $arg['module_id']);
        $this->db->where('mt.report_type',$arg['report_type']);
        $this->db->where("mt.deleted_at","0000-00-00 00:00:00");
        $this->db->where("mt.deleted_at","0000-00-00 00:00:00");

        $query = $this->db->get();
        $row = $query->row(); // Returns NULL if no record exists

        if (!$row) {
            return false;
        }

        // Role 2 (Admin/SuperUser) gets full access immediately
        if (isset($arg['user_role']) && $arg['user_role'] == 2) {
            return $row;
        }

        // Access Control Logic
        if (!empty($row->user_ids)) {
            $allowed_users = explode(",", $row->user_ids);
            
            // Check if current user_id exists in the allowed list
            if (in_array($arg['user_id'], $allowed_users)) {
                return $row;
            }
        } else {
            // If user_ids is empty/null, decide your default:
            // Return $row if "No users defined" means "Everyone has access"
            return $row; 
        }

        return false;
    }

    // @Nilesh@16032026##-get machine list module base or order sequence base
    public function get_machine_order_base($module_id,$company_id){
        $query = $this->db->query("SELECT la.location_id,la.company_id,m.module_id,la.location_name,la.compatibility_status,la.batch_status,la.order_sequence FROM machine_maps m LEFT JOIN locations AS la ON m.location_id = la.location_id WHERE m.module_id = ".$module_id." AND la.company_id = ".$company_id." AND la.location_status = '1' AND(la.compatibility_status = '1' || la.batch_compatible = '1') AND la.dashboard_status = '1' AND m.deleted_at = '0000-00-00 00:00:00' AND la.deleted_at = '0000-00-00 00:00:00' ORDER BY (CASE WHEN (la.order_sequence = 0 OR la.order_sequence IS NULL) THEN la.location_id ELSE la.order_sequence END) ASC");

        return $query->num_rows() > 0 ? $query->result() : array();

    }

    function encrypt($string)
    {
        $result = '';

        $key = "TechFilesKiran#12@4230";

        for ($i = 0; $i < strlen($string); $i++) {

            $char = substr($string, $i, 1);

            $keychar = substr($key, ($i % strlen($key)) - 1, 1);

            $char = chr(ord($char) + ord($keychar));

            $result .= $char;
        }



        return base64_encode($result);
    }

    function decrypt($string)
    {
        $result = '';
        $key = "TechFilesKiran#12@4230";
        $string = base64_decode($string);
        for ($i = 0; $i < strlen($string); $i++) {

            $char = substr($string, $i, 1);

            $keychar = substr($key, ($i % strlen($key)) - 1, 1);

            $char = chr(ord($char) - ord($keychar));

            $result .= $char;
        }
        return $result;
    }
} 
?>