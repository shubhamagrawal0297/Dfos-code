<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
	class ManPowerController extends CI_Controller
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

			$is_manpower_planning = $this->SitefunctionIot->get_data_by_id('users','user_id',$this->user_id,"is_man_power_planning")[0]->is_man_power_planning ?? 0;

			if($is_manpower_planning != 1){
				redirect("admin/dashboard?clear=1",'refresh');die();
			}
			
			// check module id session
            if(!isset($this->module_id) || empty($this->module_id)){
				redirect("admin/dashboard?clear=1",'refresh');die();
            }
			
			// load models 
			$this->load->model('ManPowerModel');
			$this->load->model("IOTModel");
		}

        // @Nilesh@28012025##-manpower planning page  form view 
        public function mapPlanningPlanning(){

			$todate = date('Y-m-d'); //defulat current date

			// echo $this->module_id;exit;

			$shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc"); //Shift A data
        	$shiftstarttime = !empty($shiftStart->start_time) ? $todate.' '.$shiftStart->start_time : '';
			$checkToday = strtotime(CURRENT_DATETIME);
			if(strtotime($shiftstarttime) <= $checkToday){
				$fromdate = date('Y-m-d',strtotime($todate));
			}else{
				$fromdate = date('Y-m-d',strtotime('-1 day',strtotime($todate)));
			}
			$this->data['fromdate'] = $fromdate;
			// get current shift hour and date
			$this->data['current_hour'] = $this->SitefunctionIot->get_shift_data($this->company_id,$fromdate,CURRENT_DATETIME);

			if(!empty($this->data['current_hour'])){
				$this->data['current_shift'] = $this->SitefunctionIot->get_data_by_id("tbl_shift","shift_id",$this->data['current_hour']->shift_id)[0] ?? array();
				$this->data['active_shift_data'] = $this->SitefunctionIot->get_data_by_id("tbl_manpower_planning","module_id",$this->module_id,"*",array("shift_date"=>$fromdate,"shift_id"=>$this->data['current_shift']->shift_id),"","","","row");
				$this->data['manpower_planning_id'] = $this->data['active_shift_data']->id ?? 0;
			}

			// @Nilesh@11032026## get man power user basis on module changes
			// get quality incharge
			$arg_array = array("company_id" => $this->company_id, "module_id" => $this->module_id, "user_designation" => "Quality Incharge");
			$this->data['quality_incharge'] = $this->ManPowerModel->getManPowerUser($arg_array);
			
			// $this->data['quality_incharge'] = $this->SitefunctionIot->get_data_by_id("users","company_id",$this->company_id,"user_id,CONCAT(firstname,' ',lastname) AS username",array("user_designation"=>"Quality Incharge","deleted_at"=>"0000-00-00 00:00:00","user_status"=>0)); //"user_role"=>3

			// @Nilesh@11032026## get line shift incharge basis on module changes
			// get line shift incharge 
			$arg_array['user_designation'] = 'Supervisor';
			$this->data['shift_incharge'] = $this->ManPowerModel->getManPowerUser($arg_array);
			// $this->data['shift_incharge'] = $this->SitefunctionIot->get_data_by_id("users","company_id",$this->company_id,"user_id,CONCAT(firstname,' ',lastname) AS username",array("user_designation"=>"Supervisor","deleted_at"=>"0000-00-00 00:00:00","user_status"=>0)); //"user_role"=>3

			// @Nilesh@11032026## get machine operator incharge basis on module changes
			// get machine operator incharge 
			$arg_array['user_designation'] = 'Operator';
			$this->data['machine_operators'] = $this->ManPowerModel->getManPowerUser($arg_array);
			// $this->data['machine_operators'] = $this->SitefunctionIot->get_data_by_id("users","company_id",$this->company_id,"user_id,CONCAT(firstname,' ',lastname) AS username",array("user_designation"=>"Operator","deleted_at"=>"0000-00-00 00:00:00","user_status"=>0)); //"user_role"=>3

			// echo "<pre>";print_r($this->data);exit;

			// get module id wise line list 
			$this->data['line_list'] = $this->ManPowerModel->get_lines($this->module_id);
			$this->data['module_id'] = $this->module_id;

			// $this->data['machine_list'] = $this->IOTModel->moduleWiseLoction($this->module_id);
			$this->data['machine_list'] = $this->ManPowerModel->lineMachine($this->module_id);

			$this->data['active_btn'] = 'planning';

			// echo "<pre>"; print_r($this->data);exit;
			$this->load->view('things_connect/manpower/manpower_planning',$this->data);

        }
        // end

		// @Nilesh@28012025##-manpower planning store
		public function mapPlanningPlanningStore(){
			// Example: Retrieve posted data
			$postdata = $this->input->post();
			// echo "<pre>";print_r($postdata);exit;
			
			$module_id = $postdata['module_id'];
			$shift_date = $postdata['shift_date'];
			$shift_name = $postdata['shift_name'];
			$shift_id = $postdata['shift_id'];
			$quality_incharg = $postdata['quality_incharg'];
			$line_list = $postdata['line_list'];
			$machine_operators = $postdata['machine_operators'];
			$shift_start = $postdata['shift_start'];
			$shift_end = $postdata['shift_end'];

			if(!empty($shift_date) && !empty($shift_id)){
				$shiftdataInsert = array(
					"module_id" => $module_id,
					"shift_date" => date("Y-m-d",strtotime($shift_date)),
					"shift_name" => $shift_name,
					"shift_id" => $shift_id,
					"quality_incharg" => $quality_incharg,
					"updated_at" => CURRENT_DATETIME,
					"created_at" => CURRENT_DATETIME
				);

				// echo "<pre>";print_r($shiftdataInsert);exit;
				$manpower_id = $this->SitefunctionIot->insertData("tbl_manpower_planning",$shiftdataInsert);

				// Prepare data for the `line_list` table
				if (!empty($line_list)) 
				{
					foreach ($line_list as $lineNo => $row) {
						$lineData[] = [
							'manpower_id' => $manpower_id,
							'line_id' => $lineNo,
							'line_incharge' => !empty($row[0]) && $row[0] > 0 ? $row[0] : 0,
							'shift_date' => date("Y-m-d",strtotime($shift_date)),
							'shift_name' => $shift_name,
							"updated_at" => CURRENT_DATETIME,
							"created_at" => CURRENT_DATETIME
						];
					}
					// Batch insert into `line_list` table
					$this->db->insert_batch('tbl_manpower_planning_line', $lineData);
				}

				// Prepare data for the `machine operator` table
				if (!empty($machine_operators)) 
				{
					foreach ($machine_operators as $machine_id => $operator_row) {
						$machine_operator_data[] = [
							'manpower_id' => $manpower_id,
							'machine_id' => $machine_id,
							'machine_operator' => !empty($operator_row[0]) ? $operator_row[0] : 0,
							'shift_date' => date("Y-m-d",strtotime($shift_date)),
							'shift_name' => $shift_name,
							'shift_start' => $shift_start,
							'shift_end' => $shift_end,
							"updated_at" => CURRENT_DATETIME,
							"created_at" => CURRENT_DATETIME
						];
					}
					// Batch insert into `line_list` table
					$this->db->insert_batch('tbl_manpower_planning_machine_operator',$machine_operator_data);
				}

				$this->session->set_flashdata('success', 'ManPower Planning Inserted Successfully.');
			}
			// echo "<pre>";print_r($line_list);exit;

			redirect($_SERVER['HTTP_REFERER'],'refresh');

		}

		// @Nilesh@08082024- manpower planning filter 
		public function mapPlanningPlanningFilter(){
			$postData = $this->input->post();
			$fromdate = $postData['fromdate'];
			$module_id = $postData['module_id'] ?? 0;
			$shift_id = $postData['shift_id'] ?? 0;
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

			$arg_total = array("is_total"=>1,"fromdate"=>$fromdate,"module_id"=>$module_id,"shift_id"=>$shift_id);
			$totalRecords = $this->ManPowerModel->manpower_planning_data_filter($arg_total);
		
			$arg = array("fromdate"=>$fromdate,"module_id"=>$module_id,"shift_id"=>$shift_id,"searchValue"=>$searchValue,"is_limit"=>1,"rowperpage"=>$rowperpage,"start"=>$start,"user_role"=>$this->user_role);  //
			$records = $this->ManPowerModel->manpower_planning_data_filter($arg);
			
			$arg['is_limit'] = 0;
			$arg['is_total'] = 1;
			$totalRecordsWithFilter = $this->ManPowerModel->manpower_planning_data_filter($arg);

			// echo "<pre>";print_r($records);
			// echo $this->db->last_query();
			// exit;
			
			$response = array(
				"draw" => intval($draw),
				"iTotalRecords" => $totalRecords,
				"iTotalDisplayRecords" => $totalRecordsWithFilter,
				"aaData" => $records
			);
			echo json_encode($response);
		}

		// @Nilesh@30012025##-manpower planning edit
		public function mapPlanningPlanningEdit($machine_data_id,$shift_id){

			if(!$shift_id || !$machine_data_id){
				// echo $shift_id;exit;
				$this->session->set_flashdata('error', 'Invalide parameter values.');
				// redirect(site_url('admin/things/connect/manpower-planning'),'refresh');
				redirect('admin/things/connect/manpower-planning','refrsh');
			}

			// edit operator data
			$this->data['oldOperator'] = $this->SitefunctionIot->get_data_by_id("tbl_manpower_planning_machine_operator","id",$machine_data_id,"*",array(),"","","","row");

			$manpower_id = $this->data['oldOperator']->manpower_id ?? 0;
			$machine_id = $this->data['oldOperator']->machine_id ?? 0;
			$machine_operator = $this->data['oldOperator']->machine_operator ?? 0;
			$this->data['fromdate'] = $this->data['oldOperator']->shift_date ?? "";

			$this->data['old_operator'] = $this->SitefunctionIot->get_data_by_id("users","user_id",$machine_operator,"user_id, CONCAT(firstname, ' ', lastname) AS username");

			$this->data['machines'] = $this->SitefunctionIot->get_data_by_id("locations","location_id",$machine_id,"location_id,location_name");


			// get machine operator incharge 
			$this->data['machine_operators'] = $this->ManPowerModel->machine_operator($this->company_id,$manpower_id);

			$this->data['current_shift'] = $this->SitefunctionIot->get_data_by_id("tbl_shift","shift_id",$shift_id,"*",array(),"","","","row");

			$this->data['manpower_id'] = $manpower_id;
			$this->data['machine_id'] = $machine_id;
			$this->data['machine_data_id'] = $machine_data_id;
			$this->data['selectedUserId'] = $machine_operator;

			// echo "<pre>";print_r($this->data);exit;
			$this->load->view('things_connect/manpower/manpower_planning_edit',$this->data);
		}

		// @Nilesh@31012025##-manpower user udpate
		public function mapPlanningPlanningUpdate(){
			$postData = $this->input->post();
			// echo "<pre>";print_r($postData);exit;

			$manpower_id = $postData['manpower_id'];
			$machine_id = $postData['machine_id'];
			$operator_id = $postData['operator_user_id'];
			// $startime = $postData['oldUserendtime'];
			$endtime = $postData['endtime'];
			$shift_name = $postData['shift_name'];
			$shift_date = $postData['shift_date'];

			// old operator data need to update
			$id = $postData['machine_data_id']; // edit id
			$oldUserendtime = $postData['oldUserendtime'];

			$url = $_SERVER['HTTP_REFERER'];

			// echo "<pre>";print_r($operator_id);exit;

			// Prepare data for the `machine operator` table
			if (!empty($id) && !empty($manpower_id) && !empty($machine_id) && !empty($oldUserendtime) && !empty($endtime)) 
			{
				$machine_operator_data = array(
					'manpower_id' => $manpower_id,
					'machine_id' => $machine_id,
					'machine_operator' => $operator_id,
					'shift_date' => date("Y-m-d",strtotime($shift_date)),
					'shift_name' => $shift_name,
					'shift_start' => $oldUserendtime,
					'shift_end' => $endtime,
					"updated_at" => CURRENT_DATETIME,
					"created_at" => CURRENT_DATETIME
				);
				// echo "<pre>";print_r($machine_operator_data);exit;
				// Batch insert into `line_list` table
				$last_insert_id = $this->SitefunctionIot->insertData("tbl_manpower_planning_machine_operator",$machine_operator_data);
				// $last_insert_id = $this->db->insert_batch('tbl_manpower_planning_machine_operator',$machine_operator_data);

				$updated_data = array("shift_end" => $oldUserendtime,"updated_at" => CURRENT_DATETIME);
				$this->SitefunctionIot->updateData("tbl_manpower_planning_machine_operator","id",$id,$updated_data);

				// echo $last_insert_id.' : old ID :  '.$id;exit;

				$this->session->set_flashdata('success', 'ManPower Planning Inserted Successfully.');
				$url = "admin/things/connect/manpower-planning";
			}else{
				$this->session->set_flashdata('error', 'required fields missing!');
			}
			redirect($url,"refresh");
		}

		// @Nilesh@31012025##manpower planning delete 
		public function mapPlanningPlanningDelete($id){
			if($id > 0){
				$this->SitefunctionIot->deleteData("tbl_manpower_planning", "id", $id);
				$this->SitefunctionIot->deleteData("tbl_manpower_planning_line", "manpower_id", $id);
				$this->SitefunctionIot->deleteData("tbl_manpower_planning_machine_operator", "manpower_id", $id);
				$this->session->set_flashdata('success', 'Manpower Planning Data Deleted succesfully.');
			}
			redirect($_SERVER['HTTP_REFERER'], 'refresh');
		}

		// @Nilesh@12022025##manpower planning report 
		public function mapPlanningPlanningReport(){

			$todate = date('Y-m-d'); //defulat current date

			$shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc"); //Shift A data
        	$shiftstarttime = !empty($shiftStart->start_time) ? $todate.' '.$shiftStart->start_time : '';
			$checkToday = strtotime(CURRENT_DATETIME);
			if(strtotime($shiftstarttime) <= $checkToday){
				$fromdate = date('Y-m-d',strtotime($todate));
			}else{
				$fromdate = date('Y-m-d',strtotime('-1 day',strtotime($todate)));
			}
			$this->data['fromdate'] = $fromdate;

			// get current shift hour and date
			$this->data['current_hour'] = $this->SitefunctionIot->get_shift_data($this->company_id,$fromdate,CURRENT_DATETIME);

			if(!empty($this->data['current_hour'])){
				$this->data['current_shift'] = $this->SitefunctionIot->get_data_by_id("tbl_shift","shift_id",$this->data['current_hour']->shift_id)[0] ?? array();
				$this->data['active_shift_data'] = $this->SitefunctionIot->get_data_by_id("tbl_manpower_planning","module_id",$this->module_id,"*",array("shift_date"=>$fromdate,"shift_id"=>$this->data['current_shift']->shift_id),"","","","row");
				$this->data['manpower_planning_id'] = $this->data['active_shift_data']->id ?? 0;
			}

			$this->data['module_id'] = $this->module_id;
			$this->data['active_btn'] = 'report';
			$this->load->view('things_connect/manpower/manpower_planning_report',$this->data);
		}
    }
?>