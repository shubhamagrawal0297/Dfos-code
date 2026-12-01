<?php
Class ThingsConnectReportModel extends CI_Model
{
	public function __construct(){
		parent::__construct();
		$this->load->model("IOTModel");
	}

	public function get_shift_wise_downtime_data($arg){
		$wh = "";
        if(!empty($arg['shift_id'])){
            $wh = " AND sf.shift_id = ".(int) $arg['shift_id']." ";
        }
        $fromdate = $this->db->escape_str((string) ($arg['fromdate'] ?? ''));
        $location_id = (int) ($arg['location_id'] ?? 0);
        $tag_id = (int) ($arg['tag_id'] ?? 0);
        $company_id = (int) ($arg['company_id'] ?? 0);
        $tablename = $this->reportTableName($arg["tablename"] ?? "");
        if ($tablename === '') {
            return array();
        }
       
        $res = $this->db->query("SELECT q.hour_id,q.shift_id,q.shift_name,q.hour_start_time,q.hour_end_time,q.starttime,q.endtime,q.npa_time,(ceil(TIMESTAMPDIFF(SECOND, q.starttime, q.endtime) / 60) - q.npa_time) as available_minutes,tp.model_id,tp.id AS production_id,tp.ict_frequency,(SELECT COUNT(t1.tag".$tag_id.") FROM ".$tablename." t1 WHERE t1.tag".$tag_id." = 1 AND (t1.created_at BETWEEN q.starttime AND q.endtime)) AS uptime,(SELECT COUNT(t1.tag".$tag_id.") FROM ".$tablename." t1 WHERE t1.tag".$tag_id." = 0 AND (t1.created_at BETWEEN q.starttime AND q.endtime)) AS downtime FROM (SELECT sh.id AS hour_id,sf.shift_id,sf.shift_name,sh.npa_time,sh.hour_start_time,sh.hour_end_time,(CASE WHEN (SELECT HOUR(start_time) AS start_hour FROM tbl_shift WHERE company_id = ".$company_id." AND deleted_at = '0000-00-00 00:00:00' ORDER BY shift_id ASC LIMIT 1) > HOUR(sh.hour_start_time) THEN CONCAT(DATE('".$fromdate."' + INTERVAL 1 DAY ),' ',sh.hour_start_time) ELSE CONCAT(DATE('".$fromdate."'),' ',sh.hour_start_time) END) AS starttime,(CASE WHEN (SELECT HOUR(st.hour_end_time) AS start_hour FROM tbl_shift_hours AS st WHERE st.shift_id IN(SELECT shift_id FROM tbl_shift WHERE company_id = ".$company_id." AND deleted_at = '0000-00-00 00:00:00' ORDER BY shift_id ASC) AND st.deleted_at = '0000-00-00 00:00:00' ORDER BY st.id ASC LIMIT 1) > HOUR(sh.hour_end_time) THEN CONCAT(DATE('".$fromdate."' + INTERVAL 1 DAY ),' ',sh.hour_end_time) ELSE CONCAT(DATE('".$fromdate."'),' ',sh.hour_end_time) END) AS endtime FROM tbl_shift AS sf JOIN tbl_shift_hours AS sh ON sh.shift_id = sf.shift_id WHERE sf.company_id = ".$company_id." ".$wh." AND sf.deleted_at = '0000-00-00 00:00:00' AND sh.deleted_at = '0000-00-00 00:00:00' ORDER BY sf.shift_id ASC ) AS q LEFT JOIN tbl_production_planning_data AS tp ON (tp.resource_id = ".$location_id." AND DATE(tp.report_date) = '".$fromdate."' AND tp.starttime_working >= q.starttime AND tp.endtime_working <= q.endtime)");

        return $res->num_rows() > 0 ? $res->result() : array();
	}

    public function get_shift_data($arg){

        $wh = "";
        if(!empty($arg['shift_id'])){
            $wh = " AND sf.shift_id = ".(int) $arg['shift_id']." ";
        }
        $fromdate = $this->db->escape_str((string) ($arg['fromdate'] ?? ''));
        $location_id = (int) ($arg['location_id'] ?? 0);
        $tagNumber = (int) ($arg['tag_id'] ?? 0);
        $tag_id = $tagNumber > 0 ? 'tag' . $tagNumber : '';
        $company_id = (int) ($arg['company_id'] ?? 0);
        $tablename = $this->reportTableName($arg["tablename"] ?? "");
        if ($tablename === '') {
            return array();
        }

        $res = $this->db->query("SELECT q.hour_id,q.shift_id,q.shift_name,q.hour_start_time,q.hour_end_time,q.starttime,q.endtime,q.npa_time,(ceil(TIMESTAMPDIFF(SECOND, q.starttime, q.endtime) / 60) - q.npa_time) as available_minutes,tp.model_id,tp.id AS production_id,(CASE WHEN tp.ict_frequency IS NOT NULL AND tp.ict_frequency > 0 THEN tp.ict_frequency ELSE 1 END) AS ict_frequency FROM (SELECT sh.id AS hour_id,sf.shift_id,sf.shift_name,sh.npa_time,sh.hour_start_time,sh.hour_end_time,(CASE WHEN (SELECT HOUR(start_time) AS start_hour FROM tbl_shift WHERE company_id = ".$company_id." AND deleted_at = '0000-00-00 00:00:00' ORDER BY shift_id ASC LIMIT 1) > HOUR(sh.hour_start_time) THEN CONCAT(DATE('".$fromdate."' + INTERVAL 1 DAY ),' ',sh.hour_start_time) ELSE CONCAT(DATE('".$fromdate."'),' ',sh.hour_start_time) END) AS starttime,(CASE WHEN (SELECT HOUR(st.hour_end_time) AS start_hour FROM tbl_shift_hours AS st WHERE st.shift_id IN(SELECT shift_id FROM tbl_shift WHERE company_id = ".$company_id." AND deleted_at = '0000-00-00 00:00:00' ORDER BY shift_id ASC) AND st.deleted_at = '0000-00-00 00:00:00' ORDER BY st.id ASC LIMIT 1) > HOUR(sh.hour_end_time) THEN CONCAT(DATE('".$fromdate."' + INTERVAL 1 DAY ),' ',sh.hour_end_time) ELSE CONCAT(DATE('".$fromdate."'),' ',sh.hour_end_time) END) AS endtime FROM tbl_shift AS sf JOIN tbl_shift_hours AS sh ON sh.shift_id = sf.shift_id WHERE sf.company_id = ".$company_id." ".$wh." AND sf.deleted_at = '0000-00-00 00:00:00' AND sh.deleted_at = '0000-00-00 00:00:00' ORDER BY sf.shift_id ASC ) AS q LEFT JOIN tbl_production_planning_data AS tp ON (tp.resource_id = '".$location_id."' AND DATE(tp.report_date) = '".$fromdate."' AND tp.starttime_working >= q.starttime AND tp.endtime_working <= q.endtime) ORDER BY q.hour_id ASC");

        $result = $res->num_rows() > 0 ? $res->result() : array();
        // echo "<pre>";print_r($result);exit;

        foreach ($result as $key => $value) {
            if($tag_id != ''){
                $total_timeup = $this->SitefunctionIot->get_data_by_id($tablename,$tag_id,0,"COUNT(".$tag_id.") AS downtime",array("created_at >="=>$value->starttime,"created_at <="=>$value->endtime))[0]->downtime ?? 0;
                $result[$key]->downtime = $total_timeup - $value->npa_time; 

                $uptimedata = $this->SitefunctionIot->get_data_by_id($tablename,$tag_id,1,"COUNT(".$tag_id.") AS uptime",array("created_at >="=>$value->starttime,"created_at <="=>$value->endtime))[0]->uptime ?? 0;
                $result[$key]->uptimeup = !empty($uptimedata) ? round($uptimedata * $value->ict_frequency) : 0; 
            }
        }

        return $result;

    }

    // @Nilesh@09072024##rejection data date wise 
    public function getRejectionData($location_id,$fromdate){
        return $this->db->query("SELECT resource_id,resource_name,model_id,mould_name,active_cavities,report_date,MIN(starttime_working) AS fromdate,MAX(endtime_working) AS todate,SUM(total_plan_production) AS plan_production FROM tbl_production_planning_data WHERE DATE(report_date) = '".$fromdate."' AND  resource_id = ".$location_id." GROUP BY model_id")->result() ?? "";
    }
    // @Nilesh@09072024##acutla shots get model wise 
    public function getShots($tablename,$productionTag,$fromdate,$todate){
        return $this->db->query("SELECT SUM(".$productionTag.") AS shots FROM ".$tablename." WHERE created_at BETWEEN '".$fromdate."' AND '".$todate."'")->row()->shots ?? 0;
    }
    // @Nilesh@09072024##rejection data date wise 
    public function getDowntimeData($location_id,$fromdate){
        return $this->db->query("SELECT resource_id,resource_name,model_id,mould_name,active_cavities,ict_frequency,report_date,MIN(starttime_working) AS fromdate,MAX(endtime_working) AS todate,SUM(total_plan_production) AS plan_production,SUM(available_minutes) AS available_minutes,SUM(total_hourly_npa) AS total_npa FROM tbl_production_planning_data WHERE DATE(report_date) = '".$fromdate."' AND  resource_id = ".$location_id." GROUP BY model_id")->result() ?? "";
    }
    // end

    // @nilesh@120820224##- downtime report data 
    public function downtimeReportData($arg){
        if(!$this->db->table_exists($arg['tablename'])){
            return false;
        }
        // echo "<pre>";print_r($arg);exit;
        $this->db->select("p.shift,p.shift_date,TIME(p.starttime_working) AS shift_hour_start,TIME(p.endtime_working) AS shift_hour_end,CONCAT(TIME(p.starttime_working),' - ',TIME(p.endtime_working)) AS hours,CONCAT(DATE(p.report_date), ' - ', TIME(p.report_time)) AS report_date_time,p.machine_id,p.machine_name,ROUND(SUM(p.uptime)) AS uptime,(CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN ROUND(SUM(p.available_minutes)) ELSE 0 end) AS available_minutes,ROUND(SUM(p.available_minutes)) AS hour_minutes,ROUND(SUM(p.npa)) AS npa,ROUND(SUM(p.available_minutes) - SUM(p.uptime)) AS stoptime,ROUND(SUM(p.downtime) - SUM(p.npa)) AS downtime,p.starttime_working,p.endtime_working,p.model_id,(CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN p.model_name ELSE CONCAT('No Plan (',ROUND(SUM(p.available_minutes)),' mins)') end) AS model_name");
        $this->db->from($arg['tablename']." AS p");

        $this->db->where("(p.shift_date BETWEEN '".$arg['fromdate']."' AND '".$arg['todate']."')");

        $resource_ids = implode(",", $arg['resource_id']);
        $this->db->where('(p.machine_id IN('.$resource_ids.'))');  // This is the WHERE clause

        $this->db->having("(hour_minutes > 0)");

        // @Nilesh@290425##planning active or inactive filter apply
        if(!empty($arg['planning_type']) && $arg['planning_type'] == 1){
            $this->db->where("(p.plan_production > 0)");
        }
        if(!empty($arg['planning_type']) && $arg['planning_type'] == 2){
            $this->db->where("(p.plan_production = 0 OR p.plan_production IS NULL)");
        }
        // end

        if(!empty($arg['shift'])){
            $this->db->where("p.shift", $arg['shift']);
        }
        if($arg['searchValue']){
            $this->db->having("(p.shift LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR p.machine_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . ")", null, false);
        }
        if(!empty($arg['rowperpage']) && $arg['rowperpage'] > 1 && $arg['is_limit']){
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }

        $this->db->group_by("p.starttime_working,p.machine_id,p.model_id");
        $this->db->order_by('report_date_time,p.starttime_working', 'ASC');
        $res = $this->db->get();

        // echo $this->db->last_query();exit;

        // echo "<br>";
        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();
    
        if($arg['is_total']){
            return count($result);
        }
        
        foreach ($result as $key => $value) {

            if($value->downtime <= 0){
                $value->downtime = 0;
            }else{
                $value->downtime = (int)$value->downtime;
            }
            // $station_master = $this->SitefunctionIot->get_station_master($value->machine_id,$hour_id,$fromdate);


            // echo $this->db->last_query();exit;

            $value->reasons_list = $this->SitefunctionIot->get_reason_list($resource_ids);

            $arg_array = array("resource_id" => $value->machine_id,"shift_date" => $value->shift_date, "shift_start" => $value->shift_hour_start, "shift_end" => $value->shift_hour_end, "model_id" => $value->model_id, "planned_status" => 1);
            $value->planned_downtime = $this->get_downtime_count($arg_array);
            $arg_array["planned_status"] = 0;
            $value->unplanned_downtime = $this->get_downtime_count($arg_array);
            
            // station master get
            $value->station_master = $this->db->query("SELECT GROUP_CONCAT(mt.master_name) AS station_master FROM tbl_hourly_downtime_reason AS dt JOIN tbl_station_master AS mt ON mt.id = dt.station_master_id WHERE dt.resource_id = ".$value->machine_id." AND dt.shift_hours_start = '".$value->shift_hour_start."' AND dt.shift_hours_end = '".$value->shift_hour_end."' AND DATE(dt.rejection_date) = '".$value->shift_date."' AND dt.deleted_at = '0000-00-00 00:00:00' AND dt.model_id = ".$value->model_id)->row()->station_master ?? "";

            // remark
            $value->remark = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","resource_id",$value->machine_id,"GROUP_CONCAT(remark) as remark",array("DATE(rejection_date)"=>$value->shift_date,"shift_hours_start"=>$value->shift_hour_start,"shift_hours_end"=>$value->shift_hour_end,"model_id" => $value->model_id),"","","","row")->remark ?? "";
            // echo $this->db->last_query();echo"<br>";

            // planned downtime 
            // $value->planned_downtime = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","resource_id",$value->machine_id,"SUM(downtime_minutes) as downtime_minutes",array("DATE(rejection_date)"=>$value->shift_date,"shift_hours_start"=>$value->shift_hour_start,"shift_hours_end"=>$value->shift_hour_end),"","","","row")->downtime_minutes ?? 0;
            // echo $this->db->last_query();exit;

            $downtime_reason = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","resource_id",$value->machine_id,"GROUP_CONCAT(rejection_id) as rejection_assigned",array("DATE(rejection_date)"=>$value->shift_date,"shift_hours_start"=>$value->shift_hour_start,"shift_hours_end"=>$value->shift_hour_end,"model_id" => $value->model_id),"","","","row");
            $reasons_ids = explode(",",$downtime_reason->rejection_assigned) ?? array();
            $static_reason = "";
            if(!empty($reasons_ids) && in_array(123456,$reasons_ids)){
                $static_reason .= "Planned Downtime,";
                $static_downtime_count = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","resource_id",$value->machine_id,"SUM(downtime_minutes) as downtime_minutes",array("rejection_id" => 123456,"DATE(rejection_date)"=>$value->shift_date,"shift_hours_start"=>$value->shift_hour_start,"shift_hours_end"=>$value->shift_hour_end,"model_id" => $value->model_id),"","","","row")->downtime_minutes ?? 0;
                $value->planned_downtime = $value->planned_downtime + $static_downtime_count;
            }
            if(!empty($reasons_ids) && in_array(123457,$reasons_ids)){
                $static_reason .= "Preventive Maintenance,";
                $static_downtime_count = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","resource_id",$value->machine_id,"SUM(downtime_minutes) as downtime_minutes",array("rejection_id" => 123457,"DATE(rejection_date)"=>$value->shift_date,"shift_hours_start"=>$value->shift_hour_start,"shift_hours_end"=>$value->shift_hour_end,"model_id" => $value->model_id),"","","","row")->downtime_minutes ?? 0;
                $value->planned_downtime = $value->planned_downtime + $static_downtime_count;
            }
            if(!empty($reasons_ids) && in_array(123458,$reasons_ids)){
                $static_reason .= "Tool Preventive Maintenance,";
                $static_downtime_count = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","resource_id",$value->machine_id,"SUM(downtime_minutes) as downtime_minutes",array("rejection_id" => 123458,"DATE(rejection_date)"=>$value->shift_date,"shift_hours_start"=>$value->shift_hour_start,"shift_hours_end"=>$value->shift_hour_end,"model_id" => $value->model_id),"","","","row")->downtime_minutes ?? 0;
                $value->planned_downtime = $value->planned_downtime + $static_downtime_count;
            }
            if(!empty($reasons_ids) && in_array(123459,$reasons_ids)){
                $static_reason .= "Other Downtime No Plan,";
                $static_downtime_count = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","resource_id",$value->machine_id,"SUM(downtime_minutes) as downtime_minutes",array("rejection_id" => 123459,"DATE(rejection_date)"=>$value->shift_date,"shift_hours_start"=>$value->shift_hour_start,"shift_hours_end"=>$value->shift_hour_end, "model_id" => $value->model_id),"","","","row")->downtime_minutes ?? 0;
                $value->planned_downtime = $value->planned_downtime + $static_downtime_count;
            }
            $reasonsList = $this->SitefunctionIot->get_reason_list($reasons_ids);

            $value->reasons_list = $reasonsList.' '.$static_reason;
            $value->mark_as_no_plan = "";

            if(isset($arg['is_app']) && $arg['is_app'] == true){
                $value->downtime_data_list = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","resource_id",$value->machine_id,"id,resource_id,rejection_id,hour_id,station_master_id,rejection_date,downtime_minutes,remark,created_at",array("DATE(rejection_date)"=>$value->shift_date,"shift_hours_start"=>$value->shift_hour_start,"shift_hours_end"=>$value->shift_hour_end, "model_id" => $value->model_id),"id","ASC","","");
            }

            $data[$key] = $value;
        }

        // echo "<pre>";print_r($data);exit;

        // $data = $result;
        return $data;
    }

    #@Nilesh@04122025#downtime report optimize function 
    public function downtimeReportData_optimize($arg){
        if(!$this->db->table_exists($arg['tablename'])){
            return false;
        }

        $resource_ids = implode(",", $arg['resource_id']);

        $searchvalue = "";
        if($arg['searchValue']){
            $searchvalue = " AND (p.shift LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR p.machine_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . ") ";
        }
        $limit = "";
        if($arg['is_limit']){
            $limit = " LIMIT ".$arg['start'].",".$arg['rowperpage']." ";
        }
        $shift_filter = "";
        if($arg['shift']){
            $shift_filter = "AND p.shift = '".$arg['shift']."'";
        }

        
        $sql = "WITH dtagg AS (SELECT dm.resource_id,dm.model_id,dm.shift_hours_start,dm.shift_hours_end,DATE(dm.rejection_date) AS rej_date,GROUP_CONCAT(DISTINCT rm.reason) AS reasons_list,SUM(CASE WHEN rm.planned_reason = 1 THEN dm.downtime_minutes ELSE 0 END) AS planned_downtime,SUM(CASE WHEN rm.planned_reason = 0 THEN dm.downtime_minutes ELSE 0 END) AS unplanned_downtime,GROUP_CONCAT(DISTINCT stm.master_name) AS station_master,GROUP_CONCAT(DISTINCT dm.remark) AS remark FROM tbl_hourly_downtime_reason dm LEFT JOIN tbl_reason_master rm ON rm.id = dm.rejection_id LEFT JOIN tbl_station_master stm ON stm.id = dm.station_master_id WHERE dm.deleted_at = '0000-00-00 00:00:00' AND dm.rejection_date BETWEEN '".$arg['fromdate']."' AND '".$arg['todate']."' AND dm.resource_id IN(".$resource_ids.") GROUP BY dm.resource_id, dm.model_id, dm.shift_hours_start, dm.shift_hours_end, DATE(dm.rejection_date)), static_pd AS (SELECT resource_id,model_id,shift_hours_start,shift_hours_end,DATE(rejection_date) AS rej_date,SUM(CASE WHEN rejection_id = 123456 THEN downtime_minutes ELSE 0 END) AS pd_123456,SUM(CASE WHEN rejection_id = 123457 THEN downtime_minutes ELSE 0 END) AS pd_123457,SUM(CASE WHEN rejection_id = 123458 THEN downtime_minutes ELSE 0 END) AS pd_123458,SUM(CASE WHEN rejection_id = 123459 THEN downtime_minutes ELSE 0 END) AS pd_123459 FROM tbl_hourly_downtime_reason WHERE deleted_at = '0000-00-00 00:00:00' AND rejection_date BETWEEN '".$arg['fromdate']."' AND '".$arg['todate']."' AND resource_id IN(".$resource_ids.") GROUP BY resource_id,model_id,shift_hours_start,shift_hours_end,DATE(rejection_date)) SELECT p.shift,p.shift_date,TIME(p.starttime_working) AS shift_hour_start,TIME(p.endtime_working) AS shift_hour_end,CONCAT(TIME(p.starttime_working), ' - ', TIME(p.endtime_working)) AS hours,CONCAT(DATE(p.report_date), ' - ', TIME(p.report_time)) AS report_date_time,p.machine_id,p.machine_name,ROUND(SUM(p.uptime)) AS uptime,(CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN ROUND(SUM(p.available_minutes)) ELSE 0 END) AS available_minutes,ROUND(SUM(p.available_minutes)) AS hour_minutes,ROUND(SUM(p.npa)) AS npa,ROUND(SUM(p.available_minutes) - SUM(p.uptime)) AS stoptime,CASE WHEN ROUND(SUM(p.downtime) - SUM(p.npa)) <= 0 THEN 0 ELSE ROUND(SUM(p.downtime) - SUM(p.npa)) END AS downtime,p.starttime_working,p.endtime_working,p.model_id,(CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN p.model_name ELSE CONCAT('No Plan (', ROUND(SUM(p.available_minutes)), ' mins)') END) AS model_name,COALESCE(dtagg.reasons_list, '') AS reasons_list,COALESCE(dtagg.planned_downtime, 0) AS planned_downtime,COALESCE(dtagg.unplanned_downtime, 0) AS unplanned_downtime,COALESCE(dtagg.station_master, '') AS station_master,COALESCE(dtagg.remark, '') AS remark,COALESCE(static_pd.pd_123456, 0) AS pd_123456,COALESCE(static_pd.pd_123457, 0) AS pd_123457,COALESCE(static_pd.pd_123458, 0) AS pd_123458,COALESCE(static_pd.pd_123459, 0) AS pd_123459 FROM ".$arg['tablename']." AS p LEFT JOIN dtagg ON dtagg.resource_id = p.machine_id AND dtagg.model_id = p.model_id AND dtagg.shift_hours_start = TIME(p.starttime_working) AND dtagg.shift_hours_end = TIME(p.endtime_working) AND dtagg.rej_date = p.shift_date LEFT JOIN static_pd ON static_pd.resource_id = p.machine_id AND static_pd.model_id = p.model_id AND static_pd.shift_hours_start = TIME(p.starttime_working) AND static_pd.shift_hours_end = TIME(p.endtime_working) AND static_pd.rej_date = p.shift_date WHERE p.shift_date BETWEEN '".$arg['fromdate']."' AND '".$arg['todate']."' AND p.machine_id IN (".$resource_ids.") ".$shift_filter." ".$searchvalue." GROUP BY p.starttime_working,p.machine_id,p.model_id HAVING hour_minutes > 0 ORDER BY report_date_time ASC ".$limit;

        // HAVING (hour_minutes > 0 OR npa > 0)

        $res = $this->db->query($sql);

        // echo $this->db->last_query();exit;

        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();
    
        if($arg['is_total']){
            return count($result);
        }
        
        foreach ($result as $key => $row) {

            // sum static PD values into planned_downtime (matches previous behaviour)
            $row->planned_downtime = round($row->planned_downtime) + round($row->pd_123456) + round($row->pd_123457) + round($row->pd_123458) + round($row->pd_123459);

            // append static reasons to reasons_list
            $static_reasons = [];
            if (!empty($row->pd_123456)) $static_reasons[] = 'Planned Downtime';
            if (!empty($row->pd_123457)) $static_reasons[] = 'Preventive Maintenance';
            if (!empty($row->pd_123458)) $static_reasons[] = 'Tool Preventive Maintenance';
            if (!empty($row->pd_123459)) $static_reasons[] = 'Other Downtime No Plan';

            $row->reasons_list = trim(($row->reasons_list ? $row->reasons_list . ', ' : '') . implode(', ', $static_reasons), ', ');

            $row->mark_as_no_plan = "";

            if(isset($arg['is_app']) && $arg['is_app'] == true){
                $row->downtime_data_list = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","resource_id",$row->machine_id,"id,resource_id,rejection_id,hour_id,station_master_id,rejection_date,downtime_minutes,remark,created_at",array("DATE(rejection_date)"=>$row->shift_date,"shift_hours_start"=>$row->shift_hour_start,"shift_hours_end"=>$row->shift_hour_end, "model_id" => $row->model_id),"id","ASC","","");
            }

            $data[$key] = $row;
        }
        return $data;
    }
    #end

    #@Nilesh@16122025#- downtime report excel query 
    public function downtime_excel_data($arg){
        if(!$this->db->table_exists($arg['tablename'])){
            return false;
        }

        $resource_ids = implode(",", $arg['resource_id']);
        $shift_filter = "";
        if($arg['shift']){
            $shift_filter = "AND p.shift = '".$arg['shift']."'";
        }
        $sql = "WITH dtagg AS (SELECT dm.id AS hd_id,dm.resource_id,dm.model_id,dm.shift_hours_start,dm.shift_hours_end,DATE(dm.rejection_date) AS rej_date,rm.reason AS reasons_list,(CASE WHEN rm.planned_reason = 1 THEN dm.downtime_minutes ELSE 0 END) AS planned_downtime,(CASE WHEN rm.planned_reason = 0 THEN dm.downtime_minutes ELSE 0 END) AS unplanned_downtime,stm.master_name AS station_master,dm.remark AS remark FROM tbl_hourly_downtime_reason dm LEFT JOIN tbl_reason_master rm ON rm.id = dm.rejection_id LEFT JOIN tbl_station_master stm ON stm.id = dm.station_master_id WHERE dm.deleted_at = '0000-00-00 00:00:00' GROUP BY dm.resource_id,dm.model_id,dm.shift_hours_start,dm.shift_hours_end,dm.id,DATE(dm.rejection_date)) SELECT p.shift,p.shift_date,TIME(p.starttime_working) AS shift_hour_start,TIME(p.endtime_working) AS shift_hour_end,CONCAT(TIME(p.starttime_working), ' - ', TIME(p.endtime_working)) AS hours,CONCAT(DATE(p.report_date), ' - ', TIME(p.report_time)) AS report_date_time,p.machine_id,p.machine_name,ROUND(SUM(p.uptime)) AS uptime,(CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN ROUND(SUM(p.available_minutes)) ELSE 0 END) AS available_minutes,ROUND(SUM(p.available_minutes)) AS hour_minutes,ROUND(SUM(p.npa)) AS npa,ROUND(SUM(p.available_minutes) - SUM(p.uptime)) AS stoptime,CASE WHEN ROUND(SUM(p.downtime) - SUM(p.npa)) <= 0 THEN 0 ELSE ROUND(SUM(p.downtime) - SUM(p.npa)) END AS downtime,p.starttime_working,p.endtime_working,p.model_id,(CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN p.model_name ELSE CONCAT('No Plan (', ROUND(SUM(p.available_minutes)), ' mins)') END) AS model_name,COALESCE(dtagg.hd_id, 0) AS reason_id,COALESCE(dtagg.reasons_list, '') AS reasons_list,COALESCE(dtagg.planned_downtime, 0) AS planned_downtime,COALESCE(dtagg.unplanned_downtime, 0) AS unplanned_downtime,COALESCE(dtagg.station_master, '') AS station_master,COALESCE(dtagg.remark, '') AS remark FROM ".$arg['tablename']." AS p LEFT JOIN dtagg ON dtagg.resource_id = p.machine_id AND dtagg.model_id = p.model_id AND dtagg.shift_hours_start = TIME(p.starttime_working) AND dtagg.shift_hours_end = TIME(p.endtime_working) AND dtagg.rej_date = p.shift_date WHERE p.shift_date BETWEEN '".$arg['fromdate']."' AND '".$arg['todate']."' AND p.machine_id IN (".$resource_ids.") ".$shift_filter." GROUP BY p.starttime_working,p.machine_id,p.model_id,dtagg.hd_id HAVING hour_minutes > 0 ORDER BY report_date_time ASC";

        $query = $this->db->query($sql);
        return $query->result_array() ?? array();
    }

    public function get_downtime_count($arg){
        return $this->db->query("SELECT SUM(dm.downtime_minutes) as downtime_minutes FROM tbl_hourly_downtime_reason AS dm JOIN tbl_reason_master AS rm ON rm.id = dm.rejection_id WHERE dm.resource_id = ".$arg['resource_id']." AND DATE(dm.rejection_date) = '".$arg['shift_date']."' AND dm.shift_hours_start = '".$arg['shift_start']."' AND dm.shift_hours_end =  '".$arg['shift_end']."' AND dm.model_id = ".$arg['model_id']." AND rm.planned_reason = ".$arg['planned_status'])->row()->downtime_minutes ?? 0;
    }

    // @nilesh@14082024 rejection report data filter 
    public function rejectionReportData($arg){

        if(!$this->db->table_exists($arg['tablename'])){
            return false;
        }
        $resource_ids = implode(",", $arg['resource_id']);

        $searchvalue = "";
        if($arg['searchValue']){
            $searchvalue = " AND (p.shift LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR p.machine_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . ") ";
        }
        $limit = "";
        if($arg['is_limit']){
            $limit = " LIMIT ".$arg['start'].",".$arg['rowperpage']." ";
        }
        $shift_filter = "";
        if($arg['shift']){
            $shift_filter = "AND shift = '".$arg['shift']."'";
        }

        // @Nilesh@290425##planning active or inactive filter apply
        $planning_filter = "";
        if(!empty($arg['planning_type']) && $arg['planning_type'] == 1){
            $planning_filter = "AND p.plan_production > 0";
        }
        if(!empty($arg['planning_type']) && $arg['planning_type'] == 2){
            $planning_filter = "AND (p.plan_production = 0 OR p.plan_production IS NULL)";
        }
        // end

        $sql = " SELECT p.shift, p.shift_date, TIME(p.starttime_working) AS shift_hour_start, TIME(p.endtime_working) AS shift_hour_end, CONCAT(TIME(p.starttime_working), ' - ', TIME(p.endtime_working)) AS hours, p.model_id,(CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN p.model_name ELSE 'No Plan' end) AS model_name, p.machine_id, p.machine_name,ROUND(SUM(p.plan_production)) AS plan_production, ROUND(SUM(p.actual_production)) AS actual_production, p.starttime_working, p.endtime_working FROM ".$arg['tablename']." AS p WHERE p.shift_date BETWEEN '".$arg['fromdate']."' AND '".$arg['todate']."' ".$searchvalue." ".$shift_filter." ".$planning_filter." AND (p.machine_id IN(".$resource_ids.")) GROUP BY p.starttime_working, p.machine_id,p.model_id ORDER BY p.starttime_working ASC ".$limit;


        $res = $this->db->query($sql);
       
        // echo $this->db->last_query();exit;
        
        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();
    
        if($arg['is_total']){
            return count($result);
        }
        
        foreach ($result as $key => $value) {
           
            $value->rejection_qty = $this->db->query("SELECT sum(rejection_quantity) as rejected_qty FROM tbl_up_down_time_reason WHERE resource_id = ".$value->machine_id." AND model_id = ".$value->model_id." AND  reason_date = '".$value->shift_date."' AND start_time = '".$value->shift_hour_start."' AND end_time = '".$value->shift_hour_end."'")->row()->rejected_qty ?? 0;

            // rejection weight
            $value->rejection_weight = $this->db->query("SELECT sum(rejection_weight) as rejection_weight FROM tbl_up_down_time_reason WHERE resource_id = ".$value->machine_id." AND model_id = ".$value->model_id." AND  reason_date = '".$value->shift_date."' AND start_time = '".$value->shift_hour_start."' AND end_time = '".$value->shift_hour_end."'")->row()->rejection_weight ?? 0;

            // rejection reason
            $value->rejection_reason = $this->db->query("SELECT GROUP_CONCAT(rm.reason) AS rejection_reason FROM tbl_up_down_time_reason AS dt JOIN tbl_reason_master AS rm ON rm.id = dt.reason_id WHERE dt.resource_id = ".$value->machine_id." AND dt.model_id = ".$value->model_id." AND  dt.reason_date = '".$value->shift_date."' AND dt.start_time = '".$value->shift_hour_start."' AND dt.end_time = '".$value->shift_hour_end."'")->row()->rejection_reason ?? "";
            // GROUP BY rm.id
            
            // station master 
            $value->station_master = $this->db->query("SELECT group_concat(sm.master_name) AS station_master FROM tbl_up_down_time_reason AS dt JOIN tbl_station_master AS sm ON sm.id = dt.station_master_id WHERE dt.resource_id = ".$value->machine_id." AND dt.model_id = ".$value->model_id." AND  dt.reason_date = '".$value->shift_date."' AND dt.start_time = '".$value->shift_hour_start."' AND dt.end_time = '".$value->shift_hour_end."'  GROUP BY dt.station_master_id")->row()->station_master ?? "";
            
            // rework trial qty 
            $value->rework_trial_qty = $this->db->query("SELECT SUM(rejection_quantity) AS rejection_quantity FROM tbl_up_down_time_reason WHERE resource_id = ".$value->machine_id." AND model_id = ".$value->model_id." AND reason_id = 123456 AND  reason_date = '".$value->shift_date."' AND start_time = '".$value->shift_hour_start."' AND end_time = '".$value->shift_hour_end."'")->row()->rejection_quantity ?? 0;

            // rejection remark
            $value->remark = $this->db->query("SELECT GROUP_CONCAT(remark) AS remark FROM tbl_up_down_time_reason WHERE resource_id = ".$value->machine_id." AND model_id = ".$value->model_id." AND  reason_date = '".$value->shift_date."' AND start_time = '".$value->shift_hour_start."' AND end_time = '".$value->shift_hour_end."'")->row()->remark ?? "";

            if(isset($arg['is_api']) && $arg['is_api'] == true){
                $value->rejection_list = $this->SitefunctionIot->get_data_by_id("tbl_up_down_time_reason","resource_id",$value->machine_id,"id,model_id,rejection_quantity,rejection_weight,reason_id,station_master_id,remark",array("reason_date"=>$value->shift_date,"start_time"=>$value->shift_hour_start,"end_time"=>$value->shift_hour_end, "model_id" => $value->model_id),"id","ASC");

                $value->cavity_weight = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$value->model_id,"cavity_weight")[0]->cavity_weight ?? '';
            }

            $data[$key] = $value;
        }
        return $data;
    }

    #@Nilesh@03122025#optimize rejection report query 
    public function rejectionReportData_optimize($arg){

        if(!$this->db->table_exists($arg['tablename'])){
            return false;
        }
        $resource_ids = implode(",", $arg['resource_id']);

        $searchvalue = "";
        if($arg['searchValue']){
            $searchvalue = " AND (p.shift LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR p.machine_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . ") ";
        }
        $limit = "";
        if($arg['is_limit']){
            $limit = " LIMIT ".$arg['start'].",".$arg['rowperpage']." ";
        }
        $shift_filter = "";
        if($arg['shift']){
            $shift_filter = "AND p.shift = '".$arg['shift']."'";
        }

        // @Nilesh@290425##planning active or inactive filter apply
        $planning_filter = "";
        if(!empty($arg['planning_type']) && $arg['planning_type'] == 1){
            $planning_filter = "AND p.plan_production > 0";
        }
        if(!empty($arg['planning_type']) && $arg['planning_type'] == 2){
            $planning_filter = "AND (p.plan_production = 0 OR p.plan_production IS NULL)";
        }
        // end

        $sql = "WITH main_data AS (SELECT p.shift,p.shift_date,TIME(p.starttime_working) AS shift_hour_start,TIME(p.endtime_working) AS shift_hour_end,CONCAT(TIME(p.starttime_working), ' - ', TIME(p.endtime_working)) AS hours,p.model_id,CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN p.model_name ELSE 'No Plan' END AS model_name,p.machine_id,p.machine_name,ROUND(SUM(p.plan_production)) AS plan_production,SUM(CASE WHEN p.countbool_id IN ('-1','-2','-3') THEN 0 WHEN p.active_multipler = 0 THEN ROUND(p.actual_production) ELSE ROUND(p.actual_production)END) AS actual_production,p.starttime_working,p.endtime_working FROM ".$arg['tablename']." p WHERE p.shift_date BETWEEN '".$arg['fromdate']."' AND '".$arg['todate']."' ".$searchvalue." ".$shift_filter." ".$planning_filter." AND p.machine_id IN (".$resource_ids.") GROUP BY p.starttime_working,p.machine_id, p.model_id), rejection_data AS (SELECT dt.resource_id,dt.model_id,dt.reason_date,dt.start_time,dt.end_time,SUM(dt.rejection_quantity) AS rejection_qty,SUM(dt.rejection_weight) AS rejection_weight,GROUP_CONCAT(DISTINCT rm.reason) AS rejection_reason,GROUP_CONCAT(DISTINCT sm.master_name) AS station_master,SUM(CASE WHEN dt.reason_id = 123456 THEN dt.rejection_quantity ELSE 0 END) AS rework_trial_qty,GROUP_CONCAT(DISTINCT dt.remark) AS remark FROM tbl_up_down_time_reason dt LEFT JOIN tbl_reason_master rm ON rm.id = dt.reason_id LEFT JOIN tbl_station_master sm ON sm.id = dt.station_master_id WHERE dt.deleted_at = '0000-00-00 00:00:00' GROUP BY dt.resource_id,dt.model_id,dt.reason_date,dt.start_time,dt.end_time) SELECT m.*,COALESCE(r.rejection_qty, 0) AS rejection_qty,COALESCE(r.rejection_weight, 0) AS rejection_weight,COALESCE(r.rejection_reason, '') AS rejection_reason,COALESCE(r.station_master, '') AS station_master,COALESCE(r.rework_trial_qty, 0) AS rework_trial_qty,COALESCE(r.remark, '') AS remark FROM main_data m LEFT JOIN rejection_data r ON r.resource_id = m.machine_id AND r.model_id = m.model_id AND r.reason_date = m.shift_date AND r.start_time = TIME(m.starttime_working) AND r.end_time = TIME(m.endtime_working) ORDER BY m.starttime_working ASC ".$limit;


        $res = $this->db->query($sql);
       
        // echo $this->db->last_query();exit;
        
        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();
    
        if($arg['is_total']){
            return count($result);
        }
        return $result;
       
    }
    #end

    #@Nilesh@27032026#optimize rejection report get data query  
    public function rejection_report_data($arg){

        if(!$this->db->table_exists($arg['tablename'])){
            return false;
        }
        $resource_ids = implode(",", $arg['resource_id']);

        $searchvalue = "";
        if($arg['searchValue']){
            $searchvalue = " AND (p.shift LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR p.machine_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . ") ";
        }
        $limit = "";
        if($arg['is_limit']){
            $limit = " LIMIT ".$arg['start'].",".$arg['rowperpage']." ";
        }
        $shift_filter = "";
        if($arg['shift']){
            $shift_filter = "AND p.shift = '".$arg['shift']."'";
        }

        // @Nilesh@290425##planning active or inactive filter apply
        $planning_filter = "";
        if(!empty($arg['planning_type']) && $arg['planning_type'] == 1){
            $planning_filter = "AND p.plan_production > 0";
        }
        if(!empty($arg['planning_type']) && $arg['planning_type'] == 2){
            $planning_filter = "AND (p.plan_production = 0 OR p.plan_production IS NULL)";
        }
        // end

        $sql = "WITH rejection_data AS (SELECT dt.resource_id,dt.model_id,dt.reason_date,dt.start_time,dt.end_time,SUM(dt.rejection_quantity) AS rejection_qty,SUM(dt.rejection_weight) AS rejection_weight,GROUP_CONCAT(DISTINCT rm.reason) AS rejection_reason,GROUP_CONCAT(DISTINCT sm.master_name) AS station_master,SUM(CASE WHEN dt.reason_id = 123456 THEN dt.rejection_quantity ELSE 0 END) AS rework_trial_qty,GROUP_CONCAT(DISTINCT dt.remark) AS remark FROM tbl_up_down_time_reason dt LEFT JOIN tbl_reason_master rm ON rm.id = dt.reason_id LEFT JOIN tbl_station_master sm ON sm.id = dt.station_master_id WHERE dt.deleted_at = '0000-00-00 00:00:00' AND dt.reason_date BETWEEN '".$arg['fromdate']."' AND '".$arg['todate']."' AND dt.resource_id IN (".$resource_ids.") GROUP BY dt.resource_id,dt.model_id,dt.reason_date,dt.start_time,dt.end_time) SELECT p.shift,p.shift_date,TIME(p.starttime_working) AS shift_hour_start,TIME(p.endtime_working) AS shift_hour_end,CONCAT(TIME(p.starttime_working), ' - ', TIME(p.endtime_working)) AS hours,p.model_id,CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN p.model_name ELSE 'No Plan' END AS model_name,p.machine_id,p.machine_name,ROUND(SUM(p.plan_production)) AS plan_production,SUM(CASE WHEN p.countbool_id IN ('-1','-2','-3') THEN 0 WHEN p.active_multipler = 0 THEN ROUND(p.actual_production) ELSE ROUND(p.actual_production)END) AS actual_production,p.starttime_working,p.endtime_working,COALESCE(r.rejection_qty, 0) AS rejection_qty,COALESCE(r.rejection_weight, 0) AS rejection_weight,COALESCE(r.rejection_reason, '') AS rejection_reason,COALESCE(r.station_master, '') AS station_master,COALESCE(r.rework_trial_qty, 0) AS rework_trial_qty,COALESCE(r.remark, '') AS remark FROM ".$arg['tablename']." p LEFT JOIN rejection_data r ON r.resource_id = p.machine_id AND r.model_id = p.model_id AND r.reason_date = p.shift_date AND r.start_time = TIME(p.starttime_working) AND r.end_time = TIME(p.endtime_working) WHERE p.shift_date BETWEEN '".$arg['fromdate']."' AND '".$arg['todate']."' ".$searchvalue." ".$shift_filter." ".$planning_filter." AND p.machine_id IN (".$resource_ids.") GROUP BY p.starttime_working,p.machine_id, p.model_id ORDER BY p.starttime_working ASC ".$limit;


        $res = $this->db->query($sql);
       
        // echo $this->db->last_query();exit;
        
        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();
    
        if($arg['is_total']){
            return count($result);
        }
        return $result;
       
    }
    #end

    // @Nilesh@10022025##-machine oee data date wise  
    public function machineoee_data($machine_id,$fromdate,$module_id)
    {
        return $this->db->query("WITH cte1 AS (SELECT shift_date AS dt,shift,machine_id,machine_name,model_name,model_id,SUM(CASE WHEN npa = 1 THEN 0 ELSE uptime END) AS uptime,SUM(CASE WHEN npa = 1 THEN 0 ELSE downtime END) AS downtime,SUM(plan_production) AS plan_production,SUM(actual_production) AS actual_production,SUM(machine_production * per_min_ideal_cycle_time_min) / SUM(CASE WHEN npa = 1 THEN 0 ELSE uptime END) AS performance,ROUND(SUM(CASE WHEN npa = 1 THEN 0 ELSE uptime END) / SUM(available_minutes) * 100, 2) AS Availability FROM tbl_oee_partitioned_".$module_id." t1 WHERE t1.machine_id = ".$machine_id." 
        AND t1.plan_production != 0 AND t1.shift_date = '".$fromdate."' GROUP BY t1.shift_date)SELECT DATE_FORMAT(dt, '%Y-%m-%d') AS shift_date,shift,machine_name,COALESCE(model_name, 'No Plan') AS model_name,uptime,downtime,ROUND(plan_production) AS plan_production,ROUND(actual_production) AS actual_production,Availability,ROUND(performance * 100, 2) AS performance,ROUND(((SUM(actual_production) - IFNULL(SUM(rejection_quantity), 0)) / SUM(actual_production)) * 100, 2) AS quality,ROUND(((performance * 100) * Availability * (ROUND(((SUM(actual_production) - IFNULL(SUM(rejection_quantity), 0)) / SUM(actual_production)) * 100, 2))) / 10000, 2) AS oee FROM cte1 LEFT JOIN tbl_up_down_time_reason t4 ON t4.reason_date = dt AND cte1.machine_id = t4.resource_id AND cte1.model_id = t4.model_id GROUP BY cte1.model_id, cte1.machine_id, cte1.dt ORDER BY dt, cte1.machine_id ASC")->row() ?? "";
    }

    // @Nilesh@18022025##-old planning report function 
    public function productionPlanningDatafilter($arg){
        $qrcodepath = site_url().QR_CODE_PATH."resources/";
    
        $this->db->select("p.id,l.location_id,l.location_name,CASE WHEN l.resource_qrcode != '' THEN CONCAT('".$qrcodepath."', l.resource_qrcode) ELSE '' END as resource_qrcode_url,(CASE WHEN p.created_at IS NOT NULL AND md.mould_name IS NOT NULL THEN p.created_at ELSE '-' END) AS plan_datetime,(CASE WHEN md.mould_name IS NOT NULL THEN md.mould_name ELSE 'No Plan' END) AS model_name,(CASE WHEN md.ideal_cycle_time IS NOT NULL THEN md.ideal_cycle_time ELSE '-' END) AS ideal_cycle_time,(CASE WHEN md.sap_code IS NOT NULL THEN md.sap_code ELSE '-' END) AS model_code,(CASE WHEN p.total_plan_production IS NOT NULL AND md.mould_name IS NOT NULL THEN p.total_plan_production ELSE '-' END) AS plan_production,(CASE WHEN md.no_of_cavities IS NOT NULL THEN md.no_of_cavities ELSE '-' END) AS multiplier,(CASE WHEN md.active_cavities IS NOT NULL THEN md.active_cavities ELSE '-' END) AS active_multiplier,(CASE WHEN CONCAT(p.start_date, ' ', p.start_time) IS NOT NULL AND md.mould_name IS NOT NULL THEN CONCAT(p.start_date, ' ', p.start_time) ELSE '-' END) AS start_datetime,(CASE WHEN CONCAT(p.end_date, ' ', p.end_time) IS NOT NULL AND md.mould_name IS NOT NULL THEN CONCAT(p.end_date, ' ', p.end_time) ELSE '-' END) AS end_datetime,CASE WHEN p.production_status IS NOT NULL AND md.mould_name IS NOT NULL AND p.production_status = 1 AND ('".CURRENT_DATETIME."' BETWEEN CONCAT(p.start_date, ' ', p.start_time) AND CONCAT(p.end_date, ' ', p.end_time) OR CONCAT(p.start_date, ' ', p.start_time) > '".CURRENT_DATETIME."') THEN 'Active'ELSE CASE WHEN p.production_status IS NOT NULL AND md.mould_name IS NOT NULL AND p.production_status = 1 THEN 'Expired' ELSE CASE WHEN p.production_status IS NOT NULL AND md.mould_name IS NOT NULL AND p.production_status = 0 THEN 'Stopped' ELSE '-' END END END AS plan_status,CASE WHEN p.production_status IS NOT NULL AND md.mould_name IS NOT NULL AND p.production_status = 0 AND p.stopped_datetime IS NOT NULL THEN p.stopped_datetime ELSE '-' END AS stopped_time");
        $this->db->from("locations AS l");

        if(strtotime($arg['fromdate']) <= strtotime(date('Y-m-d',strtotime(CURRENT_DATETIME)))){
            // $this->db->join("tbl_production_planning AS p", "(p.location_id = l.location_id AND ('".$arg['fromdate']."' BETWEEN p.start_date AND p.end_date))", "left");
            $this->db->join("tbl_production_planning AS p", "(p.location_id = l.location_id AND ('".$arg['fromdate']."' BETWEEN p.start_date AND p.end_date OR p.start_date > '".$arg['fromdate']."'))", "left");
        }else{
            $this->db->join("tbl_production_planning AS p", "(p.location_id = l.location_id AND ('".$arg['fromdate']."' BETWEEN p.start_date AND p.end_date OR p.start_date > '".$arg['fromdate']."'))", "left");
        }
        $this->db->join("tbl_mould_planning AS md", "md.mould_id = p.mould_id", "left");
        $this->db->where("l.company_id", $arg['company_id']);
        // $this->db->where("l.user_id", $arg['user_id']);  //@preamshankar@13062024 - To verify machines based on user
        $this->db->where("l.deleted_at", "0000-00-00 00:00:00");
        $this->db->where("l.location_id IN(SELECT l.location_id FROM locations AS l JOIN users AS u ON FIND_IN_SET(l.location_id, u.user_resources) WHERE u.user_id = ".$arg['user_id'].")");
        $this->db->where("l.location_status",1);
        $this->db->where("compatibility_status",'1');
        $this->db->where("planning_required_status",'1');

        if($arg['status'] != '' && ($arg['status'] == 1 || $arg['status'] == 5)){
            $this->db->having("plan_status","Active");
        }
        if($arg['status'] != '' && $arg['status'] == 2){
            $this->db->having("plan_status","Expired");
        }
        if($arg['status'] != '' && $arg['status'] == 3){
            $this->db->having("plan_status","Stopped");
        }
        // @Nilesh@27112024##-not planned status 
        if($arg['status'] != '' && $arg['status'] == 4){
            $this->db->having("plan_status",'-');
        }

        if($arg['searchValue']){
            $this->db->having("(l.location_id LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR l.location_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . ")", null, false);
        }
        if(!empty($arg['rowperpage']) && $arg['rowperpage'] > 1 && $arg['is_limit']){
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }
        $this->db->where("l.location_id IN(SELECT l.location_id FROM locations AS l JOIN users AS u ON FIND_IN_SET(l.location_id, u.user_resources) WHERE u.user_id = ".$arg['user_id'].")");

        if(empty($arg['status']) || $arg['status'] == ''){
            $this->db->group_by("l.location_id");
        }
        $this->db->order_by('l.location_id', 'DESC');
        $res = $this->db->get();

        // echo $this->db->last_query();exit;
        // echo "<br>";
        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();
    
        if($arg['is_total']){
            return count($result);
        }
        $data = array();
        foreach ($result as $key => $value) {

            if($value->resource_qrcode_url == '' || !file_exists($value->resource_qrcode_url)){
                $value->resource_qrcode_url = "";
            }

            $value->plan_datetime = !empty($value->plan_datetime) && $value->plan_datetime != '-' ? date('d-m-Y H:i:s',strtotime($value->plan_datetime)) : '-';
            $value->start_datetime = !empty($value->start_datetime) && $value->start_datetime != '-' ? date('d-m-Y H:i:s',strtotime($value->start_datetime)) : '-';
            $value->end_datetime = !empty($value->end_datetime) && $value->end_datetime != '-' ? date('d-m-Y H:i:s',strtotime($value->end_datetime)) : '-';
            $value->stopped_time = !empty($value->stopped_time) && $value->stopped_time != '-' ? date('d-m-Y H:i:s',strtotime($value->stopped_time)) : '-';

            if($value->plan_status == 'Active' && $arg['status'] == 5){
                if(strtotime(CURRENT_DATETIME) > strtotime($value->start_datetime)){
                    continue;
                }
            }
            if($value->plan_status == 'Stopped'){
                $value->plan_status = '<span style="padding: 10px;color:#fff;background-color:red;">'.$value->plan_status.'</span>';
            }
            if($value->plan_status == 'Expired'){
                $value->plan_status = '<span style="padding: 10px;color:#fff;background-color:gray;">'.$value->plan_status.'</span>';
            }
            if($value->plan_status == 'Active'){
                if(strtotime(CURRENT_DATETIME) < strtotime($value->start_datetime)){
                    if($arg['status'] == 1){
                        continue;
                    }
                    $value->plan_status = '<span style="padding: 10px;color:#fff;background-color:#b6b606;">Future Plan</span>';
                }else{
                    // $value->plan_status = '<span style="padding: 10px;color:#fff;background-color:green;">'.$value->plan_status.'</span>';
                    $value->plan_status = 'Active';
                }
            }

            if(strtotime(CURRENT_DATETIME) >= strtotime($value->start_datetime) && strtotime(CURRENT_DATETIME) <= strtotime($value->end_datetime)){
                $data[] = $value;
            }else{
                $checkPlan = $this->db->query("SELECT * FROM tbl_production_planning WHERE location_id = ".$value->location_id." AND '".CURRENT_DATETIME."' BETWEEN CONCAT(start_date, ' ', start_time) AND CONCAT(end_date, ' ', end_time)")->row() ?? "";
                if(empty($checkPlan)){
                    $data[] = $value;
                }else{
                    if($arg['status'] != '' && $arg['status'] != 1){
                        $data[] = $value;
                    }
                }
            }
        }
        // $data = $result;
        return $data;
    }
    // end

    // @Nilesh@18022025##-production planning report new filter function 
    public function productionPlanningReportfilterNew($arg){
        $qrcodepath = site_url().QR_CODE_PATH."resources/";
    
        $this->db->select("l.location_id,l.location_name,CASE WHEN l.resource_qrcode != '' THEN CONCAT('".$qrcodepath."', l.resource_qrcode) ELSE '' END as resource_qrcode_url");
        $this->db->from("locations AS l");
        $this->db->join("machine_maps AS mp","mp.location_id = l.location_id");
        $this->db->where("mp.module_id", $arg['module_id']);
        $this->db->where("l.company_id", $arg['company_id']);
        $this->db->where("l.deleted_at", "0000-00-00 00:00:00");
        $this->db->where("l.location_id IN(SELECT l.location_id FROM locations AS l JOIN users AS u ON FIND_IN_SET(l.location_id, u.user_resources) WHERE u.user_id = ".$arg['user_id'].")");
        $this->db->where("l.location_status",1);
        $this->db->where("l.compatibility_status",'1');
        $this->db->where("l.planning_required_status",'1');

        if($arg['searchValue']){
            $this->db->having("(l.location_id LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR l.location_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . ")", null, false);
        }
        if(!empty($arg['rowperpage']) && $arg['rowperpage'] > 1 && $arg['is_limit']){
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }
      
        $this->db->group_by("l.location_id");
        // $this->db->order_by('l.location_id', 'DESC');
        $this->db->order_by('(CASE WHEN (l.order_sequence = 0 OR l.order_sequence IS NULL) THEN l.location_id ELSE l.order_sequence END)', 'ASC');
        $res = $this->db->get();

        // echo $this->db->last_query();exit;
        // echo "<br>";
        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();
    
        if($arg['is_total']){
            return count($result);
        }
        $data = array();
        foreach ($result as $key => $value) {

            if($value->resource_qrcode_url == '' || !file_exists($value->resource_qrcode_url)){
                $value->resource_qrcode_url = "";
            }

            $value->plan_datetime = '-';
            $value->start_datetime =  '-';
            $value->end_datetime =  '-';
            $value->stopped_time = '-';

            $value->id = "";
            $value->model_name = "No Plan";
            $value->model_code = "-";
            $value->ideal_cycle_time = "-";
            $value->plan_status = "-";
            $value->plan_production = "-";
            $value->active_multiplier = "-";
            $value->multiplier = "-";
            $value->active_multiplier = "-";
            $value->start_datetime = "-";
            $value->end_datetime = "-";
            $value->stopped_time = "-";

            $value->is_delete = false;

            $checkActivePlan = $this->db->query("SELECT p.id,CASE WHEN p.created_at IS NOT NULL AND md.mould_name IS NOT NULL THEN p.created_at ELSE '-' END AS plan_datetime,CASE WHEN md.mould_name IS NOT NULL THEN md.mould_name ELSE 'No Plan' END AS model_name, CASE WHEN md.ideal_cycle_time IS NOT NULL THEN md.ideal_cycle_time ELSE '-' END AS ideal_cycle_time, CASE WHEN md.sap_code IS NOT NULL THEN md.sap_code ELSE '-' END AS model_code, CASE WHEN p.total_plan_production IS NOT NULL AND md.mould_name IS NOT NULL THEN p.total_plan_production ELSE '-' END AS plan_production, CASE WHEN md.no_of_cavities IS NOT NULL THEN md.no_of_cavities ELSE '-' END AS multiplier, CASE WHEN md.active_cavities IS NOT NULL THEN md.active_cavities ELSE '-' END AS active_multiplier, CASE WHEN CONCAT(p.start_date, ' ', p.start_time) IS NOT NULL AND md.mould_name IS NOT NULL THEN CONCAT(p.start_date, ' ', p.start_time) ELSE '-' END AS start_datetime,CASE WHEN CONCAT(p.end_date, ' ', p.end_time) IS NOT NULL AND md.mould_name IS NOT NULL THEN CONCAT(p.end_date, ' ', p.end_time) ELSE '-' END AS end_datetime, CASE WHEN p.production_status IS NOT NULL AND md.mould_name IS NOT NULL AND p.production_status = 1 THEN 'Active' WHEN p.production_status IS NOT NULL AND md.mould_name IS NOT NULL AND p.production_status = 0 THEN 'Stopped'	ELSE '-' END AS plan_status, CASE WHEN p.production_status IS NOT NULL AND md.mould_name IS NOT NULL AND p.production_status = 0 AND p.stopped_datetime IS NOT NULL THEN p.stopped_datetime ELSE '-' END AS stopped_time FROM tbl_production_planning AS p JOIN tbl_mould_planning AS md ON md.mould_id = p.mould_id WHERE p.location_id = ".$value->location_id." AND p.production_status = 1 HAVING '".CURRENT_DATETIME."' BETWEEN start_datetime AND end_datetime")->row() ?? "";

            if(!empty($checkActivePlan)){
                $value->id = $checkActivePlan->id;
                $value->model_name = $checkActivePlan->model_name;
                $value->model_code = $checkActivePlan->model_code;
                $value->ideal_cycle_time = $checkActivePlan->ideal_cycle_time;
                $value->plan_status = $checkActivePlan->plan_status;
                $value->plan_production = $checkActivePlan->plan_production;
                $value->active_multiplier = $checkActivePlan->active_multiplier;
                $value->multiplier = $checkActivePlan->multiplier;
                // $value->start_datetime = $checkActivePlan->start_datetime;
                // $value->end_datetime = $checkActivePlan->end_datetime;
                // $value->stopped_time = $checkActivePlan->stopped_time;
                // $value->plan_datetime = $checkActivePlan->plan_datetime;

                $value->plan_datetime = !empty($checkActivePlan->plan_datetime) && $checkActivePlan->plan_datetime != '-' ? date('d-m-Y H:i:s',strtotime($checkActivePlan->plan_datetime)) : '-';
                $value->start_datetime = !empty($checkActivePlan->start_datetime) && $checkActivePlan->start_datetime != '-' ? date('d-m-Y H:i:s',strtotime($checkActivePlan->start_datetime)) : '-';
                $value->end_datetime = !empty($checkActivePlan->end_datetime) && $checkActivePlan->end_datetime != '-' ? date('d-m-Y H:i:s',strtotime($checkActivePlan->end_datetime)) : '-';
                $value->stopped_time = !empty($checkActivePlan->stopped_time) && $checkActivePlan->stopped_time != '-' ? date('d-m-Y H:i:s',strtotime($checkActivePlan->stopped_time)) : '-';

            }else{

                $checkFuturePlan = $this->db->query("SELECT p.id,CASE WHEN p.created_at IS NOT NULL AND md.mould_name IS NOT NULL THEN p.created_at ELSE '-' END AS plan_datetime,CASE WHEN md.mould_name IS NOT NULL THEN md.mould_name ELSE 'No Plan' END AS model_name, CASE WHEN md.ideal_cycle_time IS NOT NULL THEN md.ideal_cycle_time ELSE '-' END AS ideal_cycle_time, CASE WHEN md.sap_code IS NOT NULL THEN md.sap_code ELSE '-' END AS model_code, CASE WHEN p.total_plan_production IS NOT NULL AND md.mould_name IS NOT NULL THEN p.total_plan_production ELSE '-' END AS plan_production, CASE WHEN md.no_of_cavities IS NOT NULL THEN md.no_of_cavities ELSE '-' END AS multiplier, CASE WHEN md.active_cavities IS NOT NULL THEN md.active_cavities ELSE '-' END AS active_multiplier, CASE WHEN CONCAT(p.start_date, ' ', p.start_time) IS NOT NULL AND md.mould_name IS NOT NULL THEN CONCAT(p.start_date, ' ', p.start_time) ELSE '-' END AS start_datetime,CASE WHEN CONCAT(p.end_date, ' ', p.end_time) IS NOT NULL AND md.mould_name IS NOT NULL THEN CONCAT(p.end_date, ' ', p.end_time) ELSE '-' END AS end_datetime, CASE WHEN p.production_status IS NOT NULL AND md.mould_name IS NOT NULL AND p.production_status = 1 THEN 'Active' WHEN p.production_status IS NOT NULL AND md.mould_name IS NOT NULL AND p.production_status = 0 THEN 'Stopped'	ELSE '-' END AS plan_status, CASE WHEN p.production_status IS NOT NULL AND md.mould_name IS NOT NULL AND p.production_status = 0 AND p.stopped_datetime IS NOT NULL THEN p.stopped_datetime ELSE '-' END AS stopped_time FROM tbl_production_planning AS p JOIN tbl_mould_planning AS md ON md.mould_id = p.mould_id WHERE p.location_id = ".$value->location_id." AND p.production_status = 1 HAVING start_datetime > '".CURRENT_DATETIME."'")->row() ?? "";
                if(!empty($checkFuturePlan)){

                    $value->id = $checkFuturePlan->id;
                    $value->model_name = $checkFuturePlan->model_name;
                    $value->model_code = $checkFuturePlan->model_code;
                    $value->ideal_cycle_time = $checkFuturePlan->ideal_cycle_time;
                    // $value->plan_status = $checkFuturePlan->plan_status;
                    $value->plan_status = '<span class="m-badge m-badge--success m-badge--wide" style="color:#fff;background-color:#b6b606;">Future Plan</span>';
                    $value->plan_production = $checkFuturePlan->plan_production;
                    $value->active_multiplier = $checkFuturePlan->active_multiplier;
                    $value->multiplier = $checkFuturePlan->multiplier;
                    // $value->start_datetime = $checkFuturePlan->start_datetime;
                    // $value->end_datetime = $checkFuturePlan->end_datetime;
                    // $value->stopped_time = $checkFuturePlan->stopped_time;
                    // $value->plan_datetime = $checkFuturePlan->plan_datetime;

                    $value->plan_datetime = !empty($checkFuturePlan->plan_datetime) && $checkFuturePlan->plan_datetime != '-' ? date('d-m-Y H:i:s',strtotime($checkFuturePlan->plan_datetime)) : '-';
                    $value->start_datetime = !empty($checkFuturePlan->start_datetime) && $checkFuturePlan->start_datetime != '-' ? date('d-m-Y H:i:s',strtotime($checkFuturePlan->start_datetime)) : '-';
                    $value->end_datetime = !empty($checkFuturePlan->end_datetime) && $checkFuturePlan->end_datetime != '-' ? date('d-m-Y H:i:s',strtotime($checkFuturePlan->end_datetime)) : '-';
                    $value->stopped_time = !empty($checkFuturePlan->stopped_time) && $checkFuturePlan->stopped_time != '-' ? date('d-m-Y H:i:s',strtotime($checkFuturePlan->stopped_time)) : '-';

                }else{
                    $checkStoppedPlan = $this->db->query("SELECT p.id,CASE WHEN p.created_at IS NOT NULL AND md.mould_name IS NOT NULL THEN p.created_at ELSE '-' END AS plan_datetime,CASE WHEN md.mould_name IS NOT NULL THEN md.mould_name ELSE 'No Plan' END AS model_name, CASE WHEN md.ideal_cycle_time IS NOT NULL THEN md.ideal_cycle_time ELSE '-' END AS ideal_cycle_time, CASE WHEN md.sap_code IS NOT NULL THEN md.sap_code ELSE '-' END AS model_code, CASE WHEN p.total_plan_production IS NOT NULL AND md.mould_name IS NOT NULL THEN p.total_plan_production ELSE '-' END AS plan_production, CASE WHEN md.no_of_cavities IS NOT NULL THEN md.no_of_cavities ELSE '-' END AS multiplier, CASE WHEN md.active_cavities IS NOT NULL THEN md.active_cavities ELSE '-' END AS active_multiplier, CASE WHEN CONCAT(p.start_date, ' ', p.start_time) IS NOT NULL AND md.mould_name IS NOT NULL THEN CONCAT(p.start_date, ' ', p.start_time) ELSE '-' END AS start_datetime,CASE WHEN CONCAT(p.end_date, ' ', p.end_time) IS NOT NULL AND md.mould_name IS NOT NULL THEN CONCAT(p.end_date, ' ', p.end_time) ELSE '-' END AS end_datetime, CASE WHEN p.production_status IS NOT NULL AND md.mould_name IS NOT NULL AND p.production_status = 1 THEN 'Active' WHEN p.production_status IS NOT NULL AND md.mould_name IS NOT NULL AND p.production_status = 0 THEN 'Stopped'	ELSE '-' END AS plan_status, CASE WHEN p.production_status IS NOT NULL AND md.mould_name IS NOT NULL AND p.production_status = 0 AND p.stopped_datetime IS NOT NULL THEN p.stopped_datetime ELSE '-' END AS stopped_time FROM tbl_production_planning AS p JOIN tbl_mould_planning AS md ON md.mould_id = p.mould_id WHERE p.location_id = ".$value->location_id." AND p.production_status = 0 HAVING '".CURRENT_DATETIME."' BETWEEN start_datetime AND end_datetime")->row() ?? "";
                    if(!empty($checkStoppedPlan)){
                        $value->id = $checkStoppedPlan->id;
                        $value->model_name = $checkStoppedPlan->model_name;
                        $value->model_code = $checkStoppedPlan->model_code;
                        $value->ideal_cycle_time = $checkStoppedPlan->ideal_cycle_time;
                        // $value->plan_status = $checkStoppedPlan->plan_status;
                        $value->plan_status = '<span class="m-badge m-badge--success m-badge--wide" style="color:#fff;background-color:red;">'.$checkStoppedPlan->plan_status.'</span>';
                        $value->plan_production = $checkStoppedPlan->plan_production;
                        $value->active_multiplier = $checkStoppedPlan->active_multiplier;
                        $value->multiplier = $checkStoppedPlan->multiplier;
                        $value->is_delete = true;
                        // $value->start_datetime = $checkStoppedPlan->start_datetime;
                        // $value->end_datetime = $checkStoppedPlan->end_datetime;
                        // $value->stopped_time = $checkStoppedPlan->stopped_time;
                        // $value->plan_datetime = $checkStoppedPlan->plan_datetime;

                        $value->plan_datetime = !empty($checkStoppedPlan->plan_datetime) && $checkStoppedPlan->plan_datetime != '-' ? date('d-m-Y H:i:s',strtotime($checkStoppedPlan->plan_datetime)) : '-';
                        $value->start_datetime = !empty($checkStoppedPlan->start_datetime) && $checkStoppedPlan->start_datetime != '-' ? date('d-m-Y H:i:s',strtotime($checkStoppedPlan->start_datetime)) : '-';
                        $value->end_datetime = !empty($checkStoppedPlan->end_datetime) && $checkStoppedPlan->end_datetime != '-' ? date('d-m-Y H:i:s',strtotime($checkStoppedPlan->end_datetime)) : '-';
                        $value->stopped_time = !empty($checkStoppedPlan->stopped_time) && $checkStoppedPlan->stopped_time != '-' ? date('d-m-Y H:i:s',strtotime($checkStoppedPlan->stopped_time)) : '-';
                    }
                }
            }

            $data[] = $value;
          
        }
        // $data = $result;
        return $data;
    }

    // @Nilesh@04032025##-onchange downtime report data function for minda
    public function onChangeDowntimeReportData($arg){
        if(!$this->db->table_exists($arg['tablename'])){
            return false;
        }

        // CASE WHEN (ROUND(SUM(p.uptime))/60) >= 60 THEN 0 ELSE ROUND(SUM(p.downtime),2) END AS downtime
      
        $this->db->select("p.shift, p.shift_date, TIME(p.starttime_working) AS shift_hour_start,TIME(p.endtime_working) AS shift_hour_end,CONCAT(TIME(p.starttime_working), ' - ', TIME(p.endtime_working)) AS hours, p.machine_id, p.machine_name,CASE WHEN (ROUND(SUM(p.uptime))/60) > 60 THEN  60 ELSE ROUND((SUM(p.uptime))/60) END AS uptime,ROUND(SUM(p.downtime),2) AS downtime,(CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN (CASE WHEN (ROUND(SUM(p.uptime))/60) > 60 THEN  60 ELSE ROUND((SUM(p.uptime))/60) END) + (CASE WHEN (ROUND(SUM(p.uptime))/60) >= 60 THEN 0 ELSE ROUND(SUM(p.downtime)) END) ELSE 0 END) AS available_minutes,(CASE WHEN (ROUND(SUM(p.uptime))/60) > 60 THEN  60 ELSE ROUND((SUM(p.uptime))/60) END) + (CASE WHEN (ROUND(SUM(p.uptime))/60) >= 60 THEN 0 ELSE ROUND(SUM(p.downtime)) END) AS hour_minutes,ROUND(SUM(p.npa)) AS npa,p.starttime_working, p.endtime_working,p.model_id,(CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN p.model_name ELSE CONCAT('No Plan(', (CASE WHEN (ROUND(SUM(p.uptime))/60) > 60 THEN  60 ELSE ROUND((SUM(p.uptime))/60) END) + (CASE WHEN (ROUND(SUM(p.uptime))/60) >= 60 THEN 0 ELSE ROUND(SUM(p.downtime)) END) ,')') end) AS model_name,(CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN 1 ELSE 0 END) AS plan_status");
       
        $this->db->from($arg['tablename']." AS p");

        $this->db->where("(p.shift_date BETWEEN '".$arg['fromdate']."' AND '".$arg['todate']."')");

        $resource_ids = implode(",", $arg['resource_id']);
        $this->db->where('(p.machine_id IN('.$resource_ids.'))');  // This is the WHERE clause

        // $this->db->where("(p.plan_production != (0))"); @Nilesh@19032025 updated by Amrita

        if(!empty($arg['shift'])){
            $this->db->where("p.shift", $arg['shift']);
        }

        // @Nilesh@04072025
        // minda hostname base condition added
        //  cdgn-iot.mindacorp.com

        // if($hostname == "cdgn-iot.mindacorp.com"){
            $this->db->having("(hour_minutes > 0)");
        // }else{
            // $this->db->having("(available_minutes > 0)");
        // }

        // end

        if($arg['searchValue']){
            $this->db->having("(p.shift LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR p.machine_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . ")", null, false);
        }
        if(!empty($arg['rowperpage']) && $arg['rowperpage'] > 1 && $arg['is_limit']){
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }

        $this->db->group_by("p.starttime_working,p.machine_id,p.model_id");
        $this->db->order_by('p.starttime_working', 'ASC');
        $res = $this->db->get();

        // echo $this->db->last_query();exit;

        // echo "<br>";
        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();
    
        if($arg['is_total']){
            return count($result);
        }
        
        foreach ($result as $key => $value) {

            if($value->downtime <= 0){
                // $value->downtime = 0;
            }

            if($value->plan_status == 0){
                $value->uptime = 0;
                $value->available_minutes = 0;
                $value->npa = 0;
                $value->downtime = 0;
            }

            #@Nilesh@10072025#whenever uptime in greater then available minutes set available minutes as update
            #@Srijan Sir udpated on minda 
            if($value->uptime > $value->available_minutes){
                $value->uptime = $value->available_minutes;
            }
            // end

            $value->reasons_list = $this->SitefunctionIot->get_reason_list($resource_ids);

            $arg_array = array("resource_id" => $value->machine_id,"shift_date" => $value->shift_date, "shift_start" => $value->shift_hour_start, "shift_end" => $value->shift_hour_end, "model_id" => $value->model_id, "planned_status" => 1);
            $value->planned_downtime = $this->get_downtime_count($arg_array);
            $arg_array["planned_status"] = 0;
            $value->unplanned_downtime = $this->get_downtime_count($arg_array);
            
            // station master get
            $value->station_master = $this->db->query("SELECT GROUP_CONCAT(mt.master_name) AS station_master FROM tbl_hourly_downtime_reason AS dt JOIN tbl_station_master AS mt ON mt.id = dt.station_master_id WHERE dt.resource_id = ".$value->machine_id." AND dt.shift_hours_start = '".$value->shift_hour_start."' AND dt.shift_hours_end = '".$value->shift_hour_end."' AND DATE(dt.rejection_date) = '".$value->shift_date."' AND dt.deleted_at = '0000-00-00 00:00:00' AND dt.model_id = ".$value->model_id)->row()->station_master ?? "";

            // remark
            $value->remark = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","resource_id",$value->machine_id,"GROUP_CONCAT(remark) as remark",array("DATE(rejection_date)"=>$value->shift_date,"shift_hours_start"=>$value->shift_hour_start,"shift_hours_end"=>$value->shift_hour_end, "model_id" => $value->model_id),"","","","row")->remark ?? "";
            // echo $this->db->last_query();echo"<br>";

            // planned downtime 
            // $value->planned_downtime = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","resource_id",$value->machine_id,"SUM(downtime_minutes) as downtime_minutes",array("DATE(rejection_date)"=>$value->shift_date,"shift_hours_start"=>$value->shift_hour_start,"shift_hours_end"=>$value->shift_hour_end),"","","","row")->downtime_minutes ?? 0;
            // echo $this->db->last_query();exit;

            $downtime_reason = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","resource_id",$value->machine_id,"GROUP_CONCAT(rejection_id) as rejection_assigned",array("DATE(rejection_date)"=>$value->shift_date,"shift_hours_start"=>$value->shift_hour_start,"shift_hours_end"=>$value->shift_hour_end, "model_id" => $value->model_id),"","","","row");
            $reasons_ids = explode(",",$downtime_reason->rejection_assigned) ?? array();
            $static_reason = "";
            if(!empty($reasons_ids) && in_array(123456,$reasons_ids)){
                $static_reason .= "Planned Downtime,";
                $static_downtime_count = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","resource_id",$value->machine_id,"SUM(downtime_minutes) as downtime_minutes",array("rejection_id" => 123456,"DATE(rejection_date)"=>$value->shift_date,"shift_hours_start"=>$value->shift_hour_start,"shift_hours_end"=>$value->shift_hour_end, "model_id" => $value->model_id),"","","","row")->downtime_minutes ?? 0;
                $value->planned_downtime = $value->planned_downtime + $static_downtime_count;
            }
            if(!empty($reasons_ids) && in_array(123457,$reasons_ids)){
                $static_reason .= "Preventive Maintenance,";
                $static_downtime_count = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","resource_id",$value->machine_id,"SUM(downtime_minutes) as downtime_minutes",array("rejection_id" => 123457,"DATE(rejection_date)"=>$value->shift_date,"shift_hours_start"=>$value->shift_hour_start,"shift_hours_end"=>$value->shift_hour_end, "model_id" => $value->model_id),"","","","row")->downtime_minutes ?? 0;
                $value->planned_downtime = $value->planned_downtime + $static_downtime_count;
            }
            if(!empty($reasons_ids) && in_array(123458,$reasons_ids)){
                $static_reason .= "Tool Preventive Maintenance,";
                $static_downtime_count = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","resource_id",$value->machine_id,"SUM(downtime_minutes) as downtime_minutes",array("rejection_id" => 123458,"DATE(rejection_date)"=>$value->shift_date,"shift_hours_start"=>$value->shift_hour_start,"shift_hours_end"=>$value->shift_hour_end, "model_id" => $value->model_id),"","","","row")->downtime_minutes ?? 0;
                $value->planned_downtime = $value->planned_downtime + $static_downtime_count;
            }
            if(!empty($reasons_ids) && in_array(123459,$reasons_ids)){
                $static_reason .= "Other Downtime No Plan,";
                $static_downtime_count = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","resource_id",$value->machine_id,"SUM(downtime_minutes) as downtime_minutes",array("rejection_id" => 123459,"DATE(rejection_date)"=>$value->shift_date,"shift_hours_start"=>$value->shift_hour_start,"shift_hours_end"=>$value->shift_hour_end, "model_id" => $value->model_id),"","","","row")->downtime_minutes ?? 0;
                $value->planned_downtime = $value->planned_downtime + $static_downtime_count;
            }
            $reasonsList = $this->SitefunctionIot->get_reason_list($reasons_ids);

            $value->reasons_list = $reasonsList.' '.$static_reason;
            $value->mark_as_no_plan = "";
            $data[$key] = $value;
        }

        // $data = $result;
        return $data;
    }
    // end
    #@backup function optimize downtime report query
    public function backUPOptimizeQueryDowntimeOnchange($arg){
        $this->db->select("p.shift,p.shift_date,TIME(p.starttime_working) AS shift_hour_start,TIME(p.endtime_working)   AS shift_hour_end,CONCAT(TIME(p.starttime_working),' - ',TIME(p.endtime_working)) AS hours,p.machine_id,p.machine_name,CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN LEAST(60, ROUND(SUM(p.uptime)/60)) ELSE 0 END AS uptime,CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN CASE WHEN ROUND(SUM(p.uptime)/60) >= 60 THEN 0 ELSE ROUND(SUM(p.downtime)) END ELSE 0 END AS downtime,CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN(CASE WHEN ROUND(SUM(p.uptime)/60) > 60 THEN 60 ELSE ROUND(SUM(p.uptime)/60) END) + (CASE WHEN ROUND(SUM(p.uptime)/60) >= 60 THEN 0 ELSE ROUND(SUM(p.downtime)) END ) ELSE 0 END ELSE 0 END AS available_minutes,(CASE WHEN ROUND(SUM(p.uptime)/60) > 60 THEN 60 ELSE ROUND(SUM(p.uptime)/60) END) + (CASE WHEN ROUND(SUM(p.uptime)/60) >= 60 THEN 0 ELSE ROUND(SUM(p.downtime)) END) AS hour_minutes,CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN ROUND(SUM(p.npa)) ELSE 0 END AS npa,p.starttime_working, p.endtime_working,p.model_id,CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN p.model_name ELSE CONCAT('No Plan(', (CASE WHEN ROUND(SUM(p.uptime)/60) > 60 THEN 60 ELSE ROUND(SUM(p.uptime)/60) END) + (CASE WHEN ROUND(SUM(p.uptime)/60) >= 60 THEN 0 ELSE ROUND(SUM(p.downtime)) END ),')') END AS model_name,CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN 1 ELSE 0 END AS plan_status,COALESCE(dtagg.reasons_list, '')   AS reasons_list,COALESCE(dtagg.planned_downtime,0) AS planned_downtime,COALESCE(dtagg.unplanned_downtime,0) AS unplanned_downtime,COALESCE(dtagg.station_master,'')  AS station_master, COALESCE(dtagg.remark,'') AS remark,COALESCE(static_pd.pd_123456,0) AS pd_123456,COALESCE(static_pd.pd_123457,0) AS pd_123457,COALESCE(static_pd.pd_123458,0) AS pd_123458,COALESCE(static_pd.pd_123459,0) AS pd_123459");
       
        $this->db->from($arg['tablename']." AS p");

        $this->db->join("(SELECT dm.resource_id,dm.model_id,dm.shift_hours_start,dm.shift_hours_end,DATE(dm.rejection_date) AS rej_date,GROUP_CONCAT(DISTINCT rm.reason) AS reasons_list,SUM(CASE WHEN rm.planned_reason = 1 THEN dm.downtime_minutes ELSE 0 END) AS planned_downtime,SUM(CASE WHEN rm.planned_reason = 0 THEN dm.downtime_minutes ELSE 0 END) AS unplanned_downtime,GROUP_CONCAT(DISTINCT stm.master_name) AS station_master,GROUP_CONCAT(DISTINCT dm.remark) AS remark FROM tbl_hourly_downtime_reason dm LEFT JOIN tbl_reason_master rm ON rm.id = dm.rejection_id LEFT JOIN tbl_station_master stm ON stm.id = dm.station_master_id WHERE dm.deleted_at = '0000-00-00 00:00:00' GROUP BY dm.resource_id, dm.model_id, dm.shift_hours_start, dm.shift_hours_end, DATE(dm.rejection_date)) dtagg","dtagg.resource_id = p.machine_id AND dtagg.model_id = p.model_id AND dtagg.shift_hours_start = TIME(p.starttime_working) AND dtagg.shift_hours_end   = TIME(p.endtime_working) AND dtagg.rej_date = p.shift_date","left");

        $this->db->join("(SELECT resource_id, model_id, shift_hours_start, shift_hours_end, DATE(rejection_date) AS rej_date,SUM(CASE WHEN rejection_id = 123456 THEN downtime_minutes ELSE 0 END) AS pd_123456,SUM(CASE WHEN rejection_id = 123457 THEN downtime_minutes ELSE 0 END) AS pd_123457,SUM(CASE WHEN rejection_id = 123458 THEN downtime_minutes ELSE 0 END) AS pd_123458,SUM(CASE WHEN rejection_id = 123459 THEN downtime_minutes ELSE 0 END) AS pd_123459 FROM tbl_hourly_downtime_reason WHERE deleted_at = '0000-00-00 00:00:00' GROUP BY resource_id, model_id, shift_hours_start, shift_hours_end, DATE(rejection_date)) static_pd"," static_pd.resource_id = p.machine_id AND static_pd.model_id = p.model_id AND static_pd.shift_hours_start = TIME(p.starttime_working) AND static_pd.shift_hours_end = TIME(p.endtime_working) AND static_pd.rej_date = p.shift_date","left");

        $this->db->where("(p.shift_date BETWEEN '".$arg['fromdate']."' AND '".$arg['todate']."')");

        $resource_ids = implode(",", $arg['resource_id']);
        $this->db->where('(p.machine_id IN('.$resource_ids.'))');

        if(!empty($arg['shift'])){
            $this->db->where("p.shift", $arg['shift']);
        }

        $this->db->having("(hour_minutes > 0)");

        if($arg['searchValue']){
            $this->db->having("(p.shift LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR p.machine_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . ")", null, false);
        }
        if(!empty($arg['rowperpage']) && $arg['rowperpage'] > 1 && $arg['is_limit']){
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }

        $this->db->group_by("p.starttime_working,p.machine_id,p.model_id");
        $this->db->order_by('p.starttime_working', 'ASC');
        $res = $this->db->get();
    }
    #end

    #@Nilesh@01122025#optimize downtime onchange report query 
    public function onChangeDowntimeReport_Optimize($arg){
        if(!$this->db->table_exists($arg['tablename'])){
            return false;
        }
        $resource_ids = implode(",", $arg['resource_id']);

        $searchvalue = "";
        if($arg['searchValue']){
            $searchvalue = " AND (p.shift LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR p.machine_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . ") ";
        }
        $limit = "";
        if($arg['is_limit']){
            $limit = " LIMIT ".$arg['start'].",".$arg['rowperpage']." ";
        }
        $shift_filter = "";
        if($arg['shift']){
            $shift_filter = "AND p.shift = '".$arg['shift']."'";
        }

        $sql = "WITH dtagg AS (SELECT dm.resource_id,dm.model_id,dm.shift_hours_start,dm.shift_hours_end,DATE(dm.rejection_date) AS rej_date,GROUP_CONCAT(DISTINCT rm.reason) AS reasons_list,SUM(CASE WHEN rm.planned_reason = 1 THEN dm.downtime_minutes ELSE 0 END) AS planned_downtime,SUM(CASE WHEN rm.planned_reason = 0 THEN dm.downtime_minutes ELSE 0 END) AS unplanned_downtime,GROUP_CONCAT(DISTINCT stm.master_name) AS station_master,GROUP_CONCAT(DISTINCT dm.remark) AS remark FROM tbl_hourly_downtime_reason dm LEFT JOIN tbl_reason_master rm ON rm.id = dm.rejection_id LEFT JOIN tbl_station_master stm ON stm.id = dm.station_master_id WHERE dm.deleted_at = '0000-00-00 00:00:00' GROUP BY dm.resource_id, dm.model_id, dm.shift_hours_start, dm.shift_hours_end, DATE(dm.rejection_date)),static_pd AS (SELECT resource_id,model_id,shift_hours_start,shift_hours_end,DATE(rejection_date) AS rej_date,SUM(CASE WHEN rejection_id = 123456 THEN downtime_minutes ELSE 0 END) AS pd_123456,SUM(CASE WHEN rejection_id = 123457 THEN downtime_minutes ELSE 0 END) AS pd_123457,SUM(CASE WHEN rejection_id = 123458 THEN downtime_minutes ELSE 0 END) AS pd_123458,SUM(CASE WHEN rejection_id = 123459 THEN downtime_minutes ELSE 0 END) AS pd_123459 FROM tbl_hourly_downtime_reason WHERE deleted_at = '0000-00-00 00:00:00' GROUP BY resource_id, model_id, shift_hours_start, shift_hours_end, DATE(rejection_date))SELECT p.shift,p.shift_date,TIME(p.starttime_working) AS shift_hour_start,TIME(p.endtime_working) AS shift_hour_end,CONCAT(TIME(p.starttime_working), ' - ', TIME(p.endtime_working)) AS hours,CONCAT(DATE(p.report_date), ' - ', TIME(p.report_time)) AS report_date_time,p.machine_id,p.machine_name,CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN LEAST(60, ROUND(SUM(p.uptime) / 60))ELSE 0 END AS uptime,CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN CASE WHEN ROUND(SUM(p.uptime) / 60) >= 60 THEN 0 ELSE CASE WHEN ROUND(SUM(p.downtime)) <= 0 THEN 0 ELSE ROUND(SUM(p.downtime)) END END ELSE 0 END AS downtime,CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN (CASE WHEN ROUND(SUM(p.uptime) / 60) > 60 THEN 60 ELSE ROUND(SUM(p.uptime) / 60)END) + (CASE WHEN ROUND(SUM(p.uptime) / 60) >= 60 THEN 0 ELSE ROUND(SUM(p.downtime))END)ELSE 0 END AS available_minutes,(CASE WHEN ROUND(SUM(p.uptime) / 60) > 60 THEN 60 ELSE ROUND(SUM(p.uptime) / 60)END) + (CASE WHEN ROUND(SUM(p.uptime) / 60) >= 60 THEN 0 ELSE ROUND(SUM(p.downtime))END) AS hour_minutes,CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN ROUND(SUM(p.npa)) ELSE 0 END AS npa,p.starttime_working,p.endtime_working,p.model_id,CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN p.model_name ELSE CONCAT('No Plan(',(CASE WHEN ROUND(SUM(p.uptime) / 60) > 60 THEN 60 ELSE ROUND(SUM(p.uptime) / 60)END) + (CASE WHEN ROUND(SUM(p.uptime) / 60) >= 60 THEN 0 ELSE ROUND(SUM(p.downtime))END),')')END AS model_name,CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN 1 ELSE 0 END AS plan_status,COALESCE(dtagg.reasons_list, '') AS reasons_list,COALESCE(dtagg.planned_downtime, 0) AS planned_downtime,COALESCE(dtagg.unplanned_downtime, 0) AS unplanned_downtime,COALESCE(dtagg.station_master, '') AS station_master,COALESCE(dtagg.remark, '') AS remark,COALESCE(static_pd.pd_123456, 0) AS pd_123456,COALESCE(static_pd.pd_123457, 0) AS pd_123457,COALESCE(static_pd.pd_123458, 0) AS pd_123458,COALESCE(static_pd.pd_123459, 0) AS pd_123459 FROM ".$arg['tablename']." AS p LEFT JOIN dtagg ON dtagg.resource_id = p.machine_id AND dtagg.model_id = p.model_id AND dtagg.shift_hours_start = TIME(p.starttime_working) AND dtagg.shift_hours_end = TIME(p.endtime_working) AND dtagg.rej_date = p.shift_date LEFT JOIN static_pd ON static_pd.resource_id = p.machine_id AND static_pd.model_id = p.model_id AND static_pd.shift_hours_start = TIME(p.starttime_working) AND static_pd.shift_hours_end = TIME(p.endtime_working) AND static_pd.rej_date = p.shift_date WHERE p.shift_date BETWEEN '".$arg['fromdate']."' AND '".$arg['todate']."' AND p.machine_id IN (" .$resource_ids . ") " . $shift_filter . " " . $searchvalue . " GROUP BY p.starttime_working, p.machine_id, p.model_id HAVING hour_minutes > 0 ORDER BY report_date_time ASC";

        
        $res = $this->db->query($sql);
        
        // echo $this->db->last_query();exit;
        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();
    
        if($arg['is_total']){
            return count($result);
        }
        
        foreach ($result as $key => $row) {

            // ensure numeric types
            // $row->uptime = round($row->uptime); //.floatval
            // $row->available_minutes = round($row->available_minutes);

            if ($row->uptime > $row->available_minutes) {
                $row->uptime = $row->available_minutes;
            }

            // sum static PD values into planned_downtime (matches previous behaviour)
            $row->planned_downtime = round($row->planned_downtime) + round($row->pd_123456) + round($row->pd_123457) + round($row->pd_123458) + round($row->pd_123459);

            // append static reasons to reasons_list
            $static_reasons = [];
            if (!empty($row->pd_123456)) $static_reasons[] = 'Planned Downtime';
            if (!empty($row->pd_123457)) $static_reasons[] = 'Preventive Maintenance';
            if (!empty($row->pd_123458)) $static_reasons[] = 'Tool Preventive Maintenance';
            if (!empty($row->pd_123459)) $static_reasons[] = 'Other Downtime No Plan';

            $row->reasons_list = trim(($row->reasons_list ? $row->reasons_list . ', ' : '') . implode(', ', $static_reasons), ', ');

            $row->mark_as_no_plan = "";
            // keep original fields expected by caller
            $result[$key] = $row;
        }

        // $data = $result;
        return $result;
    }
    #end

    #@Nilesh@25032026#optimize downtime onchange report query 
    public function on_change_report_data($arg){
        if(!$this->db->table_exists($arg['tablename'])){
            return false;
        }
        $resource_ids = implode(",", $arg['resource_id']);

        $searchvalue = "";
        if($arg['searchValue']){
            $searchvalue = " AND (p.shift LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR p.machine_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . ") ";
        }
        $limit = "";
        if($arg['is_limit']){
            $limit = " LIMIT ".$arg['start'].",".$arg['rowperpage']." ";
        }
        $shift_filter = "";
        if($arg['shift']){
            $shift_filter = "AND p.shift = '".$arg['shift']."'";
        }
        $sql = "WITH downtime_combined AS (SELECT dm.resource_id,dm.model_id,dm.shift_hours_start,dm.shift_hours_end,DATE(dm.rejection_date) AS rej_date,GROUP_CONCAT(DISTINCT rm.reason) AS reasons_list,SUM(CASE WHEN rm.planned_reason = 1 THEN dm.downtime_minutes ELSE 0 END) AS planned_downtime,SUM(CASE WHEN rm.planned_reason = 0 THEN dm.downtime_minutes ELSE 0 END) AS unplanned_downtime,GROUP_CONCAT(DISTINCT stm.master_name) AS station_master,GROUP_CONCAT(DISTINCT dm.remark) AS remark,SUM(CASE WHEN dm.rejection_id = 123456 THEN dm.downtime_minutes ELSE 0 END) AS pd_123456,SUM(CASE WHEN dm.rejection_id = 123457 THEN dm.downtime_minutes ELSE 0 END) AS pd_123457,SUM(CASE WHEN dm.rejection_id = 123458 THEN dm.downtime_minutes ELSE 0 END) AS pd_123458,SUM(CASE WHEN dm.rejection_id = 123459 THEN dm.downtime_minutes ELSE 0 END) AS pd_123459 FROM tbl_hourly_downtime_reason dm LEFT JOIN tbl_reason_master rm ON rm.id = dm.rejection_id LEFT JOIN tbl_station_master stm ON stm.id = dm.station_master_id WHERE dm.deleted_at = '0000-00-00 00:00:00' AND dm.resource_id IN (" .$resource_ids . ") AND dm.rejection_date BETWEEN '".$arg['fromdate']."' AND '".$arg['todate']."' GROUP BY 1, 2, 3, 4, 5) SELECT p.shift,p.shift_date,TIME(p.starttime_working) AS shift_hour_start,TIME(p.endtime_working) AS shift_hour_end,CONCAT(TIME(p.starttime_working), ' - ', TIME(p.endtime_working)) AS hours,p.machine_id,p.machine_name,CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN LEAST(60, ROUND(SUM(p.uptime) / 60))ELSE 0 END AS uptime,CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN CASE WHEN ROUND(SUM(p.uptime) / 60) >= 60 THEN 0 ELSE CASE WHEN ROUND(SUM(p.downtime)) <= 0 THEN 0 ELSE ROUND(SUM(p.downtime)) END END ELSE 0 END AS downtime,CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN (CASE WHEN ROUND(SUM(p.uptime) / 60) > 60 THEN 60 ELSE ROUND(SUM(p.uptime) / 60) END) + (CASE WHEN ROUND(SUM(p.uptime) / 60) >= 60 THEN 0 ELSE ROUND(SUM(p.downtime)) END)ELSE 0 END AS available_minutes,(CASE WHEN ROUND(SUM(p.uptime) / 60) > 60 THEN 60 ELSE ROUND(SUM(p.uptime) / 60) END) + (CASE WHEN ROUND(SUM(p.uptime) / 60) >= 60 THEN 0 ELSE ROUND(SUM(p.downtime)) END) AS hour_minutes,CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN ROUND(SUM(p.npa)) ELSE 0 END AS npa,p.starttime_working,p.endtime_working,p.model_id,CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN p.model_name ELSE CONCAT('No Plan(', (CASE WHEN ROUND(SUM(p.uptime) / 60) > 60 THEN 60 ELSE ROUND(SUM(p.uptime) / 60) END) + (CASE WHEN ROUND(SUM(p.uptime) / 60) >= 60 THEN 0 ELSE ROUND(SUM(p.downtime)) END), ')') END AS model_name,CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN 1 ELSE 0 END AS plan_status,COALESCE(dc.reasons_list, '') AS reasons_list,COALESCE(dc.planned_downtime, 0) AS planned_downtime,COALESCE(dc.unplanned_downtime, 0) AS unplanned_downtime,COALESCE(dc.station_master, '') AS station_master,COALESCE(dc.remark, '') AS remark,COALESCE(dc.pd_123456, 0) AS pd_123456,COALESCE(dc.pd_123457, 0) AS pd_123457,COALESCE(dc.pd_123458, 0) AS pd_123458,COALESCE(dc.pd_123459, 0) AS pd_123459 FROM ".$arg['tablename']." AS p LEFT JOIN downtime_combined dc ON dc.resource_id = p.machine_id AND dc.model_id = p.model_id AND dc.shift_hours_start = TIME(p.starttime_working) AND dc.shift_hours_end = TIME(p.endtime_working) AND dc.rej_date = p.shift_date WHERE p.shift_date BETWEEN '".$arg['fromdate']."' AND '".$arg['todate']."' AND p.machine_id IN (" .$resource_ids . ") " . $shift_filter . " " . $searchvalue . " GROUP BY p.starttime_working, p.machine_id, p.model_id HAVING hour_minutes > 0 ORDER BY p.report_date, p.report_time ASC ".$limit;

        $res = $this->db->query($sql);
        
        // echo $this->db->last_query();exit;
        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();
    
        if($arg['is_total']){
            return count($result);
        }
        
        foreach ($result as $key => $row) {

            if ($row->uptime > $row->available_minutes) {
                $row->uptime = $row->available_minutes;
            }

          // sum static PD values into planned_downtime (matches previous behaviour)
            $row->planned_downtime = round($row->planned_downtime) + round($row->pd_123456) + round($row->pd_123457) + round($row->pd_123458) + round($row->pd_123459);

            // append static reasons to reasons_list
            $static_reasons = [];
            if (!empty($row->pd_123456)) $static_reasons[] = 'Planned Downtime';
            if (!empty($row->pd_123457)) $static_reasons[] = 'Preventive Maintenance';
            if (!empty($row->pd_123458)) $static_reasons[] = 'Tool Preventive Maintenance';
            if (!empty($row->pd_123459)) $static_reasons[] = 'Other Downtime No Plan';

            $row->reasons_list = trim(($row->reasons_list ? $row->reasons_list . ', ' : '') . implode(', ', $static_reasons), ', ');
            $row->mark_as_no_plan = "";
            // keep original fields expected by caller
            $result[$key] = $row;
        }

        // $data = $result;
        return $result;
    }
    #end

    // @Nilesh@04032025##-onchange rejection report data function for minda
    public function onchageRejectionReportData($arg){

        if(!$this->db->table_exists($arg['tablename'])){
            return false;
        }
        $resource_ids = implode(",", $arg['resource_id']);

        $searchvalue = "";
        if($arg['searchValue']){
            $searchvalue = " AND (p.shift LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR p.machine_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . ") ";
        }
        $limit = "";
        if($arg['is_limit']){
            $limit = " LIMIT ".$arg['start'].",".$arg['rowperpage']." ";
        }
        $shift_filter = "";
        if($arg['shift']){
            $shift_filter = "AND p.shift = '".$arg['shift']."'";
        }

        $sql = " SELECT p.shift, p.shift_date, TIME(p.starttime_working) AS shift_hour_start, TIME(p.endtime_working) AS shift_hour_end,CONCAT(TIME(p.starttime_working), ' - ', TIME(p.endtime_working)) AS hours,p.model_id,(CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN p.model_name ELSE 'No Plan' end) AS model_name, p.machine_id, p.machine_name,ROUND(SUM(p.plan_production)) AS plan_production,SUM(CASE WHEN countbool_id IN ('-1','-2','-3') THEN 0 WHEN active_multipler = 0 THEN ROUND(actual_production)ELSE ROUND(actual_production) END)  AS actual_production,p.starttime_working, p.endtime_working FROM ".$arg['tablename']." AS p WHERE p.shift_date BETWEEN '".$arg['fromdate']."' AND '".$arg['todate']."' ".$searchvalue." ".$shift_filter."  AND (p.machine_id IN(".$resource_ids.")) GROUP BY p.starttime_working, p.machine_id, p.model_id ORDER BY p.starttime_working ASC ".$limit;

        // AND p.plan_production > 0 //@Nilesh@190325


        $res = $this->db->query($sql);

        // echo $this->db->last_query();exit;
       
        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();
    
        if($arg['is_total']){
            return count($result);
        }
        
        foreach ($result as $key => $value) {

            $value->rejection_qty = $this->db->query("SELECT sum(rejection_quantity) as rejected_qty FROM tbl_up_down_time_reason WHERE resource_id = ".$value->machine_id." AND model_id = ".$value->model_id." AND  reason_date = '".$value->shift_date."' AND start_time = '".$value->shift_hour_start."' AND end_time = '".$value->shift_hour_end."'")->row()->rejected_qty ?? 0;

            // "model_id" => $value->model_id

            // rejection weight
            $value->rejection_weight = $this->db->query("SELECT sum(rejection_weight) as rejection_weight FROM tbl_up_down_time_reason WHERE resource_id = ".$value->machine_id." AND model_id = ".$value->model_id." AND  reason_date = '".$value->shift_date."' AND start_time = '".$value->shift_hour_start."' AND end_time = '".$value->shift_hour_end."'")->row()->rejection_weight ?? 0;

            // rejection reason
            $value->rejection_reason = $this->db->query("SELECT GROUP_CONCAT(rm.reason) AS rejection_reason FROM tbl_up_down_time_reason AS dt JOIN tbl_reason_master AS rm ON rm.id = dt.reason_id WHERE dt.resource_id = ".$value->machine_id." AND dt.model_id = ".$value->model_id." AND  dt.reason_date = '".$value->shift_date."' AND dt.start_time = '".$value->shift_hour_start."' AND dt.end_time = '".$value->shift_hour_end."'")->row()->rejection_reason ?? "";
            // GROUP BY rm.id
            
            // station master 
            $value->station_master = $this->db->query("SELECT group_concat(sm.master_name) AS station_master FROM tbl_up_down_time_reason AS dt JOIN tbl_station_master AS sm ON sm.id = dt.station_master_id WHERE dt.resource_id = ".$value->machine_id." AND dt.model_id = ".$value->model_id." AND  dt.reason_date = '".$value->shift_date."' AND dt.start_time = '".$value->shift_hour_start."' AND dt.end_time = '".$value->shift_hour_end."'  GROUP BY dt.station_master_id")->row()->station_master ?? "";
            
            // rework trial qty 
            $value->rework_trial_qty = $this->db->query("SELECT SUM(rejection_quantity) AS rejection_quantity FROM tbl_up_down_time_reason WHERE resource_id = ".$value->machine_id." AND reason_id = 123456 AND model_id = ".$value->model_id." AND  reason_date = '".$value->shift_date."' AND start_time = '".$value->shift_hour_start."' AND end_time = '".$value->shift_hour_end."'")->row()->rejection_quantity ?? 0;

            // rejection remark
            $value->remark = $this->db->query("SELECT GROUP_CONCAT(remark) AS remark FROM tbl_up_down_time_reason WHERE resource_id = ".$value->machine_id." AND model_id = ".$value->model_id." AND  reason_date = '".$value->shift_date."' AND start_time = '".$value->shift_hour_start."' AND end_time = '".$value->shift_hour_end."'")->row()->remark ?? "";

            $data[$key] = $value;
        }

        // $data = $result;
        return $data;
    }

    #@Nilesh@02122025#optimize onchange rejetion report 
    public function onchageRejectionReportData_optimize($arg){

        if(!$this->db->table_exists($arg['tablename'])){
            return false;
        }
        $resource_ids = implode(",", $arg['resource_id']);

        $searchvalue = "";
        if($arg['searchValue']){
            $searchvalue = " AND (p.shift LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR p.machine_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . ") ";
        }
        $limit = "";
        if($arg['is_limit']){
            $limit = " LIMIT ".$arg['start'].",".$arg['rowperpage']." ";
        }
        $shift_filter = "";
        if($arg['shift']){
            $shift_filter = "AND p.shift = '".$arg['shift']."'";
        }

        // $rejectionJoin = "LEFT JOIN (SELECT dt.resource_id,dt.model_id,dt.reason_date,dt.start_time,dt.end_time,SUM(dt.rejection_quantity) AS rejection_qty,SUM(dt.rejection_weight) AS rejection_weight,GROUP_CONCAT(DISTINCT rm.reason) AS rejection_reason,GROUP_CONCAT(DISTINCT sm.master_name) AS station_master,SUM(CASE WHEN dt.reason_id = 123456 THEN dt.rejection_quantity ELSE 0 END) AS rework_trial_qty,GROUP_CONCAT(DISTINCT dt.remark) AS remark FROM tbl_up_down_time_reason dt LEFT JOIN tbl_reason_master rm ON rm.id = dt.reason_id LEFT JOIN tbl_station_master sm ON sm.id = dt.station_master_id WHERE dt.deleted_at = '0000-00-00 00:00:00' GROUP BY dt.resource_id,dt.model_id,dt.reason_date,dt.start_time,dt.end_time ) AS rej ON  rej.resource_id = p.machine_id AND rej.model_id = p.model_id AND rej.reason_date = p.shift_date AND rej.start_time = TIME(p.starttime_working) AND rej.end_time = TIME(p.endtime_working)";

        // $sql = " SELECT p.shift, p.shift_date, TIME(p.starttime_working) AS shift_hour_start, TIME(p.endtime_working) AS shift_hour_end,CONCAT(TIME(p.starttime_working), ' - ', TIME(p.endtime_working)) AS hours,p.model_id,(CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN p.model_name ELSE 'No Plan' end) AS model_name, p.machine_id, p.machine_name,ROUND(SUM(p.plan_production)) AS plan_production,SUM(CASE WHEN countbool_id IN ('-1','-2','-3') THEN 0 WHEN active_multipler = 0 THEN ROUND(actual_production)ELSE ROUND(actual_production) END)  AS actual_production,COALESCE(rej.rejection_qty, 0) AS rejection_qty,COALESCE(rej.rejection_weight, 0) AS rejection_weight,COALESCE(rej.rejection_reason, '') AS rejection_reason,COALESCE(rej.station_master, '') AS station_master,COALESCE(rej.rework_trial_qty, 0) AS rework_trial_qty,COALESCE(rej.remark, '') AS remark,p.starttime_working, p.endtime_working FROM ".$arg['tablename']." AS p " . $rejectionJoin . " WHERE p.shift_date BETWEEN '".$arg['fromdate']."' AND '".$arg['todate']."' ".$searchvalue." ".$shift_filter."  AND (p.machine_id IN(".$resource_ids.")) GROUP BY p.starttime_working, p.machine_id, p.model_id ORDER BY p.starttime_working ASC ".$limit;

        $sql = "WITH main_data AS (SELECT p.shift,p.shift_date,TIME(p.starttime_working) AS shift_hour_start,TIME(p.endtime_working) AS shift_hour_end,CONCAT(TIME(p.starttime_working), ' - ', TIME(p.endtime_working)) AS hours,p.model_id,CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN p.model_name ELSE 'No Plan' END AS model_name,p.machine_id,p.machine_name,ROUND(SUM(p.plan_production)) AS plan_production,SUM(CASE WHEN p.countbool_id IN ('-1','-2','-3') THEN 0 WHEN p.active_multipler = 0 THEN ROUND(p.actual_production) ELSE ROUND(p.actual_production)END) AS actual_production,p.starttime_working,p.endtime_working FROM ".$arg['tablename']." p WHERE p.shift_date BETWEEN '".$arg['fromdate']."' AND '".$arg['todate']."' ".$searchvalue." ".$shift_filter."  AND (p.machine_id IN(".$resource_ids.")) GROUP BY p.starttime_working,p.machine_id,p.model_id),rejection_data AS (SELECT dt.resource_id,dt.model_id,dt.reason_date,dt.start_time,dt.end_time,SUM(dt.rejection_quantity) AS rejection_qty,SUM(dt.rejection_weight) AS rejection_weight,GROUP_CONCAT(DISTINCT rm.reason) AS rejection_reason,GROUP_CONCAT(DISTINCT sm.master_name) AS station_master,SUM(CASE WHEN dt.reason_id = 123456 THEN dt.rejection_quantity ELSE 0 END) AS rework_trial_qty,GROUP_CONCAT(DISTINCT dt.remark) AS remark FROM tbl_up_down_time_reason dt LEFT JOIN tbl_reason_master rm ON rm.id = dt.reason_id LEFT JOIN tbl_station_master sm ON sm.id = dt.station_master_id WHERE dt.deleted_at = '0000-00-00 00:00:00' GROUP BY dt.resource_id,dt.model_id,dt.reason_date,dt.start_time,dt.end_time) SELECT m.*,COALESCE(r.rejection_qty, 0) AS rejection_qty,COALESCE(r.rejection_weight, 0) AS rejection_weight,COALESCE(r.rejection_reason, '') AS rejection_reason,COALESCE(r.station_master, '') AS station_master,COALESCE(r.rework_trial_qty, 0) AS rework_trial_qty,COALESCE(r.remark, '') AS remark FROM main_data m LEFT JOIN rejection_data r ON r.resource_id = m.machine_id AND r.model_id = m.model_id AND r.reason_date = m.shift_date AND r.start_time = TIME(m.starttime_working) AND r.end_time = TIME(m.endtime_working) ORDER BY m.starttime_working ASC  ".$limit;


        // AND p.plan_production > 0 //@Nilesh@190325
        $res = $this->db->query($sql);

        // echo $this->db->last_query();exit;
       
        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();
    
        if($arg['is_total']){
            return count($result);
        }
        
        return $result;
    }
    #end

    #@Nilesh@27032026#optimize onchange rejetion report data query  
    public function onchange_rejection_data($arg){

        if(!$this->db->table_exists($arg['tablename'])){
            return false;
        }
        $resource_ids = implode(",", $arg['resource_id']);

        $searchvalue = "";
        if($arg['searchValue']){
            $searchvalue = " AND (p.shift LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR p.machine_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . ") ";
        }
        $limit = "";
        if($arg['is_limit']){
            $limit = " LIMIT ".$arg['start'].",".$arg['rowperpage']." ";
        }
        $shift_filter = "";
        if($arg['shift']){
            $shift_filter = "AND p.shift = '".$arg['shift']."'";
        }

        $sql = "WITH rejection_data AS (SELECT dt.resource_id,dt.model_id,dt.reason_date,dt.start_time,dt.end_time,SUM(dt.rejection_quantity) AS rejection_qty,SUM(dt.rejection_weight) AS rejection_weight,GROUP_CONCAT(DISTINCT rm.reason) AS rejection_reason,GROUP_CONCAT(DISTINCT sm.master_name) AS station_master,SUM(CASE WHEN dt.reason_id = 123456 THEN dt.rejection_quantity ELSE 0 END) AS rework_trial_qty,GROUP_CONCAT(DISTINCT dt.remark) AS remark FROM tbl_up_down_time_reason dt LEFT JOIN tbl_reason_master rm ON rm.id = dt.reason_id LEFT JOIN tbl_station_master sm ON sm.id = dt.station_master_id WHERE dt.deleted_at = '0000-00-00 00:00:00' AND dt.reason_date BETWEEN '".$arg['fromdate']."' AND '".$arg['todate']."' AND (dt.resource_id IN(".$resource_ids.")) GROUP BY dt.resource_id,dt.model_id,dt.reason_date,dt.start_time,dt.end_time) SELECT p.shift,p.shift_date,TIME(p.starttime_working) AS shift_hour_start,TIME(p.endtime_working) AS shift_hour_end,CONCAT(TIME(p.starttime_working), ' - ', TIME(p.endtime_working)) AS hours,p.model_id,CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN p.model_name ELSE 'No Plan' END AS model_name,p.machine_id,p.machine_name,ROUND(SUM(p.plan_production)) AS plan_production,SUM(CASE WHEN p.countbool_id IN ('-1','-2','-3') THEN 0 WHEN p.active_multipler = 0 THEN ROUND(p.actual_production) ELSE ROUND(p.actual_production)END) AS actual_production,p.starttime_working,p.endtime_working,COALESCE(r.rejection_qty, 0) AS rejection_qty,COALESCE(r.rejection_weight, 0) AS rejection_weight,COALESCE(r.rejection_reason, '') AS rejection_reason,COALESCE(r.station_master, '') AS station_master,COALESCE(r.rework_trial_qty, 0) AS rework_trial_qty,COALESCE(r.remark, '') AS remark FROM ".$arg['tablename']." p LEFT JOIN rejection_data r ON r.resource_id = p.machine_id AND r.model_id = p.model_id AND r.reason_date = p.shift_date AND r.start_time = TIME(p.starttime_working) AND r.end_time = TIME(p.endtime_working) WHERE p.shift_date BETWEEN '".$arg['fromdate']."' AND '".$arg['todate']."'  ".$searchvalue." ".$shift_filter." AND (p.machine_id IN(".$resource_ids.")) GROUP BY p.starttime_working,p.machine_id,p.model_id ORDER BY p.starttime_working ASC ".$limit;

        $res = $this->db->query($sql);

        // echo $this->db->last_query();exit;
       
        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();
    
        if($arg['is_total']){
            return count($result);
        }
        
        return $result;
    }
    #end
    /**
     * @Nilesh@13032025
     * Retrieves partitioned table information for a given location.
     *
     * @param int $location_id The ID of the location.
     * @return array The partitioned table information.
     */
    public function get_partitioned_table_info($location_id) {
        // Validate location ID
        if (empty($location_id) || !is_numeric($location_id)) {
            return array(); // Return an empty array if the ID is invalid
        }
        
        // Query to fetch partitioned table information
        $this->db->select("l.location_id, l.location_name, CONCAT('tbl_oee_partitioned_', mp.module_id) AS partitioned_table, mp.module_id");
        $this->db->from("locations AS l");
        $this->db->join("machine_maps AS mp", "l.location_id = mp.location_id", "inner");
        $this->db->where("l.location_id", $location_id);
        $this->db->group_by("mp.module_id");
        
        // Execute query and return result
        $query = $this->db->get();
        return $query->result() ?? array();
    }
    // end

    // @Nilesh@250325## fin press downtime & production losses report 
    public function finPressDowntimeData($arg) {
        // Check if the specified table exists
        if (!$this->db->table_exists($arg['tablename'])) {
            return false;
        }

        $downtime_select = "SUM(p.downtime) AS downtime,";
        $available_minutes_select = "SUM(p.available_minutes) AS available_minutes,";
        if($arg['company_id'] == 192 && $arg['module_id'] == 1415){
            $downtime_select = "COALESCE(COUNT(CASE WHEN uptime = 0 THEN 1 END),0) AS downtime,";
            $available_minutes_select = "COUNT(*)  AS available_minutes,";
        }
    
        // Prepare the SELECT query with required columns
        $this->db->select("p.shift,DATE_FORMAT(p.shift_date, '%Y-%m-%d') AS shift_date,TIME(p.starttime_working) AS shift_hour_start,TIME(p.endtime_working) AS shift_hour_end,CONCAT(TIME(p.starttime_working), ' - ', TIME(p.endtime_working)) AS hours,p.machine_id,p.machine_name,SUM(p.uptime) AS uptime, ". $available_minutes_select ." ROUND(SUM(p.npa)) AS npa,ROUND(SUM(p.available_minutes) - SUM(p.uptime)) AS stoptime, ". $downtime_select ." p.starttime_working,p.endtime_working,SUM(p.actual_production) AS actual_production,SUM(p.plan_production) AS plan_production,(SUM(p.plan_production) - SUM(p.actual_production)) AS balance_production,p.model_id,(CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN p.model_name ELSE CONCAT('No Plan (',ROUND(SUM(p.available_minutes)),' mins)') end) AS model_name
        ");
        
        $this->db->from($arg['tablename'] . " AS p");
        
        // Filter records within the date range
        $this->db->where("(p.shift_date BETWEEN '{$arg['fromdate']}' AND '{$arg['todate']}')");

        $this->db->where("p.actual_production <= ", 1000000);
    
        // Filter by machine IDs
        $resource_ids = implode(",", $arg['resource_id']);
        $this->db->where("(p.machine_id IN({$resource_ids}))");
    
        // Apply shift filter if provided
        if (!empty($arg['shift'])) {
            $this->db->where("p.shift", $arg['shift']);
        }
    
        // Apply search filter if applicable
        if (!empty($arg['searchValue'])) {
            $this->db->having("(p.shift LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR p.machine_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . ")", null, false);
        }
    
        // Apply pagination if needed
        if (!empty($arg['rowperpage']) && $arg['rowperpage'] > 1 && $arg['is_limit']) {
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }
    
        // Group and order results
        $this->db->group_by("p.starttime_working, p.machine_id");
        $this->db->order_by('p.starttime_working', 'ASC');
    
        // Execute query
        $res = $this->db->get();

        // echo $this->db->last_query();exit;
    
        // Return empty results if no records found
        if (!$res->num_rows() > 0) {
            return $arg['is_total'] ? 0 : [];
        }
    
        $result = $res->result();
        // echo $this->db->last_query();exit;
    
        // Return total record count if requested
        if ($arg['is_total']) {
            return count($result);
        }
    
        // Process each record
        foreach ($result as $key => $value) {
            // Ensure downtime is non-negative
            $value->downtime = max($value->downtime, 0);
    
            // Fetch downtime reasons list
            $value->reasons_list = $this->SitefunctionIot->get_reason_list($resource_ids);
    
            // Fetch station master information
            $value->station_master = $this->db->query("
                SELECT GROUP_CONCAT(mt.master_name) AS station_master 
                FROM tbl_hourly_downtime_reason AS dt 
                JOIN tbl_station_master AS mt ON mt.id = dt.station_master_id 
                WHERE dt.resource_id = {$value->machine_id} 
                AND dt.shift_hours_start = '{$value->shift_hour_start}' 
                AND dt.shift_hours_end = '{$value->shift_hour_end}' 
                AND DATE(dt.rejection_date) = '{$value->shift_date}' 
                AND dt.deleted_at = '0000-00-00 00:00:00'
            ")->row()->station_master ?? "";
    
            // Fetch remarks for the downtime
            $value->remark = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","resource_id",$value->machine_id,"GROUP_CONCAT(remark) as remark",["DATE(rejection_date)" => $value->shift_date,"shift_hours_start" => $value->shift_hour_start,"shift_hours_end" => $value->shift_hour_end],"","","","row")->remark ?? "";
    
            // Fetch planned downtime duration
            $value->planned_downtime = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","resource_id",$value->machine_id,"SUM(downtime_minutes) as downtime_minutes",["DATE(rejection_date)" => $value->shift_date,"shift_hours_start" => $value->shift_hour_start,"shift_hours_end" => $value->shift_hour_end],"","","","row")->downtime_minutes ?? 0;
    
            // Fetch assigned downtime reasons
            $downtime_reason = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","resource_id",$value->machine_id,"GROUP_CONCAT(rejection_id) as rejection_assigned",["DATE(rejection_date)" => $value->shift_date,"shift_hours_start" => $value->shift_hour_start,"shift_hours_end" => $value->shift_hour_end],"","","","row");

            // Fetch production_loss_reason for the downtime
            $value->production_loss_reason = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","resource_id",$value->machine_id,"GROUP_CONCAT(production_loss_reason) as production_loss_reason",["DATE(rejection_date)" => $value->shift_date,"shift_hours_start" => $value->shift_hour_start,"shift_hours_end" => $value->shift_hour_end],"","","","row")->production_loss_reason ?? "";
    
            // Identify static reasons
            $reasons_ids = explode(",", $downtime_reason->rejection_assigned ?? "");
            $static_reason = "";
    
            if (!empty($reasons_ids)) {
                if (in_array(123456, $reasons_ids)) {
                    $static_reason .= "Planned Downtime, ";
                }
                if (in_array(123457, $reasons_ids)) {
                    $static_reason .= "Preventive Maintenance, ";
                }
                if (in_array(123458, $reasons_ids)) {
                    $static_reason .= "Tool Preventive Maintenance, ";
                }
                if (in_array(123459, $reasons_ids)) {
                    $static_reason .= "Other Downtime No Plan, ";
                }
            }
    
            // Append downtime reasons to the result
            $reasonsList = $this->SitefunctionIot->get_reason_list($reasons_ids);
            $value->reasons_list = trim($reasonsList . ' ' . $static_reason, ", ");
            $value->mark_as_no_plan = "";
    
            // Store processed record
            $data[$key] = $value;
        }

        return $data;
    }    

    public function get_locations_by_module($module_id)
    {
        $combined_table = "tbl_combined_finpress_".$module_id."_partitioned_shift_date";
        if(!$this->db->table_exists($combined_table)){
            return false;
        }
        $this->db->select("l.location_id, l.location_name");
        $this->db->from("locations AS l");
        $this->db->join("machine_maps AS mp", "mp.location_id = l.location_id");
        $this->db->join($combined_table." AS cm", "cm.machine_id = l.location_id");
        $this->db->where([
            "l.deleted_at" => "0000-00-00 00:00:00",
            "mp.module_id" => $module_id,
            "l.location_status" => "1",
            "l.compatibility_status" => "1"
        ]);
        $this->db->group_by("l.location_id");

        $query = $this->db->get();
        return $query->result(); // Returns an array of results
    }

    // @Nilesh@280325## get sub reason company wise 
    public function get_sub_reasons_by_company($company_id) {
        $this->db->select('sr.id, sr.reason_name, rm.reason AS master_reason, rm.resource_ids');
        $this->db->from('tbl_sub_reason sr');
        $this->db->join('tbl_reason_master rm', 'rm.id = sr.reason_id');
        $this->db->where('rm.company_id', $company_id);
        $this->db->where('sr.deleted_at', '0000-00-00 00:00:00'); // Ensure it's not soft-deleted
        $query = $this->db->get();

        if($query->num_rows() > 0){
            return true;
        }else{
            return false;
        }
        // return $query->result(); // Returns an associative array of results
    }

    public function location_list($company_id){
        return $this->db->query("SELECT location_id,location_name  FROM locations WHERE company_id = ".$company_id." AND location_status = 1 AND (compatibility_status = '1' OR batch_compatible = '1') AND (plc_table_name IS NOT NULL OR plc_table_name != '') AND deleted_at = '0000-00-00 00:00:00' ORDER BY location_id DESC")->result() ?? array();
    }

    // @Nilesh@18122025# onchange downtime report coustom excel download query 
       public function onchangeDowntimeExcelData($arg){
        if(!$this->db->table_exists($arg['tablename'])){
            return false;
        }
        $resource_ids = implode(",", $arg['resource_id']);

        $shift_filter = "";
        if($arg['shift']){
            $shift_filter = "AND p.shift = '".$arg['shift']."'";
        }

        $sql = "WITH dtagg AS (SELECT dm.id AS reason_id,dm.resource_id, dm.model_id, dm.shift_hours_start, dm.shift_hours_end, DATE(dm.rejection_date) AS rej_date, rm.reason AS reasons_list, (CASE WHEN rm.planned_reason = 1 THEN dm.downtime_minutes ELSE 0 END) AS planned_downtime, (CASE WHEN rm.planned_reason = 0 THEN dm.downtime_minutes ELSE 0 END) AS unplanned_downtime, stm.master_name AS station_master, dm.remark AS remark FROM tbl_hourly_downtime_reason dm LEFT JOIN tbl_reason_master rm ON rm.id = dm.rejection_id LEFT JOIN tbl_station_master stm ON stm.id = dm.station_master_id WHERE dm.deleted_at = '0000-00-00 00:00:00' GROUP BY dm.resource_id, dm.model_id, dm.shift_hours_start, dm.shift_hours_end, DATE(dm.rejection_date),dm.id) SELECT p.shift, p.shift_date, TIME(p.starttime_working) AS shift_hour_start, TIME(p.endtime_working) AS shift_hour_end, CONCAT(TIME(p.starttime_working), ' - ', TIME(p.endtime_working)) AS hours, CONCAT(DATE(p.report_date), ' - ', TIME(p.report_time)) AS report_date_time, p.machine_id, p.machine_name, CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN LEAST(60, ROUND(SUM(p.uptime) / 60)) ELSE 0 END AS uptime_old,CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN LEAST(LEAST(60, ROUND(SUM(p.uptime) / 60)), (CASE WHEN ROUND(SUM(p.uptime) / 60) > 60 THEN 60 ELSE ROUND(SUM(p.uptime) / 60) END) + (CASE WHEN ROUND(SUM(p.uptime) / 60) >= 60 THEN 0 ELSE ROUND(SUM(p.downtime)) END))ELSE 0 END AS uptime,CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN CASE WHEN ROUND(SUM(p.uptime) / 60) >= 60 THEN 0 ELSE CASE WHEN ROUND(SUM(p.downtime)) <= 0 THEN 0 ELSE ROUND(SUM(p.downtime)) END END ELSE 0 END AS downtime, CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN (CASE WHEN ROUND(SUM(p.uptime) / 60) > 60 THEN 60 ELSE ROUND(SUM(p.uptime) / 60) END) + (CASE WHEN ROUND(SUM(p.uptime) / 60) >= 60 THEN 0 ELSE ROUND(SUM(p.downtime)) END) ELSE 0 END AS available_minutes, (CASE WHEN ROUND(SUM(p.uptime) / 60) > 60 THEN 60 ELSE ROUND(SUM(p.uptime) / 60) END) + (CASE WHEN ROUND(SUM(p.uptime) / 60) >= 60 THEN 0 ELSE ROUND(SUM(p.downtime)) END) AS hour_minutes, CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN ROUND(SUM(p.npa)) ELSE 0 END AS npa, p.starttime_working, p.endtime_working, p.model_id, CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN p.model_name ELSE CONCAT('No Plan(', (CASE WHEN ROUND(SUM(p.uptime) / 60) > 60 THEN 60 ELSE ROUND(SUM(p.uptime) / 60) END) + (CASE WHEN ROUND(SUM(p.uptime) / 60) >= 60 THEN 0 ELSE ROUND(SUM(p.downtime)) END), ')') END AS model_name, CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN 1 ELSE 0 END AS plan_status, COALESCE(dtagg.reasons_list, '') AS reasons_list, COALESCE(dtagg.planned_downtime, 0) AS planned_downtime, COALESCE(dtagg.unplanned_downtime, 0) AS unplanned_downtime, COALESCE(dtagg.station_master, '') AS station_master, COALESCE(dtagg.remark, '') AS remark, dtagg.reason_id FROM ".$arg['tablename']." AS p LEFT JOIN dtagg ON dtagg.resource_id = p.machine_id AND dtagg.model_id = p.model_id AND dtagg.shift_hours_start = TIME(p.starttime_working) AND dtagg.shift_hours_end = TIME(p.endtime_working) AND dtagg.rej_date = p.shift_date  WHERE p.shift_date BETWEEN '".$arg['fromdate']."' AND '".$arg['todate']."' AND p.machine_id IN (" .$resource_ids . ") " . $shift_filter . " GROUP BY p.starttime_working, p.machine_id, p.model_id, dtagg.reason_id HAVING hour_minutes > 0 ORDER BY report_date_time ASC";

        
        $res = $this->db->query($sql);
        
        // echo $this->db->last_query();exit;
        return $res->result_array() ?? array();
    }
    // end

    public function onchageRejectionExcelData($arg){

        if(!$this->db->table_exists($arg['tablename'])){
            return false;
        }
        $resource_ids = implode(",", $arg['resource_id']);

        $shift_filter = "";
        if($arg['shift']){
            $shift_filter = "AND p.shift = '".$arg['shift']."'";
        }

        $sql = "WITH main_data AS (SELECT p.shift, p.shift_date, TIME(p.starttime_working) AS shift_hour_start, TIME(p.endtime_working) AS shift_hour_end, CONCAT(TIME(p.starttime_working), ' - ', TIME(p.endtime_working)) AS hours, p.model_id, CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN p.model_name ELSE 'No Plan' END AS model_name, p.machine_id, p.machine_name, ROUND(SUM(p.plan_production)) AS plan_production, SUM(CASE WHEN p.countbool_id IN ('-1', '-2', '-3') THEN 0 WHEN p.active_multipler = 0 THEN ROUND(p.actual_production) ELSE ROUND(p.actual_production) END) AS actual_production, p.starttime_working, p.endtime_working FROM ".$arg['tablename']." p WHERE p.shift_date BETWEEN '".$arg['fromdate']."' AND '".$arg['todate']."' ".$shift_filter." AND p.machine_id IN (".$resource_ids.") GROUP BY p.starttime_working, p.machine_id, p.model_id), rejection_data AS (SELECT dt.id AS rejection_id,dt.resource_id, dt.model_id, dt.reason_date, dt.start_time, dt.end_time, dt.rejection_quantity AS rejection_qty, dt.rejection_weight AS rejection_weight, rm.reason AS rejection_reason, sm.master_name AS station_master, (CASE WHEN dt.reason_id = 123456 THEN dt.rejection_quantity ELSE 0 END) AS rework_trial_qty, dt.remark AS remark FROM tbl_up_down_time_reason dt LEFT JOIN tbl_reason_master rm ON rm.id = dt.reason_id LEFT JOIN tbl_station_master sm ON sm.id = dt.station_master_id WHERE dt.deleted_at = '0000-00-00 00:00:00' GROUP BY dt.resource_id, dt.model_id, dt.reason_date, dt.start_time, dt.end_time,dt.id) SELECT m.*, r.rejection_id,COALESCE(r.rejection_qty, 0) AS rejection_qty, COALESCE(r.rejection_weight, 0) AS rejection_weight, COALESCE(r.rejection_reason, '') AS rejection_reason, COALESCE(r.station_master, '') AS station_master, COALESCE(r.rework_trial_qty, 0) AS rework_trial_qty, COALESCE(r.remark, '') AS remark FROM main_data m LEFT JOIN rejection_data r ON r.resource_id = m.machine_id AND r.model_id = m.model_id AND r.reason_date = m.shift_date AND r.start_time = TIME(m.starttime_working) AND r.end_time = TIME(m.endtime_working) ORDER BY m.starttime_working ASC";
      
        $res = $this->db->query($sql);
       
        return $res->result_array() ?? array();
    
    }

    #@Nilesh@rejection report custom excel data 
     public function rejectionExcelData($arg){

        if(!$this->db->table_exists($arg['tablename'])){
            return false;
        }
        $resource_ids = implode(",", $arg['resource_id']);

        $shift_filter = "";
        if($arg['shift']){
            $shift_filter = "AND p.shift = '".$arg['shift']."'";
        }

        $sql = "WITH main_data AS (SELECT p.shift,p.shift_date,TIME(p.starttime_working) AS shift_hour_start,TIME(p.endtime_working) AS shift_hour_end,CONCAT(TIME(p.starttime_working), ' - ', TIME(p.endtime_working)) AS hours,p.model_id,CASE WHEN p.model_name IS NOT NULL AND p.model_name != '' THEN p.model_name ELSE 'No Plan' END AS model_name,p.machine_id,p.machine_name,ROUND(SUM(p.plan_production)) AS plan_production,SUM(CASE WHEN p.countbool_id IN ('-1', '-2', '-3') THEN 0 WHEN p.active_multipler = 0 THEN ROUND(p.actual_production) ELSE ROUND(p.actual_production) END) AS actual_production,p.starttime_working,p.endtime_working FROM ".$arg['tablename']." p WHERE p.shift_date BETWEEN '".$arg['fromdate']."' AND '".$arg['todate']."' ".$shift_filter."  AND p.machine_id IN (".$resource_ids.") GROUP BY p.starttime_working, p.machine_id, p.model_id), rejection_data AS (SELECT dt.id AS rejection_id,dt.resource_id,dt.model_id,dt.reason_date,dt.start_time,dt.end_time,dt.rejection_quantity AS rejection_qty,dt.rejection_weight AS rejection_weight,rm.reason AS rejection_reason,sm.master_name AS station_master,(CASE WHEN dt.reason_id = 123456 THEN dt.rejection_quantity ELSE 0 END) AS rework_trial_qty,dt.remark AS remark FROM tbl_up_down_time_reason dt LEFT JOIN tbl_reason_master rm ON rm.id = dt.reason_id LEFT JOIN tbl_station_master sm ON sm.id = dt.station_master_id WHERE dt.deleted_at = '0000-00-00 00:00:00' GROUP BY dt.resource_id,dt.model_id,dt.reason_date,dt.start_time,dt.end_time,dt.id) SELECT m.*,r.rejection_id,COALESCE(r.rejection_qty, 0) AS rejection_qty,COALESCE(r.rejection_weight, 0) AS rejection_weight,COALESCE(r.rejection_reason, '') AS rejection_reason,COALESCE(r.station_master, '') AS station_master,COALESCE(r.rework_trial_qty, 0) AS rework_trial_qty,COALESCE(r.remark, '') AS remark FROM main_data m LEFT JOIN rejection_data r ON r.resource_id = m.machine_id AND r.model_id = m.model_id AND r.reason_date = m.shift_date AND r.start_time = TIME(m.starttime_working) AND r.end_time = TIME(m.endtime_working) ORDER BY m.starttime_working ASC";


        $res = $this->db->query($sql);
       
       return $res->result_array() ?? array();
       
    }
    #end

    // @Nilesh@13072026 ##-new query updated optimized for production data report 
    public function productionDataReportData_30072026($arg) {
        $fromdate = !empty($arg['fromdate']) ? $arg['fromdate'] : '';
        $todate = !empty($arg['todate']) ? $arg['todate'] : '';
        $line_id = !empty($arg['line_id']) ? $arg['line_id'] : '';
        $searchValue = !empty($arg['searchValue']) ? $arg['searchValue'] : '';
        $orderColumn = !empty($arg['orderColumn']) ? $arg['orderColumn'] : 'loss_start_time';
        $orderDir = strtoupper(!empty($arg['orderDir']) ? $arg['orderDir'] : 'ASC') === 'DESC' ? 'DESC' : 'ASC';
        $isLimit = !empty($arg['is_limit']);
        $rowperpage = intval($arg['rowperpage'] ?? 10);
        $start = intval($arg['start'] ?? 0);
        $isTotal = !empty($arg['is_total']);

        /*
         * IMPORTANT:
         * Do NOT apply todate inside scan_data CTE.
         * LEAD() must see scans AFTER the selected end date, otherwise
         * last scan of each line becomes open-ended (NOW) and results
         * will not match the direct DB query.
         * - CTE: fromdate (lower bound) + line + search
         * - Outer: todate filter on loss_start_time
         */
        $baseWhere = "WHERE 1=1";
        if (!empty($fromdate)) {
            $fromdate = $this->db->escape_str($fromdate);
            $baseWhere .= " AND customer_label_created_at >= '{$fromdate} 00:00:00'";
        }

        if (!empty($searchValue)) {
            $searchValueEscaped = $this->db->escape_like_str($searchValue);
            $baseWhere .= " AND (line_name LIKE '%{$searchValueEscaped}%' OR customer_label_customer_label LIKE '%{$searchValueEscaped}%' OR wip_label_mould_name LIKE '%{$searchValueEscaped}%' OR cus_shift LIKE '%{$searchValueEscaped}%')";
        }

        if (!empty($line_id)) {
            $line_id = $this->db->escape_str($line_id);
            $baseWhere .= " AND line_name = '" . $line_id . "'";
        }

        $outerWhere = "WHERE loss_minutes > 5 AND is_shift_change = 0";
        if (!empty($todate)) {
            $todate = $this->db->escape_str($todate);
            $outerWhere .= " AND loss_start_time <= '{$todate} 23:59:59'";
        }
        if (!empty($fromdate)) {
            $outerWhere .= " AND loss_start_time >= '{$fromdate} 00:00:00'";
        }

        // --- CASE 1: OPTIMIZED COUNT FOR TOTALS ---
        if ($isTotal) {
            $countSql = "
                WITH scan_data AS
                (
                    SELECT
                        cus_shift,
                        line_id,
                        SUBSTRING_INDEX(line_name, '_', 1) AS section,
                        REPLACE(
                            SUBSTRING(line_name, LENGTH(SUBSTRING_INDEX(line_name, '_', 1)) + 2),
                            '_', ' '
                        ) AS line_name,
                        wip_label_mould_name AS model,
                        customer_label_customer_label AS customer_label,
                        customer_label_created_at AS scan_time,
                
                        CASE
                            WHEN cus_shift = 'B' AND HOUR(customer_label_created_at) < 9
                                THEN DATE_SUB(DATE(customer_label_created_at), INTERVAL 1 DAY)
                            ELSE DATE(customer_label_created_at)
                        END AS shift_instance_date,
                
                        LEAD(customer_label_created_at) OVER (
                            PARTITION BY line_id
                            ORDER BY customer_label_created_at, customer_label_customer_label
                        ) AS next_scan_time,
                
                        LEAD(cus_shift) OVER (
                            PARTITION BY line_id
                            ORDER BY customer_label_created_at, customer_label_customer_label
                        ) AS next_cus_shift,
                
                        LEAD(
                            CASE
                                WHEN cus_shift = 'B' AND HOUR(customer_label_created_at) < 9
                                    THEN DATE_SUB(DATE(customer_label_created_at), INTERVAL 1 DAY)
                                ELSE DATE(customer_label_created_at)
                            END
                        ) OVER (
                            PARTITION BY line_id
                            ORDER BY customer_label_created_at, customer_label_customer_label
                        ) AS next_shift_instance_date
                
                    FROM dfos_picl.data_model_1
                    {$baseWhere}
                ),
                loss_data AS
                (
                    SELECT
                        shift_instance_date AS Production_date,
                        cus_shift,
                        section,
                        line_name,
                        model,
                        customer_label,
                        scan_time AS loss_start_time,
                        next_scan_time AS loss_end_time,
                
                        TIMEDIFF(
                            COALESCE(next_scan_time, DATE_ADD(NOW(), INTERVAL 330 MINUTE)),
                            scan_time
                        ) AS total_loss_time,
                        TIMESTAMPDIFF(
                            MINUTE,
                            scan_time,
                            COALESCE(next_scan_time, DATE_ADD(NOW(), INTERVAL 330 MINUTE))
                        ) AS loss_minutes,
                
                        CASE
                            WHEN next_scan_time IS NOT NULL
                                AND (cus_shift != next_cus_shift OR shift_instance_date != next_shift_instance_date)
                            THEN 1 ELSE 0
                        END AS is_shift_change
                
                    FROM scan_data
                )
                SELECT COUNT(*) AS total
                FROM loss_data
                {$outerWhere}";
                
            $res = $this->db->query($countSql);
            $row = $res->row();
            return $row ? intval($row->total) : 0;
        }

        // --- CASE 2: FETCH DATA WITH LIMITS ---
        $validColumns = [
            'Production_date', 'cus_shift', 'section', 'line_name',
            'model', 'loss_start_time', 'loss_end_time', 'total_loss_time', 'loss_minutes'
        ];
        if (!in_array($orderColumn, $validColumns)) {
            $orderColumn = 'loss_start_time';
        }

        $limit = '';
        if ($isLimit) {
            $rowperpage = $rowperpage > 0 ? $rowperpage : 10;
            $limit = " LIMIT {$start}, {$rowperpage}";
        }

        $sql = "WITH scan_data AS
        (
            SELECT
                id,
                cus_shift,
                line_id,
                SUBSTRING_INDEX(line_name, '_', 1) AS section,
                REPLACE(
                    SUBSTRING(line_name, LENGTH(SUBSTRING_INDEX(line_name, '_', 1)) + 2),
                    '_', ' '
                ) AS line_name,
                wip_label_mould_name AS model,
                customer_label_customer_label AS customer_label,
                customer_label_created_at AS scan_time,
        
                CASE
                    WHEN cus_shift = 'B' AND HOUR(customer_label_created_at) < 9
                        THEN DATE_SUB(DATE(customer_label_created_at), INTERVAL 1 DAY)
                    ELSE DATE(customer_label_created_at)
                END AS shift_instance_date,
        
                LEAD(customer_label_created_at) OVER (
                    PARTITION BY line_id
                    ORDER BY customer_label_created_at, customer_label_customer_label
                ) AS next_scan_time,
        
                LEAD(cus_shift) OVER (
                    PARTITION BY line_id
                    ORDER BY customer_label_created_at, customer_label_customer_label
                ) AS next_cus_shift,
        
                LEAD(
                    CASE
                        WHEN cus_shift = 'B' AND HOUR(customer_label_created_at) < 9
                            THEN DATE_SUB(DATE(customer_label_created_at), INTERVAL 1 DAY)
                        ELSE DATE(customer_label_created_at)
                    END
                ) OVER (
                    PARTITION BY line_id
                    ORDER BY customer_label_created_at, customer_label_customer_label
                ) AS next_shift_instance_date
        
            FROM dfos_picl.data_model_1
            {$baseWhere}
        ),
        loss_data AS
        (
            SELECT
                id,
                shift_instance_date AS Production_date,
                cus_shift,
                section,
                line_name,
                model,
                customer_label,
                scan_time AS loss_start_time,
                next_scan_time AS loss_end_time,
                TIMEDIFF(
                    COALESCE(next_scan_time, DATE_ADD(NOW(), INTERVAL 330 MINUTE)),
                    scan_time
                ) AS total_loss_time,
                TIMESTAMPDIFF(
                    MINUTE,
                    scan_time,
                    COALESCE(next_scan_time, DATE_ADD(NOW(), INTERVAL 330 MINUTE))
                ) AS loss_minutes,
                CASE
                    WHEN next_scan_time IS NOT NULL
                        AND (cus_shift != next_cus_shift OR shift_instance_date != next_shift_instance_date)
                    THEN 1 ELSE 0
                END AS is_shift_change
            FROM scan_data
        )
        SELECT
            id,
            Production_date, cus_shift, section, line_name, model,
            loss_start_time, loss_end_time, total_loss_time, loss_minutes
        FROM loss_data
        {$outerWhere}
        ORDER BY {$orderColumn} {$orderDir}
        {$limit}";
        $res = $this->db->query($sql);
        $result = $res->num_rows() > 0 ? $res->result() : [];

        // echo $this->db->last_query();die;

        $data = [];
        foreach ($result as $key => $value) {

            // loss_type: 0 = Assembly
            $loss_data = $this->SitefunctionIot->get_data_by_id("downtime_losses_reason","downtime_id",$value->id,"*",array('deleted_at'=>null,'loss_type'=>0),"","","","row");

            $value->loss_category = $loss_data ? $loss_data->loss_category : "";
            $value->loss_reason = $loss_data ? $loss_data->loss_reason : "";
            $value->department = $loss_data ? $loss_data->department : "";
            $value->remarks = $loss_data ? $loss_data->remark : "";

            $data[$key] = $value;
        }
        return $data;
    }
    /**
     * Match PICL assembly line_name in both stored formats:
     * PSC_Assembly_Line_9 and "PSC Assembly Line 9".
     */
    private function piclAssemblyLineNameFilter($line_id){
        $line_id = $this->db->escape_str($line_id);
        $line_id_spaces = str_replace('_', ' ', $line_id);
        if ($line_id_spaces === $line_id) {
            return " AND line_name = '{$line_id}'";
        }
        return " AND (line_name = '{$line_id}' OR line_name = '{$line_id_spaces}')";
    }

    /**
     * Split data_model_1.line_name into section + display line name.
     * Underscore format (existing): PSC_Assembly_Line_7 → PSC | Assembly Line 7
     * Space format (same mapping):  PSC Assembly Line 9 → PSC | Assembly Line 9
     */
    private function getPiclSectionLineNameSelect(){
        return "CASE
                    WHEN LOCATE('_', line_name) > 0 THEN SUBSTRING_INDEX(line_name, '_', 1)
                    ELSE SUBSTRING_INDEX(TRIM(line_name), ' ', 1)
                END AS section,
                CASE
                    WHEN LOCATE('_', line_name) > 0 THEN REPLACE(
                        SUBSTRING(line_name, LENGTH(SUBSTRING_INDEX(line_name, '_', 1)) + 2),
                        '_', ' '
                    )
                    ELSE TRIM(SUBSTRING(TRIM(line_name), LENGTH(SUBSTRING_INDEX(TRIM(line_name), ' ', 1)) + 2))
                END AS line_name";
    }

    public function productionDataReportData_16092026($arg){
        $fromdate = !empty($arg['fromdate']) ? $arg['fromdate'] : '';
        $todate = !empty($arg['todate']) ? $arg['todate'] : '';
        $line_id = !empty($arg['line_id']) ? $arg['line_id'] : '';
        $searchValue = !empty($arg['searchValue']) ? $arg['searchValue'] : '';
        $orderColumn = !empty($arg['orderColumn']) ? $arg['orderColumn'] : 'loss_start_time';
        $orderDir = strtoupper(!empty($arg['orderDir']) ? $arg['orderDir'] : 'ASC') === 'DESC' ? 'DESC' : 'ASC';
        $isLimit = !empty($arg['is_limit']);
        $rowperpage = intval($arg['rowperpage'] ?? 10);
        $start = intval($arg['start'] ?? 0);
        $isTotal = !empty($arg['is_total']);

        /*
         * Same query logic as provided SQL.
         * Filters only (do not change LEAD / break math):
         * - CTE: fromdate + line_id
         * - Outer: todate + search (must NOT be in CTE — would change LEAD gaps)
         * - Outer: pagination / count
         */
        $baseWhere = "WHERE 1=1";
        if (!empty($fromdate)) {
            $fromdate = $this->db->escape_str($fromdate);
            // $baseWhere .= " AND customer_label_created_at >= '{$fromdate} 00:00:00'";
            $baseWhere .= " AND customer_label_created_at BETWEEN '{$fromdate} 00:00:00' AND '{$todate} 23:59:59'";
        }
        if (!empty($line_id)) {
            $line_id = $this->db->escape_str($line_id);
            $baseWhere .= " AND line_name = '" . $line_id . "'";
        }

        $outerFilter = "";
        if (!empty($todate)) {
            $todate = $this->db->escape_str($todate);
            $outerFilter .= " AND ld.loss_start_time BETWEEN '{$fromdate} 00:00:00' AND '{$todate} 23:59:59'";
        }
        if (!empty($searchValue)) {
            $searchValueEscaped = $this->db->escape_like_str($searchValue);
            $outerFilter .= " AND (
                ld.section LIKE '%{$searchValueEscaped}%'
                OR ld.line_name LIKE '%{$searchValueEscaped}%'
                OR ld.model LIKE '%{$searchValueEscaped}%'
                OR ld.cus_shift LIKE '%{$searchValueEscaped}%'
                OR ld.customer_label LIKE '%{$searchValueEscaped}%'
            )";
        }

        $allowedOrder = [
            'Production_date', 'cus_shift', 'section', 'line_name', 'model',
            'loss_start_time', 'loss_end_time', 'loss_time', 'total_loss_time'
        ];
        if (!in_array($orderColumn, $allowedOrder, true)) {
            $orderColumn = 'loss_start_time';
        }
        // Query alias is loss_time; map old DataTable key if still sent
        if ($orderColumn === 'total_loss_time') {
            $orderColumn = 'loss_time';
        }

        $limit = '';
        if ($isLimit) {
            $rowperpage = $rowperpage > 0 ? $rowperpage : 10;
            $limit = " LIMIT {$start}, {$rowperpage}";
        }

        $idSelect = $isTotal ? "" : "id,";
        $idLossSelect = $isTotal ? "" : "id,";
        $sectionLineSelect = $this->getPiclSectionLineNameSelect();

        $sql = "
            WITH scan_data AS
            (
                SELECT
                    {$idSelect}
                    cus_shift,
                    line_id,
                    {$sectionLineSelect},
                    wip_label_mould_name AS model,
                    customer_label_customer_label AS customer_label,
                    customer_label_created_at AS scan_time,

                    CASE
                        WHEN cus_shift = 'B' AND HOUR(customer_label_created_at) < 9
                            THEN DATE_SUB(DATE(customer_label_created_at), INTERVAL 1 DAY)
                        ELSE DATE(customer_label_created_at)
                    END AS shift_instance_date,

                    LEAD(customer_label_created_at) OVER (
                        PARTITION BY line_id
                        ORDER BY customer_label_created_at, customer_label_customer_label
                    ) AS next_scan_time,

                    LEAD(cus_shift) OVER (
                        PARTITION BY line_id
                        ORDER BY customer_label_created_at, customer_label_customer_label
                    ) AS next_cus_shift,

                    LEAD(
                        CASE
                            WHEN cus_shift = 'B' AND HOUR(customer_label_created_at) < 9
                                THEN DATE_SUB(DATE(customer_label_created_at), INTERVAL 1 DAY)
                            ELSE DATE(customer_label_created_at)
                        END
                    ) OVER (
                        PARTITION BY line_id
                        ORDER BY customer_label_created_at, customer_label_customer_label
                    ) AS next_shift_instance_date

                FROM dfos_picl.data_model_1
                {$baseWhere}
            ),

            loss_data AS
            (
                SELECT
                    {$idLossSelect}
                    shift_instance_date AS Production_date,
                    cus_shift,
                    section,
                    line_name,
                    model,
                    customer_label,
                    scan_time AS loss_start_time,
                    next_scan_time AS loss_end_time,

                    TIMEDIFF(
                        COALESCE(next_scan_time, DATE_ADD(NOW(), INTERVAL 330 MINUTE)),
                        scan_time
                    ) AS total_loss_time,

                    TIMESTAMPDIFF(
                        SECOND,
                        scan_time,
                        COALESCE(next_scan_time, DATE_ADD(NOW(), INTERVAL 330 MINUTE))
                    ) AS loss_seconds,

                    CASE
                        WHEN next_scan_time IS NOT NULL
                            AND (cus_shift != next_cus_shift OR shift_instance_date != next_shift_instance_date)
                        THEN 1 ELSE 0
                    END AS is_shift_change

                FROM scan_data
            ),

            break_windows AS
            (
                SELECT
                    line_name AS bw_line_name,
                    shift_name AS bw_shift_name,
                    DATE(shift_date) AS bw_shift_date,
                    TIMESTAMP(DATE(shift_date), break_start_time) AS break_start_dt,
                    CASE
                        WHEN break_end_time >= break_start_time
                        THEN TIMESTAMP(DATE(shift_date), break_end_time)
                        ELSE TIMESTAMP(DATE_ADD(DATE(shift_date), INTERVAL 1 DAY), break_end_time)
                    END AS break_end_dt
                FROM dfos_picl.picl_shift_timing
                WHERE break_start_time IS NOT NULL AND break_start_time <> '00:00:00'
                  AND break_end_time   IS NOT NULL AND break_end_time   <> '00:00:00'

                UNION ALL

                SELECT
                    line_name,
                    shift_name,
                    DATE(shift_date),
                    TIMESTAMP(DATE(shift_date), ot_break_start_time),
                    CASE
                        WHEN ot_break_end_time >= ot_break_start_time
                        THEN TIMESTAMP(DATE(shift_date), ot_break_end_time)
                        ELSE TIMESTAMP(DATE_ADD(DATE(shift_date), INTERVAL 1 DAY), ot_break_end_time)
                    END
                FROM dfos_picl.picl_shift_timing
                WHERE ot_break_start_time IS NOT NULL AND ot_break_start_time <> '00:00:00'
                  AND ot_break_end_time   IS NOT NULL AND ot_break_end_time   <> '00:00:00'
            )

            SELECT
            " . ($isTotal ? "COUNT(*) AS total" : "
                ld.id,
                ld.Production_date,
                ld.cus_shift,
                ld.section,
                ld.line_name,
                ld.model,
                ld.loss_start_time,
                ld.loss_end_time,
                SEC_TO_TIME(GREATEST(0, ld.loss_seconds - COALESCE(bw.overlap_seconds, 0))) AS loss_time
            ") . "
            FROM loss_data ld

            LEFT JOIN LATERAL
            (
                SELECT SUM(
                    GREATEST(0,
                        TIMESTAMPDIFF(
                            SECOND,
                            GREATEST(ld.loss_start_time, bw.break_start_dt),
                            LEAST(
                                COALESCE(ld.loss_end_time, DATE_ADD(NOW(), INTERVAL 330 MINUTE)),
                                bw.break_end_dt
                            )
                        )
                    )
                ) AS overlap_seconds
                FROM break_windows bw
                WHERE bw.bw_line_name = CONCAT(ld.section, ' ', ld.line_name)
                  AND bw.bw_shift_name = CONCAT('Shift-', ld.cus_shift)
                  AND bw.bw_shift_date = ld.Production_date
                  AND bw.break_start_dt < COALESCE(ld.loss_end_time, DATE_ADD(NOW(), INTERVAL 330 MINUTE))
                  AND bw.break_end_dt   > ld.loss_start_time
            ) bw ON TRUE

            WHERE ld.loss_seconds > 300
              AND ld.is_shift_change = 0
              AND (ld.loss_seconds - COALESCE(bw.overlap_seconds, 0)) > 300
              {$outerFilter}
            " . ($isTotal ? "" : "ORDER BY {$orderColumn} {$orderDir}{$limit}");

        $res = $this->db->query($sql);

        if ($isTotal) {
            $row = $res->row();
            return $row ? intval($row->total) : 0;
        }

        $result = $res->num_rows() > 0 ? $res->result() : [];

        $data = [];
        foreach ($result as $key => $value) {
            // loss_type: 0 = Assembly
            $loss_data = $this->SitefunctionIot->get_data_by_id("downtime_losses_reason", "downtime_id", $value->id, "*", array('deleted_at' => null, 'loss_type' => 0), "", "", "", "row");

            $value->loss_category = $loss_data ? $loss_data->loss_category : "";
            $value->loss_reason = $loss_data ? $loss_data->loss_reason : "";
            $value->department = $loss_data ? $loss_data->department : "";
            $value->remarks = $loss_data ? $loss_data->remark : "";

            $data[$key] = $value;
        }
        return $data;
    }
    // end

    // @Nilesh@07082026## - picl winding line tracebility report
    public function windingLineTracebilityReportData_16092026($arg){
        $fromdate = !empty($arg['fromdate']) ? $arg['fromdate'] : '';
        $todate = !empty($arg['todate']) ? $arg['todate'] : '';
        $line_id = !empty($arg['line_id']) ? $arg['line_id'] : '';
        $searchValue = !empty($arg['searchValue']) ? $arg['searchValue'] : '';
        $orderColumn = !empty($arg['orderColumn']) ? $arg['orderColumn'] : 'loss_start_time';
        $orderDir = strtoupper(!empty($arg['orderDir']) ? $arg['orderDir'] : 'ASC') === 'DESC' ? 'DESC' : 'ASC';
        $isLimit = !empty($arg['is_limit']);
        $rowperpage = intval($arg['rowperpage'] ?? 10);
        $start = intval($arg['start'] ?? 0);
        $isTotal = !empty($arg['is_total']);

        /*
         * Filters only (do not change LEAD / break math):
         * - CTE: fromdate/todate + line_id
         * - Outer: search + pagination / count
         */
        $baseWhere = "WHERE 1=1";
        if (!empty($fromdate) && !empty($todate)) {
            $fromdate = $this->db->escape_str($fromdate);
            $todate = $this->db->escape_str($todate);
            $baseWhere .= " AND customer_label_created_at BETWEEN '{$fromdate} 00:00:00' AND '{$todate} 23:59:59'";
        } elseif (!empty($fromdate)) {
            $fromdate = $this->db->escape_str($fromdate);
            $baseWhere .= " AND customer_label_created_at >= '{$fromdate} 00:00:00'";
        }
        if (!empty($line_id)) {
            $line_id = $this->db->escape_str($line_id);
            $baseWhere .= " AND line_name = '" . $line_id . "'";
        }

        $outerFilter = "";
        if (!empty($searchValue)) {
            $searchValueEscaped = $this->db->escape_like_str($searchValue);
            $outerFilter .= " AND (
                ld.line_name LIKE '%{$searchValueEscaped}%'
                OR ld.model LIKE '%{$searchValueEscaped}%'
                OR ld.cus_shift LIKE '%{$searchValueEscaped}%'
            )";
        }

        $allowedOrder = [
            'Production_date', 'cus_shift', 'line_name', 'model',
            'loss_start_time', 'loss_end_time', 'loss_time'
        ];
        if (!in_array($orderColumn, $allowedOrder, true)) {
            $orderColumn = 'loss_start_time';
        }

        $limit = '';
        if ($isLimit) {
            $rowperpage = $rowperpage > 0 ? $rowperpage : 10;
            $limit = " LIMIT {$start}, {$rowperpage}";
        }

        $idSelect = $isTotal ? "" : "id,";
        $idLossSelect = $isTotal ? "" : "sd.id,";

        $sql = "
            WITH scan_data AS
            (
                SELECT
                    {$idSelect}
                    cus_shift,
                    line AS line_id,
                    line_name,
                    winding_wip_label_mould_name AS model,
                    Laser_wip AS customer_label,
                    customer_label_created_at AS scan_time,

                    CASE
                        WHEN cus_shift = 'B' AND HOUR(customer_label_created_at) < 9
                            THEN DATE_SUB(DATE(customer_label_created_at), INTERVAL 1 DAY)
                        ELSE DATE(customer_label_created_at)
                    END AS shift_instance_date,

                    LEAD(customer_label_created_at) OVER (
                        PARTITION BY line
                        ORDER BY customer_label_created_at, Laser_wip
                    ) AS next_scan_time,

                    LEAD(cus_shift) OVER (
                        PARTITION BY line
                        ORDER BY customer_label_created_at, Laser_wip
                    ) AS next_cus_shift,

                    LEAD(
                        CASE
                            WHEN cus_shift = 'B' AND HOUR(customer_label_created_at) < 9
                                THEN DATE_SUB(DATE(customer_label_created_at), INTERVAL 1 DAY)
                            ELSE DATE(customer_label_created_at)
                        END
                    ) OVER (
                        PARTITION BY line
                        ORDER BY customer_label_created_at, Laser_wip
                    ) AS next_shift_instance_date

                FROM dfos_picl.winding_line_tracebility
                {$baseWhere}
            ),

            shift_bounds AS
            (
                SELECT
                    line_name AS sb_line_name,
                    shift_name AS sb_shift_name,
                    DATE(shift_date) AS sb_shift_date,
                    MAX(
                        CASE
                            WHEN overtime_start_time = '00:00:00' OR overtime_end_time = '00:00:00'
                            THEN
                                CASE
                                    WHEN working_end_time >= working_start_time
                                    THEN TIMESTAMP(DATE(shift_date), working_end_time)
                                    ELSE TIMESTAMP(DATE_ADD(DATE(shift_date), INTERVAL 1 DAY), working_end_time)
                                END
                            ELSE
                                CASE
                                    WHEN overtime_end_time >= working_start_time
                                    THEN TIMESTAMP(DATE(shift_date), overtime_end_time)
                                    ELSE TIMESTAMP(DATE_ADD(DATE(shift_date), INTERVAL 1 DAY), overtime_end_time)
                                END
                        END
                    ) AS effective_shift_end_dt
                FROM dfos_picl.picl_shift_timing_winding
                GROUP BY line_name, shift_name, DATE(shift_date)
            ),

            loss_data AS
            (
                SELECT
                    {$idLossSelect}
                    sd.shift_instance_date AS Production_date,
                    sd.cus_shift,
                    sd.line_name,
                    sd.model,
                    sd.customer_label,
                    sd.scan_time AS loss_start_time,
                    sd.next_scan_time AS loss_end_time,

                    LEAST(
                        COALESCE(sd.next_scan_time, DATE_ADD(NOW(), INTERVAL 330 MINUTE)),
                        COALESCE(sb.effective_shift_end_dt, DATE_ADD(NOW(), INTERVAL 330 MINUTE))
                    ) AS effective_loss_end,

                    TIMESTAMPDIFF(
                        SECOND,
                        sd.scan_time,
                        LEAST(
                            COALESCE(sd.next_scan_time, DATE_ADD(NOW(), INTERVAL 330 MINUTE)),
                            COALESCE(sb.effective_shift_end_dt, DATE_ADD(NOW(), INTERVAL 330 MINUTE))
                        )
                    ) AS loss_seconds,

                    CASE
                        WHEN sd.next_scan_time IS NOT NULL
                             AND (sd.cus_shift != sd.next_cus_shift OR sd.shift_instance_date != sd.next_shift_instance_date)
                        THEN 1 ELSE 0
                    END AS is_shift_change

                FROM scan_data sd
                LEFT JOIN shift_bounds sb
                    ON sb.sb_line_name = sd.line_name
                   AND sb.sb_shift_name = CONCAT('Shift-', sd.cus_shift)
                   AND sb.sb_shift_date = sd.shift_instance_date
            ),

            break_windows AS
            (
                SELECT
                    line_name AS bw_line_name,
                    shift_name AS bw_shift_name,
                    DATE(shift_date) AS bw_shift_date,
                    TIMESTAMP(DATE(shift_date), break_start_time) AS break_start_dt,
                    CASE
                        WHEN break_end_time >= break_start_time
                        THEN TIMESTAMP(DATE(shift_date), break_end_time)
                        ELSE TIMESTAMP(DATE_ADD(DATE(shift_date), INTERVAL 1 DAY), break_end_time)
                    END AS break_end_dt
                FROM dfos_picl.picl_shift_timing_winding
                WHERE break_start_time IS NOT NULL AND break_start_time <> '00:00:00'
                  AND break_end_time   IS NOT NULL AND break_end_time   <> '00:00:00'

                UNION ALL

                SELECT
                    line_name,
                    shift_name,
                    DATE(shift_date),
                    TIMESTAMP(DATE(shift_date), ot_break_start_time),
                    CASE
                        WHEN ot_break_end_time >= ot_break_start_time
                        THEN TIMESTAMP(DATE(shift_date), ot_break_end_time)
                        ELSE TIMESTAMP(DATE_ADD(DATE(shift_date), INTERVAL 1 DAY), ot_break_end_time)
                    END
                FROM dfos_picl.picl_shift_timing_winding
                WHERE ot_break_start_time IS NOT NULL AND ot_break_start_time <> '00:00:00'
                  AND ot_break_end_time   IS NOT NULL AND ot_break_end_time   <> '00:00:00'
            )
            SELECT
            " . ($isTotal ? "COUNT(*) AS total" : "
                ld.id,
                DATE_FORMAT(ld.Production_date, '%Y-%m-%d') AS Production_date,
                ld.cus_shift,
                ld.line_name,
                ld.model,
                ld.loss_start_time,
                ld.loss_end_time,
                SEC_TO_TIME(GREATEST(0, ld.loss_seconds - COALESCE(bw.overlap_seconds, 0))) AS loss_time
            ") . "
            FROM loss_data ld

            LEFT JOIN LATERAL
            (
                SELECT SUM(
                    GREATEST(0,
                        TIMESTAMPDIFF(
                            SECOND,
                            GREATEST(ld.loss_start_time, bw.break_start_dt),
                            LEAST(ld.effective_loss_end, bw.break_end_dt)
                        )
                    )
                ) AS overlap_seconds
                FROM break_windows bw
                WHERE bw.bw_line_name = ld.line_name
                  AND bw.bw_shift_name = CONCAT('Shift-', ld.cus_shift)
                  AND bw.bw_shift_date = ld.Production_date
                  AND bw.break_start_dt < ld.effective_loss_end
                  AND bw.break_end_dt   > ld.loss_start_time
            ) bw ON TRUE
            WHERE ld.loss_seconds > 300
              AND ld.is_shift_change = 0
              AND (ld.loss_seconds - COALESCE(bw.overlap_seconds, 0)) > 300
              {$outerFilter}
            " . ($isTotal ? "" : "ORDER BY {$orderColumn} {$orderDir}{$limit}");

        $res = $this->db->query($sql);

        if ($isTotal) {
            $row = $res->row();
            return $row ? intval($row->total) : 0;
        }

        $result = $res->num_rows() > 0 ? $res->result() : [];

        $data = [];
        foreach ($result as $key => $value) {
            // loss_type: 1 = Winding
            $loss_data = $this->SitefunctionIot->get_data_by_id("downtime_losses_reason", "downtime_id", $value->id, "*", array('deleted_at' => null, 'loss_type' => 1), "", "", "", "row");

            $value->loss_category = $loss_data ? $loss_data->loss_category : "";
            $value->loss_reason = $loss_data ? $loss_data->loss_reason : "";
            $value->department = $loss_data ? $loss_data->department : "";
            $value->remarks = $loss_data ? $loss_data->remark : "";

            $data[$key] = $value;
        }
        return $data;
    }
    // end

    // @Nilesh@16092026## - picl production data report query update
    public function productionDataReportData($arg){
        $fromdate = !empty($arg['fromdate']) ? $arg['fromdate'] : '';
        $todate = !empty($arg['todate']) ? $arg['todate'] : '';
        $line_id = !empty($arg['line_id']) ? $arg['line_id'] : '';
        $searchValue = !empty($arg['searchValue']) ? $arg['searchValue'] : '';
        $orderColumn = !empty($arg['orderColumn']) ? $arg['orderColumn'] : 'loss_start_time';
        $orderDir = strtoupper(!empty($arg['orderDir']) ? $arg['orderDir'] : 'ASC') === 'DESC' ? 'DESC' : 'ASC';
        $isLimit = !empty($arg['is_limit']);
        $rowperpage = intval($arg['rowperpage'] ?? 10);
        $start = intval($arg['start'] ?? 0);
        $isTotal = !empty($arg['is_total']);

        /*
         * Same query logic as provided SQL.
         * Filters only:
         * - CTE: fromdate/todate + line_id
         * - Outer: loss_start_time date range + search
         * - Outer: pagination / count
         * id is kept for downtime_losses_reason edit workflow.
         */
        $baseWhere = "WHERE 1=1";
        if (!empty($fromdate)) {
            $fromdate = $this->db->escape_str($fromdate);
            // $baseWhere .= " AND customer_label_created_at >= '{$fromdate} 00:00:00'";
            $baseWhere .= " AND customer_label_created_at BETWEEN '{$fromdate} 00:00:00' AND '{$todate} 23:59:59'";
        }
        if (!empty($line_id)) {
            $baseWhere .= $this->piclAssemblyLineNameFilter($line_id);
        }

        $outerFilter = "";
        if (!empty($todate)) {
            $todate = $this->db->escape_str($todate);
            $outerFilter .= " AND ld.loss_start_time BETWEEN '{$fromdate} 00:00:00' AND '{$todate} 23:59:59'";
        }
        if (!empty($searchValue)) {
            $searchValueEscaped = $this->db->escape_like_str($searchValue);
            $outerFilter .= " AND (
                ld.section LIKE '%{$searchValueEscaped}%'
                OR ld.line_name LIKE '%{$searchValueEscaped}%'
                OR ld.model LIKE '%{$searchValueEscaped}%'
                OR ld.cus_shift LIKE '%{$searchValueEscaped}%'
                OR ld.customer_label LIKE '%{$searchValueEscaped}%'
            )";
        }

        $allowedOrder = [
            'Production_date', 'cus_shift', 'section', 'line_name', 'model',
            'loss_start_time', 'loss_end_time', 'loss_time', 'total_loss_time'
        ];
        if (!in_array($orderColumn, $allowedOrder, true)) {
            $orderColumn = 'loss_start_time';
        }
        // Query alias is loss_time; map old DataTable key if still sent
        if ($orderColumn === 'total_loss_time') {
            $orderColumn = 'loss_time';
        }

        $limit = '';
        if ($isLimit) {
            $rowperpage = $rowperpage > 0 ? $rowperpage : 10;
            $limit = " LIMIT {$start}, {$rowperpage}";
        }

        $selectList = $isTotal ? "COUNT(*) AS total" : "ld.id,
                DATE_FORMAT(ld.Production_date, '%Y-%m-%d %H:%i:%s') AS Production_date,
                ld.cus_shift,
                ld.section,
                ld.line_name,
                ld.model,
                DATE_FORMAT(ld.loss_start_time, '%Y-%m-%d %H:%i:%s') AS loss_start_time,
                CASE
                    WHEN ld.is_open = 1 THEN NULL
                    ELSE DATE_FORMAT(ld.loss_end_time, '%Y-%m-%d %H:%i:%s')
                END AS loss_end_time,
                CAST(SEC_TO_TIME(GREATEST(0, ld.loss_seconds - COALESCE(bw.overlap_seconds, 0))) AS CHAR) AS loss_time";
        $orderSql = $isTotal ? "" : "ORDER BY {$orderColumn} {$orderDir}{$limit}";

        $sql = <<<SQL
            WITH shift_timing_dedup AS
            (
                SELECT *
                FROM (
                    SELECT
                        t.*,
                        ROW_NUMBER() OVER (
                            PARTITION BY line_name, shift_name, shift_date
                            ORDER BY updated_at DESC, id DESC
                        ) AS rn
                    FROM dfos_picl.picl_shift_timing t
                ) x
                WHERE rn = 1
            ),

            shift_start_lookup AS
            (
                SELECT line_name, shift_name, working_start_time
                FROM (
                    SELECT
                        line_name, shift_name, working_start_time,
                        ROW_NUMBER() OVER (
                            PARTITION BY line_name, shift_name
                            ORDER BY shift_date DESC
                        ) AS rn
                    FROM shift_timing_dedup
                ) t
                WHERE rn = 1
            ),

            scan_data_dedup AS
            (
                SELECT
                    SUBSTRING_INDEX(GROUP_CONCAT(id ORDER BY customer_label_created_at ASC, id ASC), ',', 1) AS id,
                    line_id,
                    customer_label_customer_label AS customer_label,
                    MIN(customer_label_created_at) AS scan_time,
                    ANY_VALUE(cus_shift) AS cus_shift,
                    ANY_VALUE(line_name) AS raw_line_name,
                    ANY_VALUE(wip_label_mould_name) AS model
                FROM dfos_picl.data_model_1
                {$baseWhere}
                GROUP BY line_id, customer_label_customer_label
            ),

            /* When cus_shift is blank/NULL, infer A (09:00-21:00) / B (21:00-09:00)
               from scan time-of-day so the row can join shift windows and close.
               A real non-blank cus_shift from source data always takes priority. */
            scan_data_raw AS
            (
                SELECT
                    id,
                    COALESCE(
                        NULLIF(TRIM(cus_shift), ''),
                        CASE
                            WHEN TIME(scan_time) >= '09:00:00' AND TIME(scan_time) < '21:00:00' THEN 'A'
                            ELSE 'B'
                        END
                    ) AS cus_shift,
                    line_id,
                    CASE
                        WHEN raw_line_name LIKE '%\\_%' ESCAPE '\\\\'
                            THEN SUBSTRING_INDEX(raw_line_name, '_', 1)
                        ELSE SUBSTRING_INDEX(raw_line_name, ' ', 1)
                    END AS section,
                    CASE
                        WHEN raw_line_name LIKE '%\\_%' ESCAPE '\\\\'
                            THEN REPLACE(
                                    SUBSTRING(raw_line_name, LENGTH(SUBSTRING_INDEX(raw_line_name, '_', 1)) + 2),
                                    '_', ' '
                                 )
                            ELSE SUBSTRING(raw_line_name, LENGTH(SUBSTRING_INDEX(raw_line_name, ' ', 1)) + 2)
                    END AS line_name,
                    model,
                    customer_label,
                    scan_time
                FROM scan_data_dedup
            ),

            scan_data AS
            (
                SELECT
                    sdr.id,
                    sdr.cus_shift,
                    sdr.line_id,
                    sdr.section,
                    sdr.line_name,
                    sdr.model,
                    sdr.customer_label,
                    sdr.scan_time,

                    CASE
                        WHEN swl.working_start_time IS NOT NULL
                             AND TIME(sdr.scan_time) < swl.working_start_time
                            THEN DATE_SUB(DATE(sdr.scan_time), INTERVAL 1 DAY)
                        ELSE DATE(sdr.scan_time)
                    END AS shift_instance_date,

                    LEAD(sdr.scan_time) OVER w AS next_scan_time,
                    LEAD(sdr.cus_shift) OVER w AS next_cus_shift,
                    LEAD(
                        CASE
                            WHEN swl.working_start_time IS NOT NULL
                                 AND TIME(sdr.scan_time) < swl.working_start_time
                                THEN DATE_SUB(DATE(sdr.scan_time), INTERVAL 1 DAY)
                            ELSE DATE(sdr.scan_time)
                        END
                    ) OVER w AS next_shift_instance_date

                FROM scan_data_raw sdr
                LEFT JOIN shift_start_lookup swl
                    ON swl.line_name  = CONCAT(sdr.section, ' ', sdr.line_name)
                   AND swl.shift_name = CONCAT('Shift-', sdr.cus_shift)
                WINDOW w AS (
                    PARTITION BY sdr.line_id
                    ORDER BY sdr.scan_time, sdr.customer_label
                )
            ),

            shift_windows AS
            (
                SELECT
                    line_name AS sw_line_name,
                    shift_name AS sw_shift_name,
                    DATE(shift_date) AS sw_shift_date,
                    COALESCE(NULLIF(overtime_end_time, '00:00:00'), working_end_time) AS sw_end_time_raw,
                    working_start_time AS sw_start_time
                FROM shift_timing_dedup
            ),

            shift_windows_final AS
            (
                SELECT
                    sw_line_name, sw_shift_name, sw_shift_date,
                    CASE
                        WHEN sw_end_time_raw >= sw_start_time
                        THEN TIMESTAMP(sw_shift_date, sw_end_time_raw)
                        ELSE TIMESTAMP(DATE_ADD(sw_shift_date, INTERVAL 1 DAY), sw_end_time_raw)
                    END AS shift_end_dt
                FROM shift_windows
                WHERE sw_end_time_raw IS NOT NULL
            ),

            scan_data_with_shift_end AS
            (
                SELECT
                    sd.*,
                    COALESCE(
                        sw.shift_end_dt,
                        CASE
                            WHEN sd.cus_shift = 'A' THEN TIMESTAMP(sd.shift_instance_date, '21:00:00')
                            WHEN sd.cus_shift = 'B' THEN TIMESTAMP(DATE_ADD(sd.shift_instance_date, INTERVAL 1 DAY), '09:00:00')
                            ELSE NULL
                        END
                    ) AS effective_shift_end_dt
                FROM scan_data sd
                LEFT JOIN shift_windows_final sw
                    ON sw.sw_line_name  = CONCAT(sd.section, ' ', sd.line_name)
                   AND sw.sw_shift_name = CONCAT('Shift-', sd.cus_shift)
                   AND sw.sw_shift_date = sd.shift_instance_date
            ),

            loss_data AS
            (
                SELECT
                    sd.id,
                    sd.shift_instance_date AS Production_date,
                    sd.cus_shift, sd.section, sd.line_name, sd.model, sd.customer_label,
                    sd.scan_time AS loss_start_time,

                    CASE
                        WHEN sd.next_scan_time IS NOT NULL
                             AND sd.cus_shift = sd.next_cus_shift
                             AND sd.shift_instance_date = sd.next_shift_instance_date
                        THEN sd.next_scan_time
                        ELSE LEAST(
                                DATE_ADD(NOW(), INTERVAL 330 MINUTE),
                                COALESCE(sd.effective_shift_end_dt, DATE_ADD(NOW(), INTERVAL 330 MINUTE))
                             )
                    END AS loss_end_time,

                    CASE
                        WHEN sd.next_scan_time IS NOT NULL
                             AND sd.cus_shift = sd.next_cus_shift
                             AND sd.shift_instance_date = sd.next_shift_instance_date
                        THEN TIMESTAMPDIFF(SECOND, sd.scan_time, sd.next_scan_time)
                        ELSE TIMESTAMPDIFF(
                                SECOND, sd.scan_time,
                                LEAST(
                                    DATE_ADD(NOW(), INTERVAL 330 MINUTE),
                                    COALESCE(sd.effective_shift_end_dt, DATE_ADD(NOW(), INTERVAL 330 MINUTE))
                                )
                             )
                    END AS loss_seconds,

                    CASE
                        WHEN sd.next_scan_time IS NOT NULL
                             AND sd.cus_shift = sd.next_cus_shift
                             AND sd.shift_instance_date = sd.next_shift_instance_date
                        THEN 0
                        WHEN sd.effective_shift_end_dt IS NULL
                        THEN 1
                        WHEN DATE_ADD(NOW(), INTERVAL 330 MINUTE) < sd.effective_shift_end_dt
                        THEN 1
                        ELSE 0
                    END AS is_open

                FROM scan_data_with_shift_end sd
            ),

            /* All submitted breaks for a line/shift/date, not only the
               latest deduped row. DISTINCT avoids counting the same window twice. */
            break_windows AS
            (
                SELECT DISTINCT
                    line_name AS bw_line_name, shift_name AS bw_shift_name, DATE(shift_date) AS bw_shift_date,
                    TIMESTAMP(DATE(shift_date), break_start_time) AS break_start_dt,
                    CASE
                        WHEN break_end_time >= break_start_time THEN TIMESTAMP(DATE(shift_date), break_end_time)
                        ELSE TIMESTAMP(DATE_ADD(DATE(shift_date), INTERVAL 1 DAY), break_end_time)
                    END AS break_end_dt
                FROM dfos_picl.picl_shift_timing
                WHERE break_start_time IS NOT NULL AND break_start_time <> '00:00:00'
                  AND break_end_time   IS NOT NULL AND break_end_time   <> '00:00:00'
                UNION
                SELECT DISTINCT
                    line_name, shift_name, DATE(shift_date),
                    TIMESTAMP(DATE(shift_date), ot_break_start_time),
                    CASE
                        WHEN ot_break_end_time >= ot_break_start_time THEN TIMESTAMP(DATE(shift_date), ot_break_end_time)
                        ELSE TIMESTAMP(DATE_ADD(DATE(shift_date), INTERVAL 1 DAY), ot_break_end_time)
                    END
                FROM dfos_picl.picl_shift_timing
                WHERE ot_break_start_time IS NOT NULL AND ot_break_start_time <> '00:00:00'
                  AND ot_break_end_time   IS NOT NULL AND ot_break_end_time   <> '00:00:00'
            )

            SELECT
            {$selectList}
            FROM loss_data ld

            LEFT JOIN LATERAL
            (
                SELECT SUM(
                    GREATEST(0, TIMESTAMPDIFF(SECOND,
                        GREATEST(ld.loss_start_time, bw.break_start_dt),
                        LEAST(ld.loss_end_time, bw.break_end_dt)))
                ) AS overlap_seconds
                FROM break_windows bw
                WHERE bw.bw_line_name  = CONCAT(ld.section, ' ', ld.line_name)
                  AND bw.bw_shift_name = CONCAT('Shift-', ld.cus_shift)
                  AND bw.bw_shift_date = ld.Production_date
                  AND bw.break_start_dt < ld.loss_end_time
                  AND bw.break_end_dt   > ld.loss_start_time
            ) bw ON TRUE

            WHERE ld.loss_seconds > 300
              AND (ld.loss_seconds - COALESCE(bw.overlap_seconds, 0)) > 300
              {$outerFilter}
            {$orderSql}
