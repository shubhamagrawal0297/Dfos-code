<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class WeldInsightController extends CI_Controller {
    public function __construct() {
        // error_reporting(E_ALL);
        // ini_set('display_errors', '1');
        parent::__construct();
        $this->load->model('Sitefunction');
        $this->load->model('User');
        $this->load->model('IOTModel');
        $this->load->model("ModuleModel");
        $this->load->model("ComputerVisionModel");
        $this->load->model("WeldinSideModal");

        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
            redirect("login",'refresh');
            die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in") ['USER_ID'];
        $this->module_id = $this->session->userdata("is_user_logged_in") ['module_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in") ['USER_ROLE'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
        $this->company_id = $this->session->userdata('company_data') ['company_id'];
    }
    
    ///on click on section adherence
    public function dashboard() {
        $clear = $this->input->get("clear");
        if(isset($clear) && $clear == '2'){
            $module_session = $this->session->userdata("is_user_logged_in");
            $module_session['selected_module'] = 'weld_insight';
            $this->session->set_userdata('is_user_logged_in' ,$module_session);
        }
        $this->load->model("ModuleModel");
        $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$this->user_id);
        $array_arg = array("company_id"=>$this->company_id,"user_type"=>$user_data->user_type,"user_modules"=>$user_data->user_modules);
        $this->data['module_list'] = $this->ModuleModel->getAssignedModule($array_arg);

        $this->data['dashboard_list'] = $this->SitefunctionIot->get_data_by_id("tbl_weld_insight_dashboard_config","module_id",$this->module_id,"*",array("dashboard_status"=>"1","dashboard_type"=>"dashboard"),"dashboard_order","ASC");
        $this->data['active_dashboard'] = !empty($this->data['dashboard_list']) ? $this->data['dashboard_list'][0] : '';

        if($this->data['dashboard_list'][0]->dashboard_id == 1){

        }
        $this->data['fromdate'] = date('m/d/Y');
        $this->data['module_id'] = $this->module_id;
        $this->load->view('audit/weld_insight/weld_insight_dashboard',$this->data);
    }
    public function dailyAnalysisFilter(){
        $module_id = $this->input->get("module_id");
        $filter_type = $this->input->get("filter_type");
        $fromdate = $this->input->get("fromdate");
        // $fromdate = date('Y-m-d',strtotime('2022-06-27'));
        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
        $shift_starttime = !empty($shiftStart->start_time) ? date("Y-m-d H:i:s",strtotime($fromdate.' '.$shiftStart->start_time)) : date("Y-m-d H:i:s",strtotime($fromdate.' 00:00:00'));
        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;

        $shift_endtime = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($shift_starttime)));
        // echo $shift_endtime;exit();

        $where_arr = array("module_id"=>$module_id,"filter_type"=>$filter_type,"fromdate"=>$fromdate,"shift_starttime"=>$shift_starttime,"shift_endtime"=>$shift_endtime);
        if(!empty($filter_type) && $filter_type == 'machine'){
            // echo "<pre>";print_r($where_arr);exit();
            $enargy_consumption = $this->WeldinSideModal->getEnarguData($where_arr);
            echo json_encode($enargy_consumption);
        }else if(!empty($filter_type) && $filter_type == 'hours'){
            $master_data = array();
            $data_array = array();
            $machine_list = array();

            $shift_hours = $this->ComputerVisionModel->shift_Hours_list($this->company_id,0);
            if(!empty($shift_hours)) {
                $d_count = 0;
                $machine_list = $this->WeldinSideModal->getActiveMachineList($where_arr);
                // echo "<pre>";print_r($machine_list);exit();

                foreach ($shift_hours as $skey => $srow) {
                    $data_array[$skey]->hour = date('H:i',strtotime($srow->hour_end_time));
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
                    if(!empty($machine_list)){
                        $machine_new = array();
                        foreach ($machine_list as $mkey => $mrow) {

                            $energy_key = $mrow->location_id."_energy_total";
                            $wire_key = $mrow->location_id."_wire_total";
                            $tablename = "plc_floattable_".$mrow->location_id."_countbool";
                            $energyTag = 'tag'.$mrow->energy_tag_id;
                            $wireTag = 'tag'.$mrow->wire_tag_id;
                            $dCheck = $this->db->query("SHOW COLUMNS FROM ".$tablename." LIKE '".$energyTag."' ");
                            $energy_total = 0;
                            $wire_total = 0;
                            if($dCheck->num_rows() > 0) {
                                $energy_result = $this->db->query("SELECT SUM(".$energyTag.") AS energy_sum FROM ".$tablename." WHERE created_at BETWEEN  '".$formdate."' AND '".$todate."' ");
                                $energy_total = $energy_result->num_rows() > 0 ? $energy_result->row()->energy_sum : 0;
                            }
                            $wCheck = $this->db->query("SHOW COLUMNS FROM ".$tablename." LIKE '".$wireTag."' ");
                            if($wCheck->num_rows() > 0) {
                                $wire_result = $this->db->query("SELECT SUM(".$wireTag.") AS wire_sum FROM ".$tablename." WHERE created_at BETWEEN  '".$formdate."' AND '".$todate."' ");
                                $wire_total = $wire_result->num_rows() > 0 ? $wire_result->row()->wire_sum : 0;
                            }
                            if(isset($machine_list[$mkey]->energy_array) && !empty($machine_list[$mkey]->energy_array)){
                                $pushDataEnergy =  $machine_list[$mkey]->energy_array;
                                $pushDataEnergy[] = !empty($energy_total) ? $energy_total : 0;
                            }else{
                                $pushDataEnergy[] = !empty($energy_total) ? $energy_total : 0;
                            }
                            $machine_list[$mkey]->energy_array = $pushDataEnergy;

                            if(isset($machine_list[$mkey]->wire_array) && !empty($machine_list[$mkey]->wire_array)){
                                $pushDataWire =  $machine_list[$mkey]->wire_array;
                                $pushDataWire[] = !empty($wire_total) ? $wire_total : 0;
                            }else{
                                $pushDataWire[] = !empty($wire_total) ? $wire_total : 0;
                            }
                            $machine_list[$mkey]->wire_array = $pushDataWire;
                            
                            // $data_array[$skey]->$energy_key =  !empty($energy_total) ? $energy_total : 0;
                            // $data_array[$skey]->$wire_key =  !empty($wire_total) ? $wire_total : 0;

                            // $machine_list[$mkey]->energy_total = !empty($energy_total) ? $energy_total : 0;
                            // $machine_list[$mkey]->wire_total = !empty($wire_total) ? $wire_total : 0;
                        }

                        
                    }
                    // $data_array[$skey]->machine_data = $machine_list;
                }
                // echo "<pre>";print_r($machine_list);exit();
            }
            $master_data['graph_data'] = $data_array; 
            $master_data['machine_list'] = $machine_list; 
            // echo "<pre>";print_r($data_array);exit();
            echo json_encode($master_data);
            // $enargy_consumption = $this->WeldinSideModal->getEnarguDataShiftHoursWise($where_arr);
        }else{
            echo json_encode(false);
        }
        exit();
    }
    public function graph_list($module_id){
        $this->data['edit_list']=  $this->SitefunctionIot->getIdWiseDataAllData("tbl_weld_insight_graph_list","module_id",$module_id);
        // echo "<pre>";print_r($this->data['edit_list']);exit();
        $this->data['module_data'] = $this->Sitefunction->getIdWiseData("modules","module_id",$module_id);
        $this->data['module_id'] = $module_id;
      $this->data['active_module'] = 'module_controls';
        $this->load->view('audit/weld_insight/graph_list',$this->data);
    }
    public function addGraphData(){
        // echo "<pre>";print_r($this->input->post());exit();
        $module_id = $this->input->post("module_id");
        $status = $this->input->post("status");
        $graph_title = $this->input->post("graph_title");
        $order = $this->input->post("order");
        $x_label = $this->input->post("x_label");
        $y_label = $this->input->post("y_label");
        $id = $this->input->post("id");
        if(!empty($module_id) && !empty($graph_title)){
            foreach ($graph_title as $key => $row) {
                $dataArray = array(
                    "module_id"=>$module_id,
                    "graph_title"=>$row,
                    "graph_order"=> isset($order[$key]) ? $order[$key] : 1,
                    "graph_status"=> isset($status[$key]) && $status[$key] == 'on' ? '1' : '0',
                    "x_label" => $x_label[$key] ?? '',
                    "y_label" => $y_label[$key] ?? '',
                    "updated_at" => CURRENT_DATETIME
                );
                if(isset($id[$key]) && $id[$key] > 0){
                    $this->SitefunctionIot->updateData("tbl_weld_insight_graph_list","id",$id[$key],$dataArray);
                    $this->session->set_flashdata('success', 'Updated Successfully');
                }else{
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->SitefunctionIot->insertData("tbl_weld_insight_graph_list",$dataArray);
                    $this->session->set_flashdata('success', 'Added Successfully');
                }
            }
        }
        redirect($_SERVER['HTTP_REFERER'],'refresh');
    }
    public function addResourcesData(){
        // echo "<pre>";print_r($this->input->post());exit();
        $module_id = $this->input->post("module_id");
        $graph_id = $this->input->post("graph_id");
        $resource_id = $this->input->post("resource_id");
        $tag_id = $this->input->post("tag_id");
        $id = $this->input->post("id");
        if(!empty($module_id) && !empty($resource_id[0])){
            foreach ($resource_id as $key => $row) {
                $dataArray = array(
                    "module_id"=>$module_id,
                    "graph_id"=>$graph_id,
                    "resource_id"=>$row,
                    "tag_id"=> isset($tag_id[$key]) ? $tag_id[$key] : '',
                    "updated_at" => CURRENT_DATETIME
                );
                if(isset($id[$key]) && $id[$key] > 0){
                    $this->SitefunctionIot->updateData("tbl_weld_insight_resource_data","id",$id[$key],$dataArray);
                    $this->session->set_flashdata('success', 'Updated Successfully');
                }else{
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->SitefunctionIot->insertData("tbl_weld_insight_resource_data",$dataArray);
                    $this->session->set_flashdata('success', 'Added Successfully');
                }
            }
        }
        redirect($_SERVER['HTTP_REFERER'],'refresh');
    }
    public function enableWeldInsightGraph(){

        $graph_id = $this->input->get("graph_id");
        $module_id = $this->input->get("module_id");
        $this->data['resources'] = $this->ModuleModel->getResourceListModuleWise($module_id); 
        // echo "<pre>";print_r($module_resources);exit();

        $this->data['module'] = $this->Sitefunction->getIdWiseData("modules","module_id",$module_id);
        $this->data['module_id'] = $module_id;
        $this->data['graph_id'] = $graph_id;

        $this->data['edit_data'] = $this->SitefunctionIot->get_data_by_id("tbl_weld_insight_resource_data","graph_id",$graph_id);

        $this->load->view("module/module_new/weld_insight_modal",$this->data);
    }
    public function getResourceTagList(){
        $resource_id = $this->input->get('resource_id');
        $resource_list = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"));
        echo json_encode($resource_list);
        exit();
    }
    public function resource_data(){
        $id = $this->input->get("id");
        if($id){
            $this->SitefunctionIot->deleteData("tbl_weld_insight_resource_data","id",$id);
        }
    }
    public function graph_delete(){
        $id = $this->input->get("id");
        if($id){
            $this->SitefunctionIot->deleteData("tbl_weld_insight_resource_data","graph_id",$id);
            $this->SitefunctionIot->deleteData("tbl_weld_insight_graph_list","id",$id);
        }
    }
}