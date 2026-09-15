<?php

Class ThingsConnectModel extends CI_Model
{
	public function getDashboardList($module_id,$company_id){
		$sql = "SELECT lb.* FROM tbl_things_connect_dashboard_labels AS lb JOIN tbl_things_connect_dashboard_list AS ds on ds.dashboard_id = lb.dashboard_id WHERE lb.module_id = ".$module_id." AND lb.company_id = ".$company_id." AND lb.deleted_at = '0000-00-00 00:00:00' AND ds.dashboard_status = '1' AND lb.dashboard_status = '1' AND ds.deleted_at = '0000-00-00 00:00:00' ORDER BY lb.dashboard_order ASC;";
		$res = $this->db->query($sql);
		if($res->num_rows() > 0){
			return $res->result();
		}else{
			return false;
		}
	}
	public function checkTopLevelDashboard($module_id,$company_id){
		$sql = "SELECT lb.* FROM tbl_things_connect_dashboard_labels AS lb JOIN tbl_things_connect_dashboard_list AS ds on ds.dashboard_id = lb.dashboard_id WHERE lb.module_id = ".$module_id." AND ds.dashboard_id = 1 AND lb.company_id = ".$company_id." AND lb.deleted_at = '0000-00-00 00:00:00' AND ds.dashboard_status = '1' AND lb.dashboard_status = '1' AND ds.deleted_at = '0000-00-00 00:00:00' ORDER BY lb.dashboard_order ASC;";
		$res = $this->db->query($sql);
		if($res->num_rows() > 0){
			return $res->row();
		}else{
			return false;
		}
	}
	public function getCompanyRuningtime($company_id){
		$current_time = date('H:i:s');
		$sql = " SELECT SUM(mt.MinuteDiff) as total_runtime FROM(select ts.shift_id,ts.shift_name,TIMESTAMPDIFF(MINUTE, time(sh.hour_start_time) , time(sh.hour_end_time)) - npa_time AS MinuteDiff FROM tbl_shift as ts JOIN tbl_shift_hours as sh on sh.shift_id = ts.shift_id where ts.company_id = ".$company_id." AND TIME(hour_end_time) <= '".$current_time."') as mt";
		// echo $sql;exit();
		$res = $this->db->query($sql);
		if($res->num_rows() > 0){
			return $res->row()->total_runtime;
		}else{
			return 0;
		}
	}
	public function idealCycleTime($location_id,$filter_date){
		$timenow = date('H:i:s');
		$datetime = !empty($filter_date) ? date('Y-m-d H:i:s',strtotime($filter_date.' '.$timenow)) : CURRENT_DATETIME;
		// DATE('".$filter_date."') BETWEEN start_date AND end_date
		$sql = "SELECT round(AVG(ideal_cycle_time) / 60000 ,2) as ideal_cycle_time FROM tbl_mould_planning WHERE location_id = ".$location_id." AND mould_id IN (SELECT mould_id FROM tbl_production_planning WHERE '".$datetime."' BETWEEN CONCAT(start_date, ' ', start_time) AND CONCAT(end_date, ' ', end_time) AND location_id = ".$location_id." GROUP BY mould_id) AND deleted_at = '0000-00-00 00:00:00'";
		$res = $this->db->query($sql);
		if($res->num_rows() > 0){
			return $res->row()->ideal_cycle_time;
		}else{
			return 0;
		}
	}
	public function getActiveModuleId($resource_id){
		$res = $this->db->query("SELECT mp.module_id FROM machine_maps as mp JOIN locations AS ls ON ls.location_id = mp.location_id JOIN modules AS md ON md.module_id = mp.module_id WHERE mp.location_id = ".$resource_id." AND ls.compatibility_status = '1' AND ls.deleted_at = '0000-00-00 00:00:00' AND mp.deleted_at = '0000-00-00 00:00:00' AND md.deleted_at = '0000-00-00 00:00:00' AND md.module_type = 'audit' AND md.module_dashboard_status = '0' ");
		if($res->num_rows() > 0){
			return $res->row()->module_id;
		}else{
			return false;
		}
	}
	public function getPlannedProduction($array_arg){
		$datefilter = $array_arg['fromdate'].' '.date('H:i:s');
		$wr = "";
		if(isset($array_arg['planning_type']) && $array_arg['planning_type'] != ''){
			$wr = " AND plan_production_type = '".$array_arg['planning_type']."' ";
		}
		$sql = "SELECT * FROM tbl_production_planning WHERE location_id = ".$array_arg['resource_id']." ".$wr." AND '".$datefilter."' BETWEEN CONCAT(start_date, ' ', start_time) AND CONCAT(end_date, ' ', end_time)";
		// DATE('".$array_arg['fromdate']."') BETWEEN start_date AND end_date
		$res = $this->db->query($sql);
		if($res->num_rows() > 0){
			return $res->row();
		}else{
			return false;
		}
	}
	public function getActiveModelResourceWise($resource_id){
		$today = date('Y-m-d');
		// $today = date('Y-m-d',strtotime('2022-06-27'));
		// DATE('".$today."') BETWEEN start_date AND end_date
		// $sql = "SELECT md.* FROM tbl_mould_planning AS md WHERE md.location_id = ".$resource_id." AND md.mould_id IN (SELECT mould_id FROM tbl_production_planning WHERE NOW() BETWEEN CONCAT(start_date, ' ', start_time) AND CONCAT(end_date, ' ', end_time) AND location_id = ".$resource_id." GROUP BY mould_id) AND md.deleted_at = '0000-00-00 00:00:00'";
		$sql = "SELECT model_id,mould_name FROM tbl_production_planning_data WHERE resource_id = ".$resource_id." AND production_status = '0' AND (now() BETWEEN starttime_working AND endtime_working);";
		$res = $this->db->query($sql);
		if($res->num_rows() > 0){
			return $res->row();
		}else{
			return false;
		}
	}
	public function getTotalShiftMinutes($company_id){
		$sql = "SELECT SUM(TIMESTAMPDIFF(MINUTE,TIME(sh.hour_start_time) , TIME(sh.hour_end_time)) - sh.npa_time) AS MinuteDiff FROM tbl_shift AS ts JOIN tbl_shift_hours AS sh ON sh.shift_id = ts.shift_id WHERE ts.company_id = 93 AND ts.deleted_at = '0000-00-00 00:00:00' AND sh.deleted_at = '0000-00-00 00:00:00' ORDER BY sh.id ASC";
		$res = $this->db->query($sql);
		if($res->num_rows() > 0){
			return $res->row()->MinuteDiff;
		}else{
			return 1;
		}
	}
	public function getMinutesProduction($array_arg){
		$datefilter = $array_arg['fromdate'].' '.date('H:i:s');
		$sql = "SELECT * FROM tbl_production_planning WHERE location_id = ".$array_arg['resource_id']." AND plan_production_type = '".$array_arg['planning_type']."'  AND '".$datefilter."' BETWEEN CONCAT(start_date, ' ', start_time) AND CONCAT(end_date, ' ', end_time) ";
		// DATE('".$array_arg['fromdate']."') BETWEEN start_date AND end_date
		$res = $this->db->query($sql);
		if($res->num_rows() > 0){
			$result = $res->row();
			$minutes_prod = 0;
			$plan_prod = !empty($result->total_plan_production) ? $result->total_plan_production : 0;
			if(!empty($array_arg['planning_type']) && $array_arg['planning_type'] == 'time'){
				$total_minutes_active = $this->get_minutes_diff($result->mould_id,$result->start_time,$result->start_date,$result->end_time,$result->end_date,$this->company_id);
				$minutes_prod = round($plan_prod / $total_minutes_active,2);
			}else{
				$start_time = !empty($result->start_time) ? $result->start_time :'00:00:00';
				$end_time = !empty($result->end_time) ? $result->end_time :'00:00:00';

				$to_time = strtotime($result->end_date.' '.$end_time);
    			$from_time = strtotime($result->start_date.' '.$start_time);
    			$minutesDiff = round(abs($to_time - $from_time) / 60,2);
    			if(!empty($minutesDiff)){
    				$minutes_prod = round($plan_prod / $minutesDiff);
    			}
			}
			return $minutes_prod;

		}else{
			return false;
		}
	}
	public function get_minutes_diff($model_id,$start_time,$start_date,$end_time,$end_date,$company_id){
        $plan_production = 0;
        $total_minutes_diff = 0;
        if(!empty($model_id) && $model_id > 0){
            $startdate = !empty($start_date) ? date('Y-m-d',strtotime($start_date)) : date('Y-m-d');
            $enddate = !empty($end_date) ? date('Y-m-d',strtotime($end_date)) : date('Y-m-d');

            $stime = !empty($start_time) ? $start_time : '00:00:00';
            $etime = !empty($end_time) ? $end_time : '00:00:00';

            $to_time = strtotime($enddate.' '.$etime);
            $from_time = strtotime($startdate.' '.$stime);

            $shiftdays = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
            $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
            $working_days = !empty($shiftdays->working_days) ? explode(",", $shiftdays->working_days) : array();

            $shiftEnd = $this->SitefunctionIot->get_id_wise_shift($company_id,"desc");
            $end_time_shift = !empty($shiftEnd->end_time) ? $shiftEnd->end_time : '00:00:00';

            $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
            $working_hor = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
            $totlahour = round(abs($to_time - $from_time) / 3600);
            $shift_starttime = strtotime($startdate.' '.$startTimett);
            $shift_endtime_n = strtotime($enddate.' '.$end_time_shift);
            $shift_endtime = date("Y-m-d H:i:s", strtotime('+'.$working_hor.' hours', $shift_starttime));
            $enddatenew = strtotime($shift_endtime);
            if(($from_time >= $shift_starttime || $from_time <= $enddatenew)  && ($to_time <= $enddatenew || $to_time >= $shift_starttime) && $totlahour <= 24){
                // echo $totlahour;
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
                // echo 'Start Date : '.date('Y-m-d H:i:s',$shift_starttime).'<br>';
                // echo 'End Date : '.date('Y-m-d H:i:s',$shift_endtime_n).'<br>';
                for ( $i = $shift_starttime; $i <= $shift_endtime_n; $i = $i + 86400 ) {
                    // echo $shift_date.'<br>';
                    $shift_date = date('Y-m-d H:i:s', $i);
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
                        // echo $sql.'<br>';
                        $res = $this->db->query($sql);
                        $total_npa = $res->num_rows() > 0 ? $res->row()->total_npa : 0;
                        $minutesDiff = round(abs($current_day_end - $current_day_start) / 60);
                        $total_minutes_diff = $total_minutes_diff + ($minutesDiff - $total_npa);
                    }
                }
            }
        }
        return $total_minutes_diff;
    }
    public function getplanned_list($array_arg)
    {
    	$fromDate = date('Y-m-d',strtotime($array_arg['fromdate']));
    	$toDate = date('Y-m-d',strtotime($array_arg['todate']));
    	$from_time = date('H:i:s',strtotime($array_arg['fromdate']));
    	$to_time = date('H:i:s',strtotime($array_arg['todate']));
    	$planned_date = !empty($array_arg['planned_date']) ? date('Y-m-d',strtotime($array_arg['planned_date'])) : date('Y-m-d');

    	$wq = " AND pl.production_status = 1 ";
    	if(!empty($array_arg['cron_status']) && $array_arg['cron_status'] == "0"){
    		$wq = " AND pl.plan_npa = 0 ";
    	}
    	if($array_arg['planned_type'] != 'quantity' && $array_arg['planned_type'] != 'time'){
    		$wq .= " AND pl.plan_date = '".$planned_date."' ";
    	}
    	
    	$sql = "SELECT q.id,q.location_id,q.mould_id,q.total_plan_production,q.start_time,q.start_date,q.end_time,q.end_date,q.plan_npa,q.plan_production_type,q.active_multipler,q.startdate,q.enddate,q.cron_status,q.extend_status,q.extend_date_start,q.extend_date_end FROM (SELECT pl.*,CAST(CONCAT(pl.start_date, ' ', pl.start_time) AS datetime) AS startdate,CAST(CONCAT(pl.end_date, ' ', pl.end_time) AS datetime) AS enddate,CONCAT(lg.old_end_date, ' ', lg.old_end_time) AS extend_date_start,CONCAT(lg.new_end_date, ' ', lg.new_end_time) AS extend_date_end FROM tbl_production_planning AS pl LEFT JOIN tbl_production_planning_log AS lg ON (lg.planning_id = pl.id AND ('".$array_arg['fromdate']."' BETWEEN CONCAT(lg.old_end_date, ' ', lg.old_end_time) AND CONCAT(lg.new_end_date, ' ', lg.new_end_time) OR '".$array_arg['todate']."' BETWEEN CONCAT(lg.old_end_date, ' ', lg.old_end_time) AND CONCAT(lg.new_end_date, ' ', lg.new_end_time))) WHERE pl.location_id = ".$array_arg['resource_id']." ".$wq." AND pl.plan_production_type = '".$array_arg['planned_type']."' ) AS q WHERE '".$array_arg['fromdate']."' BETWEEN q.startdate AND q.enddate OR '".$array_arg['todate']."' BETWEEN q.startdate AND q.enddate";
    	// echo $sql.'<br>';
    	// exit();
		$res = $this->db->query($sql);
		if($res->num_rows() > 0){
			return $res->result();
		}else{
			return false;
		}
	}
	public function model_planning_list($resource_id,$today,$starttime,$endtime){
		$formdate = date('Y-m-d',strtotime($today));
		$sql = "SELECT mp.* FROM tbl_mould_planning AS mp JOIN tbl_production_planning_data AS pd ON pd.model_id = mp.mould_id WHERE pd.resource_id = ".$resource_id." AND pd.production_status = '0' AND mp.location_id = ".$resource_id." AND DATE(pd.report_date) = '".$formdate."' AND pd.shift_hour_start = '".$starttime."' AND pd.shift_hour_end = '".$endtime."' AND mp.deleted_at = '0000-00-00 00:00:00' AND pd.deleted_at = '0000-00-00 00:00:00' GROUP BY mp.mould_id";
		
		// echo $sql;exit();
		$res = $this->db->query($sql);

		if($res->num_rows() > 0){
			return $res->result();
		}else{
			return false;
		}
	}
	public function get_active_model_list($location_id,$fromdate,$starttime,$endtime){
		$formdate = date('Y-m-d',strtotime($fromdate));
		$sql = "SELECT mp.* FROM tbl_production_planning_data AS pp JOIN tbl_mould_planning AS mp ON mp.mould_id = pp.model_id WHERE pp.resource_id = ".$location_id." AND DATE(pp.report_date) = '".$formdate."' AND mp.deleted_at = '0000-00-00 00:00:00' AND pp.shift_hour_start = '".$starttime."' AND pp.shift_hour_end = '".$endtime."' GROUP BY mp.mould_id";
		// AND pp.production_status = '0' 
		$res = $this->db->query($sql);
		if($res->num_rows() > 0){
			return $res->result();
		}else{
			return false;
		}
	}
	public function getAcutalShot($resource_id){
		$today = date('Y-m-d');
		$table_name = "plc_floattable_".$resource_id."_countbool";
		$shot_data = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,"*",array("parameter_datatype"=>1,"parameter_name"=>"counter","deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
		$productive_tag = !empty($shot_data) ? 'tag'.$shot_data->tag_id : '';
		if($productive_tag != ''){
			// echo $this->db->last_query();
			// print_r($shot_data);
			$total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
			$shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;

			$shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
        	$startTime = !empty($shiftStart->start_time) ? $today.' '.$shiftStart->start_time : $today.' 00:00:00';
        	if(strtotime($startTime) > strtotime(CURRENT_DATETIME)){
        		$shiftend = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($startTime))); 
        	}else{
        		$shiftend = date('Y-m-d H:i:s',strtotime(CURRENT_DATETIME));
        	}

        	// $whereOr = "((start_at BETWEEN '".$startTime."' AND '".$shiftend."' ) OR (end_at BETWEEN '".$shiftStart."' AND '".$shiftend."' ))"; 
        	// $this->db->where($whereOr);

			$this->db->select("SUM(".$productive_tag.") AS shot_production");
			$this->db->from($table_name);
        	$this->db->where("(created_at BETWEEN '".$startTime."' AND  '".$shiftend."')");
        	// $this->db->where("tag_data","1");
        	$res = $this->db->get();
        	// echo $this->db->last_query().'<br>';
        	if($res->num_rows() > 0){
        		return $res->row()->shot_production;
        	}else{
        		return false;
        	}
		}else{
			return false;
		}
	}
	public function getActualShotFilter($resource_id,$production_tag,$formdate,$todate){
		if($production_tag != ''){
			$table_name = "plc_floattable_".$resource_id."_countbool";
			$this->db->select("SUM(".$production_tag.") AS shot_production");
			$this->db->from($table_name);
	        $this->db->where("(created_at BETWEEN '".$formdate."' AND  '".$todate."')");
	        $res = $this->db->get();
	    	if($res->num_rows() > 0){
	    		return $res->row()->shot_production;
	    	}else{
	    		return false;
	    	}
	    }else{
	    	return false;
	    }
	}
	public function get_npa($company_id){
		$sql = "SELECT SUM(npa_time) as total_npa FROM tbl_shift_hours WHERE shift_id IN(SELECT shift_id FROM tbl_shift WHERE company_id = ".$company_id." AND deleted_at = '0000-00-00 00:00:00') AND deleted_at = '0000-00-00 00:00:00' ";
		$res = $this->db->query($sql);
		if($res->num_rows() > 0){
			return $res->row()->total_npa;
		}else{
			return false;
		}
	}
	public function get_plan_list($resource_id,$shift_date){
		$sql = "SELECT model_id,mould_name,SUM(total_plan_production) AS total_plan_production,starttime_working,endtime_working FROM tbl_production_planning_data WHERE resource_id = ".$resource_id." AND production_status = '0' AND report_date = '".$shift_date."' GROUP BY model_id;";
		$res = $this->db->query($sql);
		if($res->num_rows() > 0){
			return $res->result();
		}else{
			return false;
		}
	}
	public function getdata_resource_wise($arg_array = array(),$fromdate = '',$shift_id = 0,$report_type = ""){

		$resource_id = $arg_array['resource_id'] ?? 0;
		$tablename = $arg_array['tablename'] ?? "plc_floattable_".$resource_id."_countbool";

		if(empty($arg_array) && $arg_array['resource_id'] == '')
		{
			return false;
		}
		if(!$resource_id){
			return false;
		}
		$dataList = array();
		// $tablename = "plc_floattable_".$resource_id."_countbool"; 
		$resource = $this->Sitefunction->getIdWiseData("locations","location_id",$resource_id);
		$company_id = $this->company_id ?? $resource->company_id;
        if(!empty($shift_id)){
            $shift = $this->Sitefunction->getIdWiseData("tbl_shift","shift_id",$shift_id);
            $startTime = !empty($shift->start_time) ? $shift->start_time : '00:00:00';
            $endTime = !empty($shift->end_time) ? $shift->end_time : '00:00:00';
            $shift_hours = $this->ComputerVisionModel->shift_Hours_list($company_id,$shift_id);
        }else{
            $shift_hours = $this->ComputerVisionModel->shift_Hours_list($company_id,0);
        }
        if(empty($shift_hours) || $shift_hours == false){
        	return false;
        }

		// echo "<pre>";print_r($shift_hours);exit();
        $tagdata = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row");
        $tag_id = !empty($tagdata) ? 'tag'.$tagdata->tag_id : '';
        $tagid = !empty($tagdata) ? $tagdata->tag_id : '';
        $productionTagList = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$resource_id, 'parameter_datatype'=>1,'parameter_name'=>'counter'));
        $production_tag = "";
        if(!empty($productionTagList)){
            $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag".$productionTagList->tag_id."' ");
            if($rCheck->num_rows() > 0) {
                $production_tag = "tag".$productionTagList->tag_id;
            }
        }
        $i_count = 0;
        $d_count = 0;
		$model_ids_arr = array();
        foreach ($shift_hours as $key => $srow){  
        	$npa_time = $srow->npa_time ?? 0;
        	$minutes_diff = !empty($srow->MinuteDiff) ? $srow->MinuteDiff : 0;
        	$reason_hours = !empty($srow->hour_start_time) ? date('H',strtotime($srow->hour_start_time)) : 0;
        	$achivement = 0;
            $next_day = date('Y-m-d',strtotime($fromdate.'+1 day'));
            if($d_count > 0){
                $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                $formdate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_start_time));
            }else{
                if(strtotime($srow->hour_start_time) >  strtotime($srow->hour_end_time) || $srow->hour_end_time == '23:59:59' ){
                    if($srow->hour_end_time == '23:59:59'){
                        $todate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_end_time));
                    }else{
                        $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                    }
                    $d_count++;
                }else{
                    $todate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_end_time));
                }
                $formdate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_start_time));
            }
            $actual_production = 0;
            $total_rejection = 0;
            $rejection_parc = 0;
            $downtime_parcentage = 0;
		    $total_downtime_count = 0;
		    $todayuptime = 0;
		    $total_today_production = 0;
		    $downtime_new = 0;
		    $ok_production = 0;
		    $sap_code = "";
        	$plant_list = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"model_id,mould_name,total_plan_production,starttime_working,endtime_working,available_minutes,total_hourly_npa",array("DATE(report_date)"=>$fromdate,"starttime_working >= "=>$formdate,"endtime_working <= "=>$todate));
			// "production_status"=>"0",
        	// echo $this->db->last_query().'<br>';
        	// continue;

        	if(!empty($plant_list) ){
        		$minutes_wise_npa = 0;
        		if($npa_time > 0 && $minutes_diff > 0){
        			$minutes_wise_npa = round($npa_time/$minutes_diff,2);
        		}
        		foreach ($plant_list as $pkey => $prow){
        			$available_minutes = $prow->available_minutes ?? 0;
        			$total_hourly_npa = $prow->total_hourly_npa ?? 0;
        			$totime1 = strtotime($prow->endtime_working);
		            $fromtime1 = strtotime($prow->starttime_working);
					$minutes_diff1 = round(abs($totime1 - $fromtime1) / 60,2);
					$working_npa = 0;
					$model_id = $prow->model_id ?? 0;
					$non_working_npa_time = 0;
					if($minutes_wise_npa){
						$non_working_npa_time = round($minutes_wise_npa * $minutes_diff1,2);
					}
					if(!in_array($model_id,$model_ids_arr)) :
						$model_ids_arr[] = $model_id;
					endif;
					$model_data = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$model_id,"*",array(),"","","","row");
					$sap_code = $model_data->sap_code ?? ''; 
					// $ict_frequency = $model_data->ict_frequency ?? 1; 
					$ict_frequency = !empty($model_data->ict_frequency) && $model_data->ict_frequency > 0 ? $model_data->ict_frequency : 1; 
                	$active_cavities = !empty($model_data) && $model_data->active_cavities > 0 ? $model_data->active_cavities : 1;
                	$cavity_weight = !empty($model_data) && $model_data->cavity_weight > 0 ? round($model_data->cavity_weight / 1000,7) : 0;
					// $cavity_weight = $model_data->cavity_weight ?? 0;
					if($report_type == 'textile'){
						$hourly_plan_production = round($cavity_weight * $available_minutes,2);
					}else{
        				$hourly_plan_production = round($prow->total_plan_production) ?? 0;
					}
        			if(!empty($cavity_weight) && !empty($hourly_plan_production)){
        				$production_weight = round($hourly_plan_production * $cavity_weight,3);
        			}else{
        				$production_weight = 0;
        			}

        			if($tag_id && $production_tag){
		            	$array_arg2 = array("tablename"=>$tablename,"tag_id"=>$tag_id,"production_tag"=>$production_tag,"fromdate"=>$prow->starttime_working,"todate"=>$prow->endtime_working);
		                $tag_data = $this->IOTModel->get_count_bool_data($array_arg2);
		                // echo $production_tag;
		                // continue;
		                if($report_type == 'textile'){
		                	$actual_production = !empty($tag_data->$production_tag) ? round($tag_data->$production_tag * $cavity_weight,2) : 0;
						}else{
		                	$actual_production = !empty($tag_data->$production_tag) ? round($tag_data->$production_tag * $active_cavities,2) : 0;
						}
		                $total_today_production = !empty($tag_data->$production_tag) ? $tag_data->$production_tag : 0;
		                // $reason_date = !empty($tag_data) ? date('Y-m-d',strtotime($tag_data->shift_time)) : '';
            			$array_arg_new = array("resource_id"=>$resource_id,"tag_id"=>$tagid,"reason_date"=>$fromdate,"reason_hour"=>$reason_hours,"hour_id"=>$srow->id);
            			$rejection_qty = $this->SitefunctionIot->rejected_qty($array_arg_new);
            			$total_rejection = 0;
            			if($rejection_qty){
            				$per_minutes = ($rejection_qty / $minutes_diff);
            				$total_rejection = round($per_minutes * $minutes_diff);
            			}
            			// $total_rejection = !empty($rejection_qty) ? $rejection_qty : 0;
            			if($total_rejection && $actual_production){
			                $rejection_parc = round((($total_rejection / $actual_production) * 100),2);
			            }
			            if(!empty($actual_production)){
			            	$ok_production = round($actual_production - $total_rejection);
			            }
			            // downtime 
			            $count_downtime = 0;
			            $downtime = 0;
			            if($hourly_plan_production > 0){

			            	$array_downtime= array("table_name"=>$tablename,"fromdate"=>$prow->starttime_working,"todate"=>$prow->endtime_working,"tag_id"=>$tag_id,"tag_status"=>"0");
            				$downtime = $this->IOTModel->getUptime($array_downtime);
            				//echo $this->db->last_query().'<br>';
            				$count_downtime = $this->SitefunctionIot->get_downtime_count($resource_id,$fromdate,$srow->id);
			            }
            			$downtimecount = 0;
            			if($count_downtime){
            				$per_downtime = ($count_downtime / $minutes_diff);
            				$downtimecount = round($per_downtime * $minutes_diff1);
            			}
            			//$total_downtime = !empty($downtime) ? round($downtime) : 0;
            			$total_downtime = !empty($downtime) ? round($downtime - $non_working_npa_time) : 0;
            			// $total_downtime = !empty($downtime) ? $downtime - $npa_time : 0;
			            if($total_downtime){
			                // $downtimecount = !empty($count_downtime) ? $count_downtime : 0;
			                $total_downtime_count = $total_downtime + $downtimecount;
			                if($minutes_diff1){
			               // 	$downtime_parcentage  = round((($total_downtime / $minutes_diff1)  * 100),2);
			                }
			            }
			            if($hourly_plan_production > 0){
				            $array_arg = array("table_name"=>$tablename,"fromdate"=>$prow->starttime_working,"todate"=>$prow->endtime_working,"tag_id"=>$tag_id,"tag_status"=>"1");
	            			$total_timeup = $this->IOTModel->getUptime($array_arg);
	            			$todayuptime = !empty($total_timeup) ? ($total_timeup * $ict_frequency) : 0;
	            		}else{
	            			$todayuptime = 0;
	            		}

	            		$downtime_new = round($available_minutes - $todayuptime);
	            		if(!empty($available_minutes) && !empty($downtime_new)){
		                	$downtime_parcentage  = round((($downtime_new / $available_minutes)  * 100),2);
		                }
		            }
		            // $total_shot = $this->ThingsConnectModel->getActualShotFilter($resource_id,$production_tag,$prow->starttime_working,$prow->endtime_working);
		            if($report_type == 'textile'){
		            	$difference =  $actual_production - $hourly_plan_production;
		            }else{
		            	$difference =  $hourly_plan_production - $actual_production;
		            }

		            if(!empty($hourly_plan_production) && !empty($actual_production)){
		                $achivement = round(round($actual_production) / round($hourly_plan_production) * 100);
		            }

		            $shift_running_time = 0;
		            if(strtotime($prow->endtime_working) <= strtotime(CURRENT_DATETIME)){
		                $shift_running_time = $minutes_diff1;
		            }else{
		                if(strtotime($prow->starttime_working) <= strtotime(CURRENT_DATETIME)){
		                    $totime = strtotime(CURRENT_DATETIME);
		                    $fromtime = strtotime($prow->starttime_working);
		                    $shift_running_time = round((abs($totime - $fromtime) / 60) - $npa_time,2);
		                }
		            }
		            $availability_total = 0;
		            if($shift_running_time && $todayuptime){
		            	if($company_id == 113){
		            		$availability_total = round(($todayuptime / $available_minutes) * 100,2);
		            	}else{
		                	$availability_total = round((($todayuptime / $available_minutes) * 100),2);
		            	}
		            }
		            $parformance_today = 0;
		            $ideal_cycle_time = $this->get_ideal_cycle_time_new($model_id,$resource_id);
		            if($ideal_cycle_time && $todayuptime && $total_today_production){
		            	if($company_id == 113){
		            		$parformance_today = round(($actual_production / ($todayuptime / $ideal_cycle_time)) * 100,2);
		            	}else{
		            		// echo 'ideal_cycle_time => '.$ideal_cycle_time.' shots => '.$total_today_production.' uptime => '.$todayuptime.'<br />';
		                	$parformance_today = round(((($ideal_cycle_time * $total_today_production) / $todayuptime) * 100),2);
		            	}
		            }
		            $total_quality = 0;
            		if(!empty($actual_production)){
                		$total_quality = round(((($actual_production - $total_rejection) / $actual_production) * 100),2);
            		}

            		$total_oee = round(($availability_total * $parformance_today * $total_quality) / 10000,2);

        			$row_data = new stdClass();
		        	if($company_id == 100 || $company_id == 150){
		        		$row_data->fromdate = date('d/m/Y',strtotime($fromdate));
	        		}else{
		        		$row_data->fromdate = $fromdate;
	        		}
		        	$row_data->shift_name = $srow->shift_name;
		        	$row_data->shift_hours = date('H:i:s',strtotime($prow->starttime_working)).'-'.date('H:i:s',strtotime($prow->endtime_working));
		        	$row_data->location_name = $resource->location_name;
		        	$row_data->model_name = $prow->mould_name ?? '';
		        	$row_data->model_id = $model_id ?? '';
		        	$row_data->sap_code = $sap_code;
		        	$row_data->minutes_diff =  $hourly_plan_production > 0 ? $available_minutes : 0;
		        	$row_data->npa_time = $npa_time ?? 0;
		        	$row_data->plan_production = $hourly_plan_production ?? 0;
		        	$row_data->production_weight = $production_weight ?? 0;
		        	$row_data->actual_production = $actual_production;
		        	$row_data->total_shot = $total_today_production;
		        	$row_data->difference = $difference;
		        	$row_data->achivement = $achivement;
		        	$row_data->total_rejection = $total_rejection;
		        	$row_data->rejection_parc = $rejection_parc;
		        	$row_data->total_downtime = $total_downtime_count;
		        	$row_data->uptime = $todayuptime;
		        	$row_data->downtime_new = $downtime_new;
		        	$row_data->downtime_parcentage = $downtime_parcentage;
		        	$row_data->availability_total = $availability_total;
		        	$row_data->parformance_today = $parformance_today;
		        	$row_data->total_quality = $total_quality;
		        	$row_data->total_oee = $total_oee;
		        	$dataList[] = $row_data;
        		}
        	}else{
        		$model_id = 0;
        		$sap_code = "";
        		$available_minutes = $minutes_diff;
        		$model_data = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$model_id,"*",array(),"","","","row");
                $active_cavities = !empty($model_data) ? $model_data->active_cavities : 1;
                $hourly_plan_production = 0;
        		if($tag_id && $production_tag){
	            	$array_arg2 = array("tablename"=>$tablename,"tag_id"=>$tag_id,"production_tag"=>$production_tag,"fromdate"=>$formdate,"todate"=>$todate);
	                $tag_data = $this->IOTModel->get_count_bool_data($array_arg2);
	                $actual_production = !empty($tag_data->$production_tag) ? round($tag_data->$production_tag * $active_cavities,2) : 0;
	                $total_today_production = !empty($tag_data->$production_tag) ? $tag_data->$production_tag : 0;
	                $reason_date = !empty($tag_data) ? date('Y-m-d',strtotime($tag_data->shift_time)) : '';
        			$array_arg_new = array("resource_id"=>$resource_id,"tag_id"=>$tagid,"reason_date"=>$fromdate,"reason_hour"=>$reason_hours,"hour_id"=>$srow->id);
        			$rejection_qty = $this->SitefunctionIot->rejected_qty($array_arg_new);
        			$total_rejection = !empty($rejection_qty) ? $rejection_qty : 0;
        			if($total_rejection && $actual_production){
		                $rejection_parc = round((($total_rejection / $actual_production) * 100),2);
		            }
		            $downtime = 0;$count_downtime = 0;
		            if($hourly_plan_production > 0){
			            $array_downtime= array("table_name"=>$tablename,"fromdate"=>$formdate,"todate"=>$todate,"tag_id"=>$tag_id,"tag_status"=>"0");
	        			$downtime = $this->IOTModel->getUptime($array_downtime);
	        			$count_downtime = $this->SitefunctionIot->get_downtime_count($resource_id,$fromdate,$srow->id);
	        		}
        			$total_downtime = !empty($downtime) ? $downtime - $npa_time : 0;
        			
		            if($total_downtime){
		                $downtimecount = !empty($count_downtime) ? $count_downtime : 0;
		                $total_downtime_count = $total_downtime + $downtimecount;
		                if($minutes_diff){
		                	//$downtime_parcentage  = round((($total_downtime / $minutes_diff)  * 100),2);
		                }
		            }
		            if($hourly_plan_production > 0){
			            $array_arg = array("table_name"=>$tablename,"fromdate"=>$formdate,"todate"=>$todate,"tag_id"=>$tag_id,"tag_status"=>"1");
	        			$total_timeup = $this->IOTModel->getUptime($array_arg);
	        			$todayuptime = !empty($total_timeup) ? $total_timeup : 0;
	        		}else{
	        			$todayuptime = 0;
	        		}
	        		// $downtime_new = round($minutes_diff - $todayuptime);
	        		$downtime_new = $downtime_parcentage = 0;
	        		if(!empty($minutes_diff) && !empty($downtime_new)){
	                	$downtime_parcentage  = round((($downtime_new / $minutes_diff)  * 100),2);
	                }
	            }
	            // $total_shot = $this->ThingsConnectModel->getActualShotFilter($resource_id,$production_tag,$formdate,$todate);
	            $difference =  $hourly_plan_production - $actual_production;
	            if(!empty($hourly_plan_production) && !empty($actual_production)){
		        	$achivement = round(round($actual_production) / round($hourly_plan_production) * 100);
		        }

		        $shift_running_time = 0;
	            if(strtotime($todate) <= strtotime(CURRENT_DATETIME)){
	                $shift_running_time = $minutes_diff;
	            }else{
	                if(strtotime($formdate) <= strtotime(CURRENT_DATETIME)){
	                    $totime = strtotime(CURRENT_DATETIME);
	                    $fromtime = strtotime($formdate);
	                    $shift_running_time = round((abs($totime - $fromtime) / 60) - $npa_time,2);
	                }
	            }
	            $availability_total = 0;
	            if($shift_running_time && $todayuptime){
	                $availability_total = round((($todayuptime / $shift_running_time) * 100),2);
	            }
	            $parformance_today = 0;
        		$ideal_cycle_time = $this->ThingsConnectModel->idealCycleTime($resource_id,$fromdate);
	            if($ideal_cycle_time && $todayuptime && $total_today_production){
	            	// echo "ideal Cycle Time : ".$ideal_cycle_time.' production : '.$total_today_production.' uptime : '.$todayuptime.'<br>';
	                $parformance_today = round(((($ideal_cycle_time * $total_today_production) / $todayuptime) * 100),2);
	            }

	            $total_quality = 0;
        		if(!empty($total_today_production)){
            		$total_quality = round(((($total_today_production - $total_rejection) / $total_today_production) * 100),2);
        		}
        		$total_oee = round(($availability_total * $parformance_today * $total_quality) / 10000,2);

        		$row_data = new stdClass();
        		if($company_id == 100 || $company_id == 150){
	        		$row_data->fromdate = date('d/m/Y',strtotime($fromdate));
        		}else{
	        		$row_data->fromdate = $fromdate;
        		}
	        	$row_data->shift_name = $srow->shift_name;
	        	$row_data->shift_hours = $srow->hour_start_time.'-'.$srow->hour_end_time;
	        	$row_data->location_name = $resource->location_name;
	        	$row_data->model_name = $plant_list[0]->mould_name ?? '';
	        	$row_data->model_id = $model_id ?? '';
	        	$row_data->sap_code = $sap_code;
	        	$row_data->minutes_diff = $hourly_plan_production > 0 ? $available_minutes : 0;
	        	$row_data->npa_time = $npa_time ?? 0;
		        $row_data->plan_production = $hourly_plan_production ?? 0;
		        $row_data->production_weight = 0;
		        $row_data->actual_production = 0; //$actual_production
		        $row_data->total_shot = $total_today_production;
		        $row_data->difference = $difference;
		        $row_data->achivement = $achivement;
		        $row_data->total_rejection = $total_rejection;
		        $row_data->rejection_parc = $rejection_parc;
		        $row_data->uptime = $todayuptime;
		        $row_data->downtime_new = $downtime_new;
		        $row_data->total_downtime = $total_downtime_count;
		        $row_data->downtime_parcentage = $downtime_parcentage;
		        $row_data->availability_total = $availability_total;
		        $row_data->parformance_today = $parformance_today;
		        $row_data->total_quality = $total_quality;
		        $row_data->total_oee = $total_oee;
		        $dataList[] = $row_data;
        	}

        }
        // exit();

        return array("dataList"=>$dataList,"model_ids_arr"=>$model_ids_arr);
        // echo "<pre>";print_r($dataList);exit();
	}
	public function get_machine_data($resource_id,$fromdate,$company_id = 0,$dashboard_type = ""){
		if(!$resource_id){
			return false;
		}
		if($company_id == 0){
			$company_id = $this->company_id;
		}
		$dataList = array();
		$tablename = "plc_floattable_".$resource_id."_countbool"; 
		$resource = $this->Sitefunction->getIdWiseData("locations","location_id",$resource_id);
        $shift_hours = $this->ComputerVisionModel->shift_Hours_list($company_id,0);
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
        $shiftstartt = $fromdate.' '.$startTimett;

        if(empty($shift_hours) || $shift_hours == false){
        	return false;
        }
        $tagdata = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row");
        $tag_id = !empty($tagdata) ? 'tag'.$tagdata->tag_id : '';
        $tagid = !empty($tagdata) ? $tagdata->tag_id : '';
        $productionTagList = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$resource_id, 'parameter_datatype'=>1,'parameter_name'=>'counter'));
        $production_tag = "";
        if(!empty($productionTagList)){
            $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag".$productionTagList->tag_id."' ");
            if($rCheck->num_rows() > 0) {
                $production_tag = "tag".$productionTagList->tag_id;
            }
        }
        $to_time = strtotime(CURRENT_DATETIME);
        $from_time = strtotime($shiftstartt);
        $working_minutesa = round(abs($to_time - $from_time) / 60);

        $sql = "SELECT TIMESTAMPDIFF(MINUTE, '".$shiftstartt."', NOW()) * AVG(plan_production_minutes) AS planned_production FROM tbl_production_planning_data WHERE resource_id = ".$resource_id." AND production_status = '0' AND  starttime_working > '".$shiftstartt."'";
        $resplant = $this->db->query($sql);
        $plann_prod_nos = $resplant->num_rows() > 0 && !empty($resplant->row()->planned_production) ? round($resplant->row()->planned_production) : 0;

        $ideal_cycle_time = $this->idealCycleTime($resource_id,$fromdate);
        // echo $this->db->last_query();exit();
        $daily_array = array();$daily_rejection = array();$production_array = array();$oee_array = array();
        $i_count = 0;
        $d_count = 0;
        $today_shot = 0;
        $today_rejection = 0;
        $today_downtime = 0;
        $today_uptime = 0;
        $non_working_time = 0;
        $today_actual_prod = 0;
        $plan_production_total = 0;
        $uk = 0;
        $current_hour_production = 0;
        $rejection_total = 0;
        foreach ($shift_hours as $key => $srow){  
        	$npa_time = $srow->npa_time ?? 0;
        	$minutes_diff = !empty($srow->MinuteDiff) ? $srow->MinuteDiff : 0;
        	$reason_hours = !empty($srow->hour_start_time) ? date('H',strtotime($srow->hour_start_time)) : 0;
        	$achivement = 0;
            $next_day = date('Y-m-d',strtotime($fromdate.'+1 day'));
            if($d_count > 0){
                $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                $formdate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_start_time));
            }else{
                if(strtotime($srow->hour_start_time) >  strtotime($srow->hour_end_time) || $srow->hour_end_time == '23:59:59' ){
                    if($srow->hour_end_time == '23:59:59'){
                        $todate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_end_time));
                    }else{
                        $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                    }
                    $d_count++;
                }else{
                    $todate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_end_time));
                }
                $formdate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_start_time));
            }
            $hour_active = date('H:i',strtotime($srow->hour_end_time));

            if(strtotime($todate) <= strtotime(CURRENT_DATETIME)){
                $non_working_time = $non_working_time + $npa_time;
            }

            $plant_list = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"model_id,mould_name,total_plan_production,starttime_working,endtime_working,available_minutes",array("DATE(report_date)"=>$fromdate,"production_status"=>"0","starttime_working >= "=>$formdate,"endtime_working <= "=>$todate));
            $total_production = 0;
            $plan_production = 0;$total_uptime_minutes = 0;
            if(!empty($plant_list)){
            	foreach ($plant_list as $pkey => $value) {
            		$mould_id = $value->model_id ?? 0;
            		$active_cavities = 1;
					$cavity_weight = 0;
					$ict_frequency = 1;
					if($mould_id > 0){
						$module_data = $this->Sitefunction->getIdWiseData("tbl_mould_planning","mould_id",$mould_id);
						// $ict_frequency = $module_data->ict_frequency ?? 1;
						$ict_frequency = !empty($module_data->ict_frequency) && $module_data->ict_frequency > 0 ? $module_data->ict_frequency : 1;
		                $active_cavities = !empty($module_data) && $module_data->active_cavities > 0 ? $module_data->active_cavities : 1;
		                $cavity_weight = !empty($module_data) && $module_data->cavity_weight > 0 ? round($module_data->cavity_weight / 1000,7) : 0;
					}
            		if($dashboard_type != 'textile'){
            			$plan_production = $value->total_plan_production ?? 0;
            		}
            		$ideal_cycle_time = $this->get_ideal_cycle_time_new($mould_id,$resource_id);
            		$plan_fromdate = $value->starttime_working ?? $formdate;
            		$plan_todate = $value->endtime_working ?? $todate;
            		$available_minutes = $value->available_minutes ?? 0;

            		// uptime
		            $uptime_arg = array("table_name"=>$tablename,"fromdate"=>$plan_fromdate,"todate"=>$plan_todate,"tag_id"=>$tag_id,"tag_status"=>"1");
					$timeupuptime = $this->IOTModel->getUptime($uptime_arg);
					$timeup_minutes = !empty($timeupuptime) ? round($timeupuptime * $ict_frequency) : 0;
					$total_uptime_minutes = !empty($timeup_minutes) ? $timeup_minutes : 0; 
					$today_uptime = $today_uptime + $total_uptime_minutes;

					
					if($dashboard_type == 'textile'){
						$plan_production = round($cavity_weight * $available_minutes,2);
					}
					if(strtotime($todate) <= strtotime(CURRENT_DATETIME)){
						// echo 'cavity weight = '.$cavity_weight.' Available minutes = '.$available_minutes.'<br>';
						$downtoday = $available_minutes - $timeup_minutes;
						// 08/05/2023 downtime can not be negative
						$total_downtime = $downtoday > 0 ? $downtoday : 0;
						$plan_production_total = $plan_production_total +  $plan_production;
					}else{
						$to_time = strtotime(CURRENT_DATETIME);
						$from_time = strtotime($value->starttime_working);
						$minutes_work = round(abs($to_time - $from_time) / 60,2);
						$perminutes_prod = round($plan_production / $available_minutes,2);
						$new_production = round($perminutes_prod * $minutes_work);
						$plan_production_total = $plan_production_total +  $new_production;
						$downtoday = round($minutes_work - $timeup_minutes);
						// 08/05/2023 downtime can not be negative
						$total_downtime = $downtoday > 0 ? $downtoday : 0;
					}
					// Actual production
		            $array_arg2 = array("tablename"=>$tablename,"tag_id"=>$tag_id,"production_tag"=>$production_tag,"fromdate"=>$plan_fromdate,"todate"=>$plan_todate,);
		            $tag_data = $this->IOTModel->get_count_bool_data($array_arg2);

		            if($dashboard_type == 'textile'){
		            	$total_production = !empty($tag_data->$production_tag) ? round($tag_data->$production_tag * $cavity_weight,2) : 0;
		            }else{
		            	$total_production = !empty($tag_data->$production_tag) ? $tag_data->$production_tag * $active_cavities : 0;
		            }
		            $last_hour = strtotime(CURRENT_DATETIME) - 3600;
		            if($last_hour >= strtotime($formdate) && $last_hour <= strtotime($todate)){
		            	$current_hour_production = $total_production;
		            }
		            // if(strtotime($todate) <= strtotime(CURRENT_DATETIME)){
		            	$today_actual_prod = $today_actual_prod + $total_production;
		            	$today_shot = $today_shot + ($tag_data->$production_tag ?? 0);
		            // }
					$reason_date = !empty($tag_data) ? date('Y-m-d',strtotime($tag_data->shift_time)) : $fromdate;

					// downtime trend
		        	$array_arg = array("table_name"=>$tablename,"fromdate"=>$plan_fromdate,"todate"=>$plan_todate,"tag_id"=>$tag_id,"tag_status"=>"0");
		            $total_timeup = $this->IOTModel->getUptime($array_arg);
		            // $total_downtime = !empty($total_timeup) ? $total_timeup: 0;
		            $today_downtime = $today_downtime + $total_downtime;

		            // rejected trend
		            $array_arg_new = array("resource_id"=>$resource_id,"tag_id"=>$tagid,"reason_date"=>$fromdate,"reason_hour"=>$reason_hours,"hour_id"=>$srow->id);
		            $rejection_qty = $this->SitefunctionIot->rejected_qty($array_arg_new);
		            $rejection_total = $rejection_total + $rejection_qty; 
		            $uk++;
            	}
            }
        }
        $total_running_time = round($working_minutesa - $non_working_time);
        $today_availability = 0;
        if(!empty($today_uptime) && $total_running_time > 0){
            $today_availability = round((($today_uptime / $total_running_time) * 100),2);
        }
        $today_parformance = 0;
        if(!empty($ideal_cycle_time) && !empty($today_shot) && !empty($today_uptime)){
            $today_parformance = round(((($ideal_cycle_time * $today_shot) / $today_uptime) * 100),2);
        }
        // echo 'ideal cycle time : '.$ideal_cycle_time.', Actual production : '.$today_actual_prod.', uptime : '.$today_uptime;
        $today_quality = 0;
        if(!empty($today_actual_prod)){
            $today_quality = round(((($today_actual_prod - $today_rejection) / $today_actual_prod) * 100),2);
        }
        $today_oee =  0;
        if(!empty($today_availability) && !empty($today_parformance) && !empty($today_quality)){
            $today_oee = round(($today_availability * $today_parformance * $today_quality) / 10000,2); //
        }
        $oee_max =  0;
        if(!empty($today_oee)){
            $oee_max = round((($today_oee * 30) / 100) + $today_oee,2);
        }

        $dataList['today_shot'] = $today_shot;
        $dataList['current_hour_production'] = $current_hour_production;
        $dataList['today_rejection'] = $today_rejection;
        $dataList['today_downtime'] = $today_downtime;
        $dataList['today_uptime'] = $today_uptime;
        $dataList['today_production_time'] =  $total_running_time;
        $dataList['today_production_nos'] =  $plann_prod_nos;
        $dataList['today_actual_prod'] =  $today_actual_prod;
        $dataList['rejection_total'] =  $rejection_total;
        $dataList['ideal_cycle_time'] =  $ideal_cycle_time;

        $dataList['today_availability'] =  $today_availability;
        $dataList['today_parformance'] =  $today_parformance;
        $dataList['today_quality'] =  $today_quality;
        $dataList['today_oee'] =  $today_oee;
        $dataList['oee_max'] =  $oee_max;
        $dataList['plan_production_total'] =  $plan_production_total;

        // $dataList['hourl_downtime'] = $daily_array;
        // $dataList['hourl_rejection'] = $daily_rejection;
        // $dataList['hourl_production'] = $production_array;
        // $dataList['hourl_oee'] = $oee_array;
        return $dataList;
	}
	public function hourly_chart($resource_id,$fromdate = '',$report_type = ""){
		if(!$resource_id){
			// return false;
		}
		$dataList = array();
		$tablename = "plc_floattable_".$resource_id."_countbool"; 
		$resource = $this->Sitefunction->getIdWiseData("locations","location_id",$resource_id);
        $shift_hours = $this->ComputerVisionModel->shift_Hours_list($this->company_id,0);
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
        $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
        $shiftstartt = $fromdate.' '.$startTimett;
        // echo "<pre>";print_r($shift_hours);
        if(empty($shift_hours) || $shift_hours == false){
        	return false;
        }
        $tagdata = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row");
        $tag_id = !empty($tagdata) ? 'tag'.$tagdata->tag_id : '';
        $tagid = !empty($tagdata) ? $tagdata->tag_id : '';
        $productionTagList = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$resource_id, 'parameter_datatype'=>1,'parameter_name'=>'counter'));
        $production_tag = "";
        if(!empty($productionTagList)){
            $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag".$productionTagList->tag_id."' ");
            if($rCheck->num_rows() > 0) {
                $production_tag = "tag".$productionTagList->tag_id;
            }
        }
        $to_time = strtotime(CURRENT_DATETIME);
        $from_time = strtotime($shiftstartt);
        $working_minutesa = round(abs($to_time - $from_time) / 60);


        // $result_plant = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"SUM(total_plan_production) AS total_plan_production",array("DATE(report_date)"=>$fromdate,"starttime_working <= " => CURRENT_DATETIME),"","","","row");
        // $plann_prod_nos = !empty($result_plant) ? round($result_plant->total_plan_production) : 0;


        $ideal_cycle_time = $this->idealCycleTime($resource_id,$fromdate);

        $daily_array = array();$daily_rejection = array();$production_array = array();$oee_array = array();
        $i_count = 0;
        $d_count = 0;
        $today_shot = 0;
        $today_rejection = 0;
        $today_downtime = 0;
        $today_uptime = 0;
        $non_working_time = 0;
        $today_actual_prod = 0;
        $uk = 0;
        $plann_prod_nos = 0;
        foreach ($shift_hours as $key => $srow){  
        	$npa_time = $srow->npa_time ?? 0;
        	$minutes_diff = !empty($srow->MinuteDiff) ? $srow->MinuteDiff : 0;
        	$reason_hours = !empty($srow->hour_start_time) ? date('H',strtotime($srow->hour_start_time)) : 0;
        	$achivement = 0;
            $next_day = date('Y-m-d',strtotime($fromdate.'+1 day'));
            if($d_count > 0){
                $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                $formdate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_start_time));
            }else{
                if(strtotime($srow->hour_start_time) >  strtotime($srow->hour_end_time) || $srow->hour_end_time == '23:59:59' ){
                    if($srow->hour_end_time == '23:59:59'){
                        $todate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_end_time));
                    }else{
                        $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                    }
                    $d_count++;
                }else{
                    $todate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_end_time));
                }
                $formdate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_start_time));
            }
            $hour_active = date('H:i',strtotime($srow->hour_end_time));

            if(strtotime($todate) <= strtotime(CURRENT_DATETIME)){
                $non_working_time = $non_working_time + $npa_time;
            }
            $plant_list = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"model_id,mould_name,total_plan_production,starttime_working,endtime_working,available_minutes",array("DATE(report_date)"=>$fromdate,"production_status"=>"0","starttime_working >= "=>$formdate,"endtime_working <= "=>$todate));
            $total_production = 0;
            $plan_production = 0;$total_uptime_minutes = 0;
            if(!empty($plant_list)){
            	foreach ($plant_list as $pkey => $value) {
            		$mould_id = $value->model_id ?? 0;
            		$plan_fromdate = $value->starttime_working ?? $formdate;
            		$plan_todate = $value->endtime_working ?? $todate;
            		$available_minutes = $value->available_minutes ?? 0;

            		$active_cavities = 1;
					$model_data = $this->Sitefunction->getIdWiseData("tbl_mould_planning","mould_id",$mould_id);
		            $active_cavities = !empty($model_data) && $model_data->active_cavities > 0 ? $model_data->active_cavities : 1;
		            $cavity_weight = !empty($model_data) && $model_data->cavity_weight > 0 ? round($model_data->cavity_weight / 1000,7) : 0;
		            // $ict_frequency = $model_data->ict_frequency ?? 1;
		            $ict_frequency = !empty($model_data->ict_frequency) && $model_data->ict_frequency > 0 ? $model_data->ict_frequency : 1; 

            		// uptime
            		$ideal_cycle_time = $this->get_ideal_cycle_time_new($mould_id,$resource_id);
		            $uptime_arg = array("table_name"=>$tablename,"fromdate"=>$plan_fromdate,"todate"=>$plan_todate,"tag_id"=>$tag_id,"tag_status"=>"1");
					$uptime_new = $this->IOTModel->getUptime($uptime_arg);
					$timeup_minutes = !empty($uptime_new) ? round($uptime_new * $ict_frequency) : 0;
					$total_uptime_minutes = !empty($timeup_minutes) ? $timeup_minutes : 0; 
					$today_uptime = $today_uptime + $total_uptime_minutes;
					
		            if(!empty($report_type) && $report_type == 'textile'){
		            	$plan_production = round($cavity_weight * $available_minutes,2);
		            }else{
		            	$plan_production = $value->total_plan_production ?? 0;
		            }
		            if(strtotime($todate) <= strtotime(CURRENT_DATETIME)){
						$downnwe = $available_minutes - $timeup_minutes;
						$total_downtime = $downnwe > 0 ? $downnwe : 0;
						$plann_prod_nos = $plann_prod_nos + $plan_production;
					}else{
						$to_time = strtotime(CURRENT_DATETIME);
						$from_time = strtotime($value->starttime_working);
						$minutes_work = round(abs($to_time - $from_time) / 60,2);
						$perminutes_prod = round($plan_production / $available_minutes,2);
						$new_production = round($perminutes_prod * $minutes_work);
						$plann_prod_nos = $plann_prod_nos +  $new_production;
						$downnwe = round($minutes_work - $timeup_minutes);
						$total_downtime = $downnwe > 0 ? $downnwe : 0;
					}
		            // if(strtotime($todate) <= strtotime(CURRENT_DATETIME)){
		            	// $plann_prod_nos = $plann_prod_nos + $plan_production;
		            // }
					// Actual production
		            $array_arg2 = array("tablename"=>$tablename,"tag_id"=>$tag_id,"production_tag"=>$production_tag,"fromdate"=>$plan_fromdate,"todate"=>$plan_todate,);
		            $tag_data = $this->IOTModel->get_count_bool_data($array_arg2);
		            $shots = !empty($tag_data->$production_tag) ? $tag_data->$production_tag : 0;
		            if(!empty($report_type) && $report_type == 'textile'){
		            	$total_production = !empty($tag_data->$production_tag) ? $tag_data->$production_tag * $cavity_weight : 0;
		            }else{
		            	$total_production = !empty($tag_data->$production_tag) ? $tag_data->$production_tag * $active_cavities : 0;
		            }
		            // if(strtotime($todate) <= strtotime(CURRENT_DATETIME)){
		            	$today_actual_prod = $today_actual_prod + $total_production;
		            	$today_shot = $today_shot + ($tag_data->$production_tag ?? 0);
		            // }
					$reason_date = !empty($tag_data) ? date('Y-m-d',strtotime($tag_data->shift_time)) : $fromdate;

					// downtime trend
		        	$array_arg = array("table_name"=>$tablename,"fromdate"=>$plan_fromdate,"todate"=>$plan_todate,"tag_id"=>$tag_id,"tag_status"=>"0");
		            $total_timeup = $this->IOTModel->getUptime($array_arg);
		            // $total_downtime = !empty($total_timeup) ? $total_timeup: 0;
		            $today_downtime = $today_downtime + $total_downtime;
		        	$daily_array[$uk]->shift_hour = $hour_active;
		            if(strtotime($todate) <= strtotime(CURRENT_DATETIME)){
		            	$daily_array[$uk]->downtime = $total_downtime;
		            }else{
		            	$daily_array[$uk]->downtime = 0;
		            }
		            if($total_downtime && $available_minutes){
		                $downtime_parcentage  = round((($total_downtime / $available_minutes)  * 100),2); 
		            }else{
		                $downtime_parcentage = 0;
		            }
		            if(strtotime($todate) <= strtotime(CURRENT_DATETIME)){
		            	$daily_array[$uk]->downtime_parcentage = $downtime_parcentage;
		            }else{
		            	$daily_array[$uk]->downtime_parcentage = 0;
		            }

		            // production trend
		            $production_array[$uk]->shift_hour = $hour_active;
		            if(strtotime($todate) <= strtotime(CURRENT_DATETIME)){
						$production_array[$uk]->actual_production = !empty($total_production) ? $total_production : 0;
		            	$production_array[$uk]->plan_production = $plan_production ?? 0;
		            }else{
		            	$production_array[$uk]->actual_production = 0;
		            	$production_array[$uk]->plan_production = 0;
		            }

		            // rejected trend
		            $array_arg_new = array("resource_id"=>$resource_id,"tag_id"=>$tag_id,"reason_date"=>$reason_date,"reason_hour"=>$reason_hours,"hour_id"=>$srow->id);
		            $rejection_qty = $this->SitefunctionIot->rejected_qty($array_arg_new);

		            $daily_rejection[$uk]->shift_hour = $hour_active;
		            $daily_rejection[$uk]->rejection_qty = $rejection_qty ?? 0;
		            $daily_rej_per = 0;
		            if($rejection_qty){
		            	$today_rejection = $today_rejection + $rejection_qty;
		                $daily_rej_per = round((($rejection_qty / $total_production) * 100),2);
		            }
		            $daily_rejection[$uk]->rejection_parcentage = $daily_rej_per;

		            // oee trend
		            $idctime = !empty($ideal_cycle_time) ? $ideal_cycle_time : 0;
		            $parformance_hour = 0;
		            if($idctime > 0 && $shots > 0 && $total_uptime_minutes > 0){
		            	// $parformance_hour = round((($idctime * $shots) / $total_uptime_minutes)*100,2);
		            	$parformance_hour = round(((($idctime * $shots) / $total_uptime_minutes) * 100),2);
		            }
		            $quality_hour = 0;
		            if($total_production > 0){
		            	$quality_hour = round((($total_production - $rejection_qty) / $total_production) * 100,2);
		            }
		            $availability_hour = 0;
		            if(!empty($total_uptime_minutes) && $available_minutes > 0){
		            	$availability_hour = round(($total_uptime_minutes /  $available_minutes) * 100 ,2);
		            }
		            $hour_oee = 0;
		            if(strtotime($todate) <= strtotime(CURRENT_DATETIME)){
		                if(!empty($parformance_hour) && !empty($quality_hour) && !empty($availability_hour)){
		                    $hour_oee = round(($availability_hour * $parformance_hour * $quality_hour) / 10000,2);
		                }
		            }
		            $oee_array[$uk]->shift_hour = $hour_active;
		            $oee_array[$uk]->oee_trend_data = $hour_oee;
		            $uk++;
            	}
            }
            // echo "<pre>";print_r($oee_array);exit;
        }
        $total_running_time = round($working_minutesa - $non_working_time);
        $today_availability = 0;
        if(!empty($today_uptime) && $total_running_time > 0){
            $today_availability = round((($today_uptime / $total_running_time) * 100),2);
        }
        $today_parformance = 0;
        if(!empty($ideal_cycle_time) && !empty($today_shot) && !empty($today_uptime)){
            $today_parformance = round(((($ideal_cycle_time * $today_shot) / $today_uptime) * 100),2);
        }
        $today_quality = 0;
        if(!empty($today_actual_prod)){
            $today_quality = round(((($today_actual_prod - $today_rejection) / $today_actual_prod) * 100),2);
        }
        $today_oee =  0;
        if(!empty($today_availability) && !empty($today_parformance) && !empty($today_quality)){
            $today_oee = round(($today_availability * $today_parformance * $today_quality) / 10000,2); //
        }
        $oee_max =  0;
        if(!empty($today_oee)){
            $oee_max = round((($today_oee * 30) / 100) + $today_oee,2);
        }

        $dataList['today_shot'] = $today_shot;
        $dataList['today_rejection'] = $today_rejection;
        $dataList['today_downtime'] = $today_downtime;
        $dataList['today_uptime'] = $today_uptime;
        $dataList['today_production_time'] =  $total_running_time;
        $dataList['today_production_nos'] =  $plann_prod_nos;
        $dataList['today_actual_prod'] =  $today_actual_prod;

        $dataList['today_availability'] =  $today_availability;
        $dataList['today_parformance'] =  $today_parformance;
        $dataList['today_quality'] =  $today_quality;
        $dataList['today_oee'] =  $today_oee;
        $dataList['oee_max'] =  $oee_max;

        $dataList['hourl_downtime'] = $daily_array;
        $dataList['hourl_rejection'] = $daily_rejection;
        $dataList['hourl_production'] = $production_array;
        $dataList['hourl_oee'] = $oee_array;
        return $dataList;
	}
	public function daily_chart_list($resource_id,$todate = '',$report_type = ""){
		$dataList = array();
		$tablename = "plc_floattable_".$resource_id."_countbool"; 
        $tagdata = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row");
        $tag_id = !empty($tagdata) ? 'tag'.$tagdata->tag_id : '';
        $tagid = !empty($tagdata) ? $tagdata->tag_id : '';
        $productionTagList = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$resource_id, 'parameter_datatype'=>1,'parameter_name'=>'counter'));
        $production_tag = "";
        if(!empty($productionTagList)){
            $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag".$productionTagList->tag_id."' ");
            if($rCheck->num_rows() > 0) {
                $production_tag = "tag".$productionTagList->tag_id;
            }
        }
        $downtime_array = $production_array = $rejection_array = array();
        $fromdate = date('Y-m-d',strtotime('-6 days'));
        $startTime = strtotime( $fromdate );
        $endTime = strtotime( $todate );
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
        $shift_start_time = !empty($shiftdays) ? $todate.' '.$shiftdays->start_time : $todate.' '.'00:00:00';
        $working_days = !empty($shiftdays->working_days) ? explode(",", $shiftdays->working_days) : array();
        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $working_hor = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        $k = 0;
        for ( $i = $startTime; $i <= $endTime; $i = $i + 86400 ) {
            $shift_date = date('Y-m-d', $i);
            $selected_day = date('l', strtotime($shift_date));
            if(!in_array($selected_day,$working_days)){
            	continue;
            }
            $production_array[$k]->date_year = date('d',strtotime($shift_date));
            $downtime_array[$k]->date_year = date('d',strtotime($shift_date));
            $rejection_array[$k]->date_year = date('d',strtotime($shift_date));
            $shift_start_time = !empty($shiftdays) ? $shift_date.' '.$shiftdays->start_time : '00:00:00';
            $shift_end_time = date("Y-m-d H:i:s", strtotime('+'.$working_hor.' hours', strtotime($shift_start_time)));
            $plant_npa_list = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"SUM(total_hourly_npa) as total_npa",array("DATE(report_date)"=>$shift_date,"production_status"=>"0"),"","","","row");
            $total_npa = !empty($plant_npa_list) ? round($plant_npa_list->total_npa) : 0;
            if(!empty($report_type) && $report_type == 'textile'){
            	$plan_production = 0;
            }else{
            	$plant_list = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"SUM(total_plan_production) as total_plan_production",array("DATE(report_date)"=>$shift_date,"production_status"=>"0"),"","","","row");
            	$plan_production = !empty($plant_list) ? round($plant_list->total_plan_production) : 0;
            }
            $model_list = $this->get_active_model($resource_id,$shift_date);
            $actual_production = 0;
            $downtime = 0;
            $reason_date = $shift_date;
            if(!empty($model_list)){
            	foreach ($model_list as $md_key => $md_row) {
            		$md_starttime = $md_row->starttime ?? $shift_start_time;
            		$md_endtime = $md_row->endtime ?? $shift_end_time;
            		$active_cavities = $md_row->active_cavities ?? 1;
            		$available_minutes = $md_row->available_minutes ?? 0;
            		$cavity_weight = !empty($md_row->cavity_weight) ? round($md_row->cavity_weight / 1000,7) : 0;
            		if(!empty($report_type) && $report_type == 'textile'){
            			$md_plan = round($cavity_weight * $available_minutes,2);
            			$plan_production = $plan_production + $md_plan;
            		}
            		// Actual production 
            		$array_arg1 = array("tablename"=>$tablename,"tag_id"=>$tag_id,"production_tag"=>$production_tag,"fromdate"=>$md_starttime,"todate"=>$md_endtime,);
                    $tag_data = $this->IOTModel->get_count_bool_data($array_arg1);
                    $reason_date = !empty($tag_data) ? date('Y-m-d',strtotime($tag_data->shift_time)) : $shift_date;
                    if(!empty($report_type) && $report_type == 'textile'){
                    	$md_production = !empty($tag_data->$production_tag) ? round($tag_data->$production_tag * $cavity_weight) : 0;
                    }else{
                    	$md_production = !empty($tag_data->$production_tag) ? round($tag_data->$production_tag * $active_cavities) : 0;
                    }
                    $actual_production = $actual_production + $md_production;

                    // downtime 
                    $array_arg = array("table_name"=>$tablename,"fromdate"=>$md_starttime,"todate"=>$md_endtime,"tag_id"=>$tag_id,"tag_status"=>"0");
                    $total_timeup = $this->IOTModel->getUptime($array_arg);
                    $total_downtime = !empty($total_timeup) ? $total_timeup: 0;
                    $downtime = $downtime + $total_downtime;
            	}
            }
            if($downtime > 0){
            	$dowtime = $downtime - $total_npa;
            	$total_downtime_new = ($dowtime > 0 ? $dowtime : 0);
            }else{
            	$total_downtime_new = 0;
            }

            $array_arg_new = array("resource_id"=>$resource_id,"tag_id"=>$tagid,"reason_date"=>$fromdate);
            $rejection_qty = $this->SitefunctionIot->rejected_qty($array_arg_new);

            $production_array[$k]->actual_production = $actual_production;
            $production_array[$k]->plan_production = $plan_production;

            if(!empty($total_downtime_new)){
                $downtime_parcentage = round((($total_downtime_new / 1440) * 100),2);
            }else{
                $downtime_parcentage = 0;
            }
            $downtime_array[$k]->downtime_parcentage = $downtime_parcentage;
            $downtime_array[$k]->downtime = $total_downtime_new;

            $rejection_parc = 0;
            if(!empty($rejection_qty) && $rejection_qty > 0 && !empty($actual_production)){
                $rejection_parc = round((($rejection_qty / $actual_production) * 100),2);
            }

            $rejection_array[$k]->rejection_parcentage = $rejection_parc;
            $rejection_array[$k]->rejection_qty = $rejection_qty ?? 0;

            $k++;
        }
        $dataList['production_array'] = $production_array;
        $dataList['downtime_array'] = $downtime_array;
        $dataList['rejection_array'] = $rejection_array;
        // print_r($dataList);exit;
        return $dataList;
	}
	public function get_active_model_data($resource_id,$todate){
		$res = $this->db->query("SELECT md.* FROM tbl_production_planning AS tp JOIN tbl_mould_planning AS md ON md.mould_id = tp.mould_id WHERE tp.location_id = ".$resource_id." AND tp.production_status = 1 AND md.deleted_at = '0000-00-00 00:00:00' AND tp.deleted_at = '0000-00-00 00:00:00' AND '".CURRENT_DATETIME."' BETWEEN STR_TO_DATE(CONCAT(tp.start_date,' ',tp.start_time),'%Y-%m-%d %H:%i:%s') AND STR_TO_DATE(CONCAT(tp.end_date,' ',tp.end_time),'%Y-%m-%d %H:%i:%s') GROUP BY md.mould_id");
		// $res = $this->db->query("SELECT * FROM tbl_mould_planning WHERE mould_id = 795");
		if($res->num_rows() > 0){
			$model_data = $res->row();
			if(!empty($model_data->model_image)){
				$model_img = IMAGES_UPLOAD_DISPLAY_PATH."model_image/".$model_data->model_image;
				$model_data->model_image = file_exists($model_img) ? site_url().$model_img : '';
			}
			return $model_data;
		}else{
			return false;
		}
	}
	public function get_active_sku($resource_id,$today){
		$res = $this->db->query("SELECT md.mould_name AS SKU_LIST FROM tbl_production_planning AS tp JOIN tbl_mould_planning AS md ON md.mould_id = tp.mould_id WHERE tp.location_id = ".$resource_id." AND tp.production_status = 1 AND md.deleted_at = '0000-00-00 00:00:00' AND tp.deleted_at = '0000-00-00 00:00:00' AND '".CURRENT_DATETIME."' BETWEEN STR_TO_DATE(CONCAT(tp.start_date,' ',tp.start_time),'%Y-%m-%d %H:%i:%s') AND STR_TO_DATE(CONCAT(tp.end_date,' ',tp.end_time),'%Y-%m-%d %H:%i:%s') GROUP BY md.mould_id");
		// 20/02/2023
		// $res = $this->db->query("SELECT mould_name AS SKU_LIST FROM tbl_production_planning_data where resource_id = ".$resource_id." AND '".CURRENT_DATETIME."' BETWEEN starttime_working AND endtime_working");
		// 28/12/2022
		// $res = $this->db->query("SELECT group_concat(distinct(mould_name)) AS SKU_LIST FROM tbl_production_planning_data where resource_id = ".$resource_id." AND DATE(report_date) = '".$today."';");
		if($res->num_rows() > 0){
			return $res->row()->SKU_LIST;
		}else{
			return false;
		}
	}
	public function get_sap_code($resource_id,$today){
		$res = $this->db->query("SELECT md.sap_code FROM tbl_mould_planning AS md JOIN tbl_production_planning_data AS pp ON pp.model_id = md.mould_id WHERE pp.resource_id =  ".$resource_id." AND '".CURRENT_DATETIME."' BETWEEN pp.starttime_working AND pp.endtime_working;");
		// 28/12/2022
		// $res = $this->db->query("SELECT group_concat(distinct(mould_name)) AS SKU_LIST FROM tbl_production_planning_data where resource_id = ".$resource_id." AND DATE(report_date) = '".$today."';");
		if($res->num_rows() > 0){
			return $res->row()->sap_code;
		}else{
			return false;
		}
	}
	public function get_active_model($resource_id,$today){
		$res = $this->db->query("SELECT pp.model_id,pp.mould_name,MIN(pp.starttime_working) AS starttime,MAX(pp.endtime_working) AS endtime,mp.active_cavities,mp.cavity_weight,mp.ict_frequency,mp.sap_code,SUM(total_plan_production) AS total_plan_production,SUM(available_minutes) AS available_minutes,SUM(total_hourly_npa) AS hourly_npa FROM tbl_production_planning_data AS pp JOIN tbl_mould_planning AS mp ON mp.mould_id = pp.model_id WHERE pp.resource_id = ".$resource_id." AND DATE(pp.report_date) = '".$today."' GROUP BY pp.model_id,pp.planned_id");
		// AND pp.production_status = '0'
		if($res->num_rows() > 0){
			return $res->result();
		}else{
			return false;
		}
	}
	public function get_shift_planned_production($arg = array()){
		$res = $this->db->query("SELECT pp.model_id,pp.mould_name,MIN(pp.starttime_working) AS starttime,MAX(pp.endtime_working) AS endtime,mp.active_cavities,mp.cavity_weight,mp.cavity_weight,mp.sap_code,SUM(total_plan_production) AS total_plan_production,SUM(available_minutes) AS available_minutes,SUM(total_hourly_npa) AS hourly_npa FROM tbl_production_planning_data AS pp JOIN tbl_mould_planning AS mp ON mp.mould_id = pp.model_id WHERE pp.resource_id = ".$arg['resource_id']." AND pp.production_status = '0' AND pp.starttime_working >= '".$arg['starttime']."' AND pp.endtime_working <= '".$arg['endtime']."' GROUP BY pp.model_id");
		if($res->num_rows() > 0){
			return $res->result();
		}else{
			return false;
		}
	}
	public function getlocationModel($location_id){
		$today = date('Y-m-d');
		$res = $this->db->query("SELECT q.* FROM(select id,location_id,mould_id,start_time,start_date,end_time,end_date,concat(start_date,' ',start_time) as fromdate,concat(end_date,' ',end_time) AS to_date from tbl_production_planning where date('".$today."') between start_date AND end_date AND production_status = '1' AND deleted_at = '0000-00-00 00:00:00' AND location_id = ".$location_id.") AS q WHERE '".CURRENT_DATETIME."' BETWEEN q.fromdate AND q.to_date");
		if($res->num_rows() > 0){
			return $res->row();
		}else{
			return false;
		}
	}
	// @Nilesh@29032024-daily-production-report-data-filter
	public function dayWiseProductionData($arg_array, $fromdate, $todate, $report_type = ""){
		$location_id = $arg_array['resource_id'] ?? 0;
		$tablename = $arg_array['tablename'] ?? "plc_floattable_".$location_id."_countbool";
		$response = array();
		// $tablename = "plc_floattable_".$location_id."_countbool";
		$locaiton = $this->Sitefunction->getIdWiseData("locations","location_id",$location_id);
		$company_id = !empty($this->company_id) ? $this->company_id : $locaiton->company_id;
		$tags_list = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row");
        $tag_id = !empty($tags_list) ? 'tag'.$tags_list->tag_id : ''; 
        $tagid = !empty($tags_list) ? $tags_list->tag_id : ''; 

        $productionTagList = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$location_id, 'parameter_datatype'=>1,'parameter_name'=>'counter'));
        $production_tag = "";
        if(!empty($productionTagList)){
            $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag".$productionTagList->tag_id."' ");
            if($rCheck->num_rows() > 0) {
                $production_tag = "tag".$productionTagList->tag_id;
            }
        }

        // $npa_count = $this->get_npa($company_id);
        // $total_npa_day = $npa_count ?? 0;

        // $minutes_diff_all = $this->getTotalShiftMinutes($company_id);

        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;

        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        // $working_days = !empty($shiftStart->working_days) ? explode(",", $shiftStart->working_days) : array();
        $start_Time = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';
        // $startEndTime = !empty($shiftStart->end_time) ? $shiftStart->end_time : '00:00:00';
		$startTime = strtotime($fromdate);
        $endTime = strtotime($todate);
        $j = 0;
		$model_ids_arr = array();
        for ( $i = $startTime; $i <= $endTime; $i = $i + 86400 ) {
            $shift_date = date('Y-m-d', $i);
            // $selected_day = date('l', strtotime($shift_date));
        	$start_date = $shift_date.' '.$start_Time;
            $end_date = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($start_date)));
            $array_arg = array("tablename"=>$tablename,"tag_id"=>$tag_id,"production_tag"=>$production_tag,"fromdate"=>$start_date,"todate"=>$end_date,);
            $shots_data = $this->IOTModel->get_count_bool_data($array_arg);
            // $all_shots = !empty($shots_data->$production_tag) ? $shots_data->$production_tag : 0;
            $plnned_shots = 0;
            $plant_list = $this->get_active_model($location_id,$shift_date); // get active plant list 
			// echo $this->db->last_query();exit();
			
			// echo "<br>";

			// echo "<pre>";print_r($plant_list);exit();
            if(!empty($plant_list)){
            	foreach ($plant_list as $pkey => $prow) {
            		$difference_pd = $uptime_new = 0;
            		$no_plan_shot = 0;
            		$md_starttime = $prow->starttime ?? $start_date;
            		$md_endtime = $prow->endtime ?? $end_date;
            		$active_cavities = $prow->active_cavities ?? 1;
            		$minutes_diff = $prow->available_minutes ?? 0;
            		$total_npa = $prow->hourly_npa ?? 0;
            		$mould_name = $prow->mould_name ?? '';
            		$model_id = $prow->model_id ?? 0;
            		$sap_code = $prow->sap_code ?? ''; 
            		// $ict_frequency = $prow->ict_frequency ?? 1;
					if(!in_array($model_id,$model_ids_arr)) :
						$model_ids_arr[] = $model_id;
					endif;
            		$ict_frequency = !empty($prow->ict_frequency) && $prow->ict_frequency > 0 ? $prow->ict_frequency : 1; 
            		$cavity_weight = !empty($prow->cavity_weight) ? round($prow->cavity_weight / 1000,7) : 0;
					if($report_type == 'textile'){
						$hourly_prod = round($cavity_weight * $minutes_diff,2);
					}else{
						$hourly_prod = $prow->total_plan_production ?? 0;
					}

        			if(!empty($cavity_weight) && !empty($hourly_prod)){
        				$production_weight = round($hourly_prod * $cavity_weight,3);
        			}else{
        				$production_weight = 0;
        			}

            		$array_arg = array("tablename"=>$tablename,"tag_id"=>$tag_id,"production_tag"=>$production_tag,"fromdate"=>$md_starttime,"todate"=>$md_endtime,);
            		$tag_data = $this->IOTModel->get_count_bool_data($array_arg);
            		if($report_type == 'textile'){
		            	$actual_production = !empty($tag_data->$production_tag) ? round($tag_data->$production_tag * $cavity_weight,2) : 0;
		            	$difference_pd = round($actual_production - $hourly_prod ,2);
		            }else{
            			$actual_production = !empty($tag_data->$production_tag) ? $tag_data->$production_tag * $active_cavities : 0;
            			$difference_pd = round($hourly_prod - $actual_production);
		            }

            		$total_today_production = !empty($tag_data->$production_tag) ? $tag_data->$production_tag : 0;
            		$plnned_shots = $plnned_shots + $total_today_production;
            		$reason_date = !empty($tag_data) && !empty($tag_data->shift_time) ? date('Y-m-d',strtotime($tag_data->shift_time)) : $shift_date;
            		$achivement = 0;
		            if(!empty($hourly_prod) && !empty($actual_production)){
		                $achivement = round((round($actual_production) / round($hourly_prod)) * 100);
		            }
		            $array_argument = array("resource_id"=>$location_id,"tag_id"=>$tagid,"reason_date"=>$shift_date,"fromdate"=>$md_starttime,"todate"=>$md_endtime);
		            $array_arg_new = array("resource_id"=>$location_id,"tag_id"=>$tagid,"reason_date"=>$shift_date);
		            
		            $rejection_qty = $this->SitefunctionIot->rejectionQtyNEW($array_argument); // rejection quantity data
		            $total_rejection = !empty($rejection_qty) ? $rejection_qty : 0;
		            $rejection_parcentage = 0;
		            if($total_rejection > 0){
		                $actualProd = $actual_production > 0 ? $actual_production : 1;
		                $rejection_parcentage = round((($total_rejection / $actualProd) * 100),2);
		            }
		            $array_downtime= array("table_name"=>$tablename,"fromdate"=>$md_starttime,"todate"=>$md_endtime,"tag_id"=>$tag_id,"tag_status"=>"0");
                    $downtime = $this->IOTModel->getUptime($array_downtime); // downtime data
                    $tt_downtime = $downtime ?? 0;
                    $tt_npa = 0;
	                if(strtotime(date('Y-m-d')) == strtotime($shift_date)){
	                    $paln_data = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$location_id,"SUM(total_hourly_npa) AS working_npa,SUM(available_minutes) AS working_minutes",array("DATE(report_date)"=>$shift_date,"production_status"=>"0","starttime_working <= " => CURRENT_DATETIME),"","","","row");
	                    $tt_npa = !empty($paln_data) ? $paln_data->working_npa : 0;
	                    $total_downtime = !empty($tt_downtime) ? $tt_downtime - $tt_npa : 0;
	                }else{
	                    $total_downtime = !empty($tt_downtime) ? $tt_downtime - $total_npa : 0;
	                }
	                $downtime_count = $this->SitefunctionIot->get_downtime_count($location_id,$shift_date);
                	$downtime_reason = $this->SitefunctionIot->get_downtime_reason($location_id,$shift_date);
                	$downtime_array = $this->SitefunctionIot->get_downtime_reason_list($location_id,$shift_date);

                	$array_uptime = array("table_name"=>$tablename,"fromdate"=>$md_starttime,"todate"=>$md_endtime,"tag_id"=>$tag_id,"tag_status"=>"1");
            		$total_timeup = $this->IOTModel->getUptime($array_uptime);
            		$total_planned_production = !empty($total_timeup) ? ($total_timeup * $ict_frequency) : 0;
            		$uptime_new = $uptime_new + $total_planned_production;
            		$downtime_total = 0;
		            $downtime_parcentage = 0;
		            // new downtime 
		            $downtime_new = round($minutes_diff - $total_planned_production);
		            if($total_downtime > 0){
		                $downtime_total = $total_downtime + $downtime_count;
		                $minutes_diff_new = $minutes_diff > 0 ? $minutes_diff : 1;
		               // $downtime_parcentage  = round((($total_downtime / $minutes_diff_new)  * 100),2);
		                $downtime_parcentage  = round((($downtime_new / $minutes_diff)  * 100),2);
		            }
		            $rejection_reason = $this->SitefunctionIot->get_rejection_reason($location_id,$tagid,$shift_date);
		            // $rejection_array = $this->SitefunctionIot->get_rejection_reason_new($location_id,$tagid,$shift_date);

		            $rejection_array = $this->SitefunctionIot->rejectionReasonListNew($array_argument);


		            $shift_running_time = 0;
		            if(strtotime($md_endtime) <= strtotime(CURRENT_DATETIME)){
		                $shift_running_time = $minutes_diff;
		            }else{
		                $to_time = strtotime(CURRENT_DATETIME);
		                $from_time = strtotime($md_starttime);
		                $shift_running_time = round(abs($to_time - $from_time) / 60,2);
		            }
		            $availability_total = 0;
		            if(!empty($hourly_prod)){
		                $shiftruninng = !empty($shift_running_time) ? $shift_running_time : 1;
		                $availability_total = round((($total_planned_production / $shiftruninng) * 100),2);
		            }
		            $parformance_today = 0;
		            $ideal_cycle_time = $this->get_ideal_cycle_time_new($model_id,$location_id);
		            if(!empty($ideal_cycle_time)){
		                $totaltimeup = !empty($total_planned_production) ? $total_planned_production : 1;
		                $actuprod = !empty($total_today_production) ? $total_today_production : 1;
		                if($company_id == 113){
		                	$parformance_today = round(($actuprod / ($totaltimeup / $ideal_cycle_time)) * 100,2);
		                }else{
		                	$parformance_today = round(((($ideal_cycle_time * $actuprod) / $totaltimeup) * 100),2);
		                }
		            }
		            $total_quality = 0;
		            if(!empty($actual_production)){
		                $total_quality = round(((($actual_production - $total_rejection) / $actual_production) * 100),2);
		            }
		            $total_oee = (($availability_total * $parformance_today * $total_quality) / 10000); //
		            $reason_data = "";
		            if(!empty($downtime_array)){
		                foreach ($downtime_array as $dkey => $d_value) {
		                    $reason_data .= '<p>'.$d_value->downtime_minutes.' - '.$d_value->reason.',</p>';
		                }
		            }
		            // columns data
		            $row_data = new stdClass();
		            if($company_id == 100 || $company_id == 150){
	        			$row_data->shift_date = date('d/m/Y',strtotime($shift_date));
        			}else{
		            	$row_data->shift_date = $shift_date;
        			}
		            $row_data->machine_name = $locaiton->location_name ?? '';
		            $row_data->md_starttime = $md_starttime;
		            $row_data->md_endtime = $md_endtime;
		            $row_data->mould_name = $mould_name;
		            $row_data->sap_code = $sap_code;
		            $row_data->total_planned_production = $hourly_prod ?? 0;
		            $row_data->uptime_new = $uptime_new ?? 0;
		            $row_data->production_weight = $production_weight ?? 0;
		            $row_data->total_actual_production = $actual_production ?? 0;
		            $row_data->total_difference = $difference_pd;
		            $row_data->total_achivement = $achivement;
		            $row_data->total_shot = $total_today_production;
		            $row_data->no_plan_shot = $no_plan_shot;
		            $row_data->total_rejection = $total_rejection;
		            $row_data->rejection_parcentage = $rejection_parcentage;
		            $row_data->rejection_reason = $rejection_reason;
		            $row_data->rejection_array = $rejection_array;
		            $row_data->total_downtime = $downtime_total;
		            $row_data->downtime_new = $downtime_new;
		            $row_data->downtime_parcentage = $downtime_parcentage;
		            $row_data->downtime_list = $downtime_array;
		            $row_data->downtime_array = $reason_data;
		            $row_data->downtime_reason = $downtime_reason;
		            $row_data->availability_total = $availability_total;
		            $row_data->parformance_today = $parformance_today;
		            $row_data->total_quality = $total_quality;
		            $row_data->total_oee = $total_oee;
		            $row_data->avaliable_minutes = $minutes_diff;
		            $response[$j] = $row_data;
		            $j++;
		        }
		         /*@Nilesh @05/02/2024 error all details show null */
		      /*  if($plnned_shots < $all_shots){
		        	$diff_shot = $all_shots - $plnned_shots;
		        	$row_data = new stdClass();
		            if($company_id == 100 || $company_id == 150){
	        			$row_data->shift_date = date('d/m/Y',strtotime($shift_date));
        			}else{
		            	$row_data->shift_date = $shift_date;
        			}
		            $row_data->machine_name = $locaiton->location_name ?? '';
		            $row_data->md_starttime = '';
		            $row_data->md_endtime = '';
		            $row_data->mould_name = '';
		            $row_data->sap_code = '';
		            $row_data->total_planned_production = 0;
		            $row_data->uptime_new = 0;
		            $row_data->production_weight = 0;
		            $row_data->total_actual_production = 0;
		            $row_data->total_difference = 0;
		            $row_data->total_achivement = 0;
		            $row_data->total_shot = $diff_shot;
		            $row_data->total_rejection = 0;
		            $row_data->rejection_parcentage = 0;
		            $row_data->rejection_reason = "";
		            $row_data->rejection_array = "";
		            // $row_data->total_downtime = $total_downtime;
		            $row_data->total_downtime = 0;
		            $row_data->downtime_new = 0;
		            $row_data->downtime_parcentage = "";
		            $row_data->downtime_list = "";
		            $row_data->downtime_array = "";
		            $row_data->downtime_reason = "";
		            $row_data->availability_total = 0;
		            $row_data->parformance_today = 0;
		            $row_data->total_quality = 0;
		            $row_data->total_oee = 0;
		            $row_data->avaliable_minutes = "";
		            $response[$j] = $row_data;
		            $j++;
		        }*/
		    }
        }
		return array("dataList"=>$response,"model_ids_arr"=>$model_ids_arr);
        // return $response;
	}
	/*Nilesh 05/05/2023 */
	// get avg ideal cycle time in second 
	public function get_ideal_cycle_time_new($model_id,$resource_id){
		$this->db->select("round(AVG(ideal_cycle_time) / 60000 ,4) as ideal_cycle_time");
		$this->db->from("tbl_mould_planning");
		// 05/05/2023 based on company id 
		// $this->db->where("location_id",$resource_id);
		$this->db->where("mould_id",$model_id);
		$res = $this->db->get();
		return $res->num_rows() > 0 ? $res->row()->ideal_cycle_time : 0;
	}
	public function expirPlant($array_arg){
		$res = $this->db->query("SELECT q.plan_date,q.plan_start,q.plan_end FROM(SELECT CONCAT(pl.start_date,' ',pl.start_time) AS plan_start,CONCAT(pl.end_date,' ',pl.end_time) AS plan_end,pl.plan_date FROM tbl_production_planning AS pl WHERE pl.location_id = ".$array_arg['location_id'].") AS q WHERE q.plan_end BETWEEN '".$array_arg['fromdate']."' AND '".$array_arg['todate']."'");
		// echo $this->db->last_query();
		return $res->num_rows() > 0 ? $res->result() : false;
	}
	public function get_current_plan_data($location_id){
		$currentdatetime = CURRENT_DATETIME;
		$res = $this->db->query("SELECT *,CONCAT(start_date,' ',start_time) AS plan_start,CONCAT(end_date,' ',end_time) AS plan_end FROM tbl_production_planning WHERE location_id = ".$location_id." AND '".$currentdatetime."' BETWEEN STR_TO_DATE(CONCAT(start_date,' ',start_time),'%Y-%m-%d %H:%i:%s') AND STR_TO_DATE(CONCAT(end_date,' ',end_time),'%Y-%m-%d %H:%i:%s')");
		return $res->num_rows() > 0 ? $res->row() : false;
	}
	public function get_planned_start_data($location_id,$start_date){
		$res = $this->db->query("SELECT MIN(starttime_working) AS starttime_working FROM tbl_production_planning_data WHERE resource_id = ".$location_id." AND production_status = '0' AND  report_date = '".$start_date."'");
		return $res->num_rows() > 0 ? $res->row()->starttime_working : false;
	}
	public function get_data($location_id,$index,$row_id = 0){
		$this->db->select("t.tag_id,t.tag_type,t.parameter_name");
		$this->db->from("ank_tags AS t");
		$this->db->join("tbl_counsuption_location_taglist AS ct","ct.tag_id = t.tag_id");
		$this->db->where("ct.location_id",$location_id);
		$this->db->where("ct.column_index",$index);
		if(!empty($row_id)){
			$this->db->where("ct.row_id",$row_id);
		}
		$res = $this->db->get();
		return $res->num_rows() > 0 ? $res->row() : false;
	}
	public function consuption_report_data($module_id,$location_id = array()){
		$this->db->select("*");
		$this->db->from("tbl_counsumption_setting");
		$this->db->where("module_id",$module_id);
		if(!empty($location_id)){
			$this->db->where_in("location_id",$location_id);
		}
		$this->db->order_by("created_at","DESC");
		$res = $this->db->get();
		return $res->num_rows() > 0 ? $res->result() : array();
	}
	public function get_header_exists($model_id,$index_id = '0'){
		$this->db->select("*");
		$this->db->from("tbl_counsuption_location_taglist");
		$this->db->where("column_index",$index_id);
		$this->db->where("row_id IN(SELECT id FROM tbl_counsumption_setting where module_id = ".$model_id.")");
		// $this->db->where_in("row_id","SELECT id FROM tbl_counsumption_setting where module_id =".$model_id);
		$res = $this->db->get();
		return $res->num_rows() > 0 ? $res->row() : false;
	}

	public function tex_dashboard_machine_data($resource_id,$fromdate,$company_id = 0,$dashboard_type = ""){
		if(!$resource_id){
			return false;
		}
		if($company_id == 0){
			$company_id = $this->company_id;
		}
		$dataList = array();
		$tablename = "plc_floattable_".$resource_id."_countbool"; 
		$resource = $this->Sitefunction->getIdWiseData("locations","location_id",$resource_id);
        
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
        $shiftstartt = $fromdate.' '.$startTimett;
        $tagdata = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row");
        $tag_id = !empty($tagdata) ? 'tag'.$tagdata->tag_id : '';
        $tagid = !empty($tagdata) ? $tagdata->tag_id : '';

        $productionTagList = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$resource_id, 'parameter_datatype'=>1,'parameter_name'=>'counter'));
        $production_tag = "";
        if(!empty($productionTagList)){
            $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag".$productionTagList->tag_id."' ");
            if($rCheck->num_rows() > 0) {
                $production_tag = "tag".$productionTagList->tag_id;
            }
        }

        $i_count = 0;
        $d_count = 0;
        $today_shot = 0;
        $today_rejection = 0;
        $today_downtime = 0;
        $today_uptime = 0;
        $non_working_time = 0;
        $today_actual_prod = 0;
        $plan_production_total = 0;
        $uk = 0;
        $current_downtime = 0;
        $current_hour_production = 0;
        $working_minutesa = 0;
        $ideal_cycle_time = 0;
        $sql = $this->db->query("SELECT pp.model_id,pp.mould_name,MIN(pp.starttime_working) AS starttime,MAX(pp.endtime_working) AS endtime,mp.active_cavities,mp.cavity_weight,SUM(total_plan_production) AS total_plan_production,SUM(available_minutes) AS available_minutes,SUM(total_hourly_npa) AS hourly_npa FROM tbl_production_planning_data AS pp JOIN tbl_mould_planning AS mp ON mp.mould_id = pp.model_id WHERE pp.resource_id = ".$resource_id." AND pp.production_status = '0' AND DATE(pp.report_date) = '".$fromdate."' AND pp.starttime_working >= '".$shiftstartt."' AND pp.endtime_working <= '".CURRENT_DATETIME."'  GROUP BY pp.model_id");
        $plant_list = $sql->num_rows() > 0 ? $sql->result() : array();
        if(!empty($plant_list)){
        	foreach ($plant_list as $pkey => $prow) {
        		$difference_pd = 0;
        		$md_starttime = $prow->starttime ?? $shiftstartt;
        		$md_endtime = $prow->endtime ?? CURRENT_DATETIME;
        		$active_cavities = $prow->active_cavities ?? 1;
        		$minutes_diff = $prow->available_minutes ?? 0;
        		$total_npa = $prow->hourly_npa ?? 0;
        		$mould_name = $prow->mould_name ?? '';
        		$model_id = $prow->model_id ?? 0;
        		$non_working_time = $non_working_time + $total_npa;
        		$working_minutesa = $working_minutesa + $minutes_diff;
        		$cavity_weight = !empty($prow->cavity_weight) ? round($prow->cavity_weight / 1000,7) : 0;
        		$uptime_arg = array("table_name"=>$tablename,"fromdate"=>$md_starttime,"todate"=>$md_endtime,"tag_id"=>$tag_id,"tag_status"=>"1");
				$timeup_minutes = $this->IOTModel->getUptime($uptime_arg);
				$total_downtime = 0;
				if(!empty($timeup_minutes)){
					$total_downtime = $minutes_diff - $timeup_minutes;
				}
				$downtime_hourlyArray= array("table_name"=>$tablename,"fromdate"=>$md_starttime,"todate"=>$md_endtime,"tag_id"=>$tag_id,"tag_status"=>"0");
				$hourlyDowntime = $this->IOTModel->getUptime($downtime_hourlyArray);
				$current_dwontime = !empty($hourlyDowntime) ? $hourlyDowntime - $total_npa : 0;
				$current_downtime = $current_downtime + $current_dwontime;
				$today_downtime = $today_downtime + $total_downtime;
				$total_uptime_minutes = !empty($timeup_minutes) ? $timeup_minutes : 0; 
				$today_uptime = $today_uptime + $total_uptime_minutes;
				$plan_production = round($cavity_weight * ($minutes_diff - $total_npa),2);
				$plan_production_total = $plan_production_total +  $plan_production;

				$array_arg2 = array("tablename"=>$tablename,"tag_id"=>$tag_id,"production_tag"=>$production_tag,"fromdate"=>$md_starttime,"todate"=>$md_endtime,);
	            $tag_data = $this->IOTModel->get_count_bool_data($array_arg2);
	            $total_production = !empty($tag_data->$production_tag) ? round($tag_data->$production_tag * $cavity_weight,2) : 0;

	            $today_actual_prod = $today_actual_prod + $total_production;
	            $today_shot = $today_shot + ($tag_data->$production_tag ?? 0);

	            $array_arg_new = array("resource_id"=>$resource_id,"tag_id"=>$tag_id,"reason_date"=>$fromdate);
	            $rejection_qty = $this->SitefunctionIot->rejected_qty($array_arg_new);
	            $rejection_total = $rejection_total + $rejection_qty; 
	            $array_arg_new = array("resource_id"=>$resource_id,"tag_id"=>$tag_id,"reason_date"=>$fromdate);
    			$rejection_qty = $this->SitefunctionIot->rejected_qty($array_arg_new);
    			$total_rejection = 0;
    			if($rejection_qty){
    				$per_minutes = ($rejection_qty / $minutes_diff);
    				$total_rejection = round($per_minutes * $minutes_diff1);
    			}
    			$today_rejection = $today_rejection + $total_rejection;

	            $ideal_cycle_time = $this->get_ideal_cycle_time_new($model_id,$resource_id);
        	}
        }
        $total_running_time = round($working_minutesa - $non_working_time);
        $today_availability = 0;
        if(!empty($today_uptime) && $total_running_time > 0){
            $today_availability = round((($today_uptime / $total_running_time) * 100),2);
        }
        $today_parformance = 0;
        if(!empty($ideal_cycle_time) && !empty($today_shot) && !empty($today_uptime)){
            $today_parformance = round(((($ideal_cycle_time * $today_shot) / $today_uptime) * 100),2);
        }
        $today_quality = 0;
        if(!empty($today_actual_prod)){
            $today_quality = round(((($today_actual_prod - $today_rejection) / $today_actual_prod) * 100),2);
        }
        $today_oee =  0;
        if(!empty($today_availability) && !empty($today_parformance) && !empty($today_quality)){
            $today_oee = round(($today_availability * $today_parformance * $today_quality) / 10000,2); //
        }
        $oee_max =  0;
        if(!empty($today_oee)){
            $oee_max = round((($today_oee * 30) / 100) + $today_oee,2);
        }

        $dataList['today_shot'] = $today_shot;
        // $dataList['current_hour_production'] = $current_hour_production;
        $dataList['today_rejection'] = $today_rejection;
        $dataList['today_downtime'] = $today_downtime;
        // $dataList['current_downtime'] = $current_downtime;
        $dataList['today_uptime'] = $today_uptime;
        $dataList['today_production_time'] =  $total_running_time;
        // $dataList['today_production_nos'] =  $plann_prod_nos;
        $dataList['today_actual_prod'] =  $today_actual_prod;
        $dataList['rejection_total'] =  $rejection_total;

        $dataList['today_availability'] =  $today_availability;
        $dataList['today_parformance'] =  $today_parformance;
        $dataList['today_quality'] =  $today_quality;
        $dataList['today_oee'] =  $today_oee;
        $dataList['oee_max'] =  $oee_max;
        $dataList['plan_production_total'] =  $plan_production_total;
        $dataList['sku_list'] = $this->get_active_sku($resource_id,$fromdate);
        $dataList['machine_status'] = $this->machine_active_status($resource_id,$tag_id);
        $dataList['last_active_status'] = $this->last_active_machine($resource_id);
        $dataList['tag_id'] = $tag_id;
        $arr_arg = array("resource_id"=>$resource_id,"fromdate"=>$fromdate,"tag_id"=>$tag_id);
        $dataList['current_downtime'] = $this->get_current_downtime($arr_arg);
        return $dataList;
	}
	public function get_current_downtime($array_arg = array()){
		$tablename = "plc_floattable_".$array_arg['resource_id']."_countbool";
		if($this->db->table_exists($tablename)){
			$sql = "SELECT t1.*,(SELECT t2.id FROM ".$tablename." AS t2 WHERE t2.".$array_arg['tag_id']." = '1' AND DATE(t2.created_at) = '".$array_arg['fromdate']."' ORDER BY t2.id DESC LIMIT 1) AS t2_id FROM ".$tablename." AS t1 HAVING t1.id > t2_id AND DATE(t1.created_at) = '".$array_arg['fromdate']."' AND t1.".$array_arg['tag_id']." = 0 order by t1.id desc";
			$res = $this->db->query($sql);
			return $res->num_rows() > 0 ? $res->num_rows() : 0;
		}else{
			return 0;
		}
		
	}
	public function machine_active_status($resource_id,$vartual_tag = ""){
        $table_name = 'plc_floattable_'.$resource_id.'_countbool';
        if ($this->db->table_exists($table_name) && $vartual_tag != ''){
            $current_time = CURRENT_DATETIME;
            $convertedTime = date('Y-m-d H:i:s', strtotime('-10 minutes', strtotime(CURRENT_DATETIME)));
            $sql = "SELECT * FROM ".$table_name." where timestamp(created_at)  BETWEEN '".$convertedTime."' and '".$current_time."' order by id desc;";
            // and ".$vartual_tag." = '1' //28/12/2022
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
    public function last_active_machine($resource_id){
        $table_name = 'plc_floattable_'.$resource_id.'_countbool';
        if ($this->db->table_exists($table_name)){
            $sql = "SELECT * FROM ".$table_name." order by id desc limit 1";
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
    public function get_mis_multi_resource($arg){
    	$data_array = array();
    	$module_id = $arg['module_id'] ?? 0;
    	$company_id = $arg['company_id'] ?? 0;
    	$fromdate = $arg['fromdate'] ?? date('Y-m-d');
    	$todate = $arg['todate'] ?? date('Y-m-d');
    	$locationId = !empty($arg['locationId']) ? explode(",", $arg['locationId']) : array();
    	$startTime = strtotime($fromdate);
        $endTime = strtotime($todate);
        $j = 0;
    	foreach ($locationId as $key => $resource_id) {
            $locaiton = $this->Sitefunction->getIdWiseData("locations","location_id",$resource_id);
            $minutes_diff = $this->getTotalShiftMinutes($company_id);
            if(!empty($quarter_table) && $quarter_table != 'current_q'){
                $tablename = "plc_floattable_".$resource_id."_".$quarter_table;
            }else{
                $tablename = "plc_floattable_".$resource_id."_countbool";
            }
            $tags_list = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row");
            $tag_id = !empty($tags_list) ? 'tag'.$tags_list->tag_id : ''; 

            $productionTagList = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$resource_id, 'parameter_datatype'=>1,'parameter_name'=>'counter'));
            // echo "<pre>";print_r($productionTagList);exit;
            $production_tag = "";
            if(!empty($productionTagList)){
                $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag".$productionTagList->tag_id."' ");
                if($rCheck->num_rows() > 0) {
                    $production_tag = "tag".$productionTagList->tag_id;
                }
            }
            $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
            $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
            $shiftStart = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
            $working_days = !empty($shiftStart->working_days) ? explode(",", $shiftStart->working_days) : array();
            $start_Time = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';
            $startEndTime = !empty($shiftStart->end_time) ? $shiftStart->end_time : '00:00:00';

            for ( $i = $startTime; $i <= $endTime; $i = $i + 86400 ) {
                $row_data = new stdClass();
                $shift_date = date('Y-m-d', $i);
                $selected_day = date('l', strtotime($shift_date));

                $start_date = $shift_date.' '.$start_Time;
                $end_date = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($start_date)));
                $mould_name = '';
                $active_cavities = 1;
                $hourly_prod = 0;
                $result_plant = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"SUM(total_plan_production) AS total_plan_production",array("DATE(report_date)"=>$shift_date,"production_status"=>"0"),"","","","row");

                $hourly_prod = !empty($result_plant) ? $result_plant->total_plan_production : 0;
                $actual_production = 0;
                $total_today_production = 0;
                $reason_date = $shift_date;
                $total_shot = 0;
                $downtime_count = 0;$total_downtime = 0;$downtime_count = 0;
                $downtime_array = array();$downtime_reason = "";$tt_downtime = 0;
                $total_planned_production = 0;
                $production_weight = 0;
                $sap_code = "";
                if($hourly_prod > 0){
                    $prod_data = $this->get_active_model($resource_id,$shift_date);
                    // echo '<pre>';print_r($prod_data);exit();
                    if(!empty($prod_data)){
                        foreach ($prod_data as $ddkey => $ddrow) {
                            $pr_st_date = $ddrow->starttime ?? ''; 
                            $pr_se_date = $ddrow->endtime ?? ''; 
                           // $minutes_diff = $prow->ddrow ?? 0;
                            $cavity_weight = $ddrow->cavity_weight ?? 0;
                            $prod_plan = $ddrow->total_plan_production ?? 0;
                            $active_cavities = $ddrow->active_cavities ?? 1; 
                            $sap_code = $ddrow->sap_code ?? 1; 
                            if(!empty($cavity_weight) && !empty($prod_plan)){
                                $rpod_weg = round($prod_plan * $cavity_weight,3);
                            }else{
                                $rpod_weg = $prow->prod_plan;
                            }
                            $production_weight = $production_weight + $rpod_weg;

                            $array_arg = array("tablename"=>$tablename,"tag_id"=>$tag_id,"production_tag"=>$production_tag,"fromdate"=>$pr_st_date,"todate"=>$pr_se_date);
                            $tag_data = $this->IOTModel->get_count_bool_data($array_arg);
                            $reason_date = !empty($tag_data) && !empty($tag_data->shift_time) ? date('Y-m-d',strtotime($tag_data->shift_time)) : $shift_date;
                            $md_production = !empty($tag_data->$production_tag) ? $tag_data->$production_tag * $active_cavities : 0;
                            $actual_production = $actual_production + $md_production;

                            $mdtotal_production = !empty($tag_data->$production_tag) ? $tag_data->$production_tag : 0;
                            $total_today_production = $total_today_production + $mdtotal_production;

                            $pttotal_shot = $this->getActualShotFilter($resource_id,$production_tag,$pr_st_date,$pr_se_date);
                            $total_shot = $total_shot + $pttotal_shot; 

                            $array_downtime= array("table_name"=>$tablename,"fromdate"=>$pr_st_date,"todate"=>$pr_se_date,"tag_id"=>$tag_id,"tag_status"=>"0");
                            $downtime = $this->IOTModel->getUptime($array_downtime);
                            $tt_downtime = $tt_downtime + $downtime;

                            $array_uptime = array("table_name"=>$tablename,"fromdate"=>$pr_st_date,"todate"=>$pr_se_date,"tag_id"=>$tag_id,"tag_status"=>"1");
                            $total_timeup = $this->IOTModel->getUptime($array_uptime);
                            $uptimetotal = !empty($total_timeup) ? $total_timeup : 0;
                            $total_planned_production = $total_planned_production + $uptimetotal;
                        }
                    }
                    $tt_npa = 0;
                    if(strtotime(date('Y-m-d')) == strtotime($shift_date)){
                        $paln_data = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"SUM(total_hourly_npa) AS working_npa,SUM(available_minutes) AS working_minutes",array("DATE(report_date)"=>$shift_date,"production_status"=>"0","starttime_working <= " => CURRENT_DATETIME),"","","","row");
                        $tt_npa = !empty($paln_data) ? $paln_data->working_npa : 0;
                        // $working_minutes = !empty($paln_data) ? $paln_data->working_minutes : 0;
                        $total_downtime = !empty($tt_downtime) ? $tt_downtime - $tt_npa : 0;
                    }else{
                        $total_downtime = !empty($tt_downtime) ? $tt_downtime - $total_npa : 0;
                    }
                    // $total_downtime = !empty($tt_downtime) ? $tt_downtime - $total_npa: 0;
                    $downtime_reason = $this->SitefunctionIot->get_downtime_reason($resource_id,$shift_date);
                    $downtime_array = $this->SitefunctionIot->get_downtime_reason_list($resource_id,$shift_date);
                    $downtime_count = $this->SitefunctionIot->get_downtime_count($resource_id,$shift_date);
                }
                $plant_list = $this->get_plan_list($resource_id,$shift_date);

                $avaliable_minutes_all = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"SUM(available_minutes) AS available_minutes",array("DATE(report_date)"=>$shift_date,"production_status"=>"0"),"","","","row");
                $daily_minutes = !empty($avaliable_minutes_all) ? $avaliable_minutes_all->available_minutes : 0;

                $achivement = 0;
                if(!empty($hourly_prod) && !empty($actual_production)){
                    $achivement = round(($actual_production / $hourly_prod) * 100,2);
                }

                $array_arg_new = array("resource_id"=>$resource_id,"tag_id"=>substr($tag_id, 3),"reason_date"=>$reason_date);
                $rejection_qty = $this->SitefunctionIot->rejected_qty($array_arg_new);
                $total_rejection = !empty($rejection_qty) ? $rejection_qty : 0;
                $rejection_parcentage = 0;
                if($total_rejection > 0){
                    $actualProd = $actual_production > 0 ? $actual_production : 1;
                    $rejection_parcentage = round((($total_rejection / $actualProd) * 100),2);
                }

                // echo $this->db->last_query();
                $downtime_new = round($minutes_diff - $total_planned_production);
                $downtime_total = 0;
                $downtime_parcentage = 0;
                if($total_downtime > 0){
                    $downtime_total = $total_downtime + $downtime_count;
                    $minutes_diff_new = $minutes_diff > 0 ? $minutes_diff : 0;
                    $downtime_parcentage  = round((($downtime_new / $minutes_diff)  * 100),2);
                    //$downtime_parcentage  = round((($total_downtime / $minutes_diff_new)  * 100),2);
                }

                $rejection_reason = $this->SitefunctionIot->get_rejection_reason($resource_id,substr($tag_id, 3),$shift_date);
                $rejection_array = $this->SitefunctionIot->get_rejection_reason_new($resource_id,substr($tag_id, 3),$shift_date);

                $shift_running_time = 0;
                if(strtotime($end_date) <= strtotime(CURRENT_DATETIME)){
                    // $shift_running_time = $minutes_diff;
                    $shift_running_time = $daily_minutes;
                }else{
                    $to_time = strtotime(CURRENT_DATETIME);
                    $from_time = strtotime($start_date);
                    $shift_running_time = round(abs($to_time - $from_time) / 60,2);
                }
                $availability_total = 0;
                if(!empty($hourly_prod)){
                    // echo "plan prod ".$total_planned_production.' shiftruninng '.$shift_running_time;
                    // exit();
                    $shiftruninng = !empty($shift_running_time) ? $shift_running_time : 1;
                    $availability_total = round((($total_planned_production / $shiftruninng) * 100),2);
                }
                $parformance_today = 0;
                $ideal_cycle_time = $this->idealCycleTime($resource_id,$shift_date);
                if(!empty($ideal_cycle_time)){
                    $totaltimeup = !empty($total_planned_production) ? $total_planned_production : 1;
                    $actuprod = !empty($total_today_production) ? $total_today_production : 1;
                    $parformance_today = round(((($ideal_cycle_time * $actuprod) / $totaltimeup) * 100),2);
                }
                $total_quality = 0;
                if(!empty($actual_production)){
                    $total_quality = round(((($actual_production - $total_rejection) / $actual_production) * 100),2);
                }
                $total_oee = round(($availability_total * $parformance_today * $total_quality) / 10000,2); //

                $module_data = "";
                if(!empty($plant_list) && count($plant_list) > 1) {
                    // $module_data .= '<table class="table table-bordered" style="width: 50%; margin-bottom: 0;">'; 
                    foreach ($plant_list as $pkey => $prow) {
                        $module_data .= '<p>'.$prow->mould_name.'-'.round($prow->total_plan_production).',</p>';
                    }
                }else{
                    $module_data = $mould_name ?? '';
                }
                // columns data
                if($company_id == 100 || $company_id == 150){
                    $row_data->shift_date = date('d/m/Y',strtotime($shift_date));
                }else{
                    $row_data->shift_date = $shift_date;
                }
                $row_data->machine_name = $locaiton->location_name ?? '';
                $row_data->mould_name = $module_data;
                $row_data->sap_code = $sap_code;
                $row_data->total_planned_production = $hourly_prod ?? 0;
                $row_data->production_weight = $production_weight ?? 0;
                $row_data->total_actual_production = $actual_production ?? 0;
                $row_data->total_difference = $hourly_prod - $actual_production;
                $row_data->total_achivement = $achivement;
                $row_data->total_shot = $total_shot;
                $row_data->total_rejection = $total_rejection;
                $row_data->rejection_parcentage = $rejection_parcentage;
                $row_data->rejection_reason = $rejection_reason;
                $row_data->rejection_array = $rejection_array;
                // $row_data->total_downtime = $total_downtime;
                $row_data->total_downtime = $downtime_total;
                $row_data->downtime_new = $downtime_new;
                $row_data->downtime_parcentage = $downtime_parcentage;
                $row_data->downtime_array = $downtime_array;
                $row_data->downtime_reason = $downtime_reason;
                $row_data->availability_total = $availability_total;
                $row_data->parformance_today = $parformance_today;
                $row_data->total_quality = $total_quality;
                $row_data->total_oee = $total_oee;
                $row_data->avaliable_minutes = $daily_minutes;
                $data_array[$j] = $row_data;
                $j++;
                // print_r($data_array);
            }
        }
        return $data_array;
    }
    // 29/05/2023 Nilesh 
    // get current shift working hours data 
    public function get_current_shift_hour($company_id){
    	$datetime = date("Y-m-d H:i:s", strtotime(CURRENT_DATETIME." -1 hours"));
    	$res = $this->db->query("SELECT q.id AS hour_id,q.shift_id,q.shift_name,q.starttime,q.endtime,q.npa_time,ROUND(TIMESTAMPDIFF(MINUTE,q.starttime,q.endtime) - q.npa_time) AS available_minutes FROM (SELECT sf.shift_id,shift_name,sh.id,sh.npa_time,(CASE WHEN (SELECT HOUR(start_time) AS start_hour FROM tbl_shift WHERE company_id = ".$company_id." AND deleted_at = '0000-00-00 00:00:00' ORDER BY shift_id ASC LIMIT 1) > HOUR(sh.hour_start_time) THEN CONCAT(DATE(now() + INTERVAL 1 DAY ),' ',sh.hour_start_time) ELSE CONCAT(DATE(now()),' ',sh.hour_start_time) END) AS starttime,(CASE WHEN (SELECT HOUR(st.hour_end_time) AS start_hour FROM tbl_shift_hours AS st WHERE st.shift_id IN(SELECT shift_id FROM tbl_shift WHERE company_id = ".$company_id." AND deleted_at = '0000-00-00 00:00:00' ORDER BY shift_id ASC) AND st.deleted_at = '0000-00-00 00:00:00' ORDER BY st.id ASC LIMIT 1) > HOUR(sh.hour_end_time) THEN CONCAT(DATE(now() + INTERVAL 1 DAY ),' ',sh.hour_end_time) ELSE CONCAT(DATE(now()),' ',sh.hour_end_time) END) AS endtime FROM tbl_shift AS sf JOIN tbl_shift_hours AS sh ON sh.shift_id = sf.shift_id WHERE sf.company_id = ".$company_id." AND sf.deleted_at = '0000-00-00 00:00:00' AND sh.deleted_at = '0000-00-00 00:00:00') AS q WHERE '".$datetime."' BETWEEN q.starttime AND q.endtime;");
    	if($res->num_rows() > 0){
    		return $res->row();
    	}else{
    		return false;
    	}
    }
    // end
    /*
    *
    * @Nilesh 30/05/2023 
    * get machine wise hourly data 
    */
    public function get_machine_wise_plan_data($array_arg){
    	$sql = "SELECT ".$array_arg['resource_id']." AS resource_id,'".$array_arg['resource_name']."' AS resource_name,pd.model_id,".$array_arg['shift_id']." AS shift_id,'".$array_arg['shift_name']."' AS shift_name, '".$array_arg['today']."' AS report_date,pd.mould_name,pd.available_minutes,pd.ideal_cycle_time,pd.active_cavities,pd.sap_code,pd.no_of_cavities,pd.cavity_weight,pd.energy_multipler,pd.ict_frequency,pd.model_image,pd.starttime_working,pd.endtime_working,pd.total_plan_production,pd.plan_production_minutes,pd.actual_shot,pd.actual_production,pd.ok_production,pd.achivement,(CASE WHEN pd.rejection IS NULL THEN 0 ELSE pd.rejection END) AS rejection,(CASE WHEN pd.rejection_percentage IS NULL THEN 0 ELSE pd.rejection_percentage END) AS rejection_percentage,pd.downtime,pd.uptime,pd.availability,pd.performance,pd.quality,ROUND((pd.availability * pd.performance * pd.quality) / 10000,2) AS oee,'".CURRENT_DATETIME."' AS created_at FROM(SELECT q.model_id,q.mould_name,q.available_minutes,q.ideal_cycle_time,q.active_cavities,q.sap_code,q.no_of_cavities,q.cavity_weight,q.energy_multipler,q.ict_frequency,q.model_image,q.starttime_working,q.endtime_working,q.total_plan_production,q.plan_production_minutes,q.actual_shot,ROUND(q.actual_shot * q.active_cavities) AS actual_production,ROUND((q.actual_shot * q.active_cavities) - (CASE WHEN q.rejection IS NULL THEN 0 ELSE q.rejection END)) AS ok_production,ROUND(((q.actual_shot * q.active_cavities) / q.total_plan_production) * 100) AS achivement,q.rejection,ROUND((q.rejection / (q.actual_shot * q.active_cavities)) * 100,2) AS rejection_percentage,q.downtime,q.uptime,ROUND((q.uptime / q.available_minutes) * 100 ,2) AS availability,ROUND((((q.ideal_cycle_time * q.actual_shot) / q.uptime) * 100),2) AS performance,ROUND(((q.actual_shot - (CASE WHEN q.rejection IS NULL THEN 0 ELSE q.rejection END)) / q.actual_shot ) * 100 ,2) AS quality FROM (SELECT tp.model_id,tp.mould_name,tp.total_plan_production,tp.plan_production_minutes,tp.starttime_working,tp.endtime_working,(tp.available_minutes) AS available_minutes,(mp.ideal_cycle_time / 60000) AS ideal_cycle_time,mp.active_cavities,mp.sap_code,mp.no_of_cavities,mp.cavity_weight,mp.energy_multipler,mp.ict_frequency,mp.model_image,(SELECT SUM(b.".$array_arg['production_tag'].") FROM plc_floattable_".$array_arg['resource_id']."_countbool b WHERE (b.created_at) BETWEEN tp.starttime_working AND tp.endtime_working) AS actual_shot,(SELECT SUM(rejection_quantity) FROM tbl_up_down_time_reason WHERE resource_id = ".$array_arg['resource_id']." AND tag_id = ".$array_arg['status_tag']." AND reason_id != 123456 AND DATE(reason_date) = '".$array_arg['today']."' AND hour_id = ".$array_arg['hour_id']." AND deleted_at = '0000-00-00 00:00:00' ) AS rejection,(SELECT COUNT(t1.".$array_arg['boolean_tag'].") FROM plc_floattable_".$array_arg['resource_id']."_countbool AS t1 WHERE ".$array_arg['boolean_tag']." = 0 AND  (t1.created_at) BETWEEN tp.starttime_working AND tp.endtime_working) AS downtime,((SELECT COUNT(t1.".$array_arg['boolean_tag'].") FROM plc_floattable_".$array_arg['resource_id']."_countbool AS t1 WHERE ".$array_arg['boolean_tag']." = 1 AND  (t1.created_at) BETWEEN tp.starttime_working AND tp.endtime_working) * (CASE WHEN mp.ict_frequency IS NOT NULL AND mp.ict_frequency > 0 THEN mp.ict_frequency ELSE 1 END)) AS uptime FROM tbl_production_planning_data AS tp JOIN tbl_mould_planning AS mp ON mp.mould_id = tp.model_id WHERE tp.resource_id = ".$array_arg['resource_id']." AND tp.starttime_working >= '".$array_arg['fromdate']."' AND tp.endtime_working <= '".$array_arg['todate']."' AND DATE(tp.report_date) = '".$array_arg['today']."') AS q) AS pd";
		// AND tp.production_status = '0' 
    	// echo $sql;exit();
    	$res = $this->db->query($sql);

    	if($res->num_rows() > 0){
    		return $res->result();
    	}else{
    		return false;
    	}
    }
    /*@Nilesh 12/06/2023*/
    public function get_planning_date($location_id,$model_id,$ptag,$fromdate,$todate,$pagelimit,$offset){

		// echo $ptag;exit;
    	$this->db->select("pt.id,pt.location_id,pt.mould_id AS model_id,mp.mould_name AS model_name,pt.total_plan_production,pt.plan_date AS planning_date,CONCAT(pt.start_date,' ',pt.start_time) AS planning_start_date,CONCAT(pt.end_date,' ',pt.end_time) AS planning_end_date,pt.plan_production_type,(CASE WHEN pt.production_status = 1 THEN( CASE WHEN '".CURRENT_DATETIME."' BETWEEN CONCAT(pt.start_date,' ',pt.start_time) AND CONCAT(pt.end_date,' ',pt.end_time) THEN 2 ELSE 1 END)ELSE 0 END) AS plan_active_status,(CASE WHEN pt.production_status = 1 AND '". CURRENT_DATETIME ."' < CONCAT(pt.start_date,' ',pt.start_time) THEN 'Planned' ELSE (CASE  WHEN pt.production_status = 1 AND '". CURRENT_DATETIME ."' BETWEEN CONCAT(pt.start_date,' ',pt.start_time) AND CONCAT(pt.end_date,' ',pt.end_time) THEN 'Active' ELSE (CASE WHEN pt.production_status = 0 AND pt.stopped_datetime IS NOT NULL THEN 'Stopped' ELSE 'Expired' END) END)END) AS plan_status,pt.created_at,pt.updated_at,mp.active_cavities");
		// (CASE WHEN pt.production_status = 1 THEN 'Plan Active' ELSE 'Plan Stop' END) AS plan_status,
		// @Nilesh@02-09-2026##- Added new column for plan status
    	$this->db->from("tbl_production_planning AS pt");
    	$this->db->join("tbl_mould_planning AS mp","mp.mould_id = pt.mould_id");
    	if(!empty($location_id) && $location_id > 0){
    		$this->db->where("pt.location_id",$location_id);
    	}
    	if(!empty($model_id) && $model_id > 0){
    		$this->db->where("pt.mould_id",$model_id);
    	}
    	$this->db->order_by("pt.id","DESC");
		if(!empty($fromdate) && !empty($todate)){
			$this->db->where("(pt.start_date BETWEEN '".$fromdate."' AND '".$todate."' OR pt.end_date BETWEEN '".$fromdate."' AND '".$todate."')");
		}
		if(!empty($pagelimit) && $offset >= 0){
			$this->db->limit($pagelimit,$offset);
		}

    	$res = $this->db->get();
    	// echo $this->db->last_query();exit;
    	$result = $res->num_rows() > 0 ? $res->result() : array();
    	foreach ($result as $key => $value) {

			$actual_production = $this->db->query("SELECT ROUND(SUM(".$ptag.")) AS actual_production FROM plc_floattable_".$location_id." WHERE (created_at) BETWEEN '".$value->planning_start_date."' AND  '".$value->planning_end_date."'")->row()->actual_production ?? 0;

			// echo $this->db->last_query();exit;

			$active_cavities = !empty($value->active_cavities) && $value->active_cavities > 0 ? $value->active_cavities : 1;

			$result[$key]->actual_production = (string) round($actual_production * $active_cavities);

    		$result[$key]->actual_balance = $value->total_plan_production - round($actual_production * $active_cavities);

			unset($value->active_cavities);

			// unset($result[$key]-active_cavities);
    	}
    	return $result;

    }
    public function model_active_list($location_id){
    	$this->db->select("mould_id AS model_id,resource_ids,mould_name AS model_name,sap_code,no_of_cavities,active_cavities,cavity_weight,energy_multipler,ideal_cycle_time,ict_frequency,created_at");
    	$this->db->from("tbl_mould_planning");
    	$this->db->where("FIND_IN_SET('".$location_id."',resource_ids) !=", 0);
    	$this->db->where("deleted_at","0000-00-00 00:00:00");
    	$this->db->order_by("mould_id","DESC");
    	$res = $this->db->get();
    	return $res->num_rows() > 0 ? $res->result() : false;
    }
    public function get_group_location_list($ids){
    	//$res = $this->db->query("SELECT GROUP_CONCAT(location_name) AS location_name FROM locations WHERE location_id IN(".$ids.")");
    	//return $res->num_rows() > 0 ? $res->row()->location_name : "";
		//@kiran@06022025 - Nilesh above code commented by me error : Database error pop up shows up on the rejection reason page.
		if(!$ids){
			return "";
		}
		$ids_array = is_string($ids) ? explode(',',$ids) : [];
		$this->db->select("GROUP_CONCAT(location_name) AS location_name");
		$this->db->from("locations");
		$this->db->where("deleted_at","0000-00-00 00:00:00");
		$this->db->where_in("location_id",$ids_array);
		$res = $this->db->get();
		return $res->num_rows() > 0 ? $res->row()->location_name : "";
    }
    public function get_reason_data($location_id,$reason_type="rejection"){
    	$this->db->select("*");
    	$this->db->from("tbl_reason_master");
    	$this->db->where("FIND_IN_SET('".$location_id."',resource_ids) !=", 0);
    	$this->db->where("deleted_at","0000-00-00 00:00:00");
    	$this->db->where("reason_type",$reason_type);
    	$this->db->order_by("id","DESC");
    	$res = $this->db->get();
    	return $res->num_rows() > 0 ? $res->result() : false;
    }
    /*end*/
    /*@Nilesh 27/06/2023*/
    public function get_location_planning($location_id,$planning_type = 'quantity'){
    	$this->db->select("pd.*,(CASE WHEN pd.production_status = 1 THEN( CASE WHEN '".CURRENT_DATETIME."' BETWEEN CONCAT(pd.start_date, ' ', pd.start_time) AND CONCAT(pd.end_date, ' ',pd.end_time) THEN 2 ELSE 1 END)ELSE 0 END) AS plan_active_status,(CASE WHEN pd.production_status = 1 AND '".CURRENT_DATETIME."' < CONCAT(pd.start_date,' ',pd.start_time) THEN 'Planned' ELSE (CASE  WHEN pd.production_status = 1 AND '".CURRENT_DATETIME."' BETWEEN CONCAT(pd.start_date,' ',pd.start_time) AND CONCAT(pd.end_date,' ',pd.end_time) THEN 'Active' ELSE (CASE WHEN pd.production_status = 0 AND pd.stopped_datetime IS NOT NULL THEN 'Stopped' ELSE 'Expired' END) END)END) AS planned_status");
    	$this->db->from("tbl_production_planning AS pd");
    	$this->db->where("pd.location_id",$location_id);
    	$this->db->where("pd.plan_production_type",$planning_type);
    	$this->db->order_by("pd.id","DESC");
    	$res = $this->db->get();
    	return $res->num_rows() > 0 ? $res->result() : false;
    }
    /*@Nilesh 27/06/2023*/
    /*extend reqired plan list */
    public function get_extend_action_plan_list($location_id,$model_id,$starttime,$endtime){
    	$res = $this->db->query("SELECT pp.id,CONCAT(pp.start_date,' ',pp.start_time) AS start_time,CONCAT(pp.end_date,' ',pp.end_time) AS end_time FROM tbl_production_planning AS pp WHERE pp.location_id = ".$location_id." AND (CONCAT(pp.start_date,' ',pp.start_time) BETWEEN '".$starttime."' AND '".$endtime."' OR '".$endtime."' < CONCAT(pp.start_date,' ',pp.start_time)) GROUP BY pp.id");
		// AND pp.mould_id = ".$model_id." @commented by Nilesh@03032025
    	return $res->num_rows() > 0 ? $res->result() : false;

    }
    public function planned_exteded_list($planned_id,$starttime,$endtime){
    	$res = $this->db->query("SELECT id,CONCAT(old_end_date,' ',old_end_time) AS last_end_time,CONCAT(new_end_date,' ',new_end_time) AS current_end_time FROM tbl_production_planning_log WHERE planning_id = ".$planned_id." AND (CONCAT(old_end_date,' ',old_end_time) BETWEEN '".$starttime."' AND '".$endtime."' OR CONCAT(new_end_date,' ',new_end_time) BETWEEN '".$starttime."' AND '".$endtime."')");
    	return $res->num_rows() > 0 ? $res->row() : false;

    }
    /*@Nilesh 29/08/2023 */
    /*@check if plan not exists then get shots/uptime/downtime */
    public function plannedNotExists($array_arg = array()){
    	$res = $this->db->query("SELECT ".$array_arg['resource_id']." AS resource_id,'".$array_arg['resource_name']."' AS resource_name,".$array_arg['shift_id']." AS shift_id,'".$array_arg['shift_name']."' AS shift_name, '".$array_arg['today']."' AS report_date,".$array_arg['available_minutes']." AS available_minutes,'".$array_arg['fromdate']."' AS starttime_working,'".$array_arg['todate']."' AS endtime_working,(CASE WHEN SUM(mt.".$array_arg['production_tag'].") IS NOT NULL THEN SUM(mt.".$array_arg['production_tag'].") ELSE 0 END) AS actual_shot,(SELECT COUNT(t1.".$array_arg['boolean_tag'].") FROM plc_floattable_".$array_arg['resource_id']."_countbool AS t1 WHERE t1.".$array_arg['boolean_tag']." = 0 AND t1.created_at BETWEEN '".$array_arg['fromdate']."' AND '".$array_arg['todate']."') AS downtime,(SELECT COUNT(t2.".$array_arg['boolean_tag'].") FROM plc_floattable_".$array_arg['resource_id']."_countbool AS t2 WHERE t2.".$array_arg['boolean_tag']." = 1 AND t2.created_at BETWEEN '".$array_arg['fromdate']."' AND '".$array_arg['todate']."') AS uptime,'".CURRENT_DATETIME."' AS created_at FROM plc_floattable_".$array_arg['resource_id']."_countbool AS mt WHERE mt.created_at BETWEEN '".$array_arg['fromdate']."' AND '".$array_arg['todate']."'");
    	if($res->num_rows() > 0){
    		return $res->row();
    	}else{
    		return false;
    	}
    }
    /*@end*/

    /*@Nilesh 08/09/2023*/
    /*@get current shift hours and shift data*/
    public function get_current_shift_data($company_id,$today = ""){
    	if($today == ""){
    		$today = date("Y-m-d");
    	}
    	$datetime = date("Y-m-d H:i:s", strtotime(CURRENT_DATETIME." -1 hours"));
    	// $res = $this->db->query("SELECT q.id AS hour_id,q.shift_id,q.shift_name,q.starttime,q.endtime,q.npa_time,ROUND((TIMESTAMPDIFF(SECOND,q.starttime,q.endtime) - q.npa_time) / 60) AS available_minutes FROM( SELECT sh.id,sh.shift_id,sf.shift_name,sh.hour_start_time,sh.hour_end_time,sh.npa_time,CASE WHEN sh.hour_start_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$today."' + INTERVAL 1 DAY, ' ', sh.hour_start_time) ELSE CONCAT('".$today."', ' ', sh.hour_start_time) END AS starttime,CASE WHEN sh.hour_end_time >= '00:00:01' AND sh.hour_end_time < (SELECT start_time FROM tbl_shift WHERE company_id = ".$company_id." ORDER BY shift_id ASC LIMIT 1) THEN CONCAT('".$today."' + INTERVAL 1 DAY, ' ', sh.hour_end_time)ELSE CONCAT('".$today."', ' ', sh.hour_end_time) END AS endtime FROM tbl_shift_hours AS sh JOIN tbl_shift AS sf ON sf.shift_id = sh.shift_id WHERE sf.company_id = ".$company_id." AND sh.deleted_at = '0000-00-00 00:00:00' AND sf.deleted_at = '0000-00-00 00:00:00') AS q WHERE '".$datetime."' BETWEEN q.starttime AND q.endtime");

		$res = $this->db->query("SELECT q.hour_id, q.shift_id,q.shift_name,q.starttime AS starttime,q.endtime AS endtime,q.npa_time,ceil(TIMESTAMPDIFF(SECOND, q.starttime, q.endtime) / 60 - q.npa_time) AS available_minutes FROM (SELECT sh.id AS hour_id,sf.shift_id,sf.shift_name,sh.npa_time,sh.hour_start_time,sh.hour_end_time,(CASE WHEN (SELECT HOUR(start_time) AS start_hour FROM tbl_shift WHERE company_id = ".$company_id." AND deleted_at = '0000-00-00 00:00:00' ORDER BY shift_id ASC LIMIT 1) > HOUR(sh.hour_start_time) THEN CONCAT(DATE('".$today."' + INTERVAL 1 DAY ),' ',sh.hour_start_time) ELSE CONCAT(DATE('".$today."'),' ',sh.hour_start_time) END) AS starttime,(CASE WHEN (SELECT HOUR(st.hour_end_time) AS start_hour FROM tbl_shift_hours AS st WHERE st.shift_id IN(SELECT shift_id FROM tbl_shift WHERE company_id = ".$company_id." AND deleted_at = '0000-00-00 00:00:00' ORDER BY shift_id ASC) AND st.deleted_at = '0000-00-00 00:00:00' ORDER BY st.id ASC LIMIT 1) > HOUR(sh.hour_end_time) THEN CONCAT(DATE('".$today."' + INTERVAL 1 DAY ),' ',sh.hour_end_time) ELSE CONCAT(DATE('".$today."'),' ',sh.hour_end_time) END) AS endtime FROM tbl_shift AS sf JOIN tbl_shift_hours AS sh ON sh.shift_id = sf.shift_id WHERE sf.company_id = ".$company_id." AND sf.deleted_at = '0000-00-00 00:00:00' AND sh.deleted_at = '0000-00-00 00:00:00' ORDER BY sf.shift_id ASC ) AS q WHERE '".$datetime."' BETWEEN q.starttime AND q.endtime");
    	if($res->num_rows() > 0){
    		return $res->row();
    	}else{
    		return false;
    	}
    }
     // @Nilesh 13/10/2023
    // get single machine performance data
    public function get_performance_data($array_arg){
    	$location_id = $array_arg['location_id'] ?? 0;
    	$company_id = $array_arg['company_id'] ?? 0;
    	$today = $array_arg['today'] ?? "";
    	$tag_id = $array_arg['tag_id'] ?? "";
    	$tagid = $array_arg['tagid'] ?? "";
    	if(!$location_id || !$company_id || !$today){
    		return false;
    	}
    	$tablename = "plc_floattable_".$location_id."_countbool"; 
    	// boolean status tag
    	if(!$tag_id && !$tagid){
    		$tagdata1 = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,'tag_id',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row") ?? "";
        	$tag_id = !empty($tagdata1) ? 'tag'.$tagdata1->tag_id : '';
        	$tagid = !empty($tagdata1) ? $tagdata1->tag_id : '';
    	}
        if(!$tag_id){
        	return false;
        }

        // production tag
        $tagdata2 = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,'tag_id',array("parameter_name"=>"counter","deleted_at"=>"0000-00-00 00:00:00","parameter_datatype"=>1),"","","","row") ?? "";
        $production_tag = !empty($tagdata2) ? 'tag'.$tagdata2->tag_id : '';
        $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE '".$production_tag."' ");
        if(!$rCheck->num_rows() > 0) {
        	return false;
        }

        // plan productin & actual production data
        $res = $this->db->query("SELECT pd.model_id,pd.mould_name,pd.sap_code,pd.ideal_cycle_time,pd.available_minutes,pd.total_plan_production,pd.actual_shot,pd.actual_production,pd.ok_production,pd.achivement,(CASE WHEN pd.rejection IS NULL THEN 0 ELSE pd.rejection END) AS rejection,(CASE WHEN pd.rejection_percentage IS NULL THEN 0 ELSE pd.rejection_percentage END) AS rejection_percentage,pd.downtime,pd.current_downtime,pd.uptime,pd.availability,pd.performance,pd.quality,ROUND((pd.availability * pd.performance * pd.quality) / 10000,2) AS oee FROM(SELECT q.model_id,q.mould_name,q.sap_code,q.ideal_cycle_time,q.available_minutes,q.total_plan_production,q.actual_shot,ROUND(q.actual_shot * q.active_cavities) AS actual_production,ROUND((q.actual_shot * q.active_cavities) - (CASE WHEN q.rejection IS NULL THEN 0 ELSE q.rejection END)) AS ok_production,ROUND(((q.actual_shot * q.active_cavities) / q.total_plan_production) * 100) AS achivement,q.rejection,ROUND((q.rejection / (q.actual_shot * q.active_cavities)) * 100,2) AS rejection_percentage,q.downtime,q.current_downtime,q.uptime,ROUND((q.uptime / q.available_minutes) * 100 ,2) AS availability,ROUND((((q.ideal_cycle_time * q.actual_shot) / q.uptime) * 100),2) AS performance,ROUND(((q.actual_shot - (CASE WHEN q.rejection IS NULL THEN 0 ELSE q.rejection END)) / q.actual_shot ) * 100 ,2) AS quality FROM(SELECT mt.id,mt.model_id,mt.mould_name,mt.sap_code,SUM(mt.total_plan_production) AS total_plan_production,SUM(mt.available_minutes) AS available_minutes,mt.ideal_cycle_time,mt.ict_frequency,mt.active_cavities,SUM(mt.actual_shot) AS actual_shot,mt.rejection AS rejection,SUM(mt.downtime) AS downtime,(CASE WHEN mt.downtime > 0 THEN mt.downtime ELSE 0 END) AS current_downtime,SUM(mt.uptime) AS uptime FROM (SELECT tp.id,tp.model_id,tp.mould_name,tp.sap_code,tp.total_plan_production,tp.available_minutes AS available_minutes,(mp.ideal_cycle_time / 60000) AS ideal_cycle_time,mp.ict_frequency,mp.active_cavities,(SELECT SUM(b.".$production_tag.") FROM ".$tablename." b WHERE (b.created_at) BETWEEN tp.starttime_working AND tp.endtime_working) AS actual_shot,(SELECT SUM(rejection_quantity) FROM tbl_up_down_time_reason WHERE resource_id = ".$location_id." AND tag_id = ".$tagid." AND reason_id != 123456 AND DATE(reason_date) = '".$today."' AND deleted_at = '0000-00-00 00:00:00' ) AS rejection,(SELECT COUNT(t1.".$tag_id.") FROM ".$tablename." AS t1 WHERE t1.".$tag_id." = 0 AND  (t1.created_at) BETWEEN tp.starttime_working AND tp.endtime_working) AS downtime,((SELECT COUNT(t1.".$tag_id.") FROM ".$tablename." AS t1 WHERE ".$tag_id." = 1 AND  (t1.created_at) BETWEEN tp.starttime_working AND tp.endtime_working) * (CASE WHEN mp.ict_frequency IS NOT NULL AND mp.ict_frequency > 0 THEN mp.ict_frequency ELSE 1 END)) AS uptime FROM tbl_production_planning_data AS tp JOIN tbl_mould_planning AS mp ON mp.mould_id = tp.model_id WHERE tp.resource_id = ".$location_id." AND tp.production_status = '0' AND DATE(tp.report_date) = '".$today."' ORDER BY tp.id DESC) AS mt) AS q)AS pd");

        return $res->num_rows() > 0 ? $res->row() : false;
    }
    /*end*/

    /*@Nilesh @08/11/2023 get location wise station master*/
    public function table_master_list($location_id,$company_id){
    	$this->db->select("*");
    	$this->db->from("tbl_station_master");
    	$this->db->where("FIND_IN_SET('".$location_id."',location_ids) !=", 0);
    	$this->db->where("company_id",$company_id);
    	$this->db->where("deleted_at","0000-00-00 00:00:00");
    	$this->db->order_by("id","DESC");
    	$res = $this->db->get();
    	return $res->num_rows() > 0 ? $res->result() : false;
    }
    /*Nilesh @04/12/2023*/
    public function get_model_data_id_wise($module_id = 0){
    	$model_data = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$module_id,"mould_id AS model_id,mould_name AS model_name,sap_code",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
    	if(empty($model_data)){
    		return array();
    	}
    	$res = $this->db->query("SELECT pd.id,pd.location_id,l.location_name,SUM(pd.total_plan_production) AS plan_production,CONCAT(pd.start_date,' ',pd.start_time) AS datetimestart,CONCAT(pd.end_date,' ',pd.end_time) AS datetimeend FROM tbl_production_planning AS pd JOIN locations AS l ON l.location_id = pd.location_id WHERE pd.mould_id = ".$module_id." AND l.deleted_at = '0000-00-00 00:00:00' GROUP BY pd.id,pd.location_id ORDER BY pd.id DESC");
    	$model_data->model_planned_data = $res->num_rows() > 0 ? $res->result() : (object) array();

    	return $model_data;
    }
    /*END*/

	// @Nilesh @04/03/2024 get multiple model idealy cycle time avg 
	public function idealCycleTimeAvg($model_id){
		$this->db->select("round(AVG(ideal_cycle_time) / 60000 ,4) as ideal_cycle_time");
		$this->db->from("tbl_mould_planning");
		$this->db->where_in("mould_id",$model_id);
		$res = $this->db->get();
		// echo $this->db->last_query();
		return $res->num_rows() > 0 ? $res->row()->ideal_cycle_time : 0;
	}
	// end

	// @Nilesh@19032024-amber hourly production report data
	public function amberHPReport($arg){
		$this->db->select("report_date AS fromdate,shift_name,CONCAT(TIME(starttime_working),'-',TIME(endtime_working)) AS shift_hours,resource_name AS location_name,mould_name AS model_name,model_id,sap_code,available_minutes AS minutes_diff,total_plan_production AS plan_production,ROUND(cavity_weight * total_plan_production,3) AS production_weight,actual_production,actual_shot AS total_shot,ROUND(total_plan_production - actual_production) AS  difference,achivement,rejection AS total_rejection ,rejection_percentage AS rejection_parc,downtime AS total_downtime,uptime,ROUND(available_minutes - uptime,2) AS downtime_new,ROUND(((available_minutes - uptime) / available_minutes) * 100,2) AS  downtime_parcentage,availability AS availability_total,performance AS  parformance_today,quality AS total_quality,oee AS total_oee");
		$this->db->from("tbl_hourly_production_data");
		$this->db->where("resource_id",$arg['resource_id']);
		$this->db->where("DATE(report_date)",$arg['report_date']);
		if(!empty($arg['shift_id'])){
			$this->db->where("shift_id",$arg['shift_id']);
		}
		$this->db->where("(total_plan_production IS NOT NULL AND total_plan_production != 0)");
		$this->db->where("(oee IS NOT NULL AND oee != 0)");
		$res = $this->db->get();
		// echo $this->db->last_query();exit;
		return $res->num_rows() > 0 ? $res->result() : array();
	}
	// end
	// @Nilesh@20032024-amber day wise oee data
	public function get_production_data($arg){
		$response = array();
		$wh_cond = "";
		if(!empty($arg['shift_id'])) :
			$wh_cond = "AND shift_id = ".$arg['shift_id'];
		endif;

		// availability 
		$response['availability'] = $this->db->query("SELECT  ROUND(AVG(CASE WHEN total_plan_production != 0 AND oee IS NOT NULL THEN availability END),2) AS availability FROM tbl_hourly_production_data WHERE resource_id = ".$arg['resource_id']." ".$wh_cond." AND DATE(report_date) = '".$arg['report_date']."'")->row()->availability ?? 0;

		// performance 
		$response['performance'] = $this->db->query("SELECT  ROUND(AVG(CASE WHEN total_plan_production != 0 AND oee IS NOT NULL THEN performance END),2) AS performance FROM tbl_hourly_production_data WHERE resource_id = ".$arg['resource_id']." ".$wh_cond." AND DATE(report_date) = '".$arg['report_date']."'")->row()->performance ?? 0;

		// quality 
		$response['quality'] = $this->db->query("SELECT  ROUND(AVG(CASE WHEN total_plan_production != 0 AND oee IS NOT NULL THEN quality END),2) AS quality FROM tbl_hourly_production_data WHERE resource_id = ".$arg['resource_id']." ".$wh_cond." AND DATE(report_date) = '".$arg['report_date']."'")->row()->quality ?? 0;

		// oee 
		$response['oee'] = $this->db->query("SELECT  ROUND(AVG(CASE WHEN total_plan_production != 0 AND oee IS NOT NULL THEN oee END),2) AS oee FROM tbl_hourly_production_data WHERE resource_id = ".$arg['resource_id']." ".$wh_cond." AND DATE(report_date) = '".$arg['report_date']."'")->row()->oee ?? 0;

		return $response;
	}
	// @Nilesh@09052024#downtime report data
	public function getDowntimeData($arg){
		$cond = "";
		if(!empty($arg['shift_id'])){
			$cond = " AND shift = '".$arg['shift_id']."' ";
		}
		$res = $this->db->query("SELECT shift_date,shift,MIN(starttime_working) AS starttime,MAX(endtime_working) AS endtime,machine_id,machine_name,SUM(uptime) AS uptime,SUM(available_minutes) AS available_minutes,SUM(npa) AS npa,SUM(downtime) AS downtime FROM tbl_amber_plan_production_data WHERE machine_id IN (".implode(",",$arg['resource_id']).") AND DATE(shift_date) = '".$arg['fromdate']."' ".$cond." GROUP BY starttime_working,machine_id ORDER BY machine_id,starttime ASC");

		return $res->num_rows() > 0 ? $res->result() : array();
	}

	public function line_wise_plan($line_id,$planning_type = 'quantity'){
    	$this->db->select("pd.*,(CASE WHEN pd.production_status = 1 THEN( CASE WHEN '".CURRENT_DATETIME."' BETWEEN CONCAT(pd.start_date, ' ', pd.start_time) AND CONCAT(pd.end_date, ' ',pd.end_time) THEN 2 ELSE 1 END)ELSE 0 END) AS plan_active_status,(CASE WHEN pd.production_status = 1 AND '".CURRENT_DATETIME."' < CONCAT(pd.start_date,' ',pd.start_time) THEN 'Planned' ELSE (CASE  WHEN pd.production_status = 1 AND '".CURRENT_DATETIME."' BETWEEN CONCAT(pd.start_date,' ',pd.start_time) AND CONCAT(pd.end_date,' ',pd.end_time) THEN 'Active' ELSE (CASE WHEN pd.production_status = 0 AND pd.stopped_datetime IS NOT NULL THEN 'Stopped' ELSE 'Expired' END) END)END) AS planned_status");
    	$this->db->from("tbl_production_planning AS pd");
    	$this->db->where("pd.line_id",$line_id);
    	$this->db->where("pd.plan_production_type",$planning_type);
    	$this->db->order_by("pd.id","DESC");
    	$res = $this->db->get();
    	return $res->num_rows() > 0 ? $res->result() : false;
    }

	// @Nilesh@280325## get sub reason list reason id wise
	public function get_sub_reasons($reason_id) {
        $this->db->select('sr.id, sr.reason_name, rm.reason AS master_reason, rm.resource_ids');
        $this->db->from('tbl_sub_reason sr');
        $this->db->join('tbl_reason_master rm', 'rm.id = sr.reason_id');
        $this->db->where('sr.reason_id', $reason_id);
        $this->db->where('sr.deleted_at', '0000-00-00 00:00:00');
		$this->db->order_by('sr.id','desc');
        $query = $this->db->get();
        return $query->result(); // Returns the result as an associative array
    }
}
