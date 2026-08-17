<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class AuditDatabaseController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('ChecksheetModel');
        $this->load->model('ImageUpload');
        $this->load->model('AuditDatabaseModel');
        $this->load->model('ChecksheetAuditModel');
        $this->load->model("DashboardModel");
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
    }

    public function audit_list()
    {   
        $checksheet_list = $this->ChecksheetModel->CheckSheetList($this->company_id);
        $data['checksheet_list'] = $checksheet_list;
        $fromdate = date("m/d/Y", strtotime("-7 days"));
        $todate =  date("m/d/Y");
        $data['fromdate'] = $fromdate;
        $data['todate'] = $todate;
        $this->load->view('audit/audit_database/audit_database',$data);
    }

    public function locationListDepartmentWise()
    {
        $department_id = $this->input->get("department_id");
        $location_list = $this->AuditDatabaseModel->getLocationListDepartmentWise($department_id);
        print_r(json_encode($location_list));
    }

    public function checksheetListDepartLocatWise()
    {
        $department_id = $this->input->get("department_id");
        $location_id = $this->input->get("location_id");
        $checksheet_list = $this->AuditDatabaseModel->getChecksheetListDepartmentLocationWise($department_id,$location_id);
        print_r(json_encode($checksheet_list));
    }

    public function auditFilter()
    {
        $filter_data = $this->input->get("filter_data");
        if($filter_data && count($filter_data) > 0){
            $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$this->user_id);
            $user_data->company_id = $this->company_id;   
            $user_data->notok_list = "";
            $user_data->audit_detail = "yes";
            $user_data->checksheet_id = $filter_data['checksheet_id'];
            $user_data->question_ids = $filter_data['question_ids'];
            $user_data->module_id = $this->module_id;
            $user_data->all_data = "yes";
            $user_data->fromdate = $filter_data['fromdate'] ? date("Y-m-d",strtotime($filter_data['fromdate'])) : "";
            $user_data->todate = $filter_data['todate'] ? date("Y-m-d",strtotime($filter_data['todate'])) : "";
            $data['audit_list'] = $this->AuditDatabaseModel->AuditDatabaseFilter($user_data);
            $data['user_data'] = $user_data;
            $this->load->view('audit/audit_database/audit_database_filter',$data);
        }

    }

    public function audit_AllquestionIdWise($audit_unique_id)
    {
        $data['audit_detail_data'] = $this->AuditDatabaseModel->AuditListUniqueIdWise($audit_unique_id);
        $this->load->view('audit/audit_database/audit_detail_idwise',$data);
    }

    public function audit_NCReport()
    {
        $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$this->user_id);
        $user_data->interval_month = 1;
        $user_data->fromdate = "";
        $user_data->todate = "";
        $user_data->module_id = $this->module_id;
        $fromdate = '';
        if(!$fromdate)
        {   
            $fromdate = date("Y-m-d", strtotime("-1 months"));
            $todate =  date("Y-m-d");
        }
        $array_arg = array("module_id"=>$this->module_id,"company_id"=>$this->company_id,"fromdate"=>$fromdate,"todate"=>$todate);
        $audit_report_list = $this->ChecksheetAuditModel->getAuditNotOkQuestionListNCReport($array_arg);
        $data['audit_notok_list'] = $audit_report_list;
        $data['todate'] = date("m/d/Y");
        $data['fromdate'] = date("m/d/Y", strtotime("-1 months"));
        $parameters = array('deleted_at'=>'0000-00-00 00:00:00', 'user_status'=>0, 'plant_id'=>$this->plant_id);
        $data['user_list'] = $this->CommonConnectionModel->fetchData('users', $parameters);
        $this->load->view('audit/audit_database/audit_ncreport',$data);
    }

    public function audit_Report()
    {
        $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$this->user_id);
        $user_data->interval_month = 1;
        $user_data->fromdate = "";
        $user_data->todate = "";
        $user_data->module_id = $this->module_id;
        $data['audit_notok_list'] = $this->DashboardModel->getAuditReportList($user_data);
        $data['todate'] = date("m/d/Y");
        $data['fromdate'] = date("m/d/Y", strtotime("-1 months"));
        $this->load->view('audit/audit_database/audit_report',$data);
    }

    public function audit_NCReport_Filter()
    {
        $fromd = $this->input->get("fromdate");
        $tod = $this->input->get("todate");
        $fromdate = date("Y-m-d", strtotime($fromd));
        $todate = date("Y-m-d", strtotime($tod));
        $data['fromdate']  = $fromdate;
        $data['tomdate'] = $todate;
        $array_arg = array("module_id"=>$this->module_id,"company_id"=>$this->company_id,"fromdate"=>$fromdate,"todate"=>$todate);
        $audit_report_list = $this->ChecksheetAuditModel->getAuditNotOkQuestionListNCReport($array_arg);
        $data['audit_notok_list'] = $audit_report_list;
        $parameters = array('deleted_at'=>'0000-00-00 00:00:00', 'user_status'=>0, 'plant_id'=>$this->plant_id);
        $data['user_list'] = $this->CommonConnectionModel->fetchData('users', $parameters);
        $this->load->view('audit/audit_database/audit_ncreport_filter',$data);
    }
    
    public function audit_Report_Filter() 
    {
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $this->user_id);
        $user_data->fromdate = $fromdate;
        $user_data->todate = $todate;
        $user_data->module_id = $this->module_id;
        $data['audit_notok_list'] = $this->DashboardModel->getAuditReportList($user_data);
        $this->load->view('audit/audit_database/audit_report_filter',$data);
    }

    public function NcReportTaskUpdate(){
        $audit_id = $this->input->post("audit_id");
        $task_responsibility_id = $this->input->post("task_responsibility_id");
        $task_responsibility_id_old = $this->input->post("task_responsibility_id_old");
        $task_target_date = $this->input->post("task_target_date");
        $task_status = $this->input->post("task_status");
        $task_remark = $this->input->post("task_remark");
        $task_counter_measure = $this->input->post("task_counter_measure");
        $task_completion_date = $this->input->post("task_completion_date");
        $answer_image = $this->input->post("answer_image");
        $answer_remark = $this->input->post("answer_remark");
        $task_completion_image = $this->input->post("task_completion_image");
        
        if(!$audit_id || !$task_responsibility_id || !$task_target_date){
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);die();    
        }
        
        $update_array = array(
            "answer_remark"=>$answer_remark,
            "task_responsibility_id"=>$task_responsibility_id,
            "task_target_date"=>$task_target_date,
            "task_status"=>$task_status,
            "task_remark"=>$task_remark,
            "task_counter_measure"=>$task_counter_measure,
            "task_completion_date"=>$task_completion_date,
        );

        if(isset($_FILES['answer_image']) && $_FILES['answer_image']['name'] !=''){
            //vipin@21062023
            $valid_img = $this->Sitefunction->uploadFileExtensionValidity($_FILES['answer_image']['name'],'image');
            if($valid_img){
                $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."answer_image/";
                $update_array['answer_image'] = $this->ImageUpload->file_upload($upload_path,'answer_image');
            }
        }

        if(isset($_FILES['task_completion_image']) && $_FILES['task_completion_image']['name'] !=''){
            //vipin@21062023
            $valid_img = $this->Sitefunction->uploadFileExtensionValidity($_FILES['task_completion_image']['name'],'image');
            if($valid_img){
                $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."task_image/";
                $update_array['task_completion_image'] = $this->ImageUpload->file_upload($upload_path,'task_completion_image');
            }
        }

        $updated_id = $this->Sitefunction->updateData("checksheet_audits","audit_id",$audit_id,$update_array);
        if(!$updated_id){
            $this->session->set_flashdata('error', 'Data update error.');
            redirect($_SERVER['HTTP_REFERER']);die();
        }
        if($task_responsibility_id_old != $task_responsibility_id){
            $audit_data = $this->Sitefunction->getIdWiseData("checksheet_audits","audit_id",$audit_id);
            $auditor_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$audit_data->user_id);
            $noti_arg = array("user_id"=>$audit_data->user_id,"task_responsibility_id"=>$task_responsibility_id,"audit_id"=>$audit_id,"name"=>$auditor_data->firstname." ".$auditor_data->lastname,"target_date"=>$task_target_date);
            $this->NotificationModel->sendNotificationTaskResponsibility($noti_arg);
            $this->EmailModel->sendEmailTaskResponsibility($noti_arg);
        }
        $this->session->set_flashdata('success', 'Data updated sucessfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function checksheetQuestionList(){
        $checksheet_id = $this->input->get("checksheet_id");
        if($checksheet_id){
            $res = $this->db->query("SELECT question_id,question_name FROM questions WHERE checksheet_id = '".$checksheet_id."' AND deleted_at = '0000-00-00 00:00:00'");
            if($res->num_rows() > 0){
                $result = $res->result();
                print_r(json_encode($result));
            }
        }
    }
}

?>