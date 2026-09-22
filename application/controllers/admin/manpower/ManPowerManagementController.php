<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class ManPowerManagementController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('MpmModel');
        $this->load->model('DepartmentModel');
        $this->load->model('LocationModel');
        $this->load->model('ShiftModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->plant_id = $this->session->userdata('is_user_logged_in')['PLANT_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
    }
    
    public function mpmAssetsList()
    {
        if (!in_array($this->session->userdata("is_user_logged_in")['USER_ROLE'], array(5,6)) ) {
            redirect('/', 'refresh');die();
        }

        $mpm_asset_id = $this->input->get("mpm_asset_id");
        if($mpm_asset_id !=''){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("mpm_assets","mpm_asset_id",$mpm_asset_id);
            $location_data = $this->Sitefunction->getIdWiseData("locations","location_id",$data['edit_data']->location_id);
            $data['edit_data']->department_id = $location_data->department_id;
            $data['mpm_asset_id'] = $mpm_asset_id;
        }
        $data['department_list'] = $this->DepartmentModel->departmentListPlantWise($this->plant_id);
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $data['mpm_assets_list'] = $this->MpmModel->getMpmAssetsList($array_arg);
        $this->load->view('manpowermangement/mpm_assets/mpm_assets',$data);
    }

    public function mpmAssetsStore()
    {
        if (!in_array($this->session->userdata("is_user_logged_in")['USER_ROLE'], array(5,6)) ) {
            redirect('/', 'refresh');die();
        }

        $firstname = $this->input->post("firstname");
        $lastname = ''; //$this->input->post("lastname");
        $employee_id = $this->input->post("employee_id");
        $department_id = $this->input->post("department_id");
        $location_id = $this->input->post("location_id");
        $mpm_asset_shift = $this->input->post("mpm_asset_shift");
        $id = $this->input->post("mpm_asset_id");
        $url = $_SERVER['HTTP_REFERER'];

        if($firstname =='' || $location_id =='' || $employee_id =='') {
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($url);die();
        }

        $insert_data = array(
            "firstname"=>$firstname,
            "lastname"=>$lastname,
            "employee_id"=>$employee_id,
            "location_id"=>$location_id,
            "company_id"=>$this->company_id,
            "module_id"=>$this->module_id,
            "mpm_asset_shift"=>$mpm_asset_shift
        );

        $id = $id !='' ? $id : null;
        $array_arg_check = array("table"=>"mpm_assets","fieldname"=>"employee_id","id"=>$employee_id,"fieldname2"=>"company_id","id2"=>$this->company_id,"fieldnotequal"=>"mpm_asset_id","fieldnotid"=>$id);
        
        $already_name = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);

        if($already_name !='')
        {
            $msg = "Name";
            $this->session->set_flashdata('error', $msg.' is already exits.');
            redirect($url);die();
        }
        
        if($id !='' && $id !=null){
            $insert_data['updated_at'] = CURRENT_DATETIME;
            $unit_inserted_id = $this->Sitefunction->updateData("mpm_assets","mpm_asset_id",$id,$insert_data);
            $inserted_id = $id;
            $this->session->set_flashdata('success', 'Updated Successfully.');
            $url = "admin/mpm/assets/list";
        }else{
            $insert_data['created_at'] = CURRENT_DATETIME;
            $inserted_id = $this->Sitefunction->insertData("mpm_assets",$insert_data);
            $this->session->set_flashdata('success', 'Inserted Successfully.');

            $this->generateQRCodeAssets($inserted_id);
        }
        redirect($url); 
    }

    function generateQRCodeAssets($inserted_id)
    {
        /* QR Code*/
        $imagedir = QR_CODE_PATH."man_power/";
        if (!file_exists($imagedir)) {
            mkdir($imagedir, DIR_WRITE_MODE, true);
        }
        $image_name = "man_power_assets_qr_".$inserted_id .".png";
        $codeContents = "";
        $codeContents .= "mpm_asset_id:";
        $codeContents .= $inserted_id;
        $codeContents .= "\n";
        $codeContents .= "type:";
        $codeContents .= 'man_power_management';
        $codeContents .= "\n";
        $data['codeContents'] = $codeContents;
        $data['image_name'] = $image_name;
        $data['imagedir'] = $imagedir;
        $image_name = $this->Sitefunction->generateQRcode($data);
        $updateData = array("mpm_assets_qrcode"=>$image_name);
        $this->Sitefunction->updateData("mpm_assets","mpm_asset_id",$inserted_id,$updateData);
        /* End*/
    }

    public function mpmAssetsCSVUpload()
    {
        if($_FILES['mpm_asset_csv_file']['size'] == 0) {
            $this->session->set_flashdata('error_csv', 'Please fill all field.');
            redirect($_SERVER['HTTP_REFERER']);die();
        }

        $ext = pathinfo($_FILES['mpm_asset_csv_file']['name'], PATHINFO_EXTENSION);
        if($ext != 'csv') {
            $this->session->set_flashdata('error_csv', 'Please upload file in csv format.');
            redirect($_SERVER['HTTP_REFERER']);die();
        }

        $file = $_FILES['mpm_asset_csv_file']['tmp_name'];
        $handle = fopen($file,"r");
        $w=0;
        $second_incre = 1;

        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE)
        {   
            $duration = "10".$second_incre;
            $current_date =  date("Y-m-d H:i:s", strtotime("+$duration sec"));

            if($w > 0){
                $firstname = addslashes($data[0]);
                $employee_id = addslashes($data[1]);
                //$lastname = addslashes($data[2]);
                $department_name = addslashes($data[2]);
                $location_name = addslashes($data[3]);
                $mpm_asset_shift = addslashes($data[4]);

                $array_arg = array("department_name"=>$department_name,"location_name"=>$location_name,"plant_id"=>$this->plant_id);
                $location_data = $this->MpmModel->getAssetLocationId($array_arg);
                if($employee_id && $firstname && $location_data)
                {
                    $location_id = $location_data->location_id;

                    $array_arg_check = array("table"=>"mpm_assets","fieldname"=>"employee_id","id"=>$employee_id,"fieldname2"=>"company_id","id2"=>$this->company_id,"fieldnotequal"=>"mpm_asset_id","fieldnotid"=>null);
                    $already_name = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);
                    
                    if($already_name ==''){
                        $insert_data = array(
                            "firstname"=>$firstname,
                            "lastname"=>'',
                            "employee_id"=>$employee_id,
                            "location_id"=>$location_id,
                            "company_id"=>$this->company_id,
                            "mpm_asset_shift"=>$mpm_asset_shift,
                            "module_id"=>$this->module_id,
                            "created_at"=>CURRENT_DATETIME
                        );
                        //print_r($insert_data);
                        $inserted_id = $this->Sitefunction->insertData("mpm_assets",$insert_data);

                        if($inserted_id){
                            $this->generateQRCodeAssets($inserted_id);
                        }

                    } else {
                        $inserted_id = $already_name->mpm_asset_id;
                    }
                }
            }

            $second_incre++;
            $w++;
        }

        fclose($handle);
        $this->session->set_flashdata('success_csv', 'Assets inserted successfully.');
        if(!isset($inserted_id)) {
            $this->session->set_flashdata('error_csv', 'Insert Error.');
        }
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function mpmAssetsDelete($id)
    {
        if (!in_array($this->session->userdata("is_user_logged_in")['USER_ROLE'], array(5,6)) ) {
            redirect('/', 'refresh');die();
        }

        if($id !=''){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("mpm_assets","mpm_asset_id",$id,$deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect("admin/mpm/assets/list");
        }
    }
    
    public function mpmUpdateShift()
    {
        if (!in_array($this->session->userdata("is_user_logged_in")['USER_ROLE'], array(5,6)) ) {
            redirect('/', 'refresh');die();
        }

        $shift = $this->input->get("shift");
        $data['shift_list'] = $this->ShiftModel->getShiftList($this->company_id); 
        $shift = ($shift) ? $shift : $data['shift_list'][0]->shift_id;
        $data['shift'] = $shift;
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $resource_list = $this->LocationModel->getResourceListCompanyWise($array_arg);
        $data['resource_list'] = $resource_list;
        $this->load->view('manpowermangement/mpm_assets/mpm_assets_shift_update',$data);
    }

    public function mpmUpdateStore()
    {
        if (!in_array($this->session->userdata("is_user_logged_in")['USER_ROLE'], array(5,6)) ) {
            redirect('/', 'refresh');die();
        }

        $mpm_asset_shift = $this->input->post("mpm_asset_shift");
        $mpm_asset_ids = $this->input->post("mpm_asset_ids");
        $department_id_old = $this->input->post("department_id_old");
        $location_id_old = $this->input->post("location_id_old");
        $mpm_location = $this->input->post("locationShiftUpdate");
        $mpm_department = $this->input->post("departmentShiftUpdate");

        if(count($mpm_asset_ids) == 0 || !$mpm_asset_shift) {
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);die();
        }

        $mpm_asset_ids = array_filter($mpm_asset_ids);
        foreach ($mpm_asset_ids as $key => $value) {
            $update_shift = array("user_shift"=>$mpm_asset_shift,"updated_at"=>CURRENT_DATETIME);
            if($mpm_location){
                $location_data = $this->Sitefunction->getIdWiseData("locations","location_id",$mpm_location);
                $oldData = $this->Sitefunction->checkAlreadyInserted('user_department_locations', 'user_id', $value, 'location_id', $location_id_old[$key]);
                $this->Sitefunction->deleteData('user_department_locations', 'user_dep_loc_id', $oldData->user_dep_loc_id);
                $chkData = $this->Sitefunction->checkAlreadyInserted('user_department_locations', 'user_id', $value, 'location_id', $mpm_location);

                if(!$chkData){
                    $insertData = array('user_id'=>$value, 'department_id'=>$location_data->department_id, 'location_id'=>$location_data->location_id, 'created_at'=>CURRENT_DATETIME);
                    $this->Sitefunction->insertData('user_department_locations', $insertData);
                }

                $tacibility_array = array("company_id"=>$this->company_id,"plant_id"=>$this->plant_id,"module_id "=>$this->module_id,"user_id"=>$value,"department_id"=>$location_data->department_id,"location_id"=>$location_data->location_id,"shift"=>$mpm_asset_shift);
                $this->Sitefunction->insertData("rooster_traceability",$tacibility_array);
                $this->CommonConnectionModel->updateData("users","user_id",$value,$update_shift);
            }
        }
        
        $this->session->set_flashdata('success', 'Updated Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function mpmAssetsTemperatureDatabase()
    {
        $data['current_date'] = date("Y-m-d",strtotime(CURRENT_DATETIME));
        $array_arg = array("module_id"=>$this->module_id,"company_id"=>$this->company_id);
        $data['mpm_assets_list'] = $this->MpmModel->getMpmAssetsListDashboard($array_arg);
        $this->load->view('manpowermangement/mpm_assets/mpm_database_report/mpm_assets_temperature_database',$data);
    }

    public function mpmAssetsTemperatureDatabaseFilter()
    {
        $date = $this->input->get("date");
        $data['current_date'] = date("Y-m-d",strtotime($date));
        $array_arg = array("module_id"=>$this->module_id,"company_id"=>$this->company_id);
        $data['mpm_assets_list'] = $this->MpmModel->getMpmAssetsListDashboard($array_arg);
        $this->load->view('manpowermangement/mpm_assets/mpm_database_report/mpm_assets_temperature_database_filter',$data);
    }

    function displayDates($date1, $date2, $format = 'Y-m-d' ) {
        $dates = array();
        $current = strtotime($date1);
        $date2 = strtotime($date2);
        $stepVal = '+1 day';
        while( $current <= $date2 ) {
            $dates[] = date($format, $current);
            $current = strtotime($stepVal, $current);
        }
        $dates = array_reverse($dates);
        return $dates;
    }

    public function mpmAssetsAttendanceDatabase()
    {
        $data['current_date'] = date("Y-m-d",strtotime(CURRENT_DATETIME));
        $array_arg = array("module_id"=>$this->module_id,"company_id"=>$this->company_id);
        $data['mpm_assets_list'] = $this->MpmModel->getMpmAssetsListDashboard($array_arg);
        $fromdate = date('m/d/Y',strtotime('first day of this month'));
        $todate = date('m/d/Y',strtotime(CURRENT_DATETIME));
        $data['todate'] = $todate;
        $data['fromdate'] = $fromdate;
        $date1 = date("Y-m-d",strtotime($fromdate));
        $date2 = date("Y-m-d",strtotime($todate));
        $data['dates'] = $this->displayDates($date1,$date2,"Y-m-d");
        $data['department_list'] = $this->MpmModel->getLocationListModuleWise($this->company_id,$this->module_id);
        $data['shift_list'] = $this->ShiftModel->getShiftList($this->company_id);
        $this->load->view('manpowermangement/mpm_assets/mpm_database_report/mpm_assets_attendance_database',$data);
    }
    public function mpmAssetsAttendanceDatabaseFilter()
    {
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $shift = $this->input->get("shift");
        $shift = $shift ? $shift : null;
        $department = $this->input->get("department");
        $location = $this->input->get("location");
        $data['fromdate'] = date("Y-m-d",strtotime($fromdate));
        $data['todate'] = date("Y-m-d",strtotime($todate));
        $data['dates'] = $this->displayDates($data['fromdate'],$data['todate'],"Y-m-d");
        $array_arg = array("shift"=>$shift,"company_id"=>$this->company_id,"module_id"=>$this->module_id, "department_id"=>$department, "location_id"=>$location);
        $data['mpm_assets_list'] = $this->MpmModel->getMpmAssetsListDashboard($array_arg);
        $this->load->view('manpowermangement/mpm_assets/mpm_database_report/mpm_assets_attendance_database_filter',$data);
    }

    public function mpmAttendaceStore()
    {
        if($_FILES['mpm_asset_attendance_file']['size'] == 0) {
            $this->session->set_flashdata('error_csv', 'Please fill all field.');
            redirect($_SERVER['HTTP_REFERER']);die();
        }

        $ext = pathinfo($_FILES['mpm_asset_attendance_file']['name'], PATHINFO_EXTENSION);
        $this->load->library('excel');

        $path = $_FILES["mpm_asset_attendance_file"]["tmp_name"];
        $object = PHPExcel_IOFactory::load($path);

        foreach($object->getWorksheetIterator() as $worksheet)
        {
            $highestRow = $worksheet->getHighestRow();
            $highestColumn = $worksheet->getHighestColumn();

            for($row=2; $row<=$highestRow; $row++)
            {
                $date_excel = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
                $employee_id = $worksheet->getCellByColumnAndRow(2, $row)->getValue();
                $in_time = $worksheet->getCellByColumnAndRow(6, $row)->getValue();
                $in_time = $in_time ? date('H:i', ($in_time * 86400) - 19800) : '';

                $out_time = $worksheet->getCellByColumnAndRow(7, $row)->getValue();
                $out_time = $out_time ? date('H:i', ($out_time * 86400) - 19800) : '';

                $date = date('Y-m-d', PHPExcel_Shared_Date::ExcelToPHP($date_excel));
                $employee_id = trim($employee_id,"'");

                $in_time_text = $worksheet->getCellByColumnAndRow(6, $row)->getValue();
                $out_time_text = $worksheet->getCellByColumnAndRow(7, $row)->getValue();

                if($date && $employee_id && $in_time) {
                    $array_arg = array("employee_id"=>$employee_id,"company_id"=>$this->company_id,"module_id"=>$this->module_id);
                    $id_data = $this->MpmModel->findAssetFromEmpId($array_arg);
                    
                    if($id_data && $id_data->mpm_asset_id !='') {
                        $attendance_date = $date;
                        $data_insert = array(
                            'user_id'=>$this->user_id,
                            'mpm_asset_id'   => $id_data->mpm_asset_id,
                            'in_time'    => $in_time,
                            'out_time'=>$out_time ? $out_time : "",
                            'in_time_text' => $in_time_text,
                            'out_time_text' => $out_time_text,
                            'attendance_date'   => $attendance_date,
                            'created_at'=>CURRENT_DATETIME
                        );
                        $inserted_id = $this->MpmModel->insertORupdateAssetAttendance($data_insert);
                    }
                }
            }
        }
        
        $this->session->set_flashdata('success_csv', 'Attendance Stored Successfully.');
        if(!isset($inserted_id)){
            $this->session->set_flashdata('error_csv', 'Update error.');
        }
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function mpmAssetsRoaster()
    {
        if (!in_array($this->session->userdata("is_user_logged_in")['USER_ROLE'], array(5,6)) ) {
            redirect('/', 'refresh');die();
        }
        $this->load->view('manpowermangement/mpm_assets/mpm_assets_roaster');
    }

    public function shiftChangeModule()
    {
        if (!in_array($this->session->userdata("is_user_logged_in")['USER_ROLE'], array(5,6)) ) {
            redirect('/', 'refresh');die();
        }
        $this->db->where('company_id', $this->company_id);
        $this->db->select('*');

        $data['shift_change_data'] = $this->db->get('mpm_shift_update')->result();
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $data['mpm_assets_list'] = $this->MpmModel->getMpmAssetsList($array_arg);

        $this->load->view('manpowermangement/mpm_assets/shift_change_module',$data);
    }

    public function mpmShiftUpdate()
    {
        if (!in_array($this->session->userdata("is_user_logged_in")['USER_ROLE'], array(5,6)) ) {
            redirect('/', 'refresh');die();
        }

        $url = $_SERVER['HTTP_REFERER'];
        $mpm_emp_shift_to = $this->input->post("emp_shift_to");
        $mpm_emp_shift_frm = $this->input->post("emp_shift_from");
        $mpm_emp_id_to = explode('######', $this->input->post("emp_no_to"));
        $mpm_emp_id_frm = explode('######', $this->input->post("emp_no_from"));
        $mpm_date_from = $this->input->post("date_from");
        $mpm_date_to = $this->input->post("date_to");
        $mpm_reason = $this->input->post("reason");

        $insert_data = array(
                "company_id"=>$this->company_id,
                "emp_id_from"=>$mpm_emp_id_frm[0],
                "emp_shift_from"=>$mpm_emp_shift_frm,
                "emp_id_to"=>$mpm_emp_id_to[0],
                "emp_shift_to"=>$mpm_emp_shift_to,
                "date_from"=>$mpm_date_from,
                "date_to"=>$mpm_date_to,
                "reason"=>$mpm_reason
            );
        $inserted_id = $this->Sitefunction->insertData("mpm_shift_update",$insert_data);

        $this->session->set_flashdata('success', 'Inserted Successfully.');
        redirect($url);
    }

    public function mpmAssetsShiftUpdateDatabaseFilter()
    {
        $shift = $this->input->get("shift");
        $shift = $shift ? $shift : null;
        $department = $this->input->get("department");
        $location = $this->input->get("location");
        $gender = $this->input->get("gender");
        $array_arg = array("shift"=>$shift, "company_id"=>$this->company_id,"module_id"=>$this->module_id, "department_id"=>$department, "location_id"=>$location, "gender"=>$gender);
        
        $data['mpm_assets_list'] = $this->MpmModel->getMpmAssetsListDashboard($array_arg);
        $this->load->view('manpowermangement/mpm_assets/mpm_database_report/mpm_assets_shift_update_database_filter',$data);
    }

    public function mpmShiftUpdateCsvStore()
    {
        $attendance_date = $this->input->post("attendance_date");
        if($attendance_date =='' || $_FILES['mpm_shift_update_csv_file']['size'] == 0) {
            $this->session->set_flashdata('error_csv', 'Please fill all field.');
            redirect($_SERVER['HTTP_REFERER']);die();
        }

        $ext = pathinfo($_FILES['mpm_shift_update_csv_file']['name'], PATHINFO_EXTENSION);
        if($ext != 'csv') {
            $this->session->set_flashdata('error_csv', 'Please upload file in csv format.');
            redirect($_SERVER['HTTP_REFERER']);die();
        }

        $file = $_FILES['mpm_shift_update_csv_file']['tmp_name'];
        $handle = fopen($file,"r");
        
        $w=0;
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE)
        {
            if($w > 0){
                $employee_id = addslashes($data[0]);
                if($employee_id !=''){
                    $userData = $this->CommonConnectionModel->getIdWiseData('users','employee_id',$employee_id);
                    if($userData){
                        $data_insert = array(
                            'user_id' => $userData->user_id,
                            'attendance_date' => date('Y-m-d', strtotime($attendance_date)),
                            'created_at'=>CURRENT_DATETIME
                        );
                        $inserted_id = $this->Sitefunction->insertData("user_attendance",$data_insert);    
                    }
                }
            }
            $w++;
        }
        fclose($handle);
        
        $this->session->set_flashdata('success_csv', 'Attendance updated successfully.');
        if(!isset($inserted_id)) {
            $this->session->set_flashdata('error_csv', 'Insert Error.');   
        }
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function mpmAssetsConsolidateAttendance()
    {
        if (!in_array($this->session->userdata("is_user_logged_in")['USER_ROLE'], array(5,6)) ) {
            redirect('/', 'refresh');die();
        }

        $locations = $this->MpmModel->getLocationListAttendanceWise($this->company_id);
        if(!empty($locations)){
            foreach ($locations as $key => $row) {
                $locations[$key]->user_count = $this->MpmModel->getPresentUserCount($row->location_id,$row->user_shift);
            }
        }
        $data['locations'] = $locations;
        $this->load->view('manpowermangement/mpm_assets/mpm_database_report/mpm_consolidate',$data);
    }

    public function mpmAssetsConsolidateAttendanceFilter()
    {
        $fromdate = $this->input->get("fromdate");
        if($fromdate){
            $fromdate = date("Y-m-d",strtotime($fromdate));
            $locations = $this->MpmModel->getLocationListAttendanceWise($this->company_id,$fromdate);
            if(!empty($locations)){
                foreach ($locations as $key => $row) {
                    $locations[$key]->user_count = $this->MpmModel->getPresentUserCount($row->location_id,$row->user_shift,$fromdate); 
                }
            }
            // echo "<pre>";print_r($locations);exit();
            $data['locations'] = $locations;
            $this->load->view('manpowermangement/mpm_assets/mpm_database_report/mpm_consolidate_database_filter',$data);    
        }
    }

    public function mpmAssetsRules()
    {
        $mpm_rules_id = $this->input->get("mpm_rules_id");
        if($mpm_rules_id !=''){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("mpm_line_speed","id",$mpm_rules_id);
        }

        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $data['mpm_line_speed'] = $this->MpmModel->getMpmAssetsRuleList($array_arg);
        $this->load->view('manpowermangement/mpm_assets/mpm_assets_rules', $data);
    }

    public function mpmAssetsRulesStore()
    {
        $mpm_rules_id = $this->input->post("mpm_rules_id");
        $url = $_SERVER['HTTP_REFERER'];

        $attende = $this->input->post('no_attende');
        $lineSpeed = $this->input->post('line_up_speed');

        if($attende == '' || count($attende) == 0) {
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($url);die();
        }

        foreach ($attende as $key => $value) {
            $att_explode = explode('-', $value);
            $min = trim($value);
            $max = trim($value);
            if($att_explode){
                $min = trim($att_explode[0]);
                $max = trim($att_explode[1]);
            }

            $insert_data = array(
                                'min' => $min,
                                'max' => $max,
                                'lineSpeed' => $lineSpeed[$key],
                            );

            if(isset($mpm_rules_id) && $mpm_rules_id != ''){
                $updated_id = $this->Sitefunction->updateData("mpm_line_speed","id",$mpm_rules_id,$insert_data);    
                $url = "admin/mpm/assets/addRules";
            }else{
                $line_check = array("table"=>"mpm_line_speed","fieldname"=>"min","id"=>$min,"fieldname2"=>"max","id2"=>$max,"fieldnotequal"=>null,"fieldnotid"=>null);
                $line_check_data = $this->Sitefunction->checkAlreadyExitsName($line_check);
                if($line_check_data != ''){
                    $updated_id = $this->Sitefunction->updateData("mpm_line_speed","id",$line_check_data->id,$insert_data);
                }else{
                    $insert_data['company_id'] = $this->company_id;
                    $insert_data['module_id'] = $this->module_id;
                    $insert_data['created_at'] = CURRENT_DATETIME;
                    $inserted_id = $this->Sitefunction->insertData("mpm_line_speed",$insert_data);
                }    
            }
        }
        redirect($url);
    }

    public function mpmDepartmentLocationShiftFilter()
    {
        if (!in_array($this->session->userdata("is_user_logged_in")['USER_ROLE'], array(5,6)) ) {
            redirect('/', 'refresh');die();
        }

        $shift = $this->input->get("shift");
        $shift = $shift ? $shift : "shift1";
        $department_id = $this->input->get("department_id");
        $location_id = $this->input->get("location_id");
        $data['department_id'] = 0;
        $data['shift'] = $shift;
        $data['location_id'] = $location_id;
        $this->load->view('manpowermangement/mpm_assets/mpm_database_report/mpm_assets_department_location_shift_filter',$data);
    }

    public function mpmRoosterView()
    {
        if (!in_array($this->session->userdata("is_user_logged_in")['USER_ROLE'], array(5,6)) ) {
            redirect('/', 'refresh');die();
        }

        $shift = $this->input->get("shift");
        $shift = $shift ? $shift : "shift1";
        $array_arg = array("shift"=>$shift,"module_id"=>$this->module_id,"company_id"=>$this->company_id);
        $data['mpm_assets_list'] = $this->MpmModel->getMpmAssetsListDashboard($array_arg);
        $data['shift'] = $shift;
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $resource_list = $this->MpmModel->getLocationListModuleWise($this->company_id,$this->module_id);
        $data['resource_list'] = $resource_list;
        $data['shift_list'] = $this->ShiftModel->getShiftCompanyWise($this->company_id);

        $this->load->view('manpowermangement/mpm_assets/mpm_rooster_view',$data);
    }

    public function updateAssetsLocation()
    {
        $location_id = $this->input->get("location_id");
        $user_id = $this->input->get("user_id");
        $old_location_id = $this->input->get("old_location_id");
        $sub_resource_id = $this->input->get("sub_resource");
        $old_sub_resource_id = $this->input->get("old_sub_resource");

        if($location_id && $user_id && $old_location_id)
        {
            $this->db->query("DELETE FROM user_department_locations WHERE location_id = '".$location_id."' AND user_id = '".$user_id."'");

            $location_data = $this->Sitefunction->getIdWiseData("locations","location_id",$location_id);
            $department_id = $location_data->department_id;
            
            $array_insert = array("user_id"=>$user_id,"department_id"=>$department_id,"location_id"=>$location_id);
            $this->Sitefunction->insertData("user_department_locations",$array_insert);

            if($location_id != $old_location_id){
                $this->db->query("DELETE FROM user_department_locations WHERE location_id = '".$old_location_id."' AND user_id = '".$user_id."'");    
            }
            
            $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$user_id);
            if($user_data->subresource_id != ''){
                $sub_exp = explode(',', $user_data->subresource_id);
            }

            if($old_sub_resource_id != ''){
                if (($key = array_search($old_sub_resource_id, $sub_exp)) !== false) {
                    unset($sub_exp[$key]);
                }
            }

            if(count($sub_exp) > 0){
                if($sub_resource_id != ''){
                    array_push($sub_exp, $sub_resource_id);
                    $sub_imp = implode(',', $sub_exp);
                }else{
                   $sub_imp = implode(',', $sub_exp); 
                }
            }else{
                $sub_imp = '';
                if($sub_resource_id != ''){
                    $sub_imp = $sub_resource_id;    
                }
            }

            $update_data = array("subresource_id"=>$sub_imp);
            $id = $this->CommonConnectionModel->updateData("users","user_id",$user_id,$update_data);

            echo "Changed";
        }
    }

    public function mpmRoosterViewReport()
    {
        if (!in_array($this->session->userdata("is_user_logged_in")['USER_ROLE'], array(5,6)) ) {
            redirect('/', 'refresh');die();
        }
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $resource_list = $this->LocationModel->getResourceListCompanyWise($array_arg);
        $data['resource_list'] = $resource_list;
        $data['shift_list'] = $this->ShiftModel->getShiftList($this->company_id);
        $this->load->view('manpowermangement/mpm_assets/mpm_rooster_view_report',$data);
    }

    public function mpmDepartmentLocationShiftFilterReport()
    {
        if (!in_array($this->session->userdata("is_user_logged_in")['USER_ROLE'], array(5,6)) ) {
            redirect('/', 'refresh');die();
        }

        $shift = $this->input->get("shift");
        $shift = $shift ? $shift : "shift1";
        $location_id = $this->input->get("location_id");
        $data['shift'] = $shift;
        $data['location_id'] = $location_id;
        $data['department_id'] = 0;
        $this->load->view('manpowermangement/mpm_assets/mpm_database_report/mpm_assets_department_location_shift_filter_report',$data);
    }

    public function traceability()
    {
        if (!in_array($this->session->userdata("is_user_logged_in")['USER_ROLE'], array(5,6)) ) {
            redirect('/', 'refresh');die();
        }

        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $resource_list = $this->MpmModel->getLocationListModuleWise($this->company_id,$this->module_id);
        $data['resource_list'] = $resource_list;
        $this->load->view('manpowermangement/mpm_assets/mpm_assets_traceability',$data);
    }
    public function quickUpdate()
    {
        if (!in_array($this->session->userdata("is_user_logged_in")['USER_ROLE'], array(5,6)) ) {
            redirect('/', 'refresh');die();
        }

        $data['shift_list'] = $this->ShiftModel->getShiftList($this->company_id); 
        if(!empty($data['shift_list'])){
            foreach ($data['shift_list'] as $key => $row) {
                $array_arg = array("shift"=>$row->shift_id, "company_id"=>$this->company_id,"module_id"=>$this->module_id);
                $data['shift_list'][$key]->mpm_assets_list = $this->MpmModel->getMpmAssetsListDashboardShiftWise($array_arg);
            }
        }
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $resource_list = $this->LocationModel->getResourceListCompanyWise($array_arg);
        $data['resource_list'] = $resource_list;

        $this->load->view('manpowermangement/mpm_assets/mpm_assets_quick_update',$data);
    }

    public function mpmtraceabilityFilter()
    {
        if (!in_array($this->session->userdata("is_user_logged_in")['USER_ROLE'], array(5,6)) ) {
            redirect('/', 'refresh');die();
        }

        $filterdate = $this->input->get("date");
        $date = date('Y-m-d', strtotime($filterdate));
        $department_id = $this->input->get("department_id");
        $location_id = $this->input->get("location_id");
        $parameterArray = array("company_id"=>$this->company_id, "plant_id"=>$this->plant_id, "module_id"=>$this->module_id, "department_id"=>$department_id, "location_id"=>$location_id, "date"=>$date);
        $data['traceability'] = $this->MpmModel->traceabilityData($parameterArray);
        
        $this->load->view('manpowermangement/mpm_assets/mpm_assets_traceability_filter',$data);
    }

    //Selected User Details View
    public function mpmAssetsSelectedDetails()
    {
        
        
        $mpm_asset_ids = $this->input->get("userList");
        $string = '';
        if(isset($mpm_asset_ids) && $mpm_asset_ids != ''){
            $res = $this->db->query("SELECT * FROM users WHERE user_id IN (".$mpm_asset_ids.")");
            $row = $res->result();
            $maleCount = $this->db->query("SELECT count(*) as total FROM users WHERE user_id IN (".$mpm_asset_ids.") and gender = 'male' ");
            $male = $maleCount->row();
            $maleCnt = $male->total;

            $femaleCount = $this->db->query("SELECT count(*) as total FROM users WHERE user_id IN (".$mpm_asset_ids.") and gender = 'female' ");
            $female = $femaleCount->row();
            $femaleCnt = $female->total;

            $zoneQry = $this->db->query("SELECT GROUP_CONCAT(`subresource_id`) as subresource_id FROM users WHERE user_id IN (".$mpm_asset_ids.") and subresource_id != '' ");
            $zone = $zoneQry->row();
            if($zone->subresource_id){
                $exp = explode(',', $zone->subresource_id);
                $zones = is_array($exp) ? array_unique(array_filter($exp)) : [];
                $txt = '';
                foreach ($zones as $key => $zvalue) {
                    $subresource = $this->Sitefunction->getIdWiseData("subresources","subresource_id",$zvalue);
                    $name = $subresource->subresource_name;

                    $zoneQry = $this->db->query("SELECT count(*) as zon FROM users WHERE user_id IN (".$mpm_asset_ids.") and FIND_IN_SET('".$zvalue."', `subresource_id`) ");
                    $zoneRes = $zoneQry->row();
                    $zoneTotal = $zoneRes->zon;
                    
                    if($key == 0){
                        $txt = '<b>'.$name.'</b>: ('.$zoneTotal.')';    
                    }else{
                        $txt .= ', <b>'.$name.'</b>: ('.$zoneTotal.') ';
                    }
                }
            }

            $string = '<b>Total Record</b>: '.count($row).', &nbsp; &nbsp; <b>Male</b>: '.$maleCnt.', &nbsp; &nbsp; <b>Female</b>: '.$femaleCnt.', &nbsp; &nbsp; '.$txt;
        }
        echo $string;
    }
}

?>