SQL;

        $res = $this->db->query($sql);

        if ($isTotal) {
            $row = $res->row();
            return $row ? intval($row->total) : 0;
        }

        $result = $res->num_rows() > 0 ? $res->result() : [];

        $data = [];
        foreach ($result as $key => $value) {
            // loss_type: 0 = Assembly
            $loss_data = $this->SitefunctionIot->get_data_by_id("downtime_losses_reason", "downtime_id", $value->id, "*", array('deleted_at' => null, 'loss_type' => 0), "", "", "", "row");

            $value->loss_category = $loss_data ? $loss_data->loss_category : "";
            $value->loss_reason = $loss_data ? $loss_data->loss_reason : "";
            $value->department = $loss_data ? $loss_data->department : "";
            $value->remarks = $loss_data ? $loss_data->remark : "";

            $data[$key] = $value;
        }
        return $data;
    }
    // @Nilesh@16092026## - picl production data report query update 

    public function windingLineTracebilityReportData($arg){
        $fromdate = !empty($arg['fromdate']) ? $arg['fromdate'] : '';
        $todate = !empty($arg['todate']) ? $arg['todate'] : '';
        $line_id = !empty($arg['line_id']) ? $arg['line_id'] : '';
        $searchValue = !empty($arg['searchValue']) ? $arg['searchValue'] : '';
        $orderColumn = !empty($arg['orderColumn']) ? $arg['orderColumn'] : 'loss_start_time';
        $orderDir = strtoupper(!empty($arg['orderDir']) ? $arg['orderDir'] : 'ASC') === 'DESC' ? 'DESC' : 'ASC';
        $isLimit = !empty($arg['is_limit']);
        $rowperpage = intval($arg['rowperpage'] ?? 10);
        $start = intval($arg['start'] ?? 0);
        $isTotal = !empty($arg['is_total']);

        /*
         * Same query logic as provided SQL.
         * Filters only:
         * - CTE: fromdate/todate + line_id
         * - Outer: search + pagination / count
         * id is kept for downtime_losses_reason edit workflow.
         */
        $baseWhere = "WHERE 1=1";
        if (!empty($fromdate) && !empty($todate)) {
            $fromdate = $this->db->escape_str($fromdate);
            $todate = $this->db->escape_str($todate);
            $baseWhere .= " AND customer_label_created_at BETWEEN '{$fromdate} 00:00:00' AND '{$todate} 23:59:59'";
        } elseif (!empty($fromdate)) {
            $fromdate = $this->db->escape_str($fromdate);
            $baseWhere .= " AND customer_label_created_at >= '{$fromdate} 00:00:00'";
        }
        if (!empty($line_id)) {
            $line_id = $this->db->escape_str($line_id);
            $baseWhere .= " AND line_name = '" . $line_id . "'";
        }

        $outerFilter = "";
        if (!empty($searchValue)) {
            $searchValueEscaped = $this->db->escape_like_str($searchValue);
            $outerFilter .= " AND (
                ld.line_name LIKE '%{$searchValueEscaped}%'
                OR ld.model LIKE '%{$searchValueEscaped}%'
                OR ld.cus_shift LIKE '%{$searchValueEscaped}%'
            )";
        }

        $allowedOrder = [
            'Production_date', 'cus_shift', 'line_name', 'model',
            'loss_start_time', 'loss_end_time', 'loss_time'
        ];
        if (!in_array($orderColumn, $allowedOrder, true)) {
            $orderColumn = 'loss_start_time';
        }

        $limit = '';
        if ($isLimit) {
            $rowperpage = $rowperpage > 0 ? $rowperpage : 10;
            $limit = " LIMIT {$start}, {$rowperpage}";
        }

        $sql = "
            WITH shift_timing_dedup AS
            (
                SELECT *
                FROM (
                    SELECT
                        t.*,
                        ROW_NUMBER() OVER (
                            PARTITION BY line_name, shift_name, shift_date
                            ORDER BY updated_at DESC, id DESC
                        ) AS rn
                    FROM dfos_picl.picl_shift_timing_winding t
                ) x
                WHERE rn = 1
            ),

            shift_start_lookup AS
            (
                SELECT line_name, shift_name, working_start_time
                FROM (
                    SELECT
                        line_name, shift_name, working_start_time,
                        ROW_NUMBER() OVER (
                            PARTITION BY line_name, shift_name
                            ORDER BY shift_date DESC
                        ) AS rn
                    FROM shift_timing_dedup
                ) t
                WHERE rn = 1
            ),

            scan_data_dedup AS
            (
                SELECT
                    SUBSTRING_INDEX(GROUP_CONCAT(id ORDER BY customer_label_created_at ASC, id ASC), ',', 1) AS id,
                    line AS line_id,
                    Laser_wip AS customer_label,
                    MIN(customer_label_created_at) AS scan_time,
                    ANY_VALUE(cus_shift) AS cus_shift,
                    ANY_VALUE(line_name) AS line_name,
                    ANY_VALUE(winding_wip_label_mould_name) AS model
                FROM dfos_picl.winding_line_tracebility
                {$baseWhere}
                GROUP BY line, Laser_wip
            ),

            /* When cus_shift is blank/NULL, infer A (09:00-21:00) / B (21:00-09:00)
               from scan time-of-day so the row can join shift windows and close.
               A real non-blank cus_shift from source data always takes priority. */
            scan_data_backfilled AS
            (
                SELECT
                    id,
                    line_id,
                    customer_label,
                    scan_time,
                    COALESCE(
                        NULLIF(TRIM(cus_shift), ''),
                        CASE
                            WHEN TIME(scan_time) >= '09:00:00' AND TIME(scan_time) < '21:00:00' THEN 'A'
                            ELSE 'B'
                        END
                    ) AS cus_shift,
                    line_name,
                    model
                FROM scan_data_dedup
            ),

            scan_data AS
            (
                SELECT
                    sd.id,
                    sd.cus_shift,
                    sd.line_id,
                    sd.line_name,
                    sd.model,
                    sd.customer_label,
                    sd.scan_time,

                    CASE
                        WHEN swl.working_start_time IS NOT NULL
                             AND TIME(sd.scan_time) < swl.working_start_time
                            THEN DATE_SUB(DATE(sd.scan_time), INTERVAL 1 DAY)
                        ELSE DATE(sd.scan_time)
                    END AS shift_instance_date,

                    LEAD(sd.scan_time) OVER w AS next_scan_time,
                    LEAD(sd.cus_shift) OVER w AS next_cus_shift,

                    LEAD(
                        CASE
                            WHEN swl.working_start_time IS NOT NULL
                                 AND TIME(sd.scan_time) < swl.working_start_time
                                THEN DATE_SUB(DATE(sd.scan_time), INTERVAL 1 DAY)
                            ELSE DATE(sd.scan_time)
                        END
                    ) OVER w AS next_shift_instance_date

                FROM scan_data_backfilled sd
                LEFT JOIN shift_start_lookup swl
                    ON swl.line_name  = sd.line_name
                   AND swl.shift_name = CONCAT('Shift-', sd.cus_shift)
                WINDOW w AS (
                    PARTITION BY sd.line_id
                    ORDER BY sd.scan_time, sd.customer_label
                )
            ),

            shift_bounds AS
            (
                SELECT
                    line_name AS sb_line_name,
                    shift_name AS sb_shift_name,
                    DATE(shift_date) AS sb_shift_date,
                    working_start_time AS sb_start_time,
                    COALESCE(NULLIF(overtime_end_time, '00:00:00'), working_end_time) AS sb_end_time_raw
                FROM shift_timing_dedup
            ),

            shift_bounds_final AS
            (
                SELECT
                    sb_line_name,
                    sb_shift_name,
                    sb_shift_date,
                    CASE
                        WHEN sb_end_time_raw >= sb_start_time
                        THEN TIMESTAMP(sb_shift_date, sb_end_time_raw)
                        ELSE TIMESTAMP(DATE_ADD(sb_shift_date, INTERVAL 1 DAY), sb_end_time_raw)
                    END AS effective_shift_end_dt
                FROM shift_bounds
                WHERE sb_end_time_raw IS NOT NULL
            ),

            scan_data_with_shift_end AS
            (
                SELECT
                    sd.*,
                    COALESCE(
                        sb.effective_shift_end_dt,
                        CASE
                            WHEN sd.cus_shift = 'A' THEN TIMESTAMP(sd.shift_instance_date, '21:00:00')
                            WHEN sd.cus_shift = 'B' THEN TIMESTAMP(DATE_ADD(sd.shift_instance_date, INTERVAL 1 DAY), '09:00:00')
                            ELSE NULL
                        END
                    ) AS resolved_shift_end_dt,
                    CASE
                        WHEN sd.next_scan_time IS NOT NULL
                             AND sd.cus_shift = sd.next_cus_shift
                             AND sd.shift_instance_date = sd.next_shift_instance_date
                        THEN sd.next_scan_time
                        ELSE DATE_ADD(NOW(), INTERVAL 330 MINUTE)
                    END AS raw_candidate_end_dt
                FROM scan_data sd
                LEFT JOIN shift_bounds_final sb
                    ON sb.sb_line_name  = sd.line_name
                   AND sb.sb_shift_name = CONCAT('Shift-', sd.cus_shift)
                   AND sb.sb_shift_date = sd.shift_instance_date
            ),

            /* Shift-end cap applies every time: a loss cannot end after its
               configured (or default A/B) shift end, even if the next scan
               arrived a few minutes late. */
            loss_data AS
            (
                SELECT
                    sd.id,
                    sd.shift_instance_date AS Production_date,
                    sd.cus_shift, sd.line_name, sd.model, sd.customer_label,
                    sd.scan_time AS loss_start_time,

                    LEAST(
                        sd.raw_candidate_end_dt,
                        COALESCE(sd.resolved_shift_end_dt, sd.raw_candidate_end_dt)
                    ) AS loss_end_time,

                    TIMESTAMPDIFF(
                        SECOND, sd.scan_time,
                        LEAST(
                            sd.raw_candidate_end_dt,
                            COALESCE(sd.resolved_shift_end_dt, sd.raw_candidate_end_dt)
                        )
                    ) AS loss_seconds,

                    CASE
                        WHEN sd.next_scan_time IS NOT NULL
                             AND sd.cus_shift = sd.next_cus_shift
                             AND sd.shift_instance_date = sd.next_shift_instance_date
                        THEN 0
                        WHEN sd.resolved_shift_end_dt IS NULL
                        THEN 1
                        WHEN DATE_ADD(NOW(), INTERVAL 330 MINUTE) < sd.resolved_shift_end_dt
                        THEN 1
                        ELSE 0
                    END AS is_open

                FROM scan_data_with_shift_end sd
            ),

            /* All submitted winding breaks for a line/shift/date, not only
               the latest deduped row. DISTINCT avoids counting the same window twice. */
            break_windows AS
            (
                SELECT DISTINCT
                    line_name AS bw_line_name,
                    shift_name AS bw_shift_name,
                    DATE(shift_date) AS bw_shift_date,
                    TIMESTAMP(DATE(shift_date), break_start_time) AS break_start_dt,
                    CASE
                        WHEN break_end_time >= break_start_time
                        THEN TIMESTAMP(DATE(shift_date), break_end_time)
                        ELSE TIMESTAMP(DATE_ADD(DATE(shift_date), INTERVAL 1 DAY), break_end_time)
                    END AS break_end_dt
                FROM dfos_picl.picl_shift_timing_winding
                WHERE break_start_time IS NOT NULL AND break_start_time <> '00:00:00'
                  AND break_end_time   IS NOT NULL AND break_end_time   <> '00:00:00'

                UNION

                SELECT DISTINCT
                    line_name, shift_name, DATE(shift_date),
                    TIMESTAMP(DATE(shift_date), ot_break_start_time),
                    CASE
                        WHEN ot_break_end_time >= ot_break_start_time
                        THEN TIMESTAMP(DATE(shift_date), ot_break_end_time)
                        ELSE TIMESTAMP(DATE_ADD(DATE(shift_date), INTERVAL 1 DAY), ot_break_end_time)
                    END
                FROM dfos_picl.picl_shift_timing_winding
                WHERE ot_break_start_time IS NOT NULL AND ot_break_start_time <> '00:00:00'
                  AND ot_break_end_time   IS NOT NULL AND ot_break_end_time   <> '00:00:00'
            )

            SELECT
            " . ($isTotal ? "COUNT(*) AS total" : "
                ld.id,
                DATE_FORMAT(ld.Production_date, '%Y-%m-%d') AS Production_date,
                ld.cus_shift,
                ld.line_name,
                ld.model,
                DATE_FORMAT(ld.loss_start_time, '%Y-%m-%d %H:%i:%s') AS loss_start_time,
                CASE
                    WHEN ld.is_open = 1 THEN NULL
                    ELSE DATE_FORMAT(ld.loss_end_time, '%Y-%m-%d %H:%i:%s')
                END AS loss_end_time,
                CAST(SEC_TO_TIME(GREATEST(0, ld.loss_seconds - COALESCE(bw.overlap_seconds, 0))) AS CHAR) AS loss_time
            ") . "
            FROM loss_data ld

            LEFT JOIN LATERAL
            (
                SELECT SUM(
                    GREATEST(0,
                        TIMESTAMPDIFF(
                            SECOND,
                            GREATEST(ld.loss_start_time, bw.break_start_dt),
                            LEAST(ld.loss_end_time, bw.break_end_dt)
                        )
                    )
                ) AS overlap_seconds
                FROM break_windows bw
                WHERE bw.bw_line_name  = ld.line_name
                  AND bw.bw_shift_name = CONCAT('Shift-', ld.cus_shift)
                  AND bw.bw_shift_date = ld.Production_date
                  AND bw.break_start_dt < ld.loss_end_time
                  AND bw.break_end_dt   > ld.loss_start_time
            ) bw ON TRUE

            WHERE ld.loss_seconds > 300
              AND (ld.loss_seconds - COALESCE(bw.overlap_seconds, 0)) > 300
              {$outerFilter}
            " . ($isTotal ? "" : "ORDER BY {$orderColumn} {$orderDir}{$limit}");

        $res = $this->db->query($sql);

        if ($isTotal) {
            $row = $res->row();
            return $row ? intval($row->total) : 0;
        }

        $result = $res->num_rows() > 0 ? $res->result() : [];

        $data = [];
        foreach ($result as $key => $value) {
            // loss_type: 1 = Winding
            $loss_data = $this->SitefunctionIot->get_data_by_id("downtime_losses_reason", "downtime_id", $value->id, "*", array('deleted_at' => null, 'loss_type' => 1), "", "", "", "row");

            $value->loss_category = $loss_data ? $loss_data->loss_category : "";
            $value->loss_reason = $loss_data ? $loss_data->loss_reason : "";
            $value->department = $loss_data ? $loss_data->department : "";
            $value->remarks = $loss_data ? $loss_data->remark : "";

            $data[$key] = $value;
        }
        return $data;
    }

    /**
     * @Nilesh@26112026## - BLDC loss production report data
     * BLDC loss production report.
     * Loss rows follow the provided BLDC query. scan_id is only the
     * downtime_losses_reason key (loss_type 2) and is not part of the loss math.
     */
    public function bldcLossProductionReportData($arg){
        $fromdate = is_string($arg['fromdate'] ?? '') ? $arg['fromdate'] : '';
        $todate = is_string($arg['todate'] ?? '') ? $arg['todate'] : '';
        $line_id = is_string($arg['line_id'] ?? '') ? $arg['line_id'] : '';
        $shift = is_string($arg['shift'] ?? '') ? $arg['shift'] : '';
        $searchValue = is_string($arg['searchValue'] ?? '') ? trim($arg['searchValue']) : '';
        $orderColumn = is_string($arg['orderColumn'] ?? '') ? $arg['orderColumn'] : 'loss_start_time';
        $orderDir = strtoupper(is_string($arg['orderDir'] ?? '') ? $arg['orderDir'] : 'ASC') === 'DESC' ? 'DESC' : 'ASC';
        $isLimit = !empty($arg['is_limit']);
        $rowperpage = intval($arg['rowperpage'] ?? 10);
        $start = intval($arg['start'] ?? 0);
        $isTotal = !empty($arg['is_total']);

        $filters = $this->bldcLossReportFilters($fromdate, $todate, $line_id, $shift);
        $scansSql = $this->bldcLossScansSql($filters);
        $binds = $this->bldcLossScanBinds($filters);

        $outerFilter = "";
        if ($filters['fromDate'] !== '' && $filters['toDate'] !== '') {
            $outerFilter .= " AND ld.loss_start_time BETWEEN ? AND ?";
            $binds[] = $filters['fromDate'] . ' 00:00:00';
            $binds[] = $filters['toDate'] . ' 23:59:59';
        }
        if ($filters['displayLine'] === '__none__' || $filters['displayShift'] === '__none__') {
            $outerFilter .= " AND 1 = 0";
        } else {
            if ($filters['displayLine'] !== '') {
                $outerFilter .= " AND ld.line_name = ?";
                $binds[] = $filters['displayLine'];
            }
            if ($filters['displayShift'] !== '') {
                $outerFilter .= " AND ld.cus_shift = ?";
                $binds[] = $filters['displayShift'];
            }
        }
        if ($searchValue !== '') {
            $like = $this->bldcLossLikeValue($searchValue);
            $outerFilter .= " AND (
                ld.section LIKE ? ESCAPE '\\\\'
                OR ld.line_name LIKE ? ESCAPE '\\\\'
                OR ld.model LIKE ? ESCAPE '\\\\'
                OR ld.cus_shift LIKE ? ESCAPE '\\\\'
                OR ld.customer_label LIKE ? ESCAPE '\\\\'
            )";
            $binds[] = $like;
            $binds[] = $like;
            $binds[] = $like;
            $binds[] = $like;
            $binds[] = $like;
        }

        $allowedOrder = [
            'Production_date', 'cus_shift', 'section', 'line_name', 'model',
            'loss_start_time', 'loss_end_time', 'loss_time'
        ];
        if (!in_array($orderColumn, $allowedOrder, true)) {
            $orderColumn = 'loss_start_time';
        }

        $limit = '';
        if ($isLimit) {
            $rowperpage = $rowperpage > 0 ? $rowperpage : 10;
            $start = $start > 0 ? $start : 0;
            $limit = " LIMIT {$start}, {$rowperpage}";
        }

        $selectList = $isTotal ? "COUNT(*) AS total" : "ld.id,
                DATE_FORMAT(ld.Production_date, '%Y-%m-%d') AS Production_date,
                ld.cus_shift,
                ld.section,
                ld.line_name,
                ld.model,
                DATE_FORMAT(ld.loss_start_time, '%Y-%m-%d %H:%i:%s') AS loss_start_time,
                CASE
                    WHEN ld.is_open = 1 THEN NULL
                    ELSE DATE_FORMAT(ld.loss_end_time, '%Y-%m-%d %H:%i:%s')
                END AS loss_end_time,
                CAST(SEC_TO_TIME(GREATEST(0, ld.loss_seconds - COALESCE(bw.overlap_seconds, 0))) AS CHAR) AS loss_time";
        $orderSql = $isTotal ? "" : "ORDER BY {$orderColumn} {$orderDir}{$limit}";

        $sql = <<<SQL
            WITH shift_timing_dedup AS
            (
                SELECT *
                FROM (
                    SELECT
                        t.*,
                        ROW_NUMBER() OVER (
                            PARTITION BY line_name, shift_name, shift_date
                            ORDER BY updated_at DESC, id DESC
                        ) AS rn
                    FROM dfos_picl.picl_shift_timing t
                ) x
                WHERE rn = 1
            ),

            shift_start_lookup AS
            (
                SELECT line_name, shift_name, working_start_time
                FROM (
                    SELECT
                        line_name, shift_name, working_start_time,
                        ROW_NUMBER() OVER (
                            PARTITION BY line_name, shift_name
                            ORDER BY shift_date DESC
                        ) AS rn
                    FROM shift_timing_dedup
                ) t
                WHERE rn = 1
            ),

            bldc_scans AS
            (
                {$scansSql}
            ),

            scan_data_dedup AS
            (
                SELECT
                    CAST(SUBSTRING_INDEX(GROUP_CONCAT(scan_id ORDER BY scan_time ASC, scan_id ASC), ',', 1) AS UNSIGNED) AS id,
                    line_id,
                    customer_label,
                    MIN(scan_time)            AS scan_time,
                    ANY_VALUE(cus_shift)      AS cus_shift,
                    ANY_VALUE(raw_line_name)  AS raw_line_name,
                    ANY_VALUE(model)          AS model
                FROM bldc_scans
                GROUP BY line_id, customer_label
                HAVING MAX(is_failed) = 0
            ),

            scan_data_raw AS
            (
                SELECT
                    id,
                    COALESCE(
                        NULLIF(TRIM(cus_shift), ''),
                        CASE
                            WHEN TIME(scan_time) >= '09:00:00' AND TIME(scan_time) < '21:00:00' THEN 'A'
                            ELSE 'B'
                        END
                    ) AS cus_shift,
                    line_id,
                    CASE
                        WHEN raw_line_name LIKE '%\\_%' ESCAPE '\\\\'
                            THEN SUBSTRING_INDEX(raw_line_name, '_', 1)
                        ELSE SUBSTRING_INDEX(raw_line_name, ' ', 1)
                    END AS section,
                    CASE
                        WHEN raw_line_name LIKE '%\\_%' ESCAPE '\\\\'
                            THEN REPLACE(
                                    SUBSTRING(raw_line_name, LENGTH(SUBSTRING_INDEX(raw_line_name, '_', 1)) + 2),
                                    '_', ' '
                                 )
                            ELSE SUBSTRING(raw_line_name, LENGTH(SUBSTRING_INDEX(raw_line_name, ' ', 1)) + 2)
                    END AS line_name,
                    model,
                    customer_label,
                    scan_time
                FROM scan_data_dedup
            ),

            scan_data AS
            (
                SELECT
                    sdr.id,
                    sdr.cus_shift,
                    sdr.line_id,
                    sdr.section,
                    sdr.line_name,
                    sdr.model,
                    sdr.customer_label,
                    sdr.scan_time,

                    CASE
                        WHEN swl.working_start_time IS NOT NULL
                             AND TIME(sdr.scan_time) < swl.working_start_time
                            THEN DATE_SUB(DATE(sdr.scan_time), INTERVAL 1 DAY)
                        WHEN swl.working_start_time IS NULL
                             AND sdr.cus_shift = 'B'
                             AND TIME(sdr.scan_time) < '09:00:00'
                            THEN DATE_SUB(DATE(sdr.scan_time), INTERVAL 1 DAY)
                        ELSE DATE(sdr.scan_time)
                    END AS shift_instance_date,

                    LEAD(sdr.scan_time) OVER w AS next_scan_time,
                    LEAD(sdr.cus_shift) OVER w AS next_cus_shift,
                    LEAD(
                        CASE
                            WHEN swl.working_start_time IS NOT NULL
                                 AND TIME(sdr.scan_time) < swl.working_start_time
                                THEN DATE_SUB(DATE(sdr.scan_time), INTERVAL 1 DAY)
                            WHEN swl.working_start_time IS NULL
                                 AND sdr.cus_shift = 'B'
                                 AND TIME(sdr.scan_time) < '09:00:00'
                                THEN DATE_SUB(DATE(sdr.scan_time), INTERVAL 1 DAY)
                            ELSE DATE(sdr.scan_time)
                        END
                    ) OVER w AS next_shift_instance_date

                FROM scan_data_raw sdr
                LEFT JOIN shift_start_lookup swl
                    ON CONVERT(swl.line_name USING utf8mb4) COLLATE utf8mb4_general_ci  = CONVERT(CONCAT(sdr.section, ' ', sdr.line_name) USING utf8mb4) COLLATE utf8mb4_general_ci
                   AND CONVERT(swl.shift_name USING utf8mb4) COLLATE utf8mb4_general_ci = CONVERT(CONCAT('Shift-', sdr.cus_shift) USING utf8mb4) COLLATE utf8mb4_general_ci
                WINDOW w AS (
                    PARTITION BY sdr.line_id
                    ORDER BY sdr.scan_time, sdr.customer_label
                )
            ),

            shift_windows AS
            (
                SELECT
                    line_name AS sw_line_name,
                    shift_name AS sw_shift_name,
                    DATE(shift_date) AS sw_shift_date,
                    COALESCE(NULLIF(overtime_end_time, '00:00:00'), working_end_time) AS sw_end_time_raw,
                    working_start_time AS sw_start_time
                FROM shift_timing_dedup
            ),

            shift_windows_final AS
            (
                SELECT
                    sw_line_name, sw_shift_name, sw_shift_date,
                    CASE
                        WHEN sw_end_time_raw >= sw_start_time
                        THEN TIMESTAMP(sw_shift_date, sw_end_time_raw)
                        ELSE TIMESTAMP(DATE_ADD(sw_shift_date, INTERVAL 1 DAY), sw_end_time_raw)
                    END AS shift_end_dt
                FROM shift_windows
                WHERE sw_end_time_raw IS NOT NULL
            ),

            scan_data_with_shift_end AS
            (
                SELECT
                    sd.*,
                    COALESCE(
                        sw.shift_end_dt,
                        CASE
                            WHEN sd.cus_shift = 'A' THEN TIMESTAMP(sd.shift_instance_date, '21:00:00')
                            WHEN sd.cus_shift = 'B' THEN TIMESTAMP(DATE_ADD(sd.shift_instance_date, INTERVAL 1 DAY), '09:00:00')
                            ELSE NULL
                        END
                    ) AS effective_shift_end_dt
                FROM scan_data sd
                LEFT JOIN shift_windows_final sw
                    ON CONVERT(sw.sw_line_name USING utf8mb4) COLLATE utf8mb4_general_ci  = CONVERT(CONCAT(sd.section, ' ', sd.line_name) USING utf8mb4) COLLATE utf8mb4_general_ci
                   AND CONVERT(sw.sw_shift_name USING utf8mb4) COLLATE utf8mb4_general_ci = CONVERT(CONCAT('Shift-', sd.cus_shift) USING utf8mb4) COLLATE utf8mb4_general_ci
                   AND sw.sw_shift_date = sd.shift_instance_date
            ),

            loss_data AS
            (
                SELECT
                    sd.id,
                    sd.shift_instance_date AS Production_date,
                    sd.cus_shift, sd.section, sd.line_name, sd.model, sd.customer_label,
                    sd.scan_time AS loss_start_time,

                    CASE
                        WHEN sd.next_scan_time IS NOT NULL
                             AND sd.cus_shift = sd.next_cus_shift
                             AND sd.shift_instance_date = sd.next_shift_instance_date
                        THEN sd.next_scan_time
                        ELSE LEAST(
                                DATE_ADD(NOW(), INTERVAL 330 MINUTE),
                                COALESCE(sd.effective_shift_end_dt, DATE_ADD(NOW(), INTERVAL 330 MINUTE))
                             )
                    END AS loss_end_time,

                    CASE
                        WHEN sd.next_scan_time IS NOT NULL
                             AND sd.cus_shift = sd.next_cus_shift
                             AND sd.shift_instance_date = sd.next_shift_instance_date
                        THEN TIMESTAMPDIFF(SECOND, sd.scan_time, sd.next_scan_time)
                        ELSE TIMESTAMPDIFF(
                                SECOND, sd.scan_time,
                                LEAST(
                                    DATE_ADD(NOW(), INTERVAL 330 MINUTE),
                                    COALESCE(sd.effective_shift_end_dt, DATE_ADD(NOW(), INTERVAL 330 MINUTE))
                                )
                             )
                    END AS loss_seconds,

                    CASE
                        WHEN sd.next_scan_time IS NOT NULL
                             AND sd.cus_shift = sd.next_cus_shift
                             AND sd.shift_instance_date = sd.next_shift_instance_date
                        THEN 0
                        WHEN sd.effective_shift_end_dt IS NULL
                        THEN 1
                        WHEN DATE_ADD(NOW(), INTERVAL 330 MINUTE) < sd.effective_shift_end_dt
                        THEN 1
                        ELSE 0
                    END AS is_open

                FROM scan_data_with_shift_end sd
            ),

            break_windows AS
            (
                SELECT DISTINCT
                    line_name AS bw_line_name, shift_name AS bw_shift_name, DATE(shift_date) AS bw_shift_date,
                    TIMESTAMP(DATE(shift_date), break_start_time) AS break_start_dt,
                    CASE
                        WHEN break_end_time >= break_start_time THEN TIMESTAMP(DATE(shift_date), break_end_time)
                        ELSE TIMESTAMP(DATE_ADD(DATE(shift_date), INTERVAL 1 DAY), break_end_time)
                    END AS break_end_dt
                FROM dfos_picl.picl_shift_timing
                WHERE break_start_time IS NOT NULL AND break_start_time <> '00:00:00'
                  AND break_end_time   IS NOT NULL AND break_end_time   <> '00:00:00'
                UNION
                SELECT DISTINCT
                    line_name, shift_name, DATE(shift_date),
                    TIMESTAMP(DATE(shift_date), ot_break_start_time),
                    CASE
                        WHEN ot_break_end_time >= ot_break_start_time THEN TIMESTAMP(DATE(shift_date), ot_break_end_time)
                        ELSE TIMESTAMP(DATE_ADD(DATE(shift_date), INTERVAL 1 DAY), ot_break_end_time)
                    END
                FROM dfos_picl.picl_shift_timing
                WHERE ot_break_start_time IS NOT NULL AND ot_break_start_time <> '00:00:00'
                  AND ot_break_end_time   IS NOT NULL AND ot_break_end_time   <> '00:00:00'
            )

            SELECT
            {$selectList}
            FROM loss_data ld

            LEFT JOIN LATERAL
            (
                SELECT SUM(
                    GREATEST(0, TIMESTAMPDIFF(SECOND,
                        GREATEST(ld.loss_start_time, bw.break_start_dt),
                        LEAST(ld.loss_end_time, bw.break_end_dt)))
                ) AS overlap_seconds
                FROM break_windows bw
                WHERE CONVERT(bw.bw_line_name USING utf8mb4) COLLATE utf8mb4_general_ci  = CONVERT(CONCAT(ld.section, ' ', ld.line_name) USING utf8mb4) COLLATE utf8mb4_general_ci
                  AND CONVERT(bw.bw_shift_name USING utf8mb4) COLLATE utf8mb4_general_ci = CONVERT(CONCAT('Shift-', ld.cus_shift) USING utf8mb4) COLLATE utf8mb4_general_ci
                  AND bw.bw_shift_date = ld.Production_date
                  AND bw.break_start_dt < ld.loss_end_time
                  AND bw.break_end_dt   > ld.loss_start_time
            ) bw ON TRUE

            WHERE ld.loss_seconds > 300
              AND (ld.loss_seconds - COALESCE(bw.overlap_seconds, 0)) > 300
              {$outerFilter}
            {$orderSql}
