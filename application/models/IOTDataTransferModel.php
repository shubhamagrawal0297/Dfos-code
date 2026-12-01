<?php 
class IOTDataTransferModel extends CI_Model
{
    function __construct()
	{
		parent::__construct();
	}

    // @Nilesh@26072024##- auto combined data table ganarate module wise and month and year wise 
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
    // end
    // @Nilesh@29072024##- EMS energy module data table creation
    public function EMSEnergyModuleTable($model_id,$fromdate,$prefix = "combined_ems"){
        $month = date('m',strtotime($fromdate));
        $year = date('Y',strtotime($fromdate));
        $tablename = "tbl_".$prefix."_".$model_id."_".$month."_".$year;
        if($this->db->table_exists($tablename)){
            return $tablename;
        }else{
            $this->db->query("CREATE TABLE `".$tablename."` (`id` int NOT NULL AUTO_INCREMENT,`resource_id` int DEFAULT '0',`floor_name` varchar(255) DEFAULT NULL,`panel_name` varchar(255) DEFAULT NULL,`device_name` varchar(255) DEFAULT NULL,`shift` varchar(255) DEFAULT NULL,`report_date` date DEFAULT NULL,`starttime` datetime DEFAULT NULL,`endtime` datetime DEFAULT NULL,`kw` DOUBLE DEFAULT NULL,`kwh` DOUBLE DEFAULT NULL,`a` DOUBLE DEFAULT NULL,`pf` DOUBLE DEFAULT NULL,`v_ll` DOUBLE DEFAULT NULL,`v_ln` DOUBLE DEFAULT NULL,`kvah` DOUBLE DEFAULT NULL,`frequency` DOUBLE DEFAULT NULL,`kwh_first_value` DOUBLE DEFAULT NULL,`kwh_last_value` DOUBLE DEFAULT NULL,`created_at` datetime DEFAULT NULL,PRIMARY KEY (`id`))");
            return $tablename;
        }
    }

