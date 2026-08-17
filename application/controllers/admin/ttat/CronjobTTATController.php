<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

//ini_set("display_errors",1);

class CronjobTTATController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('TTAT_model');
    }
    
    public function latlongCronjob()
    {
        try
        {
            $jsonData = $this->TTAT_model->getVehiclesDataApi();

            if(!$jsonData){
                echo json_encode([
                    'status'=> 'empty',
                    'message' => 'Data not found',
                ], 404); die();
            }

            foreach ($jsonData as $key => $device) {

                if($device->ignition == 0){
                    continue;
                }
                
                $deviceData = $this->Sitefunction->fetchData("ttat_devices",array("device_unique_id"=>$device->id,"deleted_at"=>null))[0] ?? "";
                if(!$deviceData){
                    continue;
                }

                $truckdata = $this->Sitefunction->fetchData("ttat_trucks",array("device_id"=>$deviceData->id,"deleted_at"=>null))[0] ?? "";
                if(!$truckdata){
                    continue;
                }

                $module_id = $truckdata->module_id;

                $date = date("Y-m-d H:i:s");

                $devicelng = $this->db->query("SELECT * FROM ttat_device_latlongs WHERE latitude = '".$device->latitude."' AND longitude = '".$device->longitude."' AND device_id = ".$deviceData->id." AND ABS(TIMESTAMPDIFF(MINUTE, created_at, '".$date."')) <= 20 ORDER BY id DESC LIMIT 1");
                $devicelng = $devicelng->num_rows() > 0 ? $devicelng->row() : "";

                $insert_latlong = array(
                    "device_id"=>$deviceData->id,
                    "latitude"=>$device->latitude,
                    "longitude"=>$device->longitude,
                    "ignition"=>$device->ignition
                );

                if($devicelng){
                    $insert_latlong['updated_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->updateData("ttat_device_latlongs","id",$devicelng->id,$insert_latlong);
                }else{
                    $insert_latlong['created_at'] = CURRENT_DATETIME;
                    $insert_latlong['updated_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("ttat_device_latlongs",$insert_latlong);
                }

                $aryArgTrip = array("latitude"=>$device->latitude,"longitude"=>$device->longitude,"module_id"=>$truckdata->module_id);
                $trips = $this->TTAT_model->findNearestTrips($aryArgTrip);

                $lastTrip = $this->TTAT_model->tripLastData(array("truck_id"=>$truckdata->id));

                $uniqueId = time().$truckdata->id;

                //Source
                if($trips && $trips->triptype == 0){
                    if(!$lastTrip){     // Fresh Source
                        $insert_trip = array(
                            "truck_id"=>$truckdata->id,
                            "trip_id"=>$trips->id,
                            "latitude"=>$device->latitude,
                            "longitude"=>$device->longitude,
                            "uniqueId"=>$uniqueId,
                            "status"=>0,
                            "module_id"=>$module_id,
                            "created_at"=>CURRENT_DATETIME,
                            "updated_at"=>CURRENT_DATETIME
                        );
                        $this->Sitefunction->insertData("ttat_truck_trips",$insert_trip);
                    }
                }

                //Destination and must have source entry in db
                /*if($trips && $trips->triptype == 1){
                    if($lastTrip && $lastTrip->status == 0){
                        $insert_trip = array(
                            "truck_id"=>$truckdata->id,
                            "trip_id"=>$trips->id,
                            "latitude"=>$device->latitude,
                            "longitude"=>$device->longitude,
                            "uniqueId"=>$lastTrip->uniqueId,
                            "status"=>1,
                            "module_id"=>$module_id,
                            "created_at"=>CURRENT_DATETIME,
                            "updated_at"=>CURRENT_DATETIME
                        );
                        $this->Sitefunction->insertData("ttat_truck_trips",$insert_trip);
                    }
                }*/

                //In Shreeji
                if($lastTrip && $lastTrip->status == 0){
                    $shreeji_unloading = $this->Sitefunction->getIdWiseData("ttat_trips","id",9);
                    $aryArgNew = array("latitudeFrom"=>$shreeji_unloading->latitude,"longitudeFrom"=>$shreeji_unloading->longitude,"latitudeCurrent"=>$device->latitude,"longitudeCurrent"=>$device->longitude);
                    $tripdistance = $this->TTAT_model->findDistanceFromLatlong($aryArgNew);
                    if($tripdistance <= 110){
                        $insert_trip = array(
                            "truck_id"=>$truckdata->id,
                            "trip_id"=>$shreeji_unloading->id,
                            "latitude"=>$device->latitude,
                            "longitude"=>$device->longitude,
                            "uniqueId"=>$lastTrip->uniqueId,
                            "status"=>1,
                            "module_id"=>$module_id,
                            "created_at"=>CURRENT_DATETIME,
                            "updated_at"=>CURRENT_DATETIME
                        );
                        $this->Sitefunction->insertData("ttat_truck_trips",$insert_trip);
                    }
                }

                //Return to Source in hul
                if($lastTrip && $lastTrip->status == 1){
                    $chikuwadiLatlong = $this->Sitefunction->getIdWiseData("ttat_trips","id",3);
                    $aryArgNew = array("latitudeFrom"=>$chikuwadiLatlong->latitude,"longitudeFrom"=>$chikuwadiLatlong->longitude,"latitudeCurrent"=>$device->latitude,"longitudeCurrent"=>$device->longitude);
                    $tripdistance = $this->TTAT_model->findDistanceFromLatlong($aryArgNew);
                    if($tripdistance <= 110){
                        $insert_trip = array(
                            "truck_id"=>$truckdata->id,
                            "trip_id"=>$chikuwadiLatlong->id,
                            "latitude"=>$device->latitude,
                            "longitude"=>$device->longitude,
                            "uniqueId"=>$lastTrip->uniqueId,
                            "status"=>2,
                            "module_id"=>$module_id,
                            "created_at"=>CURRENT_DATETIME,
                            "updated_at"=>CURRENT_DATETIME
                        );
                        $this->Sitefunction->insertData("ttat_truck_trips",$insert_trip);
                    }
                }

                //Insert Source IN chikuwadi
                if($lastTrip && $lastTrip->status == 2){
                    $chikuwadiLatlong = $this->Sitefunction->getIdWiseData("ttat_trips","id",3);
                    $aryArgNew = array("latitudeFrom"=>$chikuwadiLatlong->latitude,"longitudeFrom"=>$chikuwadiLatlong->longitude,"latitudeCurrent"=>$device->latitude,"longitudeCurrent"=>$device->longitude);
                    $tripdistance = $this->TTAT_model->findDistanceFromLatlong($aryArgNew);
                    if($tripdistance <= 60){ //old : 45
                        $insert_trip = array(
                            "truck_id"=>$truckdata->id,
                            "trip_id"=>$chikuwadiLatlong->id,
                            "latitude"=>$device->latitude,
                            "longitude"=>$device->longitude,
                            "uniqueId"=>$lastTrip->uniqueId,
                            "status"=>3,
                            "module_id"=>$module_id,
                            "created_at"=>CURRENT_DATETIME,
                            "updated_at"=>CURRENT_DATETIME
                        );
                        $this->Sitefunction->insertData("ttat_truck_trips",$insert_trip);
                    }
                }

                //Insert Source
                if($lastTrip && $lastTrip->status == 3){
                    $chikuwadiLatlong = $this->Sitefunction->getIdWiseData("ttat_trips","id",3);
                    $aryArgNew = array("latitudeFrom"=>$chikuwadiLatlong->latitude,"longitudeFrom"=>$chikuwadiLatlong->longitude,"latitudeCurrent"=>$device->latitude,"longitudeCurrent"=>$device->longitude);
                    $tripdistance = $this->TTAT_model->findDistanceFromLatlong($aryArgNew);
                    if($tripdistance > 110){
                        $insert_trip = array(
                            "truck_id"=>$truckdata->id,
                            "trip_id"=>$chikuwadiLatlong->id,
                            "latitude"=>$device->latitude,
                            "longitude"=>$device->longitude,
                            "uniqueId"=>$uniqueId,
                            "status"=>0,
                            "module_id"=>$module_id,
                            "created_at"=>CURRENT_DATETIME,
                            "updated_at"=>CURRENT_DATETIME
                        );
                        $this->Sitefunction->insertData("ttat_truck_trips",$insert_trip);
                    }
                }
            }
            
            echo json_encode([
                'status'=> 'success',
                'message' => 'Lat-long inserted',
                'data'=>$jsonData ?? array()
            ], 200); die();

        }
        catch(\Exception $e)
        {
            echo json_encode([
                'status'=> 'error',
                'message' => 'Something went wrong',
                'error' => $e->getMessage()."-".$e->getLine()
            ], 500); die();
        }
    }

    public function vehicle_alert()
    {
        $limit_minutes = 120;
        
        $date = date('Y-m-d');
        $current_time = date('Y-m-d H:i:s');

        $trips_result = $this->db->query("SELECT MAX(id) as id FROM ttat_truck_trips WHERE DATE(created_at) = '".$date."' GROUP BY truck_id ORDER BY id DESC");
        $trips_result = $trips_result->num_rows() > 0 ? $trips_result->result() : array();

        if(!$trips_result){
            echo json_encode([
                'status'=> 0,
                'message' => 'Trips Not Found.',
            ], 404); die();
        }
        
        $is_send = 0;

        foreach($trips_result as $truckTrip){

            $tripdata = $this->Sitefunction->getIdWiseData("ttat_truck_trips","id",$truckTrip->id);

            $truckdata = $this->Sitefunction->getIdWiseData("ttat_trucks","id",$tripdata->truck_id);

            $to_time = strtotime($current_time);
            $from_time = strtotime($tripdata->created_at);
            $time_diff = round(abs($to_time - $from_time) / 60);
            $time_hrs = floor($time_diff / 60);

            $alarm_data = $this->Sitefunction->fetchData("ttat_alarms",array("truck_id"=>$truckdata->id,"hours"=>$time_hrs,"alarm_type"=>"stopped_alert","deleted_at"=>NULL))[0] ?? "";

            if(!$alarm_data || !$alarm_data->notify_users){
                continue;
            }

            $tripdata = $this->Sitefunction->getIdWiseData("ttat_trips","id",$tripdata->trip_id);

            $truck_name = $truckdata->name ?? "";
            $last_location = $tripdata->name ?? "";

            $diff_minutes = $time_diff;
            $hours = intdiv($diff_minutes, 60).' hours '. ($diff_minutes % 60). " minutes";
            $message = $truck_name." is at ".$last_location." from last ".$hours;

            $notify_users_ex = explode(',',$alarm_data->notify_users);
            $notify_users = $this->Sitefunction->fetchDataWhereIn("users",array("field"=>"user_id","value"=>$notify_users_ex),"user_id,firstname,lastname,device_android,device_iphone");
            
            foreach($notify_users as $user){

                //Insert alarm notifications for closure
                $alarm_notify = array(
                    "user_id"=>$user->user_id,
                    "truck_id"=>$truckdata->id,
                    "alarm_id"=>$alarm_data->id,
                    "alarm_type"=>$alarm_data->alarm_type,
                    "message"=>$message,
                    "created_at"=>CURRENT_DATETIME,
                    "updated_at"=>CURRENT_DATETIME
                );
                $this->Sitefunction->insertData("ttat_alarm_notifications",$alarm_notify);

                if(!$user->device_android){
                    continue;
                }
                
                $response = $this->NotificationModel->Android($user->device_android,$message);          

                //Insert push notification
                $array_arg = array("sender_id"=>1,"receiver_id"=>$user->user_id,"subject"=>"Truck Notify","message"=>$message,"type"=>"truck_stopped_notify","module_id"=>$truckdata->module_id);
                $this->NotificationModel->storeNotification($array_arg);

                $is_send = 1;
            }
        }
        
        if(!$is_send){
            echo json_encode([
                'status'=> 0,
                'message' => 'No vehicles found for alerts.',
            ], 404); die();
        }

        echo json_encode([
            'status'=> 1,
            'message' => 'Notified successfully.',
        ], 200); die();
    }

}