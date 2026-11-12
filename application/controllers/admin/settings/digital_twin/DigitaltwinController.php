<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

//session_start();

class DigitaltwinController extends CI_Controller {

    public function __construct()
    {
        // error_reporting(E_ALL);
        // ini_set('display_errors', '1');
        parent::__construct();
        $this->load->model('Sitefunction');
        $this->load->model('User');
        $this->load->model('LocationModel');
        $this->load->model('DigitalTwinModel');
        $this->load->model('ImageUpload');
        $this->load->model('MaterialModel');
        $this->load->model("ModuleModel");
        $this->load->model("ThingsConnectModel");

        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
            redirect("login",'refresh');
            die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
    }

    public function location()
    {   
        $location_id = $this->input->get("location_id");
        if($location_id !=''){
            $data['edit_data'] = $this->LocationModel->getLocationIdWiseData($location_id);
            $data['location_id'] = $location_id;
        }

        $data['location_list_menu'] = 'yes';
        $data['site_list'] = $this->Sitefunction->getIdWiseDataAllData("sites","company_id",$this->company_id);
        $data['location_list'] = $this->LocationModel->getLocationList($this->company_id); 
        $this->load->view('settings/digital_twin/location',$data);
    }

    public function Processmappinglocation()
    {   
        $location_id = $this->input->get("location_id");
        if($location_id !=''){
            $data['edit_data'] = $this->LocationModel->getLocationIdWiseData($location_id);
            $data['location_id'] = $location_id;
        }

        $data['location_list_menu'] = 'yes';
        $data['site_list'] = $this->Sitefunction->getIdWiseDataAllData("sites","company_id",$this->company_id);
        $data['location_list'] = $this->LocationModel->getLocationList($this->company_id);
        $this->load->view('settings/digital_twin/process_mapping_location',$data);   
    }
   
    public function MachineList()
    {
        $location_id = $this->input->get("id");
        $data['machine_list'] = $this->DigitalTwinModel->getLocationWiseMachineList($location_id);
        $this->load->view('settings/digital_twin/machine',$data);
    }

    public function Digital_Twin_Machine()
    {
        $location_id = $this->input->get("id");
        $data['machine_list'] = $this->DigitalTwinModel->getLocationWiseDigitalTwinMachine($location_id);
        $this->load->view('settings/digital_twin/digital_twin_machine',$data);
    }

    public function Edit_digital_twin_machine()
    {
        $machine_id = $this->input->get("id");
        $data['machine_list'] = $this->DigitalTwinModel->getIDWiseDigitalTwinMachine($machine_id);
        $data['sensor_list'] = $this->DigitalTwinModel->getMachineWiseSensor($machine_id);
        $data['gadges_list'] = $this->DigitalTwinModel->getMachineWiseGadges($machine_id);
        $data['sop_list'] = $this->DigitalTwinModel->getMachineWisesop($machine_id);
        $this->load->view('settings/digital_twin/digital_twin_machine_edit',$data);
    }

    public function adddigitaltwin()
    {   
        $id = $this->input->post("id");
        $sensor_id = $this->input->post("sensor_id");
        $gadges_id = $this->input->post("gadges_id");
        $sop_id = $this->input->post("sop_id");
        $Manufacturer = $this->input->post("Manufacturer");
        $make = $this->input->post("machine_make");
        $sensors = $this->input->post("sensor");
        $gadges = $this->input->post("gadges");
        $sops = $this->input->post("sop");

        if(!isset($_FILES['machine_image']) && $_FILES['machine_image']['name'] ==''){
            $machine_image = $this->input->post("machine_img");
        }
        //vipin@19062023
        $valid_img = $this->Sitefunction->uploadFileExtensionValidity($_FILES['machine_image']['name'],'image');
        if(isset($_FILES['machine_image']) && $_FILES['machine_image'] !='' && $_FILES['machine_image']['name'] !='' && $valid_img)
        {
            $upload_path = MACHINE_IMAGE_PATH;
            $insert_data['machine_image'] = $this->ImageUpload->file_upload($upload_path,'machine_image');
            $machine_image = $insert_data['machine_image'];
        }

        $url = $_SERVER['HTTP_REFERER'];
        $flag = '1';

        if($Manufacturer == '' || $make == '')
        {
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($url);
            die();
        }

        $insert_data = array(
                            "manufacturer"=>$Manufacturer,
                            "machine_make"=>$make,
                            "digital_twin_flag"=>$flag,
                            "machine_image"=>$machine_image
                        );

        $insert_data['updated_at'] = CURRENT_DATETIME;
        $unit_inserted_id = $this->Sitefunction->updateData("machines","machine_id",$id,$insert_data);

        // insert and update sensor      
        if($sensors !='')
        {
            $this->sensor($sensors, $sensor_id);
        }      

        // insert and update Gadges
        if($gadges !='')
        {
            $this->gadges($gadges, $gadges_id);
        } 

        // insert and update Sops
        if($sops !='')
        {
            $this->sops($sops, $sop_id);
        }     

        $this->session->set_flashdata('success', 'Inserted Successfully.');
        if($sop_id !='' || $gadges_id !='' || $sensor_id !='')
        {
            $this->session->set_flashdata('success', 'Updated Successfully.');
        }
        
        redirect($url);
    }

    public function sensor($sensors, $sensor_id)
    {
        foreach ($sensors as $key => $sensor) {
            if(!$sensor)
            {
                $sen_id = $sensor_id[$key];

                $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
                $this->Sitefunction->updateData("digital_twin_sensors","sensor_id",$sen_id,$deleteUp);
                
                continue;
            }

            $insert_data = array(
                                "user_id"=>$this->user_id,
                                "machine_id"=>$id,
                                "sensor"=>$sensor
                            );

            if($sensor_id)
            {
                $sen_id = $sensor_id[$key];

                $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
                $this->Sitefunction->updateData("digital_twin_sensors","sensor_id",$sen_id,$deleteUp);
            }

            $insert_data['created_at'] = CURRENT_DATETIME;
            $inserted_id = $this->Sitefunction->insertData("digital_twin_sensors",$insert_data);
        }
    }

    public function gadges($gadges, $gadges_id)
    {
        foreach ($gadges as $key => $gadge) {
            if(!$gadge){
                $ga_id = $gadges_id[$key];
                $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
                $this->Sitefunction->updateData("digital_twin_gadges","gadges_id",$ga_id,$deleteUp);

                continue;
            }

            $insert_data = array(
                            "user_id"=>$this->user_id,
                            "machine_id"=>$id,
                            "gadges"=>$gadge
                        );

            if($gadges_id)
            {
                $ga_id = $gadges_id[$key];
                $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
                $this->Sitefunction->updateData("digital_twin_gadges","gadges_id",$ga_id,$deleteUp);
            }

            $insert_data['created_at'] = CURRENT_DATETIME;
            $inserted_id = $this->Sitefunction->insertData("digital_twin_gadges",$insert_data);
        }
    }

    public function sops($sops, $sop_id)
    {
        foreach ($sops as $key => $sop) {
            if(!$sop){
                $sa_id = $sop_id[$key];
                $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
                $this->Sitefunction->updateData("digital_twin_sops","sop_id",$sa_id,$deleteUp); 

                continue;
            }

            $insert_data = array(
                                "user_id"=>$this->user_id,
                                "machine_id"=>$id,
                                "sop"=>$sop
                                );

            if($sop_id) {
                $sa_id = $sop_id[$key];
                $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
                $this->Sitefunction->updateData("digital_twin_sops","sop_id",$sa_id,$deleteUp);
            } else {
                $insert_data['created_at'] = CURRENT_DATETIME;
                $inserted_id = $this->Sitefunction->insertData("digital_twin_sops",$insert_data);
            }
        }   
    }

    public function AddProcessFlow()
    {   
        $machine_id =$this->input->post('id');
        $lines=$this->input->post('location');
        $quantity =$this->input->post('quantity');
        $processs = $this->DigitalTwinModel->getMachineProcessflowflag($machine_id);

        foreach ($processs as $key => $process) {
            $process->process_flow_flag;
        }

        $url = $_SERVER['HTTP_REFERER'];
        if($process->process_flow_flag != '1')
        {
            $process_flow_flag ="1";
            $process_flow = array(
                "process_flow_flag"=>$process_flow_flag,
                "updated_at" => CURRENT_DATETIME
            );

            if($lines !='' && $quantity !='')
            {
                foreach ($lines as $key => $line) {
                    $insert_data = array(
                        "machine_id"=>$machine_id,
                        "line"=>$line,
                        "quantity"=>$quantity[$key]
                    );

                    $pcocessflow_flag = $this->Sitefunction->updateData("machines","machine_id",$machine_id,$process_flow);
                    $insert_data['created_at'] = CURRENT_DATETIME;
                    $inserted_id = $this->Sitefunction->insertData("digital_twin_processflows",$insert_data);

                    $this->session->set_flashdata('success', 'Inserted Successfully.');
                }
                $this->ProcessFlow($machine_id);
            }
            else
            {
                $this->session->set_flashdata('error', 'please complete all fields.');
            }
        }
        else
        {
            $this->ProcessFlow($machine_id);  
        } 
    }

    public function ProcessFlowUpdate()
    {   
        $machine_id = trim($this->input->post('id'));
        $lines = trim($this->input->post('location'));
        $quantity = trim($this->input->post('quantity'));

        $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
        $this->Sitefunction->updateData("digital_twin_processflows","machine_id",$machine_id,$deleteUp);

        foreach ($lines as $key => $line) {
            if($quantity[$key] !='')
            {
                $insert_data = array(
                    "machine_id"=>$machine_id,
                    "line"=>$line,
                    "quantity"=>$quantity[$key]
                );

                $insert_data['created_at'] = CURRENT_DATETIME;
                $inserted_id = $this->Sitefunction->insertData("digital_twin_processflows",$insert_data);

                $this->session->set_flashdata('success', 'Updated Successfully.'); 
            }
        }
        $this->ProcessFlow($machine_id);
    }

    public function ProcessFlow($machine_id)
    {
        $data['process_flow_lists'] = $this->DigitalTwinModel->getMachineWiseProcessFlow($machine_id);
        $this->load->view('settings/digital_twin/process_flow', $data);
    }
    
    public function ProcessFlowview()
    {
        $machine_id =$this->input->get('machine_id');
        $data['process_flow_lists'] = $this->DigitalTwinModel->getMachineWiseProcessFlow($machine_id);

        $this->load->view('settings/digital_twin/process_flow', $data);
    }

    public function ProcessFlowedit()
    {
        $machine_id =$this->input->get('machine_id');
        $data['machine_id'] = $machine_id;
        $data['process_flow_lists'] = $this->DigitalTwinModel->getMachineWiseProcessFlow($machine_id);

        $this->load->view('settings/digital_twin/process_flow_edit', $data);
    }

