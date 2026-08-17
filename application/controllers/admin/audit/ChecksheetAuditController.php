<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class ChecksheetAuditController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User');
        $this->load->model('Sitefunction');
        $this->load->model('ChecksheetAuditModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
    }

    public function audit_list()
    {	
        $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$this->user_id);
        $user_data->company_id = $this->company_id;

        /* Department */
        $data['department_list'] = $this->ChecksheetAuditModel->getDepartmentListAudited($user_data);
        $department_id = count($data['department_list']) > 0 && isset($data['department_list'][0]) ? $data['department_list'][0]->department_id : ''; 
        $this->session->set_userdata("audit_filter_department_id",$department_id);

        $department_name = count($data['department_list']) > 0 && isset($data['department_list'][0]) ? $data['department_list'][0]->department_name : ''; 
        $this->session->set_userdata("audit_filter_department_name",$department_name);
        $user_data->department_id = $department_id;
        /* end */

        $data['location_list'] = $this->ChecksheetAuditModel->getLocationListDepartmentWise($department_id);
        $this->load->view('audit/auditreport/checksheet_audit_list',$data);
    }

    public function departmentAuditListFilter()
    {
        $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$this->user_id);
        $user_data->company_id = $this->company_id
        $user_data->department_id = $department_id;
        $department_data = $this->Sitefunction->getIdWiseData("departments","department_id",$department_id);
        $this->session->set_userdata("audit_filter_department_name",$department_data->department_name);
        $this->session->set_userdata("audit_filter_department_id",$department_id);
        
        $data['location_list'] = $this->ChecksheetAuditModel->getLocationListDepartmentWise($department_id);
        $this->load->view('audit/auditreport/checksheet_audit_list_filter',$data);
    }

    public function audit_detail($location_id)
    {
        $data['location_id'] = $location_id;
        $location_data = $this->Sitefunction->getIdWiseData("locations","location_id",$location_id);
        $data['location_name'] = $location_data->location_name;

        /* location filter*/
        $department_id = $this->session->userdata("audit_filter_department_id");
        $data['checksheet_list'] = $this->ChecksheetAuditModel->getChecksheetListDepartmentLocationWise($department_id,$location_id);

        $checksheet_id = count($data['checksheet_list']) > 0 ? $data['checksheet_list'][0]->checksheet_id : ''; 
        $this->session->set_userdata("audit_filter_checksheet_id",$checksheet_id);
        /* end */

        $data['department_name'] = $this->session->userdata("audit_filter_department_name");
        $this->load->view('audit/auditreport/checksheet_audit_detail',$data);
    }

    function getMonthAllDate($month,$year)
    {
        $list=array();$year = $year;$month = $month; //date("m");//06;
        for($d=1; $d<=31; $d++){
            $time=mktime(12, 0, 0, $month, $d, $year);          
            if (date('m', $time)==$month){
                if($month == date("m")){
                    $date_1 = date('Y-m-d', $time);
                    if($date_1 <= date("Y-m-d")){
                        $list[]=date('Y-m-d', $time);
                    }
                }else{
                    $list[]=date('Y-m-d', $time);
                }
            }  
        }
        return $list;
    }

    public function auditDetailFilterMonth()
    {
        $month = $this->input->get("month");
        $year = $this->input->get("year");
        $typefilter = $this->input->get("typefilter");
        $location_id = $this->input->get("location_id");
        $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$this->user_id);
        $user_data->company_id = $this->session->userdata('company_data')['company_id'];   
        $user_data->notok_list = "";  
        $user_data->audit_detail = "yes";

        /*location filter */
        $department_id = $this->session->userdata("audit_filter_department_id");
        $user_data->department_id = $department_id;
        $data['department_id'] = $department_id;
        
        $checksheet_id = $this->input->get("checksheet_id");
        if($checksheet_id && $checksheet_id !=''){
            $this->session->set_userdata("audit_filter_checksheet_id",$checksheet_id);
        }
        $checksheet_id = $this->session->userdata("audit_filter_checksheet_id");
        $user_data->checksheet_id = $checksheet_id;
        $data['checksheet_id'] = $checksheet_id;
        /* end */

        $year = $year && $year !='' ? $year : date("Y");
        $user_data->year = $year;
        $data['year'] = $year;
        $data['month'] = $month;
        $data['list_dates'] = $this->getMonthAllDate($month,$year);
        if($typefilter != 'Month'){
            $data['month'] = null;
            $month =  "Date";
            $data['list_dates'] = array();
        }

        $data['typefilter'] = $typefilter == "" ? 'Date' : $typefilter;
        $data['location_id'] = $location_id;
        $user_data->filter_audit_month = $month;
        $user_data->location_id = $location_id;
        $data['audit_list'] = $this->ChecksheetAuditModel->CheckSheetAuditListDashboardView($user_data); // CheckSheetAuditListDashboard
        
        $this->load->view('audit/auditreport/checksheet_audit_detail_filter',$data);
    }

    public function audit_AllquestionIdWise($audit_unique_id)
    {
        $data['audit_detail_data'] = $this->ChecksheetAuditModel->AuditListUniqueIdWise($audit_unique_id);
        $this->load->view('audit/auditreport/audit_detail_idwise',$data);
    }
}

?>