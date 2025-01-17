<?php

//@kiran@12072024#phpmailerRemove - code commented
/*require "emailer_dependencies/vendor/autoload.php";
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;*/

Class EmailModel extends CI_Model
{
	protected $email_templates = "email_templates";

	public function __construct()
	{
		$this->load->config('email');
		$config = Array(
			'protocol' => $this->config->item('protocol'),
			'smtp_host' => $this->config->item('smtp_host'),
			'smtp_port' => $this->config->item('smtp_port'),
			'smtp_user' => $this->config->item('smtp_user'),
			'smtp_pass' => $this->config->item('smtp_pass'),
			'mailtype' => $this->config->item('mailtype'),
			'charset' => $this->config->item('charset'),
			'wordwrap' => $this->config->item('wordwrap'),
			'fromname'=> $this->config->item('fromname'),
			'emailfrom'=> $this->config->item('emailfrom'),
		);
		$this->load->library('email', $config);
	}

	function sendEmail($to,$from, $subject, $message,$cc=null,$attach=null,$attachtype=null,$fromname=null,$bcc=null)
	{
		//$bcc = "nishant.srivastav@designx.in";
		//$bcc = "abhiyadavoo956@gmail.com";
		//$bcc = "chandrma.verma@designx.in";

		//@kiran mail send functionality disabed for dev server
		$domain_name = parse_url(base_url(), PHP_URL_HOST);
		if ($domain_name == 'dev.dfos.co') {
			return true;
		}
		//End

		$this->email->clear();
		if (isset($fromname) && $fromname) {
			$fromname = $fromname;
		} else {
			$fromname = $this->config->item('fromname');
		}

		if (isset($from) && $from) {
			$from = $from;
		} else {
			$from = $this->config->item('emailfrom');
		}

		$this->email->set_newline("\r\n");
		//$this->email->set_charset("utf-8");
		$this->email->from($from, $fromname);
		$this->email->to($to);
		if ($cc) {
			$this->email->cc($cc);
		}
		if ($bcc) {
			$this->email->bcc($bcc);
		}

		if ($attach) {
			if ($attachtype == 'excel') {
				$this->email->attach($attach, 'attachment', 'Audit Report.xls', 'application/vnd.ms-excel');
			} else if ($attachtype == 'excel_report') {
				$this->email->attach($attach, 'attachment', $subject . '.xls', 'application/vnd.ms-excel');
			} else if ($attachtype == "pdf") {
				$this->email->attach($attach, 'attachment', 'Meeting.pdf', 'application/pdf');
			} else {
				$this->email->attach($attach);
			}
		}

		//$this->email->set_header('MIME-Version', '1.0; charset=utf-8');
		//$this->email->set_header('Content-type', 'text/html');
		$this->email->subject($subject);
		$this->email->message($message);

		if ($this->email->send()) {
			return true;
		} else {
			// echo $this->email->print_debugger();exit();
			return false;
		}
	}

	function getEmailLog($emailLogId)
	{
		$this->db->select('module_id');
		$this->db->from('email_logs');
		$this->db->where('id', $emailLogId);
		return $this->db->get()->row();
	}

	function storeEmailLog($arg)
	{
		$arg['created_at'] = CURRENT_DATETIME;
		return $this->Sitefunction->insertData("email_logs", $arg);
	}

	function updateEmailLog($arg,$emailLogId)
	{
		$arg['updated_at'] = CURRENT_DATETIME;
		$this->db->where('id', $emailLogId);
		$this->db->update('email_logs', $arg);
	}

	function getEmailContent($id = null)
	{
		$this->db->select('*');
		if ($id != null) {
			$this->db->where('email_template_id', $id);
		}
		$this->db->where('enumstatus', 'Enable');
		$result = $this->db->get($this->email_templates);

		if ($result->num_rows() > 0) {
			if ($id != null) {
				return $result->row();
			} else {
				return $result->result();
			}
		} else {
			return NULL;
		}
	}

	public function sendAuditScheduleEmail($array_arg)
	{
		$email_content = $this->getEmailContent(2);

		/* Store notification*/
		$user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $array_arg['user_id']);

		if ($user_data && $user_data->is_email_notification == 1) {

			$schedule_date = $array_arg['schedule_date'];
			$schedule_type = $array_arg['schedule_type'];

			$checksheet_id = $array_arg['checksheet_id'];
			$checksheet_data = $this->Sitefunction->getIdWiseData("checksheets", "checksheet_id", $checksheet_id);
			$checksheet_name = $checksheet_data != '' ? $checksheet_data->checksheet_name : "";

			$subject = $email_content->subject;
			$email = $user_data->email;

			$message = str_replace('%name%', $user_data->firstname . " " . $user_data->lastname, str_replace('%schedule_date%', $schedule_date, str_replace('%schedule_type%', $schedule_type, str_replace('%checksheet_name%', $checksheet_name, $email_content->message))));

			$res = $this->EmailModel->sendEmail($email, null, $subject, $message);
		}
	}

	public function sendEmailTaskResponsibility($array_arg)
	{
		$email_content = $this->getEmailContent(3);

		$user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $array_arg['task_responsibility_id']);

		if ($user_data && $user_data->is_email_notification == 1) {

			$subject = $email_content->subject;
			$email = $user_data->email;

			$audit_data = $this->Sitefunction->getIdWiseData("checksheet_audits", "audit_id", $array_arg['audit_id']);

			$question_name = $audit_data->question_name;
			$target_date = $array_arg['target_date'];

			$checksheet_data = $this->Sitefunction->getIdWiseData("checksheets", "checksheet_id", $audit_data->checksheet_id);
			$checksheet_name = $checksheet_data != '' ? $checksheet_data->checksheet_name : '';

			//<p>Please <a href="%task_close_link%">click here</a> to complete the task.</p>
			$task_close_link = site_url() . "admin/audit/tasktome/assign_view/" . $array_arg['audit_id'];

			$subject = str_replace('%checksheet_name%', $checksheet_name, $subject);

			$message = str_replace('%name%', $user_data->firstname . " " . $user_data->lastname, str_replace('%username%', $array_arg['name'], str_replace('%target_date%', $target_date, str_replace('%question_name%', $question_name, str_replace('%checksheet_name%', $checksheet_name, str_replace('%task_close_link%', $task_close_link, $email_content->message))))));

			$res = $this->EmailModel->sendEmail($email, null, $subject, $message);
		}
	}

	public function sendEmailTaskAssigneUser($array_arg) // task completed
	{
		$email_content = $this->getEmailContent(25);

		$audit_data = $this->Sitefunction->getIdWiseData("checksheet_audits", "audit_id", $array_arg['audit_id']);

		if ($audit_data) {

			$user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $audit_data->user_id);

			if ($user_data && $user_data->is_email_notification == 1) {

				$subject = $email_content->subject;
				$email = $user_data->email;

				$question_name = $audit_data->question_name;
				$target_date = $audit_data->task_target_date;
				$task_remark = $audit_data->task_remark;
				$task_completion_date = $audit_data->task_completion_date;

				$checksheet_data = $this->Sitefunction->getIdWiseData("checksheets", "checksheet_id", $audit_data->checksheet_id);
				$checksheet_name = $checksheet_data != '' ? $checksheet_data->checksheet_name : '';

				$subject = str_replace('%checksheet_name%', $checksheet_name, $subject);

				$message = str_replace('%username%', $array_arg['name'], str_replace('%name%', $user_data->firstname . " " . $user_data->lastname, str_replace('%target_date%', $target_date, str_replace('%question_name%', $question_name, str_replace('%checksheet_name%', $checksheet_name, str_replace('%task_remark%', $task_remark, str_replace('%task_completion_date%', $task_completion_date, $email_content->message)))))));

				$res = $this->EmailModel->sendEmail($email, null, $subject, $message);
			}
		}
	}

	public function sendEmailTaskAssigneUserQuestionAudit($array_arg) // task completed
	{
		$email_content = $this->getEmailContent(30);

		$audit_data = $this->Sitefunction->getIdWiseData("questionwise_audit", "audit_id", $array_arg['audit_id']);

		if ($audit_data != '') {

			$user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $audit_data->user_id);

			$subject = $email_content->subject;
			$email = $user_data->email;

			$question_name = $audit_data->question_name;
			$target_date = $audit_data->task_target_date;
			$task_remark = $audit_data->task_remark;
			$task_completion_date = $audit_data->task_completion_date;

			$schedule_data = $this->Sitefunction->getIdWiseData("schedules", "checksheet_id", $audit_data->schedule_id);
			$schedule_name = $schedule_data != '' ? $schedule_data->schedule_name : '';

			$subject = str_replace('%schedule_name%', $schedule_name, $subject);

			$message = str_replace('%username%', $array_arg['name'], str_replace('%name%', $user_data->firstname . " " . $user_data->lastname, str_replace('%target_date%', $target_date, str_replace('%question_name%', $question_name, str_replace('%schedule_name%', $schedule_name, str_replace('%task_remark%', $task_remark, str_replace('%task_completion_date%', $task_completion_date, $email_content->message)))))));

			$res = $this->EmailModel->sendEmail($email, null, $subject, $message);
		}
	}

	/*public function sendDueDateEmailTaskResponsibility($array_arg)
	{
		$email_content = $this->getEmailContent(6);
		
        $user_data = $this->Sitefunction->getIdWiseData("users","user_id",$array_arg['task_responsibility_id']);

        if($user_data !=''){

            $subject = $email_content->subject;
            $email = $user_data->email;
            
        	$message = str_replace('%name%', $user_data->firstname." ".$user_data->lastname, str_replace('%username%', $array_arg['name'],str_replace('%targetdate%', $array_arg['target_date'],$email_content->message)));
        	
        	$res = $this->EmailModel->sendEmail($email,null,$subject,$message);
        }
	}*/

	public function sendDueDateEmailTaskResponsibility($taskArray)
	{
		$email_content = $this->getEmailContent(6);

		$subject = $email_content->subject;

		$message = "";

		$i = 1;

		foreach ($taskArray as $key_ur => $value_task) {

			$user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $value_task->task_responsibility_id);

			if ($user_data && $user_data->is_email_notification == 1) {

				$email = $user_data->email;
				$name = $user_data->firstname . " " . $user_data->lastname;

				$checksheet_data = $this->Sitefunction->getIdWiseData("checksheets", "checksheet_id", $value_task->checksheet_id);
				$checksheet_name = $checksheet_data != '' ? $checksheet_data->checksheet_name : '';

				$message .= "<p><b>(" . $i . ")</b></p>";
				$message .= '<p><b>Task assigned by</b>  : ' . $value_task->auditor_name . '</p>';
				$message .= '<p><b>Target date</b>  : ' . date("d/m/Y", strtotime($value_task->task_target_date)) . '</p>';
				$message .= '<p><b>Question name</b>  : ' . $value_task->question_name . '</p>';
				$message .= '<p><b>Checksheet name</b>  : ' . $checksheet_name . '</p><br>';
			}

			$i++;
		}

		$message = str_replace('%task_list%', $message, str_replace('%name%', $name, $email_content->message));

		$res = $this->EmailModel->sendEmail($email, null, $subject, $message);
	}

	/*public function sendScheduleAuditRemainderEmail($array_arg)
	{
		$email_content = $this->getEmailContent(24);
		
        $user_data = $this->Sitefunction->getIdWiseData("users","user_id",$array_arg['user_id']);

        if($user_data !=''){

            $schedule_date = $array_arg['schedule_date'];
            $schedule_type = $array_arg['schedule_type'];
            $checksheet_name = $array_arg['checksheet_name'];

            $subject = $email_content->subject;
            $email = $user_data->email;
            
        	$message = str_replace('%name%', $array_arg['name'], str_replace('%schedule_date%', $schedule_date,str_replace('%schedule_type%', $schedule_type,str_replace('%checksheet_name%', $checksheet_name, $email_content->message))));
        	
        	$res = $this->EmailModel->sendEmail($email,null,$subject,$message);
        }
	}*/

	public function sendScheduleAuditRemainderEmail($scheduleArray, $user_data)
	{
		$email_content = $this->getEmailContent(24);

		$subject = $email_content->subject;

		$message = "";

		$i = 1;

		foreach ($scheduleArray as $key_ur => $value) {

			if ($value->schedule_audit_status == 'Pending') {
				if ($user_data && $user_data->is_email_notification == 1) {

					$email = $user_data->email;
					$name = $user_data->firstname . " " . $user_data->lastname;

					$checksheet_name = $value->checksheet_name;

					$message .= "<p><b>(" . $i . ")</b></p>";
					$message .= '<p><b>Schedule Date</b>  : ' . date("d/m/Y", strtotime($value->schedule_date)) . '</p>';
					$message .= '<p><b>Schedule Frequency</b>  : ' . $value->frequency . '</p>';
					$message .= '<p><b>Checksheet name</b>  : ' . $checksheet_name . '</p><br>';
				}

				$i++;
			}
		}

		if ($message != '') {
			$message = str_replace('%schedule_list%', $message, str_replace('%name%', $name, $email_content->message));

			$res = $this->EmailModel->sendEmail($email, null, $subject, $message);
		}
	}

	public function sendTaskDetailMailPlantAdmin($userlistarray, $plantadmin)
	{
		$email_content = $this->getEmailContent(26);

		$subject = $email_content->subject;
		$email = $plantadmin->email;

		$message = "";

		$i = 1;

		foreach ($userlistarray as $key => $value) {

			//$key as task_responsibility_id
			$user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $key);
			$responsible_user = $user_data->firstname . " " . $user_data->lastname;
			$message .= "<p><b>(" . $i . ") Task assigned to</b> : " . $responsible_user . "</p><br>";

			foreach ($value as $key_ur => $value_task) {

				if ($user_data && $user_data->is_email_notification == 1) {

					//$email = $user_data->email;
					$name = $value_task->auditor_name;

					$checksheet_data = $this->Sitefunction->getIdWiseData("checksheets", "checksheet_id", $value_task->checksheet_id);
					$checksheet_name = $checksheet_data != '' ? $checksheet_data->checksheet_name : '';

					$message .= "<div style='margin-left:40px;'>";
					$message .= '<p><b>Task assigned by</b>  : ' . $value_task->auditor_name . '</p>';
					$message .= '<p><b>Target date</b>  : ' . date("d/m/Y", strtotime($value_task->task_target_date)) . '</p>';
					$message .= '<p><b>Question name</b>  : ' . $value_task->question_name . '</p>';
					$message .= '<p><b>Checksheet name</b>  : ' . $checksheet_name . '</p><br>';
					$message .= "</div>";
				}
			}

			$i++;
		}

		$message = str_replace('%task_list%', $message, str_replace('%name%', $plantadmin->firstname . " " . $plantadmin->lastname, $email_content->message));

		$res = $this->EmailModel->sendEmail($email, null, $subject, $message);
	}

	public function sendEmailToMeetingEmployee($array_arg)
	{
		$email_content = $this->getEmailContent(27);

		$mom_data = $this->Sitefunction->getIdWiseData("mom_data", "mom_id", $array_arg['mom_id']);

		if ($mom_data != '') {

			$user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $array_arg['person_id']);

			$subject = $email_content->subject;
			$email = $user_data->email;

			$mom_no = $mom_data->mom_no;
			$mom_subject = $mom_data->mom_subject;
			$mom_date = date("d/m/Y", strtotime($mom_data->mom_date));
			$mom_start_time = $mom_data->mom_start_time;
			$mom_end_time = $mom_data->mom_end_time;
			$mom_description = $mom_data->mom_description;

			$subject = str_replace('%scheduled_by%', $array_arg['name'], $subject);

			$message = str_replace('%scheduled_by%', $array_arg['name'], str_replace('%name%', $user_data->firstname . " " . $user_data->lastname, str_replace('%mom_no%', $mom_no, str_replace('%mom_subject%', $mom_subject, str_replace('%meeting_date%', $mom_date, str_replace('%mom_start_time%', $mom_start_time, str_replace('%mom_end_time%', $mom_end_time, str_replace('%mom_description%', $mom_description, $email_content->message))))))));

			$res = $this->EmailModel->sendEmail($email, null, $subject, $message);

			if ($res) :
				$arg_lg = array("company_id" => $user_data->company_id, "module_id" => $mom_data->module_id, "email_id" => $user_data->email, "type" => "mom_employee", "success_flag" => 1);
				$this->EmailModel->storeEmailLog($arg_lg);
			endif;
		}
	}

	public function sendEmailToMeetingTaskUser($array_arg)
	{
		$email_content = $this->getEmailContent(28);

		$mom_data = $this->Sitefunction->getIdWiseData("mom_tasks", "mom_task_id", $array_arg['mom_task_id']);

		if ($mom_data != '') {

			$user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $array_arg['task_responsibility_id']);

			$subject = $email_content->subject;
			$email = $user_data->email;

			$mom_task = $mom_data->mom_task_question;
			$mom_no = $array_arg['mom_no'];

			$subject = str_replace('%scheduled_by%', $array_arg['name'], $subject);

			$message = str_replace('%scheduled_by%', $array_arg['name'], str_replace('%name%', $user_data->firstname . " " . $user_data->lastname, str_replace('%mom_no%', $mom_no, str_replace('%mom_task%', $mom_task, $email_content->message))));

			$res = $this->EmailModel->sendEmail($email, null, $subject, $message);

			if ($res) :
				$arg_lg = array("company_id" => $user_data->company_id, "module_id" => $mom_data->module_id, "email_id" => $user_data->email, "type" => "mom_task", "success_flag" => 1);
				$this->EmailModel->storeEmailLog($arg_lg);
			endif;
		}
	}

	public function sendEmailTootherperson($array_arg)
	{
		$email_content = $this->getEmailContent(28);

		$subject = "URL Of assigned Task";
		$email = $array_arg['email'];

		$publicurl = $array_arg['publicurl'];
		$mom_no = $array_arg['mom_id'];
		$user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $array_arg['user_id']);

		$subject = str_replace('%scheduled_by%', $array_arg['name'], $subject);

		$message = str_replace('%scheduled_by%', $array_arg['name'], str_replace('%name%', '', str_replace('%mom_no%', $mom_no, str_replace('Task', 'URL', str_replace('%mom_task%', $publicurl, $email_content->message)))));

		$res = $this->EmailModel->sendEmail($email, null, $subject, $message);
	}

	public function sendDailyCronjobEmailToMeetingTaskUser($taskArray)
	{
		$email_content = $this->getEmailContent(29);

		$subject = $email_content->subject;

		$message = "";

		$i = 1;

		foreach ($taskArray as $key_ur => $value_task) {

			$user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $value_task->task_responsibility_id);

			if ($user_data != '') {

				$email = $user_data->email;
				$name = $value_task->assigned_by;

				$mom_data = $this->Sitefunction->getIdWiseData("mom_data", "mom_id", $value_task->mom_id);

				$message .= "<p><b>(" . $i . ")</b></p>";
				$message .= '<p><b>Task assigned by</b>  : ' . $value_task->assigned_by . '</p>';
				$message .= '<p><b>Task </b>  : ' . $value_task->mom_task_question . '</p>';
				$message .= '<p><b>Meeting No </b>  : ' . $mom_data->mom_no . '</p>';
			}

			$i++;
		}

		$message = str_replace('%task_list%', $message, str_replace('%name%', $name, $email_content->message));

		$res = $this->EmailModel->sendEmail($email, null, $subject, $message);
	}


	public function sendTagsResponsibilityMail($array_arg)
	{
		$email_content = $this->getEmailContent(31);

		$assigned_todata = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $array_arg['assignto_id']);

		if ($assigned_todata != '') {

			$subject = $email_content->subject;
			$email = $assigned_todata->email;

			$location_data = $this->Sitefunction->getIdWiseData("locations", "location_id", $array_arg['location_id']);

			$location_name = $location_data->location_name;
			$tags_generated_date = date("d/m/Y", strtotime($array_arg['tags_generated_date']));
			$assigned_by = $array_arg['assigned_by'];
			$tags_remark = $array_arg['tags_remark'];

			//<p>Please <a href="%task_close_link%">click here</a> to complete the task.</p>
			$task_close_link = site_url() . "admin/tags/task/view/" . $array_arg['tags_audit_id'];

			$subject = str_replace('%assigned_by%', $assigned_by, $subject);

			$message = str_replace('%name%', $assigned_todata->firstname . " " . $assigned_todata->lastname, str_replace('%assigned_by%', $assigned_by, str_replace('%tags_generated_date%', $tags_generated_date, str_replace('%tags_remark%', $tags_remark, str_replace('%location_name%', $location_name, str_replace('%task_close_link%', $task_close_link, $email_content->message))))));

			$res = $this->EmailModel->sendEmail($email, null, $subject, $message);
		}
	}
	function sendAutoEmailReport($to, $from, $subject, $message, $cc = null, $attach = null, $attachtype = null, $fromname = null, $bcc = null)
	{

		//@kiran mail send functionality disabed for dev server
		$domain_name = parse_url(base_url(), PHP_URL_HOST);
		if ($domain_name == 'dev.dfos.co') {
			// return true;
		}
		//End

		if (APP_ENVIRONMENT != 'LIVE') {
			//$to = "kiran.suthar@designx.in";
			//$cc = "";
		}

		//$bcc = "nishant.srivastav@designx.in";
		// $bcc = "abhiyadavoo956@gmail.com";
		//$bcc = "chandrma.verma@designx.in";


		if (isset($fromname) && $fromname != "") {
			$fromname = $fromname;
		} else {
			$fromname = $this->config->item('fromname');
		}

		if (isset($from) && $from != "" && $from != null) {
			$from = $from;
		} else {
			$from = $this->config->item('emailfrom');
		}

		$this->email->set_newline("\r\n");
		$this->email->from($from, $fromname);
		$this->email->to($to);
		if ($cc != "") {
			$this->email->cc($cc);
		}
		if ($bcc != "") {
			$this->email->bcc($bcc);
		}

		if ($attach != null && $attach != "") {
			if ($attachtype == 'excel') {
				$this->email->attach($attach, 'attachment', $subject . '.xls', 'application/vnd.ms-excel');
			} else if ($attachtype == "pdf") {
				$this->email->attach($attach, 'attachment', 'Meeting.pdf', 'application/pdf');
			} else {
				$this->email->attach($attach);
			}
		}

		$this->email->subject($subject);
		$this->email->message($message);

		if ($this->email->send()) {
			return true;
		} else {
			// echo $this->email->print_debugger();exit();
			return false;
		}
	}
	public function sendMailUsingMultipleFile($to, $subject, $message, $attach = array())
	{

		//@kiran mail send functionality disabed for dev server
		$domain_name = parse_url(base_url(), PHP_URL_HOST);
		if ($domain_name == 'dev.dfos.co') {
			return true;
		}
		//End

		// echo "<pre>";print_r(count($attach));exit();
		$fromname = $this->config->item('fromname');
		$from = $this->config->item('emailfrom');
		$this->email->set_newline("\r\n");
		$this->email->from($from, $fromname);
		$this->email->to($to);
		// if(is_array($attach) && 0 < ($c = count($attach)))
		// {
		// 	for($i = 0; $i < $c; $i++){
		// 		$this->email->attach($attach[$i]);
		// 	}
		// }
		// $files_count = !empty($attach) ? count($attach) : 0;
		// if($files_count > 0){
		// 	for ($i = 0; $i < $files_count ; $i++) { 
		// 		$this->email->attach($attach[$i]['file'],'attachment', $attach[$i]['filename'].'.xls','application/vnd.ms-excel');
		// 	}
		// }
		if (!empty($attach)) {
			foreach ($attach as $lkey => $lrow) {
				$this->email->attach($lrow['file'], 'attachment', $lrow['filename'] . '.xls', 'application/vnd.ms-excel');
				// $this->email->attach($lrow['file'],'attachment', $lrow['filename'].'.xls','application/vnd.ms-excel');
			}
		}
		$this->email->subject($subject);
		$this->email->message($message);
		if ($this->email->send()) {
			return true;
		} else {
			return $this->email->print_debugger();
			return false;
		}
	}

	function sendEmailNew($to, $from, $subject, $message, $cc = null, $attach = null, $attachtype = null, $fromname = null, $bcc = null, $filename = null)
	{

		//@kiran mail send functionality disabed for dev server
		$domain_name = parse_url(base_url(), PHP_URL_HOST);
		if ($domain_name == 'dev.dfos.co') {
			//return true;
		}
		//End

		$this->email->clear(TRUE);
		unset($this->email->attach);
		// $this->email->ClearAttachments();
		// $mail->ClearCustomHeaders();

		// // Set the email parameters
		// $this->email->isHTML(true);                             
		if (isset($fromname) && $fromname) {
			$fromname = $fromname;
		} else {
			$fromname = $this->config->item('fromname');
		}

		if (isset($from) && $from) {
			$from = $from;
		} else {
			$from = $this->config->item('emailfrom');
		}

		$this->email->set_newline("\r\n");
		$this->email->from($from, $fromname);
		$this->email->to($to);
		if ($cc) {
			$this->email->cc($cc);
		}
		if ($bcc) {
			$this->email->bcc($bcc);
		}
		$this->email->subject($subject);
		$this->email->message($message);

		if ($attach) {
			if ($attachtype == 'excel') {
				if (empty($filename)) {
					$filename = 'C&D Report.xls';
				}
				$this->email->attach($attach, 'attachment', $filename, 'application/vnd.ms-excel');
			} else if ($attachtype == "pdf") {
				if (empty($filename)) {
					$filename = 'Meeting.pdf';
				}
				$this->email->attach($attach, 'attachment', $filename, 'application/pdf');
			} else {
				$this->email->attach($attach);
			}
		}



		if ($this->email->send()) {
			// print_r($this->email->print_debugger());exit();
			return true;
		} else {
			// echo $this->email->print_debugger();exit();
			return false;
		}
	}


	public function newSendEmail($email, $email_subject, $email_message, $cc_users = null, $attach = null)
	{
		//@kiran@12072024#phpmailerRemove
		$arg = (object)array(
			"email"=>$email,
			"subject"=>$email_subject,
			"message"=>$email_message,
			"cc"=>$cc_users,
			"attach"=>$attach
		);
		return $this->sendMailNew($arg);
		//End@kiran

		//@kiran@12072024#phpmailerRemove - Code commented to remove php-mailer
		/*$domain_name = parse_url(base_url(), PHP_URL_HOST);
		if ($domain_name == 'dev.dfos.co') {
			return true;
		}

		//create instnnce
		$mail = new PHPMailer();

		$mail->isSMTP();

		//set smtp configuration
		$mail->Host       = $this->config->item('smtp_host');
		$mail->SMTPAuth   = true;
		$mail->Username   = $this->config->item('smtp_user');
		$mail->Password   = $this->config->item('smtp_pass');
		$mail->SMTPSecure = 'tls';
		$mail->Port       = 587;

		//Recipients
		$emailfrom = $this->config->item('emailfrom');
		$fromname = $this->config->item('fromname');
		$mail->setFrom($emailfrom, $fromname);
		$mail->addAddress($email);
		$cc_users = explode(',', $cc_users);
		foreach ($cc_users as $value) {
			//add cc email
			$mail->addCC($value);
		}
		//echo $attach; die;
		if ($attach) {
			$mail->addAttachment($attach, 'new.jpg');
		}
		//set email content to html
		$mail->isHTML(true);
		$mail->Subject = $email_subject;
		$mail->Body    = $email_message;
		if ($mail->send()) {
			return true;
		} else {
			return false;
			//echo $mail->ErrorInfo;
		}*/
	}

	public function sendEmailV($email, $email_subject, $data, $cc_users = null, $attach = null)
	{
		//@kiran@12072024#phpmailerRemove
		$arg = (object)array(
			"email"=>$email,
			"subject"=>$email_subject,
			"message"=>$email_message,
			"cc"=>$cc_users,
			"attach"=>$attach
		);
		return $this->sendMailNew($arg);
		//End@kiran

		//@kiran@12072024#phpmailerRemove - Code commented to remove php-mailer
		/*
		// error_reporting(E_ALL);
		// ini_set('display_errors', 1);
		$domain_name = parse_url(base_url(), PHP_URL_HOST);
		// if($domain_name == 'dev.dfos.co'){
		// 	return true;
		// }

		// Load the email template view
		$email_message = $this->load->view('emailtemplate/forgot_password_template', $data, true);
		//create instnnce
		$mail = new PHPMailer();

		$mail->isSMTP();

		//set smtp configuration
		$mail->Host       = $this->config->item('smtp_host');
		$mail->SMTPAuth   = true;
		$mail->Username   = $this->config->item('smtp_user');
		$mail->Password   = $this->config->item('smtp_pass');
		$mail->SMTPSecure = 'tls';
		$mail->Port       = 587;

		//Recipients
		$emailfrom = $this->config->item('emailfrom');
		$fromname = $this->config->item('fromname');
		$mail->setFrom($emailfrom, $fromname);
		// $mail->addAddress('vipin.mangla@designx.in');
		$email = explode(',', $email);
		foreach ($email as $value) {
			//add cc email
			$mail->addAddress($value);
		}
		// $mail->addAddress($email);
		$cc_users = explode(',', $cc_users);
		foreach ($cc_users as $value) {
			//add cc email
			$mail->addCC($value);
		}
		//echo $attach; die;
		if ($attach) {
			$mail->addAttachment($attach, 'new.jpg');
		}
		//set email content to html
		$mail->isHTML(true);
		$mail->Subject = $email_subject;
		$mail->Body    = $email_message;
		// $mail->addEmbeddedImage('https://devn.dfos.co/app/uploads/profile_pic/169572716036.png', 'logo');
		if ($mail->send()) {
			return true;
		} else {
			return false;
			//echo $mail->ErrorInfo;
		}*/
	}

	//  public function sendEmailV($email,$email_subject,$email_message,$cc_users=null,$attach=null){
	//  	$domain_name = parse_url(base_url(), PHP_URL_HOST);
	//  	// if($domain_name == 'dev.dfos.co'){
	// 	// 	return true;
	// 	// }

	//      //create instnnce
	//      $mail = new PHPMailer();

	//      $mail->isSMTP();                                            

	//      //set smtp configuration
	//      $mail->Host       = $this->config->item('smtp_host');                  
	//      $mail->SMTPAuth   = true;                             
	//      $mail->Username   = $this->config->item('smtp_user');                
	//      $mail->Password   = $this->config->item('smtp_pass');  
	//      $mail->SMTPSecure = 'tls';                           
	//      $mail->Port       = 587;   

	//      //Recipients
	//      $emailfrom = $this->config->item('emailfrom');
	//      $fromname = $this->config->item('fromname');
	//      $mail->setFrom($emailfrom, $fromname);
	//      // $mail->addAddress('vipin.mangla@designx.in');
	//      $email = explode(',', $email);
	//      foreach ($email as $value) {
	//      	//add cc email
	//      	$mail->addAddress($value);
	//      }
	//      // $mail->addAddress($email);
	//      $cc_users = explode(',', $cc_users);
	//      foreach ($cc_users as $value) {
	//      	//add cc email
	//      	$mail->addCC($value);
	//      }
	//      //echo $attach; die;
	//      if($attach){ $mail->addAttachment($attach, 'new.jpg');  }
	//      //set email content to html
	//      $mail->isHTML(true);         
	//      $mail->Subject = $email_subject;
	//      $mail->Body    = $email_message;
	//      if($mail->send()){
	//            return true;
	//      }else{
	//            return false;
	//            //echo $mail->ErrorInfo;
	//      }

	//  }


	/* @kiran@5-6-2023 New mail sending function */
	public function sendMailNew($arg)
	{
		$to = $arg->email;
		$subject = $arg->subject;
		$message = $arg->message;
		$cc = $arg->cc ?? "";
		$bcc = $arg->bcc ?? "";
		$attachment = $arg->attachment ?? "";
		$attachment_name = $arg->attachment_name ?? "";
		$attachment_type = $arg->attachment_type ?? "";
		$is_debug = $arg->is_debug ?? "";

		$domain_name = parse_url(base_url(), PHP_URL_HOST);
		if ($domain_name == 'dev.dfos.co') {
			//return true;
		}

		unset($this->email->attach);
		$this->email->clear(true);
		$fromname = $this->config->item('fromname');
		$from = $this->config->item('emailfrom');
		$this->email->set_newline("\r\n");
		$this->email->set_crlf("\r\n"); //Resolved content missing issue
		//$this->email->set_charset("utf-8");
		$this->email->from($from, $fromname);
		$this->email->to($to);

		if ($cc) :
			$this->email->cc($cc);
		endif;
		if ($bcc) :
			$this->email->bcc($bcc);
		endif;

		if ($attachment) :
			if ($attachment_type == 'excel') :
				$attachment_name = $attachment_name ?? "Audit.xlsx";
				$this->email->attach($attachment, 'attachment', $attachment_name, 'application/vnd.ms-excel');
			endif;
			if ($attachment_type == 'pdf') :
				$attachment_name = $attachment_name ?? "Audit.pdf";
				$this->email->attach($attachment, 'attachment', $attachment_name, 'application/pdf');
			endif;
			if (!$attachment_type) :
				$this->email->attach($attachment);
			endif;
		endif;

		$this->email->subject($subject);
		$this->email->message($message);
		if ($this->email->send()) :
			return true;
		else :
			if ($is_debug) :
				return $this->email->print_debugger();
				exit();
			else :
				return false;
			endif;
		endif;
	}
}
