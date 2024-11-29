<?php

Class TTAT_alarm_model extends CI_Model
{
	public function alarmTypesList(){
		$types = array(
			"stopped_alert"=>"Stopped Alert"
		);
		return $types;
	}
	
	public function getTTATalarmsApi($arg)
	{
		$module_id = $arg['module_id'];
		$user_id = $arg['user_id'];
		$today_date = date('Y-m-d');

		$res = $this->db->query("SELECT nt.user_id,nt.truck_id,nt.alarm_id,nt.alarm_type,tr.name as truck_name,al.name as alarm_name,count(nt.id) as total_alarms,SUM( CASE WHEN DATE(nt.created_at) = '".$today_date."' THEN 1 ELSE 0 END ) as today_alarm FROM ttat_alarm_notifications nt JOIN ttat_alarms al ON nt.alarm_id = al.id JOIN ttat_trucks tr ON nt.truck_id = tr.id WHERE tr.module_id = ".$module_id." AND nt.user_id = ".$user_id." GROUP BY nt.alarm_id ORDER BY nt.id DESC");

		if($res->num_rows() > 0){
			$result = $res->result();
			$data = array();
			foreach($result as $value){
				$alarm_notification_status = $this->checkAlarmNotificationStatus($value->alarm_id,$user_id);
				$value->alarm_notification_status = $alarm_notification_status;
				$data[] = $value;
			}
			return $data;
		}else{
			return array();
		}
	}

	public function checkAlarmNotificationStatus($alarm_id,$user_id)
	{
		$res = $this->db->query("SELECT action_status FROM `ttat_alarm_notifications` WHERE alarm_id = ".$alarm_id." AND user_id = ".$user_id." GROUP BY action_status");
        if ($res->num_rows() > 0){
            $result = $res->result();
            if(count($result) > 1){
                return "Pending";
            }else{
                if($result[0]->action_status == 1){
                    return "Completed";
                }else{
                    return "Pending";
                }
            }
        }else{
            return "";
        }
	}
	
	public function getTTATalarmNotificationsApi($arg)
	{
		$alarm_id = $arg['alarm_id'];
		$user_id = $arg['user_id'];
		
		$path = site_url().IMAGES_UPLOAD_DISPLAY_PATH."ttat/action_images/";
		$res = $this->db->query("SELECT nt.*,tr.name as truck_name,al.name as alarm_name,( CASE WHEN nt.action_status = 1 THEN 'Completed' ELSE 'Pending' END ) as action_status_name,(SELECT CONCAT(firstname,' ',lastname) FROM users WHERE user_id = nt.action_by_id) as action_by_name,( CASE WHEN action_image THEN concat('".$path."',action_image) ELSE '' END ) as action_image,IFNULL(nt.action_remark,'') as action_remark FROM ttat_alarm_notifications nt JOIN ttat_alarms al ON nt.alarm_id = al.id JOIN ttat_trucks tr ON nt.truck_id = tr.id WHERE nt.alarm_id = ".$alarm_id." AND nt.user_id = ".$user_id." GROUP BY nt.id ORDER BY nt.id DESC");

		if($res->num_rows() > 0){
			return $res->result();
		}else{
			return array();
		}
	}
	
	public function getTTATnotificationClouserDetail($arg)
	{
		$id = $arg['id'];
		$path = site_url().IMAGES_UPLOAD_DISPLAY_PATH."ttat/action_images/";
		$this->db->select("*,(SELECT CONCAT(firstname,' ',lastname) FROM users WHERE user_id = ttat_alarm_notifications.action_by_id) as action_by_name, ( CASE WHEN action_image THEN concat('".$path."',action_image) ELSE NULL END ) as action_image, ( CASE WHEN action_status = 1 THEN 'Completed' ELSE 'Pending' END ) as action_status_name ");
		$this->db->where("id",$id);
		$res = $this->db->get("ttat_alarm_notifications");

		if($res->num_rows() > 0){
			return $res->row();
		}else{
			return (object)array();
		}
	}

	public function getAlarmClosureReportList($arg){

		$module_id = $arg['module_id'];

		$date_check = "";
		if($arg['fromdate'] && $arg['todate']){
			$date_check = " AND ( DATE(nt.created_at) >= '".$arg['fromdate']."' AND DATE(nt.created_at) <= '".$arg['todate']."')";
		}
		
		$path = site_url().IMAGES_UPLOAD_DISPLAY_PATH."ttat/action_images/";
		$res = $this->db->query("SELECT nt.*,tr.name as truck_name,al.name as alarm_name,( CASE WHEN nt.action_status = 1 THEN 'Completed' ELSE 'Pending' END ) as action_status_name,(SELECT CONCAT(firstname,' ',lastname) FROM users WHERE user_id = nt.action_by_id) as action_by_name,( CASE WHEN action_image THEN concat('".$path."',action_image) ELSE '' END ) as action_image,IFNULL(nt.action_remark,'') as action_remark FROM ttat_alarm_notifications nt JOIN ttat_alarms al ON nt.alarm_id = al.id JOIN ttat_trucks tr ON nt.truck_id = tr.id WHERE tr.module_id = ".$module_id." ".$date_check." GROUP BY nt.id ORDER BY nt.id DESC");

		if($res->num_rows() > 0){
			return $res->result();
		}else{
			return array();
		}
	}
}

?>