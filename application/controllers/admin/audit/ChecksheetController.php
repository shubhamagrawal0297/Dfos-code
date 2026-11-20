<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class ChecksheetController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User');
        $this->load->model('LocationModel');
        $this->load->model('ChecksheetModel');
        $this->load->model("AuditDashModel");
        $this->load->model("AlarmModel");
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];

        // echo $this->user_id;echo "<br>";echo $this->Authorization;exit;
        // echo base_url();exit;
    }

    public function checksheetDelete($id)
    {
        if($id !=''){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("checksheets","checksheet_id",$id,$deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function checksheetStatus()
    {
        $status = $this->input->post("status");
        $id = $this->input->post("id");
        $statusType = ($status == 'Enable') ? 0 : 1;
        if($id !=''){
            $statusData = array("checksheet_status"=>$statusType, "updated_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("checksheets","checksheet_id",$id,$statusData);
        }
    }
    public function checksheetAccessQrcode()
    {
        $status = $this->input->post("status");
        $id = $this->input->post("id");
        $statusType = ($status == 'Enable') ? 1 : 0;
        if($id !=''){
            $statusData = array("is_checksheet_only_access_qrcode"=>$statusType, "updated_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("checksheets","checksheet_id",$id,$statusData);
        }
    }

    public function checksheetMobilePreview($checksheet_id)
    {
        $url  = site_url()."api/v1/question/list?user_id=".$this->user_id."&checksheet_id=".$checksheet_id;
        $question_list = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        $data['checksheet_id'] = $checksheet_id;
        $data['question_list'] = $question_list;
        $this->load->view("audit/checksheet/checksheet_preview",$data);
    }

    public function checksheet_list()
    {   
        $checksheet_id = $this->input->get("checksheet_id");
        if($checksheet_id){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("checksheets","checksheet_id",$checksheet_id);
            $resource_data = $this->ChecksheetModel->getChecksheetResources($checksheet_id);
            $data['edit_data']->checksheet_resources = $resource_data ? $resource_data->id : "";
            $data['checksheet_id'] = $checksheet_id;
        }
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $userList = $this->ChecksheetModel->getUserListChecksheet($array_arg);
        $resource_list = $this->LocationModel->getResourceListCompanyWise($array_arg);
        $data['checksheet_list'] = $this->ChecksheetModel->CheckSheetList($this->company_id);
        $data['user_list'] = $userList;
        $data['resource_list'] = $resource_list;
        $this->load->view('audit/checksheet/checksheet_list',$data);
    }
    public function checksheet_add()
    {   
        $id = $this->input->post("checksheet_id");
        $checksheet_qr_code = $this->input->post("checksheet_qr_code");
        $checksheet_name = $this->input->post("checksheet_name");
        $checksheet_resources = $this->input->post("checksheet_resources");
        $selected_user_id = $this->input->post("selected_user_id");
        $location_id = $this->input->post("location_id");
        $device_id = $this->input->post("device_id");
        $is_allow_new_audit = $this->input->post("is_allow_new_audit");
        $is_signature = $this->input->post("is_signature");
        $is_section_wise_audit = $this->input->post("is_section_wise_audit");
        $checksheet_approvers = $this->input->post("checksheet_approvers");

        if(!$checksheet_name){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $array_arg_check = array("table"=>"checksheets","fieldname"=>"checksheet_name","id"=>$checksheet_name,"fieldname2"=>"company_id","id2"=>$this->company_id,"fieldnotequal"=>"checksheet_id","fieldnotid"=>$id);
        $array_arg_check['fieldname3'] = "module_id";
        $array_arg_check['id3'] = $this->module_id;
        $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);

        if($already){
            $this->session->set_flashdata('error', 'Name is already exits.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $selected_user_id = $selected_user_id ? implode(',',$selected_user_id) : "";
        $checksheet_approvers = $checksheet_approvers ? implode(',',$checksheet_approvers) : "";

        $insert_array = array(
            "user_id"=>$this->user_id,
            "module_id"=>$this->module_id,
            "company_id"=>$this->company_id,
            "checksheet_name"=>$checksheet_name,
            "selected_user_id"=>$selected_user_id,
            "checksheet_approvers"=>$checksheet_approvers,
            "device_id"=>$device_id,
            "is_allow_new_audit"=>$is_allow_new_audit ? 1 : 0,
            "is_signature"=>$is_signature ? 1 : 0,
            "is_section_wise_audit"=>$is_section_wise_audit ? 1 : 0,
        );

        if($id){     
            $insert_array['updated_at'] = CURRENT_DATETIME; 
            $data_insert_id = $this->Sitefunction->updateData("checksheets","checksheet_id",$id,$insert_array);
            $data_insert_id = $id;
            $this->session->set_flashdata('success', 'Updated Successfully.');
            $url = "admin/checksheet/list";
        }else{
            $insert_array['created_at'] = CURRENT_DATETIME;
            $data_insert_id = $this->Sitefunction->insertData("checksheets",$insert_array);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
            $url = $_SERVER['HTTP_REFERER'];
        }
        /* QR code*/
        $qrdata = array("checksheet_id"=>$data_insert_id,"module_id"=>$this->module_id);
        $qrdata['type'] = "checksheet";
        $checksheet_qr_code = $this->ChecksheetModel->generateQRCodeChecksheet($qrdata);
        $update_qr = array("checksheet_qr_code"=>$checksheet_qr_code);
        $this->Sitefunction->updateData("checksheets","checksheet_id",$id,$update_qr);
        /* QR End*/

        $this->Sitefunction->deleteData("checksheet_department_locations","checksheet_id",$data_insert_id);
        if($data_insert_id && $checksheet_resources){
            foreach ($checksheet_resources as $key => $value) {
                $insert_dl = array("location_id"=>$value,"department_id"=>0,"checksheet_id"=>$data_insert_id);
                $la_inserted = $this->Sitefunction->insertData("checksheet_department_locations",$insert_dl);
            }
        }
        redirect($url);
    }
    /* end */

    //Change made by bhavesh
    public function checksheet_flow_store()
    {
        $id = $this->input->post("checksheet_id");
        $checksheet_qr_code = $this->input->post("checksheet_qr_code");
        $checksheet_name = $this->input->post("checksheet_name");
        $checksheet_resources = $this->input->post("checksheet_resources");
        $selected_user_id = $this->input->post("selected_user_id");
        $location_id = $this->input->post("location_id");
        $device_id = $this->input->post("device_id");
        $is_allow_new_audit = $this->input->post("is_allow_new_audit");
        $is_signature = $this->input->post("is_signature");
        $is_section_wise_audit = $this->input->post("is_section_wise_audit");
        $flowdata = $this->input->post("flowdata");
        $workflow_thumb = $this->input->post("workflow_thumb");
        $flow_new = $this->input->post("flow_new");
        $checksheet_approvers = $this->input->post("checksheet_approvers");
        $checksheet_monitor_users = $this->input->post("checksheet_monitor_users");
		
		# Add By Ankit
		$checksheet_type = $this->input->post("checksheet_type");
		$control_number = $this->input->post("control_number");
		# End By Ankit
		
        if(!$flowdata){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            echo $_SERVER['HTTP_REFERER'];die();
        }
        
        if($checksheet_name){
            $array_arg_check = array("table"=>"checksheets","fieldname"=>"checksheet_name","id"=>$checksheet_name,"fieldname2"=>"company_id","id2"=>$this->company_id,"fieldnotequal"=>"checksheet_id","fieldnotid"=>$id);
            $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);

            if($already){
                $this->session->set_flashdata('error', 'Name is already exits.');
                echo $_SERVER['HTTP_REFERER'];die();
            }
        }

        $selected_user_id = $selected_user_id ? implode(',',$selected_user_id) : "";
        $checksheet_approvers = $checksheet_approvers ? implode(',',$checksheet_approvers) : "";
        $checksheet_monitor_users = $checksheet_monitor_users ? implode(',',$checksheet_monitor_users) : "";
        
        $insert_array = array(
            "user_id"=>$this->user_id,
            "module_id"=>$this->module_id,
            "company_id"=>$this->company_id,
            "checksheet_name"=>$checksheet_name ? $checksheet_name : "New Checksheet",
            "selected_user_id"=>$selected_user_id,
            "checksheet_approvers"=>$checksheet_approvers,
            "device_id"=>$device_id ? $device_id : "",
            "is_allow_new_audit"=>$is_allow_new_audit ? 1 : 0,
            "is_signature"=>$is_signature ? 1 : 0,
            "is_section_wise_audit"=>$is_section_wise_audit ? 1 : 0,
            "flowdata"=>$flowdata,
			"checksheet_type"=>$checksheet_type,
            "control_number"=>$control_number,
            "checksheet_monitor_users"=>$checksheet_monitor_users
        );

        if($flow_new == 1){
            $insert_array['flowy_new'] = 1; 
        }

        if($id){
            $insert_array['updated_at'] = CURRENT_DATETIME; 
            if($workflow_thumb){
                $workflow_thumb = substr(explode(";",$workflow_thumb)[1], 7);
                $target=$checksheet_id.'.png';
                @file_put_contents('uploads/checksheet/'.$target, base64_decode($workflow_thumb));
                $insert_array['workflow_thumb']=$target;
            }

            $data_insert_id = $this->Sitefunction->updateData("checksheets","checksheet_id",$id,$insert_array);
            $data_insert_id = $id;

            $this->session->set_flashdata('success', 'Updated Successfully.');
            //$url = site_url()."admin/checksheet/flow/list";
            $url = site_url()."admin/process/flow/create/new?checksheet_id=".$id;
        }else{
            $insert_array['created_at'] = CURRENT_DATETIME;
            $data_insert_id = $this->Sitefunction->insertData("checksheets",$insert_array);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
            //$url = site_url()."admin/checksheet/flow/list";
            $url = site_url()."admin/process/flow/create/new?checksheet_id=".$data_insert_id;


            $update_data = array("checksheet_name"=>$checksheet_name ? $checksheet_name : "New checksheet-".$data_insert_id);

            /* QR code*/
            $qrdata = array("checksheet_id"=>$data_insert_id,"module_id"=>$this->module_id);
            $qrdata['type'] = "checksheet";
            $checksheet_qr_code = $this->ChecksheetModel->generateQRCodeChecksheet($qrdata);
            $update_data["checksheet_qr_code"] = $checksheet_qr_code;
            /* QR End*/
            
            if($workflow_thumb){
                $workflow_thumb = substr(explode(";",$workflow_thumb)[1], 7);
                $target=$data_insert_id.'.png';
                @file_put_contents('uploads/checksheet/'.$target, base64_decode($workflow_thumb));
                $update_data['workflow_thumb'] = $target;
            }
            
            $this->Sitefunction->updateData("checksheets","checksheet_id",$data_insert_id,$update_data);
        }

        $this->Sitefunction->deleteData("checksheet_department_locations","checksheet_id",$data_insert_id);
        if($data_insert_id && $checksheet_resources){
            $checksheet_resources = explode(',',$checksheet_resources[0]);
            $checksheet_resources = is_array($checksheet_resources) ? array_filter($checksheet_resources) : [];
            foreach ($checksheet_resources as $key => $value) {
                $insert_dl = array("location_id"=>$value,"department_id"=>0,"checksheet_id"=>$data_insert_id);
                $la_inserted = $this->Sitefunction->insertData("checksheet_department_locations",$insert_dl);
            }
        }

        echo $url;
    }
    public function create_process_flow_view()
    {

        //@Nilesh@27022026#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();


        // @Nilesh@25082025##-get theme type(newUi/OldUI) from the user login 
        $user_data = $this->session->userdata("is_user_logged_in");
        $selected_theme = isset($user_data['selected_theme']) ? $user_data['selected_theme'] : 1;

        $fvfflowview = $this->input->get("flowview");
        $data['checksheet_list'] = $this->ChecksheetModel->CheckSheetListFlowNew($this->company_id);
        $data['alarm_list'] = $this->AlarmModel->alarmListFlowNew($this->company_id);
        $data['alarm_list_new'] = $this->AlarmModel->alarmListFlowNew($this->company_id,"1");
        // echo "<pre>";print_r($data);exit();
        $data['flowview'] = $fvfflowview;

        if(isset($selected_theme) && $selected_theme == 1){
            $this->load->view('audit/checksheet/checksheet_flow/process_flow_view_old',$data);
        }else{
            $this->load->view('audit/checksheet/checksheet_flow/process_flow_view',$data);
        }

        // $this->load->view('audit/checksheet/checksheet_flow/process_flow_view',$data);
    }
    public function checksheetMobilePreviewPop($checksheet_id)
    {
        $url  = site_url()."api/v1/question/list?user_id=".$this->user_id."&checksheet_id=".$checksheet_id;
        $question_list = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        $data['checksheet_id'] = $checksheet_id;
        $data['question_list'] = $question_list;
        $this->load->view("audit/checksheet/checksheet_preview_popup",$data);
    }
    public function process_flow_create_new()
    {   
        //@Nilesh@27022026#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();
        // end
        $checksheet_id = $this->input->get("checksheet_id");
        $process_flow_type = $this->input->get('type');
        $data['process_flow_type'] = $process_flow_type;
        $data['edit_data'] = "";
        if($checksheet_id){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("checksheets","checksheet_id",$checksheet_id);
            $resource_data = $this->ChecksheetModel->getChecksheetResources($checksheet_id);
            $data['edit_data']->checksheet_resources = $resource_data ? $resource_data->id : "";
            $data['checksheet_id'] = $checksheet_id;
            $approver_data = $this->ChecksheetModel->getChecksheetApporverList($checksheet_id);
        }
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"iot_enable"=>true);
        $resource_list = $this->LocationModel->getResourceListCompanyWise($array_arg);
        $userList = $this->User->getUserlistResponsiblity($array_arg);
        
        $data['user_list'] = $userList;
        $data['resource_list'] = $resource_list;
        $data['module_id'] = $this->module_id;
        $alarm_id = $this->input->get('alarm_id');
        $data['alarmdata'] = "";
        if($alarm_id){
            $data['alarmdata'] = $this->Sitefunction->getIdWiseData("alarms","alarm_id",$alarm_id);
            $data['process_flow_type'] = !empty($data['alarmdata']) && $data['alarmdata']->alarm_type == '1' ? 'checksheet' : 'iot';
            if($data['process_flow_type'] == 'checksheet'){
                $data['checksheet_id'] = $alarm_id;
            }else{
                $data['alarm_id'] = $alarm_id;
            }
            $parameter_data = $this->AlarmModel->getParameterData($data['alarmdata']->parameter_id);
            $data['alarmdata']->parameter_name = "";
            $data['alarmdata']->parameter_type = "";
            if(!empty($parameter_data)){
                $data['alarmdata']->parameter_name = $parameter_data ? $parameter_data->tag_type : "";
                $data['alarmdata']->parameter_type = $parameter_data ? $parameter_data->parameter_name : "";
            }
        }

        
        //echo "<pre>"; print_r($data); die;
        $this->load->view('audit/checksheet/checksheet_flow/process_flow_create_new',$data);
    }
    /* end bhavesh */

    // Not in use
    public function checksheetClone($checksheet_id)
    {
        $checksheet_data = $this->Sitefunction->getIdWiseData("checksheets","checksheet_id",$checksheet_id);
        if($checksheet_data !=''){
            $insert_checksheet = array(
                "checksheet_name"=>$checksheet_data->checksheet_name."-Copy",
                "user_id"=>$checksheet_data->user_id,
                "plant_id"=>$checksheet_data->plant_id,
                "module_id"=>$checksheet_data->module_id,
                "checksheet_status"=>$checksheet_data->checksheet_status,
                "is_section_wise_audit"=>$checksheet_data->is_section_wise_audit,
                "deleted_at"=>$checksheet_data->deleted_at,
                "created_at"=>CURRENT_DATETIME,
                "updated_at"=>CURRENT_DATETIME
            );
            $checksheet_id_new = $this->Sitefunction->insertData("checksheets",$insert_checksheet);
            
            /* department and locations*/
            $department_location = $this->ChecksheetModel->checksheetDepartmentLocation($checksheet_id);
            if($department_location !='' && !empty($department_location)){
                foreach ($department_location as $key => $value) {
                    $insert_depart_loca = array(
                        "checksheet_id"=>$checksheet_id_new,
                        "department_id"=>$value->department_id,
                        "location_id"=>$value->location_id,
                        "created_at"=>CURRENT_DATETIME,
                        "updated_at"=>CURRENT_DATETIME,
                    );

                    /* QR code*/
                    $qrdata = $insert_depart_loca;
                    $qrdata['module_id'] = $checksheet_data->module_id;
                    $qrdata['type'] = "checksheet";
                    $insert_depart_loca['checksheet_qrcode'] = $this->ChecksheetModel->generateQRCodeChecksheet($qrdata);
                    /* QR End*/

                    $this->Sitefunction->insertData("checksheet_department_locations",$insert_depart_loca);
                }
            }
            /* end */

            /* checksheet approver */
            $checksheet_approvers = $this->ChecksheetModel->getChecksheetApporverListforClone($checksheet_id);
            if($checksheet_approvers !='' && !empty($checksheet_approvers)){
                foreach ($checksheet_approvers as $key => $value) {
                    $insert_check_approver = array(
                        "checksheet_id"=>$checksheet_id_new,
                        "approver_id"=>$value->approver_id,
                        "reviewer_id"=>$value->reviewer_id,
                        "created_at"=>CURRENT_DATETIME,
                        "updated_at"=>CURRENT_DATETIME,
                    );

                    $this->Sitefunction->insertData("checksheet_approvers",$insert_check_approver);
                }
            }
            /* end */

            /* questions and options */
            $checksheet_question = $this->ChecksheetModel->getChecksheetQuestionList($checksheet_id);
            if($checksheet_question !='' && !empty($checksheet_question)){
                foreach ($checksheet_question as $key => $value) {
                    $insert_question = array(
                        "checksheet_id"=>$checksheet_id_new,
                        "user_id"=>$value->user_id,
                        "section_id"=>$value->section_id,
                        "question_name"=>$value->question_name,
                        "question_info"=>$value->question_info,
                        "question_image"=>$value->question_image,
                        "answer_type"=>$value->answer_type,
                        "is_value"=>$value->is_value,
                        "is_description"=>$value->is_description,
                        "number_min_range"=>$value->number_min_range,
                        "number_max_range"=>$value->number_max_range,
                        "scoring_min_range"=>$value->scoring_min_range,
                        "scoring_max_range"=>$value->scoring_max_range,
                        "is_critical_point_mapping"=>$value->is_critical_point_mapping,
                        "show_external_view_flag"=>$value->show_external_view_flag,
                        "is_number_range"=>$value->is_number_range,
                        "is_scoring_value"=>$value->is_scoring_value,
                        "order_sequence"=>$value->order_sequence,
                        "map_assets_id"=>$value->map_assets_id,
                        "global_tag_id"=>$value->global_tag_id,
                        "question_status"=>$value->question_status,
                        "created_at"=>CURRENT_DATETIME,
                        "updated_at"=>CURRENT_DATETIME,
                        "deleted_at"=>$value->deleted_at,
                    );
                    
                    $question_id_new = $this->Sitefunction->insertData("questions",$insert_question);
                    $checksheet_question_option = $this->ChecksheetModel->getQuestionOptions($value->question_id);
                    if($checksheet_question_option !='' && !empty($checksheet_question_option)){
                        foreach ($checksheet_question_option as $key => $value_op) {
                            $insert_option = array(
                                "ans_option_name"=>$value_op->ans_option_name,
                                "ans_option_note"=>$value_op->ans_option_note,
                                "answer_type"=>$value_op->answer_type,
                                "question_id"=>$question_id_new,
                                "created_at"=>CURRENT_DATETIME,
                                "updated_at"=>CURRENT_DATETIME
                            );

                            $question_option_id = $this->Sitefunction->insertData("question_answer_options",$insert_option);
                        }
                    }
                }
            }
            /* end */

            $this->session->set_flashdata('success', 'Checksheet Clone Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    //Kiran : Alarm Form Closure Start : 04052022
    public function mapClosureForm(){
        $this->load->model('AlarmModel');
        $alarm_id = $this->input->get("alarm_id");
        $modules = $this->AlarmModel->getClosureFormModules(array("company_id"=>$this->company_id));
        $alarm_data = $this->Sitefunction->fetchData("alarms",array("alarm_id"=>$alarm_id),"alarm_name,alarm_id,closure_module_id,closure_form_id")[0] ?? "";
        $this->load->view("audit/checksheet/checksheet_flow/map_form_alarm",["alarm_data"=>$alarm_data,"modules"=>$modules]);
    }
    public function mapClosureFormsList(){
        $this->load->model('AlarmModel');
        $module_id = $this->input->get("module_id");
        $moduleId = !empty($module_id) && is_array($module_id) ? $module_id[0] : $module_id;

        $forms = $this->AlarmModel->getClosureForms(array("module_id"=>$moduleId));
        // echo $this->db->last_query();
        // echo "<pre>";print_r($forms);exit;
        print_r(json_encode($forms));
    }
    public function mapClosureFormStore(){
        // echo "<pre>";print_r($this->input->post());exit;
        $alarm_id = $this->input->post("alarm_id");
        $closure_module_id = $this->input->post("closure_module_id");
        $closure_form_id = $this->input->post("closure_form_id"); 


        if(!$alarm_id || !$closure_module_id || !$closure_form_id) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        $update = array(
            "closure_module_id"=>$closure_module_id,
            "closure_form_id"=>$closure_form_id
        );

        $this->Sitefunction->updateData("alarms","alarm_id",$alarm_id,$update);

        $this->session->set_flashdata('success', 'Checksheet Clone Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }
    public function deleteClosureForm(){
        $alarm_id = $this->input->get("alarm_id");
        $update = array(
            "closure_module_id"=>null,
            "closure_form_id"=>null
        );
        $this->Sitefunction->updateData("alarms","alarm_id",$alarm_id,$update);
        redirect($_SERVER['HTTP_REFERER']);
    }
     // @Maulik@18122024 -##issendtomaster
    public function sendToMaster()
    {
        $alaram_id = $this->input->post('alaram_id');
        $baseUrl = site_url();
        $user_id = $this->user_id;

        $arg['baseUrl'] = $baseUrl;

        $data["alaram_id"] = $alaram_id;
        $data["baseUrl"] = $baseUrl;
        $data["user_id"] = $user_id;
        $data["token"] = $this->generateJWTtoken($arg);
        // echo '<pre>';print_r($data);exit;
        if ($alaram_id) {
            $url = "https://qa.dfos.co/dfos-master/api/v1/alaram/workflow/sendToMaster";
            $api_response = $this->Sitefunction->callAPI("POST", $url, $data, $this->Authorization, "return_status");
            
            if (isset($api_response->status) && $api_response->status === "success") {
                // Success scenario
                $update_clm = array("is_sendtomaster" => 1);
                $this->Sitefunction->updateData("alarms", "alarm_id", $alaram_id, $update_clm);
                echo json_encode([
                    'success' => true,
                    'message' => $api_response->message
                ]);
            } else {
                // Error scenario
                echo json_encode([
                    'success' => false,
                    'message' => isset($api_response->message) ? $api_response->message : 'An error occurred'
                ]);
            }
            exit;
        } else {
            echo json_encode([
                'success' => false,
                'message' => "Alarm id not found"
            ]);
        }
    } 
    // @Nilesh@10042025 ## function to generate token
    public function generateJWTtoken($arg)
    {
        $payload = [
            'iss' => rtrim($arg['baseUrl'], '/'), // Issuer
            'aud' => rtrim($arg['baseUrl'], '/'), // Audience
            'iat' => time(),           // Issued at (current time)
            'exp' => time() + 3600,    // Expiration time (1 hour from now)
            'user_id' => $this->user_id,          // Custom claim: User ID
            'role' => 'admin'          // Custom claim: Role
        ];
        $this->config->load('integrations', true);
        $secretkey = $this->config->item('jwt_hs256_secret', 'integrations');
        $jwt = JWT::encode($payload, $secretkey, 'HS256');
        return $jwt;
    }

     //@Nilesh@23042025 - Workflow Update status
    public function updateAlarmStatus(){ 
        $alarm_id = $this->input->get("alarm_id"); 
        $status = $this->input->get("status");
        $data = array('alarm_process_status'=>$status);

        return $this->Sitefunction->updateData("alarms","alarm_id",$alarm_id,$data);
    }

    #@nilesh@23122025# clone checksheet store
    public function cloneChecksheet(){
        //@Nilesh@27022026#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();
        // end
        $postData = $this->input->post();
        $checksheet_id = $postData['checksheet_id'] ?? null;
        $select_option = $postData['select_option'] ?? null;
        $remark = $postData['remark'] ?? null;

        if($checksheet_id && $remark){
            $workflow_data = $this->SitefunctionIot->get_data_by_id("alarms","alarm_id",$checksheet_id)[0] ?? null;
            if($workflow_data){
                unset($workflow_data->alarm_id);
                unset($workflow_data->created_at);
                unset($workflow_data->updated_at);
                $workflow_data->alarm_name = $workflow_data->alarm_name. ' - Copy';
                if($select_option != 'with_resource'){
                    unset($workflow_data->resource_id);
                    unset($workflow_data->parameter_id);
                }
                $workflow_data->alarm_process_status = 0;
                $workflow_data->clone_alarm_id = $checksheet_id;
                $workflow_data->clone_remark = $remark;
                $workflow_data->created_at = CURRENT_DATETIME;
                $workflow_data->updated_at = CURRENT_DATETIME;

                $this->SitefunctionIot->insertData("alarms",$workflow_data);
                $this->session->set_flashdata('success', 'Checksheet Clone Successfully.');
                // echo "<pre>";print_r($workflow_data);exit;
            }
        }else{
            $this->session->set_flashdata('error', 'Please complete all fields.');
        }
        redirect($_SERVER['HTTP_REFERER']);
    }
}

?>