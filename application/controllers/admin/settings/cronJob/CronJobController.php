<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class CronJobController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // ini_set('display_errors', '1');
        // error_reporting(E_ALL);
        $this->load->model('User');
        $this->load->model('Sitefunction');
        $this->load->model('CommonConnectionModel');
        $this->load->model('ScheduleModel');
        $this->load->model('ChecksheetModel');
        $this->load->model('NotificationModel');
        $this->load->model('EmailModel');
        $this->load->model('CronJobModel');
        $this->load->model('ChecksheetAuditModel');
        //$this->load->model('TagsFormAuditModel');
        $this->load->model("ModuleModel");
        $this->load->model('ComputerVisionModel');
        $this->load->model('IOTModel');
        $this->load->model('FormViaFormDashboardModel');
    }

    public function auditTaskSubmitRemainderCronJob()
    {
        $current_date = date("Y-m-d",strtotime(CURRENT_DATETIME));

        /*$tasklist = $this->CronJobModel->getTaskToMeListForCurrentDate($current_date);

        if($tasklist !='')
        {
            foreach ($tasklist as $key => $value) {
                $pass_arg = array("user_id"=>$value->user_id,"task_responsibility_id"=>$value->task_responsibility_id,"name"=>"test","target_date"=>$value->task_target_date);

                $this->NotificationModel->sendDueDateNotificationTaskResponsibility($pass_arg);
                $this->EmailModel->sendDueDateEmailTaskResponsibility($pass_arg);

                $logmessage = "Task Log : ".date("Y-m-d H:i:s")." : user_id : ".$value->user_id;
                $this->putCronjobLog($logmessage);
            }
        }*/

        $tasklist = $this->CronJobModel->getUserWiseTaskList($current_date);

        $userwisetask = array();

        if($tasklist !='' && count($tasklist) > 0)
        {
            // group of task by user_id
            foreach ($tasklist as $key => &$entry) {
                $userwisetask[$entry->task_responsibility_id][$key] = $entry;
            }

            if(count($userwisetask) > 0){
                foreach ($userwisetask as $key => $value) {
                    $task_responsibility_id = $key;
                    $this->EmailModel->sendDueDateEmailTaskResponsibility($value);
                    $logmessage = "Task Due date email to User : ".date("Y-m-d H:i:s")." : user_id : ".$task_responsibility_id;
                    $this->putCronjobLog($logmessage);
                }
            }
        }
        else
        {
            echo "No Active Task";
        }
    }

    public function scheduleAuditRemainderCronJob()
    {
        $current_date = date("Y-m-d",strtotime(CURRENT_DATETIME));

        $schedule_userlist = $this->CronJobModel->getScheduledUserList($current_date);

        if($schedule_userlist !='')
        {
            foreach ($schedule_userlist as $key => $value) {
                
                $Authorization = $value->Authorization;
                $url  = site_url()."api/v1/schedule/list?user_id=".$value->user_id."&date=".$current_date;
                $data_schedulelist = $this->callAPI("GET",$url,"",$Authorization);

                if($data_schedulelist !=''){

                    $this->EmailModel->sendScheduleAuditRemainderEmail($data_schedulelist,$value);
                    $logmessage = "Schedule Audit Remainder Log : ".date("Y-m-d H:i:s")." : user_id : ".$value->user_id;
                            $this->putCronjobLog($logmessage);

                    /*foreach ($data_schedulelist as $key1 => $value1) {

                        if($value1->schedule_audit_status == 'Pending')
                        {
                            $pass_arg = array("user_id"=>$value->user_id,"name"=>$value->firstname." ".$value->lastname,"device_android"=>$value->device_android,"device_iphone"=>$value->device_iphone);

                            $pass_arg['checksheet_name'] = $value1->checksheet_name;
                            $pass_arg['schedule_type'] = $value1->schedule_type;
                            $pass_arg['schedule_date'] = $value1->schedule_date;
                            
                            $this->NotificationModel->sendScheduleAuditRemainderNotification($pass_arg);
                            $this->EmailModel->sendScheduleAuditRemainderEmail($pass_arg);

                            $logmessage = "Schedule Log : ".date("Y-m-d H:i:s")." : user_id : ".$value->user_id;
                            $this->putCronjobLog($logmessage);
                        }
                    }*/
                }
            }
        }
    }

    public function auditTaskDetailToPlantAdminCronJob()
    {
        /*
            Send Mail to Plant Admin For Task Details Daily Base Only Pending Task 
        */

        $current_date = date("Y-m-d",strtotime(CURRENT_DATETIME));

        $plantadminlist = $this->CronJobModel->getPlantAdminList();

        if($plantadminlist !='' && count($plantadminlist) > 0)
        {
            foreach ($plantadminlist as $key => $value) {

                $tasklist = $this->CronJobModel->getUserWiseTaskList($current_date,$value->plant_id);

                if($tasklist !='' && count($tasklist) > 0)
                {
                    $userwisetask = array();
                    // group of task by task_responsibility_id
                    foreach ($tasklist as $key => &$entry) {
                        $userwisetask[$entry->task_responsibility_id][$key] = $entry;
                    }
                    
                    $this->EmailModel->sendTaskDetailMailPlantAdmin($userwisetask,$value);
                    $logmessage = "Plant Admin Email send log : ".date("Y-m-d H:i:s")." : user_id (plant admin id) : ".$value->user_id;
                    $this->putCronjobLog($logmessage);
                }
                else
                {
                    //echo "No Active Task";
                }
            }
        }
        else
        {
            echo "No Plant Admin";
        }
    }

    public function meetingTaskRemainderEmail()
    {
        /*
            Send Mail to Meeting Task User
        */

        $current_date = date("Y-m-d",strtotime(CURRENT_DATETIME));

        $momtasklist = $this->CronJobModel->getMomPendingTaskListCronjob();

        $userwisetask = array();

        if($momtasklist !='' && count($momtasklist) > 0)
        {
            // group of task by user_id
            foreach ($momtasklist as $key => &$entry) {
                $userwisetask[$entry->task_responsibility_id][$key] = $entry;
            }
            
            if(count($userwisetask) > 0){
                foreach ($userwisetask as $key => $value) {
                    $task_responsibility_id = $key;
                    $this->EmailModel->sendDailyCronjobEmailToMeetingTaskUser($value);
                    $logmessage = "Mom Task Remainder Log : ".date("Y-m-d H:i:s")." : user_id : ".$task_responsibility_id;
                    $this->putCronjobLog($logmessage);
                }
            }
        }
        else
        {
            echo "No Active Task";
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
        if(!$result){die("Connection Failure");}
        curl_close($curl);

        if($result !=''){
            $result_data = json_decode($result);
            if($result_data->status == 'success'){
                return $result_data->Root;
            }else{
                return array();
            }
        }else{
            return array();
        }
    }

    public function putCronjobLog($message)//techfasi//nrvdepnf
    {
        $logPath = "/home/nrvdepnf/cronlog/cron_job_log_techfiles.log";
        $myfile = @file_put_contents($logPath, $message.PHP_EOL , FILE_APPEND | LOCK_EX);
    }
    
    public function databaseBackup()
    {
        $filename='techfiles_live_'.date('G_a_m_d_y').'.sql';
        exec('mysqldump '.BACKUP_DB_NAME.' --password='.BACKUP_DB_PASSWORD.' --user='.BACKUP_DB_USER.' --single-transaction >/home/nrvdepnf/DatabaseBackup/TechFiles/'.$filename,$output);

        if($output==''){
            $logmessage = "Database Download Success : ".date("Y-m-d H:i:s");
            $this->putCronjobLog($logmessage);
        }else {
            $logmessage = "Database Download Error : ".date("Y-m-d H:i:s");
            $this->putCronjobLog($logmessage);
        }
    }

    public function CronAuditEmailSend($company_id)
    {
        /*
            CronJob for send Audit report to plant admin
        */
            
        $company_status = $this->SitefunctionIot->get_data_by_id("companies","company_id",$company_id,"email_notification",array(),"","","","row")->email_notification ?? 0;
        if($company_status == 0){
            echo "Company Email Notification Disabled!";
            return false;
        }
        $company_data = $this->CommonConnectionModel->getIdWiseData("companies","company_id",$company_id);

        if($company_id !='' && $company_data !='')
        {
            $plant_admin = $this->CronJobModel->getCompanyPlantAdminData($company_id);

            if($plant_admin !='' && count($plant_admin) > 0)
            {                
                foreach ($plant_admin as $key_p => $value_plant) {

                    $this->load->model("ChecksheetAuditModel");
                    $array_arg = array("company_id"=>$company_id,"plant_id"=>$value_plant->plant_id);
                    $audit_data = $this->CronJobModel->getAuditList($array_arg);

                    if($audit_data !='' && count($audit_data) > 0)
                    {
                        /* 
                        Excel generate code start 
                            Libraries file 
                                1.libraries/PHPExcel : whole folder
                                2.Excel.php
                                3.PHPExcel.php
                        */

                        $this->load->library("excel");
                        $object = new PHPExcel();

                        $object->setActiveSheetIndex(0);

                        $table_columns = array("Auditor Name", "Checksheet Name","Date","Location Name","Section Name","Question Name","Answer","Answer Remark","Comment","Description","Task Assigned","Task TargetDate","Task Counter Measure","Task Remark","Approve Status","Approver Name");

                        $column = 0;

                        foreach($table_columns as $field)
                        {
                            $object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
                            $column++;
                        }

                        $excel_row = 2;

                        foreach($audit_data as $row)
                        {
                            $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row->auditor_name);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $row->checksheet_name);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, date("d/m/Y",strtotime($row->created_at)));
                            $object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $row->location_name);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $row->section_name);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $row->question_name);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $row->answer);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $row->answer_remark);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $row->is_value_comment);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(9, $excel_row, $row->answer_description);

                            $object->getActiveSheet()->setCellValueByColumnAndRow(10, $excel_row, $row->task_responsibility_name);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(11, $excel_row, $row->task_target_date);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(12, $excel_row, $row->task_counter_measure);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(13, $excel_row, $row->task_remark);

                            if($row->approve_status == 0){ $approve_status = 'Pending'; }else if($row->approve_status == 1){ $approve_status = 'Approved'; }else if($row->approve_status == 2){ $approve_status = 'Rejected'; }else{ $approve_status = ""; }

                            $object->getActiveSheet()->setCellValueByColumnAndRow(14, $excel_row, $approve_status);
                            $object->getActiveSheet()->setCellValueByColumnAndRow(15, $excel_row, $row->approver_name);
                            
                            $excel_row++;
                        }

                        //download code
                        /*$object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
                        header('Content-Type: application/vnd.ms-excel');
                        header('Content-Disposition: attachment;filename="Audit Data.xls"');
                        $object_writer->save('php://output');*/

                        //send as email
                        $object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
                        ob_start();
                        $object_writer->save('php://output');
                        $excelOutput = ob_get_contents();
                        ob_end_clean();

                        /* excel generate code end */

                        if($value_plant !='' && $value_plant->email !='')
                        {
                            $email = $value_plant->email;
                            //$email = "kiran.suthar@designx.in";
                            $subject = "Audit Report";

                            $message = "<p>Hello Admin</p>";
                            $message .= "<p>Pls find following attachment of audit NC report techfiles for deviation points.</p>";

                            $attach = $excelOutput;

                            $res = $this->EmailModel->sendEmail($email,null,$subject,$message,null,$attach,"excel");

                            //echo "Email send successfully";

                            $logmessage = "Plant Audit Report : ".date("Y-m-d H:i:s").$email;
                            $this->putCronjobLog($logmessage);
                        }
                    }
                }
            }
        }

    }

    //NC Audit Report Cron job
    public function SendNCAuditReportCron()
    {
        
        //$user_id = 27; //$this->session->userdata("is_user_logged_in")['USER_ID'];
        //$module_id = 1; //$this->session->userdata("is_user_logged_in")['module_id'];
        //$plant_id = 1; //$this->session->userdata("is_user_logged_in")['PLANT_ID'];
        //$email_id = $this->input->post("email");

        $company_id = $this->input->get("company_id");
        $company_status = $this->SitefunctionIot->get_data_by_id("companies","company_id",$company_id,"email_notification",array(),"","","","row")->email_notification ?? 0;
        if($company_status == 0){
            echo "Company Email Notification Disabled!";
            return false;
        }
        $module_group_id = $this->input->get("module_group_id");
        $module_id = $this->input->get("module_id");

        $plant = $this->CronJobModel->getPlantFromModuleGroup($module_group_id);
        $plant_id = $plant->plant_id;
        
        $userData = $this->CommonConnectionModel->fetchSingleData('users', array('plant_id'=>$plant_id, 'user_role'=>5));
        $email = $userData->email;

        $fromdate = date("Y-m-d", strtotime("-1 months"));
        $todate =  date("Y-m-d");

        /*foreach ($emails as $key => $value) {
          $data_insert = array(
            "module_id"=>$module_id,
            "user_id"=>$user_id,
            "email_id"=>$value,
            "flag"=>'2',
            'created_at'=>CURRENT_DATETIME,
           );
            $inserted_id = $this->Sitefunction->insertData("temp_audit_report_email",$data_insert);
        }*/
        //$email = 'deep.sheth@designx.in';
        //$email = implode(',', $emails);


        $subject = "Audit NCs Report";

        $message = "<p>Hello,</p>";

        $message.= "<p>Pls find following Audit NCs Report</p>";

        $array_arg = array("module_id"=>$module_id,"plant_id"=>$plant_id,"fromdate"=>$fromdate,"todate"=>$todate);
        $audit_report_list = $this->ChecksheetAuditModel->getAuditNotOkQuestionListNCReport($array_arg);

        //print_r($audit_report_list); die;

        $message.= "<html>".
                            "<head>".
                            "</head>".
                            "<body>".
                            "<table width='100%' border='1px' cellspacing='0px'>".
                            "<tr>".
                             "<th align='center' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Audit Date</th>".
                            "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Checksheet Name</th>".
                            "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Auditor Name</th>".
                            "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Resource</th>".
                            "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Question</th>".
                            "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Answer</th>".
                            "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Answer Remark</th>".
                            "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Answer Image</th>".
                            "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Task Responsibility</th>".
                            "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Target Date</th>".
                            "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Task Status</th>".
                            "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Approval Status</th>".
                            "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Approval Date</th>".
                            "</tr>";


        foreach($audit_report_list as $key => $value) {
           
           if($value->approve_status == 0){
                $value->approve_status = "Pending";
                $color = 'orange';
            }else if($value->approve_status == 1){
                $value->approve_status = "Approved";
                $color = 'green';
            }else{
                $value->approve_status = "Rejected";
                $color = 'red';
            }


            if($value->task_status == 0){
                 $value->task_status = "Pending";
            }else if($value->task_status == 1){
                 $value->task_status = "Submitted";
            }else{
                 $value->task_status = "Complted";
            }
            $ans_image = '';
            if($value->answer_image != ''){
               
              $ans_image = "<a href='https://qa.techfiles.ai/techfiles_products_qa/TechFiles/uploads/answer_image/".$value->answer_image."' target='_blank'><img src='https://qa.techfiles.ai/techfiles_products_qa/TechFiles/uploads/answer_image/".$value->answer_image."' height='100' width='100'/></a>"; 
            }

            $audit_unique_id = $value->audit_unique_id; 
            
            $message.= "<tr>".
            "<td align='center' style='padding:5px;'>".date("d M, Y",strtotime($value->audit_created_at))."</td>".
            "<td align='right' style='padding:5px;'>".$value->checksheet_name."</td>".
            "<td align='right' style='padding:5px;'>".$value->firstname." ".$value->lastname."</td>".
            "<td align='right' style='padding:5px;'>".$value->location_name."</td>".
            "<td align='right' style='padding:5px;'>".$value->question_name."</td>".
            "<td align='right' style='padding:5px;'>".$value->answer."</td>".
            "<td align='right' style='padding:5px;'>".$value->answer_remark."</td>".
            "<td align='right' style='padding:5px;'>".$ans_image."</td>".
            "<td align='right' style='padding:5px;'>".$value->task_responsibility."</td>".
            "<td align='right' style='padding:5px;'>".$value->task_target_date."</td>".
            "<td align='right' style='padding:5px;'>".$value->task_status."</td>".
            "<td align='right' style='padding:5px;'><strong style='color:".$color."'>".$value->approve_status."</strong></td>".
            "<td align='right' style='padding:5px;'>".$value->approve_date."</td>".
            "</tr>";
        }

        $message.= "</table>".
                   "</body>".
                   "</html>";
        $message.= "<br>Thanks";

        // print_r($message); die;
        $res = $this->EmailModel->sendEmail($email, null, $subject, $message, null, null, null, null, null);

        if($res)
        {
            $logmessage = "NC Audit Report Send at : ".date("Y-m-d H:i:s"). ' '.$email;
            $this->putCronjobLog($logmessage);
        }
        else
        {
            $logmessage = "NC Audit Report Error : ".date("Y-m-d H:i:s"). ' '.$email;
            $this->putCronjobLog($logmessage);
        }
    }

    public function SendAuditReportCron()
    {   
        //$user_id = 27; //$this->session->userdata("is_user_logged_in")['USER_ID'];
        //$module_id = 1; //$this->session->userdata("is_user_logged_in")['module_id'];
        //$plant_id = 1; //$this->session->userdata("is_user_logged_in")['PLANT_ID'];
        //$email_id = $this->input->post("email");
        //$emails = (explode(",",$email_id));

        //$emails = array('deep.sheth@designx.in');
        $company_id = $this->input->get("company_id");
        $company_status = $this->SitefunctionIot->get_data_by_id("companies","company_id",$company_id,"email_notification",array(),"","","","row")->email_notification ?? 0;
        if($company_status == 0){
            echo "Company Email Notification Disabled!";
            return false;
        }
        $module_group_id = $this->input->get("module_group_id");
        $module_id = $this->input->get("module_id");

        $plant = $this->CronJobModel->getPlantFromModuleGroup($module_group_id);
        $plant_id = $plant->plant_id;

        $userData = $this->CommonConnectionModel->fetchSingleData('users', array('plant_id'=>$plant_id, 'user_role'=>5));
        $email = $userData->email;

        $fromdate = date("Y-m-d", strtotime("-3 days"));
        $todate =  date("Y-m-d");
        
        /*foreach ($emails as $key => $value) {
            
          $data_insert = array(
            "module_id"=>$module_id,
            "user_id"=>$user_id,
            "email_id"=>$value,
            'created_at'=>CURRENT_DATETIME
           );
            $inserted_id = $this->Sitefunction->insertData("temp_audit_report_email",$data_insert);
        } */
        //$email = $email_id;
        //$email = implode(',', $emails);
        //$email = 'deep.sheth@designx.in';


        $subject = "Audit Report ";

        $message = "<p>Hello,</p>";

        $message.= "<p>Pls find following Audit Report</p>";

        $array_arg = array("module_id"=>$module_id,"plant_id"=>$plant_id,"fromdate"=>$fromdate,"todate"=>$todate);
        $audit_report_list = $this->ChecksheetAuditModel->PlantWiseAllAuditData($array_arg);

                $message.= "<html>".
                            "<head>".
                            "</head>".
                            "<body>".
                            "<table width='100%' border='1px' cellspacing='0px'>".
                            "<tr>".
                             "<th align='center' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Audit Date</th>".
                            "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Checksheet Name</th>".
                            "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Area</th>".
                            "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Resource</th>".
                            "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Audited By</th>".
                            "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Approval Status</th>".
                            "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>NC Status</th>".
                            "</tr>";


            foreach($audit_report_list as $key => $value) {
           
                if($value->approve_status == 0){
                    $value->approve_status = "Pending";
                    $color = 'orange';
                }else if($value->approve_status == 1){
                    $value->approve_status = "Approved";
                    $color = 'green';
                }else{
                    $value->approve_status = "Rejected";
                    $color = 'red';
                }

                $audit_unique_id = $value->audit_unique_id;
                $nc = $this->ChecksheetAuditModel->getNCStatus($audit_unique_id);

                if($nc)
                {
                    $status =  'Contains_NC';
                    $color1 = 'red';
                }
                else
                {
                    $status = 'All Ok';
                    $color1 = 'green';
                }  
                
                $message.= "<tr>".
                "<td align='center' style='padding:5px;'>".date("d M, Y",strtotime($value->audit_created_at))."</td>".
                "<td align='right' style='padding:5px;'>".$value->checksheet_name."</td>".
                "<td align='right' style='padding:5px;'>".$value->area_name."</td>".
                "<td align='right' style='padding:5px;'>".$value->location_name."</td>".
                "<td align='right' style='padding:5px;'>".$value->firstname." ".$value->lastname."</td>".
                "<td align='right' style='padding:5px;'><strong style='color:".$color."'>".$value->approve_status."</strong></td>".
                "<td align='right' style='padding:5px;'><strong style='color:".$color1."'>".$status."</strong></td>".
                "</tr>";
            }

        $message.= "</table>".
                   "</body>".
                   "</html>";
        $message.= "<br>Thanks";
        $res = $this->EmailModel->sendEmail($email, null, $subject, $message, null, null, null, null, null);

        if($res)
        {
            $logmessage = "Audit Report Send at : ".date("Y-m-d H:i:s"). ' '.$email;
            $this->putCronjobLog($logmessage);
        }
        else
        {
            $logmessage = "Audit Report Error : ".date("Y-m-d H:i:s"). ' '.$email;
            $this->putCronjobLog($logmessage);
        }
        
    }

    public function SendTagsReportCron()
    {
        
            //$user_id = 27; //$this->session->userdata("is_user_logged_in")['USER_ID'];
            //$module_id = 1; //$this->session->userdata("is_user_logged_in")['module_id'];
            //$plant_id = 1; //$this->session->userdata("is_user_logged_in")['PLANT_ID'];
            //$email_id = $this->input->post("email");
            //$emails = (explode(",",$email_id));
            //$emails = array('deep.sheth@designx.in');

            $company_id = $this->input->get("company_id");
            $company_status = $this->SitefunctionIot->get_data_by_id("companies","company_id",$company_id,"email_notification",array(),"","","","row")->email_notification ?? 0;
            if($company_status == 0){
                echo "Company Email Notification Disabled!";
                return false;
            }
            $module_group_id = $this->input->get("module_group_id");
            $module_id = $this->input->get("module_id");

            $plant = $this->CronJobModel->getPlantFromModuleGroup($module_group_id);
            $plant_id = $plant->plant_id;

            $userData = $this->CommonConnectionModel->fetchSingleData('users', array('plant_id'=>$plant_id, 'user_role'=>5));
            $email = $userData->email;

            $fromdate = date("Y-m-d", strtotime("-3 months"));
            $todate =  date("Y-m-d");

            /*foreach ($emails as $key => $value) {
              $data_insert = array(
                "module_id"=>$module_id,
                "user_id"=>$user_id,
                "email_id"=>$value,
                "flag"=>'3',
                'created_at'=>CURRENT_DATETIME,
               );
                $inserted_id = $this->Sitefunction->insertData("temp_audit_report_email",$data_insert);
            }*/ 
                //$email = $email_id;
                //$email = implode(',', $emails);
                //$email = 'deep.sheth@designx.in';

                    $subject = "Tags Report ";

                    $message = "<p>Hello,</p>";

                    $message.= "<p>Pls find following Tags Report</p>";

                    $array_arg = array("user_id"=>$user_id,"fromdate"=>$fromdate,"todate"=>$todate);
                    $tags_report_list = $this->TagsFormAuditModel->tagsAuditListSendReport($array_arg);

                    //print_r($tags_report_list); die;

                            $message.= "<html>".
                                        "<head>".
                                        "</head>".
                                        "<body>".
                                        "<table width='100%' border='1px' cellspacing='0px'>".
                                        "<tr>".
                                         "<th align='center' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Generated Id</th>".
                                         "<th align='center' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Area</th>".
                                        "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Resource</th>".
                                        "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Sub Resource</th>".
                                        "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Generated By</th>".
                                        "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Generated Date</th>".
                                        "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Tags Image</th>".
                                        "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Assign To</th>".
                                        "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Remark</th>".
                                        "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Tag Status</th>".
                                        "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Task Status</th>".
                                        "</tr>";

                      foreach($tags_report_list as $key => $value)
                       {
                         if($value->task_status == 0)
                          {
                             $value->task_status = "Pending";
                             $color = 'orange';
                         }else{
                             $value->task_status = "Completed";
                             $color = 'green';
                         }
                        
                          $ans_image = '';
                          if($value->tags_image != ''){
                               
                              $ans_image = "<a href='https://qa.techfiles.ai/techfiles_products_qa/TechFiles/uploads/tags_images/".$value->tags_image."' target='_blank'><img src='https://qa.techfiles.ai/techfiles_products_qa/TechFiles/uploads/tags_images/".$value->tags_image."' height='100' width='100'/></a>"; 
                            }
                            $tags_audit_id = $value->tags_audit_id;

                             $nc = $this->TagsFormAuditModel->getauditremark($tags_audit_id);
                             $remark = '';
                                if($nc)
                                {
                                  $remark =  $nc->tags_field_answer;
                                 }
                        
                        $message.= "<tr>".
                        "<td align='center' style='padding:5px;'>".$value->tags_audit_id."</td>".
                        "<td align='right' style='padding:5px;'>".$value->department_name."</td>".
                        "<td align='right' style='padding:5px;'>".$value->location_name."</td>".
                        "<td align='right' style='padding:5px;'>".$value->subresource_name."</td>".
                        "<td align='right' style='padding:5px;'>".$value->firstname." ".$value->lastname."</td>".
                        "<td align='right' style='padding:5px;'>".date("d M, Y",strtotime($value->created_at))."</td>".
                        "<td align='right' style='padding:5px;'>".$ans_image."</td>".
                        "<td align='right' style='padding:5px;'>".$value->assignto_name."</td>".
                        "<td align='right' style='padding:5px;'>".$remark."</td>".
                        "<td align='right' style='padding:5px;'>".$value->tag_status."</td>".
                        "<td align='right' style='padding:5px;'><strong style='color:".$color."'>".$value->task_status."</strong></td>".
                        "</tr>";
                    
                        }

                            $message.= "</table>".
                                       "</body>".
                                       "</html>";
                            $message.= "<br>Thanks";

                            //print_r($message); die;
                            $res = $this->EmailModel->sendEmail($email, null, $subject, $message, null, null, null, null, null);

                            if($res)
                            {
                                $logmessage = "Tag Report Send at : ".date("Y-m-d H:i:s"). ' '.$email;
                                $this->putCronjobLog($logmessage);
                            }
                            else
                            {
                                $logmessage = "Tag Report Error : ".date("Y-m-d H:i:s"). ' '.$email;
                                $this->putCronjobLog($logmessage);
                            }
            // $this->load->view('audit_database/audit_reports',$data);
                    
        
    }

    public function targetDateRemainderCronJob() {
        $current_date = date("Y-m-d",strtotime(CURRENT_DATETIME));
        $current_date = "2020-11-14";

        $tasklisttags = $this->CronJobModel->getUserWiseTagsTaskList($current_date);
        $tasklistaudit = $this->CronJobModel->getUserWiseCheckAuditTaskList($current_date);
        $tasklist = array_merge($tasklistaudit,$tasklisttags);
        $userwisetask = array();
        if(!$tasklist){
            return "";
        }
        foreach ($tasklist as $key => &$entry) {
            $userwisetask[$entry->task_user_id][$key] = $entry;
        }

        if(!$userwisetask){
            return "";
        }
                
        foreach ($userwisetask as $keyU => $value_user) {

            $task_user_id = $keyU;
            $res = $this->db->query("SELECT user_id,CONCAT(firstname,' ',lastname) as name,email FROM users WHERE user_id = '".$task_user_id."'");

            if($res->num_rows() > 0){

                $userdata = $res->row();

                $subject = "You have task to complete today.";
                $tomail = $usedata->email;

                $message = "<html><head></head><body style='padding:10px;'>";
                $message .="<p>Hello ".$userdata->name.",</p>";
                $message .="<p>You have a target date for techfiles task. please look at and complete it by end of the day.</p>";
                $message .="<div style='background: lightgrey;padding: 10px;border-radius: 8px;'>";

                foreach ($value_user as $key => $value) {

                    $locationdata = $this->Sitefunction->getIdWiseData("locations","location_id",$value->location_id);
                    $resource_name = $locationdata ? $locationdata->location_name : "";

                    $message .="<div style='background: white;padding: 5px;border-radius: 6px;margin-bottom: 10px;'>";

                    $message .="<p><strong style='text-decoration: underline;text-transform: uppercase;color: #2196F3;'>".$value->module_type."</strong></p>";
                    $message .="<p><strong>Auditor Name : </strong>". $value->auditor_name."</p>";
                    $message .="<p><strong>Resource : </strong>". $resource_name."</p>";

                    if($value->module_type == "audit"){
                        $message .="<p><strong>Checksheet : </strong>". $value->checksheet_name."</p>";
                        $message .="<p><strong>Question : </strong>". $value->question_name."</p>";
                    }

                    $message .="<p><strong>Target Date : </strong>". date("d/m/Y",strtotime($value->task_target_date))."</p>";
                    $message .="<p><strong>Remark : </strong>". $value->task_remark."</p>";

                    if($value->module_type == "tags"){
                        $link = site_url()."admin/tags/task/view/".$value->tags_audit_id;
                    }
                    if($value->module_type == "audit"){
                        $link = site_url()."admin/audit/tasktome/assign_view/".$value->audit_id;
                    }

                    $message .="<p>Note) :  Please <a target='_blank' href=".$link.">click here</a> to complete the task.</p>";
                    $message .="</div>";

                }

                $message .="</div>";
                $message .="<p>Thank you,</p>";
                $message .="<p>TechFiles</p>";

                $message .="</body></html>";

                $tomail = "kiran.suthar@designx.in";

                $res = $this->EmailModel->sendEmail($tomail,null,$subject,$message,null);

                $logmessage = "Target Date Remainder : ".date("Y-m-d H:i:s")." : user_id : ".$userdata->user_id;
                $this->putCronjobLog($logmessage);
            }
            
        }

    }


    //IOT CronJob
    //CronJob Method
    // Nilesh Work Start
    public function cronJobPlcData()
    {
        $todate = date('Y-m-d');
        $company_id = $this->input->get('company_id');
        $company_status = $this->SitefunctionIot->get_data_by_id("companies","company_id",$company_id,"email_notification",array(),"","","","row")->email_notification ?? 0;
        // check Company Email Notification Enable/Disabled
        if($company_status == 0){
            // echo "Company Email Notification Disabled!<br>";
            // return false;
        }
        // $alarm_id = $this->input->get('alarm_id');
        // Add Email Log Company Wise
        $this->addCronLog(16,$company_id);
        // get Company Wise Shift Data
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $working_days = !empty($shiftdays->working_days) ? explode(",", $shiftdays->working_days) : array();
        $seleday = date('l', strtotime($todate));
        // check Working Days 
        if(in_array($seleday,$working_days)){
            // get IOT alaram list company wise 
            $array_arg = array('company_id'=>$company_id,"compatibility_status"=>1,"batch_compatible"=>1); 
            // ,"alarm_id"=>20
            $viewData = $this->ComputerVisionModel->recordsFromViewPlcCronTable($array_arg);
            // echo "<pre>";print_r($viewData);exit();
            if($viewData) {
                foreach ($viewData as $key => $value) {
                    $delay_minutes = !empty($value->delay_minutes) && $value->delay_minutes > 0 ? $value->delay_minutes : 0;
                    $execution_time = !empty($value->execution_time) && $value->execution_time != '0000-00-00 00:00:00' ? $value->execution_time : '';
                    $interval_time_min = $value->interval_time_min ?? 0;
                    $checkStatus = true;
                    // check Alarm Delay Minutes 
                    if(!empty($value->start_time) && $value->start_time != '00:00:00' && !empty($value->end_time) && $value->end_time != '00:00:00'){
                        $current_time = date("h:i a");
                        $start_time = date('h:i a', strtotime($value->start_time));
                        $end_time = date('h:i a', strtotime($value->end_time));
                        if ($current_time > $start_time && $current_time < $end_time){
                            $checkStatus = true;
                        }else{
                            $checkStatus = false;
                            echo "Alarm delay minutes activated.<br>";
                        }
                    }
                    // check Alarm Delay Minutes 
                    if($delay_minutes > 0 && $execution_time == ''){
                        $new_execution_time = date("Y-m-d H:i:s",strtotime(CURRENT_DATETIME." + ".$delay_minutes." minutes"));
                        $updateData = array("execution_time" => $new_execution_time); 
                        $this->Sitefunction->updateData("ank_analog","analog_id",$value->analog_id,$updateData);
                        $checkStatus = false;
                        echo "Alarm delay minutes activated.<br>";
                    }else if($delay_minutes > 0 &&  $execution_time != '' && strtotime(CURRENT_DATETIME) >= strtotime($execution_time)){
                        $new_execution_time = date("Y-m-d H:i:s",strtotime(CURRENT_DATETIME." + ".$delay_minutes." minutes"));
                        $updateData = array("execution_time" => $new_execution_time); 
                        $this->Sitefunction->updateData("ank_analog","analog_id",$value->analog_id,$updateData);
                        $checkStatus = true;
                    }else if($delay_minutes > 0 &&  $execution_time != '' && strtotime(CURRENT_DATETIME) < strtotime($execution_time)){
                        $checkStatus = false;
                        echo "Alarm delay minutes activated.<br>";
                    }
                    $checMachineStatus = $this->SitefunctionIot->get_data_by_id("ank_tags","tag_id",$value->tag_id,"*",array("virtual_production_status"=>"1","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"boolean"),"","","","row");
                    if(!empty($checMachineStatus) && $interval_time_min > 0){
                        $fromdate = date("Y-m-d H:i:s",strtotime("-".$interval_time_min." minutes",strtotime(CURRENT_DATETIME)));
                        $boolean_status_count = $this->db->query("SELECT COUNT(tag".$value->tag_id.") AS machine_status_count FROM plc_floattable_".$value->resource_id." WHERE tag".$value->tag_id." = 0 AND created_at BETWEEN '".$fromdate."' AND '".CURRENT_DATETIME."'")->row()->machine_status_count ?? 0;
                        if($boolean_status_count != $interval_time_min){
                            $checkStatus = false;
                            echo "Alarm Notification duration minutes activated.<br>";
                        }              
                    }
                    if($checkStatus == false){
                        continue;
                    }
                    // get last row data from the table 
                    $tag_id = 'tag'.$value->tag_id;
                    $raw_arg = array('resource_id'=>$value->resource_id, 'limit'=>1, 'start'=>0);
                    $raw_data = $this->ComputerVisionModel->resourceRawTableData($raw_arg);
                    $lastActiveTime = $raw_data[0]->created_at;
                    $lastRawData = $raw_data[0]->$tag_id;
                    $row_id = $raw_data[0]->id ?? 0;
                    $currentTime = date("H:i");
                    $currentDateTime =  date("Y-m-d H:i:s");
                    $condition = '';

                    // check Alarm possible condition 
                    if($value->counter_type == 1 && $value->trigger_condition == '='){
                        //echo 'equal';
                        $condition = ($lastRawData == $value->analog_trigger_name);
                    }
                    if($value->counter_type == 1 && $value->trigger_condition == '!='){
                       //echo 'not equal';
                       $condition = ($lastRawData != $value->analog_trigger_name);
                    }
                    
                    if($value->counter_type == 1 && $value->trigger_condition == '>='){
                       //echo 'Greater than equal';
                       $condition = ($lastRawData >= $value->analog_trigger_name);
                    }
                    
                    if($value->counter_type == 1 && $value->trigger_condition == '<='){
                       //echo 'Less than equal';
                       $condition = ($lastRawData <= $value->analog_trigger_name);
                    }

                    if($value->counter_type == 2 && $value->counter_time != '') {
                        $condition = ($currentTime == $value->counter_time);
                    }

                    //Onchange event trigger alarm
                    if($value->counter_type == 1 && $value->trigger_condition == 'On change'){
                        $condition = false;
                        $plc_resorce_table = 'plc_floattable_'.$value->resource_id;
                        $limitData = ($value->alarm_type == 'counter') ? $value->interval_time_min : 2;
                        $onchangeChk = $this->db->query("SELECT * FROM (SELECT id,created_at, ".$tag_id." FROM $plc_resorce_table order by created_at desc limit ".$limitData.") as x group by ".$tag_id." ");
                        if($value->alarm_type == 'counter') {
                            if($onchangeChk->num_rows() == 1) {
                                $condition = true;           
                            }
                        }
                        if($value->alarm_type == 'analog') {
                            if($onchangeChk->num_rows() == 1) {
                                $condition = true;           
                            }
                        }
                        if($value->alarm_type == 'boolean') {
                            if($onchangeChk->num_rows() > 1) {
                                $condition = false;
                                // $condition = true; //@Nilesh@14052024 boolean on change stop cron          
                            }
                        }
                    }
                    if($value->counter_type == 3 && $lastActiveTime != '') {
                        $lastActiveTime_new = date("Y-m-d H:i:s",strtotime($lastActiveTime." + ".$delay_minutes." minutes"));
                        $condition = (strtotime($currentDateTime) >= strtotime($lastActiveTime_new));

                    }
                    //If any condition get satisfied
                    if($condition) {
                        $tag_list = $value->tag_ids ? explode(",",$value->tag_ids) : array();
                        $temp_data = "";
                        if(!empty($tag_list)){
                            foreach ($tag_list as $tg_key => $tg_value) {
                                $id_t = 'tag'.$tg_value;
                                // $tag_data = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$tg_value);
                                $tag_data = $this->SitefunctionIot->get_data_by_id("ank_tags","tag_id",$tg_value,"tag_id,tag_type",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
                                $temp_data .= ', '.$tag_data->tag_type.' : '.$raw_data[0]->$id_t;
                            }
                        }
                        if($value->alarm_users) {
                            $UserID=array();
                            $userArr = explode(',', $value->alarm_users);
                            foreach ($userArr as $uKey => $uValue) {
                                //echo $uValue;
                                // $userData = $this->Sitefunction->getIdWiseData("users","user_id",$uValue);
                                 /*Nilesh 24/04/2023
                                    added user deleted at condtion 
                                    */
                                $userData = $this->SitefunctionIot->get_data_by_id("users","user_id",$uValue,"*",array("deleted_at"=>"0000-00-00 00:00:00","is_email_notification"=>"1"))[0] ?? "";
                                if(!empty($userData) && $userData->is_email_notification == '1'){
                                    $email = ($userData) ? $userData->email : '';
                                    $created_at = $raw_data[0]->created_at;
                                    
                                    $subject = $value->alarm_name.' On '.$value->location_name;
                                    $tag_value = $lastRawData;
                                    $notificationMessage  = $value->message.' On '. $value->location_name.', '.$tag_value.' '.$temp_data.' at '.$created_at;
                                    $message = "Dear Sir/Ma'am, <br><br> Pls find the Parameter Details Below, <br><br>
                                    Alarm Name : ".$value->alarm_name." <br>
                                    Current Value : ".$tag_value." <br>
                                    Message : ".$notificationMessage." <br>
                                    <br>
                                    Thanks ! <br>";

                                    $pushData = $this->db->query("SELECT COUNT(alarm_id) AS cnt FROM ank_trigger_push_notification WHERE alarm_id = ".$value->alarm_id." ")->row();
                                    $pushCount = $pushData->cnt; //exit;
                                    // check push trigger count if first time then send mail 
                                    if($pushCount == 0) {
                                        // Send Email to Alarm users
                                        // $this->EmailModel->sendEmail($email,null,$subject,$message,null); 
                                        $res = 1;
                                        if($res)
                                        {
                                            $alarm_id = $value->alarm_id;
                                            $module_id = $value->module_id;
                                            $arg_lg = array("company_id"=>$company_id,"module_id"=>$module_id,"email_id"=>$email,"type"=>"iot_alarm","success_flag"=>1);
                                            // add email send log
                                            $this->EmailModel->storeEmailLog($arg_lg);
                                            // notification data
                                            $whereArray = array('user_id'=>$uValue,'message'=>$notificationMessage,'subject'=>$subject,"module_id"=>$module_id,"alarm_id"=>$alarm_id);
                                            // Send User Notification Manully 
                                            $this->NotificationModel->sendNotificationinfoModelPopup($whereArray);
                                            $UserID[] = $uValue;
                                            
                                        }
                                    } else {
                                        // check interval minutes if active 
                                        $interval_minutes = $value->interval_time_min ?? 15;
                                        if($interval_minutes > 0) {
                                            $checkTime = $this->db->query("SELECT alarm_id, TIMESTAMPDIFF(MINUTE,T.created_at,'".$currentDateTime."') AS minuts from ank_trigger_push_notification T WHERE alarm_id = ".$value->alarm_id." ORDER BY id DESC LIMIT 1")->row();
                                            $diff_time = ($checkTime->minuts > 0 ? $checkTime->minuts : 0);
                                            // check interval minutes condition 
                                            if($diff_time > $interval_minutes) {
                                                // send mail
                                                // $this->EmailModel->sendEmail($email,null,$subject,$message,null); 
                                                $res = 1;
                                                if($res)
                                                {
                                                    $alarm_id = $value->alarm_id;
                                                    $module_id = $value->module_id;

                                                    $arg_lg = array("company_id"=>$company_id,"module_id"=>$module_id,"email_id"=>$email,"type"=>"iot_alarm","success_flag"=>1);
                                                    $this->EmailModel->storeEmailLog($arg_lg);
                                                    // notification data
                                                    $whereArray = array('user_id'=>$uValue,'message'=>$notificationMessage,'subject'=>$subject,"module_id"=>$module_id,"alarm_id"=>$alarm_id);
                                                    // send push Notification
                                                    $this->NotificationModel->sendNotificationinfoModelPopup($whereArray);
                                                    $UserID[] = $uValue;
                                                }
                                            }    
                                        } else {
                                            // comment 21/09/2022 
                                            // $this->EmailModel->sendEmail($email,null,$subject,$message,null); 
                                            $res = 1;
                                            if($res)
                                            {
                                                $alarm_id = $value->alarm_id;
                                                $module_id = $value->module_id;
                                                $arg_lg = array("company_id"=>$company_id,"module_id"=>$module_id,"email_id"=>$email,"type"=>"iot_alarm","success_flag"=>1);
                                                // notification data
                                                $this->EmailModel->storeEmailLog($arg_lg);
                                                $whereArray = array('user_id'=>$uValue,'message'=>$notificationMessage,'subject'=>$subject,"module_id"=>$module_id,"alarm_id"=>$alarm_id);
                                                // send push Notification
                                                $this->NotificationModel->sendNotificationinfoModelPopup($whereArray);
                                                $UserID[] = $uValue;
                                            }
                                        }
                                    }
                                }
                            }
                            // check mail send users list 
                            if(count($UserID) > 0)
                            {
                                $user_imp = implode(',', $UserID);
                                $insertData = array("user_id"=>$user_imp,"title"=>$subject,"description"=>$notificationMessage,"alarm_id"=>$value->alarm_id,"module_id"=>$value->module_id,"tag_value"=>$lastRawData,"notification_type"=>"auto","row_id"=>$row_id);
                                $insertData['created_at'] = CURRENT_DATETIME;
                                // insert push notification and mail into trigger notification list 
                                $data_insert_id = $this->Sitefunction->insertData("ank_trigger_push_notification",$insertData);
                            }
                        }
                        echo 'CronJob created Successfully.<br>';
                    }else{
                        echo "Alarm trigger condition mismatch.<br>";
                    }
                } //End foreach block

                
            }else{
                echo "Alarm trigger list not found!<br>";
            }
        }else{
            echo "Today as non working day.<br>";
        }
        echo "success<br>";
    }
    // batch compatible Alaram 
    public function batchAlaram(){
        $todate = date('Y-m-d');
        $company_id = $this->input->get('company_id');
        // check company email Notification status 
        $company_status = $this->SitefunctionIot->get_data_by_id("companies","company_id",$company_id,"email_notification",array(),"","","","row")->email_notification ?? 0;
        if($company_status == 0){
            echo "Company Email Notification Disabled!";
            return false;
        }
        // add cron job log 
        $this->addCronLog(16,$company_id);
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $working_days = !empty($shiftdays->working_days) ? explode(",", $shiftdays->working_days) : array();
        $seleday = date('l', strtotime($todate));
        // check company working days 
        if(in_array($seleday,$working_days)){
            $array_arg = array('company_id'=>$company_id,"batch_compatible"=>1);
            $viewData = $this->ComputerVisionModel->recordsFromViewPlcCronTable($array_arg);
            // get list of active alarm from batch compatible machine 
            if($viewData) {
                foreach ($viewData as $key => $value) {
                    $delay_minutes = !empty($value->delay_minutes) && $value->delay_minutes > 0 ? $value->delay_minutes : 0;
                    $execution_time = !empty($value->execution_time) && $value->execution_time != '0000-00-00 00:00:00' ? $value->execution_time : '';
                    $checkStatus = true;
                    // check last send and delay minutes active or not 
                    if(!empty($value->start_time) && $value->start_time != '00:00:00' && !empty($value->end_time) && $value->end_time != '00:00:00'){
                        $current_time = date("h:i a");
                        $start_time = date('h:i a', strtotime($value->start_time));
                        $end_time = date('h:i a', strtotime($value->end_time));
                        if ($current_time > $start_time && $current_time < $end_time){
                            $checkStatus = true;
                        }else{
                            $checkStatus = false;
                        }
                    }
                    if($delay_minutes > 0 && $execution_time == ''){
                        $new_execution_time = date("Y-m-d H:i:s",strtotime(CURRENT_DATETIME." + ".$delay_minutes." minutes"));
                        $updateData = array("execution_time" => $new_execution_time); 
                        $this->Sitefunction->updateData("ank_analog","analog_id",$value->analog_id,$updateData);
                        $checkStatus = false;
                    }else if($delay_minutes > 0 &&  $execution_time != '' && strtotime(CURRENT_DATETIME) >= strtotime($execution_time)){
                        $new_execution_time = date("Y-m-d H:i:s",strtotime(CURRENT_DATETIME." + ".$delay_minutes." minutes"));
                        $updateData = array("execution_time" => $new_execution_time); 
                        $this->Sitefunction->updateData("ank_analog","analog_id",$value->analog_id,$updateData);
                        $checkStatus = true;
                    }else if($delay_minutes > 0 &&  $execution_time != '' && strtotime(CURRENT_DATETIME) < strtotime($execution_time)){
                        $checkStatus = false;
                    }
                    if($checkStatus == false){
                        continue;
                    }
                    // get last inserted excel data 
                    $log_data = $this->SitefunctionIot->get_data_by_id("tbl_iot_excel_log","location_id",$value->resource_id,"*",array("log_status"=>"0"),"","","","row");

                    if(empty($log_data) && $log_data == false){
                        continue;
                    }
                    $start_time = $log_data->start_datetime;
                    $end_time = $log_data->end_datetime;

                    $tag_id = 'tag'.$value->tag_id;
                    $raw_arg = array('resource_id'=>$value->resource_id,"fromdate" => $start_time,"todate" => $end_time);
                    // get list of excel insert data list 
                    $raw_data = $this->ComputerVisionModel->resourceRawTableDataBtachInsert($raw_arg);
                    if(empty($raw_data)){
                        continue;
                    }
                    
                    $userarray = array();
                    $table_message = "<html><head><style>td, th {border: 1px solid #dddddd;text-align: left;padding: 10px;}tr:nth-child(even) {background-color: #dddddd;}</style></head><body><div><p>Dear Sir/Ma'am,</p><p>Pls find the Parameter Details Below, </p><p>Alarm Name : ".$value->alarm_name." <p/><p>".$value->message." On ".$value->location_name." </p>";

                    $tagSelected = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$value->tag_id);

                    $table_message .= '<table class="table table-striped table-bordered" border="1" style="font-family: arial, sans-serif;border-collapse: collapse;width: 100%;"><thead style="color:#FFF;background:rgb(30,62,158) !important;"  ><tr><th style="background:rgb(30,62,158) !important;text-align: right;"><strong>Created At</strong></th><th style="background:rgb(30,62,158) !important;text-align: right;"><strong>'.$tagSelected->tag_type.'</strong></th>';
                    // add external selected tag wise data 
                    $tag_list = $value->tag_ids ? explode(",",$value->tag_ids) : array();
                    if(!empty($tag_list)){
                        foreach ($tag_list as $tey => $tagId) {
                            // $tag_data = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$tagId);
                            $tag_data = $this->SitefunctionIot->get_data_by_id("ank_tags","tag_id",$tagId,"tag_id,tag_type",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
                            $table_message .= '<th style="background:rgb(30,62,158) !important;text-align: right;"><strong>'.$tag_data->tag_type.'</strong></th>';
                        }
                    }
                    $subject = $value->alarm_name.' On '.$value->location_name;
                    $table_message .= '</tr></thead><tbody>';
                    foreach ($raw_data as $key => $row) {
                        $lastActiveTime = $row->created_at;
                        $lastRawData = $row->$tag_id;
                        $currentTime = date("H:i");
                        $currentDateTime =  date("Y-m-d H:i:s");
                        // check Alarm condition on every inserted row
                        $condition = '';
                        if($value->counter_type == 1 && $value->trigger_condition == '='){
                            //echo 'equal';
                            $condition = ($lastRawData == $value->analog_trigger_name);
                        }
                        if($value->counter_type == 1 && $value->trigger_condition == '!='){
                           //echo 'not equal';
                           $condition = ($lastRawData != $value->analog_trigger_name);
                        }
                        
                        if($value->counter_type == 1 && $value->trigger_condition == '>='){
                           //echo 'Greater than equal';
                           $condition = ($lastRawData >= $value->analog_trigger_name);
                        }
                        
                        if($value->counter_type == 1 && $value->trigger_condition == '<='){
                           //echo 'Less than equal';
                           $condition = ($lastRawData <= $value->analog_trigger_name);
                        }

                        if($value->counter_type == 2 && $value->counter_time != '') {
                            $condition = ($currentTime == $value->counter_time);
                        }
                        //Onchange event trigger alarm
                        if($value->counter_type == 1 && $value->trigger_condition == 'On change'){
                            $condition = false;
                            $plc_resorce_table = 'plc_floattable_'.$value->resource_id;
                            $limitData = ($value->alarm_type == 'counter') ? $value->interval_time_min : 2;
                            $onchangeChk = $this->db->query("SELECT * FROM (SELECT id,created_at, ".$tag_id." FROM $plc_resorce_table order by created_at desc limit ".$limitData.") as x group by ".$tag_id." ");
                            if($value->alarm_type == 'counter') {
                                if($onchangeChk->num_rows() == 1) {
                                    $condition = true;           
                                }
                            }
                            if($value->alarm_type == 'analog') {
                                if($onchangeChk->num_rows() == 1) {
                                    $condition = true;           
                                }
                            }
                            if($value->alarm_type == 'boolean') {
                                if($onchangeChk->num_rows() > 1) {
                                    $condition = true;           
                                }
                            }
                        }
                        if($value->counter_type == 3 && $lastActiveTime != '') {
                            $lastActiveTime_new = date("Y-m-d H:i:s",strtotime($lastActiveTime." + ".$delay_minutes." minutes"));
                            $condition = (strtotime($currentDateTime) >= strtotime($lastActiveTime_new));
                        }
                        // echo $condition;exit();
                         //If any condition get satisfied
                        if($condition) {
                            $temp_data = "";
                            $table_message .= "<tr><td>".$row->created_at."</td><td>".$lastRawData."</td>";
                            if(!empty($tag_list)){
                                foreach ($tag_list as $tg_key => $tg_value) {
                                    $id_t = 'tag'.$tg_value;
                                    // $tag_data = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$tg_value);
                                    $tag_data = $this->SitefunctionIot->get_data_by_id("ank_tags","tag_id",$tg_value,"tag_id,tag_type",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
                                    $temp_data .= ', '.$tag_data->tag_type.' : '.$row->$id_t;
                                    $table_message .= "<td>".$row->$id_t."</td>";
                                }
                            }
                            $table_message .= "</tr>";
                            $created_at = $row->created_at;
                            $tag_value = $lastRawData;
                            $notificationMessage  = $value->message.' On '. $value->location_name.' : '.$tag_value.' '.$temp_data.' '.' at '.$created_at;
                            // get list of active users 
                            if($value->alarm_users) {
                                $UserID=array();
                                $userArr = explode(',', $value->alarm_users);
                                foreach ($userArr as $uKey => $uValue) {
                                    //echo $uValue;
                                    // $userData = $this->CommonConnectionModel->fetchSingleData('users', array('user_id'=>$uValue));
                                    // $userData = $this->Sitefunction->getIdWiseData("users","user_id",$uValue);
                                    /*
                                    added user deleted at condtion 
                                    */
                                    $userData = $this->SitefunctionIot->get_data_by_id("users","user_id",$uValue,"*",array("deleted_at"=>"0000-00-00 00:00:00","is_email_notification"=>"1"))[0] ?? "";
                                    if(!empty($userData) && $userData->is_email_notification == '1'){
                                        $userarray[] = $userData->email;
                                        $email = ($userData) ? $userData->email : '';
                                        
                                        $message = "Dear Sir/Ma'am, <br><br> Pls find the Parameter Details Below, <br><br>
                                            Alarm Name : ".$value->alarm_name." <br>
                                            Message : ".$notificationMessage." <br>
                                            <br>
                                            Thanks ! <br>";
                                            // send Mail 
                                        // $this->EmailModel->sendEmail($email,null,$subject,$message,null); 
                                        $res = 1;
                                        if($res)
                                        {
                                            $alarm_id = $value->alarm_id;
                                            $module_id = $value->module_id;
                                            $arg_lg = array("company_id"=>$company_id,"module_id"=>$module_id,"email_id"=>$email,"type"=>"iot_alarm","success_flag"=>1);
                                            // add email log
                                            $this->EmailModel->storeEmailLog($arg_lg);
                                            // notification data
                                            $whereArray = array('user_id'=>$uValue,'message'=>$notificationMessage,'subject'=>$subject,"module_id"=>$module_id,"alarm_id"=>$alarm_id);
                                            // send notfication data user wise
                                            $this->NotificationModel->sendNotificationinfoModelPopup($whereArray);
                                            $UserID[] = $uValue;
                                            
                                        }
                                    }
                                    
                                }
                                // send trigger notificaiton on selected users
                                if(count($UserID) > 0)
                                {
                                    $analog_id = $value->analog_id ?? 0;
                                    $row_id = $row->id ?? 0;
                                    $user_imp = implode(',', $UserID);
                                    $insertData = array("user_id"=>$user_imp,"title"=>$subject,"description"=>$notificationMessage,"alarm_id"=>$value->alarm_id,"module_id"=>$value->module_id,"tag_value"=>$lastRawData,"notification_type"=>"auto","analog_id"=>$analog_id,"row_id"=>$row_id);
                                    $insertData['created_at'] = CURRENT_DATETIME;
                                    $data_insert_id = $this->Sitefunction->insertData("ank_trigger_push_notification",$insertData);
                                }
                            }
                           
                        } //End conditional IF Block

                    }
                    if(!empty($userarray) && count($userarray) > 0){
                        $table_message .= "</tbody></table><br>Thanks!<br>";

                        $user_mail_list = implode(",", $userarray);

                        // send mail to all selected users 
                        // $this->EmailModel->sendEmail($user_mail_list,null,$subject,$table_message,null);
                    }
                    // update excel file to already trigger 
                    $this->SitefunctionIot->updateData("tbl_iot_excel_log","log_id",$log_data->log_id,array("log_status"=>"1"));
                    
                } //End foreach block
                echo 'CronJob created Successfully';
            } //End main if block
        }
        echo "success";
    }
    //Cronjob test
    public function cronJobTest()
    {
        $insertData = array("user_id"=>1,"title"=>"test","description"=>"test","alarm_id"=>'1',"module_id"=>'1',"tag_value"=>10,"notification_type"=>"auto");
        $insertData['created_at'] = CURRENT_DATETIME;
        $data_insert_id = $this->Sitefunction->insertData("ank_trigger_push_notification",$insertData);
    }

    //Running Method in cronjob to move data from raw table to dashboard table
    public function rawDataMovement() {
        return false;
        $company_id = $this->input->get('company_id');
        $this->addCronLog(14,$company_id);
        $array_arg = array('company_id'=>$company_id, 'tag_classification'=>'Sensor'); //'parameter_name'=>'analog', 
        $res = $this->db->query("SELECT location_id, hourly_target FROM locations where company_id = ".$company_id." and deleted_at = '0000-00-00 00:00:00' and compatibility_status = '1'");

        if($res->num_rows() > 0) {
            $result = $res->result();
            foreach ($result as $key => $value) {
                $raw_table = 'plc_floattable_'.$value->location_id;
                $raw_dashboard_table = 'plc_floattable_'.$value->location_id.'_dashboard';
                $raw_boolean_dashboard_table = 'plc_floattable_'.$value->location_id.'_boolean_dashboard';
                $array_arg['resource_id'] = $value->location_id;
                $array_arg['deleted_at'] = '0000-00-00 00:00:00';
                $tagData = $this->Sitefunction->fetchData('ank_tags', $array_arg);
                //echo '<pre>';
                $qry = '';
                $counterArr = array();
                $deviationArr = array();
                $set = 'SET ';
                $booleanQry = '';
                if(count($tagData) > 0) {
                    $b=0;
                    foreach ($tagData as $tagKey => $tagValue) {
                        if($tagValue->parameter_name == 'analog') {
                            $qry .= ', avg(tag'.$tagValue->tag_id.') as tag'.$tagValue->tag_id.'_avg, min(tag'.$tagValue->tag_id.') as tag'.$tagValue->tag_id.'_min, max(tag'.$tagValue->tag_id.') as tag'.$tagValue->tag_id.'_max, "analog" as tagType ';

                            $deviationData = $this->Sitefunction->getIdWiseData('analog_control_limits', 'tag_id', $tagValue->tag_id);
                            if($deviationData->is_deviation == 1) {
                                $deviationArr[] = $tagValue->tag_id;
                            }
                        }

                        if($tagValue->parameter_name == 'counter') { 
                            $qry .= ', max(tag'.$tagValue->tag_id.') as tag'.$tagValue->tag_id.', "counter" as tagType';
                            $counterArr[] = $tagValue->tag_id;
                        }

                        //Boolean
                        /*if($tagValue->parameter_name == 'boolean') { 
                            $set .= (($b != 0) ? ', ':'').'@tagValue'.$tagValue->tag_id.'=0, @series'.$tagValue->tag_id.'=0';
                            if($b != 0) {
                                $booleanQry .= " UNION ";    
                            }
                            
                            $cond = '';
                            $condQry = $this->db->query("SELECT end_at FROM $raw_boolean_dashboard_table where tag = 'tag".$tagValue->tag_id."' order by end_at desc limit 1");
                            if($condQry->num_rows() > 0) {
                                $condDate = $condQry->row()->end_at;
                                $cond = ' where created_at > "'.$condDate.'" ';
                            }

                            //$cond = ' where DATE_FORMAT(created_at,"%Y-%m-%d") = CURDATE()';
                            //$cond = ' where created_at = "2021-09-03 15:00:00" ';


                            $booleanQry .= "SELECT id, max(id) as maxid, created_at as start_at, max(created_at) as end_at, 
                                            TIMESTAMPDIFF(MINUTE, created_at, max(created_at)) as time_span , count(tag".$tagValue->tag_id.") as count, tag".$tagValue->tag_id." as tag_data, 'tag".$tagValue->tag_id."' as tag,
                                            if(@tagValue".$tagValue->tag_id." = tag".$tagValue->tag_id.", @series".$tagValue->tag_id.", @series".$tagValue->tag_id.":=@series".$tagValue->tag_id."+1) as series, @tagValue".$tagValue->tag_id.":=tag".$tagValue->tag_id." as seriesVal
                                            FROM $raw_table ".$cond." group by series";

                            $b++;
                        }*/
                        //
                    }
                }
                // End tag data
                
                $current_date = date('Y-m-d');
                $current_hour = date('H');
                $current_dateTimeChk = $current_date.' '.$current_hour.':00:00';
                //$current_dateTimeChk = '2021-09-13 21:00:00';

                if($qry) {
                    $linespeedData = $this->ComputerVisionModel->chkLinespeedTagAssigned(array('resource_id'=>$value->location_id));

                    $linespeedTag = NULL;
                    $linespeedLimit = NULL;
                    $linespeedCount = 0;
                    $linespeedTotalCountData = 0;
                    if(!empty($linespeedData)) {
                        $linespeedTag = 'tag'.$linespeedData[0]->tag_id;
                        $linespeedLimit = $linespeedData[0]->linespeed_limit;
                    }

                    $rawQry = $this->db->query("SELECT hour(created_at) as shift_hour, date(created_at) as shift_date, created_at, DATE_FORMAT(created_at, '%Y-%m-%d %H:00:00') - INTERVAL 1 HOUR AS PreviousHour  $qry FROM $raw_table 
                                        where created_at > if((SELECT concat(shift_date,' ',shift_hour,':59:59') as d FROM $raw_dashboard_table order by id desc limit 1), (SELECT concat(shift_date,' ',shift_hour,':59:59') as d FROM $raw_dashboard_table order by id desc limit 1), '0000-00-00 00:00:00')
                                        and created_at < '".$current_dateTimeChk."'
                                        
                                        GROUP BY hour(created_at), date(created_at)
                                        order by created_at asc");

                    // echo '<pre>';
                    // echo $this->db->last_query();
                    if($rawQry->num_rows() > 0){
                        $rawres = $rawQry->result();
                        $data = array();
                        foreach ($rawres as $rkey => $rvalue) {
                            if(!empty($linespeedData)) {
                                $raw_arg = array('date'=>$rvalue->shift_date, 'limit'=>$linespeedLimit, 'tag'=>$linespeedTag, 'resource_id'=>$value->location_id, 'hour'=>$rvalue->shift_hour);

                                $linespeedTotalCountData = $this->ComputerVisionModel->linespeedTotalCountData($raw_arg);
                                $linespeedData = $this->ComputerVisionModel->linespeedData($raw_arg);
                                $range = (count($linespeedData) > 0) ? $linespeedData[0]->cnt : 0;

                                $linespeedCount = $range;
                            }

                            $rvalue->limit_tag = $linespeedTag;
                            $rvalue->limit_value = $linespeedLimit;
                            $rvalue->limit_count = $linespeedCount;
                            $rvalue->total_count = $linespeedTotalCountData;
                            $rvalue->Target = ($value->hourly_target) ? $value->hourly_target : NULL;

                            if($rvalue->tagType == 'analog') {
                                if(count($deviationArr) > 0) {
                                    $dev_arg = array('date'=>$rvalue->shift_date, 'resource_id'=>$value->location_id, 'hour'=>$rvalue->shift_hour,'random'=>'1');
                                    foreach ($deviationArr as $dkey => $dvalue) {
                                        $rawtag_id = 'tag'.$dvalue;
                                        $lastValtag = 'tag'.$dvalue.'_lastVal';
                                        $devTag = 'tag'.$dvalue.'_dev';
                                        $lastRawData = $this->ComputerVisionModel->getLastRowRawTableData($dev_arg);
                                        $rvalue->$lastValtag = $lastRawData->$rawtag_id;

                                        $avgTag = 'tag'.$dvalue.'_avg';
                                        $avgTagVal = $rvalue->$avgTag;

                                        $subtractVal = $avgTagVal - $lastRawData->$rawtag_id;
                                        $deviation = (sqrt(abs($subtractVal)) / $linespeedTotalCountData);
                                        $rvalue->$devTag = $deviation;
                                    }
                                }
                            }
                            
                            if(count($counterArr) > 0) {
                                foreach ($counterArr as $key => $cvalue) {
                                    /*$counterTagQry = $this->db->query("SELECT max(tag".$cvalue.") as max FROM $raw_table where DATE_FORMAT(created_at, '%Y-%m-%d %H:00:00') = '".$rvalue->PreviousHour."' group by hour(created_at), date(created_at)");
                                    if($counterTagQry->num_rows() > 0){
                                        $prevMaxVal = ($counterTagQry->row()) ? $counterTagQry->row()->max : 0;
                                        $maxtag = 'tag'.$cvalue;
                                        $currentMax = $rvalue->$maxtag;
                                        $newVal = $currentMax - $prevMaxVal;

                                        $rvalue->$maxtag = $newVal;
                                    }*/

                                    $dateTime = date('Y-m-d H', strtotime($rvalue->created_at));
                                    //New Logic, if value is negative make it 0 and compare all data new - old
                                    $this->db->query("SET @series".$cvalue."=1, @tagVal".$cvalue."=0.00;");
                                    $counterTagQry = $this->db->query("
                                            SELECT SUM(d) as tag".$cvalue." FROM (
                                                SELECT  created_at,
                                                ( if(@series".$cvalue." = 1 , 0, if(round(tag".$cvalue.",2) < round(@tagVal".$cvalue.",2) , 0, round(tag".$cvalue.",2) - round(@tagVal".$cvalue.",2) )) )d,
                                                @series".$cvalue.":=@series".$cvalue."+1 As s, @tagVal".$cvalue.":=tag".$cvalue." as x
                                                FROM $raw_table
                                            ) as x
                                            where date_format(created_at, '%Y-%m-%d %H') = '".$dateTime."'
                                            group by date_format(created_at, '%Y-%m-%d %H')
                                        ");

                                    $maxtag = 'tag'.$cvalue;
                                    $newVal = ($counterTagQry->row()) ? $counterTagQry->row()->$maxtag : 0;
                                    $rvalue->$maxtag = $newVal;
                                }
                            }

                            unset($rvalue->PreviousHour);
                            unset($rvalue->tagType);
                            $data[] = $rvalue;
                        }
                        $this->db->insert_batch($raw_dashboard_table, $data);
                        // echo '<pre>';
                        // print_r($data);
                    }
                }


                //Boolean
                //echo $booleanQry;
                /*if($booleanQry){

                    $db_name = $this->db->database;
                    $checkBooleanTable = $this->db->query("SELECT COUNT(*) as count FROM information_schema.tables  WHERE table_schema = '".$db_name."'  AND table_name = '".$raw_boolean_dashboard_table."';");
                    if($checkBooleanTable->row()->count > 0) {
                        $this->db->query($set);
                        $booleanRawQry = $this->db->query($booleanQry." order by end_at desc");
                        //echo $set.'; '.$booleanQry." order by end_at desc";echo '<br/>';
                        if($booleanRawQry->num_rows() > 0){
                            $booleanRawResult = $booleanRawQry->result();
                            $bdata = array();
                            foreach ($booleanRawResult as $bkey => $bvalue) {
                                if($bkey >= $b) {
                                    unset($bvalue->id);
                                    unset($bvalue->maxid);
                                    unset($bvalue->series);
                                    unset($bvalue->seriesVal);
                                    $bdata[] = $bvalue;
                                }
                            }
                            //print_r($bdata);
                            if(count($bdata) > 0) {
                                $this->db->insert_batch($raw_boolean_dashboard_table, $bdata);
                            }
                        }
                    }
                }*/
                //
                
            }
        } // End resource data
    }

    // new
     //Running Method in cronjob to move data from raw table to dashboard table
    public function rawDatatoDashboardMovement() {
        $company_id = $this->input->get('company_id');
        $array_arg = array('company_id'=>$company_id, 'tag_classification'=>'Sensor'); //'parameter_name'=>'analog', 
        $res = $this->db->query("SELECT location_id, hourly_target FROM locations where company_id = ".$company_id." and deleted_at = '0000-00-00 00:00:00' and compatibility_status = '1'");

        if($res->num_rows() > 0) {
            $result = $res->result();
            foreach ($result as $key => $value) {
                $raw_table = 'plc_floattable_'.$value->location_id;
                $raw_dashboard_table = 'plc_floattable_'.$value->location_id.'_dashboard';
                $raw_boolean_dashboard_table = 'plc_floattable_'.$value->location_id.'_boolean_dashboard';
                $array_arg['resource_id'] = $value->location_id;
                $array_arg['deleted_at'] = '0000-00-00 00:00:00';
                $tagData = $this->Sitefunction->fetchData('ank_tags', $array_arg);
                //echo '<pre>';
                // echo "<pre>";print_r($tagData);exit();
                $qry = '';
                $counterArr = array();
                $deviationArr = array();
                $set = 'SET ';
                $booleanQry = '';
                if(count($tagData) > 0) {
                    $b=0;
                    foreach ($tagData as $tagKey => $tagValue) {
                        if($tagValue->parameter_name == 'analog') {
                            $qry .= ', avg(tag'.$tagValue->tag_id.') as tag'.$tagValue->tag_id.'_avg, min(tag'.$tagValue->tag_id.') as tag'.$tagValue->tag_id.'_min, max(tag'.$tagValue->tag_id.') as tag'.$tagValue->tag_id.'_max, "analog" as tagType ';

                            $deviationData = $this->Sitefunction->getIdWiseData('analog_control_limits', 'tag_id', $tagValue->tag_id);
                            if($deviationData->is_deviation == 1) {
                                $deviationArr[] = $tagValue->tag_id;
                            }
                        }

                        if($tagValue->parameter_name == 'counter') { 
                            $qry .= ', sum(tag'.$tagValue->tag_id.') as tag'.$tagValue->tag_id.', "counter" as tagType';;
                            // $qry .= ', max(tag'.$tagValue->tag_id.') as tag'.$tagValue->tag_id.', "counter" as tagType';
                            $counterArr[] = $tagValue->tag_id;
                        }
                    }
                }
                // End tag data
                
                $current_date = date('Y-m-d');
                $current_hour = date('H');
                $current_dateTimeChk = $current_date.' '.$current_hour.':00:00';
                if($qry) {
                    $linespeedData = $this->ComputerVisionModel->chkLinespeedTagAssigned(array('resource_id'=>$value->location_id));

                    $linespeedTag = NULL;
                    $linespeedLimit = NULL;
                    $linespeedCount = 0;
                    $linespeedTotalCountData = 0;
                    if(!empty($linespeedData)) {
                        $linespeedTag = 'tag'.$linespeedData[0]->tag_id;
                        $linespeedLimit = $linespeedData[0]->linespeed_limit;
                    }
                    $rawQry = $this->db->query("SELECT hour(created_at) as shift_hour, date(created_at) as shift_date, created_at, DATE_FORMAT(created_at, '%Y-%m-%d %H:00:00') - INTERVAL 1 HOUR AS PreviousHour  $qry FROM $raw_table 
                                        where created_at > if((SELECT concat(shift_date,' ',shift_hour,':59:59') as d FROM $raw_dashboard_table order by id desc limit 1), (SELECT concat(shift_date,' ',shift_hour,':59:59') as d FROM $raw_dashboard_table order by id desc limit 1), '0000-00-00 00:00:00')
                                        and created_at < '".$current_dateTimeChk."'
                                        
                                        GROUP BY hour(created_at), date(created_at)
                                        order by created_at asc"); //
                    if($rawQry->num_rows() > 0){
                        $rawres = $rawQry->result();
                        $data = array();
                        foreach ($rawres as $rkey => $rvalue) {
                            if(!empty($linespeedData)) {
                                $raw_arg = array('date'=>$rvalue->shift_date, 'limit'=>$linespeedLimit, 'tag'=>$linespeedTag, 'resource_id'=>$value->location_id, 'hour'=>$rvalue->shift_hour);

                                $linespeedTotalCountData = $this->ComputerVisionModel->linespeedTotalCountData($raw_arg);
                                $linespeedData = $this->ComputerVisionModel->linespeedData($raw_arg);
                                $range = (count($linespeedData) > 0) ? $linespeedData[0]->cnt : 0;

                                $linespeedCount = $range;
                            }

                            $rvalue->limit_tag = $linespeedTag;
                            $rvalue->limit_value = $linespeedLimit;
                            $rvalue->limit_count = $linespeedCount;
                            $rvalue->total_count = $linespeedTotalCountData;
                            $rvalue->Target = ($value->hourly_target) ? $value->hourly_target : NULL;

                            if($rvalue->tagType == 'analog') {
                                if(count($deviationArr) > 0) {
                                    $dev_arg = array('date'=>$rvalue->shift_date, 'resource_id'=>$value->location_id, 'hour'=>$rvalue->shift_hour,'random'=>'1');
                                    foreach ($deviationArr as $dkey => $dvalue) {
                                        $rawtag_id = 'tag'.$dvalue;
                                        $lastValtag = 'tag'.$dvalue.'_lastVal';
                                        $devTag = 'tag'.$dvalue.'_dev';
                                        $lastRawData = $this->ComputerVisionModel->getLastRowRawTableData($dev_arg);
                                        $rvalue->$lastValtag = $lastRawData->$rawtag_id;

                                        $avgTag = 'tag'.$dvalue.'_avg';
                                        $avgTagVal = $rvalue->$avgTag;

                                        $subtractVal = $avgTagVal - $lastRawData->$rawtag_id;
                                        $deviation = (sqrt(abs($subtractVal)) / $linespeedTotalCountData);
                                        $rvalue->$devTag = $deviation;
                                    }
                                }
                            }
                            unset($rvalue->PreviousHour);
                            unset($rvalue->tagType);
                            $data[] = $rvalue;
                        }
                        $this->db->insert_batch($raw_dashboard_table, $data);
                        echo '<pre>';
                        print_r($data);
                    }
                }
            }
        } // End resource data
    }

    // data transform last 15 minutes row to dashboard
    public function rawDatatoDashboarTransform(){
        $company_id = $this->input->get('company_id');
        $array_arg = array('company_id'=>$company_id, 'tag_classification'=>'Sensor'); //'parameter_name'=>'analog', 
        $res = $this->db->query("SELECT location_id, hourly_target FROM locations where company_id = ".$company_id." and deleted_at = '0000-00-00 00:00:00' and compatibility_status = '1'");

        if($res->num_rows() > 0) {
            $result = $res->result();
            // echo "<pre>";print_r($result);exit();
            foreach ($result as $key => $value) {
                $raw_table = 'plc_floattable_'.$value->location_id;
                $raw_dashboard_table = 'plc_floattable_'.$value->location_id.'_dashboard';
                $raw_boolean_dashboard_table = 'plc_floattable_'.$value->location_id.'_boolean_dashboard';
                $raw_15_min_dashboard_table = 'plc_floattable_'.$value->location_id.'_15min';
                $array_arg['resource_id'] = $value->location_id;
                $array_arg['deleted_at'] = '0000-00-00 00:00:00';
                $tagData = $this->Sitefunction->fetchData('ank_tags', $array_arg);
                //echo '<pre>';
                // echo "<pre>";print_r($tagData);exit();
                $qry = '';
                $counterArr = array();
                $deviationArr = array();
                $set = 'SET ';
                $booleanQry = '';
                if(count($tagData) > 0) {
                    $b=0;
                    foreach ($tagData as $tagKey => $tagValue) {
                        if($tagValue->parameter_name == 'analog') {
                            $qry .= ', round(avg(tag'.$tagValue->tag_id.'),2) as tag'.$tagValue->tag_id.'_avg, round(min(tag'.$tagValue->tag_id.'),2) as tag'.$tagValue->tag_id.'_min, round(max(tag'.$tagValue->tag_id.'),2) as tag'.$tagValue->tag_id.'_max, "analog" as tagType ';

                            $deviationData = $this->Sitefunction->getIdWiseData('analog_control_limits', 'tag_id', $tagValue->tag_id);
                            if($deviationData->is_deviation == 1) {
                                $deviationArr[] = $tagValue->tag_id;
                            }
                        }

                        if($tagValue->parameter_name == 'counter') { 
                            $qry .= ', round(sum(tag'.$tagValue->tag_id.'),2) as tag'.$tagValue->tag_id.', "counter" as tagType';;
                            // $qry .= ', max(tag'.$tagValue->tag_id.') as tag'.$tagValue->tag_id.', "counter" as tagType';
                            $counterArr[] = $tagValue->tag_id;
                        }
                    }
                }
                // End tag data
                
                $current_date = date('Y-m-d');
                $current_hour = date('H');
                $current_minutes = date('i');
                $current_dateTimeChk = $current_date.' '.$current_hour.':'.$current_minutes.':00';

                // echo $current_dateTimeChk;exit();
                if($qry) {
                    $linespeedData = $this->ComputerVisionModel->chkLinespeedTagAssigned(array('resource_id'=>$value->location_id));

                    $linespeedTag = NULL;
                    $linespeedLimit = NULL;
                    $linespeedCount = 0;
                    $linespeedTotalCountData = 0;
                    if(!empty($linespeedData)) {
                        $linespeedTag = 'tag'.$linespeedData[0]->tag_id;
                        $linespeedLimit = $linespeedData[0]->linespeed_limit;
                    }
                    // echo $qry;exit;
                    $rawQry = $this->db->query("SELECT hour(created_at) as shift_hour, date(created_at) as shift_date,created_at,FLOOR(UNIX_TIMESTAMP(created_at)/(15 * 60)) AS timekey $qry FROM $raw_table where created_at > if((SELECT created_at as d FROM $raw_15_min_dashboard_table order by id desc limit 1), (SELECT created_at as d FROM $raw_15_min_dashboard_table order by id desc limit 1), '0000-00-00 00:00:00') and created_at < '".$current_dateTimeChk."' GROUP BY timekey, date(created_at) order by created_at asc"); //

                    // echo '<pre>';
                    // echo $this->db->last_query();exit();
                    if($rawQry->num_rows() > 0){
                        $rawres = $rawQry->result();
                        $data = array();
                        foreach ($rawres as $rkey => $rvalue) {
                            if(!empty($linespeedData)) {
                                $raw_arg = array('date'=>$rvalue->shift_date, 'limit'=>$linespeedLimit, 'tag'=>$linespeedTag, 'resource_id'=>$value->location_id, 'hour'=>$rvalue->shift_hour);
                                $linespeedTotalCountData = $this->ComputerVisionModel->linespeedTotalCountData($raw_arg);
                                $linespeedData = $this->ComputerVisionModel->linespeedData($raw_arg);
                                $range = (count($linespeedData) > 0) ? $linespeedData[0]->cnt : 0;
                                $linespeedCount = $range;
                            }
                            $rvalue->limit_tag = $linespeedTag;
                            $rvalue->limit_value = $linespeedLimit;
                            $rvalue->limit_count = $linespeedCount;
                            $rvalue->total_count = $linespeedTotalCountData;
                            $rvalue->Target = ($value->hourly_target) ? $value->hourly_target : NULL;

                            if($rvalue->tagType == 'analog') {
                                if(count($deviationArr) > 0) {
                                    $dev_arg = array('date'=>$rvalue->shift_date, 'resource_id'=>$value->location_id, 'hour'=>$rvalue->shift_hour,'random'=>'1');
                                    foreach ($deviationArr as $dkey => $dvalue) {
                                        $rawtag_id = 'tag'.$dvalue;
                                        $lastValtag = 'tag'.$dvalue.'_lastVal';
                                        $devTag = 'tag'.$dvalue.'_dev';
                                        $lastRawData = $this->ComputerVisionModel->getLastRowRawTableData($dev_arg);
                                        $rvalue->$lastValtag = $lastRawData->$rawtag_id;

                                        $avgTag = 'tag'.$dvalue.'_avg';
                                        $avgTagVal = $rvalue->$avgTag;

                                        $subtractVal = $avgTagVal - $lastRawData->$rawtag_id;
                                        $deviation = (sqrt(abs($subtractVal)) / $linespeedTotalCountData);
                                        $rvalue->$devTag = $deviation;
                                    }
                                }
                            }
                            unset($rvalue->timekey);
                            unset($rvalue->tagType);
                            // 
                            unset($rvalue->shift_date);
                            unset($rvalue->shift_hour);
                            $data[] = $rvalue;
                        }
                        $this->db->insert_batch($raw_15_min_dashboard_table, $data);
                        echo '<pre>';
                        print_r($data);
                    }
                }
            }
        } // End resource data
    }

    //Running Method in cronjob for boolean to move data from raw table to dashboard table
    public function rawDataMovementForBoolean() {
        $company_id = $this->input->get('company_id');
        $array_arg = array('company_id'=>$company_id, 'tag_classification'=>'Sensor'); //'parameter_name'=>'analog', 
        $res = $this->db->query("SELECT location_id FROM locations where company_id = ".$company_id." and deleted_at = '0000-00-00 00:00:00' and compatibility_status = '1' "); //and location_id = 1470
        if($res->num_rows() > 0) {
            $result = $res->result();
            // echo "<pre>";print_r($result);exit;
            foreach ($result as $key => $value) {
                $this->updateBooleanDashboardTableData($value->location_id);
                $raw_table = 'plc_floattable_'.$value->location_id;
                $raw_dashboard_table = 'plc_floattable_'.$value->location_id.'_dashboard';
                $raw_boolean_dashboard_table = 'plc_floattable_'.$value->location_id.'_boolean_dashboard';
                $array_arg['resource_id'] = $value->location_id;
                $array_arg['deleted_at'] = '0000-00-00 00:00:00';
                $array_arg['parameter_name'] = 'boolean';
                $tagData = $this->Sitefunction->fetchData('ank_tags', $array_arg);

                echo '<pre>';
                $qry = '';
                $counterArr = array();
                $set = 'SET ';
                $booleanQry = '';

                $productionTag = '';
                $productiveTag = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$value->location_id, 'is_productive'=>1));
                // echo "<pre>";print_r($productiveTag);exit;
                if($productiveTag) {
                    $productionTag = 'tag'.$productiveTag->tag_id;
                }

                if(count($tagData) > 0) {
                    $b=0;
                    foreach ($tagData as $tagKey => $tagValue) {
                        // echo "<pre>";print_r($tagData);exit();
                        //Boolean
                        if($tagValue->parameter_name == 'boolean') { 
                            $set .= (($b != 0) ? ', ':'').'@tagValue'.$tagValue->tag_id.'=0, @series'.$tagValue->tag_id.'=0';
                            if($b != 0) {
                                $booleanQry .= " UNION ";    
                            }
                            
                            $cond = '';
                            $condQry = $this->db->query("SELECT end_at FROM $raw_boolean_dashboard_table where tag = 'tag".$tagValue->tag_id."' order by end_at desc limit 1");
                            if($condQry->num_rows() > 0) {
                                $condDate = $condQry->row()->end_at;
                                $cond = ' where created_at > "'.$condDate.'" ';
                            } else {
                                $cond = ' where DATE_FORMAT(created_at,"%Y-%m-%d") = CURDATE()';                                
                            }

                            //$cond = ' where DATE_FORMAT(created_at,"%Y-%m-%d") = CURDATE()';
                            //$cond = ' where created_at = "2021-09-03 15:00:00" ';


                            $booleanQry .= "SELECT id, max(id) as maxid, created_at as start_at, max(created_at) as end_at, 
                                            TIMESTAMPDIFF(MINUTE, created_at, max(created_at)) as time_span , count(tag".$tagValue->tag_id.") as count, tag".$tagValue->tag_id." as tag_data, 'tag".$tagValue->tag_id."' as tag,
                                            if(@tagValue".$tagValue->tag_id." = tag".$tagValue->tag_id.", @series".$tagValue->tag_id.", @series".$tagValue->tag_id.":=@series".$tagValue->tag_id."+1) as series, @tagValue".$tagValue->tag_id.":=tag".$tagValue->tag_id." as seriesVal
                                            FROM $raw_table ".$cond." group by series";

                            $b++;
                        }
                        //
                    }
                }
                // End tag data
                // echo $b;exit();
                $current_date = date('Y-m-d');
                $current_hour = date('H');
                $current_dateTimeChk = $current_date.' '.$current_hour.':00:00';

                //Boolean
                // echo $booleanQry;exit;
                if($booleanQry){

                    $db_name = $this->db->database;
                    $checkBooleanTable = $this->db->query("SELECT COUNT(*) as count FROM information_schema.tables  WHERE table_schema = '".$db_name."'  AND table_name = '".$raw_boolean_dashboard_table."';");
                    // echo "<pre>";print_r($checkBooleanTable->row());exit();
                    if($checkBooleanTable->row()->count > 0) {
                        $checkProd = $this->db->query("SHOW COLUMNS FROM ".$raw_boolean_dashboard_table." LIKE 'actual_production' ");
                        if($checkProd->num_rows() == 0) {
                            $this->db->query("ALTER TABLE $raw_boolean_dashboard_table ADD COLUMN `actual_production` VARCHAR(45) NULL DEFAULT NULL AFTER `time_span`");
                        }

                        $this->db->query($set);
                        // echo $booleanQry;exit;
                        $booleanRawQry = $this->db->query($booleanQry." order by end_at desc");
                        // echo $this->db->last_query();
                        // echo "<br>";
                        //echo $set.'; '.$booleanQry." order by end_at desc";echo '<br/>';
                        if($booleanRawQry->num_rows() > 0){
                            $booleanRawResult = $booleanRawQry->result();
                            // echo "<pre>";print_r($booleanRawResult);exit();
                            $bdata = array();
                            foreach ($booleanRawResult as $bkey => $bvalue) {
                                //if data gets changed than only store.
                                //if count is greater than number of tags than store so that last data of each tag doesn't get store as it is continued.
                                // echo $b;exit; 
                                if($bkey >= $b) {
                                 // echo "<pre>";print_r($bvalue);exit();
                                    unset($bvalue->id);
                                    unset($bvalue->maxid);
                                    unset($bvalue->series);
                                    unset($bvalue->seriesVal);

                                    $bvalue->actual_production = 0;
                                    if($productionTag) {
                                        $this->db->query("SET @seriesT=0, @tagT=0.00;");
                                        $sumofProd = $this->db->query("SELECT SUM(diff) as total FROM (
                                                                SELECT ".$productionTag.", round(@tagT,2) as prev, (if(@seriesT=0,0,(".$productionTag." - round(@tagT,2)) )) as diff, @seriesT:=@seriesT+1 as s,@tagT:=".$productionTag." FROM $raw_table where created_at >= '".$bvalue->start_at."' and created_at <= '".$bvalue->end_at."'
                                                            ) as x");
                                        $sumofProdResult = $sumofProd->result();
                                        $bvalue->actual_production = $sumofProdResult[0]->total;    
                                    }
                                    $columnsList = $this->IOTModel->fieldList($raw_boolean_dashboard_table);
                                    if(!empty($columnsList)){
                                        foreach ($columnsList as $kk => $kVal) {
                                            if($kVal != 'tag_data' && $kVal != 'tag' && $kVal != 'count' && $kVal != 'start_at' && $kVal != 'end_at' && $kVal != 'time_span' && $kVal != 'actual_production'){
                                                $tagName = substr($kVal, 3);
                                                if(!empty($tagName) && $tagName != ''){
                                                    $this->db->query("SET @seriesT=0, @tagT=0.00;");
                                                    $sumofProd = $this->db->query("SELECT SUM(diff) as total FROM (SELECT ".$kVal.", round(@tagT,2) as prev, (if(@seriesT=0,0,(".$kVal." - round(@tagT,2)) )) as diff, @seriesT:=@seriesT+1 as s,@tagT:=".$kVal." FROM $raw_table where created_at >= '".$bvalue->start_at."' and created_at <= '".$bvalue->end_at."'
                                                            ) as x");
                                                    $sumofProdResult = $sumofProd->result();
                                                    $bvalue->$kVal = $sumofProdResult[0]->total; 
                                                    // $tagAvg = $this->IOTModel->getAVGofTags($raw_table,$kVal,$bvalue->start_at,$bvalue->end_at);
                                                    // $bvalue->$kVal = !empty($tagAvg) ? $tagAvg : 0.00;
                                                }
                                            }
                                        }
                                    }
                                    $bdata[] = $bvalue;
                                }
                            }
                            if(count($bdata) > 0) {
                                $this->db->insert_batch($raw_boolean_dashboard_table, $bdata);
                            }
                        }
                    }
                }
                //
            }
        } // End resource data
        // exit();
        echo "success";
    }

    // Cron job for boolean to move data from row data 
    // Dev. Nilesh Pandit
    public function rawDataMovementForBooleanNew(){
        $company_id = $this->input->get('company_id');
        $array_arg = array('company_id'=>$company_id, 'tag_classification'=>'Sensor'); //'parameter_name'=>'analog', 
        // get list of machine company wise 
        $res = $this->db->query("SELECT location_id FROM locations where company_id = ".$company_id." and deleted_at = '0000-00-00 00:00:00' and compatibility_status = '1' "); //and location_id = 1470
        if($res->num_rows() > 0) {
            $result = $res->result();
            foreach ($result as $key => $value) {
                // get list of table exists in database machine wise 
                $raw_table = 'plc_floattable_'.$value->location_id;
                $raw_dashboard_table = 'plc_floattable_'.$value->location_id.'_dashboard';
                $raw_boolean_dashboard_table = 'plc_floattable_'.$value->location_id.'_boolean_dashboard';
                $raw_countbool_dashboard_table = 'plc_floattable_'.$value->location_id.'_countbool';
                $array_arg['resource_id'] = $value->location_id;
                $array_arg['deleted_at'] = '0000-00-00 00:00:00';
                $array_arg['parameter_name'] = 'boolean';
                // get boolean taglist 
                $tagData = $this->Sitefunction->fetchData('ank_tags', $array_arg);
                $qry = '';
                $counterArr = array();
                $set = 'SET ';
                $booleanQry = '';

                $productionTag = '';
                // get productive tag list 
                $productiveTag = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$value->location_id, 'is_productive'=>1));
                if($productiveTag) {
                    $productionTag = 'tag'.$productiveTag->tag_id;
                }
                $productionTagList = $this->Sitefunction->fetchData('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$value->location_id, 'is_productive'=>1));
                $production_tag = array();
                if($productionTagList){
                    foreach ($productionTagList as $pkey => $ptag) {
                        $production_tag[] = 'tag'.$ptag->tag_id;
                    }
                }
                // create select query from row data calctulate to boolean data
                if(count($tagData) > 0) {
                    $b=0;
                    foreach ($tagData as $tagKey => $tagValue) {
                        //Boolean
                        if($tagValue->parameter_name == 'boolean') { 
                            $set .= (($b != 0) ? ', ':'').'@tagValue'.$tagValue->tag_id.'=0, @series'.$tagValue->tag_id.'=0';
                            if($b != 0) {
                                $booleanQry .= " UNION ";    
                            }
                            
                            $cond = '';
                            $condQry = $this->db->query("SELECT end_at FROM $raw_boolean_dashboard_table where tag = 'tag".$tagValue->tag_id."' order by end_at desc limit 1");
                            if($condQry->num_rows() > 0) {
                                $condDate = $condQry->row()->end_at;
                                $cond = ' where created_at > "'.$condDate.'" ';
                            } else {
                                $cond = ' where DATE_FORMAT(created_at,"%Y-%m-%d") = CURDATE()';                                
                            }
                            $booleanQry .= "SELECT id, max(id) as maxid, created_at as start_at, max(created_at) as end_at, TIMESTAMPDIFF(MINUTE, created_at, max(created_at)) as time_span , count(tag".$tagValue->tag_id.") as count, tag".$tagValue->tag_id." as tag_data, 'tag".$tagValue->tag_id."' as tag,if(@tagValue".$tagValue->tag_id." = tag".$tagValue->tag_id.", @series".$tagValue->tag_id.", @series".$tagValue->tag_id.":=@series".$tagValue->tag_id."+1) as series, @tagValue".$tagValue->tag_id.":=tag".$tagValue->tag_id." as seriesVal FROM $raw_table ".$cond." group by series";
                            $b++;
                        }
                        //
                    }
                }
                // End tag data
                // echo $b;exit();
                $current_date = date('Y-m-d');
                $current_hour = date('H');
                $current_dateTimeChk = $current_date.' '.$current_hour.':00:00';

                //Boolean
                // echo $booleanQry;exit;
                if($booleanQry){

                    $db_name = $this->db->database;
                    $checkBooleanTable = $this->db->query("SELECT COUNT(*) as count FROM information_schema.tables  WHERE table_schema = '".$db_name."'  AND table_name = '".$raw_boolean_dashboard_table."';");
                    // echo "<pre>";print_r($checkBooleanTable->row());exit();
                    if($checkBooleanTable->row()->count > 0) {
                        $checkProd = $this->db->query("SHOW COLUMNS FROM ".$raw_boolean_dashboard_table." LIKE 'actual_production' ");
                        if($checkProd->num_rows() == 0) {
                            $this->db->query("ALTER TABLE $raw_boolean_dashboard_table ADD COLUMN `actual_production` VARCHAR(45) NULL DEFAULT NULL AFTER `time_span`");
                        }

                        $this->db->query($set);
                        // echo $booleanQry;exit;
                        $booleanRawQry = $this->db->query($booleanQry." order by end_at desc limit 1000");
                        // echo $this->db->last_query();exit();
                        // echo "<br>";
                        //echo $set.'; '.$booleanQry." order by end_at desc";echo '<br/>';
                        if($booleanRawQry->num_rows() > 0){
                            $booleanRawResult = $booleanRawQry->result();
                            // echo "<pre>";print_r($booleanRawResult);exit();
                            $bdata = array();
                            foreach ($booleanRawResult as $bkey => $bvalue) {
                                //if data gets changed than only store.
                                //if count is greater than number of tags than store so that last data of each tag doesn't get store as it is continued.
                                // echo $b;exit; 
                                if($bkey >= $b) {
                                 // echo "<pre>";print_r($bvalue);exit();
                                    unset($bvalue->id);
                                    unset($bvalue->maxid);
                                    unset($bvalue->series);
                                    unset($bvalue->seriesVal);

                                    $bvalue->actual_production = 0;
                                  /*  if($productionTag) {
                                        $this->db->query("SET @seriesT=0, @tagT=0.00;");
                                        $sumofProd = $this->db->query("SELECT SUM(diff) as total FROM (
                                                                SELECT ".$productionTag.", round(@tagT,2) as prev, (if(@seriesT=0,0,(".$productionTag." - round(@tagT,2)) )) as diff, @seriesT:=@seriesT+1 as s,@tagT:=".$productionTag." FROM $raw_table where created_at >= '".$bvalue->start_at."' and created_at <= '".$bvalue->end_at."'
                                                            ) as x");
                                        $sumofProdResult = $sumofProd->result();
                                        $bvalue->actual_production = $sumofProdResult[0]->total;    
                                    }*/
                                    
                                    /*
                                    if(!empty($production_tag)){
                                        foreach ($production_tag as $pt_key => $pt_id) {
                                            $rCheck = $this->db->query("SHOW COLUMNS FROM $raw_countbool_dashboard_table LIKE '".$pt_id."' ");
                                            if($rCheck->num_rows() > 0) {
                                                $sumofProductionTag = $this->db->query("SELECT SUM(".$pt_id.") as total_sum FROM $raw_countbool_dashboard_table where created_at >= '".$bvalue->start_at."' and created_at <= '".$bvalue->end_at."'");
                                                $sumofResult = $sumofProductionTag->row()->total_sum;
                                                // echo $this->db->last_query();exit();
                                                $bvalue->$pt_id = $sumofResult; 
                                            }
                                        }
                                    }*/

                                    // 07/06/2022
                                    if(!empty($productionTag)){
                                        $rCheck = $this->db->query("SHOW COLUMNS FROM $raw_countbool_dashboard_table LIKE '".$productionTag."' ");
                                        if($rCheck->num_rows() > 0) {
                                            $sumofProductionTag = $this->db->query("SELECT SUM(".$productionTag.") as total_sum FROM $raw_countbool_dashboard_table where created_at >= '".$bvalue->start_at."' and created_at <= '".$bvalue->end_at."'");
                                                $sumofResult = $sumofProductionTag->row()->total_sum;
                                                $bvalue->actual_production = $sumofResult; 
                                        }
                                    }
                                    $bdata[] = $bvalue;
                                }
                            }
                            // if result not null then insert into boolean dashboard table 
                            if(count($bdata) > 0) {
                                $this->db->insert_batch($raw_boolean_dashboard_table, $bdata);
                            }
                        }
                    }
                }
                //
            }
        } // End resource data
        // exit();
        echo "success";
    }
    // update all boolean dashboard table 
    public function updateBooleanDashboardTableData($resource_id){
        $raw_table = 'plc_floattable_'.$resource_id;
        $raw_dashboard_table = 'plc_floattable_'.$resource_id.'_dashboard';
        $raw_boolean_dashboard_table = 'plc_floattable_'.$resource_id.'_boolean_dashboard';
        $columnsList = $this->IOTModel->fieldList($raw_boolean_dashboard_table);
        $tagList = array();
        
        if(!empty($columnsList)){
            foreach ($columnsList as $kk => $kVal) {
                if($kVal != 'tag_data' && $kVal != 'tag' && $kVal != 'count' && $kVal != 'start_at' && $kVal != 'end_at' && $kVal != 'time_span' && $kVal != 'actual_production'){
                    $tagName = substr($kVal, 3);
                    if(!empty($tagName) && $tagName != ''){
                        $tagList[] = $tagName;
                    }
                }
            }
        }
        if(!empty($tagList)){
            foreach ($tagList as $key => $tagId) {
                $result_list = array();
                $where_array = array("tag".$tagId=>"0.00");
                $this->db->from($raw_boolean_dashboard_table);
                $this->db->where($where_array);
                $res = $this->db->get();
                if($res->num_rows() > 0){
                    $result_list = $res->result();
                }
                if(!empty($result_list)){
                    foreach ($result_list as $key => $value) {
                        // echo "<pre>";print_r($value);exit;        
                        $tagAvg = $this->IOTModel->getAVGofTags($raw_table,'tag'.$tagId,$value->start_at,$value->end_at);
                        $dataUpdate['tag'.$tagId] = !empty($tagAvg) ? $tagAvg : 0.00;
                        $this->db->where('id', $value->id);
                        $this->db->update($raw_boolean_dashboard_table, $dataUpdate);
                    }
                }
            }
        }
        return true;
    }

    // row data to countbool data
    // dev:Nilesh Pandit
    public function rawDataMovementForCountbool(){
        $company_id = $this->input->get('company_id');
        $resource_id = $this->input->get('resource_id');
        $array_arg = array('company_id'=>$company_id, 'tag_classification'=>'Sensor'); //'parameter_name'=>'analog', 
        $sql_q = "SELECT location_id FROM locations where company_id = ".$company_id." and deleted_at = '0000-00-00 00:00:00' and compatibility_status = '1' ";
        if(!empty($resource_id) && $resource_id > 0){
            $sql_q .= " and location_id = ".$resource_id;
        }
        $res = $this->db->query($sql_q); 
        if($res->num_rows() > 0) {
            // get resource list 
            $result = $res->result();
            foreach ($result as $key => $value) {
                if($value->location_id == 6532){
                    // continue;
                }
                $raw_table = 'plc_floattable_'.$value->location_id;
                $raw_dashboard_table = 'plc_floattable_'.$value->location_id.'_dashboard';
                $raw_countbool_dashboard_table = 'plc_floattable_'.$value->location_id.'_countbool';
                // check countboole table exist 
                if(!$this->db->table_exists($raw_countbool_dashboard_table)){
                    continue;
                }
                $array_arg['resource_id'] = $value->location_id;
                $array_arg['deleted_at'] = '0000-00-00 00:00:00';
                $array_arg['parameter_name'] = 'boolean';
                $tagData = $this->Sitefunction->fetchData('ank_tags', $array_arg);
                // if(!$tagData){
                //     continue;
                // }
                $productionTag = array();
                $analogTag = array();
                // get production tag list 
                $productiveTag = $this->Sitefunction->fetchData('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$value->location_id, 'parameter_name'=>'counter'));
                if($productiveTag) {
                    foreach ($productiveTag as $pkey => $pval) {
                        $rcCheck = $this->db->query("SHOW COLUMNS FROM $raw_countbool_dashboard_table LIKE 'tag".$pval->tag_id."' ");
                        if($rcCheck->num_rows() > 0) {
                            $productionTag[] = $pval->tag_id;
                        }
                    }
                }
                $productiveTagAnalog = $this->Sitefunction->fetchData('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$value->location_id, 'parameter_name'=>'analog'));
                if($productiveTagAnalog) {
                    foreach ($productiveTagAnalog as $akey => $aval) {
                        $rcCheck = $this->db->query("SHOW COLUMNS FROM $raw_countbool_dashboard_table LIKE 'tag".$aval->tag_id."' ");
                        if($rcCheck->num_rows() > 0) {
                            $analogTag[] = $aval->tag_id;
                        }
                    }
                }
                // if(!$productionTag){
                    // continue;
                // }
                $current_date = date('Y-m-d',strtotime("-1 days"));
                $current_hour = date('H');
                $current_dateTimeChk = $current_date.' '.$current_hour.':00:00';

                // 22/05/2023 Nilesh changes
                // $current_dateTimeChk = date('Y-m-d H:00:00',strtotime('-1 hours'));
                // get last updated row 
                $cond = '';
                $condQry = $this->db->query("SELECT created_at FROM $raw_countbool_dashboard_table order by id desc limit 1");
                if($condQry->num_rows() > 0) {
                    $condDate = $condQry->row()->created_at;
                    if(strtotime($condDate) >= strtotime($current_dateTimeChk)){
                        $cond = ' where t1.created_at > "'.$condDate.'" ';
                    }else{
                        $cond = ' where t1.created_at >"'.$current_dateTimeChk.'" ';                                
                    }
                } else {
                    $cond = ' where t1.created_at >"'.$current_dateTimeChk.'" ';                                
                }
                // echo $cond;exit();
                $selectTagList = array();
                $booleantag = '';
                // check tag list 
                foreach ($tagData as $bt_key => $bt_id) {
                    $rbCheck = $this->db->query("SHOW COLUMNS FROM $raw_countbool_dashboard_table LIKE 'tag".$bt_id->tag_id."' ");
                    if($rbCheck->num_rows() > 0) {
                        $selectTagList[] = $bt_id->tag_id;
                    }
                }
                if(!empty($analogTag)){
                    foreach ($analogTag as $ankey => $anvalue) {
                        $ACheck = $this->db->query("SHOW COLUMNS FROM $raw_countbool_dashboard_table LIKE 'tag".$anvalue."' ");
                        if($ACheck->num_rows() > 0) {
                            $selectTagList[] = $anvalue;
                        }
                    }
                }
                if(!empty($selectTagList)){
                    $tot_st = count($selectTagList);
                    $st_index = 1;
                    foreach ($selectTagList as $st_key => $st_tagid) {
                        if(empty($productionTag)){
                            if($st_index < $tot_st){
                                $booleantag .= 't1.tag'.$st_tagid.',';
                            }else{
                                $booleantag .= 't1.tag'.$st_tagid;
                            }
                            $st_index++;
                        }else{
                            $booleantag .= 't1.tag'.$st_tagid.',';
                        }
                    }
                }
                if($booleantag != '' || !empty($productionTag)){
                    $sql = 'SELECT t1.created_at, '.$booleantag;
                }else{
                    $sql = 'SELECT t1.created_at ';
                }
                $j = 1;
                $total_count = count($productionTag);
                foreach ($productionTag as $p_key => $p_tag) {
                    if($j >= $total_count){
                        $sql .= ' case when (tag'.$p_tag.' - (select tag'.$p_tag.' from '.$raw_table.' t2 where t2.id = t1.id - 1 limit 1) ) < 0 then 0 else (tag'.$p_tag.' - (select tag'.$p_tag.' FROM '.$raw_table.' t2 where t2.id = t1.id - 1 order by t2.id desc limit 1)) end as tag'.$p_tag;
                        // order by t2.id desc
                    }else{
                        $sql .= ' case when (tag'.$p_tag.' - (select tag'.$p_tag.' from '.$raw_table.' t2 where t2.id = t1.id - 1 limit 1)) < 0 then 0 else (tag'.$p_tag.' - (select tag'.$p_tag.' from '.$raw_table.' t2 where t2.id = t1.id - 1 limit 1)) end as tag'.$p_tag.',';
                        // order by t2.id desc
                    }
                    $j++;  
                }
                if($cond != ''){
                    $sql .= ' from '.$raw_table.' t1 '.$cond.' GROUP BY t1.id order BY t1.id asc limit 1000';
                }else{
                    $sql .= ' from '.$raw_table.' t1 GROUP BY t1.id order BY t1.id asc limit 1000';
                }
                // echo $sql;exit();
                // get row data result from row table 
                $bdata = $this->db->query($sql)->result();
                if(count($bdata) > 0) {
                    // echo "<pre>";print_r($bdata);exit;
                    $this->db->insert_batch($raw_countbool_dashboard_table, $bdata);
                   /* foreach ($bdata as $bkey => $brow) {
                        $created_at = $brow->created_at;
                        $res = $this->db->query("SELECT * FROM ".$raw_countbool_dashboard_table." WHERE created_at = '".$created_at."'");
                        if($res->num_rows() > 0){
                            continue;
                        }else{
                            $this->SitefunctionIot->insertData($raw_countbool_dashboard_table,$brow);
                        }
                    }*/
                    // 
                    // echo "<pre>";print_r($bdata);exit;
                    // insert row data result to count bool
                }

            }
        }
        echo "success.";
    }
    public function rawToCountBoolMachineWise(){
        $resource_id = $this->input->get('resource_id');
        if(empty($resource_id)){
            echo "Resource id required!";
           return false;
        }
        $raw_table = 'plc_floattable_'.$resource_id;
        $raw_dashboard_table = 'plc_floattable_'.$resource_id.'_dashboard';
        $raw_countbool_dashboard_table = 'plc_floattable_'.$resource_id.'_countbool';
        if(!$this->db->table_exists($raw_countbool_dashboard_table)){
            echo "Datatable Not exists ".$raw_countbool_dashboard_table;
            return false;
        }
        $ict_frequency = 1;
        $this->load->model('ThingsConnectModel');
        $get_active_model = $this->ThingsConnectModel->getlocationModel($resource_id);
        $mould_id = $get_active_model->mould_id ?? 0;
        if($mould_id > 0){
            $mould_data = $this->Sitefunction->getIdWiseData("tbl_mould_planning","mould_id",$mould_id);
            if(!empty($mould_data) && !empty($mould_data->ict_frequency)){
                $ict_frequency = $mould_data->ict_frequency ?? 1;
            }
        }
        $array_arg['resource_id'] = $resource_id;
        $array_arg['deleted_at'] = '0000-00-00 00:00:00';
        $array_arg['parameter_name'] = 'boolean';
        $tagData = $this->Sitefunction->fetchData('ank_tags', $array_arg,'tag_id,tag_type');
        $productionTag = array();
        $analogTag = array();
        // get production tag list 
        $productiveTag = $this->Sitefunction->fetchData('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$resource_id, 'parameter_name'=>'counter'),'tag_id,tag_type');
        if(!empty($productiveTag)) {
            foreach ($productiveTag as $pkey => $pval) {
                $rcCheck = $this->db->query("SHOW COLUMNS FROM $raw_countbool_dashboard_table LIKE 'tag".$pval->tag_id."' ");
                if($rcCheck->num_rows() > 0) {
                    $productionTag[] = $pval->tag_id;
                }
            }
        }
        $productiveTagAnalog = $this->Sitefunction->fetchData('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$resource_id, 'parameter_name'=>'analog'),'tag_id,tag_type');
        if($productiveTagAnalog) {
            foreach ($productiveTagAnalog as $akey => $aval) {
                $rcCheck = $this->db->query("SHOW COLUMNS FROM $raw_countbool_dashboard_table LIKE 'tag".$aval->tag_id."' ");
                if($rcCheck->num_rows() > 0) {
                    $analogTag[] = $aval->tag_id;
                }
            }
        }
        $current_dateTimeChk = date('Y-m-d H:00:00',strtotime('-1 hours'));
        // get last updated row 
        $cond = '';
        $condQry = $this->db->query("SELECT created_at FROM $raw_countbool_dashboard_table order by id desc limit 1");
        if($condQry->num_rows() > 0) {
            $condDate = $condQry->row()->created_at;
            // if(strtotime($condDate) >= strtotime($current_dateTimeChk)){
                $cond = ' WHERE t1.created_at > "'.$condDate.'" ';
            // }else{
                // $cond = ' WHERE t1.created_at >"'.$current_dateTimeChk.'" ';                                
            // }
        } else {
            $cond = ' WHERE t1.created_at >"'.$current_dateTimeChk.'" ';                                
        }
        $selectTagList = array();
        $booleantag = '';
        // check tag list 
        foreach ($tagData as $bt_key => $bt_id) {
            $rbCheck = $this->db->query("SHOW COLUMNS FROM $raw_countbool_dashboard_table LIKE 'tag".$bt_id->tag_id."' ");
            if($rbCheck->num_rows() > 0) {
                $selectTagList[] = $bt_id->tag_id;
            }
        }
        if(!empty($analogTag)){
            foreach ($analogTag as $ankey => $anvalue) {
                $ACheck = $this->db->query("SHOW COLUMNS FROM $raw_countbool_dashboard_table LIKE 'tag".$anvalue."' ");
                if($ACheck->num_rows() > 0) {
                    $selectTagList[] = $anvalue;
                }
            }
        }
        if(!empty($selectTagList)){
            $tot_st = count($selectTagList);
            $st_index = 1;
            foreach ($selectTagList as $st_key => $st_tagid) {
                if(empty($productionTag)){
                    if($st_index < $tot_st){
                        $booleantag .= 't1.tag'.$st_tagid.',';
                    }else{
                        $booleantag .= 't1.tag'.$st_tagid;
                    }
                    $st_index++;
                }else{
                    $booleantag .= 't1.tag'.$st_tagid.',';
                }
            }
        }
        if($booleantag != '' || !empty($productionTag)){
            $sql = 'SELECT t1.created_at, '.$booleantag;
        }else{
            $sql = 'SELECT t1.created_at ';
        }
        $j = 1;
        $total_count = count($productionTag);
        foreach ($productionTag as $p_key => $p_tag) {
            if($j >= $total_count){
                $sql .= ' CASE WHEN (tag'.$p_tag.' - (SELECT tag'.$p_tag.' FROM '.$raw_table.' t2 WHERE t2.id = t1.id - '.$ict_frequency.' LIMIT 1) ) < 0 THEN 0 else (tag'.$p_tag.' - (SELECT tag'.$p_tag.' FROM '.$raw_table.' t2 WHERE t2.id = t1.id - '.$ict_frequency.' order by t2.id desc LIMIT 1)) END AS tag'.$p_tag;
                // order by t2.id desc
            }else{
                $sql .= ' CASE WHEN (tag'.$p_tag.' - (SELECT tag'.$p_tag.' FROM '.$raw_table.' t2 WHERE t2.id = t1.id - '.$ict_frequency.' LIMIT 1)) < 0 THEN 0 else (tag'.$p_tag.' - (SELECT tag'.$p_tag.' FROM '.$raw_table.' t2 WHERE t2.id = t1.id - '.$ict_frequency.' LIMIT 1)) END AS tag'.$p_tag.',';
                // order by t2.id desc
            }
            $j++;  
        }
        if($cond != ''){
            $sql .= ' FROM '.$raw_table.' t1 '.$cond.' GROUP BY t1.id ORDER BY t1.id ASC LIMIT 1000';
        }else{
            $sql .= ' FROM '.$raw_table.' t1 GROUP BY t1.id ORDER BY t1.id ASC LIMIT 1000';
        }
        // echo $sql;exit();                
        // get row data result from row table 
        $bdata = $this->db->query($sql)->result();
        if(count($bdata) > 0) {
            // echo "<pre>";print_r($bdata);exit();
            $this->db->insert_batch($raw_countbool_dashboard_table, $bdata);
        }
        echo "success.";
    }
    //iOT Dashboard open url iframe for device 
    // dev:Nilesh Pandit
    public function dashboardiOTiFrame()
    {
        $module_id = $this->input->get("module_id");
        $module_data = $this->Sitefunction->fetchData("modules_url",array("module_id"=>$module_id));
        $data['module_data'] = $module_data;
        $data['module_id'] = $module_id;

        $data['selectedModule'] = $this->Sitefunction->getIdWiseData('modules','module_id',$module_id);
        $data['location_list'] = $this->ModuleModel->getModuleResourceList($module_id);
        $this->load->view('dashboard/dashboardiOTiFrame',$data);
    }
    // send report list company wise
    // dev:Nilesh Pandit
    public function sendReportListToMail(){
        $this->load->model("EmailModel");
        $company_id = $this->input->get('company_id');
        $company_status = $this->SitefunctionIot->get_data_by_id("companies","company_id",$company_id,"email_notification",array(),"","","","row")->email_notification ?? 0;
        // check company email status active or not
        if($company_status == 0){
            echo "Company Email Notification Disabled!";
            return false;
        }
        if(!empty($company_id) && $company_id > 0){
            if($company_id == 9){
                $job_data = $this->Sitefunction->getIdWiseData("tbl_company_jobs","id","1");
                if(!empty($job_data) && $job_data != false && $job_data->job_status == "1")
                {
                    $updateLog = array("job_id"=>1,"created_at"=>CURRENT_DATETIME);
                    $last_log_id = $this->Sitefunction->insertData("tbl_company_job_log",$updateLog);
                    // echo "<pre>";print_r($job_data);exit();
                }else{
                    return false;
                }
            }
            // get company wise user list 
            $reportList = $this->Sitefunction->getIdWiseDataAllData("tbl_module_report_users","company_id",$company_id);
            $users_ids = array();
            if(!empty($reportList)){
                foreach ($reportList as $key => $row) {
                    if($row->users_ids != ''){
                        $users = explode(",", $row->users_ids);
                        foreach ($users as $ukey => $urow) {
                            if(!in_array($urow,$users_ids ) ){
                                $users_ids[] = $urow;
                            }

                        }
                    }
                }
            }
            if(!empty($users_ids)){

                foreach ($users_ids as $ukey => $u_value) {
                     $message.= "<html>".
                            "<head>".
                            "</head>".
                            "<body>".
                            "<table width='100%' border='1px' cellspacing='0px'>".
                            "<tr>".
                             "<th align='center' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>#</th>".
                            "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Report Name</th>".
                            "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Date</th>".
                            "</tr>";
                            // get company wise report list 
                    $userReportList = $this->ModuleModel->getUserReportList($u_value); 
                    if(!empty($userReportList)){
                        $i_counter = 0;
                        foreach ($userReportList as $urkey => $ur_row) {
                            $redirect_url = "javascript:void(0)";
                            $url_target = "";
                            if($ur_row->report_type == 'audit_report'){
                                $redirect_url = site_url("admin/formviaform/report/list");
                                $url_target = "_blank";
                            }if($ur_row->report_type == 'form_report'){
                                $redirect_url = site_url("admin/formviaform/report/detailed/forms");
                                $url_target = "_blank";
                            }if($ur_row->report_type == 'machine_audit_report'){
                                $redirect_url = site_url();
                                $url_target = "_blank";
                            }if($ur_row->report_type == 'checksheet_audit_report'){
                                $redirect_url = site_url("admin/formviaform/report/checksheetaudit/list");
                                $url_target = "_blank";
                            }if($ur_row->report_type == 'nc_report'){
                                $redirect_url = site_url("admin/formviaform/report/ncreport/list");
                                $url_target = "_blank";
                            }if($ur_row->report_type == 'scheduling_report'){
                                $redirect_url = site_url("admin/formviaform/report/schedulingreport");
                                $url_target = "_blank";
                            }if($ur_row->report_type == 'task_open_report'){
                                $redirect_url = site_url("admin/dashboard/form_via_form/form/list?type=open_nc");
                                $url_target = "_blank";
                            }if($ur_row->report_type == 'task_closed_report'){
                                $redirect_url = site_url("admin/formviaform/report/machineaudit/list");
                                $url_target = "_blank";
                            }if($ur_row->report_type == 'mtbf_report'){
                                $redirect_url = site_url("admin/formviaform/report/mtbfadvanced");
                                $url_target = "_blank";
                            }if($ur_row->report_type == 'nc_open_report'){
                                $redirect_url = site_url("admin/formviaform/report/ncreport/list?type=nc_open");
                                $url_target = "_blank";
                            }if($ur_row->report_type == 'nc_closed_report'){
                                $redirect_url = site_url("admin/formviaform/report/ncreport/list?type=nc_close");
                                $url_target = "_blank";
                            }if($ur_row->report_type == 'mttr_report'){
                                $redirect_url = site_url("admin/formviaform/report/ncreport/list?type=nc_close");
                                $url_target = "_blank";
                            }if($ur_row->report_type == 'section_performance_report'){
                                $redirect_url = site_url("admin/formviaform/report/sectionperformance");
                                $url_target = "_blank";
                            }if($ur_row->report_type == 'summary_report'){
                                $redirect_url = site_url("admin/formviaform/report/summaryreport");
                                $url_target = "_blank";
                            }if($ur_row->report_type == 'scoring_report'){
                                $redirect_url = site_url("admin/formviaform/report/scoringreport");
                                $url_target = "_blank";
                            }if($ur_row->report_type == 'schedulingStatus_report'){
                                $redirect_url = site_url("admin/formviaform/report/schedulingstatusreport");
                                $url_target = "_blank";
                            }if($ur_row->report_type == 'closuretimeform_report'){
                                $redirect_url = site_url("admin/formviaform/report/closuretime-formreport");
                                $url_target = "_blank";
                            }if($ur_row->report_type == 'closuretimetask_report'){
                                $redirect_url = site_url("admin/formviaform/report/closuretime-taskreport");
                                $url_target = "_blank";
                            }if($ur_row->report_type == 'mtbf_advanced_report'){
                                $redirect_url = site_url("admin/formviaform/report/mtbfadvanced");
                                $url_target = "_blank";
                            }if($ur_row->report_type == 'maintenance_schedule_report'){
                                $redirect_url = site_url("admin/formviaform/report/schedulemaitenance");
                                $url_target = "_blank";
                            }
                            $i_counter++;
                            $message.= "<tr>".
                            "<td align='right' style='padding:5px;'>".$i_counter."</td>".
                            "<td align='right' style='padding:5px;'><a href='".$redirect_url."' target='".$url_target."'>".$ur_row->report_type."</a></td>".
                            "<td align='center' style='padding:5px;'>".date("d M, Y",strtotime($ur_row->created_at))."</td>".
                            "</tr>";
                        }
                    }
                    $message.= "</table>".
                        "</body>".
                        "</html>";
                    $message.= "<br>Thanks";

                    $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$u_value);
                    // check user email notification enable/disabled
                    if($user_data && $user_data->is_email_notification == 1){
                        $res = $this->EmailModel->sendEmail($email, null, $subject, $message,null);
                        if($res)
                        {
                            if($company_id == 9 && isset($last_log_id) && $last_log_id > 0){
                                $statusarray = array("log_status"=>"1");
                                // send mail
                                $this->Sitefunction->updateData("tbl_company_job_log","id",$last_log_id,$statusarray);
                            }
                            echo "Email send successfully";
                        }
                        else
                        {
                            echo "error";
                        }
                    }
                }
            }
        }
        exit();
    }
    // send form_via_form dashboard kpi list  
    // dev:Nilesh Pandit
    public function sendModuleKpiReport(){
        $start_date = date('Y-m-d');
        $end_date = date('Y-m-d');
        $month = '';
        $year = '';
        $company_id = $this->input->get('company_id');
        $company_status = $this->SitefunctionIot->get_data_by_id("companies","company_id",$company_id,"email_notification",array(),"","","","row")->email_notification ?? 0;
        // check company email status
        if($company_status == 0){
            echo "Company Email Notification Disabled!";
            return false;
        }
        // if($company_id == 9){
        //     $job_data = $this->Sitefunction->getIdWiseData("tbl_company_jobs","id","4");
        //     if(!empty($job_data) && $job_data != false && $job_data->job_status == "1")
        //     {
        //         $updateLog = array("job_id"=>4,"created_at"=>CURRENT_DATETIME);
        //         $last_log_id = $this->Sitefunction->insertData("tbl_company_job_log",$updateLog);
        //     }else{
        //         return false;
        //     }
        // }
        // get company wise user list 
        $users = $this->FormViaFormDashboardModel->getUserModule($company_id);
        // echo "<pre>";print_r($users);exit();
        if(!empty($users) && $users != false){
            foreach ($users as $key => $row) {
                $user_uthorization = !empty($row->Authorization) && $row->Authorization != '' ? $row->Authorization : '';
                if(!empty($row->user_modules) && $row->user_modules != '' && $row->is_email_notification == 1){
                    // user wise module check
                    $module_ids = explode(",",$row->user_modules);
                    if(!empty($module_ids)){
                        $subject = "Form Via Form Report List";
                         $message = "<html><head><style>.htmlTable {font-family: Arial, Helvetica, sans-serif;border-collapse: collapse;width: 100%;}.htmlTable td, .htmlTable th {border: 1px solid #ddd;padding: 8px;}.htmlTable tr:nth-child(even){background-color: #f2f2f2;}.htmlTable tr:hover {background-color: #ddd;}.htmlTable th {padding-top: 12px;padding-bottom: 12px;text-align: left;background-color: #04AA6D;color: white;}</style></head><body><div>".
                        "<p>Dear Sir/Ma'am,</p>".
                        "<p>Kindly Find resource wise Reports Below</p>";
                        foreach ($module_ids as $m_key => $m_row) {
                            // get module data
                            $moduleData = $this->Sitefunction->getIdWiseData("modules","module_id",$m_row);
                            // check module dashboard enable or form via form module
                            if(!empty($moduleData) && $moduleData->module_type == 'form_via_form' && $moduleData->module_dashboard_status == '0' && $moduleData->notification_status == '1'){
                                $kpiArray = array();
                               
                                $i_counter = 0;
                                // get module wise label list
                                $labelList = $this->FormViaFormDashboardModel->dashboardLableList(array("module_id"=>$m_row));
                                $url_list  = site_url()."api/v2/formviaform/dashboard/count/list?user_id=".$row->user_id."&module_id=".$m_row."&start_date=".$start_date."&end_date=".$end_date."&month=".$month."&year=".$year;
                                $data_list = $this->Sitefunction->callAPI("GET",$url_list,"",$user_uthorization);
                                if(!empty($labelList) && $labelList != false){
                                    // ganarate kpi data
                                    foreach ($labelList as $l_key => $l_row) {
                                        if($l_row->div_id == 1){
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = !empty($data_list) ? $data_list->total_submission : 0;
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                            if(!empty($data_list->subAuditList)){
                                                foreach ($data_list->subAuditList as $skey => $s_row){
                                                    $i_counter++;
                                                    $subtarget = isset($s_row->target) ? $s_row->target : '';
                                                    $sub_count = !empty($s_row->total_audit) ? $s_row->total_audit : 0;
                                                    $kpiArray[$i_counter]['kpi_label'] = $s_row->div_display_label;
                                                    $kpiArray[$i_counter]['kpi_value'] = $sub_count;
                                                    $kpiArray[$i_counter]['kpi_target'] = $subtarget;
                                                }
                                            }
                                        }else if($l_row->div_id == 2){
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = !empty($data_list) ? $data_list->nc_marked : 0;
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        }else if($l_row->div_id == 3){
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = !empty($data_list) ? $data_list->open_nc : 0;
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        }else if($l_row->div_id == 4){
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = !empty($data_list) ? $data_list->closed_nc : 0;
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        }else if($l_row->div_id == 5){
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = !empty($data_list) ? $data_list->nc_open_lastdays : 0;
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        }else if($l_row->div_id == 6){
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = !empty($data_list) ? $data_list->critical_nc : 0;
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        }else if($l_row->div_id == 7){
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = !empty($data_list) ? $data_list->active_users : 0;
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        }else if($l_row->div_id == 8){
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = !empty($data_list) ? $data_list->approver_user : 0;
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        }else if($l_row->div_id == 9){
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = !empty($data_list) ? $data_list->submission_pending_approval : 0;
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        }else if($l_row->div_id == 10){
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = !empty($data_list) ? $data_list->submission_approved : 0;
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        }else if($l_row->div_id == 11){
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = (!empty($data_list) ? ceil($data_list->mtbfCount/60) : 0);
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        }else if($l_row->div_id == 12){
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = (!empty($data_list) ? ceil($data_list->mttrCount) : 0);
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        }else if($l_row->div_id == 21){
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = (!empty($data_list) && !empty($data_list->mainformSKU->total_sku_main_form) ? ceil($data_list->mainformSKU->total_sku_main_form) : 0);
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        }else if($l_row->div_id == 22){
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = (!empty($data_list) && isset($data_list->subformSKU->total_sku_sub_form) ? ceil($data_list->subformSKU->total_sku_sub_form) : 0);
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        }else if($l_row->div_id == 24){
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = (!empty($data_list) ? ceil($data_list->mttaCount) : 0);
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        }else if($l_row->div_id == 26){
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = (!empty($data_list) ? ceil($data_list->scheduleCount) : 0);
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        }else if($l_row->div_id == 28){
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $month_name = !empty($month) && $month > 0 ? date('F', mktime(0, 0, 0, $month, 10)) : date('F');
                                            $tot_count = $month_name;
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        }else if($l_row->div_id == 29){
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = (!empty($data_list) ? $data_list->openSubForm : 0);
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        }else if($l_row->div_id == 30){
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = !empty($data_list) ? $data_list->group_count : 0;
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        }else if($l_row->div_id == 32){
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = !empty($data_list) ? $data_list->mtbf_avg : 0;
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        }else if($l_row->div_id == 33){
                                            $i_counter++;
                                            $target_val = isset($l_row->target) ? $l_row->target : '';
                                            $tot_count = !empty($data_list) ? $data_list->subnotsubmited : 0;
                                            $kpiArray[$i_counter]['kpi_label'] = $l_row->div_display_label;
                                            $kpiArray[$i_counter]['kpi_value'] = $tot_count;
                                            $kpiArray[$i_counter]['kpi_target'] = $target_val;
                                        }else{

                                            $tot_count = 0;
                                        }
                                    }
                                }
                                // check kpi found or not 
                                if(!empty($kpiArray)){
                                    /*style='margin-left:auto;margin-right:auto;'*/
                                    // $css = ""
                                    $message.= "<br><p><strong>".$moduleData->module_name."</strong></p>".
                                        "<table class='htmlTable' width='50%' border='1px' cellspacing='0px'  >".
                                        "<tr>".
                                         "<th align='center' width='10%' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>S.No</th>".
                                        "<th align='center' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Label </th>".
                                        "<th align='center' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Submission</th>".
                                        "</tr>";
                                        $j_count = 0;
                                        foreach ($kpiArray as $kkey => $kkrow) {
                                            $j_count++;
                                            $message .= "<tr><td width='10%'>".$j_count."</td>".
                                            "<td>".$kkrow['kpi_label']."</td>".
                                            "<td>".$kkrow['kpi_value'].(!empty($kkrow['kpi_target']) ? '/'.$kkrow['kpi_target'] : '')."</td></tr>";
                                        }
                                    $message.= "</table><br>";
                                }
                            }
                        }
                        $message.= "<p>Thanks !</p></div></boday></html>";
                        // if($row->user_id == 1593){
                            // send kpi to mail
                            $res = $this->EmailModel->sendEmail($row->email, null, $subject, $message,null);
                            if($res){
                                // if($company_id == 9 && isset($last_log_id) && $last_log_id > 0){
                                //     $statusarray = array("log_status"=>"1");
                                //     $this->Sitefunction->updateData("tbl_company_job_log","id",$last_log_id,$statusarray);
                                // }
                                echo "Email send successfully<br>";
                            }else{
                                echo "error";
                            }
                        // }
                    }
                }
            }
        }
    }
    // IOT report list company wise send to user
    // dev:Nilesh Pandit
    public function sendIOTReportToMail(){
        $company_id = $this->input->get('company_id');
        $reportid = $this->input->get('reportid');
        // check company Status
        $company_status = $this->SitefunctionIot->get_data_by_id("companies","company_id",$company_id,"email_notification",array(),"","","","row")->email_notification ?? 0;
        if($company_status == 0){
            echo "Company Email Notification Disabled!";
            return false;
        }
        $this->addCronLog(6,$company_id);
        // get company user list
        $users = $this->FormViaFormDashboardModel->getUserModule($company_id);
        $whereArray = array("id"=>$company_id,"module_type"=>"audit");
        // get module list 
        $modules = $this->ModuleModel->getModulesFromCompanyIds($whereArray);
        $module_id = 0;
        if(!empty($users) && $users != false && !empty($reportid) && $reportid > 0){
            $subject = "";
            $report_url = "";
            if($company_id == 9){
                $job_data = $this->Sitefunction->getIdWiseData("tbl_company_jobs","id","3");
                if(!empty($job_data) && $job_data != false && $job_data->job_status == "1")
                {
                    $updateLog = array("job_id"=>3,"created_at"=>CURRENT_DATETIME);
                    $last_log_id = $this->Sitefunction->insertData("tbl_company_job_log",$updateLog);
                }else{
                    return false;
                }
            }
            // get report type wise url
            if($reportid == 1){
                $subject = "IOT Performance Report";
                $report_url = site_url('admin/iot/performance/audit/report');
            }else if($reportid == 2){
                $subject = "IOT SPC Report";
                $report_url = site_url('admin/iot/spc/audit/report');
            }else if($reportid == 3){
                $subject = "IOT RAW Report";
                $report_url = site_url('admin/iot/raw/data/report');
            }else if($reportid == 4){
                $subject = "IOT Boolean Report";
                $report_url = site_url('admin/iot/boolean/tag/report');
            }
            foreach ($users as $key => $row) {
                // get user module assign list
                $user_modules = !empty($row->user_modules) ? explode(",",$row->user_modules) : array();
                $user_uthorization = !empty($row->Authorization) && $row->Authorization != '' ? $row->Authorization : '';
                // check user email notificaiton 
                if($row->is_email_notification == 1){
                    $module_notification_status == false;
                    // email content
                    $message = "<html><head><style></style></head><body><div>".
                    "<p>Dear Sir/Ma'am,</p>".
                    "<p>Pls <a href=".site_url()." target='_blank' >Click Here</a> to Login to DFOS First,</p>";
                    // get module wise report url
                    if(!empty($modules)){
                        foreach ($modules as $m_key => $m_row) {
                            if(in_array($m_row->module_id,$user_modules)){
                                // if($m_row->notification_status == '1'){
                                $module_id = $m_row->module_id;
                                $module_notification_status = true;
                                $_url = $report_url."?module_id=".$m_row->module_id;
                                $message .= "<p> <a href=".$_url." target='_blank' > Click Here</a> to See the ".$subject." from ".$m_row->module_name.".</p>";
                                // }
                            }
                        }
                    }
                    $message.= "<p>Thanks!</p></div></boday></html>";
                    // check module assign user list
                    if($module_notification_status == true){
                        // send mail
                        $res = $this->EmailModel->sendEmail($row->email, null, $subject, $message,null);
                        if($res){
                            // add user email log
                            $arg_lg = array("company_id"=>$company_id,"module_id"=>$module_id,"email_id"=>$row->email,"type"=>"production_report_mail","success_flag"=>1);
                            $this->EmailModel->storeEmailLog($arg_lg);
                            if($company_id == 9 && isset($last_log_id) && $last_log_id > 0){
                                $statusarray = array("log_status"=>"1");
                                $this->Sitefunction->updateData("tbl_company_job_log","id",$last_log_id,$statusarray);
                            }
                            echo "Email send successfully<br>";
                        }else{
                            echo "error";
                        }
                    }
                }
            }
        }
    }
    // update company wise job log
    // dev:Nilesh Pandit
    public function sendDynamicCronJobReport(){
        // get all company list assign job 
        $company_list = $this->Sitefunction->getCompanyList();
        if(!empty($company_list) && $company_list != false){
            foreach ($company_list as $key => $row) {
                // get company wise job list 
                $jobList = $this->Sitefunction->getJobListComapnyWise($row->company_id);
                if(!empty($jobList) && $jobList != false){
                    foreach ($jobList as $j_key => $j_row) {
                        $status = file_get_contents($j_row->job_url);
                        $dataArray = array(
                            "job_id"=>$j_row->id,
                            "log_status"=>"1",
                            "created_at"=>CURRENT_DATETIME
                        );
                        // update company job log
                        $this->Sitefunction->insertData("tbl_company_job_log",$dataArray);
                    }
                }
            }
            echo "success";
        }else{
            echo "error, No company selected!";
        }
    }
    // end

    public function whatsupCronTriggerPush()
    {
        $alarmquery = $this->db->query("SELECT * FROM ank_trigger_push_notification WHERE module_id = 421 ORDER BY id DESC LIMIT 0,1");
        $alarmdata = $alarmquery->num_rows() > 0 ? $alarmquery->row() : "";
        
        if(!$alarmdata){
            return;
        }

        $alarm_users = $alarmdata->user_id;

        $user_query = $this->db->query("SELECT firstname,lastname,user_id,mobile_number FROM users WHERE mobile_number IS NOT NULL AND user_id IN (".$alarm_users.")");
        $users = $user_query->num_rows() > 0 ? $user_query->result() : array();

        foreach ($users as $key => $value) {
            if($value->mobile_number){
                $name = $value->firstname." ".$value->lastname;
                $params = array($alarmdata->description);
                $campaignName = "Alarm Update";
                $postfields = array("campaignName"=>$campaignName,"destination"=>$value->mobile_number,"userName"=>$name,"templateParams"=>$params);
                $is_done = $this->Sitefunction->sendWhatsupMessage($postfields);
            }
        }
    }
 
    // Send IOT Report 
    // dev.Nilesh Pandit
    public function autoMailerReportSend(){
        $this->load->library("excel");
        $todate = date('Y-m-d',strtotime("-1 days"));
        // $todate = date('Y-m-d',strtotime("2022-02-21"));
        
        $report_id = $this->input->get('report_id');
        $action_type = $this->input->get('action');
        // report id requried
        if(!$report_id){
            return false;
        }
        // get auto mailer report config id wise 
        $report_data = $this->Sitefunction->getIdWiseData("tbl_auto_mailer_report","id",$report_id);
       
        if(!$report_data){
            return false;
        }
        // check company mail status
        $company_id = $report_data->company_id ?? 0;
        $company_status = $this->SitefunctionIot->get_data_by_id("companies","company_id",$company_id,"email_notification",array(),"","","","row")->email_notification ?? 0;
        if($company_status == 0){
            echo "Company Email Notification Disabled!";
            return false;
        }
        $module_id = $report_data->module_id ?? 0;
        // add corn log company id wise
        $this->addCronLog(5,$company_id);
        // get resource list from report id wise 
        $resource_list = $this->Sitefunction->getIdWiseDataAllData("tbl_auto_mailer_tag","report_id",$report_data->id);
        if(!$resource_list){
            return false;
        }
        // 
        $subject = !empty($report_data->subject_name) ? $report_data->subject_name : 'Performance Report'; 
        $report_type = !empty($report_data->report_type) ? $report_data->report_type : '1'; 
        $body_content = !empty($report_data->body_content) ? $report_data->body_content : ''; 
        $message = "<p>Dear Sir/Ma'am,</p>";
        $message .= $body_content;
        $users_ids = !empty($report_data->user_ids) ? explode(",",$report_data->user_ids) : '';
        $attach = array();
        if(!$users_ids){
            return false;
        }
        // add resource data to iot report 
        foreach ($resource_list as $rkey => $rvalue) {
            $tag_ids = !empty($rvalue->tag_ids) ? explode(",",$rvalue->tag_ids) : '';
            $resource_id = !empty($rvalue->resource_id) ? $rvalue->resource_id : '';
            if(!$tag_ids && !$resource_id){
                continue;
            }
            $resource_data = $this->Sitefunction->getIdWiseData("locations","location_id",$resource_id);
            $location_name = $resource_data ? $resource_data->location_name : '';
            $whereArray = array();
            $select = array();
            $table_columns = array();
            if($report_type == '1' || $report_type == '2'){
                $table_name = "plc_floattable_".$resource_id."_dashboard";
                $whereArray['DATE(shift_date)'] = $todate;
                $select = array("shift_date","shift_hour","limit_count");
                $table_columns = array("Date","Hour","Limit Count");
            }else if($report_type == '3'){
                $whereArray['DATE(start_at)'] = $todate;
                $table_name = "plc_floattable_".$resource_id."_boolean_dashboard";
                $tag_ids = !empty($report_data->tag_ids) ? $report_data->tag_ids : 0;
                // report columns headers 
                $table_columns = array(
                    "Tag Data",
                    "Alias",
                    "Description",
                    "Start Time",
                    "End Time",
                    "Time Span (in minutes)",
                    "Target/Min",
                    "Actual Production",
                    "Efficiency %"
                );
            }else if($report_type == '4'){  
                $select = array("id","created_at");
                $table_columns = array("ID","Date");
                $whereArray['DATE(created_at)'] = $todate;
                $table_name = "plc_floattable_".$resource_id;
            }
            if($report_type == '3'){
                $columns = "tag".$tag_ids;
                $array_arg = array('resource_id'=>$resource_id, 'tag_id'=>$columns, "fromdate"=>date("Y-m-d",strtotime($todate)), "todate"=>date("Y-m-d",strtotime($todate)));
                // get resource wise data 
                $dataList = $this->ComputerVisionModel->resourceBooleanDashboardTableData($array_arg);
                if(!empty($dataList)){
                    // generate report excel
                    $object = new PHPExcel();
                    $object->setActiveSheetIndex(0);
                    $column = 0;
                    foreach($table_columns as $field)
                    {
                        $object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
                        $column++;
                    }

                    $excel_row = 2;
                    // add resource data to excel 
                    foreach($dataList as $row)
                    {
                        $alias = $this->Sitefunction->fetchDataSingleRow('tbl_boolean_tag_alias', array('tag_id'=>$tag_ids, 'actual_value'=>$row->tag_data, 'deleted_at'=>'0000-00-00 00:00:00'));
                        $efficiency_val = 0;
                        if(!empty($row->actual_production) && !empty($alias) && !empty($alias->minutes_target)){
                            $target_d =   ($row->time_span * $alias->minutes_target);
                            if($target_d == 0){
                                $efficiency_val = "-";
                            }else{
                                $efficiency_val = round((($row->actual_production / $target_d) * 100),2);
                            }
                        }
                        $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row->tag_data);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, ($alias ? $alias->alias_value : ''));
                        $object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, ($alias ? $alias->description : ''));
                        $object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $row->start_at);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $row->end_at);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $row->time_span);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, ($alias && $alias->minutes_target != '') ? ($row->time_span * $alias->minutes_target) : 0);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, ($row->actual_production) ? $row->actual_production : 0);
                        $object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $efficiency_val);
                        $excel_row++;
                    }
                    $object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
                    ob_start();
                    $object_writer->save('php://output');
                    $excelOutput = ob_get_contents();
                    ob_end_clean();
                    $attach[$rkey]['file'] = $excelOutput;
                    $attach[$rkey]['filename'] = $location_name.'excel_report';
                }else{
                    echo "No Date Found!<br>";
                }
            }else{
                // get columns list 
                $columnsList = $this->IOTModel->fieldList($table_name);
                $columnsList = is_array($columnsList)?$columnsList:[];
                
                foreach ($tag_ids as $tk => $tv) {
                    $columns = "";
                    if($report_type == '1'){
                        $columns = "tag".$tv;
                    }else if($report_type == '2'){
                        $columns_avg = "tag".$tv."_avg";
                        $columns_min = "tag".$tv."_min";
                        $columns_max = "tag".$tv."_max";
                        if(in_array($columns_avg,$columnsList)){
                            $select[] = $columns_avg;
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$tv);
                            $table_columns[] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? ucfirst($ank_tagsData->tag_type).'_avg' : $columns_avg;
                        }
                        if(in_array($columns_min,$columnsList)){
                            $select[] = $columns_min;
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$tv);
                            $table_columns[] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? ucfirst($ank_tagsData->tag_type).'_min' : $columns_min;
                        }
                        if(in_array($columns_max,$columnsList)){
                            $select[] = $columns_max;
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$tv);
                            $table_columns[] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? ucfirst($ank_tagsData->tag_type).'_max' : $columns_max;
                        }
                    }else if($report_type == '3'){
                        $columns = "tag".$tv;
                    }else if($report_type == '4'){
                        $columns = "tag".$tv;
                    }
                    if(in_array($columns,$columnsList)){
                        $select[] = $columns;
                        $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$tv);
                        $table_columns[] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                    }
                }
                // get columns wise data form the machine 
                $dataArray = $this->ModuleModel->get_data_by_id($table_name,"","",$select,$whereArray);
                if(!empty($table_columns) && !empty($select) && !empty($dataArray)){
                    // add machine data to excel
                    $object = new PHPExcel();
                    $object->setActiveSheetIndex(0);
                    $column = 0;
                    foreach($table_columns as $field)
                    {
                        $object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
                        $column++;
                    }
                    $excel_row = 2;
                    foreach($dataArray as $row)
                    {
                        foreach ($select as $key => $value) {
                            if($value == "shift_hour"){
                                $fromTime = date("H:i", strtotime($row->$value.":00"));
                                $toTime = date("H:i", strtotime(1 + $row->$value.":00"));
                                $object->getActiveSheet()->setCellValueByColumnAndRow($key, $excel_row, $fromTime.' - '.$toTime);
                            }else{
                                $object->getActiveSheet()->setCellValueByColumnAndRow($key, $excel_row, $row->$value);
                            }
                        }
                        $excel_row++;
                    }
                    // send as email
                    $object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
                    ob_start();
                    $object_writer->save('php://output');
                    $excelOutput = ob_get_contents();
                    ob_end_clean();
                    $attach[$rkey]['file'] = $excelOutput;
                    $attach[$rkey]['filename'] = $location_name.'excel_report';
                }else{
                    if(!empty($action_type) && $action_type == 'webview'){
                        $this->session->set_flashdata('error', 'No Data Found!');
                    }else{
                        if(!empty($action_type) && $action_type == 'webview'){
                            $this->session->set_flashdata('error', 'No Data Found!');
                        }else{
                            echo "No Data Found!<br>";
                        }
                    }
                }
            }
        }
        // check attach excel file is not empty
        if(!empty($attach)){
            $emailArray = array();
            // get report user email list 
            foreach ($users_ids as $user_key => $user_v) {
                $users = $this->Sitefunction->getIdWiseData("users","user_id",$user_v);
                if($users->is_email_notification == 1 && !empty($users->email)){
                    $emailArray[] = $users->email;
                }
            }
            if(!empty($emailArray)){
                $useremailList = implode(',',$emailArray);
                // $email = "chandrma.verma@designx.in,nilesh.pandit@designx.in,srijan.srivastava@designx.in";
                // send report or excel file to selected users
                $res = $this->EmailModel->sendMailUsingMultipleFile($useremailList,$subject,$message,$attach);
                if($res){
                    foreach ($emailArray as $key => $email_val) {
                        // add user mail log to log table
                        $arg_lg = array("company_id"=>$company_id,"module_id"=>$module_id,"email_id"=>$email_val,"type"=>"auto_mailer_report","success_flag"=>1);
                        $this->EmailModel->storeEmailLog($arg_lg);
                    }
                    if(!empty($action_type) && $action_type == 'webview'){
                        $this->session->set_flashdata('success', 'Email send successfully.');
                    }else{
                        echo "Email send successfully<br>";
                    }
                }else{
                    if(!empty($action_type) && $action_type == 'webview'){
                        $this->session->set_flashdata('error', 'error '.$res);
                    }else{
                        echo "error ".$res;
                    }
                }
            }
        }
        if(!empty($action_type) && $action_type == 'webview'){
            redirect($_SERVER['HTTP_REFERER'],'refresh');
        }
    }

    // send Multi-resource report 
    public function misMultiReportSend(){
        // ini_set('display_errors', '1');
        // error_reporting(E_ALL);
        $this->load->model("ThingsConnectModel");
        $this->load->model("ReportColumnDynamicModel");
        $report_id = $this->input->get('report_id');
        // report id requried
        if(!$report_id){
            return false;
        }
        // get auto mailer report config id wise 
        $report_data = $this->Sitefunction->getIdWiseData("tbl_auto_mailer_report","id",$report_id);
       
        if(!$report_data){
            echo "Report Data Not found!";
            return false;
        }
        $subject = !empty($report_data->subject_name) ? $report_data->subject_name : 'MIS Production Report'; 
        $report_type = !empty($report_data->report_type) ? $report_data->report_type : '5'; 
        $data['body_content'] = !empty($report_data->body_content) ? $report_data->body_content : ''; 
        $users_ids = !empty($report_data->user_ids) ? explode(",",$report_data->user_ids) : '';
        if(!$users_ids){
            echo "User list Not found!";
            return false;
        }
        $locationId = $report_data->location_ids ?? ""; 
        $frequency_type = $report_data->frequency_type ?? 'daily';
        if($frequency_type == 'weekly'){
            $previous_week = strtotime("-1 week +1 day");

            $start_week = strtotime("last sunday midnight",$previous_week);
            $end_week = strtotime("next saturday",$start_week);

            $fromdate = date("Y-m-d",$start_week);
            $todate = date("Y-m-d",$end_week);
        }else if($frequency_type == 'monthly'){
            $fromdate = date('Y-m-d', strtotime('first day of last month'));
            $todate = date('Y-m-d', strtotime('last day of last month'));

        }else{
            $fromdate = date('Y-m-d',strtotime("-1 days"));
            $todate = date('Y-m-d',strtotime("-1 days"));
        }

        // check company mail status
        $company_id = $report_data->company_id ?? 0;
        $company_status = $this->SitefunctionIot->get_data_by_id("companies","company_id",$company_id,"email_notification",array(),"","","","row")->email_notification ?? 0;
        if($company_status == 0){
            echo "Company Email Notification Disabled!";
            return false;
        }
        $module_id = $report_data->module_id ?? 0;
        $data['module_id'] = $module_id;

        $arg_array = array("module_id"=>$module_id,"company_id"=>$company_id,"locationId"=>$locationId,"fromdate"=>$fromdate,"todate"=>$todate);
        $data["data_array"] = $this->ThingsConnectModel->get_mis_multi_resource($arg_array);
        $message = $this->load->view('things_connect/report/mail_multi_daily_report',$data,TRUE);

        foreach ($users_ids as $user_key => $user_v) {
            $users = $this->Sitefunction->getIdWiseData("users","user_id",$user_v);
            if($users->is_email_notification == 1 && !empty($users->email)){
                $res = $this->EmailModel->sendEmail($users->email, null, $subject, $message,null);
                // $email_test = "nilesh.pandit@designx.in";
                // $res = $this->EmailModel->sendEmail($email_test, null, $subject, $message,null);
                if($res)
                {  
                    // add user mail log to log table
                    $arg_lg = array("company_id"=>$company_id,"module_id"=>$module_id,"email_id"=>$users->email,"type"=>"auto_mailer_report","success_flag"=>1);
                    $this->EmailModel->storeEmailLog($arg_lg);
                    echo "Email send successfully. ".$users->email."<br>";
                }else{
                    echo "error ".$users->email."<br>";
                }
            }else{
                echo "error user email Notification status Disabled! ".$users->email."<br>";
            }
        }
        echo "success";
        exit;
    }
    // NC Report Send to mail
    // Dev. Nilesh Pandit
    public function sendNCReport(){
        $this->load->model('FormViaFormReportModel');
        $this->load->model("ReportColumnDynamicModel");
        $company_id = $this->input->get('company_id');
        // check company mail notification status
        $company_status = $this->SitefunctionIot->get_data_by_id("companies","company_id",$company_id,"email_notification",array(),"","","","row")->email_notification ?? 0;
        if($company_status == 0){
            echo "Company Email Notification Disabled!";
            return false;
        }
        $module_id = $this->input->get('module_id');
        $message = "";
        // module id and company id are requried
        if(!empty($module_id) && !empty($company_id)){
            // get all normal users company wise
            $users = $this->FormViaFormDashboardModel->getUserModule($company_id,"normal");
            if(!empty($users)){
 		        $fromdate = date( "Y-m-d", strtotime( "-1 days" ) );
 		        $todate = date( "Y-m-d", strtotime( "-1 days" ) );
                $data['module_id'] = $module_id;
                // get last days NC report data
                $data['nc_list'] = $this->FormViaFormReportModel->getNCReportNClist(array("company_id"=>$company_id,"module_id"=>$module_id,"fromdate"=>$fromdate,"todate"=>$todate));
                // get view file as html 
                $htmlFilter = $this->load->view('form_via_form/report/ncreport/ncreport_list_mail',$data,TRUE);
                // generate mail content
                $message.= "<html><head></head><body><div><p>Dear Sir/Ma'am,</p><p>Kindly Find NC Report Below</p>";
                $message.= $htmlFilter;
                $message.= "</table></div></body></html>";
                $message.= "<br>Thanks";
                $subject = "NC Report";
                $email_arrayList = array();
                foreach ($users as $u_key => $u_val) {
                    $module_list = !empty($u_val->user_modules) ? explode(",",$u_val->user_modules) : array();
                    // check module assign user wise 
                    if(in_array($module_id,$module_list)){
                        // check user email notification status
                        if($u_val->is_email_notification == 1 && !empty($u_val->email)){
                            // send mail
                            $res = $this->EmailModel->newSendEmail($u_val->email,$subject,$message,null);
                            if($res)
                            {
                                echo "Email send successfully ".$u_val->email."<br>";
                            }
                            else
                            {
                                echo "error ".$u_val->email."<br>";
                            }
                        }
                    }
                }
            }
        }
        echo "success.";
        exit();
    }
    public function autoMailerMadicineReportSend(){
        $module_id = $this->input->get('module_id');
        if(!empty($module_id) && $module_id > 0){
            $sql = "select email from users where find_in_set(".$module_id.",user_modules)";
            $users = $this->db->query($sql)->result_array();
            $emails = "";
            if(!empty($users) && count($users) > 0){
                $i = 1;
                foreach ($users as $ukey => $urow) {
                    if(count($users) == $i){
                        $emails .= $urow['email'];
                    }else{
                        $emails .= $urow['email'].',';
                    }
                    $i++;

                }
            }
            if(empty($emails)){
                echo "error! user emails not found.";
                return false;
            }
            $current_date =  date("Y-m-d");
            $month_3 = date("Y-m-d", strtotime("+3 months"));
            $this->db->select('*');
            $this->db->where('deleted_at','0000-00-00 00:00:00');
            $this->db->where('date(expiry_date) BETWEEN "'. $current_date . '" and "'. $month_3 .'"');
            $result_data = $this->db->get('opd_medicines')->result();
            if(empty($result_data)){
                echo "error! no data found.";
                return false;
            }
            foreach($result_data as $key=>$value)
            {
                $medicine_name = $value->medicine_name;
                $medicine_id = $value->medicine_id;
                $expiry_date = $value->expiry_date;
                $days = (strtotime($expiry_date) - strtotime($current_date)) / (60 * 60 * 24);
                // $emails = "ankit.kumar@designx.in,srijan.srivastava@designx.in";
                // $cc_mail = "srijan.srivastava@designx.in";
                $subject = "Reminder for Expiry Date !";
                $message = "Dear Sir, <br><br>Expiry Date is ". date("d-M-Y", strtotime($expiry_date)) ." of the Medicine : ".$medicine_name." <br><br>Only ".$days." Days are left to update medicine Stock. <br><br>
                        Thanks !";
                $res = $this->EmailModel->sendEmail($emails,null,$subject,$message,null);
                if($res){
                    echo "Email Send Successfully.";
                }else{
                    echo "error!";
                }
                
            }
        }else{
            echo "error! module_id required.";
        }
    }
    // row data transform to quarter
    // backup 22/08/2022
   /* public function updateFloattableData(){
        $company_id = $this->input->get("company_id");
        $locationList = $this->IOTModel->getLocationList($company_id);
        if(!empty($locationList) && $locationList != false){
            foreach ($locationList as $key => $lrow) {
                $row_table = "plc_floattable_".$lrow->location_id;
                $dashboard_table = "plc_floattable_".$lrow->location_id."_dashboard";
                $boolean_table = "plc_floattable_".$lrow->location_id."_boolean_dashboard";
                if(!$this->db->table_exists($row_table)){
                    echo $row_table." Not exits in Database!<br>";
                    continue;
                }
                $month = date("m");
                $today = date('Y-m-d');
                $enddate = date('Y-m-d',strtotime('-1 day')); 
                $start_date = date('Y-m-01',strtotime('-3 month'));

                $year = date("Y",strtotime($start_date));
                $temp_month = date("m",strtotime($start_date));
                $current_day = date('d');
                if($month == "04" || $month == "07" || $month == "10" || $month == "01"){
                    if($current_day == '01'){
                        $q_count = "";
                        $where_sql = "";
                        if($month == "04"){
                            $q_count = "q1";
                        }else if($month == "07"){
                            $q_count = "q2";
                        }else if($month == "10"){
                            $q_count = "q3";
                        }else if($month == "01"){
                            $q_count = "q4";
                        }
                        $where_sql .= "  DATE(created_at) between '".$start_date."' AND '".$enddate."' ";
                        $table_name = "plc_floattable_".$lrow->location_id."_".$q_count."_".$year;
                        $result_set = $this->db->where($where_sql)->get($row_table)->result();
                        if (!$this->db->table_exists($table_name) && $q_count != "" && !empty($result_set) && count($result_set) > 0){
                            $sql = "CREATE TABLE ".$table_name." LIKE ".$row_table;
                            $res = $this->db->query($sql);
                            
                            if(!empty($result_set) && count($result_set) > 0){
                                $this->db->insert_batch($table_name, $result_set);
                            }
                            $this->db->where($where_sql);
                            $this->db->delete($row_table);
                            $dataArray = array(
                                "company_id" => $lrow->company_id,
                                "resource_id" => $lrow->location_id,
                                "table_name_row" => $row_table,
                                "table_name_dashboard" => $dashboard_table,
                                "table_name_boolean" => $boolean_table,
                                "table_name_quarter_name" => $table_name,
                                "qtr_year" => $year,
                                "qtr_month" => $temp_month,
                                "qtr_q" => $q_count,
                                "created_at" => CURRENT_DATETIME,
                                "updated_at" => CURRENT_DATETIME,
                            );
                            $this->Sitefunction->insertData("plc_floattable_table_list",$dataArray);
                            echo "<strong>Table created successfully. Table Name => ".$table_name."</strong><br>";
                        }else{
                            if($this->db->table_exists($table_name)){
                                echo "<strong>Already Table exists in Database! Table Name => ".$table_name."</strong><br>";
                            }
                        }
                    }
                }else{
                    echo "Date does not match cron executive timing!<br>";
                }
                
            }
        }
    }*/
    // Transform Row data to quarter table 
    // dev Nilesh Pandit
    public function updateFloattableData(){
        // get list of parameter required
        $company_id = $this->input->get("company_id");
        $resource_id = $this->input->get('resource_id');
        $q_count = $this->input->get("quarter_type");
        $year = $this->input->get("year");
        $this->addCronLog(4,$company_id);
        if(!$q_count || !$company_id){
            echo "quarter type and company required!";
            return false;
        }
        // get location list 
        $sql_q = "SELECT location_id,company_id FROM locations where company_id = ".$company_id." and deleted_at = '0000-00-00 00:00:00' and (compatibility_status = '1' || batch_compatible = '1') ";
        if(!empty($resource_id) && $resource_id > 0){
            $sql_q .= " and location_id = ".$resource_id;
        }
        $res = $this->db->query($sql_q); 
        $locationList = "";
        if($res->num_rows() > 0){
            $locationList = $res->result();   
        }

        if(!empty($locationList) && $locationList != false){
            if(!$year){
                $year = date("Y");
            }
            foreach ($locationList as $key => $lrow) {
                // check location wise table exists 
                $row_table = "plc_floattable_".$lrow->location_id;
                $dashboard_table = "plc_floattable_".$lrow->location_id."_dashboard";
                $boolean_table = "plc_floattable_".$lrow->location_id."_boolean_dashboard";
                $month = "";
                if(!$this->db->table_exists($row_table)){
                    echo $row_table." Not exits in Database!<br>";
                    continue;
                }
                // generate quarter wise date filter 
                if($q_count == "q1"){
                    $enddate = date($year.'-03-31');
                    $start_date = date($year.'-01-01');
                    $month = "01";
                }
                if($q_count == "q2"){
                    $enddate = date($year.'-06-30');
                    $start_date = date($year.'-04-01');
                    $month = "04";
                }
                if($q_count == "q3"){
                    $enddate = date($year.'-09-30');
                    $start_date = date($year.'-07-01');
                    $month = "07";
                }
                if($q_count == "q4"){
                    $enddate = date($year.'-12-31');
                    $start_date = date($year.'-10-01');
                    $month = "10";
                }
                if(!$month && !$enddate && !$start_date){
                    echo "Invalid quarter!<br>";
                    continue;
                }

                $temp_month = date("m",strtotime($start_date));
                // create quarter base dyamic table 
                $table_name = "plc_floattable_".$lrow->location_id."_".$q_count."_".$year;
                // get total count of rows 
                $where_sql = "  DATE(created_at) between '".$start_date."' AND '".$enddate."'";
                $dCheck = $this->db->where($where_sql)->get($row_table);
                $number_row = $dCheck->num_rows() ?? 0;
                $icount = ceil($number_row / 10000);

                if($icount > 0){
                    // delete row form row table if already row transform form quarter table 
                    if(!$this->db->table_exists($table_name)){
                        $sql = "CREATE TABLE ".$table_name." LIKE ".$row_table;
                        $res = $this->db->query($sql);
                    }
                    $this->db->where("id IN (SELECT id FROM ".$table_name." WHERE DATE(created_at) between '".$start_date."' AND '".$enddate."')", NULL, FALSE);
                    $this->db->delete($row_table);

                    for ($i=1; $i <= $icount; $i++) { 
                        // $deleteids = $this->db->select("GROUP_CONCAT(id) AS deletes_ids")->where($where_sql)->order_by('id','ASC')->limit(10000)->get($row_table)->row()->deletes_ids;
                        $wh_not_id = "";
                        if($this->db->table_exists($table_name)){
                            $wh_not_id = " AND id NOT IN(SELECT id FROM ".$table_name.")";
                        }
                        // get 10000 record of every for loop equestion wise
                        $result_set = $this->db->where($where_sql.$wh_not_id)->order_by('id','ASC')->limit(10000)->get($row_table)->result();
                        if (!empty($result_set) && count($result_set) > 0 ){
                            // && !empty($deleteids)
                            // $deleteids = explode(",",$deleteids); 
                            // if(!$this->db->table_exists($table_name)){
                                // $sql = "CREATE TABLE ".$table_name." LIKE ".$row_table;
                                // $res = $this->db->query($sql);
                            // add log table to quarter table data
                            $checkTableList = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list","resource_id",$lrow->location_id,"*",array("company_id"=>$lrow->company_id,"table_name_quarter_name"=>$table_name,"qtr_q"=>$q_count,"table_type"=>"row"));
                            if(!$checkTableList){
                                $dataArray = array(
                                    "company_id" => $lrow->company_id,
                                    "resource_id" => $lrow->location_id,
                                    "table_name_row" => $row_table,
                                    "table_name_dashboard" => $dashboard_table,
                                    "table_name_boolean" => $boolean_table,
                                    "table_name_quarter_name" => $table_name,
                                    "qtr_year" => $year,
                                    "qtr_month" => $temp_month,
                                    "qtr_q" => $q_count,
                                    "created_at" => CURRENT_DATETIME,
                                    "updated_at" => CURRENT_DATETIME,
                                );
                                $this->Sitefunction->insertData("plc_floattable_table_list",$dataArray);
                            }
                                
                                // echo "<strong>Table created successfully. Table Name => ".$table_name."</strong><br>";
                            // }
                            // check list of result found then insert to quarter table 
                            if(!empty($result_set) && count($result_set) > 0){
                                $this->db->insert_batch($table_name, $result_set);
                            }
                            // delete from row table
                            $this->db->where("id IN (SELECT id FROM ".$table_name." WHERE DATE(created_at) between '".$start_date."' AND '".$enddate."')", NULL, FALSE);
                            $this->db->delete($row_table);
                            echo "<strong>data transfer successfully. Table Name => ".$table_name."</strong><br>";
                        }else{
                            echo "<strong>No data found from ".$row_table."</strong><br>";
                        }
                    }
                }else{
                    echo "<strong>No data found from ".$row_table."</strong><br>";
                }
            }
        }else{
            echo "location not found!";
            return false;
        }
    }
    // end
    // count bool data transform to quarter table
    // dev. Nilesh Pandit
    public function countboolToQuarterTransform(){
        // get list fo required parameter 
        $resource_id = $this->input->get('resource_id');
        $company_id = $this->input->get("company_id");
        $q_count = $this->input->get("quarter_type");
        $year = $this->input->get("year");
        $this->addCronLog(3,$company_id);
        if(!$q_count){
            echo "quarter type required!";
            return false;
        }
        // get list of location list company wise
        $sql_q = "SELECT location_id,company_id FROM locations where company_id = ".$company_id." and deleted_at = '0000-00-00 00:00:00' and compatibility_status = '1' ";
        if(!empty($resource_id) && $resource_id > 0){
            $sql_q .= " and location_id = ".$resource_id;
        }
        $res = $this->db->query($sql_q); 
        $locationList = "";
        if($res->num_rows() > 0){
            $locationList = $res->result();   
        }
        // check location list not null
        if(!empty($locationList) && $locationList != false){
            if(!$year){
                $year = date("Y");
            }
            foreach ($locationList as $key => $lrow) {
                // list of location wise active table 
                $row_table = "plc_floattable_".$lrow->location_id;
                $dashboard_table = "plc_floattable_".$lrow->location_id."_dashboard";
                $boolean_table = "plc_floattable_".$lrow->location_id."_boolean_dashboard";
                $month = "";
                $countbool_table = "plc_floattable_".$lrow->location_id."_countbool";

                // check countbool table exists
                if(!$this->db->table_exists($countbool_table)){
                    echo $countbool_table." Not exits in Database!<br>";
                    continue;
                }
                // get quarter wise date
                if($q_count == "q1"){
                    $enddate = date($year.'-03-31');
                    $start_date = date($year.'-01-01');
                    $month = "01";
                }
                if($q_count == "q2"){
                    $enddate = date($year.'-06-30');
                    $start_date = date($year.'-04-01');
                    $month = "04";
                }
                if($q_count == "q3"){
                    $enddate = date($year.'-09-30');
                    $start_date = date($year.'-07-01');
                    $month = "07";
                }
                if($q_count == "q4"){
                    $enddate = date($year.'-12-31');
                    $start_date = date($year.'-10-01');
                    $month = "10";
                }
                if(!$month && !$enddate && !$start_date){
                    echo "Invalid quarter!<br>";
                    continue;
                }
                $temp_month = date("m",strtotime($start_date));
                // get quarter table name dyamic
                $table_name = "plc_floattable_".$lrow->location_id."_processed_".$q_count."_".$year;

                // check total no of records exists in countbool table 
                $where_sql = "  DATE(created_at) between '".$start_date."' AND '".$enddate."'";
                $dCheck = $this->db->where($where_sql)->get($countbool_table);
                $number_row = $dCheck->num_rows() ?? 0;
                $icount = ceil($number_row / 10000);
                
                if($icount > 0){
                    // check if processed table not exists then new create
                    if(!$this->db->table_exists($table_name)){
                        $sql = "CREATE TABLE ".$table_name." LIKE ".$countbool_table;
                        $res = $this->db->query($sql);
                    }
                    // delete from count bool table if already transform to processed table
                    $this->db->where("id IN (SELECT id FROM ".$table_name." WHERE DATE(created_at) between '".$start_date."' AND '".$enddate."')", NULL, FALSE);
                    $this->db->delete($countbool_table);

                    for ($i=1; $i <= $icount; $i++) { 
                        // $deleteids = $this->db->select("GROUP_CONCAT(id) AS deletes_ids")->where($where_sql)->order_by('id','ASC')->limit(10000)->get($countbool_table)->row()->deletes_ids;
                        $wh_not_id = "";
                        if($this->db->table_exists($table_name)){
                            $wh_not_id = " AND id NOT IN(SELECT id FROM ".$table_name.")";
                        }
                        // get countbool data 10000 per loop iteration 
                        $result_set = $this->db->where($where_sql.$wh_not_id)->order_by('id','ASC')->limit(10000)->get($countbool_table)->result();
                        if (!empty($result_set) && count($result_set) > 0){
                            // if(!$this->db->table_exists($table_name)){
                            //     $sql = "CREATE TABLE ".$table_name." LIKE ".$countbool_table;
                            //     $res = $this->db->query($sql);
                            // add processed table log 
                            $checkTableList = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list","resource_id",$lrow->location_id,"*",array("company_id"=>$lrow->company_id,"table_name_quarter_name"=>$table_name,"qtr_q"=>$q_count,"table_type"=>"countbool"));
                            if(!$checkTableList){
                                $dataArray = array(
                                    "company_id" => $lrow->company_id,
                                    "resource_id" => $lrow->location_id,
                                    "table_name_row" => $row_table,
                                    "table_name_dashboard" => $dashboard_table,
                                    "table_name_boolean" => $boolean_table,
                                    "table_name_countbool" => $countbool_table,
                                    "table_name_quarter_name" => $table_name,
                                    "table_type" => 'countbool',
                                    "qtr_year" => $year,
                                    "qtr_month" => $temp_month,
                                    "qtr_q" => $q_count,
                                    "created_at" => CURRENT_DATETIME,
                                    "updated_at" => CURRENT_DATETIME,
                                );
                                $this->Sitefunction->insertData("plc_floattable_table_list",$dataArray);
                            }
                                // echo "<strong>Table created successfully. Table Name => ".$table_name."</strong><br>";
                            // }
                            // check result not null then insert to processed table 
                            if(!empty($result_set) && count($result_set) > 0){
                                $this->db->insert_batch($table_name, $result_set);
                            }
                            // delete from countbool table if transform successfull
                            $this->db->where("id IN (SELECT id FROM ".$table_name." WHERE DATE(created_at) between '".$start_date."' AND '".$enddate."')", NULL, FALSE);
                            $this->db->delete($countbool_table);
                            echo "<strong>data transfer successfully. Table Name => ".$table_name."</strong><br>";
                        }else{
                            echo "<strong>No data found from ".$countbool_table."</strong><br>";
                        }
                    }
                }else{
                    echo "<strong>No data found from ".$countbool_table."</strong><br>";
                }
            }
        }else{
            echo "location not found!";
            return false;
        }
    }
    // @Nilesh@02042024-dyamic data transform company id wise 
    public function countboolToQuarterTable(){
        // get list fo required parameter 
        $resource_id = $this->input->get('resource_id');
        $company_id = $this->input->get("company_id");
        $q_count = $this->input->get("quarter_type");
        $year = $this->input->get("year");
        if(!$company_id) :
            echo "Company Id required!";
            return false;
        endif;
        if(!$q_count){
            $curMonth = date("m", time());
            $curQuarter = ceil($curMonth/3) - 1; //ceil($curMonth/3)
            $q_count = $curQuarter > 0 && $curQuarter <= 3 ? 'q'.$curQuarter : 'q4';
            if($q_count == 'q4' && !$year){
                $year = date("Y",strtotime('-1 years'));
            }
            // echo "quarter type required!";
            // return false;
        }
        if(!$year){
            $year = date("Y");
        }
        // get quarter wise date
        if($q_count == "q1"){
            $enddate = date($year.'-03-31');
            $start_date = date($year.'-01-01');
            $month = "01";
        }
        if($q_count == "q2"){
            $enddate = date($year.'-06-30');
            $start_date = date($year.'-04-01');
            $month = "04";
        }
        if($q_count == "q3"){
            $enddate = date($year.'-09-30');
            $start_date = date($year.'-07-01');
            $month = "07";
        }
        if($q_count == "q4"){
            $enddate = date($year.'-12-31');
            $start_date = date($year.'-10-01');
            $month = "10";
        }
        if(!$month && !$enddate && !$start_date){
            echo "Invalid quarter!<br>";
            return false;
        }

        $today = date('Y-m-d'); // current date 
        // check date can not greter then current date or current quarter 
        if(strtotime($start_date) >= strtotime($today) || strtotime($enddate) >= strtotime($today)){
            echo "Data Transform is not possible for the current quarter or more than the current quarter!";
            return false;
        }
        // get list of location list company wise
        $sql_q = "SELECT location_id,company_id FROM locations where company_id = ".$company_id." and deleted_at = '0000-00-00 00:00:00' and compatibility_status = '1' ";
        if(!empty($resource_id) && $resource_id > 0){
            $sql_q .= " and location_id = ".$resource_id;
        }
        $res = $this->db->query($sql_q); 
        $locationList = $res->num_rows() > 0 ? $res->result() : ""; 
        // check location list not null
        if(!empty($locationList) && $locationList != false){
            foreach ($locationList as $key => $lrow) {
                // list of location wise active table 
                $row_table = "plc_floattable_".$lrow->location_id;
                $dashboard_table = "plc_floattable_".$lrow->location_id."_dashboard";
                $boolean_table = "plc_floattable_".$lrow->location_id."_boolean_dashboard";
                $month = "";
                $countbool_table = "plc_floattable_".$lrow->location_id."_countbool";

                // check countbool table exists
                if(!$this->db->table_exists($countbool_table)){
                    echo $countbool_table." Not exits in Database!<br>";
                    continue;
                }
                
                $temp_month = date("m",strtotime($start_date));
                // get quarter table name dyamic
                $table_name = "plc_floattable_".$lrow->location_id."_processed_".$q_count."_".$year;

                // check total no of records exists in countbool table 
                $where_sql = "  DATE(created_at) BETWEEN '".$start_date."' AND '".$enddate."'";
                $dCheck = $this->db->where($where_sql)->get($countbool_table);
                $number_row = $dCheck->num_rows() ?? 0;
                $icount = ceil($number_row / 10000);
                
                if($icount > 0){
                    // check if processed table not exists then new create
                    if(!$this->db->table_exists($table_name)){
                        $sql = "CREATE TABLE ".$table_name." LIKE ".$countbool_table;
                        $res = $this->db->query($sql);
                    }
                    // delete from count bool table if already transform to processed table
                    $this->db->where("id IN (SELECT id FROM ".$table_name." WHERE DATE(created_at) between '".$start_date."' AND '".$enddate."')", NULL, FALSE);
                    $this->db->delete($countbool_table);

                    for ($i=1; $i <= $icount; $i++) { 
                        // $deleteids = $this->db->select("GROUP_CONCAT(id) AS deletes_ids")->where($where_sql)->order_by('id','ASC')->limit(10000)->get($countbool_table)->row()->deletes_ids;
                        $wh_not_id = "";
                        if($this->db->table_exists($table_name)){
                            $wh_not_id = " AND id NOT IN(SELECT id FROM ".$table_name.")";
                        }
                        // get countbool data 10000 per loop iteration 
                        $result_set = $this->db->where($where_sql.$wh_not_id)->order_by('id','ASC')->limit(10000)->get($countbool_table)->result();
                        if (!empty($result_set) && count($result_set) > 0){
                            // add processed table log 
                            $checkTableList = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list","resource_id",$lrow->location_id,"*",array("company_id"=>$lrow->company_id,"table_name_quarter_name"=>$table_name,"qtr_q"=>$q_count,"table_type"=>"countbool"));
                            if(!$checkTableList){
                                $dataArray = array(
                                    "company_id" => $lrow->company_id,
                                    "resource_id" => $lrow->location_id,
                                    "table_name_row" => $row_table,
                                    "table_name_dashboard" => $dashboard_table,
                                    "table_name_boolean" => $boolean_table,
                                    "table_name_countbool" => $countbool_table,
                                    "table_name_quarter_name" => $table_name,
                                    "table_type" => 'countbool',
                                    "qtr_year" => $year,
                                    "qtr_month" => $temp_month,
                                    "qtr_q" => $q_count,
                                    "created_at" => CURRENT_DATETIME,
                                    "updated_at" => CURRENT_DATETIME,
                                );
                                $this->Sitefunction->insertData("plc_floattable_table_list",$dataArray);
                            }
                            // check result not null then insert to processed table 
                            if(!empty($result_set) && count($result_set) > 0){
                                $this->db->insert_batch($table_name, $result_set);
                            }
                            // delete from countbool table if transform successfull
                            $this->db->where("id IN (SELECT id FROM ".$table_name." WHERE DATE(created_at) between '".$start_date."' AND '".$enddate."')", NULL, FALSE);
                            $this->db->delete($countbool_table);
                            echo "<strong>data transfer successfully. Table Name => ".$table_name."</strong><br>";
                        }else{
                            echo "<strong>No data found from ".$countbool_table."</strong><br>";
                        }
                    }
                }else{
                    echo "<strong>No data found from ".$countbool_table."</strong><br>";
                }
            }
        }else{
            echo "location not found!";
            return false;
        }
    }
    // end
    public function sendSuperDashboard(){
        $company_id = $this->input->get('company_id');
        $company_status = $this->SitefunctionIot->get_data_by_id("companies","company_id",$company_id,"email_notification",array(),"","","","row")->email_notification ?? 0;
        if($company_status == 0){
            echo "Company Email Notification Disabled!";
            return false;
        }
        $cron_status = false;
        if(!$company_id){
            return false;
        }
        $users = $this->FormViaFormDashboardModel->getUserModule($company_id);
        if(!$users){
            return false;
        }

        // $formdate = date('Y-m-d',strtotime('2021/12/30'));
        $formdate = date('Y-m-d');
        $todate = date('Y-m-d');
        $subject = "Previous Shift Production Report on ".$formdate;

        $shift_data = $this->Sitefunction->getIdWiseDataAllData("tbl_shift","company_id",$company_id);
        $moduleList = $this->IOTModel->getModuleWiseResourceList($company_id,"","module_id");
        if(!$moduleList){
            return false;
        }
        $message = "";
        $background_color = array("#FE66CB","#34278F");
        $message.= "<html><head><style>table {font-family: arial, sans-serif;border-collapse: collapse;width: 100%;}td, th {border: 1px solid #dddddd;text-align: left;padding: 10px;}tr:nth-child(even) {background-color: #dddddd;}</style></head><body><div><p>Dear Sir/Ma'am,</p><p>Kindly Find Production Report Below</p>";
        $shift_active = $this->IOTModel->getShiftTiming($company_id,$formdate);
        foreach ($moduleList as $mkey => $mrow) {
            $shift_total = 0;
            $shift_name = ""; 
            $shiftA_count = 0;
            $shiftB_count = 0;
            $shiftC_count = 0;
            $module_count = 0;
            $undefind_a = 0;
            $undefind_b = 0;
            $undefind_c = 0;
            $undefind_status = false;

            $message .= '<br /><div class="m-portlet__head-title"><span class="m-portlet__head-icon m--hide"><i class="la la-gear"></i></span><h3 class="m-portlet__head-text" style="background: '.$background_color[$mkey].';color: #fff;padding: 12px 6px;margin-bottom: 0px;">'.$mrow->module_name.'</h3></div>';
            $message .= '<table class="table table-striped table-bordered" border="1" style="font-family: arial, sans-serif;border-collapse: collapse;"><thead style="color:#FFF;"  ><tr><td style="background:#4473C5;"><strong>CBU Code</strong></td><td style="background:#538234;text-align: right;" ><strong>A Count</strong></td><td style="background:#C55B11;text-align: right;"><strong>B Count</strong></td><td style="background:#01B0F1;text-align: right;"><strong>C Count</strong></td><td style="background:#FE66CB;text-align: right;"><strong>Day Total</strong></td></tr></thead><tbody>';

            $resourceList = $this->IOTModel->getModuleWiseResourceList($company_id,$mrow->module_id);
            if(!$resourceList){
                continue;
            }
            foreach ($resourceList as $rkey => $rrow) { 
                $today = date('Y-m-d',strtotime($formdate));
                $tablename = "plc_floattable_".$rrow->resource_id;
              
                $fromdate1 = !empty($shift_active[0]) ? $shift_active[0]->start_time : '';
                $todate1 = !empty($shift_active[0]) ? $shift_active[0]->end_time : '';

                $fromdate2 = !empty($shift_active[1]) ? $shift_active[1]->start_time : '';
                $todate2 = !empty($shift_active[1]) ? $shift_active[1]->end_time : '';

                $fromdate3 = !empty($shift_active[2]) ? $shift_active[2]->start_time : '';
                $todate3 = !empty($shift_active[2]) ? $shift_active[2]->end_time : '';

                $resultList = $this->IOTModel->getTagResultSuper($tablename,$rrow->keytagcol,$rrow->valuetagcol,$fromdate1,$todate3);
                if(!$resultList){
                    continue;
                }
                foreach ($resultList as $rkey => $rval) {

                    $cron_status = true;

                    $alias = $this->Sitefunction->fetchDataSingleRow('tbl_boolean_tag_alias', array('tag_id'=>$rrow->key_tag, 'actual_value'=>$rval->key_tag, 'deleted_at'=>'0000-00-00 00:00:00'));

                    $alias_value = !empty($alias) && !empty($alias->alias_value) ? $alias->alias_value : "Undefined";

                    $shift_data1 = $this->IOTModel->getTotalShiftWiseData($tablename,$rrow->keytagcol,$rrow->valuetagcol,$fromdate1,$todate1,$rval->key_tag);

                    $shift_data2 = $this->IOTModel->getTotalShiftWiseData($tablename,$rrow->keytagcol,$rrow->valuetagcol,$fromdate2,$todate2,$rval->key_tag);

                    $shift_data3 = $this->IOTModel->getTotalShiftWiseData($tablename,$rrow->keytagcol,$rrow->valuetagcol,$fromdate3,$todate3,$rval->key_tag);

                    $shift_A = !empty($shift_data1) ? $shift_data1->shift_data : 0;

                    $shift_B = !empty($shift_data2) ? $shift_data2->shift_data : 0;

                    $shift_C = !empty($shift_data3) ? $shift_data3->shift_data : 0;

                    $all_shift_count = $shift_A + $shift_B + $shift_C;
                    $module_count = $module_count + $all_shift_count;

                    $shiftA_count = $shiftA_count + $shift_A;
                    $shiftB_count = $shiftB_count + $shift_B;
                    $shiftC_count = $shiftC_count + $shift_C;
                    if($alias_value == 'Undefined'){
                        $undefind_status = true;
                        $undefind_a = $undefind_a + $shift_A;
                        $undefind_b = $undefind_b + $shift_B;
                        $undefind_c = $undefind_c + $shift_C;
                    }else{
                        $message .= "<tr>";
                        $message .= '<td>'.$alias_value.'</td>';
                        $message .= '<td style="text-align: right;" >'.$shift_A.'</td>';
                        $message .= '<td style="text-align: right;" >'.$shift_B.'</td>';
                        $message .= '<td style="text-align: right;" >'.$shift_C.'</td>';
                        $message .= '<td style="text-align: right;" >'.$all_shift_count.'</td>';
                        $message .= "</tr>";
                    }
                }
            }
            if($undefind_status == true){ 
                $total_all_shift_undefind = $undefind_a + $undefind_b + $undefind_c;
                $message .= "<tr>";
                $message .= '<td>Undefined</td>';
                $message .= '<td style="text-align: right;" >'.$undefind_a.'</td>';
                $message .= '<td style="text-align: right;" >'.$undefind_b.'</td>';
                $message .= '<td style="text-align: right;" >'.$undefind_c.'</td>';
                $message .= '<td style="text-align: right;" >'.$total_all_shift_undefind.'</td>';
                $message .= "</tr>";
            }
            $message .= '<tr style="background: '.$background_color[$mkey].';color: #fff;font-size: 18px;">';

            $message .= '<td><strong>Grand Total:</strong></td>';
            $message .= '<td style="text-align: right;" ><strong>'.$shiftA_count.'</strong></td>';
            $message .= '<td style="text-align: right;" ><strong>'.$shiftB_count.'</strong></td>';
            $message .= '<td style="text-align: right;" ><strong>'.$shiftC_count.'</strong></td>';
            $message .= '<td style="text-align: right;" ><strong>'.$module_count.'</strong></td>';
            $message .= "</tr></tbody></table>";
        }    
        $message.= "</div></body></html>";
        $message.= "<br>Thanks";
        // $subject = "Daily Production Report on ".$formdate;
        // echo $message;exit();

        if(!$cron_status){
            echo "no data found!<br>";
            return false;
        }

        foreach ($users as $u_key => $u_val) {
            if($u_val->is_email_notification == 1 && !empty($u_val->email)){
                $moduleIds = explode(",",$u_val->user_modules);
                if(in_array('511',$moduleIds) || in_array('502',$moduleIds))
                {
                    $res = $this->EmailModel->sendEmail($u_val->email, null, $subject, $message,null);
                    if($res){
                        echo "Email send successfully<br>";
                    }else{
                        echo "error<br>";
                    }
                }
            }
        }

        // $email = "chandrma.verma@designx.in,nilesh.pandit@designx.in"; //
        // $res = $this->EmailModel->sendEmail($email, null, $subject, $message,null);
        // if($res)
        // {
        //     echo "Email send successfully<br>";
        // }
        // else
        // {
        //     echo "error<br>";
        // }
    }

    // Daily cron report
    public function sendSuperDashboardDaily(){
        $company_id = $this->input->get('company_id');
        $company_status = $this->SitefunctionIot->get_data_by_id("companies","company_id",$company_id,"email_notification",array(),"","","","row")->email_notification ?? 0;
        if($company_status == 0){
            echo "Company Email Notification Disabled!";
            return false;
        }
        $cron_status = false;
        if(!$company_id){
            return false;
        }
        $users = $this->FormViaFormDashboardModel->getUserModule($company_id);
        if(!$users){
            return false;
        }

        // $formdate = date('Y-m-d', strtotime('2021/12/30'));
        $formdate = date('Y-m-d', strtotime(' -1 day'));
        $todate = date('Y-m-d', strtotime(' -1 day'));
        $subject = "Daily Production Report on ".$formdate;

        $shift_data = $this->Sitefunction->getIdWiseDataAllData("tbl_shift","company_id",$company_id);
        $moduleList = $this->IOTModel->getModuleWiseResourceList($company_id,"","module_id");
        if(!$moduleList){
            return false;
        }
        $message = "";
        $background_color = array("#FE66CB","#34278F");
        $message.= "<html><head><style>table {font-family: arial, sans-serif;border-collapse: collapse;width: 100%;}td, th {border: 1px solid #dddddd;text-align: left;padding: 10px;}tr:nth-child(even) {background-color: #dddddd;}</style></head><body><div><p>Dear Sir/Ma'am,</p><p>Kindly Find Production Report Below</p>";
        $shift_active = $this->IOTModel->getShiftTiming($company_id,$formdate);
        foreach ($moduleList as $mkey => $mrow) {
            $shift_total = 0;
            $shift_name = ""; 
            $shiftA_count = 0;
            $shiftB_count = 0;
            $shiftC_count = 0;
            $module_count = 0;

            $undefind_a = 0;
            $undefind_b = 0;
            $undefind_c = 0;
            $undefind_status = false;

            $message .= '<br /><div class="m-portlet__head-title"><span class="m-portlet__head-icon m--hide"><i class="la la-gear"></i></span><h3 class="m-portlet__head-text" style="background: '.$background_color[$mkey].';color: #fff;padding: 12px 6px;margin-bottom: 0px;">'.$mrow->module_name.'</h3></div>';
            $message .= '<table class="table table-striped table-bordered" border="1" style="font-family: arial, sans-serif;border-collapse: collapse;"><thead style="color:#FFF;"  ><tr><td style="background:#4473C5;"><strong>CBU Code</strong></td><td style="background:#538234;text-align: right;" ><strong>A Count</strong></td><td style="background:#C55B11;text-align: right;"><strong>B Count</strong></td><td style="background:#01B0F1;text-align: right;"><strong>C Count</strong></td><td style="background:#FE66CB;text-align: right;"><strong>Day Total</strong></td></tr></thead><tbody>';

            $resourceList = $this->IOTModel->getModuleWiseResourceList($company_id,$mrow->module_id);
            if(!$resourceList){
                continue;
            }
            foreach ($resourceList as $rkey => $rrow) { 
                $today = date('Y-m-d',strtotime($formdate));
                $tablename = "plc_floattable_".$rrow->resource_id;
              
                $fromdate1 = !empty($shift_active[0]) ? $shift_active[0]->start_time : '';
                $todate1 = !empty($shift_active[0]) ? $shift_active[0]->end_time : '';

                $fromdate2 = !empty($shift_active[1]) ? $shift_active[1]->start_time : '';
                $todate2 = !empty($shift_active[1]) ? $shift_active[1]->end_time : '';

                $fromdate3 = !empty($shift_active[2]) ? $shift_active[2]->start_time : '';
                $todate3 = !empty($shift_active[2]) ? $shift_active[2]->end_time : '';

                $resultList = $this->IOTModel->getTagResultSuper($tablename,$rrow->keytagcol,$rrow->valuetagcol,$fromdate1,$todate3);
                if(!$resultList){
                    continue;
                }
                foreach ($resultList as $rkey => $rval) {

                    $cron_status = true;

                    $alias = $this->Sitefunction->fetchDataSingleRow('tbl_boolean_tag_alias', array('tag_id'=>$rrow->key_tag, 'actual_value'=>$rval->key_tag, 'deleted_at'=>'0000-00-00 00:00:00'));

                    $alias_value = !empty($alias) && !empty($alias->alias_value) ? $alias->alias_value : "Undefined";

                    $shift_data1 = $this->IOTModel->getTotalShiftWiseData($tablename,$rrow->keytagcol,$rrow->valuetagcol,$fromdate1,$todate1,$rval->key_tag);

                    $shift_data2 = $this->IOTModel->getTotalShiftWiseData($tablename,$rrow->keytagcol,$rrow->valuetagcol,$fromdate2,$todate2,$rval->key_tag);

                    $shift_data3 = $this->IOTModel->getTotalShiftWiseData($tablename,$rrow->keytagcol,$rrow->valuetagcol,$fromdate3,$todate3,$rval->key_tag);

                    $shift_A = !empty($shift_data1) ? $shift_data1->shift_data : 0;

                    $shift_B = !empty($shift_data2) ? $shift_data2->shift_data : 0;

                    $shift_C = !empty($shift_data3) ? $shift_data3->shift_data : 0;

                    $all_shift_count = $shift_A + $shift_B + $shift_C;
                    $module_count = $module_count + $all_shift_count;

                    $shiftA_count = $shiftA_count + $shift_A;
                    $shiftB_count = $shiftB_count + $shift_B;
                    $shiftC_count = $shiftC_count + $shift_C;
                    if($alias_value == 'Undefined'){
                        $undefind_status = true;
                        $undefind_a = $undefind_a + $shift_A;
                        $undefind_b = $undefind_b + $shift_B;
                        $undefind_c = $undefind_c + $shift_C;
                    }else{

                        $message .= "<tr>";
                        $message .= '<td>'.$alias_value.'</td>';
                        $message .= '<td style="text-align: right;" >'.$shift_A.'</td>';
                        $message .= '<td style="text-align: right;" >'.$shift_B.'</td>';
                        $message .= '<td style="text-align: right;" >'.$shift_C.'</td>';
                        $message .= '<td style="text-align: right;" >'.$all_shift_count.'</td>';
                        $message .= "</tr>";
                    }
                        
                }
            }
            if($undefind_status == true){ 
                $total_all_shift_undefind = $undefind_a + $undefind_b + $undefind_c;
                $message .= "<tr>";
                $message .= '<td>Undefined</td>';
                $message .= '<td style="text-align: right;" >'.$undefind_a.'</td>';
                $message .= '<td style="text-align: right;" >'.$undefind_b.'</td>';
                $message .= '<td style="text-align: right;" >'.$undefind_c.'</td>';
                $message .= '<td style="text-align: right;" >'.$total_all_shift_undefind.'</td>';
                $message .= "</tr>";
            }

            $message .= '<tr style="background: '.$background_color[$mkey].';color: #fff;font-size: 18px;">';

            $message .= '<td><strong>Grand Total:</strong></td>';
            $message .= '<td style="text-align: right;" ><strong>'.$shiftA_count.'</strong></td>';
            $message .= '<td style="text-align: right;" ><strong>'.$shiftB_count.'</strong></td>';
            $message .= '<td style="text-align: right;" ><strong>'.$shiftC_count.'</strong></td>';
            $message .= '<td style="text-align: right;" ><strong>'.$module_count.'</strong></td>';
            $message .= "</tr></tbody></table>";
        }    
        $message.= "</div></body></html>";
        $message.= "<br>Thanks";
        // $subject = "Daily Production Report on ".$formdate;
        // echo $message;exit();

        if(!$cron_status){
            echo "no data found!<br>";
            return false;
        }

        foreach ($users as $u_key => $u_val) {
            if($u_val->is_email_notification == 1 && !empty($u_val->email)){
                $moduleIds = explode(",",$u_val->user_modules);
                if(in_array('511',$moduleIds) || in_array('502',$moduleIds))
                {
                    $res = $this->EmailModel->sendEmail($u_val->email, null, $subject, $message,null);
                    if($res){
                        echo "Email send successfully<br>";
                    }else{
                        echo "error<br>";
                    }
                }
            }
        }

        // $email = "chandrma.verma@designx.in,nilesh.pandit@designx.in"; //
        // $res = $this->EmailModel->sendEmail($email, null, $subject, $message,null);
        // if($res)
        // {
        //     echo "Email send successfully<br>";
        // }
        // else
        // {
        //     echo "error<br>";
        // }
    }
    public function superDashboardView(){
        $company_id = $this->input->get('company_id');
        // $cron_type = $this->input->get('cron_type');
        $formdate = $this->input->get('formdate');
        $this->data['formdate'] = $formdate;
        $this->data['todate'] = $formdate;
        $this->data['company_id'] = $company_id;
        $this->data['shift_data'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift","company_id",$company_id);
        $this->data['moduleList'] = $this->IOTModel->getModuleWiseResourceList($company_id,"","module_id");
        $formdate_list = date('Y-m-d',strtotime($formdate));
        $this->data['shift_active'] = $this->IOTModel->getShiftTiming($company_id,$formdate);
        $this->load->view('alarm/shift/shift_dashboard_mailer_report',$this->data);
    }
    /*all company */
    public function sendOfflineMachineReport(){
        $company_id = !empty($this->input->get('company_id')) ? $this->input->get('company_id') : 0;
        $this->addCronLog(18,1);
        $active_status = false;

        // $locationList = $this->IOTModel->getAllLocationList($company_id);
        $condition_array = array("deleted_at"=>"0000-00-00 00:00:00");
        if($company_id > 0){
            $condition_array["company_id"] = $company_id;
        }
        $locationList = $this->SitefunctionIot->get_data_by_id("locations","compatibility_status","1","location_id,location_name",$condition_array);
        // echo $this->db->last_query();
        // echo $company_id;exit();
        if(!$locationList){
            echo "Locations Not found!";
            return false;
        }

        // echo "<pre>";print_r($locationList);exit();

        $data['locationList'] = $locationList; 
        $html_data =  $this->load->view("cronJob/device_offline_data", $data,true);

        $subject = "Device Offline Alert";
        // $testmail = "nilesh.pandit@designx.in"; //chandrma.verma@designx.in,er.chandrama@gmail.com
       /* $res = $this->EmailModel->sendEmailNew($testmail, null, $subject, $html_data,null);
        if($res){
            echo "Email send successfully";
        }else{
            echo "Error sending mail to ";
        }
        exit();*/

        $emails_array = array("sharma.ramendra@designx.in", "tarun.sharma@designx.in", "satish.kumar@designx.in", "nishant.srivastav@designx.in","dinesh.jethmal@designx.in,ashish.sharma@designx.in");
        // nitish.kumar@designx.in,
        // dinesh.jethmal@designx.in

        foreach ($emails_array as $ekey => $erow) {
            $res = $this->EmailModel->sendEmail($erow, null, $subject, $html_data,null);
            if($res){
                $arg_lg = array("company_id"=>0,"module_id"=>0,"email_id"=>$erow,"type"=>"machine_offline_designx","success_flag"=>1);
                $this->EmailModel->storeEmailLog($arg_lg);
                echo "Email send successfully to ".$erow."<br>";
            }else{
                echo "Error sending mail to ".$erow."<br>";
            }
        }
        echo "success";
        exit();
        /*$testmail = "nilesh.pandit@designx.in"; //chandrma.verma@designx.in,er.chandrama@gmail.com
        $res = $this->EmailModel->sendEmailNew($testmail, null, $subject, $html_data,null);
        if($res){
            echo "Email send successfully";
        }else{
            echo "Error sending mail to ";
        }
        exit();*/
        /*$message = '';
        $message .= "<html><head><style>table {font-family: arial, sans-serif;border-collapse: collapse;width: 100%;}td, th {border: 1px solid #dddddd;text-align: left;padding: 10px;}tr:nth-child(even) {background-color: #dddddd;}</style></head><body><div><p>Dear Sir/Ma'am,</p><p>Kindly Find Device Offline Below</p>";

        $message .= "<div style='overflow-x:auto;'><table><thead style='background: rgb(30,62,158) !important;color: white;vertical-align: middle;'><tr>";

        $message .= "<th>Company Name</th>";
        $message .= "<th>Machine Name</th>";
        $message .= "<th>Device Offline Since</th>";
        $message .= "<th>Device Location</th>";
        $message .= "<th>Machine Id</th>";
        $message .= "</tr></thead>";
        $message .= "<tbody>";*/
        
        /*foreach ($locationList as $lkey => $lrow) {

            $resourceStatus = $this->IOTModel->checkResourceStatus($lrow->location_id);

            if($resourceStatus){
                continue;
            }

            $last_seen = $this->IOTModel->checkLastSeenData($lrow->location_id);

            if(!$last_seen){
                continue;
            }

            $active_status = true;

            $company_data = $this->Sitefunction->getIdWiseData("companies","company_id",$lrow->company_id);

            $message .= "<tr>";

            $message .= "<td>".(!empty($company_data) ? $company_data->company_name : '')."</td>";

            $message .= "<td>".(!empty($lrow->location_name) ? $lrow->location_name : '')."</td>";

            $message .= "<td>".(!empty($last_seen->created_at) ? $last_seen->created_at : '')."</td>";

            $message .= "<td>".(!empty($lrow->asset_current_location) ? $lrow->asset_current_location : '')."</td>";

            $message .= "<td>".(!empty($lrow->location_id) ? $lrow->location_id : '')."</td>";

            $message .= "</tr>";
        }*/

        // $message .= '</tbody></table></div><br>Thanks ! <br></div></body></html>';

        // if($active_status == false){
        //     return false;
        // }
        // echo $message;exit();
        
        //$emails_array = array("nilesh.pandit@designx.in","kiran.suthar@designx.in");
        
        
    }

    // specific company wise send
    public function sendOfflineMachineAlert(){
        $company_id = $this->input->get("company_id");
        if(!$company_id){
            echo "Company Id required!";
            return false;
        }
        $this->addCronLog(12,$company_id);
        $active_status = false;
        $corn_status = false;
        $shift_name = "";
        $today = date('Y-m-d');
        $res = $this->db->query("SELECT u.user_id,CONCAT(u.firstname,' ',u.lastname) AS username,u.email,u.is_email_notification FROM users AS u WHERE u.company_id = ".$company_id." AND u.is_email_notification = 1 AND u.deleted_at = '0000-00-00 00:00:00' AND u.is_device_offline_alert = 1 ");
        $u_res = $res->num_rows() > 0 ? $res->result() : null;
        // echo $this->db->last_query();
        // echo "<pre>";print_r($u_res);exit();
        if(empty($u_res)){
            echo "Users list not found!";
            return false;
        }
        $locationList = $this->IOTModel->getAllLocationList($company_id);
        if(!$locationList){
            echo "location not found!";
            return false;
        }
        $data['locationList'] = $locationList; 
        $html_data =  $this->load->view("cronJob/device_offline_data", $data,true);
        // echo "<pre>";print_r($html_data);exit();

        $subject = "Device Offline Alert";

        // $emails_array = array("dinesh.jethmal@designx.in", "sharma.ramendra@designx.in", "tarun.sharma@designx.in", "satish.kumar@designx.in", "nishant.srivastav@designx.in");
        // $bcc = "tarun.sharma@designx.in";
        foreach ($u_res as $ekey => $erow) {
            $res = $this->EmailModel->sendEmail($erow->email, null, $subject, $html_data);
            if($res){
                $arg_lg = array("company_id"=>$company_id,"module_id"=>0,"email_id"=>$erow->email,"type"=>"machine_offline_designx","success_flag"=>1);
                $this->EmailModel->storeEmailLog($arg_lg);
                echo "Email send successfully. ".$erow->email."<br>";
            }else{
                echo "Error sending mail to ".$erow->email."<br>";
            }
        }
        echo "success";
        exit();

        // echo "<pre>";print_r($locationList);exit();
        

        // $userlist = $this->SitefunctionIot->get_data_by_id("users","company_id",$company_id,"*",array("user_role"=>"5","deleted_at"=>"0000-00-00 00:00:00"));

        // echo "<pre>";print_r($userlist);exit();
        // $emails_array = array("nilesh.pandit@designx.in","kiran.suthar@designx.in");
        // $useremailnew = "nilesh.pandit@designx.in";
        // er.chandrama@gmail.com,chandrma.verma@designx.in
        // $res = $this->EmailModel->sendEmail($useremailnew, null, $subject, $message);
        // echo $res;exit();

        // $emails_array = array("dinesh.jethmal@designx.in", "sharma.ramendra@designx.in", "tarun.sharma@designx.in", "nishant.srivastav@designx.in", "satish.kumar@designx.in", "nishant.srivastav@designx.in");

       /* $cc_mail = "chandrma.verma@designx.in,nilesh.pandit@designx.in";
        foreach ($u_res as $ekey => $erow) {
            $res = $this->EmailModel->sendEmail($erow->email, null, $subject, $message);
            if($res){
                $arg_lg = array("company_id"=>$company_id,"module_id"=>0,"email_id"=>$erow->email,"type"=>"machine_offline_alert","success_flag"=>1);
                $this->EmailModel->storeEmailLog($arg_lg);
                echo "Email send successfully".$erow->email."<br>";
            }else{
                echo "Error sending mail to ".$erow->email."<br>";
            }
        }*/
    }


    // Cleaning & Disinfection Report week wise 
    // Developer : Nilesh Pandit 
    public function sendWeekReport(){
        // load required model and excel library
        $this->load->model("FormViaFormReportModel");
        $this->load->library("excel");
        $company_id = $this->input->get("company_id");
        if(!$company_id){
            return false;
        }
        $company_status = $this->SitefunctionIot->get_data_by_id("companies","company_id",$company_id,"email_notification",array(),"","","","row")->email_notification ?? 0;
        // check company status
        if($company_status == 0){
            echo "Company Email Notification Disabled!";
            return false;
        }
        $this->addCronLog(15,$company_id);
        // get module list company wise 
        $moduleList = $this->db->select("*")->from("modules")->where("deleted_at","0000-00-00 00:00:00")->where("company_id",$company_id)->where("module_type","form_via_form")->get()->result();
        if(empty($moduleList)){
            return false;
        }
        $subject = "C&D Sanitization Due Reminder -Amli HPC plant";
        $year = date("Y");
        foreach ($moduleList as $key => $module_row) {
            $module_id = $module_row->module_id;
            // get module wise user
            $userList = $this->db->select("user_id,CONCAT(firstname,' ',lastname) as name,email,is_email_notification")->from("users")->where("deleted_at","0000-00-00 00:00:00")->where("(FIND_IN_SET('".$module_id."', user_modules))")->where("company_id",$company_id)->get()->result();
            if(!$userList){
                continue;
            }
            // get week data
            $current_week = $this->weekNumber(date("Y-m-d"));
            // get week dates 
            $weekdates = $this->getStartAndEndDate($current_week,$year);
            // previous week dates
            $previous_weekdates = $this->getStartAndEndDate($current_week-1,$year);
            // get schedule list 
            $array_arg = array("module_id"=>$module_id,"company_id"=>$company_id,"weekdates"=>$weekdates,"previous_weekdates"=>$previous_weekdates,"current_week" => $current_week);
            $schedulelist = $this->FormViaFormReportModel->scheduleWeeklyReport($array_arg);
            if(empty($schedulelist) && $schedulelist == false){
                return false;
            }
            // generate Excel file 

            $object = new PHPExcel();

            $object->setActiveSheetIndex(0);

            $table_columns = array("Wk No", "Wk Start","Wk End","Equipment Description","GMP Freq(In Days)","Previous C&D","Due Date","Latest C&D","Remark","Audited By");

            $column = 0;
            foreach($table_columns as $field)
            {
                $object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
                $column++;
            }
            $excel_row = 2;
            foreach ($schedulelist as $sch_key => $row) {
                $color = "FFFFFF";
                if(!empty($row->font_color) && $row->font_color == 'red'){
                    $color = "FF0000";
                }else if(!empty($row->font_color) && $row->font_color == 'yellow'){
                    $color = "FFFF00";
                }
                if($sch_key == 0){
                    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $current_week);
                    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, date("d M Y",strtotime($weekdates['week_start'])));
                    $object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, date("d M Y",strtotime($weekdates['week_end'])));
                }else{
                    $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, '');
                    $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, '');
                    $object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, '');
                }
                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $row->fvf_main_form_name);
                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $row->gmp_frequency);
                $object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $row->previous_cd ? date("d M Y",strtotime($row->previous_cd)) : "");
                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, date("d M Y",strtotime($row->due_date)));
                if(!empty($row->font_color) && $row->font_color != ''){
                    $column_due = PHPExcel_Cell::stringFromColumnIndex(6);
                    $rowdue = $excel_row;
                    $cells_due = $column_due.$rowdue;
                    $object->getActiveSheet()->getStyle($cells_due)->getFill()->applyFromArray(array(
                       'type' => PHPExcel_Style_Fill::FILL_SOLID,
                       'startcolor' => array(
                            'rgb' => $color
                       )
                    ));
                }
                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $row->latest_cd ? date("d M Y",strtotime($row->latest_cd)) : "");
                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $row->remark);

                if(!empty($row->font_color) && $row->font_color != ''){
                    $column = PHPExcel_Cell::stringFromColumnIndex(8);
                    $rowremart = $excel_row;
                    $cells = $column.$rowremart;
                    $object->getActiveSheet()->getStyle($cells)->getFill()->applyFromArray(array(
                       'type' => PHPExcel_Style_Fill::FILL_SOLID,
                       'startcolor' => array(
                            'rgb' => $color
                       )
                    ));
                }
                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $excel_row, $row->audited_by ? $row->audited_by : '');
                $excel_row++;
            }

            //send as email
            $object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
            ob_start();
            $object_writer->save('php://output');
            $excelOutput = ob_get_contents();

            $attach = $excelOutput;
            ob_end_clean();

            $userEmailList = array();
            foreach ($userList as $ukey => $userRow) {
                if($userRow->is_email_notification == 1 && !empty($userRow->email)){
                    $userEmailList[] = $userRow->email;
                }
            }
            // generate Mail content
            $message = "<p>Hello Team,</p>";
            $message .= "<p>Please find the status of Sanitization activity in attached Report.</p>";
            $message .= "<p>Kindly complete all pending activities.</p>";
            $message .= "<p><br></p>";
            $message .= "<p>Thanks & Regards</p>";
            $message .= "<p>Quality Assurance Dept-Amli HPC Plant</p>";
            if(!empty($userEmailList) && !empty($attach)){
                $useremail_List = implode(',',$userEmailList);
                // $useremailList = "nilesh.pandit@designx.in,chandrma.verma@designx.in";
                // chandrma.verma@designx.in
                // send mail to active users
                $res = $this->EmailModel->sendEmailNew($useremail_List,null,$subject,$message,null,$attach,"excel");
                if($res){
                    foreach ($userEmailList as $key => $uemailvalue) {
                        $arg_lg = array("company_id"=>$company_id,"module_id"=>$module_id,"email_id"=>$uemailvalue,"type"=>"amli_schedule_auto_mailer","success_flag"=>1);
                        $this->EmailModel->storeEmailLog($arg_lg);
                    }
                    echo "Email send successfully<br>";
                }else{   
                    echo "error ".$res."<br>";
                }
            }
        }
        echo "success.";
    }
    // get week Number 
    function weekNumber($date){
        $date = new DateTime($date);
        return $week = $date->format("W");
    }
    // get week start and week end date
    function getStartAndEndDate($week, $year) {
      $dto = new DateTime();
      $dto->setISODate($year, $week);
      $ret['week_start'] = $dto->format('Y-m-d');
      $dto->modify('+6 days');
      $ret['week_end'] = $dto->format('Y-m-d');
      return $ret;
    }
    // get generate excel cell color
    function cellColor($cells,$color){
        global $objPHPExcel;
        $objPHPExcel->getActiveSheet()->getStyle($cells)->getFill()->applyFromArray(array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'startcolor' => array(
                'rgb' => $color
            )
        ));
    }
    public function transferNasikData(){
        $this->addCronLog(13,96);
        $module_id = $this->input->get('module_id');
        $typetype = $this->input->get('graph_type');
        if(!$module_id || $module_id != 489 && $module_id != 659){
            return false;
        }
        if($module_id == 489){
            $tablename1 = "plc_floattable_2065_countbool";
            $tablename2 = "plc_floattable_2066_countbool";
            $tablename3 = "plc_floattable_2067_countbool";
            $tablename4 = "plc_floattable_2068_countbool";
            $tablename5 = "plc_floattable_2069_countbool";

            // $re_id1 = 2065;$re_id2 = 2066;$re_id3 = 2067;$re_id4 = 2068;$re_id5 = 2069;
            $tag_id1 = 992;$tag_id2 = 1000;
            $tag_id3 = 993;$tag_id4 = 1001;
            $tag_id5 = 994;$tag_id6 = 1002;
            $tag_id7 = 995;$tag_id8 = 1003;

            $tag_id9 = 1008;$tag_id10 = 1016;$tag_id11 = 1024;
            $tag_id12 = 1009;$tag_id13 = 1017;$tag_id14 = 1025;
            $tag_id15 = 1010;$tag_id16 = 1018;$tag_id17 = 1026;
            $tag_id18 = 1011;$tag_id19 = 1019;$tag_id20 = 1027;

            // $tag_id21 = 996;$tag_id22 = 1004;$tag_id23 = 1012;$tag_id24 = 1020;$tag_id25 = 1028;
            // $tag_id26 = 997;$tag_id27 = 1005;$tag_id28 = 1013;$tag_id29 = 1021;$tag_id30 = 1029;
        }else{
            $tablename1 = "plc_floattable_2070_countbool";
            $tablename2 = "plc_floattable_2071_countbool";
            $tablename3 = "plc_floattable_2072_countbool";
            $tablename4 = "plc_floattable_2073_countbool";
            $tablename5 = "plc_floattable_2074_countbool";
            // $re_id1 = 2070;$re_id2 = 2071;$re_id3 = 2072;$re_id4 = 2073;$re_id5 = 2074;
            $tag_id1 = 1032;$tag_id2 = 1040;
            $tag_id3 = 1033;$tag_id4 = 1041;
            $tag_id5 = 1034;$tag_id6 = 1042;
            $tag_id7 = 1035;$tag_id8 = 1043;
            
            $tag_id9 = 1048;$tag_id10 = 1056;$tag_id11 = 1064;
            $tag_id12 = 1049;$tag_id13 = 1057;$tag_id14 = 1065;
            $tag_id15 = 1050;$tag_id16 = 1058;$tag_id17 = 1066;
            $tag_id18 = 1051;$tag_id19 = 1059;$tag_id20 = 1067;

            // $tag_id21 = 1036;$tag_id22 = 1044;$tag_id23 = 1052;$tag_id24 = 1060;$tag_id25 = 1068;
            // $tag_id26 = 1037;$tag_id27 = 1045;$tag_id28 = 1053;$tag_id29 = 1061;$tag_id30 = 1069;
        }
        $insert_table = "tbl_analyse_nasik_data";
        $previews_date = date('Y-m-d', strtotime('-1 days'));
        $this->db->where('DATE(created_at) <= ', $previews_date);
        $this->db->where('module_id',$module_id);
        $this->db->delete($insert_table);

        if($typetype == 2){
            $array_arg2 = array("graph_type"=>"2","tablename1"=>$tablename1,"tablename2"=>$tablename2,"tablename3"=>$tablename3,"tablename4"=>$tablename4,"tablename5"=>$tablename5,"tag_id1"=>$tag_id3,"tag_id2"=>$tag_id4,"tag_id3"=>$tag_id12,"tag_id4"=>$tag_id13,"tag_id5"=>$tag_id14,"module_id"=>$module_id);
            // $result2 = $this->transferCountBoolData($array_arg2); 
            $result2 = $this->count_bool_data_result($array_arg2); 
            if(!empty($result2) && count($result2) > 0){
                $this->db->insert_batch($insert_table, $result2);
            }
        }else if($typetype == 3){
            $array_arg3 = array("graph_type"=>"3","tablename1"=>$tablename1,"tablename2"=>$tablename2,"tablename3"=>$tablename3,"tablename4"=>$tablename4,"tablename5"=>$tablename5,"tag_id1"=>$tag_id5,"tag_id2"=>$tag_id6,"tag_id3"=>$tag_id15,"tag_id4"=>$tag_id16,"tag_id5"=>$tag_id17,"module_id"=>$module_id);
            // $result3 = $this->transferCountBoolData($array_arg3); 
            $result3 = $this->count_bool_data_result($array_arg3); 
            // echo $this->db->last_query();exit();
            if(!empty($result3) && count($result3) > 0){
                $this->db->insert_batch($insert_table, $result3);
            }
        }else if($typetype == 4){
            $array_arg4 = array("graph_type"=>"4","tablename1"=>$tablename1,"tablename2"=>$tablename2,"tablename3"=>$tablename3,"tablename4"=>$tablename4,"tablename5"=>$tablename5,"tag_id1"=>$tag_id7,"tag_id2"=>$tag_id8,"tag_id3"=>$tag_id18,"tag_id4"=>$tag_id19,"tag_id5"=>$tag_id20,"module_id"=>$module_id);
            $result4 = $this->count_bool_data_result($array_arg4); 
            // $result4 = $this->transferCountBoolData($array_arg4); 
            if(!empty($result4) && count($result4) > 0){
                $this->db->insert_batch($insert_table, $result4);
            }
        }else{
            $array_arg1 = array("graph_type"=>"1","tablename1"=>$tablename1,"tablename2"=>$tablename2,"tablename3"=>$tablename3,"tablename4"=>$tablename4,"tablename5"=>$tablename5,"tag_id1"=>$tag_id1,"tag_id2"=>$tag_id2,"tag_id3"=>$tag_id9,"tag_id4"=>$tag_id10,"tag_id5"=>$tag_id11,"module_id"=>$module_id);
            $result1 = $this->count_bool_data_result($array_arg1); 
            // $result1 = $this->transferCountBoolData($array_arg1); 
            // echo $this->db->last_query();exit();

            if(!empty($result1) && count($result1) > 0){
                $this->db->insert_batch($insert_table, $result1);
            }
        }
        echo "sucess";
    }
    public function count_bool_data_result($array_arg = array()){
        $cond = '';
        $todate = date('Y-m-d');
        $condQry = $this->db->query("SELECT max(created_at) as created_at FROM tbl_analyse_nasik_data where module_id = ".$array_arg['module_id']." and  graph_type = '".$array_arg['graph_type']."' order by id desc limit 1");
        // echo $this->db->last_query();exit();
        if($condQry->num_rows() > 0) {
            $condDate = $condQry->row()->created_at;
            if($condDate){
                if($condDate){
                    $cond = $condDate;
                }else{
                    $current_date = date('Y-m-d',strtotime(" -1 day"));
                    $current_hour = date('H');
                    $current_dateTimeChk = $current_date.' '.$current_hour.':00:00';
                    $cond = $current_dateTimeChk;  
                }
            }else{
                $current_date = date('Y-m-d',strtotime(" -1 day"));
                $current_hour = date('H');
                $current_dateTimeChk = $current_date.' '.$current_hour.':00:00';
                $cond = $current_dateTimeChk;    
            }
        } else {
            $current_date = date('Y-m-d',strtotime(" -1 day"));
            $current_hour = date('H');
            $current_dateTimeChk = $current_date.' '.$current_hour.':00:00';
            $cond = $current_dateTimeChk;                                
        }
        // echo $cond;exit();
        $sql = $this->db->query("select round(avg(t1.tag".$array_arg['tag_id1']."),2) as tag1,t1.created_at,t1.created_at as updated_at,DATE(created_at) as active_date,hour(t1.created_at) as active_hour,minute(t1.created_at) as active_minute from ".$array_arg['tablename1']." as t1 where date(t1.created_at) = '".$todate."' and t1.created_at > '".$cond."' group by hour(t1.created_at),minute(t1.created_at) order by t1.created_at desc;");
        // echo $this->db->last_query();exit();
        if($sql->num_rows() > 0){
            $result = $sql->result();
            $data_array = array();
            foreach ($result as $key => $row) {
                $active_hour = $row->active_hour ?? 0;
                $active_minute = $row->active_minute ?? 0;
                $active_date = $row->active_date ?? $todate;

                $sql_tag2 = $this->db->query("select round(avg(t2.tag".$array_arg['tag_id2']."),2) as tag2 from ".$array_arg['tablename2']." as t2 where date(t2.created_at) = '".$active_date."' and hour(t2.created_at) = '".$active_hour."' and minute(t2.created_at) = '".$active_minute."' ");
                $tag2 = $sql_tag2->num_rows() > 0 && !empty($sql_tag2->row()->tag2) ? $sql_tag2->row()->tag2 : 0;

                $sql_tag3 = $this->db->query("select round(avg(t3.tag".$array_arg['tag_id3']."),2) as tag3 from ".$array_arg['tablename3']." as t3 where date(t3.created_at) = '".$active_date."' and hour(t3.created_at) = '".$active_hour."' and minute(t3.created_at) = '".$active_minute."'");
                $tag3 = $sql_tag3->num_rows() > 0 && !empty($sql_tag3->row()->tag3) ? $sql_tag3->row()->tag3 : 0;

                $sql_tag4 = $this->db->query("select round(avg(t4.tag".$array_arg['tag_id4']."),2) as tag4 from ".$array_arg['tablename4']." as t4 where date(t4.created_at) = '".$active_date."' and hour(t4.created_at) = '".$active_hour."' and minute(t4.created_at) = '".$active_minute."'");
                $tag4 = $sql_tag4->num_rows() > 0 && !empty($sql_tag4->row()->tag4) ? $sql_tag4->row()->tag4 : 0;

                $sql_tag5 = $this->db->query("select round(avg(t5.tag".$array_arg['tag_id5']."),2) as tag5 from ".$array_arg['tablename5']." as t5 where date(t5.created_at) = '".$active_date."' and hour(t5.created_at) = '".$active_hour."' and minute(t5.created_at) = '".$active_minute."'");
                $tag5 = $sql_tag5->num_rows() > 0 && !empty($sql_tag5->row()->tag5) ? $sql_tag5->row()->tag5 : 0;

                $data_obj = new stdClass();
                $data_obj->module_id = $array_arg['module_id'];
                $data_obj->tag1 = $row->tag1 ?? null;
                $data_obj->tag2 = $tag2;
                $data_obj->tag3 = $tag3;
                $data_obj->tag4 = $tag4;
                $data_obj->tag5 = $tag5;
                $data_obj->graph_type = $array_arg['graph_type'] ?? null;
                $data_obj->created_at = $row->created_at ?? null;
                $data_obj->updated_at = $row->updated_at ?? null;
                $data_array[$key] = $data_obj;
            }
            return $data_array;
        }else{
            return false;
        }
    }
    public function transferCountBoolData($array_arg = array()){
        $cond = '';
        $todate = date('Y-m-d');
        $condQry = $this->db->query("SELECT max(created_at) as created_at FROM tbl_analyse_nasik_data where module_id = ".$array_arg['module_id']." and  graph_type = '".$array_arg['graph_type']."' order by id desc limit 1");
        if($condQry->num_rows() > 0) {
            $condDate = $condQry->row()->created_at;
            if($condDate){
                if($condDate){
                    $cond = $condDate;
                }else{
                    $current_date = date('Y-m-d',strtotime(" -1 day"));
                    $current_hour = date('H');
                    $current_dateTimeChk = $current_date.' '.$current_hour.':00:00';
                    $cond = $current_dateTimeChk;  
                }
            }else{
                $current_date = date('Y-m-d',strtotime(" -1 day"));
                $current_hour = date('H');
                $current_dateTimeChk = $current_date.' '.$current_hour.':00:00';
                $cond = $current_dateTimeChk;  
            }
        } else {
            $current_date = date('Y-m-d',strtotime(" -1 day"));
            $current_hour = date('H');
            $current_dateTimeChk = $current_date.' '.$current_hour.':00:00';
            $cond = $current_dateTimeChk;                                
        }
        $query = "select sum(".$array_arg['module_id'].") as module_id,round(avg(t1.tag".$array_arg['tag_id1']."),2) as tag1,( select round(avg(t2.tag".$array_arg['tag_id2']."),2) as tag2 from ".$array_arg['tablename2']." as t2 where date(t2.created_at) = '".$todate."' and hour(t2.created_at) = hour(t1.created_at) and minute(t2.created_at) = minute(t1.created_at)) as tag2,( select round(avg(t3.tag".$array_arg['tag_id3']."),2) as tag3 from ".$array_arg['tablename3']." as t3 where date(t3.created_at) = '".$todate."' and hour(t3.created_at) = hour(t1.created_at) and minute(t3.created_at) = minute(t1.created_at)) as tag3,( select round(avg(t4.tag".$array_arg['tag_id4']."),2) as tag4 from ".$array_arg['tablename4']." as t4 where date(t4.created_at) = '".$todate."' and hour(t4.created_at) = hour(t1.created_at) and minute(t4.created_at) = minute(t1.created_at)) as tag4,( select round(avg(t5.tag".$array_arg['tag_id5']."),2) as tag5 from ".$array_arg['tablename5']." as t5 where date(t5.created_at) = '".$todate."' and hour(t5.created_at) = hour(t5.created_at) and minute(t5.created_at) = minute(t1.created_at)) as tag5,sum(".$array_arg['graph_type'].") as graph_type,t1.created_at,t1.created_at as updated_at from ".$array_arg['tablename1']." as t1 where date(t1.created_at) = '".$todate."' and t1.created_at > '".$cond."' group by hour(t1.created_at),minute(t1.created_at) order by t1.created_at desc;";
        //  and t1.created_at > DATE_SUB(NOW(), INTERVAL 10 MINUTE)
        // 8 HOUR
        
        // echo $query;exit();
        // 01/08/2022 10:30

        $result = $this->db->query($query);
        if($result->num_rows() > 0){
            return $result->result();
        }else{
            return false;
        }

        // return false;
    }
    public function transferCOPData(){
        $module_id = $this->input->get('module_id');
        if(!$module_id || $module_id != 489 && $module_id != 659){
            return false;
        }
        $insert_table = "tbl_analyse_cop_data";
        $cond = '';
        $todate = date('Y-m-d');
        $previews_date = date('Y-m-d', strtotime('-1 days'));
        $condQry = $this->db->query("SELECT max(created_at) as created_at FROM tbl_analyse_cop_data where module_id = ".$module_id." order by created_at desc limit 1");
        
        if($condQry->num_rows() > 0) {
            $condDate = $condQry->row()->created_at;
            if($condDate){
                if($condDate){
                    $cond = $condDate;
                }else{
                    $current_date = date('Y-m-d',strtotime(" -1 day"));
                    $current_hour = date('H');
                    $current_dateTimeChk = $current_date.' '.$current_hour.':00:00';
                    $cond = $current_dateTimeChk;  
                }
            }else{
                $current_date = date('Y-m-d',strtotime(" -1 day"));
                $current_hour = date('H');
                $current_dateTimeChk = $current_date.' '.$current_hour.':00:00';
                $cond = $current_dateTimeChk;  
            }
        } else {
            $current_date = date('Y-m-d',strtotime(" -1 day"));
            $current_hour = date('H');
            $current_dateTimeChk = $current_date.' '.$current_hour.':00:00';
            $cond = $current_dateTimeChk;                                
        }
        $this->db->where('DATE(created_at) <= ', $previews_date);
        $this->db->where('module_id',$module_id);
        $this->db->delete($insert_table);

        if($module_id == 489){
            $sql = "select q.module_id,q.tag1,(CASE WHEN q.tag1_avg AND q.tag1_avg != 0 is not null THEN 1 ELSE 0 END) as tag1_avg,(CASE WHEN q.tag1_avg is not null AND q.tag1_avg != 0 AND q.tag1 is not null AND q.tag1 != 0 THEN round((q.tag1 + 273) / ((q.commontag + 273) - (q.tag1 + 273)),2) ELSE 0 END) as result1,q.tag2,(CASE WHEN q.tag2_avg is not null AND q.tag2_avg != 0 THEN 1 ELSE 0 END) as tag2_avg,(CASE WHEN q.tag2_avg is not null AND q.tag2_avg != 0 AND q.tag2 is not null AND q.tag2 != 0 THEN round((q.tag2 + 273) / ((q.commontag + 273) - (q.tag2 + 273)),2) ELSE 0 END) as result2,q.tag3,(CASE WHEN q.tag3_avg is not null AND q.tag3_avg != 0 THEN 1 ELSE 0 END) as tag3_avg,(CASE WHEN q.tag3_avg is not null AND q.tag3_avg != 0 AND q.tag3 is not null AND q.tag3 != 0 THEN round((q.tag3 + 273) / ((q.commontag + 273) - (q.tag3 + 273)),2) ELSE 0 END) as result3,q.tag4,(CASE WHEN q.tag4_avg is not null AND q.tag4_avg != 0 THEN 1 ELSE 0 END) as tag4_avg,(CASE WHEN q.tag4_avg is not null AND q.tag4_avg != 0 AND q.tag4 is not null AND q.tag4 != 0 THEN round((q.tag4 + 273) / ((q.commontag + 273) - (q.tag4 + 273)),2) ELSE 0 END) as result4,q.tag5,(CASE WHEN q.tag5_avg is not null AND q.tag5_avg != 0 THEN 1 ELSE 0 END) as tag5_avg,(CASE WHEN q.tag5_avg is not null AND q.tag5_avg != 0 AND q.tag5 is not null AND q.tag5 != 0 THEN round((q.tag5 + 273) / ((q.commontag + 273) - (q.tag5 + 273)),2) ELSE 0 END) as result5,q.commontag,q.created_at from(SELECT sum(".$module_id.") as module_id,avg(t1.tag999) as tag1,avg(t1.tag1618) as tag1_avg,hour(t1.created_at) as hour_time,minute(t1.created_at) as minute_time,t1.created_at,(select avg(tag1509) as commontag from plc_floattable_2093 where date(created_at) = '".$todate."' and hour(created_at) = hour(t1.created_at) and minute(created_at) = minute(t1.created_at)) as commontag,(select avg(tag1007) as total_tag2 from plc_floattable_2066 where date(created_at) = '".$todate."' and hour(created_at) = hour(t1.created_at) and minute(created_at) = minute(t1.created_at)) as tag2,(select avg(tag1619) as avg_tag2 from plc_floattable_2066 where date(created_at) = '".$todate."' and hour(created_at) = hour(t1.created_at) and minute(created_at) = minute(t1.created_at)) as tag2_avg,(select avg(tag1015) as total_tag3 from plc_floattable_2067 where date(created_at) = '".$todate."' and hour(created_at) = hour(t1.created_at) and minute(created_at) = minute(t1.created_at)) as tag3,(select avg(tag1620) as avg_tag3 from plc_floattable_2067 where date(created_at) = '".$todate."' and hour(created_at) = hour(t1.created_at) and minute(created_at) = minute(t1.created_at)) as tag3_avg,(select avg(tag1023) as total_tag4 from plc_floattable_2068 where date(created_at) = '".$todate."' and hour(created_at) = hour(t1.created_at) and minute(created_at) = minute(t1.created_at)) as tag4,(select avg(tag1621) as avg_tag4 from plc_floattable_2068 where date(created_at) = '".$todate."' and hour(created_at) = hour(t1.created_at) and minute(created_at) = minute(t1.created_at)) as tag4_avg,(select avg(tag1031) as total_tag5 from plc_floattable_2069 where date(created_at) = '".$todate."' and hour(created_at) = hour(t1.created_at) and minute(created_at) = minute(t1.created_at)) as tag5,(select avg(tag1030) as avg_tag5 from plc_floattable_2069 where date(created_at) = '".$todate."' and hour(created_at) = hour(t1.created_at) and minute(created_at) = minute(t1.created_at)) as tag5_avg FROM plc_floattable_2065 as t1 where date(t1.created_at) = '".$todate."' and t1.created_at > '".$cond."' group by hour(t1.created_at),minute(t1.created_at) order by t1.created_at asc) as q where q.commontag is not null and q.commontag != 0";
            // and t1.created_at > DATE_SUB(NOW(), INTERVAL 10 MINUTE)
            // echo $sql;exit();
            // 01/08/2022 10:30
            $result = $this->db->query($sql);
            if($result->num_rows() > 0){
                $dataList = $result->result();
                $this->db->insert_batch($insert_table, $dataList);
            }
        }else{
            $sql = "select q.module_id,q.tag1,(CASE WHEN q.tag1_avg AND q.tag1_avg != 0 is not null THEN 1 ELSE 0 END) as tag1_avg,(CASE WHEN q.tag1_avg is not null AND q.tag1_avg != 0 AND q.tag1 is not null AND q.tag1 != 0 THEN round((q.tag1 + 273) / ((q.commontag + 273) - (q.tag1 + 273)),2) ELSE 0 END) as result1,q.tag2,(CASE WHEN q.tag2_avg is not null AND q.tag2_avg != 0 THEN 1 ELSE 0 END) as tag2_avg,(CASE WHEN q.tag2_avg is not null AND q.tag2_avg != 0 AND q.tag2 is not null AND q.tag2 != 0 THEN round((q.tag2 + 273) / ((q.commontag + 273) - (q.tag2 + 273)),2) ELSE 0 END) as result2,q.tag3,(CASE WHEN q.tag3_avg is not null AND q.tag3_avg != 0 THEN 1 ELSE 0 END) as tag3_avg,(CASE WHEN q.tag3_avg is not null AND q.tag3_avg != 0 AND q.tag3 is not null AND q.tag3 != 0 THEN round((q.tag3 + 273) / ((q.commontag + 273) - (q.tag3 + 273)),2) ELSE 0 END) as result3,q.tag4,(CASE WHEN q.tag4_avg is not null AND q.tag4_avg != 0 THEN 1 ELSE 0 END) as tag4_avg,(CASE WHEN q.tag4_avg is not null AND q.tag4_avg != 0 AND q.tag4 is not null AND q.tag4 != 0 THEN round((q.tag4 + 273) / ((q.commontag + 273) - (q.tag4 + 273)),2) ELSE 0 END) as result4,q.tag5,(CASE WHEN q.tag5_avg is not null AND q.tag5_avg != 0 THEN 1 ELSE 0 END) as tag5_avg,(CASE WHEN q.tag5_avg is not null AND q.tag5_avg != 0 AND q.tag5 is not null AND q.tag5 != 0 THEN round((q.tag5 + 273) / ((q.commontag + 273) - (q.tag5 + 273)),2) ELSE 0 END) as result5,q.commontag,q.created_at from(SELECT sum(".$module_id.") as module_id,avg(t1.tag1047) as tag1,avg(t1.tag1046) as tag1_avg,hour(t1.created_at) as hour_time,minute(t1.created_at) as minute_time,t1.created_at,(select avg(tag1509) as commontag from plc_floattable_2093 where date(created_at) = '".$todate."' and hour(created_at) = hour(t1.created_at) and minute(created_at) = minute(t1.created_at)) as commontag,(select avg(tag1063) as total_tag2 from plc_floattable_2073 where date(created_at) = '".$todate."' and hour(created_at) = hour(t1.created_at) and minute(created_at) = minute(t1.created_at)) as tag2,(select avg(tag1062) as avg_tag2 from plc_floattable_2073 where date(created_at) = '".$todate."' and hour(created_at) = hour(t1.created_at) and minute(created_at) = minute(t1.created_at)) as tag2_avg,(select avg(tag1071) as total_tag3 from plc_floattable_2074 where date(created_at) = '".$todate."' and hour(created_at) = hour(t1.created_at) and minute(created_at) = minute(t1.created_at)) as tag3,(select avg(tag1070) as avg_tag3 from plc_floattable_2074 where date(created_at) = '".$todate."' and hour(created_at) = hour(t1.created_at) and minute(created_at) = minute(t1.created_at)) as tag3_avg,(select avg(tag1039) as total_tag4 from plc_floattable_2070 where date(created_at) = '".$todate."' and hour(created_at) = hour(t1.created_at) and minute(created_at) = minute(t1.created_at)) as tag4,(select avg(tag1038) as avg_tag4 from plc_floattable_2070 where date(created_at) = '".$todate."' and hour(created_at) = hour(t1.created_at) and minute(created_at) = minute(t1.created_at)) as tag4_avg,(select avg(tag1055) as total_tag5 from plc_floattable_2072 where date(created_at) = '".$todate."' and hour(created_at) = hour(t1.created_at) and minute(created_at) = minute(t1.created_at)) as tag5,(select avg(tag1054) as avg_tag5 from plc_floattable_2072 where date(created_at) = '".$todate."' and hour(created_at) = hour(t1.created_at) and minute(created_at) = minute(t1.created_at)) as tag5_avg FROM plc_floattable_2071 as t1 where date(t1.created_at) = '".$todate."' and t1.created_at > '".$cond."' group by hour(t1.created_at),minute(t1.created_at) order by t1.created_at asc) as q where q.commontag is not null and q.commontag != 0";
            // and t1.created_at > DATE_SUB(NOW(), INTERVAL 10 MINUTE)
            // echo $sql;
            // 01/08/2022 10:30
            $result = $this->db->query($sql);
            if($result->num_rows() > 0){
                $dataList = $result->result();
                $this->db->insert_batch($insert_table, $dataList);
            }
        }
        echo "success";
    }
    public function cop_data_transfer(){
        $module_id = $this->input->get('module_id');
        if(!$module_id || $module_id != 489 && $module_id != 659){
            return false;
        }
        $insert_table = "tbl_analyse_cop_data";
        $cond = '';
        $todate = date('Y-m-d');
        $previews_date = date('Y-m-d', strtotime('-1 days'));
        $condQry = $this->db->query("SELECT max(created_at) as created_at FROM tbl_analyse_cop_data where module_id = ".$module_id." order by created_at desc limit 1");
        
        if($condQry->num_rows() > 0) {
            $condDate = $condQry->row()->created_at;
            if($condDate){
                if($condDate){
                    $cond = $condDate;
                }else{
                    $current_date = date('Y-m-d',strtotime(" -1 day"));
                    $current_hour = date('H');
                    $current_dateTimeChk = $current_date.' '.$current_hour.':00:00';
                    $cond = $current_dateTimeChk;  
                }
            }else{
                $current_date = date('Y-m-d',strtotime(" -1 day"));
                $current_hour = date('H');
                $current_dateTimeChk = $current_date.' '.$current_hour.':00:00';
                $cond = $current_dateTimeChk;                                
            }
        } else {
            $current_date = date('Y-m-d',strtotime(" -1 day"));
            $current_hour = date('H');
            $current_dateTimeChk = $current_date.' '.$current_hour.':00:00';
            $cond = $current_dateTimeChk;                                
        }
        $this->db->where('DATE(created_at) <= ', $previews_date);
        $this->db->where('module_id',$module_id);
        $this->db->delete($insert_table);

        $sql = "SELECT SUM(489) as module_id,AVG(t1.tag999) AS tag1,AVG(t1.tag1618) AS tag1_avg,hour(t1.created_at) AS hour_time,minute(t1.created_at) AS minute_time,t1.created_at FROM plc_floattable_2065 AS t1 WHERE DATE(t1.created_at) = '".$todate."' AND t1.created_at > '".$cond."' GROUP BY HOUR(t1.created_at),MINUTE(t1.created_at) ORDER BY t1.created_at ASC ";
        // AND t1.created_at > DATE_SUB(NOW(), INTERVAL 10 MINUTE)
        $result = $this->db->query($sql);
        if($result->num_rows() > 0){
            $dataList = $result->result();
            foreach ($dataList as $key => $row) {
                $tag1 = $row->tag1 ?? 0;
                $tag1_avg = !empty($row->tag1_avg) ? 1 : 0;
                $hour_time = $row->hour_time ?? 0;
                $minute_time = $row->minute_time ?? 0;

                unset($dataList[$key]->hour_time);
                unset($dataList[$key]->minute_time);

                $common_sql = "SELECT AVG(tag1509) AS commontag FROM plc_floattable_2093 WHERE DATE(created_at) = '".$todate."' AND HOUR(created_at) = '".$hour_time."' AND MINUTE(created_at) = '".$minute_time."'";
                $common_data = $this->db->query($common_sql);
                $commontag = $common_data->num_rows() > 0 ? $common_data->row()->commontag : 0;

                $tag2_sql = "SELECT AVG(tag1007) AS total_tag2,AVG(tag1619) AS avg_tag2 FROM plc_floattable_2066 WHERE DATE(created_at) = '".$todate."' AND HOUR(created_at) = '".$hour_time."' AND MINUTE(created_at) = '".$minute_time."'";
                $tag2_data = $this->db->query($tag2_sql);
                $tag2 = $tag2_data->num_rows() > 0 && !empty($tag2_data->row()->total_tag2) ? $tag2_data->row()->total_tag2 : 0;
                $tag2_avg = $tag2_data->num_rows() > 0 && !empty($tag2_data->row()->avg_tag2) ? 1 : 0;

                $tag3_sql = "SELECT AVG(tag1015) AS total_tag3,avg(tag1620) as avg_tag3 FROM plc_floattable_2067 WHERE DATE(created_at) = '".$todate."' AND HOUR(created_at) = '".$hour_time."' AND MINUTE(created_at) = '".$minute_time."'";
                $tag3_data = $this->db->query($tag3_sql);
                $tag3 = $tag3_data->num_rows() > 0 && !empty($tag3_data->row()->total_tag3) ? $tag3_data->row()->total_tag3 : 0;
                $tag3_avg = $tag3_data->num_rows() > 0 && !empty($tag3_data->row()->avg_tag3) ? 1 : 0;

                $tag4_sql = "SELECT AVG(tag1023) AS total_tag4,avg(tag1621) as avg_tag4 FROM plc_floattable_2068 WHERE DATE(created_at) = '".$todate."' AND HOUR(created_at) = '".$hour_time."' AND MINUTE(created_at) = '".$minute_time."'";
                $tag4_data = $this->db->query($tag4_sql);
                $tag4 = $tag4_data->num_rows() > 0 && !empty($tag4_data->row()->total_tag4) ? $tag4_data->row()->total_tag4 : 0;
                $tag4_avg = $tag4_data->num_rows() > 0 && !empty($tag4_data->row()->avg_tag4) ? 1 : 0;

                $tag5_sql = "SELECT AVG(tag1031) AS total_tag5,avg(tag1030) as avg_tag5 FROM plc_floattable_2069 WHERE DATE(created_at) = '".$todate."' AND HOUR(created_at) = '".$hour_time."' AND MINUTE(created_at) = '".$minute_time."'";
                $tag5_data = $this->db->query($tag5_sql);
                $tag5 = $tag5_data->num_rows() > 0 && !empty($tag5_data->row()->total_tag5) ? $tag5_data->row()->total_tag5 : 0;
                $tag5_avg = $tag5_data->num_rows() > 0 && !empty($tag5_data->row()->avg_tag5) ? 1 : 0;

                $dataList[$key]->tag1_avg = $tag1_avg;
                if($tag1 && $tag1_avg){
                    $dataList[$key]->result1 = round(($tag1 + 273) / (($commontag + 273) - ($tag1 + 273)),2);
                }else{
                    $dataList[$key]->result1 = 0;
                }

                $dataList[$key]->tag2 = $tag2;
                $dataList[$key]->tag2_avg = $tag2_avg;
                if($tag2 && $tag2_avg){
                    $dataList[$key]->result2 = round(($tag2 + 273) / (($commontag + 273) - ($tag2 + 273)),2);
                }else{
                    $dataList[$key]->result2 = 0;
                }

                $dataList[$key]->tag3 = $tag3;
                $dataList[$key]->tag3_avg = $tag3_avg;
                if($tag3 && $tag3_avg){
                    $dataList[$key]->result3 = round(($tag3 + 273) / (($commontag + 273) - ($tag3 + 273)),2);
                }else{
                    $dataList[$key]->result3 = 0;
                }

                $dataList[$key]->tag4 = $tag4;
                $dataList[$key]->tag4_avg = $tag4_avg;
                if($tag4 && $tag4_avg){
                    $dataList[$key]->result4 = round(($tag4 + 273) / (($commontag + 273) - ($tag4 + 273)),2);
                }else{
                    $dataList[$key]->result4 = 0;
                }

                $dataList[$key]->tag5 = $tag5;
                $dataList[$key]->tag5_avg = $tag5_avg;
                if($tag5 && $tag5_avg){
                    $dataList[$key]->result5 = round(($tag5 + 273) / (($commontag + 273) - ($tag5 + 273)),2);
                }else{
                    $dataList[$key]->result5 = 0;
                }
                $dataList[$key]->commontag = $commontag;
            }
            $this->db->insert_batch($insert_table, $dataList);
            // echo "<pre>";print_r($dataList);exit;
        }
        echo "success";
    }
    // TTAT Report for company id 90 and Module Id 727
    // Developer: Nilesh Pandit
    public function ttatDataReportSend(){
        $this->load->model('TTAT_model');
        $module_id = 727;
        $company_id = 90;
        // check company status 
        $company_status = $this->SitefunctionIot->get_data_by_id("companies","company_id",$company_id,"email_notification",array(),"","","","row")->email_notification ?? 0;
        if($company_status == 0){
            echo "Company Email Notification Disabled!";
            return false;
        }
        // get current to last 7 days date filter 
        $todate = date('Y-m-d');
        $fromdate = date('Y-m-d',strtotime('-7 days'));
        // get user list 
        $userList = $this->db->query("SELECT user_id,CONCAT(firstname,' ',lastname) as name,email,is_email_notification FROM users where company_id = 90 and deleted_at = '0000-00-00 00:00:00' and user_role = 5 and find_in_set('727',user_modules)")->result();

        // get truck data
        $trucks = $this->Sitefunction->fetchData("ttat_trucks",array("deleted_at"=>NULL,"module_id"=>$module_id),"id,name");
        // get truck monitoring data
        $truckmonitoring = $this->TTAT_model->truckMonitoringReportAvgHrs(array("fromdate"=>$fromdate,"todate"=>$todate,"module_id"=>$module_id,"trucks"=>$trucks));     
        // generate email content
        $subject = "Truck Monitoring Report";

        $message = '';

        $message .= "<html><head><style>table {font-family: arial, sans-serif;border-collapse: collapse;width: 100%;}td, th {border: 1px solid #dddddd;text-align: left;padding: 10px;}tr:nth-child(even) {background-color: #dddddd;}</style></head><body><div><p>Dear Sir/Ma'am,</p><p>Kindly Find Truck Monitoring Report</p>";

        $message .= "<div style='overflow-x:auto;'><table><thead style='background: rgb(30,62,158) !important;color: white;vertical-align: middle;'><tr><th style='min-width: 101px;' >Date of range</th>";
        for($i=1;$i<=count($trucks);$i++){
            $message .= "<th>Truck - No of trips</th><th>Average Trip time</th>";
        }
        $message .= "</tr><tr style='background: rgb(30,62,158) !important;color: white;vertical-align: middle;'><td>Dated / Truck</td>";
        foreach($trucks as $truck){
            $message .= "<td>".$truck->name."</td><td>Hrs</td>";
        }
        $message .= " </tr></thead>";
        $avg_trip_ar = array();
        $avg_time_ar = array();
        $message .= "<tbody>";
        foreach($truckmonitoring as $key => $truckmnt){
            $message .= "<tr><td>".date('d-m-Y',strtotime($key))."</td>";
            foreach($truckmnt as $trucktrp){
                if($trucktrp->truck_trips){
                    $avg_trip_ar[$key][$trucktrp->truck_id] = $trucktrp->truck_trips;
                }
                if($trucktrp->truck_trips){
                    $avg_time_ar[$key][$trucktrp->truck_id] = $trucktrp->avgTripHrs;
                }
                $truckTripsAvg = $trucktrp->truck_trips ? $trucktrp->truck_trips : '-';
                $truckTripsHrs = $trucktrp->avgTripHrs ? $trucktrp->avgTripHrs : '-';
                $message .= "<td>".$truckTripsAvg."</td>";
                $message .= "<td>".$truckTripsHrs."</td>";
            }
            $message .= "</tr>";
        }

        $message .= '<tr style="background:#2964E8;color:white;"><td><strong>AVG</strong></td>';
        foreach($trucks as $truck){
            $trip_clm = array_column($avg_trip_ar, $truck->id) ?? array();
            $trip_sum = array_sum($trip_clm);
            $trip_avg = number_format($trip_sum / count($trip_clm),2);

            $time_clm = array_column($avg_time_ar, $truck->id) ?? array();
            $trip_sum = array_sum($time_clm);
            $time_avg = number_format($trip_sum / count($time_clm),2);

            $tripAvgTemp = is_numeric($trip_avg) ? $trip_avg : '';
            $timeAvgTemp = is_numeric($time_avg) ? $time_avg : '';

            $message .= "<td>".$tripAvgTemp."</td>";
            $message .= "<td>".$timeAvgTemp."</td>";
        }
        $message .= '</tr>';

        $message .= '</tbody></table></div></div></body></html>';

        $userEmailList = array();
        foreach ($userList as $ukey => $userRow) {
            if($userRow->is_email_notification == 1 && !empty($userRow->email)){
                $userEmailList[] = $userRow->email;
            }
        }
        // echo $message;exit();
        if(!empty($userEmailList)){
            $useremailList = implode(',',$userEmailList);
            // $useremailList = "nilesh.pandit@designx.in,chandrma.verma@designx.in";
            // send mail 
            $res = $this->EmailModel->sendEmail($useremailList, null, $subject, $message,null);
            if($res){
                echo "Email send successfully<br>";
            }else{   
                echo "error ".$res."<br>";
            }
        }  
        echo "success";      
    }
    public function ttatTripReportSend(){
        // error_reporting(E_ALL);
        // ini_set('display_errors', '1');
        $this->load->model('TTAT_model');
        $module_id = 727;
        $company_id = 90;
        $company_status = $this->SitefunctionIot->get_data_by_id("companies","company_id",$company_id,"email_notification",array(),"","","","row")->email_notification ?? 0;
        if($company_status == 0){
            echo "Company Email Notification Disabled!";
            return false;
        }

        $source_label = $company_id != 84 ? 'HUL' : 'SOURCE';
        $destination_label = $company_id != 84 ? 'SHREEJI' : 'DESTINATION';

        
        $todate = date('Y-m-d');
        $fromdate = date('Y-m-d',strtotime('-6 days'));

        $dateFilter = array("fromdate"=>$fromdate,"todate"=>$todate,"module_id"=>$module_id,"page"=>"report");
        $tripsdata = $this->TTAT_model->getTruckTripDataDashboard($dateFilter);

        // $userList = $this->db->query("SELECT user_id,CONCAT(firstname,' ',lastname) as name,email,is_email_notification FROM users where company_id = 90 and user_role = 5 and find_in_set('727',user_modules)")->result();

        $subject = "Truck Trips Report";
        $message = '';
        $message .= "<html><head><style>table {font-family: arial, sans-serif;border-collapse: collapse;width: 100%;}td, th {border: 1px solid #dddddd;text-align: left;padding: 10px;}tr:nth-child(even) {background-color: #dddddd;}</style></head><body><div><p>Dear Sir/Ma'am,</p><p>Kindly Find Truck Trips Report</p>";
        $message .= "<div style='overflow-x:auto;'><table><thead style='background: rgb(30,62,158) !important;color: white;vertical-align: middle;'><tr>";
        $message .= "<th>SR.NO</th>";
        $message .= "<th>TRUCK</th>";
        $message .= "<th>DATE</th>";
        $message .= "<th>".$source_label." OUT</th>";
        $message .= "<th>".$destination_label." IN</th>";
        $message .= "<th>".$source_label." IN</th>";
        $message .= "<th>TIME TAKEN</th>";
        $message .= "<th> TIME IN ".$destination_label."</th>";
        $message .= "<th> TIME IN ".$source_label."</th>";
        $message .= "</tr></thead>";
        $message .= "<tbody>";
        $i = 0;
        foreach($tripsdata as $key => $value):
            $i++;
            $difftime = "";
            $difftime1 = "";
            $difftime2 = "";
            if($value->source_time && $value->source_return_time){
                $source_time = new DateTime($value->source_time);
                $source_return_time = new DateTime($value->source_return_time);
                
                $diff = $source_return_time->diff($source_time);
                $difftime = $diff->format('%H:%I');
            }
            if($value->destination_time && $value->source_return_time){
                $destination_time = new DateTime($value->destination_time);
                $source_return_time = new DateTime($value->source_return_time);
                $diff = $source_return_time->diff($destination_time);
                $difftime1 = $diff->format('%H:%I');
            }
            if($value->lastHulOut && $value->source_time){
                $lastHulOutTime = new DateTime($value->lastHulOut->created_at);
                $source_time = new DateTime($value->source_time);
                $diff = $source_time->diff($lastHulOutTime);
                $difftime2 = $diff->format('%H:%I');
            }
            $destinationtime = $value->destination_time ? date('H:i',strtotime($value->destination_time)) : '';
            $sourcereturntime = $value->source_return_time ? date('H:i',strtotime($value->source_return_time)) : '';
            $sourcetime = $value->source_time ? date('H:i',strtotime($value->source_time)) : '';
            $message .= "<tr>";
            $message .= "<td>".$i."</td>";
            $message .= "<td>".$value->truck_name."</td>";
            $message .= "<td>".date('d/m/Y',strtotime($value->source_return_time))."</td>";
            $message .= "<td>".$sourcetime."</td>";
            $message .= "<td>".$destinationtime."</td>";
            $message .= "<td>".$sourcereturntime."</td>";
            $message .= "<td>".$difftime."</td>";
            $message .= "<td>".$difftime1."</td>";
            $message .= "<td>".$difftime2."</td>";
            $message .= "</tr>";
        endforeach;
        $message .= '</tbody></table></div></div></body></html>';
        // $userEmailList = array();
        // foreach ($userList as $ukey => $userRow) {
        //     if($userRow->is_email_notification == 1 && !empty($userRow->email)){
        //         $userEmailList[] = $userRow->email;
        //     }
        // }
        $useremailList = "meraman.rathod@unilever.com,dispatch.amli2@unilever.com";
        $cc_mailid = "srijan.srivastava@designx.in";
        if(!empty($userEmailList)){
            // $useremailList = implode(',',$userEmailList);
            // $useremailList = "nilesh.pandit@designx.in,chandrma.verma@designx.in";
            $res = $this->EmailModel->sendEmail($useremailList, null, $subject, $message,$cc_mailid);
            if($res){
                echo "Email send successfully<br>";
            }else{   
                echo "error ".$res."<br>";
            }
        }  
        echo "success";      
    }
    public function momMeetingReport(){
        $this->load->model("MomMeetingReportModel");
        $module_id = $this->input->get("module_id");
        if(!$module_id){
            return false;
        }
        $module_data = $this->Sitefunction->getIdWiseData('modules','module_id',$module_id);
        $company_id = $module_data->company_id ?? 0; 
        $company_status = $this->SitefunctionIot->get_data_by_id("companies","company_id",$company_id,"email_notification",array(),"","","","row")->email_notification ?? 0;
        if($company_status == 0){
            echo "Company Email Notification Disabled!";
            return false;
        }
        $this->addCronLog(17,$company_id);
        $filterYear = date('Y');
        $filterMonth = date('m');
        $meetings = $this->MomMeetingReportModel->getMeetingsWeekly(["year"=>$filterYear,"month"=>$filterMonth,"module_id"=>$module_id]);

        $month_year = $filterYear."-".$filterMonth;
        $month_start_date = date('Y-m-d',strtotime('first day of '.$month_year));
        $month_end_date = date('Y-m-d',strtotime('last day of '.$month_year));
        $weekdates = $this->MomMeetingReportModel->getWeekDates($month_start_date,$month_end_date);

        $userList = $this->db->query("SELECT user_id,CONCAT(firstname,' ',lastname) as name,email,is_email_notification FROM users where  user_role = 5 and find_in_set('".$module_id."',user_modules)")->result();
        // company_id = 90 and
        // echo "<pre>";print_r($userList);exit();

         
        $subject = "MOM Report";

        $message = '';

        $message .= "<html><head><style>table {font-family: arial, sans-serif;border-collapse: collapse;width: 100%;}td, th {border: 1px solid #dddddd;text-align: left;padding: 10px;}</style></head><body><div><p>Dear Sir/Ma'am,</p><p>Kindly Find MOM Report</p>";

        $message .= "<div style='overflow-x:auto;'><table><thead style='background: rgb(255,255,0) !important;vertical-align: middle;'>";
        $message .= "<tr>";
        $message .= "<th colspan='4' style='text-align:center;' ><strong><span style='color:#FF0000;'>".strtoupper(date('jS F Y'))."</span> ".strtoupper(date('l'))." MEETING COMPLIANCE</strong></th>";
        $message .= "<th colspan='5' style='text-align:center;' >DATE</th>";
        $message .= "<th style='background: rgb(146,208,80) !important; border-bottom:0;'>YESTERDAY</th>";
        $message .= "</tr>";
        $message .= "</thead>";
        
        $message .= "<thead>";
        $message .= "<tr>";
        $message .= "<th colspan='4' style='text-align:center;background: rgb(255,255,0) !important;'></th>";
        foreach ($weekdates as $key => $wk_val) {
            $message .= "<th style='text-align:center;background: rgb(255,255,0) !important;'>".date('d',strtotime($wk_val['start']))."</th>";
        }
        $message .= "<th style='background: rgb(146,208,80) !important;'></th>";
        $message .= "</tr>";
        $message .= "</thead>";

        $message .= "<thead style='background: rgb(146,208,80) !important;vertical-align: middle;'><tr>";
        $message .= "<th>SR.NO</th>";
        $message .= "<th>DEPT</th>";
        // $message .= "<th>DIV</th>";
        $message .= "<th>TEAM NAME</th>";
        // $message .= "<th>BATCH NO</th>";
        $message .= "<th>GUIDE</th>";
        for($w=1;$w<=5;$w++){
            $message .= "<th>W".$w."</th>";
        }
        $message .= "<th>COMPLIANCE</th>";

       
        $message .= "</tr></thead>";
        $message .= "<body>";
        $total_scheduled_ar = array(); 
        $total_actual_ar = array();
        $compliance_arr = array();
        foreach($meetings as $key => $mtng){
            $message .= "<tr>";
            $message .= "<td style='background: rgb(146,208,80) !important;'>". ($key + 1) ."</td>";
            $message .= "<td>". $mtng->leader_area."</td>";
            // $message .= "<td>". $mtng->name."</td>";
            $message .= "<td>". $mtng->group_name."</td>";
            // $message .= "<td>". $mtng->project_status."</td>";
            $message .= "<td>". $mtng->group_guide_name."</td>";
            foreach($mtng->weeks_ar as $wkey => $week){
                if($week){
                    $total_scheduled_ar[$wkey][] = 1;
                }
                if($week == 'yes'){
                    $total_actual_ar[$wkey][] = 1;
                }
                if($week == 'yes'){
                    $message .= "<td style='background: rgb(0,176,80) !important;'>".strtoupper($week)."</td>";
                }else{
                    $message .= "<td style='background: rgb(255,0,0) !important;'></td>";
                }
            }
            // if(count($mtng->weeks_ar) == 4 && $wkey == 4) :
            //     $message .= "<th></th>";
            // endif;
            $message .= "<td style='text-align:center;' >".$mtng->compliance."</td>";
            $compliance_arr[] = trim($mtng->compliance, "%");
            $message .= "</tr>";
        }
        $compliance_arr = is_array($compliance_arr) ? array_filter($compliance_arr) : [];

        $message .= "<tr>";
        
        $message .= "<td colspan='3' rowspan='2' style='text-align:center;background: rgb(146,208,80) !important;' ><strong>Total Plant</strong></td>";
        $message .= "<td style='background: rgb(252,252,0) !important;'><strong>Scheduled</strong></td>";
        for($w=1;$w<=5;$w++){
            $total_scheduled = count($total_scheduled_ar[$w]);
            $message .= "<td style='background: rgb(252,252,0) !important;' ><strong>".$total_scheduled."</strong></td>";
        }
        $message .= "<td rowspan='2' style='background: rgb(252,252,0) !important;text-align:center;'><strong>".(array_sum($compliance_arr)/count($compliance_arr))."%</strong></td>";
        $message .= "</tr>";
        $message .= "<tr>";
        $message .= "<td style='background: rgb(252,252,0) !important;'><strong>Actual</strong></td>";
        for($w=1;$w<=5;$w++){
            $total_actual = count($total_actual_ar[$w]);
            $message .= "<td><strong>".$total_actual."</strong></td>";
        }
        $message .= "</tr>";
        $message .= "</body></table>";
        // echo $message;exit;
        $userEmailList = array();
        foreach ($userList as $ukey => $userRow) {
            if($userRow->is_email_notification == 1 && !empty($userRow->email)){
                $userEmailList[] = $userRow->email;
            }
        }
        if(!empty($userEmailList)){
            $useremail_List = implode(',',$userEmailList);
            // $useremailList = "nilesh.pandit@designx.in,chandrma.verma@designx.in";
            $res = $this->EmailModel->sendEmail($useremail_List, null, $subject, $message,null);
            if($res){
                foreach ($userEmailList as $ukey => $email_val) {
                    $arg_lg = array("company_id"=>$company_id,"module_id"=>$module_id,"email_id"=>$email_val,"type"=>"daily_mom_automailer","success_flag"=>1);
                    $this->EmailModel->storeEmailLog($arg_lg);
                }
                echo "Email send successfully<br>";
            }else{   
                echo "error ".$res."<br>";
            }
        }  
        echo "success";      
    }
    /*end report*/

    /* MOM cronjob meetings remainder */
    public function meetingsRemainder(){

        $this->load->model('MomMeetingModel');

        $date = date('Y-m-d');

        $this->db->where("('".$date."' BETWEEN DATE_FORMAT(start_date,'%Y-%m-%d') AND DATE_FORMAT(end_date,'%Y-%m-%d'))");
        $this->db->where("deleted_at",NULL);
        $res = $this->db->get("mom_meetings");
        
        if(!$res->num_rows() > 0){
            return array();
        }
        
        $result = $res->result();

        foreach($result as $value):

            $compare_date = "";
            $is_meeting = 0;

            if($value->frequency == 'daily'){
                $is_meeting = 1;   
            }
            if($value->frequency == 'weekly'){
                $date_week = $this->MomMeetingModel->getWeekMonthDateFromMeetingDate($value->start_date,$date,"WEEK");
                if($date_week['start_date'] == $date){
                    $is_meeting = 1;
                }
            }
            if($value->frequency == 'monthly'){
                $date_week = $this->MomMeetingModel->getWeekMonthDateFromMeetingDate($value->start_date,$date,"MONTH");
                if($date_week['start_date'] == $date){
                    $is_meeting = 1;
                }
            }
            if($value->frequency == 'custom'){
                
                $sql = "SELECT DATEDIFF('".$date."', '".$value->start_date."') as days";
                $res_d = $this->db->query($sql);
                $days_diff = $res_d->row()->days;
                
                $day_count = 0;
                if($value->frequency_days){
                    $day_count = $days_diff % $value->frequency_days;
                }

                if($day_count == 0){
                    $is_meeting = 1;
                }else{
                    if($compare_date){
                        $Timestamp = strtotime($compare_date);
                        $TotalTimeStamp = strtotime('+ '.$value->frequency_days.' days', $Timestamp);
                        $compare_enddate =  date('Y-m-d', $TotalTimeStamp);
                        if($compare_enddate == $date){
                            $is_meeting = 1;
                        }
                    }
                }
            }
            
            if($is_meeting){
                $arg_nt = array('project_id'=>$value->project_id,"user_group_id"=>$value->user_group_id,"user_id"=>$value->user_id,"start_date"=>$date,"meeting_name"=>$value->name,"module_id"=>$value->module_id,"type"=>"meeting_remainder");
                $this->MomMeetingModel->notificationMeetingUsers($arg_nt);
            }

        endforeach;
    }
    public function updatePlanProduction(){
        $this->load->model("ThingsConnectModel");
        $this->load->model("DigitalTwinModel");
        $today_date = date('Y-m-d');
        $company_id = $this->input->get("company_id");
        $resource_id = $this->input->get("resource_id");
        if(!$company_id){
            echo "Company Id required!";
            return false;
        }
        $this->addCronLog(24,$company_id);
        $where_array = array("location_status"=>"1","compatibility_status"=>"1","deleted_at"=>"0000-00-00 00:00:00");
        if(!empty($resource_id) && $resource_id > 0){
            $where_array['location_id'] = $resource_id;
        }
        $locationList = $this->SitefunctionIot->get_data_by_id("locations","company_id",$company_id,"*",$where_array);
        // echo $this->db->last_query();exit();
        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        // $working_days = !empty($shiftStart->working_days) ? explode(",", $shiftStart->working_days) : array();

        $shiftstarttime = !empty($shiftStart->start_time) ? $today_date.' '.$shiftStart->start_time : '';
        $checkToday = strtotime(CURRENT_DATETIME); // CURRENT_DATETIME
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d');
            // $fromdate = date('Y-m-d',strtotime('2022-12-23'));
        }else{
            // $fromdate = date('Y-m-d',strtotime('2022-12-23'));
            $fromdate = date('Y-m-d',strtotime('-1 day'));
        }
        // $current_shift = $this->ComputerVisionModel->shift_currunt_hour($company_id);
        $shift_hours = $this->ComputerVisionModel->shift_Hours_list($company_id,0);
        // echo "<pre>";print_r($locationList);exit;
        if(!$locationList || !$shift_hours){
            echo "error data not found!";
            return false;
        }

        // echo "<pre>";print_r($shift_hours);exit();
        
        $today = date('l', strtotime($fromdate));
        // if(!in_array($today,$working_days)){
            // echo "Non Working days activated!";
            // return false;
        // }
        $holiday_data = $this->SitefunctionIot->get_data_by_id("tbl_shift_holidays","company_id",$company_id,"*",array("deleted_at"=>"0000-00-00 00:00:00","holiday_date"=>$fromdate),"","","","row");
        if(!empty($holiday_data) && $holiday_data != false){
            echo $holiday_data->holiday_remark.' Holiday date '.$holiday_data->holiday_date.'.';
            return false;exit();
        }
        $planned_typet = $this->SitefunctionIot->get_data_by_id("companies","company_id",$company_id,"production_planning_type as planned_type",array(),"","","","row");
        $planned_type = !empty($planned_typet) ? $planned_typet->planned_type : 'time'; 
        // echo $planned_type;exit();
        $ncount = 0; 
        foreach ($locationList as $lkey => $lrow) {
            $location_id = $lrow->location_id;
            $location_name = $lrow->location_name ?? '';
            $d_count = 0;
            foreach ($shift_hours as $key => $srow) {  
                $minutes_diff = !empty($srow->MinuteDiff) ? $srow->MinuteDiff : 0;
                $npa_diff = !empty($srow->npa_time) ? $srow->npa_time : 0;
                $hourly_prod = 0;
                $active_cavities = 1;
                $mould_name = '';
                $reason_hours = !empty($srow->hour_start_time) ? date('H',strtotime($srow->hour_start_time)) : 0;
                $next_day = date('Y-m-d',strtotime($fromdate.'+1 day'));
                if($d_count > 0){
                    $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                    $formdate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_start_time));
                }else{
                    if(strtotime($srow->hour_start_time) >  strtotime($srow->hour_end_time) || $srow->hour_end_time == '23:59:59' ){
                        if($srow->hour_end_time == '23:59:59'){
                            $todate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_end_time));
                        }else{
                            $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                        }
                        $d_count++;
                    }else{
                        $todate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_end_time));
                    }
                    $formdate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_start_time));
                }

                // echo "fromdate = ".$formdate."  =>  todate = ".$todate."<br>";
                // continue;
                // $datatimetemp = "2022-12-24 02:05:00";
                // $next_hour = date("Y-m-d H:i:s",strtotime('+1 hours',strtotime($datatimetemp)));
                // $current_hour = $datatimetemp;
                $next_hour = date("Y-m-d H:i:s",strtotime('+1 hours',strtotime(CURRENT_DATETIME)));
                $current_hour = CURRENT_DATETIME;
                // echo "from => ".$formdate." to => ".$todate." Next Hour => ".$next_hour.'<br>';
                if(strtotime($next_hour) >= strtotime($todate) && strtotime($current_hour) >= strtotime($formdate) && strtotime($current_hour) <= strtotime($todate)){

                    // echo "<pre>";print_r($lrow);exit();
                    $arr_arg = array("resource_id"=>$location_id,"fromdate"=>$formdate,"todate"=>$todate,"planned_type"=>$planned_type,"planned_date"=>$fromdate);
                    $plannedProd_data = $this->ThingsConnectModel->getplanned_list($arr_arg);
                    $dataList = array();
                    if(!empty($plannedProd_data)) {
                        foreach ($plannedProd_data as $pkey => $prow) { 
                            if($prow->cron_status == 0){
                                $this->Sitefunction->updateData("tbl_production_planning","id",$prow->id,array("cron_status"=>1));
                            }
                            $model_id = !empty($prow->mould_id) ? $prow->mould_id : 0;
                            $model_data = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$model_id,"*",array(),"","","","row");
                            $mould_name = !empty($model_data) ? $model_data->mould_name : '';

                            if($prow->plan_production_type == 'quantity' && $prow->active_multipler > 0){
                                $active_cavities = $prow->active_multipler;
                            }else{
                                $active_cavities = !empty($model_data) && $model_data->active_cavities > 0 ? $model_data->active_cavities : 1;
                            }

                            $ideal_cycle_time = !empty($model_data) && $model_data->ideal_cycle_time > 0 ? $model_data->ideal_cycle_time / 60000 : 1;
                            $planproduction = !empty($prow->total_plan_production) ? $prow->total_plan_production : 0;
                            // $total_minutes_active = $this->DigitalTwinModel->get_minutes_diff($model_id,$prow->start_time,$prow->start_date,$prow->end_time,$prow->end_date,$company_id);
                            $starttimeWorking = "";
                            $endtimeWorking = "";
                            if(strtotime($formdate) > strtotime($prow->startdate)){
                                $starttimeWorking = $formdate; 
                            }else{
                                $starttimeWorking = $prow->startdate; 
                            }
                            if(strtotime($todate) < strtotime($prow->enddate)){
                                $endtimeWorking = $todate; 
                            }else{
                                $endtimeWorking = $prow->enddate; 
                            }

                            $check_enxtended_plan = $this->ThingsConnectModel->planned_exteded_list($prow->id,$formdate,$todate);
                            // echo "<pre>";print_r($check_enxtended_plan);exit();
                            $extended_start = "";
                            if(!empty($check_enxtended_plan)){
                                $extended_start = $check_enxtended_plan->last_end_time;
                                $extended_end = $check_enxtended_plan->current_end_time;
                                $endtimeWorking = strtotime($endtimeWorking) <= strtotime($extended_start) ? $endtimeWorking : $extended_start;
                                $plan_ext_start = strtotime($formdate) >= strtotime($extended_start) ? $formdate : $extended_start;
                                $plan_ext_end = strtotime($todate) <= strtotime($extended_end) ? $todate : $extended_end;
                                $eto_time = strtotime($plan_ext_end);
                                $efrom_time = strtotime($plan_ext_start);
                                $eworking_data_min = round(abs($eto_time - $efrom_time) / 60);
                                $etotal_npa_minutes_wise = 0;
                                if($npa_diff > 0){
                                    $fromtime1 = strtotime($formdate);
                                    $totime1 = strtotime($todate);
                                    $hourlyminutes = round(abs($totime1 - $fromtime1) / 60);
                                    $working_per_npa = round($npa_diff / $hourlyminutes, 2);
                                    $etotal_npa_minutes_wise = round($working_per_npa * $eworking_data_min ,2); 
                                }
                                $eworking_minutes = round($eworking_data_min - $etotal_npa_minutes_wise);
                                $elast_record = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$location_id,"*",array("report_date"=>$fromdate,"model_id"=>$model_id,"starttime_working"=>$plan_ext_start,"endtime_working"=>$plan_ext_end))[0] ?? "";
                                if(empty($elast_record) && $elast_record == "") {
                                    $insert_data = array(
                                        "planned_id" => $prow->id,
                                        "shift_id" => $srow->shift_id,
                                        "shift_name" => $srow->shift_name,
                                        "resource_id" => $location_id,
                                        "resource_name" => $location_name,
                                        "model_id" => $model_id,
                                        "mould_name" => $mould_name,
                                        "sap_code" => $model_data->sap_code ?? '',
                                        "ideal_cycle_time" => $model_data->ideal_cycle_time ?? 0,
                                        "no_of_cavities" => $model_data->no_of_cavities ?? 0,
                                        "active_cavities" => $active_cavities ?? 0,
                                        "cavity_weight" => $model_data->cavity_weight ?? 0,
                                        "energy_multipler" => $model_data->energy_multipler ?? 0,
                                        "ict_frequency" => $model_data->ict_frequency ?? 0,
                                        "model_image" => $model_data->model_image ?? '',
                                        "report_date" => $fromdate,
                                        "shift_hour_start" => $srow->hour_start_time,
                                        "shift_hour_end" => $srow->hour_end_time,
                                        "starttime_working" => $plan_ext_start,
                                        "endtime_working" => $plan_ext_end,
                                        "total_plan_production" => 0,
                                        "plan_production_minutes" => 0,
                                        "available_minutes" => $eworking_minutes,
                                        "total_hourly_npa" => !empty($etotal_npa_minutes_wise) ? $etotal_npa_minutes_wise : 0,
                                        "created_at" => CURRENT_DATETIME,
                                        "updated_at" => CURRENT_DATETIME,
                                    );
                                    $this->Sitefunction->insertData("tbl_production_planning_data",$insert_data);
                                }
                                
                            }

                            if(!empty($extended_start) && strtotime($extended_start) <= strtotime($starttimeWorking)){
                                continue;
                            }else{
                                $to_time = strtotime($endtimeWorking);
                                $from_time = strtotime($starttimeWorking);
                                $working_data_min = round(abs($to_time - $from_time) / 60);
                                $total_npa_minutes_wise = 0;
                                if($npa_diff > 0){
                                    $fromtime1 = strtotime($formdate);
                                    $totime1 = strtotime($todate);
                                    $hourlyminutes = round(abs($totime1 - $fromtime1) / 60);
                                    $working_per_npa = round($npa_diff / $hourlyminutes, 2);
                                    $total_npa_minutes_wise = round($working_per_npa * $working_data_min ,2); 
                                }
                                // $to_time = strtotime($todate);
                                // $from_time = strtotime($formdate);
                                $working_minutes = round($working_data_min - $total_npa_minutes_wise);
                              /*  if($company_id == 184){
                                    $hourl_production = round(($working_minutes / $active_cavities) * $ideal_cycle_time,2);
                                }else{
                                    $hourl_production = round(($working_minutes / $ideal_cycle_time) * $active_cavities,2);
                                }*/
                                // echo "working minutes ".$working_minutes."  / ideal cycle time ".$ideal_cycle_time." * active cavity ".$active_cavities;exit();
                                $hourl_production = round(($working_minutes / $ideal_cycle_time) * $active_cavities,2);
                                if($hourl_production > 0 && $working_minutes > 0){
                                    $tt_prod = round($hourl_production / $working_minutes,2);
                                }else{
                                    $tt_prod = 0;
                                }
                                // echo $hourl_production;exit();
                                $add_status = true;
                                $last_record = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$location_id,"*",array("report_date"=>$fromdate,"model_id"=>$model_id,"starttime_working"=>$starttimeWorking,"endtime_working"=>$endtimeWorking))[0] ?? "";
                                if(empty($last_record) && $last_record == "" && !empty($hourl_production) && $hourl_production > 0) {
                                    $data_insert = array(
                                        "planned_id" => $prow->id,
                                        "shift_id" => $srow->shift_id,
                                        "shift_name" => $srow->shift_name,
                                        "resource_id" => $location_id,
                                        "resource_name" => $location_name,
                                        "model_id" => $model_id,
                                        "mould_name" => $mould_name,
                                        "sap_code" => $model_data->sap_code ?? '',
                                        "ideal_cycle_time" => $model_data->ideal_cycle_time ?? 0,
                                        "no_of_cavities" => $model_data->no_of_cavities ?? 0,
                                        "active_cavities" => $active_cavities ?? 0,
                                        "cavity_weight" => $model_data->cavity_weight ?? 0,
                                        "energy_multipler" => $model_data->energy_multipler ?? 0,
                                        "ict_frequency" => $model_data->ict_frequency ?? 0,
                                        "model_image" => $model_data->model_image ?? '',
                                        "report_date" => $fromdate,
                                        "shift_hour_start" => $srow->hour_start_time,
                                        "shift_hour_end" => $srow->hour_end_time,
                                        "starttime_working" => $starttimeWorking,
                                        "endtime_working" => $endtimeWorking,
                                        "total_plan_production" => $hourl_production,
                                        "plan_production_minutes" => $tt_prod,
                                        "available_minutes" => $working_minutes,
                                        "total_hourly_npa" => !empty($total_npa_minutes_wise) ? $total_npa_minutes_wise : 0,
                                        "created_at" => CURRENT_DATETIME,
                                        "updated_at" => CURRENT_DATETIME,
                                    );
                                    $this->Sitefunction->insertData("tbl_production_planning_data",$data_insert);
                                }
                            }
                        }
                    }
                  /*  if(count($dataList) > 0){
                        // $this->db->insert_batch("tbl_production_planning_data", $dataList);
                    }*/
                }
            }
        }
        echo "success";
    }
    public function planProductionTransfer(){
        $this->load->model("ThingsConnectModel");
        $this->load->model("DigitalTwinModel");
        $company_id = $this->input->get("company_id");
        $resource_id = $this->input->get("resource_id");
        if(!$company_id){
            echo "Company Id required!";
            return false;
        }
        $where_array = array("location_status"=>"1","compatibility_status"=>"1","deleted_at"=>"0000-00-00 00:00:00");
        if(!empty($resource_id) && $resource_id > 0){
            $where_array['location_id'] = $resource_id;
        }
        $locationList = $this->SitefunctionIot->get_data_by_id("locations","company_id",$company_id,"*",$where_array);
        $shift_hours = $this->ComputerVisionModel->shift_Hours_list($company_id,0);

        // echo "<pre>";print_r($shift_hours);exit();
        if(!$locationList || !$shift_hours){
            echo "error data not found!";
            return false;
        }
        $fromdate = date('Y-m-d',strtotime('2022/08/11'));
        $planned_typet = $this->SitefunctionIot->get_data_by_id("companies","company_id",$company_id,"production_planning_type as planned_type",array(),"","","","row");
        $planned_type = !empty($planned_typet) ? $planned_typet->planned_type : 'time';
        $dataList = array();
        $ncount = 0; 
        // echo "<pre>";
        foreach ($locationList as $lkey => $lrow) {
            $location_id = $lrow->location_id;
            $d_count = 0;
            // $sr_no = 0;
            foreach ($shift_hours as $key => $srow) { 
                $npa_starttime =  !empty($srow->npa_start_Time) && $srow->npa_start_Time != '00:00:00' ? $srow->npa_start_Time : '';
                $npa_endtime =  !empty($srow->npa_end_time) && $srow->npa_end_time != '00:00:00' ? $srow->npa_end_time : '';
                $minutes_diff = !empty($srow->MinuteDiff) ? $srow->MinuteDiff : 0;
                $npa_diff = !empty($srow->npa_time) ? $srow->npa_time : 0;
                $hourly_prod = 0;
                $active_cavities = 1;
                $mould_name = '';

                $reason_hours = !empty($srow->hour_start_time) ? date('H',strtotime($srow->hour_start_time)) : 0;
                $next_day = date('Y-m-d',strtotime($fromdate.'+1 day'));
                // echo $fromdate.'<br>';
                if($d_count > 0){
                    $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                    $formdate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_start_time));
                    if($npa_starttime != '' && $npa_endtime != ''){
                        $npa_todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$npa_endtime));
                        $npa_formdate = date('Y-m-d H:i:s',strtotime($next_day.' '.$npa_starttime));
                    }
                }else{
                    if(strtotime($srow->hour_start_time) >  strtotime($srow->hour_end_time) || $srow->hour_end_time == '23:59:59' ){
                        if($srow->hour_end_time == '23:59:59'){
                            $todate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_end_time));
                            if($npa_starttime != '' && $npa_endtime != ''){
                                $npa_todate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$npa_endtime));
                            }
                        }else{
                            $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                            if($npa_starttime != '' && $npa_endtime != ''){
                                $npa_todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$npa_endtime));
                            }
                        }
                        $d_count++;
                    }else{
                        $todate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_end_time));
                        if($npa_starttime != '' && $npa_endtime != ''){
                            $npa_todate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$npa_endtime));
                        }
                    }
                    $formdate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_start_time));
                    if($npa_starttime != '' && $npa_endtime != ''){
                        $npa_formdate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$npa_starttime));
                    }
                }
               /* if($npa_starttime != '' && $npa_endtime != ''){
                    echo "<strong>NPA START : ".$npa_starttime.' NPA END : '.$npa_endtime.'</strong><br><br>';
                }*/

                $startTime = strtotime($formdate);
                $endTime = strtotime($todate);
                for ( $i = $startTime; $i <= $endTime; $i = $i + 60 ) {
                    $minutes_time = date('Y-m-d H:i:s', $i);
                    $minutes_timeend = date('Y-m-d H:i:s',$i + 59);
                    if($npa_starttime != '' && $npa_endtime != '' && strtotime($minutes_time) >= strtotime($npa_starttime) && strtotime($minutes_time) <= strtotime($npa_endtime)){
                        continue;
                    }
                    echo 'START DATE : '.$minutes_time.' END DATE : '.date('Y-m-d H:i:s',$i + 59).'<br>';
                    
                    // $arr_arg = array("resource_id"=>$location_id,"fromdate"=>$minutes_time,"todate"=>$minutes_timeend,"planned_type"=>$planned_type);
                    // print_r($arr_arg);
                    // $plannedProd_data = $this->ThingsConnectModel->getplanned_list($arr_arg);
                    // print_r($plannedProd_data);
                    // echo $this->db->last_query().'<br><br>';
                    // $thisDate = date( 'Y-m-d H:i:s', $i );
                }
            }
        }
    } 
    public function actualInsert(){
        $this->addCronLog(9,0);
        $result_delete = $this->db->query("delete from fvf_audit_actual_count_monthly where  Month_Start_date >= date_add(date_format(curdate(),'%Y-%m-01'),interval -2 MONTH)");
        if($result_delete){
            echo "Deleted Successfully.<br>";
        }

        $result_insert = $this->db->query("insert into fvf_audit_actual_count_monthly  select a.fvf_main_form_id,f.fvf_main_form_name,a.module_id,m.module_name,a.site_id,s.site_name,a.plant_id,p.plant_name,a.area_id as department_id,d.department_name,a.resource_id,l.location_name as resource_name,a.subresource_id,sub.subresource_name,a.user_id,concat(u.firstname,' ',u.lastname) as username,count(a.fvf_main_audit_id) as no_of_audits,date_format(a.proxy_date,'%Y-%m-01') as Month_start_date,date_format(a.proxy_date,'%b-%Y') as Month_Year from form_via_form_main_audits as a left join modules as m on a.module_id = m.module_id left join sites as s on a.site_id = s.site_id left join plants as p on a.plant_id = p.plant_id left join departments as d on a.area_id = d.department_id left join locations as l on a.resource_id = l.location_id left join subresources as sub on a.subresource_id = sub.subresource_id left join users as u on a.user_id=u.user_id left join form_via_form_main_forms as f on a.fvf_main_form_id=f.fvf_main_form_id where a.deleted_at='0000-00-00 00:00:00' and date_format(a.proxy_date,'%Y-%m-01') >= date_add(date_format(curdate(),'%Y-%m-01'),interval -2 MONTH) group by module_id,site_id,plant_id,area_id,resource_id,subresource_id,user_id,date_format(proxy_date,'%b-%Y')");
        if($result_insert){
            echo "Audit Acutal Count monthly Added succesfully.<br>";
        }

    }  
    public function plannedInsert(){
        $result_delete = $this->db->query("delete from fvf_audit_planned_count_monthly where  Month_Start_date >= date_format(curdate(),'%Y-%m-01')");
        if($result_delete){
            echo "Deleted Successfully.<br>";
        }

        $result_insert = $this->db->query("insert into fvf_audit_planned_count_monthly SELECT distinct sc.fvf_schedule_id,sc.fvf_main_form_id,f.fvf_main_form_name,sc.module_id,m.module_name,sc.site_id,s.site_name,sc.plant_id,p.plant_name,sc.area_id as department_id,d.department_name,sc.resource_id,l.location_name as resource_name,sc.subresource_id,sub.subresource_name,sc.fvf_schedule_users,concat(u.firstname,' ',u.lastname) as first_username,date_format(cal.db_date,'%b-%Y') as Month_Year,date_format(cal.db_date,'%Y-%m-01') as Month_start_date, case when sc.fvf_schedule_frequency='Monthly' then 1 when sc.fvf_schedule_frequency='Daily' then 26 else 0 end as 'audits_planned_count',sc.fvf_schedule_frequency FROM form_via_form_schedules sc cross join calendar_1750 cal left join form_via_form_main_forms f on sc.fvf_main_form_id=f.fvf_main_form_id left join modules m on sc.module_id=m.module_id left join sites s on sc.site_id=s.site_id left join plants p on sc.plant_id=p.plant_id left join departments d on sc.area_id=d.department_id left join locations l on sc.resource_id=l.location_id left join subresources sub on sc.subresource_id=sub.subresource_id left join users u on substr(sc.fvf_schedule_users,1,INSTR(sc.fvf_schedule_users,',')-1)=u.user_id where  cal.db_date>=date_format(greatest(sc.created_at,sc.fvf_schedule_startdate),'%Y-%m-%d') and cal.db_date<=date_add(date_format(curdate(),'%Y-%m-01'),interval 3 MONTH) and  cal.db_date>=date_format(curdate(),'%Y-%m-01') and sc.fvf_schedule_frequency <>'Custom' and sc.deleted_at='0000-00-00 00:00:00';");
        if($result_insert){
            echo "Audit Planned Count monthly Added succesfully.<br>";
        }

    }  
    public function dailyReportSend(){
        $this->load->model("ThingsConnectModel");
        $this->load->model("DigitalTwinModel");
        $module_id = $this->input->get("module_id");
        if(!$module_id){
            echo "Module Id required!";
            return false;
        }
        $module_data = $this->Sitefunction->getIdWiseData("modules","module_id",$module_id);
        $company_id = !empty($module_data) && !empty($module_data->company_id) ? $module_data->company_id : 0;
        $company_status = $this->SitefunctionIot->get_data_by_id("companies","company_id",$company_id,"email_notification",array(),"","","","row")->email_notification ?? 0;
        if($company_status == 0){
            echo "Company Email Notification Disabled!";
            return false;
        }
        $this->addCronLog(7,$company_id);
        $resource_list = $this->IOTModel->machineList_New($module_id);
        if(!$resource_list){
            echo "Resource list not found!";
            return false;
        }
        $result = $this->db->query("SELECT GROUP_CONCAT(email) AS user_email FROM users WHERE user_role = 5 AND FIND_IN_SET('".$module_id."',user_modules) AND deleted_at = '0000-00-00 00:00:00' AND is_email_notification = '1'");
        $useremail = $result->num_rows() > 0 ? $result->row()->user_email : "";
        if($useremail == ""){
            echo "User list not found!";
            return false;
        }
        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? round($total_hours->total_hours) : 0;
        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $working_days = !empty($shiftStart->working_days) ? explode(",", $shiftStart->working_days) : array();
        $start_Time = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';
        $startEndTime = !empty($shiftStart->end_time) ? $shiftStart->end_time : '00:00:00';

        // $shift_date = date('Y-m-d',strtotime('2022-08-09'));
        $shift_date = date('Y-m-d');
        $selected_day = date('l', strtotime($shift_date));
        // $fromdate = date('Y-m-d',strtotime('-7 days'));
        if(!in_array($selected_day,$working_days)){
            echo "Non Working days!";
            return false;
        }
        $subject = "Daily Basis Report";
        $count = 0;
        $total_pp = 0;$total_ap = 0;$total_st = 0;$total_df = 0;$total_ac = 0;$total_rj = 0;$total_rp = 0;$total_dt = 0;$total_dp = 0;$total_oe = 0;$total_ab = 0;$total_pt = 0;$total_qt = 0;$total_up = 0; 
        $rj_qty = 0;$dt_minutes = 0;$total_aminutes = 0;
        $message = "<html><head><style>table {font-family: arial, sans-serif;border-collapse: collapse;width: 100%;}td, th {border: 1px solid #dddddd;text-align: left;padding: 10px;}</style></head><body><div><p>Dear Sir/Ma'am,</p><p>Kindly Find Daily Basis Report</p>";

        $message .= "<div style='overflow-x:auto;'><table><thead style='background: rgb(255,255,0) !important;vertical-align: middle;'>";
        $message .= "<tr><th>Date</th><th>Machine Name</th><th>SKU/Model</th>";
        $message .= "<th>Total Planned Production</th><th>Total Actual Production</th><th>Total Available Min</th>";
        $message .= "<th>Actual Shot</th><th>Difference</th><th>%Achievement</th>";
        $message .= "<th>Total Rejection</th><th>Rejection %</th><th>Rejection Reason</th>";
        $message .= "<th>Downtime (min.)</th><th>Downtime %</th><th>Downtime Reason</th>";
        $message .= "<th>OEE %</th><th>Availability %</th><th>Performance %</th><th>Quality %</th>";
        $message .= "</tr></thead>";
        $message .= "<tbody>";
        $todate = date('Y-m-d');
        foreach ($resource_list as $key => $value) {
            $count++;
            $resource_id = $value->location_id;
            $minutes_diff = $this->ThingsConnectModel->getTotalShiftMinutes($company_id);
            $tablename = "plc_floattable_".$resource_id."_countbool";

            $tags_list = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row");
            $tag_id = !empty($tags_list) ? 'tag'.$tags_list->tag_id : ''; 

            $productionTagList = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$resource_id, 'parameter_datatype'=>1,'parameter_name'=>'counter'));
            $production_tag = "";
            if(!empty($productionTagList)){
                $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag".$productionTagList->tag_id."' ");
                if($rCheck->num_rows() > 0) {
                    $production_tag = "tag".$productionTagList->tag_id;
                }
            }
            $start_date = $shift_date.' '.$start_Time;
            $end_date = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($start_date)));

            $arr_arg = array("resource_id"=>$resource_id,"fromdate"=>$shift_date);
            $plannedProd_data = $this->ThingsConnectModel->getPlannedProduction($arr_arg);
            $mould_name = '';
            $active_cavities = 1;
            $hourly_prod = 0;
            if(!empty($plannedProd_data)){
                $model_id = !empty($plannedProd_data->mould_id) ? $plannedProd_data->mould_id : 0;
                $model_data = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$model_id,"*",array(),"","","","row");
                $mould_name = !empty($model_data) ? $model_data->mould_name : '';
                $active_cavities = !empty($model_data) ? $model_data->active_cavities : 1;
                $pln_p = !empty($plannedProd_data->total_plan_production) ? $plannedProd_data->total_plan_production : 0;

                $p_start_time = !empty($plannedProd_data->start_time) ? $plannedProd_data->start_time : '00:00:00';
                $p_start_date = !empty($plannedProd_data->start_date) ? $plannedProd_data->start_date : date("Y-m-d");
                $p_end_time = !empty($plannedProd_data->end_time) ? $plannedProd_data->end_time : '00:00:00';
                $p_end_date = !empty($plannedProd_data->end_date) ? $plannedProd_data->end_date : date("Y-m-d");
                $total_minutes_active = $this->DigitalTwinModel->get_minutes_diff($model_id,$p_start_time,$p_start_date,$p_end_time,$p_end_date,$company_id);
                if($total_minutes_active > 0){
                    $tt_prod = round($pln_p / $total_minutes_active,2);
                    // $hourly_prod = $tt_prod * $minutes_diff;
                }
            }
            $array_arg = array("tablename"=>$tablename,"tag_id"=>$tag_id,"production_tag"=>$production_tag,"fromdate"=>$start_date,"todate"=>$end_date,);
            $tag_data = $this->IOTModel->get_count_bool_data($array_arg);
            // print_r($tag_data);
            $actual_production = !empty($tag_data->$production_tag) ? $tag_data->$production_tag * $active_cavities : 0;
            $total_today_production = !empty($tag_data->$production_tag) ? $tag_data->$production_tag : 0;
            $reason_date = !empty($tag_data) && !empty($tag_data->shift_time) ? date('Y-m-d',strtotime($tag_data->shift_time)) : $shift_date;

            $result_plant = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"SUM(total_plan_production) AS total_plan_production",array("DATE(report_date)"=>$shift_date),"","","","row");
            $hourly_prod = !empty($result_plant) ? $result_plant->total_plan_production : 0;

            $avaliable_minutes_all = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"SUM(available_minutes) AS available_minutes",array("DATE(report_date)"=>$shift_date),"","","","row");
            $daily_minutes = !empty($avaliable_minutes_all) ? $avaliable_minutes_all->available_minutes : 0;

            // echo $this->db->last_query().'<br><br>';

            $total_shot = $this->ThingsConnectModel->getActualShotFilter($resource_id,$production_tag,$start_date,$end_date);
            $achivement = 0;
            if(!empty($hourly_prod) && !empty($actual_production)){
                $achivement = round(($actual_production / $hourly_prod) * 100,2);
            }

            $array_arg_new = array("resource_id"=>$resource_id,"tag_id"=>substr($tag_id, 3),"reason_date"=>$reason_date);
            $rejection_qty = $this->SitefunctionIot->rejected_qty($array_arg_new);
            $total_rejection = !empty($rejection_qty) ? $rejection_qty : 0;
            $rejection_parcentage = 0;
            if($total_rejection > 0){
                $actualProd = $actual_production > 0 ? $actual_production : 1;
                $rejection_parcentage = round((($total_rejection / $actualProd) * 100),2);
            }

            $array_downtime= array("table_name"=>$tablename,"fromdate"=>$start_date,"todate"=>$end_date,"tag_id"=>$tag_id,"tag_status"=>"0");
            $array_uptime = array("table_name"=>$tablename,"fromdate"=>$start_date,"todate"=>$end_date,"tag_id"=>$tag_id,"tag_status"=>"1");
            $downtime = $this->IOTModel->getUptime($array_downtime);
            $total_downtime = !empty($downtime) ? $downtime : 0;

            $total_timeup = $this->IOTModel->getUptime($array_uptime);
            $total_planned_production = !empty($total_timeup) ? $total_timeup : 0;
            // echo $this->db->last_query();
            $downtime_reason = $this->SitefunctionIot->get_downtime_reason($resource_id,$shift_date);
            $downtime_array = $this->SitefunctionIot->get_downtime_reason_list($resource_id,$shift_date);
            $downtime_count = $this->SitefunctionIot->get_downtime_count($resource_id,$shift_date);
            $downtime_total = 0;
            $downtime_parcentage = 0;
            if($total_downtime > 0){
                $downtime_total = $total_downtime + $downtime_count;
                $minutes_diff_new = $minutes_diff > 0 ? $minutes_diff : 1;
                $downtime_parcentage  = round((($total_downtime / $minutes_diff_new)  * 100),2);
            }
            $rejection_reason = $this->SitefunctionIot->get_rejection_reason($resource_id,substr($tag_id, 3),$shift_date);
            $rejection_array = $this->SitefunctionIot->get_rejection_reason_new($resource_id,substr($tag_id, 3),$shift_date);
            $shift_running_time = 0;
            if(strtotime($end_date) <= strtotime(CURRENT_DATETIME)){
                $shift_running_time = $minutes_diff;
            }
            $availability_total = 0;
            if(!empty($hourly_prod)){
                $shiftruninng = !empty($shift_running_time) ? $shift_running_time : 1;
                $availability_total = round((($total_planned_production / $shiftruninng) * 100),2);
            }
            $parformance_today = 0;
            $ideal_cycle_time = $this->ThingsConnectModel->idealCycleTime($resource_id,$shift_date);
            if(!empty($ideal_cycle_time)){
                $totaltimeup = !empty($total_planned_production) ? $total_planned_production : 1;
                $actuprod = !empty($total_today_production) ? $total_today_production : 1;
                $parformance_today = round(((($ideal_cycle_time * $actuprod) / $totaltimeup) * 100),2);
            }
            $total_quality = 0;
            if(!empty($total_today_production)){
                $total_quality = round(((($total_today_production - $total_rejection) / $total_today_production) * 100),2);
            }
            $total_oee = round(($availability_total * $parformance_today * $total_quality) / 10000,2); //

            $message .= "<tr>";
            $message .= "<td>".$shift_date."</td>";
            $message .= "<td>".($value->location_name ?? '')."</td>";
            $message .= "<td>".($mould_name ?? '')."</td>";
            $message .= "<td>".($hourly_prod ?? 0)."</td>";
            $message .= "<td>".($actual_production ?? 0)."</td>";
            $message .= "<td>".($daily_minutes ?? 0)."</td>";
            $message .= "<td>".($total_shot ?? 0)."</td>";
            $message .= "<td>".($hourly_prod - $actual_production)."</td>";
            $message .= "<td>".($achivement ?? 0)."</td>";
            $message .= "<td>".($total_rejection ?? 0)."</td>";
            $message .= "<td>".($rejection_parcentage ?? 0)."</td>";
            $message .="<td style='padding: 0;'>";
            if(!empty($rejection_array)){
                $message .="<table class='table-bordered'>";
                foreach ($rejection_array as $rkey => $rrow) {
                    $rj_qty = $rj_qty + $rrow->rejection_quantity;
                    $message .= "<tr><td>".$rrow->rejection_quantity."</td><td>".$rrow->rejection_reason."</td></tr>";
                }
                $message .= "</table>";
            }
            $message .="</td>";
            $message .= "<td>".($downtime_total ?? 0)."</td>";
            $message .= "<td>".($downtime_parcentage ?? 0)."</td>";
            $message .="<td style='padding: 0;'>";
            if(!empty($downtime_array)){
                $message .="<table class='table-bordered'>";
                foreach ($downtime_array as $dkey => $drow) {
                    $dt_minutes = $dt_minutes + $drow->downtime_minutes;
                    $message .= "<tr><td>".$drow->downtime_minutes."</td><td>".$drow->reason."</td></tr>";
                } 
                $message .= "</table>";
            }
            $message .="</td>";
            $message .= "<td>".$total_oee."</td>";
            $message .= "<td>".$availability_total."</td>";
            $message .= "<td>".$parformance_today."</td>";
            $message .= "<td>".$total_quality."</td>";

            $total_pp = $total_pp + ($hourly_prod ?? 0);
            $total_ap = $total_ap + ($actual_production ?? 0);
            $total_st = $total_st + ($total_shot ?? 0);
            $total_df = $total_df + ($hourly_prod - $actual_production);
            $total_ac = $total_ac + ($achivement ?? 0);
            $total_rj = $total_rj + ($total_rejection ?? 0);
            $total_rp = $total_rp + ($rejection_parcentage ?? 0);
            $total_dt = $total_dt + ($downtime_total ?? 0);
            $total_dp = $total_dp + ($downtime_parcentage ?? 0);
            $total_oe = $total_oe + ($total_oee ?? 0);
            $total_ab = $total_ab + ($availability_total ?? 0);
            $total_pt = $total_pt + ($parformance_today ?? 0);
            $total_qt = $total_qt + ($total_quality ?? 0);
            $total_aminutes = $total_aminutes + ($daily_minutes ?? 0);
        }
        $message .= "<tr><td></td><td></td><td><strong>Total</strong></td>";
        $message .= "<td><strong>".$total_pp."</strong></td>";
        $message .= "<td><strong>".$total_ap."</strong></td>";
        $message .= "<td><strong>".$total_aminutes."</strong></td>";
        $message .= "<td><strong>".$total_st."</strong></td>";
        $message .= "<td><strong>".$total_df."</strong></td>";
        $message .= "<td><strong>".round($total_ac / $count,2)."</strong></td>";
        $message .= "<td><strong>".$total_rj."</strong></td>";
        $message .= "<td><strong>".round($total_rp / $count,2)."</strong></td>";
        $message .= "<td><strong>".$rj_qty."</strong></td>";
        $message .= "<td><strong>".$total_dt."</strong></td>";
        $message .= "<td><strong>".round($total_dp / $count,2)."</strong></td>";
        $message .= "<td><strong>".$dt_minutes."</strong></td>";
        $message .= "<td><strong>".round($total_oe / $count,2)."</strong></td>";
        $message .= "<td><strong>".round($total_ab / $count,2)."</strong></td>";
        $message .= "<td><strong>".round($total_pt / $count,2)."</strong></td>";
        $message .= "<td><strong>".round($total_qt / $count,2)."</strong></td>";
        $message .= "</tr>";

        $message .= "</tbody>";
        $message .= "</table>";
        $message .= "</body>";
        $message .= "</html>";

        // $useremail = "nilesh.pandit@designx.in,chandrma.verma@designx.in";
        $cc_mail = "tarun.sharma@designx.in";
        $res = $this->EmailModel->sendEmail($useremail, null, $subject, $message,$cc_mail);
        if($res){
            $user_list = explode(",",$useremail);
            foreach ($user_list as $key => $uemail) {
                $arg_lg = array("company_id"=>$company_id,"module_id"=>$module_id,"email_id"=>$uemail,"type"=>"auto_mailer_production_mis_report","success_flag"=>1);
                $this->EmailModel->storeEmailLog($arg_lg);
            }
            echo "Email send successfully<br>";
        }else{   
            echo "error ".$res."<br>";
        }
        exit();
    }
    public function procedurePlan(){
        $query1 = $this->db->query("CALL Audit_Actual_counts()");
        $query2 = $this->db->query("CALL Audit_Answer_counts()");
        $query3 = $this->db->query("CALL Audit_Planned_counts()");
        $query4 = $this->db->query("CALL ESG_repot()");

        $this->addCronLog(2,0);
        echo "success";exit();

    }
    public function plcCalculation(){
        $this->db->query("CALL plc_floattable_calculation()");
        echo "success";exit();
    }
    public function plcSKUCalculation(){
        $this->db->query("CALL Audit_Answer_SKU()");
        echo "success";exit();
    }
    public function addCronLog($job_id = 0,$company_id = 0){
        if(!$job_id){
            return false;
        }
        $data_array = array(
            "job_id"=>$job_id,
            "company_id"=>$company_id,
            "created_at"=>CURRENT_DATETIME,
            "updated_at"=>CURRENT_DATETIME
        );
        $this->Sitefunction->insertData("tbl_cron_job_logs",$data_array);
        return true;
    }
    public function clearAnkTriggerPushNotification(){
        $previews_date = date('Y-m-d', strtotime('-3 month'));
        $this->db->where('DATE(created_at) <= ', $previews_date);
        $this->db->delete('ank_trigger_push_notification');
        echo "success";
    }
    /* mom end */
    // new ict data transform to coountbool 
    public function rowToCountBool(){
       $company_id = $this->input->get('company_id');
        $resource_id = $this->input->get('resource_id');
        $array_arg = array('company_id'=>$company_id, 'tag_classification'=>'Sensor'); //'parameter_name'=>'analog', 
        $sql_q = "SELECT location_id FROM locations where company_id = ".$company_id." and deleted_at = '0000-00-00 00:00:00' and compatibility_status = '1' ";
        if(!empty($resource_id) && $resource_id > 0){
            $sql_q .= " and location_id = ".$resource_id;
        }
        $res = $this->db->query($sql_q); 
        if($res->num_rows() > 0) {
            // get resource list 
            $result = $res->result();
            foreach ($result as $key => $value) {
                if($value->location_id == 6532){
                    continue;
                }
                $raw_table = 'plc_floattable_'.$value->location_id;
                $raw_dashboard_table = 'plc_floattable_'.$value->location_id.'_dashboard';
                $raw_countbool_dashboard_table = 'plc_floattable_'.$value->location_id.'_countbool';
                // check countboole table exist 
                if(!$this->db->table_exists($raw_countbool_dashboard_table)){
                    continue;
                }
                $array_arg['resource_id'] = $value->location_id;
                $array_arg['deleted_at'] = '0000-00-00 00:00:00';
                $array_arg['parameter_name'] = 'boolean';
                $tagData = $this->Sitefunction->fetchData('ank_tags', $array_arg);
                // if(!$tagData){
                //     continue;
                // }
                $productionTag = array();
                $analogTag = array();
                // get production tag list 
                $productiveTag = $this->Sitefunction->fetchData('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$value->location_id, 'parameter_name'=>'counter'));
                if($productiveTag) {
                    foreach ($productiveTag as $pkey => $pval) {
                        $rcCheck = $this->db->query("SHOW COLUMNS FROM $raw_countbool_dashboard_table LIKE 'tag".$pval->tag_id."' ");
                        if($rcCheck->num_rows() > 0) {
                            $productionTag[] = $pval->tag_id;
                        }
                    }
                }
                $productiveTagAnalog = $this->Sitefunction->fetchData('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$value->location_id, 'parameter_name'=>'analog'));
                if($productiveTagAnalog) {
                    foreach ($productiveTagAnalog as $akey => $aval) {
                        $rcCheck = $this->db->query("SHOW COLUMNS FROM $raw_countbool_dashboard_table LIKE 'tag".$aval->tag_id."' ");
                        if($rcCheck->num_rows() > 0) {
                            $analogTag[] = $aval->tag_id;
                        }
                    }
                }
                // if(!$productionTag){
                    // continue;
                // }
                $current_date = date('Y-m-d',strtotime("-1 days"));
                $current_hour = date('H');
                $current_dateTimeChk = $current_date.' '.$current_hour.':00:00';

                // 22/05/2023 Nilesh changes
                // $current_dateTimeChk = date('Y-m-d H:00:00',strtotime('-1 hours'));
                // get last updated row 
                $cond = '';
                $condQry = $this->db->query("SELECT created_at FROM $raw_countbool_dashboard_table order by id desc limit 1");
                if($condQry->num_rows() > 0) {
                    $condDate = $condQry->row()->created_at;
                    if(strtotime($condDate) >= strtotime($current_dateTimeChk)){
                        $cond = ' where t1.created_at > "'.$condDate.'" ';
                    }else{
                        $cond = ' where t1.created_at >"'.$current_dateTimeChk.'" ';                                
                    }
                } else {
                    $cond = ' where t1.created_at >"'.$current_dateTimeChk.'" ';                                
                }
                // echo $cond;exit();
                $selectTagList = array();
                $booleantag = '';
                // check tag list 
                foreach ($tagData as $bt_key => $bt_id) {
                    $rbCheck = $this->db->query("SHOW COLUMNS FROM $raw_countbool_dashboard_table LIKE 'tag".$bt_id->tag_id."' ");
                    if($rbCheck->num_rows() > 0) {
                        $selectTagList[] = $bt_id->tag_id;
                    }
                }
                if(!empty($analogTag)){
                    foreach ($analogTag as $ankey => $anvalue) {
                        $ACheck = $this->db->query("SHOW COLUMNS FROM $raw_countbool_dashboard_table LIKE 'tag".$anvalue."' ");
                        if($ACheck->num_rows() > 0) {
                            $selectTagList[] = $anvalue;
                        }
                    }
                }
                if(!empty($selectTagList)){
                    $tot_st = count($selectTagList);
                    $st_index = 1;
                    foreach ($selectTagList as $st_key => $st_tagid) {
                        if(empty($productionTag)){
                            if($st_index < $tot_st){
                                $booleantag .= 't1.tag'.$st_tagid.',';
                            }else{
                                $booleantag .= 't1.tag'.$st_tagid;
                            }
                            $st_index++;
                        }else{
                            $booleantag .= 't1.tag'.$st_tagid.',';
                        }
                    }
                }
                if($booleantag != '' || !empty($productionTag)){
                    $sql = 'SELECT t1.created_at, '.$booleantag;
                }else{
                    $sql = 'SELECT t1.created_at ';
                }
                $j = 1;
                $total_count = count($productionTag);
                foreach ($productionTag as $p_key => $p_tag) {
                    if($j >= $total_count){
                        $sql .= ' case when (tag'.$p_tag.' - (select tag'.$p_tag.' from '.$raw_table.' t2 where t2.id = t1.id - 1 limit 1) ) < 0 then 0 else (tag'.$p_tag.' - (select tag'.$p_tag.' FROM '.$raw_table.' t2 where t2.id = t1.id - 1 order by t2.id desc limit 1)) end as tag'.$p_tag;
                        // order by t2.id desc
                    }else{
                        $sql .= ' case when (tag'.$p_tag.' - (select tag'.$p_tag.' from '.$raw_table.' t2 where t2.id = t1.id - 1 limit 1)) < 0 then 0 else (tag'.$p_tag.' - (select tag'.$p_tag.' from '.$raw_table.' t2 where t2.id = t1.id - 1 limit 1)) end as tag'.$p_tag.',';
                        // order by t2.id desc
                    }
                    $j++;  
                }
                if($cond != ''){
                    $sql .= ' from '.$raw_table.' t1 '.$cond.' GROUP BY t1.id order BY t1.id asc limit 1000';
                }else{
                    $sql .= ' from '.$raw_table.' t1 GROUP BY t1.id order BY t1.id asc limit 1000';
                }
                // echo $sql;exit();
                // get row data result from row table 
                $bdata = $this->db->query($sql)->result();
                if(count($bdata) > 0) {
                    $this->db->insert_batch($raw_countbool_dashboard_table, $bdata);
                }

            }
        }
        echo "success.";
    }
    // end
    // cron to send alert plant expire
    public function sendPlantExpireAlert(){
        $company_id = $this->input->get("company_id");
        $company_status = $this->SitefunctionIot->get_data_by_id("companies","company_id",$company_id,"email_notification",array(),"","","","row")->email_notification ?? 0;
        if($company_status == 0){
            echo "Company Email Notification Disabled!<br>";
            return false;
        }
        if(!$company_id){
            // 113
            echo "Company Id required!<br>";
            return false;
        }
        $location_list = $this->SitefunctionIot->get_data_by_id("locations","company_id",$company_id,"*",array("deleted_at"=>"0000-00-00 00:00:00","compatibility_status"=>"1","location_status"=>"1"));
        if(!$location_list){
            echo "Location Not Found!<br>";
            return false;
        }
        $user_list = $this->SitefunctionIot->get_users($company_id);
        // echo "<pre>";print_r($user_list);exit();
        // $user_list = $this->SitefunctionIot->get_data_by_id("users","company_id",$company_id,"*",array("user_role"=>"2","deleted_at"=>"0000-00-00 00:00:00","is_email_notification"=>"1"));
        if(empty($user_list) && $user_list == false){
            echo "Company Admin Not found!<br>";
            return false;
        }
        // echo "<pre>";print_r($user_list);exit();
        $this->load->model("ThingsConnectModel");
        $fromdate = CURRENT_DATETIME;
        $timestamp = strtotime(CURRENT_DATETIME) + 3600;
        $todate = date('Y-m-d H:i:s',$timestamp);

        $message = $this->load->view("cronJob/planned_expiry_data",array("location_list"=>$location_list,"fromdate"=>$fromdate,"todate"=>$todate),true);
        // echo $message;exit;
        // $fromdate = "2022-10-19 02:00:00";
        // $todate = "2022-10-19 08:00:00";
        $notification_alert = "Planned Expiry Alert for ";
       /* $message = '';
        $message .= "<html><head><style>table {font-family: arial, sans-serif;border-collapse: collapse;width: 100%;}td, th {border: 1px solid #dddddd;text-align: left;padding: 10px;}tr:nth-child(even) {background-color: #dddddd;}</style></head><body><div><p>Dear Sir/Ma'am,</p><p>Pls find the Planned Expiry Details Below,</p>";
        $message .= "<div style='overflow-x:auto;'><table><thead style='background: rgb(30,62,158) !important;color: white;vertical-align: middle;'><tr>";
        $message .= "<th>SR.NO</th>";
        $message .= "<th>Machine Name</th>";
        $message .= "<th>Planned Date</th>";
        $message .= "<th>Planned Start Datetime</th>";
        $message .= "<th>Planned End Datetime</th>";
        $message .= "</tr></thead>";
        $message .= "<tbody>";*/

        $i = 1;
        foreach ($location_list as $lkey => $lrow) {
            $arg_array = array("location_id"=>$lrow->location_id,"fromdate"=>$fromdate,"todate"=>$todate);
            $plant_list = $this->ThingsConnectModel->expirPlant($arg_array);
            if(!$plant_list){
                continue;
            }
            foreach ($plant_list as $pkey => $prow) {
             /*   $message .= "<tr>";
                $message .= "<td>".$i."</td>";
                $message .= "<td>".$lrow->location_name."</td>";
                $message .= "<td>".$prow->plan_date."</td>";
                $message .= "<td>".$prow->plan_start."</td>";
                $message .= "<td>".$prow->plan_end."</td>";
                $message .= "</tr>";*/
                $i++;
                $notification_alert .= $lrow->location_name.",";
            }
        }
        // $message .= '</tbody></table></div><br>Thanks ! <br></div></body></html>';
        // echo $message;exit();
        if($i > 1 && !empty($user_list)){
            $subject = 'Planned Expire Alert';
            foreach ($user_list as $ukey => $uvalue) {
                if($uvalue->device_android != ''){
                    $this->NotificationModel->Android($uvalue->device_android,$notification_alert);
                }
                if($uvalue->device_iphone != ''){
                    $this->NotificationModel->Iphone($uvalue->device_iphone,$notification_alert);
                }
                $email = $uvalue->email ?? '';
                // $email = 'nilesh.pandit@designx.in,chandrma.verma@designx.in';
                $cc_mail = '';
                $res = $this->EmailModel->sendEmail($email,null,$subject,$message,$cc_mail); 
                if($res){
                    $arg_lg = array("company_id"=>$company_id,"module_id"=>0,"email_id"=>$email,"type"=>"plant_expir","success_flag"=>1);
                    $this->EmailModel->storeEmailLog($arg_lg);
                    echo "Email send successfully<br>";
                }else{
                    echo "Email send error!<br>";
                }
            }
        }else{
            echo "No plan expiry data found!<br>";
        }
        echo "success";exit();
    }
    /*@Nilesh 03/07/2023*/
    /*Send planned Expiry mail to planner */
    public function sendPlantExpireAlertForPlanner(){
        $company_id = $this->input->get("company_id");
        $company_status = $this->SitefunctionIot->get_data_by_id("companies","company_id",$company_id,"email_notification",array(),"","","","row")->email_notification ?? 0;
        if($company_status == 0){
            echo "Company Email Notification Disabled!<br>";
            return false;
        }
        if(!$company_id){
            // 113
            echo "Company Id required!<br>";
            return false;
        }
        
        $user_list = $this->SitefunctionIot->get_planner_list($company_id);
        if(empty($user_list) && $user_list == false){
            echo "Company Planner Not found!<br>";
            return false;
        }
        // echo "<pre>";print_r($user_list);exit();
        $this->load->model("ThingsConnectModel");
        $fromdate = CURRENT_DATETIME;
        $timestamp = strtotime(CURRENT_DATETIME) + 3600;
        $todate = date('Y-m-d H:i:s',$timestamp);
        $fromdate = "2022-08-02 05:00:00";
        $todate = "2022-08-02 06:00:00";
        foreach ($user_list as $key => $prow) {
            $message = "";
            $location_list = $this->SitefunctionIot->get_plnnner_location_list($company_id,$prow->operator_user_id);
            if(!$location_list){
                continue;
            }
            $notification_alert = "Planned Expiry Alert for ";
            $i = 1;
            foreach ($location_list as $lkey => $lrow) {
                $arg_array = array("location_id"=>$lrow->location_id,"fromdate"=>$fromdate,"todate"=>$todate);
                $plant_list = $this->ThingsConnectModel->expirPlant($arg_array);
                if(!$plant_list){
                    continue;
                }
                foreach ($plant_list as $pkey => $prow) {
                    $i++;
                    $notification_alert .= $lrow->location_name.",";
                }
            }
            $message = $this->load->view("cronJob/planned_expiry_alert_for_planner",array("location_list"=>$location_list,"fromdate"=>$fromdate,"todate"=>$todate),true);
            // echo $message;exit();
            if($i > 1){
                $subject = 'Planned Expire Alert';
                if($prow->device_android != ''){
                    $this->NotificationModel->Android($prow->device_android,$notification_alert);
                }
                if($prow->device_iphone != ''){
                    $this->NotificationModel->Iphone($prow->device_iphone,$notification_alert);
                }
                $email = $prow->email ?? '';
                // $email = 'nilesh.pandit@designx.in';
                // $cc_mail = 'chandrma.verma@designx.in';
                $cc_mail = '';
                $res = $this->EmailModel->sendEmail($email,null,$subject,$message,$cc_mail); 
                if($res){
                    $arg_lg = array("company_id"=>$company_id,"module_id"=>0,"email_id"=>$email,"type"=>"plant_expir","success_flag"=>1);
                    $this->EmailModel->storeEmailLog($arg_lg);
                    echo "Email send successfully<br>";
                }else{
                    echo "Email send error!<br>";
                }
            }else{
                echo "Planned Expiry Not found ".$prow->email."<br>";
            }
        }
        echo "success";exit();
    }
    public function sendPlantDowntimeAlert(){
        $company_id = $this->input->get("company_id");
        $company_status = $this->SitefunctionIot->get_data_by_id("companies","company_id",$company_id,"email_notification",array(),"","","","row")->email_notification ?? 0;
        if($company_status == 0){
            echo "Company Email Notification Disabled!";
            return false;
        }
        if(!$company_id){
            echo "Company Id required!";
            return false;
        }
        $location_list = $this->SitefunctionIot->get_data_by_id("locations","company_id",$company_id,"*",array("deleted_at"=>"0000-00-00 00:00:00","compatibility_status"=>"1","location_status"=>"1"));
        if(!$location_list){
            echo "Location Not Found!";
            return false;
        }
        // echo "<pre>";print_r($location_list);exit();
        $user_list = $this->SitefunctionIot->get_users($company_id);
        if(empty($user_list) && $user_list == false){
            echo "Company Admin Not found!";
            return false;
        }
        $today = date('Y-m-d');
        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $startTime = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';
        $shift_start = $today.' '.$startTime;
        if(strtotime($shift_start) >= strtotime(CURRENT_DATETIME)){
            $shift_start = date('Y-m-d H:i:s', strtotime('-1 day', strtotime($shift_start)));
            $today = date('Y-m-d',strtotime('-1 day'));
        }
        $this->load->model("ThingsConnectModel");
        $notification_alert = "Planned Downtime Alert for ";
        $message = '';
        $message .= "<html><head><style>table {font-family: arial, sans-serif;border-collapse: collapse;width: 100%;}td, th {border: 1px solid #dddddd;text-align: left;padding: 10px;}tr:nth-child(even) {background-color: #dddddd;}</style></head><body><div><p>Dear Sir/Ma'am,</p><p>Pls find the Planned Downtime Details Below,</p>";
        $message .= "<div style='overflow-x:auto;'><table><thead style='background: rgb(30,62,158) !important;color: white;vertical-align: middle;'><tr>";
        $message .= "<th>SR.NO</th>";
        $message .= "<th>Machine Name</th>";
        $message .= "<th>Downtime</th>";
        $message .= "<th>Planned Date</th>";
        $message .= "<th>Planned Start Datetime</th>";
        $message .= "<th>Planned End Datetime</th>";
        $message .= "</tr></thead>";
        $message .= "<tbody>";
        $i = 1;
        foreach ($location_list as $lkey => $lrow) {
            $plant_list = $this->ThingsConnectModel->get_current_plan_data($lrow->location_id);
            if($plant_list == false || empty($plant_list)){
                continue;
            }
            $planned_start_date = $this->ThingsConnectModel->get_planned_start_data($lrow->location_id,$today);
            if($planned_start_date == false || empty($planned_start_date)){
                continue;
            }
            $tablename = "plc_floattable_".$lrow->location_id."_countbool"; 
            $tagdata = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$lrow->location_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row");
            $tag_id = !empty($tagdata) ? 'tag'.$tagdata->tag_id : '';

            $uptime_arg = array("table_name"=>$tablename,"fromdate"=>$planned_start_date,"todate"=>CURRENT_DATETIME,"tag_id"=>$tag_id,"tag_status"=>"1");
            $timeup_minutes = $this->IOTModel->getUptime($uptime_arg);

            $npa_sum = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$lrow->location_id,"SUM(total_hourly_npa) AS day_wise_npa",array("report_date"=>$today,"endtime_working <= "=>CURRENT_DATETIME),"","","","row")->day_wise_npa ?? 0;
            $to_time = strtotime($planned_start_date);
            $from_time = strtotime(CURRENT_DATETIME);
            $available_minutes = round((abs($to_time - $from_time) / 60) - $npa_sum);

            $downtime = $available_minutes - ($timeup_minutes ?? 0);
            if(empty($downtime) || $downtime < 30){
                continue;
            }
            $url_target = site_url()."admin/iot/hourly/downtime/report?=resource_id=".$lrow->location_id."&tag_id=".$tag_id;
            $message .= "<tr>";
            $message .= "<td>".$i."</td>";
            $message .= '<td><a href="'.$url_target.'" target="_blank" >'.$lrow->location_name.'</a></td>';
            $message .= '<td><a href="'.$url_target.'" target="_blank" >'.$downtime.'</a></td>';
            $message .= "<td>".$plant_list->plan_date."</td>";
            $message .= "<td>".$plant_list->plan_start."</td>";
            $message .= "<td>".$plant_list->plan_end."</td>";
            $message .= "</tr>";
            $i++;
            $notification_alert .= $lrow->location_name." and Downtime : ".$downtime.", ";
        }
        $message .= '</tbody></table></div><br>Thanks ! <br></div></body></html>';
        /*$cc_mail = '';
        $res = $this->EmailModel->newSendEmail('nilesh.pandit@designx.in',$subject,$message);    
        if($res){
            echo "success";
        }
        exit();*/
        // echo $message;
        if($i > 1 && !empty($user_list)){
            // echo $message;exit();
            $subject = 'Planned Downtime Alert';
            foreach ($user_list as $ukey => $uvalue) {
                if($uvalue->device_android != ''){
                    $this->NotificationModel->Android($uvalue->device_android,$notification_alert);
                }
                if($uvalue->device_iphone != ''){
                    $this->NotificationModel->Iphone($uvalue->device_iphone,$notification_alert);
                }
                $email = $uvalue->email ?? '';
                // $email = 'nilesh.pandit@designx.in,chandrma.verma@designx.in';
                // $cc_mail = 'chandrma.verma@designx.in,himanshu.rana@designx.in,nilesh.pandit@designx.in';
                $res = $this->EmailModel->newSendEmail($email,$subject,$message); 
                if($res){
                    $arg_lg = array("company_id"=>$company_id,"module_id"=>0,"email_id"=>$email,"type"=>"plant_expir","success_flag"=>1);
                    $this->EmailModel->storeEmailLog($arg_lg);
                    echo "Email send successfully<br>";
                }else{
                    echo "Email send error!<br>";
                }
            }
        }else{
            echo "No Planned Downtime data found!<br>";
        }
        echo "success";exit();
    }
    public function misProductionReportSend(){
        $module_id = $this->input->get("module_id");
        $machine_list = $this->IOTModel->machineList_New($module_id);
        if(empty($machine_list) && $machine_list == false){
            return false;
        }
        $company_id = $this->SitefunctionIot->get_data_by_id("modules","module_id",$module_id,"company_id",array(),"","","","row")->company_id ?? 0;
        $this->load->model("ThingsConnectModel");
        $this->load->model("FormViaFormMainModel");
        $userList = $this->FormViaFormMainModel->getModuleWiseUsers(array("module_id"=>$module_id,"company_id"=>$company_id));
        // echo "<pre>";print_r($userList);exit();
        // $fromdate = date('Y-m-d',strtotime('2022-12-15'));
        $fromdate = date('Y-m-d',strtotime('-1 days'));
        $message = '';
        $message .= "<html><head><style>table {font-family: arial, sans-serif;border-collapse: collapse;width: 100%;}td, th {border: 1px solid #dddddd;text-align: left;padding: 10px;}tr:nth-child(even) {background-color: #dddddd;}</style></head><body><div><p>Dear Sir/Ma'am,</p><p>Pls find the Hourly Production MIS Report Below,</p>";
        $message .= "<div style='overflow-x:auto;'><table><thead style='background: rgb(30,62,158) !important;color: white;vertical-align: middle;'><tr>";
        $message .= "<th>SR.NO</th>";
        $message .= "<th>Date</th>";
        $message .= "<th>Shift</th>";
        $message .= "<th>Hour</th>";
        $message .= "<th>Line</th>";
        $message .= "<th>Model</th>";
        $message .= "<th>Uptime</th>";
        $message .= "<th>Available Min</th>";
        $message .= "<th>Total Planned Production</th>";
        $message .= "<th>Total Actual Production</th>";
        $message .= "<th>Actual Shot</th>";
        $message .= "<th>Difference</th>";
        $message .= "<th>%Achievement</th>";
        $message .= "<th>Total Rejection</th>";
        $message .= "<th>Rejection %</th>";
        $message .= "<th>Stop time.</th>";
        $message .= "<th>Downtime (min.)</th>";
        $message .= "<th>Downtime %</th>";
        $message .= "<th>OEE %</th>";
        $message .= "<th>Availability %</th>";
        $message .= "<th>Performance %</th>";
        $message .= "<th>Quality %</th>";
        $message .= "</tr></thead>";
        $message .= "<tbody>";

        $i = 1;
        foreach ($machine_list as $key => $row) {
            $location_id = $row->location_id ?? 0;
            $location_name = $row->location_name ?? "";
            $machine_data = $this->ThingsConnectModel->getdata_resource_wise($location_id,$fromdate);
            if(empty($machine_data) && $machine_data == false){
                continue;
            }
            foreach ($machine_data as $mkey => $mrow) {
                $message .= "<tr>";
                $message .= "<td>".$i."</td>";
                $message .= "<td>".$mrow->fromdate."</td>";
                $message .= "<td>".$mrow->shift_name."</td>";
                $message .= "<td>".$mrow->shift_hours."</td>";
                $message .= "<td>".$location_name."</td>";
                $message .= "<td>".$mrow->model_name."</td>";
                $message .= "<td>".$mrow->uptime."</td>";
                $message .= "<td>".$mrow->minutes_diff."</td>";
                $message .= "<td>".$mrow->plan_production."</td>";
                $message .= "<td>".$mrow->actual_production."</td>";
                $message .= "<td>".$mrow->total_shot."</td>";
                $message .= "<td>".$mrow->difference."</td>";
                $message .= "<td>".$mrow->achivement."</td>";
                $message .= "<td>".$mrow->total_rejection."</td>";
                $message .= "<td>".$mrow->rejection_parc."</td>";
                $message .= "<td>".$mrow->total_downtime."</td>";
                $message .= "<td>".$mrow->downtime_new."</td>";
                $message .= "<td>".$mrow->downtime_parcentage."</td>";
                $message .= "<td>".$mrow->total_oee."</td>";
                $message .= "<td>".$mrow->availability_total."</td>";
                $message .= "<td>".$mrow->parformance_today."</td>";
                $message .= "<td>".$mrow->total_quality."</td>";
                $message .= "</tr>";
                $i++;
            }
            // echo "<pre>";print_r($machine_data);exit();
        }
        $message .= '</tbody></table></div><br>Thanks ! <br></div></body></html>';
        $subject = 'Hourly Production MIS Report';
        // $email = 'nilesh.pandit@designx.in,himanshu.rana@designx.in';
        // $this->EmailModel->sendEmail($email,null,$subject,$message,null); 
        foreach ($userList as $ukey => $uvalue) {
            $email = $uvalue->email ?? '';
            if($email != ''){
                $res = $this->EmailModel->sendEmail($email,null,$subject,$message,null); 
                if($res){
                    echo "Email send successfully to ".$email."<br>";
                }else{
                    echo "Email send error!<br>";
                }
            }
        }
        echo "success.";
    }
    // Amli data to row table
    public function amliDataTransfer(){
        // $location_id = 1970;
        // ini_set('display_errors', '1');
        // error_reporting(E_ALL);
        $location_id = $this->input->get("location_id");
        if(!$location_id){
            echo "Location Id required!";
            return false;
        }
        $raw_table = "plc_floattable_".$location_id;
        $raw_amli_table = "plc_floattable_".$location_id."_amli";
        if(!$this->db->table_exists($raw_table)){
            echo $raw_table." Not found!";
            return false;
        }
        $current_date = date('Y-m-d',strtotime("-1 days"));
        $current_hour = date('H');
        $current_dateTimeChk = $current_date.' '.$current_hour.':00:00';

        $cond = '';
        $condQry = $this->db->query("SELECT created_at FROM $raw_table order by id desc limit 1");
        if($condQry->num_rows() > 0) {
            $condDate = $condQry->row()->created_at;
            $cond = ' WHERE created_at > "'.$condDate.'" ';
        } else {
            $cond = ' WHERE created_at >"'.$current_dateTimeChk.'" ';                                
        }
        if($location_id == 1970){
            $sql = "SELECT created_at,COUNT(tag774) AS tag775,tag774 FROM ".$raw_amli_table." ".$cond." GROUP BY MINUTE(created_at),DATE(created_at),HOUR(created_at),tag774";
            $bdata = $this->db->query($sql)->result();
            if(count($bdata) > 0) {
                // echo "<pre>";print_r($bdata);
                $this->db->insert_batch($raw_table, $bdata);
            }
        }
        if($location_id == 1969){
            $sql = "SELECT created_at,COUNT(tag772) AS tag773,tag772 FROM ".$raw_amli_table." ".$cond." GROUP BY MINUTE(created_at),DATE(created_at),HOUR(created_at),tag772";
            // echo $sql;
            $bdata = $this->db->query($sql)->result();
            if(count($bdata) > 0) {
                // echo "<pre>";print_r($bdata);
                $this->db->insert_batch($raw_table, $bdata);
            }
        }
        echo "success.";
    }
    // end
    /*
    *   @Nilesh 
    *   @29/05/2023 
    *   row report data transfer
    */
    public function rowDataTransfer(){
        $this->load->model("ThingsConnectModel");
        $module_id = $this->input->get("module_id");
        $machine_list = $this->IOTModel->moduleWiseLoction($module_id);
        // echo "<pre>";print_r($machine_list);exit();
        // echo $this->db->last_query();
        if(empty($machine_list) && $machine_list == false){
            echo "Location Not found!";
            return false;
        }
        $dataList = array();
        $module_data = $this->SitefunctionIot->get_data_by_id("modules","module_id",$module_id,"module_id,module_name,company_id",array(),"","","","row");
        $company_id = $module_data->company_id ?? 0;
        $today_date = date('Y-m-d');
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
        $shiftstarttime = $today_date.' '.$startTimett;
        $checkToday = date("Y-m-d H:i:s", strtotime(CURRENT_DATETIME." -1 hours"));
        if(strtotime($shiftstarttime) <= strtotime($checkToday)){
            $today_date = date('Y-m-d');
        }else{
            $today_date = date('Y-m-d',strtotime('-1 day'));
        }
        // echo $today_date;
        // echo "<br>";
        $last_hour = date("Y-m-d H:i:s",strtotime(CURRENT_DATETIME." -1 hours"));
        // echo $last_hour;exit();

        // $shift_data = $this->ThingsConnectModel->get_current_shift_data($company_id,$today_date);
        $shift_data = $this->SitefunctionIot->get_shift_hours($company_id,$today_date,$last_hour);
        // echo $this->db->last_query();
        // echo "<br>";
        // echo "<pre>";print_r($shift_data);exit();
        // exit();
        if(empty($shift_data)){
            echo "Shift Data Not Found!";
            return false;
        }
        $fromdate = $shift_data->starttime ?? '';
        $todate = $shift_data->endtime ?? '';
        $shift_id = $shift_data->shift_id ?? 0;
        $shift_name = $shift_data->shift_name ?? '';
        $available_minutes = $shift_data->available_minutes ?? 0;
        $npa_time = $shift_data->npa_time ?? 0;
        $hour_id = $shift_data->hour_id ?? 0;
        $minutes_wise_npa = 0;
       
        // echo $fromdate.' '.$todate;exit();
        foreach ($machine_list as $key => $row) {
            $tablename = "plc_floattable_".$row->location_id."_countbool"; 
            $resource_name = $row->location_name ?? '';
            // get boolean tag machine status 
            $tagdata = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$row->location_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row") ?? "";
            if(empty($tagdata)){
                continue;
            }
            $tag_id = !empty($tagdata) ? 'tag'.$tagdata->tag_id : '';
            $tagid = !empty($tagdata) ? $tagdata->tag_id : '';

            // get production tag 
            $prodTagData = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$row->location_id, 'parameter_datatype'=>1,'parameter_name'=>'counter')) ?? "";
            if(empty($prodTagData)){
                continue;
            }
            $production_tag = "";
            $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag".$prodTagData->tag_id."' ");
            if($rCheck->num_rows() > 0) {
                $production_tag = "tag".$prodTagData->tag_id;
            }
            if($production_tag == ""){
                continue;
            }
            $check_already = $this->SitefunctionIot->get_data_by_id("tbl_hourly_production_data","resource_id",$row->location_id,"",array("DATE(report_date)"=>$today_date,"starttime_working >= "=>$fromdate,"endtime_working <= "=>$todate));
            // $check_already = "";
            if(empty($check_already)){
                $arg_array = array("resource_id"=>$row->location_id,"resource_name"=>$resource_name,"production_tag"=>$production_tag,'boolean_tag'=>$tag_id,"status_tag"=>$tagid,"hour_id"=>$hour_id,"fromdate"=>$fromdate,"todate"=>$todate,"today"=>$today_date,"shift_id"=>$shift_id,"shift_name"=>$shift_name,"available_minutes"=>$available_minutes);
                $data_array = $this->ThingsConnectModel->get_machine_wise_plan_data($arg_array);
                if(!empty($data_array)){
                    $this->db->insert_batch("tbl_hourly_production_data",$data_array);
                    $last_data = $data_array[0] ?? array();
                    if(!empty($last_data) && count($data_array) == 1) : 
                        $sft_start = $last_data->starttime_working ?? "";
                        $sft_end = $last_data->endtime_working ?? "";
                        if(!empty($sft_start) && strtotime($sft_start) >  strtotime($fromdate)){
                            $arg_array['fromdate'] = $fromdate;
                            $arg_array['todate'] = $sft_start;
                            $res_check = $this->SitefunctionIot->get_data_by_id("tbl_hourly_production_data","resource_id",$row->location_id,"",array("DATE(report_date)"=>$today_date,"starttime_working >= "=>$fromdate,"endtime_working <= "=>$sft_start));
                            if(empty($res_check)){
                                $result = $this->ThingsConnectModel->plannedNotExists($arg_array);
                                $res = $this->SitefunctionIot->insertData("tbl_hourly_production_data",$result);
                            }
                        }
                        if(!empty($sft_end) && strtotime($todate) >  strtotime($sft_end)){
                            $arg_array['fromdate'] = $sft_end;
                            $arg_array['todate'] = $todate;
                            $res_check = $this->SitefunctionIot->get_data_by_id("tbl_hourly_production_data","resource_id",$row->location_id,"",array("DATE(report_date)"=>$today_date,"starttime_working >= "=>$sft_end,"endtime_working <= "=>$todate));
                            if(empty($res_check)){
                                $result = $this->ThingsConnectModel->plannedNotExists($arg_array);
                                $res = $this->SitefunctionIot->insertData("tbl_hourly_production_data",$result);
                            }
                        }
                    endif;
                }else{
                    $res_check = $this->SitefunctionIot->get_data_by_id("tbl_hourly_production_data","resource_id",$row->location_id,"",array("DATE(report_date)"=>$today_date,"starttime_working >= "=>$fromdate,"endtime_working <= "=>$todate));
                    if(!empty($res_check)){

                    }else{
                        $result = $this->ThingsConnectModel->plannedNotExists($arg_array);
                        $res = $this->SitefunctionIot->insertData("tbl_hourly_production_data",$result);
                    }
                }
            }
        }
        echo "success.";
    }
    /*end */
    /*@Nilesh 11/08/2023 date wise data transfer */
    public function rowDataTransferDateWise(){
        return false;exit();
        $this->load->model("ThingsConnectModel");
        $module_id = $this->input->get("module_id");
        $datefilter = $this->input->get("datefilter");
        if(!empty($datefilter)){
            $today_date = date('Y-m-d',strtotime($datefilter));
        }else{
            $today_date = date('Y-m-d',strtotime('-1 day'));
        }
        $machine_list = $this->IOTModel->moduleWiseLoction($module_id);
        if(empty($machine_list) && $machine_list == false){
            echo "Machine list not found!";
            return false;
        }
        $dataList = array();
        $module_data = $this->SitefunctionIot->get_data_by_id("modules","module_id",$module_id,"module_id,module_name,company_id",array(),"","","","row");
        $company_id = $module_data->company_id ?? 0;
        $shift_hours = $this->ComputerVisionModel->shift_Hours_list($company_id,0);
        foreach ($machine_list as $key => $row) {
            $tablename = "plc_floattable_".$row->location_id."_countbool"; 
            $resource_name = $row->location_name ?? '';
            // get boolean tag machine status 
            $tagdata = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$row->location_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row") ?? "";
            if(empty($tagdata)){
                continue;
            }
            $tag_id = !empty($tagdata) ? 'tag'.$tagdata->tag_id : '';
            $tagid = !empty($tagdata) ? $tagdata->tag_id : '';

            // get production tag 
            $prodTagData = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$row->location_id, 'parameter_datatype'=>1,'parameter_name'=>'counter')) ?? "";
            if(empty($prodTagData)){
                continue;
            }
            $production_tag = "";
            $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag".$prodTagData->tag_id."' ");
            if($rCheck->num_rows() > 0) {
                $production_tag = "tag".$prodTagData->tag_id;
            }
            if($production_tag == ""){
                continue;
            }
            foreach ($shift_hours as $key => $srow){  
                $npa_time = $srow->npa_time ?? 0;
                $shift_id = $srow->shift_id ?? 0;
                $hour_id = $srow->id ?? 0;
                $shift_name = $srow->shift_name ?? '';
                $minutes_diff = !empty($srow->MinuteDiff) ? $srow->MinuteDiff : 0;
                $available_minutes = !empty($srow->MinuteDiff) ? $srow->MinuteDiff : 0;
                $reason_hours = !empty($srow->hour_start_time) ? date('H',strtotime($srow->hour_start_time)) : 0;
                $achivement = 0;
                $next_day = date('Y-m-d',strtotime($fromdate.'+1 day'));
                if($d_count > 0){
                    $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                    $formdate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_start_time));
                }else{
                    if(strtotime($srow->hour_start_time) >  strtotime($srow->hour_end_time) || $srow->hour_end_time == '23:59:59' ){
                        if($srow->hour_end_time == '23:59:59'){
                            $todate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_end_time));
                        }else{
                            $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                        }
                        $d_count++;
                    }else{
                        $todate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_end_time));
                    }
                    $formdate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_start_time));
                }
               /* $check_already = $this->SitefunctionIot->get_data_by_id("tbl_hourly_production_data","resource_id",$row->location_id,"",array("DATE(report_date)"=>$today_date,"starttime_working >= "=>$formdate,"endtime_working <= "=>$todate));
                if(empty($check_already)){
                    $arg_array = array("resource_id"=>$row->location_id,"production_tag"=>$production_tag,'boolean_tag'=>$tag_id,"status_tag"=>$tagid,"hour_id"=>$hour_id,"fromdate"=>$formdate,"todate"=>$todate,"today"=>$today_date,"shift_id"=>$shift_id);
                    $data_array = $this->ThingsConnectModel->get_machine_wise_plan_data($arg_array);
                    if(!empty($data_array)){
                        $this->db->insert_batch("tbl_hourly_production_data",$data_array);
                    }
                }*/
                $check_already = $this->SitefunctionIot->get_data_by_id("tbl_hourly_production_data","resource_id",$row->location_id,"",array("DATE(report_date)"=>$today_date,"starttime_working >= "=>$formdate,"endtime_working <= "=>$todate));
                // echo "<pre>";print_r($check_already);exit();
                if(empty($check_already)){
                    $arg_array = array("resource_id"=>$row->location_id,"resource_name"=>$resource_name,"production_tag"=>$production_tag,'boolean_tag'=>$tag_id,"status_tag"=>$tagid,"hour_id"=>$hour_id,"fromdate"=>$formdate,"todate"=>$todate,"today"=>$today_date,"shift_id"=>$shift_id,"shift_name"=>$shift_name,"available_minutes"=>$available_minutes);
                    $data_array = $this->ThingsConnectModel->get_machine_wise_plan_data($arg_array);
                    if(!empty($data_array)){
                        $this->db->insert_batch("tbl_hourly_production_data",$data_array);
                    }else{
                        $res_check = $this->SitefunctionIot->get_data_by_id("tbl_hourly_production_data","resource_id",$row->location_id,"",array("DATE(report_date)"=>$today_date,"starttime_working >= "=>$formdate,"endtime_working <= "=>$todate));
                        if(!empty($res_check)){

                        }else{
                            $result = $this->ThingsConnectModel->plannedNotExists($arg_array);
                            $res = $this->SitefunctionIot->insertData("tbl_hourly_production_data",$result);
                        }
                    }
                }
            }
            // echo "machine status tag => ".$tag_id." production tag => ".$production_tag.'<br>';
        }
        echo "success.";
    }
    /*@Nilesh 13/09/2023
    @transfer data machine wise     
    */
    public function singleMachineTransform(){
        $this->load->model("ThingsConnectModel");
        $location_id = $this->input->get("location_id");
        $datefilter = $this->input->get("datefilter");
        if(!empty($datefilter)){
            $today_date = date('Y-m-d',strtotime($datefilter));
        }else{
            $today_date = date('Y-m-d',strtotime('-1 day'));
        }
        // $machine_list = $this->IOTModel->moduleWiseLoction($module_id);
        $location = $this->SitefunctionIot->get_data_by_id("locations","location_id",$location_id,"location_id,company_id,location_name",array("deleted_at"=>"0000-00-00 00:00:00","compatibility_status"=>"1"))[0] ?? "";
        if(empty($location)){
            echo "Machine list not found!";
            return false;
        }
        $dataList = array();
        $company_id = $location->company_id ?? 0;
        $shift_hours = $this->ComputerVisionModel->shift_Hours_list($company_id,0);
        // echo "<pre>";print_r($shift_hours);exit();
        $tablename = "plc_floattable_".$location_id."_countbool"; 
        $resource_name = $location->location_name ?? '';
        // get boolean tag machine status 
        $tagdata = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row") ?? "";
        if(empty($tagdata)){
            echo "Virtual Boolean tag not found!";
            return false;
        }
        $tag_id = !empty($tagdata) ? 'tag'.$tagdata->tag_id : '';
        $tagid = !empty($tagdata) ? $tagdata->tag_id : '';

        // get production tag 
        $prodTagData = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$location_id, 'parameter_datatype'=>1,'parameter_name'=>'counter')) ?? "";
        if(empty($prodTagData)){
            echo "Production Counter tag not found!";
            return false;
        }
        $production_tag = "";
        $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag".$prodTagData->tag_id."' ");
        if($rCheck->num_rows() > 0) {
            $production_tag = "tag".$prodTagData->tag_id;
        }
        if($production_tag == ""){
            echo "Production Counter tag not found In ".$tablename;
            return false;
        }
        $d_count = 0;
        foreach ($shift_hours as $key => $srow){  
            $npa_time = $srow->npa_time ?? 0;
            $shift_id = $srow->shift_id ?? 0;
            $hour_id = $srow->id ?? 0;
            $shift_name = $srow->shift_name ?? '';
            $minutes_diff = !empty($srow->MinuteDiff) ? $srow->MinuteDiff : 0;
            $available_minutes = !empty($srow->MinuteDiff) ? $srow->MinuteDiff : 0;
            $reason_hours = !empty($srow->hour_start_time) ? date('H',strtotime($srow->hour_start_time)) : 0;
            $achivement = 0;
            $next_day = date('Y-m-d',strtotime($today_date.'+1 day'));
            if($d_count > 0){
                $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                $formdate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_start_time));
            }else{
                if(strtotime($srow->hour_start_time) >  strtotime($srow->hour_end_time) || $srow->hour_end_time == '23:59:59' ){
                    if($srow->hour_end_time == '23:59:59'){
                        $todate = date('Y-m-d H:i:s',strtotime($today_date.' '.$srow->hour_end_time));
                    }else{
                        $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                    }
                    $d_count++;
                }else{
                    $todate = date('Y-m-d H:i:s',strtotime($today_date.' '.$srow->hour_end_time));
                }
                $formdate = date('Y-m-d H:i:s',strtotime($today_date.' '.$srow->hour_start_time));
            }
            $checkToday = date("Y-m-d H:i:s", strtotime(CURRENT_DATETIME." -1 hours"));
            if(strtotime($checkToday) <= strtotime($formdate)){
                echo "date can not greter then current datetime ".$formdate."<br>";
                continue;
            }

            $check_already = $this->SitefunctionIot->get_data_by_id("tbl_hourly_production_data","resource_id",$location_id,"",array("DATE(report_date)"=>$today_date,"starttime_working >= "=>$formdate,"endtime_working <= "=>$todate));
            // $check_already = "";
            if(empty($check_already)){
                $arg_array = array("resource_id"=>$location_id,"resource_name"=>$resource_name,"production_tag"=>$production_tag,'boolean_tag'=>$tag_id,"status_tag"=>$tagid,"hour_id"=>$hour_id,"fromdate"=>$formdate,"todate"=>$todate,"today"=>$today_date,"shift_id"=>$shift_id,"shift_name"=>$shift_name,"available_minutes"=>$available_minutes);
                $data_array = $this->ThingsConnectModel->get_machine_wise_plan_data($arg_array);
                // echo $this->db->last_query();
                // echo "<br>";
                if(!empty($data_array)){
                    $this->db->insert_batch("tbl_hourly_production_data",$data_array);
                    $last_data = $data_array[0] ?? array();
                    if(!empty($last_data) && count($data_array) == 1) : 
                        $sft_start = $last_data->starttime_working ?? "";
                        $sft_end = $last_data->endtime_working ?? "";
                        if(!empty($sft_start) && strtotime($sft_start) >  strtotime($formdate)){
                            $arg_array['fromdate'] = $formdate;
                            $arg_array['todate'] = $sft_start;
                            $res_check = $this->SitefunctionIot->get_data_by_id("tbl_hourly_production_data","resource_id",$location_id,"",array("DATE(report_date)"=>$today_date,"starttime_working >= "=>$formdate,"endtime_working <= "=>$sft_start));
                            if(empty($res_check)){
                                $result = $this->ThingsConnectModel->plannedNotExists($arg_array);
                                $res = $this->SitefunctionIot->insertData("tbl_hourly_production_data",$result);
                            }
                        }
                        if(!empty($sft_end) && strtotime($todate) >  strtotime($sft_end)){
                            $arg_array['fromdate'] = $sft_end;
                            $arg_array['todate'] = $todate;
                            $res_check = $this->SitefunctionIot->get_data_by_id("tbl_hourly_production_data","resource_id",$location_id,"",array("DATE(report_date)"=>$today_date,"starttime_working >= "=>$sft_end,"endtime_working <= "=>$todate));
                            if(empty($res_check)){
                                $result = $this->ThingsConnectModel->plannedNotExists($arg_array);
                                $res = $this->SitefunctionIot->insertData("tbl_hourly_production_data",$result);
                            }
                        }
                    endif;
                }else{
                    $res_check = $this->SitefunctionIot->get_data_by_id("tbl_hourly_production_data","resource_id",$location_id,"",array("DATE(report_date)"=>$today_date,"starttime_working >= "=>$formdate,"endtime_working <= "=>$todate));
                    if(!empty($res_check)){

                    }else{
                        $result = $this->ThingsConnectModel->plannedNotExists($arg_array);
                        $res = $this->SitefunctionIot->insertData("tbl_hourly_production_data",$result);
                    }
                }
            }
        }
            // echo "machine status tag => ".$tag_id." production tag => ".$production_tag.'<br>';
        echo "success.";
    }
    // end
    public function dateRangeDataUpdate(){
        // return false;
        $this->load->model("ThingsConnectModel");
        $location_id = $this->input->get("location_id");
        $fromdate = $this->input->get("fromdate");
        $today = $this->input->get("todate");
        $location = $this->SitefunctionIot->get_data_by_id("locations","location_id",$location_id,"location_id,company_id,location_name",array("deleted_at"=>"0000-00-00 00:00:00","compatibility_status"=>"1"))[0] ?? "";
        if(empty($location)){
            echo "Machine list not found!";
            return false;
        }
        $dataList = array();
        $company_id = $location->company_id ?? 0;
        $shift_hours = $this->ComputerVisionModel->shift_Hours_list($company_id,0);
        // echo "<pre>";print_r($shift_hours);exit();
        $tablename = "plc_floattable_".$location_id."_countbool"; 
        $resource_name = $location->location_name ?? '';
        // get boolean tag machine status 
        $tagdata = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row") ?? "";
        if(empty($tagdata)){
            echo "Virtual Boolean tag not found!";
            return false;
        }
        $tag_id = !empty($tagdata) ? 'tag'.$tagdata->tag_id : '';
        $tagid = !empty($tagdata) ? $tagdata->tag_id : '';

        // get production tag 
        $prodTagData = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$location_id, 'parameter_datatype'=>1,'parameter_name'=>'counter')) ?? "";
        if(empty($prodTagData)){
            echo "Production Counter tag not found!";
            return false;
        }
        $production_tag = "";
        $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag".$prodTagData->tag_id."' ");
        if($rCheck->num_rows() > 0) {
            $production_tag = "tag".$prodTagData->tag_id;
        }
        if($production_tag == ""){
            echo "Production Counter tag not found In ".$tablename;
            return false;
        }
        $startTime = strtotime($fromdate);
        $endTime = strtotime($today);
        for ( $i = $startTime; $i <= $endTime; $i = $i + 86400 ) {
            $today_date = date('Y-m-d', $i);
            $d_count = 0;
            foreach ($shift_hours as $key => $srow){  
                $npa_time = $srow->npa_time ?? 0;
                $shift_id = $srow->shift_id ?? 0;
                $hour_id = $srow->id ?? 0;
                $shift_name = $srow->shift_name ?? '';
                $minutes_diff = !empty($srow->MinuteDiff) ? $srow->MinuteDiff : 0;
                $available_minutes = !empty($srow->MinuteDiff) ? $srow->MinuteDiff : 0;
                $reason_hours = !empty($srow->hour_start_time) ? date('H',strtotime($srow->hour_start_time)) : 0;
                $achivement = 0;
                $next_day = date('Y-m-d',strtotime($today_date.'+1 day'));
                if($d_count > 0){
                    $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                    $formdate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_start_time));
                }else{
                    if(strtotime($srow->hour_start_time) >  strtotime($srow->hour_end_time) || $srow->hour_end_time == '23:59:59' ){
                        if($srow->hour_end_time == '23:59:59'){
                            $todate = date('Y-m-d H:i:s',strtotime($today_date.' '.$srow->hour_end_time));
                        }else{
                            $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                        }
                        $d_count++;
                    }else{
                        $todate = date('Y-m-d H:i:s',strtotime($today_date.' '.$srow->hour_end_time));
                    }
                    $formdate = date('Y-m-d H:i:s',strtotime($today_date.' '.$srow->hour_start_time));
                }
                $checkToday = date("Y-m-d H:i:s", strtotime(CURRENT_DATETIME." -1 hours"));
                if(strtotime($checkToday) <= strtotime($formdate)){
                    echo "date can not greter then current datetime ".$formdate."<br>";
                    continue;
                }
                // echo "fromdate = ".$formdate."  todate = ".$todate."<br>";
                $check_already = $this->SitefunctionIot->get_data_by_id("tbl_hourly_production_data","resource_id",$location_id,"",array("DATE(report_date)"=>$today_date,"starttime_working >= "=>$formdate,"endtime_working <= "=>$todate));
                if(empty($check_already)){
                    $arg_array = array("resource_id"=>$location_id,"resource_name"=>$resource_name,"production_tag"=>$production_tag,'boolean_tag'=>$tag_id,"status_tag"=>$tagid,"hour_id"=>$hour_id,"fromdate"=>$formdate,"todate"=>$todate,"today"=>$today_date,"shift_id"=>$shift_id,"shift_name"=>$shift_name,"available_minutes"=>$available_minutes);
                    $data_array = $this->ThingsConnectModel->get_machine_wise_plan_data($arg_array);
                    // echo $this->db->last_query();
                    // echo "<br>";
                    if(!empty($data_array)){
                        $this->db->insert_batch("tbl_hourly_production_data",$data_array);
                        $last_data = $data_array[0] ?? array();
                        if(!empty($last_data) && count($data_array) == 1) : 
                            $sft_start = $last_data->starttime_working ?? "";
                            $sft_end = $last_data->endtime_working ?? "";
                            if(!empty($sft_start) && strtotime($sft_start) >  strtotime($formdate)){
                                $arg_array['fromdate'] = $formdate;
                                $arg_array['todate'] = $sft_start;
                                $res_check = $this->SitefunctionIot->get_data_by_id("tbl_hourly_production_data","resource_id",$location_id,"",array("DATE(report_date)"=>$today_date,"starttime_working >= "=>$formdate,"endtime_working <= "=>$sft_start));
                                if(empty($res_check)){
                                    $result = $this->ThingsConnectModel->plannedNotExists($arg_array);
                                    $res = $this->SitefunctionIot->insertData("tbl_hourly_production_data",$result);
                                }
                            }
                            if(!empty($sft_end) && strtotime($todate) >  strtotime($sft_end)){
                                $arg_array['fromdate'] = $sft_end;
                                $arg_array['todate'] = $todate;
                                $res_check = $this->SitefunctionIot->get_data_by_id("tbl_hourly_production_data","resource_id",$location_id,"",array("DATE(report_date)"=>$today_date,"starttime_working >= "=>$sft_end,"endtime_working <= "=>$todate));
                                if(empty($res_check)){
                                    $result = $this->ThingsConnectModel->plannedNotExists($arg_array);
                                    $res = $this->SitefunctionIot->insertData("tbl_hourly_production_data",$result);
                                }
                            }
                        endif;
                    }else{
                        $res_check = $this->SitefunctionIot->get_data_by_id("tbl_hourly_production_data","resource_id",$location_id,"",array("DATE(report_date)"=>$today_date,"starttime_working >= "=>$formdate,"endtime_working <= "=>$todate));
                        if(!empty($res_check)){

                        }else{
                            $result = $this->ThingsConnectModel->plannedNotExists($arg_array);
                            $res = $this->SitefunctionIot->insertData("tbl_hourly_production_data",$result);
                        }
                    }
                }
            }
        }
            // echo "machine status tag => ".$tag_id." production tag => ".$production_tag.'<br>';
        echo "success.";
    }
    /*
    @Nilesh 02/08/2023 
    @OnChange data transfer to quarter
    */
    public function onChangeDatatransferQuarter(){
        // get list of parameter required
        $company_id = $this->input->get("company_id");
        $resource_id = $this->input->get('resource_id');
        $q_count = $this->input->get("quarter_type");
        $year = $this->input->get("year");
        // $this->addCronLog(4,$company_id);
        if(!$q_count || !$company_id){
            echo "quarter type and company required!";
            return false;
        }
        // get location list 
        $sql_q = "SELECT location_id,company_id FROM locations WHERE company_id = ".$company_id." AND location_status = 1 AND on_change_status = '1' AND deleted_at = '0000-00-00 00:00:00'";
        if(!empty($resource_id) && $resource_id > 0){
            $sql_q .= " AND location_id = ".$resource_id;
        }
        $res = $this->db->query($sql_q); 
        $locationList = "";
        if($res->num_rows() > 0){
            $locationList = $res->result();   
        }
        if(!empty($locationList) && $locationList != false){
            if(!$year){
                $year = date("Y");
            }
            foreach ($locationList as $key => $lrow) {
                // check location wise table exists 
                $row_table = "plc_floattable_".$lrow->location_id;
                $dashboard_table = "plc_floattable_".$lrow->location_id."_dashboard";
                $boolean_table = "plc_floattable_".$lrow->location_id."_boolean_dashboard";
                $on_change_table = "plc_floattable_".$lrow->location_id."_onchange";
                $month = "";
                if(!$this->db->table_exists($on_change_table)){
                    echo $on_change_table." Not exits in Database!<br>";
                    continue;
                }
                // generate quarter wise date filter 
                if($q_count == "q1"){
                    $enddate = date($year.'-03-31');
                    $start_date = date($year.'-01-01');
                    $month = "01";
                }
                if($q_count == "q2"){
                    $enddate = date($year.'-06-30');
                    $start_date = date($year.'-04-01');
                    $month = "04";
                }
                if($q_count == "q3"){
                    $enddate = date($year.'-09-30');
                    $start_date = date($year.'-07-01');
                    $month = "07";
                }
                if($q_count == "q4"){
                    $enddate = date($year.'-12-31');
                    $start_date = date($year.'-10-01');
                    $month = "10";
                }
                if(!$month && !$enddate && !$start_date){
                    echo "Invalid quarter!<br>";
                    continue;
                }

                $temp_month = date("m",strtotime($start_date));
                // create quarter base dyamic table 
                $table_name = "plc_floattable_onchange_".$lrow->location_id."_".$q_count."_".$year;
                // get total count of rows 
                $where_sql = "  DATE(created_at) between '".$start_date."' AND '".$enddate."'";
                $dCheck = $this->db->where($where_sql)->get($on_change_table);
                $number_row = $dCheck->num_rows() ?? 0;
                $icount = ceil($number_row / 10000);
                // echo $this->db->last_query();exit();
                if($icount > 0){
                    // delete row form row table if already row transform form quarter table 
                    if(!$this->db->table_exists($table_name)){
                        $sql = "CREATE TABLE ".$table_name." LIKE ".$on_change_table;
                        $res = $this->db->query($sql);
                    }
                    $this->db->where("id IN (SELECT id FROM ".$table_name." WHERE DATE(created_at) between '".$start_date."' AND '".$enddate."')", NULL, FALSE);
                    $this->db->delete($on_change_table);
                    for ($i=1; $i <= $icount; $i++) { 
                        $wh_not_id = "";
                        if($this->db->table_exists($table_name)){
                            $wh_not_id = " AND id NOT IN(SELECT id FROM ".$table_name.")";
                        }
                        // get 10000 record of every for loop equestion wise
                        $result_set = $this->db->where($where_sql.$wh_not_id)->order_by('id','ASC')->limit(10000)->get($on_change_table)->result();
                        if (!empty($result_set) && count($result_set) > 0 ){
                            $checkTableList = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list","resource_id",$lrow->location_id,"*",array("company_id"=>$lrow->company_id,"table_name_quarter_name"=>$table_name,"qtr_q"=>$q_count,"table_type"=>"onchange"));
                            if(!$checkTableList){
                                $dataArray = array(
                                    "company_id" => $lrow->company_id,
                                    "resource_id" => $lrow->location_id,
                                    "table_name_row" => $row_table,
                                    "table_name_dashboard" => $dashboard_table,
                                    "table_name_boolean" => $boolean_table,
                                    "table_name_quarter_name" => $table_name,
                                    "table_name_onchange"=> $on_change_table,
                                    "table_type" => "onchange",
                                    "qtr_year" => $year,
                                    "qtr_month" => $temp_month,
                                    "qtr_q" => $q_count,
                                    "created_at" => CURRENT_DATETIME,
                                    "updated_at" => CURRENT_DATETIME,
                                );
                                $this->Sitefunction->insertData("plc_floattable_table_list",$dataArray);
                            }
                            if(!empty($result_set) && count($result_set) > 0){
                                $this->db->insert_batch($table_name, $result_set);
                            }
                            // delete from row table
                            $this->db->where("id IN (SELECT id FROM ".$on_change_table." WHERE DATE(created_at) between '".$start_date."' AND '".$enddate."')", NULL, FALSE);
                            $this->db->delete($on_change_table);
                            echo "<strong>data transfer successfully. Table Name => ".$on_change_table."</strong><br>";
                        }else{
                            echo "<strong>No data found from ".$on_change_table."</strong><br>";
                        }
                    }
                }else{
                    echo "<strong>No data found from ".$on_change_table."</strong><br>";
                }
            }
        }else{
            echo "location not found!";
            return false;
        }
        echo "success";
    }
    /*End*/
    /*@Nilesh 04/08/2023
    *@ MIS Hourly Report Data update
    */
    public function updateMISHourlyData(){
        $module_id = $this->input->get("module_id");
        $today_date = date('Y-m-d',strtotime('-1 day'));
        if(empty($module_id)){
            echo "Module Id required!";
            return false;
        }
        $machine_list = $this->IOTModel->moduleWiseLoction($module_id);
        if(empty($machine_list)){
            echo "Loction not found!";
            return false;
        }
        $this->load->model('ThingsConnectModel');
        $locaiton_data = $this->Sitefunction->getIdWiseData("locations","location_id",$machine_list[0]->location_id);
        $company_id = $locaiton_data->company_id ?? 0;
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
        $shiftstarttime = $today_date.' '.$startTimett;
        $checkToday = strtotime(CURRENT_DATETIME);
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d',strtotime('-1 day'));
        }else{
            $fromdate = date('Y-m-d',strtotime('-2 day'));
        }
        // echo $fromdate;exit();
        foreach ($machine_list as $key => $row) {
            $tablename = "plc_floattable_".$row->location_id."_countbool";
            $arg_array = array("resource_id"=>$row->location_id,"tablename"=>$tablename);
            $location_data = $this->ThingsConnectModel->getdata_resource_wise($arg_array,$fromdate);
            if(!empty($location_data)){
                foreach ($location_data as $key => $lrow) {
                    $checkRowStatus = $this->SitefunctionIot->get_data_by_id("tbl_hourly_production_mis_data","location_id",$row->location_id,"*",array("report_date"=>date('Y-m-d',strtotime($lrow->fromdate)),"shift_hour"=>$lrow->shift_hours,"report_type"=>"hourly"));
                    if(!empty($checkRowStatus)){
                        continue;
                    }
                    $actual_weight_new = (!empty($lrow->actual_production) ? ($lrow->actual_production * 9) : 0);
                    $machine_data = array(
                        "location_id" => $row->location_id,
                        "report_date" => date('Y-m-d',strtotime($lrow->fromdate)),
                        // "shift_id" => $lrow->fromdate,
                        "shift_name" => $lrow->shift_name,
                        "shift_hour" => $lrow->shift_hours,
                        "location_name" => $lrow->location_name ?? '',
                        "model_name" => $lrow->model_name ?? '',
                        "fg_sap_code" => $lrow->sap_code ?? '',
                        "uptime" => $lrow->uptime ?? 0,
                        "available_minutes" => $lrow->minutes_diff ?? 0,
                        "plan_production" => $lrow->plan_production ?? 0,
                        "production_weight" => $lrow->production_weight ?? 0,
                        "actual_production" => $lrow->actual_production ?? 0,
                        "actual_weight" => $actual_weight_new ?? 0,
                        "shots" => $lrow->total_shot ?? 0,
                        "difference" => $lrow->difference ?? 0,
                        "achievement" => $lrow->achivement ?? 0,
                        "total_rejection" => $lrow->total_rejection ?? 0,
                        "rejection_percentage" => $lrow->rejection_parc ?? 0,
                        // "rejection_reason" => $lrow->minutes_diff,
                        "stop_time" => $lrow->total_downtime ?? 0,
                        "downtime" => $lrow->downtime_new ?? 0,
                        "downtime_percentage" => $lrow->downtime_parcentage ?? 0,
                        // "downtime_reason" => $lrow->minutes_diff,
                        "oee_total" => $lrow->total_oee ?? 0,
                        "availability" => $lrow->availability_total ?? 0,
                        "performance" => $lrow->parformance_today ?? 0,
                        "quality" => $lrow->total_quality ?? 0,
                        "report_type" => 'hourly',
                        "created_at" => CURRENT_DATETIME,
                        "updated_at" => CURRENT_DATETIME,
                    );
                    $this->SitefunctionIot->insertData("tbl_hourly_production_mis_data",$machine_data);
                }
            }
        }
        echo "success.";
        return true;
    }
    /*
    *@Nilesh 04/08/2023
    *MIS Daily Reprot Data Update
    */
    public function updateMISHDailyData(){
        $module_id = $this->input->get("module_id");
        $today_date = date('Y-m-d',strtotime('-1 day'));
        if(empty($module_id)){
            echo "Module Id required!";
            return false;
        }
        $machine_list = $this->IOTModel->moduleWiseLoction($module_id);
        if(empty($machine_list)){
            echo "Loction not found!";
            return false;
        }
        $this->load->model('ThingsConnectModel');
        $locaiton_data = $this->Sitefunction->getIdWiseData("locations","location_id",$machine_list[0]->location_id);
        $company_id = $locaiton_data->company_id ?? 0;
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
        $shiftstarttime = $today_date.' '.$startTimett;
        $checkToday = strtotime(CURRENT_DATETIME);
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d',strtotime('-1 day'));
        }else{
            $fromdate = date('Y-m-d',strtotime('-2 day'));
        }
        // echo $fromdate;exit();
        foreach ($machine_list as $key => $row) {
            $tablename = "plc_floattable_".$row->location_id."_countbool";
            $arg_array = array("resource_id"=>$row->location_id,"tablename"=>$tablename);
            $location_data = $this->ThingsConnectModel->dayWiseProductionData($arg_array,$fromdate,$fromdate);
            // echo "<pre>";print_r($location_data);exit();
            if(!empty($location_data)){
                foreach ($location_data as $key => $lrow) {
                    $checkRowStatus = $this->SitefunctionIot->get_data_by_id("tbl_hourly_production_mis_data","location_id",$row->location_id,"*",array("report_date"=>date('Y-m-d',strtotime($lrow->shift_date)),"report_type"=>"daily"));
                    if(!empty($checkRowStatus)){
                        continue;
                    }
                    $actual_weight_new = (!empty($lrow->actual_production) ? ($lrow->actual_production * 9) : 0);
                    $machine_data = array(
                        "location_id" => $row->location_id,
                        "report_date" => date('Y-m-d',strtotime($lrow->shift_date)),
                        // "shift_id" => $lrow->fromdate,
                        "shift_name" => '',
                        "fromdate" => $lrow->md_starttime,
                        "todate" => $lrow->md_endtime,
                        // "shift_hour" => $lrow->shift_hours,
                        "location_name" => $lrow->machine_name ?? '',
                        "model_name" => $lrow->mould_name ?? '',
                        "fg_sap_code" => $lrow->sap_code ?? '',
                        "uptime" => $lrow->uptime_new ?? 0,
                        "available_minutes" => $lrow->avaliable_minutes ?? 0,
                        "plan_production" => $lrow->total_planned_production ?? 0,
                        "production_weight" => $lrow->production_weight ?? 0,
                        "actual_production" => $lrow->total_actual_production ?? 0,
                        // "actual_weight" => $actual_weight_new ?? 0,
                        "shots" => $lrow->total_shot ?? 0,
                        "difference" => $lrow->total_difference ?? 0,
                        "achievement" => $lrow->total_achivement ?? 0,
                        "total_rejection" => $lrow->total_rejection ?? 0,
                        "rejection_percentage" => $lrow->rejection_parcentage ?? 0,
                        "rejection_reason" => $lrow->rejection_reason ?? '',
                        "stop_time" => $lrow->total_downtime ?? 0,
                        "downtime" => $lrow->downtime_new ?? 0,
                        "downtime_percentage" => $lrow->downtime_parcentage ?? 0,
                        "downtime_reason" => $lrow->downtime_reason ?? '',
                        "oee_total" => $lrow->total_oee ?? 0,
                        "availability" => $lrow->availability_total ?? 0,
                        "performance" => $lrow->parformance_today ?? 0,
                        "quality" => $lrow->total_quality ?? 0,
                        "report_type" => 'daily',
                        "created_at" => CURRENT_DATETIME,
                        "updated_at" => CURRENT_DATETIME,
                    );
                    $this->SitefunctionIot->insertData("tbl_hourly_production_mis_data",$machine_data);
                }
            }
        }
        echo "success.";
        return true;
    }
    /*End*/
    /*@Nilesh 07/08/2023
    *plan production transfer date wise 
    */
    public function planProductionUpdateDateWise(){
        $this->load->model("ThingsConnectModel");
        $this->load->model("DigitalTwinModel");
        $today_date = date('Y-m-d');
        $company_id = $this->input->get("company_id");
        $resource_id = $this->input->get("resource_id");
        $fromdate_filter = $this->input->get("fromdate");
        if(!$company_id){
            echo "Company Id required!";
            return false;
        }

        $this->addCronLog(24,$company_id);
        $where_array = array("location_status"=>"1","compatibility_status"=>"1","deleted_at"=>"0000-00-00 00:00:00");
        if(!empty($resource_id) && $resource_id > 0){
            $where_array['location_id'] = $resource_id;
        }
        $locationList = $this->SitefunctionIot->get_data_by_id("locations","company_id",$company_id,"*",$where_array);
        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");

        $shiftstarttime = !empty($shiftStart->start_time) ? $today_date.' '.$shiftStart->start_time : '';
        $checkToday = strtotime(CURRENT_DATETIME); // CURRENT_DATETIME
        if(!empty($fromdate_filter)){
            $fromdate = date('Y-m-d',strtotime($fromdate_filter));
        }else{
            if(strtotime($shiftstarttime) <= $checkToday){
                $fromdate = date('Y-m-d');
            }else{
                $fromdate = date('Y-m-d',strtotime('-1 day'));
            }
        }
        $shift_hours = $this->ComputerVisionModel->shift_Hours_list($company_id,0);
        if(!$locationList || !$shift_hours){
            echo "error data not found!";
            return false;
        }
        $today = date('l', strtotime($fromdate));
        $holiday_data = $this->SitefunctionIot->get_data_by_id("tbl_shift_holidays","company_id",$company_id,"*",array("deleted_at"=>"0000-00-00 00:00:00","holiday_date"=>$fromdate),"","","","row");
        if(!empty($holiday_data) && $holiday_data != false){
            echo $holiday_data->holiday_remark.' Holiday date '.$holiday_data->holiday_date.'.';
            return false;exit();
        }
        $planned_typet = $this->SitefunctionIot->get_data_by_id("companies","company_id",$company_id,"production_planning_type as planned_type",array(),"","","","row");
        $planned_type = !empty($planned_typet) ? $planned_typet->planned_type : 'time'; 
        $ncount = 0; 

        foreach ($locationList as $lkey => $lrow) {
            $location_id = $lrow->location_id;
            $location_name = $lrow->location_name ?? '';
            $d_count = 0;
            foreach ($shift_hours as $key => $srow) {  
                $minutes_diff = !empty($srow->MinuteDiff) ? $srow->MinuteDiff : 0;
                $npa_diff = !empty($srow->npa_time) ? $srow->npa_time : 0;
                $hourly_prod = 0;
                $active_cavities = 1;
                $mould_name = '';
                $reason_hours = !empty($srow->hour_start_time) ? date('H',strtotime($srow->hour_start_time)) : 0;
                $next_day = date('Y-m-d',strtotime($fromdate.'+1 day'));
                if($d_count > 0){
                    $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                    $formdate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_start_time));
                }else{
                    if(strtotime($srow->hour_start_time) >  strtotime($srow->hour_end_time) || $srow->hour_end_time == '23:59:59' ){
                        if($srow->hour_end_time == '23:59:59'){
                            $todate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_end_time));
                        }else{
                            $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                        }
                        $d_count++;
                    }else{
                        $todate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_end_time));
                    }
                    $formdate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_start_time));
                }
                $current_hour = CURRENT_DATETIME;
                if(strtotime($current_hour) >= strtotime($formdate) && strtotime($current_hour) >= strtotime($todate)){
                    // echo "current datetime = ".$current_hour." Fromdatetime = ".$formdate." Todatetime = ".$todate;

                    $arr_arg = array("resource_id"=>$location_id,"fromdate"=>$formdate,"todate"=>$todate,"planned_type"=>$planned_type,"planned_date"=>$fromdate);
                    $plannedProd_data = $this->ThingsConnectModel->getplanned_list($arr_arg);
                    // echo $this->db->last_query();
                    $dataList = array();
                    if(!empty($plannedProd_data)) {
                        // echo "<pre>";print_r($plannedProd_data);exit;
                        foreach ($plannedProd_data as $pkey => $prow) { 
                            if($prow->cron_status == 0){
                                $this->Sitefunction->updateData("tbl_production_planning","id",$prow->id,array("cron_status"=>1));
                            }
                            $model_id = !empty($prow->mould_id) ? $prow->mould_id : 0;
                            $model_data = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$model_id,"*",array(),"","","","row");
                            $mould_name = !empty($model_data) ? $model_data->mould_name : '';
                            $active_cavities = !empty($model_data) ? $model_data->active_cavities : 1;
                            $ideal_cycle_time = !empty($model_data) ? $model_data->ideal_cycle_time / 60000 : 1;
                            $planproduction = !empty($prow->total_plan_production) ? $prow->total_plan_production : 0;
                            $starttimeWorking = "";
                            $endtimeWorking = "";
                            if(strtotime($formdate) > strtotime($prow->startdate)){
                                $starttimeWorking = $formdate; 
                            }else{
                                $starttimeWorking = $prow->startdate; 
                            }
                            if(strtotime($todate) < strtotime($prow->enddate)){
                                $endtimeWorking = $todate; 
                            }else{
                                $endtimeWorking = $prow->enddate; 
                            }

                            $check_enxtended_plan = $this->ThingsConnectModel->planned_exteded_list($prow->id,$formdate,$todate);
                            $extended_start = "";
                            if(!empty($check_enxtended_plan)){
                                $extended_start = $check_enxtended_plan->last_end_time;
                                $extended_end = $check_enxtended_plan->current_end_time;
                                $endtimeWorking = strtotime($endtimeWorking) <= strtotime($extended_start) ? $endtimeWorking : $extended_start;
                                $plan_ext_start = strtotime($formdate) >= strtotime($extended_start) ? $formdate : $extended_start;
                                $plan_ext_end = strtotime($todate) <= strtotime($extended_end) ? $todate : $extended_end;
                                $eto_time = strtotime($plan_ext_end);
                                $efrom_time = strtotime($plan_ext_start);
                                $eworking_data_min = round(abs($eto_time - $efrom_time) / 60);
                                $etotal_npa_minutes_wise = 0;
                                if($npa_diff > 0){
                                    $fromtime1 = strtotime($formdate);
                                    $totime1 = strtotime($todate);
                                    $hourlyminutes = round(abs($totime1 - $fromtime1) / 60);
                                    $working_per_npa = round($npa_diff / $hourlyminutes, 2);
                                    $etotal_npa_minutes_wise = round($working_per_npa * $eworking_data_min ,2); 
                                }
                                $eworking_minutes = round($eworking_data_min - $etotal_npa_minutes_wise);
                                $elast_record = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$location_id,"*",array("report_date"=>$fromdate,"model_id"=>$model_id,"starttime_working"=>$plan_ext_start,"endtime_working"=>$plan_ext_end))[0] ?? "";
                                if(empty($elast_record) && $elast_record == "") {
                                    $insert_data = array(
                                        "planned_id" => $prow->id,
                                        "shift_id" => $srow->shift_id,
                                        "shift_name" => $srow->shift_name,
                                        "resource_id" => $location_id,
                                        "resource_name" => $location_name,
                                        "model_id" => $model_id,
                                        "mould_name" => $mould_name,
                                        "sap_code" => $model_data->sap_code ?? '',
                                        "ideal_cycle_time" => $model_data->ideal_cycle_time ?? 0,
                                        "no_of_cavities" => $model_data->no_of_cavities ?? 0,
                                        "active_cavities" => $model_data->active_cavities ?? 0,
                                        "cavity_weight" => $model_data->cavity_weight ?? 0,
                                        "energy_multipler" => $model_data->energy_multipler ?? 0,
                                        "ict_frequency" => $model_data->ict_frequency ?? 0,
                                        "model_image" => $model_data->model_image ?? '',
                                        "report_date" => $fromdate,
                                        "shift_hour_start" => $srow->hour_start_time,
                                        "shift_hour_end" => $srow->hour_end_time,
                                        "starttime_working" => $plan_ext_start,
                                        "endtime_working" => $plan_ext_end,
                                        "total_plan_production" => 0,
                                        "plan_production_minutes" => 0,
                                        "available_minutes" => $eworking_minutes,
                                        "total_hourly_npa" => !empty($etotal_npa_minutes_wise) ? $etotal_npa_minutes_wise : 0,
                                        "created_at" => CURRENT_DATETIME,
                                        "updated_at" => CURRENT_DATETIME,
                                    );
                                    $this->Sitefunction->insertData("tbl_production_planning_data",$insert_data);
                                }
                                
                            }

                            if(!empty($extended_start) && strtotime($extended_start) <= strtotime($starttimeWorking)){
                                continue;
                            }else{
                                $to_time = strtotime($endtimeWorking);
                                $from_time = strtotime($starttimeWorking);
                                $working_data_min = round(abs($to_time - $from_time) / 60);
                                $total_npa_minutes_wise = 0;
                                if($npa_diff > 0){
                                    $fromtime1 = strtotime($formdate);
                                    $totime1 = strtotime($todate);
                                    $hourlyminutes = round(abs($totime1 - $fromtime1) / 60);
                                    $working_per_npa = round($npa_diff / $hourlyminutes, 2);
                                    $total_npa_minutes_wise = round($working_per_npa * $working_data_min ,2); 
                                }
                                // $to_time = strtotime($todate);
                                // $from_time = strtotime($formdate);
                                $working_minutes = round($working_data_min - $total_npa_minutes_wise);
                                $hourl_production = round(($working_minutes / $ideal_cycle_time) * $active_cavities,2);
                                if($hourl_production > 0 && $working_minutes > 0){
                                    $tt_prod = round($hourl_production / $working_minutes,2);
                                }else{
                                    $tt_prod = 0;
                                }
                                $add_status = true;
                                $last_record = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$location_id,"*",array("report_date"=>$fromdate,"model_id"=>$model_id,"starttime_working"=>$starttimeWorking,"endtime_working"=>$endtimeWorking))[0] ?? "";
                                if(empty($last_record) && $last_record == "") {
                                    $data_insert = array(
                                        "planned_id" => $prow->id,
                                        "shift_id" => $srow->shift_id,
                                        "shift_name" => $srow->shift_name,
                                        "resource_id" => $location_id,
                                        "resource_name" => $location_name,
                                        "model_id" => $model_id,
                                        "mould_name" => $mould_name,
                                        "sap_code" => $model_data->sap_code ?? '',
                                        "ideal_cycle_time" => $model_data->ideal_cycle_time ?? 0,
                                        "no_of_cavities" => $model_data->no_of_cavities ?? 0,
                                        "active_cavities" => $model_data->active_cavities ?? 0,
                                        "cavity_weight" => $model_data->cavity_weight ?? 0,
                                        "energy_multipler" => $model_data->energy_multipler ?? 0,
                                        "ict_frequency" => $model_data->ict_frequency ?? 0,
                                        "model_image" => $model_data->model_image ?? '',
                                        "report_date" => $fromdate,
                                        "shift_hour_start" => $srow->hour_start_time,
                                        "shift_hour_end" => $srow->hour_end_time,
                                        "starttime_working" => $starttimeWorking,
                                        "endtime_working" => $endtimeWorking,
                                        "total_plan_production" => $hourl_production,
                                        "plan_production_minutes" => $tt_prod,
                                        "available_minutes" => $working_minutes,
                                        "total_hourly_npa" => !empty($total_npa_minutes_wise) ? $total_npa_minutes_wise : 0,
                                        "created_at" => CURRENT_DATETIME,
                                        "updated_at" => CURRENT_DATETIME,
                                    );
                                    // echo "<pre>";print_r($data_insert);
                                    $this->Sitefunction->insertData("tbl_production_planning_data",$data_insert);
                                }
                            } 
                        }
                    }
                }
            }
        }
        echo "success";
    }
    /*END*/

    /*@Nilesh @01/12/2023 row data */
    public function rawdataUpdateCron(){
        $company_id = $this->input->get('company_id');
        $resource_id = $this->input->get('resource_id');
        if(!$company_id){
            echo "company id required!";
            return false;
        }
        $array_arg = array('company_id'=>$company_id, 'tag_classification'=>'Sensor'); 
        $sql = "SELECT location_id FROM locations WHERE company_id = ".$company_id." AND deleted_at = '0000-00-00 00:00:00' AND compatibility_status = '1' ";
        if(!empty($resource_id) && $resource_id > 0){
            $sql .= " AND location_id = ".$resource_id;
        }
        $res = $this->db->query($sql);
        $result = $res->num_rows() > 0 ? $res->result() : "";
        if(empty($result)){
            echo "location not found!";
            return false;
        }
        foreach ($result as $key => $value) {
            $raw_table = 'plc_floattable_'.$value->location_id;

            // check countboole table exist 
            if(!$this->db->table_exists($raw_table)){
                echo " raw table ".$raw_table." Not Found!<br>";
                continue;
            }

            // production tag 
            $production_tag = "";
            $production_tag_data = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$value->location_id,"*",array("deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"counter","parameter_datatype"=>"1"),"","","","row");
            if(empty($production_tag_data)){
                echo "production tag Not Found!<br>";
                continue;
            }
            $rcCheck = $this->db->query("SHOW COLUMNS FROM $raw_table LIKE 'tag".$production_tag_data->tag_id."' ");
            if($rcCheck->num_rows() > 0) {
                $production_tag = 'tag'.$production_tag_data->tag_id;
            }

            // per minute production tag
            $per_minute_tag = "";
            $per_minute_tag_data = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$value->location_id,"*",array("deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"counter","parameter_datatype"=>"23"),"","","","row");

            if(empty($per_minute_tag_data)){
                echo "per minute production tag not found!<br>";
                continue;
            }
            $rcCheck = $this->db->query("SHOW COLUMNS FROM $raw_table LIKE 'tag".$per_minute_tag_data->tag_id."' ");
            if($rcCheck->num_rows() > 0) {
                $per_minute_tag = $per_minute_tag_data->tag_id;
            }

            // virtule status  tag
            $virtule_tag = "";
            $virtule_tag_data = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$value->location_id,"*",array("deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"boolean","virtual_production_status"=>'1'),"","","","row");
            if(empty($virtule_tag_data)){
                echo "Virtual tag not found!<br>";
                continue;
            }
            $rcCheck = $this->db->query("SHOW COLUMNS FROM $raw_table LIKE 'tag".$virtule_tag_data->tag_id."' ");
            if($rcCheck->num_rows() > 0) {
                $virtule_tag = $virtule_tag_data->tag_id;
            }
            if($production_tag != '' && $per_minute_tag != '' && $virtule_tag != ''){
                $res1 = $this->db->query("UPDATE ".$raw_table." t1 JOIN ( SELECT id,CASE WHEN COALESCE(".$production_tag." - LAG(".$production_tag.") OVER (ORDER BY id), 0) > 0 THEN COALESCE(".$production_tag." - LAG(".$production_tag.") OVER (ORDER BY id), 0) ELSE 0 END AS PMP,CASE WHEN COALESCE(".$production_tag." - LAG(".$production_tag.") OVER (ORDER BY id), 0) > 0 THEN 1 ELSE 0 END AS virtual_status FROM ".$raw_table.") AS subquery ON t1.id = subquery.id SET t1.tag".$per_minute_tag." = subquery.PMP,t1.tag".$virtule_tag." = subquery.virtual_status;");
            }
        }
        echo "success.";
    }
    /*End*/
    /*@Nilesh @13/12/2023*/
    /*line plan expiry alert*/
    public function linePlanExpiryAlert(){
        $this->load->model("ThingsConnectModel");
        $company_id = $this->input->get("company_id");
        if(!$company_id){
            echo "Company Id required!";
            return false;
        }
        /*get line list company wise */
        $database = $this->db->database ?? 'techfile_ifactory_tf';
        $res = $this->db->query("SELECT ln.line_id,ln.line_name,ln.operator_assigned,st.company_id FROM ".$database.".lines AS ln JOIN departments AS dt ON dt.department_id = ln.department_id JOIN plants AS pt ON pt.plant_id = dt.plant_id JOIN sites AS st ON (st.site_id = pt.site_id AND st.company_id = ".$company_id.") WHERE ln.deleted_at = '0000-00-00 00:00:00' AND ln.operator_assigned IS NOT NULL GROUP BY ln.line_id ORDER BY ln.line_id ASC");
        $result = $res->num_rows() > 0 ? $res->result() : array();
        if(empty($result)){
            echo "Line list not found!";
            return false;
        }

        foreach ($result as $key => $row) {
            $mail_status = false;
            $message_notification = "";
            $html_message = "<table width='100%' border='1px' cellspacing='0px'><thead><tr>";
            $html_message .= "<th align='center' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Sr.No</th>";
            $html_message .= "<th align='center' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Line Name</th>";
            $html_message .= "<th align='center' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Location Name</th>";
            $html_message .= "<th align='center' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Data Updated</th>";
            $html_message .= "</tr></thead><tbody>";
            $i_count = 1;
            $line_id = $row->line_id ?? 0;
            $line_name = $row->line_name ?? "";
            $operator_users = !empty($row->operator_assigned) ? explode(",",$row->operator_assigned) : NULL;
            if($operator_users == NULL){
                continue;
            }
            $location_list = $this->SitefunctionIot->get_data_by_id("locations","line_id",$line_id,"location_id,location_name",array("deleted_at"=>"0000-00-00 00:00:00","compatibility_status"=>"1"));
            if(empty($location_list)){
                continue;
            }
            foreach ($location_list as $lkey => $lval) {
                $plan_status = $this->ThingsConnectModel->get_current_plan_data($lval->location_id);
                if(!empty($plan_status)){
                    continue;
                }
                $tablename = "plc_floattable_".$lval->location_id."_countbool";
                $virtule_tag_data = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$lval->location_id,"*",array("deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"boolean","virtual_production_status"=>'1'),"","","","row");
                if(empty($virtule_tag_data)){
                    // echo "Virtual tag not found!<br>";
                    continue;
                }
                $rcCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag".$virtule_tag_data->tag_id."' ");
                if($rcCheck->num_rows() > 0) {
                    $vartual_tag = 'tag'.$virtule_tag_data->tag_id;
                }else{
                    continue;
                }
                $current_time = CURRENT_DATETIME;
                $convertedTime = date('Y-m-d H:i:s', strtotime('-15 minutes', strtotime(CURRENT_DATETIME)));
                $sql = $this->db->query("SELECT * FROM ".$tablename." WHERE timestamp(created_at)  BETWEEN '".$convertedTime."' AND '".$current_time."' AND ".$vartual_tag." = '1' ORDER BY id DESC");
                $sq_res = $sql->num_rows() > 0 ? $sql->row() : "";
                if(!empty($sq_res)) // !empty($sq_res)
                {
                    $message_notification .= "Plan Expiry Alert for Line ".$line_name." and Machine ".$lval->location_name." ";
                    $html_message .= "<tr>";
                    $html_message .= "<td style=' font-weight:bold; padding:5px;'>".$i_count."</td>";
                    $html_message .= "<td style=' font-weight:bold; padding:5px;'>".$line_name."</td>";
                    $html_message .= "<td style=' font-weight:bold; padding:5px;'>".$lval->location_name."</td>";
                    $html_message .= "<td style=' font-weight:bold; padding:5px;'>".($sq_res->created_at ?? '')."</td>";
                    $html_message .= "</tr>";
                    $i_count++;
                    $mail_status = true;
                }
            }
            $html_message .= "</tbody></table>";
            if($mail_status == true){
                foreach ($operator_users as $uKey => $uValue) {
                    $userData = $this->SitefunctionIot->get_data_by_id("users","user_id",$uValue,"*",array("deleted_at"=>"0000-00-00 00:00:00","is_email_notification"=>"1"))[0] ?? "";
                    if(!empty($userData) && $userData->is_email_notification == '1'){
                        $email = ($userData) ? $userData->email : '';
                        $subject = "Line Machine Plan expiry Alert.";
                        $message = "Dear Sir/Ma'am, <br><br> Pls find the Line Machine Plan expiry Details Below, <br><br>".$html_message." <br><br>Thanks ! <br>";
                        // $testMaile = "nilesh.pandit@designx.in";
                        $res = $this->EmailModel->sendEmail($email,null,$subject,$message,null); 
                        if($res == true){
                            if($userData->device_android){
                                $this->NotificationModel->Android($userData->device_android,$message_notification);
                                // $this->NotificationModel->storeNotification($insert_noti);
                            }
                            if($userData->device_iphone){
                                $this->NotificationModel->Iphone($userData->device_iphone,$message_notification);
                                $this->NotificationModel->storeNotification($insert_noti);
                            }
                            echo "mail trigger successfully.<br>";
                        }
                    }
                }
            }else{
                echo "Plant Expired data not found for Line ".$line_name.'<br>';
            }
        }
    }
    /*end*/
    /*@Nilesh 18/01/2024*/
    /*performance oee data transfer cron for amber only*/
    public function oeeDataTransfer(){
        /*procedure 1 execute*/
        $res1 = $this->db->query("CALL kasna_cell_1");
        $result1 = $res1->num_rows() > 0 ? $res1->result() : array();
        mysqli_next_result($this->db->conn_id);
        $res1->free_result();
        foreach ($result1 as $key => $value) {
            $location_id = $value->resource_id ?? 0;
            $dataInsert = array(
                "resource_id" => $location_id,
                "cell" => $value->Cell ?? '',
                "resource_name" => $value->resource_name ?? '',
                "oee" => $value->OEE ?? 0,
                "actual_production" => $value->actual_production ?? 0,
                "availability" => $value->availability ?? 0,
                "performance" => $value->Performance ?? 0,
                "quality" => $value->quality ?? 0,
                "rejection" => $value->rejection ?? 0,
                "shift" => $value->shift ?? "",
                "report_date" => $value->report_date ?? '0000-00-00',
                "updated_at" => CURRENT_DATETIME
            );
            $last_data = $this->SitefunctionIot->get_data_by_id("tbl_oee_performance_data","resource_id",$location_id,"id",array(),"","","","row");
            $last_id = $last_data->id ?? 0; 
            if(!empty($last_id) && $last_id > 0){
                $this->SitefunctionIot->updateData("tbl_oee_performance_data","id",$last_id,$dataInsert);
            }else{
                $dataInsert["created_at"] = CURRENT_DATETIME;
                $this->SitefunctionIot->insertData("tbl_oee_performance_data",$dataInsert);
            }
        }
        /*end*/
        /*procedure 2 execute*/
        $res2 = $this->db->query("CALL kasna_cell_2");
        $result2 = $res2->num_rows() > 0 ? $res2->result() : array();
        mysqli_next_result($this->db->conn_id);
        $res2->free_result();
        foreach ($result2 as $key => $value2) {
            $location_id2 = $value2->resource_id ?? 0;
            $dataInsert2 = array(
                "resource_id" => $location_id2,
                "cell" => $value2->Cell ?? '',
                "resource_name" => $value2->resource_name ?? '',
                "oee" => $value2->OEE ?? 0,
                "actual_production" => $value2->actual_production ?? 0,
                "availability" => $value2->availability ?? 0,
                "performance" => $value2->Performance ?? 0,
                "quality" => $value2->quality ?? 0,
                "rejection" => $value2->rejection ?? 0,
                "shift" => $value2->shift ?? "",
                "report_date" => $value2->report_date ?? '0000-00-00',
                "updated_at" => CURRENT_DATETIME
            );
            $last_data2 = $this->SitefunctionIot->get_data_by_id("tbl_oee_performance_data","resource_id",$location_id2,"id",array(),"","","","row");
            $last_id2 = $last_data2->id ?? 0; 
            if(!empty($last_id2) && $last_id2 > 0){
                $this->SitefunctionIot->updateData("tbl_oee_performance_data","id",$last_id2,$dataInsert2);
            }else{
                $dataInsert2["created_at"] = CURRENT_DATETIME;
                $this->SitefunctionIot->insertData("tbl_oee_performance_data",$dataInsert2);
            }
        }
        /*end*/
        /*procedure 3 execute*/
        $res3 = $this->db->query("CALL kasna_cell_3");
        $result3 = $res3->num_rows() > 0 ? $res3->result() : array();
        mysqli_next_result($this->db->conn_id);
        $res3->free_result();
        foreach ($result3 as $key => $value3) {
            $location_id3 = $value3->resource_id ?? 0;
            $dataInsert3 = array(
                "resource_id" => $location_id3,
                "cell" => $value3->Cell ?? '',
                "resource_name" => $value3->resource_name ?? '',
                "oee" => $value3->OEE ?? 0,
                "actual_production" => $value3->actual_production ?? 0,
                "availability" => $value3->availability ?? 0,
                "performance" => $value3->Performance ?? 0,
                "quality" => $value3->quality ?? 0,
                "rejection" => $value3->rejection ?? 0,
                "shift" => $value3->shift ?? "",
                "report_date" => $value3->report_date ?? '0000-00-00',
                "updated_at" => CURRENT_DATETIME
            );
            $last_data3 = $this->SitefunctionIot->get_data_by_id("tbl_oee_performance_data","resource_id",$location_id3,"id",array(),"","","","row");
            $last_id3 = $last_data3->id ?? 0; 
            if(!empty($last_id3) && $last_id3 > 0){
                $this->SitefunctionIot->updateData("tbl_oee_performance_data","id",$last_id3,$dataInsert3);
            }else{
                $dataInsert3["created_at"] = CURRENT_DATETIME;
                $this->SitefunctionIot->insertData("tbl_oee_performance_data",$dataInsert3);
            }
        }
        /*end*/
        echo "success";
        return true;
    }
    /*end*/
    /*@Nilesh @01/02/2023 multiple database update*/
    public function multiMachineStatusUpdate(){
        $server_id = $this->input->get("server_id");
        $Authorization = "";
        $url  = site_url()."api/v3/multi/machine/status-update?server_id=".$server_id;
        $response = $this->Sitefunction->callAPI("GET",$url,"",$Authorization,"return_status");
        echo "<pre>";print_r($response);exit();
    }
    /*@Nilesh @16/02/2024 Energy data updation*/
    public function energyDataUpdate(){
        $company_id = $this->input->get("company_id");
        $selected_date = $this->input->get("todate");
        $today = !empty($selected_date) ? $selected_date : date('Y-m-d',strtotime('-1 days'));
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
        $shiftstarttime = $today.' '.$startTimett;
        $checkToday = strtotime('-1 days',strtotime(CURRENT_DATETIME));
        
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d',strtotime($today));
        }else{
            $fromdate = date('Y-m-d',strtotime('-2 day'));
        }
        
        // shift list for amber 
        $shift_sql = $this->db->query("SELECT q.shift_id,q.shift_name,q.hour_start_time,q.hour_end_time,MIN(q.starttime) AS shift_start,MAX(q.endtime) AS shift_end,SUM(ceil(TIMESTAMPDIFF(SECOND, q.starttime, q.endtime) / 60)) AS available_minutes FROM (SELECT sh.id AS hour_id,sf.shift_id,sf.shift_name,sh.npa_time,sh.hour_start_time,sh.hour_end_time,(CASE WHEN (SELECT HOUR(start_time) AS start_hour FROM tbl_shift WHERE company_id = ".$company_id." AND deleted_at = '0000-00-00 00:00:00' ORDER BY shift_id ASC LIMIT 1) > HOUR(sh.hour_start_time) THEN CONCAT(DATE('".$fromdate."' + INTERVAL 1 DAY ),' ',sh.hour_start_time) ELSE CONCAT(DATE('".$fromdate."'),' ',sh.hour_start_time) END) AS starttime,(CASE WHEN (SELECT HOUR(st.hour_end_time) AS start_hour FROM tbl_shift_hours AS st WHERE st.shift_id IN(SELECT shift_id FROM tbl_shift WHERE company_id = ".$company_id." AND deleted_at = '0000-00-00 00:00:00' ORDER BY shift_id ASC) AND st.deleted_at = '0000-00-00 00:00:00' ORDER BY st.id ASC LIMIT 1) > HOUR(sh.hour_end_time) THEN CONCAT(DATE('".$fromdate."' + INTERVAL 1 DAY ),' ',sh.hour_end_time) ELSE CONCAT(DATE('".$fromdate."'),' ',sh.hour_end_time) END) AS endtime FROM tbl_shift AS sf JOIN tbl_shift_hours AS sh ON sh.shift_id = sf.shift_id WHERE sf.company_id = ".$company_id." AND sf.deleted_at = '0000-00-00 00:00:00' AND sh.deleted_at = '0000-00-00 00:00:00' ORDER BY sf.shift_id ASC ) AS q GROUP BY q.shift_id");
        $shift_data = $shift_sql->num_rows() > 0 ? $shift_sql->result() : array();
        // echo "<pre>";print_r($shift_data);exit;

        // resource array list and power consumption tag list 
        $resource_ids = array(
            (object) array("resource_id"=>15754,"tag_id"=>"tag5946","fq_tag"=>"tag5947"),
            (object) array("resource_id"=>15753,"tag_id"=>"tag5941","fq_tag"=>"tag5942"),
            (object) array("resource_id"=>15752,"tag_id"=>"tag5936","fq_tag"=>"tag5937"),
            (object) array("resource_id"=>15751,"tag_id"=>"tag5916","fq_tag"=>"tag5917"),
            (object) array("resource_id"=>15750,"tag_id"=>"tag5912","fq_tag"=>"tag5920"),
            (object) array("resource_id"=>15749,"tag_id"=>"tag5908","fq_tag"=>"tag5921"),
            (object) array("resource_id"=>15748,"tag_id"=>"tag5904","fq_tag"=>"tag5922"),
            (object) array("resource_id"=>15747,"tag_id"=>"tag5900","fq_tag"=>"tag5923"),
            (object) array("resource_id"=>15746,"tag_id"=>"tag5896","fq_tag"=>"tag5932"),
            (object) array("resource_id"=>15745,"tag_id"=>"tag5892","fq_tag"=>"tag5931"),
            (object) array("resource_id"=>15744,"tag_id"=>"tag5888","fq_tag"=>"tag5930"),
            (object) array("resource_id"=>15743,"tag_id"=>"tag5884","fq_tag"=>"tag5929"),
            (object) array("resource_id"=>15742,"tag_id"=>"tag5880","fq_tag"=>"tag5928"),
            (object) array("resource_id"=>15741,"tag_id"=>"tag5876","fq_tag"=>"tag5927"),
            (object) array("resource_id"=>15740,"tag_id"=>"tag5872","fq_tag"=>"tag5926"),
            (object) array("resource_id"=>15739,"tag_id"=>"tag5868","fq_tag"=>"tag5925"),
            (object) array("resource_id"=>15738,"tag_id"=>"tag5864","fq_tag"=>"tag5924"),
            (object) array("resource_id"=>15737,"tag_id"=>"tag5860","fq_tag"=>"tag5919"),
            (object) array("resource_id"=>15736,"tag_id"=>"tag5856","fq_tag"=>"tag5918"),

            (object) array("resource_id"=>15774,"tag_id"=>"tag6027","fq_tag"=>"tag6028"),
            (object) array("resource_id"=>15773,"tag_id"=>"tag6022","fq_tag"=>"tag6023"),
            (object) array("resource_id"=>15772,"tag_id"=>"tag6017","fq_tag"=>"tag6018"),
            (object) array("resource_id"=>15771,"tag_id"=>"tag6012","fq_tag"=>"tag6013"),
            (object) array("resource_id"=>15770,"tag_id"=>"tag6032","fq_tag"=>"tag6033"),
            (object) array("resource_id"=>15769,"tag_id"=>"tag6037","fq_tag"=>"tag6038"),
            (object) array("resource_id"=>15768,"tag_id"=>"tag6042","fq_tag"=>"tag6043"),
            (object) array("resource_id"=>15767,"tag_id"=>"tag6007","fq_tag"=>"tag6008"),
            (object) array("resource_id"=>15766,"tag_id"=>"tag6002","fq_tag"=>"tag6003"),
            (object) array("resource_id"=>15765,"tag_id"=>"tag5997","fq_tag"=>"tag5998"),
            (object) array("resource_id"=>15764,"tag_id"=>"tag5992","fq_tag"=>"tag5993"),
            (object) array("resource_id"=>15763,"tag_id"=>"tag5987","fq_tag"=>"tag5988"),
            (object) array("resource_id"=>15762,"tag_id"=>"tag5982","fq_tag"=>"tag5983"),
            (object) array("resource_id"=>15761,"tag_id"=>"tag5977","fq_tag"=>"tag5978"),
            (object) array("resource_id"=>15760,"tag_id"=>"tag5972","fq_tag"=>"tag5973"),
            (object) array("resource_id"=>15759,"tag_id"=>"tag5967","fq_tag"=>"tag5968"),
            (object) array("resource_id"=>15758,"tag_id"=>"tag5962","fq_tag"=>"tag5963"),
            (object) array("resource_id"=>15757,"tag_id"=>"tag5958","fq_tag"=>"tag5955"),
            (object) array("resource_id"=>15756,"tag_id"=>"tag5953","fq_tag"=>"tag5950"),
            (object) array("resource_id"=>15755,"tag_id"=>"tag5851","fq_tag"=>"tag5948"),
            
        );
        $shift_data_array = array();
        foreach ($shift_data as $skey => $srow) {
            $shift_id = $srow->shift_id ?? 0;
            $shift_name = $srow->shift_name ?? "";
            $shift_start = $srow->shift_start ?? "";
            $shift_end = $srow->shift_end ?? "";

            // $start_end = $shift_start != '' ? date("Y-m-d H:i:s", strtotime('-1 minutes',strtotime($shift_start))) : "";
            // $end_end = $shift_end != '' ? date("Y-m-d H:i:s", strtotime('-1 minutes',strtotime($shift_end))) : "";

            // echo " start time = ".$shift_start."  =>  ".$start_end;echo "<br>";

            foreach ($resource_ids as $key => $value) {
                // check already row inserted resource wise and shift wise 
                $already_check = $this->SitefunctionIot->get_data_by_id("tbl_energy_monitoring","resource_id",$value->resource_id,"*",array("shift_id"=>$shift_id,"DATE(shift_date)"=>$fromdate));
                if(!empty($already_check) && count($already_check) > 0){
                    // continue;
                }
                // location details 
                $locations = $this->Sitefunction->getIdWiseData("locations","location_id",$value->resource_id);
                $table_name = "plc_floattable_".$value->resource_id."_countbool";
                $tag_id = $value->tag_id ?? "";
                $fq_tag = $value->fq_tag ?? "";

                // shift start power consumption 
                $fqres_qr = $this->db->query("SELECT ROUND(AVG(".$fq_tag."),2) AS frequency FROM ".$table_name." WHERE created_at BETWEEN '".$shift_start."' AND '".$shift_end."' LIMIT 1");
                $feq_res = $fqres_qr->num_rows() > 0 ? $fqres_qr->row()->frequency : 0;

                // shift start power consumption 
                $ssres_qr = $this->db->query("SELECT ".$tag_id." AS start_data FROM ".$table_name." WHERE created_at <= '".$shift_start."' ORDER BY id DESC LIMIT 1");
                $start_res = $ssres_qr->num_rows() > 0 ? $ssres_qr->row()->start_data : 0;
                // echo $this->db->last_query();echo "<br>";

                // shift end power consumption 
                $endres_qr = $this->db->query("SELECT ".$tag_id." AS end_data FROM ".$table_name." WHERE created_at <= '".$shift_end."' ORDER BY id DESC LIMIT 1");
                $end_res = $endres_qr->num_rows() > 0 ? $endres_qr->row()->end_data : 0;
                // echo $this->db->last_query();echo "<br>";

                // power consumption calculation 
                $power_consumption = $end_res && $start_res ? round($end_res - $start_res) : 0;

                // power cost consumption 
                $total_power_cost = $power_consumption ? round($power_consumption * 8.5 ,2) : 0;
                // exit();
                // insert array generated
                $shift_data_array[] = (object) array(
                    "resource_id"=>$value->resource_id,
                    "resource_name"=>$locations->location_name,
                    "shift_id" => $shift_id,
                    "shift_name" => $shift_name,
                    "shift_date" => $fromdate,
                    "power_consumption" => $power_consumption,
                    "total_power_cost" => $total_power_cost,
                    "frequency_avrage" => $feq_res,
                    // "shift_start_power" => $start_res,
                    // "shift_end_power" => $end_res,
                    "created_at" => CURRENT_DATETIME
                );
            }
        }
        
        // insert power consumption data to energy monitoring table 
        if(!empty($shift_data_array) && count($shift_data_array) > 0){
            $this->db->insert_batch("tbl_energy_monitoring",$shift_data_array);
        }
        echo json_encode("success");
    }
    /*end*/
    // @nilesh@27032024-nesa store procudure
    public function nesaStoreProcedure(){
        $res1 = $this->db->query("CALL sachet1"); // call procedure
        $result1 = $res1->num_rows() > 0 ? $res1->result() : array();
        mysqli_next_result($this->db->conn_id);
        $res1->free_result();
        $week  = (int)date('W'); // current week
        $hit_miss_key = "HIT/MISS";

        foreach ($result1 as $key => $value) {
            if($value->Week == $week) :
                $dataArray = array(
                    "week" => $value->Week,
                    "actual" => $value->Actual ?? 0,
                    "planned" => $value->Planned ?? 0,
                    "hit_miss" => $value->$hit_miss_key ?? "",
                    "sku" => $value->sku ?? "",
                    "updated_at" => CURRENT_DATETIME,
                );
                // check alredy week data inserted.
                $get_last = $this->SitefunctionIot->get_data_by_id("tbl_sachet_cld_prod","week",$week)[0] ?? "";
                if(!empty($get_last) && $get_last->id > 0){
                    // update
                    $this->SitefunctionIot->updateData("tbl_sachet_cld_prod","id",$get_last->id,$dataArray);
                }else{
                    // inserted.
                    $dataArray["created_at"] = CURRENT_DATETIME;
                    $this->SitefunctionIot->insertData("tbl_sachet_cld_prod",$dataArray);
                }
            endif;
        }
        echo "success.";
    }
    // end;
    /*
    // @Nilesh@09042024@delete company data cron
    public function companydataDeleteCron(){

        return false;

        // get company id from url
        $company_id = $this->input->get("company_id");
        // check company id requried
        if(!$company_id){
            echo "Company Id required!";
            return false;
        }
        // delete location list and location tables 
        $location_list = $this->SitefunctionIot->get_data_by_id("locations","company_id",$company_id);
        if(!empty($location_list)){
            foreach ($location_list as $lkey => $lrow) {
                $row_table = "plc_floattable_".$lrow->location_id;
                $boolean_table = "plc_floattable_".$lrow->location_id."_boolean_dashboard";
                $countbool_table = "plc_floattable_".$lrow->location_id."_countbool";
                $dashboard_table = "plc_floattable_".$lrow->location_id."_dashboard";
                $this->SitefunctionIot->dropTable($row_table); // delete row table 
                $this->SitefunctionIot->dropTable($boolean_table); // delete boolean dashboard table 
                $this->SitefunctionIot->dropTable($countbool_table); // delete countbool table 
                $this->SitefunctionIot->dropTable($dashboard_table); // delete dashboard table  table 

                // check quarter table list 
                $quarter_list = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list","resource_id",$lrow->location_id,"table_name_quarter_name");
                if(!empty($quarter_list)){
                    foreach ($quarter_list as $qkey => $qtable) {
                        if(!empty($qtable->table_name_quarter_name)){
                            $this->SitefunctionIot->dropTable($qtable->table_name_quarter_name); // delete quarter table
                        }
                    }
                }
            }
        }

        // Delete department 
        $this->db->query("DELETE FROM departments WHERE plant_id IN(SELECT plant_id FROM plants WHERE site_id IN(SELECT site_id FROM sites WHERE company_id = ".$company_id."))");

        $this->db->query("DELETE FROM planned_count WHERE plant_id IN(SELECT plant_id FROM plants WHERE site_id IN(SELECT site_id FROM sites WHERE company_id = ".$company_id."))");

        // Delete plants 
        $this->db->query("DELETE FROM plants WHERE site_id IN(SELECT site_id FROM sites WHERE company_id = ".$company_id.")");

        // Delete Sites
        $this->db->query("DELETE FROM sites WHERE company_id = ".$company_id);

        // delete ank trigger push notification
        $this->db->query("DELETE FROM ank_trigger_push_notification WHERE alarm_id IN(SELECT alarm_id FROM alarms WHERE company_id = ".$company_id.")");
        $this->db->query("DELETE FROM ank_trigger_push_notification WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        // Delete alarms
        $this->db->query("DELETE FROM alarms WHERE company_id = ".$company_id);

        // Delete machine maps
        $this->db->query("DELETE FROM machine_maps WHERE location_id IN (SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

        // Delete material map
        $this->db->query("DELETE FROM material_map WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        // delete material maps
        $this->db->query("DELETE FROM material_maps WHERE location_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

        // delete fvf sku audit answer
        $this->db->query("DELETE FROM fvf_audit_answer_SKU WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")");

        // delete hourly production data
        $this->db->query("DELETE FROM tbl_hourly_production_data WHERE resource_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

        // delete audit planned count monthly
        $this->db->query("DELETE FROM fvf_audit_planned_count_monthly WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")");

        //delete main form field options
        $this->db->query("DELETE FROM form_via_form_main_field_options WHERE fvf_main_field_id IN(SELECT fvf_main_field_id FROM form_via_form_main_fields WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id."))");

        //delete form via form esg report data
        $this->db->query("DELETE FROM form_via_form_esg_report WHERE fvf_main_audit_id IN(SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id."))");

        //delete checksheet question answer option 
        $this->db->query("DELETE FROM question_answer_options WHERE question_id IN(SELECT question_id FROM questions WHERE checksheet_id IN(SELECT checksheet_id FROM checksheets WHERE company_id = ".$company_id."))");

        //delete checksheet question 
        $this->db->query("DELETE FROM questions WHERE checksheet_id IN(SELECT checksheet_id FROM checksheets WHERE company_id = ".$company_id.")");

        // delete form via form node connector
        $this->db->query("DELETE FROM form_via_form_node_connector WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")");

        /*delete dashboard module report
        $this->db->query("DELETE FROM dashboard_div_reports WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        // delete form module flow
        $this->db->query("DELETE FROM form_module_flow WHERE company_id = ".$company_id);

        // delete form approver
        $this->db->query("DELETE FROM form_via_form_audit_approvers WHERE audit_id IN(SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id."))");

        $this->db->query("DELETE FROM form_via_form_main_fields_opt_question_options WHERE opt_question_id IN(SELECT opt_question_id FROM form_via_form_main_fields_opt_questions WHERE question_id IN(SELECT fvf_main_field_id FROM form_via_form_main_fields WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")))");

        $this->db->query("DELETE FROM form_via_form_main_fields_opt_questions WHERE question_id IN(SELECT fvf_main_field_id FROM form_via_form_main_fields WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id."))");

        // delete opd employee
        $this->db->query("DELETE FROM opd_employee WHERE company_id = ".$company_id);

        // delete plc calculation
        $this->db->query("DELETE FROM plc_calculation WHERE resource_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

        //delete recipe report 
        $this->db->query("DELETE FROM recipe_report WHERE company_id = ".$company_id);

        //delete users areas 
        $this->db->query("DELETE FROM user_areas WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");

        // delete tatt device lat log
        $this->db->query("DELETE FROM ttat_device_latlongs WHERE device_id IN(SELECT id FROM ttat_devices WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id."))");

        // delete rejected reson and downtime reason
        $this->db->query("DELETE FROM tbl_up_down_time_reason WHERE company_id = ".$company_id);


        $this->db->query("DELETE FROM tbl_shift_hours WHERE shift_id IN(SELECT shift_id FROM tbl_shift WHERE company_id = ".$company_id.")"); // delete shift hour

        $this->db->query("DELETE FROM tbl_production_planning_log WHERE planning_id IN(SELECT id FROM tbl_production_planning WHERE location_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id."))"); //delete production planning data 

        $this->db->query("DELETE FROM tbl_production_planning WHERE location_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")"); //delete production planning data 

        $this->db->query("DELETE FROM tbl_production_planning_data WHERE resource_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")"); //delete production planning data 

        // delete main form fields data 
        $this->db->query("DELETE FROM form_via_form_main_fields WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")"); 

        // delete main form section data 
        $this->db->query("DELETE FROM form_via_form_main_sections WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")"); 

        // delete sub form audit data 
        $this->db->query("DELETE FROM form_via_form_sub_audits WHERE fvf_sub_form_id IN(SELECT fvf_sub_form_id FROM form_via_form_sub_forms WHERE company_id = ".$company_id.")");  

        // delete sub form audit answers data 
        $this->db->query("DELETE FROM form_via_form_sub_audit_answers WHERE fvf_sub_form_id IN(SELECT fvf_sub_form_id FROM form_via_form_sub_forms WHERE company_id = ".$company_id.")"); 

        $this->db->query("DELETE FROM form_via_form_sub_opt_quest_audits WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM mom_persons WHERE person_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM form_via_form_sub_fields_opt_questions WHERE option_id IN(SELECT fvf_sub_field_option_id FROM form_via_form_sub_field_options WHERE fvf_sub_field_id IN(SELECT fvf_sub_field_id FROM form_via_form_sub_fields WHERE fvf_sub_form_id IN(SELECT fvf_sub_form_id FROM form_via_form_sub_forms WHERE company_id = ".$company_id.")))");

        // delete sub form question option 
        $this->db->query("DELETE FROM form_via_form_sub_field_options WHERE fvf_sub_field_id IN(SELECT fvf_sub_field_id FROM form_via_form_sub_fields WHERE fvf_sub_form_id IN(SELECT fvf_sub_form_id FROM form_via_form_sub_forms WHERE company_id = ".$company_id."))");

        // delete sub form fields data 
        $this->db->query("DELETE FROM form_via_form_sub_fields WHERE fvf_sub_form_id IN(SELECT fvf_sub_form_id FROM form_via_form_sub_forms WHERE company_id = ".$company_id.")"); 

        // delete login logs 
        $this->db->query("DELETE FROM login_logs WHERE refuser_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");

        // delete form_via_form_workflows data 20/10/2023
        $this->db->query("DELETE FROM  form_via_form_workflows WHERE fvf_main_form_id IN (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")");


        // delete from actual_temp data 20/10/2023
        $this->db->query("DELETE FROM  actual_temp WHERE fvf_main_form_id IN (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")");

        // delete fvf_audit_actual_count_monthly data 20/10/2023
        $this->db->query("DELETE FROM  fvf_audit_actual_count_monthly WHERE fvf_main_form_id IN (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")");

        // delete fvf_audit_answer_nccount_monthly data 20/10/2023
        $this->db->query("DELETE FROM  fvf_audit_answer_nccount_monthly WHERE fvf_main_form_id IN (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")");

        // delete from actual_temp2 data 20/10/2023
        $this->db->query("DELETE FROM  actual_temp2 WHERE fvf_schedule_id IN (SELECT fvf_schedule_id FROM form_via_form_schedules WHERE company_id = ".$company_id.")");

        // delete from analog_control_limits data 20/10/2023
        $this->db->query("DELETE FROM analog_control_limits WHERE tag_id IN(SELECT tag_id FROM ank_tags WHERE company_id = ".$company_id.")");

        // delete from ank_tag_chart data 20/10/2023
        $this->db->query("DELETE FROM ank_tag_chart WHERE module_id IN(SELECT module_id FROM modules WHERE  company_id = ".$company_id.")");

        // delete from ank_tags_graph_label data 20/10/2023
        $this->db->query("DELETE FROM ank_tags_graph_label WHERE module_id IN(SELECT module_id FROM modules WHERE  company_id = ".$company_id.")");

        // delete from ank_tags_label data 20/10/2023
        $this->db->query("DELETE FROM ank_tags_label WHERE module_id IN(SELECT module_id FROM modules WHERE  company_id = ".$company_id.")");

        // delete from app_label_modulewise data 20/10/2023
        $this->db->query("DELETE FROM app_label_modulewise WHERE module_id IN(SELECT module_id FROM modules WHERE  company_id = ".$company_id.")");

        // delete from checksheet_approvers data 20/10/2023
        $this->db->query("DELETE FROM checksheet_approvers WHERE checksheet_id IN(SELECT checksheet_id FROM checksheets WHERE company_id = ".$company_id.")");

        // delete from checksheet_audit_drafts data 20/10/2023
        $this->db->query("DELETE FROM checksheet_audit_drafts WHERE checksheet_id IN(SELECT checksheet_id FROM checksheets WHERE company_id = ".$company_id.")");

        // delete from checksheet_department_locations data 20/10/2023
        $this->db->query("DELETE FROM checksheet_department_locations WHERE checksheet_id IN(SELECT checksheet_id FROM checksheets WHERE company_id = ".$company_id.")");

        // delete from checksheet_opt_quest_audits data 20/10/2023
        $this->db->query("DELETE FROM checksheet_opt_quest_audits WHERE audit_id IN(SELECT audit_id FROM checksheet_audits WHERE checksheet_id IN(SELECT checksheet_id FROM checksheets WHERE company_id = ".$company_id."))");

        // delete from checksheet_workflows data 20/10/2023
        $this->db->query("DELETE FROM checksheet_workflows WHERE checksheet_id IN(SELECT checksheet_id FROM checksheets WHERE company_id = ".$company_id.")");

        //  delete checksheet audit data 20/10/2023
        $this->db->query("DELETE FROM checksheet_audits WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        //  delete dashboard module report 20/10/2023
        $this->db->query("DELETE FROM dashboard_div_reports_subforms WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        // Delete device_hectos 20/10/2023
        $this->db->query("DELETE FROM device_hectos WHERE site_id IN(SELECT site_id FROM sites WHERE company_id = ".$company_id.")");

        //delete dynamic_labels_modulewise 20/10/2023 
        $this->db->query("DELETE FROM dynamic_labels_modulewise WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        //delete facility_locked_dates 20/10/2023 
        $this->db->query("DELETE FROM facility_locked_dates WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        //delete facility_question_options 20/10/2023 
        $this->db->query("DELETE FROM facility_question_options WHERE question_id IN(SELECT id FROM facility_questions WHERE facility_id IN(SELECT id FROM facilities WHERE module_id IN (SELECT module_id FROM modules WHERE company_id = ".$company_id.")))");

        //delete facility_reservation_answers 20/10/2023 
        $this->db->query("DELETE FROM facility_reservation_answers WHERE question_id IN(SELECT id FROM facility_questions WHERE facility_id IN(SELECT id FROM facilities WHERE module_id IN (SELECT module_id FROM modules WHERE company_id = ".$company_id.")))");

        // delete facility_questions 20/10/2023 
        $this->db->query("DELETE FROM facility_questions WHERE facility_id IN(SELECT id FROM facilities WHERE module_id IN (SELECT module_id FROM modules WHERE company_id = ".$company_id."));");

        //delete facilities report 20/10/2023 
        $this->db->query("DELETE FROM facilities WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        //delete facility_locked_dates 20/10/2023 
        $this->db->query("DELETE FROM facility_reservations WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        //delete form_barcode_conditions 20/10/2023 
        $this->db->query("DELETE FROM form_barcode_conditions WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        //delete machine_planned_hours 20/10/2023 
        $this->db->query("DELETE FROM machine_planned_hours WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        //delete module_label_group 20/10/2023 
        $this->db->query("DELETE FROM module_label_group WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        //delete machine_planned_hours 20/10/2023 
        $this->db->query("DELETE FROM material_map WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        //delete module_plantwise 20/10/2023 
        $this->db->query("DELETE FROM module_plantwise WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        //delete module_plantwise 20/10/2023 
        $this->db->query("DELETE FROM module_prefix WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        //delete module_plantwise 20/10/2023 
        $this->db->query("DELETE FROM modules_url WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        //delete mom_data 20/10/2023 
        $this->db->query("DELETE FROM mom_data WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        //delete mom_data 20/10/2023 
        $this->db->query("DELETE FROM mom_meetings WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");
        
        //delete mom_projects 20/10/2023 
        $this->db->query("DELETE FROM mom_projects WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        //delete mom_user_groups 20/10/2023 
        $this->db->query("DELETE FROM mom_user_groups WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");  

        // delete notifications 20/10/2023 
        $this->db->query("DELETE FROM notifications WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        // delete notify_templates 20/10/2023 
        $this->db->query("DELETE FROM notify_templates WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        // delete performance_schedule 20/10/2023 
        $this->db->query("DELETE FROM performance_schedule WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        // delete form_via_form_action_node_conditions 20/10/2023
        $this->db->query("DELETE FROM form_via_form_action_node_conditions WHERE form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")");

        // delete form_via_form_areaqrcodes 20/10/2023
        $this->db->query("DELETE FROM form_via_form_areaqrcodes WHERE form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")");

        // delete form_via_form_external_questions 20/10/2023 
        $this->db->query("DELETE FROM form_via_form_external_questions WHERE form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")"); 

        // delete form_via_form_external_questions 20/10/2023 
        $this->db->query("DELETE FROM form_via_form_if_blocks WHERE form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")"); 

        // delete form_via_form_ifblock_status 20/10/2023 
        $this->db->query("DELETE FROM form_via_form_ifblock_status WHERE form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")"); 

            // delete main audit data 20/10/2023 
        $this->db->query("DELETE FROM form_via_form_main_audits WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")"); 

        // delete form_via_form_main_forms_mqtt_setting data 20/10/2023 
        $this->db->query("DELETE FROM form_via_form_main_forms_mqtt_setting WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")"); 

        // delete form_via_form_processcate_conditions data 20/10/2023 
        $this->db->query("DELETE FROM form_via_form_processcate_conditions WHERE form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")"); 

        // delete general_task_form_answers data 20/10/2023 
        $this->db->query("DELETE FROM general_task_form_answers WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");

        // delete mom_tasks data 20/10/2023 
        $this->db->query("DELETE FROM mom_tasks WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");

        // delete mom_meeting_attendances data 20/10/2023 
        $this->db->query("DELETE FROM mom_meeting_attendances WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");

        // delete mom_meeting_closures data 20/10/2023 
        $this->db->query("DELETE FROM mom_meeting_closures WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 

        // delete mpm_assets_attendance data 20/10/2023 
        $this->db->query("DELETE FROM mpm_assets_attendance WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 

        // delete mpm_assets_temperature data 20/10/2023 
        $this->db->query("DELETE FROM mpm_assets_temperature WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");

        // delete mpm_history data 20/10/2023 
        $this->db->query("DELETE FROM mpm_history WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");

            // delete lines data 20/10/2023 
        // $this->db->query("DELETE FROM lines WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 

        // delete form_via_form_qrcodes data 20/10/2023 
        $this->db->query("DELETE FROM form_via_form_qrcodes WHERE form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")"); 

        // delete form_via_form_reportflow_area data 20/10/2023 
        $this->db->query("DELETE FROM form_via_form_reportflow_area WHERE form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")"); 

        // delete form_via_form_schedule_intervals data 20/10/2023 
        $this->db->query("DELETE FROM form_via_form_schedule_intervals WHERE fvf_schedule_id IN(SELECT fvf_schedule_id FROM form_via_form_schedules WHERE company_id = ".$company_id.")"); 

        // delete form_via_form_main_audit_answer_edit_logs 20/10/2023 
        $this->db->query("DELETE FROM form_via_form_main_audit_answer_edit_logs WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");

        // delete mapassets 20/10/2023 
        $this->db->query("DELETE FROM mapassets WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");

        // delete material_barcodes 20/10/2023 
        $this->db->query("DELETE FROM material_barcodes WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");
        
        // delete material_stocks 20/10/2023 
        $this->db->query("DELETE FROM material_stocks WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");

        // delete material_store 20/10/2023 
        $this->db->query("DELETE FROM material_store WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");

        // delete materials 20/10/2023 
        $this->db->query("DELETE FROM materials WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");

        // delete opd_patients 20/10/2023 
        $this->db->query("DELETE FROM opd_patients WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 

        // delete plc_brand 20/10/2023 
        $this->db->query("DELETE FROM plc_brand WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 

        // delete plc_models 20/10/2023 
        $this->db->query("DELETE FROM plc_models WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");

        // delete form_via_form_main_opt_quest_audits data 20/10/2023 
        $this->db->query("DELETE FROM form_via_form_main_opt_quest_audits WHERE fvf_main_ans_id IN(SELECT fvf_main_ans_id FROM form_via_form_main_audit_answers WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id."))");

        // delete form_via_form_nc_approvers data 20/10/2023 
        $this->db->query("DELETE FROM form_via_form_nc_approvers WHERE fvf_main_ans_id IN(SELECT fvf_main_ans_id FROM form_via_form_main_audit_answers WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id."))");

        // delete main audit answers data 20/10/2023 
        $this->db->query("DELETE FROM form_via_form_main_audit_answers WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")"); 

        // delete iot_uploaded_data_table_test data 20/10/2023 
        $this->db->query("DELETE FROM iot_uploaded_data_table_test WHERE tag_id IN(SELECT tag_id FROM ank_tags WHERE company_id = ".$company_id.")");

        // delete location_user_assign data 20/10/2023 
        $this->db->query("DELETE FROM location_user_assign WHERE location_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

        // delete location_machines data 20/10/2023 
        $this->db->query("DELETE FROM location_machines WHERE location_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

        // delete machines data 20/10/2023 
        $this->db->query("DELETE FROM machines WHERE location_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM plc_calculation_temp WHERE resource_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

        //Nilesh 23/10/2023 
        // delete checksheet question 
        $this->db->query("DELETE FROM questions WHERE checksheet_id IN(SELECT checksheet_id FROM checksheets WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM raasta_hazards WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM raasta_routes WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM raasta_locations WHERE hazard_id IN(SELECT hazard_id FROM raasta_hazards WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id."))");

        $this->db->query("DELETE FROM records_checksheet_audits WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");


        $this->db->query("DELETE FROM records_checksheet WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM records_department_locations WHERE location_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM sublocations WHERE location_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM user_department_locations WHERE location_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM subresources WHERE resource_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM tbl_auto_mailer_tag WHERE resource_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM tbl_boolean_tag_alias WHERE resource_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM tbl_boolean_tag_kpi WHERE resource_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM tbl_counsuption_location_taglist WHERE location_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM tbl_hourly_production_mis_data WHERE location_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM tbl_limit_graph WHERE resource_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM tbl_iot_excel_log WHERE location_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM tbl_onchange_log WHERE location_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM tbl_resource_form_audit WHERE location_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM records_questions WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM tbl_option_kpi_label WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM records_section WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM resource_assigned_modules WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM report_column_modulwise WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM schedules WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM service_tickets WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        if($this->db->table_exists("test")){
            $this->db->query("DELETE FROM test WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");
        }

        $this->db->query("DELETE FROM sku WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM ttat_trucks WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM upload_data_table_csv WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM upload_data_table_detail WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");


        $this->db->query("DELETE FROM ttat_truck_trips WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM ttat_devices WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM ttat_stocks WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM ttat_trips WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM tbl_analyse_cop_data WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM tbl_analyse_nasik_data WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM tbl_ank_tags_label WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM tbl_ank_tag_boolean_type WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM tbl_boolean_status_tag_kpi WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM tbl_counsumption_setting WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM tbl_form_via_form_main_fields_graph WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM tbl_form_via_form_main_fields_kpi WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM tbl_formula_based_kpi WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM tbl_module_report_list WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM tbl_mom_label_list WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM tbl_spc_report_label WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM tbl_tag_base_graph_label WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM tbl_tag_boolean_kpi WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM tbl_tag_status_blink WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM tbl_top_fill_kpi WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM tbl_unit_economics_graphs WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM tbl_weld_insight_graph_list WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        // $this->db->query("DELETE FROM tbl_shots_cavities WHERE model_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM reschedule WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 

        $this->db->query("DELETE FROM user_lines WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 
        $this->db->query("DELETE FROM user_plants WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 
        $this->db->query("DELETE FROM user_attendance WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 

        $this->db->query("DELETE FROM users_latitude_longitude WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 

        $this->db->query("DELETE FROM schedule_user_remarks WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 

        $this->db->query("DELETE FROM sections_order WHERE section_id IN(SELECT section_id FROM sections WHERE company_id = ".$company_id.")"); 

        $this->db->query("DELETE FROM sensors WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 
        $this->db->query("DELETE FROM site_settings_hec WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 

        $this->db->query("DELETE FROM tag_dropdown WHERE tag_id IN(SELECT tag_id FROM ank_tags WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM tbl_module_report_tag_list WHERE tag_id IN(SELECT tag_id FROM ank_tags WHERE company_id = ".$company_id.")");

        if($this->db->table_exists("temp")){
            $this->db->query("DELETE FROM temp WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")");
        }
        if($this->db->table_exists("temp2")){
            $this->db->query("DELETE FROM temp2 WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")");
        }
        if($this->db->table_exists("temp3")){
            $this->db->query("DELETE FROM temp3 WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")");
        }
        $this->db->query("DELETE FROM test_schedule WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")");

        $this->db->query("DELETE FROM temp_audit_report_email WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 

        $this->db->query("DELETE FROM tickets WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 

        $this->db->query("DELETE FROM ttat_alarm_notifications WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 
        $this->db->query("DELETE FROM analog_control_limits_log WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 

        $this->SitefunctionIot->deleteData("signup_temp","company_id",$company_id); // 23/10/2023
        $this->SitefunctionIot->deleteData("recipe_report","company_id",$company_id); // 23/10/2023
        $this->SitefunctionIot->deleteData("rooster_traceability","company_id",$company_id); // 23/10/2023
        $this->SitefunctionIot->deleteData("sap","company_id",$company_id); // 23/10/2023
        $this->SitefunctionIot->deleteData("sections","company_id",$company_id); // 23/10/2023
        $this->SitefunctionIot->deleteData("sensor_types","company_id",$company_id); // 23/10/2023
        $this->SitefunctionIot->deleteData("shifts","company_id",$company_id); // 23/10/2023
        $this->SitefunctionIot->deleteData("sites","company_id",$company_id); // 23/10/2023
        $this->SitefunctionIot->deleteData("tbl_auto_mailer_report","company_id",$company_id); // 23/10/2023
        // $this->SitefunctionIot->deleteData("tbl_company_jobs","company_id",$company_id); // 23/10/2023
        $this->SitefunctionIot->deleteData("tbl_cron_job_logs","company_id",$company_id); // 23/10/2023
        $this->SitefunctionIot->deleteData("tbl_department_master","company_id",$company_id); // 23/10/2023
        $this->SitefunctionIot->deleteData("tbl_external_reports","company_id",$company_id); // 23/10/2023
        $this->SitefunctionIot->deleteData("tbl_hourly_downtime_reason","company_id",$company_id); // 23/10/2023
        $this->SitefunctionIot->deleteData("tbl_iot_report_label","company_id",$company_id); // 23/10/2023
        $this->SitefunctionIot->deleteData("tbl_location_log","company_id",$company_id); // 23/10/2023
        $this->SitefunctionIot->deleteData("tbl_material_excel_log","company_id",$company_id); // 23/10/2023
        $this->SitefunctionIot->deleteData("tbl_model_mapping","company_id",$company_id); // 23/10/2023
        $this->SitefunctionIot->deleteData("tbl_module_report_users","company_id",$company_id); // 23/10/2023
        $this->SitefunctionIot->deleteData("tbl_multiple_resource_filter_log","company_id",$company_id); // 23/10/2023
        $this->SitefunctionIot->deleteData("tbl_reason_master","company_id",$company_id); // 23/10/2023
        if($this->db->table_exists("tbl_performance_setting")){
            $this->SitefunctionIot->deleteData("tbl_performance_setting","comapny_id",$company_id);
        }
        $this->SitefunctionIot->deleteData("tbl_rejection","company_id",$company_id);
        $this->SitefunctionIot->deleteData("tbl_shift_dashboard_setting","company_id",$company_id);
        $this->SitefunctionIot->deleteData("tbl_shift_holidays","company_id",$company_id);
        $this->SitefunctionIot->deleteData("tbl_sku_production_material_planning","company_id",$company_id);
        $this->SitefunctionIot->deleteData("tbl_station_master","company_id",$company_id);
        $this->SitefunctionIot->deleteData("tbl_things_connect_dashboard_labels","company_id",$company_id);
        $this->SitefunctionIot->deleteData("tbl_weld_insight_dashboard_config","company_id",$company_id);
        $this->SitefunctionIot->deleteData("tbl_weld_insight_label_config","company_id",$company_id);
        // End
        $this->SitefunctionIot->deleteData("ank_analog","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("ank_boolean","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("ank_counter","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("ank_device_allocation","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("ank_gateway","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("ank_shift","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("ank_tag_groups","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("bot","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("checksheets","company_id",$company_id); // 20/10/2023
        // $this->SitefunctionIot->deleteData("companies_users","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("company_databases","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("company_department","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("cron_schedule","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("device_add","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("device_types","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("devices","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("dynamic_labels","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("dynamic_labels","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("dynamic_labels_new","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("email_logs","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("form_via_form_report_esg_yearly","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("general_task_forms","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("global_tags","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("location_matrix","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("material_book","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("material_production_excel_log","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("material_production_planning_excel_log","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("material_production_upload","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("material_requirement_mail","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("material_subSku","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("material_tags","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("material_types","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("materials_description","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("materials_new","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("menu_labels","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("module_assigned","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("module_flow","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("module_flowdiagram","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("module_groups","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("module_linking","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("module_processflow","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("mpm_assets","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("mpm_line_speed","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("mpm_shift_update","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("opd_bmw_form","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("opd_bmw_signature","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("opd_doctor","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("opd_medicine_stock","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("opd_medicines","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("opd_patient_visits","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("opd_tags","company_id",$company_id); // 20/10/2023
        $this->SitefunctionIot->deleteData("po_details","company_id",$company_id); // 20/10/2023


        $this->SitefunctionIot->deleteData("ank_tags","company_id",$company_id); // tag delete
        $this->SitefunctionIot->deleteData("locations","company_id",$company_id); // location delete
        $this->SitefunctionIot->deleteData("plc_floattable_table_list","company_id",$company_id); //quarter delete
        $this->SitefunctionIot->deleteData("tbl_shift","company_id",$company_id); // shift delete
        $this->SitefunctionIot->deleteData("tbl_mould_planning","company_id",$company_id); // model delete
        $this->SitefunctionIot->deleteData("form_via_form_main_forms","company_id",$company_id); // Main form delete
        $this->SitefunctionIot->deleteData("form_via_form_schedules","company_id",$company_id);//main form schedule delete
        $this->SitefunctionIot->deleteData("form_via_form_sub_forms","company_id",$company_id); //sub form delete
        $this->SitefunctionIot->deleteData("modules","company_id",$company_id); //Module delete
        $this->db->query("SET FOREIGN_KEY_CHECKS = 0;");
        $this->db->query("DELETE FROM industries WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");
        $this->SitefunctionIot->deleteData("users","company_id",$company_id); //users delete 
        $this->db->query("SET FOREIGN_KEY_CHECKS = 1;");
        $this->SitefunctionIot->deleteData("companies","company_id",$company_id); // company delete
        $this->db->query('DELETE FROM module_label_group WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = '.$company_id.')');
        $this->db->query('DELETE FROM  modules_url WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = '.$company_id.')');
        $this->db->query('DELETE FROM  form_module_flow WHERE company_id = '.$company_id);
        $this->db->query('DELETE FROM  app_label_modulewise WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = '.$company_id.')');
        $this->db->query('DELETE FROM  module_groups WHERE company_id = '.$company_id);
        $this->db->query('DELETE FROM  module_linking WHERE company_id = '.$company_id);
        $this->db->query('DELETE FROM  module_plantwise WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = '.$company_id.')');
        $this->db->query('DELETE FROM  module_prefix WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = '.$company_id.')');
        $this->db->query('DELETE FROM  new_dynamic_label_modulwise WHERE company_id = '.$company_id);
        $this->db->query('DELETE FROM  report_column_modulwise WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = '.$company_id.')');
        $this->db->query('DELETE FROM  resource_assigned_modules WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = '.$company_id.')');
        $this->db->query('DELETE FROM  tbl_module_report_list WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = '.$company_id.')');
        $this->db->query('DELETE FROM  tbl_module_report_users WHERE company_id = '.$company_id);
        $this->db->query('DELETE FROM fvf_audit_answer_SKU WHERE module_id IN(SELECT module_id FROM modules WHERE company_id  = '.$company_id.')');
        
        echo "success.";
    }
    // end
    */
}

?>