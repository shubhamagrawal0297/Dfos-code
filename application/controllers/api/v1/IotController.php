<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class IotController extends REST_Controller {

	public function __construct()
	{  
		parent::__construct();
		$this->load->model('QuestionModel');
        $this->load->model('Sitefunction');
        $this->load->model('SectionModel');
        $this->load->model('IOTModel');
        $this->load->model("AlarmModel");
        $techfiles = array();
	}

	public function triggerList_get()
	{
		$offset = $this->input->get('offset');
		$pagelimit = 10;
		if($this->input->get('module_id') != '' && $this->input->get('alarm_id') != '')
		{
			// $ww['module_id'] = $this->input->get('module_id');
			// $ww['alarm_id'] = $this->input->get('alarm_id');
			// $fromdate = $this->input->get('fromdate');
			// $todate = $this->input->get('todate');
			// $post = array("todate"=>$todate,"fromdate"=>$fromdate);
			// $trigger_data = $this->Sitefunction->gettableAllDataDesc('ank_trigger_push_notification','id','DESC',$ww); 
			//echo $this->db->last_query(); exit;

			$this->db->select("*");
			$this->db->from("ank_trigger_push_notification");
			$this->db->where("module_id",$this->input->get('module_id'));
			$this->db->where("alarm_id",$this->input->get('alarm_id'));
			if(isset($offset) && $offset >= 0){
				$this->db->limit($pagelimit,$offset);
			}
			$this->db->order_by("id","desc");
        	$trigger_data = $this->db->get()->result() ?? array();

			if(isset($trigger_data) && $trigger_data !='false' && !empty($trigger_data))
			{
				// $data[] = $trigger_data;
				// $status = "success";
				// $message = "Record found Successfully.";
				// $techfiles = $trigger_data;

				$is_more_data = count($trigger_data) === $pagelimit;
				$offset = $is_more_data ? count($trigger_data) + (int) $offset : $offset;

				$response = [
					'status' => 'success',
					'message' => 'Listed successfully',
					'is_more_data' => $is_more_data,
					'offset' => $offset,
					'Root' => $trigger_data
				];
				$this->response($response, 200);

			}
			else
			{
				$status = EMPTY_STATUS;
				$message = "Record not found.";
				$techfiles = array(); 
			}
			
		}
		else if($this->input->get('user_id') != '')
		{
			$user_id = $this->input->get('user_id');
			$alarm_id = $this->input->get('alarm_id');
			$trigger_data = $this->Sitefunction->getTableUserDataDesc($user_id, $alarm_id,$offset);
			if(isset($trigger_data) && $trigger_data !='false' && !empty($trigger_data))
			{
				$data = array();
				foreach ($trigger_data as $key => $value) {
					$value->alarm_closure = false;
					$value->Remark = '';
					$value->date = '';
					$value->alarmClosureImage = '';
					$chkClosure = $this->Sitefunction->getIdWiseData('alarm_closure', 'alarm_trigger_id', $value->id);
					if($chkClosure) {
						$value->alarm_closure = true;
						$value->Remark = $chkClosure->remark;
						$value->date = $chkClosure->date;
						$value->alarmClosureImage = ($chkClosure->image) ? site_url().'uploads/alarmClosure/'.$chkClosure->image : '';
					}
					$data[] = $value;
				}
				// $status = "success";
				// $message = "Record found Successfully.";
				// $techfiles = $data;

				$is_more_data = count($data) === $pagelimit;
				$offset = $is_more_data ? count($data) + (int) $offset : $offset;

				$response = [
					'status' => 'success',
					'message' => 'Listed successfully',
					'is_more_data' => $is_more_data,
					'offset' => $offset,
					'Root' => $data
				];
				$this->response($response, 200);
			}
			else
			{
				$status = EMPTY_STATUS;
				$message = "Record not found.";
				$techfiles = array(); 
			}
		}
		else
		{
			$this->db->select("*");
			$this->db->from("ank_trigger_push_notification");
			if(isset($offset) && $offset >= 0){
				$this->db->limit($pagelimit,$offset);
			}
			$this->db->order_by("id","desc");
        	$data = $this->db->get()->result() ?? array();

			
			#$trigger_data = $this->Sitefunction->gettableAllData('ank_trigger_push_notification');
			// $trigger_data = $this->Sitefunction->gettableAllDataDesc('ank_trigger_push_notification','id','DESC');
			
			if(isset($data) && $data !='false' && !empty($data))
			{


				$is_more_data = count($data) === $pagelimit;
				$offset = $is_more_data ? count($data) + (int) $offset : $offset;

				$response = [
					'status' => 'success',
					'message' => 'Listed successfully',
					'is_more_data' => $is_more_data,
					'offset' => $offset,
					'Root' => $data
				];
				$this->response($response, 200);

			}
			else
			{
				$status = EMPTY_STATUS;
				$message = "Record not found.";
				$techfiles = array(); 
			}
		}
        
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
	}

	public function getCompanyIoTCompatibleResources_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $company_id = trim($this->input->get("company_id"));
        $view_type = trim($this->input->get("view_type"));
        $module_id = trim($this->input->get("module_id"));

        if(isset($user_id) && $user_id !='' && $company_id)
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);

                if($decodedToken != false) 
                {                
                    $decodedToken->company_id = $company_id; 
                    $user_role = $decodedToken->user_role;
                    if(isset($view_type) && $view_type == 'dashboard'){
                    	// echo "<pre>";print_r($decodedToken);exit();
                    	$resource_list = $this->IOTModel->machineListCompanyWise($company_id,$user_role,$user_id,0,$module_id);
                    	// echo $this->db->last_query();
                    	// echo "<pre>";print_r($resource_list);exit();

                    }else{
                    	$resource_list = $this->IOTModel->iotResourceList($decodedToken);
                    }
                    if(isset($resource_list) && $resource_list !='')
                    {
                        $status = "success";
                        $message = "Record found Successfully.";
                        $techfiles = $resource_list;
                    }
                    else
                    {
                        $status = EMPTY_STATUS;
                        $message = "Record not found.";
                        $techfiles = array(); 
                    }
                }
                else
                {
                    $status = "invalid";
                    $message = SESSION_EXPIRE_MSG;
                    $techfiles = array();
                }
            }
            else
            {
                $status = "header request failed";
                $message = '';
                $techfiles =  array();
            }
        }
        else
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
        }
        
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function alarmList_get()
	{
		$module_id = $this->input->get('module_id');
		$company_id = $this->input->get("company_id");
		$fromdate = $this->input->get("fromdate");
		$todate = $this->input->get("todate");
		if(!empty($fromdate) && !empty($todate)){
			$fromdate = date('Y-m-d',strtotime($fromdate));
			$todate = date('Y-m-d',strtotime($todate));
		}else{
			$fromdate = date('Y-m-d');
			$todate = date('Y-m-d',strtotime('-15 days'));
		}
		if($company_id != '' && $module_id != '')
		{
			// $alarm_data = $this->AlarmModel->alarmListNew($module_id,$company_id);
			$arg_array = array('module_id'=>$module_id,'company_id'=>$company_id,'fromdate'=>$fromdate,'todate'=>$todate);
			$alarm_data = $this->AlarmModel->listAlarmNew($arg_array);
			if(isset($alarm_data) && $alarm_data !='false' && !empty($alarm_data))
			{
				$data[] = $alarm_data;
				$status = "success";
				$message = "Record found Successfully.";
				$techfiles = $alarm_data;
			}
			else
			{
				$status = EMPTY_STATUS;
				$message = "Record not found.";
				$techfiles = array(); 
			}
		}
		else
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
        }
        
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
	}

	//Kiran : 05-05-2022
	public function triggerListV2_get_old(){

		$user_id = $this->input->get("user_id");
        $alarm_id = $this->input->get("alarm_id");
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $offset = $this->input->get("offset");
        
        if(!$user_id || !$alarm_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $from_date = !empty($fromdate) ? date('Y-m-d',strtotime($fromdate)) : date('Y-m-d',strtotime(" -7 day"));
        $to_date = !empty($todate) ? date('Y-m-d',strtotime($todate)) : date('Y-m-d');

        $headers = $this->input->request_headers();
		//09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $off_limit = "";
        if($offset != ''){
        	$off_limit  = " LIMIT 10 OFFSET ".$offset; 
        }
		$res = $this->db->query("SELECT tg.*,ang.tag_ids,ang.counter_type,ang.trigger_condition,ang.alarm_type FROM ank_trigger_push_notification AS tg LEFT JOIN ank_analog AS ang ON ang.alarm_id = tg.alarm_id WHERE tg.alarm_id = '".$alarm_id."' AND FIND_IN_SET('".$user_id."',tg.user_id) AND DATE(tg.created_at) BETWEEN '".$from_date."' AND '".$to_date."' GROUP BY tg.id ORDER BY tg.created_at DESC".$off_limit);
		// echo $this->db->last_query();
		$alarm_notifications = "";
		if($res->num_rows() > 0){
			$alarm_notifications = $res->result();
		}
		// echo "<pre>";print_r($alarm_notifications);exit();
        if(!$alarm_notifications){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        /*Nilesh 14/07/2023*/
        if($offset != ''):
            $offset = count($alarm_notifications) + (int) $offset;
        endif;

        $data = array();
        foreach($alarm_notifications as $value){
			
        	$value->alarm_closure = false;
			$value->Remark = '';
			$value->date = '';
			$value->alarmClosureImage = '';
			$value->fvf_main_audit_id = "";
			// echo "<pre>";print_r($value);exit();
			if($value->counter_type == 1 && $value->trigger_condition == 'On change' && $value->alarm_type == 'boolean'){
				$value->trigger_date_type_status = 1;
			}else{
				$value->trigger_date_type_status = 0;
			}
			unset($value->counter_type);
			unset($value->trigger_condition);
			unset($value->alarm_type);

			$chkClosure = $this->Sitefunction->getIdWiseData('alarm_closure', 'alarm_trigger_id', $value->id);
			if($chkClosure) {
				$value->alarm_closure = true;
				$value->Remark = $chkClosure->remark;
				$value->date = $chkClosure->date;
				$value->alarmClosureImage = ($chkClosure->image) ? site_url().'uploads/alarmClosure/'.$chkClosure->image : '';

				$audit_data = $this->Sitefunction->fetchData("form_via_form_main_audits",array("alarm_notification_id"=>$value->id,"alarm_type"=>"alarm_audit"),"fvf_main_audit_id")[0] ?? "";
				$value->fvf_main_audit_id = $audit_data->fvf_main_audit_id ?? "";
			}
			// Alarm Closure
			$alarm_data = $this->Sitefunction->fetchData("alarms",array("alarm_id"=>$value->alarm_id),"closure_module_id,closure_form_id")[0] ?? "";
			$value->closure_module_id = $alarm_data->closure_module_id ?? '';
			$value->closure_form_id = $alarm_data->closure_form_id ?? '';
			$value->alarm_notification_id = $value->id;
			$value->alarm_type = "alarm_audit";
			$value->parameter_data = $this->get_tag_data($value->row_id,$value->tag_ids);

			if($value->end_at == '0000-00-00 00:00:00'){
				$value->end_at = CURRENT_DATETIME;
				$to_time = strtotime($value->created_at);
				$from_time = strtotime(CURRENT_DATETIME);
				$value->time_difference = (string) round(abs($to_time - $from_time) / 60);
			}
			$data[] = $value;
        }
        $status = "success";
        $message = "Alarm trigger listed.";
        $techfiles = $data;
        $this->response(array('status'=>$status,'message'=>$message,'offset'=>$offset,'Root'=>$techfiles), 200);
	}
	/*Nilesh 14/07/2023*/
	public function get_tag_data($rowid,$tagids){
		$data_array = array();
		if(!empty($tagids)){
			$tag_list = $this->db->query("SELECT tag_id,tag_type,data_type,resource_id FROM ank_tags WHERE tag_id IN(".$tagids.")")->result();
			$location_id = !empty($tag_list) ? $tag_list[0]->resource_id : 0;
			$row_table = "plc_floattable_".$location_id;
			if($this->db->table_exists($row_table)){
				$last_row_data = $this->SitefunctionIot->get_data_by_id($row_table,"id",$rowid)[0] ?? "";
				foreach ($tag_list as $key => $value) {
					$tagId = "tag".$value->tag_id;
					$data_array[] = array(
						"tag_type"=>$value->tag_type,
						"tag_value" => $last_row_data->$tagId ?? '',
						"data_type" => $value->data_type
					);
				}
			}
		}
		return $data_array;
	}

	// @Nilesh@23022026#alaram trigger list api new function 
	public function triggerListV2_get(){
		$user_id = $this->input->get("user_id");
        $alarm_id = $this->input->get("alarm_id");
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $offset = $this->input->get("offset");
        
        if(!$user_id || !$alarm_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $from_date = !empty($fromdate) ? date('Y-m-d',strtotime($fromdate)) : date('Y-m-d',strtotime(" -7 day"));
        $to_date = !empty($todate) ? date('Y-m-d',strtotime($todate)) : date('Y-m-d');

        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

		// $off_limit = ($offset !== '' && $offset !== null) ? " LIMIT 10 OFFSET " . (int)$offset : "";

		// 1. IMPROVED QUERY: Joined alarm_closure and alarms to avoid queries in loop
		$sql = "SELECT 
					tg.*, 
					ang.tag_ids, ang.counter_type, ang.trigger_condition, ang.alarm_type,
					ac.id AS closure_id,ac.remark as closure_remark, ac.date as closure_date, ac.image as closure_image,
					a.closure_module_id, a.closure_form_id
				FROM ank_trigger_push_notification AS tg 
				LEFT JOIN ank_analog AS ang ON ang.alarm_id = tg.alarm_id 
				LEFT JOIN alarm_closure AS ac ON ac.alarm_trigger_id = tg.id
				LEFT JOIN alarms AS a ON a.alarm_id = tg.alarm_id
				WHERE tg.alarm_id = ? 
				AND FIND_IN_SET(?, tg.user_id)
				AND DATE(tg.created_at) BETWEEN ? AND ? 
				GROUP BY tg.id 
				ORDER BY tg.created_at DESC";

				// @Nilesh@02042026##remove offset   . $off_limit

		$res = $this->db->query($sql, [$alarm_id, $user_id, $from_date, $to_date]);
		$alarm_notifications = $res->result();

		// echo $this->db->last_query();exit;

		if(!$alarm_notifications){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

		// 2. BATCH FETCH AUDITS: Get all audit IDs in one go
		$trigger_ids = array_column($alarm_notifications, 'id');
		$audits = $this->db->select('alarm_notification_id, fvf_main_audit_id')
						->where_in('alarm_notification_id', $trigger_ids)
						->where('alarm_type', 'alarm_audit')
						->get('form_via_form_main_audits')
						->result_array();
		
		// Map audits by trigger_id for O(1) lookup speed
		$audit_map = array_column($audits, 'fvf_main_audit_id', 'alarm_notification_id');

		$final_data = [];
		$current_time_str = CURRENT_DATETIME;
		$current_time_unix = strtotime($current_time_str);

		foreach($alarm_notifications as $row){

			// Boolean status check
			$row->trigger_date_type_status = ($row->counter_type == 1 && $row->trigger_condition == 'On change' && $row->alarm_type == 'boolean') ? 1 : 0;
			
			// Cleanup unneeded fields
			unset($row->counter_type, $row->trigger_condition, $row->alarm_type);

			// Closure Data (from JOIN)
			$row->alarm_closure = $row->closure_id ? true : false;
			$row->Remark = $row->closure_remark ?? '';
			$row->date = $row->closure_date ?? '';
			$row->alarmClosureImage = ($row->closure_image) ? site_url().'uploads/alarmClosure/'.$row->closure_image : '';
			
			// Audit Data (from Map)
			$row->fvf_main_audit_id = $audit_map[$row->id] ?? "";

			$row->alarm_notification_id = $row->id;
			$row->alarm_type = "alarm_audit";
			
			// Note: get_tag_data is still a bottleneck if it runs a query. 
			// Ideally, this should also be batched or cached.
			$row->parameter_data = $this->get_tag_data($row->row_id, $row->tag_ids);


			// Calculate time difference
			if($row->end_at == '0000-00-00 00:00:00' || empty($row->end_at)){
				$row->end_at = $current_time_str;
				$start_time = strtotime($row->created_at);
				$row->time_difference = (string) round(abs($current_time_unix - $start_time) / 60);
			}
			unset($row->closure_id, $row->closure_remark, $row->closure_date, $row->closure_image);

			$final_data[] = $row;
		}

		// @Nilesh@02042026##remove offset
		// if($offset !== ''){
		// 	$offset = count($final_data) + (int)$offset;
		// }

		// 'offset'=>$offset,
		
        $status = "success";
        $message = "Alarm trigger listed.";
        $techfiles = $final_data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
	}
	// end
}

?>