    //Dashboard file part
    public function dashboardDigitalTwin()
    {
        $this->user_id = $this->input->get("user_id");
        $sap_id = $this->input->get("sap_id");
        $bot_id = $this->input->get("bot_id");   
        $shift_id = $this->input->get("shift_id");   

        if($this->user_id){
            $data['user_id'] = $this->user_id;
            $data['edit_data'] = $this->CommonConnectionModel->getIdWiseData("users","user_id",$this->user_id);
        }
        if($sap_id){
            $data['sap_id'] = $sap_id;
            $data['sap_edit_data'] = $this->Sitefunction->getIdWiseData("sap","sap_id",$sap_id);
            $_GET['machine'] = 4;
        }
        if($bot_id){
            $data['bot_id'] = $bot_id;
            $data['bot_edit_data'] = $this->Sitefunction->getIdWiseData("bot","bot_id",$bot_id);
            $_GET['machine'] = 5;
        }
        if($shift_id){
            $data['shift_id'] = $shift_id;
            $data['shift_edit'] = $this->Sitefunction->getIdWiseData("tbl_shift","shift_id",$shift_id);
            $_GET['machine'] = 7;
            // echo "<pre>";print_r($data['shift_edit']);exit();
        }
        // material module
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $material_id = $this->input->get("material_id");

        $data['material_list'] = $this->MaterialModel->getMaterialListLimit("materials_new","company_id",$this->company_id);
        $data['sap_list'] = $this->Sitefunction->getIdWiseDataAllData("sap","company_id",$this->company_id);
        $data['bot_list'] = $this->Sitefunction->getIdWiseDataAllData("bot","company_id",$this->company_id);
        
        $module_list = $this->ModuleModel->getModulesFromCompanyIds(array('id'=>$this->company_id));
        $data['module_list'] = $module_list;

        $data['user_list'] = $this->CommonConnectionModel->UserListLimit();
        // echo $this->db->last_query();exit();
        $data['location_list'] = $this->LocationModel->getLocationListfilter($this->company_id);

        $array_arg = array("company_id"=>$this->company_id,"limit"=>5);
        $area_list = $this->DigitalTwinModel->digitaltwinAreas($array_arg);
        $data['area_list'] = $area_list;

        $data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift","company_id",$this->company_id);
        $data['module_data'] = $this->Sitefunction->getIdWiseData("modules","module_id",$module_id);
        $this->load->view("settings/digital_twin/dashboard_digital_twin", $data);
    }
    public function add_holidays(){
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed
        $this->data['company_id'] = $this->company_id;
        $this->data['holiday_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift_holidays","company_id",$this->company_id);
        $this->data['active_twin'] = 'shift'; // @maulik@02062025 - add this line to show shift tab highlighted 
        $this->load->view('settings/digital_twin/holidays_add',$this->data);
    }
    public function store_holidays(){
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed

        // echo "<pre>";print_r($this->input->post());exit();
        $company_id = $this->input->post("company_id");
        $holiday_year = $this->input->post("holiday_year");
        $holiday_date = $this->input->post("holiday_date");
        $holiday_remark = $this->input->post("holiday_remark");
        $id = $this->input->post("id");
        if(!empty($holiday_date) && !empty($holiday_remark)){
            foreach ($holiday_date as $key => $h_date) { 
                if(empty($h_date)){
                    continue;
                }
                $dataArray = array(
                    "company_id" => $company_id,
                    "holiday_date" => date('Y-m-d',strtotime($h_date)),
                    "holiday_year" => date('Y',strtotime($h_date)),
                    // "holiday_year" => isset($holiday_year[$key]) ? $holiday_year[$key] : '',
                    "holiday_remark" => isset($holiday_remark[$key]) ? $holiday_remark[$key] : '',
                    "updated_at" => CURRENT_DATETIME,
                );
                if(!empty($id[$key]) && $id[$key] > 0){
                    $this->Sitefunction->updateData("tbl_shift_holidays","id",$id[$key],$dataArray);
                    $this->session->set_flashdata('success', 'Updated succesfully.');
                }else{
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("tbl_shift_holidays",$dataArray);
                    $this->session->set_flashdata('success', 'Added succesfully.');
                }
            }
        }else{
            $this->session->set_flashdata('error', 'please complete all fields!');
        }
        redirect_back('admin/shift/holidys/add', 'refresh');
    }
    public function delete_holiday(){
        $id = $this->input->get("id");
        $this->Sitefunction->deleteData("tbl_shift_holidays","id",$id);
        if (!empty($id) && $id > 0) {
            #ActivityLog-start @Nilesh@05112026 Digital Twin shift holiday delete
            $logData = [
                "action" => "delete",
                "table_name" => "tbl_shift_holidays",
                "table_id" => $id,
                "log_type" => 'shift_holiday_delete',
                "additional_data" => "Digital Twin shift holiday delete, id = " . $id,
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
        }
        $this->session->set_flashdata('success', 'Deleted succesfully.');
    }
    public function shiftHourData(){
        $shift_id = $this->input->get("shift_id");
        if(!empty($shift_id)){
            $this->data['shift_id'] = $shift_id;
            $this->data['shift_data'] = $this->Sitefunction->getIdWiseData("tbl_shift","shift_id",$shift_id);
            $this->data['dataList'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift_hours","shift_id",$shift_id);
            $this->data['default_r'] = 1;
            $this->load->view("settings/digital_twin/shift_modal", $this->data);
        }
    }
    public function delete_hours(){
        $id = $this->input->get("id");
        $this->Sitefunction->deleteData("tbl_shift_hours","id",$id);
        if (!empty($id) && $id > 0) {
            #ActivityLog-start @Nilesh@05112026 Digital Twin shift hour delete
            $logData = [
                "action" => "delete",
                "table_name" => "tbl_shift_hours",
                "table_id" => $id,
                "log_type" => 'shift_hour_delete',
                "additional_data" => "Digital Twin shift hour delete, id = " . $id,
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
        }
        $this->session->set_flashdata('success', 'Deleted succesfully.');
    }

    public function shiftTimeManagement(){
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed

        // echo "<pre>";print_r($this->input->post());exit();
        $shift_id = $this->input->post("shift_id");
        $shift_hours = $this->input->post("shift_hours");
        $hour_start_time = $this->input->post("hour_start_time");
        $hour_end_time = $this->input->post("hour_end_time");
        $hour_remark = $this->input->post("hour_remark");
        $npa_time = $this->input->post("npa_time");
        $npa_end_time = $this->input->post("npa_end_time");
        $npa_start_Time = $this->input->post("npa_start_Time");
        $id = $this->input->post("id");
        $today = date("Y-m-d");
        $hasShiftHour = is_array($shift_hours) && array_key_exists(0, $shift_hours) && $shift_hours[0] !== '' && $shift_hours[0] !== null;
        if(!empty($shift_id) && $hasShiftHour){
            $d_count = 0;
            // echo "<pre>";
            foreach ($shift_hours as $skey => $shour) {
                $next_day = date('Y-m-d',strtotime($today.'+1 day'));
                if(strtotime($hour_start_time[$skey]) >  strtotime($hour_end_time[$skey])){
                    $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$hour_end_time[$skey]));
                    $formdate = date('Y-m-d H:i:s',strtotime($today.' '.$hour_start_time[$skey]));

                    $npatodate = date('Y-m-d H:i:s',strtotime($next_day.' '.$npa_end_time[$skey]));
                    $npaformdate = date('Y-m-d H:i:s',strtotime($next_day.' '.$npa_start_Time[$skey]));
                }else{
                    $todate = date('Y-m-d H:i:s',strtotime($today.' '.$hour_end_time[$skey]));
                    $formdate = date('Y-m-d H:i:s',strtotime($today.' '.$hour_start_time[$skey]));

                    $npatodate = date('Y-m-d H:i:s',strtotime($today.' '.$npa_end_time[$skey]));
                    $npaformdate = date('Y-m-d H:i:s',strtotime($today.' '.$npa_start_Time[$skey]));
                }
                if(strtotime($todate) > strtotime($formdate)){
                    $minutesDiff = round(abs(strtotime($todate) - strtotime($formdate)) / 60);
                    if($npa_end_time[$skey] != '0:00:00' && $npa_start_Time[$skey] != '0:00:00'){
                        // echo "npa starttime ".$npatodate.' npa endtime '.$npaformdate;
                        $npa_diff = round(abs(strtotime($npatodate) - strtotime($npaformdate)) / 60);
                        // echo $npa_diff;exit;
                    }else{
                        $npa_diff = 0;
                    }
                }else{
                    $minutesDiff = round(abs(strtotime($formdate) - strtotime($todate)) / 60);
                    if($npa_end_time[$skey] != '0:00:00' && $npa_start_Time[$skey] != '0:00:00'){
                        $npa_diff = round(abs(strtotime($npaformdate) - strtotime($npatodate)) / 60);
                    }else{
                        $npa_diff = 0;
                    }
                }

                $npastartTime = !empty($npa_start_Time[$skey]) && $npa_start_Time[$skey] != '0:00:00' ? date('H:i:s',strtotime($npa_start_Time[$skey])) : '00:00:00';
                $npaendtime = !empty($npa_end_time[$skey]) && $npa_end_time[$skey] != '0:00:00' ? date('H:i:s',strtotime($npa_end_time[$skey])) : '00:00:00';
                
                $startTime = !empty($hour_start_time[$skey]) ? date('H:i:s',strtotime($hour_start_time[$skey])) : '00:00:00';
                $endTime = !empty($hour_end_time[$skey]) && $hour_end_time[$skey] != '0:00:00' ? date('H:i:s',strtotime($hour_end_time[$skey])) : '0:00:00'; // 23:59:59

                $npaTime = $npa_diff;
                $planned_time = $minutesDiff -  $npa_diff;
                $dataArray = array(
                    "shift_id"=>$shift_id,
                    "shift_hours"=>$shour,
                    "hour_start_time"=> $startTime,
                    "hour_end_time"=> $endTime,
                    "remark" => $hour_remark[$skey],
                    "npa_time" => $npa_diff,
                    "planned_time" => $planned_time,
                    "npa_start_Time" => $npastartTime,
                    "npa_end_time" => $npaendtime,
                    "updated_at" => CURRENT_DATETIME
                );
                // print_r($dataArray);
                if(!empty($id[$skey]) && $id[$skey] > 0){
                    $this->Sitefunction->updateData("tbl_shift_hours","id",$id[$skey],$dataArray);
                    $this->session->set_flashdata('success', 'Updated succesfully.');
                }else{
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("tbl_shift_hours",$dataArray);
                    $this->session->set_flashdata('success', 'Added succesfully.');
                }
                // print_r($dataArray);
            }
            // exit();
        }else{
            $this->session->set_flashdata('error', 'please complete all fields!');
        }
        $url = site_url()."admin/digital-twin-new/shift";
        redirect($url,"refresh");
        // redirect($_SERVER['HTTP_REFERER'],'refresh');
    }

    public function dashboardDigitalTwinMaterialFilter(){
        $data['material_list'] = $this->Sitefunction->getIdWiseDataAllData("materials_new","company_id",$this->company_id);
        $this->load->view("settings/digital_twin/dashboard_digital_twin_material_filter", $data);
    }

    public function dashboardDigitalTwinFilter(){
        $data['user_list'] = $this->CommonConnectionModel->UserList();
        $this->load->view("settings/digital_twin/dashboard_digital_twin_filter", $data);
    }

    public function dashboardDigitalTwinLocationFilter(){
        //$data['location_list'] = $this->LocationModel->getLocationList($this->company_id);
        $data['location_list'] = $this->Sitefunction->fetchData("locations",array("company_id"=>$this->company_id,"deleted_at"=>"0000-00-00 00:00:00"));
        $this->load->view("settings/digital_twin/dashboard_digital_twin_location_filter", $data);
    }
    public function updateLocationOnChangeStatus(){
        // error_reporting(E_ALL);
        // ini_set('display_errors', '1');

        $location_id = $this->input->get('location_id');
        $onchange_statu = $this->input->get('onchange_statu');
        if(!empty($location_id) && $location_id > 0){
            $row_table = "plc_floattable_".$location_id;
            $table_name = "plc_floattable_".$location_id."_onchange";
            if($onchange_statu == "1"){    
                if($this->db->table_exists($row_table) && !$this->db->table_exists($table_name)){
                    $this->db->query("CREATE TABLE ".$table_name." LIKE ".$row_table);
                }
            }else{
                if($this->db->table_exists($table_name)) {
                    // $this->db->drop_table($table_name);
                    $this->SitefunctionIot->dropTable($table_name);
                    $insert_data = array(
                        "user_id"=>$this->user_id,
                        "location_id"=>$location_id,
                        "table_name"=>$table_name,
                        "created_at"=>CURRENT_DATETIME,
                        "updated_at"=>CURRENT_DATETIME
                    );
                    $this->SitefunctionIot->insertData("tbl_onchange_log",$insert_data);
                }
            }
            $this->Sitefunction->updateData("locations","location_id",$location_id,array("on_change_status"=>$onchange_statu));
        }
    }
    public function addMatrix($location_id){
        // echo $this->company_id;exit();
        $matrix_id = $this->input->get("matrix_id");
        if(!empty($matrix_id)){
            $this->data['edit_data'] = $this->Sitefunction->getIdWiseData("location_matrix","matrix_id",$matrix_id);
        }
        $this->data['shiftList'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift","company_id",$this->company_id);
        $this->data['location_id'] = $location_id;
        $this->data['locations'] = $this->Sitefunction->getIdWiseData("locations","location_id",$location_id);
        $this->data['matrix_list'] = $this->Sitefunction->getIdWiseDataAllData("location_matrix","location_id",$location_id);
        // echo "<pre>";print_r($this->data['matrix_list']);exit();
        $this->load->view("settings/digital_twin/matrix/add_matrix",$this->data);

    }
    public function addResourceMatrix(){
        // echo "<pre>";print_r($this->input->post());
        $location_id = $this->input->post("location_id");
        $matrix_id = $this->input->post("matrix_id");
        $matrix_date = $this->input->post("matrix_date");
        $shift_id = $this->input->post("shift_id");
        $planned_number = $this->input->post("planned_number");
        $rejcted_number = $this->input->post("rejcted_number");
        if(!empty($location_id)){
            $where_array = array("location_id"=>$location_id,"shift_id"=>$shift_id,"DATE(matrix_date)" => date('Y-m-d',strtotime($matrix_date)));
            if(!empty($matrix_id) && $matrix_id > 0){
                $where_array['matrix_id != '] = $matrix_id;
            }
            $table_old = $this->Sitefunction->fetchData("location_matrix",$where_array);

            if(empty($table_old)){
                $dataArray = array(
                    "company_id" => $this->company_id,
                    "location_id" => $location_id,
                    "shift_id" => $shift_id,
                    "matrix_date" => date('Y-m-d',strtotime($matrix_date)),
                    "planned_number" => $planned_number,
                    "rejcted_number" => !empty($rejcted_number) ? $rejcted_number : 0,
                    "updated_at" => CURRENT_DATETIME
                );
                if(!empty($matrix_id) && $matrix_id > 0){
                    $this->Sitefunction->updateData("location_matrix","matrix_id",$matrix_id,$dataArray);
                    $this->session->set_flashdata('success', 'Location Matrix Updated succesfully.');
                }else{
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("location_matrix",$dataArray);
                    $this->session->set_flashdata('success', 'Location Matrix Added succesfully.');
                }
            }else{
                $this->session->set_flashdata('error', 'Matrix already added on the selected Date!');
            }
        }
        redirect($_SERVER['HTTP_REFERER'],'refresh');
    }

    // add model 
    // Nilesh Pandit
    public function addMould($location_id){
        $this->UrlAccessModel->canDigitalTwinMatrixPage(); //@mitesh@27112024#brokenaccesscontrol

        $mould_id = $this->input->get('mould_id');
        $type = $this->input->get('type');
        if(!empty($mould_id) && $mould_id > 0){
            $this->data['edit_data'] = $this->Sitefunction->getIdWiseData("tbl_mould_planning","mould_id",$mould_id);
        }
        // $this->data['mould_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_mould_planning","location_id",$location_id);
        
        // 25/04/2023 get Mapped Model list 
        // $this->data['mould_list'] = $this->SitefunctionIot->get_model_mapped_list($location_id);
        $this->data['mould_list'] = $this->SitefunctionIot->get_resource_wise_model($location_id);
        // $this->data['mould_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_mould_planning","company_id",$this->company_id);
        // echo "<pre>";print_r($this->data['mould_list']);exit();
        $this->data['location_id'] = $location_id;
        if(!empty($type) && $type == "planning-machines"){
            $this->data['back_url'] = site_url('admin/digital-twin-new/planning-machines');
        }else if(!empty($type) && $type == "p-role"){
            $this->data['back_url'] = site_url('admin/things/connect/production-planning');
        }else{
            $this->data['back_url'] = site_url('admin/digital-twin-new/machines');
        }
        $this->data['user_role'] = $this->user_role;
        $this->data['production_type'] = $this->SitefunctionIot->get_data_by_id("companies","company_id",$this->company_id,"production_planning_type",array(),"","","","row");
        $this->data['locations'] = $this->Sitefunction->getIdWiseData("locations","location_id",$location_id);
        $this->data['type'] = $type;
        $this->data['active_twin'] = 'machine';
        $this->data['active_machine'] = 'model';
        $this->load->view("settings/digital_twin/matrix/add_mould",$this->data);
    }
    /*Nilesh 05/10/2023*/
    /*line model creation*/
    public function lineModel($line_id){
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed
        $mould_id = $this->input->get('mould_id');
        if(!empty($mould_id) && $mould_id > 0){
            $this->data['edit_data'] = $this->Sitefunction->getIdWiseData("tbl_mould_planning","mould_id",$mould_id);
        }
        // $this->data['mould_list'] = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","line_id",$line_id);
        $this->data['mould_list'] = $this->SitefunctionIot->get_model_list($line_id);
        // echo "<pre>";print_r($this->data['mould_list']);exit();
        $this->data['line_id'] = $line_id;
        $this->data['line_data'] = $this->SitefunctionIot->get_data_by_id("lines","line_id",$line_id,"*",array(),"","","","row");

        $this->data['production_type'] = $this->SitefunctionIot->get_data_by_id("companies","company_id",$this->company_id,"production_planning_type",array(),"","","","row");
        $this->data['locations'] = $this->Sitefunction->get_data_by_id("locations","line_id",$line_id);

        $this->data['active_twin'] = 'line';
        $this->data['active_plan'] = 'add_model';

        $this->load->view("settings/digital_twin/matrix/line_plan_model",$this->data);
    }
    /*@Nilesh*/
    /*line model store*/
    public function lineModelAdd(){
        $line_id = $this->input->post("line_id");
        $mould_name = $this->input->post("mould_name");
        $no_of_cavities = $this->input->post("no_of_cavities");
        $active_cavities = $this->input->post("active_cavities");
        $ideal_cycle_time = $this->input->post("ideal_cycle_time");
        $ict_frequency = $this->input->post("ict_frequency");
        $cavity_weight = $this->input->post("cavity_weight");
        $energy_multipler = $this->input->post("energy_multipler");
        $sap_code = $this->input->post("sap_code");
        $id = $this->input->post('id');

        // echo "<pre>";print_r($this->input->post());exit;

        $line_data = $this->SitefunctionIot->get_data_by_id("locations","line_id",$line_id,"GROUP_CONCAT(DISTINCT(location_id)) AS location_id",array("compatibility_status"=>"1"),"","","","row");
        $old_lines = array();

        // echo "<pre>";print_r($line_data);exit;
        

        $location_id = $line_data->location_id ?? "";
        if(!empty($line_id) && !empty($mould_name[0])){
            foreach ($mould_name as $key => $name) {
                $model_id_new = 0;
                $resources_arr = (!empty($location_id) && is_array($location_id)) ? explode(",",$location_id) : array();
                if(!empty($id[$key]) && $id[$key] > 0){
                    $model_id_new = !empty($id[$key]) ? $id[$key] : 0;
                    $resource_ids = !empty($location_id) ? $location_id : "";
                }else{
                    $model_data = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_name",$name,"*",array("company_id"=>$this->company_id,"deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
                    $old_machine_ids = array();
                    $model_id = 0;
                    if(!empty($model_data)){
                        $old_machine_ids = (!empty($model_data->resource_ids) && is_array($model_data->resource_ids)) ? explode(",",$model_data->resource_ids) : array();

                        $old_lines = !empty($model_data->line_id) ? explode(",",$model_data->line_id) : array();

                        $model_id_new = !empty($id[$key]) && $id[$key] == $model_data->mould_id ? $id[$key] : $model_data->mould_id;
                    }
                    $new_array_ids =  array_unique(array_merge($resources_arr , $old_machine_ids));
                    $resource_res = array_filter($new_array_ids, array($this,'isNumeric'));
                    $resource_ids = !empty($resource_res) ? implode(",", $resource_res) : "";
                }
                
                $ideal_cycle_time = !empty($ideal_cycle_time[$key]) ? $ideal_cycle_time[$key] : 0;
                $ict_frequency = $ideal_cycle_time > 0 ? round($ideal_cycle_time / 60000 ,2) : 1;

                if($line_id != ""){
                    $old_lines[] = $line_id;
                }
                
                $line_array_filter = array_filter(array_unique($old_lines), array($this,'isNumeric'));
                // echo "<pre>";print_r($line_array_filter);exit;

                $dataArray = array(
                    "company_id"=>$this->company_id,
                    "line_id" => !empty($line_array_filter) ? implode(",", $line_array_filter) : "",
                    "resource_ids" => $resource_ids,
                    "mould_name" => $name,
                    "sap_code" => $sap_code[$key] ?? '',
                    "no_of_cavities" => !empty($no_of_cavities[$key]) ? $no_of_cavities[$key] : 0,
                    "active_cavities" => !empty($active_cavities[$key]) ? $active_cavities[$key] : 0,
                    "cavity_weight" => !empty($cavity_weight[$key]) ? $cavity_weight[$key] : 0,
                    "energy_multipler" => !empty($energy_multipler[$key]) ? $energy_multipler[$key] : 0,
                    "ideal_cycle_time" => $ideal_cycle_time,
                    "ict_frequency" => ($ict_frequency > 1 ? $ict_frequency : 1),
                    // "ict_frequency" => !empty($ict_frequency[$key]) ? $ict_frequency[$key] : 0,
                    "updated_at" => CURRENT_DATETIME,
                );
                // echo "<pre>";print_r($dataArray);exit;
                if(isset($_FILES['model_image']) && $_FILES['model_image']['name'][$key]){
                    //vipin@19062023
                    $valid_img = $this->Sitefunction->uploadFileExtensionValidity(_FILES['model_image']['name'][$key],'image');
                    if($valid_img){               
                        $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."model_image/";
                        $tmp = $_FILES['model_image']['tmp_name'][$key];
                        $file = $_FILES['model_image']['name'][$key];
                        $ext = explode(".",$file);
                        $curr_time = strtotime(CURRENT_DATETIME);
                        $imagename = $curr_time.rand(10,50).".".$ext[1];
                        $movefilename = $upload_path.$imagename;
                        $array_cmd = array("pathInfo"=>$upload_path);
                        $this->Sitefunction->createDirectoryMultiple($array_cmd);
                        if(move_uploaded_file($tmp, $movefilename))
                        {
                            $dataArray['model_image'] = $imagename;
                        }
                    }
                }
                if(!empty($model_id_new) && $model_id_new > 0){
                    $this->Sitefunction->updateData("tbl_mould_planning","mould_id",$model_id_new,$dataArray);
                    $this->session->set_flashdata('success', 'Updated succesfully.');                    
                }else{
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $inserted_id = $this->Sitefunction->insertData("tbl_mould_planning",$dataArray);
                    $qrcode_image = $this->generateModelQRCode($inserted_id, $dataArray);
                    $update_qr = array("model_qrcode"=>$qrcode_image);
                    $this->Sitefunction->updateData("tbl_mould_planning","mould_id",$inserted_id,$update_qr);
                    $this->session->set_flashdata('success', 'Inserted succesfully.');
                }
            }
        }else{
            $this->session->set_flashdata('error', 'please complete all fields.');
        }
        $url = site_url('admin/line/model/plan/').$line_id;
        redirect($url,'refresh');
    }
    /*check string or numeric value */
    public function isNumeric($value) {
        return is_numeric($value);
     }
    /*time base plan add */
    public function timeBasePlan($line_id){
        $plan_id = $this->input->get('plan_id');
        if(!empty($plan_id) && $plan_id > 0){
            $this->data['edit_data'] = $this->Sitefunction->getIdWiseData("tbl_production_planning","id",$plan_id);
        }
        $this->data['total_npa'] = $this->SitefunctionIot->getShiftNPA($this->company_id);
        $this->data['line_id'] = $line_id;
        // $this->data['mould_list'] = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","line_id",$line_id);
        $this->data['mould_list'] = $this->SitefunctionIot->get_model_list($line_id);
        // $this->data['plan_list'] = $this->SitefunctionIot->get_data_by_id("tbl_production_planning","line_id",$line_id,"*",array("plan_production_type"=>"time","deleted_at"=>"0000-00-00 00:00:00"));
        $this->data['plan_list'] = $this->ThingsConnectModel->line_wise_plan($line_id,"time");
        $this->data['line_data'] = $this->SitefunctionIot->get_data_by_id("lines","line_id",$line_id,"*",array(),"","","","row");
        $this->data['production_type'] = $this->SitefunctionIot->get_data_by_id("companies","company_id",$this->company_id,"production_planning_type",array(),"","","","row");
        $this->data['active_plan'] = 'plan_time';
        $this->data['active_twin'] = 'line';
        $this->load->view("settings/digital_twin/matrix/line_plan_time_base_add",$this->data);
    }
    /*Plan Production Store Line Wise */
    public function planProductionStoreLineWise(){
        $url = $_SERVER['HTTP_REFERER'];
        $line_id = $this->input->post("line_id");
        $mould_id = $this->input->post("mould_id");
        $total_plan_production = $this->input->post("total_plan_production");
        $start_time = $this->input->post("start_time");
        $start_date = $this->input->post("start_date");
        // $start_date = strtotime(str_replace('/', '-', $start_date))
        $end_time = $this->input->post("end_time");
        $end_date = $this->input->post("end_date");
        $plandate = $this->input->post("plandate");
        $plan_production_type = $this->input->post("plan_production_type");
        $shift_id = $this->input->post("shift_id");
        $total_npa = $this->input->post("total_npa");
        //add confidence in qty based production planning #vipin@22082023
        $confidence = '0';//$this->input->post("confidence");
        $id = $this->input->post('id');
        $location_data = $this->SitefunctionIot->get_data_by_id("locations","line_id",$line_id);

        if(!empty($location_data) && !empty($line_id) && !empty($mould_id[0])){
            foreach ($mould_id as $key => $mouldId) {
                if($plan_production_type != '' && $plan_production_type == 'quantity'){
                    $startDate = !empty($start_date[$key]) ? date('Y-m-d',strtotime(str_replace('/', '-', $start_date[$key]))) : '';
                    $endDate = !empty($end_date[$key]) ? date('Y-m-d',strtotime(str_replace('/', '-', $end_date[$key]))) : '';
                }else{
                    $startDate = !empty($start_date[$key]) ? date('Y-m-d',strtotime($start_date[$key])) : '';
                    $endDate = !empty($end_date[$key]) ? date('Y-m-d',strtotime($end_date[$key])) : '';
                }
                $starttime = !empty($start_time[$key]) ? date('H:i:s',strtotime($start_time[$key])) : '00:00:00';
                $endtime = !empty($end_time[$key]) ? date('H:i:s',strtotime($end_time[$key])) : '00:00:00';

                $plant_start = $startDate.' '.$starttime;
                $plant_end = $endDate.' '.$endtime;

                $model_name = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$mouldId,"mould_name",array(),"","","","row")->mould_name ?? "";

                $dataArray = array(
                    // "location_id" => $location_id,
                    "line_id" => $line_id,
                    "mould_id" => $mouldId,
                    "model_name" => $model_name,
                    "shift_id" => !empty($shift_id[$key]) ? $shift_id[$key] : 0,
                    "confidence" => !empty($confidence[$key]) ? $confidence[$key] : 0,
                    "plan_date" => !empty($plandate[$key]) ? date('Y-m-d',strtotime($plandate[$key])) : date('Y-m-d',strtotime(str_replace('/', '-', $start_date[$key]))),
                    "total_plan_production" => !empty($total_plan_production[$key]) ? $total_plan_production[$key] : 0,
                    "start_time" => $starttime,
                    "start_date" => $startDate,
                    "end_time" => $endtime,
                    "end_date" => $endDate,
                    "plan_production_type" => !empty($plan_production_type) ? $plan_production_type : 'time',
                    "updated_at" => CURRENT_DATETIME,
                );
                if(!empty($plan_production_type) && ($plan_production_type == 'quantity' || $plan_production_type == 'shift')){
                    // $plan_npa = $this->DigitalTwinModel->get_npa_diff($mouldId,$dataArray['start_time'],$dataArray['start_date'],$dataArray['end_time'],$dataArray['end_date'],$this->company_id);
                    $dataArray['plan_npa'] = $this->getPlanNpaValue($total_npa, $key); 
                    // if(!empty($total_npa) && $total_npa > 0){
                    //     $dataArray['plan_npa'] = $total_npa; 
                    // }else{
                    //     $plan_npa = $this->calculateend_npa($mouldId,$total_plan_production[$key],$start_time[$key],$start_date[$key]);
                    //     $dataArray['plan_npa'] = !empty($plan_npa) ? $plan_npa : 0;
                    // } 
                }else{
                    $plan_npa = $this->DigitalTwinModel->get_npa_diff($mouldId,$start_time[$key],$start_date[$key],$end_time[$key],$end_date[$key],$this->company_id);
                    $dataArray['plan_npa'] = !empty($plan_npa) ? $plan_npa : 0;
                }
                // echo "<pre>";print_r($dataArray);exit();
                if(!empty($id[$key]) && $id[$key] > 0){
                    $this->Sitefunction->updateData("tbl_production_planning","id",$id[$key],$dataArray);
                    $this->session->set_flashdata('success', 'Updated succesfully.'); 
                    if(!empty($plan_production_type) && $plan_production_type == 'time'){
                        $url = site_url('admin/line/time-base-plan/').$line_id;                 
                    }else if(!empty($plan_production_type) && $plan_production_type == 'shift'){
                        $url = site_url('admin/production/shift/wise/add/').$line_id;
                    }else{
                        $url = site_url('admin/line/quantity-base-plan/').$line_id;                 
                    }  
                }else{
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    foreach ($location_data as $key => $lrow) {
                        $checkPlanExists = $this->db->query("SELECT q.id,q.location_id,q.plan_production_type,q.production_status,q.total_plan_production,q.fromdate,q.totime FROM(SELECT id,location_id,mould_id,plan_date,plan_production_type,production_status,total_plan_production,CONCAT(start_date,' ',start_time) AS fromdate,CONCAT(end_date,' ',end_time) AS totime FROM tbl_production_planning) AS q WHERE q.location_id = ".$lrow->location_id." AND q.production_status = 1 AND ('".$plant_start."' BETWEEN q.fromdate AND q.totime OR '".$plant_end."' BETWEEN q.fromdate AND q.totime) ORDER BY q.id DESC");
                        if($checkPlanExists->num_rows() > 0){
                            $res = $checkPlanExists->row();
                            $this->SitefunctionIot->updateData("tbl_production_planning","id",$res->id,array("production_status"=>0));
                        }
                        $dataArray['location_id'] = $lrow->location_id;
                        $this->Sitefunction->insertData("tbl_production_planning",$dataArray);
                    }
                    $this->session->set_flashdata('success', 'Inserted succesfully.');
                }
            }
        }else{
            $this->session->set_flashdata('error', 'please complete all fields.');
        }
        redirect($url,'refresh');
    }
    /*end*/
    public function quantityBasePlan($line_id){ 
        $this->UrlAccessModel->canDigitalTwinMatrixPage(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed
        
        $plan_id = $this->input->get('plan_id');
        if(!empty($plan_id) && $plan_id > 0){
            $this->data['edit_data'] = $this->Sitefunction->getIdWiseData("tbl_production_planning","id",$plan_id);
        }
        $this->data['line_id'] = $line_id;
        $this->data['total_npa'] = $this->SitefunctionIot->getShiftNPA($this->company_id);
    //    $this->data['mould_list'] = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","line_id",$line_id);
        $this->data['mould_list'] = $this->SitefunctionIot->get_model_list($line_id);

        // $this->data['plan_list'] = $this->SitefunctionIot->get_data_by_id("tbl_production_planning","line_id",$line_id,"*",array("plan_production_type"=>"quantity","deleted_at"=>"0000-00-00 00:00:00"));

        $this->data['plan_list'] = $this->ThingsConnectModel->line_wise_plan($line_id);

        $this->data['production_type'] = $this->SitefunctionIot->get_data_by_id("companies","company_id",$this->company_id,"production_planning_type",array(),"","","","row");
        $this->data['line_data'] = $this->SitefunctionIot->get_data_by_id("lines","line_id",$line_id,"*",array(),"","","","row");

        $this->data['active_twin'] = 'line';
        $this->data['active_plan'] = 'plan_quantity';

        $this->load->view("settings/digital_twin/matrix/line_plan_quantity_base_add",$this->data);
    }
    // line wise shift base plan add 
    public function shiftBasePlan($line_id){
        $plan_id = $this->input->get('plan_id');
        if(!empty($plan_id) && $plan_id > 0){
            $this->data['edit_data'] = $this->Sitefunction->getIdWiseData("tbl_production_planning","id",$plan_id);
        }
        $this->data['line_id'] = $line_id;
        $this->data['total_npa'] = $this->SitefunctionIot->getShiftNPA($this->company_id);

        // $this->data['mould_list'] = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","line_id",$line_id);
        $this->data['mould_list'] = $this->SitefunctionIot->get_model_list($line_id);

        $this->data['plan_list'] = $this->ThingsConnectModel->line_wise_plan($line_id,"shift");
       
        $this->data['production_type'] = $this->SitefunctionIot->get_data_by_id("companies","company_id",$this->company_id,"production_planning_type",array(),"","","","row");

        $this->data['shift_list'] = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"));

        $this->data['line_data'] = $this->SitefunctionIot->get_data_by_id("lines","line_id",$line_id,"*",array(),"","","","row");

        $this->data['active_twin'] = 'line';
        $this->data['active_plan'] = 'plan_shift';

        $this->load->view("settings/digital_twin/matrix/line_plan_shift_base_add",$this->data);
    }
    /**/
    public function lineshiftTimeValidate(){
        $start_time = $this->input->get('start_time');
        $start_date = $this->input->get('start_date');
        $plantdate = $this->input->get('plantdate');
        $end_time = $this->input->get('end_time');
        $end_date = $this->input->get('end_date');
        $line_id = $this->input->get('line_id');
        $shift_id = $this->input->get('shift_id');
        $plant_date = $this->input->get('plantdate');
        $plant_date = !empty($plant_date) ? date('Y-m-d',strtotime($plant_date)) : date('Y-m-d');

        $start_date = !empty($start_date) ? date('Y-m-d',strtotime($start_date)) : date('Y-m-d');
        $end_date = !empty($end_date) ? date('Y-m-d',strtotime($end_date)) : date('Y-m-d');
        $startdatetime = strtotime($start_date.' '.$start_time);
        $enddatetime = strtotime($end_date.' '.$end_time);
        if($shift_id){
            $shift = $this->Sitefunction->getIdWiseData("tbl_shift","shift_id",$shift_id);
            $shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
            $shiftEnd = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"desc");

            $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
            $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? round($total_hours->total_hours) : 0;

            $startTime = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';
            $startEndTime = !empty($shiftStart->end_time) ? $shiftStart->end_time : '00:00:00';

            $shift_starttime = $plant_date.' '.$startTime;
            $shift_end_datetime = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($shift_starttime)));
            if(!empty($shiftEnd) && $shiftEnd->shift_id == $shift_id){
                $SHIFT_END = strtotime($shift_end_datetime);
            }else{
                if(strtotime($shift->end_time) < strtotime($startTime)){
                    $SHIFT_END = strtotime($shift_end_datetime);
                }else{
                    $SHIFT_END = strtotime($plant_date.' '.$shift->end_time);
                }
            }
            if(strtotime($shift->start_time) < strtotime($startTime)){
                $get_startdate = date('Y-m-d',strtotime($shift_end_datetime));
            }else{
                $get_startdate = date('Y-m-d',strtotime($plant_date));
            }
            $shift_start_date_new =  $get_startdate.' '.$shift->start_time;
            $shift_end_date_new =  date('Y-m-d',$SHIFT_END).' '.$shift->end_time;
            if($startdatetime >= strtotime($shift_start_date_new) && $startdatetime < strtotime($shift_end_date_new)){
            }else{
                echo json_encode("Invalid date time selected Please select date time according to shift time.");
                exit();
            }
            if(strtotime($shift_start_date_new) <= $enddatetime && $enddatetime > strtotime($shift_end_date_new)){
                echo json_encode("Invalid date time selected Please select date time according to shift time.ENDTIME");
                exit();
            }
        }
        $checkdate = $this->db->query("SELECT *,CONCAT(start_date,' ',start_time) AS fromdate,CONCAT(end_date,' ',end_time) AS todate FROM tbl_production_planning WHERE line_id = ".$line_id." AND production_status = 1 AND ('".date('Y-m-d H:i:s',$startdatetime)."' BETWEEN CONCAT(start_date,' ',start_time) AND CONCAT(end_date,' ',end_time) OR '".date('Y-m-d H:i:s',$enddatetime)."' BETWEEN CONCAT(start_date,' ',start_time) AND CONCAT(end_date,' ',end_time))");
        if($checkdate->num_rows() > 0){
            echo json_encode("Planning for This Time already Exists, Overlapping of time is Not Possible.");
            exit();
        }
        if($startdatetime > $enddatetime){
            echo json_encode("Start time can not be greater than the end time!");
            exit();
        }
        if($startdatetime < strtotime(CURRENT_DATETIME)){
            echo json_encode("Start time can not be less than the Current time!");
            exit();
        }
        echo json_encode('false');
    }
    public function check_time_line_wise(){
        $start_time = $this->input->get('start_time');
        $start_date = $this->input->get('start_date');
        $line_id = $this->input->get('line_id');
        $model_id = $this->input->get('model_id');
        $planProductionVal = $this->input->get('planProductionVal');
        $response_array = array(); $production_weight = 0;$production_energy = 0;

        $start_date = !empty($start_date) ? date('Y-m-d',strtotime($start_date)) : date('Y-m-d');
        $startdatetime = strtotime($start_date.' '.$start_time);
        $checkdate = $this->db->query("SELECT *,CONCAT(start_date,' ',start_time) AS fromdate,CONCAT(end_date,' ',end_time) AS todate FROM tbl_production_planning WHERE FIND_IN_SET(".$line_id.",line_id) AND production_status = 1 AND plan_production_type = 'quantity' AND '".date('Y-m-d H:i:s',$startdatetime)."' BETWEEN CONCAT(start_date,' ',start_time) AND CONCAT(end_date,' ',end_time)");
        // echo $this->db->last_query();
        if($checkdate->num_rows() > 0){
            $response_array['status'] = 'error';
            $response_array['error_message'] = 'Planning for This Time already Exists, Overlapping of time is Not Possible.';
            echo json_encode($response_array);
            exit();
        }
        if($startdatetime < strtotime(CURRENT_DATETIME)){
            $response_array['status'] = 'error';
            $response_array['error_message'] = 'Start time can not be less than the Current time!';
            echo json_encode($response_array);
            exit();
        }
        if(!empty($model_id) && !empty($planProductionVal)){
            $moulddata = $this->Sitefunction->getIdWiseData("tbl_mould_planning","mould_id",$model_id);
            $cavity_weight = $moulddata->cavity_weight ?? 0;
            $energy_multipler = $moulddata->energy_multipler ?? 0;
           
            if($cavity_weight > 0){
                $production_weight = round($planProductionVal * $cavity_weight,3);
            }
            if($energy_multipler > 0){
                $production_energy = round($planProductionVal * $energy_multipler,3);
            }
            $response_array['production_weight'] = $production_weight;
            $response_array['production_energy'] = $production_energy;
        }else{
            $response_array['production_weight'] = $production_weight;
            $response_array['production_energy'] = $production_energy;
        }
        $response_array['status'] = 'success';
        echo json_encode($response_array);
        exit();
    }
    public function mouldStore(){
        $this->UrlAccessModel->canDigitalTwinMatrixPage(); //@mitesh@27112024#brokenaccesscontrol

        $location_id = $this->input->post("location_id");
        $mould_name = $this->input->post("mould_name");
        $no_of_cavities = $this->input->post("no_of_cavities");
        $active_cavities = $this->input->post("active_cavities");
        $ideal_cycle_time = $this->input->post("ideal_cycle_time");
        $ict_frequency = $this->input->post("ict_frequency");
        $cavity_weight = $this->input->post("cavity_weight");
        $energy_multipler = $this->input->post("energy_multipler");
        $sap_code = $this->input->post("sap_code");
        $id = $this->input->post('id');
        $url = $_SERVER['HTTP_REFERER'];
        if(!empty($location_id) && !empty($mould_name[0])){
            foreach ($mould_name as $key => $name) {
                if(empty($location_id) || !$name){
                    $error = "Resources and module names are required!";
                    continue;
                }

                // $array_arg_check = array("table"=>"tbl_mould_planning","fieldname"=>"mould_name","id"=>$name,"fieldname2"=>"resource_ids","id2"=>$location_id,"fieldnotequal"=>"mould_id","fieldnotid"=>$model_id_new);
                // $already = $this->SitefunctionIot->checkAlreadyExitsName($array_arg_check);    
                $cond = array("id"=>$id[$key],"name"=>$name,"resource_id"=>$location_id);   
                $already = $this->SitefunctionIot->checkModel($cond);
                if($already){
                    $this->session->set_flashdata('error', 'Model Name already exits.');
                    redirect($url);
                    continue;
                    die();
                }

                // $model_id_new = 0;
                $model_id_new = !empty($id[$key]) ? $id[$key] : 0;
                // if(!empty($id[$key]) && $id[$key] > 0){
                //     $cond = array("id"=>$id[$key],"name"=>$name,"resource_id"=>$location_id);
                    $checkModelExists = $this->SitefunctionIot->checkModel($cond);
                //     if(!empty($checkModelExists)){
                //         $this->session->set_flashdata('error', 'Model '.$name.' already exists!');
                //         continue;
                //     }
                //     $model_id_new = !empty($id[$key]) ? $id[$key] : 0;
                // }else{
                //     $model_data = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_name",$name,"*",array("company_id"=>$this->company_id,"deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
                //     $old_machine_ids = array();
                //     $model_id = 0;
                //     if(!empty($model_data)){
                //         $old_machine_ids = !empty($model_data->resource_ids) ? explode(",",$model_data->resource_ids) : array();
                //         $model_id_new = !empty($id[$key]) && $id[$key] == $model_data->mould_id ? $id[$key] : $model_data->mould_id;
                //     }
                //     $new_array_ids =  array_unique(array_merge($resources_arr , $old_machine_ids));
                //     $resource_res = array_filter($new_array_ids, array($this,'isNumeric'));
                //     $resource_ids = !empty($resource_res) ? implode(",", $resource_res) : "";
                // }

                $ideal_cycle_time_tot = !empty($ideal_cycle_time[$key]) ? $ideal_cycle_time[$key] : 0;
                $ict_frequency = $ideal_cycle_time_tot > 0 ? round($ideal_cycle_time_tot / 60000 ,2) : 1;

                $dataArray = array(
                    "company_id"=>$this->company_id,
                    "resource_ids" => $location_id,
                    "mould_name" => $name,
                    "sap_code" => $sap_code[$key] ?? '',
                    "no_of_cavities" => !empty($no_of_cavities[$key]) ? $no_of_cavities[$key] : 0,
                    "active_cavities" => !empty($active_cavities[$key]) ? $active_cavities[$key] : 0,
                    "cavity_weight" => !empty($cavity_weight[$key]) ? round($cavity_weight[$key],2) : 0,
                    "energy_multipler" => !empty($energy_multipler[$key]) ? $energy_multipler[$key] : 0,
                    "ideal_cycle_time" => !empty($ideal_cycle_time[$key]) ? $ideal_cycle_time[$key] : 0,
                    // "ict_frequency" => !empty($ict_frequency[$key]) ? $ict_frequency[$key] : 0,
                    "ict_frequency" => ($ict_frequency > 1 ? $ict_frequency : 1),
                    "updated_at" => CURRENT_DATETIME,
                );
                // echo "<pre>";print_r($dataArray);exit();
                if(isset($_FILES['model_image']) && $_FILES['model_image']['name'][$key]){
                    //vipin@19062023
                    $valid_img = $this->Sitefunction->uploadFileExtensionValidity($_FILES['model_image']['name'][$key],'image');
                    if($valid_img){               
                        $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."model_image/";
                        $tmp = $_FILES['model_image']['tmp_name'][$key];
                        $file = $_FILES['model_image']['name'][$key];
                        $ext = explode(".",$file);
                        $curr_time = strtotime(CURRENT_DATETIME);
                        $imagename = $curr_time.rand(10,50).".".$ext[1];
                        $movefilename = $upload_path.$imagename;
                        $array_cmd = array("pathInfo"=>$upload_path);
                        $this->Sitefunction->createDirectoryMultiple($array_cmd);
                        if(move_uploaded_file($tmp, $movefilename))
                        {
                            $dataArray['model_image'] = $imagename;
                        }
                    }

                    // echo "<pre>";print_r($_FILES['model_image']);exit();
                    
                    // $dataArray['model_image'] = $this->ImageUpload->file_upload($upload_path,'model_image');
                }
                if(!empty($model_id_new) && $model_id_new > 0){
                    $this->Sitefunction->updateData("tbl_mould_planning","mould_id",$model_id_new,$dataArray);
                    $this->session->set_flashdata('success', 'Updated succesfully.');                    
                }else{
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $inserted_id = $this->Sitefunction->insertData("tbl_mould_planning",$dataArray);
                    $qrcode_image = $this->generateModelQRCode($inserted_id, $dataArray);
                    $update_qr = array("model_qrcode"=>$qrcode_image);
                    $this->Sitefunction->updateData("tbl_mould_planning","mould_id",$inserted_id,$update_qr);

                    //@maulik@12092024#ModelCreation- Button BOT on model creation
                    $this->load->model("v3/BotModel");
                    $btnlocationID = 14;
                    $findBot = $this->Sitefunction->fetchData("modules_url",["company_id"=>$this->company_id,"button_url_type"=>'3',"is_button_location"=>$btnlocationID])[0] ?? false;
                    if($findBot):
                        $argb = array("param_id"=>$inserted_id,"audit_date"=>CURRENT_DATETIME,"id"=>$findBot->modules_url_id);
                        $this->BotModel->dynamicButtonBotApi($argb);
                    endif;
                    //End

                    $this->session->set_flashdata('success', 'Inserted succesfully.');
                }
            }
        }else{
            $this->session->set_flashdata('error', 'please complete all fields.');
        }
        // $url = site_url('admin/mould/add/').$location_id;
        // redirect($url,'refresh');
        redirect($_SERVER['HTTP_REFERER'],"refresh");
    }
    /*@Nilesh @17/01/2024 Qr Code generate for model*/
    function generateModelQRCode($model_id, $data_array)
    {
        /* QR Code*/
        $imagedir = QR_CODE_PATH."models/";
        if (!file_exists($imagedir)) {
            mkdir($imagedir, 0777, true);
        }
        $image_name = "model_qr_".$model_id .".png";
        $codeContents = "";
        $codeContents .= "model_id:";
        $codeContents .= $model_id;
        $codeContents .= "\n";
        $codeContents .= "model_name:";
        $codeContents .= $data_array['mould_name'];
        $codeContents .= "\n";
        $codeContents .= "sap_code:";
        $codeContents .= $data_array['sap_code'];
        $codeContents .= "\n";
        $data['codeContents'] = $codeContents;
        $data['image_name'] = $image_name;
        $data['imagedir'] = $imagedir;
        $image_name = $this->Sitefunction->generateQRcode($data);
        
        return $image_name;
        /* End*/
    }
    public function deletemould($id){
        $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol
        if(!empty($id) && $id > 0){
            // @Nilesh@14082024##- check model plan active or not 
            $checkPlanCurrent = $this->SitefunctionIot->checkModelPlanExits($id);
            if(empty($checkPlanCurrent) || $checkPlanCurrent == ""){
                $deleted_at = array("deleted_at"=>CURRENT_DATETIME);
                $this->Sitefunction->updateData("tbl_mould_planning","mould_id",$id,$deleted_at);
                //@Nilesh@05112026 Settings > Master only. Digital Twin model delete uses this same method and is not logged.
                $masterReferer = $_SERVER['HTTP_REFERER'] ?? '';
                if (strpos($masterReferer, 'admin/model/add') !== false) {
                    #ActivityLog-start @Nilesh@05112026 Settings > Master model delete
                    $logData = [
                        "action" => "delete",
                        "table_name" => "tbl_mould_planning",
                        "table_id" => $id,
                        "log_type" => 'model_planning_delete',
                        "additional_data" => "Settings > Master - Model Planning delete, mould_id = " . $id,
                        "existing_entry" => null
                    ];
                    $this->ActivityLogModel->log_activity($logData);
                    #ActivityLog-end
                }
                $this->session->set_flashdata('success', 'Deleted succesfully.');
                // $this->Sitefunction->deleteData("tbl_mould_planning","mould_id",$id);
            }else{
                $this->session->set_flashdata('error', 'Model plans exist!');
            }
        }
        redirect($_SERVER['HTTP_REFERER'],'refresh');
    }
    public function addProduction($location_id){
        $plan_id = $this->input->get('plan_id');
        if(!empty($plan_id) && $plan_id > 0){
            $this->data['edit_data'] = $this->Sitefunction->getIdWiseData("tbl_production_planning","id",$plan_id);
        }
        $this->data['total_npa'] = $this->SitefunctionIot->getShiftNPA($this->company_id);
        $this->data['location_id'] = $location_id;
        $this->data['mould_list'] = $this->SitefunctionIot->get_resource_wise_model($location_id,1);
        // $this->data['plan_list'] = $this->SitefunctionIot->get_data_by_id("tbl_production_planning","location_id",$location_id,"*",array("plan_production_type"=>"time","deleted_at"=>"0000-00-00 00:00:00"));
        $this->data['plan_list'] = $this->ThingsConnectModel->get_location_planning($location_id,'time');
        $this->data['locations'] = $this->Sitefunction->getIdWiseData("locations","location_id",$location_id);
        $this->data['production_type'] = $this->SitefunctionIot->get_data_by_id("companies","company_id",$this->company_id,"production_planning_type",array(),"","","","row");
        $this->data['active_twin'] = 'machine';
        $this->data['active_machine'] = 'time';
        $this->load->view("settings/digital_twin/matrix/add_production",$this->data);
    }
    public function addShiftBaseProduction($location_id){
        $plan_id = $this->input->get('plan_id');
        if(!empty($plan_id) && $plan_id > 0){
            $this->data['edit_data'] = $this->Sitefunction->getIdWiseData("tbl_production_planning","id",$plan_id);
        }
        $this->data['total_npa'] = $this->SitefunctionIot->getShiftNPA($this->company_id);
        $this->data['location_id'] = $location_id;
        // $this->data['mould_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_mould_planning","company_id",$this->company_id);
        $this->data['mould_list'] = $this->SitefunctionIot->get_resource_wise_model($location_id,1);
        // 25/04/2023 get Mapped Model list 
        // $this->data['mould_list'] = $this->SitefunctionIot->get_model_mapped_list($location_id);
        // $this->data['plan_list'] = $this->SitefunctionIot->get_data_by_id("tbl_production_planning","location_id",$location_id,"*",array("plan_production_type"=>"shift","deleted_at"=>"0000-00-00 00:00:00"),'id','DESC');
        $this->data['plan_list'] = $this->ThingsConnectModel->get_location_planning($location_id,'shift');
        // echo $this->db->last_query();
        // echo '<pre>';print_r($this->data['plan_list']);exit();

        $this->data['locations'] = $this->Sitefunction->getIdWiseData("locations","location_id",$location_id);
        $this->data['production_type'] = $this->SitefunctionIot->get_data_by_id("companies","company_id",$this->company_id,"production_planning_type",array(),"","","","row");
        $this->data['shift_list'] = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"));
        // echo "<pre>";print_r($this->data['shift_list']);exit();
        $this->data['active_twin'] = 'machine';
        $this->data['active_machine'] = 'shift';
        $this->load->view("settings/digital_twin/matrix/add_production_shift_wise",$this->data);
    }
    public function planProductionStore(){
        $this->UrlAccessModel->canDigitalTwinMatrixPage(); //@mitesh@27112024#brokenaccesscontrol

        $url = $_SERVER['HTTP_REFERER'];
        $location_id = $this->input->post("location_id");
        $mould_id = $this->input->post("mould_id");
        $total_plan_production = $this->input->post("total_plan_production");
        $start_time = $this->input->post("start_time");
        $start_date = $this->input->post("start_date");
        // $start_date = strtotime(str_replace('/', '-', $start_date))
        $end_time = $this->input->post("end_time");
        $end_date = $this->input->post("end_date");
        $plandate = $this->input->post("plandate");
        $plan_production_type = $this->input->post("plan_production_type");
        $shift_id = $this->input->post("shift_id");
        $total_npa = $this->input->post("total_npa");
        $active_multipler = $this->input->post("active_multipler");

        //add confidence in qty based production planning #vipin@22082023
        $confidence = '0';//$this->input->post("confidence");
        $id = $this->input->post('id');
        // echo "<pre>";print_r($this->input->post());exit();
        if(!empty($location_id) && !empty($mould_id[0])){
            foreach ($mould_id as $key => $mouldId) {

                $prodType = !empty($plan_production_type) ? $plan_production_type : 'time';

                if($prodType != '' && $prodType == 'quantity'){
                    $startDate = !empty($start_date[$key]) ? date('Y-m-d',strtotime(str_replace('/', '-', $start_date[$key]))) : '';
                    $endDate = !empty($end_date[$key]) ? date('Y-m-d',strtotime(str_replace('/', '-', $end_date[$key]))) : '';
                }else{
                    $startDate = !empty($start_date[$key]) ? date('Y-m-d',strtotime($start_date[$key])) : '
                    ';
                    $endDate = !empty($end_date[$key]) ? date('Y-m-d',strtotime($end_date[$key])) : '';
                }
                // @Nilesh@26032024-wrong end date inserted error
                if(strtotime($startDate) > strtotime($endDate)){
                    continue;
                }
                // end;

                // @Nilesh@28102024 validate start date and end date 
                $startdatetime = strtotime($startDate.' '.$start_time[$key]);
                $enddatetime = strtotime($endDate.' '.$end_time[$key]);

                $checkdate = $this->db->query("SELECT *,CONCAT(start_date,' ',start_time) AS fromdate,CONCAT(end_date,' ',end_time) AS todate FROM tbl_production_planning WHERE location_id = ".$location_id." AND production_status = 1 AND plan_production_type = '".$prodType."' AND ('".date('Y-m-d H:i:s',$startdatetime)."' BETWEEN CONCAT(start_date,' ',start_time) AND CONCAT(end_date,' ',end_time) OR '".date('Y-m-d H:i:s',$enddatetime)."' BETWEEN CONCAT(start_date,' ',start_time) AND CONCAT(end_date,' ',end_time))");
                if($checkdate->num_rows() > 0){
                    $response_array['status'] = 'error';
                    $response_array['error_message'] = 'Planning for This Time already Exists, Overlapping of time is Not Possible.';
                    $this->session->set_flashdata('error', 'Planning for This Time already Exists, Overlapping of time is Not Possible.');
                    continue;
                }
                if($startdatetime < strtotime(CURRENT_DATETIME)){
                    $this->session->set_flashdata('error', 'Start time can not be less than the Current time!');
                    continue;
                }

                $model_name = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$mouldId,"mould_name",array(),"","","","row")->mould_name ?? "";

                $dataArray = array(
                    "location_id" => $location_id,
                    "mould_id" => $mouldId,
                    "model_name" => $model_name,
                    "shift_id" => !empty($shift_id[$key]) ? $shift_id[$key] : 0,
                    "confidence" => !empty($confidence[$key]) ? $confidence[$key] : 0,
                    "plan_date" => !empty($plandate[$key]) ? date('Y-m-d',strtotime($plandate[$key])) : date('Y-m-d',strtotime(str_replace('/', '-', $start_date[$key]))),
                    "total_plan_production" => !empty($total_plan_production[$key]) ? $total_plan_production[$key] : 0,
                    "start_time" => !empty($start_time[$key]) ? date('H:i:s',strtotime($start_time[$key])) : '00:00:00',
                    "start_date" => $startDate,
                    "end_time" => !empty($end_time[$key]) ? date('H:i:s',strtotime($end_time[$key])) : '00:00:00',
                    "end_date" => $endDate,
                    "plan_production_type" => $prodType,
                    "updated_at" => CURRENT_DATETIME,
                );

                if(isset($active_multipler[$key]) && $active_multipler[$key] > 0){
                    $dataArray["active_multipler"] = $active_multipler[$key];
                    $insert_array = array("active_cavities" => $active_multipler[$key]);
                    $this->Sitefunction->updateData("tbl_mould_planning","mould_id",$mouldId,$insert_array);
                    // $this->sitefunctionIot->updateData("tbl_mould_planning","mould_id",$mouldId,$insert_array);
                }
                if(!empty($prodType) && ($prodType == 'quantity' || $prodType == 'shift')){
                    $dataArray['plan_npa'] = $this->getPlanNpaValue($total_npa, $key);
                }else{
                    $plan_npa = $this->DigitalTwinModel->get_npa_diff($mouldId,$start_time[$key],$start_date[$key],$end_time[$key],$end_date[$key],$this->company_id);
                    $dataArray['plan_npa'] = !empty($plan_npa) ? $plan_npa : 0;
                }
                // echo "<pre>";print_r($dataArray);exit();
                if(!empty($id[$key]) && $id[$key] > 0){
                    $this->Sitefunction->updateData("tbl_production_planning","id",$id[$key],$dataArray);
                    $this->session->set_flashdata('success', 'Updated succesfully.'); 
                    if(!empty($prodType) && $prodType == 'time'){
                        $url = site_url('admin/production/add/').$location_id;                 
                    }else if(!empty($prodType) && $prodType == 'shift'){
                        $url = site_url('admin/production/shift/wise/add/').$location_id;
                    }else{
                        $url = site_url('admin/production/quantity/add/').$location_id;                 
                    }  
                }else{
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $insertedID = $this->Sitefunction->insertData("tbl_production_planning",$dataArray);
                    $this->session->set_flashdata('success', 'Inserted succesfully.');

                    //@maulik@12092024#botforbuttonNew ##botapinewmenu - Button BOT on model planning
                    $this->load->model("v3/BotModel");
                    $btnlocationID = 12;
                    $findBot = $this->Sitefunction->fetchData("modules_url",["company_id"=>$this->company_id,"button_url_type"=>'3',"is_button_location"=>$btnlocationID])[0] ?? false;
                    if($findBot):
                        $argb = array("param_id"=>$insertedID,"audit_date"=>CURRENT_DATETIME,"id"=>$findBot->modules_url_id);
                        $this->BotModel->dynamicButtonBotApi($argb);
                    endif;
                    //End
                }
            }
        }else{
            $this->session->set_flashdata('error', 'please complete all fields.');
        }
        redirect($url,'refresh');
    }
    public function addProductionQuantityBase($location_id){
        $this->UrlAccessModel->canDigitalTwinMatrixPage(); //@mitesh@27112024#brokenaccesscontrol

        $plan_id = $this->input->get('plan_id');
        $type = $this->input->get("type");
        if(!empty($plan_id) && $plan_id > 0){
            $this->data['edit_data'] = $this->Sitefunction->getIdWiseData("tbl_production_planning","id",$plan_id);
        }
        $this->data['total_npa'] = $this->SitefunctionIot->getShiftNPA($this->company_id);
        $this->data['location_id'] = $location_id;

        $this->data['mould_list'] = $this->SitefunctionIot->get_resource_wise_model($location_id,1);
        $this->data['plan_list'] = $this->ThingsConnectModel->get_location_planning($location_id);

        $this->data['production_type'] = $this->SitefunctionIot->get_data_by_id("companies","company_id",$this->company_id,"production_planning_type",array(),"","","","row");
        $this->data['locations'] = $this->Sitefunction->getIdWiseData("locations","location_id",$location_id);

        if(!empty($type) && $type == "planning-machines"){
            $this->data['back_url'] = site_url('admin/digital-twin-new/planning-machines');
        }else if(!empty($type) && $type == "p-role"){
            $this->data['back_url'] = site_url('admin/things/connect/production-planning');
        }else{
            $this->data['back_url'] = site_url('admin/digital-twin-new/machines');
        }
        $this->data['type'] = $type;
        $this->data['active_twin'] = 'machine';
        $this->data['active_machine'] = 'quantity';
        $this->load->view("settings/digital_twin/matrix/add_production_quantity_base",$this->data);
    }
    public function extend_plan(){
        $planning_id = trim($this->input->post("planning_id"));
        $plan_end_date = trim($this->input->post("plan_end_date"));
        $plan_end_time = trim($this->input->post("plan_end_time"));
        $old_planned_data = $this->SitefunctionIot->get_data_by_id("tbl_production_planning","id",$planning_id,"",array(),"","","","row");
        if(!empty($old_planned_data)){
            // echo "<pre>";print_r($old_planned_data);
            $new_end_date = date('Y-m-d H:i:s',strtotime($plan_end_date.' '.$plan_end_time));
            $last_end_date = date('Y-m-d H:i:s',strtotime($old_planned_data->end_date.' '.$old_planned_data->end_time));

            if(strtotime($new_end_date) > strtotime($last_end_date)){
                $pending_plans = $this->ThingsConnectModel->get_extend_action_plan_list($old_planned_data->location_id,$old_planned_data->mould_id,$last_end_date,$new_end_date);
                if(!empty($pending_plans)){
                    $to_time = strtotime($new_end_date);
                    $from_time = strtotime($last_end_date);
                    $minutesDiff = round(abs($to_time - $from_time) / 60) + 1;
                    foreach ($pending_plans as $key => $prow) {
                        $plan_start_time = $prow->start_time;
                        $plan_end_timer = $prow->end_time;

                        $new_start_date = strtotime('+'.$minutesDiff.' minutes', strtotime($plan_start_time));
                        $new_end_date = strtotime('+'.$minutesDiff.' minutes', strtotime($plan_end_timer));

                        $data_update = array(
                            "start_time" => date('H:i:s',$new_start_date),
                            "start_date" => date('Y-m-d',$new_start_date),
                            "end_time" => date('H:i:s',$new_end_date),
                            "end_date" => date('Y-m-d',$new_end_date),
                            "updated_at" => CURRENT_DATETIME
                        );
                        $this->SitefunctionIot->updateData("tbl_production_planning","id",$prow->id,$data_update);
                        
                    }
                }
                // echo $this->db->last_query();
                // print_r($pending_plans);exit();
                $log_data = array(
                    "planning_id" => $planning_id,
                    "old_end_date" => $old_planned_data->end_date,
                    "old_end_time" => $old_planned_data->end_time,
                    "new_end_date" => date("Y-m-d",strtotime($plan_end_date)),
                    "new_end_time" => date("H:i:s",strtotime($plan_end_time)),
                    "created_at" => CURRENT_DATETIME
                );
                $this->SitefunctionIot->insertData("tbl_production_planning_log",$log_data);
                $update_array = array(
                    "end_date" => date("Y-m-d",strtotime($plan_end_date)),
                    "end_time" => date("H:i:s",strtotime($plan_end_time)),
                    "extend_status" => 1,
                    "updated_at"=>CURRENT_DATETIME
                );
                $result = $this->SitefunctionIot->updateData("tbl_production_planning","id",$planning_id,$update_array);

                $this->session->set_flashdata("success","Planned Extended Successfully.");
            }else{
                $this->session->set_flashdata("error","Extended Date cannot be less than the expiry date of the plan!");
            }
        }else{
            $this->session->set_flashdata("error","Planned data Not found!");
        }
        redirect($_SERVER['HTTP_REFERER'],'refresh');
    }

    // @nilesh@19092024 planstatusupdate
    public function updatePlanStatus(){

        // echo "<pre>";print_r($this->input->get());exit;
        $remark = $this->input->get("remark");
        $planned_id = $this->input->get("planned_id");
        $status = $this->input->get("status");
        if($planned_id){
            if($status == "InActive"){
                $todate = CURRENT_DATETIME;
                $last_plan = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","planned_id",$planned_id,"",array("starttime_working <= "=>$todate,"endtime_working >= "=>$todate))[0] ?? "";
                if(!empty($last_plan)){
                    $start_time = $last_plan->starttime_working;
                    $plan_production_minutes = $last_plan->plan_production_minutes ?? 0;
                    $available_minutes = $last_plan->available_minutes ?? 0;
                    $current_time = CURRENT_DATETIME;

                    $to_time = strtotime($current_time);
                    $from_time = strtotime($start_time);
                    $working_time = round(abs($to_time - $from_time) / 60);
                    $newProduction = round($working_time * $plan_production_minutes,2);
                    $update_data = array(
                        "endtime_working" => $current_time,
                        "total_plan_production" => $newProduction,
                        "available_minutes" => $working_time,
                        "updated_at" => CURRENT_DATETIME
                    );
                    $this->SitefunctionIot->updateData("tbl_production_planning_data","id",$last_plan->id,$update_data);
                }
            }

            // $this->db->trans_start(); #StartTransaction

            #ActivityLog-start
            $logData = [
                "action"=>"update",
                "table_name"=>"tbl_production_planning",
                "table_id"=>$planned_id,
                "log_type"=>'machine_planning_stop',
                "existing_entry"=>null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end

            $array['production_status'] = $status == "InActive" ? 0 : 1;
            $array['updated_at'] = CURRENT_DATETIME;
            $array['stopped_datetime'] = CURRENT_DATETIME;
            $array['remark'] = $remark ?? "";
            $this->Sitefunction->updateData("tbl_production_planning","id",$planned_id,$array);
            $this->session->set_flashdata("success","Plan Stopped Successfully.");
        }else{
            $this->session->set_flashdata("error","Planned Id Not found!");
        }
        redirect($_SERVER['HTTP_REFERER'],'refresh');
    }
    // end

    public function changePlanStatus(){
        $planned_id = $this->input->get("planned_id");
        $status = $this->input->get("status");
        if($planned_id){
            if($status == "InActive"){
                $todate = CURRENT_DATETIME;
                $last_plan = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","planned_id",$planned_id,"",array("starttime_working <= "=>$todate,"endtime_working >= "=>$todate))[0] ?? "";
                if(!empty($last_plan)){
                    $start_time = $last_plan->starttime_working;
                    $plan_production_minutes = $last_plan->plan_production_minutes ?? 0;
                    $available_minutes = $last_plan->available_minutes ?? 0;
                    $current_time = CURRENT_DATETIME;

                    $to_time = strtotime($current_time);
                    $from_time = strtotime($start_time);
                    $working_time = round(abs($to_time - $from_time) / 60);
                    $newProduction = round($working_time * $plan_production_minutes,2);
                    $update_data = array(
                        "endtime_working" => $current_time,
                        "total_plan_production" => $newProduction,
                        "available_minutes" => $working_time,
                        "updated_at" => CURRENT_DATETIME
                    );
                    $this->SitefunctionIot->updateData("tbl_production_planning_data","id",$last_plan->id,$update_data);
                }
            }

            // $this->db->trans_start(); #StartTransaction

            #ActivityLog-start
            $logData = [
                "action"=>"update",
                "table_name"=>"tbl_production_planning",
                "table_id"=>$planned_id,
                "log_type"=>'machine_planning_stop',
                "existing_entry"=>null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end

            $array['production_status'] = $status == "InActive" ? 0 : 1;
            $array['updated_at'] = CURRENT_DATETIME;
            $array['stopped_datetime'] = CURRENT_DATETIME;
            $this->Sitefunction->updateData("tbl_production_planning","id",$planned_id,$array);
            echo json_encode("success");
        }else{
            echo json_encode("error");
        }
    }
    public function deleteplanProduction($id){
        if(!empty($id) && $id > 0){
            $this->Sitefunction->deleteData("tbl_production_planning","id",$id);
            $this->Sitefunction->deleteData("tbl_production_planning_data","planned_id",$id);
            #ActivityLog-start @Nilesh@05112026 Digital Twin production plan delete
            $logData = [
                "action" => "delete",
                "table_name" => "tbl_production_planning",
                "table_id" => $id,
                "log_type" => 'production_plan_delete',
                "additional_data" => "Digital Twin production plan delete, id = " . $id . ", also deleted tbl_production_planning_data where planned_id = " . $id,
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
            $this->session->set_flashdata('success', 'Deleted succesfully.');
        }
        redirect($_SERVER['HTTP_REFERER'],'refresh');
    }
    public function getPlanProduction()
    {
        $model_id = $this->input->get('model_id');
        $start_time = $this->input->get('start_time');
        $start_date = $this->input->get('start_date');
        $end_time = $this->input->get('end_time');
        $end_date = $this->input->get('end_date');
        $plan_production = 0;
        $total_minutes_diff = 0;
        if(!empty($model_id) && $model_id > 0){
            $moulddata = $this->Sitefunction->getIdWiseData("tbl_mould_planning","mould_id",$model_id);
            // echo "<pre>";print_r($moulddata);exit();
            $ideal_cycle_time = !empty($moulddata->ideal_cycle_time) ? $moulddata->ideal_cycle_time / 60000 : 1; 
            $active_cavities = !empty($moulddata->active_cavities) ? $moulddata->active_cavities : 1; 

            $startdate = !empty($start_date) ? date('Y-m-d',strtotime($start_date)) : date('Y-m-d');
            $stime = !empty($start_time) ? $start_time : '00:00:00';

            // $enddate = !empty($end_date) ? date('Y-m-d',strtotime($end_date)) : date('Y-m-d');
            // $etime = !empty($end_time) ? $end_time : '00:00:00';

            // 12/07/2023
            $enddate = date('Y-m-d', strtotime("+6 months", strtotime($startdate)));
            $etime = date("H:i:s",strtotime("+10 minutes", strtotime($stime)));


            // echo "end date = ".$enddate." endtime = ".$etime;
            // exit();

            $to_time = strtotime($enddate.' '.$etime);
            $from_time = strtotime($startdate.' '.$stime);

            $shiftdays = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
            $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
            $working_days = !empty($shiftdays->working_days) ? explode(",", $shiftdays->working_days) : array();

            $shiftEnd = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"desc");
            $end_time_shift = !empty($shiftEnd->end_time) ? $shiftEnd->end_time : '00:00:00';

            $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
            $working_hor = !empty($total_hours) && !empty($total_hours->total_hours) ? round($total_hours->total_hours) : 0;
            $totlahour = round(abs($to_time - $from_time) / 3600);
            $shift_starttime = strtotime($startdate.' '.$startTimett);
            $shift_endtime_n = strtotime($enddate.' '.$end_time_shift);
            $shift_endtime = date("Y-m-d H:i:s", strtotime('+'.$working_hor.' hours', $shift_starttime));
            $enddatenew = strtotime($shift_endtime);

            $holiday_list = $this->SitefunctionIot->get_data_by_id("tbl_shift_holidays","company_id",$this->company_id,"GROUP_CONCAT(holiday_date) as holiday_date",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
            $holiday_date = !empty($holiday_list->holiday_date) ? explode(",", $holiday_list->holiday_date) : array();

            if(($from_time >= $shift_starttime || $from_time <= $enddatenew)  && ($to_time <= $enddatenew || $to_time >= $shift_starttime) && $totlahour <= 24){
                // echo $totlahour;
                $working_date = date('Y-m-d',strtotime($from_time));
                $selected_day = date('l', $from_time);
                if(in_array($selected_day,$working_days) && !in_array($working_date,$holiday_date)){
                    $day_timestart = date('H:i:s',$from_time);
                    $day_timeend = date('H:i:s',$to_time);
                    $sql = "SELECT SUM(npa_time) as total_npa FROM tbl_shift_hours WHERE shift_id in (SELECT shift_id FROM tbl_shift WHERE company_id = ".$this->company_id.")";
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
                for ( $i = $shift_starttime; $i <= $shift_endtime_n; $i = $i + 86400 ) {
                    // echo $shift_date.'<br>';
                    $shift_date = date('Y-m-d H:i:s', $i);
                    $working_date = date('Y-m-d', $i);
                    $selected_day = date('l', strtotime($shift_date));
                    if(in_array($selected_day,$working_days) && !in_array($working_date,$holiday_date)){
                        // echo "<pre>";print_r($working_date);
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
                        $sql = "SELECT SUM(npa_time) as total_npa FROM tbl_shift_hours WHERE shift_id in (SELECT shift_id FROM tbl_shift WHERE company_id = ".$this->company_id.")";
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
            // echo "total_minutes_diff = ".$total_minutes_diff." ideal_cycle_time = ".$ideal_cycle_time." active_cavities = ".$active_cavities;
            $plan_production = round(($total_minutes_diff / $ideal_cycle_time) * $active_cavities); 
            // echo $plan_production;exit();
        }
        // return $total_minutes_diff;
        echo json_encode($plan_production);
    }
    
    public function getPlanProductionShiftWise()
    {
        $model_id = $this->input->get('model_id');
        $start_time = $this->input->get('start_time');
        $start_date = $this->input->get('start_date');
        $end_time = $this->input->get('end_time');
        $end_date = $this->input->get('end_date');
        $plan_production = 0;
        $total_minutes_diff = 0;
        if(!empty($model_id) && $model_id > 0){
            $moulddata = $this->Sitefunction->getIdWiseData("tbl_mould_planning","mould_id",$model_id);
            $ideal_cycle_time = !empty($moulddata->ideal_cycle_time) ? $moulddata->ideal_cycle_time / 60000 : 1; 
            $active_cavities = !empty($moulddata->active_cavities) && $moulddata->active_cavities > 0 ? $moulddata->active_cavities : 1; 

            // echo $ideal_cycle_time.' '.$active_cavities;exit;

            $startdate = !empty($start_date) ? date('Y-m-d',strtotime($start_date)) : date('Y-m-d');
            $enddate = !empty($end_date) ? date('Y-m-d',strtotime($end_date)) : date('Y-m-d');

            $stime = !empty($start_time) ? $start_time : '00:00:00';
            $etime = !empty($end_time) ? $end_time : '00:00:00';

            $to_time = strtotime($enddate.' '.$etime);
            $from_time = strtotime($startdate.' '.$stime);

            $shiftdays = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
            $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
            $working_days = !empty($shiftdays->working_days) ? explode(",", $shiftdays->working_days) : array();

            $shiftEnd = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"desc");
            $end_time_shift = !empty($shiftEnd->end_time) ? $shiftEnd->end_time : '00:00:00';

            $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
            $working_hor = !empty($total_hours) && !empty($total_hours->total_hours) ? round($total_hours->total_hours) : 0;
            $totlahour = round(abs($to_time - $from_time) / 3600);
            $shift_starttime = strtotime($startdate.' '.$startTimett);
            $shift_endtime_n = strtotime($enddate.' '.$end_time_shift);
            $shift_endtime = date("Y-m-d H:i:s", strtotime('+'.$working_hor.' hours', $shift_starttime));
            $enddatenew = strtotime($shift_endtime);

            $holiday_list = $this->SitefunctionIot->get_data_by_id("tbl_shift_holidays","company_id",$this->company_id,"GROUP_CONCAT(holiday_date) as holiday_date",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
            $holiday_date = !empty($holiday_list->holiday_date) ? explode(",", $holiday_list->holiday_date) : array();
            $total_allnpa = 0;

            if(($from_time >= $shift_starttime || $from_time <= $enddatenew)  && ($to_time <= $enddatenew || $to_time >= $shift_starttime) && $totlahour <= 24){
                // echo $totlahour;exit;
                $working_date = date('Y-m-d',$from_time);
                $selected_day = date('l', $from_time);
                if(in_array($selected_day,$working_days) && !in_array($working_date,$holiday_date)){
                    $day_timestart = date('H:i:s',$from_time);
                    $day_timeend = date('H:i:s',$to_time);
                    $sql = "SELECT SUM(npa_time) as total_npa FROM tbl_shift_hours WHERE shift_id in (SELECT shift_id FROM tbl_shift WHERE company_id = ".$this->company_id.")";
                    if(strtotime($day_timeend) <= strtotime($day_timestart)){
                        $sql .= " AND (hour_start_time BETWEEN '".$day_timestart."' AND '23:59:59' OR hour_start_time BETWEEN '00:00:00' AND '".$day_timeend."')";
                    }else{
                        $sql .= " AND (hour_start_time BETWEEN '".$day_timestart."' AND '".$day_timeend."')";
                    }

                    $currt_start_time = date('Y-m-d H:i:s',$from_time);
                    $currt_end_time = date('Y-m-d H:i:s',$to_time);
                    $total_npa = $this->SitefunctionIot->npaCount($this->company_id,$currt_start_time,$currt_end_time,$working_date);

                    // echo $total_npa;exit;

                    $total_allnpa = $total_allnpa + $total_npa;

                    // echo $sql.'<br>';
                    // $res = $this->db->query($sql);
                    // $total_npa = $res->num_rows() > 0 ? $res->row()->total_npa : 0;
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
                        // echo "<pre>";print_r($working_date);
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
                        $sql = "SELECT SUM(npa_time) as total_npa FROM tbl_shift_hours WHERE shift_id in (SELECT shift_id FROM tbl_shift WHERE company_id = ".$this->company_id.")";
                        if(strtotime($day_timeend) <= strtotime($day_timestart)){
                            $sql .= " AND (hour_start_time BETWEEN '".$day_timestart."' AND '23:59:59' OR hour_start_time BETWEEN '00:00:00' AND '".$day_timeend."')";
                        }else{
                            $sql .= " AND (hour_start_time BETWEEN '".$day_timestart."' AND '".$day_timeend."')";
                        }

                        $total_npa = $this->SitefunctionIot->npaCount($this->company_id,$current_day_start,$current_day_end,$working_date);

                        // echo $sql.'<br>';
                        // $res = $this->db->query($sql);
                        // $total_npa = $res->num_rows() > 0 ? $res->row()->total_npa : 0;
                        $minutesDiff = round(abs($current_day_end - $current_day_start) / 60);
                        $total_minutes_diff = $total_minutes_diff + ($minutesDiff - $total_npa);
                        $total_allnpa = $total_allnpa + $total_npa;
                    }
                }
            }
            $plan_production = round(($total_minutes_diff / $ideal_cycle_time) * $active_cavities); 
        }
        // return $total_minutes_diff;
        echo json_encode(array("plan_production"=>$plan_production,"npa_count"=>$total_allnpa));
    }
    public function calculateendDate(){
        $model_id = $this->input->get('model_id');
        $start_time = $this->input->get('start_time');
        $start_date = $this->input->get('start_date');
        $plan_production = $this->input->get('planProductionVal');
        $resource_id = $this->input->get('resource_id');
        $line_id = $this->input->get("line_id");
        $active_multipler_val = $this->input->get("active_multipler_val");
        $data = array();
        $newtime = "";
        if(!empty($model_id) && $model_id > 0){
            $moulddata = $this->Sitefunction->getIdWiseData("tbl_mould_planning","mould_id",$model_id);
            $ideal_cycle_time = !empty($moulddata->ideal_cycle_time) ? $moulddata->ideal_cycle_time / 60000 : 1;
            if(isset($active_multipler_val) && $active_multipler_val > 0){
                $active_cavities = $active_multipler_val;
            }else{
                $active_cavities = !empty($moulddata->active_cavities) && $moulddata->active_cavities > 0 ? $moulddata->active_cavities : 1; 
            }
            $getTtoalSecond = round(($plan_production * $ideal_cycle_time) / $active_cavities);

            $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"SUM(total_hours) as total_hours",array("deleted_at"=>"0000:000:00 00:00:00"),"","","","row");
            $working_hor = !empty($total_hours) && !empty($total_hours->total_hours) ? round($total_hours->total_hours) : 0;
            
            $shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
            $startTime = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';
            $working_days = !empty($shiftStart->working_days) ? explode(",", $shiftStart->working_days) : array();
            $shiftEnd = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"desc");

            $end_time_shift = !empty($shiftEnd->end_time) ? $shiftEnd->end_time : '00:00:00';

            $holiday_list = $this->SitefunctionIot->get_data_by_id("tbl_shift_holidays","company_id",$this->company_id,"GROUP_CONCAT(holiday_date) as holiday_date",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
            $holiday_date = !empty($holiday_list->holiday_date) ? explode(",", $holiday_list->holiday_date) : array();

            $startdate = !empty($start_date) ? date('Y-m-d',strtotime($start_date)) : date('Y-m-d');
            $stime = !empty($start_time) ? $start_time : '00:00';
          
            $date_start_time = strtotime($startdate.' '.$stime);
            $newtime = date('H:i:s',$date_start_time);
            if(substr(date('Y-m-d H:i:s',$date_start_time),-2) === '00'){
                $date_start_time =  strtotime(date('Y-m-d H:i:s',strtotime('+1 second', $date_start_time)));
                $newtime = date('H:i:s',$date_start_time);
            }

            $date_end_time = ($date_start_time + ($getTtoalSecond * 60));
            $shift_end_date_check = date('Y-m-d',$date_end_time).' '.$end_time_shift;
            if($shiftEnd->end_day == 1){
                $shift_end_date_check = date('Y-m-d H:i:s',strtotime('+1 day',strtotime($shift_end_date_check)));
            }

            $shift_start_time = strtotime($startdate.' '.$startTime);
            if(strtotime($shift_end_date_check) <= $shift_start_time){
                $shift_endtime = date("Y-m-d H:i:s", strtotime('+'.$working_hor.' hours',strtotime($shift_end_date_check)));
                $shift_end_second = strtotime($shift_endtime);
            }else{
                $shift_end_second = strtotime($shift_end_date_check);
            }
            if($date_start_time < $shift_start_time){
                $shift_starttime = date('Y-m-d H:i:s', strtotime('-1 day', $shift_start_time));
                $shift_start_time = strtotime($shift_starttime);
            }
            if($date_end_time > $shift_end_second ){
                $shift_endtime_n = date('Y-m-d H:i:s', strtotime('+1 day', $shift_end_second));
                $shift_end_second = strtotime($shift_endtime_n);
            }

            // echo date('Y-m-d H:i:s',$shift_start_time);exit;
            $total_allnpa = 0;
            for ( $i = $shift_start_time; $i <= $shift_end_second; $i = $i + 86400 ) {
                $shift_date = date('Y-m-d H:i:s', $i);
                $working_date = date('Y-m-d', $i);
                $selected_day = date('l', strtotime($shift_date));
                if(in_array($selected_day,$working_days) && !in_array($working_date,$holiday_date)){
                    $shift_start_date = strtotime($shift_date);
                    $shift_end_date = date("Y-m-d H:i:s", strtotime('+'.$working_hor.' hours', $shift_start_date));
                    $shift_end_date = strtotime($shift_end_date);
                    $current_day_start = "";
                    $current_day_end = "";
                    if($date_start_time > $shift_start_date){
                        $current_day_start = $date_start_time;
                    }else{
                        $current_day_start = $shift_start_date;
                    }
                    if($date_end_time < $shift_end_date){
                        $current_day_end = $date_end_time;
                    }else{
                        $current_day_end = $shift_end_date;
                    }
                    $currt_start_time = date('Y-m-d H:i:s',$current_day_start);
                    $currt_end_time = date('Y-m-d H:i:s',$current_day_end);

                    $total_npa = $this->SitefunctionIot->npaCount($this->company_id,$currt_start_time,$currt_end_time,$working_date);
                    $total_allnpa = $total_allnpa + $total_npa;
                    $last_data = date('Y-m-d H:i:s',$current_day_end);
                }else{
                    $shift_end_second = $shift_end_second + 86400;
                    $date_end_time = $date_end_time + 86400;
                }
            }
            if($total_allnpa > 0){

                $addNPADate = date('Y-m-d',strtotime($last_data)); 
                $addNPAStartDate = date('Y-m-d H:i:s',strtotime($last_data));
                $addNPAEndDate = date('Y-m-d H:i:s', strtotime(' + '.$total_allnpa.' minutes', strtotime($last_data)));

                $Npa_time = $this->SitefunctionIot->npaCount($this->company_id,$addNPAStartDate,$addNPAEndDate,$addNPADate,TRUE);
                if($Npa_time > 0){
                    // @nilesh@01092025##- new npa count return.
                    $total_allnpa = $total_allnpa + $Npa_time;
                    
                    $last_data = date('Y-m-d H:i:s', strtotime(' + '.$Npa_time.' minutes', strtotime($addNPAEndDate)));
                }else{
                    $last_data = date('Y-m-d H:i:s', strtotime(' + '.$total_allnpa.' minutes', strtotime($last_data)));
                }
            }else{
                // echo $last_data;exit;
                $last_data = date('Y-m-d H:i:s',strtotime($last_data));
            }

            if(isset($resource_id) && $resource_id > 0){
                // $checkdate = $this->db->query("SELECT *,CONCAT(start_date,' ',start_time) AS fromdate,CONCAT(end_date,' ',end_time) AS todate FROM tbl_production_planning WHERE location_id = ".$resource_id." AND production_status = 1 AND plan_production_type = 'quantity' AND '".$last_data."' BETWEEN CONCAT(start_date,' ',start_time) AND CONCAT(end_date,' ',end_time)");
                // echo date('Y-m-d H:i:s', $date_start_time);
                // echo $this->db->last_query();exit;

                $planstartdate = date('Y-m-d H:i:s', $date_start_time);

                $checkdate = $this->db->query("SELECT q.* FROM(SELECT id,location_id,model_name,total_plan_production,CONCAT(start_date,' ',start_time) AS fromdate,CONCAT(end_date,' ',end_time) AS todate FROM tbl_production_planning  WHERE location_id = ".$resource_id."  AND production_status = 1 AND plan_production_type = 'quantity') AS q WHERE (q.fromdate BETWEEN '".$planstartdate."' AND '".$last_data."' OR q.todate BETWEEN '".$planstartdate."' AND '".$last_data."')");

                if($checkdate->num_rows() > 0){
                    $response_array['status'] = 'error';
                    $response_array['error_message'] = 'Planning for This Time already Exists, Overlapping of time is Not Possible.';
                    echo json_encode($response_array);
                    exit();
                }
            }
            if(isset($line_id) && $line_id > 0){
                $checkdate = $this->db->query("SELECT *,CONCAT(start_date,' ',start_time) AS fromdate,CONCAT(end_date,' ',end_time) AS todate FROM tbl_production_planning WHERE FIND_IN_SET(".$line_id.",line_id) AND production_status = 1 AND plan_production_type = 'quantity' AND '".$last_data."' BETWEEN CONCAT(start_date,' ',start_time) AND CONCAT(end_date,' ',end_time)");
                // echo $this->db->last_query();exit;
                if($checkdate->num_rows() > 0){
                    $response_array['status'] = 'error';
                    $response_array['error_message'] = 'Planning for This Time already Exists, Overlapping of time is Not Possible.';
                    echo json_encode($response_array);
                    exit();
                }
            }
            echo json_encode(array("status"=>"success","end_date"=>$last_data,"total_allnpa"=>$total_allnpa,"newtime"=>$newtime));
            exit();
        }
    }
    /*Nilesh @08/12/2023*/
    public function quantityBaseDateCalculation(){
        $model_id = $this->input->get('model_id');
        $start_time = $this->input->get('start_time');
        $start_date = $this->input->get('start_date');
        $plan_production = $this->input->get('planProductionVal');
        $data = array();
        if(!empty($model_id) && $model_id > 0){
            $moulddata = $this->Sitefunction->getIdWiseData("tbl_mould_planning","mould_id",$model_id);
            $ideal_cycle_time = !empty($moulddata->ideal_cycle_time) ? $moulddata->ideal_cycle_time / 60000 : 1;
            $active_cavities = !empty($moulddata->active_cavities) ? $moulddata->active_cavities : 1; 

            $getTtoalSecond = round(($plan_production * $ideal_cycle_time) / $active_cavities);
        }
    }
    /*End*/

    public function mlparameter(){
        $data['area'] = intval($this->input->get('area'));
        $data['bedroom'] = intval($this->input->get('bedroom'));
        $data['age'] = intval($this->input->get('age'));

        $url = "https://dxsite.dfos.co/api/mlparameter/";
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        $headers = array(
           "Accept: application/json",
           "Content-Type: application/json",
        );
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
        $resp = curl_exec($curl);
        curl_close($curl);
        echo $resp;
    }
    public function checkDateValide(){
        $start_time = $this->input->get('start_time');
        $start_date = $this->input->get('start_date');
        $data = array();
        $startdate = !empty($start_date) ? date('Y-m-d',strtotime($start_date)) : date('Y-m-d');
        $stime = !empty($start_time) ? $start_time : '00:00';

        $enddate = date('Y-m-d', strtotime("+6 months", strtotime($startdate)));
        // $etime = date("H:i:s",strtotime("+10 minutes", strtotime($stime)));

        $last_data = date('Y-m-d h:i:a', strtotime('+10 minutes', strtotime($enddate.' '.$stime)));

        echo json_encode($last_data);
        exit();
    }
    public function calculateend_npa($model_id,$plan_production,$start_time,$start_date)
    {
        $total_allnpa = 0;
        if(!empty($model_id) && $model_id > 0){
            $moulddata = $this->Sitefunction->getIdWiseData("tbl_mould_planning","mould_id",$model_id);
            $ideal_cycle_time = !empty($moulddata->ideal_cycle_time) ? $moulddata->ideal_cycle_time / 60000 : 1;
            $active_cavities = !empty($moulddata->active_cavities) ? $moulddata->active_cavities : 1; 

            $getTtoalSecond = round(($plan_production * $ideal_cycle_time) / $active_cavities);
            // echo "<br> total second ".$getTtoalSecond;exit();

            $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
            $working_hor = !empty($total_hours) && !empty($total_hours->total_hours) ? round($total_hours->total_hours) : 0;
            $shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
            $startTime = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';
            $working_days = !empty($shiftStart->working_days) ? explode(",", $shiftStart->working_days) : array();
            $shiftEnd = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"desc");
            $end_time_shift = !empty($shiftEnd->end_time) ? $shiftEnd->end_time : '00:00:00';

            $holiday_list = $this->SitefunctionIot->get_data_by_id("tbl_shift_holidays","company_id",$this->company_id,"GROUP_CONCAT(holiday_date) as holiday_date",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
            $holiday_date = !empty($holiday_list->holiday_date) ? explode(",", $holiday_list->holiday_date) : array();
            // echo "<pre>";print_r($holiday_date);exit();

            $startdate = !empty($start_date) ? date('Y-m-d',strtotime($start_date)) : date('Y-m-d');
            $stime = !empty($start_time) ? $start_time : '00:00';
          
            $date_start_time = strtotime($startdate.' '.$stime);
            $date_end_time = ($date_start_time + ($getTtoalSecond * 60));

            $date_start_date = date('Y-m-d H:i:s',$date_start_time);
            $date_end_date = date('Y-m-d H:i:s',$date_end_time);

            $total_difference = round(abs($date_end_time - $date_start_time) / 60,2);
            $shift_end_date_check = date('Y-m-d',$date_end_time).' '.$end_time_shift;
            $shift_start_time = strtotime($startdate.' '.$startTime);
            if(strtotime($shift_end_date_check) <= $shift_start_time){
                $shift_endtime = date("Y-m-d H:i:s", strtotime('+'.$working_hor.' hours',strtotime($shift_end_date_check)));
                $shift_end_second = strtotime($shift_endtime);
            }else{
                $shift_end_second = strtotime($shift_end_date_check);
            }

            if($date_start_time < $shift_start_time){
                $shift_starttime = date('Y-m-d H:i:s', strtotime('-1 day', $shift_start_time));
                $shift_start_time = strtotime($shift_starttime);
            }
            if($date_end_time > $shift_end_second ){
                $shift_endtime_n = date('Y-m-d H:i:s', strtotime('+1 day', $shift_end_second));
                $shift_end_second = strtotime($shift_endtime_n);
            }
            
            for ( $i = $shift_start_time; $i <= $shift_end_second; $i = $i + 86400 ) {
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
                    if($date_start_time > $shift_start_date){
                        $current_day_start = $date_start_time;
                        $day_timestart = date('H:i:s',$date_start_time);
                    }else{
                        $current_day_start = $shift_start_date;
                        $day_timestart = date('H:i:s',$shift_start_date);
                    }
                    if($date_end_time < $shift_end_date){
                        $current_day_end = $date_end_time;
                        $day_timeend = date('H:i:s',$date_end_time);
                    }else{
                        $current_day_end = $shift_end_date;
                        $day_timeend = date('H:i:s',$shift_end_date);
                    }
                    $currt_start_time = date('Y-m-d H:i:s',$current_day_start);
                    $currt_end_time = date('Y-m-d H:i:s',$current_day_end);
                    $arg_arr = array("company_id"=>$this->company_id,"fromdate"=>$currt_start_time,"todate"=>$currt_end_time);
                    $total_npa = $this->SitefunctionIot->get_npa_count($arg_arr);
                    $total_allnpa = $total_allnpa + $total_npa;
                }else{
                    $shift_end_second = $shift_end_second + 86400;
                    $date_end_time = $date_end_time + 86400;
                }
            }
        }
        return $total_allnpa;
    }
    public function checkStartTime(){
        $shift_id = $this->input->get('shift_id');
        $start_date = $this->input->get('start_date');
        $start_time = $this->input->get('start_time');
        $startdatetime = strtotime($start_date.' '.$start_time);

        $start_date = !empty($start_date) ? date('Y-m-d',strtotime($start_date)) : date('Y-m-d');
        $shift = $this->Sitefunction->getIdWiseData("tbl_shift","shift_id",$shift_id);
        $shiftEnd = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"desc");
        $SHIFT_START = strtotime($start_date.' '.$shift->start_time);
        if(!empty($shiftEnd) && $shiftEnd->shift_id == $shift_id){
            $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
            $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? round($total_hours->total_hours) : 0;
            $shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
            $startTime = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';
            $shift_starttime = $start_date.' '.$startTime;
            if(strtotime(date('Y-m-d')) == strtotime($start_date)){
                $shift_end_datetime = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($shift_starttime)));
                $SHIFT_END = strtotime($shift_end_datetime);
            }else{
                $start_datesfit = date('Y-m-d', strtotime('-1 day', strtotime($start_date)));
                $SHIFT_START = strtotime($start_datesfit.' '.$shift->start_time);
                $SHIFT_END = strtotime($start_date.' '.$shift->end_time);
            }
        }else{
            $SHIFT_END = strtotime($start_date.' '.$shift->end_time);
        }
        if($startdatetime < $SHIFT_START || $startdatetime > $SHIFT_END){
            echo json_encode("Start time can not be Greater than Or Less than the Shift time!");
            exit;
        }

    }
    public function checkEndTime(){
        $shift_id = $this->input->get('shift_id');
        $start_date = $this->input->get('start_date');
        $start_time = $this->input->get('start_time');
        $end_time = $this->input->get('end_time');
        $end_date = $this->input->get('end_date');
        
        $start_date = !empty($start_date) ? date('Y-m-d',strtotime($start_date)) : date('Y-m-d');
        $end_date = !empty($end_date) ? date('Y-m-d',strtotime($end_date)) : date('Y-m-d');

        $startdatetime = strtotime($start_date.' '.$start_time);
        $enddatetime = strtotime($end_date.' '.$end_time);

        $shift = $this->Sitefunction->getIdWiseData("tbl_shift","shift_id",$shift_id);
        $shiftEnd = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"desc");
        $SHIFT_START = strtotime($start_date.' '.$shift->start_time);
        if(!empty($shiftEnd) && $shiftEnd->shift_id == $shift_id){
            $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
            $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? round($total_hours->total_hours) : 0;
            $shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
            $startTime = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';
            $shift_starttime = $start_date.' '.$startTime;
            if(strtotime(date('Y-m-d')) == strtotime($start_date)){
                $shift_end_datetime = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($shift_starttime)));
                $SHIFT_END = strtotime($shift_end_datetime);
            }else{
                $start_datesfit = date('Y-m-d', strtotime('-1 day', strtotime($start_date)));
                $SHIFT_START = strtotime($start_datesfit.' '.$shift->start_time);
                $SHIFT_END = strtotime($start_date.' '.$shift->end_time);
            }
        }else{
            $SHIFT_END = strtotime($start_date.' '.$shift->end_time);
        }
        if($enddatetime < $SHIFT_START || $enddatetime > $SHIFT_END){
            echo json_encode("End time can not be Greater than Or Less than the Shift time!");
            exit;
        }
        if($enddatetime < $startdatetime){
            echo json_encode("End time can not be Less than the Start time!");
            exit;
        }
    }
    
    public function getshiftTime(){
        $shift_id = $this->input->get('shift_id');
        $start_date = $this->input->get('start_date');
        $plant_date = $this->input->get('plant_date');
        $start_date = !empty($start_date) ? date('Y-m-d',strtotime($start_date)) : date('Y-m-d');
        $end_date = !empty($end_date) ? date('Y-m-d',strtotime($end_date)) : date('Y-m-d');
        $plant_date = !empty($plant_date) ? date('Y-m-d',strtotime($plant_date)) : date('Y-m-d');

        if(!empty($shift_id) && $shift_id > 0 ){
            $shift = $this->Sitefunction->getIdWiseData("tbl_shift","shift_id",$shift_id);
            $shiftEnd = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"desc");
            if(!empty($shiftEnd) && $shiftEnd->shift_id == $shift_id){
                $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
                $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? round($total_hours->total_hours) : 0;
                $shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
                $startTime = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';
                $startEndTime = !empty($shiftStart->end_time) ? $shiftStart->end_time : '00:00:00';
                $shift_starttime = $start_date.' '.$startTime;
                $shift_end_datetime = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($shift_starttime)));
                $SHIFT_END = strtotime($shift_end_datetime);
            }else{
                $SHIFT_END = strtotime($end_date.' '.$shift->end_time);
            }
            $return_array['shiftstartdate'] = date('m/d/Y',strtotime($start_date));
            $return_array['shiftenddate'] = date('m/d/Y',$SHIFT_END);
            $return_array['start_time'] = $shift->start_time;
            $return_array['end_time'] = $shift->end_time;
            echo json_encode($return_array);
        }
    }
    public function get_date(){
        $shift_id = $this->input->get('shift_id');
        $start_date = $this->input->get('start_date');
        $plant_date = $this->input->get('plant_date');
        $start_date = !empty($start_date) ? date('Y-m-d',strtotime($start_date)) : date('Y-m-d');
        $end_date = !empty($end_date) ? date('Y-m-d',strtotime($end_date)) : date('Y-m-d');
        $plant_date = !empty($plant_date) ? date('Y-m-d',strtotime($plant_date)) : date('Y-m-d');

        if(!empty($shift_id) && $shift_id > 0 ){


            $selectedShift = $this->SitefunctionIot->get_data_by_id("tbl_shift","shift_id",$shift_id,"start_time,start_day,end_time,end_day",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");

            if($selectedShift->start_day == 1){
                $fromdate = date("m/d/Y", strtotime('+1 day', strtotime($plant_date)));
            }else{
                $fromdate = date("m/d/Y", strtotime($plant_date));
            }

            if($selectedShift->end_day == 1){
                $todate = date("m/d/Y", strtotime('+1 day', strtotime($plant_date)));
            }else{
                $todate = date("m/d/Y", strtotime($plant_date));
            }

            $return_array['shiftstartdate'] = $fromdate;
            $return_array['shiftenddate'] = $todate;
            $return_array['start_time'] = $selectedShift->start_time;
            $return_array['end_time'] = $selectedShift->end_time;
            echo json_encode($return_array);

            exit;
            
            echo "<pre>";print_r($selectedShift);exit;

            $start_date = date('Y-m-d');
            $shift = $this->Sitefunction->getIdWiseData("tbl_shift","shift_id",$shift_id);
            $shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
            $shiftEnd = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"desc");

            $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
            $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? round($total_hours->total_hours) : 0;

            $startTime = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';
            $startEndTime = !empty($shiftStart->end_time) ? $shiftStart->end_time : '00:00:00';

            $shift_starttime = $plant_date.' '.$startTime;
            $shift_end_datetime = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($shift_starttime)));
            if(!empty($shiftEnd) && $shiftEnd->shift_id == $shift_id){
                $SHIFT_END = strtotime($shift_end_datetime);
                // echo date('Y-m-d H:i:s',$SHIFT_END);exit;
            }else{
                if(strtotime($shift->end_time) < strtotime($startTime)){
                    $SHIFT_END = strtotime($shift_end_datetime);
                }else{
                    $SHIFT_END = strtotime($plant_date.' '.$shift->end_time);
                }
            }
            if(strtotime($shift->start_time) < strtotime($startTime)){
                $get_startdate = date('m/d/Y',strtotime($shift_end_datetime));
            }else{
                $get_startdate = date('m/d/Y',strtotime($plant_date));
            }
            $return_array['shiftstartdate'] = $get_startdate;
            $return_array['shiftenddate'] = date('m/d/Y',$SHIFT_END);
            $return_array['start_time'] = $shift->start_time;
            $return_array['end_time'] = $shift->end_time;
            echo json_encode($return_array);
        }
    }
    public function checkTimeValidationShiftBase(){
        $start_time = $this->input->get('start_time');
        $start_date = $this->input->get('start_date');
        // $plantdate = $this->input->get('plantdate');
        $end_time = $this->input->get('end_time');
        $end_date = $this->input->get('end_date');
        $resource_id = $this->input->get('resource_id');
        $shift_id = $this->input->get('shift_id');
        $plant_date = $this->input->get('plantdate');
        $plant_date = !empty($plant_date) ? date('Y-m-d',strtotime($plant_date)) : date('Y-m-d');

        $start_date = !empty($start_date) ? date('Y-m-d',strtotime($start_date)) : date('Y-m-d');
        $end_date = !empty($end_date) ? date('Y-m-d',strtotime($end_date)) : date('Y-m-d');
        $startdatetime = strtotime($start_date.' '.$start_time);
        $enddatetime = strtotime($end_date.' '.$end_time);
        if($shift_id){
            $shift = $this->Sitefunction->getIdWiseData("tbl_shift","shift_id",$shift_id);
            // echo "<pre>";print_r($shift);exit;

            $shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
            $shiftEnd = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"desc");
            // echo "<pre>";print_r($shiftEnd);exit;

            $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"SUM(total_hours) as total_hours",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");

            // echo "<pre>";print_r($total_hours);exit;
            $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? round($total_hours->total_hours) : 0;

            $startTime = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';
            $startEndTime = !empty($shiftStart->end_time) ? $shiftStart->end_time : '00:00:00';

            $shift_starttime = $plant_date.' '.$startTime;
            $shift_end_datetime = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($shift_starttime)));
            if(!empty($shiftEnd) && $shiftEnd->shift_id == $shift_id){
                $SHIFT_END = strtotime($shift_end_datetime);
            }else{
                if(strtotime($shift->end_time) < strtotime($startTime)){
                    $SHIFT_END = strtotime($shift_end_datetime);
                }else{
                    $SHIFT_END = strtotime($plant_date.' '.$shift->end_time);
                }
            }
            if(strtotime($shift->start_time) < strtotime($startTime)){
                $get_startdate = date('Y-m-d',strtotime($shift_end_datetime));
            }else{
                $get_startdate = date('Y-m-d',strtotime($plant_date));
            }
            $shift_start_date_new =  $get_startdate.' '.$shift->start_time;
            $shift_end_date_new =  date('Y-m-d',$SHIFT_END).' '.$shift->end_time;
            if($startdatetime >= strtotime($shift_start_date_new) && $startdatetime < strtotime($shift_end_date_new)){
            }else{
                // echo json_encode("Invalid date time selected Please select date time according to shift time.");
                // exit();
            }
            if(strtotime($shift_start_date_new) <= $enddatetime && $enddatetime > strtotime($shift_end_date_new)){
                // echo json_encode("Invalid date time selected Please select date time according to shift time.ENDTIME");
                // exit();
            }
        }
        // $checkdate = $this->db->query("SELECT * FROM tbl_production_planning WHERE location_id = ".$resource_id." AND production_status = 1 AND (((DATE('".$start_date."') BETWEEN start_date AND end_date) AND (TIME('".$start_time."') BETWEEN start_time AND end_time)) OR ((DATE('".$end_date."') BETWEEN start_date AND end_date) AND (TIME('".$end_time."') BETWEEN start_time AND end_time)))");
        $checkdate = $this->db->query("SELECT *,CONCAT(start_date,' ',start_time) AS fromdate,CONCAT(end_date,' ',end_time) AS todate FROM tbl_production_planning WHERE location_id = ".$resource_id." AND production_status = 1 AND ('".date('Y-m-d H:i:s',$startdatetime)."' BETWEEN CONCAT(start_date,' ',start_time) AND CONCAT(end_date,' ',end_time) OR '".date('Y-m-d H:i:s',$enddatetime)."' BETWEEN CONCAT(start_date,' ',start_time) AND CONCAT(end_date,' ',end_time))");
        // echo $this->db->last_query();
        if($checkdate->num_rows() > 0){
            echo json_encode("Planning for This Time already Exists, Overlapping of time is Not Possible.");
            exit();
        }
        if($startdatetime > $enddatetime){
            echo json_encode("Start time can not be greater than the end time!");
            exit();
        }
        if($startdatetime < strtotime(CURRENT_DATETIME)){
            echo json_encode("Start time can not be less than the Current time!");
            exit();
        }
        echo json_encode('false');
    }
 /*   public function checkTimeValidation(){
        $start_time = $this->input->get('start_time');
        $start_date = $this->input->get('start_date');
        $end_time = $this->input->get('end_time');
        $end_date = $this->input->get('end_date');
        $resource_id = $this->input->get('resource_id');
        $shift_id = $this->input->get('shift_id');

        $start_date = !empty($start_date) ? date('Y-m-d',strtotime($start_date)) : date('Y-m-d');
        $end_date = !empty($end_date) ? date('Y-m-d',strtotime($end_date)) : date('Y-m-d');

        $SHIFT_START = "";
        $SHIFT_END = "";
        $return_array = array();
        if(!empty($shift_id) && $shift_id > 0 ){
            $shift = $this->Sitefunction->getIdWiseData("tbl_shift","shift_id",$shift_id);
            $shiftEnd = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"desc");
            $SHIFT_START = strtotime($start_date.' '.$shift->start_time);
            if(!empty($shiftEnd) && $shiftEnd->shift_id == $shift_id){
                $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
                $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
                $shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
                $startTime = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';
                $startEndTime = !empty($shiftStart->end_time) ? $shiftStart->end_time : '00:00:00';
                $shift_starttime = $start_date.' '.$startTime;
                $shift_end_datetime = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($shift_starttime)));
                $SHIFT_END = strtotime($shift_end_datetime);
            }else{
                $SHIFT_END = strtotime($end_date.' '.$shift->end_time);
            }
            $return_array['shiftenddate'] = date('m/d/Y',$SHIFT_END);
        }

       
        $startdatetime = strtotime($start_date.' '.$start_time);
        $enddatetime = strtotime($end_date.' '.$end_time);

        $checkdate = $this->db->query("SELECT * FROM tbl_production_planning WHERE location_id = ".$resource_id." AND (((DATE('".$start_date."') BETWEEN start_date AND end_date) AND (TIME('".$start_time."') BETWEEN start_time AND end_time)) OR ((DATE('".$end_date."') BETWEEN start_date AND end_date) AND (TIME('".$end_time."') BETWEEN start_time AND end_time)))");
        if($checkdate->num_rows() > 0){
            $return_array['errorlog'] = "Planning for This Time already Exists, Overlapping of time is Not Possible.";
        }
        if($startdatetime > $enddatetime){
            $return_array['errorlog'] = "Start time can not be greater than the end time!";
        }
        if($SHIFT_START != '' && $SHIFT_END != ''){
            if($startdatetime <= $SHIFT_START){
                $return_array['errorlog'] = "Start time can not be Greater than Or Less than the Shift time!";
            }
            if($startdatetime >= $SHIFT_END){
                $return_array['errorlog'] = "Start time can not be Greater than Or Less than the Shift time!";
            }
            if($enddatetime <= $SHIFT_START){
                $return_array['errorlog'] = "Start time can not be Greater than Or Less than the Shift time!";
            }
            if($enddatetime >= $SHIFT_END){
                $return_array['errorlog'] = "Start time can not be Greater than Or Less than the Shift time!";
            }
        }
        echo json_encode($return_array);
        exit();
        // if(isset($return_array['errorlog']) && $return_array['errorlog'] != ''){
        // }
        // return false;
    }*/
    public function checkTimeValidationForLine(){
        $start_time = $this->input->get('start_time');
        $start_date = $this->input->get('start_date');
        $end_time = $this->input->get('end_time');
        $end_date = $this->input->get('end_date');
        $line_id = $this->input->get('line_id');

        $start_date = !empty($start_date) ? date('Y-m-d',strtotime($start_date)) : date('Y-m-d');
        $end_date = !empty($end_date) ? date('Y-m-d',strtotime($end_date)) : date('Y-m-d');
        $startdatetime = strtotime($start_date.' '.$start_time);
        $enddatetime = strtotime($end_date.' '.$end_time);

        $plant_start = date('Y-m-d H:i:s',$startdatetime);
        $plant_end = date('Y-m-d H:i:s',$enddatetime);

        // $checkdate = $this->db->query("SELECT * FROM tbl_production_planning WHERE line_id = ".$line_id." AND production_status = 1 AND (((DATE('".$start_date."') BETWEEN start_date AND end_date) AND (TIME('".$start_time."') BETWEEN start_time AND end_time)) OR ((DATE('".$end_date."') BETWEEN start_date AND end_date) AND (TIME('".$end_time."') BETWEEN start_time AND end_time)))");

        $checkPlanExists = $this->db->query("SELECT q.id,q.line_id,q.plan_production_type,q.production_status,q.total_plan_production,q.fromdate,q.totime FROM(SELECT id,line_id,mould_id,plan_date,plan_production_type,production_status,total_plan_production,CONCAT(start_date,' ',start_time) AS fromdate,CONCAT(end_date,' ',end_time) AS totime FROM tbl_production_planning) AS q WHERE q.line_id = ".$line_id." AND q.production_status = 1 AND ('".$plant_start."' BETWEEN q.fromdate AND q.totime OR '".$plant_end."' BETWEEN q.fromdate AND q.totime) ORDER BY q.id DESC");

            // echo $this->db->last_query();exit();

        if($checkPlanExists->num_rows() > 0){
            echo json_encode("Planning for This Time already Exists, Overlapping of time is Not Possible.");
            exit();
        }
        if($startdatetime > $enddatetime){
            // echo json_encode("Start time can not be greater than the end time!");
            // exit();
        }
        if($startdatetime < strtotime(CURRENT_DATETIME)){
            // echo json_encode("Start time can not be less than the Current time!");
            // exit();
        }
        echo json_encode('false');
    }
    public function checkTimeValidation(){
        $start_time = $this->input->get('start_time');
        $start_date = $this->input->get('start_date');
        $end_time = $this->input->get('end_time');
        $end_date = $this->input->get('end_date');
        $resource_id = $this->input->get('resource_id');

        $start_date = !empty($start_date) ? date('Y-m-d',strtotime($start_date)) : date('Y-m-d');
        $end_date = !empty($end_date) ? date('Y-m-d',strtotime($end_date)) : date('Y-m-d');
        $startdatetime = strtotime($start_date.' '.$start_time);
        $enddatetime = strtotime($end_date.' '.$end_time);

        $plant_start = date('Y-m-d H:i:s',$startdatetime);
        $plant_end = date('Y-m-d H:i:s',$enddatetime);

        // $checkdate = $this->db->query("SELECT * FROM tbl_production_planning WHERE location_id = ".$resource_id." AND production_status = 1 AND (((DATE('".$start_date."') BETWEEN start_date AND end_date) AND (TIME('".$start_time."') BETWEEN start_time AND end_time)) OR ((DATE('".$end_date."') BETWEEN start_date AND end_date) AND (TIME('".$end_time."') BETWEEN start_time AND end_time)))");
        $checkPlanExists = $this->db->query("SELECT q.id,q.location_id,q.plan_production_type,q.production_status,q.total_plan_production,q.fromdate,q.totime FROM(SELECT id,location_id,mould_id,plan_date,plan_production_type,production_status,total_plan_production,CONCAT(start_date,' ',start_time) AS fromdate,CONCAT(end_date,' ',end_time) AS totime FROM tbl_production_planning) AS q WHERE q.location_id = ".$resource_id." AND q.production_status = 1 AND ('".$plant_start."' BETWEEN q.fromdate AND q.totime OR '".$plant_end."' BETWEEN q.fromdate AND q.totime) ORDER BY q.id DESC");
        // echo $this->db->last_query();
        if($checkPlanExists->num_rows() > 0){
            echo json_encode("Planning for This Time already Exists, Overlapping of time is Not Possible.");
            exit();
        }
        if($startdatetime > $enddatetime){
            // echo json_encode("Start time can not be greater than the end time!");
            // exit();
        }
        if($startdatetime < strtotime(CURRENT_DATETIME)){
            // echo json_encode("Start time can not be less than the Current time!");
            // exit();
        }
        echo json_encode('false');
    }
    public function checkTimeValidation_quantity(){
        $start_time = $this->input->get('start_time');
        $start_date = $this->input->get('start_date');
        $resource_id = $this->input->get('resource_id');
        $start_date = !empty($start_date) ? date('Y-m-d',strtotime($start_date)) : date('Y-m-d');
        $startdatetime = strtotime($start_date.' '.$start_time);

        $checkdate = $this->db->query("SELECT * FROM tbl_production_planning WHERE location_id = ".$resource_id." AND production_status = 1 AND plan_production_type = 'quantity' AND ((DATE('".$start_date."') BETWEEN start_date AND end_date) AND (TIME('".$start_time."') BETWEEN start_time AND end_time))");
        // echo $this->db->last_query();
        if($checkdate->num_rows() > 0){
            echo json_encode("Planning for This Time already Exists, Overlapping of time is Not Possible.");
            exit();
        }
        if($startdatetime < strtotime(CURRENT_DATETIME)){
            echo json_encode("Start time can not be less than the Current time!");
            exit();
        }
        echo json_encode('false');
    }
    public function check_time(){
        $start_time = $this->input->get('start_time');
        $start_date = $this->input->get('start_date');
        $resource_id = $this->input->get('resource_id');
        $model_id = $this->input->get('model_id');
        $planProductionVal = $this->input->get('planProductionVal');
        $response_array = array(); $production_weight = 0;$production_energy = 0;

        $start_date = !empty($start_date) ? date('Y-m-d',strtotime($start_date)) : date('Y-m-d');
        $startdatetime = strtotime($start_date.' '.$start_time);

        // $checkdate = $this->db->query("SELECT * FROM tbl_production_planning WHERE location_id = ".$resource_id." AND production_status = 1 AND plan_production_type = 'quantity' AND ((DATE('".$start_date."') BETWEEN start_date AND end_date) AND (TIME('".$start_time."') BETWEEN start_time AND end_time))");
        $checkdate = $this->db->query("SELECT *,CONCAT(start_date,' ',start_time) AS fromdate,CONCAT(end_date,' ',end_time) AS todate FROM tbl_production_planning WHERE location_id = ".$resource_id." AND production_status = 1 AND plan_production_type = 'quantity' AND '".date('Y-m-d H:i:s',$startdatetime)."' BETWEEN CONCAT(start_date,' ',start_time) AND CONCAT(end_date,' ',end_time)");
        // echo $this->db->last_query();
        if($checkdate->num_rows() > 0){
            $response_array['status'] = 'error';
            $response_array['error_message'] = 'Planning for This Time already Exists, Overlapping of time is Not Possible.';
            echo json_encode($response_array);
            exit();
        }
        if($startdatetime < strtotime(CURRENT_DATETIME)){
            $response_array['status'] = 'error';
            $response_array['error_message'] = 'Start time can not be less than the Current time!';
            echo json_encode($response_array);
            exit();
        }
        if(!empty($model_id) && !empty($planProductionVal)){
            $moulddata = $this->Sitefunction->getIdWiseData("tbl_mould_planning","mould_id",$model_id);
            $cavity_weight = $moulddata->cavity_weight ?? 0;
            $energy_multipler = $moulddata->energy_multipler ?? 0;
           
            if($cavity_weight > 0){
                $production_weight = round($planProductionVal * $cavity_weight,3);
            }
            if($energy_multipler > 0){
                $production_energy = round($planProductionVal * $energy_multipler,3);
            }
            $response_array['production_weight'] = $production_weight;
            $response_array['production_energy'] = $production_energy;
        }else{
            $response_array['production_weight'] = $production_weight;
            $response_array['production_energy'] = $production_energy;
        }
        $response_array['status'] = 'success';
        echo json_encode($response_array);
        exit();
    }
    public function addRejection(){
        $rejection_id = $this->input->get('rejection_id');
        if(!empty($rejection_id) && $rejection_id > 0){
            $this->data['edit_data'] = $this->Sitefunction->getIdWiseData("tbl_rejection","id",$rejection_id);
            $this->data['mould_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_mould_planning","location_id",$this->data['edit_data']->resource_id);
        }
        $this->data['rejection_id'] = $rejection_id;
        $this->data['locations'] = $this->Sitefunction->getIdWiseDataAllData("locations","company_id",$this->company_id);
        $this->data['rejection_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_rejection","company_id",$this->company_id);
        // echo "<pre>";print_r($this->data['locations']);exit();

        $this->load->view("settings/digital_twin/matrix/add_rejection",$this->data);
    }
    public function getModelList(){
        $location_id = $this->input->get("resource_id");
        $mould_list = $this->Sitefunction->getIdWiseDataAllData("tbl_mould_planning","location_id",$location_id);
        echo json_encode($mould_list);exit();
    }
    public function addRejectionData(){
        // echo "<pre>";print_r($this->input->post());exit();
        $location_id = $this->input->post("location_id");
        $model_id = $this->input->post("model_id");
        $start_time = $this->input->post("start_time");
        $end_time = $this->input->post("end_time");
        $rejection_count = $this->input->post("rejection_count");
        $rejection_reason = $this->input->post("rejection_reason");
        $formdate = $this->input->post("formdate");
        $id = $this->input->post('id');
        if(!empty($location_id[0]) && !empty($model_id[0])){
            foreach ($location_id as $key => $locationid) {
                $dataArray = array(
                    "company_id" => $this->company_id,
                    "resource_id" => $locationid,
                    "model_id" => !empty($model_id[$key]) ? $model_id[$key] : 0,
                    "rejection_date" => !empty($formdate[$key]) ? date('Y-m-d',strtotime($formdate[$key])) : '',
                    "rejection_starttime" => !empty($start_time[$key]) ? $start_time[$key] : '00:00:00',
                    "rejection_endtime" => !empty($end_time[$key]) ? $end_time[$key] : '00:00:00',
                    "rejection_count" => !empty($rejection_count[$key]) ? $rejection_count[$key] : 0,
                    "rejection_reason" => !empty($rejection_reason[$key]) ? $rejection_reason[$key] : '',
                    "updated_at" => CURRENT_DATETIME,
                );
                if(!empty($id[$key]) && $id[$key] > 0){
                    $this->Sitefunction->updateData("tbl_rejection","id",$id[$key],$dataArray);
                    $this->session->set_flashdata('success', 'Updated succesfully.');                    
                }else{
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("tbl_rejection",$dataArray);
                    $this->session->set_flashdata('success', 'Inserted succesfully.');
                }
            }
        }else{
            $this->session->set_flashdata('error', 'please complete all fields.');
        }
        redirect('admin/rejection/add','refresh');
    }
    public function deleteplanRejection($id){
        if(!empty($id) && $id > 0){
            $this->Sitefunction->deleteData("tbl_rejection","id",$id);
            #ActivityLog-start @Nilesh@05112026 Digital Twin rejection plan delete
            $logData = [
                "action" => "delete",
                "table_name" => "tbl_rejection",
                "table_id" => $id,
                "log_type" => 'rejection_plan_delete',
                "additional_data" => "Digital Twin rejection plan delete, id = " . $id,
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
            $this->session->set_flashdata('success', 'Deleted succesfully.');
        }
        redirect($_SERVER['HTTP_REFERER'],'refresh');
    }

    public function areaMappingStore(){
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        $area_id = $this->input->post("area_id");
        $area_modules = $this->input->post("area_modules");
        $area_resources = $this->input->post("area_resources");
        if($area_id){
            
            $area_modules_imp = ($area_modules && is_array($area_modules)) ? implode(',', array_filter($area_modules)) : NULL;
            $area_update = array("area_modules"=>$area_modules_imp);
            $this->Sitefunction->updateData("departments","department_id",$area_id,$area_update);

            /* Area resources*/
            $area_resources = ($area_resources && is_array($area_resources)) ? $area_resources : array();
            $assigned_resources = $this->DigitalTwinModel->digitaltwinAssignedResources(array("department_id"=>$area_id));
            $add_array = array_diff($area_resources, $assigned_resources);
            $add_array = array_filter($add_array);
            $remove_array = array_diff($assigned_resources, $area_resources);
            $remove_array = array_filter($remove_array);
            if($add_array){
                foreach ($add_array as $key => $value) {
                    $this->Sitefunction->updateData("locations","location_id",$value,array("department_id"=>$area_id));
                }
            }
            if($remove_array){
                foreach ($remove_array as $key => $value) {
                    $this->Sitefunction->updateData("locations","location_id",$value,array("department_id"=>0));
                }
            }
            /* end */

            //@maulik@mixpanel-11/11/2024
            $deptData = $this->Sitefunction->fetchData("departments",array("department_id"=>$area_id),"department_name")[0]??"";
            
            $this->MixPanelModal->trackActivity(
                $this->user_id,
                'Admin - Area mapping changed',
                array(
                    "Company ID" =>  $this->company_id,
                    'Department Id' => $area_id,
                    'Department Name' => $deptData->department_name
                )
            );

            $this->session->set_flashdata('success', 'Area map succesfully.');
            respond_ajax_or_redirect_back('admin/digital-twin-new/areas', array('success' => true), 'refresh');
        }
        respond_ajax_or_redirect_back('admin/digital-twin-new/areas');
    }

    /*  Map line with machine
    *   Created By:Vipin
    *   Created At: 08Aug2023
    */
     public function lineMappingStore(){
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed

        $line_id = $this->input->post("line_id");
        // $area_modules = $this->input->post("area_modules");
        $line_resources = $this->input->post("line_resources");
        if($line_id){
            

            /* Line resources*/
            $line_resources = ($line_resources && is_array($line_resources)) ? $line_resources : array();
            $assigned_resources = $this->DigitalTwinModel->digitaltwinAssignedResourcesLine(array("line_id"=>$line_id));
            $add_array = array_diff($line_resources, $assigned_resources);
            $add_array = array_filter($add_array);
            $remove_array = array_diff($assigned_resources, $line_resources);
            $remove_array = array_filter($remove_array);
            if($add_array){
                foreach ($add_array as $key => $value) {
                    $this->Sitefunction->updateData("locations","location_id",$value,array("line_id"=>$line_id));
                }
            }
            if($remove_array){
                foreach ($remove_array as $key => $value) {
                    $this->Sitefunction->updateData("locations","location_id",$value,array("line_id"=>0));
                }
            }
            /* end */

            //@maulik@mixpanel-11/11/2024
            $lineData = $this->Sitefunction->fetchData("lines",array("line_id"=>$line_id),"line_name")[0]??"";
            
            $this->MixPanelModal->trackActivity(
                $this->user_id,
                'Admin - Line mapping changed',
                array(
                    "Company ID" =>  $this->company_id,
                    'Line Id' => $line_id,
                    'Line Name' => $lineData->line_name
                )
            );

            $this->session->set_flashdata('success', 'Line map succesfully.');
            respond_ajax_or_redirect_back('admin/digital-twin-new/lines', array('success' => true), 'refresh');
        }
        respond_ajax_or_redirect_back('admin/digital-twin-new/lines');
    }

    public function addShift(){
        // echo "<pre>";print_r($this->input->post());exit();
        $shift_name = $this->input->post("shift_name");
        $start_time = $this->input->post("start_time");
        $end_time = $this->input->post("end_time");
        $total_hours = $this->input->post("total_hours");
        $shift_id = $this->input->post("shift_id");
        $checkAll = $this->input->post("checkAll");
        $working_days = $this->input->post("working_days");
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        if(!empty($shift_name) && !empty($start_time) && !empty($end_time)){
            $start_time = date('H:i:s',strtotime($start_time));
            $dataArray = array(
                "company_id" => $this->company_id,
                "shift_name" => $shift_name,
                "start_time" => date('H:i:s',strtotime($start_time)),
                "end_time" => date('H:i:s',strtotime($end_time)),
                "total_hours" => !empty($total_hours) ? $total_hours : 0,
                "all_days" => isset($checkAll) && $checkAll == "1" ? "1" : "0",
                "working_days" => !empty($working_days) ? implode(",",$working_days) : "",
                "updated_at" => CURRENT_DATETIME,
            );
            if(!empty($shift_id) && $shift_id > 0){
                $this->Sitefunction->updateData("tbl_shift","shift_id",$shift_id,$dataArray);
                $this->session->set_flashdata('success', 'Shift Updated Successfully.'); 
            }else{
                $dataArray['created_at'] = CURRENT_DATETIME;
                $this->Sitefunction->insertData("tbl_shift",$dataArray);
                $this->session->set_flashdata('success', 'Shift inserted Successfully.'); 
            }
        }else{
            $this->session->set_flashdata('error', 'please complete all fields.');
        }
        $url = "admin/digital/twin?machine=7";
        redirect($url,"refresh");
    }
    
    public function shiftDashboardSettingAdd(){
        // echo "<pre>";print_r($this->input->post());exit;
        $resource_id = $this->input->post("resource_id");
        $boolean_tag = $this->input->post("boolean_tag");
        $value_tag = $this->input->post("value_tag");
        $id = $this->input->post("id");
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        if(!empty($resource_id) && !empty($boolean_tag) && !empty($value_tag)){
            $start_time = date('H:i:s',strtotime($start_time));
            $dataArray = array(
                "company_id" => $this->company_id,
                "resource_id" => $resource_id,
                "key_tag" => $boolean_tag,
                "value_tag" => $value_tag,
                "updated_at" => CURRENT_DATETIME,
            );
            if(!empty($id) && $id > 0){
                $this->Sitefunction->updateData("tbl_shift_dashboard_setting","id",$id,$dataArray);
                $this->session->set_flashdata('success', 'Shift Dashboard Setting Updated Successfully.'); 
            }else{
                $dataArray['created_at'] = CURRENT_DATETIME;
                $this->Sitefunction->insertData("tbl_shift_dashboard_setting",$dataArray);
                $this->session->set_flashdata('success', 'Shift Dashboard Setting inserted Successfully.'); 
            }
        }else{
            $this->session->set_flashdata('error', 'please complete all fields.');
        }
        $url = "admin/digital-twin-new/machines";
        respond_ajax_or_redirect_back($url, array('success' => true), "refresh");
    }

    public function arealistAllFilter(){
        $array_arg = array("company_id"=>$this->company_id);
        $area_list = $this->DigitalTwinModel->digitaltwinAreas($array_arg);
        $data['area_list'] = $area_list;
        $this->load->view("settings/digital_twin/digital_twin_area",$data);
    }

    public function mapAreaApproverStore(){
        
        $area_id = $this->input->post("area_id");
        $approver_1 = $this->input->post("approver_1");
        $approver_2 = $this->input->post("approver_2");
        $approver_3 = $this->input->post("approver_3");

        if(!$area_id || !$approver_1){
            respond_ajax_or_redirect_back('admin/digital-twin-new/areas');
        }
        
        $this->db->query("UPDATE user_areas SET approval_sequence = 1 WHERE area_id = ".$area_id." AND user_id = ".$approver_1."");

        if($approver_2){
            $this->db->query("UPDATE user_areas SET approval_sequence = 2 WHERE area_id = ".$area_id." AND user_id = ".$approver_2."");
        }else{
            $this->db->query("UPDATE user_areas SET approval_sequence = NULL WHERE area_id = ".$area_id." AND approval_sequence = 2");
        }
        
        if($approver_3){
            $this->db->query("UPDATE user_areas SET approval_sequence = 3 WHERE area_id = ".$area_id." AND user_id = ".$approver_3."");
        }else{
            $this->db->query("UPDATE user_areas SET approval_sequence = NULL WHERE area_id = ".$area_id." AND approval_sequence = 3");
        }

        respond_ajax_or_redirect_back('admin/digital-twin-new/areas');
    }

    /*
    vipin@28sep2023
    Add model in Line Matix


    */
    public function addMouldLine($location_id){
        $mould_id = $this->input->get('mould_id');
        if(!empty($mould_id) && $mould_id > 0){
            $this->data['edit_data'] = $this->Sitefunction->getIdWiseData("tbl_mould_planning","mould_id",$mould_id);
        }
        // $this->data['mould_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_mould_planning","location_id",$location_id);
        
        // 25/04/2023 get Mapped Model list 
        // $this->data['mould_list'] = $this->SitefunctionIot->get_model_mapped_list($location_id);
        $this->data['mould_list'] = $this->SitefunctionIot->get_resource_wise_model($location_id);
        // $this->data['mould_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_mould_planning","company_id",$this->company_id);
        // echo "<pre>";print_r($this->data['mould_list']);exit();
        $this->data['location_id'] = $location_id;

        $this->data['production_type'] = $this->SitefunctionIot->get_data_by_id("companies","company_id",$this->company_id,"production_planning_type",array(),"","","","row");
        $this->data['locations'] = $this->Sitefunction->getIdWiseData("locations","location_id",$location_id);
        $this->load->view("settings/digital_twin/matrix/add_mould",$this->data);
    }

    // @Nilesh@03122024##-model list search 
    public function search_model_list(){
        $model_name = $this->input->get("search");
        $result = $this->db->query("SELECT * FROM tbl_mould_planning WHERE company_id = ".$this->company_id." AND mould_name LIKE '%$model_name%' AND deleted_at = '0000-00-00 00:00:00'")->result() ?? array();
        
        $option_list = "";
        foreach ($result as $key => $row) {
            $option_list .= "<option value='" . $row->mould_name . "'>";
        }
        echo json_encode($option_list);
    }

    public function get_model_data(){
        $model_name = $this->input->get("selectedValue");
        $result = $this->db->query("SELECT * FROM tbl_mould_planning WHERE company_id = ".$this->company_id." AND mould_name = '".$model_name."' AND deleted_at = '0000-00-00 00:00:00'")->row() ?? "";
        echo json_encode($result);
    }

    // @Nilesh@28082026##-get plan npa value
    private function getPlanNpaValue($total_npa, $key)
    {
        if (is_array($total_npa)) {
            return $total_npa[$key] ?? 0;
        }
        return $total_npa ?? 0;
    }

    public function get_plan_extended_data(){
        $plan_id = $this->input->get('plan_id');
        $data['plan_extend_data'] = $this->SitefunctionIot->get_data_by_id('tbl_production_planning_log','planning_id',$plan_id,"*",array(),"","","","row");
        if(!empty($data['plan_extend_data'])){
            $this->load->view("settings/digital_twin/matrix/plan_extend_data_view",$data);
        }
    }

}