SQL;

        $res = empty($binds) ? $this->db->query($sql) : $this->db->query($sql, $binds);

        if ($isTotal) {
            $row = $res->row();
            return $row ? intval($row->total) : 0;
        }

        $result = $res->num_rows() > 0 ? $res->result() : [];
        return $this->attachBldcLossReasons($result);
    }

    private function bldcLossReportFilters($fromdate, $todate, $line_id, $shift){
        $line1Date = "b.customer_label_created_at >= '2026-07-01'";
        $line2Date = "t0.customer_label_created_at >= '2026-07-01'";
        $fromDate = $this->bldcLossSafeDate($fromdate);
        $toDate = $this->bldcLossSafeDate($todate);
        $dateBinds = [];
        if ($fromDate !== '' && $toDate !== '') {
            $line1Date = "b.customer_label_created_at BETWEEN ? AND ?";
            $line2Date = "t0.customer_label_created_at BETWEEN ? AND ?";
            $dateBinds = [$fromDate . ' 00:00:00', $toDate . ' 23:59:59'];
        }

        return [
            'line1Date' => $line1Date,
            'line2Date' => $line2Date,
            'includeLine1' => true,
            'includeLine2' => true,
            'fromDate' => $fromDate,
            'toDate' => $toDate,
            'dateBinds' => $dateBinds,
            'lineBind' => [],
            'displayLine' => $this->bldcLossDisplayLine($line_id),
            'displayShift' => $this->bldcLossDisplayShift($shift)
        ];
    }

    private function bldcLossDisplayShift($shift){
        $shift = strtoupper(trim((string) $shift));
        if ($shift === '') {
            return '';
        }
        if ($shift === 'A' || $shift === 'SHIFT-A' || $shift === 'SHIFT A') {
            return 'A';
        }
        if ($shift === 'B' || $shift === 'SHIFT-B' || $shift === 'SHIFT B') {
            return 'B';
        }
        return '__none__';
    }

    private function bldcLossDisplayLine($line_id){
        $line_id = trim((string) $line_id);
        if ($line_id === '') {
            return '';
        }
        $map = [
            'Assembly Line 1' => 'Assembly Line 1',
            'BLDC Assembly Line 1' => 'Assembly Line 1',
            'PSC_Assembly_Line_1' => 'Assembly Line 1',
            'Assembly Line 2' => 'Assembly Line 2',
            'BLDC Assembly Line 2' => 'Assembly Line 2',
            'PSC_Assembly_Line_2' => 'Assembly Line 2'
        ];
        return $map[$line_id] ?? '__none__';
    }

    private function bldcLossSafeDate($value){
        $value = trim((string) $value);
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return '';
        }
        $parsed = DateTime::createFromFormat('Y-m-d', $value);
        if (!$parsed || $parsed->format('Y-m-d') !== $value) {
            return '';
        }
        return $value;
    }

    private function bldcLossLikeValue($value){
        $literal = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], (string) $value);
        return '%' . $literal . '%';
    }

    private function bldcLossScanBinds($filters){
        $binds = [];
        if (!empty($filters['includeLine1'])) {
            $binds = $this->bldcLossBranchBinds($binds, $filters);
        }
        if (!empty($filters['includeLine2'])) {
            $binds = $this->bldcLossBranchBinds($binds, $filters);
        }
        return $binds;
    }

    private function bldcLossBranchBinds($binds, $filters){
        if (!empty($filters['dateBinds'])) {
            $binds = array_merge($binds, $filters['dateBinds']);
        }
        if (!empty($filters['lineBind'])) {
            $binds = array_merge($binds, $filters['lineBind']);
        }
        return $binds;
    }

    private function bldcLossScansSql($filters){
        $parts = [];
        if (!empty($filters['includeLine1'])) {
            $parts[] = $this->bldcLossLine1Sql($filters['line1Date']);
        }
        if (!empty($filters['includeLine2'])) {
            $parts[] = $this->bldcLossLine2Sql($filters['line2Date']);
        }
        if (empty($parts)) {
            return "SELECT 0 AS scan_id, 0 AS line_id, '' AS customer_label, NULL AS scan_time, '' AS cus_shift, '' AS raw_line_name, '' AS model, 0 AS is_failed FROM DUAL WHERE 1 = 0";
        }
        return implode("\n\n    UNION ALL\n\n", $parts);
    }

    private function bldcLossLine1Sql($dateSql){
        $sql = <<<'SQL'
    SELECT
        (COALESCE(b.line, 15) * 100000000) + b.id AS scan_id,
        b.line                              AS line_id,
        CONVERT(b.customer_label_customer_label USING utf8mb4) COLLATE utf8mb4_general_ci AS customer_label,
        b.customer_label_created_at         AS scan_time,
        CONVERT(b.cus_shift USING utf8mb4) COLLATE utf8mb4_general_ci AS cus_shift,
        CONVERT(b.line_name USING utf8mb4) COLLATE utf8mb4_general_ci AS raw_line_name,
        CONVERT(b.customer_label_mould_name USING utf8mb4) COLLATE utf8mb4_general_ci AS model,
        CASE WHEN
               UPPER(TRIM(COALESCE(b.DateAndTime_pcb,        ''))) = 'NG'
            OR UPPER(TRIM(COALESCE(b.DateAndTime_mylar,      ''))) = 'NG'
            OR UPPER(TRIM(COALESCE(b.DateAndTime_adhesive,   ''))) = 'NG'
            OR UPPER(TRIM(COALESCE(b.DateAndTime_end_cover,  ''))) = 'NG'
            OR UPPER(TRIM(COALESCE(b.DateAndTime_press_end,  ''))) = 'NG'
            OR UPPER(TRIM(COALESCE(b.DateAndTime_noise_test, ''))) = 'NG'
            OR UPPER(TRIM(COALESCE(b.DateAndTime_ls,         ''))) = 'NG'
            OR UPPER(TRIM(COALESCE(b.DateAndTime_nls,        ''))) = 'NG'
        THEN 1 ELSE 0 END                   AS is_failed
    FROM dfos_picl.bldc_line_tracebility b
    WHERE __DATE_FILTER__
      AND b.customer_label_customer_label IS NOT NULL
SQL;
        return str_replace('__DATE_FILTER__', $dateSql, $sql);
    }

    private function bldcLossLine2Sql($dateSql){
        $sql = <<<'SQL'
    SELECT
        (COALESCE(t0.line, 16) * 100000000) + t0.id AS scan_id,
        t0.line AS line_id,
        CONVERT(t0.customer_label_customer_label USING utf8mb4) COLLATE utf8mb4_general_ci AS customer_label,
        t0.customer_label_created_at AS scan_time,
        CONVERT(t0.cus_shift USING utf8mb4) COLLATE utf8mb4_general_ci AS cus_shift,
        CONVERT(t0.line_name USING utf8mb4) COLLATE utf8mb4_general_ci AS raw_line_name,
        CONVERT(t0.customer_label_mould_name USING utf8mb4) COLLATE utf8mb4_general_ci AS model,
        CASE WHEN
               t0.IsQualified_loading_stator             = 0
            OR t0.IsQualified_vision_detection_1         = 0
            OR t0.IsQualified_vision_detection_2         = 0
            OR t0.IsQualified_bb_cover_pressing          = 0
            OR t0.IsQualified_ng_unloading_1             = 0
            OR t1.IsQualified_Unload_Testing             = 0
            OR t1.IsQualified_Shaft_Pulling_Machine      = 0
            OR t1.IsQualified_Load_Testing               = 0
            OR t1.IsQualified_Shaft_Height_Detection     = 0
            OR t1.IsQualified_Thread_Checking            = 0
            OR t2.IsQualified_Shaft_Checking             = 0
            OR t2.IsQualified_Circlip_Inserting          = 0
            OR t2.IsQualified_Nameplate_Pasting          = 0
            OR t2.IsQualified_Nameplate_Vision_Checking  = 0
            OR t2.IsQualified_NG_Unloading_2             = 0
            OR t2.IsQualified_Package_Unloading          = 0
        THEN 1 ELSE 0 END AS is_failed
    FROM dfos_picl.bldc_line_tracebility_2 t0
    LEFT JOIN dfos_picl.bldc_line_tracebility_2_1 t1
           ON t1.customer_label_id = t0.customer_label_id
          AND t1.line = 16
    LEFT JOIN dfos_picl.bldc_line_tracebility_2_2 t2
           ON t2.customer_label_id = t0.customer_label_id
          AND t2.line = 16
    WHERE t0.line = 16
      AND __DATE_FILTER__
      AND t0.customer_label_customer_label IS NOT NULL
SQL;
        return str_replace('__DATE_FILTER__', $dateSql, $sql);
    }

    private function attachBldcLossReasons($result){
        $data = [];
        foreach ($result as $key => $value) {
            $loss_data = $this->SitefunctionIot->get_data_by_id(
                "downtime_losses_reason",
                "downtime_id",
                $value->id,
                "*",
                array('deleted_at' => null, 'loss_type' => 2),
                "",
                "",
                "",
                "row"
            );

            $value->loss_category = $loss_data ? $loss_data->loss_category : "";
            $value->loss_reason = $loss_data ? $loss_data->loss_reason : "";
            $value->department = $loss_data ? $loss_data->department : "";
            $value->remarks = $loss_data ? $loss_data->remark : "";
            $data[$key] = $value;
        }
        return $data;
    }

    private function sqlSearchLike($value)
    {
        return $this->db->escape('%' . (string) $value . '%');
    }

    private function reportTableName($name)
    {
        $name = (string) $name;
        if (preg_match('/^[A-Za-z0-9_]+$/', $name) !== 1 || !$this->db->table_exists($name)) {
            return '';
        }
        return $name;
    }
}
?>