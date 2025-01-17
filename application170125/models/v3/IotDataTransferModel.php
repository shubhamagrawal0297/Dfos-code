<?php 
Class IotDataTransferModel extends CI_Model {
    public function __construct(){
        parent::__construct();
        $this->load->driver('cache');
        $this->cache = $this->cache->file;
    }

    // @Nilesh@15112024##-get module id wise map machine or resource list 
    public function moduleWiseLoction($module_id = 0,$location_id = 0){
        $wh = "";
        if($location_id > 0){
            $wh = "AND l.location_id = ".$location_id;
        }
        return $this->db->query("SELECT l.location_id,l.location_name,l.company_id FROM locations AS l JOIN machine_maps AS mp ON mp.location_id = l.location_id WHERE l.deleted_at = '0000-00-00 00:00:00' ".$wh." AND mp.module_id = ".$module_id." AND l.location_status = '1' AND l.compatibility_status = '1' GROUP BY l.location_id ORDER BY l.location_id")->result() ?? "";
    }

    // @Nilesh@15112024##- auto combined data table ganarate module wise and month and year wise 
    public function autoCombinedTableGanarate($model_id,$fromdate,$prefix = "combined_oee"){
        $month = date('m',strtotime($fromdate));
        $year = date('Y',strtotime($fromdate));
        $tablename = "tbl_".$prefix."_".$model_id."_".$month."_".$year;
        if($this->db->table_exists($tablename)){
            return $tablename;
        }else{
            $this->db->query("CREATE TABLE `".$tablename."` (`id` int NOT NULL AUTO_INCREMENT,`company_id` int DEFAULT '0',`module_id` int DEFAULT '0',`countbool_id` int DEFAULT NULL,`report_date` date DEFAULT NULL,`report_time` time DEFAULT NULL,`shift_date` date DEFAULT NULL,`starttime_working` datetime DEFAULT NULL,`endtime_working` datetime DEFAULT NULL,`shift` varchar(255) DEFAULT NULL,`machine_id` int DEFAULT NULL,`machine_name` varchar(255) DEFAULT NULL,`model_id` int DEFAULT NULL,`model_name` varchar(255) DEFAULT NULL,`ideal_cycle_time` double(16,4) DEFAULT NULL,`per_min_ideal_cycle_time_min` double(16,4) DEFAULT NULL,`available_minutes` double(16,2) DEFAULT NULL,`npa` double(16,2) DEFAULT NULL,`uptime` double(16,2) DEFAULT NULL,`downtime` double(16,2) DEFAULT NULL,`plan_production` double(16,2) DEFAULT NULL,`active_multipler` double(16,2) DEFAULT NULL,`ict_frequency` int DEFAULT '0',`cavity_weight` double(16,2) DEFAULT NULL,`machine_production` double(16,2) DEFAULT NULL,`actual_production` double(16,2) DEFAULT NULL,`created_at` datetime DEFAULT NULL,PRIMARY KEY (`id`))");
            
            return $tablename;
        }
    }

    // @Nilesh@15112024##- get minutes wise plan production data from raw table & plan production table & shift data 
    public function get_machine_data_transfer_result($arg = array())
    {
        $cond = "WHERE t1.created_at BETWEEN '".$arg['shift_fromdate']."' AND '".$arg['shift_enddate']."'";
        $sql = $this->db->query("SELECT mt.company_id,mt.module_id,mt.countbool_id,mt.report_date,mt.report_time,'".$arg['fromdate']."' AS shift_date,mt.starttime_working,mt.endtime_working,mt.shift,mt.machine_id,mt.machine_name,mt.model_id,mt.model_name,mt.ideal_cycle_time,mt.per_min_ideal_cycle_time_min,mt.npa,mt.available_minutes,mt.uptime,mt.downtime,ifnull(mt.plan_production,0) AS plan_production,mt.active_multipler,(CASE WHEN mt.per_min_ideal_cycle_time_min > 1 THEN ROUND((CASE WHEN mt.ideal_cycle_time IS NOT NULL THEN (mt.ideal_cycle_time / 60000) ELSE 1 END),2) ELSE 1 END) AS ict_frequency,mt.cavity_weight,mt.machine_production,mt.actual_production,mt.created_at FROM(SELECT t1.id AS countbool_id,DATE(t1.created_at) AS report_date,TIME(t1.created_at) AS report_time,st.starttime AS starttime_working,st.endtime AS endtime_working,st.shift_name AS shift,".$arg['company_id']." AS company_id,".$arg['module_id']." AS module_id,".$arg['location_id']." AS machine_id,'".$arg['location_name']."' AS machine_name,ifnull(p1.model_id,0) AS model_id,ifnull(p1.mould_name,'') AS model_name,ifnull(p1.ideal_cycle_time,0) AS ideal_cycle_time,ROUND(CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END,4) AS per_min_ideal_cycle_time_min,(CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) AS npa,(CASE WHEN ".$arg['machine_status_tag']." IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END) AS available_minutes,CASE WHEN t1.".$arg['machine_status_tag']." = 1 THEN 1 ELSE 0 END AS uptime,CASE WHEN t1.".$arg['machine_status_tag']." = 0 THEN 1 ELSE 0 END AS downtime,(CASE WHEN (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) = 0 THEN ROUND(p1.total_plan_production / p1.available_minutes,2) ELSE 0 END) AS plan_production,ifnull(p1.active_cavities,0) AS active_multipler,ifnull(p1.ict_frequency,0) AS ict_frequency,(CASE WHEN p1.cavity_weight IS NOT NULL AND p1.cavity_weight > 0 THEN p1.cavity_weight ELSE 0 END) AS cavity_weight,t1.".$arg['production_tag']." as machine_production,ROUND(t1.".$arg['production_tag']." * (CASE WHEN p1.active_cavities IS NOT NULL AND p1.active_cavities > 0 THEN p1.active_cavities ELSE 1 END)) AS actual_production,t1.created_at FROM  ".$arg['tablename']." AS t1 LEFT JOIN tbl_production_planning_data AS  p1 ON t1.created_at BETWEEN p1.starttime_working AND p1.endtime_working AND p1.resource_id = ".$arg['location_id']." JOIN (SELECT mt.shift_name,mt.starttime,mt.endtime,(CASE WHEN mt.npa_start_Time != '00:00:00' THEN CONCAT((CASE WHEN mt.npa_start_Time >= '00:00:00' THEN DATE(mt.endtime) ELSE DATE(mt.starttime) END), ' ', mt.npa_start_Time)ELSE '0000-00-00 00:00:00'END) AS npa_start_time,(CASE WHEN mt.npa_end_time != '00:00:00' THEN CONCAT(DATE(mt.endtime),' ',mt.npa_end_time) ELSE '0000-00-00 00:00:00' END) AS npa_end_time,mt.available_minutes,mt.npa_time FROM (SELECT q.shift_name,q.npa_time,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END) AS starttime,q.endtime,q.npa_start_Time,q.npa_end_time,ROUND(((TIMESTAMPDIFF(SECOND,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END),q.endtime)) / 60) - q.npa_time) AS available_minutes FROM(SELECT sf.shift_name,sh.npa_time,CASE WHEN sh.hour_start_time >= '00:00:00' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$arg['company_id']." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$arg['fromdate']."' + INTERVAL 1 DAY, ' ', sh.hour_start_time) ELSE CONCAT('".$arg['fromdate']."', ' ', sh.hour_start_time) END AS starttime,CASE WHEN sh.hour_end_time >= '00:00:00' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$arg['company_id']." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$arg['fromdate']."' + INTERVAL 1 DAY, ' ', sh.hour_end_time)ELSE CONCAT('".$arg['fromdate']."', ' ', sh.hour_end_time) END AS endtime,sh.npa_start_Time,sh.npa_end_time FROM tbl_shift_hours AS sh JOIN tbl_shift AS sf ON sf.shift_id = sh.shift_id WHERE sf.company_id = ".$arg['company_id']." AND sh.deleted_at = '0000-00-00 00:00:00' AND sf.deleted_at = '0000-00-00 00:00:00') AS q) AS mt ORDER BY mt.starttime ASC) AS st ON t1.created_at BETWEEN st.starttime AND st.endtime ".$cond." AND t1.id NOT IN(SELECT countbool_id FROM ".$arg['data_insert_table']." WHERE machine_id = ".$arg['location_id'].") GROUP BY t1.id ORDER BY t1.id ASC ) AS mt");

        // return result array if found 
        return  $sql->num_rows() > 0 ? $sql->result() : array();
    }
}