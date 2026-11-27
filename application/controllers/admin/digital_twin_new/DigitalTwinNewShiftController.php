<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class DigitalTwinNewShiftController extends CI_Controller {

    public function __construct(){
        parent::__construct();

        //@gunjan@10092024 - #vaptreport - Absence of Rate Limit on Shift Creation
        //$this->load->helper('ratelimit_helper');
        //limitRequests($this->input->ip_address());
        //@end

        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
    }
    
    /* ------------ shift ----------------*/

    public function digitalTwinShift(){

        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed
        $data['active_twin'] = 'shift';
        $this->load->view("digital_twin_new/shift/digital_twin_shift",$data);
    }
    public function shiftFilter(){

        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed

        $this->load->model('DigitalTwinModel');

        $postData = $this->input->post();

        ## Read value
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length']; // Rows display per page
        $columnIndex = $postData['order'][0]['column']; // Column index
        $columnName = $postData['columns'][$columnIndex]['data']; // Column name
        $searchValue = $postData['search']['value']; // Search value

        $arg_total = array("company_id"=>$this->company_id,"user_role"=>$this->user_role,"is_total"=>1);
        $totalRecords = $this->DigitalTwinModel->shiftListDigitalTwinNew($arg_total);
        
        $arg = array("company_id"=>$this->company_id,"searchValue"=>$searchValue,"is_limit"=>1,"rowperpage"=>$rowperpage,"start"=>$start,"user_role"=>$this->user_role);
        $records = $this->DigitalTwinModel->shiftListDigitalTwinNew($arg);

        $arg['is_limit'] = 0;
        $arg['is_total'] = 1;
        $totalRecordsWithFilter = $this->DigitalTwinModel->shiftListDigitalTwinNew($arg);

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter,
            "aaData" => $records
        );
        echo json_encode($response);
    }
    public function shiftDelete($id){
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed

        if(!$id){
            redirect_back('admin/digital-twin-new/shift');
        }
        $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
        $this->Sitefunction->updateData("tbl_shift","shift_id",$id,$deleteUp);
        #ActivityLog-start @Nilesh@05112026 Digital Twin shift delete
        $logData = [
            "action" => "delete",
            "table_name" => "tbl_shift",
            "table_id" => $id,
            "log_type" => 'shift_delete',
            "additional_data" => "Digital Twin shift delete, shift_id = " . $id,
            "existing_entry" => null
        ];
        $this->ActivityLogModel->log_activity($logData);
        #ActivityLog-end

        //@maulik@mixpanel-11/11/2024
        $shiftDataData = $this->Sitefunction->fetchData("tbl_shift",array("shift_id"=>$id),"shift_name")[0]??"";
        
        $this->MixPanelModal->trackActivity(
            $this->user_id,
            'Admin - Shift deleted',
            array(
                // "Module ID" => $this->module_id,
                "Company ID" =>  $this->company_id,
                'Shift Id' => $id,
                'Shift Name' => $shiftDataData->shift_name
            )
        );

        $this->session->set_flashdata('success', 'Deleted Successfully.');
        $_GET['machine'] = 4;
        redirect_back('admin/digital-twin-new/shift');
    }
    public function shiftAddView(){
        $shift_id = $this->input->get('shift_id');
        $data = array();
        if($shift_id){
            $data['shift_edit'] = $this->Sitefunction->fetchData("tbl_shift",array("shift_id"=>$shift_id))[0] ?? "";
            // echo "<pre>";print_r($data['shift_edit']);exit();
        }
        $data['existing_shifts_json'] = json_encode($this->companyShiftWindows());
        $this->load->view("digital_twin_new/shift/shift_add_new",$data);
    }
    public function shiftInsert(){

        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed

        //@gunjan@10092024 - #vaptreport - Absence of Rate Limit on Shift Creation
        // Load the rate limit helper
        //$this->load->helper('ratelimit_helper');

        // Get the user's IP address
        //$ip_address = getIpAddress(); // Use your existing function or $_SERVER['REMOTE_ADDR']
    
        // Enforce rate limiting: max 3 requests every 5 minutes (300 seconds)
        //limitRequests($ip_address, 3, 300); 
        //@end

        $shift_name = $this->input->post("shift_name");
        $shift_name = is_string($shift_name) ? trim($shift_name) : '';
        //$shift_name = preg_replace('/[0-9+]/', '', $shift_name);
        $start_time = $this->input->post("start_time");
        $end_time = $this->input->post("end_time");
        $total_hours = $this->input->post("total_hours");
        $shift_id = $this->input->post("shift_id");
        $checkAll = $this->input->post("checkAll");
        $working_days = $this->input->post("working_days");
        $start_day_status = $this->input->post("start_day_status");
        $end_day_status = $this->input->post("end_day_status");
        $auto_population = $this->input->post("auto_population");
        $module_id = $this->input->post("module_id");
        $cleanDays = $this->allowedWorkingDays($working_days);
        // [Shiv shankar - 27 Nov 2026 - reject a shift name that already exists in any letter case]
        $duplicateName = $this->shiftNameDuplicateMessage($shift_name, $shift_id, $module_id);
        if ($duplicateName !== '') {
            echo json_encode(array("message" => $duplicateName, "status" => 0));
            die();
        }
        if (count($cleanDays) === 0) {
            echo json_encode(array("message" => "Select at least one working day.", "status" => 0));
            die();
        }
        if(!empty($shift_name) && !empty($start_time) && !empty($end_time)){
            if (strtotime((string) $start_time) === false || strtotime((string) $end_time) === false) {
                echo json_encode(array("message" => "Enter a valid start and end time.", "status" => 0));
                die();
            }
            $start_time = date('H:i:s',strtotime($start_time));
            $end_time = date('H:i:s',strtotime($end_time));
            $overlapMessage = $this->shiftOverlapMessage($start_time, $end_time, $start_day_status, $end_day_status, $cleanDays, $shift_id, $module_id);
            if ($overlapMessage !== '') {
                echo json_encode(array("message" => $overlapMessage, "status" => 0));
                die();
            }
            $dataArray = array(
                // "company_id" => $this->company_id,
                "shift_name" => $shift_name,
                "start_time" => $start_time,
                "start_day" => isset($start_day_status) && $start_day_status == "1" ? "1" : "0",
                "end_time" => $end_time,
                "end_day" => isset($end_day_status) && $end_day_status == "1" ? "1" : "0",
                "total_hours" => !empty($total_hours) ? $total_hours : 0,
                "all_days" => isset($checkAll) && $checkAll == "1" ? "1" : "0",
                "working_days" => implode(",", $cleanDays),
                "updated_at" => CURRENT_DATETIME,
            );
            if(isset($module_id) && !empty($module_id)){
                $dataArray['module_id'] = $module_id;
            }else{
                $dataArray['company_id'] = $this->company_id;
            }
            if (!empty($shift_id) && $shift_id > 0) {
                $this->Sitefunction->updateData("tbl_shift", "shift_id", $shift_id, $dataArray);
                //@maulik@mixpanel-13/11/2024
                $this->MixPanelModal->trackActivity(
                    $this->user_id,
                    'Admin - Shift Updated',
                    array(
                        "Company ID" =>  $this->company_id,
                        'Shift Id' => $shift_id,
                        'Shift Name' => $shift_name,
                    )
                );
                $this->session->set_flashdata('success', 'Shift Updated Successfully.');
            } else {
                $dataArray['created_at'] = CURRENT_DATETIME;
                $shift_id = $this->Sitefunction->insertData("tbl_shift",$dataArray);
                $this->session->set_flashdata('success', 'Shift inserted Successfully.'); 
            }
            if(isset($shift_id) && isset($auto_population) && $auto_population == "1"){
                $todate = date('Y-m-d');
                $shiftEnd = date("Y-m-d H:i:s", strtotime('+'.$total_hours.' hours', strtotime($todate.' '.$start_time)));
                $open_time = strtotime($todate.' '.$start_time);
                $close_time = strtotime($shiftEnd);
                for( $i = $open_time; $i < $close_time; $i += 3600) {
                    $tp_date = date("Y-m-d",$i);
                    $start_date = date('Y-m-d H:i:s',$i);
                    $end_hour_new = strtotime($start_date) + 60*60;
                    $hour_time = date('H',$i);
                    $st_start = date("H:i:s",$i);
                    if($end_hour_new >= $close_time){
                        $timestamp = strtotime($st_start) + 60*60;
                        $st_end = date('H:i:s',strtotime($end_time));
                        $to_time = strtotime($tp_date.' '.$st_end);
                        // $to_time = $close_time;
                    }else{
                        $timestamp = $end_hour_new;
                        if ((int) date('s', $i) !== 0) {
                            $timestamp -= 1;
                        }
                        $st_end = date("H:i:s", $timestamp);
                        $to_time = $timestamp;
                    }                   
                    $from_time = strtotime($start_date);
                    $minute_count = round(abs($to_time - $from_time) / 60);
                    $data_shift_hour = array(
                        "shift_id"=>$shift_id,
                        "shift_hours"=>$hour_time,
                        "hour_start_time"=> $st_start,
                        "hour_end_time"=> $st_end,
                        "remark" => "",
                        "npa_time" => 0,
                        "planned_time" => $minute_count,
                        "created_at" => CURRENT_DATETIME,
                        "updated_at" => CURRENT_DATETIME
                    );
                    $this->Sitefunction->insertData("tbl_shift_hours",$data_shift_hour);
                }

            }
        }else{
            echo json_encode(array("message"=>"Please complete all fields.","status"=>0));die();
        }
        echo json_encode(array("status"=>1));die();
    }
    public function shiftHourEditView(){
        $shift_id = $this->input->get("shift_id");
        if(!$shift_id){
            return;
        }
        $this->data['shift_id'] = $shift_id;
        $this->data['shift_data'] = $this->Sitefunction->getIdWiseData("tbl_shift","shift_id",$shift_id);
        $this->data['dataList'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift_hours","shift_id",$shift_id);

        // echo $this->db->last_query();
        $this->data['default_r'] = 1;
        $this->load->view("digital_twin_new/shift/shift_hour_edit_new", $this->data);
    }

    /* -------- End ------------ */

    public function checkNPAValidation(){
        $shift_starttime = $this->input->get('shift_starttime');
        $shift_endtime = $this->input->get('shift_endtime');
        $shift_npa_time = $this->input->get('npa_time');

        $today = date("Y-m-d");

        $shift_start = strtotime($today.' '.$shift_starttime);
        $shift_end = strtotime($today.' '.$shift_endtime);
        $npa_time = strtotime($today.' '.$shift_npa_time);

        if ($shift_start === false || $shift_end === false || $npa_time === false) {
            echo json_encode(array("status"=>"error"));
            return;
        }

        if ($shift_start > $shift_end) {
            $shift_end = strtotime('+1 day', $shift_end);
            if ($npa_time < $shift_start) {
                $npa_time = strtotime('+1 day', $npa_time);
            }
        }

        $status = ($npa_time >= $shift_start && $npa_time <= $shift_end) ? "success" : "error";
        echo json_encode(array("status"=>$status));
    }

    /*Module Wise Create Shift*/
    /*Nilesh Pandit*/
    public function shiftModuleWiseView($module_id){
        $shift_id = $this->input->get('shift_id');
        $data = array();
        if($shift_id){
            // $data['shift_edit'] = $this->Sitefunction->fetchData("tbl_shift",array("shift_id"=>$shift_id))[0] ?? "";
            // echo "<pre>";print_r($data['shift_edit']);exit();
        }
        $this->data['module_id'] = $module_id;
        $this->data['shift_list'] = $this->SitefunctionIot->get_data_by_id("tbl_shift","module_id",$module_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"));
        // echo "<pre>";print_r($this->data['shift_list']);exit();
         $this->data['active_module'] = 'module_controls';
        $this->load->view("digital_twin_new/shift/shift_list",$this->data);
    }
    public function updateShift(){
        $shift_id = $this->input->get('shift_id');
        $module_id = $this->input->get('module_id');
        $data = array();
        if($shift_id){
            $data['shift_edit'] = $this->Sitefunction->fetchData("tbl_shift",array("shift_id"=>$shift_id))[0] ?? "";
        }
        $data['module_id'] = $module_id;
        $this->load->view("digital_twin_new/shift/shift_add",$data);
    }
    public function shiftModuleStore(){
        echo "<pre>";print_r($this->input->post());
    }

    private function companyShiftWindows()
    {
        $rows = $this->db->select('shift_id, shift_name, start_time, end_time, start_day, end_day, working_days')
            ->from('tbl_shift')
            ->where('company_id', $this->company_id)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->get()
            ->result_array();
        return is_array($rows) ? $rows : array();
    }

    // [Shiv shankar - 27 Nov 2026 - same shift name in any letter case is a duplicate]
    private function shiftNameDuplicateMessage($shiftName, $shiftId, $moduleId)
    {
        $name = is_string($shiftName) ? trim($shiftName) : '';
        if ($name === '') {
            return '';
        }
        $key = function_exists('mb_strtolower') ? mb_strtolower($name, 'UTF-8') : strtolower($name);
        $this->db->from('tbl_shift');
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        if (!empty($moduleId)) {
            $this->db->where('module_id', $moduleId);
        } else {
            $this->db->where('company_id', $this->company_id);
        }
        if (!empty($shiftId)) {
            $this->db->where('shift_id !=', (int) $shiftId);
        }
        $this->db->where('LOWER(TRIM(shift_name)) =', $key);
        if ($this->db->get()->row() !== null) {
            return 'This shift name already exists.';
        }
        return '';
    }

    private function allowedWorkingDays($workingDays)
    {
        $allowed = array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday');
        $clean = array();
        if (!is_array($workingDays)) {
            return $clean;
        }
        foreach ($workingDays as $day) {
            if (is_string($day) && in_array($day, $allowed, true) && !in_array($day, $clean, true)) {
                $clean[] = $day;
            }
        }
        return $clean;
    }

    private function shiftDayList($workingDays)
    {
        if (!is_string($workingDays) || trim($workingDays) === '') {
            return array();
        }
        $days = array();
        foreach (explode(',', $workingDays) as $day) {
            $day = trim($day);
            if ($day !== '') {
                $days[] = $day;
            }
        }
        return $days;
    }

    private function shiftDaysOverlap($left, $right)
    {
        if (count($left) === 0 || count($right) === 0) {
            return true;
        }
        return count(array_intersect($left, $right)) > 0;
    }

    private function clockSeconds($time)
    {
        $stamp = strtotime((string) $time);
        if ($stamp === false) {
            return null;
        }
        return ((int) date('H', $stamp) * 3600) + ((int) date('i', $stamp) * 60) + (int) date('s', $stamp);
    }

    private function shiftRangeSeconds($startTime, $endTime, $startDay, $endDay)
    {
        $start = $this->clockSeconds($startTime);
        $end = $this->clockSeconds($endTime);
        if ($start === null || $end === null) {
            return null;
        }
        if ((string) $startDay === '1') {
            $start += 86400;
        }
        if ((string) $endDay === '1') {
            $end += 86400;
        }
        if ($end <= $start) {
            $end += 86400;
        }
        return array($start, $end);
    }

    private function rangesOverlap($startA, $endA, $startB, $endB)
    {
        return $startA < $endB && $startB < $endA;
    }

    private function shiftWindowsOverlap($left, $right)
    {
        return $this->rangesOverlap($left[0], $left[1], $right[0], $right[1])
            || $this->rangesOverlap($left[0], $left[1], $right[0] + 86400, $right[1] + 86400)
            || $this->rangesOverlap($left[0] + 86400, $left[1] + 86400, $right[0], $right[1]);
    }

    private function shiftOverlapMessage($startTime, $endTime, $startDay, $endDay, $days, $shiftId, $moduleId)
    {
        $nextRange = $this->shiftRangeSeconds($startTime, $endTime, $startDay, $endDay);
        if ($nextRange === null) {
            return 'Enter a valid start and end time.';
        }
        $this->db->select('shift_id, start_time, end_time, start_day, end_day, working_days');
        $this->db->from('tbl_shift');
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        if (!empty($moduleId)) {
            $this->db->where('module_id', $moduleId);
        } else {
            $this->db->where('company_id', $this->company_id);
        }
        if (!empty($shiftId)) {
            $this->db->where('shift_id !=', (int) $shiftId);
        }
        $rows = $this->db->get()->result();
        foreach ($rows as $row) {
            if (!$this->shiftDaysOverlap($days, $this->shiftDayList($row->working_days))) {
                continue;
            }
            $other = $this->shiftRangeSeconds($row->start_time, $row->end_time, $row->start_day, $row->end_day);
            if ($other !== null && $this->shiftWindowsOverlap($nextRange, $other)) {
                return 'This shift overlaps an existing shift. No time is left in this window.';
            }
        }
        return '';
    }
}
