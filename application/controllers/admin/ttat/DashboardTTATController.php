<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

//ini_set("display_errors",1);

class DashboardTTATController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            //redirect("login",'refresh');
            //die();
        }
        $this->load->model('TTAT_model');
        $this->module_id = $this->session->userdata("is_user_logged_in") ['module_id'];
        $this->user_id = $this->session->userdata("is_user_logged_in") ['USER_ID'];
        $this->company_id = $this->session->userdata('company_data') ['company_id'];
        $this->vehicleData = $this->TTAT_model->getVehiclesDataApi();

        //Access dashboard publically
        if(!$this->module_id && $this->input->get("module_id")){
            $module_id = $this->input->get("module_id");
            $module_data = $this->CommonConnectionModel->getIdWiseData("modules","module_id",$module_id);
            $module_session = $this->session->userdata("is_user_logged_in");
            $module_session['module_id'] = $module_data->module_id;
            $module_session['module_insert_id'] = $module_data->module_id;
            $module_session['module_name'] = $module_data->module_name;
            $module_session['module_type'] = $module_data->module_type;
            $this->session->set_userdata('is_user_logged_in' ,$module_session);
            $this->module_id = $this->session->userdata("is_user_logged_in") ['module_id']; 
        }

        $this->source_label = $this->company_id != 84 ? 'HUL' : 'SOURCE';
        $this->destination_label = $this->company_id != 84 ? 'SHREEJI' : 'DESTINATION';
    }
    
    public function dashboard()
    {
        $fromdate = date('Y-m-d');
        $todate = date('Y-m-d');
        $vehicleDashboard = $this->VehicleCountData();
        $array_arg = array("fromdate"=>$fromdate,"todate"=>$todate,"module_id"=>$this->module_id);
        $trips_graph = $this->TTAT_model->tripsGraph($array_arg);
        $truck_trips_graph = $this->TTAT_model->truckTotalTripsGraph($array_arg);
        $this->load->view('ttat/dashboard/dashboard',["vehicleDashboard"=>$vehicleDashboard,"trucktrips"=>$trucktrips ?? array(),"trips_graph"=>$trips_graph,"truck_trips_graph"=>$truck_trips_graph,"fromdate"=>$fromdate,"todate"=>$todate,"source_label"=>$this->source_label,"destination_label"=>$this->destination_label]);
    }

    public function dashboardTripTableFilter()
    {
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $fromdate = date('Y-m-d',strtotime($fromdate));
        $todate = date('Y-m-d',strtotime($todate));
        $array_arg = array("fromdate"=>$fromdate,"todate"=>$todate,"module_id"=>$this->module_id);
        $trips_graph = $this->TTAT_model->tripsGraph($array_arg);
        $truck_trips_graph = $this->TTAT_model->truckTotalTripsGraph($array_arg);
        $return_res = array("trips_graph"=>json_encode($trips_graph),"truck_trips_graph"=>json_encode($truck_trips_graph));
        echo json_encode($return_res);
    }
    
    function VehicleCountData(){
        
        $vehicles = $this->vehicleData;

        $vehicleAtUnLoading = array();
        $vehicleAtLoading = array();
        $vehicleStopped_2hrs = array();
        
        $vehicleInfo = array();
                
        $truck_ids = array();
        
        foreach ($vehicles as $key => $value) {

            $device = $this->Sitefunction->fetchData("ttat_devices",array("device_unique_id"=>$value->id,"module_id"=>$this->module_id,"deleted_at"=>null))[0] ?? "";
            if(!$device){
                continue;
            }

            $truck = $this->Sitefunction->fetchData("ttat_trucks",array("device_id"=>$device->id,"deleted_at"=>null))[0] ?? "";
            if(!$truck){
                continue;
            }

            $value->truck_id = $truck->id;
            $value->truck_name = $truck->name;
            $value->device_name = $device->name;

            $truck_ids[] = $truck->id;

            $arg_avg = array("fromdate"=>date("Y-m-d"),"todate"=>date("Y-m-d"),"truck_ids"=>array($truck->id),"module_id"=>$truck->module_id);
            $avgTripValue = $this->TTAT_model->tripsTruckAvgTTATnew($arg_avg);
            $value->avgTripHr = $avgTripValue ?? 0;   

            $arg_trip = array("truck_id"=>$value->truck_id,"fromdate"=>date('Y-m-d'),"todate"=>date('Y-m-d'),"return_type"=>"count");
            $trip_count = $this->TTAT_model->ttatTruckTripsLogicFn($arg_trip);

            $value->truckTripsCount = $trip_count;

            $lastData = $this->TTAT_model->tripLastData(array("truck_id"=>$truck->id));

            //$value->current_location = $lastData && $lastData->status == 0 ? 'On The Way to Shreeji' : ($lastData->status == 1 ? 'Shreeji' : 'HUL');
            $value->current_location = $lastData && $lastData->status == 0 ? 'On The Way to '.$this->destination_label : ($lastData->status == 1 ? $this->destination_label : $this->source_label);
            $value->lastTimestamp = $lastData->created_at;

            $lastTimestamp = new DateTime($value->lastTimestamp);
            $currentTimestamp = new DateTime(date('Y-m-d H:i:s'));
            $timediff = $currentTimestamp->diff($lastTimestamp);
            $value->lastTimediff = $timediff->format('%H:%I');
            
            if($lastData->status == 3){
                $vehicleAtLoading[] = $key;
            }
            if($lastData->status == 1){
                $vehicleAtUnLoading[] = $key;
            }
            if($value->lastTimediff >= 2){
                $vehicleStopped_2hrs[] = $key;
            }

            $vehicleInfo[] = $value;     
        }

        $arg_avg = array("fromdate"=>date("Y-m-d"),"todate"=>date("Y-m-d"),"truck_ids"=>$truck_ids,"module_id"=>$truck->module_id);
        
        $avgTripValue = $this->TTAT_model->tripsTruckAvgTTATnew($arg_avg);
        $avgTripDay = $avgTripValue ?? 0;

        $arg_avg['fromdate'] = date('Y-m-d', strtotime("this week"));
        $arg_avg['todate'] = date('Y-m-d'); // today
        $avgTrip_wtd = $this->TTAT_model->tripsTruckAvgTTATnew($arg_avg);
        $avgTrip_week = $avgTrip_wtd ?? 0;

        $arg_avg['fromdate'] = date('Y-01-01');
        $arg_avg['todate'] = date('Y-m-d');
        $avgTrip_ytd = $this->TTAT_model->tripsTruckAvgTTATnew($arg_avg);
        $avgTrip_year = $avgTrip_ytd ?? 0;

        $arg_avg['fromdate'] = date('Y-m-01');//first day of month
        $arg_avg['todate'] = date('Y-m-d'); // today
        
        $avgTrip_mtd = $this->TTAT_model->tripsTruckAvgTTATnew($arg_avg);
        $avgTrip_month = $avgTrip_mtd ?? 0;
        
        $arg_avg['truck_location'] = 'destination';
        $avgTrip_shreeji = $this->TTAT_model->tripsAvgTimeDashKpis($arg_avg);
        $avgTrip_shreeji = $avgTrip_shreeji ?? 0;

        $arg_avg['truck_location'] = 'source';
        $avgTrip_hul = $this->TTAT_model->tripsAvgTimeDashKpis($arg_avg);
        $avgTrip_hul = $avgTrip_hul ?? 0;

        $current_stock_value = $this->TTAT_model->ttatCurrentStock($this->module_id)->stock_value ?? 0;

        $total_trips_graph = $this->TTAT_model->findTotalTripsGraph(array("module_id"=>$this->module_id));

        $vehicleAtLoading = count($vehicleAtLoading);
        $vehicleAtUnLoading = count($vehicleAtUnLoading);
        $vehicleStopped_2hrs = count($vehicleStopped_2hrs);

        $total_trucks = count($truck_ids) ?? 0;
        $total_load_unload = ($vehicleAtLoading + $vehicleAtUnLoading) ?? 0;
        $vehicleInTransit = $total_trucks - $total_load_unload;

        $data = (object) array(
            "vehicleInfo"=>$vehicleInfo,
            "vehicleStopped_2hrs"=>$vehicleStopped_2hrs,
            "avgTrip"=>$avgTripDay,
            "avgTrip_month"=>$avgTrip_month,
            "avgTrip_year"=>$avgTrip_month,
            "avgTrip_week"=>$avgTrip_week,
            "avgTrip_shreeji"=>$avgTrip_shreeji,
            "avgTrip_hul"=>$avgTrip_hul,
            "vehicleAtLoading"=>$vehicleAtLoading,
            "vehicleAtUnLoading"=>$vehicleAtUnLoading,
            "vehicleInTransit"=>$vehicleInTransit,
            "current_stock_value"=>$current_stock_value,
            "total_trips_graph"=>$total_trips_graph
        );

        return $data;
    }

    public function map_truck_latlong()
    {
        $device_name = $this->input->get('device_name');
        $this->vehicleData = $this->TTAT_model->getVehiclesDataApi();
        $data = array();
        foreach($this->vehicleData as $vehicle){

            $device = $this->Sitefunction->fetchData("ttat_devices",array("device_unique_id"=>$vehicle->id,"module_id"=>$this->module_id,"deleted_at"=>null))[0] ?? "";
            if(!$device){
                continue;
            }
            
            $addArray = [$vehicle->name,$vehicle->latitude,$vehicle->longitude];
            if(!$device_name){
                $data[] = $addArray;
            }
            if($device_name && $device_name == $vehicle->name){
                $data[] = $addArray;
            }
        }
        
        echo json_encode($data);
    }

}