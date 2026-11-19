<?php

Class TTAT_Model extends CI_Model
{
    public function truckList($module_id)
    {
        $this->db->select("*,(SELECT name FROM ttat_devices WHERE id = ttat_trucks.device_id) as device_name");
        $this->db->where("module_id",$module_id);
        $this->db->where("deleted_at",NULL);
        $res = $this->db->get("ttat_trucks");
        if(!$res->num_rows() > 0){
            return array();
        }
        return $res->result();
    }

    public function listTruckDevices($array_arg)
    {
        $truck_id = $array_arg['truck_id'];
        $device_id = $array_arg['device_id'];
        $module_id = $array_arg['module_id'];

        $res = $this->db->query("SELECT * FROM ttat_devices WHERE module_id = ".$module_id." AND NOT EXISTS (SELECT device_id FROM ttat_trucks WHERE device_id = ttat_devices.id AND id != ".$truck_id." AND deleted_at IS NULL ) AND deleted_at IS NULL");

        if(!$res->num_rows() > 0){
            return array();
        }
        return $res->result();
    }

    public function getVehiclesDataApi()
    {
        $this->config->load('integrations', true);
        $apiKey = $this->config->item('fleethunt_api_token', 'integrations');
        $apiData = file_get_contents('https://app.fleethunt.in/api/fleet?api_token='.$apiKey);
        $apiData = json_decode($apiData);
        if(!$apiData->status){
            return array();
        }
        return $apiData->devices;
    }

    /*public function tripsAvgTime($arg=null){
        $truckcheck = "";
        if(isset($arg['truck_id']) && $arg['truck_id']){
            $truckcheck .= " AND truck_id = '".$arg['truck_id']."'";
        }
        if(isset($arg['date']) && $arg['date']){
            $truckcheck .= " AND DATE(created_at) = '".$arg['date']."'";
        }
        if(isset($arg['module_id']) && $arg['module_id']){
            $truckcheck .= " AND module_id = '".$arg['module_id']."'";
        }
        $trips = $this->db->query("SELECT id,created_at,AVG(TIMESTAMPDIFF(HOUR,
            (SELECT MAX(created_at) FROM ttat_truck_trips WHERE status = 2 ".$truckcheck." AND created_at < t.created_at),created_at )) time_diff
            FROM ttat_truck_trips t WHERE status = 0 ".$truckcheck." ORDER BY id ASC");
        return $trips->num_rows() > 0 ? $trips->row() : array();
    }

    public function findTruckTrips($truck_id,$date=null)
    {
        $date_check = $date ? $date : date("Y-m-d");

        $this->db->where("status",0);
        //$this->db->where("DATE(created_at)",$date);
        $this->db->where("truck_id",$truck_id);
        $this->db->group_by("uniqueId");
        $this->db->where("uniqueId IN (SELECT uniqueId FROM ttat_truck_trips WHERE status  = 2 AND DATE(created_at) = '".$date_check."')");
        $trucktrips = $this->db->get("ttat_truck_trips");
        
        return count($trucktrips->result());
    }

    */
    
    public function tripLastData($array_arg)
    {
        $truck_id = $array_arg['truck_id'];

        $this->db->where("truck_id",$truck_id);
        $this->db->order_by("created_at","desc");
        $res = $this->db->get("ttat_truck_trips");

        if(!$res->num_rows() > 0){
            return "";
        }

        return $res->row();
    }

    public function findNearestTrips($array_arg)
    {
        $latitude = $array_arg['latitude'];
        $longitude = $array_arg['longitude'];
        $module_id = $array_arg['module_id'];

        $this->db->select("id , name , triptype , latitude , longitude ,
         ( 6371000 * acos( cos( radians('".$latitude."') ) *
         cos( radians( latitude ) )
                       * cos( radians( longitude ) - radians('".$longitude."')
         ) + sin( radians('".$latitude."') ) *
         sin( radians( latitude ) ) )
        ) AS distance");
        $this->db->where("status",0);
        $this->db->having("distance < ", 30);
        $this->db->where("module_id",$module_id);
        $this->db->order_by("distance", 'asc');
        $this->db->limit(1);
        $trips = $this->db->get("ttat_trips");

        return $trips->num_rows() > 0 ? $trips->row() : "";
    }

    public function findDistanceFromLatlong($aryArg)
    {
        $latFrom = deg2rad($aryArg['latitudeFrom']);
        $lonFrom = deg2rad($aryArg['longitudeFrom']);
        $latTo = deg2rad($aryArg['latitudeCurrent']);
        $lonTo = deg2rad($aryArg['longitudeCurrent']);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;
        
        $earthRadius = "6371000";

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
        cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));
        return $angle * $earthRadius;
    }

    public function getTruckTripDataDashboard($arg)
    {
        $arg["return_type"] = "result";
        $trucktrips = $this->ttatTruckTripsLogicFn($arg);

        $data = array();

        foreach ($trucktrips as $key => $value) {

            $truckdata = $this->Sitefunction->getIdWiseData("ttat_trucks","id",$value->truck_id);
            $value->truck_name = $truckdata->name ?? '';

            $sourcestartdata = $this->Sitefunction->fetchData("ttat_truck_trips",array("status"=>0,"uniqueId"=>$value->uniqueId))[0] ?? "";
            $value->source_time = $sourcestartdata->created_at ?? '';
            
            $destinationdata = $this->Sitefunction->fetchData("ttat_truck_trips",array("status"=>1,"uniqueId"=>$value->uniqueId))[0] ?? "";
            $value->destination_time = $destinationdata->created_at ?? '';

            $sourcereturndata = $this->Sitefunction->fetchData("ttat_truck_trips",array("status"=>2,"uniqueId"=>$value->uniqueId))[0] ?? "";
            $value->source_return_time = $sourcereturndata->created_at ?? '';
            
            if(isset($arg['page']) && $arg['page'] == 'report'){
                $lastHulOut = $this->db->query("SELECT * FROM ttat_truck_trips WHERE status = 2 AND truck_id = ".$value->truck_id." AND id < ".$value->id." ORDER BY created_at DESC LIMIT 1");
                $value->lastHulOut = $lastHulOut->num_rows() > 0 ? $lastHulOut->row() : "";
            }

            $data[] = $value;
        }

        return $data;
    }
    
    public function twoDatesArray($dateFrom,$dateTo){
        $iDateFrom = mktime(1, 0, 0, substr($dateFrom, 5, 2), substr($dateFrom, 8, 2), substr($dateFrom, 0, 4));
        $iDateTo = mktime(1, 0, 0, substr($dateTo, 5, 2), substr($dateTo, 8, 2), substr($dateTo, 0, 4));
        $aryRange = array();
        if ($iDateTo >= $iDateFrom) {
            array_push($aryRange, date('Y-m-d', $iDateFrom)); // first entry
            while ($iDateFrom<$iDateTo) {
                $iDateFrom += 86400; // add 24 hours
                array_push($aryRange, date('Y-m-d', $iDateFrom));
            }
        }
        return $aryRange;
    }

    public function truckMonitoringReportAvgHrs($arg)
    {
        $fromdate = $arg['fromdate'];
        $todate = $arg['todate'];

        $dates = $this->twoDatesArray($fromdate,$todate);

        $data = array();

        foreach($dates as $date):
            $truckData = array();
            foreach($arg['trucks'] as $truck):
                
                $arg_trip = array("truck_id"=>$truck->id,"fromdate"=>$date,"todate"=>$date,"return_type"=>"count");
                $trip_count = $this->ttatTruckTripsLogicFn($arg_trip);

                $new_ary = (object) array();
                $new_ary->truck_trips = $trip_count;
                $new_ary->truck_id = $truck->id;
                $new_ary->avgTripHrs = $trip_count ? number_format(24 / $trip_count,2) : '';
                $truckData[] = $new_ary;
            endforeach;
            $data[$date] = $truckData;
        endforeach;
        
        return $data;
    }

    public function tripsGraph($arg)
    {
        $trucks = $this->Sitefunction->fetchData("ttat_trucks",array("module_id"=>$arg['module_id'],"deleted_at"=>null),"id,name,color_code");

        if(!$trucks){
            return array();
        }

        $data = array();

        $dates = $this->twoDatesArray($arg['fromdate'],$arg['todate']);

        if(!$dates){
            return array();
        }

        foreach($trucks as $key => $truck):
            
            $newar = (object) array();
            $newar->truck_name = $truck->name;
            $newar->color_code = $truck->color_code;
            $newar->id = $truck->id;

            $truck_id = $truck->id;

            $date_trips = array();

            foreach($dates as $date):

                $arg_trip = array("truck_id"=>$truck_id,"fromdate"=>$date,"todate"=>$date,"return_type"=>"count");
                $trip_count = $this->ttatTruckTripsLogicFn($arg_trip);

                $trips_obj = (object) array("total"=>$trip_count,"label_name"=>$date);

                $date_trips[] = $trips_obj;

            endforeach;

            $newar->trip_counts = $date_trips;

            $data[] = $newar;

        endforeach;

        return $data;
    }

    public function truckTotalTripsGraph($arg){

        $trucks = $this->Sitefunction->fetchData("ttat_trucks",array("module_id"=>$arg['module_id'],"deleted_at"=>null),"id,name,color_code");

        if(!$trucks){
            return array();
        }

        $data = array();

        foreach($trucks as $key => $truck):
            
            $newar = (object) array();
            $newar->truck_name = $truck->name;
            $newar->color_code = $truck->color_code;
            
            $arg_trip = array("truck_id"=>$truck->id,"fromdate"=>$arg['fromdate'],"todate"=>$arg['todate'],"return_type"=>"count");
            $trip_count = $this->ttatTruckTripsLogicFn($arg_trip);

            $newar->total = $trip_count;

            $data[] = $newar;

        endforeach;

        return $data;
    }

    public function tripsTruckAvgTTATnew($arg){

        if(!$arg['truck_ids']){
            return array();
        }
        
        $fromdate = $arg['fromdate'];
        $todate = $arg['todate'];

        $dates = $this->twoDatesArray($fromdate,$todate);
        $trucks = $arg['truck_ids'];

        $data = array();
        
        foreach($dates as $date):
            $truckData = array();
            foreach($trucks as $truck):

                $arg_trip = array("truck_id"=>$truck,"fromdate"=>$date,"todate"=>$date,"return_type"=>"count");
                $trip_count = $this->ttatTruckTripsLogicFn($arg_trip);

                $avgTripHrs = $trip_count ? number_format(24 / $trip_count,2) : '';
                if($avgTripHrs){
                    $truckData[$truck] = $avgTripHrs;
                }
            endforeach;
            $data[$date] = $truckData;
        endforeach;

        $final_ar = array();
        foreach($trucks as $truck):
            $time_clm = array_column($data, $truck) ?? array();
            $trip_sum = array_sum($time_clm);
            $final_ar[] = number_format($trip_sum / count($time_clm),2);
        endforeach;

        return $data ? number_format( array_sum($final_ar) / count($trucks) ,2) : 0; 
    }
    
    public function tripsAvgTimeDashKpis($arg){
        
        if(!$arg['truck_ids']){
            return array();
        }

        $arg["return_type"] = "result";
        $trucktrips = $this->ttatTruckTripsLogicFn($arg);
        
        $data = array();
        $days_ar = array();
        $trucks_ar = array();

        foreach ($trucktrips as $key => $value) {

            $value->source_time = $value->created_at;

            $difftime = "";

            if($arg['truck_location'] == 'source'){

                $lastHulOut = $this->db->query("SELECT created_at FROM ttat_truck_trips WHERE status = 2 AND truck_id = ".$value->truck_id." AND id < ".$value->id." ORDER BY created_at DESC LIMIT 1");
                $value->lastHulOut = $lastHulOut->num_rows() > 0 ? $lastHulOut->row()->created_at : "";
                if($value->lastHulOut && $value->source_time):
                    $lastHulOutTime = new DateTime($value->lastHulOut);
                    $source_time = new DateTime($value->source_time);
                    $diff = $source_time->diff($lastHulOutTime);
                    $difftime = $diff->format('%H:%I');
                endif;
            }

            if($arg['truck_location'] == 'destination'){

                $sourcereturndata = $this->Sitefunction->fetchData("ttat_truck_trips",array("status"=>2,"uniqueId"=>$value->uniqueId))[0] ?? "";
                $value->source_return_time = $sourcereturndata->created_at ?? '';

                $destinationdata = $this->Sitefunction->fetchData("ttat_truck_trips",array("status"=>1,"uniqueId"=>$value->uniqueId))[0] ?? "";
                $value->destination_time = $destinationdata->created_at ?? '';

                if($value->destination_time && $value->source_return_time):
                    $destination_time = new DateTime($value->destination_time);
                    $source_return_time = new DateTime($value->source_return_time);
                    $diff = $source_return_time->diff($destination_time);
                    $difftime = $diff->format('%H:%I');
                endif;
            }

            if($difftime){
                $data[] = str_replace(":",".",$difftime);
                $days_ar[] = date('Y-m-d',strtotime($value->created_at));
                $trucks_ar[] = $value->truck_id;
            }
            
        }
        
        $days_ar_un = count(array_unique($days_ar)) ?? 0;
        $trucks_ar_un = count(array_unique($trucks_ar)) ?? 0;
        
        $days_divide = array_sum($data) / $days_ar_un;
        $truck_divide = $days_divide / $trucks_ar_un;

        return number_format( $truck_divide , 2);
    }

    public function ttatCurrentStock($module_id){
        $this->db->where("module_id",$module_id);
        $this->db->order_by("created_at","desc");
        $this->db->limit(1);
        $res = $this->db->get("ttat_stocks");
        if(!$res->num_rows() > 0):
            return false;
        endif;
        return $res->row();
    }

    public function findTotalTripsGraph($arg){
        
        $todate = date('Y-m-d');
        $today_fromdate = date('Y-m-d');
        $week_fromdate = date('Y-m-d', strtotime("this week"));
        $month_fromdate = date('Y-m-01');
        $year_fromdate = date('Y-01-01');

        $arg_trip = array("module_id"=>$arg['module_id'],"fromdate"=>$today_fromdate,"todate"=>$todate,"return_type"=>"count");
        $today_trip = $this->ttatTruckTripsLogicFn($arg_trip);

        $arg_trip['fromdate'] = $week_fromdate;
        $week_trip = $this->ttatTruckTripsLogicFn($arg_trip);

        $arg_trip['fromdate'] = $month_fromdate;
        $month_trip = $this->ttatTruckTripsLogicFn($arg_trip);

        $arg_trip['fromdate'] = $year_fromdate;
        $year_trip = $this->ttatTruckTripsLogicFn($arg_trip);

        $total_trips = array(
            array(
                "kpi_name"=>"Today",
                "total"=>$today_trip ?? 0
            ), 
            array(
                "kpi_name"=>"WTD",
                "total"=>$week_trip ?? 0
            ),
            array(
                "kpi_name"=>"MTD",
                "total"=>$month_trip ?? 0
            ),
            array(
                "kpi_name"=>"YTD",
                "total"=>$year_trip ?? 0
            )
        );

        return $total_trips;
        
    }

    public function ttatTruckTripsLogicFn($arg){

        $return_type = $arg['return_type'] ?? null;
        $truck_id = $arg['truck_id'] ?? null;
        $truck_ids = $arg['truck_ids'] ?? null;
        $module_id = $arg['module_id'] ?? null;
        $fromdate = $arg['fromdate'] ?? null;
        $todate = $arg['todate'] ?? null;

        if($return_type == 'count'){
            $this->db->select("id");
        }
        if($truck_id){
            $this->db->where("truck_id",$truck_id);
        }
        if($module_id){
            $this->db->where("module_id",$module_id);
        }
        if($truck_ids){
            $this->db->where_in("truck_id",$truck_ids);
        }
        $date_check = "";
        if($fromdate && $todate){
            $date_check = " AND ( DATE(created_at) >= '".$fromdate."' AND DATE(created_at) <= '".$todate."' ) ";
        }
        $this->db->where("status",0);
        $this->db->group_by("truck_id");
        $this->db->group_by("uniqueId");
        $this->db->order_by("created_at","desc");
        $this->db->where("uniqueId IN (SELECT uniqueId FROM ttat_truck_trips WHERE status  = 2 ".$date_check." ) ");
        $data = $this->db->get("ttat_truck_trips");

        if($return_type == 'count'){
            return $data->num_rows();
        }

        return $data->result();
    }
}

?>