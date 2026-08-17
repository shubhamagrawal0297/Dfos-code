<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class MpmUserManagementController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('MpmModel');
        $this->load->model('MpmUserReportModel');
        $this->load->model('DepartmentModel');
        $this->load->model('AuditDashModel');
        $this->load->model('ShiftModel');
        $this->load->model('SubResourceModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
    }
    
    public function mpmManagement()
    {
        if (!in_array($this->session->userdata("is_user_logged_in")['USER_ROLE'], array(5,6)) ) {
            redirect('/', 'refresh');die();
        }

        $location_id = $this->input->get("location_id");
        $shift_id = $this->input->get("shift_id");
        $this->load->model("User");
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"location_id"=>$location_id,"shift_id"=>$shift_id);

        $location_list = $this->MpmModel->getLocationListModuleWise($this->company_id,$this->module_id);
        $data['mpm_users'] = $this->MpmModel->userListManPower($array_arg);
        if(!empty($data['mpm_users'])){
            foreach ($data['mpm_users'] as $key => $row) {
                $user_resource = $this->User->getUserResources($row->user_id);
                if(!empty($user_resource)){
                    $data['mpm_users'][$key]->sub_resource_list = $this->SubResourceModel->getSubResourceList($user_resource[0]->location_id); 
                }
                else{
                    $data['mpm_users'][$key]->sub_resource_list = array();
                }
            }
        }
        $data['shift_list'] = $this->ShiftModel->getShiftList($this->company_id); 
        $data['location_list'] = $location_list;
        $this->load->view('manpowermangement/mpm_assets/mpm_user_management',$data);
    }
    public function mpmAdminManagement()
    {
        if (!in_array($this->session->userdata("is_user_logged_in")['USER_ROLE'], array(5,6)) ) {
            redirect('/', 'refresh');die();
        }

        $locations = $this->MpmModel->getLocationListCompWise($this->company_id,$this->module_id);
        if(!empty($locations)){
            foreach ($locations as $key => $row) {
                $locations[$key]->user_count = $this->MpmModel->getUserCount($row->location_id,$row->user_shift); 
            }
        }
        $data['locations'] = $locations;
        $this->load->view('manpowermangement/mpm_assets/mpm_admin_view',$data);
    }
    public function rosterDailyUpdate()
    {
        if (!in_array($this->session->userdata("is_user_logged_in")['USER_ROLE'], array(5,6)) ) {
            redirect('/', 'refresh');die();
        }

        $locations = $this->MpmModel->getLocationListCompWise($this->company_id,$this->module_id);
        if(!empty($locations)){
            foreach ($locations as $key => $row) {
                $locations[$key]->user_count = $this->MpmModel->getUserCount($row->location_id,$row->user_shift); 
                $locations[$key]->user_attendance_count = $this->MpmModel->getUserCountAttendance($row->location_id,$row->user_shift); 
            }
        }
        $data['locations'] = $locations;
        $this->load->view('manpowermangement/mpm_assets/mpm_roster_daily_update',$data);
    }
    public function attendanceUpdate()
    {
        if (!in_array($this->session->userdata("is_user_logged_in")['USER_ROLE'], array(5,6)) ) {
            redirect('/', 'refresh');die();
        }

        $locations = $this->MpmModel->getLocationListCompWise($this->company_id);
        $this->load->view('manpowermangement/mpm_assets/mpm_roster_daily_attendance',$data);
    }

    public function mpmUserShiftChange()
    {
        if (!in_array($this->session->userdata("is_user_logged_in")['USER_ROLE'], array(5,6)) ) {
            redirect('/', 'refresh');die();
        }

        $user_id = $this->input->get("user_id");
        $shift = $this->input->get("shift");
        $resources = $this->input->get("resources");
        $sub_resource_id = $this->input->get("subresource");
        $historyArray = array();
        if($user_id && $shift){
            $array_up = array("user_shift"=>$shift);
            $historyArray['shift_id'] = $shift;
            if(!empty($sub_resource_id) && $sub_resource_id > 0){
                $array_up['subresource_id'] = $sub_resource_id;
                $historyArray['sub_resource_id'] = $sub_resource_id;
            }
            $this->CommonConnectionModel->updateData("users","user_id",$user_id,$array_up);
        }
        if(!empty($user_id) && $user_id > 0 && !empty($resources)){
            $historyArray['resource_id'] = $resources;
            $this->Sitefunction->deleteData("user_department_locations","user_id",$user_id);
            $dataArray = array("user_id"=>$user_id,"department_id"=>0,"location_id"=>$resources,"created_at"=>CURRENT_DATETIME,"updated_at"=>CURRENT_DATETIME);
            $this->Sitefunction->insertData("user_department_locations",$dataArray);
        }
        if(!empty($historyArray) && !empty($user_id) && $user_id > 0){
            $historyArray['user_id'] = $user_id;
            $historyArray['created_at'] = CURRENT_DATETIME;
            $historyArray['updated_at'] = CURRENT_DATETIME;
            $this->Sitefunction->insertData("mpm_history",$historyArray);
        }
        echo "Updated Successfully";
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

    public function mpmUserDetail($user_id)
    {
        $data['user_detail'] = $this->MpmUserReportModel->getUserDetail($user_id);
        $date1 = date("Y-m-d",strtotime('-7 days'));
        $date2 = date("Y-m-d");
        $data['dates'] = $this->displayDates($date1,$date2,"Y-m-d");
        
        $this->load->view('manpowermangement/mpm_assets/mpm_user_detail',$data);
    }

    public function mpmUserReport()
    {
        
        $user_id = $this->input->get("user_id");
        $module_type = $this->input->get("module_type");
        $this->module_id = $this->input->get("module_id");

        if($user_id)
        {
            $data['user_id'] = $user_id;
            $data['module_type'] = $module_type;

            if($module_type == "audit"){
                $array_arg = array("module_id"=>$this->module_id,"user_role"=>$this->user_role,"user_id"=>$user_id);
                $audits = $this->MpmUserReportModel->getAuditsFromAssets($array_arg);
                $data['audits'] = $audits;
                $filename = "mpm_user_report_audits";
            }

            if($module_type == "tags"){
                $array_arg = array("module_id"=>$this->module_id,"user_role"=>$this->user_role,"user_id"=>$user_id);
                $audits = $this->MpmUserReportModel->getGeneratedTagsFromAssets($array_arg);
                $data['audits'] = $audits;
                $filename = "mpm_user_report_tags";
            }

            if($module_type == "mom"){
                $array_arg = array("module_id"=>$this->module_id,"user_role"=>$this->user_role,"user_id"=>$user_id);
                $momdata = $this->MpmUserReportModel->getGeneratedMeetingsFromAssets($array_arg);
                $data['momdata'] = $momdata;
                $filename = "mpm_user_report_mom";
            }

            if($module_type == "question_audit"){
                $array_arg = array("module_id"=>$this->module_id,"user_role"=>$this->user_role,"user_id"=>$user_id);
                $question_audit = $this->MpmUserReportModel->getQuestionAuditsFromAssets($array_arg);
                $data['question_audit'] = $question_audit;
                $filename = "mpm_user_report_question_audit";
            }

            if(isset($filename) && $filename){
                $this->load->view('manpowermangement/mpm_assets/mpm_user_reports/'.$filename,$data);
            }else{
                redirect($_SERVER['HTTP_REFERER']);
            }
        }
    }

    public function assetsReportModuleIdWiseFilter()
    {
        $user_id = $this->input->get("user_id");
        $this->module_id = $this->input->get("module_id");
        $module_type = $this->input->get("module_type");
        
        if($this->module_id && $user_id && $module_type)
        {
            

            if($module_type == "audit"){
                $array_arg = array("module_id"=>$this->module_id,"user_role"=>$this->user_role,"user_id"=>$user_id);
                $data = $this->MpmUserReportModel->getAuditsFromAssets($array_arg);
            }

            if($module_type == "tags"){
                $array_arg = array("module_id"=>$this->module_id,"user_role"=>$this->user_role,"user_id"=>$user_id);
                $data = $this->MpmUserReportModel->getGeneratedTagsFromAssets($array_arg);
            }

            if($module_type == "mom"){
                $array_arg = array("module_id"=>$this->module_id,"user_role"=>$this->user_role,"user_id"=>$user_id);
                $data = $this->MpmUserReportModel->getGeneratedMeetingsFromAssets($array_arg);
            }
                        
            if($module_type == "question_audit"){
                $array_arg = array("module_id"=>$this->module_id,"location_id"=>$resource_id,"user_role"=>$this->user_role,"user_id"=>$user_id);
                $data = $this->MpmUserReportModel->getQuestionAuditsFromAssets($array_arg);
            }
            
            print_r(json_encode($data));
        }   
    }

    public function mpmReportDetail()
    {
        $id = $this->input->get("id");
        $module_type = $this->input->get("module_type");
        
        if($id && $module_type)
        {
            $data['id'] = $id;
            $data['module_type'] = $module_type;
            if($module_type == "audit"){
                $url = site_url()."api/v1/checksheet/audit/view/".$id."?user_id=".$this->user_id;
                $data['audits_detail'] = $this->callAPI("GET",$url,"",$this->Authorization);
                $filename = "mpm_user_report_audits_detail";
            }
            
            if($module_type == "tags"){
                $url = site_url()."api/v1/tags/audit/view?tags_audit_id=".$id."&user_id=".$this->user_id;
                $tags_detail = $this->callAPI("GET",$url,"",$this->Authorization);
                $data['tags_detail'] = $tags_detail[0];
                $filename = "mpm_user_report_tags_detail";
            }

            if($module_type == "mom"){
                $url = site_url()."api/v1/mom/view?mom_id=".$id."&user_id=".$this->user_id;
                $data['mom_detail'] = $this->callAPI("GET",$url,"",$this->Authorization);
                $filename = "mpm_user_report_mom_detail";
            }

            if($module_type == "question_audit"){
                $url = site_url()."api/v2/questionwise/audit/view/".$id."?user_id=".$this->user_id;
                $data['questionaudit_detail'] = $this->callAPI("GET",$url,"",$this->Authorization);
                $filename = "mpm_user_report_questionaudit_detail";
            }

            if(isset($filename) && $filename){
                $this->load->view('manpowermangement/mpm_assets/mpm_user_reports/'.$filename,$data);
            }else{
                redirect($_SERVER['HTTP_REFERER']);
            }
        }
    }

    function callAPI($method, $url, $data,$token)
    {
        $curl = curl_init();
        switch ($method){

            case "POST":
                curl_setopt($curl, CURLOPT_POST, 1);
                if ($data)
                    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

                break;
            case "PUT":
                curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "PUT");
                if ($data)
                    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);                              
                break;
            default:
                if ($data)
                    $url = sprintf("%s?%s", $url, http_build_query($data));
        }
        // OPTIONS:
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array(
          'Authorization:'.$token,
          'Content-Type: multipart/form-data',
        ));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);

        // EXECUTE:
        $result = curl_exec($curl);

        //print_r($result);die();

        if(!$result){die("Connection Failure");}
        curl_close($curl);

        if($result !=''){
            $result_data = json_decode($result);
            if(isset($result_data->status) && $result_data->status == 'success'){
                return $result_data->Root;
            }else{
                return array();
            }
        }else{
            return array();
        }
    }
    public function mpmUserHistory($user_id = 0){
        $data['user_detail'] = $this->MpmUserReportModel->getUserDetail($user_id);
        $data['history'] = $this->MpmUserReportModel->getUserHistory($user_id);
        $this->load->view('manpowermangement/mpm_assets/mpm_user_history',$data);
    }
    public function mpmCSVupload()
    {
        $array_arg = array("table"=>"module_groups","fieldname"=>"company_id","id"=>$this->company_id);
        $data['module_groups'] = $this->CommonConnectionModel->getIdWiseDataArrayConditions($array_arg);
        $data['company_department_list'] = $this->Sitefunction->getIdWiseDataAllData("company_department","company_id",$this->company_id);
        $this->load->view('manpowermangement/mpm_assets/mpm_csv_upload',$data);  
    }
    public function userUpdateCSV()
    {
        if($_FILES['user_csv']['size'] == 0) {
            $this->session->set_flashdata('error_csv', 'Please fill all field.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');die();
        }

        $ext = pathinfo($_FILES['user_csv']['name'], PATHINFO_EXTENSION);
        if($ext != 'csv') {
            $this->session->set_flashdata('error_csv', 'Please upload file in csv format.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');die();
        }

        $file = $_FILES['user_csv']['tmp_name'];
        $handle = fopen($file,"r");
        $w=0;
        $second_incre = 1;
        $database_array = array();
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE)
        {

            $duration = "10".$second_incre;
            $current_date =  date("Y-m-d H:i:s", strtotime("+$duration sec"));
            if($w > 0){
                $historyArray = array();
                $emp_id = addslashes($data[0]);
                $resource = addslashes($data[1]);
                $sub_resource = addslashes($data[2]);
                $shift = addslashes($data[3]);
                if(!empty($emp_id) && $emp_id != ""){
                    $users = $this->CommonConnectionModel->getIdWiseData("users","employee_id",$emp_id);
                    $user_id = (!empty($users) ? $users->user_id : "");
                    if(!empty($resource) && $resource != ""){
                        $resource_arr = $this->MpmModel->getLocationListModuleWise($this->company_id,$this->module_id,$resource,'row');
                        // $resource_arr = $this->Sitefunction->get_data_by_id("locations","location_name",$resource,"*",array("company_id"=>$this->company_id),"","","","row");
                        $resource_id = (!empty($resource_arr) ? $resource_arr->location_id : "");
                        if($user_id && $resource_id){
                            $historyArray['resource_id'] = $resource_id;
                            $this->Sitefunction->deleteData("user_department_locations","user_id",$user_id);
                            $dataArray = array("user_id"=>$user_id,"department_id"=>0,"location_id"=>$resource_id,"created_at"=>CURRENT_DATETIME,"updated_at"=>CURRENT_DATETIME);
                            $this->Sitefunction->insertData("user_department_locations",$dataArray);
                        }
                        if(!empty($resource_id) && $resource_id > 0 && $sub_resource != ""){
                            $subresource = $this->Sitefunction->get_data_by_id("subresources","subresource_name",$sub_resource,"*",array("resource_id"=>$resource_id),"","","","row");
                            $subresource_id = (!empty($subresource) ? $subresource->subresource_id : "");
                            if($user_id && $subresource_id){
                                $datauser = array('subresource_id' => $subresource_id);
                                $this->CommonConnectionModel->updateData("users","user_id",$user_id,$datauser);
                                $historyArray['sub_resource_id'] = $subresource_id;
                            }
                        }
                    }
                    if(!empty($shift) && $shift != ""){
                        $shift_arr = $this->Sitefunction->get_data_by_id("shifts","shift_name",$shift,"*",array("company_id"=>$this->company_id),"","","","row");
                        $shift_id = (!empty($shift_arr) ? $shift_arr->shift_id : "");
                        if($user_id && $shift_id){
                            $array_up = array("user_shift"=>$shift_id);
                            $historyArray['shift_id'] = $shift_id;
                            $this->CommonConnectionModel->updateData("users","user_id",$user_id,$array_up);
                        }
                    }
                    if(!empty($historyArray) && $user_id){
                        $historyArray['user_id'] = $user_id;
                        $historyArray['created_at'] = CURRENT_DATETIME;
                        $historyArray['updated_at'] = CURRENT_DATETIME;
                        $this->Sitefunction->insertData("mpm_history",$historyArray);
                        $database_array[] = $historyArray;
                    }
                }
                
            }
            $second_incre++;
            $w++;
        }
        fclose($handle);
        
        if($w > 0)
        {
            $this->session->set_flashdata('success', 'User Updated successfully.');
            redirect("admin/mpm/assets/adminmpm");
        }
        else
        {
            $this->session->set_flashdata('error_csv', 'Insert Error.');   
            redirect($_SERVER['HTTP_REFERER'],'refresh');
        }
    }
}

?>