<?php 
Class ThingsConnectReportModel extends CI_Model {
    public function __construct(){
        parent::__construct();
        $this->load->driver('cache');
        $this->cache = $this->cache->file;
    }
    public function shiftHourData($arg){
        $wh = "";
        if($arg->shift_id && $arg->shift_id > 0){
            $wh = " AND sh.shift_id = ".$arg->shift_id;
        }
        $sql = "SELECT mt.hour_id,mt.shift_id,mt.shift_name,mt.hour_start_time,mt.hour_end_time,mt.npa_time,mt.starttime,mt.endtime,mt.available_minutes FROM (SELECT q.id AS hour_id,q.shift_id,q.shift_name,q.hour_start_time,q.hour_end_time,q.npa_time,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END) AS starttime,q.endtime,ROUND(((TIMESTAMPDIFF(SECOND,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END),q.endtime)) / 60) - q.npa_time) AS available_minutes FROM(SELECT sh.id,sh.shift_id,sf.shift_name,sh.hour_start_time,sh.hour_end_time,sh.npa_time,CASE WHEN sh.hour_start_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$arg->company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$arg->fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_start_time) ELSE CONCAT('".$arg->fromdate."', ' ', sh.hour_start_time) END AS starttime,CASE WHEN sh.hour_end_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$arg->company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$arg->fromdate."' + INTERVAL 1 DAY, ' ', sh.hour_end_time)ELSE CONCAT('".$arg->fromdate."', ' ', sh.hour_end_time) END AS endtime FROM tbl_shift_hours AS sh JOIN tbl_shift AS sf ON sf.shift_id = sh.shift_id WHERE sf.company_id = ".$arg->company_id." ".$wh." AND sh.deleted_at = '0000-00-00 00:00:00' AND sf.deleted_at = '0000-00-00 00:00:00') AS q ) AS mt ORDER BY mt.starttime ASC ";

        if ($arg->offset >= 0 && $arg->pagelimit > 0) {
            $this->db->limit($arg->pagelimit, $arg->offset);
            $sql .= "LIMIT ".$arg->offset.",".$arg->pagelimit;
        }
        $res = $this->db->query($sql);

        if (!$res->num_rows() > 0) {
            return false;
        }

        $data = $res->result();
        return $data;
    }

    public function get_ideal_cycle_time_new($model_id,$resource_id){
		$this->db->select("round(AVG(ideal_cycle_time) / 60000 ,4) as ideal_cycle_time");
		$this->db->from("tbl_mould_planning");
		// $this->db->where("location_id",$resource_id);
		$this->db->where("mould_id",$model_id);
		$res = $this->db->get();
		return $res->num_rows() > 0 ? $res->row()->ideal_cycle_time : 0;
	}
}
?>