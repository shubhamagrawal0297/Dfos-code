<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class ReportColumnDynamicController extends CI_Controller {

    public function __construct(){
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }
        $this->load->model("ReportColumnDynamicModel");
        $this->data = array();
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
    }
    
    public function columnDynamicList($module_id){

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id"=>$module_id,"is_page"=>"module"));

        $reportid = $this->input->get("reportid");

        $array_mcheck = array("module_id"=>$module_id,"company_id"=>$this->company_id);
        $module_data = $this->Sitefunction->fetchData("modules",$array_mcheck);
        // if($_SERVER['REMOTE_ADDR'] == '49.205.174.140'){
        //     print_r($module_data);
        //     exit;
        // }
        if(!$module_data){
            redirect($_SERVER['HTTP_REFERER']);
        }
        $module_data = $module_data[0];

        $report_list = array(
            (object) array("report_type"=>"form_report","report_name"=>"Form Report"),
            (object) array("report_type"=>"checksheetaudit_report","report_name"=>"Checksheet Audit Report"),
            (object) array("report_type"=>"combine_checksheetaudit_report","report_name"=>"Combine Checksheet Audit Report"),
            (object) array("report_type"=>"nc_report","report_name"=>"NC Report"),
            (object) array("report_type"=>"closuretimetask_report","report_name"=>"Closure Time Report Form"),
            (object) array("report_type"=>"iot_hourly_production_mis","report_name"=>"IOT Hourly Production MIS Report"),
            (object) array("report_type"=>"iot_daily_production_mis","report_name"=>"IOT Daily Production MIS Report"),
            (object) array("report_type"=>"iot_daily_multi_resource_production","report_name"=>"IOT Daily Multi Resource Production MIS Report"),
            (object) array("report_type"=>"downtime_report","report_name"=>"IOT Downtime Report"),
            (object) array("report_type"=>"rejection_report","report_name"=>"IOT Rejection Report"),
            (object) array("report_type"=>"downtime_add_popup","report_name"=>"IOT Downtime (Add Pop-up) Report"),
            (object) array("report_type"=>"rejection_add_popup","report_name"=>"IOT Rejection (Add Pop-up) Report"),
            (object) array("report_type"=>"stock_upload","report_name"=>"Stock Upload"),
            (object) array("report_type"=>"production_planning","report_name"=>"Production Planning"),
            (object) array("report_type"=>"production_upload","report_name"=>"Production Upload"),
            (object) array("report_type"=>"recipe_dashboard","report_name"=>"Recipe Dashboard"),
            (object) array("report_type"=>"material_requirement","report_name"=>"Material Requirement"),
            // (object) array("report_type"=>"store_inventory","report_name"=>"Store Inventory"),
            // (object) array("report_type"=>"material_report","report_name"=>"Material Report"),
            // (object) array("report_type"=>"email_log","report_name"=>"Email Log")
            (object) array("report_type"=>"submission_report","report_name"=>"Form Submission Report"),
            (object) array("report_type"=>"audit_report","report_name"=>"Audit Report"),
        );

        $report_type = $reportid ? $reportid : $report_list[0]->report_type;

        $array_arg = array("report_type"=>$report_type,"module_id"=>$module_id);
        $reportcolumns = $this->ReportColumnDynamicModel->reportColumns($array_arg);
        // echo $this->db->last_query();exit();
        $this->data['module_id'] = $module_id;
        $this->data['report_list'] = $report_list;
        $this->data['reportcolumns'] = $reportcolumns;
        $this->data['report_type'] = $report_type;
        $this->data['module_name'] = $module_data->module_name;
        $this->data['active_module'] = 'module_controls';
        $this->load->view('settings/reportcolumndynamic/reportcolumndynamic',$this->data);
    }
    public function columnDynamicStore(){
        $module_id = $this->input->post("module_id");
        $report_column_id = $this->input->post("report_column_id");
        $report_column_modulwise_name = $this->input->post("report_column_modulwise_name");
        $is_column_dipslay = $this->input->post("is_column_dipslay");
        $report_type = $this->input->post("report_type");

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id"=>$module_id,"is_page"=>"module"));

        if(!$module_id || !$report_column_modulwise_name || !$report_column_id){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        foreach ($report_column_id as $key => $value) {

            // @Nilesh@26092025##-if column name empty then get defualt column name from database and update
            if(!$report_column_modulwise_name[$value]){
                $report_column_modulwise_name[$value] = $this->SitefunctionIot->get_data_by_id('report_columns',"report_column_id",$value,'report_column_name')[0]->report_column_name ?? '';
            }
            // end

            $insert_array = array(
                "report_column_id"=>$value,
                "module_id"=>$module_id,
                "report_column_modulwise_name"=>$report_column_modulwise_name[$value],
                "is_column_dipslay"=>$is_column_dipslay[$value] ? 1 : 0
            );

            $array_arg = array("module_id"=>$module_id,"report_column_id"=>$value);
            $alreadydata = $this->Sitefunction->fetchData("report_column_modulwise",$array_arg);

            if($alreadydata){
                $insert_array['updated_at'] = CURRENT_DATETIME;
                $this->Sitefunction->updateData("report_column_modulwise","report_column_module_id",$alreadydata[0]->report_column_module_id,$insert_array);
            }else{
                $insert_array['created_at'] = CURRENT_DATETIME;
                $this->Sitefunction->insertData("report_column_modulwise",$insert_array);
            }

        }

        $this->session->set_flashdata('success', 'Renamed Successfully.');
        redirect("admin/settings/reportcolumndynamic/".$module_id."?reportid=".$report_type);

    }

    public function columnDefaultStore(){
        $report_type = $this->input->post("report_type");
        $report_column_type = $this->input->post("report_column_type");
        $report_column_name = $this->input->post("report_column_name");
        $module_id = $this->input->post("module_id");

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id"=>$module_id,"is_page"=>"module"));

        if(!$report_type || !$report_column_type || !$report_column_name){
            $this->session->set_flashdata('error_defaultcolumn', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $insert_array = array(
            "report_name"=>$report_type,
            "report_column_type"=>$report_column_type,
            "report_column_name"=>$report_column_name
        );
        $array_arg = array("report_name"=>$report_type,"report_column_type"=>$report_column_type);
        $alreadydata = $this->Sitefunction->fetchData("report_columns",$array_arg);

        if($alreadydata){
            $this->session->set_flashdata('error_defaultcolumn', 'This column type already exits.');
        }else{
            $insert_array['created_at'] = CURRENT_DATETIME;
            $this->Sitefunction->insertData("report_columns",$insert_array);
            $this->session->set_flashdata('success_defaultcolumn', 'Column Inserted');
        }
        redirect("admin/settings/reportcolumndynamic/".$module_id."?reportid=".$report_type."&columnadd=yes");
            
    }

}

?>