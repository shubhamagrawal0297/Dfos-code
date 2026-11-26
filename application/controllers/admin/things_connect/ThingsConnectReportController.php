<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
	// Import the PhpSpreadsheet classes
    use PhpOffice\PhpSpreadsheet\Spreadsheet;
    use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
    use PhpOffice\PhpSpreadsheet\IOFactory;

    class ThingsConnectReportController extends CI_Controller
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
        	$this->load->model('IOTDataTransferModel');
        	$this->load->model('ModuleModel');
        	$this->load->model('IOTModel');
            $this->load->model('ThingsConnectReportModel');
            $this->load->model('ReportColumnDynamicModel');
            $this->load->model('DepartmentModel');

		}
        // hourly report from combined oee table 
        public function hourlyReport(){
            if(!isset($this->module_id) || empty($this->module_id)){
				redirect('admin/dashboard?clear=1','refrsh');
			}
            $this->data['machine_list'] = $this->IOTModel->moduleWiseLoction($this->module_id);
            // echo $this->db->last_query();exit;
            $fromdate = date("Y-m-d");
            $year = date('Y',strtotime($fromdate));
            $month = date('m',strtotime($fromdate));
            // $tablename = "tbl_combined_oee_hourly_".$this->module_id."_".$year;
            // $tablename = "tbl_combined_oee_hourly_1422_2024";
            // $tablename = "tbl_combined_oee_".$this->module_id."_".$month."_".$year;

            // @Nilesh@23012025##-update combined table to partitioned datatable
            $tablename = "tbl_oee_partitioned_".$this->module_id; 

            if($this->db->table_exists($tablename)){
                $this->data['tablename'] = $tablename;
            }else{
                $this->data['table_alert'] = "Module Wise Combined table ".$tablename." does not exists!";
            }
            $this->data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift","company_id",$this->company_id);
            $this->load->view("things_connect/report/plan_reports/hourly_plan_production_report",$this->data);
        }
        public function hourlyReportFilter(){
        
            $postData = $this->input->post();
          
            ## Read value
            $draw = $postData['draw'];
            $start = $postData['start'];
            $machine_id = $postData['machine_id'];
            $fromdate = $postData['fromdate'];
            $todate = $postData['todate'];
            $shift = $postData['shift'];
            $rowperpage = $postData['length']; // Rows display per page
            $columnIndex = $postData['order'][0]['column']; // Column index
            $columnName = $postData['columns'][$columnIndex]['data']; // Column name
            $searchValue = $postData['search']['value']; // Search value

            if(!empty($fromdate) && !empty($todate)){
                $fromdate = date('Y-m-d',strtotime($fromdate));
                $todate = date('Y-m-d',strtotime($todate));
            }else{
                $fromdate = date('Y-m-d',strtotime('-6 days'));
                $todate = date('Y-m-d');
            }

            // $year = date('Y',strtotime($fromdate));
            // $month = date('m',strtotime($fromdate));
            // $tablename = "tbl_combined_oee_".$this->module_id."_".$month."_".$year;
            // $tablename = "tbl_combined_oee_hourly_".$this->module_id."_".$year;

            // @Nilesh@23012025##-update combined table to partitioned datatable
            $tablename = "tbl_oee_partitioned_".$this->module_id; 

            if(empty($machine_id) || !$this->db->table_exists($tablename)){
                $response = array(
                    "draw" => 0,
                    "iTotalRecords" => 0,
                    "iTotalDisplayRecords" => 0,
                    "aaData" => false
                );
                echo json_encode($response);
                exit;
            }
    
            // end
    
            $arg_total = array("machine_id"=>$machine_id,"fromdate"=>$fromdate,"todate"=>$todate,"tablename"=>$tablename,"is_total"=>1);
            $totalRecords = $this->IOTDataTransferModel->hourlyReportData($arg_total);
           
            $arg = array("machine_id"=>$machine_id,"fromdate"=>$fromdate,"todate"=>$todate,"shift"=>$shift,"tablename"=>$tablename,"searchValue"=>$searchValue,"is_limit"=>1,"rowperpage"=>$rowperpage,"start"=>$start);  
            $records = $this->IOTDataTransferModel->hourlyReportData($arg);
            // echo $this->db->last_query();exit;
            $arg['is_limit'] = 0;
            $arg['is_total'] = 1;
            $totalRecordsWithFilter = $this->IOTDataTransferModel->hourlyReportData($arg);
            
            $response = array(
                "draw" => intval($draw),
                "iTotalRecords" => $totalRecords,
                "iTotalDisplayRecords" => $totalRecordsWithFilter,
                "aaData" => $records
            );
            echo json_encode($response);
        }
        // @Nilesh@31072024 ##- daily production report 
        public function dailyReport(){
            if(!isset($this->module_id) || empty($this->module_id)){
				redirect('admin/dashboard?clear=1','refrsh');
			}
            $this->data['machine_list'] = $this->IOTModel->moduleWiseLoction($this->module_id);
            $fromdate = date("Y-m-d");
            // $tablename = "tbl_combined_oee_".$this->module_id."_".date('m',strtotime($fromdate))."_".date('Y',strtotime($fromdate));
            // @Nilesh@23012025##-update combined table to partitioned datatable
            $tablename = "tbl_oee_partitioned_".$this->module_id; 
            if($this->db->table_exists($tablename)){
                $this->data['tablename'] = $tablename;
            }else{
                $this->data['table_alert'] = "Module Wise Combined table ".$tablename." does not exists!";
            }
            $this->data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift","company_id",$this->company_id);
            $this->load->view("things_connect/report/plan_reports/daily_plan_production_report",$this->data);
        }
        // @Nilesh@31072024 ##- daily production report filter
        public function dailyReportFilter(){
        
            $postData = $this->input->post();
          
            ## Read value
            $draw = $postData['draw'];
            $start = $postData['start'];
            $machine_id = $postData['machine_id'];
            $filterfromdate = $postData['fromdate'];
            $filtertodate = $postData['todate'];
            $shift = $postData['shift'];
            $rowperpage = $postData['length']; // Rows display per page
            $columnIndex = $postData['order'][0]['column']; // Column index
            $columnName = $postData['columns'][$columnIndex]['data']; // Column name
            $searchValue = $postData['search']['value']; // Search value

            if(!empty($filterfromdate) && !empty($filtertodate)){
                $fromdate = date('Y-m-d',strtotime($filterfromdate));
                $todate = date('Y-m-d',strtotime($filtertodate));
            }else{
                $fromdate = date('Y-m-d',strtotime('-7 days'));
                $todate = date('Y-m-d');
            }

            $month = date('m',strtotime($fromdate));
            $year = date('Y',strtotime($fromdate));

            // echo "fromdate : ".$fromdate." todate : ".$todate;
            // exit;

            // $tablename = "tbl_combined_oee_".$this->module_id."_".$month."_".$year;

            // @Nilesh@23012025##-update combined table to partitioned datatable
            $tablename = "tbl_oee_partitioned_".$this->module_id; 

            if(empty($machine_id) || !$this->db->table_exists($tablename)){
                $response = array(
                    "draw" => 0,
                    "iTotalRecords" => 0,
                    "iTotalDisplayRecords" => 0,
                    "aaData" => false
                );
                echo json_encode($response);
                exit;
            }
    
            // end

            // echo $tablename;exit;

            $arg_total = array("machine_id"=>$machine_id,"fromdate"=>$fromdate,"todate"=>$todate,"tablename"=>$tablename,"is_total"=>1);
            $totalRecords = $this->IOTDataTransferModel->dailyReportData($arg_total);
           
            $arg = array("machine_id"=>$machine_id,"fromdate"=>$fromdate,"todate"=>$todate,"shift"=>$shift,"tablename"=>$tablename,"searchValue"=>$searchValue,"is_limit"=>1,"rowperpage"=>$rowperpage,"start"=>$start);  
            // echo "<pre>";print_r($arg);exit();
            $records = $this->IOTDataTransferModel->dailyReportData($arg);
            // echo $this->db->last_query();exit;
            // echo "<pre>";print_r($records);exit();
            $arg['is_limit'] = 0;
            $arg['is_total'] = 1;
            $totalRecordsWithFilter = $this->IOTDataTransferModel->dailyReportData($arg);
            
            $response = array(
                "draw" => intval($draw),
                "iTotalRecords" => $totalRecords,
                "iTotalDisplayRecords" => $totalRecordsWithFilter,
                "aaData" => $records
            );
            echo json_encode($response);
        }

        // @Nilesh@31072024 ##- multi machine plan production report 
        public function multiMachineReport(){
            if(!isset($this->module_id) || empty($this->module_id)){
				redirect('admin/dashboard?clear=1','refrsh');
			}
            $this->data['machine_list'] = $this->IOTModel->moduleWiseLoction($this->module_id);
            // echo "<pre>";print_r($this->data);exit;
            $fromdate = date("Y-m-d");
            // $tablename = "tbl_combined_oee_".$this->module_id."_".date('m',strtotime($fromdate))."_".date('Y',strtotime($fromdate));

            // @Nilesh@23012025##-update combined table to partitioned datatable
            $tablename = "tbl_oee_partitioned_".$this->module_id; 
            if($this->db->table_exists($tablename)){
                $this->data['tablename'] = $tablename;
            }else{
                $this->data['table_alert'] = "Module Wise Combined table ".$tablename." does not exists!";
            }
            $this->data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift","company_id",$this->company_id);
            $this->load->view("things_connect/report/plan_reports/multi_plan_production_report",$this->data);
        }
        // @Nilesh@31072024 ##- multi machine plan production report filter
        public function multiMachineReportFilter(){
            $postData = $this->input->post();
            ## Read value
            $draw = $postData['draw'];
            $start = $postData['start'];
            $machine_id = $postData['machine_id'];
            $filterfromdate = $postData['fromdate'];
            $filtertodate = $postData['todate'];
            $shift = $postData['shift'];
            $rowperpage = $postData['length']; // Rows display per page
            $columnIndex = $postData['order'][0]['column']; // Column index
            $columnName = $postData['columns'][$columnIndex]['data']; // Column name
            $searchValue = $postData['search']['value']; // Search value

            if(!empty($filterfromdate) && !empty($filtertodate)){
                $fromdate = date('Y-m-d',strtotime($filterfromdate));
                $todate = date('Y-m-d',strtotime($filtertodate));
            }else{
                $fromdate = date('Y-m-d',strtotime('-7 days'));
                $todate = date('Y-m-d');
            }

            // $tablename = "tbl_combined_oee_".$this->module_id."_".date('m',strtotime($fromdate))."_".date('Y',strtotime($fromdate));

            // @Nilesh@23012025##-update combined table to partitioned datatable
            $tablename = "tbl_oee_partitioned_".$this->module_id; 

            if(empty($machine_id) || !$this->db->table_exists($tablename)){
                $response = array(
                    "draw" => 0,
                    "iTotalRecords" => 0,
                    "iTotalDisplayRecords" => 0,
                    "aaData" => false
                );
                echo json_encode($response);
                exit;
            }
    
             // end
    
            $arg_total = array("machine_id"=>$machine_id,"fromdate"=>$fromdate,"todate"=>$todate,"tablename"=>$tablename,"is_total"=>1);
            $totalRecords = $this->IOTDataTransferModel->multiMachineReportData($arg_total);
           
            $arg = array("machine_id"=>$machine_id,"fromdate"=>$fromdate,"todate"=>$todate,"shift"=>$shift,"tablename"=>$tablename,"searchValue"=>$searchValue,"is_limit"=>1,"rowperpage"=>$rowperpage,"start"=>$start);  
            // echo "<pre>";print_r($arg);exit();
            $records = $this->IOTDataTransferModel->multiMachineReportData($arg);
            // echo $this->db->last_query();
            // echo "<pre>";print_r($records);exit();
            $arg['is_limit'] = 0;
            $arg['is_total'] = 1;
            $totalRecordsWithFilter = $this->IOTDataTransferModel->multiMachineReportData($arg);
            
            $response = array(
                "draw" => intval($draw),
                "iTotalRecords" => $totalRecords,
                "iTotalDisplayRecords" => $totalRecordsWithFilter,
                "aaData" => $records
            );
            echo json_encode($response);
        }

        // @Nilesh@09082024##- things connect downtime report .
        public function downtimeReport(){
            if(!isset($this->module_id) || empty($this->module_id)){
				redirect('admin/dashboard?clear=1','refrsh');
			}
            $resource_id = $this->input->get("resource_id");
            $fromdate = $this->input->get("fromdate");
            $todate = $this->input->get("todate");
            $this->data['fromdate'] = !empty($fromdate) ? date('Y-m-d',strtotime($fromdate)) : date('Y-m-d');
            $this->data['todate'] = !empty($todate) ? date('Y-m-d',strtotime($todate)) : date('Y-m-d');
            // echo "<pre>";print_r($this->data);exit;
            $this->data['machine_array'] = !empty($resource_id) ? explode(",",$resource_id) : array();
            $this->data['machine_list'] = $this->IOTModel->machineList_New($this->module_id); //machine list 
            $this->data['machine_id'] = !empty($this->data['machine_list']) && empty($this->data['machine_array']) ? $this->data['machine_list'][0]->location_id : 0;
            
            $this->data['shift_list'] = $this->SitefunctionIot->get_data_by_id("tbl_shift","module_id",$this->module_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"),"shift_id","ASC");
            if(empty($this->data['shift_list'])){
                $this->data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift","company_id",$this->company_id); //shift list 
            }
            // echo $this->db->last_query();
            // echo "<pre>";print_r($this->data['shift_list']);exit;
            $this->data['rejection_list'] = $this->SitefunctionIot->get_data_by_id("tbl_reason_master","reason_type","downtime","*",array("deleted_at"=>"0000-00-00 00:00:00","company_id"=>$this->company_id,"module_id"=>$this->module_id));

            $this->data['report_columns'] = $this->ReportColumnDynamicModel->reportColumnsDisplay(array("module_id"=>$this->module_id,"report_type"=>"downtime_report"));  
            
            // echo "<pre>";print_r($this->data['report_columns']);exit;

            // echo $this->db->last_query();exit;
            $this->load->view('things_connect/report/HPI_reports/downtime_report',$this->data);
        }
        // end
        // @Nilesh@09082024 ##- downtime report filter 
        public function downtimeReportFilter(){
			$postData = $this->input->post();
			$fromdate = $postData['fromdate'];
            $todate = $postData['todate'];
            $resource_id = $postData['resource_id'];
            $shift = $postData['shift'];
            $planning_type = $postData['planning_type'];
			## Read value
			$draw = $postData['draw'];
			$start = $postData['start'];
			$rowperpage = $postData['length']; // Rows display per page
			$columnIndex = $postData['order'][0]['column']; // Column index
			$columnName = $postData['columns'][$columnIndex]['data']; // Column name
			$searchValue = $postData['search']['value']; // Search value

			if(!empty($fromdate) && !empty($todate)){
				$fromdate = date('Y-m-d',strtotime($fromdate));
                $todate = date('Y-m-d',strtotime($todate));
			}else{
				$fromdate = date('Y-m-d');
                $todate = date('Y-m-d');
			}

            // @Nilesh@23012025##-update combined table to partitioned datatable
            $tablename = "tbl_oee_partitioned_".$this->module_id; 

            if(empty($resource_id) || !$this->db->table_exists($tablename)){
                $response = array(
                    "draw" => 0,
                    "iTotalRecords" => 0,
                    "iTotalDisplayRecords" => 0,
                    "aaData" => false
                );
                echo json_encode($response);
                exit;
            }

			$arg_total = array("company_id"=>$this->company_id,"site_id"=>$this->site_id,"user_role"=>$this->user_role,"user_id"=>$this->user_id,"is_total"=>1,"fromdate"=>$fromdate,"todate"=>$todate,"resource_id"=>$resource_id,"shift"=>$shift,"tablename"=>$tablename,"planning_type"=>$planning_type);
			$totalRecords = $this->ThingsConnectReportModel->downtimeReportData_optimize($arg_total);
		
			$arg = array("company_id"=>$this->company_id, "user_id"=>$this->user_id,"fromdate"=>$fromdate,"todate"=>$todate,"searchValue"=>$searchValue,"is_limit"=>1,"rowperpage"=>$rowperpage,"start"=>$start,"user_role"=>$this->user_role,"resource_id"=>$resource_id,"shift"=>$shift,"tablename"=>$tablename,"planning_type"=>$planning_type);  //@preamshankar@13062024 - To add user_id in arg
			$records = $this->ThingsConnectReportModel->downtimeReportData_optimize($arg);
			// echo $this->db->last_query();exit;
			$arg['is_limit'] = 0;
			$arg['is_total'] = 1;
			$totalRecordsWithFilter = $this->ThingsConnectReportModel->downtimeReportData_optimize($arg);
			
			$response = array(
				"draw" => intval($draw),
				"iTotalRecords" => $totalRecords,
				"iTotalDisplayRecords" => $totalRecordsWithFilter,
				"aaData" => $records
			);
			echo json_encode($response);
		}
        // end

        // @Nilesh@12082024 downtime add model show 
        public function downtimeAdd(){
            // $this->load->model('ReportColumnDynamicModel');
            $resource_id = $this->input->get("resource_id");
            $active_date = $this->input->get("fromdate");
            $total_downtime = $this->input->get("total_downtime");
            $machine_ids = $this->input->get("machine_ids");
            $filterFrom = $this->input->get("filterFrom");
            $filterTo = $this->input->get("filterTo");
            $report_type = $this->input->get("report_type");
            $balance_production = $this->input->get("balance_production");
            $model_id = $this->input->get("model_id") ?? 0;
            $hours = $this->input->get("hours");
            if(!empty($resource_id)){
                $this->data['model_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_mould_planning","location_id",$resource_id);
                $this->data['rejection_list'] = $this->ThingsConnectModel->get_reason_data($resource_id,"downtime");
                $hours_arr = explode("-",$hours);

                $this->data['active_model'] = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$model_id,"mould_id AS model_id,mould_name AS model_name",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");

                // echo $this->db->last_query();
                // echo "<pre>";print_r($this->data['active_model']);exit;

                $this->data['hours_start'] = $hours_arr[0] ?? "00:00:00";
                $this->data['hours_end'] = $hours_arr[1] ?? "00:00:00";

                $this->data['dataList'] = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","resource_id",$resource_id,"*",array("DATE(rejection_date)"=>date('Y-m-d',strtotime($active_date)),"shift_hours_start"=>$this->data['hours_start'],"shift_hours_end"=>$this->data['hours_end'],"model_id" => $model_id));
                // echo $this->db->last_query();
                // echo "<pre>";print_r($this->data['dataList']);exit;
                $this->data['report_type'] = $report_type;
                $this->data['balance_production'] = $balance_production;
                $this->data['active_date'] = $active_date;
                $this->data['hours'] = $hours;
                $this->data['resource_id'] = $resource_id;
                $this->data['total_downtime'] = $total_downtime;
                $this->data['machine_ids'] = !empty($machine_ids) ? implode(",",$machine_ids) : "";
                $this->data['filterFrom'] = $filterFrom;
                $this->data['filterTo'] = $filterTo;
                $this->data['station_master_list'] = $this->ThingsConnectModel->table_master_list($resource_id,$this->company_id);
                $this->data['report_columns'] = $this->ReportColumnDynamicModel->reportColumnsDisplay(array("module_id"=>$this->module_id,"report_type"=>"downtime_add_popup"));    
                $this->data['model_id'] = $model_id;
                // echo "<pre>";print_r($this->data['report_columns']);exit;
                $this->load->view("things_connect/report/HPI_reports/downtime_add",$this->data);
                // $this->load->view("reason_master/hourly_rejected_reason",$this->data);
            }else{
                return false;
            }
        }
        // end
        // @Nilesh@12082024 downtime store
        public function downtimeStore(){
            // echo "<pre>";print_r($this->input->post());exit();

            $hours_start = $this->input->post("hours_start");
            $hours_end = $this->input->post("hours_end");

            // $hour_id = $this->input->post("hour_id");
            $shift_id = $this->input->post("shift_id");
            $fromdate = $this->input->post("default_date");
            $resource_id = $this->input->post("resource_id");
            $total_downtime = $this->input->post("downtime_count");
    
            $downtime_minutes = $this->input->post("downtime_minutes");
            $rejection_id = $this->input->post("rejection_id");
            $station_master_id = $this->input->post("station_master_id");
            $remark = $this->input->post("remark");
            $id = $this->input->post("id");

            $machine_ids = $this->input->post("machine_ids");
            $filterFrom = $this->input->post("filterFrom");
            $filterTo = $this->input->post("filterTo");

            $report_type = $this->input->post("report_type");
            $production_loss_reason = $this->input->post("production_loss_reason");
            $sub_reason_id = $this->input->post("sub_reason_id");
            // $shift_hour_data = $this->Sitefunction->getIdWiseData("tbl_shift_hours","id",$hour_id);
            $starthour = !empty($hours_start) ? $hours_start : '00:00:00';
            $endhour = !empty($hours_end) ? $hours_end : '00:00:00';
            $where_arr = array("DATE(report_date)"=>$fromdate,"shift_hour_start"=>$starthour,"shift_hour_end"=>$endhour);

            $model_id = $this->input->post("model_id");

            $rejectiontotal = 0;
            if(!empty($resource_id) && !empty($downtime_minutes[0]) && !empty($rejection_id)){
                foreach ($downtime_minutes as $key => $downtime_min) {
                    $dataArray = array(
                        "company_id" => $this->company_id,
                        "user_id" => $this->user_id,
                        "resource_id" => $resource_id,
                        "hour_id" => 0,
                        "rejection_id" => !empty($rejection_id[$key]) ? $rejection_id[$key] : 0,
                        "model_id" => !empty($model_id[$key]) ? $model_id[$key] : 0,
                        "sub_reason_id" => !empty($sub_reason_id[$key]) ? $sub_reason_id[$key] : 0,
                        "station_master_id" => !empty($station_master_id[$key]) ? $station_master_id[$key] : 0,
                        "rejection_date" => date('Y-m-d',strtotime($fromdate)),
                        "shift_hours_start" => $starthour,
                        "shift_hours_end" => $endhour,
                        "downtime_minutes" => $downtime_min,
                        "remark" => !empty($remark[$key]) ? $remark[$key] : "",
                        "production_loss_reason" => isset($production_loss_reason[$key]) && !empty($production_loss_reason[$key]) ? $production_loss_reason[$key] : "",
                        "updated_at" => CURRENT_DATETIME,
                    );

                    // echo "<pre>";print_r($dataArray);exit();

                    if($rejection_id[$key] == 123456 || $rejection_id[$key] == 123457 || $rejection_id[$key] == 123458 || $rejection_id[$key] == 123459){
                        $rejectiontotal = $rejectiontotal + $downtime_min;
                    }
                    if(!empty($id[$key]) && $id[$key] > 0){
                        $this->SitefunctionIot->updateData("tbl_hourly_downtime_reason","id",$id[$key],$dataArray);
                        $this->session->set_flashdata('success', 'Updated succesfully.');                    
                    }else{
                        $dataArray['created_at'] = CURRENT_DATETIME;
                        $this->SitefunctionIot->insertData("tbl_hourly_downtime_reason",$dataArray);
                        $this->session->set_flashdata('success', 'Inserted succesfully.');
                    }
                }
                $planned_production = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"*",$where_arr,"","","","row");
                if(!empty($planned_production) && $rejectiontotal > 0){
                    $total_npa = $planned_production->total_hourly_npa ?? 0;
                    // $total_npa = $rejectiontotal + $planned_production->total_hourly_npa; 17/08/2023
                    $model_data = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$planned_production->model_id,"*",array(),"","","","row");
                    $active_cavities = !empty($model_data) ? $model_data->active_cavities : 1;
                    $ideal_cycle_time = !empty($model_data) ? round($model_data->ideal_cycle_time / 60000 ,2) : 1;
    
                    $to_time = strtotime($planned_production->endtime_working);
                    $from_time = strtotime($planned_production->starttime_working);
                    $working_minutes = round((abs($to_time - $from_time) / 60) - $total_npa);
                    $hourl_production = round(($working_minutes / $ideal_cycle_time) * $active_cavities,2);
                    $tt_prod = round($hourl_production / $working_minutes,2);
                    $dtaarry=  array(
                        "total_plan_production" => $hourl_production,
                        "plan_production_minutes" => $tt_prod,
                        // "available_minutes" => $working_minutes,
                        "downtime_rejection" => $rejectiontotal
                    );
                    $this->SitefunctionIot->updateData("tbl_production_planning_data","id",$planned_production->id,$dtaarry);
                }
    
            }else{
                $missing_message = empty($rejection_id) ? 'Downtime Reason' : 'Downtime minutes';
                $error = "Please complete all fields. ".$missing_message." missing.";
                $this->session->set_flashdata('error', $error);
            }
    
            if(isset($report_type) && $report_type == 'onchange'){
                $url = site_url('admin/things-connect/on-change-downtime-report').'?resource_id='.$machine_ids.'&fromdate='.$filterFrom.'&todate='.$filterTo;
            }else if(isset($report_type) && $report_type == 'fin_press'){
                $url = site_url('admin/things-connect/fin-press-downtime/production-loss-report').'?resource_id='.$machine_ids.'&fromdate='.$filterFrom.'&todate='.$filterTo;
            }else{
                $url = site_url('admin/things-connect/downtime-report').'?resource_id='.$machine_ids.'&fromdate='.$filterFrom.'&todate='.$filterTo;
            }

            redirect($url,'refresh');
        }

        // @Nilesh@20012025##downtime store multipel 
        public function multidowntimeStore(){

            // echo "<pre>";print_r(json_decode($this->input->post('downtime_array')));exit;

            // echo "<pre>";print_r($this->input->post());exit;

            $rejection_id = $this->input->post("rejection_id");
            $remark = $this->input->post("remark");

            $downtime_data = json_decode($this->input->post('downtime_array'));

            
            $machine_ids = $this->input->post("muchine_ids");
            $filterFrom = $this->input->post("filterFrom");
            $filterTo = $this->input->post("filterTo");
            
            $report_type = $this->input->post("report_type");
            
            if(!empty($downtime_data) && count($downtime_data) > 0){
                
                // echo "<pre>";
                // echo "<pre>"; print_r($downtime_data);exit;
                foreach ($downtime_data as $key => $value) {
                    
                    if(!empty($value->machine_id) && $value->downtime > 0){
                        $hours_arr = explode("-",$value->hours);

                        $starthour = $hours_arr[0] ?? "00:00:00";
                        $endhour = $hours_arr[1] ?? "00:00:00";

                        $dataArray = array(
                            "company_id" => $this->company_id,
                            "user_id" => $this->user_id,
                            "resource_id" => $value->machine_id,
                            "model_id" => $value->model_id ?? 0,
                            "hour_id" => 0,
                            "rejection_id" => !empty($rejection_id) ? $rejection_id : 0,
                            // "station_master_id" => !empty($station_master_id[$key]) ? $station_master_id[$key] : 0,
                            "rejection_date" => date('Y-m-d',strtotime($value->shift_date)),
                            "shift_hours_start" => $starthour,
                            "shift_hours_end" => $endhour,
                            "downtime_minutes" => $value->downtime,
                            "remark" => !empty($remark) ? $remark : "",
                            "updated_at" => CURRENT_DATETIME,
                            "created_at" => CURRENT_DATETIME
                        );

                        //  echo "<pre>";print_r($dataArray);exit;

                        $this->SitefunctionIot->insertData("tbl_hourly_downtime_reason",$dataArray);
                        $this->session->set_flashdata('success', 'Inserted succesfully.');
                    }
                }
            }else{
                $this->session->set_flashdata('error', 'please complete all fields.');
            }

            if(!empty($report_type) && $report_type == "onchange"){
                $url = site_url('admin/things-connect/on-change-downtime-report').'?resource_id='.$machine_ids.'&fromdate='.$filterFrom.'&todate='.$filterTo;
            }elseif(!empty($report_type) && $report_type == "fin_press"){
                $url = site_url('admin/things-connect/fin-press-downtime/production-loss-report').'?resource_id='.$machine_ids.'&fromdate='.$filterFrom.'&todate='.$filterTo;
            } else{
                $url = site_url('admin/things-connect/downtime-report').'?resource_id='.$machine_ids.'&fromdate='.$filterFrom.'&todate='.$filterTo;
            }
            redirect($url,'refresh');
            // redirect($_SERVER['HTTP_REFERER'],'refresh');
        }

        // @Nilesh@14082024##- rejection report 
        public function rejectionReport(){
            if(!isset($this->module_id) || empty($this->module_id)){
				redirect('admin/dashboard?clear=1','refrsh');
			}
            $resource_id = $this->input->get("resource_id");
            $fromdate = $this->input->get("fromdate");
            $todate = $this->input->get("todate");
            $this->data['fromdate'] = !empty($fromdate) ? date('Y-m-d',strtotime($fromdate)) : date('Y-m-d');
            $this->data['todate'] = !empty($todate) ? date('Y-m-d',strtotime($todate)) : date('Y-m-d');
            // echo "<pre>";print_r($this->data);exit;
            $this->data['machine_array'] = !empty($resource_id) ? explode(",",$resource_id) : array();
            $this->data['machine_list'] = $this->IOTModel->machineList_New($this->module_id); //machine list
            $this->data['machine_id'] = !empty($this->data['machine_list']) && empty($this->data['machine_array']) ? $this->data['machine_list'][0]->location_id : 0; 
            $this->data['shift_list'] = $this->SitefunctionIot->get_data_by_id("tbl_shift","module_id",$this->module_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"),"shift_id","ASC");
            if(empty($this->data['shift_list'])){
                $this->data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift","company_id",$this->company_id); //shift list 
            }

            $this->data['report_columns'] = $this->ReportColumnDynamicModel->reportColumnsDisplay(array("module_id"=>$this->module_id,"report_type"=>"rejection_report"));  
            // echo $this->db->last_query();exit;
            // echo "<pre>";print_r($this->data['report_columns']);exit;
            

            $this->data['rejection_list'] = $this->ThingsConnectModel->get_reason_data($resource_id,"downtime");
            $this->load->view('things_connect/report/HPI_reports/rejection_report',$this->data);
        }
        // @Nilesh@14082024##- rejection report filter 
        public function rejectionReportFilter(){
			$postData = $this->input->post();
			$fromdate = $postData['fromdate'];
            $todate = $postData['todate'];
            $resource_id = $postData['resource_id'];
            $shift = $postData['shift'];
            $planning_type = $postData['planning_type'];
			## Read value
			$draw = $postData['draw'];
			$start = $postData['start'];
			$rowperpage = $postData['length']; // Rows display per page
			$columnIndex = $postData['order'][0]['column']; // Column index
			$columnName = $postData['columns'][$columnIndex]['data']; // Column name
			$searchValue = $postData['search']['value']; // Search value

			if(!empty($fromdate) && !empty($todate)){
				$fromdate = date('Y-m-d',strtotime($fromdate));
                $todate = date('Y-m-d',strtotime($todate));
			}else{
				$fromdate = date('Y-m-d');
                $todate = date('Y-m-d');
			}
            // @Nilesh@23012025##-update combined table to partitioned datatable
            $tablename = "tbl_oee_partitioned_".$this->module_id; 
            if(empty($resource_id) ||  !$this->db->table_exists($tablename)){
                $response = array(
                    "draw" => 0,
                    "iTotalRecords" => 0,
                    "iTotalDisplayRecords" => 0,
                    "aaData" => false
                );
                echo json_encode($response);
                exit;
            }
    


			$arg_total = array("company_id"=>$this->company_id,"site_id"=>$this->site_id,"user_role"=>$this->user_role,"user_id"=>$this->user_id,"is_total"=>1,"fromdate"=>$fromdate,"todate"=>$todate,"resource_id"=>$resource_id,"shift"=>$shift,"tablename"=>$tablename,"planning_type"=>$planning_type);
			$totalRecords = $this->ThingsConnectReportModel->rejection_report_data($arg_total);
		
			$arg = array("company_id"=>$this->company_id, "user_id"=>$this->user_id,"fromdate"=>$fromdate,"todate"=>$todate,"searchValue"=>$searchValue,"is_limit"=>1,"rowperpage"=>$rowperpage,"start"=>$start,"user_role"=>$this->user_role,"resource_id"=>$resource_id,"shift"=>$shift,"tablename"=>$tablename,"planning_type"=>$planning_type);  //@preamshankar@13062024 - To add user_id in arg

			$records = $this->ThingsConnectReportModel->rejection_report_data($arg);
			// echo $this->db->last_query();exit;
			$arg['is_limit'] = 0;
			$arg['is_total'] = 1;
			$totalRecordsWithFilter = $this->ThingsConnectReportModel->rejection_report_data($arg);
			
			$response = array(
				"draw" => intval($draw),
				"iTotalRecords" => $totalRecords,
				"iTotalDisplayRecords" => $totalRecordsWithFilter,
				"aaData" => $records
			);
			echo json_encode($response);
		}

        // @Nilesh@16082024 ##- rejection add form 
        public function rejectionAdd(){
            // $this->load->model('ReportColumnDynamicModel');
            $resource_id = $this->input->get("resource_id");
            $hours = $this->input->get("hours");
            $fromdate = $this->input->get("fromdate");
            $production = $this->input->get("production");
            $model_id = $this->input->get("model_id");
            $machine_ids = $this->input->get("machine_ids");

            $monthtemp = date('m',strtotime($fromdate));
            $year = date('Y',strtotime($fromdate));
            // $tablename = "tbl_combined_oee_hourly_".$this->module_id."_".$year;
            // $tablename = "tbl_combined_oee_".$this->module_id."_".$monthtemp."_".$year;
            $tablename = "tbl_oee_partitioned_".$this->module_id; 

            $filterFrom = $this->input->get("filterFrom");
            $filterTo = $this->input->get("filterTo");

            $report_type = $this->input->get("report_type");

            //  echo "<pre>";print_r($this->input->get());exit();
            if(!empty($resource_id) && !empty($fromdate) && $hours != ''){

                $hours_arr = explode("-",$hours);

                $this->data['hours_start'] = trim($hours_arr[0]) ?? "00:00:00";
                $this->data['hours_end'] = trim($hours_arr[1]) ?? "00:00:00";

                $model_ids = $this->SitefunctionIot->get_data_by_id($tablename,"machine_id",$resource_id,"GROUP_CONCAT(distinct(model_id)) AS model_id",array("shift_date"=>$fromdate,"TIME(starttime_working)"=>$this->data['hours_start'],"TIME(endtime_working)"=>$this->data['hours_end']),"","","","row")->model_id ?? "";

                $this->data['model_list'] = $this->db->query("SELECT * FROM tbl_mould_planning WHERE mould_id IN(".$model_ids.")")->result() ?? array();

                // $this->data['model_list'] = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$model_id);
                $this->data['cavity_weight'] = $this->data['model_list'][0]->cavity_weight ?? 0;
                $this->data['rejection_list'] = $this->ThingsConnectModel->get_reason_data($resource_id);
                $this->data['station_master_list'] = $this->ThingsConnectModel->table_master_list($resource_id,$this->company_id);
                
                $this->data['dataList'] = $this->SitefunctionIot->get_data_by_id("tbl_up_down_time_reason","resource_id",$resource_id,"*",array("start_time"=>$this->data['hours_start'],"reason_date"=>$fromdate,"end_time"=>$this->data['hours_end'],"reason_type"=>"rejection","model_id"=> $model_id));
                // echo $this->db->last_query();exit();
                $this->data['report_type'] = $report_type;
                $this->data['total_downtime'] = $production;
                $this->data['resource_id'] = $resource_id;
                $this->data['reason_date'] = $fromdate;
                $this->data['filterFrom'] = $filterFrom;
                $this->data['filterTo'] = $filterTo;
                $this->data['machine_ids'] = !empty($machine_ids) ? implode(",",$machine_ids) : "";

                $this->data['report_columns'] = $this->ReportColumnDynamicModel->reportColumnsDisplay(array("module_id"=>$this->module_id,"report_type"=>"rejection_add_popup"));  
                $this->load->view("things_connect/report/HPI_reports/rejection_add",$this->data);
            }else{
                return false;
            }
        }
        // @Nilesh@16082024 ##- rejection store 
        public function rejectionStore(){
            // echo "<pre>";print_r($this->input->post());exit();
            $resource_id = $this->input->post("resource_id");
            $reason_date = $this->input->post("reason_date");
            $hours_start = $this->input->post("hours_start");
            $hours_end = $this->input->post("hours_end");
            $machine_ids = $this->input->post("machine_ids");
            $fromdate = $this->input->post("fromdate");
            // $downtime_count = $this->input->post("downtime_count");

            $model_id = $this->input->post("model_id");
            $rejection_quantity = $this->input->post("rejection_quantity");
            $rejection_weight = $this->input->post("rejection_weight");
            $rejection_id = $this->input->post("rejection_id");
            $station_master_id = $this->input->post("station_master_id");
            $rejection_remark = $this->input->post("rejection_remark");
            $sku_quantity = $this->input->post("sku_quantity");
            $id = $this->input->post("id");

            $filterFrom = $this->input->post("filterFrom");
            $filterTo = $this->input->post("filterTo");

            $report_type = $this->input->post("report_type");
            
            if(!empty($model_id) && !empty($model_id[0]) && !empty($rejection_quantity) && !empty($rejection_id)){
                foreach ($model_id as $key => $modelId) {
                    $dataArray = array(
                        "company_id" => $this->company_id,
                        "user_id" => $this->user_id,
                        "resource_id" => $resource_id,
                        "model_id" => $modelId,
                        "reason_id" => !empty($rejection_id[$key]) ? $rejection_id[$key] : 0,
                        "station_master_id" => !empty($station_master_id[$key]) ? $station_master_id[$key] : 0,
                        "sku_quantity" => !empty($sku_quantity[$key]) ? $sku_quantity[$key] : 0,
                        "rejection_quantity" => !empty($rejection_quantity[$key]) ? $rejection_quantity[$key] : 0,
                        "rejection_weight" => !empty($rejection_weight[$key]) ? $rejection_weight[$key] : 0,
                        "reason_date" => $reason_date,
                        "reason_hour" => date("H",strtotime($hours_start)),
                        "start_time" => $hours_start,
                        "end_time" => $hours_end,
                        "reason_type" => "rejection",
                        "remark" => !empty($rejection_remark[$key]) ? $rejection_remark[$key] : "",
                        "updated_at" => CURRENT_DATETIME,
                    );
                    if(!empty($id[$key]) && $id[$key] > 0){
                        $this->Sitefunction->updateData("tbl_up_down_time_reason","id",$id[$key],$dataArray);
                        $this->session->set_flashdata('success', 'Updated succesfully.');                    
                    }else{
                        $dataArray['created_at'] = CURRENT_DATETIME;
                        $this->Sitefunction->insertData("tbl_up_down_time_reason",$dataArray);
                        $this->session->set_flashdata('success', 'Inserted succesfully.');
                    }
                }
            }else{
                $error = empty($rejection_quantity) ? "Rejection Quantity missing!" : "Rejection Reason missing!";
                $this->session->set_flashdata('error', 'please complete all fields. '.$error);
            }

            if(isset($report_type) && $report_type == 'onchange'){
                $url = site_url('admin/things-connect/on-change-rejection-report').'?fromdate='.$filterFrom.'&todate='.$filterTo.'&resource_id='.$machine_ids;
            }else{
                $url = site_url('admin/things-connect/rejection-report').'?fromdate='.$filterFrom.'&todate='.$filterTo.'&resource_id='.$machine_ids;
            }

            redirect($url,'refresh');
        }
        // end


        // @Nilesh@18022025 production planning report for machine manager 
        public function productionPlanningReport(){
			if(!isset($this->module_id) || empty($this->module_id)){
				redirect('admin/dashboard?clear=1','refrsh');
			}
			$this->data['production_type'] = $this->SitefunctionIot->get_data_by_id("companies","company_id",$this->company_id,"production_planning_type",array(),"","","","row")->production_planning_type ?? '';
			$this->data['module_id'] = $this->module_id;
			$this->data['active_twin'] = 'production_planning';
			$this->load->view('things_connect/report/production_planning/production_planning_report',$this->data);
		}
		// @Nilesh@18022025- production planning report for machine manager filter 
		public function productionPlanningReportFilter(){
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

			$arg_total = array("company_id"=>$this->company_id,"site_id"=>$this->site_id,"user_role"=>$this->user_role,"user_id"=>$this->user_id,"is_total"=>1,"fromdate"=>$fromdate,"status"=>$status);
            if(empty($status)){
                $totalRecords = $this->ThingsConnectReportModel->productionPlanningReportfilterNew($arg_total);
            }else{
                $totalRecords = $this->ThingsConnectReportModel->productionPlanningDatafilter($arg_total);
            }
		
			$arg = array("company_id"=>$this->company_id, "user_id"=>$this->user_id,"fromdate"=>$fromdate,"status"=>$status,"searchValue"=>$searchValue,"is_limit"=>1,"rowperpage"=>$rowperpage,"start"=>$start,"user_role"=>$this->user_role);  //@ - To add user_id in arg
            if(empty($status)){
                $records = $this->ThingsConnectReportModel->productionPlanningReportfilterNew($arg);
            }else{
                $records = $this->ThingsConnectReportModel->productionPlanningDatafilter($arg);
            }
			// echo $this->db->last_query();exit;
			$arg['is_limit'] = 0;
			$arg['is_total'] = 1;
            if(empty($status)){
                $totalRecordsWithFilter = $this->ThingsConnectReportModel->productionPlanningReportfilterNew($arg);
            }else{
                $totalRecordsWithFilter = $this->ThingsConnectReportModel->productionPlanningDatafilter($arg);
            }
			// echo "<pre>";print_r($records);exit;
			$response = array(
				"draw" => intval($draw),
				"iTotalRecords" => $totalRecords,
				"iTotalDisplayRecords" => $totalRecordsWithFilter,
				"aaData" => $records
			);
			echo json_encode($response);
		}

        // @nilesh@28022025##-onchangedowntime report 
        public function onChangeDowntimeReport(){
            // Redirect to dashboard if module_id is not set or empty
            if(!isset($this->module_id) || empty($this->module_id)){
                redirect('admin/dashboard?clear=1','refresh');
            }
            
            // Get input parameters
            $resource_id = $this->input->get("resource_id");
            $fromdate = $this->input->get("fromdate");
            $todate = $this->input->get("todate");
            
            // Set default date values
            $this->data['fromdate'] = !empty($fromdate) ? date('Y-m-d', strtotime($fromdate)) : date('Y-m-d');
            $this->data['todate'] = !empty($todate) ? date('Y-m-d', strtotime($todate)) : date('Y-m-d');
            
            // Process machine data
            $this->data['machine_array'] = !empty($resource_id) ? explode(",", $resource_id) : array();
            $this->data['machine_list'] = $this->IOTModel->machineList_New($this->module_id); // Fetch machine list
            $this->data['machine_id'] = (!empty($this->data['machine_list']) && empty($this->data['machine_array'])) ? $this->data['machine_list'][0]->location_id : 0;
            
            // Fetch shift list
            $this->data['shift_list'] = $this->SitefunctionIot->get_data_by_id("tbl_shift", "module_id", $this->module_id, "*", array("deleted_at"=>"0000-00-00 00:00:00"), "shift_id", "ASC");
            if(empty($this->data['shift_list'])){
                $this->data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift", "company_id", $this->company_id); 
            }
            
            // Fetch downtime reasons
            $this->data['rejection_list'] = $this->SitefunctionIot->get_data_by_id("tbl_reason_master", "reason_type", "downtime", "*",array("deleted_at"=>"0000-00-00 00:00:00","company_id" => $this->company_id, "module_id" => $this->module_id));
            
            $this->data['report_columns'] = $this->ReportColumnDynamicModel->reportColumnsDisplay(array("module_id"=>$this->module_id,"report_type"=>"downtime_report"));  

            // echo "<pre>";print_r($this->data['report_columns']);exit;

            // Load downtime report view
            $this->load->view('things_connect/report/onchange_reports/downtime_report', $this->data);
        }
        
        // end
        // @Nilesh@28022025 ##- onchange-downtime report filter 
        public function onChangeDowntimeReportFilter(){
            $postData = $this->input->post();
            
            // Extract filter parameters
            $fromdate = !empty($postData['fromdate']) ? date('Y-m-d', strtotime($postData['fromdate'])) : date('Y-m-d');
            $todate = !empty($postData['todate']) ? date('Y-m-d', strtotime($postData['todate'])) : date('Y-m-d');
            $resource_id = $postData['resource_id'] ?? '';
            $shift = $postData['shift'] ?? '';
            
            // Extract DataTable parameters
            $draw = intval($postData['draw'] ?? 0);
            $start = intval($postData['start'] ?? 0);
            $rowperpage = intval($postData['length'] ?? 10); // Rows per page
            $columnIndex = $postData['order'][0]['column'] ?? 0;
            $columnName = $postData['columns'][$columnIndex]['data'] ?? '';
            $searchValue = $postData['search']['value'] ?? '';
            
            // Define partitioned table name
            $tablename = "tbl_oee_partitioned_" . $this->module_id;
            // echo $tablename;exit;
            // Check if table exists
            if (empty($resource_id) || !$this->db->table_exists($tablename)) {
                echo json_encode([
                    "draw" => 0,
                    "iTotalRecords" => 0,
                    "iTotalDisplayRecords" => 0,
                    "aaData" => []
                ]);
                exit;
            }
            
            // Fetch total records count
            $arg_total = [
                "company_id" => $this->company_id,
                "site_id" => $this->site_id,
                "user_role" => $this->user_role,
                "user_id" => $this->user_id,
                "is_total" => 1,
                "fromdate" => $fromdate,
                "todate" => $todate,
                "resource_id" => $resource_id,
                "shift" => $shift,
                "tablename" => $tablename
            ];
            $totalRecords = $this->ThingsConnectReportModel->on_change_report_data($arg_total);
            
            // Fetch filtered records with limit
            $arg = [
                "company_id" => $this->company_id,
                "user_id" => $this->user_id,
                "fromdate" => $fromdate,
                "todate" => $todate,
                "searchValue" => $searchValue,
                "is_limit" => 1,
                "rowperpage" => $rowperpage,
                "start" => $start,
                "user_role" => $this->user_role,
                "resource_id" => $resource_id,
                "shift" => $shift,
                "tablename" => $tablename
            ];
            $records = $this->ThingsConnectReportModel->on_change_report_data($arg);
            
            // Fetch total records count with filter
            $arg['is_limit'] = 0;
            $arg['is_total'] = 1;
            $totalRecordsWithFilter = $this->ThingsConnectReportModel->on_change_report_data($arg);
            
            // Prepare response
            echo json_encode([
                "draw" => $draw,
                "iTotalRecords" => $totalRecords,
                "iTotalDisplayRecords" => $totalRecordsWithFilter,
                "aaData" => $records
            ]);
        }
        // end

        // @Nilesh@28022025##- onchange rejection report 
        public function onChangeRejectionReport(){
            // Redirect if module_id is not set or empty
            if (!isset($this->module_id) || empty($this->module_id)) {
                redirect('admin/dashboard?clear=1', 'refresh');
            }
            
            // Get input parameters
            $resource_id = $this->input->get("resource_id");
            $fromdate = $this->input->get("fromdate");
            $todate = $this->input->get("todate");
            
            // Set default date values
            $this->data['fromdate'] = !empty($fromdate) ? date('Y-m-d', strtotime($fromdate)) : date('Y-m-d');
            $this->data['todate'] = !empty($todate) ? date('Y-m-d', strtotime($todate)) : date('Y-m-d');
            
            // Process machine data
            $this->data['machine_array'] = !empty($resource_id) ? explode(",", $resource_id) : [];
            $this->data['machine_list'] = $this->IOTModel->machineList_New($this->module_id); // Fetch machine list
            $this->data['machine_id'] = (!empty($this->data['machine_list']) && empty($this->data['machine_array'])) ? $this->data['machine_list'][0]->location_id : 0;
            
            // Fetch shift list
            $this->data['shift_list'] = $this->SitefunctionIot->get_data_by_id("tbl_shift", "module_id", $this->module_id, "*", array("deleted_at"=>"0000-00-00 00:00:00"),"shift_id", "ASC");
            if (empty($this->data['shift_list'])) {
                $this->data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift", "company_id", $this->company_id);
            }
            
            // Fetch rejection reasons
            $this->data['rejection_list'] = $this->ThingsConnectModel->get_reason_data($resource_id, "downtime");

            $this->data['report_columns'] = $this->ReportColumnDynamicModel->reportColumnsDisplay(array("module_id"=>$this->module_id,"report_type"=>"rejection_report"));  
            
            // Load rejection report view
            $this->load->view('things_connect/report/onchange_reports/rejection_report', $this->data);
        }
        
        // @Nilesh@28022025##- onchange rejection report filter 
        public function onChangeRejectionReportFilter() {
            $postData = $this->input->post();
            
            // Extract and sanitize input parameters
            $fromdate = !empty($postData['fromdate']) ? date('Y-m-d', strtotime($postData['fromdate'])) : date('Y-m-d');
            $todate = !empty($postData['todate']) ? date('Y-m-d', strtotime($postData['todate'])) : date('Y-m-d');
            $resource_id = $postData['resource_id'] ?? '';
            $shift = $postData['shift'] ?? '';
            
            // Extract DataTable parameters
            $draw = intval($postData['draw'] ?? 0);
            $start = intval($postData['start'] ?? 0);
            $rowperpage = intval($postData['length'] ?? 10); // Rows per page
            $columnIndex = $postData['order'][0]['column'] ?? 0;
            $columnName = $postData['columns'][$columnIndex]['data'] ?? '';
            $searchValue = $postData['search']['value'] ?? '';
            
            // Define partitioned table name
            $tablename = "tbl_oee_partitioned_" . $this->module_id;
            
            // Check if table exists
            if (empty($resource_id) || !$this->db->table_exists($tablename)) {
                echo json_encode([
                    "draw" => 0,
                    "iTotalRecords" => 0,
                    "iTotalDisplayRecords" => 0,
                    "aaData" => []
                ]);
                exit;
            }
            
            // Fetch total records count
            $arg_total = [
                "company_id" => $this->company_id,
                "site_id" => $this->site_id,
                "user_role" => $this->user_role,
                "user_id" => $this->user_id,
                "is_total" => 1,
                "fromdate" => $fromdate,
                "todate" => $todate,
                "resource_id" => $resource_id,
                "shift" => $shift,
                "tablename" => $tablename
            ];
            $totalRecords = $this->ThingsConnectReportModel->onchange_rejection_data($arg_total);
            
            // Fetch filtered records with limit
            $arg = [
                "company_id" => $this->company_id,
                "user_id" => $this->user_id,
                "fromdate" => $fromdate,
                "todate" => $todate,
                "searchValue" => $searchValue,
                "is_limit" => 1,
                "rowperpage" => $rowperpage,
                "start" => $start,
                "user_role" => $this->user_role,
                "resource_id" => $resource_id,
                "shift" => $shift,
                "tablename" => $tablename
            ];
            $records = $this->ThingsConnectReportModel->onchange_rejection_data($arg);
            
            // Fetch total records count with filter
            $arg['is_limit'] = 0;
            $arg['is_total'] = 1;
            $totalRecordsWithFilter = $this->ThingsConnectReportModel->onchange_rejection_data($arg);
            
            // Prepare response
            echo json_encode([
                "draw" => $draw,
                "iTotalRecords" => $totalRecords,
                "iTotalDisplayRecords" => $totalRecordsWithFilter,
                "aaData" => $records
            ]);
        }
        // @Nilesh@250325## - Things Connect - Fin Press Downtime & Production Loss Report
        public function finPressDowntimeReport() {
            // Redirect to dashboard if module_id is not set or empty
            if (!isset($this->module_id) || empty($this->module_id)) {
                redirect('admin/dashboard?clear=1', 'refresh');
            }

            // Get input parameters
            $resource_id = $this->input->get("resource_id");
            $fromdate = $this->input->get("fromdate");
            $todate = $this->input->get("todate");
            $rid = $this->input->get("rid");

            // Set default values for date range
            $this->data['fromdate'] = !empty($fromdate) ? date('Y-m-d', strtotime($fromdate)) : date('Y-m-d');
            $this->data['todate'] = !empty($todate) ? date('Y-m-d', strtotime($todate)) : date('Y-m-d');

            // Convert resource_id into an array if provided
            $this->data['machine_array'] = !empty($resource_id) ? explode(",", $resource_id) : [];

            // Fetch machine list based on module_id
            $this->data['machine_list'] = $this->ThingsConnectReportModel->get_locations_by_module($this->module_id);

            // Set default machine ID if no machine array is provided
            $this->data['machine_id'] = (!empty($this->data['machine_list']) && empty($this->data['machine_array'])) ? $this->data['machine_list'][0]->location_id : 0;

            // Fetch shift list from IOT database
            $this->data['shift_list'] = $this->SitefunctionIot->get_data_by_id("tbl_shift","module_id",$this->module_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"),"shift_id", "ASC");

            // If no shift list found in IOT, fetch from company data
            if (empty($this->data['shift_list'])) {
                $this->data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift","company_id",$this->company_id);
            }

            // Fetch downtime reasons from reason master table
            $this->data['rejection_list'] = $this->SitefunctionIot->get_data_by_id("tbl_reason_master","reason_type","downtime","*",["company_id" => $this->company_id, "module_id" => $this->module_id]);

            // Fetch report dymanci name from iot report table
            if(!empty($rid) && $rid > 0){
                $this->data['report_name'] = $this->SitefunctionIot->get_data_by_id("tbl_iot_report_label","id",$rid,"report_name")[0]->report_name ?? "";
            }else{
                $this->data['report_name'] = $this->SitefunctionIot->get_module_report_data($this->module_id,"fin_press_downtime_report");
            }

            // Load downtime report view with the prepared data
            $this->load->view('things_connect/report/HPI_reports/fin_press_downtime_report', $this->data);
        }

        // @Nilesh@250325 ##- Things Connect - Fin Press Downtime & Production Loss Report filter 
        public function finPressDowntimeReportFilter() {
            // Retrieve POST request data
            $postData = $this->input->post();
            $fromdate = $postData['fromdate'] ?? '';
            $todate = $postData['todate'] ?? '';
            $resource_id = $postData['resource_id'] ?? '';
            $shift = $postData['shift'] ?? '';
        
            // DataTable parameters
            $draw = $postData['draw']; // Draw counter for DataTables
            $start = $postData['start']; // Pagination start
            $rowperpage = $postData['length']; // Rows per page
            $columnIndex = $postData['order'][0]['column']; // Column index for sorting
            $columnName = $postData['columns'][$columnIndex]['data']; // Column name for sorting
            $searchValue = $postData['search']['value']; // Search input value
        
            // Validate and format date range
            if (!empty($fromdate) && !empty($todate)) {
                $fromdate = date('Y-m-d', strtotime($fromdate));
                $todate = date('Y-m-d', strtotime($todate));
            } else {
                $fromdate = date('Y-m-d');
                $todate = date('Y-m-d');
            }
        
            // Construct table name dynamically based on module_id
            // $tablename = "tbl_oee_partitioned_" . $this->module_id; 
            $tablename = "tbl_combined_finpress_".$this->module_id."_partitioned_shift_date";
        
            // Check if the table exists and if resource_id is provided
            if (empty($resource_id) || !$this->db->table_exists($tablename)) {
                $response = [
                    "draw" => 0,
                    "iTotalRecords" => 0,
                    "iTotalDisplayRecords" => 0,
                    "aaData" => false
                ];
                echo json_encode($response);
                exit;
            }
        
            // Prepare arguments for total record count
            $arg_total = [
                "company_id" => $this->company_id,
                "module_id" => $this->module_id,
                "site_id" => $this->site_id,
                "user_role" => $this->user_role,
                "user_id" => $this->user_id,
                "is_total" => 1,
                "fromdate" => $fromdate,
                "todate" => $todate,
                "resource_id" => $resource_id,
                "shift" => $shift,
                "tablename" => $tablename
            ];
            $totalRecords = $this->ThingsConnectReportModel->finPressDowntimeData($arg_total);
        
            // Prepare arguments for fetching paginated records
            $arg = [
                "company_id" => $this->company_id,
                "module_id" => $this->module_id,
                "user_id" => $this->user_id,
                "fromdate" => $fromdate,
                "todate" => $todate,
                "searchValue" => $searchValue,
                "is_limit" => 1,
                "rowperpage" => $rowperpage,
                "start" => $start,
                "user_role" => $this->user_role,
                "resource_id" => $resource_id,
                "shift" => $shift,
                "tablename" => $tablename
            ]; 
            $records = $this->ThingsConnectReportModel->finPressDowntimeData($arg);

            
        
            // Fetch filtered record count
            $arg['is_limit'] = 0;
            $arg['is_total'] = 1;
            $totalRecordsWithFilter = $this->ThingsConnectReportModel->finPressDowntimeData($arg);
        
            // Prepare and send response in JSON format
            $response = [
                "draw" => intval($draw),
                "iTotalRecords" => $totalRecords,
                "iTotalDisplayRecords" => $totalRecordsWithFilter,
                "aaData" => $records
            ];

            //  echo "<pre>";print_r($response);exit;
            echo json_encode($response);
        }
        
        // end

        // @Nilesh@280325##sub reason list get
        public function get_sub_reasons() {
            $reason_id = $this->input->post('reason_id'); // Get rejection_id from AJAX
            $subReasonList = $this->SitefunctionIot->get_data_by_id("tbl_sub_reason","reason_id",$reason_id);
            echo json_encode($subReasonList); // Return data as JSON
        }
    
        #@Nilesh@16122025#- generate excel from downtime report data and download
        public function downtimeExcel(){
			$postData = $this->input->get();
			$fromdate = $postData['fromdate'];
            $todate = $postData['todate'];
            $resource_id = $postData['resource_id'];
            $shift = $postData['shift'];
            $planning_type = $postData['planning_type'];

			if(!empty($fromdate) && !empty($todate)){
				$fromdate = date('Y-m-d',strtotime($fromdate));
                $todate = date('Y-m-d',strtotime($todate));
			}else{
				$fromdate = date('Y-m-d');
                $todate = date('Y-m-d');
			}
            $tablename = "tbl_oee_partitioned_".$this->module_id; 

			$arg_total = array("fromdate"=>$fromdate,"todate"=>$todate,"resource_id"=>$resource_id,"shift"=>$shift,"tablename"=>$tablename,"planning_type"=>$planning_type);
			$records = $this->ThingsConnectReportModel->downtime_excel_data($arg_total);

            // echo "<pre>"; print_r($records); exit;
			
			// 2. Generate and stream the Excel file using PhpSpreadsheet (or PHPExcel/CSV method)
            $this->generateExcelFile($records);
		}

        /**
        * Helper function to handle the actual Excel generation and streaming.
        */
        private function generateExcelFile($data) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Downtime Report Data');
            
            // 1. Define Headers & Style them immediately
            $headers = ['Date', 'Hour', 'Machine Name', 'Model/SKU', 'Uptime','Available Min','Total Downtime (mins.)','Planned Downtime (mins.)','UnPlanned Downtime (mins.)','Downtime Reason','Remark'];
            $sheet->fromArray($headers, NULL, 'A1'); 
            
            // Make Header Bold and Centered
            $headerStyle = [
                'font' => ['bold' => true],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ];
            $sheet->getStyle('A1:K1')->applyFromArray($headerStyle);

            // 2. Data Writing & Merge Logic
            $startRow = 2; 
            $currentRow = 2;
            $previousKey = null;

            foreach ($data as $record) {
                $currentKey = $record['shift_date'] . '|' . $record['hours'] . '|' . $record['machine_name'] . '|' . $record['model_name']. '|' . $record['uptime']. '|' . $record['available_minutes'] . '|' . $record['downtime'];

                // Write all columns
                $sheet->setCellValueByColumnAndRow(1, $currentRow, $record['shift_date']); 
                $sheet->setCellValueByColumnAndRow(2, $currentRow, $record['hours']); 
                $sheet->setCellValueByColumnAndRow(3, $currentRow, $record['machine_name']); 
                $sheet->setCellValueByColumnAndRow(4, $currentRow, $record['model_name']); 
                $sheet->setCellValueByColumnAndRow(5, $currentRow, $record['uptime']); 
                $sheet->setCellValueByColumnAndRow(6, $currentRow, $record['available_minutes']);
                $sheet->setCellValueByColumnAndRow(7, $currentRow, $record['downtime']); 
                $sheet->setCellValueByColumnAndRow(8, $currentRow, $record['planned_downtime']); 
                $sheet->setCellValueByColumnAndRow(9, $currentRow, $record['unplanned_downtime']); 
                $sheet->setCellValueByColumnAndRow(10, $currentRow, $record['reasons_list']);
                $sheet->setCellValueByColumnAndRow(11, $currentRow, $record['remark']); 

                // Trigger Merge when group changes
                if ($previousKey !== null && $currentKey !== $previousKey) {
                    $endRow = $currentRow - 1;
                    if ($endRow > $startRow) {
                        $this->applyGroupMerge($sheet, $startRow, $endRow);
                    }
                    $startRow = $currentRow; 
                }

                $previousKey = $currentKey;
                $currentRow++;
            }

            // Final Merge for the last group
            $endRow = $currentRow - 1;
            if ($endRow > $startRow) {
                $this->applyGroupMerge($sheet, $startRow, $endRow);
            }

            // 3. Final Global Formatting
            // Set Text Alignment (Left)
            foreach (['A', 'B', 'C', 'D', 'J', 'K'] as $col) {
                $sheet->getStyle($col . '2:' . $col . $endRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
            }
            // Set Number Alignment (Right)
            foreach (['E', 'F', 'G', 'H', 'I'] as $col) {
                $sheet->getStyle($col . '2:' . $col . $endRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
            }
            
            // Auto-size all columns
            foreach (range('A', 'K') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            // 4. Clean buffer and Output
            if (ob_get_contents()) ob_end_clean();

            $filename = 'Downtime_Report_' . date('Ymd_His') . '.xlsx';
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $filename . '"');
            header('Cache-Control: max-age=0');
            
            $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
            $writer->save('php://output');
            exit;
        }

        // Helper function to keep the code clean
        private function applyGroupMerge($sheet, $startRow, $endRow) {
            $columnsToMerge = ['E', 'F', 'G'];  //'A', 'B', 'C', 'D',
            foreach ($columnsToMerge as $col) {
                $sheet->mergeCells("{$col}{$startRow}:{$col}{$endRow}");
                $sheet->getStyle("{$col}{$startRow}")->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            }
        }
        #end

        #@Nilesh@18122025#- onchange downtime report excel download function 
        public function onchangeDowntimeExcel(){
            $postData = $this->input->get();
            // Extract filter parameters
            $fromdate = !empty($postData['fromdate']) ? date('Y-m-d', strtotime($postData['fromdate'])) : date('Y-m-d');
            $todate = !empty($postData['todate']) ? date('Y-m-d', strtotime($postData['todate'])) : date('Y-m-d');
            $resource_id = $postData['resource_id'] ?? '';
            $shift = $postData['shift'] ?? '';
            
            // Define partitioned table name
            $tablename = "tbl_oee_partitioned_" . $this->module_id;

             // Fetch total records count
            $arg_total = [
                "company_id" => $this->company_id,
                "fromdate" => $fromdate,
                "todate" => $todate,
                "resource_id" => $resource_id,
                "shift" => $shift,
                "tablename" => $tablename
            ];

            $totalRecords = $this->ThingsConnectReportModel->onchangeDowntimeExcelData($arg_total);
            // 2. Generate and stream the Excel file using PhpSpreadsheet (or PHPExcel/CSV method)
            $this->generateExcelFileForOnchange($totalRecords);
        }
        #end
          /**
        * Helper function to handle the actual Excel generation and streaming.
        */
        private function generateExcelFileForOnchange($data) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('On-change Downtime Report Data');
            
            // 1. Define Headers & Style them immediately
            $headers = ['Date', 'Hour', 'Machine Name', 'Model/SKU', 'Uptime','Available Min','Total Downtime (mins.)','Planned Downtime (mins.)','UnPlanned Downtime (mins.)','Downtime Reason','Station Master','Remark'];
            $sheet->fromArray($headers, NULL, 'A1'); 
            
            // Make Header Bold and Centered
            $headerStyle = [
                'font' => ['bold' => true],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ];
            $sheet->getStyle('A1:K1')->applyFromArray($headerStyle);

            // 2. Data Writing & Merge Logic
            $startRow = 2; 
            $currentRow = 2;
            $previousKey = null;

            foreach ($data as $record) {
                $currentKey = $record['shift_date'] . '|' . $record['hours'] . '|' . $record['machine_name'] . '|' . $record['model_name']. '|' . $record['uptime']. '|' . $record['available_minutes'] . '|' . $record['downtime'];

                // Write all columns
                $sheet->setCellValueByColumnAndRow(1, $currentRow, $record['shift_date']); 
                $sheet->setCellValueByColumnAndRow(2, $currentRow, $record['hours']); 
                $sheet->setCellValueByColumnAndRow(3, $currentRow, $record['machine_name']); 
                $sheet->setCellValueByColumnAndRow(4, $currentRow, $record['model_name']); 
                $sheet->setCellValueByColumnAndRow(5, $currentRow, $record['uptime']); 
                $sheet->setCellValueByColumnAndRow(6, $currentRow, $record['available_minutes']);
                // $sheet->setCellValueByColumnAndRow(7, $currentRow, $record['npa']);
                $sheet->setCellValueByColumnAndRow(7, $currentRow, $record['downtime']); 
                $sheet->setCellValueByColumnAndRow(8, $currentRow, $record['planned_downtime']); 
                $sheet->setCellValueByColumnAndRow(9, $currentRow, $record['unplanned_downtime']); 
                $sheet->setCellValueByColumnAndRow(10, $currentRow, $record['reasons_list']);
                $sheet->setCellValueByColumnAndRow(11, $currentRow, $record['station_master']);
                $sheet->setCellValueByColumnAndRow(12, $currentRow, $record['remark']); 

                // Trigger Merge when group changes
                if ($previousKey !== null && $currentKey !== $previousKey) {
                    $endRow = $currentRow - 1;
                    if ($endRow > $startRow) {
                        $this->applyGroupMerge($sheet, $startRow, $endRow);
                    }
                    $startRow = $currentRow; 
                }

                $previousKey = $currentKey;
                $currentRow++;
            }

            // Final Merge for the last group
            $endRow = $currentRow - 1;
            if ($endRow > $startRow) {
                $this->applyGroupMerge($sheet, $startRow, $endRow);
            }

            // 3. Final Global Formatting
            // Set Text Alignment (Left)
            foreach (['A', 'B', 'C', 'D', 'J','K', 'L'] as $col) {
                $sheet->getStyle($col . '2:' . $col . $endRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
            }
            // Set Number Alignment (Right)
            foreach (['E', 'F', 'G', 'H', 'I'] as $col) {
                $sheet->getStyle($col . '2:' . $col . $endRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
            }
            
            // Auto-size all columns
            foreach (range('A', 'L') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            // 4. Clean buffer and Output
            if (ob_get_contents()) ob_end_clean();

            $filename = 'OnChange_Downtime_Report_' . date('Ymd_His') . '.xlsx';
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $filename . '"');
            header('Cache-Control: max-age=0');
            
            $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
            $writer->save('php://output');
            exit;
        }
        #end

        #@Nilesh@18122025#- onchange rejection report custom excel get data function
        public function onchangeRejectionExcel(){
            $postData = $this->input->get();
            // Extract and sanitize input parameters
            $fromdate = !empty($postData['fromdate']) ? date('Y-m-d', strtotime($postData['fromdate'])) : date('Y-m-d');
            $todate = !empty($postData['todate']) ? date('Y-m-d', strtotime($postData['todate'])) : date('Y-m-d');
            $resource_id = $postData['resource_id'] ?? '';
            $shift = $postData['shift'] ?? '';
            
            // Define partitioned table name
            $tablename = "tbl_oee_partitioned_" . $this->module_id;
            
            // Fetch total records count
            $arg_array = [
                "company_id" => $this->company_id,
                "fromdate" => $fromdate,
                "todate" => $todate,
                "resource_id" => $resource_id,
                "shift" => $shift,
                "tablename" => $tablename
            ];
            $totalRecords = $this->ThingsConnectReportModel->onchageRejectionExcelData($arg_array);
            // echo "<pre>"; print_r($totalRecords);exit;
            $this->generateExcelFileForOnchangeRejectionData($totalRecords);
        }
        #end

        private function generateExcelFileForOnchangeRejectionData($data){
             $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('On-change Rejection Report Data');
            
            // 1. Define Headers & Style them immediately
            $headers = ['Date', 'Shift', 'Hour', 'Machine Name', 'Model/SKU', 'Production','Rejection Qty','Rejection Reasons','Rejection Weight','Station Master','Rework/Trial Qty','Remark'];
            $sheet->fromArray($headers, NULL, 'A1'); 
            
            // Make Header Bold and Centered
            $headerStyle = [
                'font' => ['bold' => true],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ];
            $sheet->getStyle('A1:K1')->applyFromArray($headerStyle);

            // 2. Data Writing & Merge Logic
            $startRow = 2; 
            $currentRow = 2;
            $previousKey = null;

            foreach ($data as $record) {
                $currentKey = $record['shift_date'] . '|' . $record['shift'] . '|' . $record['hours'] . '|' . $record['machine_name'] . '|' . $record['model_name']. '|' . $record['actual_production'];

                // Write all columns
                $sheet->setCellValueByColumnAndRow(1, $currentRow, $record['shift_date']);     //A 
                $sheet->setCellValueByColumnAndRow(2, $currentRow, $record['shift']);           //B
                $sheet->setCellValueByColumnAndRow(3, $currentRow, $record['hours']);           //C
                $sheet->setCellValueByColumnAndRow(4, $currentRow, $record['machine_name']);    //D
                $sheet->setCellValueByColumnAndRow(5, $currentRow, $record['model_name']);      //E
                $sheet->setCellValueByColumnAndRow(6, $currentRow, $record['actual_production']);//f
                $sheet->setCellValueByColumnAndRow(7, $currentRow, $record['rejection_qty']);   //G
                $sheet->setCellValueByColumnAndRow(8, $currentRow, $record['rejection_reason']); //H
                $sheet->setCellValueByColumnAndRow(9, $currentRow, $record['rejection_weight']); //I
                $sheet->setCellValueByColumnAndRow(10, $currentRow, $record['station_master']);//J
                $sheet->setCellValueByColumnAndRow(11, $currentRow, $record['rework_trial_qty']);//K
                $sheet->setCellValueByColumnAndRow(12, $currentRow, $record['remark']);         //L

                // Trigger Merge when group changes
                if ($previousKey !== null && $currentKey !== $previousKey) {
                    $endRow = $currentRow - 1;
                    if ($endRow > $startRow) {
                        $this->applyGroupMergeForRejection($sheet, $startRow, $endRow);
                    }
                    $startRow = $currentRow; 
                }

                $previousKey = $currentKey;
                $currentRow++;
            }

            // Final Merge for the last group
            $endRow = $currentRow - 1;
            if ($endRow > $startRow) {
                $this->applyGroupMergeForRejection($sheet, $startRow, $endRow);
            }

            // 3. Final Global Formatting
            // Set Text Alignment (Left)
            foreach (['A', 'B', 'C', 'E', 'H','J', 'L'] as $col) {
                $sheet->getStyle($col . '2:' . $col . $endRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
            }
            // Set Number Alignment (Right)
            foreach (['F', 'G', 'I', 'K'] as $col) {
                $sheet->getStyle($col . '2:' . $col . $endRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
            }
            
            // Auto-size all columns
            foreach (range('A', 'L') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            // 4. Clean buffer and Output
            if (ob_get_contents()) ob_end_clean();

            $filename = 'OnChange_Rejection_Report_' . date('Ymd_His') . '.xlsx';
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $filename . '"');
            header('Cache-Control: max-age=0');
            
            $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
            $writer->save('php://output');
            exit;
        }

        private function applyGroupMergeForRejection($sheet, $startRow, $endRow) {
            $columnsToMerge = ['F'];
            //@Nilesh@31032026 remove shift column merge//  'A', 'B','C', 'D', 'E', 
            foreach ($columnsToMerge as $col) {
                $sheet->mergeCells("{$col}{$startRow}:{$col}{$endRow}");
                $sheet->getStyle("{$col}{$startRow}")->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            }
        }
        #end

        #@Nilesh@18122025#- rejection report custom excel generation 
         public function RejectionExcel(){
			$postData = $this->input->get();
			$fromdate = $postData['fromdate'];
            $todate = $postData['todate'];
            $resource_id = $postData['resource_id'];
            $shift = $postData['shift'];

			if(!empty($fromdate) && !empty($todate)){
				$fromdate = date('Y-m-d',strtotime($fromdate));
                $todate = date('Y-m-d',strtotime($todate));
			}else{
				$fromdate = date('Y-m-d');
                $todate = date('Y-m-d');
			}
            $tablename = "tbl_oee_partitioned_".$this->module_id; 

			$arg_array = array("fromdate"=>$fromdate,"todate"=>$todate,"resource_id"=>$resource_id,"shift"=>$shift,"tablename"=>$tablename);
			$totalRecords = $this->ThingsConnectReportModel->rejectionExcelData($arg_array);
            // echo  "<pre>";print_r($totalRecords);exit;
            $this->generateExcelFileForRejectionData($totalRecords);
		}

        private function generateExcelFileForRejectionData($data){
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Rejection Report Data');
            
            // 1. Define Headers & Style them immediately
            $headers = ['Date', 'Shift', 'Hour', 'Machine Name', 'Model/SKU', 'Production','Rejection Qty','Rejection Reasons(In Gram)','Rejection Weight','Station Master','Rework/Trial Qty','Remark'];
            $sheet->fromArray($headers, NULL, 'A1'); 
            
            // Make Header Bold and Centered
            $headerStyle = [
                'font' => ['bold' => true],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ];
            $sheet->getStyle('A1:K1')->applyFromArray($headerStyle);

            // 2. Data Writing & Merge Logic
            $startRow = 2; 
            $currentRow = 2;
            $previousKey = null;

            foreach ($data as $record) {
                $currentKey = $record['shift_date'] . '|' . $record['shift'] . '|' . $record['hours'] . '|' . $record['machine_name'] . '|' . $record['model_name']. '|' . $record['actual_production'];

                // Write all columns
                $sheet->setCellValueByColumnAndRow(1, $currentRow, $record['shift_date']);     //A 
                $sheet->setCellValueByColumnAndRow(2, $currentRow, $record['shift']);           //B
                $sheet->setCellValueByColumnAndRow(3, $currentRow, $record['hours']);           //C
                $sheet->setCellValueByColumnAndRow(4, $currentRow, $record['machine_name']);    //D
                $sheet->setCellValueByColumnAndRow(5, $currentRow, $record['model_name']);      //E
                $sheet->setCellValueByColumnAndRow(6, $currentRow, $record['actual_production']);//f
                $sheet->setCellValueByColumnAndRow(7, $currentRow, $record['rejection_qty']);   //G
                $sheet->setCellValueByColumnAndRow(8, $currentRow, $record['rejection_reason']); //H
                $sheet->setCellValueByColumnAndRow(9, $currentRow, $record['rejection_weight']); //I
                $sheet->setCellValueByColumnAndRow(10, $currentRow, $record['station_master']);//J
                $sheet->setCellValueByColumnAndRow(11, $currentRow, $record['rework_trial_qty']);//K
                $sheet->setCellValueByColumnAndRow(12, $currentRow, $record['remark']);         //L

                // Trigger Merge when group changes
                if ($previousKey !== null && $currentKey !== $previousKey) {
                    $endRow = $currentRow - 1;
                    if ($endRow > $startRow) {
                        $this->applyGroupMergeForRejection($sheet, $startRow, $endRow);
                    }
                    $startRow = $currentRow; 
                }

                $previousKey = $currentKey;
                $currentRow++;
            }

            // Final Merge for the last group
            $endRow = $currentRow - 1;
            if ($endRow > $startRow) {
                $this->applyGroupMergeForRejection($sheet, $startRow, $endRow);
            }

            // 3. Final Global Formatting
            // Set Text Alignment (Left)
            foreach (['A', 'B', 'C', 'E', 'H','J', 'L'] as $col) {
                $sheet->getStyle($col . '2:' . $col . $endRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
            }
            // Set Number Alignment (Right)
            foreach (['F', 'G', 'I', 'K'] as $col) {
                $sheet->getStyle($col . '2:' . $col . $endRow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
            }
            
            // Auto-size all columns
            foreach (range('A', 'L') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            // 4. Clean buffer and Output
            if (ob_get_contents()) ob_end_clean();

            $filename = 'Rejection_Report_' . date('Ymd_His') . '.xlsx';
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $filename . '"');
            header('Cache-Control: max-age=0');
            
            $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
            $writer->save('php://output');
            exit;
        }
        #end

        // @Nilesh@04062026## - production data report for picl 
        public function productionDataReport(){
            $this->data['line_list'] = [
                (object) ['line_value'=>'PSC_Assembly_Line_1','disp_name' => 'Assembly Line 1'],
                (object) ['line_value'=>'PSC_Assembly_Line_2','disp_name' => 'Assembly Line 2'],
                (object) ['line_value'=>'PSC_Assembly_Line_3','disp_name' => 'Assembly Line 3'],
                (object) ['line_value'=>'PSC_Assembly_Line_4','disp_name' => 'Assembly Line 4'],
                (object) ['line_value'=>'PSC_Assembly_Line_5','disp_name' => 'Assembly Line 5'],
                (object) ['line_value'=>'PSC_Assembly_Line_6','disp_name' => 'Assembly Line 6'],
                (object) ['line_value'=>'PSC_Assembly_Line_7','disp_name' => 'Assembly Line 7'],
                (object) ['line_value'=>'PSC_Assembly_Line_8','disp_name' => 'Assembly Line 8'],
                (object) ['line_value'=>'PSC_Assembly_Line_9','disp_name' => 'Assembly Line 9'],
                (object) ['line_value'=>'PSC_Assembly_Line_10','disp_name' => 'Assembly Line 10']
            ];

            $fromdate = $this->input->get('fromdate');
            $todate = $this->input->get('todate');
            $line_id = $this->input->get('line_id');
            
            $this->data['search_data'] = (object)[
                'formdate' => $fromdate,
                'todate' => $todate,
                'line_id' => $line_id
            ];

            // echo "<pre>";print_r($this->data['line_list']);exit;
            $this->load->view('things_connect/report/picl/production_data_report', $this->data);
        }

        public function productionDataReportFilter(){
            $postData = $this->input->post();
            $draw = intval($postData['draw'] ?? 0);
            $start = intval($postData['start'] ?? 0);
            $rowperpage = intval($postData['length'] ?? 10);
            $orderColumnIndex = intval($postData['order'][0]['column'] ?? 0);
            $orderDir = $postData['order'][0]['dir'] ?? 'asc';
            $searchValue = $postData['search']['value'] ?? '';
            $fromdate = !empty($postData['fromdate']) ? date('Y-m-d', strtotime($postData['fromdate'])) : '';
            $todate = !empty($postData['todate']) ? date('Y-m-d', strtotime($postData['todate'])) : '';
            $line_id = !empty($postData['line_id']) ? $postData['line_id'] : '';
            $columnMap = [
                0 => 'loss_start_time', // Sr No (ordering disabled) → match DB query default
                1 => 'Production_date',
                2 => 'cus_shift',
                3 => 'section',
                4 => 'line_name',
                5 => 'model',
                6 => 'loss_start_time',
                7 => 'loss_end_time',
                8 => 'loss_time'
            ];
            $orderColumn = $columnMap[$orderColumnIndex] ?? 'loss_start_time';

            $arg_total = [
                'fromdate' => $fromdate,
                'todate' => $todate,
                'line_id' => $line_id,
                'is_total' => 1,
                'is_limit' => 0,
                'searchValue' => ''
            ];
            $totalRecords = $this->ThingsConnectReportModel->productionDataReportData($arg_total);

            $arg = [
                'fromdate' => $fromdate,
                'todate' => $todate,
                'line_id' => $line_id,
                'searchValue' => $searchValue,
                'orderColumn' => $orderColumn,
                'orderDir' => $orderDir,
                'is_limit' => 1,
                'rowperpage' => $rowperpage,
                'start' => $start
            ];
            $records = $this->ThingsConnectReportModel->productionDataReportData($arg);

            $arg['is_limit'] = 0;
            $arg['is_total'] = 1;
            $totalRecordsWithFilter = $this->ThingsConnectReportModel->productionDataReportData($arg);

            $response = [
                'draw' => $draw,
                'iTotalRecords' => $totalRecords,
                'iTotalDisplayRecords' => $totalRecordsWithFilter,
                'aaData' => $records
            ];

            echo json_encode($response);
        }
        public function getProductionLossData(){
            $row_id = $this->input->get('row_id');
            // loss_type: 0 = Assembly, 1 = Winding
            $loss_type = intval($this->input->get('loss_type') ?? 0);
            $table = $this->getLossDataModelTable($loss_type);
            $this->data['loss_category'] = $this->getLossCategoryGrouped($table);
            $this->data['loss_reason'] = $this->SitefunctionIot->get_data_by_id($table,"deleted_at","0000-00-00 00:00:00","id,Loss_Reason,Loss_Category");

            $this->data['department'] = $this->DepartmentModel->getAllDepartmentList($this->company_id);

            $this->data['edit_data'] = $this->SitefunctionIot->get_data_by_id("downtime_losses_reason","downtime_id",$row_id,"*",array("deleted_at"=>null,"loss_type"=>$loss_type))[0] ?? [];
            $this->data['row_id'] = $row_id;
            $this->data['loss_type'] = $loss_type;
            // echo "<pre>";print_r($this->data);exit;
            $this->load->view('things_connect/report/picl/production_loss_data_model', $this->data);
        }

        public function getLossReasonsByCategory(){
            $loss_category = trim($this->input->get('loss_category'));
            $loss_type = intval($this->input->get('loss_type') ?? 0);

            if($loss_category === ''){
                echo json_encode(['status' => 'success', 'data' => []]);
                return;
            }

            $table = $this->getLossDataModelTable($loss_type);
            $reasons = $this->SitefunctionIot->get_data_by_id(
                $table,
                "Loss_Category",
                $loss_category,
                "id,Loss_Reason,Loss_Category",
                array("deleted_at" => "0000-00-00 00:00:00")
            );

            echo json_encode(['status' => 'success', 'data' => $this->uniqueLossReasonList($reasons)]);
        }

        private function getLossDataModelTable($loss_type){
            return ($loss_type == 1) ? 'data_model_11' : 'data_model_10';
        }

        private function getLossCategoryGrouped($table){
            if(!$this->db->table_exists($table)){
                return [];
            }
            $this->db->select('Loss_Category');
            $this->db->from($table);
            $this->db->where('deleted_at', '0000-00-00 00:00:00');
            $this->db->where("Loss_Category IS NOT NULL", null, false);
            $this->db->where("Loss_Category !=", '');
            $this->db->group_by('Loss_Category');
            $this->db->order_by('Loss_Category', 'ASC');
            $res = $this->db->get();
            return $res->num_rows() > 0 ? $res->result() : [];
        }

        private function uniqueLossReasonList($reasons){
            $unique = [];
            $list = [];
            if(empty($reasons)){
                return $list;
            }
            foreach($reasons as $reason){
                $name = trim($reason->Loss_Reason ?? '');
                if($name === '' || isset($unique[$name])){
                    continue;
                }
                $unique[$name] = true;
                $list[] = [
                    'id' => $reason->id,
                    'Loss_Reason' => $name
                ];
            }
            return $list;
        }

        public function productionLossUpdate(){
            $postData = $this->input->post();
            $row_id = $postData['row_id'];
            $loss_type = 0; // Assembly
            if(!$row_id){
                $this->session->set_flashdata('error', 'Row ID is missing. Unable to update data.');
                redirect('admin/production/data/report');
            }

            $alreadyExists = $this->SitefunctionIot->get_data_by_id("downtime_losses_reason", "downtime_id", $row_id, "*", array("deleted_at"=>null,"loss_type"=>$loss_type))[0] ?? null;

            $updateData = [
                'downtime_id' => $row_id,
                'loss_type' => $loss_type,
                'loss_category' => $postData['loss_category'],
                'loss_reason' => $postData['loss_reason'],
                'department' => $postData['department'],
                'remark' => $postData['remarks'],
                'updated_at' => CURRENT_DATETIME
            ];
            if(!empty($alreadyExists) && $alreadyExists->id){
                $this->SitefunctionIot->updateData('downtime_losses_reason', 'id', $alreadyExists->id, $updateData);
                $this->session->set_flashdata('success', 'Production loss data updated successfully.');
            }else{
                $updateData['created_at'] = CURRENT_DATETIME;
                $this->SitefunctionIot->insertData("downtime_losses_reason", $updateData);
                $this->session->set_flashdata('success', 'Production loss data updated successfully.');
            }

            $filter_fromdate = $this->input->post('filter_fromdate');
            $filter_todate = $this->input->post('filter_todate');
            $filter_line_id = $this->input->post('filter_line_id');

            $redirect_url = 'admin/production/data/report';
            $params = [];
            if ($filter_fromdate) {
                $params['fromdate'] = date('d-m-Y', strtotime($filter_fromdate));
            }
            if ($filter_todate) {
                $params['todate'] = date('d-m-Y', strtotime($filter_todate));
            }
            if ($filter_line_id) {
                $params['line_id'] = $filter_line_id;
            }

            if (!empty($params)) {
                $redirect_url .= '?' . http_build_query($params);
            }
            redirect($redirect_url);
        }

        // end

        // @Nilesh@07082026## - picl winding line tracebility report
        public function windingLineTracebilityReport(){
            $fromdate = $this->input->get('fromdate');
            $todate = $this->input->get('todate');
            $line_id = $this->input->get('line_id');

            $line_list = [
                (object) ['line_value'=>'Winding Line 1','disp_name' => 'Winding Line 1'],
                (object) ['line_value'=>'Winding Line 2','disp_name' => 'Winding Line 2'],
                (object) ['line_value'=>'Winding Line 3','disp_name' => 'Winding Line 3'],
                (object) ['line_value'=>'Winding Line 4','disp_name' => 'Winding Line 4'],
                (object) ['line_value'=>'Winding Line 5','disp_name' => 'Winding Line 5'],
                (object) ['line_value'=>'Winding Line 6','disp_name' => 'Winding Line 6'],
                (object) ['line_value'=>'Winding Line 7','disp_name' => 'Winding Line 7'],
                (object) ['line_value'=>'Winding Line 8','disp_name' => 'Winding Line 8'],
                (object) ['line_value'=>'Winding Line 9','disp_name' => 'Winding Line 9'],
                (object) ['line_value'=>'Winding Line 10','disp_name' => 'Winding Line 10'],
                (object) ['line_value'=>'Winding Line 11','disp_name' => 'Winding Line 11']
            ];

            $this->data['line_list'] = $line_list;
            $this->data['search_data'] = (object)[
                'formdate' => $fromdate,
                'todate' => $todate,
                'line_id' => $line_id
            ];
            $this->data['search_data']->line_id = !empty($line_id) ? $line_id : '';

            $this->load->view('things_connect/report/picl/winding_line_tracebility_report', $this->data);
        }

        public function windingLineTracebilityReportFilter(){
            $postData = $this->input->post();
            $draw = intval($postData['draw'] ?? 0);
            $start = intval($postData['start'] ?? 0);
            $rowperpage = intval($postData['length'] ?? 10);
            $orderColumnIndex = intval($postData['order'][0]['column'] ?? 0);
            $orderDir = $postData['order'][0]['dir'] ?? 'asc';
            $searchValue = $postData['search']['value'] ?? '';
            $fromdate = !empty($postData['fromdate']) ? date('Y-m-d', strtotime($postData['fromdate'])) : '';
            $todate = !empty($postData['todate']) ? date('Y-m-d', strtotime($postData['todate'])) : '';
            $line_id = !empty($postData['line_id']) ? $postData['line_id'] : '';

            $columnMap = [
                0 => 'loss_start_time',
                1 => 'Production_date',
                2 => 'cus_shift',
                3 => 'line_name',
                4 => 'model',
                5 => 'loss_start_time',
                6 => 'loss_end_time',
                7 => 'loss_time'
            ];
            $orderColumn = $columnMap[$orderColumnIndex] ?? 'loss_start_time';

            $arg_total = [
                'fromdate' => $fromdate,
                'todate' => $todate,
                'line_id' => $line_id,
                'is_total' => 1,
                'is_limit' => 0,
                'searchValue' => ''
            ];
            $totalRecords = $this->ThingsConnectReportModel->windingLineTracebilityReportData($arg_total);

            $arg = [
                'fromdate' => $fromdate,
                'todate' => $todate,
                'line_id' => $line_id,
                'searchValue' => $searchValue,
                'orderColumn' => $orderColumn,
                'orderDir' => $orderDir,
                'is_limit' => 1,
                'rowperpage' => $rowperpage,
                'start' => $start
            ];
            $records = $this->ThingsConnectReportModel->windingLineTracebilityReportData($arg);

            $arg['is_limit'] = 0;
            $arg['is_total'] = 1;
            $totalRecordsWithFilter = $this->ThingsConnectReportModel->windingLineTracebilityReportData($arg);

            $response = [
                'draw' => $draw,
                'iTotalRecords' => $totalRecords,
                'iTotalDisplayRecords' => $totalRecordsWithFilter,
                'aaData' => $records
            ];

            echo json_encode($response);
        }

        public function windingLineTracebilityLossUpdate(){
            $postData = $this->input->post();
            $row_id = $postData['row_id'];
            $loss_type = 1; // Winding
            if(!$row_id){
                $this->session->set_flashdata('error', 'Row ID is missing. Unable to update data.');
                redirect('admin/winding/line/tracebility/report');
            }

            $alreadyExists = $this->SitefunctionIot->get_data_by_id("downtime_losses_reason", "downtime_id", $row_id, "*", array("deleted_at"=>null,"loss_type"=>$loss_type))[0] ?? null;

            $updateData = [
                'downtime_id' => $row_id,
                'loss_type' => $loss_type,
                'loss_category' => $postData['loss_category'],
                'loss_reason' => $postData['loss_reason'],
                'department' => $postData['department'],
                'remark' => $postData['remarks'],
                'updated_at' => CURRENT_DATETIME
            ];

            if(!empty($alreadyExists) && $alreadyExists->id){
                $this->SitefunctionIot->updateData('downtime_losses_reason', 'id', $alreadyExists->id, $updateData);
                $this->session->set_flashdata('success', 'Winding loss data updated successfully.');
            }else{
                $updateData['created_at'] = CURRENT_DATETIME;
                $this->SitefunctionIot->insertData("downtime_losses_reason", $updateData);
                $this->session->set_flashdata('success', 'Winding loss data updated successfully.');
            }

            $filter_fromdate = $this->input->post('filter_fromdate');
            $filter_todate = $this->input->post('filter_todate');
            $filter_line_id = $this->input->post('filter_line_id');

            $redirect_url = 'admin/winding/line/tracebility/report';
            $params = [];
            if ($filter_fromdate) {
                $params['fromdate'] = date('d-m-Y', strtotime($filter_fromdate));
            }
            if ($filter_todate) {
                $params['todate'] = date('d-m-Y', strtotime($filter_todate));
            }
            if ($filter_line_id) {
                $params['line_id'] = $filter_line_id;
            }

            if (!empty($params)) {
                $redirect_url .= '?' . http_build_query($params);
            }
            redirect($redirect_url);
        }
        // end

        // @Nilesh@26112026## - BLDC loss production report
        public function bldcLossProductionReport(){

            $this->data['line_list'] = [
                (object) ['line_value' => 'Assembly Line 1', 'disp_name' => 'Assembly Line 1'],
                (object) ['line_value' => 'Assembly Line 2', 'disp_name' => 'Assembly Line 2']
            ];
            $this->data['shift_list'] = [
                (object) ['shift_value' => 'A', 'disp_name' => 'A'],
                (object) ['shift_value' => 'B', 'disp_name' => 'B']
            ];

            $fromdate = $this->input->get('fromdate');
            $todate = $this->input->get('todate');
            $line_id = $this->input->get('line_id');
            $shift = $this->bldcPostedShift($this->input->get('shift'));

            $this->data['search_data'] = (object)[
                'formdate' => $fromdate,
                'todate' => $todate,
                'line_id' => $line_id,
                'shift' => $shift
            ];

            $this->load->view('things_connect/report/picl/bldc_loss_production_report', $this->data);
        }
        // @Nilesh@26112026## - BLDC loss production report filter
        public function bldcLossProductionReportFilter(){
            $postData = $this->input->post();
            $draw = intval($postData['draw'] ?? 0);
            $start = intval($postData['start'] ?? 0);
            $rowperpage = intval($postData['length'] ?? 10);
            $orderColumnIndex = intval($postData['order'][0]['column'] ?? 0);
            $orderDir = $postData['order'][0]['dir'] ?? 'asc';
            $searchValue = is_string($postData['search']['value'] ?? '') ? $postData['search']['value'] : '';
            $fromdate = $this->bldcPostedDate($postData['fromdate'] ?? '');
            $todate = $this->bldcPostedDate($postData['todate'] ?? '');
            $rawLine = is_string($postData['line_id'] ?? '') ? trim($postData['line_id']) : '';
            $line_id = $this->bldcPostedLine($rawLine);
            if ($rawLine !== '' && $line_id === '') {
                $line_id = '__none__';
            }
            $rawShift = is_string($postData['shift'] ?? '') ? trim($postData['shift']) : '';
            $shift = $this->bldcPostedShift($rawShift);
            if ($rawShift !== '' && $shift === '') {
                $shift = '__none__';
            }
            $columnMap = [
                0 => 'loss_start_time',
                1 => 'Production_date',
                2 => 'cus_shift',
                3 => 'section',
                4 => 'line_name',
                5 => 'model',
                6 => 'loss_start_time',
                7 => 'loss_end_time',
                8 => 'loss_time'
            ];
            $orderColumn = $columnMap[$orderColumnIndex] ?? 'loss_start_time';

            $arg_total = [
                'fromdate' => $fromdate,
                'todate' => $todate,
                'line_id' => $line_id,
                'shift' => $shift,
                'is_total' => 1,
                'is_limit' => 0,
                'searchValue' => ''
            ];
            $totalRecords = $this->ThingsConnectReportModel->bldcLossProductionReportData($arg_total);

            $arg = [
                'fromdate' => $fromdate,
                'todate' => $todate,
                'line_id' => $line_id,
                'shift' => $shift,
                'searchValue' => $searchValue,
                'orderColumn' => $orderColumn,
                'orderDir' => $orderDir,
                'is_limit' => 1,
                'rowperpage' => $rowperpage,
                'start' => $start
            ];
            $records = $this->ThingsConnectReportModel->bldcLossProductionReportData($arg);

            $arg['is_limit'] = 0;
            $arg['is_total'] = 1;
            $totalRecordsWithFilter = $this->ThingsConnectReportModel->bldcLossProductionReportData($arg);

            $response = [
                'draw' => $draw,
                'iTotalRecords' => $totalRecords,
                'iTotalDisplayRecords' => $totalRecordsWithFilter,
                'aaData' => $records
            ];

            echo json_encode($response);
        }

        // @Nilesh@26112026## - BLDC loss production update
        public function bldcLossProductionUpdate(){
            $postData = $this->input->post();
            $row_id = intval($postData['row_id'] ?? 0);
            $loss_type = 2;
            if ($row_id <= 0) {
                $this->session->set_flashdata('error', 'Row ID is missing. Unable to update data.');
                redirect('admin/bldc/loss/production/report');
            }

            $alreadyExists = $this->SitefunctionIot->get_data_by_id("downtime_losses_reason", "downtime_id", $row_id, "*", array("deleted_at" => null, "loss_type" => $loss_type))[0] ?? null;

            $updateData = [
                'downtime_id' => (string) $row_id,
                'loss_type' => (string) $loss_type,
                'loss_category' => (string) ($postData['loss_category'] ?? ''),
                'loss_reason' => (string) ($postData['loss_reason'] ?? ''),
                'department' => (string) ($postData['department'] ?? ''),
                'remark' => (string) ($postData['remarks'] ?? ''),
                'updated_at' => CURRENT_DATETIME
            ];
            if (!empty($alreadyExists) && $alreadyExists->id) {
                $this->SitefunctionIot->updateData('downtime_losses_reason', 'id', $alreadyExists->id, $updateData);
                $this->session->set_flashdata('success', 'BLDC loss data updated successfully.');
            } else {
                $updateData['created_at'] = CURRENT_DATETIME;
                $this->SitefunctionIot->insertData("downtime_losses_reason", $updateData);
                $this->session->set_flashdata('success', 'BLDC loss data updated successfully.');
            }

            $filter_fromdate = $this->bldcPostedDate($this->input->post('filter_fromdate'));
            $filter_todate = $this->bldcPostedDate($this->input->post('filter_todate'));
            $filter_line_id = $this->bldcPostedLine($this->input->post('filter_line_id'));
            $filter_shift = $this->bldcPostedShift($this->input->post('filter_shift'));

            $redirect_url = 'admin/bldc/loss/production/report';
            $params = [];
            if ($filter_fromdate !== '') {
                $params['fromdate'] = date('d-m-Y', strtotime($filter_fromdate));
            }
            if ($filter_todate !== '') {
                $params['todate'] = date('d-m-Y', strtotime($filter_todate));
            }
            if ($filter_line_id !== '') {
                $params['line_id'] = $filter_line_id;
            }
            if ($filter_shift !== '') {
                $params['shift'] = $filter_shift;
            }

            if (!empty($params)) {
                $redirect_url .= '?' . http_build_query($params);
            }
            redirect($redirect_url);
        }

        private function bldcPostedDate($value){
            $value = trim((string) $value);
            if ($value === '') {
                return '';
            }
            $timestamp = strtotime($value);
            if ($timestamp === false) {
                return '';
            }
            return date('Y-m-d', $timestamp);
        }

        private function bldcPostedLine($value){
            $value = trim((string) $value);
            $allowed = [
                'Assembly Line 1',
                'Assembly Line 2',
                'BLDC Assembly Line 1',
                'BLDC Assembly Line 2',
                'PSC_Assembly_Line_1',
                'PSC_Assembly_Line_2'
            ];
            return in_array($value, $allowed, true) ? $value : '';
        }

        private function bldcPostedShift($value){
            $value = strtoupper(trim((string) $value));
            if ($value === 'A' || $value === 'B') {
                return $value;
            }
            if ($value === 'SHIFT-A' || $value === 'SHIFT A') {
                return 'A';
            }
            if ($value === 'SHIFT-B' || $value === 'SHIFT B') {
                return 'B';
            }
            return '';
        }
        // end
    }
?>