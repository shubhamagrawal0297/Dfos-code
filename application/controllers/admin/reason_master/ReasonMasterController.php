<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
/**
 * 
 */
class ReasonMasterController extends CI_Controller
{
	function __construct()
	{
		parent::__construct();	
		if (!isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
            redirect("login",'refresh');
            die();
        }
        $this->load->model('IOTModel');
        $this->load->model('LocationModel');
        $this->load->model("ModuleModel");
        $this->load->model('ComputerVisionModel');
        $this->load->model('ThingsConnectModel');
        $this->load->model('ReasonMasterModel');
        $this->user_id = $this->session->userdata("is_user_logged_in") ['USER_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->module_id = $this->session->userdata("is_user_logged_in") ['module_id'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
        $this->company_id = $this->session->userdata('company_data') ['company_id'];
        $this->data = array();

        // echo $this->Authorization;exit;
	}
    
    public function addStationMaster(){
        $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol
        $master_id = $this->input->get("master_id");
        if(!empty($master_id) && $master_id > 0){
            $this->data['edit_data'] = $this->Sitefunction->getIdWiseData("tbl_station_master","id",$master_id);
            $this->data['resourceIds'] = !empty($this->data['edit_data']->location_ids) ? explode(",",$this->data['edit_data']->location_ids) : ""; 
            // echo "<pre>";print_r($this->data['edit_data']);exit();
        }
        $this->data['user_id'] = $this->user_id;
        $this->data['result'] = $this->SitefunctionIot->get_data_by_id("tbl_station_master","company_id",$this->company_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"));
        $this->data['locations'] = $this->SitefunctionIot->get_data_by_id("locations","company_id",$this->company_id,"location_id,location_name,compatibility_status",array("compatibility_status"=>"1","deleted_at"=>"0000-00-00 00:00:00","location_status"=>1,"planning_required_status"=>1));
        // echo "<pre>";print_r($this->data['locations']);exit();
        $this->data['active_tab'] = "station_master";
        $this->load->view("reason_master/station_master",$this->data);
        // echo "Station Master";
    }

    // @Nilesh@24062025##delete station master option 
    public function deleteStationMaster(){
        // $this->UrlAccessModel->canAcessSettings([2,5,7]); //@mitesh@14112024#brokenaccesscontrol
        $id = $this->input->get('id');
        if(!empty($id) && $id > 0){
            $this->SitefunctionIot->deleteData("tbl_station_master","id",$id);
            #ActivityLog-start @Nilesh@05112026 Settings > Master station delete
            $logData = [
                "action" => "delete",
                "table_name" => "tbl_station_master",
                "table_id" => $id,
                "log_type" => 'station_master_delete',
                "additional_data" => "Settings > Master - Station Master delete, id = " . $id,
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
        }
    }
    // end

    /*  Module Department master list and add/edit view 
        Created At: 28Sep2023
        Created By: Vipin
    */
    public function addDepartmentMaster(){
        $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol
        $master_id = $this->input->get("master_id");
        if(!empty($master_id) && $master_id > 0){
            $this->data['edit_data'] = $this->Sitefunction->getIdWiseData("tbl_department_master","id",$master_id);
            // echo "<pre>";print_r($this->data['edit_data']);exit();
        }
        $this->data['user_id'] = $this->user_id;
        $this->data['result'] = $this->SitefunctionIot->get_data_by_id("tbl_department_master","company_id",$this->company_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"),'order_sequence','asc');

        $this->data['active_tab'] = "department";
        $this->load->view("reason_master/department_master",$this->data);
        // echo "Station Master";
    }

    /*  Add/Update Module Department master in database 
        Created At: 28Sep2023
        Created By: Vipin
    */
    public function department_master_add(){
        $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol

        $id = $this->input->post("id");
        $master_name = $this->input->post("master_name");
        $nameCheck = $this->trimTextList($master_name, 'Name');
        if ($nameCheck['error'] !== '') {
            $this->session->set_flashdata('error', $nameCheck['error']);
            redirect('admin/department/master/add', 'refresh');
            return;
        }
        $master_name = $nameCheck['values'];
        if(!empty($master_name)){
            foreach ($master_name as $key => $master) {
                // @maulik@03122024 Check for existing record with the same company_id and master_name
                $existing = $this->db->get_where('tbl_department_master', [
                    'company_id' => $this->company_id,
                    'master_name' => $master
                ])->row();

                if (!empty($existing) && (empty($id[$key]) || $existing->id != $id[$key])) {
                    // Show error message if a duplicate exists
                    $this->session->set_flashdata('error', 'Master name "' . $master . '" already exists.');
                    redirect('admin/department/master/add', 'refresh');
                }
                // end
                $dataArray = array(
                    "company_id" => $this->company_id,
                    "user_id" => $this->user_id,
                    "master_name" => !empty($master) ? $master : '',
                    "updated_at" => CURRENT_DATETIME,
                );
                if(!empty($id[$key]) && $id[$key] > 0){
                    $this->Sitefunction->updateData("tbl_department_master","id",$id[$key],$dataArray);
                    $this->session->set_flashdata('success', 'Updated succesfully.');                    
                }else{
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("tbl_department_master",$dataArray);
                    $this->session->set_flashdata('success', 'Inserted succesfully.');
                }
            }
        }else{
            $this->session->set_flashdata('error', 'please complete all fields.');
        }
        redirect('admin/department/master/add','refresh');
    }


    public function master_add(){
        // $this->UrlAccessModel->canAcessSettings([2,5,7]); //@mitesh@14112024#brokenaccesscontrol
        
        // echo "<pre>"; print_r($this->input->post());exit();
        $id = $this->input->post("id");
        $master_name = $this->input->post("master_name");
        $location_ids = $this->input->post("location_ids");
        $nameCheck = $this->trimTextList($master_name, 'Name');
        if ($nameCheck['error'] !== '') {
            $this->session->set_flashdata('error', $nameCheck['error']);
            redirect('admin/station/master/add', 'refresh');
            return;
        }
        $master_name = $nameCheck['values'];
        if(!empty($master_name) && !empty($master_name[1]) && !empty($location_ids)){
            foreach ($master_name as $key => $master) {
                $dataArray = array(
                    "company_id" => $this->company_id,
                    "user_id" => $this->user_id,
                    "location_ids" => !empty($location_ids[$key]) ? implode(",", $location_ids[$key]) : "",
                    "master_name" => !empty($master) ? $master : '',
                    "updated_at" => CURRENT_DATETIME,
                );
                if(!empty($id[$key]) && $id[$key] > 0){
                    $this->Sitefunction->updateData("tbl_station_master","id",$id[$key],$dataArray);
                    $this->session->set_flashdata('success', 'Updated succesfully.');                    
                }else{
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("tbl_station_master",$dataArray);
                    $this->session->set_flashdata('success', 'Inserted succesfully.');
                }
            }
        }else{
            $this->session->set_flashdata('error', 'please complete all fields.');
        }
        redirect('admin/station/master/add','refresh');
    }
    public function delete_station_master($id){
        $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol
        if(!empty($id) && $id > 0){
            $this->Sitefunction->deleteData("tbl_station_master","id",$id);
            #ActivityLog-start @Nilesh@05112026 Settings > Master station delete
            $logData = [
                "action" => "delete",
                "table_name" => "tbl_station_master",
                "table_id" => $id,
                "log_type" => 'station_master_delete',
                "additional_data" => "Settings > Master - Station Master delete, id = " . $id,
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
            $this->session->set_flashdata('success', 'Deleted succesfully.');
        }
        redirect($_SERVER['HTTP_REFERER'],'refresh');
    }

    /*  Delete Module Department from master list 
        Created At: 28Sep2023
        Created By: Vipin
    */
    public function delete_department_master($id){
        $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol
        if(!empty($id) && $id > 0){
            $this->Sitefunction->deleteData("tbl_department_master","id",$id);
            #ActivityLog-start @Nilesh@05112026 Settings > Master department delete
            $logData = [
                "action" => "delete",
                "table_name" => "tbl_department_master",
                "table_id" => $id,
                "log_type" => 'department_master_delete',
                "additional_data" => "Settings > Master - Department Master delete, id = " . $id,
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
            //added by vipin #26Oct2023
            $update_data = array('module_department' => 0);
            $this->db->update('modules', $update_data, array("module_department" => $id));
            $this->session->set_flashdata('success', 'Deleted succesfully.');
        }
        redirect($_SERVER['HTTP_REFERER'],'refresh');
    }
    public function addRejectionReason(){
        $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol
        $reason_id = $this->input->get("reason_id");
        if(!empty($reason_id) && $reason_id > 0){
            $this->data['edit_data'] = $this->Sitefunction->getIdWiseData("tbl_reason_master","id",$reason_id);
            if(!empty($this->data['edit_data']->module_id)){
                $this->data['location_list'] = $this->ModuleModel->getModuleResourceList($this->data['edit_data']->module_id,$this->company_id);
            }else{
                $this->data['location_list'] = $this->SitefunctionIot->get_data_by_id("locations","company_id",$this->company_id,"location_id,location_name",array("location_status"=>"1","compatibility_status"=>"1","deleted_at"=>"0000-00-00 00:00:00","planning_required_status"=>1));
            }
        }else{
            $this->data['location_list'] = $this->SitefunctionIot->get_data_by_id("locations","company_id",$this->company_id,"location_id,location_name",array("location_status"=>"1","compatibility_status"=>"1","deleted_at"=>"0000-00-00 00:00:00","planning_required_status"=>1));
        }
        $this->data['user_id'] = $this->user_id;
        $this->data['module_list'] = $this->SitefunctionIot->get_data_by_id("modules","company_id",$this->company_id,"module_id,module_name,module_status",array("module_type"=>"things_connect_performance","deleted_at"=>"0000-00-00 00:00:00","module_status"=>0));

        
        $this->data['result'] = $this->SitefunctionIot->get_data_by_id("tbl_reason_master","company_id",$this->company_id,"*",array("reason_type"=>"rejection","deleted_at"=>"0000-00-00 00:00:00"),"id","DESC","");
        // echo "<pre>";print_r($this->data);exit();

        $this->data['active_tab'] = "rejection_reason";
        $this->load->view("reason_master/rejection_reason",$this->data);
    }
    public function rejectionStore(){
        $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol
        // echo "<pre>";print_r($this->input->post());exit();
        $id = $this->input->post("id");
        $rejection_reason = $this->input->post("rejection_reason");
        $reason_type = $this->input->post("reason_type");
        $resource_id = $this->input->post("resource_id");
        $module_id = $this->input->post("module_id");
        $planned_reason = $this->input->post("planned_reason");
        if(!empty($reason_type) && $reason_type == 'rejection'){
            $url = "admin/reason/master";
        }else{
            $url = "admin/reason/master/downtime/reason/add";
        }
        $reasonCheck = $this->trimTextList($rejection_reason, 'Reason');
        if ($reasonCheck['error'] !== '') {
            $this->session->set_flashdata('error', $reasonCheck['error']);
            redirect($url, 'refresh');
            return;
        }
        $rejection_reason = $reasonCheck['values'];
        if(!empty($rejection_reason) && count($rejection_reason) > 0){
            foreach ($rejection_reason as $key => $reason) {
                $dataArray = array(
                    "company_id" => $this->company_id,
                    "module_id" => $module_id[$key] ?? 0,
                    "user_id" => $this->user_id,
                    "reason" => !empty($reason) ? $reason : '',
                    "planned_reason" => isset($planned_reason[$key]) ? $planned_reason[$key] : 0,
                    "resource_ids" => !empty($resource_id[$key]) ? implode(",",$resource_id[$key]) : "",
                    "reason_type" => !empty($reason_type) ? $reason_type : "rejection",
                    "updated_at" => CURRENT_DATETIME,
                );
                if(!empty($id[$key]) && $id[$key] > 0){
                    // echo "<pre>";print_r($dataArray);exit();
                    $this->Sitefunction->updateData("tbl_reason_master","id",$id[$key],$dataArray);
                    $this->session->set_flashdata('success', 'Updated succesfully.');                    
                }else{
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("tbl_reason_master",$dataArray);
                    $this->session->set_flashdata('success', 'Inserted succesfully.');
                }
            }
        }else{
            $this->session->set_flashdata('error', 'please complete all fields.');
        }
        redirect($url,'refresh');
    }
    public function deleteRejectionReason($id){
        $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol
        if(!empty($id) && $id > 0){

            $deleted_arr = array("deleted_at" => CURRENT_DATETIME);
            $this->SitefunctionIot->updateData("tbl_reason_master","id",$id,$deleted_arr);
            #ActivityLog-start @Nilesh@05112026 Settings > Master reason delete
            $logData = [
                "action" => "delete",
                "table_name" => "tbl_reason_master",
                "table_id" => $id,
                "log_type" => 'reason_master_delete',
                "additional_data" => "Settings > Master - Rejection/Downtime Reason delete, id = " . $id,
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
            // $this->Sitefunction->deleteData("tbl_reason_master","id",$id);
            $this->session->set_flashdata('success', 'Deleted succesfully.');
        }
        redirect($_SERVER['HTTP_REFERER'],'refresh');
    }
    public function deletedReason(){
        $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol
        $id = $this->input->get('id');
        if(!empty($id) && $id > 0){
            $this->Sitefunction->deleteData("tbl_reason_master","id",$id);
            #ActivityLog-start @Nilesh@05112026 Settings > Master reason delete
            $logData = [
                "action" => "delete",
                "table_name" => "tbl_reason_master",
                "table_id" => $id,
                "log_type" => 'reason_master_delete',
                "additional_data" => "Settings > Master - Rejection/Downtime Reason delete, id = " . $id,
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
        }
    }

    public function addDowntimeReason(){
        $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol
        $reason_id = $this->input->get("reason_id");
        if(!empty($reason_id) && $reason_id > 0){
            $this->data['edit_data'] = $this->Sitefunction->getIdWiseData("tbl_reason_master","id",$reason_id);
            if(!empty($this->data['edit_data']->module_id)){
                $this->data['location_list'] = $this->ModuleModel->getModuleResourceList($this->data['edit_data']->module_id,$this->company_id);
            }else{
                $this->data['location_list'] = $this->SitefunctionIot->get_data_by_id("locations","company_id",$this->company_id,"location_id,location_name",array("location_status"=>"1","compatibility_status"=>"1","deleted_at"=>"0000-00-00 00:00:00","planning_required_status"=>1));
            }
        }else{
            $this->data['location_list'] = $this->SitefunctionIot->get_data_by_id("locations","company_id",$this->company_id,"location_id,location_name",array("location_status"=>"1","compatibility_status"=>"1","deleted_at"=>"0000-00-00 00:00:00","planning_required_status"=>1));
        }
        $this->data['user_id'] = $this->user_id;
        $this->data['result'] = $this->SitefunctionIot->get_data_by_id("tbl_reason_master","company_id",$this->company_id,"*",array("reason_type"=>"downtime","deleted_at"=>"0000-00-00 00:00:00"));
        $this->data['module_list'] = $this->SitefunctionIot->get_data_by_id("modules","company_id",$this->company_id,"module_id,module_name,module_status",array("module_type"=>"things_connect_performance","deleted_at"=>"0000-00-00 00:00:00","module_status"=>0));
        $this->data['active_tab'] = "downtime_reason";
        $this->load->view("reason_master/downtime_reason",$this->data);
    }
    public function uptimeRejectedReason(){
        // $this->UrlAccessModel->canAcessSettings([2,5,7]); //@mitesh@14112024#brokenaccesscontrol
        $uptimeid = $this->input->get("uptimeid");
        $resource_id = $this->input->get("resource_id");
        $reason_type = $this->input->get("reason_type");
        $fromdate = $this->input->get("fromdate");
        $shift_id = $this->input->get("shift_id");
        $rid = $this->input->get("rid");
        if(!empty($uptimeid) && !empty($resource_id)){
            $this->data['model_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_mould_planning","location_id",$resource_id);
            $this->data['rejection_list'] = $this->SitefunctionIot->get_data_by_id("tbl_reason_master","company_id",$this->company_id,"*",array("reason_type"=>$reason_type));
            $this->data['dashboard_data'] = $this->IOTModel->getBooleanDashboardData($uptimeid,$resource_id);
            $this->data['dataList'] = $this->SitefunctionIot->get_data_by_id("tbl_up_down_time_reason","booean_dashboard_id",$uptimeid);
            // echo "<pre>";print_r($this->data['dataList']);exit();
            $this->data['shift_id'] = $shift_id;
            $this->data['fromdate'] = $fromdate;
            $this->data['reason_type'] = $reason_type;
            $this->data['resource_id'] = $resource_id;
            $this->data['uptimeid'] = $uptimeid;
            $this->data['rid'] = $rid;
            $this->load->view("reason_master/uptimeRejectedReason",$this->data);
        }else{
            return false;
        }
    }
    // old
    public function downtimeRejectedReason(){
        // $this->UrlAccessModel->canAcessSettings([2,5,7]); //@mitesh@14112024#brokenaccesscontrol
        $uptimeid = $this->input->get("uptimeid");
        $resource_id = $this->input->get("resource_id");
        $reason_type = $this->input->get("reason_type");
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $rid = $this->input->get("rid");
        $total_downtime = $this->input->get("total_downtime");
        $shift_id = $this->input->get("shift_id");
        if(!empty($uptimeid) && !empty($resource_id)){
            $this->data['model_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_mould_planning","location_id",$resource_id);
            $this->data['rejection_list'] = $this->SitefunctionIot->get_data_by_id("tbl_reason_master","company_id",$this->company_id,"*",array("reason_type"=>$reason_type));
            $this->data['dashboard_data'] = $this->IOTModel->getBooleanDashboardData($uptimeid,$resource_id);
            if(!empty($this->data['dashboard_data'])){
                $to_time = strtotime($this->data['dashboard_data']->end_at);
                $from_time = strtotime($this->data['dashboard_data']->start_at);
                $this->data['total_downtime'] = $total_downtime;
                // $this->data['total_downtime'] = round(abs($to_time - $from_time) / 60);
            }
            
            $this->data['dataList'] = $this->SitefunctionIot->get_data_by_id("tbl_up_down_time_reason","booean_dashboard_id",$uptimeid);
            // echo "<pre>";print_r($this->data['dataList']);exit();
            $this->data['shift_id'] = $shift_id;
            $this->data['fromdate'] = $fromdate;
            $this->data['todate'] = $todate;
            $this->data['rid'] = $rid;
            $this->data['reason_type'] = $reason_type;
            $this->data['resource_id'] = $resource_id;
            $this->data['uptimeid'] = $uptimeid;
            $this->load->view("reason_master/downtimeRejectedReason",$this->data);
        }else{
            return false;
        }
    }
    // new
    public function downtimeRejectedReason_new(){
        // $this->UrlAccessModel->canAcessSettings([2,5,7]); //@mitesh@14112024#brokenaccesscontrol
        $hour_id = $this->input->get("hour_id");
        $resource_id = $this->input->get("resource_id");
        $active_date = $this->input->get("fromdate");
        $shift_id = $this->input->get("shift_id");
        $total_downtime = $this->input->get("total_downtime");
        if(!empty($hour_id) && !empty($resource_id)){
            $this->data['model_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_mould_planning","location_id",$resource_id);
            // $this->data['rejection_list'] = $this->SitefunctionIot->get_data_by_id("tbl_reason_master","company_id",$this->company_id,"*",array("reason_type"=>"downtime"));
            $this->data['rejection_list'] = $this->ThingsConnectModel->get_reason_data($resource_id,"downtime");
            $this->data['dataList'] = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","hour_id",$hour_id,"*",array("resource_id"=>$resource_id,"DATE(rejection_date)"=>date('Y-m-d',strtotime($active_date))));
            // echo $this->db->last_query();exit();
            $this->data['active_date'] = $active_date;
            $this->data['hour_id'] = $hour_id;
            $this->data['resource_id'] = $resource_id;
            $this->data['shift_id'] = $shift_id;
            $this->data['total_downtime'] = $total_downtime;
            // $this->data['station_master_list'] = $this->SitefunctionIot->get_data_by_id("tbl_station_master","company_id",$this->company_id);
            $this->data['station_master_list'] = $this->ThingsConnectModel->table_master_list($resource_id,$this->company_id);
            // echo $this->db->last_query();exit();
            $this->load->view("reason_master/hourly_rejected_reason",$this->data);
        }else{
            return false;
        }
    }
    public function delete_hourly_reason_new(){
        // $this->UrlAccessModel->canAcessSettings([2,5,7]); //@mitesh@14112024#brokenaccesscontrol
        $id = $this->input->get('id');
        if(!empty($id) && $id > 0){
            $downtime_data = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","id",$id,"*",array(),"","","","row");
            $resource_id = $downtime_data->resource_id ?? '';
            $fromdate = $downtime_data->rejection_date ?? '';
            $hour_id = $downtime_data->hour_id ?? '';
            $rejectiontotal = $downtime_data->downtime_minutes ?? '';
            $shift_hour_data = $this->Sitefunction->getIdWiseData("tbl_shift_hours","id",$hour_id);
            $starthour = !empty($shift_hour_data) ? $shift_hour_data->hour_start_time : '00:00:00';
            $endhour = !empty($shift_hour_data) ? $shift_hour_data->hour_end_time : '00:00:00';
            $where_arr = array("DATE(report_date)"=>$fromdate,"shift_hour_start"=>$starthour,"shift_hour_end"=>$endhour);
            $planned_production = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"*",$where_arr,"","","","row");
            if(!empty($planned_production) && $rejectiontotal > 0){
                $total_npa = !empty($planned_production->total_hourly_npa) ? round($planned_production->total_hourly_npa) : 0;
                $downtime_rejection = !empty($planned_production->downtime_rejection) ? round($planned_production->downtime_rejection - $rejectiontotal) : 0;
                $model_data = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$planned_production->model_id,"*",array(),"","","","row");
                $active_cavities = !empty($model_data) ? $model_data->active_cavities : 1;
                $ideal_cycle_time = !empty($model_data) ? round($model_data->ideal_cycle_time / 60000 ,2) : 1;

                $to_time = strtotime($planned_production->endtime_working);
                $from_time = strtotime($planned_production->starttime_working);
                // echo "NPA = ".$total_npa.'<br>';
                $working_minutes = round((abs($to_time - $from_time) / 60) - $total_npa);
                // echo "working minutes = ".$working_minutes.'<br>';
                $hourl_production = round(($working_minutes / $ideal_cycle_time) * $active_cavities,2);

                $tt_prod = round($hourl_production / $working_minutes,2);
                $pp_data = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","id",$planned_production->id,"total_plan_production,plan_production_minutes,available_minutes,downtime_rejection,starttime_working,endtime_working,total_hourly_npa")[0] ?? array();
                // echo "<pre>";print_r($pp_data);

                $dtaarry =  array(
                    "total_plan_production" => $hourl_production,
                    "plan_production_minutes" => $tt_prod,
                    "available_minutes" => $working_minutes,
                    "downtime_rejection" => $downtime_rejection
                );
                // print_r($dtaarry);
                // exit();
                $this->SitefunctionIot->updateData("tbl_production_planning_data","id",$planned_production->id,$dtaarry);
            }
            $this->SitefunctionIot->deleteData("tbl_hourly_downtime_reason","id",$id);
            echo "success";
        }
    }
    public function hourlyRejectedReason(){
        // $this->UrlAccessModel->canAcessSettings([2,5,7]); //@mitesh@14112024#brokenaccesscontrol
        $resource_id = $this->input->get("resource_id");
        $tag_id = $this->input->get("tag_id");
        $hour_id = $this->input->get("hour_id");
        $shift_id = $this->input->get("shift_id");
        $fromdate = $this->input->get("fromdate");
        $active_hour = $this->input->get("active_hour");
        $total_timeup = $this->input->get("total_timeup");
        $filter_date = $this->input->get("filter_date");
        if(!empty($resource_id) && !empty($tag_id) && !empty($fromdate) && $active_hour >= 0){
            $shiftHour = $this->Sitefunction->getIdWiseData("tbl_shift_hours","id",$hour_id);
            // 29/05/2023 Nilesh 
            // $this->data['model_list'] = $this->ThingsConnectModel->model_planning_list($resource_id,$filter_date,$shiftHour->hour_start_time,$shiftHour->hour_end_time);
            $this->data['model_list'] = $this->ThingsConnectModel->get_active_model_list($resource_id,$filter_date,$shiftHour->hour_start_time,$shiftHour->hour_end_time);
            $this->data['cavity_weight'] = $this->data['model_list'][0]->cavity_weight ?? 0;
            // echo $this->db->last_query();exit();
            // $this->data['model_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_mould_planning","location_id",$resource_id);
            // $this->data['rejection_list'] = $this->SitefunctionIot->get_data_by_id("tbl_reason_master","company_id",$this->company_id,"*",array("reason_type"=>"rejection"));
            $this->data['rejection_list'] = $this->ThingsConnectModel->get_reason_data($resource_id);
            // $this->data['station_master_list'] = $this->SitefunctionIot->get_data_by_id("tbl_station_master","company_id",$this->company_id);
            $this->data['station_master_list'] = $this->ThingsConnectModel->table_master_list($resource_id,$this->company_id);
            // echo "<pre>";print_r($this->data['station_master_list']);exit();
            $this->data['dataList'] = $this->SitefunctionIot->get_data_by_id("tbl_up_down_time_reason","resource_id",$resource_id,"*",array("tag_id"=>$tag_id,"reason_date"=>$fromdate,"reason_hour"=>$active_hour,"hour_id"=>$hour_id));
            // echo $this->db->last_query();exit();
            $this->data['total_downtime'] = $total_timeup;
            $this->data['resource_id'] = $resource_id;
            $this->data['tag_id'] = $tag_id;
            $this->data['shift_id'] = $shift_id;
            $this->data['reason_date'] = $fromdate;
            $this->data['hour_id'] = $hour_id;
            $this->data['reason_hour'] = $active_hour;
            $this->data['filter_date'] = $filter_date;

            // echo "<pre>";print_r($this->data);exit();
            $this->load->view("reason_master/hourly_reason",$this->data);
        }else{
            return false;
        }
    }
    public function dateValidation(){
        // $this->UrlAccessModel->canAcessSettings([2,5,7]); //@mitesh@14112024#brokenaccesscontrol
        $datetime = $this->input->get("datetime");
        $defaultStartTime = $this->input->get("defaultStartTime");
        $defaultEndTime = $this->input->get("defaultEndTime");
        $default_date = $this->input->get("default_date");

        $start_datetime = strtotime($default_date.' '.$defaultStartTime);
        $end_datetime = strtotime($default_date.' '.$defaultEndTime);

        $date_time = strtotime($default_date.' '.$datetime);

        if($datetime != ''){
            if($date_time >= $start_datetime && $date_time <= $end_datetime){
                echo "success";
            }else{
                echo "The selected time between uptime start and uptime end is allowed!";
            }
        }
    }
    public function storeUpTimeRejection(){
        // $this->UrlAccessModel->canAcessSettings([2,5,7]); //@mitesh@14112024#brokenaccesscontrol
        $id = $this->input->post("id");
        $start_time = $this->input->post("start_time");
        $end_time = $this->input->post("end_time");
        $model_id = $this->input->post("model_id");
        $sku_quantity = $this->input->post("sku_quantity");
        $rejection_quantity = $this->input->post("rejection_quantity");
        $rejection_id = $this->input->post("rejection_id");
        $booean_dashboard_id = $this->input->post("booean_dashboard_id");
        $resource_id = $this->input->post("resource_id");
        $shift_id = $this->input->post("shift_id");
        $fromdate = $this->input->post("fromdate");
        $reason_type = $this->input->post("reason_type");
        $total_downtime = $this->input->post("total_downtime");
        $downtime_minutes = $this->input->post("downtime_minutes");
        $rid = $this->input->post("rid");
        if(!empty($booean_dashboard_id) && !empty($model_id[0])){
            foreach ($model_id as $key => $mod_id) {
                $dataArray = array(
                    "company_id" => $this->company_id,
                    "user_id" => $this->user_id,
                    "booean_dashboard_id" => $booean_dashboard_id,
                    "model_id" => $mod_id,
                    "reason_id" => !empty($rejection_id[$key]) ? $rejection_id[$key] : 0,
                    "start_time" => !empty($start_time[$key]) ? date('H:i:s',strtotime($start_time[$key])) : '00:00:00',
                    "end_time" => !empty($end_time[$key]) ? date('H:i:s',strtotime($end_time[$key])) : '00:00:00',
                    "sku_quantity" => !empty($sku_quantity[$key]) ? $sku_quantity[$key] : 0,
                    "rejection_quantity" => !empty($rejection_quantity[$key]) ? $rejection_quantity[$key] : 0,
                    "updated_at" => CURRENT_DATETIME,
                );
                if(!empty($id[$key]) && $id[$key] > 0){
                    $this->Sitefunction->updateData("tbl_up_down_time_reason","id",$id[$key],$dataArray);
                    $this->session->set_flashdata('success', 'Updated succesfully.');                    
                }else{
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("tbl_up_down_time_reason",$dataArray);
                    $this->session->set_flashdata('success', 'Inserted succesfully.');
                }
            }
        }else{
            $this->session->set_flashdata('error', 'please complete all fields.');
        }
        if(!empty($reason_type) && $reason_type == 'rejection'){
            $url = site_url('admin/iot/up/time/report').'?fromdate='.$fromdate.'&resource_id='.$resource_id.'&shift_id='.$shift_id.'&rid='.$rid;
        }else if(!empty($reason_type) && $reason_type == 'downtime'){
            $url = site_url('admin/iot/down/time/report').'?fromdate='.$fromdate.'&resource_id='.$resource_id.'&shift_id='.$shift_id.'&rid='.$rid;
        }else{
            $url = $_SERVER['HTTP_REFERER'];
        }
        redirect($url,'refresh');
    }
    public function deleteReason(){
        // $this->UrlAccessModel->canAcessSettings([2,5,7]); //@mitesh@14112024#brokenaccesscontrol
        $id = $this->input->get('id');
        if(!empty($id) && $id > 0){
            $this->Sitefunction->deleteData("tbl_up_down_time_reason","id",$id);
            echo "success";
        }
    }
    public function storeDownTimeRejection(){
        // $this->UrlAccessModel->canAcessSettings([2,5,7]); //@mitesh@14112024#brokenaccesscontrol
        $id = $this->input->post("id");
        $rejection_id = $this->input->post("rejection_id");
        $booean_dashboard_id = $this->input->post("booean_dashboard_id");
        $resource_id = $this->input->post("resource_id");
        $shift_id = $this->input->post("shift_id");
        $fromdate = $this->input->post("fromdate");
        $todate = $this->input->post("todate");
        $rid = $this->input->post("rid");
        $reason_type = $this->input->post("reason_type");
        $total_downtime = $this->input->post("total_downtime");
        $downtime_minutes = $this->input->post("downtime_minutes");
        if(!empty($total_downtime) && !empty($total_downtime[0])){
            foreach ($total_downtime as $key => $downtime) {
                $dataArray = array(
                    "company_id" => $this->company_id,
                    "user_id" => $this->user_id,
                    "booean_dashboard_id" => $booean_dashboard_id,
                    "total_downtime" => $downtime,
                    "downtime_minutes" => !empty($downtime_minutes[$key]) ? $downtime_minutes[$key] : 0,
                    "reason_id" => !empty($rejection_id[$key]) ? $rejection_id[$key] : 0,
                    "updated_at" => CURRENT_DATETIME,
                );
                if(!empty($id[$key]) && $id[$key] > 0){
                    $this->Sitefunction->updateData("tbl_up_down_time_reason","id",$id[$key],$dataArray);
                    $this->session->set_flashdata('success', 'Updated succesfully.');                    
                }else{
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("tbl_up_down_time_reason",$dataArray);
                    $this->session->set_flashdata('success', 'Inserted succesfully.');
                }
            }
        }else{
            $this->session->set_flashdata('error', 'please complete all fields.');
        }
        $url = site_url('admin/iot/down/time/report').'?rid='.$rid.'&fromdate='.$fromdate.'&todate='.$todate.'&resource_id='.$resource_id.'&shift_id='.$shift_id;
        redirect($url,'refresh');
    }
    public function hourly_downtime_insert(){
        // $this->UrlAccessModel->canAcessSettings([2,5,7]); //@mitesh@14112024#brokenaccesscontrol
        // echo "<pre>";print_r($this->input->post());exit();
        $hour_id = $this->input->post("hour_id");
        $shift_id = $this->input->post("shift_id");
        $fromdate = $this->input->post("default_date");
        $resource_id = $this->input->post("resource_id");
        $total_downtime = $this->input->post("downtime_count");

        $downtime_minutes = $this->input->post("downtime_minutes");
        $rejection_id = $this->input->post("rejection_id");
        $station_master_id = $this->input->post("station_master_id");
        $remark = $this->input->post("remark");
        $id = $this->input->post("id");
        $shift_hour_data = $this->Sitefunction->getIdWiseData("tbl_shift_hours","id",$hour_id);
        $starthour = !empty($shift_hour_data) ? $shift_hour_data->hour_start_time : '00:00:00';
        $endhour = !empty($shift_hour_data) ? $shift_hour_data->hour_end_time : '00:00:00';
        $where_arr = array("DATE(report_date)"=>$fromdate,"shift_hour_start"=>$starthour,"shift_hour_end"=>$endhour);
        $rejectiontotal = 0;
        if(!empty($resource_id) && !empty($downtime_minutes[0])){
            foreach ($downtime_minutes as $key => $downtime_min) {
                $dataArray = array(
                    "company_id" => $this->company_id,
                    "user_id" => $this->user_id,
                    "resource_id" => $resource_id,
                    "hour_id" => $hour_id,
                    "rejection_id" => !empty($rejection_id[$key]) ? $rejection_id[$key] : 0,
                    "station_master_id" => !empty($station_master_id[$key]) ? $station_master_id[$key] : 0,
                    "rejection_date" => date('Y-m-d',strtotime($fromdate)),
                    "downtime_minutes" => $downtime_min,
                    "remark" => !empty($remark[$key]) ? $remark[$key] : "",
                    "updated_at" => CURRENT_DATETIME,
                );
                if($rejection_id[$key] == 123456 || $rejection_id[$key] == 123457 || $rejection_id[$key] == 123458 || $rejection_id[$key] == 123459){
                    $rejectiontotal = $rejectiontotal + $downtime_min;
                }
                if(!empty($id[$key]) && $id[$key] > 0){
                    $this->SitefunctionIot->updateData("tbl_hourly_downtime_reason","id",$id[$key],$dataArray);
                    $this->session->set_flashdata('success', 'Updated succesfully.');                    
                }else{
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->SitefunctionIot->insertData("tbl_hourly_downtime_reason",$dataArray);
                    $this->session->set_flashdata('success', 'Inserted succesfully.');
                }
            }
            $planned_production = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"*",$where_arr,"","","","row");
            if(!empty($planned_production) && $rejectiontotal > 0){
                $total_npa = $planned_production->total_hourly_npa ?? 0;
                // $total_npa = $rejectiontotal + $planned_production->total_hourly_npa; 17/08/2023
                $model_data = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$planned_production->model_id,"*",array(),"","","","row");
                $active_cavities = !empty($model_data) ? $model_data->active_cavities : 1;
                $ideal_cycle_time = !empty($model_data) ? round($model_data->ideal_cycle_time / 60000 ,2) : 1;

                $to_time = strtotime($planned_production->endtime_working);
                $from_time = strtotime($planned_production->starttime_working);
                $working_minutes = round((abs($to_time - $from_time) / 60) - $total_npa);
                $hourl_production = round(($working_minutes / $ideal_cycle_time) * $active_cavities,2);
                $tt_prod = round($hourl_production / $working_minutes,2);
                $dtaarry=  array(
                    "total_plan_production" => $hourl_production,
                    "plan_production_minutes" => $tt_prod,
                    // "available_minutes" => $working_minutes,
                    "downtime_rejection" => $rejectiontotal
                );
                $this->SitefunctionIot->updateData("tbl_production_planning_data","id",$planned_production->id,$dtaarry);
            }

        }else{
            $this->session->set_flashdata('error', 'please complete all fields.');
        }

        $url = site_url('admin/iot/hourly/downtime/report').'?resource_id='.$resource_id.'&shift_id='.$shift_id.'&fromdate='.$fromdate;
        redirect($url,'refresh');
    }
    
    public function upTimeRejectionReason(){
        // $this->UrlAccessModel->canAcessSettings([2,5,7]); //@mitesh@14112024#brokenaccesscontrol
        // echo "<pre>";print_r($this->input->post());exit();
        $id = $this->input->post("id");
        $reason_date = $this->input->post("reason_date");
        $reason_hour = $this->input->post("reason_hour");
        $resource_id = $this->input->post("resource_id");
        $shift_id = $this->input->post("shift_id");
        $station_master_id = $this->input->post("station_master_id");
        $tag_id = $this->input->post("tag_id");
        $hour_id = $this->input->post("hour_id");
        $filter_date = $this->input->post("filter_date");
        $downtime_count = $this->input->post("downtime_count");

        $model_id = $this->input->post("model_id");
        $sku_quantity = $this->input->post("sku_quantity");
        $rejection_quantity = $this->input->post("rejection_quantity");
        $rejection_weight = $this->input->post("rejection_weight");
        $rejection_id = $this->input->post("rejection_id");
        $rejection_remark = $this->input->post("rejection_remark");

        if(!empty($model_id) && !empty($model_id[0])){
            foreach ($model_id as $key => $modelId) {
                $dataArray = array(
                    "company_id" => $this->company_id,
                    "user_id" => $this->user_id,
                    "resource_id" => $resource_id,
                    "hour_id" => $hour_id,
                    "tag_id" => $tag_id,
                    "model_id" => $modelId,
                    "reason_id" => !empty($rejection_id[$key]) ? $rejection_id[$key] : 0,
                    "station_master_id" => !empty($station_master_id[$key]) ? $station_master_id[$key] : 0,
                    "sku_quantity" => !empty($sku_quantity[$key]) ? $sku_quantity[$key] : 0,
                    "rejection_quantity" => !empty($rejection_quantity[$key]) ? $rejection_quantity[$key] : 0,
                    "rejection_weight" => !empty($rejection_weight[$key]) ? $rejection_weight[$key] : 0,
                    "reason_date" => $reason_date,
                    "reason_hour" => $reason_hour,
                    "reason_type" => "rejection",
                    "remark" => !empty($rejection_remark[$key]) ? $rejection_remark[$key] : "",
                    "updated_at" => CURRENT_DATETIME,
                );
                if(!empty($id[$key]) && $id[$key] > 0){
                    $this->Sitefunction->updateData("tbl_up_down_time_reason","id",$id[$key],$dataArray);
                    $this->session->set_flashdata('success', 'Updated succesfully.');                    
                }else{
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("tbl_up_down_time_reason",$dataArray);
                    $this->session->set_flashdata('success', 'Inserted succesfully.');
                }
            }
        }else{
            $this->session->set_flashdata('error', 'please complete all fields.');
        }
        $url = site_url('admin/iot/hourly/production/report').'?fromdate='.$filter_date.'&resource_id='.$resource_id.'&shift_id='.$shift_id.'&tag_id='.$tag_id;
        redirect($url,'refresh');
    }
    
    /*
    * Nilesh 21/04/2023
    * Goto Model Add Screen
    */
    public function addModel(){
        $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol
        /*
        * get model id form get paramete to edit data
        */
        $mould_id = $this->input->get('mould_id');
        if(!empty($mould_id) && $mould_id > 0){
            $this->data['edit_data'] = $this->Sitefunction->getIdWiseData("tbl_mould_planning","mould_id",$mould_id);
        }
        /*
        * get company wise model list 
        */
        $this->data['resource_list'] = $this->SitefunctionIot->get_data_by_id("locations","company_id",$this->company_id,"location_id,location_name",array("compatibility_status"=>"1","deleted_at"=>"0000-00-00 00:00:00","planning_required_status"=>1));
        // echo $this->db->last_query();exit();
        // echo "<pre>";print_r($this->data['resource_list']);exit();
        // $this->data['mould_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_mould_planning","company_id",$this->company_id);
        $this->data['active_tab'] = "add_model";
        $this->load->view("reason_master/model/model_add",$this->data);
    }
    // @Nilesh @14/02/2024 model list filter 
    public function reportModelFilter(){
        $postData = $this->input->post();

        ## Read value
        // $fromdate_post = explode('/', $postData['mindate']);
        // $todate_post = explode('/', $postData['maxdate']);
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length']; // Rows display per page
        $columnIndex = $postData['order'][0]['column']; // Column index
        $columnName = $postData['columns'][$columnIndex]['data']; // Column name
        $searchValue = $postData['search']['value']; // Search value 


        // $fromdate = $fromdate_post[2] . '-' . $fromdate_post[0] . '-' . $fromdate_post[1];
        // $todate = $todate_post[2] . '-' . $todate_post[0] . '-' . $todate_post[1];
        $arg_total = array("company_id" => $this->company_id, "searchValue" => $searchValue, "is_total" => 1);

        $totalRecords = $this->ReasonMasterModel->getReportModelListFilter($arg_total);

        $arg = array("company_id" => $this->company_id, "searchValue" => $searchValue, "is_limit" => 1, "rowperpage" => $rowperpage, "start" => $start, "user_role" => $this->user_role);
        $records = $this->ReasonMasterModel->getReportModelListFilter($arg);

        $arg['is_limit'] = 0;
        $arg['is_total'] = 1;
        $totalRecordsWithFilter = $this->ReasonMasterModel->getReportModelListFilter($arg);

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter,
            "aaData" => $records
        );
        // echo "<pre>";print_r($response);exit();
        echo json_encode($response);
    }
    /*@Nilesh @24/01/2024 */
    /*model qr code pdf generate*/
    public function modelQRPDF(){
        $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol
        $mould_ids = $this->input->get("mould_ids");
        $off_set = $this->input->get("offset");
        $limit = $this->input->get("limit");
        $this->data['mould_list'] = $this->ReasonMasterModel->get_model_qr_data($this->company_id,$limit,$off_set,$mould_ids);
        // echo $this->db->last_query();
        $this->load->view("reason_master/model/model_qr_code_pdf",$this->data);
    }
    /*end*/
    
    /*@Nilesh @12/12/2023*/
    public function modelBulkUpload(){
        // $this->UrlAccessModel->canAcessSettings([2,5,7]); //@mitesh@14112024#brokenaccesscontrol
        $location_id = $this->input->get("location_id");
        $this->load->view("reason_master/model/bulk_upload",array("location_id"=>$location_id ?? "", "active_twin"=>"machine"));
    }
    public function modelBulkUploadNew(){
        $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol
        $this->load->view("reason_master/model/bulk_upload_new");
    }


    /*check string or numeric value */
    public function isNumeric($value) {
       return is_numeric($value);
    }

    /*upload Model CSV*/
    public function uploadModelCSV(){
        $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol
        if(!$_FILES['model_csv']['size'] > 0){
            $this->session->set_flashdata('error', 'Please upload file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $ext = pathinfo($_FILES['model_csv']['name'], PATHINFO_EXTENSION);

        if($ext != 'csv'){
            $this->session->set_flashdata('error', 'Please upload csv file.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        $file = $_FILES['model_csv']['tmp_name'];
        $error = "Insert Error.";
        if(($handle = fopen($file, 'r')) !== FALSE) {
            set_time_limit(0);
            $row = 0;
            while(($data = fgetcsv($handle, 1000, ',')) !== FALSE) {
                $row++;
                if($row>1){
                    $mould_name = trim(addslashes($data[0])); // Model/Product/SKU name
                    // $mould_name = trim($data[0]);
                    $mould_name = mb_convert_encoding($mould_name, 'UTF-8', 'UTF-8, ISO-8859-1, Latin1');
                    $resource_id = addslashes($data[1]); // Resource multiple 
                    $sap_code = addslashes($data[2]); //FG/SAP Code
                    $no_of_cavities = addslashes($data[3]); //Multiplier
                    $active_cavities = addslashes($data[4]); // Active Multiplier
                    $cavity_weight = addslashes($data[5]); // Cavity Weight (In Gram)
                    $energy_multipler = addslashes($data[6]); // Energy Multiplier
                    $ideal_cycle_time = addslashes($data[7]); // Ideal Cycle Time(in ml Sec.)1Sec=1000mlSec
                    // $ict_frequency = addslashes($data[8]);
                    if(empty($resource_id) || !$mould_name){
                        $error = "Resources and module names are required!";
                        continue;
                    }

                    $resources_arr = explode("##", $resource_id);
                    $model_data = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_name",$mould_name,"*",array("company_id"=>$this->company_id,"deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
                    
                    $old_machine_ids = array();
                    $model_id = 0;
                    if(!empty($model_data)){
                        $old_machine_ids = !empty($model_data->resource_ids) ? explode(",",$model_data->resource_ids) : array();
                        $model_id = $model_data->mould_id ?? 0;
                    }
                    $new_array_ids =  array_unique(array_merge($resources_arr , $old_machine_ids));
                    $resource_res = array_filter($new_array_ids, array($this,'isNumeric'));
                    $resource_ids = !empty($resource_res) ? implode(",", $resource_res) : "";
                   
                    // echo "<pre>";print_r($resource_ids);exit;
                    $machine_ids = $this->SitefunctionIot->check_machine_planning_status($resource_ids);
                    if(!$machine_ids || $machine_ids == ''){
                        // echo $machine_ids;
                        // echo $this->db->last_query();exit;
                        // $error .= " Invalid Resource id data <br />";
                        $error .= "Resource Planning Status Disabled Needs to be activated first to add a Model!";
                        continue;
                    }

                  /*  $checkModelExists = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_name",$mould_name,"*",array("resource_ids"=>$resource_ids,"deleted_at"=>"0000-00-00 00:00:00"));

                    if(!empty($checkModelExists[0])){
                        $this->session->set_flashdata('error', 'Model '.$mould_name.' already exists!');
                        continue;
                    }*/

                    $ict_frequency = $ideal_cycle_time > 0 ? round($ideal_cycle_time / 60000 ,2) : 1;
                    
                    $dataArray = array(
                        "company_id" => $this->company_id,
                        "resource_ids" => $machine_ids,
                        "mould_name" => $mould_name,
                        "sap_code" => $sap_code ?? '',
                        "no_of_cavities" => !empty($no_of_cavities) && $no_of_cavities > 0 ? $no_of_cavities : 1,
                        "active_cavities" => !empty($active_cavities) && $active_cavities > 0 ? $active_cavities : 1,
                        "cavity_weight" => !empty($cavity_weight) && $cavity_weight >= 0 ? $cavity_weight : 0,
                        "energy_multipler" => !empty($energy_multipler) && $energy_multipler >= 0 ? $energy_multipler : 0,
                        "ideal_cycle_time" => !empty($ideal_cycle_time) && $ideal_cycle_time >= 0 ? $ideal_cycle_time : 0,
                        "ict_frequency" => $ict_frequency >= 1 ? $ict_frequency : 1,
                        "updated_at" => CURRENT_DATETIME,
                    );
                    
                    if(!empty($model_id) && $model_id > 0){
                        $this->Sitefunction->updateData("tbl_mould_planning","mould_id",$model_id,$dataArray);
                    }else{
                        $dataArray['created_at'] = CURRENT_DATETIME;
                        $model_id = $this->Sitefunction->insertData("tbl_mould_planning",$dataArray);
                        $qrcode_image = $this->generateModelQRCode($model_id, $dataArray);
                        $update_qr = array("model_qrcode"=>$qrcode_image);
                        $this->Sitefunction->updateData("tbl_mould_planning","mould_id",$model_id,$update_qr);
                    }
                }
            }
            fclose($handle);
        }
        if(!$model_id){
            $this->session->set_flashdata('error', $error);
        }
        if($model_id){
            $this->session->set_flashdata('success', 'Model inserted successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        redirect($_SERVER['HTTP_REFERER']);
    }
    /*end*/
    /*
    * store model list 
    */
    public function model_store(){
        $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol
        /*
        * get list of model parameter
        */
        $mould_name = $this->input->post("mould_name");
        $nameCheck = $this->trimTextList($mould_name, 'Model name');
        if ($nameCheck['error'] !== '') {
            $this->session->set_flashdata('error', $nameCheck['error']);
            redirect('admin/model/add', 'refresh');
            return;
        }
        $mould_name = $nameCheck['values'];
        $no_of_cavities = $this->input->post("no_of_cavities");
        $active_cavities = $this->input->post("active_cavities");
        $ideal_cycle_time = $this->input->post("ideal_cycle_time");
        $ict_frequency = $this->input->post("ict_frequency");
        $cavity_weight = $this->input->post("cavity_weight");
        $energy_multipler = $this->input->post("energy_multipler");
        $sap_code = $this->input->post("sap_code");
        $sapCheck = $this->trimTextList($sap_code, 'FG/SAP code');
        if ($sapCheck['error'] !== '') {
            $this->session->set_flashdata('error', $sapCheck['error']);
            redirect('admin/model/add', 'refresh');
            return;
        }
        $sap_code = $sapCheck['values'];
        $resource_id = $this->input->post("resource_id");
        $model_qrcode = $this->input->post("model_qrcode");
        $id = $this->input->post('id');
        // echo "<pre>";print_r($this->input->post());exit();
        if(!empty($mould_name[0])){
            foreach ($mould_name as $key => $name) {
                $model_id_new = 0;
                $resources_arr = (!empty($resource_id[$key]) && is_array($resource_id[$key])) ? $resource_id[$key] : [];
                if(!empty($id[$key]) && $id[$key] > 0){
                    $model_id_new = !empty($id[$key]) ? $id[$key] : 0;
                    $resource_ids = !empty($resources_arr) ? implode(",", $resources_arr) : "";
                }else{
                    $model_data = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_name",$name,"*",array("company_id"=>$this->company_id,"deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
                    $old_machine_ids = [];
                    $model_id = 0;
                    if(!empty($model_data)){
                        $old_machine_ids = !empty($model_data->resource_ids) ? explode(",",$model_data->resource_ids) : [];
                        $model_id_new = !empty($id[$key]) && $id[$key] == $model_data->mould_id ? $id[$key] : $model_data->mould_id;
                    }
                    $new_array_ids =  array_unique(array_merge($resources_arr , $old_machine_ids));
                    $resource_res = array_filter($new_array_ids, array($this,'isNumeric'));
                    $resource_ids = !empty($resource_res) ? implode(",", $resource_res) : "";
                }
                /*$resource_ids = "";
                if(!empty($resource_id[$key])){
                    $resource_ids = !empty($resource_id[$key]) ? implode(",", $resource_id[$key]) : "";
                }
                if(empty($resource_ids) || !$name){
                    $error = "Resources and module names are required!";
                    continue;
                }
                if(count($resource_id[$key]) == 1){
                    $cond = array("id"=>$id[$key],"name"=>$name,"resource_id"=>$resource_ids);
                    $checkModelExists = $this->SitefunctionIot->checkModel($cond);
                }else{
                    $coud = !empty($id[$key]) ? array("mould_id != "=>$id[$key]) : array();
                    $coud['resource_ids'] = $resource_ids;
                    $coud['deleted_at'] = "0000-00-00 00:00:00";
                    $checkModelExists = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_name",$name,"*",$coud)[0] ?? "";
                }
                if(!empty($checkModelExists)){
                    $this->session->set_flashdata('error', 'Model '.$name.' already exists!');
                    continue;
                }*/

                $ideal_cycle_time_val = !empty($ideal_cycle_time[$key]) ? $ideal_cycle_time[$key] : 0;
                $ict_frequency = $ideal_cycle_time_val > 0 ? round($ideal_cycle_time_val / 60000 ,2) : 1;
                // echo $ict_frequency;exit;
                $dataArray = array(
                    "company_id" => $this->company_id,
                    "resource_ids" => $resource_ids,
                    "mould_name" => $name,
                    "sap_code" => $sap_code[$key] ?? '',
                    "no_of_cavities" => !empty($no_of_cavities[$key]) ? $no_of_cavities[$key] : 0,
                    "active_cavities" => !empty($active_cavities[$key]) ? $active_cavities[$key] : 0,
                    "cavity_weight" => !empty($cavity_weight[$key]) ? $cavity_weight[$key] : 0,
                    "energy_multipler" => !empty($energy_multipler[$key]) ? $energy_multipler[$key] : 0,
                    "ideal_cycle_time" => !empty($ideal_cycle_time[$key]) ? $ideal_cycle_time[$key] : 0,
                    "ict_frequency" => ($ict_frequency > 1 ? $ict_frequency : 1),
                    // "ict_frequency" => !empty($ict_frequency[$key]) ? $ict_frequency[$key] : 0,
                    "updated_at" => CURRENT_DATETIME,
                );
                /*
                * check model image 
                */
                if(isset($_FILES['model_image']) && $_FILES['model_image']['name'][$key]){
                    //vipin@19062023
                    $valid_img = $this->Sitefunction->uploadFileExtensionValidity($_FILES['model_image']['name'][$key],'image');
                    if($valid_img){
                        $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."model_image/";
                        $tmp = $_FILES['model_image']['tmp_name'][$key];
                        $file = $_FILES['model_image']['name'][$key];
                        $ext = explode(".",$file);
                        $curr_time = strtotime(CURRENT_DATETIME);
                        $imagename = $curr_time . random_int(10, 50) . "." . $ext[1];
                        $movefilename = $upload_path.$imagename;
                        $array_cmd = array("pathInfo"=>$upload_path);
                        $this->Sitefunction->createDirectoryMultiple($array_cmd);
                        if(move_uploaded_file($tmp, $movefilename))
                        {
                            $dataArray['model_image'] = $imagename;
                        }
                    }
                }
                // edit id then edit existing model
                if(!empty($model_id_new) && $model_id_new > 0){
                    if($model_qrcode[$key] == '' || $model_qrcode[$key] == NULL){
                        $dataArray['model_qrcode'] = $this->generateModelQRCode($model_id_new, $dataArray);
                    }
                    $this->Sitefunction->updateData("tbl_mould_planning","mould_id",$model_id_new,$dataArray);
                    $this->session->set_flashdata('success', 'Updated succesfully.');                    
                }else{
                    // insert fresh model
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    // echo "<pre>";print_r($dataArray);exit;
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
        $url = site_url('admin/model/add');
        redirect($url,'refresh');
        // redirect($_SERVER['HTTP_REFERER'],'refresh'); 
    }
    /*@Nilesh @04/12/2023 Qr Code generate for model*/
    function generateModelQRCode($model_id, $data_array)
    {
        /* QR Code*/
        $imagedir = QR_CODE_PATH."models/";
        if (!file_exists($imagedir)) {
            mkdir($imagedir, DIR_WRITE_MODE, true);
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
        // echo $codeContents;exit;
        $data['codeContents'] = json_encode($codeContents);
        // $data['codeContents'] = $codeContents;
        $data['image_name'] = $image_name;
        $data['imagedir'] = $imagedir;
        $image_name = $this->Sitefunction->generateQRcode($data);
        
        return $image_name;
        /* End*/
    }
    /*end*/

    public function sapQrCodeGenerate($model_id){

        if(!$model_id){
            $this->session->set_flashdata('error', 'Model Id does not found!');
            redirect($_SERVER['HTTP_REFERER'],'refresh'); 
        }

        $model_sap_code = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$model_id,"sap_code",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row")->sap_code ?? "";

        if($model_sap_code != ''){
            /* QR Code*/
            $imagedir = QR_CODE_PATH."models/";
            if (!file_exists($imagedir)) {
                mkdir($imagedir, DIR_WRITE_MODE, true);
            }
            $image_name = "model_sap_qr_".$model_id .".png";
            $codeContents = $model_sap_code;
            $data['codeContents'] = $codeContents;
            $data['image_name'] = $image_name;
            $data['imagedir'] = $imagedir;
            $image_name = $this->Sitefunction->generateQRcode($data);

            $update_qr = array("sap_code_qrcode"=>$image_name);
            $this->Sitefunction->updateData("tbl_mould_planning","mould_id",$model_id,$update_qr);
            $this->session->set_flashdata('success', 'Sap Qrcode updated succesfully.');
        }else{
            $this->session->set_flashdata('error', 'Model SAP Code does not found!');
        }
        redirect($_SERVER['HTTP_REFERER'],'refresh'); 
        // echo"<pre>";print_r($model_data);
    }


    /*
    * Nilesh 21/04/2023
    * interlock model mapping 
    * 
    */
    public function interLockMapping(){
        $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol
        /*
        * get model mapping id form get paramete to edit data
        */
        $id = $this->input->get('id');
        if(!empty($id) && $id > 0){
            $this->data['edit_data'] = $this->SitefunctionIot->get_data_by_id("tbl_model_mapping","id",$id)[0];
        }
        $this->data['location_list'] = $this->SitefunctionIot->get_data_by_id("locations","company_id",$this->company_id,"location_id,location_name",array("compatibility_status"=>"1","deleted_at"=>"0000-00-00 00:00:00"));
        // $this->data['model_list'] = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","company_id",$this->company_id,"mould_id,mould_name",array("deleted_at"=>"0000-00-00 00:00:00"));
        $this->data['mapping_list'] = $this->SitefunctionIot->get_data_by_id("tbl_model_mapping","company_id",$this->company_id);

        $this->data['active_tab'] = "inter_lock_map";
        $this->load->view("reason_master/model/model_mapping",$this->data);
    }
    /*
    * Nilesh Work End
    */

    /*
    * Nilesh 21/04/2023
    * interlock model mapping store 
    */
    public function modelMappingStore(){
        // $this->UrlAccessModel->canAcessSettings([2,5,7]); //@mitesh@14112024#brokenaccesscontrol
        // get list of post parameter 

        // echo "<pre>"; print_r($this->input->post());exit;
        $model_id = $this->input->post("model_id");
        $part_no = $this->input->post("part_no");
        $location_id = $this->input->post("location_id");
        $model_name = $this->input->post("model_name");
        $id = $this->input->post('id');
        $nameCheck = $this->trimTextList($model_name, 'Model name');
        if ($nameCheck['error'] !== '') {
            $this->session->set_flashdata('error', $nameCheck['error']);
            redirect('admin/model/interlock-mapping', 'refresh');
            return;
        }
        $model_name = $nameCheck['values'];
        $partCheck = $this->trimTextList($part_no, 'Part No.');
        if ($partCheck['error'] !== '') {
            $this->session->set_flashdata('error', $partCheck['error']);
            redirect('admin/model/interlock-mapping', 'refresh');
            return;
        }
        $part_no = $partCheck['values'];
        $duplicateMessage = $this->mappingBatchDuplicateMessage($model_name, $part_no, $location_id, $id);
        if ($duplicateMessage !== '') {
            $this->session->set_flashdata('error', $duplicateMessage);
            redirect('admin/model/interlock-mapping', 'refresh');
            return;
        }

        if(!empty($model_name) && !empty($location_id)){
            // get one by one row data and insert
            foreach ($model_name as $key => $name) {
                $dataArray = array(
                    "company_id" => $this->company_id,
                    "location_id" => $location_id[$key] ?? '',
                    "model_name" => $name,
                    "part_no" => $part_no[$key],
                    "updated_at" => CURRENT_DATETIME,
                );
                // edit id then edit existing model mapping
                if(!empty($id[$key]) && $id[$key] > 0){
                    $this->SitefunctionIot->updateData("tbl_model_mapping","id",$id[$key],$dataArray);
                    $this->session->set_flashdata('success', 'Updated succesfully.');         
                    // redirect('admin/model/interlock-mapping','refresh');           
                }else{
                    // insert fresh model mapping
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->SitefunctionIot->insertData("tbl_model_mapping",$dataArray);
                    $this->session->set_flashdata('success', 'Inserted succesfully.');
                }
            }
        }else{
            $this->session->set_flashdata('error', 'please complete all fields.');
        }
        redirect($_SERVER['HTTP_REFERER'],'refresh');
    }
     /*
    * Nilesh 21/04/2023
    * interlock model mapping delete
    */
    public function delete_mapping($id){
        $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol
        if(!empty($id) && $id > 0){
            // delete from database 
            $this->SitefunctionIot->deleteData("tbl_model_mapping","id",$id);
            #ActivityLog-start @Nilesh@05112026 Settings > Master mapping delete
            $logData = [
                "action" => "delete",
                "table_name" => "tbl_model_mapping",
                "table_id" => $id,
                "log_type" => 'model_mapping_delete',
                "additional_data" => "Settings > Master - Interlock Mapping delete, id = " . $id,
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
            $this->session->set_flashdata('success', 'Deleted succesfully.');
        }
        redirect($_SERVER['HTTP_REFERER'],'refresh');
    }
    /*
    * Nilesh Work End
    */

    // @Nilesh@26062024##get module wise resource list 
    public function getLocationList(){
        $module_id = $this->input->get("module_id");
        $location_list = $this->ModuleModel->getModuleResourceList($module_id,$this->company_id);
        // echo $this->db->last_query();
        if(!empty($location_list)){
            echo json_encode($location_list);
        }else{
            echo json_encode("");
        }
    }

    // @Nilesh@16082024 ##- model status update 
    public function modelStatusChange(){
        $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol
        $status = $this->input->post("status");
        $id = $this->input->post("id");
        $statusType = ($status == 'Enable') ? 1 : 0;
        if($id){
            $statusData = array("model_status"=>$statusType);
            $this->Sitefunction->updateData("tbl_mould_planning","mould_id",$id,$statusData);
            //@maulik@12092024#ModelStatusChange- Button BOT on model status change
            $this->load->model("v3/BotModel");
            $btnlocationID = 15;
            $findBot = $this->Sitefunction->fetchData("modules_url",["company_id"=>$this->company_id,"button_url_type"=>'3',"is_button_location"=>$btnlocationID])[0] ?? false;
            if($findBot):
                $argb = array("param_id"=>$id,"audit_date"=>CURRENT_DATETIME,"id"=>$findBot->modules_url_id);
                $this->BotModel->dynamicButtonBotApi($argb);
            endif;
            //End
        }
    }

    // @Nilesh@22012025##-downtime reason bulk upload function
    public function reasonMasterCSV(){
        $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol
        // check user logged in
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            $this->load->view("reason_master/rejection_reason_csv",$this->data);
        } else {
            redirect("login", 'refresh');
        }
    }
    // end

    // @Nilesh@22012025##-rejection reason csv store
    public function rejectionReasonInsertCSV()
    {
         $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol
        // validate files required
        if (!$_FILES['user_csv']['size'] > 0) {
            $this->session->set_flashdata('error', 'Please upload file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        // check file extension validation
        $ext = pathinfo($_FILES['user_csv']['name'], PATHINFO_EXTENSION);

        if ($ext != 'csv') {
            $this->session->set_flashdata('error', 'Please upload csv file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $file = $_FILES['user_csv']['tmp_name'];
        $handle = fopen($file, "r");

        $url = $_SERVER['HTTP_REFERER'];

        $hasValidData = false; // Flag to track if any valid data row exists

        $header = fgetcsv($handle, 1000, ",");

        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            // echo '<pre>';print_r($data);exit;

            $rejection_reason = addslashes($data[0]) ?? '';
            $module_id = addslashes($data[1]) ?? '';
            $resource_id = addslashes($data[2]) ?? '';
            $planned_reason = addslashes($data[3]) ?? '';

            if (!$rejection_reason || !$module_id || !$resource_id) {
                continue;
            }

            $hasValidData = true; // Mark that at least one valid row exists

            $ids = str_replace("##", ",", $resource_id);

            $resource_ids = $this->db->query("SELECT GROUP_CONCAT(location_id) AS location_id FROM locations WHERE location_status = 1 AND company_id = ".$this->company_id." AND planning_required_status = 1 AND compatibility_status = '1' AND location_id IN(".$ids.") AND deleted_at = '0000-00-00 00:00:00'")->row()->location_id ?? "";

            if(empty($resource_ids) && !$resource_ids){
                $this->session->set_flashdata('error', 'Resource Planning Status Disabled Needs to be activated first to add a rejection reason!');
                continue;
            }

            $dataArray = array(
                "company_id" => $this->company_id,
                "user_id" => $this->user_id,
                "module_id" => $module_id,
                "reason" => !empty($rejection_reason) ? $rejection_reason : '',
                "resource_ids" => $resource_ids,
                "reason_type" => "rejection",
                "planned_reason" => isset($planned_reason) && $planned_reason == 1 ? 1 : 0,
                "updated_at" => CURRENT_DATETIME,
                "created_at" => CURRENT_DATETIME
            );
            
            $this->Sitefunction->insertData("tbl_reason_master",$dataArray);
            $this->session->set_flashdata('success', 'Rejection Reasons added successfully');
            $url = "admin/reason/master";
        }
        fclose($handle);

        // Check if no valid data rows were found
        if (!$hasValidData) {
            $this->session->set_flashdata('error', 'CSV file contains only headers. Please add data before uploading.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        redirect($url,'refresh');
    }
    // end

    // @Nilesh@23012025##- downtime reason csv upload
    public function addDowntimeCSV(){
        $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol
        // check user logged in
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            $this->load->view("reason_master/downtime_reason_csv",$this->data);
        } else {
            redirect("login", 'refresh');
        }
    }
    // end
    // @Nilesh@22012025##-rejection reason csv store
    public function downtimeReasonInsertCSV()
    {
         $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol
        // validate files required
        if (!$_FILES['user_csv']['size'] > 0) {
            $this->session->set_flashdata('error', 'Please upload file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        // check file extension validation
        $ext = pathinfo($_FILES['user_csv']['name'], PATHINFO_EXTENSION);

        if ($ext != 'csv') {
            $this->session->set_flashdata('error', 'Please upload csv file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $file = $_FILES['user_csv']['tmp_name'];
        $handle = fopen($file, "r");

        $url = $_SERVER['HTTP_REFERER'];

        $header = fgetcsv($handle, 1000, ",");

        $hasValidData = false; // Flag to track if any valid data row exists


        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            // echo '<pre>';print_r($data);exit;

            $rejection_reason = addslashes($data[0]) ?? '';
            $module_id = addslashes($data[1]) ?? '';
            $resource_id = addslashes($data[2]) ?? '';
            $planned_reason = addslashes($data[3]) ?? '';

            if (!$rejection_reason || !$module_id || !$resource_id) {
                continue;
            }

            $hasValidData = true; // Mark that at least one valid row exists

            // echo "<pre>";print_r($resource_id);exit;
            // $resource_ids = explode('##', $resource_id);

            $ids = str_replace("##", ",", $resource_id);

            $resource_ids = $this->db->query("SELECT GROUP_CONCAT(location_id) AS location_id FROM locations WHERE location_status = 1 AND company_id = ".$this->company_id." AND planning_required_status = 1 AND compatibility_status = '1' AND location_id IN(".$ids.") AND deleted_at = '0000-00-00 00:00:00'")->row()->location_id ?? "";

            if(empty($resource_ids) && !$resource_ids){
                $this->session->set_flashdata('error', 'Resource Planning Status Disabled Needs to be activated first to add a Downtime reason!');
                continue;
            }



            $dataArray = array(
                "company_id" => $this->company_id,
                "user_id" => $this->user_id,
                "module_id" => $module_id,
                "reason" => !empty($rejection_reason) ? $rejection_reason : '',
                "resource_ids" => $resource_ids,
                "reason_type" => "downtime",
                "planned_reason" => isset($planned_reason) && $planned_reason == 1 ? 1 : 0,
                "updated_at" => CURRENT_DATETIME,
                "created_at" => CURRENT_DATETIME
            );
            
            $this->Sitefunction->insertData("tbl_reason_master",$dataArray);
            $this->session->set_flashdata('success', 'Downtime Reasons added successfully');
            $url = "admin/reason/master/downtime/reason/add";
        }
        fclose($handle);

        // Check if no valid data rows were found
        if (!$hasValidData) {
            $this->session->set_flashdata('error', 'CSV file contains only headers. Please add data before uploading.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        redirect($url,'refresh');
    }
    // end
    // @Nilesh@04032025##-delete multiple model 
    public function deleteMultiModel(){
        $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol
        $mould_id = $this->input->get("mould_id");
        if(!empty($mould_id)){
            $array_mould_ids = explode(",",$mould_id);
            $deleted_at = array("deleted_at"=>CURRENT_DATETIME);
            $this->db->where_in('mould_id', array_filter($array_mould_ids)); // List of machine_ids to update
            $this->db->update('tbl_mould_planning', ['deleted_at' => CURRENT_DATETIME]);
            foreach (array_filter($array_mould_ids) as $deletedMouldId) {
                #ActivityLog-start @Nilesh@05112026 Settings > Master model delete
                $logData = [
                    "action" => "delete",
                    "table_name" => "tbl_mould_planning",
                    "table_id" => $deletedMouldId,
                    "log_type" => 'model_planning_delete',
                    "additional_data" => "Settings > Master - Model Planning delete, mould_id = " . $deletedMouldId,
                    "existing_entry" => null
                ];
                $this->ActivityLogModel->log_activity($logData);
                #ActivityLog-end
            }
            $this->session->set_flashdata('success', 'Deleted succesfully.');
            // $this->Sitefunction->deleteData("tbl_mould_planning","mould_id",$id);
        }
        redirect($_SERVER['HTTP_REFERER'],'refresh');
    }
    // end

      // @Nilesh@04032025##-delete multiple model 
    public function deleteMultiReason(){
        $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol
        $reason_id = $this->input->get("reason_id");
        if(!empty($reason_id)){
            $array_reason_ids = explode(",",$reason_id);
            $deleted_at = array("deleted_at"=>CURRENT_DATETIME);
            $this->db->where_in('id', array_filter($array_reason_ids)); // List of machine_ids to update
            $this->db->update('tbl_reason_master', ['deleted_at' => CURRENT_DATETIME]);
            foreach (array_filter($array_reason_ids) as $deletedReasonId) {
                #ActivityLog-start @Nilesh@05112026 Settings > Master reason delete
                $logData = [
                    "action" => "delete",
                    "table_name" => "tbl_reason_master",
                    "table_id" => $deletedReasonId,
                    "log_type" => 'reason_master_delete',
                    "additional_data" => "Settings > Master - Rejection/Downtime Reason delete, id = " . $deletedReasonId,
                    "existing_entry" => null
                ];
                $this->ActivityLogModel->log_activity($logData);
                #ActivityLog-end
            }
            $this->session->set_flashdata('success', 'Deleted succesfully.');
            // $this->Sitefunction->deleteData("tbl_mould_planning","mould_id",$id);
        }
        redirect($_SERVER['HTTP_REFERER'],'refresh');
    }

    // @Nilesh@280325##-sub reason add/show 
    public function subReasonAdd($reason_id){
        $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol
        if($reason_id){
            $id = $this->input->get('id');
            $this->data['reason_master'] = $this->SitefunctionIot->get_data_by_id("tbl_reason_master","id",$reason_id)[0];
            $this->data['reason_id'] = $reason_id;
            $this->data['sub_reason'] = $this->ThingsConnectModel->get_sub_reasons($reason_id);
            if(!empty($id) && $id > 0){
                $this->data['edit_data'] = $this->SitefunctionIot->get_data_by_id("tbl_sub_reason","id",$id)[0];
                // echo "<pre>";print_r($this->data);exit;
            }
            $this->data['id'] = $id;
            $this->load->view("reason_master/sub_reason_add",$this->data);
            
            
        }else{
            redirect($_SERVER['HTTP_REFERER'],'refresh');
        }
    }

    // @Nilesh@280325 Sub Reason store 
    public function subReasonStore(){
        $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol
        $id = $this->input->post("id");
        $reason_name = $this->input->post("reason_name");
        $reason_id = $this->input->post("reason_id");
      
        if(!empty(reason_id) && !empty($reason_name) && count($reason_name) > 0){
            foreach ($reason_name as $key => $reason) {

                // @Nilesh@180425##-sub reason already exists check added
                $arg_array = array("table"=>"tbl_sub_reason","fieldname"=>"reason_id","id"=>$reason_id,"fieldname2"=>"reason_name","id2"=>$reason,"fieldnotequal"=>"id","fieldnotid"=>$id[$key]);
                $checkAlready = $this->SitefunctionIot->checkAlreadyExitsName($arg_array);

                if(!empty($checkAlready)){
                    $error = "<strong>". $reason."</strong> sub reason already exists. Please enter a unique value.";
                    $this->session->set_flashdata('error', $error);
                    continue;
                }
                // end

                $dataArray = array(
                    "reason_id" => $reason_id,
                    "reason_name" => $reason ?? "",
                    "updated_at" => CURRENT_DATETIME,
                );
                if(!empty($id[$key]) && $id[$key] > 0){
                    $this->SitefunctionIot->updateData("tbl_sub_reason","id",$id[$key],$dataArray);
                    $this->session->set_flashdata('success', 'Updated succesfully.');                    
                }else{
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->SitefunctionIot->insertData("tbl_sub_reason",$dataArray);
                    $this->session->set_flashdata('success', 'Inserted succesfully.');
                }
            }
        }else{
            $this->session->set_flashdata('error', 'please complete all fields.');
        }
        $url = site_url() . "admin/reason/master/downtime-sub-reason/add/".$reason_id;
        redirect($url,'refresh');
    }


    // @Nilesh@280325##delete sub reason 
    public function deletedSubReason(){
        $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol
        $id = $this->input->get('id');
        if(!empty($id) && $id > 0){
            $this->SitefunctionIot->deleteData("tbl_sub_reason","id",$id);
            #ActivityLog-start @Nilesh@05112026 Settings > Master sub reason delete
            $logData = [
                "action" => "delete",
                "table_name" => "tbl_sub_reason",
                "table_id" => $id,
                "log_type" => 'sub_reason_delete',
                "additional_data" => "Settings > Master - Downtime Sub Reason delete, id = " . $id,
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
            $this->session->set_flashdata('success', 'Deleted succesfully.');
        }
        redirect($_SERVER['HTTP_REFERER'],'refresh');
    }

    #@mitesh@01122025#DepartmentSorting
    function sortDepartment()
    {
        $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol
        $this->data['result'] = $this->SitefunctionIot->get_data_by_id("tbl_department_master","company_id",$this->company_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"),'order_sequence','asc');
        $this->load->view("reason_master/department_sorting",$this->data);
    }

    function saveDepartmentSorting()
    {
        $this->UrlAccessModel->canAcessSettings([2,5,7]); //@Nilesh@27022026#brokenaccesscontrol
        $department = array_filter(is_array($_POST['department']) ? $_POST['department'] : []);
        $q = 1;
        foreach ($department as $key => $value) {
            $q = !$q ? $value['department'] : $q; //@kiran@21032025 - Bug : QA Server : User is unable to change sequence of cloned check sheet 
            $sql = $this->db->query(
                "UPDATE tbl_department_master SET order_sequence = ? WHERE id = ?",
                array((int) $q, (int) $value['department'])
            );
            $q++;
        }
    }

    private function trimTextList($values, $label)
    {
        if (!is_array($values)) {
            return array('error' => $label . ' cannot contain only spaces.', 'values' => array());
        }
        $clean = array();
        foreach ($values as $key => $value) {
            $trimmed = is_string($value) ? trim($value) : '';
            if ($trimmed === '') {
                return array('error' => $label . ' cannot contain only spaces.', 'values' => array());
            }
            $clean[$key] = $trimmed;
        }
        return array('error' => '', 'values' => $clean);
    }

    private function mappingBatchDuplicateMessage($modelNames, $partNumbers, $locationIds, $ids)
    {
        $seen = array();
        if (!is_array($modelNames)) {
            return '';
        }
        foreach ($modelNames as $key => $name) {
            $part = isset($partNumbers[$key]) ? (string) $partNumbers[$key] : '';
            $location = isset($locationIds[$key]) ? trim((string) $locationIds[$key]) : '';
            $currentId = (is_array($ids) && isset($ids[$key])) ? (int) $ids[$key] : 0;
            $signature = strtolower($name) . '|' . strtolower($part) . '|' . $location;
            if (isset($seen[$signature]) || $this->mappingAlreadyStored($name, $part, $location, $currentId)) {
                return 'This model, part number, and resource mapping already exists.';
            }
            $seen[$signature] = true;
        }
        return '';
    }

    private function mappingAlreadyStored($modelName, $partNo, $locationId, $currentId)
    {
        $this->db->from('tbl_model_mapping');
        $this->db->where('company_id', $this->company_id);
        $this->db->where('LOWER(model_name) =', strtolower($modelName));
        $this->db->where('LOWER(part_no) =', strtolower($partNo));
        $this->db->where('location_id', $locationId);
        if ($currentId > 0) {
            $this->db->where('id !=', $currentId);
        }
        return $this->db->get()->row() !== null;
    }
}