    public function get_machine_data_transfer_result($arg = array())
    {
        $cond = "WHERE t1.created_at BETWEEN '".$arg['shift_fromdate']."' AND '".$arg['shift_enddate']."'";
        $sql = $this->db->query("SELECT mt.company_id,mt.module_id,mt.countbool_id,mt.report_date,mt.report_time,'".$arg['fromdate']."' AS shift_date,mt.starttime_working,mt.endtime_working,mt.shift,mt.machine_id,mt.machine_name,mt.model_id,mt.model_name,mt.ideal_cycle_time,mt.per_min_ideal_cycle_time_min,mt.npa,mt.available_minutes,mt.uptime,mt.downtime,ifnull(mt.plan_production,0) AS plan_production,mt.active_multipler,(CASE WHEN mt.per_min_ideal_cycle_time_min > 1 THEN ROUND((CASE WHEN mt.ideal_cycle_time IS NOT NULL THEN (mt.ideal_cycle_time / 60000) ELSE 1 END),2) ELSE 1 END) AS ict_frequency,mt.cavity_weight,mt.machine_production,mt.actual_production,mt.created_at FROM(SELECT t1.id AS countbool_id,DATE(t1.created_at) AS report_date,TIME(t1.created_at) AS report_time,st.starttime AS starttime_working,st.endtime AS endtime_working,st.shift_name AS shift,".$arg['company_id']." AS company_id,".$arg['module_id']." AS module_id,".$arg['location_id']." AS machine_id,'".$arg['location_name']."' AS machine_name,ifnull(p1.model_id,0) AS model_id,ifnull(p1.mould_name,'') AS model_name,ifnull(p1.ideal_cycle_time,0) AS ideal_cycle_time,ROUND(CASE WHEN p1.ideal_cycle_time IS NOT NULL THEN (p1.ideal_cycle_time / 60000) ELSE 0 END,4) AS per_min_ideal_cycle_time_min,(CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) AS npa,(CASE WHEN ".$arg['machine_status_tag']." IS NOT NULL THEN 1 - (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) ELSE 0 END) AS available_minutes,CASE WHEN t1.".$arg['machine_status_tag']." = 1 THEN 1 ELSE 0 END AS uptime,CASE WHEN t1.".$arg['machine_status_tag']." = 0 THEN 1 ELSE 0 END AS downtime,(CASE WHEN (CASE WHEN t1.created_at BETWEEN st.npa_start_time AND st.npa_end_time THEN 1  ELSE 0 END) = 0 THEN ROUND(p1.total_plan_production / p1.available_minutes,2) ELSE 0 END) AS plan_production,ifnull(p1.active_cavities,0) AS active_multipler,ifnull(p1.ict_frequency,0) AS ict_frequency,(CASE WHEN p1.cavity_weight IS NOT NULL AND p1.cavity_weight > 0 THEN p1.cavity_weight ELSE 0 END) AS cavity_weight,t1.".$arg['production_tag']." as machine_production,ROUND(t1.".$arg['production_tag']." * (CASE WHEN p1.active_cavities IS NOT NULL AND p1.active_cavities > 0 THEN p1.active_cavities ELSE 1 END)) AS actual_production,t1.created_at FROM  ".$arg['tablename']." AS t1 LEFT JOIN tbl_production_planning_data AS  p1 ON t1.created_at BETWEEN p1.starttime_working AND p1.endtime_working AND p1.resource_id = ".$arg['location_id']." JOIN (SELECT mt.shift_name,mt.starttime,mt.endtime,(CASE WHEN mt.npa_start_Time != '00:00:00' THEN CONCAT((CASE WHEN mt.npa_start_Time >= '00:00:00' THEN DATE(mt.endtime) ELSE DATE(mt.starttime) END), ' ', mt.npa_start_Time)ELSE '0000-00-00 00:00:00'END) AS npa_start_time,(CASE WHEN mt.npa_end_time != '00:00:00' THEN CONCAT(DATE(mt.endtime),' ',mt.npa_end_time) ELSE '0000-00-00 00:00:00' END) AS npa_end_time,mt.available_minutes,mt.npa_time FROM (SELECT q.shift_name,q.npa_time,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END) AS starttime,q.endtime,q.npa_start_Time,q.npa_end_time,ROUND(((TIMESTAMPDIFF(SECOND,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END),q.endtime)) / 60) - q.npa_time) AS available_minutes FROM(SELECT sf.shift_name,sh.npa_time,CASE WHEN sh.hour_start_time >= '00:00:00' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$arg['company_id']." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$arg['fromdate']."' + INTERVAL 1 DAY, ' ', sh.hour_start_time) ELSE CONCAT('".$arg['fromdate']."', ' ', sh.hour_start_time) END AS starttime,CASE WHEN sh.hour_end_time >= '00:00:00' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$arg['company_id']." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$arg['fromdate']."' + INTERVAL 1 DAY, ' ', sh.hour_end_time)ELSE CONCAT('".$arg['fromdate']."', ' ', sh.hour_end_time) END AS endtime,sh.npa_start_Time,sh.npa_end_time FROM tbl_shift_hours AS sh JOIN tbl_shift AS sf ON sf.shift_id = sh.shift_id WHERE sf.company_id = ".$arg['company_id']." AND sh.deleted_at = '0000-00-00 00:00:00' AND sf.deleted_at = '0000-00-00 00:00:00') AS q) AS mt ORDER BY mt.starttime ASC) AS st ON t1.created_at BETWEEN st.starttime AND st.endtime ".$cond." AND t1.id NOT IN(SELECT countbool_id FROM ".$arg['data_insert_table']." WHERE machine_id = ".$arg['location_id'].") GROUP BY t1.id ORDER BY t1.id ASC ) AS mt");

        // echo $this->db->last_query();exit;
        return  $sql->num_rows() > 0 ? $sql->result() : array();
    }

