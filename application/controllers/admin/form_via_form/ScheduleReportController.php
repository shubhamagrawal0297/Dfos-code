<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class ScheduleReportController extends CI_Controller {

    public function __construct()
    {

        // error_reporting(E_ALL);
        // ini_set('display_errors', '1');
        parent::__construct();
        $this->load->model('FormViaFormReportModel');
        $this->load->model("FormViaFormMainModel");
        $this->load->model("ReportColumnDynamicModel");
        $this->load->model("IOTModel");

        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
    }
    public function pmComplianceReport(){
        // @Nilesh@06032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"pm_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end
        $fromdate = date("Y-m-d", strtotime("-1 month"));
        $todate = date("Y-m-d");
        $this->data['plants'] = $this->FormViaFormReportModel->pmSchedulePlantList(array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_role"=>$this->user_role,"user_id"=>$this->user_id));
        $this->data['fromdate'] = $fromdate;
        $this->data['todate'] = $todate;
        $this->data['infra_label'] = $this->Sitefunction->infraLabels(array("company_id"=>$this->company_id,"label_type"=>"infra"));
        $plant_ids = array_column($this->data['plants'], "plant_id");
        $plant_ids = implode(',',$plant_ids);
        $this->data['plant_users'] = $this->FormViaFormReportModel->getPlantUsers($plant_ids);
        $this->load->view('form_via_form/report/pm_compliance/pm_compliance',$this->data);
    }
    public function pmScheduleReportAjax(){

        $postData = $this->input->post();

        $month_date = $postData['month_date'] ?? date('Y-M');
        ## Read value
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length']; // Rows display per page
        $columnIndex = $postData['order'][0]['column']; // Column index
        $columnName = $postData['columns'][$columnIndex]['data']; // Column name
        $searchValue = $postData['search']['value']; // Search value

        $arg_total = array("module_id"=>$this->module_id,"month_date"=>$month_date,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"is_total"=>1);
        $totalRecords = $this->pmComplianceReportNew($arg_total);
        
        $arg = array("module_id"=>$this->module_id,"month_date"=>$month_date,"searchValue"=>$searchValue,"area_id"=>$postData['area_id'],"plant_id"=>$postData['plant_id'],"resource_id"=>$postData['resource_id'],"subresource_id"=>$postData['subresource_id'],"audit_type"=>$postData['audit_type'],"is_limit"=>1,"rowperpage"=>$rowperpage,"start"=>$start,"user_id"=>$this->user_id,"user_role"=>$this->user_role);
        $records = $this->pmComplianceReportNew($arg);
        //$records = $this->FormViaFormReportModel->pmComplianceReportList($arg);//commented@kiran@11-12-2023

        $arg['is_limit'] = 0;
        $arg['is_total'] = 1;
        $totalRecordsWithFilter = $this->pmComplianceReportNew($arg);
        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter,
            "aaData" => $records
        );
        echo json_encode($response);
    }

    /*
    @kiran@11-dec-2023@Audit-done count match issue
    */
    function pmComplianceReportNew($arg){
        $arg['month_date'] = date('Y-m',strtotime($arg['month_date']));

        $this->db->select("fs.*,fm.fvf_main_form_name,la.location_name as resource_name");
        $this->db->from("form_via_form_schedules fs");
        $this->db->join("form_via_form_main_forms fm","fs.fvf_main_form_id = fm.fvf_main_form_id");
        $this->db->join('locations la','la.location_id = fs.resource_id','LEFT');
        $this->db->where("fs.deleted_at","0000-00-00 00:00:00");
        $this->db->where("fm.deleted_at","0000-00-00 00:00:00");
        $this->db->where("fs.module_id",$arg['module_id']);

        //Filter list based on schedule between from-to date
        if($arg['month_date']){
            // $this->db->where("(DATE_FORMAT(fs.fvf_schedule_startdate, '%Y-%m') = '{$arg['month_date']}' OR DATE_FORMAT(fs.fvf_schedule_enddate, '%Y-%m') = '{$arg['month_date']}')");
            // @Maulik @28-05-2024 get data between month and year specified
            $this->db->where("DATE_FORMAT(fs.fvf_schedule_startdate, '%Y-%m') >=", $arg['month_date']);
            $this->db->where("DATE_FORMAT(fs.fvf_schedule_enddate, '%Y-%m') <=", $arg['month_date']);
        }

        //Filter plant_id
        if($arg['plant_id'] && !$arg['area_id']){
            $this->db->where("fs.area_id IN (SELECT department_id FROM departments WHERE plant_id = '".$arg['plant_id']."')");
        }
        
        //Filter area_id
        if($arg['area_id']){
            $this->db->where("fs.area_id",$arg['area_id']);
        }else{
            //Filter list records based on area assign to login user
            if($arg['user_role'] > 2){
                $this->db->where("fs.area_id IN (SELECT area_id FROM user_areas WHERE user_id = '".$arg['user_id']."')");
            }
        }

        if($arg['resource_id']){
            $this->db->where("fs.resource_id",$arg['resource_id']);
        }
        if($arg['subresource_id']){
            $this->db->where("fs.subresource_id",$arg['subresource_id']);
        }
        if($arg['frequency_type']){
            $this->db->where("fs.fvf_schedule_frequency",$arg['frequency_type']);
        }
        
        //Check schedule is audited or not based on auditid
        if($arg['audit_type'] == 'done'){
            $this->db->where("EXISTS ( SELECT 1 FROM form_via_form_schedule_intervals inter
                WHERE inter.fvf_schedule_id = fs.fvf_schedule_id
                AND inter.audit_id > 0 AND ( DATE_FORMAT(inter.startdate, '%Y-%m') = '{$arg['month_date']}' OR DATE_FORMAT(inter.enddate, '%Y-%m') = '{$arg['month_date']}') )", null, false);
        }else if($arg['audit_type'] == 'not_done'){
            $this->db->where("NOT EXISTS ( SELECT 1 FROM form_via_form_schedule_intervals inter
                WHERE inter.fvf_schedule_id = fs.fvf_schedule_id
                AND ( (inter.audit_id > 0) AND (DATE_FORMAT(inter.startdate, '%Y-%m') = '{$arg['month_date']}' OR DATE_FORMAT(inter.enddate, '%Y-%m') = '{$arg['month_date']}') )
            )", null, false);
        }

        if($arg['searchValue']){
            $this->db->where("(fm.fvf_main_form_name LIKE '%".$arg['searchValue']."%' OR la.location_name LIKE '%".$arg['searchValue']."%' OR fs.fvf_schedule_frequency LIKE '%".$arg['searchValue']."%' OR fs.fvf_schedule_startdate LIKE '%".date('Y-m-d',strtotime($arg['searchValue']))."%')");
        }
        if($arg['is_limit']){
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }

        $this->db->group_by("fs.fvf_schedule_id");

        $res = $this->db->get();

        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        
        $result = $res->result();
        
        if($arg['is_total']){
            return count($result);
        }

        $data = array();

        foreach($result as $value){

            $countData = $this->getPlannedActual(array('fvf_schedule_id'=>$value->fvf_schedule_id,"month_date"=>$arg['month_date']));
            $value->Planned = $countData ? $countData->planned : 0;
            $value->Actual = $countData ? $countData->actual : 0;

            $value->Month_Year = $arg['month_date'];

            $users = $this->User->getUsernamesFromIds($value->fvf_schedule_users);
            $value->username = $users;

            $array_arg = array("site_id"=>$value->site_id,"plant_id"=>$value->plant_id,"area_id"=>$value->area_id,"subresource_id"=>$value->subresource_id);
            $infra_data = $this->FormViaFormReportModel->fvfAuditSitePlantName($array_arg);
            $value->site_name = $infra_data->site_name;
            $value->plant_name = $infra_data->plant_name;
            $value->area_name = $infra_data->area_name;
            $value->subresource_name = $infra_data->subresource_name;
            $value->resource_id = $value->resource_id ? $value->resource_id : "";
            $value->subresource_id = $value->subresource_id ? $value->subresource_id : "";
            $value->area_id = $value->area_id ? $value->area_id : "";
            $value->plant_id = $value->plant_id ? $value->plant_id : "";

            $frequencyDaysLabel = htmlspecialchars((string)$value->fvf_schedule_frequency_days, ENT_QUOTES, 'UTF-8');
            $value->fvf_schedule_frequency_days = $frequencyDaysLabel;
            $value->fvf_schedule_frequency = $value->fvf_schedule_frequency == 'Custom' ? $value->fvf_schedule_frequency." ( ".$frequencyDaysLabel." Days)" : $value->fvf_schedule_frequency;

            $data[] = $value;
        }
        return $data;
    }

    function getPlannedActual($arg){
        $row = $this->db->query("SELECT COUNT(id) as planned,SUM(CASE WHEN (audit_id IS NOT NULL AND audit_id > 0) THEN 1 ELSE 0 END) as actual FROM form_via_form_schedule_intervals WHERE fvf_schedule_id = {$arg['fvf_schedule_id']} AND (DATE_FORMAT(startdate, '%Y-%m') = '{$arg['month_date']}' OR DATE_FORMAT(enddate, '%Y-%m') = '{$arg['month_date']}')")->row();
        return $row;
    }
}