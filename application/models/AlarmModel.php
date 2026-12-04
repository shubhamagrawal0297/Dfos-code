<?php

Class AlarmModel extends CI_Model
{
    protected $table_alarms = 'alarms';
	protected $table_locations = 'locations';
    protected $table_ank_tags = 'ank_tags';
    
    public function alarmList($company_id){
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->db->select('*');
        $this->db->where("company_id",$company_id);
        $this->db->where("module_id",$module_id);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get($this->table_alarms);
        if ($res->num_rows() > 0){
            $result = $res->result();
            $data = array();
            foreach ($result as $key => $value) {
                $value->user_name = "";
                if($value->alarm_users){
                    $value->user_name = $this->User->getUsernamesFromIds($value->alarm_users); 
                }
                $parameter_data = $this->getParameterData($value->parameter_id);
                $resource_data = $this->getResourceData($value->resource_id);
                $value->parameter_name = $parameter_data ? $parameter_data->tag_type : "";
                $value->parameter_type = $parameter_data ? $parameter_data->parameter_name : "";
                $value->resource_name = $resource_data ? $resource_data->location_name : "";
                $data[] = $value;
            }
            return $data;
        }else
        {
            return false;
        }
    }

    function getParameterData($parameter_id)
    {
        $this->db->select("tag_id,tag_type,parameter_name");
        $this->db->where("tag_id",$parameter_id);
        $res = $this->db->get("ank_tags");
        if($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }
    function getResourceData($resource_id)
    {
        $this->db->select("location_id,location_name");
        $this->db->where("location_id",$resource_id);
        $res = $this->db->get("locations");
        if($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }
    
    public function getUserListAlarm($array_arg)
    {
        
        $res = $this->db->query("SELECT CONCAT(firstname,' ',lastname) as name,user_id,user_type FROM users where company_id = '".$array_arg['company_id']."' AND (FIND_IN_SET('".$array_arg['module_id']."', user_modules) OR user_modules = '') AND (user_role > 2 AND user_role !=4) AND deleted_at = '0000-00-00 00:00:00'");
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    
    public function getParametersOfResource($resource_id,$type=false)
    {
        $arg = '';
        if($type) {
            // $arg = ' and tag_classification = "'.$type.'"';
        }
        // AND status = 0 
        $res = $this->db->query("SELECT * FROM ank_tags where resource_id = '".$resource_id."' ".$arg." AND(parameter_name = 'boolean' || parameter_name = 'counter' || parameter_name = 'analog') AND deleted_at = '0000-00-00 00:00:00'");
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    
    public function alarmListGui($company_id)
    {
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->db->select('ar.*,fa.module_flow_id');
        $this->db->from($this->table_alarms.' ar');
        $this->db->join('module_flow_alarms fa','fa.alarm_id = ar.alarm_id');
        $this->db->where("ar.company_id",$company_id);
        $this->db->where("ar.module_id",$module_id);
        $this->db->where("ar.deleted_at",'0000-00-00 00:00:00');
        $this->db->group_by("ar.alarm_id");
        $this->db->order_by("ar.created_at","asc");
        
        $res = $this->db->get($this->table_alarms);
        if ($res->num_rows() > 0){
            $result = $res->result();
            $data = array();
            foreach ($result as $key => $value) {
                $value->user_name = "";
                if($value->alarm_users){
                    $value->user_name = $this->User->getUsernamesFromIds($value->alarm_users); 
                }
                $parameter_data = $this->getParameterData($value->parameter_id);
                $resource_data = $this->getResourceData($value->resource_id);
                $value->parameter_name = $parameter_data ? $parameter_data->tag_type : "";
                $value->parameter_type = $parameter_data ? $parameter_data->parameter_name : "";
                $value->resource_name = $resource_data ? $resource_data->location_name : "";
                $data[] = $value;
            }
            return $data;
        }else
        {
            return false;
        }
    }

    //changed by bhavesh
    public function alarmListFlow($company_id){
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        
        $this->db->select('*');
        $this->db->where("company_id",$company_id);
        $this->db->where("flowdata !=","");
        $this->db->where("flowy_new",0);
        $this->db->where("module_id",$module_id);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $this->db->order_by("created_at","DESC");
        $res = $this->db->get($this->table_alarms);
        if ($res->num_rows() > 0){
            $result = $res->result();
            $data = array();
            foreach ($result as $key => $value) {
                $value->user_name = "";
                if($value->alarm_users){
                    $value->user_name = $this->User->getUsernamesFromIds($value->alarm_users); 
                }
                $parameter_data = $this->getParameterData($value->parameter_id);
                $resource_data = $this->getResourceData($value->resource_id);
                $value->parameter_name = $parameter_data ? $parameter_data->tag_type : "";
                $value->parameter_type = $parameter_data ? $parameter_data->parameter_name : "";
                $value->resource_name = $resource_data ? $resource_data->location_name : "";
                $data[] = $value;
            }
            return $data;
        }else
        {
            return false;
        }
    }
	

    public function alarmListData($module_id){
        $module_id = $module_id;
        
        $this->db->select('*');
        $this->db->where("flowdata !=","");
        $this->db->where("module_id",$module_id);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $this->db->order_by("created_at","DESC");
        $res = $this->db->get($this->table_alarms);
        if ($res->num_rows() > 0){
            $result = $res->result();
            $data = array();
            foreach ($result as $key => $value) {
                $value->user_name = "";
                if($value->alarm_users){
                    $value->user_name = $this->User->getUsernamesFromIds($value->alarm_users); 
                }
                $parameter_data = $this->getParameterData($value->parameter_id);
                $resource_data = $this->getResourceData($value->resource_id);
                $value->parameter_name = $parameter_data ? $parameter_data->tag_type : "";
                $value->parameter_type = $parameter_data ? $parameter_data->parameter_name : "";
                $value->resource_name = $resource_data ? $resource_data->location_name : "";
                $data[] = $value;
            }
            return $data;
        }else
        {
            return false;
        }
    }

    public function alarmTriggerList($alarm_id,$module_id,$user_id)
    {
        $query = $this->db->query("SELECT ank_trigger_push_notification.id,ank_trigger_push_notification.user_id,ank_trigger_push_notification.tag_value,ank_trigger_push_notification.alarm_id,ank_trigger_push_notification.module_id,alarms.parameter_id,alarms.resource_id,alarms.company_id,alarms.module_id,alarms.alarm_name,alarms.approver_users,alarms.alarm_users,locations.location_name,ank_tags.parameter_name,users.firstname,users.lastname,ank_trigger_push_notification.title,ank_trigger_push_notification.description,ank_trigger_push_notification.approve_status,ank_trigger_push_notification.completion_date,users.email,alarms.created_at,ank_tags.tag_type FROM `ank_trigger_push_notification` JOIN alarms on alarms.alarm_id = ank_trigger_push_notification.alarm_id JOIN locations ON locations.location_id = alarms.resource_id JOIN ank_tags ON ank_tags.tag_id = alarms.parameter_id JOIN users ON users.user_id = ank_trigger_push_notification.user_id where ank_trigger_push_notification.alarm_id=$alarm_id AND alarms.module_id=$module_id AND FIND_IN_SET('".$user_id."', alarms.alarm_users) AND alarms.deleted_at = '0000-00-00 00:00:00' ORDER BY alarms.created_at DESC");
        if ($query->num_rows() > 0)
        {
            return $query->result();
        }else{
            return false;
        }
        
    }

    /************************Ankit Code************************************/
	
	public function alarmListNew($module_id,$company_id,$resource_id = 0)
	{
		$query = $this->db->select("a.alarm_id,a.company_id,a.module_id,a.resource_id,a.parameter_id,a.alarm_name,a.alarm_users,a.approver_users,a.created_at,l.location_name,ant.tag_type,ant.parameter_name");
		$this->db->join('locations as l', 'l.location_id = a.resource_id', 'JOIN');
		$this->db->join('ank_tags as ant', 'ant.tag_id = a.parameter_id', 'JOIN');
		$this->db->where("a.module_id",$module_id);
        if(!empty($resource_id) && $resource_id > 0){
            $this->db->where("l.location_id",$resource_id);
        }

		$this->db->where("a.company_id",$company_id);
		$this->db->where("a.deleted_at",'0000-00-00 00:00:00');
		$this->db->where("a.alarm_status",'0');
		$this->db->order_by("a.alarm_id", "desc");
		$this->db->limit(10);
		$query = $this->db->get("alarms as a");
		
		if ($query->num_rows() > 0)
        {
			$result = $query->result();
            $data = array();
            foreach ($result as $key => $value) {
                $value->user_name = "";
                //$value->approve_user = "";
                if($value->alarm_users){
					//echo "<pre>";
					//print_r($value);
                    $value->user_name = $this->User->getUsernamesFromIds($value->alarm_users); 
                    $value->approve_user = $this->User->getUsernamesFromIds($value->approver_users); 
				
			   }
			  // print_r($value); exit;
                $data[] = $value;
            }
			return $data;
		}else{
			return false;
		}
		
	}
	public function listAlarmNew_old($array_arg)
    {
        $query = $this->db->select("a.alarm_id,a.company_id,a.module_id,a.resource_id,a.parameter_id,a.alarm_name,a.alarm_users,a.approver_users,a.created_at,l.location_name,ant.tag_type,ant.parameter_name,(SELECT count(atpn.id) AS total_trigger FROM ank_trigger_push_notification as atpn WHERE atpn.alarm_id = a.alarm_id) AS total_trigger,(SELECT COUNT(id) AS closure_trigger FROM alarm_closure WHERE alarm_trigger_id IN(SELECT atpn.id FROM ank_trigger_push_notification as atpn WHERE atpn.alarm_id = a.alarm_id)) AS closure_trigger");
        $this->db->join('locations as l', 'l.location_id = a.resource_id', 'JOIN');
        $this->db->join('ank_tags as ant', 'ant.tag_id = a.parameter_id', 'JOIN');
        $this->db->where("a.module_id",$array_arg['module_id']);
        if(!empty($array_arg['resource_id']) && $array_arg['resource_id'] > 0){
            $this->db->where("l.location_id",$array_arg['resource_id']);
        }
        if(isset($array_arg) && $array_arg['fromdate'] != '' && $array_arg['todate'] != '') {
            // $this->db->where('date(a.created_at) >=', $array_arg['fromdate']);
            // $this->db->where('date(a.created_at) <=', $array_arg['todate']);
        }else{
            $this->db->limit(10);
        }
        $this->db->where("a.company_id",$array_arg['company_id']);
        $this->db->where("a.deleted_at",'0000-00-00 00:00:00');
        $this->db->where("a.alarm_status",'0');
        $this->db->order_by("a.alarm_id", "desc");
        // $this->db->limit(10);
        $query = $this->db->get("alarms as a");
        // echo $this->db->last_query();exit();
        if ($query->num_rows() > 0)
        {
            $result = $query->result();
            $data = array();
            foreach ($result as $key => $value) {
                $value->alarm_closure = false;
                $value->user_name = "";
                //$value->approve_user = "";
                if(!empty($value->total_trigger) && !empty($value->closure_trigger) && $value->total_trigger == $value->closure_trigger){
                    $value->alarm_closure = true;
                }
                if($value->alarm_users){
                    //echo "<pre>";
                    //print_r($value);
                    $value->user_name = $this->User->getUsernamesFromIds($value->alarm_users); 
                    $value->approve_user = $this->User->getUsernamesFromIds($value->approver_users); 
                
               }
              // print_r($value); exit;
                $data[] = $value;
            }
            return $data;
        }else{
            return false;
        }
        
    }

    // @Nilesh@24022026#optimize alaram list query 
    public function listAlarmNew($array_arg)
    {
        // 1. notification counts subquery
        $this->db->select("alarm_id, COUNT(id) as total_trigger");
        $this->db->from("ank_trigger_push_notification");
        $this->db->group_by("alarm_id");
        $sub_notifications = $this->db->get_compiled_select();

        // 2. closure counts subquery 
        // (Joining notifications to closures to get count per alarm_id)
        $this->db->select("atpn.alarm_id, COUNT(ac.id) as closure_trigger");
        $this->db->from("alarm_closure ac");
        $this->db->join("ank_trigger_push_notification atpn", "atpn.id = ac.alarm_trigger_id");
        $this->db->group_by("atpn.alarm_id");
        $sub_closures = $this->db->get_compiled_select();

        // Main Query
        $this->db->select("
            a.alarm_id, a.company_id, a.module_id, a.resource_id, a.parameter_id, 
            a.alarm_name, a.alarm_users, a.approver_users, a.created_at,
            l.location_name, ant.tag_type, ant.parameter_name,
            COALESCE(notif.total_trigger, 0) as total_trigger,
            COALESCE(clos.closure_trigger, 0) as closure_trigger
        ", FALSE);
        
        $this->db->from("alarms as a");
        $this->db->join('locations as l', 'l.location_id = a.resource_id', 'LEFT');
        $this->db->join('ank_tags as ant', 'ant.tag_id = a.parameter_id', 'LEFT');
        
        // Join our count subqueries
        $this->db->join("($sub_notifications) notif", "notif.alarm_id = a.alarm_id", "LEFT");
        $this->db->join("($sub_closures) clos", "clos.alarm_id = a.alarm_id", "LEFT");

        $this->db->where([
            "a.module_id"   => $array_arg['module_id'],
            "a.company_id"  => $array_arg['company_id'],
            "a.deleted_at"  => '0000-00-00 00:00:00',
            "a.alarm_status" => '0'
        ]);

        if (!empty($array_arg['resource_id']) && $array_arg['resource_id'] > 0) {
            $this->db->where("l.location_id", $array_arg['resource_id']);
        }

        if(isset($array_arg) && $array_arg['fromdate'] != '' && $array_arg['todate'] != '') {
            // $this->db->where('date(a.created_at) >=', $array_arg['fromdate']);
            // $this->db->where('date(a.created_at) <=', $array_arg['todate']);
        }else{
            $this->db->limit(10);
        }

        $this->db->order_by("a.alarm_id", "desc");

        $query = $this->db->get();
        $result = $query->result();

        if (empty($result)) return false;

        // Post-processing
        foreach ($result as &$row) {
            // Simplified boolean logic
            $row->alarm_closure = ($row->total_trigger > 0 && $row->total_trigger == $row->closure_trigger);
            
            // Handling Usernames - Note: Still ideally should be one batch query outside loop
            $row->user_name = !empty($row->alarm_users) ? $this->User->getUsernamesFromIds($row->alarm_users) : "";
            $row->approve_user = !empty($row->approver_users) ? $this->User->getUsernamesFromIds($row->approver_users) : "";
        }

        return $result;
    }
    // end

	public function alarmListFilterNew($module_id,$company_id,$resource_id = 0)
	{
		$query = $this->db->select("a.alarm_id,a.company_id,a.module_id,a.resource_id,a.parameter_id,a.alarm_name,a.alarm_users,a.approver_users,l.location_name,ant.tag_type,ant.parameter_name");
		$this->db->join('locations as l', 'l.location_id = a.resource_id', 'JOIN');
		$this->db->join('ank_tags as ant', 'ant.tag_id = a.parameter_id', 'JOIN');
		$this->db->where("a.module_id",$module_id);
		$this->db->where("a.company_id",$company_id);
        if(!empty($resource_id) && $resource_id > 0){
            $this->db->where("l.location_id",$resource_id);
        }
		$this->db->where("a.deleted_at",'0000-00-00 00:00:00');
		$this->db->where("a.alarm_status",'0');
		$this->db->order_by("a.alarm_id", "desc");
		$query = $this->db->get("alarms as a");
		
		if ($query->num_rows() > 0)
        {
			$result = $query->result();
            $data = array();
            foreach ($result as $key => $value) {
                $value->user_name = "";
                $value->approve_user = "";
                if($value->alarm_users){
                    $value->user_name = $this->User->getUsernamesFromIds($value->alarm_users); 
                    $value->approve_user = $this->User->getUsernamesFromIds($value->approver_users); 
                }
                $data[] = $value;
            }
			return $data;
		}else{
			return false;
		}
		
	}
	
	
	public function triggerListMailData($module_id,$company_id,$alarm_id)
	{
		$query = $this->db->select("atpn.user_id,atpn.alarm_id,atpn.module_id,atpn.title,atpn.description,atpn.created_at,atpn.tag_value,a.module_id,a.module_id,a.alarm_name,a.parameter_id,a.resource_id,l.location_name,ant.tag_type,ant.parameter_name");
	
		$this->db->join('alarms as a', ' a.alarm_id = atpn.alarm_id', 'JOIN');
		$this->db->join('locations as l', 'l.location_id = a.resource_id', 'JOIN');
		$this->db->join('ank_tags as ant', 'ant.tag_id = a.parameter_id', 'JOIN');
		$this->db->where("a.module_id",$module_id);
		$this->db->where("a.company_id",$company_id);
		$this->db->where("a.alarm_id",$alarm_id);
		$this->db->order_by("atpn.id", "desc");
		//$this->db->limit(10);
		$query = $this->db->get("`ank_trigger_push_notification` as atpn");
		
		if ($query->num_rows() > 0)
        {
			$result = $query->row();
			return $result;
            // $data = array();
            // foreach ($result as $key => $value) {
                // $value->user_name = "";
                // $value->email = "";
                // if($value->user_id){
                    // $value->user_name = $this->User->getUsernamesFromIds($value->user_id); 
                    // $value->email = $this->User->getUserEmailFromIds($value->user_id); 
                // }
                // $data[] = $value;
            // }
			
			// return $data;
		}else{
			return false;
		}
		
	}

	public function triggerListMailDataFilter_old($module_id,$company_id,$alarm_id,$post = array())
	{
		$query = $this->db->select("atpn.id,atpn.user_id,atpn.alarm_id,atpn.module_id,atpn.title,atpn.description,atpn.created_at,atpn.tag_value,a.module_id,a.module_id,a.alarm_name,a.parameter_id,a.resource_id,l.location_name,ant.tag_type,ant.parameter_name,a.closure_module_id,a.closure_form_id");
	
		$this->db->join('alarms as a', ' a.alarm_id = atpn.alarm_id', 'JOIN');
		$this->db->join('locations as l', 'l.location_id = a.resource_id', 'JOIN');
		$this->db->join('ank_tags as ant', 'ant.tag_id = a.parameter_id', 'JOIN');
        $this->db->where("a.module_id",$module_id);
		$this->db->where("a.deleted_at",'0000-00-00 00:00:00');
		$this->db->where("a.company_id",$company_id);
        if(isset($post['fromdate']) && $post['fromdate'] != '' && isset($post['todate']) && $post['todate'] != '')
        {
            $this->db->where('DATE(atpn.created_at) >=', $post['fromdate']);
            $this->db->where('DATE(atpn.created_at) <=', $post['todate']);
        }
		$this->db->where("a.alarm_id",$alarm_id);
		$this->db->order_by("atpn.id", "desc");
		$query = $this->db->get("`ank_trigger_push_notification` as atpn");
		if ($query->num_rows() > 0)
        {
			$result = $query->result();
            $data = array();
            foreach ($result as $key => $value) {
                $value->user_name = "";
                $value->email = "";
                if($value->user_id){
                    $value->user_name = $this->User->getUsernamesFromIds($value->user_id); 
                    $value->email = $this->User->getUserEmailFromIds($value->user_id); 
                }
                $data[] = $value;
            }
			
			return $data;
		}else{
			return false;
		}
		
	}

    // @Nilesh@23022026##improvement alaram trigger list filter function 
    public function triggerListMailDataFilter($module_id, $company_id, $alarm_id, $post = array())
    {
        $this->db->select("atpn.id, atpn.user_id, atpn.alarm_id, atpn.module_id, atpn.title, atpn.description, atpn.created_at, atpn.tag_value, a.alarm_name, a.parameter_id, a.resource_id, l.location_name, ant.tag_type, ant.parameter_name, a.closure_module_id, a.closure_form_id,(SELECT GROUP_CONCAT(CONCAT(firstname, ' ', lastname) SEPARATOR ', ') FROM users WHERE FIND_IN_SET(users.user_id, atpn.user_id) AND deleted_at = '0000-00-00 00:00:00') as user_name", FALSE);
        $this->db->from("ank_trigger_push_notification as atpn");
        $this->db->join('alarms as a', 'a.alarm_id = atpn.alarm_id', 'INNER');
        $this->db->join('locations as l', 'l.location_id = a.resource_id', 'INNER');
        $this->db->join('ank_tags as ant', 'ant.tag_id = a.parameter_id', 'INNER');
        
        $this->db->where("a.module_id", $module_id);
        $this->db->where("a.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("a.company_id", $company_id);
        $this->db->where("a.alarm_id", $alarm_id);
        // Optimization: Avoid DATE() function to keep index usage
        if (!empty($post['fromdate']) && !empty($post['todate'])) {
            $this->db->where("atpn.created_at >=", $post['fromdate'] . " 00:00:00");
            $this->db->where("atpn.created_at <=", $post['todate'] . " 23:59:59");
        }

        $this->db->order_by("atpn.id", "desc");
        $query = $this->db->get();

        // echo $this->db->last_query();exit;
        return ($query->num_rows() > 0) ? $query->result() : false;

    }
    // end

    // @Nilesh@24022026#optimize query & report for alaram trigger list 
    public function alaramTriggerListFilterData($arg)
    {
        $this->db->select("atpn.id, atpn.user_id, atpn.alarm_id, atpn.module_id, atpn.title, atpn.description, atpn.created_at, atpn.tag_value, a.alarm_name, a.parameter_id, a.resource_id, l.location_name, ant.tag_type, ant.parameter_name, a.closure_module_id, a.closure_form_id,ac.id AS closure_id,ac.remark as closure_remark, ac.date as closure_date,ac.closure_by, ac.image as closure_image,(SELECT GROUP_CONCAT(CONCAT(firstname, ' ', lastname) SEPARATOR ', ') FROM users WHERE FIND_IN_SET(users.user_id, atpn.user_id) AND deleted_at = '0000-00-00 00:00:00') as user_name", FALSE);
        $this->db->from("ank_trigger_push_notification as atpn");
        $this->db->join('alarms as a', 'a.alarm_id = atpn.alarm_id', 'INNER');
        $this->db->join('locations as l', 'l.location_id = a.resource_id', 'INNER');
        $this->db->join('ank_tags as ant', 'ant.tag_id = a.parameter_id', 'INNER');
        $this->db->join('alarm_closure AS ac',"ac.alarm_trigger_id = atpn.id", "LEFT");
        
        $this->db->where("a.module_id", $arg['module_id']);
        $this->db->where("a.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("a.company_id", $arg['company_id']);
        $this->db->where("a.alarm_id", $arg['alarm_id']);
        // Optimization: Avoid DATE() function to keep index usage
        if (!empty($arg['fromdate']) && !empty($arg['todate'])) {
            $this->db->where("atpn.created_at >=", $arg['fromdate'] . " 00:00:00");
            $this->db->where("atpn.created_at <=", $arg['todate'] . " 23:59:59");
        }

        // --- 3. SEARCH LOGIC (FIX) ---
        if (!empty($arg['searchValue'])) {
            $searchVal = $arg['searchValue'];
            $this->db->group_start(); // Important to wrap search in brackets
            $this->db->like('a.alarm_name', $searchVal);
            $this->db->or_like('atpn.description', $searchVal);
            $this->db->or_like('ant.parameter_name', $searchVal);
            $this->db->group_end();
        }

        // --- 4. DYNAMIC ORDERING (FIX) ---
        // If DataTables sends an order request, use it. Otherwise, default to DESC.
        if (isset($arg['columnName']) && !empty($arg['columnName'])) {
            // Prevent sorting on 'null' data columns (like actions)
            $this->db->order_by($arg['columnName'], $arg['order_type']);
        } else {
            $this->db->order_by("atpn.id", "desc");
        }

        // Add this in your Model before $res = $this->db->get();
        if(isset($arg['is_limit']) && $arg['is_limit'] == 1){
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }
        $res = $this->db->get();

        // echo $this->db->last_query();exit;

        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();
    
        if($arg['is_total']){
            return count($result);
        }

        // 2. BATCH FETCH AUDITS: Get all audit IDs in one go
		$trigger_ids = array_column($result, 'id');
		$audits = $this->db->select('alarm_notification_id, fvf_main_audit_id')
						->where_in('alarm_notification_id', $trigger_ids)
						->where('alarm_type', 'alarm_audit')
						->get('form_via_form_main_audits')
						->result_array();
		
		// Map audits by trigger_id for O(1) lookup speed
		$audit_map = array_column($audits, 'fvf_main_audit_id', 'alarm_notification_id');
        $final_data = [];
        foreach($result as $row){
            $row->alarmClosureImage = ($row->closure_image) ? site_url().'uploads/alarmClosure/'.$row->closure_image : '';
            // Audit Data (from Map)
			$row->fvf_main_audit_id = $audit_map[$row->id] ?? "";

            $final_data[] = $row;
        }

        return $final_data;

    }
    // end 

    public function alarmUploadDetails($location_id,$row_id)
    {
        $table = 'plc_floattable_'.$location_id;
        return $this->db->get_where($table,array('id' => $row_id))->row();
    }
	
    public function triggerListMailDataReport($module_id,$company_id,$alarm_id,$post = array())
    {
        $query = $this->db->select("atpn.id,atpn.row_id,atpn.user_id,atpn.alarm_id,atpn.module_id,atpn.title,atpn.description,atpn.created_at,atpn.tag_value,a.module_id,a.module_id,a.alarm_name,a.parameter_id,a.resource_id,l.location_name,ant.tag_type,ant.parameter_name,a.closure_module_id,a.closure_form_id,fvma.fvf_main_audit_id, fvma.approve_status,fvma.approver_id");
    
        $this->db->join('alarms as a', ' a.alarm_id = atpn.alarm_id', 'JOIN');
        $this->db->join('form_via_form_main_audits as fvma', ' atpn.id = fvma.alarm_notification_id', 'LEFT');
        $this->db->join('locations as l', 'l.location_id = a.resource_id', 'JOIN');
        $this->db->join('ank_tags as ant', 'ant.tag_id = a.parameter_id', 'JOIN');
        $this->db->where("a.module_id",$module_id);
        $this->db->where("a.company_id",$company_id);
        if(isset($post['fromdate']) && $post['fromdate'] != '' && isset($post['todate']) && $post['todate'] != '')
        {
            $this->db->where('DATE(atpn.created_at) >=', $post['fromdate']);
            $this->db->where('DATE(atpn.created_at) <=', $post['todate']);
        }
        $this->db->where("a.alarm_id",$alarm_id);
        $this->db->where("fvma.alarm_type",'alarm_audit');
        $this->db->order_by("atpn.id", "desc");
        $query = $this->db->get("`ank_trigger_push_notification` as atpn");

        
        
        
        if ($query->num_rows() > 0)
        {
            $result = $query->result();
            $form_id = $result[0]->closure_form_id;
            
            $questions['main'] = $this->db->select('fvf_main_field_id,fvf_main_field_name,fvf_main_form_id')->get_where('form_via_form_main_fields',array('fvf_main_form_id' => $form_id,'deleted_at' =>'0000-00-00 00:00:00'))->result_array();

            $data2 = array();
            $ans = array();
            foreach ($result as $value) {
                $audit_id = $value->fvf_main_audit_id;
                $value->is_nc = 0;
                $key = 'main';
                vipin:
                $nc_audit_id='';
                $answers = $this->db->select('fvf_main_ans_id,fvf_main_field_id,fvf_main_field_type,answer,answer_remark,answer_image,is_nc_marked,task_responsibility_id,fvf_main_field_type')->get_where('form_via_form_main_audit_answers',array('fvf_main_audit_id'=>$audit_id))->result_array();
                foreach ($answers as $answer) {
                    if($answer['fvf_main_field_type'] == 'MultipleImage'){
                        $url  = site_url().IMAGES_UPLOAD_DISPLAY_PATH.'form_via_form/answer_images/'.$answer['answer'];
                        $fanswer = '<img src="'.$url.'" width="100" class="mb-3">
                            <strong style="word-break: break-word;">
                                <a href="'.$url.'" target="_blank" rel="noopener noreferrer">'.$url.'</a>
                            </strong>
                        ';
                    }
                    else{
                        $fanswer = $answer['answer'];
                        if(!empty($answer['answer_remark'])){
                           $fanswer .= '<br>( <strong>Remarks: </strong>'.$answer['answer_remark'].')';
                        }
                        if(!empty($answer['answer_image'])){
                           $fanswer .= '<br>'.$answer['answer_image']; 
                        }
                    }
                    $ans[$answer['fvf_main_field_id']] = $fanswer;
                    if($answer['is_nc_marked'] == '1'){
                        $nc_audit_id = $answer['fvf_main_ans_id'];
                        $ans[$answer['fvf_main_field_id']] = $this->User->getUsernamesFromIds($answer['task_responsibility_id']); 
                    }
                }

                if(!empty($nc_audit_id)){
                    $value->is_nc = 1;
                    // echo 'vipin';
                    $nc_form = $this->db->select('nc_form_id')->get_where('form_via_form_main_forms',array('fvf_main_form_id' => $result[0]->closure_form_id))->row();
                    $questions['nc'] = $this->db->select('fvf_main_field_id,fvf_main_field_name,fvf_main_form_id')->get_where('form_via_form_main_fields',array('fvf_main_form_id' => $nc_form->nc_form_id,'deleted_at' =>'0000-00-00 00:00:00'))->result_array();
                    // $questions = array_merge($questions,$nc_questions);
                    // $is_nc = 0;
                    // if(!empty($nc_form->nc_form_id)){
                        $is_nc = 1;
                        // $key = 'nc';
                        $audit_data =  $this->db->select('fvf_main_audit_id,approve_status,approver_id')->get_where('form_via_form_main_audits',array('nc_id' => $nc_audit_id))->row();
                        $audit_id = $audit_data->fvf_main_audit_id;
                        $value->nc_approve_status  = $audit_data->approve_status;
                        $value->nc_approver_id  = $audit_data->approver_id;
                        // exit();
                        goto vipin;
                    // }
                }
                $value->answer = $ans;
                // print_r($value->answer);

                $value->user_name = "";
                $value->email = "";
                if($value->user_id){
                    $value->user_name = $this->User->getUsernamesFromIds($value->user_id); 
                    $value->email = $this->User->getUserEmailFromIds($value->user_id); 
                }




                // $data2[$key] = $value;
                // echo '<pre>';
                // print_r($data2);

                
                $data[] = $value;
            }
            $data1['questions'] = $questions;
            $data1['data'] = $data;
            

            // echo '<pre>';
            // print_r($data1);
            // exit;
            
            return $data1;
        }else{
            return false;
        }
        
    }

	public function alarmListPopUp($module_id,$id)
	{
		$query = $this->db->query("SELECT `ank_trigger_push_notification`.`id`, `ank_trigger_push_notification`.`user_id`,`ank_trigger_push_notification`.`tag_value`, `ank_trigger_push_notification`.`alarm_id`,`ank_trigger_push_notification`.`module_id`, `ank_trigger_push_notification`.`title`,`ank_trigger_push_notification`.`description`, substring_index( substring_index( ank_trigger_push_notification.user_id, ',', n), ',', -1 ) as userId,users.firstname,users.lastname,users.email,alarms.alarm_name,alarms.resource_id,alarms.parameter_id,locations.location_name,ank_tags.tag_type,ank_tags.parameter_name ,`ank_trigger_push_notification`.`created_at` FROM `ank_trigger_push_notification` join ank_numbers on char_length(ank_trigger_push_notification.user_id) - char_length(replace(ank_trigger_push_notification.user_id, ',', '')) >= n - 1 JOIN users ON users.user_id = substring_index( substring_index( ank_trigger_push_notification.user_id, ',', n), ',', -1 ) JOIN alarms ON alarms.alarm_id = ank_trigger_push_notification.alarm_id JOIN locations ON locations.location_id = alarms.resource_id JOIN ank_tags ON ank_tags.tag_id = alarms.parameter_id WHERE  ank_trigger_push_notification.module_id = $module_id AND ank_trigger_push_notification.alarm_id = $id ");
		
		if ($query->num_rows() > 0)
        {
			return $query->result();
		}else{
			return false;
		}
		
	}
	
	/************************ End Ankit Code************************************/

    //changed by bhavesh
    public function alarmListFlowNew($company_id,$alarm_type = "0"){
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        
        $this->db->select('*');
        $this->db->where("company_id",$company_id);
        $this->db->where("alarm_type",$alarm_type);
        $this->db->where("flowdata !=","");
        $this->db->where("flowy_new",1);
        $this->db->where("module_id",$module_id);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $this->db->order_by("created_at","DESC");
        $res = $this->db->get($this->table_alarms);
        if ($res->num_rows() > 0){
            $result = $res->result();
            $data = array();
            foreach ($result as $key => $value) {
                $value->user_name = "";
                if($value->alarm_users){
                    $value->user_name = $this->User->getUsernamesFromIds($value->alarm_users); 
                }
                $parameter_data = $this->getParameterData($value->parameter_id);
                $resource_data = $this->getResourceData($value->resource_id);
                $value->parameter_name = $parameter_data ? $parameter_data->tag_type : "";
                $value->parameter_type = $parameter_data ? $parameter_data->parameter_name : "";
                $value->resource_name = $resource_data ? $resource_data->location_name : "";
                $data[] = $value;
            }
            return $data;
        }else
        {
            return false;
        }
    }

    public function getClosureFormModules($arg){
        $this->db->select("module_id,module_name");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("company_id",$arg['company_id']);
        $this->db->where("module_type","form_via_form");
        $this->db->where("module_status",0);
        $res = $this->db->get("modules");
        if(!$res->num_rows() > 0){
            return;
        }
        return $res->result();
    }
    public function getClosureForms($arg){
        $this->db->select("fvf_main_form_name,fvf_main_form_id");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("module_id",$arg['module_id']);
        $this->db->where("fvf_main_form_status",0);
        $res = $this->db->get("form_via_form_main_forms");
        if(!$res->num_rows() > 0){
            return;
        }
        return $res->result();
    }
	
}

?>