    // @Nilesh@26072024##- hourly plan data report data 
    public function hourlyReportData($arg){
      
        $searchvalue = "";
        if($arg['searchValue']){
            $searchvalue = " AND (model_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR  machine_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR shift LIKE " . $this->sqlSearchLike($arg['searchValue']) . ") ";
        }
        if($arg['is_limit']){
            $limit = " LIMIT ".(int) $arg['start'].",".(int) $arg['rowperpage']." ";
        }
        $shift_filter = "";
        if($arg['shift']){
            $shift_filter = "AND shift = '".$arg['shift']."'";
        }

        $res = $this->db->query("WITH main AS (SELECT shift_date,CONCAT(TIME(starttime_working), '-',TIME(endtime_working)) AS 'Hourr',TIME(starttime_working) AS shift_start,TIME(endtime_working) AS shift_end,shift,machine_id,machine_name,CASE WHEN model_name = '' THEN 'No Plan' ELSE model_name END AS 'Model',if((sum(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END)) > (CASE WHEN SUM(available_minutes) > 60 THEN 60 ELSE SUM(available_minutes) END),(CASE WHEN SUM(available_minutes) > 60 THEN 60 ELSE SUM(available_minutes) END),(sum(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END))) AS uptime,ROUND((CASE WHEN SUM(available_minutes) > 60 THEN 60 ELSE SUM(available_minutes) END) - if((sum(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END))>(CASE WHEN SUM(available_minutes) > 60 THEN 60 ELSE SUM(available_minutes) END),(CASE WHEN SUM(available_minutes) > 60 THEN 60 ELSE SUM(available_minutes) END),round(sum(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END))),0) AS down,(CASE WHEN SUM(available_minutes) > 60 THEN 60 ELSE SUM(available_minutes) END) AS am,SUM(plan_production) AS pp,SUM(actual_production) AS ap,( round( (sum((actual_production * per_min_ideal_cycle_time_min)/active_multipler)/(if((sum(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END))>(CASE WHEN SUM(available_minutes) > 60 THEN 60 ELSE SUM(available_minutes) END),(CASE WHEN SUM(available_minutes) > 60 THEN 60 ELSE SUM(available_minutes) END),(sum(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END))))) * 100,2)) AS Performance,ROUND((if((sum(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END))>(CASE WHEN SUM(available_minutes) > 60 THEN 60 ELSE SUM(available_minutes) END),(CASE WHEN SUM(available_minutes) > 60 THEN 60 ELSE SUM(available_minutes) END),round(sum(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END)))/ (CASE WHEN SUM(available_minutes) > 60 THEN 60 ELSE SUM(available_minutes) END)) * 100,2) AS Availability FROM ".$arg['tablename']." WHERE machine_id IN (".$arg['machine_id'].") ".$shift_filter." AND DATE(shift_date) BETWEEN '".$arg['fromdate']."' AND '".$arg['todate']."' ".$searchvalue." GROUP BY 1, 2, 3, 4, 5, 6, 8),rej AS (SELECT reason_date,start_time,end_time,SUM(rejection_quantity) AS rejjj FROM tbl_up_down_time_reason WHERE resource_id IN(".$arg['machine_id'].") GROUP BY 1, 2),main_of_main AS (SELECT main.*,rej.rejjj FROM main LEFT JOIN rej ON main.shift_date = rej.reason_date AND main.shift_start = rej.start_time AND main.shift_end = rej.end_time) SELECT DATE_FORMAT(shift_date, '%Y-%m-%d') AS shift_date,hourr,shift,machine_id,machine_name,model,uptime,down,ROUND(am) AS am,ROUND(pp) AS pp,ROUND(ap) AS ap,COALESCE(rejjj, 0) AS Rej,ROUND(Performance, 2) AS P,ROUND(Availability, 2) AS A,ROUND((ap - COALESCE(rejjj, 0)) / ap * 100, 2) AS Q,ROUND(((Performance) * (Availability) * ((ap - COALESCE(rejjj, 0)) / ap * 100)) / 10000, 2) AS OEE FROM main_of_main ".$limit);

    
        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }

        // echo $this->db->last_query();exit;

        $result = $res->result();
    
        if($arg['is_total']){
            return count($result);
        }
        
