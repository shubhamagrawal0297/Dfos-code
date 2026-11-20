<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
	class PartitionController extends CI_Controller
	{		
		public function __construct()
		{
			parent::__construct();

			// check user logged in
			if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
	            redirect("login",'refresh');die();
	        }

			// get session data from user logged 
	        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
	        $this->company_id = $this->session->userdata('company_data')['company_id'];
	        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
            $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
	        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
			
			// check module id session
            if(!isset($this->module_id) || empty($this->module_id)){
				redirect("admin/dashboard?clear=1",'refresh');die();
            }
			
			// load models 
			$this->load->model('PartitionModel');
			$this->load->model("IOTModel");
            $this->load->model('ThingsConnectModel');
		}

        // @Nilesh@14082024##- rejection report 
        public function partitionReport(){
            if(!isset($this->module_id) || empty($this->module_id)){
                redirect('admin/dashboard?clear=1','refrsh');
            }
            $report_id = $this->input->get('rid');

            $this->data['report_name'] = $this->SitefunctionIot->get_data_by_id("tbl_iot_report_label","id",$report_id,"report_name")[0]->report_name ?? 'Partitioned Data Report';

            $this->data['fromdate'] = date('Y-m-d');
            $this->data['machine_list'] = $this->IOTModel->machineList_New($this->module_id); //machine list
            $this->data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift","company_id",$this->company_id); //shift list
            // echo "<pre>";print_r($this->data);exit;
            $this->load->view('things_connect/partition/partition_report',$this->data);
        }
        // @Nilesh@14082024##- rejection report filter 
        public function partitionReportFilter(){
            $postData = $this->input->post();
            // echo "<pre>";print_r($postData);exit;
            $fromdate = $postData['fromdate'];
            $resource_id = $postData['resource_id'];
            $shift = $postData['shift'];
            ## Read value
            $draw = $postData['draw'];
            $start = $postData['start'];
            $rowperpage = $postData['length']; // Rows display per page
            $columnIndex = $postData['order'][0]['column']; // Column index
            $columnName = $postData['columns'][$columnIndex]['data']; // Column name
            $searchValue = $postData['search']['value']; // Search value

            if(!empty($fromdate)){
                $fromdate = date('Y-m-d',strtotime($fromdate));
            }else{
                $fromdate = date('Y-m-d');
            }

            $tablename = "tbl_oee_partitioned_".$this->module_id; 
            if(!$this->db->table_exists($tablename)){
                $response = array(
                    "draw" => 0,
                    "iTotalRecords" => 0,
                    "iTotalDisplayRecords" => 0,
                    "aaData" => false
                );
                echo json_encode($response);
                exit;
            }


            $arg_total = array("company_id"=>$this->company_id,"module_id" => $this->module_id,"is_total"=>1,"fromdate"=>$fromdate,"todate"=>$todate,"resource_id"=>$resource_id,"shift"=>$shift,"tablename"=>$tablename);
            $totalRecords = $this->PartitionModel->partition_report_filter($arg_total);
        
            $arg = array("company_id"=>$this->company_id, "module_id" => $this->module_id,"fromdate"=>$fromdate,"todate"=>$todate,"searchValue"=>$searchValue,"is_limit"=>1,"rowperpage"=>$rowperpage,"start"=>$start,"resource_id"=>$resource_id,"shift"=>$shift,"tablename"=>$tablename);  //@preamshankar@13062024 - To add user_id in arg

            $records = $this->PartitionModel->partition_report_filter($arg);
            // echo $this->db->last_query();exit;
            $arg['is_limit'] = 0;
            $arg['is_total'] = 1;
            $totalRecordsWithFilter = $this->PartitionModel->partition_report_filter($arg);
            
            $response = array(
                "draw" => intval($draw),
                "iTotalRecords" => $totalRecords,
                "iTotalDisplayRecords" => $totalRecordsWithFilter,
                "aaData" => $records
            );
            echo json_encode($response);
        }
        
    }
?>
