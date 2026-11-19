<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class AlarmController extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model("AlarmModel");
        $this->load->model("LocationModel");
		$this->load->library('Curl');
        $this->load->model('ImageUpload');
        $this->load->model("AuditDashModel");
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata("company_data")['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
    }

    public function alarm_list()
    {   
        $alarm_id = $this->input->get("alarm_id");
        $resource_id = $this->input->get("resource_id");
        $fromdate = date('Y-m-d',strtotime('-7 days'));
        $todate = date('Y-m-d');
        if($alarm_id){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("alarms","alarm_id",$alarm_id);
            $data['alarm_id'] = $alarm_id;
        }
        if($resource_id){
            $data['resourceData'] = $this->Sitefunction->getIdWiseData("locations","location_id",$resource_id);
            // echo "<pre>";print_r($data['resourceData']);exit;location_name
        }
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $userList = $this->AlarmModel->getUserListAlarm($array_arg);
        $resource_list = $this->LocationModel->getResourceListCompanyWise($array_arg);
        $array_arg['resource_id'] = $resource_id;
        $array_arg['fromdate'] = $fromdate;
        $array_arg['todate'] = $todate;
        $data['alarm_list'] = $this->AlarmModel->listAlarmNew($array_arg);
        // $data['alarm_list'] = $this->AlarmModel->alarmListNew($this->module_id,$this->company_id,$resource_id);
         // echo $this->db->last_query();
        // echo "<pre>";print_r($data['alarm_list']);exit;
        $data['user_list'] = $userList;
        $data['resource_list'] = $resource_list;
        $data['resource_id'] = $resource_id;
        $this->load->view('alarm/iot_alarm_list',$data);
    }
    public function alarm_list_filter(){
        $fromdate = $this->input->get('fromdate');
        $todate = $this->input->get('todate');
        $resource_id = $this->input->get("resource_id");
        if($fromdate != '' && $todate != ''){
            $fromdate = date('Y-m-d',strtotime($fromdate));
            $todate = date('Y-m-d',strtotime($todate));
        }else{
            $fromdate = date('Y-m-d',strtotime('-7 days'));
            $todate = date('Y-m-d');
        }
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"fromdate"=>$fromdate,"todate"=>$todate,"resource_id"=>$resource_id);

        $data['alarm_list'] = $this->AlarmModel->listAlarmNew($array_arg);
        // echo $this->db->last_query();
        // echo "<pre>";print_r($data['alarm_list']);exit;
        $this->load->view('alarm/iot_alarm_list_filter_new',$data);
    }
    
    public function alarm_store()
    {
        $id = $this->input->post("alarm_id");
        $alarm_name = $this->input->post("alarm_name");
        $parameter_id = $this->input->post("parameter_id");
        $alarm_users = $this->input->post("alarm_users");
        $resource_id = $this->input->post("resource_id");
        
        if(!$alarm_name || !$parameter_id || !$resource_id || !$alarm_users){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $array_arg_check = array("table"=>"alarms","fieldname"=>"alarm_name","id"=>$alarm_name,"fieldname2"=>"company_id","id2"=>$this->company_id,"fieldnotequal"=>"alarm_id","fieldnotid"=>$id);
        $array_arg_check['fieldname3'] = "module_id";
        $array_arg_check['id3'] = $this->module_id;
        $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);
        
        if($already){
            $this->session->set_flashdata('error', 'Name is already exits.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $alarm_users = $alarm_users ? implode(',',$alarm_users) : "";
        
        $insert_array = array(
            "module_id"=>$this->module_id,
            "company_id"=>$this->company_id,
            "resource_id"=>$resource_id,
            "parameter_id"=>$parameter_id,
            "alarm_name"=>$alarm_name,
            "alarm_status"=>0,
            "alarm_users"=>$alarm_users,
        );
        
        if($id){     
            $insert_array['updated_at'] = CURRENT_DATETIME; 
            $data_insert_id = $this->Sitefunction->updateData("alarms","alarm_id",$id,$insert_array);
            $data_insert_id = $id;
            $this->session->set_flashdata('success', 'Updated Successfully.');
            $url = "admin/alarm/list";
            redirect($url);die();
        }
        $insert_array['created_at'] = CURRENT_DATETIME;
        $data_insert_id = $this->Sitefunction->insertData("alarms",$insert_array);
        $this->session->set_flashdata('success', 'Inserted Successfully.');
        $url = $_SERVER['HTTP_REFERER'];
        redirect($url);
    }
    
    public function alarm_delete($id){
        //@Nilesh@27022026#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();
        // end
        if($id !=''){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("alarms","alarm_id",$id,$deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    function getParametersFromResource(){
        $resource_id = $this->input->get("resource_id");
        $type = $this->input->get("type");
        $typeChk = ($type) ? $type : false;
        if($resource_id){
            $parameters = $this->AlarmModel->getParametersOfResource($resource_id,$typeChk);
            print_r(json_encode($parameters));
        }
    }
    /* end */

    public function alarm_gui_create()
    {   
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $userList = $this->AlarmModel->getUserListAlarm($array_arg);
        $resource_list = $this->LocationModel->getResourceListCompanyWise($array_arg);
        $data['alarm_list'] = $this->AlarmModel->alarmListGui($this->company_id);
        $data['user_list'] = $userList;
        $data['resource_list'] = $resource_list;

        /*gui flow*/
        $module_flow_id = $this->input->get('module_flow_id');
        $alarm_id = $this->input->get('alarm_id');
        $array = array('module_id'=>$this->module_id, 'module_flow_id'=>$module_flow_id);
        $module_flow = $this->Sitefunction->fetchData("module_flow_alarms",$array);
        $data['alarmdata'] = "";
        if($alarm_id){
            $data['alarmdata'] = $this->Sitefunction->getIdWiseData("alarms","alarm_id",$alarm_id);
            $data['alarm_id'] = $alarm_id;
            $data['module_flow_id'] = $module_flow_id;
        }

        $data['module_flow'] = $module_flow;
        $data['module_id'] = $this->module_id;

        $this->load->view('alarm/alarm_gui_create',$data);
    }

    public function saveAlarmGui()
    {   
        $module_id = $this->input->post("module_id");
        $module_flow_id = $this->input->post("module_flow_id");
        $elements = $this->input->post("object");
        $alarm_name = $this->input->post("alarm_name");
        $alarm_id = $this->input->post("alarm_id");
        $alarm_users = $this->input->post("alarm_users");
        $alarm_users = $alarm_users ? implode(',',$alarm_users) : "";
        $resource_id = $this->input->post("resource_id");
        $parameter_id = $this->input->post("parameter_id");
        $alarm_workflow_thumb = $this->input->post("alarm_workflow_thumb");
        $data = json_encode($elements);
        if(!$alarm_users || !$resource_id || !$parameter_id){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            echo $_SERVER['HTTP_REFERER'];die();
        }
                
        $insert_array = array(
            "module_id"=>$module_id,
            "company_id"=>$this->company_id,
            "resource_id"=>$resource_id,
            "parameter_id"=>$parameter_id,
            "alarm_name"=>$alarm_name ? $alarm_name : "New alarm",
            "alarm_status"=>0,
            "alarm_users"=>$alarm_users,
        );

        if($alarm_id){
            $flow_update_array['updated_at'] = CURRENT_DATETIME; 
            $flow_update_array['flow_data'] = $data;

            $this->Sitefunction->updateData("module_flow_alarms","module_flow_id",$module_flow_id,$flow_update_array);
            $insert_array['updated_at'] = CURRENT_DATETIME;
            if($alarm_workflow_thumb){
                $alarm_workflow_thumb = substr(explode(";",$alarm_workflow_thumb)[1], 7);
                $target=$alarm_id.'.png';
                @file_put_contents('uploads/alarms/gui/'.$target, base64_decode($alarm_workflow_thumb));
                $insert_array['alarm_workflow_thumb']=$target;
            }

            $this->Sitefunction->updateData("alarms","alarm_id",$alarm_id,$insert_array);
            $this->session->set_flashdata('success', 'Updated Successfully.');

            echo site_url()."admin/alarm/create/gui";die();
        }else{
            $insert_array['created_at'] = CURRENT_DATETIME;
            $alarm_id = $this->Sitefunction->insertData("alarms",$insert_array);
            $flow_array = array(
                "alarm_id"=>$alarm_id,
                "company_id"=>$this->company_id,
                "site_id"=>0,
                "plant_id"=>0,
                "module_id"=>$module_id,
                "user_id"=>$this->user_id,
                "flow_data"=>$data,
                "created_at"=>CURRENT_DATETIME
            );
            $data_insert_id = $this->Sitefunction->insertData("module_flow_alarms",$flow_array);

            $update_data = array("alarm_name"=>$alarm_name ? $alarm_name : "New alarm-".$alarm_id);
            if($alarm_workflow_thumb){
                $alarm_workflow_thumb = substr(explode(";",$alarm_workflow_thumb)[1], 7);
                $target=$alarm_id.'.png';
                @file_put_contents('uploads/alarms/gui/'.$target, base64_decode($alarm_workflow_thumb));
                $update_data['alarm_workflow_thumb'] = $target;
            }
            $this->Sitefunction->updateData("alarms","alarm_id",$alarm_id,$update_data);

            $this->session->set_flashdata('success', 'Inserted Successfully.');
            echo $_SERVER['HTTP_REFERER'];
        }
    }

    /* new flow */
    public function alarm_flow_list(){
        $data['alarm_list'] = $this->AlarmModel->alarmListFlow($this->company_id);
        $this->load->view('alarm/alarm_flow/alarm_flow_list',$data);
    }
    
    public function alarm_flow_create()
    {   
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $userList = $this->AlarmModel->getUserListAlarm($array_arg);
        $resource_list = $this->LocationModel->getResourceListCompanyWise($array_arg);
        $data['alarm_list'] = $this->AlarmModel->alarmListGui($this->company_id);
        $data['user_list'] = $userList;
        $data['resource_list'] = $resource_list;
        /*gui flow*/
        $alarm_id = $this->input->get('alarm_id');
        $data['alarmdata'] = "";
        if($alarm_id){
            $data['alarmdata'] = $this->Sitefunction->getIdWiseData("alarms","alarm_id",$alarm_id);
            $data['alarm_id'] = $alarm_id;            
        }
        $data['module_id'] = $this->module_id;
        $this->load->view('alarm/alarm_flow/alarm_flow_create',$data);
    }
    
    //Change made by bhavesh
    public function alarm_flow_store()
    {   
        // echo "<pre>";print_r($this->input->post());exit();
        $module_id = $this->input->post("module_id");
        $alarm_name = $this->input->post("alarm_name");
        $alarm_id = $this->input->post("alarm_id");
        $alarm_users = $this->input->post("alarm_users");
        $alarm_users = $alarm_users ? implode(',',$alarm_users) : "";
        $alarm_approvers = $this->input->post("alarm_approvers");
        $alarm_type = $this->input->post("alarm_type");
        $alarm_approvers = $alarm_approvers ? implode(',',$alarm_approvers) : "";
        $resource_id = $this->input->post("resource_id");
        $parameter_id = $this->input->post("parameter_id");
        $alarm_workflow_thumb = $this->input->post("alarm_workflow_thumb");
        $flowdata = $this->input->post("flowdata");
        $flow_new = $this->input->post("flow_new");
        $data = json_encode($elements);

        if(!$alarm_users || !$resource_id || !$flowdata){ //|| !$parameter_id
            $this->session->set_flashdata('error', 'Please complete all fields.');
            echo $_SERVER['HTTP_REFERER'];die();
        }

        if($alarm_name){
            $array_arg_check = array("table"=>"alarms","fieldname"=>"alarm_name","id"=>$alarm_name,"fieldname2"=>"company_id","id2"=>$this->company_id,"fieldnotequal"=>"alarm_id","fieldnotid"=>$alarm_id);
            $array_arg_check['fieldname3'] = "module_id";
            $array_arg_check['id3'] = $this->module_id;
            $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);
            
            if($already){
                $this->session->set_flashdata('error', 'Name is already exits.');
                echo $_SERVER['HTTP_REFERER'];die();
            }
        }

        $insert_array = array(
            "module_id"=>$module_id,
            "company_id"=>$this->company_id,
            "resource_id"=>$resource_id,
            "parameter_id"=>$parameter_id,
            "alarm_name"=>$alarm_name ? $alarm_name : "New alarm",
            "alarm_status"=>0,
            "alarm_users"=>$alarm_users,
            "approver_users"=>$alarm_approvers,
            "flowdata"=>$flowdata,
            "alarm_type" => !empty($alarm_type) ? $alarm_type : '0',
        );

        if($flow_new == 1){
            $insert_array['flowy_new'] = 1; 
        }
        
        if($alarm_id){
            $insert_array['updated_at'] = CURRENT_DATETIME;
            if($alarm_workflow_thumb){
                $alarm_workflow_thumb = substr(explode(";",$alarm_workflow_thumb)[1], 7);
                $target=$alarm_id.'.png';
                @file_put_contents('uploads/alarms/gui/'.$target, base64_decode($alarm_workflow_thumb));
                $insert_array['alarm_workflow_thumb']=$target;
            }

            $this->Sitefunction->updateData("alarms","alarm_id",$alarm_id,$insert_array);
            $this->session->set_flashdata('success', 'Updated Successfully.');
            /*
            *Nilesh 26/04/2023
            *Check Ank Analog data if found update tag id
            */
            $checkAlarm = $this->SitefunctionIot->get_data_by_id("ank_analog","alarm_id",$alarm_id,"*")[0] ?? "";
            if(!empty($checkAlarm)){
                $this->Sitefunction->updateData("ank_analog","analog_id",$checkAlarm->analog_id,array("tag_id"=>$parameter_id));
            }

            echo site_url()."admin/process/flow/create/new?alarm_id=".$alarm_id;die();
        }else{
            $insert_array['created_at'] = CURRENT_DATETIME;
            $alarm_id = $this->Sitefunction->insertData("alarms",$insert_array);

            $update_data = array("alarm_name"=>$alarm_name ? $alarm_name : "New alarm-".$alarm_id);
            if($alarm_workflow_thumb){
                $alarm_workflow_thumb = substr(explode(";",$alarm_workflow_thumb)[1], 7);
                $target=$alarm_id.'.png';
                @file_put_contents('uploads/alarms/gui/'.$target, base64_decode($alarm_workflow_thumb));
                $update_data['alarm_workflow_thumb'] = $target;
            }
            $this->Sitefunction->updateData("alarms","alarm_id",$alarm_id,$update_data);

            $this->session->set_flashdata('success', 'Inserted Successfully.');
            echo site_url()."admin/process/flow/create/new?alarm_id=".$alarm_id;die();
        }
    }
	
	
	/**************************Ankit Code*****************************************/
	public function infoModelPopupData()
	{
		if(!empty($_GET) && $_GET != '')
		{
			$id = $_GET['info_id'];
			$resultData = $this->AlarmModel->alarmListPopUp($this->module_id,$id);
			
			$response  = '<table border="0" width="100%">';
			$response .=	'<thead>';
			$response .=	'<tr>';
			$response .=	'<th title="Field #2">';
			$response .=	'Parameter Value';
			$response .=	'</th>';
			$response .=	'<th title="Field #2">';
			$response .=	'Alarm Name Name';
			$response .=	'</th>';
			$response .=	'<th title="Field #2">';
			$response .=	'Resource';
			$response .=	'</th>';
			$response .=	'<th title="Field #2">';
			$response .=	'Parameter Type';
			$response .=	'</th>';
			$response .=	'<th title="Field #2">';
			$response .=	'User Name';
			$response .=	'</th>';
			$response .=	'<th title="Field #2">';
			$response .=	'Description';
			$response .=	'</th>';
			$response .=	'<th title="Field #2">';
			$response .=	'Email';
			$response .=	'</th>';
			$response .=	'<th title="Field #2">';
			$response .=	'Date Time';
			$response .=	'</th>';
			$response .=	'</tr>';
			$response .=	'</thead>';
			$response .=	'<tbody>';
			
				foreach($resultData as $responce)
				{
					$response .= '<tr>';
					$response .= '<td>'.htmlspecialchars((string) $responce->tag_value, ENT_QUOTES, 'UTF-8').'</td>';
					$response .= '<td>'.htmlspecialchars((string) $responce->alarm_name, ENT_QUOTES, 'UTF-8').'</td>';
					$response .= '<td>'.htmlspecialchars((string) $responce->location_name, ENT_QUOTES, 'UTF-8').'</td>';
					$response .= '<td>'.htmlspecialchars((string) $responce->parameter_name, ENT_QUOTES, 'UTF-8').'</td>';
					$response .= '<td>'.htmlspecialchars((string) $responce->firstname, ENT_QUOTES, 'UTF-8').' '.htmlspecialchars((string) $responce->lastname, ENT_QUOTES, 'UTF-8').'</td>';
					$response .= '<td>'.htmlspecialchars((string) $responce->description, ENT_QUOTES, 'UTF-8').'</td>';
					$response .= '<td>'.htmlspecialchars((string) $responce->email, ENT_QUOTES, 'UTF-8').'</td>';
					$response .= '<td>'.htmlspecialchars((string) $responce->created_at, ENT_QUOTES, 'UTF-8').'</td>';
					$response .= '</tr>';
				}
				
			$response .= '</tbody>';
			$response .= '</table>';
			echo $response;
		}
	}
	
	public function tableIotAlarmListFilter()
	{   
        $fromdate = $this->input->get('fromdate');
        $todate = $this->input->get('todate');
        $resource_id = $this->input->get("resource_id");
        if($fromdate != '' && $todate != ''){
            $fromdate = date('Y-m-d',strtotime($fromdate));
            $todate = date('Y-m-d',strtotime($todate));
        }else{
            $fromdate = date('Y-m-d',strtotime('-7 days'));
            $todate = date('Y-m-d');
        }
        if($resource_id){
            $data['resourceData'] = $this->Sitefunction->getIdWiseData("locations","location_id",$resource_id);
        }

        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"fromdate"=>$fromdate,"todate"=>$todate,"resource_id"=>$resource_id);

        $data['alarm_list'] = $this->AlarmModel->listAlarmNew($array_arg);
        $this->load->view('alarm/iot_alarm_list_filter_new',$data);
		// $data['all_alarm_list_filter'] = $this->AlarmModel->alarmListFilterNew($this->module_id,$this->company_id,$resource_id);
		// $this->load->view('alarm/all_alarm_list_filter',$data);
	}
	
	public function tableIotTriggerFilter()
	{
		// $alarm_id = $_GET['alarm_id'];
        $alarm_id = $this->input->get('alarm_id');
        $fromdate = $this->input->get('fromdate');
        $todate = $this->input->get('todate');
        if($fromdate != '' && $todate != ''){
            $fromdate = date('Y-m-d',strtotime($fromdate));
            $todate = date('Y-m-d',strtotime($todate));
        }else{
            $fromdate = "";
            $todate = "";
        }
        $data['alarm_id'] = $alarm_id;
        $post = array("fromdate"=>$fromdate,"todate"=>$todate);
		$data['trigger_list_filter'] = $this->AlarmModel->triggerListMailDataFilter($this->module_id,$this->company_id,$alarm_id,$post);
		$this->load->view('alarm/trigger_list_filter',$data);
	}
	
	public function sendMailNotificationList()
	{
		if(!empty($this->uri->segment(4)) && $this->uri->segment(4) !='')
		{
			$alarm_id = $this->uri->segment(4);
            $fromdate = date('Y-m-d',strtotime('-6 day'));
            $todate = date('Y-m-d');
            $post = array("fromdate"=>$fromdate,"todate"=>$todate);
            // echo "<pre>";print_r($post);exit();
            // $data['result'] = $this->AlarmModel->triggerListMailDataFilter($this->module_id,$this->company_id,$alarm_id,$post);
            $data['alarmData'] = $this->Sitefunction->getIdWiseData("alarms","alarm_id",$alarm_id);
            $data['alarm_id'] = $alarm_id;
            // echo "<pre>";print_r($data);exit();
			// $this->load->view('alarm/alarm_list_new',$data);
            $this->load->view('alarm/alarm_trigger_list',$data);
		}
	}

    // @Nilesh@24022026@query optimization alarm trigger list 
    public function alarmTriggerListing(){
        $postData = $this->input->post();
        $fromdate = $postData['fromdate'];
        $todate = $postData['todate'];
        $alarm_id = $postData['alarm_id'];
        ## Read value
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length']; // Rows display per page
        $searchValue = $postData['search']['value']; // Search value

        $columnIndex = $postData['order'][0]['column']; // Column index
        $columnDir = $postData['order'][0]['dir'];      // 'asc' or 'desc'
        $columnName = $postData['columns'][$columnIndex]['data']; // Column name from JS

        // echo"<pre>"; print_r($postData['columns'][$columnIndex]);exit;

        if(!empty($fromdate) && !empty($todate)){
            $fromdate = date('Y-m-d',strtotime($fromdate));
            $todate = date('Y-m-d',strtotime($todate));
        }else{
            $fromdate = date('Y-m-d',strtotime('-6 day'));
            $todate = date('Y-m-d');
        }
    
		$arg_total = array("company_id"=>$this->company_id, "module_id"=>$this->module_id, "alarm_id"=>$alarm_id, "is_total"=>1,"fromdate"=>$fromdate, "todate"=>$todate);
		$totalRecords = $this->AlarmModel->alaramTriggerListFilterData($arg_total);
		
		$arg = array("company_id"=>$this->company_id, "module_id"=>$this->module_id, "alarm_id"=>$alarm_id,"fromdate"=>$fromdate,"todate"=>$todate,"searchValue"=>$searchValue,"is_limit"=>1,"rowperpage"=>$rowperpage,"start"=>$start,"columnName"=>$columnName,"order_type"=>$columnDir);

        // print_r($arg);exit;
		$records = $this->AlarmModel->alaramTriggerListFilterData($arg);
        // echo $this->db->last_query();exit;
			
        $arg['is_limit'] = 0;
        $arg['is_total'] = 1;
        $totalRecordsWithFilter = $this->AlarmModel->alaramTriggerListFilterData($arg);

        // echo"<pre>";print_r($records);exit;
			
        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => (int)$totalRecords,
            "iTotalDisplayRecords" => (int)$totalRecordsWithFilter,
            "aaData" => !empty($records) ? $records : array() // Ensure it's an array
        );

        // Add header to tell the browser it is JSON
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
    // end

	/**************************End Ankit Code*************************************/

    /***************************Nilesh Code Start*********************************/
    public function sendMainNotificaitonListFilter(){
        $alarm_id = $this->input->post('alarm_id');
        $fromdate = $this->input->post('fromdate');
        $todate = $this->input->post('todate');
        if($alarm_id){
            if($fromdate != '' && $todate != ''){
                $fromdate = date('Y-m-d',strtotime($fromdate));
                $todate = date('Y-m-d',strtotime($todate));
            }
            $url = site_url('api/v1/trigger/list?module_id='.$this->module_id.'&alarm_id='.$alarm_id.'&fromdate='.$fromdate.'&todate='.$todate);
            $apiData  = $this->curl->simple_get($url);
            $data['result'] = json_decode($apiData);
            $data['alarm_id'] = $alarm_id;
            $this->load->view('alarm/alarm_list_new_filter',$data);        }

            // echo "<pre>";print_r($alarm_id);exit();
    }

    
    /**************************End Ankit Code*************************************/

    public function alarmClosure()
    {
        $alarm_trigger_id = $this->input->post('id');
        $remark = $this->input->post('remark');
        $date = $this->input->post('date');
        
        $closure_file = '';
        if(isset($_FILES['alarmClosureImage'])) {
            //vipin@27062023
            $valid_img = $this->Sitefunction->uploadFileExtensionValidity($_FILES['alarmClosureImage']['name'],'image');
            if($valid_img){
                $tmpfile = $_FILES['alarmClosureImage']['tmp_name'];
                $filename = basename($_FILES['alarmClosureImage']['name']);
                $closure_file = curl_file_create($tmpfile, $_FILES['alarmClosureImage']['type'], $filename);
            }
        }

        $params = array('alarm_trigger_id'=>$alarm_trigger_id, 'remark'=>$remark, 'date'=>$date, 'alarmClosureImage'=>$closure_file,"user_id"=>$this->user_id);
        $url = site_url()."api/v2/alarm/trigger/closure";
        $api_response = $this->Sitefunction->callAPI("POST",$url,$params,$this->Authorization);
     //   $data['result'] = json_decode($api_response);

        $url = $_SERVER['HTTP_REFERER'];
        redirect($url);
    }
}

?>
