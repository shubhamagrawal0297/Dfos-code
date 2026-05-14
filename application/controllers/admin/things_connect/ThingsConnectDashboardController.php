<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
	class ThingsConnectDashboardController extends CI_Controller
	{
		
		public function __construct()
		{
			parent::__construct();
			if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
	            redirect("login",'refresh');die();
	        }
	        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
	        $this->company_id = $this->session->userdata('company_data')['company_id'];
	        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
			$this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
	        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
        	$this->load->model('ThingsConnectModel');
        	$this->load->model('ThingsConnectDashboardModel');
        	$this->load->model('ModuleModel');
        	$this->load->model('IOTModel');
			$this->load->model('LocationModel');

			// ini_set('display_errors', '1');
       		// error_reporting(E_ALL);
        	// error_reporting(E_ERROR | E_PARSE);
		}
		/*@Nilesh 18/10/2023*/
		/*performance dashboard */
		public function performanceDashboard(){
			if(!isset($this->module_id) || empty($this->module_id)){
				redirect('admin/dashboard?clear=1','refrsh');
			}
			$crrent_date = date('Y-m-d');
	        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
	        $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
	        $shiftstarttime = $crrent_date.' '.$startTimett;
	        $checkToday = strtotime(CURRENT_DATETIME);
	        if(strtotime($shiftstarttime) <= $checkToday){
	            $fromdate = date('Y-m-d');
	        }else{
	            $fromdate = date('Y-m-d',strtotime('-1 day'));
	        }
	        $this->data['today'] = $fromdate;
        	$this->data['formdate'] = $fromdate.' '.$startTimett;

        	// shfit working hours
        	$total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        	$working_hor = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        	$this->data['todate'] = date("Y-m-d H:i:s", strtotime('+'.$working_hor.' hours', strtotime($fromdate.' '.$startTimett)));

        	$this->data['module_id'] = $this->module_id;
        	$this->data['machine_list'] = $this->ThingsConnectDashboardModel->get_machine_list($this->module_id);

        	$this->data['dashboard_list'] = $this->ModuleModel->audit_dashboard_list($this->module_id);
			$this->data['module_url'] = $this->SitefunctionIot->get_data_by_id("modules_url","module_id",$this->module_id,"modules_url_id,url,height,title,url_status");
        	// echo "<pre>";print_r($this->data);exit();

        	$this->load->view('things_connect/dashboard/new_design/shop_dashboard',$this->data);

		}
		// @Nilesh@19062024 external dashboard show 
		public function externalDashboard($dashboard_id = 0){
			if(!isset($this->module_id) || empty($this->module_id)){
				redirect('admin/dashboard?clear=1','refrsh');
			}
			$this->data['module_id'] = $this->module_id;
        	$this->data['machine_list'] = $this->ThingsConnectDashboardModel->get_machine_list($this->module_id);

        	$this->data['dashboard_list'] = $this->ModuleModel->audit_dashboard_list($this->module_id);
			$this->data['module_url'] = $this->SitefunctionIot->get_data_by_id("modules_url","module_id",$this->module_id,"modules_url_id,url,height,title,url_status",array("url_status"=>"1"));

			$this->data['active_url_id'] = $dashboard_id;
			$this->data['active_dashboard'] = $this->SitefunctionIot->get_data_by_id("modules_url","modules_url_id",$dashboard_id)[0] ?? "";
			// echo "<pre>";print_r($this->data);exit();
			// echo $this->module_id;exit;
			//@bhavesh@14052026 - SJOT user forcefully login based on token
			$this->data['encryptedUser'] = $this->SitefunctionIot->encrypt($this->Authorization);
			$this->load->view('things_connect/dashboard/new_design/external_dashboard_show',$this->data);
		}
		// @Nilesh@08082024##- production-planning for plan mannger 
		public function productionPlanning(){
			if(!isset($this->module_id) || empty($this->module_id)){
				redirect('admin/dashboard?clear=1','refrsh');
			}
			$this->data['production_type'] = $this->SitefunctionIot->get_data_by_id("companies","company_id",$this->company_id,"production_planning_type",array(),"","","","row")->production_planning_type ?? '';
			$this->data['module_id'] = $this->module_id;
			$this->data['active_twin'] = 'production_planning';
			$this->load->view('things_connect/dashboard/new_design/proudction_planning',$this->data);
		}
		// @Nilesh@08082024- production planning filter 
		public function productionPlanningFilter(){
			$this->load->model('ThingsConnectReportModel');
			$postData = $this->input->post();
			$fromdate = $postData['fromdate'];
			$status = $postData['status'] ?? "";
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

			$arg_total = array("company_id"=>$this->company_id, "module_id"=>$this->module_id, "site_id"=>$this->site_id,"user_role"=>$this->user_role,"user_id"=>$this->user_id,"is_total"=>1,"fromdate"=>$fromdate,"status"=>$status);
			
			if(empty($status)){
				$totalRecords = $this->ThingsConnectReportModel->productionPlanningReportfilterNew($arg_total);
			}else{
				$totalRecords = $this->LocationModel->productionPlanningDatafilter($arg_total);
			}
		
			$arg = array("company_id"=>$this->company_id, "module_id"=>$this->module_id, "user_id"=>$this->user_id,"fromdate"=>$fromdate,"status"=>$status,"searchValue"=>$searchValue,"is_limit"=>1,"rowperpage"=>$rowperpage,"start"=>$start,"user_role"=>$this->user_role);  //@preamshankar@13062024 - To add user_id in arg
			if(empty($status)){
				$records = $this->ThingsConnectReportModel->productionPlanningReportfilterNew($arg);
			}else{
				$records = $this->LocationModel->productionPlanningDatafilter($arg);
			}
			// echo $this->db->last_query();exit;
			$arg['is_limit'] = 0;
			$arg['is_total'] = 1;
			if(empty($status)){
				$totalRecordsWithFilter = $this->ThingsConnectReportModel->productionPlanningReportfilterNew($arg);
			}else{
				$totalRecordsWithFilter = $this->LocationModel->productionPlanningDatafilter($arg);
			}
			
			$response = array(
				"draw" => intval($draw),
				"iTotalRecords" => $totalRecords,
				"iTotalDisplayRecords" => $totalRecordsWithFilter,
				"aaData" => $records
			);
			echo json_encode($response);
		}

		// @Nilesh@26112024 machine plan info data
		public function planInfo(){
			$machine_id = $this->input->get("machine_id");
			$fromdate = $this->input->get("fromdate");
			$todate = $this->input->get("todate");
			$active_multipler = $this->input->get("active_multipler");
			$plan_production = $this->input->get("plan_production");


			$data['location_name'] = $this->SitefunctionIot->get_data_by_id("locations","location_id",$machine_id,"location_name")[0]->location_name ?? "";

			$tablename = "plc_floattable_".$machine_id;

			$production_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$machine_id,"CONCAT('tag',tag_id) AS tag_id",array("parameter_datatype"=>"23","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"counter"),"","","","row")->tag_id ?? "";

			$fromdate = !empty($fromdate) && $fromdate != '-' ? date('Y-m-d H:i:s',strtotime($fromdate)) : '';
            $todate = !empty($todate) && $todate != '-' ? date('Y-m-d H:i:s',strtotime($todate)) : '';
			$active_multipler = $active_multipler != '-' && $active_multipler > 0 ? $active_multipler : 1;
			$actual_shots = 0;
			if($this->db->table_exists($tablename) && $production_tag != '' && $fromdate != '-' && $todate != '-'){
                $actual_shots = $this->db->query("SELECT ROUND(SUM(".$production_tag.")) AS actual_shots FROM ".$tablename." WHERE created_at BETWEEN '".$fromdate."' AND '".$todate."'")->row()->actual_shots ?? 0;
            }
			$data['plan_production'] = $plan_production;
            $data['actual_production'] = $actual_shots > 0 ? round($actual_shots * $active_multipler) : 0;
            $data['balance_quantity'] = round($plan_production - $data['actual_production']);

			$this->load->view("things_connect/dashboard/new_design/plan_info_model",$data);
		}
		// end
		// @Nilesh@08082024##- machine planned list 
		public function machinePlan(){
			$data['active_twin'] = 'machine';
			$data['user_role'] = $this->user_role;
			$data['user_id'] = $this->user_id;
			$data['dylabels'] = $this->Sitefunction->getDynamicLables();
		  
	
			$this->load->view("things_connect/dashboard/new_design/machine_list",$data);
		}
		public function machinePlanFilter(){
			
			$postData = $this->input->post();
		  
			## Read value
			$draw = $postData['draw'];
			$start = $postData['start'];
			$rowperpage = $postData['length']; // Rows display per page
			$columnIndex = $postData['order'][0]['column']; // Column index
			$columnName = $postData['columns'][$columnIndex]['data']; // Column name
			$searchValue = $postData['search']['value']; // Search value
	
			$arg_total = array("company_id"=>$this->company_id,"site_id"=>$this->site_id,"user_role"=>$this->user_role,"user_id"=>$this->user_id,"is_total"=>1);
			$totalRecords = $this->LocationModel->machinesListDigitalTwinNew($arg_total);
		   
			$arg = array("company_id"=>$this->company_id, "user_id"=>$this->user_id, "site_id"=>$this->site_id,"searchValue"=>$searchValue,"is_limit"=>1,"rowperpage"=>$rowperpage,"start"=>$start,"user_role"=>$this->user_role);  //@preamshankar@13062024 - To add user_id in arg
			$records = $this->LocationModel->machinesListDigitalTwinNew($arg);
		   
			$arg['is_limit'] = 0;
			$arg['is_total'] = 1;
			$totalRecordsWithFilter = $this->LocationModel->machinesListDigitalTwinNew($arg);
			
			$response = array(
				"draw" => intval($draw),
				"iTotalRecords" => $totalRecords,
				"iTotalDisplayRecords" => $totalRecordsWithFilter,
				"aaData" => $records
			);
			echo json_encode($response);
		}
		
		// end 
		/**
		 * @Nilesh@19032025
         * Deletes a plan by its ID and removes related data from associated tables.
         * 
         * @param int $plan_id The ID of the plan to be deleted.
         */
		public function deletePlan($plan_id) {
			// Get location ID from request
			$location_id = $this->input->get("location_id");

			// Validate plan ID and location ID
			if (empty($plan_id) || !is_numeric($plan_id) || $plan_id <= 0 || empty($location_id) || !is_numeric($location_id)) {
				$this->session->set_flashdata('error', 'Error: Invalid plan ID or location ID.');
				redirect($_SERVER['HTTP_REFERER']);
				return;
			}
			
			// Load the required model
			$this->load->model('ThingsConnectReportModel');
			
			// Retrieve partitioned table information for the given location
			$partitioned_data = $this->ThingsConnectReportModel->get_partitioned_table_info($location_id);
			
			// Check if partitioned data exists and delete relevant records
			if (!empty($partitioned_data)) {
				foreach ($partitioned_data as $value) {
					$tablename = $value->partitioned_table ?? "";
					
					// Check if the table exists before attempting deletion
					if (!empty($tablename) && $this->db->table_exists($tablename) && $this->db->field_exists('planned_id', $tablename)) {
						$this->SitefunctionIot->deleteData($tablename, "planned_id", $plan_id);
					}
				}
			}
			
			// Delete related data from production planning table
			$this->SitefunctionIot->deleteData("tbl_production_planning", "id", $plan_id);
			
			// Delete related data from production planning data table
			$this->SitefunctionIot->deleteData("tbl_production_planning_data", "planned_id", $plan_id);
			
			// Set success message
			$this->session->set_flashdata('success', 'Plan and associated data deleted successfully.');
			
			// Redirect back to the previous page
			redirect($_SERVER['HTTP_REFERER']);
		}
		// end
	}
?>