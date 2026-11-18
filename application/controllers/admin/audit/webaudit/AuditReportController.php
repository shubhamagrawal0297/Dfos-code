<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class AuditReportController extends CI_Controller {
    
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User');
        $this->load->model('Sitefunction');
        $this->load->model('ChecksheetAuditModel');
        $this->load->model('AuditDashModel');
        $this->load->model('EmailModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
    }

    /* task by me */
    public function AuditReportList()
    {
        $fromdate = '';
        if(!$fromdate)
        {   
            $fromdate = date("Y-m-d", strtotime("-5 days"));
            $todate =  date("Y-m-d");
        }
        
        $array_arg = array("module_id"=>$this->module_id,"company_id"=>$this->company_id,"fromdate"=>$fromdate,"todate"=>$todate);
        $audit_report_list = $this->ChecksheetAuditModel->PlantWiseAllAuditData($array_arg);
        $data['audit_report_list'] = $audit_report_list;
        $data['todate'] = date("m/d/Y");
        $data['fromdate'] = date("m/d/Y", strtotime("-5 days"));
        $parameters = array('deleted_at'=>'0000-00-00 00:00:00', 'user_status'=>0, 'plant_id'=>$this->plant_id);
        $data['user_list'] = $this->CommonConnectionModel->fetchData('users', $parameters);
        $this->load->view('audit/audit_database/audit_reports',$data);
    }
    
    public function AuditReportPDF(){
        $fromdate = '';
        if(!$fromdate)
        {   
            $fromdate = date("Y-m-d", strtotime("-1 months"));
            $todate =  date("Y-m-d");
        }
        $audit_id = $this->input->get('audit_id');
        $audit_unique_id = $this->input->get('audit_unique_id');
        $array_arg = array("module_id"=>$this->module_id,"fromdate"=>$fromdate,"todate"=>$todate,'audit_id'=>$audit_id);
        $this->data['audit_report_list'] = $this->ChecksheetAuditModel->PlantIDWiseAuditData($array_arg);
        
        $url  = site_url()."api/v1/checksheet/audit/approve/view/".$audit_unique_id."?user_id=".$this->user_id;
        $this->data['audit_unique_id'] = $audit_unique_id;
        $this->data['approver_view'] = $this->callAPI("GET",$url,"",$this->Authorization);
        $this->load->view('audit/audit_database/audit_reports_pdf',$this->data);
    }

    public function audit_Report_Filter() 
    {
        $fromd = $this->input->get("fromdate");
        $tod = $this->input->get("todate");
        $fromdate = date("Y-m-d", strtotime($fromd));
        $todate = date("Y-m-d", strtotime($tod));
        $data['fromdate']  = $fromdate;
        $data['tomdate'] = $todate;
        $array_arg = array("module_id"=>$this->module_id,"company_id"=>$this->company_id,"fromdate"=>$fromdate,"todate"=>$todate);
        $audit_report_list = $this->ChecksheetAuditModel->PlantWiseAllAuditData($array_arg);
        $data['audit_report_list'] = $audit_report_list;
        
        $this->load->view('audit/audit_database/audit_report_filter',$data);
    }
 
    public function SendAuditReport()
    {   
        $email_id = $this->input->post("email");
        $emails = array_filter(is_array($email_id)?$email_id:[]);
        $fromdate = date("Y-m-d", strtotime("-1 days"));
        $todate =  date("Y-m-d");

        foreach ($emails as $key => $value) {
            $data_insert = array(
                "module_id"=>$this->module_id,
                "user_id"=>$this->user_id,
                "email_id"=>$value,
                'created_at'=>CURRENT_DATETIME
            );
            $inserted_id = $this->Sitefunction->insertData("temp_audit_report_email",$data_insert);
        } 
        //$email = $email_id;
        $email = implode(',', $emails);
        $subject = "Audit Report ";
        $message = "<p>Hello,</p>";
        $array_arg = array("module_id"=>$this->module_id,"company_id"=>$this->company_id,"fromdate"=>$fromdate,"todate"=>$todate);
        $audit_report_list = $this->ChecksheetAuditModel->PlantWiseAllAuditData($array_arg);

       if($audit_report_list)
        {     
                $message.= "<p>Pls find following Audit Report</p>";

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
                    $value->approve_status = "Rejected";
                    $color = 'red';
                    if($value->approve_status == 0){
                        $value->approve_status = "Pending";
                        $color = 'orange';
                    }
                    if($value->approve_status == 1){
                        $value->approve_status = "Approved";
                        $color = 'green';
                    }

                    $audit_unique_id = $value->audit_unique_id;
                    $nc = $this->ChecksheetAuditModel->getNCStatus($audit_unique_id);

                    $status = 'All Ok';
                    $color1 = 'green';
                    if($nc)
                    {
                        $status =  'Contains_NC';
                        $color1 = 'red';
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
        }
        else
        {
            $message.= "No Audit Done !";
        }
        $res = $this->EmailModel->sendEmail($email, null, $subject, $message);

        if($res)
        {
            echo "Email send successfully";
        }
        else
        {
            echo "error";
        }
        // $this->load->view('audit/audit_database/audit_reports',$data);
        redirect('admin/audit/report');
    } 

    public function SendNCAuditReport()
    {
        $email_id = $this->input->post("email");
        $emails = array_filter(is_array($email_id)?$email_id:[]);
        $fromdate = date("Y-m-d", strtotime("-1 months"));
        $todate =  date("Y-m-d");

        foreach ($emails as $key => $value) {
          $data_insert = array(
            "module_id"=>$this->module_id,
            "user_id"=>$this->user_id,
            "email_id"=>$value,
            "flag"=>'2',
            'created_at'=>CURRENT_DATETIME,
           );
            $inserted_id = $this->Sitefunction->insertData("temp_audit_report_email",$data_insert);
        } 
            //$email = $email_id;
        $email = implode(',', $emails);


                $subject = "Audit NCs Report";

                $message = "<p>Hello,</p>";

                $array_arg = array("module_id"=>$this->module_id,"company_id"=>$this->company_id,"fromdate"=>$fromdate,"todate"=>$todate);
                $audit_report_list = $this->ChecksheetAuditModel->getAuditNotOkQuestionListNCReport($array_arg);
                
                if($audit_report_list)
                  { 
                    $message.= "<p>Pls find following Audit NCs Report</p>";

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
                           
                          $ans_image = "<a href='https://qa.techfiles.ai/techfiles_products_qa/TechFiles/uploads/answer_image/".$value->answer_image."' target='_blank' rel='noopener noreferrer'><img src='https://qa.techfiles.ai/techfiles_products_qa/TechFiles/uploads/answer_image/".$value->answer_image."' height='100' width='100'/></a>"; 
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

                        }
                       else
                         {
                           $message.= "No Audit Done !";
                         }

                        $res = $this->EmailModel->sendEmail($email, null, $subject, $message);

                        if($res)
                        {
                        echo "Email send successfully";
                        }
                        else
                        {
                        echo "error";
                        }
        // $this->load->view('audit/audit_database/audit_reports',$data);
        redirect('admin/audit/ncreport');
    } 

    public function approverView($audit_unique_id)
    {   
        $url  = site_url()."api/v1/checksheet/audit/approve/view/".$audit_unique_id."?user_id=".$this->user_id;
        $data['audit_unique_id'] = $audit_unique_id;
        $data['approver_view'] = $this->callAPI("GET",$url,"",$this->Authorization);
        $this->load->view('audit/audit_database/audit_view',$data);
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
}

?>