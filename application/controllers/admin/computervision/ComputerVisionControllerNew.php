<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class ComputerVisionControllerNew extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User');
        $this->load->model('Sitefunction');
        $this->load->model('CommonConnectionModel');
        $this->load->model('AuditDatabaseModel');
        $this->load->model('ComputerVisionModel');
        $this->load->model('DeviceModel');
        $this->load->model('PlantModel');
		$this->load->model('EmailModel');
		$this->load->model('NotificationModel');
		if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
		$this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
    }

	public function infoAnalogModelPopup()
	{
		if(!empty($_POST))
		{	
			$tag_id = $this->input->post("tag_id");
			$colname = $this->input->post("tag_col_name");
			$alarm_id = $this->input->post("alarm_id");

			$get_table = $this->db->query("SELECT `plc_table_name` FROM `view_plc_details_techfiles` where company_id = $this->company_id AND tag_id=$tag_id")->row();
			$table_name = $get_table->plc_table_name;
             

			if(!empty($table_name))
				//
			{	
				$resultData = $this->Sitefunction->getTablePlc($colname,'id','desc',$table_name);

				$response  = '<table border="0" width="100%">';
				$response .=	'<thead>';
				$response .=	'<tr>';
				$response .=	'<th title="Field #2">';
				$response .=	'Value';
				$response .=	'</th>';
				// $response .=	'<th title="Field #2">';
				// $response .=	'Parameter Name';
				// $response .=	'</th>';
				$response .=	'<th title="Field #2">';
				$response .=	'Created at';
				$response .=	'</th>';
				$response .=	'</tr>';
				$response .=	'</thead>';
				$response .=	'<tbody>';
					
				foreach($resultData as $responce)
				{
					$response .= '<tr>';
					$response .= '<td>'.$responce->tag_data.'</td>';
					//$response .= '<td>'.$responce->tag_id.'</td>';
					$response .= '<td>'.$responce->created_at.'</td>';
					$response .= '</tr>';
				}

				$response .= '</tbody>';
				$response .= '</table>';
				

				$trigger_name = $this->input->post("trigger_name");
				//$tag_id = $this->input->post("tag_id");
				$alaramUser = $this->db->query("SELECT locations.location_name,users.firstname,users.user_id,users.lastname,users.email, alarms.module_id,alarms.alarm_id, SUBSTRING_INDEX(SUBSTRING_INDEX(alarms.alarm_users, ',', n), ',', -1) AS alarm_users,alarms.parameter_id,alarms.resource_id,alarms.alarm_name, view_plc_details_techfiles.plc_table_name, view_plc_details_techfiles.tag_name, view_plc_details_techfiles.tag_col_name FROM alarms JOIN ank_numbers ON CHAR_LENGTH(alarms.alarm_users) - CHAR_LENGTH(REPLACE(alarms.alarm_users, ',', '')) >= n - 1 JOIN users ON users.user_id = SUBSTRING_INDEX(SUBSTRING_INDEX(alarms.alarm_users, ',', n), ',', -1) join view_plc_details_techfiles ON view_plc_details_techfiles.tag_id = alarms.parameter_id JOIN locations ON locations.location_id = alarms.resource_id WHERE alarms.parameter_id = $tag_id AND alarms.alarm_id=$alarm_id AND alarms.deleted_at='0000-00-00 00:00:00'")->result();
				// echo "SELECT locations.location_name,users.firstname,users.user_id,users.lastname,users.email, alarms.module_id,alarms.alarm_id, SUBSTRING_INDEX(SUBSTRING_INDEX(alarms.alarm_users, ',', n), ',', -1) AS alarm_users,alarms.parameter_id,alarms.resource_id,alarms.alarm_name, view_plc_details_techfiles.plc_table_name, view_plc_details_techfiles.tag_name, view_plc_details_techfiles.tag_col_name FROM alarms JOIN ank_numbers ON CHAR_LENGTH(alarms.alarm_users) - CHAR_LENGTH(REPLACE(alarms.alarm_users, ',', '')) >= n - 1 JOIN users ON users.user_id = SUBSTRING_INDEX(SUBSTRING_INDEX(alarms.alarm_users, ',', n), ',', -1) join view_plc_details_techfiles ON view_plc_details_techfiles.tag_id = alarms.parameter_id JOIN locations ON locations.location_id = alarms.resource_id WHERE alarms.parameter_id = $tag_id AND alarms.alarm_id=$alarm_id AND alarms.deleted_at='0000-00-00 00:00:00'";
				// die();
				if(!empty($alaramUser))
				{
					$abc =  count($alaramUser);
					

					$rowCnt=0;
					$UserID=array();
					foreach($alaramUser as $au)
					{
						$analog_id = $this->input->post("analog_id");
						$userMessage = $this->db->query("select message from ank_analog where analog_id = $analog_id")->row();

						$date = $this->db->query("select ".$colname." as tag_data, created_at from ".$au->plc_table_name." order by id desc")->row();

						// echo "select ".$colname." as tag_data, created_at from ".$au->plc_table_name." order by id desc";

					    $fullname = $au->firstname.' '.$au->lastname; //echo "<br>";
						
						

						$userData = $this->CommonConnectionModel->fetchSingleData('users', array('user_id'=>$au->alarm_users));

						$email = ($userData) ? $userData->email : '';
						$created_at = $date->created_at;
						$tag_data = $date->tag_data;
						//$date->parameter_id;
						
						$cc = 'er.chandrama@gmail.com';
						$subject = $au->alarm_name.' On '.$au->location_name;
						$messageNotification  = $userMessage->message.' On '. $au->location_name.', '.$tag_data.' at '.$created_at;
						$message = "Dear Sir/Ma'am, <br><br> Pls find the Parameter Details Below, <br><br>
						Alarm Name : ".$au->alarm_name." <br>
						Parameter Name : ".$au->tag_name." <br>
						Message : ".$messageNotification." <br>
						<br>
						Thanks ! <br>";
						//die();
						$res = $this->EmailModel->sendEmail($email,null,$subject,$message);
						if($res>0)
						{
							$alarm_id = $au->alarm_id;
							$module_id = $au->module_id;
							$whereArray = array('module_id'=>$au->module_id, 'user_id'=>$au->alarm_users,'message'=>$messageNotification,'subject'=>$subject);
							$this->NotificationModel->sendNotificationinfoModelPopup($whereArray);

							$UserID[] = $au->alarm_users;
						}
					}
					$user_imp = implode(',', $UserID);
					$insertData = array("user_id"=>$user_imp,"title"=>$subject,"description"=>$messageNotification,"alarm_id"=>$alarm_id,"module_id"=>$module_id,"tag_value"=>$tag_data,"notification_type"=>"manual");
					$insertData['created_at'] = CURRENT_DATETIME;
					$data_insert_id = $this->Sitefunction->insertData("ank_trigger_push_notification",$insertData);

					echo $response;
				}
			}
		}
	}
	
	public function sendEmailToAnalogUser($subject='',$email='',$fullname='',$tag_id='',$tag_data='',$created_at='',$cc='')
	{
		$message = "Dear Sir/Ma'am, <br><br> Pls find the Parameter Details Below, <br><br>
		Parameter Name : ".$tag_id." <br>
		Value : ".$tag_data." <br>
		Date Time : ".$created_at." <br><br>
		Thanks ! <br>"; 
		
		$res = $this->EmailModel->sendEmail($email,null,$subject,$message,$cc);
		return $res;
	}
	
	public function cronJobCounterEmailNotification()
	{
		$user_data = $this->db->query("select view_plc_details_techfiles.plc_table_name,view_plc_details_techfiles.tag_type,users.user_id, users.firstname,users.lastname,users.email, alarms.alarm_id,alarms.module_id, substring_index( substring_index( alarms.alarm_users, ',', n), ',', -1 ) as alarm_users,alarms.parameter_id,alarms.resource_id from alarms join ank_numbers on char_length(alarms.alarm_users) - char_length(replace(alarms.alarm_users, ',', '')) >= n - 1 JOIN users ON users.user_id = substring_index( substring_index( alarms.alarm_users, ',', n), ',', -1 ) join view_plc_details_techfiles ON view_plc_details_techfiles.tag_id = alarms.parameter_id")->result("array");	
		if(!empty($user_data))
		{
			foreach($user_data as $userData)
			{	
				$table_name = $userData['plc_table_name'];
				$tag_type = $userData['tag_type'];
				if(!empty($table_name))
				{	
					$tag_id = $userData['parameter_id']; //exit;
					$dataCounter = $this->db->query("SELECT * FROM `ank_counter` where tag_id=$tag_id")->result("array");
					if(!empty($dataCounter))
					{
						foreach($dataCounter as $data_c)
						{
							$checkDataInTable = $this->db->query("SELECT * FROM ".$table_name." WHERE tag_id='".$tag_type."' ORDER BY id desc")->row();
							$conterTime = date("H:i");
							$notificationTime = $data_c['counter_time'];
							$tag_id2 = $userData['parameter_id']; //exit;
							if($notificationTime == $conterTime)
							{									
								$dataInTable = $this->db->query("select view_plc_details_techfiles.plc_table_name,view_plc_details_techfiles.tag_type,users.user_id, users.firstname,users.lastname,users.email, alarms.alarm_id,alarms.module_id, substring_index( substring_index( alarms.alarm_users, ',', n), ',', -1 ) as alarm_users,alarms.parameter_id,alarms.resource_id from alarms join ank_numbers on char_length(alarms.alarm_users) - char_length(replace(alarms.alarm_users, ',', '')) >= n - 1 JOIN users ON users.user_id = substring_index( substring_index( alarms.alarm_users, ',', n), ',', -1 ) join view_plc_details_techfiles ON view_plc_details_techfiles.tag_id = alarms.parameter_id where alarms.parameter_id=$tag_id2")->result("array");
								
								foreach($dataInTable as $dt_in)
								{
									$subject = "Counter Trigger";
									$fullname = $dt_in['firstname'].' '.$dt_in['lastname'];
									$tag_id = $checkDataInTable->tag_id;
									$email = "aaravslife@gmail.com";
									// //$cc = 'ankit.kumar@designx.in';
									$tag_data = $checkDataInTable->tag_data;
									$created_at = $checkDataInTable->created_at; 
									$message = "Dear Sir/Ma'am, <br><br> Pls find the Parameter Details Below, <br><br>
									Parameter Name : ".$tag_id." <br>
									Value : ".$tag_data." <br>
									Date Time : ".$created_at." <br><br>
									Thanks ! <br>";  //echo "<br>";//exit;
									$res = $this->EmailModel->sendEmail($email,null,$subject,$message);
									if($res==1)
									{
										$this->user_id = $userData['user_id'];
										$alarm_id  = $dt_in['alarm_id'];
										$module_id  = $dt_in['module_id'];
										$insertData = array("user_id"=>$this->user_id,"title"=>$subject,"description"=>$notificationMessage,"alarm_id"=>$alarm_id,"module_id"=>$module_id,"tag_value"=>$tag_value);
										$message = 'Current Production is '.$tag_data.' for '.$tag_id.' at '.$created_at.''; 
										$insertData = array("user_id"=>$this->user_id,"title"=>$subject,"description"=>$message);
										$insertData['created_at'] = CURRENT_DATETIME;
										$data_insert_id = $this->Sitefunction->insertData("ank_trigger_push_notification",$insertData);
										$whereArray = array('user_id'=>$this->user_id,'message'=>$message,'subject'=>$subject);
										$this->NotificationModel->sendNotificationinfoModelPopup($whereArray);
									}
								}
							}
						}
					}
				}
			}
		}
	}
	
	public function dashboardIotControl()
	{
		if($this->input->get("id") != ''){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("device_add","device_id",$this->input->get("id"));
            $data['device_id'] = $this->input->get("id");
			$data['pc_model_id'] = $data['edit_data']->plc_model_id;
			$check_manual_id = $data['edit_data']->manual_id;
        }
        $data['gateway_list'] = $this->Sitefunction->getIdWiseDataLimit("ank_gateway","company_id",$this->company_id);
		$data['site_list'] = $this->Sitefunction->getIdWiseDataAllData("sites","company_id",$this->company_id);
        $data['machine_list'] = $this->Sitefunction->getIdWiseDataLimit("device_add","user_id",$this->user_id);
        $data['device_list'] = $this->DeviceModel->getDeviceList($this->company_id);
		$data['device_brand_list'] = $this->Sitefunction->getTableData("plc_brand");
        $this->load->view("computer_vision/dashboard_iot_control",$data);
	}
	
	public function dashboardIotFilter()
	{   
		$data['site_list'] = $this->Sitefunction->getIdWiseDataAllData("sites","company_id",$this->company_id);
		$data['machine_list'] = $this->Sitefunction->getIdWiseDataAllData("device_add","user_id",$this->user_id);
		$data['device_list'] = $this->DeviceModel->getDeviceList($this->company_id);
		$data['device_brand_list'] = $this->Sitefunction->getTableData("plc_brand");
		$this->load->view("computer_vision/dashboard_iot_plc_filter",$data);
	}
	
	public function dashboardIotFilterGateway()
	{   
		$data['gateway_list'] = $this->Sitefunction->getIdWiseDataAllData("ank_gateway","company_id",$this->company_id);
		$this->load->view("computer_vision/dashboard_iot_gateway_filter",$data);
	}
	
	public function cronJobBooleanEmailNotificationCondition()
	{
		$alarmData = $this->db->query("SELECT alarms.resource_id,alarms.alarm_id,alarms.module_id,alarms.parameter_id,ank_boolean.interval_time_min,ank_boolean.message,ank_boolean.counter_value,ank_boolean.counter_time,ank_boolean.trigger_name,ank_boolean.to,alarms.alarm_name,alarms.resource_id,alarms.alarm_users,view_plc_details_techfiles.plc_table_name ,view_plc_details_techfiles.tag_type  ,locations.location_name FROM ank_boolean JOIN alarms ON ank_boolean.alarm_id= alarms.alarm_id JOIN view_plc_details_techfiles ON ank_boolean.tag_id= view_plc_details_techfiles.tag_id  JOIN locations ON locations.location_id = alarms.resource_id WHERE ank_boolean.deleted_at='0000-00-00 00:00:00' AND alarms.deleted_at = '0000-00-00 00:00:00' AND ank_boolean.trigger_name != '' GROUP BY ank_boolean.ank_boolean_id")->result();
		if(!empty($alarmData))
		{ 
			foreach($alarmData as $at)
			{
				$table_name = $at->plc_table_name;
				$alarm_name = $at->alarm_name;
				$trigger_condition    = $at->trigger_name;
				$to_value    = $at->to;
				$tag_id    = $at->tag_type;
				$alarm_id    = $at->alarm_id;
				
				$alarm_users    = $at->alarm_users;
				$tag_col_name= "tag".$tag_id ;
				$checkDataInTable = $this->db->query("SELECT ".$tag_col_name." as tag_data, created_at FROM ".$table_name." ORDER BY id desc limit 1")->row();
				if($at->trigger_name == '='){
					echo 'equal';
					$condition = ($checkDataInTable->tag_data == $to_value);
				}else if($at->trigger_name == '!='){
				   echo 'not equal';
				   $condition = ($checkDataInTable->tag_data != $to_value);
				}

				if($condition)
				{	
					$fetch_view_data = $this->db->query("select alarm_users,parameter_id from alarms where parameter_id='$tag_id'")->result();
						foreach($fetch_view_data as $fvd)
						{
							$email_data = $this->db->query("select users.firstname,users.user_id,users.lastname,users.email, alarms.module_id,alarms.alarm_id, substring_index( substring_index( alarms.alarm_users, ',', n), ',', -1 ) as alarm_users,alarms.parameter_id,alarms.resource_id from alarms join ank_numbers on char_length(alarms.alarm_users) - char_length(replace(alarms.alarm_users, ',', '')) >= n - 1 JOIN users ON users.user_id = substring_index( substring_index( alarms.alarm_users, ',', n), ',', -1 ) where alarms.parameter_id = '$fvd->parameter_id' AND alarms.alarm_id=$alarm_id")->result();
							if(!empty($email_data))
							{
								$UserID=array();
								foreach($email_data as $ed)
								{
									$subject = $at->alarm_name.' On '.$at->location_name;
									$created_at = $checkDataInTable->created_at;	
									
									$userData = $this->CommonConnectionModel->fetchSingleData('users', array('user_id'=>$ed->alarm_users));
									$email = ($userData) ? $userData->email : '';
									$tag_value = $checkDataInTable->tag_data;
									$notificationMessage  = $at->message.' On '. $at->location_name.' at '.$created_at;
									$message = "Dear Sir/Ma'am, <br><br> Pls find the Parameter Details Below, <br><br>
									Alarm Name : ".$alarm_name." <br>
									Parameter Name : ".$tag_value." <br>
									Message : ".$notificationMessage." <br>
									<br>
									Thanks ! <br>";
									
									$currentDateTime =  date("Y-m-d H:i:s");
									$checkTime = $this->db->query("SELECT alarm_id, TIMESTAMPDIFF(MINUTE,T.created_at,'".$currentDateTime."') AS minuts from ank_trigger_push_notification T WHERE alarm_id = ".$alarm_id." ORDER BY id DESC LIMIT 1")->row();
									$countData = $this->db->query("SELECT COUNT(alarm_id) AS al_count FROM ank_trigger_push_notification WHERE alarm_id = ".$alarm_id."")->row();
									$data_Count = $countData->al_count; //exit;
									$diff_time = ($checkTime->minuts > 0 ? $checkTime->minuts : 0);
									if($diff_time > $at->interval_time_min)
									{
										$res = $this->EmailModel->sendEmail($email,null,$subject,$message); 
										if($res==1)
										{
											//Changed by Bhavesh
											$alarm_id = $ed->alarm_id;
											$module_id = $ed->module_id;
											$whereArray = array('user_id'=>$ed->alarm_users,'message'=>$notificationMessage,'subject'=>$subject);
											$this->NotificationModel->sendNotificationinfoModelPopup($whereArray);
											$UserID[] = $ed->alarm_users;	
										}
									}
									else if($data_Count==0)
									{
										$subject = $at->alarm_name.' On '.$at->location_name;
										$userData = $this->CommonConnectionModel->fetchSingleData('users', array('user_id'=>$ed->alarm_users));

										$email = ($userData) ? $userData->email : '';
										$created_at = $checkDataInTable->created_at;
										$tag_value = $checkDataInTable->tag_data;
							
										$notificationMessage  = $at->message.' On '. $at->location_name.' at '.$created_at;
										
										$message = "Dear Sir/Ma'am, <br><br> Pls find the Parameter Details Below, <br><br>
										Alarm Name : ".$alarm_name." <br>
										Parameter Name : ".$tag_value." <br>
										Message : ".$notificationMessage." <br>
										<br>
										Thanks ! <br>";
										$res = $this->EmailModel->sendEmail($email,null,$subject,$message); 
										if($res==1)
										{
											$alarm_id = $ed->alarm_id;
											$module_id = $ed->module_id;
											$whereArray = array('user_id'=>$ed->alarm_users,'message'=>$notificationMessage,'subject'=>$subject);
											$this->NotificationModel->sendNotificationinfoModelPopup($whereArray);
											$UserID[] = $ed->alarm_users;
											
										}
										
									}
								}
								if(count($UserID) > 0)
								{
									$user_imp = implode(',', $UserID);
									$insertData = array("user_id"=>$user_imp,"title"=>$subject,"description"=>$notificationMessage,"alarm_id"=>$alarm_id,"module_id"=>$module_id,"tag_value"=>$tag_value,"notification_type"=>"auto");
									$insertData['created_at'] = CURRENT_DATETIME;
									$data_insert_id = $this->Sitefunction->insertData("ank_trigger_push_notification",$insertData);
								}
								break;
							}
														
						}
					}
					else
					{
					echo "else false";
				}
				
			}

		}
		
	}
	
	public function cronJobCounterEmailNotificationCondition()
	{
		//echo "<pre>";
		$alarmData = $this->db->query("SELECT alarms.resource_id,alarms.alarm_id,alarms.module_id,alarms.parameter_id,ank_counter.interval_time_min,ank_counter.message,ank_counter.counter_value,ank_counter.counter_time,ank_counter.trigger_name,alarms.alarm_name,alarms.resource_id,alarms.alarm_users,view_plc_details_techfiles.plc_table_name ,view_plc_details_techfiles.tag_type,locations.location_name FROM ank_counter JOIN alarms ON ank_counter.alarm_id= alarms.alarm_id JOIN view_plc_details_techfiles ON ank_counter.tag_id= view_plc_details_techfiles.tag_id JOIN locations ON locations.location_id = alarms.resource_id WHERE ank_counter.deleted_at='0000-00-00 00:00:00' AND alarms.deleted_at = '0000-00-00 00:00:00' AND ank_counter.trigger_name != '' GROUP BY ank_counter.counter_id")->result();
		if(!empty($alarmData))
		{ 
			foreach($alarmData as $at)
			{
				$table_name = $at->plc_table_name;
				$alarm_name = $at->alarm_name;
				$trigger_condition    = $at->trigger_name;
				$tag_id    = $at->tag_type;
				$alarm_id    = $at->alarm_id;
				$alarm_users    = $at->alarm_users;
				$counter_value    = $at->counter_value;

				$tag_col_name= "tag".$tag_id ;
				$checkDataInTable = $this->db->query("SELECT ".$tag_col_name." as tag_data, created_at FROM ".$table_name." ORDER BY id desc limit 1")->row(); 
				
				if($at->trigger_name == '='){
					echo 'equal';
					$condition = ($checkDataInTable->tag_data == $counter_value);
				}else if($at->trigger_name == '!='){
				   echo 'not equal';
				   $condition = ($checkDataInTable->tag_data != $counter_value);
				}
				else if($at->trigger_name == '>='){
				   echo 'Greater than equal';
				   $condition = ($checkDataInTable->tag_data >= $counter_value);
				}
				else if($at->trigger_name == '<='){
				   echo 'Less than equal';
				   $condition = ($checkDataInTable->tag_data <= $counter_value);
				}
				
				if($condition)
				{
					$fetch_view_data = $this->db->query("select alarm_users,parameter_id from alarms where parameter_id='$tag_id'")->result();
						foreach($fetch_view_data as $fvd)
						{
							$email_data = $this->db->query("select users.firstname,users.user_id,users.lastname,users.email, alarms.module_id,alarms.alarm_id, substring_index( substring_index( alarms.alarm_users, ',', n), ',', -1 ) as alarm_users,alarms.parameter_id,alarms.resource_id from alarms join ank_numbers on char_length(alarms.alarm_users) - char_length(replace(alarms.alarm_users, ',', '')) >= n - 1 JOIN users ON users.user_id = substring_index( substring_index( alarms.alarm_users, ',', n), ',', -1 ) where alarms.parameter_id = '$fvd->parameter_id' AND alarms.alarm_id=$alarm_id")->result();
							if(!empty($email_data))
							{
								$UserID=array();
								foreach($email_data as $ed)
								{
									$subject = $at->alarm_name.' On '.$at->location_name;
									$created_at = $checkDataInTable->created_at;
									$userData = $this->CommonConnectionModel->fetchSingleData('users', array('user_id'=>$ed->alarm_users));
									$email = ($userData) ? $userData->email : '';
									$tag_value = $checkDataInTable->tag_data;
									$notificationMessage  = $at->message.' On '. $at->location_name.', '.$tag_value.' at '.$created_at;
									$message = "Dear Sir/Ma'am, <br><br> Pls find the Parameter Details Below, <br><br>
									Alarm Name : ".$alarm_name." <br>
									Parameter Name : ".$tag_value." <br>
									Message : ".$notificationMessage." <br>
									<br>
									Thanks ! <br>";
									
									$currentDateTime =  date("Y-m-d H:i:s");
									$checkTime = $this->db->query("SELECT alarm_id, TIMESTAMPDIFF(MINUTE,T.created_at,'".$currentDateTime."') AS minuts from ank_trigger_push_notification T WHERE alarm_id = ".$alarm_id." ORDER BY id DESC LIMIT 1")->row();
									
									$diff_time = ($checkTime->minuts > 0 ? $checkTime->minuts : 0);
									$countData = $this->db->query("SELECT COUNT(alarm_id) AS al_count FROM ank_trigger_push_notification WHERE alarm_id = ".$alarm_id."")->row();
									$data_Count = $countData->al_count; //exit;
									if($diff_time > $at->interval_time_min)
									{
										
										$res = $this->EmailModel->sendEmail($email,null,$subject,$message); 
										if($res==1)
										{
											
											//Changed by Bhavesh
											$alarm_id = $ed->alarm_id;
											$module_id = $ed->module_id;
											$whereArray = array('user_id'=>$ed->alarm_users,'message'=>$notificationMessage,'subject'=>$subject);
											$this->NotificationModel->sendNotificationinfoModelPopup($whereArray);
											$UserID[] = $ed->alarm_users;
											
										}
										
									}
									else if($data_Count==0)
									{
										$email = $ed->email;
										$created_at = $checkDataInTable->created_at;
										$subject = $at->alarm_name.' On '.$at->location_name;
										$tag_value = $checkDataInTable->tag_data;
										$notificationMessage  = $at->message.' On '. $at->location_name.', '.$tag_value.' at '.$created_at;
										$message = "Dear Sir/Ma'am, <br><br> Pls find the Parameter Details Below, <br><br>
										Alarm Name : ".$alarm_name." <br>
										Parameter Name : ".$tag_value." <br>
										Message : ".$notificationMessage." <br>
										<br>
										Thanks ! <br>";
										$res = $this->EmailModel->sendEmail($email,null,$subject,$message); 
										if($res==1)
										{
											
											$alarm_id = $ed->alarm_id;
											$module_id = $ed->module_id;
											$whereArray = array('user_id'=>$ed->alarm_users,'message'=>$notificationMessage,'subject'=>$subject);
											$this->NotificationModel->sendNotificationinfoModelPopup($whereArray);
											$UserID[] = $ed->alarm_users;
											
										}
										
									}
									
								}
								if(count($UserID) > 0)
								{
									$user_imp = implode(',', $UserID);
									$insertData = array("user_id"=>$user_imp,"title"=>$subject,"description"=>$notificationMessage,"alarm_id"=>$alarm_id,"module_id"=>$module_id,"tag_value"=>$tag_value,"notification_type"=>"auto");
									$insertData['created_at'] = CURRENT_DATETIME;
									$data_insert_id = $this->Sitefunction->insertData("ank_trigger_push_notification",$insertData);
								}
								break;
							}
							
						}

					}
					
				}
				
			}

		}
		
	
	public function cronJobAnalogEmailNotification()
	{
		$alarmData = $this->db->query("SELECT  alarms.resource_id,alarms.alarm_id,alarms.module_id,alarms.parameter_id,ank_analog.interval_time_min,ank_analog.message,ank_analog.analog_trigger_name,ank_analog.counter_time,ank_analog.trigger_condition,alarms.alarm_name,alarms.resource_id,alarms.alarm_users,view_plc_details_techfiles.plc_table_name ,view_plc_details_techfiles.tag_type,locations.location_name FROM ank_analog JOIN alarms ON ank_analog.alarm_id= alarms.alarm_id JOIN view_plc_details_techfiles ON ank_analog.tag_id= view_plc_details_techfiles.tag_id JOIN locations ON locations.location_id = alarms.resource_id WHERE ank_analog.deleted_at='0000-00-00 00:00:00' AND alarms.deleted_at = '0000-00-00 00:00:00' AND ank_analog.trigger_condition != '' GROUP BY ank_analog.analog_id")->result();
		
		if(!empty($alarmData))
		{ 
			foreach($alarmData as $at)
			{
				$table_name = $at->plc_table_name;
				$alarm_name = $at->alarm_name;
				$trigger_condition    = $at->trigger_condition;
				$tag_id    = $at->tag_type;
				$alarm_id    = $at->alarm_id;
				$alarm_users    = $at->alarm_users;
				$counter_value    = $at->analog_trigger_name;
				$tag_col_name= "tag".$tag_id ;

				$checkDataInTable = $this->db->query("SELECT ".$tag_col_name." as tag_data, created_at FROM ".$table_name." ORDER BY id desc limit 1")->row();
				
				if($at->trigger_condition == '='){
					echo 'equal';
					$condition = ($checkDataInTable->tag_data == $counter_value);
				}else if($at->trigger_condition == '!='){
				   echo 'not equal';
				   $condition = ($checkDataInTable->tag_data != $counter_value);
				}
				else if($at->trigger_condition == '>='){
				   echo 'Greater than equal';
				   $condition = ($checkDataInTable->tag_data >= $counter_value);
				}
				else if($at->trigger_condition == '<='){
				   echo 'Less than equal';
				   $condition = ($checkDataInTable->tag_data <= $counter_value);
				}
				
				if($condition)
				{
					   $fetch_view_data = $this->db->query("select alarm_users,parameter_id from alarms where parameter_id='$tag_id'")->result();
						foreach($fetch_view_data as $fvd)
						{
							
							$email_data = $this->db->query("select users.firstname,users.user_id,users.lastname,users.email, alarms.module_id,alarms.alarm_id, substring_index( substring_index( alarms.alarm_users, ',', n), ',', -1 ) as alarm_users,alarms.parameter_id,alarms.resource_id from alarms join ank_numbers on char_length(alarms.alarm_users) - char_length(replace(alarms.alarm_users, ',', '')) >= n - 1 JOIN users ON users.user_id = substring_index( substring_index( alarms.alarm_users, ',', n), ',', -1 ) where alarms.parameter_id = '$fvd->parameter_id' AND alarms.alarm_id=$alarm_id")->result();
							if(!empty($email_data))
							{
								$UserID=array();
								foreach($email_data as $ed)
								{
									//$email = $ed->email;
									$userData = $this->CommonConnectionModel->fetchSingleData('users', array('user_id'=>$ed->alarm_users));
									$email = ($userData) ? $userData->email : '';
									
									$created_at = $checkDataInTable->created_at;
									
									$subject = $at->alarm_name.' On '.$at->location_name;
									$tag_value = $checkDataInTable->tag_data;
									$notificationMessage  = $at->message.' On '. $at->location_name.', '.$tag_value.' at '.$created_at;
									$message = "Dear Sir/Ma'am, <br><br> Pls find the Parameter Details Below, <br><br>
									Alarm Name : ".$alarm_name." <br>
									Parameter Name : ".$tag_value." <br>
									Message : ".$notificationMessage." <br>
									<br>
									Thanks ! <br>";
									
									$currentDateTime =  date("Y-m-d H:i:s");
									$checkTime = $this->db->query("SELECT alarm_id, TIMESTAMPDIFF(MINUTE,T.created_at,'".$currentDateTime."') AS minuts from ank_trigger_push_notification T WHERE alarm_id = ".$alarm_id." ORDER BY id DESC LIMIT 1")->row();
									$diff_time = ($checkTime->minuts > 0 ? $checkTime->minuts : 0);
									$countData = $this->db->query("SELECT COUNT(alarm_id) AS al_count FROM ank_trigger_push_notification WHERE alarm_id = ".$alarm_id."")->row();
									$data_Count = $countData->al_count; //exit;
									if($diff_time > $at->interval_time_min)
									{
										$res = $this->EmailModel->sendEmail($email,null,$subject,$message); 
										if($res==1)
										{
											//Changed by Bhavesh
											$alarm_id = $ed->alarm_id;
											$module_id = $ed->module_id;
											$whereArray = array('user_id'=>$ed->alarm_users,'message'=>$notificationMessage,'subject'=>$subject);
											$this->NotificationModel->sendNotificationinfoModelPopup($whereArray);
											$UserID[] = $ed->alarm_users;
											
										}
										
									}
									else if($data_Count==0)
									{
										$email = $ed->email;
										$created_at = $checkDataInTable->created_at;
										
										$subject = $at->alarm_name.' On '.$at->location_name;
										$tag_value = $checkDataInTable->tag_data;
										$notificationMessage  = $at->message.' On '. $at->location_name.', '.$tag_value.' at '.$created_at;
										$message = "Dear Sir/Ma'am, <br><br> Pls find the Parameter Details Below, <br><br>
										Alarm Name : ".$alarm_name." <br>
										Parameter Name : ".$tag_data." <br>
										Message : ".$notificationMessage." <br>
										<br>
										Thanks ! <br>";
										$res = $this->EmailModel->sendEmail($email,null,$subject,$message); 
										if($res==1)
										{
											$alarm_id = $ed->alarm_id;
											$module_id = $ed->module_id;
											$whereArray = array('user_id'=>$ed->alarm_users,'message'=>$notificationMessage,'subject'=>$subject);
											$this->NotificationModel->sendNotificationinfoModelPopup($whereArray);
											$UserID[] = $ed->alarm_users;
											
										}
										
									}
									
								}
								if(count($UserID) > 0)
								{
									$user_imp = implode(',', $UserID);
									$insertData = array("user_id"=>$user_imp,"title"=>$subject,"description"=>$notificationMessage,"alarm_id"=>$alarm_id,"module_id"=>$module_id,"tag_value"=>$tag_data,"notification_type"=>"auto");
									$insertData['created_at'] = CURRENT_DATETIME;
									$data_insert_id = $this->Sitefunction->insertData("ank_trigger_push_notification",$insertData);
								}
								
								break;
								
							}
							
					}
					
				}
				
			}

		}
		
	}
	
	public function cronJobBooleanEmailNotificationTime()
	{
		echo "<pre>";
		$alarmData = $this->db->query("SELECT alarms.resource_id,alarms.alarm_id,alarms.module_id,alarms.parameter_id,ank_boolean.interval_time_min,ank_boolean.message,ank_boolean.counter_value,ank_boolean.counter_time,ank_boolean.trigger_name,ank_boolean.to,alarms.alarm_name,alarms.resource_id,alarms.alarm_users,view_plc_details_techfiles.plc_table_name ,view_plc_details_techfiles.tag_type,locations.location_name FROM ank_boolean JOIN alarms ON ank_boolean.alarm_id= alarms.alarm_id JOIN view_plc_details_techfiles ON ank_boolean.tag_id= view_plc_details_techfiles.tag_id JOIN locations ON locations.location_id = alarms.resource_id WHERE ank_boolean.counter_time != '' GROUP BY ank_boolean.ank_boolean_id")->result();
		if(!empty($alarmData))
		{ 
			foreach($alarmData as $at)
			{

				$counter_time = $at->counter_time;
				$table_name = $at->plc_table_name;
				$alarm_name = $at->alarm_name;
				$trigger_condition    = $at->trigger_name;
				$to_value    = $at->to;
				$tag_id    = $at->tag_type;
				$alarm_id    = $at->alarm_id;
				$alarm_users    = $at->alarm_users;
				$tag_col_name= "tag".$tag_id ;
				$checkDataInTable = $this->db->query("SELECT ".$tag_col_name." as tag_data, created_at FROM ".$table_name." ORDER BY id desc limit 1")->row();
				if(!empty($checkDataInTable))
				{
					$fetch_view_data = $this->db->query("select alarm_users,parameter_id from alarms where parameter_id='$tag_id'")->result();
						foreach($fetch_view_data as $fvd)
						{
							$email_data = $this->db->query("select users.firstname,users.user_id,users.lastname,users.email, alarms.module_id,alarms.alarm_id, substring_index( substring_index( alarms.alarm_users, ',', n), ',', -1 ) as alarm_users,alarms.parameter_id,alarms.resource_id from alarms join ank_numbers on char_length(alarms.alarm_users) - char_length(replace(alarms.alarm_users, ',', '')) >= n - 1 JOIN users ON users.user_id = substring_index( substring_index( alarms.alarm_users, ',', n), ',', -1 ) where alarms.parameter_id = '$fvd->parameter_id' AND alarms.alarm_id=$alarm_id")->result();
							if(!empty($email_data))
							{
								$UserID=array();
								foreach($email_data as $ed)
								{
									$conterTime = date("H:i");
									$notificationTime = $counter_time;
									if($notificationTime == $conterTime)
									{
										$created_at = $checkDataInTable->created_at;
										$subject = $at->alarm_name.' On '.$at->location_name;
										//$email = $ed->email;
										$userData = $this->CommonConnectionModel->fetchSingleData('users', array('user_id'=>$ed->alarm_users));
										$email = ($userData) ? $userData->email : '';
										$tag_value = $checkDataInTable->tag_data;
										$notificationMessage  = $at->message.' On '. $at->location_name.' at '.$created_at;
										$message = "Dear Sir/Ma'am, <br><br> Pls find the Parameter Details Below, <br><br>
										Alarm Name : ".$alarm_name." <br>
										Parameter Name : ".$tag_data." <br>
										Message : ".$notificationMessage." <br>
										<br>
										Thanks ! <br>";
										
										$res = $this->EmailModel->sendEmail($email,null,$subject,$message); 
										if($res==1)
										{									
											//Changed by Bhavesh
											$alarm_id = $ed->alarm_id;
											$module_id = $ed->module_id;
											$whereArray = array('user_id'=>$ed->alarm_users,'message'=>$notificationMessage,'subject'=>$subject);
											$this->NotificationModel->sendNotificationinfoModelPopup($whereArray);
											$UserID[] = $ed->alarm_users;

											echo $res;
										}
										
									}
									
								}
								if(count($UserID) > 0)
								{
									$user_imp = implode(',', $UserID);
									$insertData = array("user_id"=>$user_imp,"title"=>$subject,"description"=>$notificationMessage,"alarm_id"=>$alarm_id,"module_id"=>$module_id,"tag_value"=>$tag_value,"notification_type"=>"auto");
									$insertData['created_at'] = CURRENT_DATETIME;
									$data_insert_id = $this->Sitefunction->insertData("ank_trigger_push_notification",$insertData);
								}
								break;
							}
							
						}
					}
					
				}

			}
			
		}
	
	public function cronJobCounterEmailNotificationTime()
	{
		echo "<pre>";
		$alarmData = $this->db->query("SELECT alarms.resource_id,locations.location_name,alarms.alarm_id,alarms.module_id,alarms.parameter_id,ank_counter.interval_time_min,ank_counter.message,ank_counter.counter_value,ank_counter.counter_time,ank_counter.trigger_name,alarms.alarm_name,alarms.resource_id,alarms.alarm_users,view_plc_details_techfiles.plc_table_name ,view_plc_details_techfiles.tag_type FROM ank_counter JOIN alarms ON ank_counter.alarm_id= alarms.alarm_id JOIN view_plc_details_techfiles ON ank_counter.tag_id= view_plc_details_techfiles.tag_id JOIN locations ON locations.location_id = alarms.resource_id WHERE ank_counter.deleted_at='0000-00-00 00:00:00' AND alarms.deleted_at = '0000-00-00 00:00:00' AND ank_counter.counter_time != '' GROUP BY ank_counter.counter_id")->result(); 
		if(!empty($alarmData))
		{ 
			foreach($alarmData as $at)
			{
				$counter_time = $at->counter_time;
				$table_name = $at->plc_table_name;
				$alarm_name = $at->alarm_name;
				$trigger_condition    = $at->trigger_name;
				$to_value    = $at->to;
				$tag_id    = $at->tag_type;
				$alarm_id    = $at->alarm_id;
				$alarm_users    = $at->alarm_users;
				$tag_col_name= "tag".$tag_id ;
				$checkDataInTable = $this->db->query("SELECT ".$tag_col_name." as tag_data, created_at FROM ".$table_name." ORDER BY id desc limit 1")->row();
				if(!empty($checkDataInTable))
				{
					$fetch_view_data = $this->db->query("select alarm_users,parameter_id from alarms where parameter_id='$tag_id'")->result();
						foreach($fetch_view_data as $fvd)
						{

							$email_data = $this->db->query("select users.firstname,users.user_id,users.lastname,users.email, alarms.module_id,alarms.alarm_id, substring_index( substring_index( alarms.alarm_users, ',', n), ',', -1 ) as alarm_users,alarms.parameter_id,alarms.resource_id from alarms join ank_numbers on char_length(alarms.alarm_users) - char_length(replace(alarms.alarm_users, ',', '')) >= n - 1 JOIN users ON users.user_id = substring_index( substring_index( alarms.alarm_users, ',', n), ',', -1 ) where alarms.parameter_id = '$fvd->parameter_id' AND alarms.alarm_id=$alarm_id")->result();
							if(!empty($email_data))
							{
								$UserID=array();
								foreach($email_data as $ed)
								{
									$conterTime = date("H:i");
									$notificationTime = $counter_time;
									if($notificationTime == $conterTime)
									{
										$created_at = $checkDataInTable->created_at;
										$subject = $at->alarm_name.' On '.$at->location_name;
										//$email = $ed->email;
										$userData = $this->CommonConnectionModel->fetchSingleData('users', array('user_id'=>$ed->alarm_users));
										$email = ($userData) ? $userData->email : '';
										$tag_value = $checkDataInTable->tag_data;
										$notificationMessage  = $at->message.' On '. $at->location_name.', '.$tag_value.' at '.$created_at;
										$message = "Dear Sir/Ma'am, <br><br> Pls find the Parameter Details Below, <br><br>
										Alarm Name : ".$alarm_name." <br>
										Parameter Name : ".$tag_value." <br>
										Message : ".$notificationMessage." <br>
										<br>
										Thanks ! <br>";
										
										$res = $this->EmailModel->sendEmail($email,null,$subject,$message); 
										if($res==1)
										{									
											//Changed by Bhavesh
											$alarm_id = $ed->alarm_id;
											$module_id = $ed->module_id;
											$whereArray = array('user_id'=>$ed->alarm_users,'message'=>$notificationMessage,'subject'=>$subject);
											$this->NotificationModel->sendNotificationinfoModelPopup($whereArray);
											$UserID[] = $ed->alarm_users;
											echo $res;
										}
										
									}
									
								}
								if(count($UserID) > 0)
								{
									$user_imp = implode(',', $UserID);
									$insertData = array("user_id"=>$user_imp,"title"=>$subject,"description"=>$notificationMessage,"alarm_id"=>$alarm_id,"module_id"=>$module_id,"tag_value"=>$tag_value,"notification_type"=>"auto");
									$insertData['created_at'] = CURRENT_DATETIME;
									$data_insert_id = $this->Sitefunction->insertData("ank_trigger_push_notification",$insertData);
								}
								break;
							}
							
						}

					}
					
				}
				
			}

		}
		
	
	public function cronJobAnalogEmailNotificationTime()
	{
		//echo "<pre>";
		$alarmData = $this->db->query("SELECT  alarms.resource_id,alarms.alarm_id,alarms.module_id,alarms.parameter_id,ank_analog.interval_time_min,ank_analog.message,ank_analog.counter_time,alarms.alarm_name,alarms.resource_id,alarms.alarm_users,view_plc_details_techfiles.plc_table_name ,view_plc_details_techfiles.tag_type,locations.location_name FROM ank_analog JOIN alarms ON ank_analog.alarm_id= alarms.alarm_id JOIN view_plc_details_techfiles ON ank_analog.tag_id= view_plc_details_techfiles.tag_id JOIN locations ON locations.location_id = alarms.resource_id WHERE ank_analog.deleted_at='0000-00-00 00:00:00' AND alarms.deleted_at = '0000-00-00 00:00:00' AND ank_analog.counter_time != '' GROUP BY ank_analog.analog_id")->result();
		if(!empty($alarmData))
		{ 
			foreach($alarmData as $at)
			{
				$counter_time = $at->counter_time;
				$table_name = $at->plc_table_name;
				$alarm_name = $at->alarm_name;
				//$trigger_condition    = $at->trigger_name;
				//$to_value    = $at->to;
				$tag_id    = $at->tag_type;
				$alarm_id    = $at->alarm_id;
				$alarm_users    = $at->alarm_users;
				$tag_col_name= "tag".$tag_id ;
				$checkDataInTable = $this->db->query("SELECT ".$tag_col_name." as tag_data, created_at FROM ".$table_name." ORDER BY id desc limit 1")->row();
				if(!empty($checkDataInTable))
				{
					$fetch_view_data = $this->db->query("select alarm_users,parameter_id from alarms where parameter_id='$tag_id'")->result();
						foreach($fetch_view_data as $fvd)
						{
							$email_data = $this->db->query("select users.firstname,users.user_id,users.lastname,users.email, alarms.module_id,alarms.alarm_id, substring_index( substring_index( alarms.alarm_users, ',', n), ',', -1 ) as alarm_users,alarms.parameter_id,alarms.resource_id from alarms join ank_numbers on char_length(alarms.alarm_users) - char_length(replace(alarms.alarm_users, ',', '')) >= n - 1 JOIN users ON users.user_id = substring_index( substring_index( alarms.alarm_users, ',', n), ',', -1 ) where alarms.parameter_id = '$fvd->parameter_id' AND alarms.alarm_id=$alarm_id")->result();
							if(!empty($email_data))
							{
								$UserID=array();
								foreach($email_data as $ed)
								{
									$conterTime = date("H:i");
									$notificationTime = $counter_time;
									if($notificationTime == $conterTime)
									{
										//$email = $ed->email;
										$userData = $this->CommonConnectionModel->fetchSingleData('users', array('user_id'=>$ed->alarm_users));
										$email = ($userData) ? $userData->email : '';
										$created_at = $checkDataInTable->created_at;
										$subject = $at->alarm_name.' On '.$at->location_name;
										$tag_value = $checkDataInTable->tag_data;
										$notificationMessage  = $at->message.' On '. $at->location_name.', '.$tag_value.' at '.$created_at;
										$message = "Dear Sir/Ma'am, <br><br> Pls find the Parameter Details Below, <br><br>
										Alarm Name : ".$alarm_name." <br>
										Parameter Name : ".$tag_value." <br>
										Message : ".$notificationMessage." <br>
										<br>
										Thanks ! <br>";
										
										$res = $this->EmailModel->sendEmail($email,null,$subject,$message); 
										if($res>0)
										{									
											//Changed by Bhavesh
											$alarm_id = $ed->alarm_id;
											$module_id = $ed->module_id;
											$whereArray = array('user_id'=>$ed->alarm_users,'message'=>$notificationMessage,'subject'=>$subject);
											$this->NotificationModel->sendNotificationinfoModelPopup($whereArray);
											$UserID[] = $ed->alarm_users;
											echo $res;
										}
										
									}
									
								}
								if(count($UserID) > 0)
								{
									$user_imp = implode(',', $UserID);
									$insertData = array("user_id"=>$user_imp,"title"=>$subject,"description"=>$notificationMessage,"alarm_id"=>$alarm_id,"module_id"=>$module_id,"tag_value"=>$tag_value,"notification_type"=>"auto");
									$insertData['created_at'] = CURRENT_DATETIME;
									$data_insert_id = $this->Sitefunction->insertData("ank_trigger_push_notification",$insertData);
								}
								break;
							}
						}
					 }
				 }
 			}
		 }
	
	public function cronJobForHistory(){
		//die("hello");
		$shift_data = $this->db->query("SELECT * FROM `ank_shift` WHERE deleted_at = '0000-00-00 00:00:00'")->result();
		foreach($shift_data as $shiftData) {
			$shift = $shiftData->shift_name;
			$shift_hr = $shiftData->shift_hr;
			$start_time = $shiftData->start_time;
			$end_time = $shiftData->end_time;
			$shift_resource_id = $shiftData->location_id;
			
			$fetch_resource_data_in_view = $this->db->query("SELECT * FROM `view_plc_details_techfiles` WHERE resource_id = '".$shift_resource_id."'")->result("array");
			foreach($fetch_resource_data_in_view as $frdv){
				
				$dynamic_table = $frdv['plc_table_name'];
				$dllink1 = $this->db->query("select distinct date(created_at) as all_dates from $dynamic_table where date(created_at)!='0000-00-00'")->result("array");
				
				foreach($dllink1 as $d_link)
				{
					$all_dates = $d_link['all_dates']; //all date of data
					//echo "<br>";
					$tagId = $frdv['tag_type'];
					$tag_type = $frdv['parameter_name'];
					//$dynamic_table = $frdv['plc_table_name']; echo "<br>";
					$equivalent_dynamic_table = $frdv['plc_table_name'].'_history';
					if($shift=='A')
					{
						$previousshift='B';
						$startdate=$all_dates;
						$enddate=$all_dates;
						$production_date=$all_dates;
					}
					else if($shift=='B')
					{
						$previousshift='A';
						if($shift_hr>=6)
						{
							$nextday=date('Y-m-d', strtotime('+1 day', strtotime($all_dates)));
							$production_date=date('Y-m-d', strtotime('-1 day', strtotime($nextday)));
							$startdate=$nextday;
							$enddate=$nextday;
						}
						else
						{
							$startdate=$all_dates;
							$enddate=$all_dates;
							$production_date=$all_dates;
						}
					}
					$startdatetime = $startdate." ".$start_time; echo "<br>";
					$enddatetime = $enddate." ".$end_time; echo "<br>";echo "<br>";
					
					#Tag Condition For Counter
					
					if($tag_type=="counter"){						
						$checkData = $this->db->query("SELECT * FROM $equivalent_dynamic_table WHERE date(production_date)='".$production_date."' AND tag_id='".$tagId."'")->row();
						if(empty($checkData)){
							$insert=$this->db->query("INSERT INTO $equivalent_dynamic_table(tag_id, tag_data, start_time, end_time, production_date, created_at, shift_hr, shift) SELECT tag_id, 
							max(tag_data) tag_data, 
							min(time(created_at)) start_time, 
							MAX(time(created_at)) end_time, 
							'".$production_date."',
							NOW(),
							".$shift_hr.",
							'".$shift."'
							FROM $dynamic_table WHERE tag_id='".$tagId."' and created_at BETWEEN '".$startdatetime."' AND '".$enddatetime."' order by id DESC;"); //insert for current date machines
							$insert=$this->db->query("delete from $equivalent_dynamic_table where tag_id is null;");
						}
						
					}
					
					#End Tag Condition For Counter
					
					#Tag Condition For Boolean
					
					if($tag_type=="boolean"){
						$checkData = $this->db->query("SELECT * FROM $equivalent_dynamic_table WHERE date(production_date)='".$production_date."' AND tag_id='".$tagId."' ")->row();
						if(empty($checkData)){
							$insert2=$this->db->query("INSERT INTO 
							$equivalent_dynamic_table(tag_id, tag_data, status_count, start_time, end_time, production_date, created_at, shift_hr, shift) SELECT tag_id, 
							tag_data, 
							COUNT(id) status_count,
							min(time(created_at)) start_time, 
							MAX(time(created_at)) end_time, 
							'".$production_date."',
							NOW(),
							".$shift_hr.",
							'".$shift."'
							FROM $dynamic_table WHERE tag_id='".$tagId."' and created_at BETWEEN '".$startdatetime."' AND '".$enddatetime."' GROUP BY tag_data;");
							$insert=$this->db->query("delete from $equivalent_dynamic_table where tag_id is null;");
						}
					}
					
					#End Tag Condition For Boolean
					
					#Tag Condition For Analog
					
					if($tag_type=="analog")
					{	
						$checkData = $this->db->query("SELECT * FROM $equivalent_dynamic_table WHERE date(production_date)='".$production_date."' AND tag_id='".$tagId."' ")->row();
						if(empty($checkData)){
							$bb = $this->analog($dynamic_table,$startdatetime,$enddatetime,$tagId);	
							foreach($bb as $cc)
							{	
								$dataInsert = array(
														"tag_id" =>$cc['tag_id'],
														"tag_data" =>$cc['p_count'],
														"start_time" =>$cc['start_time'],
														"end_time" =>$cc['end_time'],
														"status_count" =>$cc['pt_count'],
														"tag_timer" =>$cc['$time_diff'],
														"production_date" =>$production_date,
														"created_at" =>date('Y-m-d H:i:s'),
														"shift_hr" =>$shift_hr,
														"shift" =>$shift,
													);
								$this->db->insert($equivalent_dynamic_table,$dataInsert);
													
							}
							
						}
						
					}
					
					#End Tag Condition For Analog

				}
				
			}
		
		}
		
	}
	
	public function time_diff($start, $end){
		$time1 = strtotime($start);
		$time2 = strtotime($end);
		$difference = $time2 - $time1;
		return $difference;
	}
	
	public function count_val($data, $vl){
		$count = 0;
		foreach($data as $dt){
			if($dt['time_diff'] == $vl){
				$count++;
			}
		}
		return $count;
	}

	public function lastTime($data, $vl){
		$count = 0;
		$lasteDate=null;
		foreach($data as $dt){
			if($dt['time_diff'] == $vl){
					$lasteDate=$dt['end_time'];
			}
		}
		return $lasteDate;
	}
	
	public function analog($dynamic_table,$start_date,$end_date,$tag_id)
	{
		$select_data = $this->db->query("SELECT * FROM $dynamic_table WHERE created_at BETWEEN '".$start_date."' AND '".$end_date."' AND tag_id = '".$tag_id."' ORDER BY id ASC")->result("array");
		$array_data=[];
		$pcount = 1;
		$prev = '';
		$i = 0;
		$j = 0;
		if(!empty($select_data))
		{
			foreach($select_data as $rows)
			{
				$end_time = $rows['created_at'];
				if($rows['tag_data'] == 0)
				{
						$array_data[$i]['tag_id']=$rows['tag_id'];
						$array_data[$i]['start_time']=$rows['created_at'];
						$array_data[$i]['p_count']= $pcount++;
						if($i > 0){
							$array_data[$i-1]['end_time']=$prev;
							$array_data[$i-1]['time_diff']= $this->time_diff($array_data[$i-1]['start_time'], $prev);
						}
						$i++;
				}
				else
				{
					$prev = $rows['created_at'];
				}
						
			}
			
			$array_data[$i-1]['end_time']=$prev;
			$array_data[$i-1]['time_diff']= $this->time_diff($array_data[$i-1]['start_time'], $prev);

			$arr = [];
			$l = 0;
			$k = '';
			$ar = [];
			for($i = 0; $i < count($array_data); $i++)
			{
				if(!in_array($array_data[$i]['time_diff'], $ar))
				{
					array_push($ar, $array_data[$i]['time_diff']);
					$arr[$l]['tag_id'] 		= $array_data[$i]['tag_id'];
					$arr[$l]['start_time'] 	= $array_data[$i]['start_time'];
					$arr[$l]['p_count'] 	= $array_data[$i]['p_count'];
					//$arr[$l]['end_time'] 	= $array_data[$i]['end_time'];
					$arr[$l]['tag_timer'] 	= $array_data[$i]['time_diff'];
					$arr[$l]['pt_count'] 	= $this->count_val($array_data, $array_data[$i]['time_diff']);
					$arr[$l]['end_time'] 	= $this->lastTime($array_data, $array_data[$i]['time_diff']);
					$arr[$l]['time_diff'] 	= $this->time_diff($array_data[$i]['start_time'], $arr[$l]['end_time']);
					$l++;
				}
				
			}
			
			return $arr;
			
		}
	}
	 
}

?>