        $data = $result;
        return $data;
    }
    // end

    // @Nilesh@26072024##- hourly plan data report data 
    public function dailyReportData($arg){
      
        $searchvalue = "";
        if($arg['searchValue']){
            $searchvalue = " AND (t1.model_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR  t1.machine_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR t1.shift LIKE " . $this->sqlSearchLike($arg['searchValue']) . ") ";
        }
        if($arg['is_limit']){
            $limit = " LIMIT ".(int) $arg['start'].",".(int) $arg['rowperpage']." ";
        }
        $shift_filter = "";
        if($arg['shift']){
            $shift_filter = "AND t1.shift = '".$arg['shift']."'";
        }

        $res = $this->db->query("WITH cte1 AS (SELECT shift_date AS dt,shift,machine_id,machine_name,model_name,model_id,SUM(npa) AS npa,SUM(CASE WHEN npa = 1 THEN 0 ELSE uptime END) AS uptime,SUM(CASE WHEN npa = 1 THEN 0 ELSE downtime END) AS downtime,SUM(available_minutes) AS available_minutes,SUM(plan_production) AS plan_production,SUM(actual_production) AS actual_production,SUM(machine_production * per_min_ideal_cycle_time_min) / SUM(CASE WHEN npa = 1 THEN 0 ELSE uptime END) AS performance, ROUND(SUM(CASE WHEN npa = 1 THEN 0 ELSE uptime END) / SUM(available_minutes) * 100, 2) AS Availability FROM ".$arg['tablename']." t1 WHERE t1.machine_id = ".$arg['machine_id']." AND t1.plan_production != 0 ".$shift_filter." AND t1.shift_date BETWEEN '".$arg['fromdate']."' AND '".$arg['todate']."' ".$searchvalue." GROUP BY  t1.model_id, t1.machine_id, t1.shift_date)  SELECT DATE_FORMAT(dt, '%Y-%m-%d') AS shift_date,shift,machine_name,COALESCE(model_name, 'No Plan') AS model_name,npa,uptime,downtime,ROUND(available_minutes) AS available_minutes,ROUND(plan_production) AS plan_production,ROUND(actual_production) AS actual_production,Availability,ROUND(performance * 100, 2) AS performance,ROUND(((SUM(actual_production) - IFNULL(SUM(rejection_quantity), 0)) / SUM(actual_production)) * 100, 2) AS quality,ROUND(((performance * 100) * Availability * (ROUND(((SUM(actual_production) - IFNULL(SUM(rejection_quantity), 0)) / SUM(actual_production)) * 100, 2))) / 10000, 2) AS oee,SUM(COALESCE(rejection_quantity, 0)) AS rejection FROM cte1 LEFT JOIN tbl_up_down_time_reason t4 ON t4.reason_date = dt AND cte1.machine_id = t4.resource_id AND cte1.model_id = t4.model_id GROUP BY cte1.model_id, cte1.machine_id, cte1.dt ORDER BY dt, cte1.machine_id ASC ".$limit);
    
        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();
    
        if($arg['is_total']){
            return count($result);
        }
        
        $data = $result;
        return $data;
    }
    // end

    // @Nilesh@26072024##- hourly plan data report data 
    public function multiMachineReportData($arg){
        if(empty($arg['machine_id'])){
            return false;
        }
        $locationIds = is_array($arg['machine_id']) ? implode(",",array_filter($arg['machine_id'])) : "";

        // print_r($locationIds);exit;

        $searchvalue = "";
        if($arg['searchValue']){
            $searchvalue = " AND (t1.model_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR  t1.machine_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR t1.shift LIKE " . $this->sqlSearchLike($arg['searchValue']) . ") ";
        }
        if($arg['is_limit']){
            $limit = " LIMIT ".(int) $arg['start'].",".(int) $arg['rowperpage']." ";
        }
        $shift_filter = "";
        if($arg['shift']){
            $shift_filter = "AND t1.shift = '".$arg['shift']."'";
        }

        $res = $this->db->query("WITH cte1 AS (SELECT shift_date AS dt,shift,machine_id,machine_name,model_name,model_id,SUM(npa) AS npa,SUM(CASE WHEN npa = 1 THEN 0 ELSE uptime END) AS uptime,SUM(CASE WHEN npa = 1 THEN 0 ELSE downtime END) AS downtime,SUM(available_minutes) AS available_minutes,SUM(plan_production) AS plan_production,SUM(actual_production) AS actual_production,SUM(machine_production * per_min_ideal_cycle_time_min) / SUM(CASE WHEN npa = 1 THEN 0 ELSE uptime END) AS performance, ROUND(SUM(CASE WHEN npa = 1 THEN 0 ELSE uptime END) / SUM(available_minutes) * 100, 2) AS Availability FROM ".$arg['tablename']." t1 WHERE t1.machine_id IN(".$locationIds.") AND t1.plan_production != 0 ".$shift_filter." AND t1.shift_date BETWEEN '".$arg['fromdate']."' AND '".$arg['todate']."' ".$searchvalue." GROUP BY  t1.model_id, t1.machine_id, t1.shift_date ORDER BY t1.machine_id,t1.shift_date)  SELECT DATE_FORMAT(dt, '%Y-%m-%d') AS shift_date,shift,machine_name,COALESCE(model_name, 'No Plan') AS model_name,npa,uptime,downtime,ROUND(available_minutes) AS available_minutes,ROUND(plan_production) AS plan_production,ROUND(actual_production) AS actual_production,Availability,ROUND(performance * 100, 2) AS performance,ROUND(((SUM(actual_production) - IFNULL(SUM(rejection_quantity), 0)) / SUM(actual_production)) * 100, 2) AS quality,ROUND(((performance * 100) * Availability * (ROUND(((SUM(actual_production) - IFNULL(SUM(rejection_quantity), 0)) / SUM(actual_production)) * 100, 2))) / 10000, 2) AS oee,SUM(COALESCE(rejection_quantity, 0)) AS rejection FROM cte1 LEFT JOIN tbl_up_down_time_reason t4 ON t4.reason_date = dt AND cte1.machine_id = t4.resource_id AND cte1.model_id = t4.model_id GROUP BY cte1.model_id, cte1.machine_id, cte1.dt ORDER BY cte1.machine_id,dt ASC ".$limit);

        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();
    
        if($arg['is_total']){
            return count($result);
        }
        
        $data = $result;
        return $data;
    }
    // end

    // @Nilesh@06082024##-hourly plan production data transfer table creation
    public function autoCombineYearlyWisetable($model_id,$fromdate,$prefix = "combined_oee_hourly"){
        $year = date('Y',strtotime($fromdate));
        $tablename = "tbl_".$prefix."_".$model_id."_".$year;
        if($this->db->table_exists($tablename)){
            return $tablename;
        }else{
            $this->db->query("CREATE TABLE `".$tablename."` (`id` int NOT NULL AUTO_INCREMENT,`company_id` int DEFAULT '0',`module_id` int DEFAULT '0',`shift` varchar(255) DEFAULT NULL,`shift_date` date DEFAULT '0000-00-00',`starttime_working` datetime DEFAULT NULL,`endtime_working` datetime DEFAULT NULL,`machine_id` int DEFAULT NULL,`machine_name` varchar(255) DEFAULT NULL,`model_id` int DEFAULT NULL,`model_name` varchar(255) DEFAULT NULL,`available_minutes` double(16,2) DEFAULT NULL,`plan_production_minutes` double(16,2) DEFAULT NULL,`npa` double(16,2) DEFAULT NULL,`uptime` double(16,2) DEFAULT NULL,`downtime` double(16,2) DEFAULT NULL,`plan_production` double(16,2) DEFAULT NULL,`actual_production` double(16,2) DEFAULT NULL,`ideal_cycle_time` double(16,2) DEFAULT NULL,`active_multipler` double(16,2) DEFAULT NULL,`ict_frequency` int DEFAULT '0',`cavity_weight` double(16,2) DEFAULT NULL,`rejection` double(16,2) DEFAULT NULL,`rejection_percentage` double(16,2) DEFAULT NULL,`availability` double(16,2) DEFAULT NULL,`performance` double(16,2) DEFAULT NULL,`quality` double(16,2) DEFAULT NULL,`oee` double(16,2) DEFAULT NULL,`created_at` datetime DEFAULT '0000-00-00 00:00:00',PRIMARY KEY (`id`))");            
            return $tablename;
        }
    }
    // end

    // @Nilesh@06082024##- hourly data transfer cron 
    public function hourlyPlanDataQuery($machine_id,$combined_table,$fromdate,$insertTable){
        return $this->db->query("WITH cte1 AS (SELECT t1.company_id,t1.module_id,t1.shift_date,t1.shift,t1.starttime_working,t1.endtime_working,t1.machine_id,t1.machine_name,t1.model_id,t1.model_name,t1.ideal_cycle_time,SUM(t1.available_minutes) AS available_minutes,SUM(t1.npa) AS npa,SUM(CASE WHEN t1.npa = 1 THEN 0 ELSE t1.uptime END) AS uptime,SUM(CASE WHEN t1.npa = 1 THEN 0 ELSE t1.downtime END) AS downtime,SUM(t1.plan_production) AS plan_production,SUM(t1.actual_production) AS actual_production,t1.active_multipler,t1.ict_frequency,t1.cavity_weight,SUM(t1.machine_production * t1.per_min_ideal_cycle_time_min) / SUM(CASE WHEN t1.npa = 1 THEN 0 ELSE t1.uptime END) AS performance,ROUND(SUM(CASE WHEN t1.npa = 1 THEN 0 ELSE t1.uptime END) / SUM(t1.available_minutes) * 100, 2) AS availability FROM ".$combined_table." AS t1 WHERE t1.machine_id IN(".$machine_id.") AND DATE(t1.shift_date)  = '".$fromdate."' AND t1.endtime_working <= '".CURRENT_DATETIME."' GROUP BY t1.model_id, t1.machine_id, t1.shift_date,t1.starttime_working ORDER BY t1.machine_id,t1.shift_date,t1.starttime_working) SELECT t2.company_id,t2.module_id,DATE_FORMAT(t2.shift_date, '%Y-%m-%d') AS shift_date,t2.shift,t2.starttime_working,t2.endtime_working,t2.machine_id,t2.machine_name,t2.model_id,COALESCE(t2.model_name, 'No Plan') AS model_name,t2.available_minutes,t2.npa,t2.uptime,t2.downtime,t2.plan_production,t2.actual_production,t2.ideal_cycle_time,t2.active_multipler,t2.ict_frequency,t2.cavity_weight,SUM(COALESCE(t3.rejection_quantity, 0)) AS rejection,ROUND((SUM(COALESCE(t3.rejection_quantity, 0)) / t2.actual_production) * 100,2) AS rejection_percentage,t2.availability,ROUND(t2.performance * 100, 2) AS performance,ROUND(((SUM(t2.actual_production) - IFNULL(SUM(t3.rejection_quantity), 0)) / SUM(t2.actual_production)) * 100, 2) AS quality,ROUND(((t2.performance * 100) * t2.availability * (ROUND(((SUM(t2.actual_production) - IFNULL(SUM(t3.rejection_quantity), 0)) / SUM(t2.actual_production)) * 100, 2))) / 10000, 2) AS oee FROM cte1 AS t2 LEFT JOIN tbl_up_down_time_reason AS t3 ON t3.reason_date = t2.shift_date AND t2.machine_id = t3.resource_id AND t2.model_id = t3.model_id WHERE t2.starttime_working NOT IN (SELECT starttime_working FROM ".$insertTable." WHERE machine_id = t2.machine_id AND starttime_working = t2.starttime_working) GROUP BY t2.model_id, t2.machine_id, t2.shift_date,t2.starttime_working ORDER BY t2.machine_id,t2.shift_date,t2.starttime_working ASC;")->result() ?? array();
        // AND t1.plan_production != 0
    }
    // end
    // @Nilesh@06082024##- daily plan production data query
    public function dailyPlanDataQuery($machine_id,$combined_table,$fromdate){
        return $this->db->query("WITH cte1 AS (SELECT t1.company_id,t1.module_id,t1.shift_date,t1.shift,t1.starttime_working,t1.endtime_working,t1.machine_id,t1.machine_name,t1.model_id,t1.model_name,t1.ideal_cycle_time,SUM(t1.available_minutes) AS available_minutes,SUM(t1.npa) AS npa,SUM(CASE WHEN t1.npa = 1 THEN 0 ELSE t1.uptime END) AS uptime,SUM(CASE WHEN t1.npa = 1 THEN 0 ELSE t1.downtime END) AS downtime,SUM(t1.plan_production) AS plan_production,SUM(t1.actual_production) AS actual_production,t1.active_multipler,t1.ict_frequency,t1.cavity_weight,SUM(t1.machine_production * t1.per_min_ideal_cycle_time_min) / SUM(CASE WHEN t1.npa = 1 THEN 0 ELSE t1.uptime END) AS performance,ROUND(SUM(CASE WHEN t1.npa = 1 THEN 0 ELSE t1.uptime END) / SUM(t1.available_minutes) * 100, 2) AS availability FROM ".$combined_table." AS t1 WHERE t1.machine_id IN (".$machine_id.")AND t1.plan_production != 0 AND DATE(t1.shift_date) = '".$fromdate."' GROUP BY t1.model_id,t1.machine_id,t1.shift_date ORDER BY t1.machine_id,t1.shift_date) SELECT t2.company_id,t2.module_id,DATE_FORMAT(t2.shift_date, '%Y-%m-%d') AS shift_date,t2.shift,t2.starttime_working,t2.endtime_working,t2.machine_id,t2.machine_name,t2.model_id,COALESCE(t2.model_name, 'No Plan') AS model_name,t2.available_minutes,t2.npa,t2.uptime,t2.downtime,t2.plan_production,t2.actual_production,t2.ideal_cycle_time,t2.active_multipler,t2.ict_frequency,t2.cavity_weight,SUM(COALESCE(t3.rejection_quantity, 0)) AS rejection,ROUND((SUM(COALESCE(t3.rejection_quantity, 0)) / t2.actual_production) * 100, 2) AS rejection_percentage,t2.availability,ROUND(t2.performance * 100, 2) AS performance,ROUND(((SUM(t2.actual_production) - IFNULL(SUM(t3.rejection_quantity), 0)) / SUM(t2.actual_production)) * 100, 2) AS quality,ROUND(((t2.performance * 100) * t2.availability * (ROUND(((SUM(t2.actual_production) - IFNULL(SUM(t3.rejection_quantity), 0)) / SUM(t2.actual_production)) * 100, 2))) / 10000, 2) AS oee FROM cte1 AS t2 LEFT JOIN tbl_up_down_time_reason AS t3 ON t3.reason_date = t2.shift_date AND t2.machine_id = t3.resource_id AND t2.model_id = t3.model_id GROUP BY t2.model_id,t2.machine_id,t2.shift_date ORDER BY t2.machine_id,t2.shift_date ASC")->result() ?? array();
    }

    public function misProductionReportFilter($arg){
      
        $searchvalue = "";
        if($arg['searchValue']){
            $searchvalue = " AND (model_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR  machine_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR shift LIKE " . $this->sqlSearchLike($arg['searchValue']) . ") ";
        }
        if($arg['is_limit']){
            $limit = " LIMIT ".(int) $arg['start'].",".(int) $arg['rowperpage']." ";
        }
        $shift_filter = "";
        if($arg['shift']){
            $shift_filter = "AND sf.shift_name = '".$arg['shift']."'";
        }

        $res = $this->db->query("WITH shift_data AS (SELECT mt.shift_name,'".$arg['fromdate']."' AS shift_date,mt.hour_start_time,mt.hour_end_time,mt.starttime,mt.endtime,(CASE WHEN mt.npa_start_Time != '00:00:00' THEN CONCAT((CASE WHEN mt.npa_start_Time >= '00:00:00' THEN DATE(mt.endtime) ELSE DATE(mt.starttime) END), ' ', mt.npa_start_Time)ELSE '0000-00-00 00:00:00' END) AS npa_start_time,(CASE WHEN mt.npa_end_time != '00:00:00' THEN CONCAT(DATE(mt.endtime), ' ', mt.npa_end_time) ELSE '0000-00-00 00:00:00' END) AS npa_end_time,mt.available_minutes,mt.npa_time FROM (SELECT q.shift_name,q.hour_start_time,q.hour_end_time,q.npa_time,(CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END) AS starttime,q.endtime,q.npa_start_Time,q.npa_end_time,ROUND(((TIMESTAMPDIFF(SECOND, (CASE WHEN q.starttime >= q.endtime THEN CONCAT(q.starttime + INTERVAL -1 DAY) ELSE q.starttime END), q.endtime) / 60) - q.npa_time)) AS available_minutes FROM (SELECT sf.shift_name,sh.npa_time,sh.hour_start_time,sh.hour_end_time,CASE WHEN sh.hour_start_time >= '00:00:00' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$arg['company_id']." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$arg['fromdate']."' + INTERVAL 1 DAY, ' ', sh.hour_start_time) ELSE CONCAT('".$arg['fromdate']."', ' ', sh.hour_start_time) END AS starttime,CASE WHEN sh.hour_end_time >= '00:00:00' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$arg['company_id']." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$arg['fromdate']."' + INTERVAL 1 DAY, ' ', sh.hour_end_time)ELSE CONCAT('".$arg['fromdate']."', ' ', sh.hour_end_time) END AS endtime,sh.npa_start_Time,sh.npa_end_time FROM tbl_shift_hours AS sh JOIN tbl_shift AS sf ON sf.shift_id = sh.shift_id WHERE sf.company_id = ".$arg['company_id']." AND sh.deleted_at = '0000-00-00 00:00:00' AND sf.deleted_at = '0000-00-00 00:00:00' ".$shift_filter.") AS q) AS mt ),main AS (SELECT shift_date,MIN(created_at) AS prod_start,MAX(created_at) AS prod_end,CONCAT(TIME(starttime_working), '-', TIME(endtime_working)) AS Hourr,TIME(starttime_working) AS shift_start_hour,TIME(endtime_working) AS shift_end_hour,TIME(starttime_working) AS shift_start,TIME(endtime_working) AS shift_end,shift,machine_id,machine_name,CASE WHEN model_name = '' THEN 'No Plan' ELSE model_name END AS Model,IF((SUM(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END)) > (CASE WHEN SUM(available_minutes) > 60 THEN 60 ELSE SUM(available_minutes) END),(CASE WHEN SUM(available_minutes) > 60 THEN 60 ELSE SUM(available_minutes) END),(SUM(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END))) AS uptime,ROUND((CASE WHEN SUM(available_minutes) > 60 THEN 60 ELSE SUM(available_minutes) END) - IF((SUM(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END)) > (CASE WHEN SUM(available_minutes) > 60 THEN 60 ELSE SUM(available_minutes) END),(CASE WHEN SUM(available_minutes) > 60 THEN 60 ELSE SUM(available_minutes) END),ROUND(SUM(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END))), 0) AS down,(CASE WHEN SUM(available_minutes) > 60 THEN 60 ELSE SUM(available_minutes) END) AS am,SUM(plan_production) AS pp,SUM(actual_production) AS ap,ROUND((SUM((actual_production * per_min_ideal_cycle_time_min) / active_multipler) / (IF((SUM(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END)) > (CASE WHEN SUM(available_minutes) > 60 THEN 60 ELSE SUM(available_minutes) END),(CASE WHEN SUM(available_minutes) > 60 THEN 60 ELSE SUM(available_minutes) END),(SUM(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END))))) * 100, 2) AS Performance,ROUND((IF((SUM(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END)) > (CASE WHEN SUM(available_minutes) > 60 THEN 60 ELSE SUM(available_minutes) END),(CASE WHEN SUM(available_minutes) > 60 THEN 60 ELSE SUM(available_minutes) END),ROUND(SUM(CASE WHEN npa = 1 THEN 0 WHEN ict_frequency > 1 THEN uptime * ict_frequency ELSE uptime END))) / (CASE WHEN SUM(available_minutes) > 60 THEN 60 ELSE SUM(available_minutes) END)) * 100, 2) AS Availability FROM ".$arg['tablename']." WHERE machine_id IN (".$arg['machine_id'].") AND shift_date = '".$arg['fromdate']."' ".$searchvalue." GROUP BY shift_date, Hourr, shift_start, shift_end, shift, machine_id, machine_name, model_id),rej AS (SELECT reason_date,start_time,end_time,SUM(rejection_quantity) AS rejjj FROM tbl_up_down_time_reason WHERE resource_id IN (".$arg['machine_id'].") GROUP BY reason_date, start_time),oee_data AS (SELECT main.*, rej.rejjj FROM main LEFT JOIN rej ON main.shift_date = rej.reason_date AND main.shift_start = rej.start_time AND main.shift_end = rej.end_time)SELECT sd.shift_name,sd.shift_date,CONCAT(sd.hour_start_time, '-', sd.hour_end_time) AS Hourr,oee.prod_start,oee.prod_end,oee.model,oee.uptime,oee.down AS downtime,ROUND(oee.am) AS available_minutes,ROUND(oee.pp) AS plan_production,ROUND(oee.ap) AS actual_production,COALESCE(oee.rejjj, 0) AS rejection,ROUND(oee.Performance, 2) AS performance,ROUND(oee.Availability, 2) AS availability,ROUND((oee.ap - COALESCE(oee.rejjj, 0)) / oee.ap * 100, 2) AS quality,ROUND(((oee.Performance * oee.Availability * ((oee.ap - COALESCE(oee.rejjj, 0)) / oee.ap * 100)) / 10000), 2) AS oee  FROM shift_data AS sd LEFT JOIN oee_data AS oee ON sd.hour_start_time = oee.shift_start_hour AND sd.hour_end_time = oee.shift_end_hour ORDER BY sd.starttime ASC ".$limit);
    
        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();

        // echo $this->db->last_query();exit();
    
        if($arg['is_total']){
            return count($result);
        }
        
        $location_name = $this->SitefunctionIot->get_data_by_id("locations","location_id",$arg['machine_id'],"location_name",array(),"","","","row")->location_name ?? "";

        foreach ($result as $key => $value) {
            $result[$key]->machine_id = $arg['machine_id'];
            $result[$key]->machine_name = $location_name;

            if(empty($value->Model)){
                $result[$key]->Model = 'No Plan';
            }
            $result[$key]->uptime = $value->uptime && $value->uptime > 0 ? $value->uptime : 0; 
            $result[$key]->downtime = $value->downtime && $value->downtime > 0 ? $value->downtime : 0; 
            $result[$key]->available_minutes = $value->available_minutes && $value->available_minutes > 0 ? $value->available_minutes : 0; 
            $result[$key]->plan_production = $value->plan_production && $value->plan_production > 0 ? $value->plan_production : 0; 
            $result[$key]->actual_production = $value->actual_production && $value->actual_production > 0 ? $value->actual_production : 0; 
            $result[$key]->rejection = $value->rejection && $value->rejection > 0 ? $value->rejection : 0; 
            $result[$key]->availability = $value->availability && $value->availability > 0 ? $value->availability : 0; 
            $result[$key]->performance = $value->performance && $value->performance > 0 ? $value->performance : 0; 
            $result[$key]->quality = $value->quality && $value->quality > 0 ? $value->quality : 0; 
            $result[$key]->oee = $value->oee && $value->oee > 0 ? $value->oee : 0; 
        }


        $data = $result;
        return $data;
    }

    private function sqlSearchLike($value)
    {
        return $this->db->escape('%' . (string) $value . '%');
    }

}

?>