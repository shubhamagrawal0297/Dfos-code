<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class DigitalTwinModel extends CI_Model {
    
    public function __construct()
    {
        parent::__construct();
    }

    public function getMachineList($company_id)
    {
        $this->db->select('tg.*,pt.plant_name,st.site_name,la.location_name,dt.department_name')
            ->from("machines"." tg")
            ->join("locations la", 'la.location_id = tg.location_id')
            ->join("departments dt", 'dt.department_id = la.department_id')
            ->join("plants pt", 'pt.plant_id = dt.plant_id')
            ->join("sites st", 'st.site_id = pt.site_id')
            ->where("st.company_id",$company_id)
            ->where("tg.deleted_at",'0000-00-00 00:00:00')
            ->group_by("tg.machine_id");
        $res = $this->db->get("machines");

        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }

    }
    
    /* Iot machine list start */

    public function getLocationWiseMachineList($location_id)
    {
        $this->db->select('tg.*,pt.plant_name,st.site_name,la.location_name,dt.department_name')
            ->from("machines"." tg")
            ->join("locations la", 'la.location_id = tg.location_id')
            ->join("departments dt", 'dt.department_id = la.department_id')
            ->join("plants pt", 'pt.plant_id = dt.plant_id')
            ->join("sites st", 'st.site_id = pt.site_id')
            ->where("tg.location_id",$location_id)
            ->where("tg.deleted_at",'0000-00-00 00:00:00')
            ->group_by("tg.machine_id");
        $res = $this->db->get("machines");

        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }

    }
  
    public function getLocationWiseDigitalTwinMachine($location_id)
    {
        $this->db->select('tg.*,pt.plant_name,st.site_name,la.location_name,dt.department_name')
            ->from("machines"." tg")
            ->join("locations la", 'la.location_id = tg.location_id')
            ->join("departments dt", 'dt.department_id = la.department_id')
            ->join("plants pt", 'pt.plant_id = dt.plant_id')
            ->join("sites st", 'st.site_id = pt.site_id')
            ->where("tg.location_id",$location_id)
            ->where("tg.deleted_at",'0000-00-00 00:00:00')
            ->where("tg.digital_twin_flag",'1')
            ->group_by("tg.machine_id");
        $res = $this->db->get("machines");

        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }

    }

    public function getIDWiseDigitalTwinMachine($machine_id)
    {
        $this->db->select("machine_image,machine_make,manufacturer,machine_id")
                 ->where("machine_id",$machine_id)
                 ->where("deleted_at",'0000-00-00 00:00:00')
                 ->where("digital_twin_flag",'1');
        $res = $this->db->get("machines");
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }

      public function getMachineWiseProcessFlow($machine_id)
      {
        $this->db->select("processflow_id,line,quantity,machine_id")
                 ->where("machine_id",$machine_id)
                 ->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("digital_twin_processflows");
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }

      public function getMachineWiseSensor($machine_id)
    {
        $this->db->select("sensor_id,sensor,machine_id")
                 ->where("machine_id",$machine_id)
                 ->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("digital_twin_sensors");
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }

   public function getMachineWiseGadges($machine_id)
    {
        $this->db->select("gadges_id,gadges,machine_id")
                 ->where("machine_id",$machine_id)
                 ->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("digital_twin_gadges");
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }

    public function getMachineProcessflowflag($machine_id)
    {
        $this->db->select("process_flow_flag,machine_id")
                 ->where("machine_id",$machine_id)
                 ->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("machines");
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }

    public function getMachineWisesop($machine_id)
    {
        $this->db->select("sop_id,sop,machine_id")
                 ->where("machine_id",$machine_id)
                 ->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("digital_twin_sops");
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }
    /* Iot machine list start end  */

    public function getMachineIdWiseData($machine_id)
    {
        $this->db->select('tg.*,dt.department_id,pt.plant_id,pt.site_id')
            ->from("machines"." tg")
            ->join("locations la", 'la.location_id = tg.location_id')
            ->join("departments dt", 'dt.department_id = la.department_id')
            ->join("plants pt", 'pt.plant_id = dt.plant_id')
            ->where("tg.machine_id",$machine_id);
        $res = $this->db->get("machines");
        
        if ($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return false;
        }
    }

    public function getMachineDropdown($location_id)
    {
        
        $this->db->select("machine_id,name");
        $this->db->where("location_id",$location_id);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("machines");
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }

    /* ---------------- Module wise listing kiran : 20-07-2021 */
    public function digitaltwinMaterials($array_arg){
        $this->db->select("*,(SELECT material_type FROM material_types WHERE materialtype_id = materials_new.materialtype_id) as material_type");
        $this->db->where("company_id", $array_arg['company_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        if($array_arg['module_id']){
            $this->db->where("material_id IN (SELECT material_id FROM material_map WHERE module_id = '".$array_arg['module_id']."')");
        }
        if($array_arg['limit']){
            $this->db->limit($array_arg['limit']);
        }
        $this->db->order_by("created_at","desc");
        $res = $this->db->get("materials_new");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function digitaltwinUsers($array_arg){
        $this->db->select("*,(SELECT role_name FROM user_role WHERE role_id = users.user_role) as role");
        $this->db->where("company_id", $array_arg['company_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("user_role >",2);
        $this->db->where("user_role !=",4);
        if($array_arg['module_id']){
            $this->db->where("FIND_IN_SET('".$array_arg['module_id']."',user_modules) !=", 0);
        }
        if($array_arg['limit']){
            $this->db->limit($array_arg['limit']);
        }
        $this->db->order_by("created_at","desc");
        $res = $this->db->get("users");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function digitaltwinMachines($array_arg){
        $this->db->where("company_id", $array_arg['company_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        if($array_arg['module_id']){
            //$this->db->where("location_id IN (SELECT location_id FROM machine_maps WHERE (FIND_IN_SET('".$array_arg['module_id']."',module_id)) )");
            $this->db->where("location_id IN (SELECT location_id FROM machine_maps WHERE module_id = '".$array_arg['module_id']."' )");
        }
        if($array_arg['limit']){
            $this->db->limit($array_arg['limit']);
        }
        //$this->db->where('location_status', 1);
        $this->db->where('compatibility_status', '1');
        $this->db->order_by("created_at","desc");
        $res = $this->db->get("locations");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function digitaltwinAreas($array_arg){
        $this->db->select('dt.*,pl.plant_name');
        $this->db->from("departments dt");
        $this->db->join("plants pl", 'dt.plant_id = pl.plant_id');
        $this->db->where("dt.deleted_at","0000-00-00 00:00:00");
        $this->db->where("pl.site_id IN (SELECT site_id FROM sites WHERE company_id = '".$array_arg['company_id']."')");
        if($array_arg['module_id']){
            $this->db->where("FIND_IN_SET('".$array_arg['module_id']."',dt.area_modules) !=", 0);
        }
        if($array_arg['limit']){
            $this->db->limit($array_arg['limit']);
        }
        $this->db->group_by("dt.department_id");
        $this->db->order_by("created_at","desc");
        $res = $this->db->get("departments");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    /* end */

    public function digitaltwinAreaResources($array_arg){
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("department_id",$array_arg['department_id']);
        $this->db->where('location_status', 1);
        $this->db->order_by("created_at","desc");
        $res = $this->db->get("locations");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    /*  To get all mapped location/machine from line
    *   Created By: Vipin
    *   Created At: 04Aug2023
    */
    public function digitaltwinLineResources($array_arg){
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("line_id",$array_arg['line_id']);
        $this->db->where('location_status', 1);
        $this->db->order_by("created_at","desc");
        $res = $this->db->get("locations");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    /*  To get all location/machine that are mapped in area/department but not from line
    *   Created By: Vipin
    *   Created At: 04Aug2023
    */
    public function digitaltwinResourcesNotAssignedLine($array_arg){
        $this->db->select("location_id,location_name");
        $this->db->where("company_id", $array_arg['company_id']);
        $this->db->where("department_id", $array_arg['area_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where('location_status', 1);
        $this->db->where('line_id', 0);
        $this->db->order_by("created_at","desc");
        $res = $this->db->get("locations");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }


    /*  To get all location/machine that are mapped from line
    *   Created By: Vipin
    *   Created At: 04Aug2023
    */
    public function digitaltwinAssignedResourcesLine($array_arg){
        $res = $this->db->query("SELECT GROUP_CONCAT(location_id) as assigned_locations FROM locations WHERE line_id = ".$array_arg['line_id']." AND location_status = 1");
        if ($res->num_rows() > 0){
            return $res->row()->assigned_locations ? explode(',',$res->row()->assigned_locations) : array();
        }else{
            return array();
        }
    }

    public function digitaltwinAssignedResources($array_arg){
        $res = $this->db->query("SELECT GROUP_CONCAT(location_id) as assigned_locations FROM locations WHERE department_id = ".$array_arg['department_id']." AND location_status = 1");
        if ($res->num_rows() > 0){
            return $res->row()->assigned_locations ? explode(',',$res->row()->assigned_locations) : array();
        }else{
            return array();
        }
    }
    public function digitaltwinResourcesNotAssigned($array_arg){
        $this->db->select("location_id,location_name");
        $this->db->where("company_id", $array_arg['company_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("department_id",0);
        $this->db->where('location_status', 1);
        $this->db->order_by("created_at","desc");
        $res = $this->db->get("locations");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function getResourceWiseTagList($resource_id,$type = "boolean"){
        $this->db->select("*");
        $this->db->from("ank_tags");
        $this->db->where("resource_id",$resource_id);
        $this->db->where("parameter_name",$type);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("created_at","desc");
        $res = $this->db->get();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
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

            $holiday_list = $this->SitefunctionIot->get_data_by_id("tbl_shift_holidays","company_id",$company_id,"GROUP_CONCAT(holiday_date) as holiday_date",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
            $holiday_date = !empty($holiday_list->holiday_date) ? explode(",", $holiday_list->holiday_date) : array();

            $totlahour = round(abs($to_time - $from_time) / 3600);
            $shift_starttime = strtotime($startdate.' '.$startTimett);
            $shift_endtime_n = strtotime($enddate.' '.$end_time_shift);
            $shift_endtime = date("Y-m-d H:i:s", strtotime('+'.$working_hor.' hours', $shift_starttime));
            $enddatenew = strtotime($shift_endtime);

            if(($from_time >= $shift_starttime || $from_time <= $enddatenew)  && ($to_time <= $enddatenew || $to_time >= $shift_starttime) && $totlahour <= 24){
                // echo $totlahour;
                $selected_day = date('l', $from_time);
                $working_date = date('Y-m-d',strtotime($from_time));
                if(in_array($selected_day,$working_days) && !in_array($working_date,$holiday_date)){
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
    public function get_npa_diff($model_id,$start_time,$start_date,$end_time,$end_date,$company_id){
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

    public function sapListDigitalTwinNew($arg){
        $this->db->select("*");
        $this->db->where("company_id",$arg['company_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        if($arg['searchValue']){
            $this->db->having("(sap_name LIKE '%".$arg['searchValue']."%' OR sap_url LIKE '%".$arg['searchValue']."%' OR sap_id LIKE '%".$arg['searchValue']."%')");
        }
        if($arg['is_limit']){
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }
        if($arg['sap_id']){
            $this->db->where("sap_id",$arg['sap_id']);
        }
        $this->db->order_by('sap_id','DESC');
        $res = $this->db->get('sap');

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

    public function botListDigitalTwinNew($arg){
        $this->db->select("*");
        $this->db->where("company_id",$arg['company_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        if($arg['searchValue']){
            $this->db->having("(bot_name LIKE '%".$arg['searchValue']."%' OR bot_url LIKE '%".$arg['searchValue']."%' OR bot_id LIKE '%".$arg['searchValue']."%')");
        }
        if($arg['is_limit']){
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }
        if($arg['bot_id']){
            $this->db->where("bot_id",$arg['bot_id']);
        }
        $this->db->order_by('bot_id','DESC');
        $res = $this->db->get('bot');
        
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
    
    public function shiftListDigitalTwinNew($arg){
        $this->db->select("*");
        $this->db->where("company_id",$arg['company_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        if($arg['searchValue']){
            $this->db->having("(shift_name LIKE '%".$arg['searchValue']."%' OR shift_id LIKE '%".$arg['searchValue']."%')");
        }
        if($arg['is_limit']){
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }
        if($arg['shift_id']){
            $this->db->where("shift_id",$arg['shift_id']);
        }
        $this->db->order_by('shift_id','DESC');
        $res = $this->db->get('tbl_shift');
        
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

}

?>