<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * 
 */
class IOTReportController extends CI_Controller
{
	function __construct()
	{
		// code...
		parent::__construct();
		

		if (!isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
            redirect("login",'refresh');
            die();
        }
        $this->load->model('IOTModel');
        $this->load->model('LocationModel');
        $this->load->model("ModuleModel");
        $this->load->model('ComputerVisionModel');
        $this->load->model('IOTReportModel');
        $this->user_id = $this->session->userdata("is_user_logged_in") ['USER_ID'];
        $this->module_id = $this->session->userdata("is_user_logged_in") ['module_id'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
        $this->company_id = $this->session->userdata('company_data') ['company_id'];
        $this->data = array();
        if(empty($this->module_id)){
            $this->module_id = $this->input->get('module_id');
        }
        // error_reporting(E_ALL);
		// ini_set('display_errors', '1');
	}
	public function IOTReportList(){

		$table_name = "plc_floattable_119";

		//$this->data['location_list'] = $this->IOTModel->getLocationList($this->company_id);
		$this->data['location_list'] = $this->ModuleModel->getModuleResourceList($this->module_id,$this->company_id);
		$location_id = !empty($this->data['location_list']) ? $this->data['location_list'][0]->location_id : 0;
		if($location_id > 0){
			$table_name = "plc_floattable_".$location_id."_dashboard";
		}
		if(!empty($table_name) && $table_name != ''){

			$array_arg = array("table_name"=>$table_name);
			$this->data['header'] = $this->IOTModel->fieldList($table_name);
			$this->data['datalist'] = $this->IOTModel->dataList($array_arg);
		}else{
			$this->data['header'] = array();
			$this->data['datalist'] = array();
		}

		$this->load->view('alarm/iot_report/iot_report_list',$this->data);
	}
	
	public function IOTPerformanceReportList(){
		$table_name = "";
		$tag_status_check = false;
		//$this->data['location_list'] = $this->IOTModel->getLocationList($this->company_id);
		$this->data['location_list'] = $this->ModuleModel->getModuleResourceListNew($this->module_id);
		$location_id = !empty($this->data['location_list']) ? $this->data['location_list'][0]->location_id : 0;
		if($location_id > 0){
			$table_name = "plc_floattable_".$location_id."_dashboard";
		}

		$this->data['tag_list'] = $this->ComputerVisionModel->resourceTagParameterTableDataNew(array('resource_id'=>$location_id, 'parameter'=>'counter'));
		// echo "<pre>";print_r($this->data['tag_list']);exit();
		$selTag_id = !empty($this->data['tag_list']) ? $this->data['tag_list'][0]->tag_id : 0;

		if(!empty($table_name) && $table_name != ''){
			$headerList = array();
			$selectArr = array();
			$todate = date("Y-m-d");
        	$fromdate = date("Y-m-d"); //date("Y-m-d", strtotime("-7 day"));
			$array_arg = array("table_name"=>$table_name,"fromdate"=>$fromdate, "todate"=>$todate);
			
			if(isset($todate) && $todate != ''){
				$toDate = date("Y-m-d").' 23:00:00';
				$todate = date("Y-m-d",strtotime($toDate));
				if($report_type == 'counter') {
					$endHour = date("H",strtotime($toDate));	
				}
			}
			if(isset($fromdate) && $fromdate != ''){
				$fromDate = date("Y-m-d").' 00:00:00';
				$fromdate = date("Y-m-d",strtotime($fromDate));
				if($report_type == 'counter') {
					$startHour = date("H",strtotime($fromDate));	
				}
			}
			$array_arg['startHour'] = $startHour;
			$array_arg['endHour'] = $endHour;

			$fieldsList = $this->IOTModel->fieldList($table_name);
			if(!empty($fieldsList)) {
				foreach ($fieldsList as $key => $row) {
					if($row == 'id' OR $row == 'created_at' OR $row == 'shift' OR $row == 'limit_tag' OR $row == 'limit_value' OR $row == 'total_count' OR $row == 'Target' OR $row == 'remark'){
						// $headerList[] = $row;
					}else{
						$last_str = substr($row,-4);
						$first_str = substr($row,0,3);
						if($last_str == '_max' or $last_str == '_min' or $last_str == '_avg'){
							$field_name = "";
							$tag_id_str = substr($row, 0, -4);
							if(in_array($tag_id_str,array('tag'.$selTag_id))) {
								$tag_id = substr($tag_id_str,3);
								$ank_tags = $this->IOTModel->getTags("ank_tags","tag_id",$tag_id,'counter');
								if(!empty($ank_tags)){
									$field_name = !empty($ank_tags) && $ank_tags->tag_type != '' ? $ank_tags->tag_type : $row;
									$tag_status_check = true;
								}else{
									$field_name = $row;
									$tag_status_check = false;
								}
							}
							$headerList[] = $field_name;
						}else {
							if($first_str == 'tag'){
								$field_name = "";
								if(in_array($row,array('tag'.$selTag_id))) {
									$tag_id = substr($row,3);
									$ank_tags = $this->IOTModel->getTags("ank_tags","tag_id",$tag_id,'counter');
									if(!empty($ank_tags)){
										$tag_status_check = true;
										$field_name = !empty($ank_tags) && $ank_tags->tag_type != '' ? $ank_tags->tag_type : $row;
										$selectArr[] = 'tag'.$tag_id;
									}else{
										$field_name = $row;
										$tag_status_check = false;
									}
								}
								$headerList[] = $field_name;
							}else{
								$headerList[] = $row;
							}
						}
					}
				}
				
			}

			if($tag_status_check != '' && $tag_status_check != false){
				$this->data['header'] = $fieldsList;
				$array_arg['selected'] = $selectArr;
				$this->data['datalist'] = $this->IOTModel->dataList($array_arg);
				$this->data['table_header'] = $headerList;
			}
			// echo "<pre>";print_r($this->data['datalist']);exit();
		}else{
			$this->data['header'] = array();
			$this->data['datalist'] = array();
		}
		$this->data['todate'] = date('m/d/Y');
		$this->data['module_label'] = 'IOT Performance Report';
		$this->load->view('alarm/iot_report/iot_report_list',$this->data);

	}
	public function IOTCustomReportList($report_id){
		if(!empty($report_id) && $report_id > 0){
			$todate = date("Y-m-d");
		    $fromdate = date("Y-m-d");
		    // $fromdate = date("Y-m-d", strtotime("-40 day"));
		    $filterValue = "";
			$this->data['report_list'] = $this->Sitefunction->getIdWiseData("tbl_module_report_list","id",$report_id);
			// echo "<pre>";print_r($this->data['report_list']);exit;
			if(!empty($this->data['report_list'])){
				$table_name = "";
				$tag_status_check = false;
				$this->data['resource_data'] = $this->Sitefunction->getIdWiseData("locations","location_id",$this->data['report_list']->resource_id);
				$location_id = !empty($this->data['report_list']) ? $this->data['report_list']->resource_id : 0;
				if($location_id > 0){
					$moduledata = $this->Sitefunction->getIdWiseData('modules','module_id',$this->module_id);
					if(!empty($moduledata) && $moduledata->row_table_reporting == '0'){
					    $table_name = "plc_floattable_".$location_id;
					}else{
					    $table_name = "plc_floattable_".$location_id."_countbool"; 
					}
					// $table_name = "plc_floattable_".$location_id;
				}
				$this->data['tag_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_module_report_tag_list","report_id",$report_id);
				// echo "<pre>";print_r($this->data['tag_list']);exit;
				$filter_tag_id = !empty($this->data['report_list']->tag_id) ? 'tag'.$this->data['report_list']->tag_id : 0;
				// $filterTagId = !empty($this->data['report_list']->tag_id) ? $this->data['report_list']->tag_id : 0;
				// $this->data['tagFilter_data'] = $this->SitefunctionIot->get_data_by_id("ank_tags","tag_id",$filterTagId)[0] ?? "";
				// echo "<pre>";print_r($this->data['tagFilter_data']);exit;
				$this->data['filter_data'] = $this->IOTModel->getLastDataList($table_name,$filter_tag_id,"","");
				// echo $this->db->last_query();exit();
				if(!empty($this->data['filter_data']) && $this->data['filter_data'] != false){
					$filterValue = $this->data['filter_data'][0]->filter_val;
					$this->data['selected_val'] = $filterValue;
				}
				$this->data['filter_tag_id'] = $filter_tag_id;
				// echo "<pre>";print_r($this->data['selected_val']);exit();
				$plc_address = array();
				$headerList = array("Date","Time");
				$keyArray = array("created_at","created_at");
				foreach ($this->data['tag_list'] as $key => $row) {
					$keyId = "";
					$keyId = "tag".$row->tag_id;
					if($this->data['report_list']->plc_address == '1'){
						$tag_data = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$row->tag_id);
						if(!empty($tag_data) && $tag_data->plc_address != ''){
							$plc_address[$keyId] = $tag_data->plc_address;
						}
					}
					$headerList[] = $row->tag_name;
					$keyArray[] = $keyId;
				}
				$this->data['dataArray'] = $this->IOTModel->getShiftWiseData($table_name,$keyArray,$fromdate,$todate,$filter_tag_id,$filterValue);
				// echo $this->db->last_query();
				// echo "<pre>";print_r($this->data['dataArray']);exit;
				$this->data['headerList'] = $headerList;
				$this->data['keyArray'] = $keyArray;
				$this->data['plc_address'] = $plc_address;
				$this->data['report_id'] = $report_id;
				$this->data['module_label'] = $this->data['report_list']->report_name;
			}
		}
		$this->load->view('alarm/custom_report/custom_report_list',$this->data);
	}
	public function filterCustomReport(){
		// echo "<pre>";print_r($this->input->get());exit();
		$report_id = $this->input->get("report_id");
		$fromdate = $this->input->get("fromdate");
		$todate = $this->input->get("todate");
		$filter_value = $this->input->get("filter_value");
		$filterValue = "";
		// echo $report_id;exit();
		if(!empty($report_id) && $report_id > 0){
			$fromdate = date("Y-m-d", strtotime($fromdate));
			$todate = date("Y-m-d", strtotime($todate));
			$this->data['report_list'] = $this->Sitefunction->getIdWiseData("tbl_module_report_list","id",$report_id);

			if(!empty($this->data['report_list'])){
				$table_name = "";
				$tag_status_check = false;
				$this->data['resource_data'] = $this->Sitefunction->getIdWiseData("locations","location_id",$this->data['report_list']->resource_id);
				$location_id = !empty($this->data['report_list']) ? $this->data['report_list']->resource_id : 0;
				if($location_id > 0){
					// $table_name = "plc_floattable_".$location_id."_dashboard";
					$table_name = "plc_floattable_".$location_id;
				}
				$this->data['tag_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_module_report_tag_list","report_id",$report_id);
				$filter_tag_id = !empty($this->data['report_list']->tag_id) ? 'tag'.$this->data['report_list']->tag_id : 0;
				$this->data['filter_data'] = $this->IOTModel->getLastDataList($table_name,$filter_tag_id,$fromdate,$todate);
				if(!empty($this->data['filter_data']) && $this->data['filter_data'] != false){
					$filterValue = !empty($filter_value) ? $filter_value : $this->data['filter_data'][0]->filter_val;
					$this->data['selected_val'] = $filterValue;
				}
				$plc_address = array();
				$headerList = array("Date","Time");
				$keyArray = array("created_at","created_at");
				foreach ($this->data['tag_list'] as $key => $row) {
					$keyId = "";
					$keyId = "tag".$row->tag_id;
					// $tagdta = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$row->tag_id);
					// if(!empty($tagdta) && $tagdta->parameter_name == 'analog'){
					// 	$keyId = "tag".$row->tag_id."_avg";
					// }else if(!empty($tagdta) && $tagdta->parameter_name == 'counter'){
					// 	$keyId = "tag".$row->tag_id;
					// }
					if($this->data['report_list']->plc_address == '1'){
						$tag_data = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$row->tag_id);
						if(!empty($tag_data) && $tag_data->plc_address != ''){
							$plc_address[$keyId] = $tag_data->plc_address;
						}
					}
					$headerList[] = $row->tag_name;
					$keyArray[] = $keyId;
				}
				echo $filterValue;exit;
				$this->data['dataArray'] = $this->IOTModel->getShiftWiseData($table_name,$keyArray,$fromdate,$todate,$filter_tag_id,$filterValue);
				// echo $this->db->last_query();
				// echo "<pre>";print_r($this->data['dataArray']);exit();
				$this->data['headerList'] = $headerList;
				$this->data['keyArray'] = $keyArray;
				$this->data['plc_address'] = $plc_address;
			}
		}
		$this->load->view('alarm/custom_report/custom_report_list_filter',$this->data);
	}
	public function IOTSPCReportList(){
		$headerColArray = array();
		$table_name = "";
		$tag_status_check = false;
		//$this->data['location_list'] = $this->IOTModel->getLocationList($this->company_id);
		$this->data['location_list'] = $this->ModuleModel->getModuleResourceListNew($this->module_id);
		$location_id = !empty($this->data['location_list']) ? $this->data['location_list'][0]->location_id : 0;
		if($location_id > 0){
			$table_name = "plc_floattable_".$location_id."_dashboard";
		}

		$this->data['tag_list'] = $this->ComputerVisionModel->resourceTagParameterTableDataNew(array('resource_id'=>$location_id, 'parameter'=>'analog'));
		$selTag_id = !empty($this->data['tag_list']) ? $this->data['tag_list'][0]->tag_id : 0;

		if(!empty($table_name) && $table_name != ''){
			$headerList = array();
			$todate = date("Y-m-d");
        	$fromdate = date("Y-m-d");	//date("Y-m-d", strtotime("-7 day"));
			$array_arg = array("table_name"=>$table_name,"fromdate"=>$fromdate, "todate"=>$todate);
			$fieldsList = $this->IOTModel->fieldList($table_name);
			if(!empty($fieldsList)) {
				foreach ($fieldsList as $key => $row) {
					if($row == 'id' OR $row == 'created_at' OR $row == 'shift' OR $row == 'limit_tag' OR $row == 'limit_value' OR $row == 'limit_count' OR $row == 'total_count' OR $row == 'Target' OR $row == 'remark'){
					}else{
						$last_str = substr($row,-4);
						$first_str = substr($row,0,3);
						if($last_str == '_max' or $last_str == '_min' or $last_str == '_avg'){
							$field_name = "";
							$tag_id_str = substr($row, 0, -4);
							if(in_array($tag_id_str,array('tag'.$selTag_id))) {
								$tag_id = substr($tag_id_str,3);
								$ank_tags = $this->IOTModel->getTags("ank_tags","tag_id",$tag_id,"analog");
								if(!empty($ank_tags)){
									$field_name = !empty($ank_tags) && $ank_tags->tag_type != '' ? $ank_tags->tag_type : '';
									$tag_status_check = true;
									$headerColArray[] = $row;
									$headerList[] = $field_name.$last_str;
								}else{
									// $field_name = $row;
									// $tag_status_check = false;
								}
							}
							
						}else {
							if($first_str == 'tag'){
								if(in_array($row,array('tag'.$selTag_id))) {
									$field_name = "";
									$tag_id = substr($row,3);
									$ank_tags = $this->IOTModel->getTags("ank_tags","tag_id",$tag_id,"analog");
									if(!empty($ank_tags)){
										$tag_status_check = true;
										$field_name = !empty($ank_tags) && $ank_tags->tag_type != '' ? $ank_tags->tag_type : $row;
										$headerColArray[] = $row;
										$headerList[] = $field_name;
									}else{
										// $field_name = $row;
										// $tag_status_check = false;
									}
								}
							}else{
								$headerList[] = $row;
								$headerColArray[] = $row;
							}
						}
					}
				}
			}
			if($tag_status_check != '' && $tag_status_check != false){
				$this->data['header'] = $headerColArray;
				$this->data['table_header'] = $headerList;
				// echo "<pre>";print_r($headerList);exit();
				$this->data['datalist'] = $this->IOTModel->dataList($array_arg);

			}
		}else{
			$this->data['header'] = array();
			$this->data['datalist'] = array();
		}
		$this->data['todate'] = date('m/d/Y');
		$this->data['module_label'] = 'IOT SPC Report';
		$this->data['report_type'] = 'analog';
		$this->load->view('alarm/iot_report/iot_report_list',$this->data);
	}
	public function IOTReportFilter()
	{
		$headerColArray = array();
		$report_type = $this->input->get('report_type');
		$fromdate = $this->input->get("fromdate");
		$todate = $this->input->get("todate");
		$location_id = $this->input->get("resource_id");
		$selTag_id = $this->input->get("tag_id");
		$is_limit = $this->input->get("is_limit");
		$report_type = (!empty($report_type) ? $report_type : 'counter');
		if(isset($todate) && $todate != ''){
			$toDate = $todate.':00:00';
			$todate = date("Y-m-d",strtotime($toDate));
			if($report_type == 'counter') {
				$endHour = date("H",strtotime($toDate));	
			}
		}
		if(isset($fromdate) && $fromdate != ''){
			$fromDate = $fromdate.':00:00';
			$fromdate = date("Y-m-d",strtotime($fromDate));
			if($report_type == 'counter') {
				$startHour = date("H",strtotime($fromDate));	
			}
		}
		if($location_id > 0){
			$table_name = "plc_floattable_".$location_id."_dashboard";;
		}
		if(!empty($table_name) && $table_name != ''){
			$headerList = array();
			$selectArr = array();
			$tag_status_check = false;
			$array_arg = array("table_name"=>$table_name,"fromdate"=>$fromdate, "todate"=>$todate, "parameter_name"=>$report_type);
			if($report_type == 'counter') {
				$array_arg['startHour'] = $startHour;
				$array_arg['endHour'] = $endHour;
			}
			$fieldsList = $this->IOTModel->fieldList($table_name);

			if(!empty($fieldsList)) {
				foreach ($fieldsList as $key => $row) {
					if($row == 'id' OR $row == 'created_at' OR $row == 'shift' OR $row == 'limit_tag' OR $row == 'limit_value' OR $row == 'Target' OR $row == 'total_count' OR $row == 'remark'){
						//$selectArr[] = $row;
					}else{
						$cond = ($row == 'limit_count' && $report_type == 'analog') ? false : true;
						if($cond) {
							$last_str = substr($row,-4);
							$first_str = substr($row,0,3);
							if($last_str == '_max' or $last_str == '_min' or $last_str == '_avg'){
								$field_name = "";
								$tag_id_str = substr($row, 0, -4);
								if(is_array($selTag_id) && in_array($tag_id_str,$selTag_id)) {
									$tag_id = substr($tag_id_str,3);
									$ank_tags = $this->IOTModel->getTags("ank_tags","tag_id",$tag_id,$report_type);
									if(!empty($ank_tags)){
										$field_name = !empty($ank_tags) && $ank_tags->tag_type != '' ? $ank_tags->tag_type : $row;
										$tag_status_check = true;
										$headerColArray[] = $row;
										if($report_type == 'analog'){
											$headerList[] = $field_name.$last_str;
										}else{
											$headerList[] = $field_name;
										}
									}else{
									}
								}
								
							}else {
								if($first_str == 'tag'){
									if(is_array($selTag_id) &&  in_array($row,$selTag_id)) {
										$field_name = "";
										$tag_id = substr($row,3);
										$ank_tags = $this->IOTModel->getTags("ank_tags","tag_id",$tag_id,$report_type);
										if(!empty($ank_tags)){
											$tag_status_check = true;
											$field_name = !empty($ank_tags) && $ank_tags->tag_type != '' ? $ank_tags->tag_type : $row;
											$headerColArray[] = $row;
											$headerList[] = $field_name;
											$selectArr[] = 'tag'.$tag_id;
										}else{

										}
									}
								}else{
									$headerList[] = $row;
									$headerColArray[] = $row;
								}
							}
						}
					}

				}
				
			}
			if($tag_status_check != '' && $tag_status_check != false){
				if($is_limit == 0) {
					if (($hkey = array_search("limit_count", $headerList)) !== false) {
					    unset($headerList[$hkey]);
					}

					if (($ckey = array_search("limit_count", $headerColArray)) !== false) {
					    unset($headerColArray[$ckey]);
					}
				}

				$this->data['header'] = $headerColArray;
				$this->data['table_header'] = $headerList;
				$this->data['report_type'] = $report_type;
				$array_arg['selected'] = $selectArr;
				$this->data['datalist'] = $this->IOTModel->dataList($array_arg);
				// echo "<pre>";print_r($this->data['datalist']);exit();

			}
		}else{
			$this->data['header'] = array();
			$this->data['datalist'] = array();
		}
		
		$this->load->view('alarm/iot_report/iot_report_list_filter',$this->data);
	}
	public function consumptionReport(){

		$this->data['shift'] = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id);
		$this->load->view('alarm/iot_report/consumption/report_data',$this->data);
	}
	public function consumptionReportFilter(){

		$fromdate = $this->input->get('fromdate');
		$todate = $this->input->get('todate');
		$shift_id = $this->input->get('shift_id');
		$shift_Adata = $this->Sitefunction->getIdWiseData("tbl_shift","shift_id",2);
		$shift_Bdata = $this->Sitefunction->getIdWiseData("tbl_shift","shift_id",4);

		$start_time = !empty($shift_Adata) ? $shift_Adata->start_time : '';
		$end_time = !empty($shift_Bdata) ? $shift_Bdata->end_time : '';
		if(!empty($fromdate) && !empty($todate)){
			$fromdate = date('Y-m-d',strtotime($fromdate));
			$todate = date('Y-m-d',strtotime(' +1 day ',strtotime($todate)));
		}else{
			$fromdate = date("Y-m-d", strtotime("-15 day"));
			$todate = date('Y-m-d');
		}
		$header_list = $this->db->query("SELECT * FROM ank_tags where tag_id in(1992,1993,1892,1893) order by tag_id asc");
		$this->data['header_list'] = $header_list->num_rows() > 0 ? $header_list->result() : false;
		$this->data['result'] = $this->IOTModel->cosumptionDataList($fromdate,$todate,$start_time,$end_time); 
		$this->load->view('alarm/iot_report/consumption/report_data_filter',$this->data);
	}

	public function editRemarkDashboard() {
		$id = $this->input->get("id");
        $value = $this->input->get("value");
        $resource_id = $this->input->get("resource_id");
        $tbl_name = 'plc_floattable_'.$resource_id;
 
        $this->db->query("UPDATE ".$tbl_name."_dashboard SET remark = '".$value."' WHERE id = ".$id);
	}

	public function IOTSPCMultipleReportList(){
		// error_reporting(E_ALL);
		// ini_set('display_errors', '1');
		$headerColArray = array();
		$table_name = "";
		$tag_status_check = false;
		// $pageWasRefreshed = isset($_SERVER['HTTP_CACHE_CONTROL']) && $_SERVER['HTTP_CACHE_CONTROL'] === 'max-age=0';
		// if($pageWasRefreshed ) {
		// }else{
			$this->data['search_data'] = $this->IOTModel->getUserFilterHistory($this->user_id,$this->company_id,$this->module_id,"analog");
			if(!empty($this->data['search_data']) && $this->data['search_data']->resources_ids != ''){
				$searchids = explode(",", $this->data['search_data']->resources_ids);
				$this->data['dataTagList'] = $this->IOTModel->getAnkTagListResourcesWise($searchids,"analog");
				// echo "<pre>";print_r($this->data['dataTagList']);exit;
			}
		// }
			// echo "<pre>";print_r($this->data['search_data']);exit;
		$this->data['location_list'] = $this->ModuleModel->getModuleResourceListNew($this->module_id);
		$location_id = !empty($this->data['location_list']) ? $this->data['location_list'][0]->location_id : 0;
		if($location_id > 0){
			$table_name = "plc_floattable_".$location_id."_dashboard";
		}
		// $this->data['tag_list'] = $this->ComputerVisionModel->resourceTagParameterTableData(array('resource_id'=>$location_id, 'parameter'=>'analog'));

		$this->data['tag_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,'tag_id,tag_type',array("parameter_name"=>"analog","deleted_at"=>"0000-00-00 00:00:00"));
		$selTag_id = !empty($this->data['tag_list']) ? $this->data['tag_list'][0]->tag_id : 0;

		if(!empty($table_name) && $table_name != ''){
			$headerList = array();
			$todate = date("Y-m-d");
        	$fromdate = date("Y-m-d");	//date("Y-m-d", strtotime("-7 day"));
			$array_arg = array("table_name"=>$table_name,"fromdate"=>$fromdate, "todate"=>$todate);
			$fieldsList = $this->IOTModel->fieldList($table_name);
			if(!empty($fieldsList)) {
				foreach ($fieldsList as $key => $row) {
					if($row == 'id' OR $row == 'created_at' OR $row == 'shift' OR $row == 'limit_tag' OR $row == 'limit_value' OR $row == 'limit_count' OR $row == 'total_count' OR $row == 'Target' OR $row == 'remark'){
					}else{
						$last_str = substr($row,-4);
						$first_str = substr($row,0,3);
						if($last_str == '_max' or $last_str == '_min' or $last_str == '_avg'){
							$field_name = "";
							$tag_id_str = substr($row, 0, -4);
							if(in_array($tag_id_str,array('tag'.$selTag_id))) {
								$tag_id = substr($tag_id_str,3);
								$ank_tags = $this->IOTModel->getTags("ank_tags","tag_id",$tag_id,"analog");
								if(!empty($ank_tags)){
									$field_name = !empty($ank_tags) && $ank_tags->tag_type != '' ? $ank_tags->tag_type : '';
									$tag_status_check = true;
									$headerColArray[] = $row;
									$headerList[] = $field_name.$last_str;
								}else{
									// $field_name = $row;
									// $tag_status_check = false;
								}
							}
							
						}else {
							if($first_str == 'tag'){
								if(in_array($row,array('tag'.$selTag_id))) {
									$field_name = "";
									$tag_id = substr($row,3);
									$ank_tags = $this->IOTModel->getTags("ank_tags","tag_id",$tag_id,"analog");
									if(!empty($ank_tags)){
										$tag_status_check = true;
										$field_name = !empty($ank_tags) && $ank_tags->tag_type != '' ? $ank_tags->tag_type : $row;
										$headerColArray[] = $row;
										$headerList[] = $field_name;
									}else{
										// $field_name = $row;
										// $tag_status_check = false;
									}
								}
							}else{
								$headerList[] = $row;
								$headerColArray[] = $row;
							}
						}
					}
				}
			}
			if($tag_status_check != '' && $tag_status_check != false){
				$this->data['header'] = $headerColArray;
				$this->data['table_header'] = $headerList;
				// echo "<pre>";print_r($headerList);exit();
				$this->data['datalist'] = $this->IOTModel->dataList($array_arg);

			}
		}else{
			$this->data['header'] = array();
			$this->data['datalist'] = array();
		}
		// echo "<pre>";print_r($this->data['dataTagList'] );exit;
		$this->data['todate'] = date('m/d/Y');
		$this->data['fromdate'] = date('m/d/Y');
		$this->data['module_label'] = 'IOT SPC Report';
		$this->data['report_type'] = 'analog';
		$this->load->view('alarm/iot_report/spc_report_multiple',$this->data);
	}
	public function IOTSPCMultipleReportFilter()
	{
		$headerColArray = array();
		$fromdate = $this->input->get("fromdate");
		$todate = $this->input->get("todate");
		$locationIds = $this->input->get("resource_id");
		$selTag_id = $this->input->get("tag_id");
		$report_type = "analog";
		$reportDataList = array();
		if(!empty($locationIds) && !empty($selTag_id)){
			if(isset($todate) && $todate != ''){
				$toDate = $todate.':00:00';
				$todate = date("Y-m-d",strtotime($toDate));
			}
			if(isset($fromdate) && $fromdate != ''){
				$fromDate = $fromdate.':00:00';
				$fromdate = date("Y-m-d",strtotime($fromDate));
			}
			$checkUserHistoryList = $this->IOTModel->getUserFilterHistory($this->user_id,$this->company_id,$this->module_id,"analog");
			$historyDataArray = array(
				"user_id"=>$this->user_id,
				"company_id"=>$this->company_id,
				"module_id"=>$this->module_id,
				"resources_ids"=>!empty($locationIds) ? implode(",",$locationIds) : '',
				"tag_ids"=>!empty($selTag_id) ? implode(",",$selTag_id) : '',
				"report_type" => "analog",
				"formdate" => date('Y-m-d',strtotime($fromdate)),
				"todate" => date('Y-m-d',strtotime($todate)),
				"updated_at" => CURRENT_DATETIME,
			);
			if(!empty($checkUserHistoryList) && $checkUserHistoryList != false){
				$this->Sitefunction->updateData("tbl_multiple_resource_filter_log","id",$checkUserHistoryList->id,$historyDataArray);
			}else{
				$historyDataArray['created_at'] = CURRENT_DATETIME;
				$this->Sitefunction->insertData("tbl_multiple_resource_filter_log",$historyDataArray);
			}
			$headerList = array('shift_date'=>'Date','shift_hour'=>'Hours');
			$headerColArray = array("shift_date","shift_hour");
			$j = 1;
			$s = 1;
			$select_array = "";
			$from_array = "";
			$join_array = "";
			$where_condition = "";
			// $todate = date('Y-m-d',strtotime('2021-11-02'));
			// $fromdate = date('Y-m-d',strtotime('2021-11-01'));
			foreach ($locationIds as $lkey => $l_row) 
			{
				$locaitonName = $this->Sitefunction->getIdWiseData("locations","location_id",$l_row);
				$loaction_name = !empty($locaitonName) ? $locaitonName->location_name : ''; 
				$location_id = $l_row;
				if($location_id > 0){
					$table_name = "plc_floattable_".$location_id."_dashboard";
				}
				if(!empty($table_name) && $table_name != ''){
					$fieldsList = $this->IOTModel->fieldList($table_name);
					$selectedColName = "";
					if(!empty($fieldsList)) {
						foreach ($fieldsList as $key => $row) 
						{
							$last_str = substr($row,-4);
							$first_str = substr($row,0,3);
							if($last_str == '_avg')
							{
								$tag_id_str = substr($row, 0, -4);
								if(is_array($selTag_id) && in_array($tag_id_str,$selTag_id)) 
								{
									$tag_id = substr($tag_id_str,3);
									$ank_tags = $this->IOTModel->getTags("ank_tags","tag_id",$tag_id,$report_type);
									if(!empty($ank_tags)){
										$field_name = !empty($ank_tags) && $ank_tags->tag_type != '' ? $loaction_name.' / '.$ank_tags->tag_type : $row;
										$headerColArray[] = $row;
										$headerList[$row] = $field_name;
										if($j == 1){
											$selectedColName .= "t".$j.".".$row.",";
										}else{
											$selectedColName .= ",t".$j.".".$row;
										}
									}
								}
							}
						}
					}
					if($j == 1){
						$select_array .= "SELECT ".$selectedColName."t".$j.".shift_date,t".$j.".shift_hour ";
						$from_array .= " FROM ".$table_name." as t".$j." ";
						$where_condition .= " WHERE DATE(t".$j.".shift_date) BETWEEN '".$fromdate."' AND '".$todate."' order by t".$j.".id DESC ";
					}else{
						$select_array .= $selectedColName;
						$join_array .= " JOIN ".$table_name." as t".$j." ON (t".$s.".shift_date = t".$j.".shift_date and t".$s.".shift_hour = t".$j.".shift_hour) ";
					}
					
					// $array_arg = array("table_name"=>$table_name,"fromdate"=>$fromdate, "todate"=>$todate, "parameter_name"=>"analog","select_array"=>$headerColArray);
				}
				// $data_array = $this->IOTModel->dataListNew($array_arg);
				// $reportDataList[$lkey]['data_array'] = $data_array;
				// $reportDataList[$lkey]['headerList'] = $headerList;
				// $reportDataList[$lkey]['headerColArray'] = $headerColArray;
				$j++;
			}
			$sqlquery = $select_array.$from_array.$join_array.$where_condition;
			$res = $this->db->query($sqlquery);
			if($res->num_rows() > 0){
				$data_array = $res->result_array();
			}else{
				$data_array = array();
			}
			$this->data['headerList'] = $headerList;
			$this->data['headerKey'] = $headerColArray;
			$this->data['data_array'] = $data_array;
			// echo "<pre>";print_r($this->data['data_array']);exit();
			// $this->data['reportDataList'] = $reportDataList;
		}
		
		$this->load->view('alarm/iot_report/spc_report_multiple_filter',$this->data);
	}
	public function getTagListResourceWiseMultiple(){
		$resource_id = $this->input->get("resource_id");
		$report_type = $this->input->get("report_type");
		if(!empty($resource_id)){
			// $resourceList = $this->Sitefunction->getIdWiseData("locations","location_id",$resource_id);
			$dataList = $this->IOTModel->getAnkTagListResourcesWise($resource_id,$report_type);
			// echo "<pre>";print_r($dataList);exit();
			echo json_encode($dataList);
		}
		exit;
	}
	public function IOTPerformanceMultipleReportList(){
		$this->data['location_list'] = $this->ModuleModel->getModuleResourceListNew($this->module_id);
		$location_id = !empty($this->data['location_list']) ? $this->data['location_list'][0]->location_id : 0;
		if($location_id > 0){
			$table_name = "plc_floattable_".$location_id."_dashboard";
		}
		// $pageWasRefreshed = isset($_SERVER['HTTP_CACHE_CONTROL']) && $_SERVER['HTTP_CACHE_CONTROL'] === 'max-age=0';
		// if($pageWasRefreshed ) {
		// }else{
			$this->data['search_data'] = $this->IOTModel->getUserFilterHistory($this->user_id,$this->company_id,$this->module_id,"counter");
			if(!empty($this->data['search_data']) && $this->data['search_data']->resources_ids != ''){
				$searchids = explode(",", $this->data['search_data']->resources_ids);
				$this->data['dataTagList'] = $this->IOTModel->getAnkTagListResourcesWise($searchids,"counter");
				// echo "<pre>";print_r($this->data['search_data']);exit;
			}
		// }
		// $this->data['tag_list'] = $this->ComputerVisionModel->resourceTagParameterTableData(array('resource_id'=>$location_id, 'parameter'=>'counter'));

		$this->data['tag_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"*",array("parameter_name"=>"counter","deleted_at"=>"0000-00-00 00:00:00"));


		$this->data['todate'] = date('m/d/Y');
		$this->data['module_label'] = 'IOT SPC Report';
		$this->data['report_type'] = 'analog';
		$this->load->view('alarm/iot_report/performance_report_multiple',$this->data);
	}
	public function IOTPerformanceMultipleReportFilter()
	{
		$headerColArray = array();
		$fromdate = $this->input->get("fromdate");
		$todate = $this->input->get("todate");
		$locationIds = $this->input->get("resource_id");
		$selTag_id = $this->input->get("tag_id");
		$filter_type = $this->input->get("filter_type");
		$report_type = "counter";
		$reportDataList = array();
		if(!empty($locationIds) && !empty($selTag_id)){
			if(isset($todate) && $todate != ''){
				$toDate = $todate.':00:00';
				$todate = date("Y-m-d",strtotime($toDate));
			}else{
				$todate = date('Y-m-d');
			}
			if(isset($fromdate) && $fromdate != ''){
				$fromDate = $fromdate.':00:00';
				$fromdate = date("Y-m-d",strtotime($fromDate));
			}else{
				$fromdate = date('Y-m-01');
			}
			$checkUserHistoryList = $this->IOTModel->getUserFilterHistory($this->user_id,$this->company_id,$this->module_id,"counter");
			$historyDataArray = array(
				"user_id"=>$this->user_id,
				"company_id"=>$this->company_id,
				"module_id"=>$this->module_id,
				"resources_ids"=>!empty($locationIds) ? implode(",",$locationIds) : '',
				"tag_ids"=>!empty($selTag_id) ? implode(",",$selTag_id) : '',
				"report_type" => "counter",
				"formdate" => date('Y-m-d',strtotime($fromdate)),
				"todate" => date('Y-m-d',strtotime($todate)),
				"updated_at" => CURRENT_DATETIME,
			);
			if(!empty($checkUserHistoryList) && $checkUserHistoryList != false){
				$this->Sitefunction->updateData("tbl_multiple_resource_filter_log","id",$checkUserHistoryList->id,$historyDataArray);
			}else{
				$historyDataArray['created_at'] = CURRENT_DATETIME;
				$this->Sitefunction->insertData("tbl_multiple_resource_filter_log",$historyDataArray);
			}
			$headerList = array('shift_date'=>'Date');
			$headerColArray = array("shift_date");
			$group_by = "";
			if($filter_type == 'hourly'){
				$headerList['shift_hour'] = "Hours";
				$headerColArray[] = "shift_hour";
			}else{
				$group_by = "GROUP BY DATE(t1.shift_date)";
			}
			$j = 1;
			$s = 1;
			$select_array = "";
			$from_array = "";
			$join_array = "";
			$where_condition = "";
			foreach ($locationIds as $lkey => $l_row) 
			{
				$locaitonName = $this->Sitefunction->getIdWiseData("locations","location_id",$l_row);
				$loaction_name = !empty($locaitonName) ? $locaitonName->location_name : ''; 
				$location_id = $l_row;
				if($location_id > 0){
					$table_name = "plc_floattable_".$location_id."_dashboard";
				}
				if(!empty($table_name) && $table_name != ''){
					$fieldsList = $this->IOTModel->fieldList($table_name);
					$selectedColName = "";
					if(!empty($fieldsList)) {
						foreach ($fieldsList as $key => $row) 
						{
							$tag_id = substr($row,3);
							if(is_array($selTag_id) &&  in_array($row,$selTag_id)) 
							{
								$ank_tags = $this->IOTModel->getTags("ank_tags","tag_id",$tag_id,$report_type);
								if(!empty($ank_tags)){
									$field_name = !empty($ank_tags) && $ank_tags->tag_type != '' ? $loaction_name.' / '.$ank_tags->tag_type : $row;
									$headerColArray[] = $row;
									$headerList[$row] = $field_name;
									if($j == 1){
										if($filter_type == 'date'){
											$selectedColName .= "SUM(t".$j.".".$row.") AS ".$row.",";
										}else{
											$selectedColName .= "t".$j.".".$row.",";
										}
									}else{
										if($filter_type == 'date'){
											$selectedColName .= ",SUM(t".$j.".".$row.") AS ".$row;
										}else{
											$selectedColName .= ",t".$j.".".$row;
										}
									}
								}
							}
						}
					}
					if($j == 1){
						$select_array .= "SELECT ".$selectedColName."t".$j.".shift_date,t".$j.".shift_hour ";
						$from_array .= " FROM ".$table_name." as t".$j." ";
						$where_condition .= " WHERE DATE(t".$j.".shift_date) BETWEEN '".$fromdate."' AND '".$todate."' ".$group_by." order by t".$j.".id DESC ";
					}else{
						$select_array .= $selectedColName;
						$join_array .= " JOIN ".$table_name." as t".$j." ON (t".$s.".shift_date = t".$j.".shift_date and t".$s.".shift_hour = t".$j.".shift_hour) ";
					}
					
				}
				$j++;
			}
			$sqlquery = $select_array.$from_array.$join_array.$where_condition;
			// echo $sqlquery;exit();
			$res = $this->db->query($sqlquery);
			if($res->num_rows() > 0){
				$data_array = $res->result_array();
			}else{
				$data_array = array();
			}
			$this->data['headerList'] = $headerList;
			$this->data['headerKey'] = $headerColArray;
			$this->data['data_array'] = $data_array;
		}

		$this->data['filter_type'] = $filter_type;
		
		$this->load->view('alarm/iot_report/spc_report_multiple_filter',$this->data);
	}
	public function shiftDashboardReport()
	{
		$this->data['location_list'] = $this->ModuleModel->getModuleResourceListNew($this->module_id);
		$location_id = !empty($this->data['location_list']) ? $this->data['location_list'][0]->location_id : 0;
		$this->data['todate'] = date('m/d/Y');
		$this->data['module_label'] = 'Shift Dashboard';
		$this->data['module_data'] = $this->Sitefunction->getIdWiseData("modules","module_id",$this->module_id);
		$this->data['shift_data'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift","company_id",$this->company_id);
		$resourceList = $this->IOTModel->getModuleWiseResourceList($this->company_id,$this->module_id,"",array($location_id));
		$this->data['quarter_data'] = $this->Sitefunction->getIdWiseDataAllData("plc_floattable_table_list","resource_id",$location_id);
		$this->data['qut_list'] = $this->Sitefunction->IOTModel->getquaeterList($this->company_id);

		// echo "<pre>";print_r($this->data['qut_list']);exit();
		$this->load->view('alarm/iot_report/shift_report',$this->data);
	}
	public function filterShiftReport(){
		$resource_id = $this->input->get("resource_id");

		$fromdate = $this->input->get("fromdate");
		$todate = $this->input->get("todate");

		$quarter_table = $this->input->get("quarter_table");
		$quarter_year = $this->input->get("quarter_year");

		$shift_id = $this->input->get("shift_id");
		$this->data['shift_id'] = $shift_id;

		$this->data['resourceList'] = $this->IOTModel->getModuleWiseResourceList($this->company_id,$this->module_id,"",$resource_id);

		$this->data['quarter_table'] = $quarter_table;
		$this->data['quarter_year'] = $quarter_year;

		$this->data['fromdate'] = !empty($fromdate) ? date("Y-m-d",strtotime($fromdate)) : date("Y-m-d");
		$this->data['todate'] = !empty($todate) ? date("Y-m-d",strtotime($todate)) : date("Y-m-d");
		
		$this->load->view('alarm/iot_report/shift_report_filter',$this->data);
	}
	public function dashboardShift(){
		// echo 'hello ';exit;
		$this->data['moduleList'] = $this->IOTModel->getModuleWiseResourceList($this->company_id,"","module_id");
		// echo "<pre>";print_r($this->data['moduleList']);exit;
		$this->data['todate'] = date('m/d/Y');
		$this->data['module_label'] = 'Shift Dashboard';
		$this->data['shift_data'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift","company_id",$this->company_id);
		$this->data['quarter_data'] = $this->db->select("*")->from("plc_floattable_table_list")->where("company_id",$this->company_id)->where("deleted_at","0000-00-00 00:00:00")->where("table_type","row")->group_by("qtr_q")->get()->result();
		// echo $this->db->last_query();exit();
		// echo "<pre>";print_r($this->data['quarter_data']);exit();
		$this->load->view('alarm/shift/shift_dashboard_new',$this->data);
	}
	public function dashboardShiftFilter(){
		$shift_id = $this->input->get('shift_id');
		$formdate = $this->input->get('formdate');
		$quarter_value = $this->input->get('quarter_value');
		$quarter_year = $this->input->get('quarter_year');
		$this->data['shift_id'] = $shift_id;
		$this->data['formdate'] = $formdate;
		$this->data['shift_data'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift","company_id",$this->company_id);
		$this->data['quarter_year'] = $quarter_year;
		$this->data['quarter_value'] = $quarter_value;
		$this->data['moduleList'] = $this->IOTModel->getModuleWiseResourceList($this->company_id,"","module_id");
		$formdate_list = date('Y-m-d',strtotime($formdate));
		$this->data['shift_active'] = $this->IOTModel->getShiftTiming($this->company_id,$formdate_list);
		// echo "<pre>";print_r($this->data['shift_active']);exit;
		$this->load->view('alarm/shift/shift_dashboard_filter_new',$this->data);

	}
	public function hourlyRunningtimeReport()
	{
		$this->data['location_list'] = $this->ModuleModel->getMappedResources($this->module_id);
		// echo "<pre>";print_r($this->data);exit();
		$this->load->view('alarm/iot_report/hourly_report/hourly_time_report',$this->data);
	}
	public function hourlyRunningtimeFilter(){
		$fromdate = $this->input->get("fromdate");
		$this->data['location_list'] = $this->ModuleModel->getMappedResources($this->module_id);
		// echo "<pre>";print_r($this->data);exit();
		$this->data['todate'] = date('Y-m-d',strtotime($fromdate));
		$this->load->view('alarm/iot_report/hourly_report/hourly_time_report_filter',$this->data);
	}
	public function hourlyCycleReport()
	{
		$this->load->view('alarm/iot_report/hourly_report/hourly_cycle_report',$this->data);
	}
	public function hourlyCycleReportFilter(){
		$fromdate = $this->input->get("fromdate");
		$this->data['todate'] = date('Y-m-d',strtotime($fromdate));
		$this->data['dataList'] = $this->IOTModel->getHourlyCycleData($this->data['todate']);
		// echo "<pre>";print_r($this->data['dataList']);exit();
		$this->load->view('alarm/iot_report/hourly_report/hourly_cycle_report_filter',$this->data);
	}

	/*Batch Reprot*/
	public function IOTBatchReportList(){
		$headerColArray = array();
		$table_name = "";
		$this->data['location_list'] = $this->ModuleModel->getModuleResourceListNew($this->module_id);
		$location_id = !empty($this->data['location_list']) ? $this->data['location_list'][0]->location_id : 0;
		if($location_id > 0){
			$table_name = "plc_floattable_".$location_id."_dashboard";
		}
		$this->data['tag_list'] = $this->ComputerVisionModel->resourceTagParameterTableDataNew(array('resource_id'=>$location_id, 'parameter'=>'analog'));
		$this->data['todate'] = date('m/d/Y');
		$this->data['module_label'] = 'Batch Report';
		$this->data['report_type'] = 'analog';
		$this->load->view('alarm/iot_report/batch_report',$this->data);
	}
	public function IOTBatchReportFilter()
	{
		$headerColArray = array();
		$report_type = $this->input->get('report_type');
		$fromdate = $this->input->get("fromdate");
		$todate = $this->input->get("todate");
		$location_id = $this->input->get("resource_id");
		$is_limit = $this->input->get("is_limit");
		$report_type = (!empty($report_type) ? $report_type : 'analog');
		if(isset($todate) && $todate != ''){
			$toDate = $todate.':00:00';
			$todate = date("Y-m-d",strtotime($toDate));
		}
		if(isset($fromdate) && $fromdate != ''){
			$fromDate = $fromdate.':00:00';
			$fromdate = date("Y-m-d",strtotime($fromDate));
		}
		$selTag_id = array();
		if($location_id > 0){
			$table_name = "plc_floattable_".$location_id."_dashboard";
			$tag_list = $this->ComputerVisionModel->resourceTagParameterTableDataNew(array('resource_id'=>$location_id, 'parameter'=>'analog'));
			if(!empty($tag_list)){
				foreach ($tag_list as $key => $value) {
					$selTag_id[] = 'tag'.$value->tag_id;
				}
			}
			$tag_list = $this->ComputerVisionModel->resourceTagParameterTableDataNew(array('resource_id'=>$location_id, 'parameter'=>'counter'));
			if(!empty($tag_list)){
				foreach ($tag_list as $key => $value) {
					$selTag_id[] = 'tag'.$value->tag_id;
				}
			}
		}
		// echo"<pre>";print_r($selTag_id);exit();
		if(!empty($table_name) && $table_name != ''){
			$headerList = array();
			$selectArr = array();
			$tag_status_check = false;
			$array_arg = array("table_name"=>$table_name,"fromdate"=>$fromdate, "todate"=>$todate, "parameter_name"=>$report_type);
			$fieldsList = $this->IOTModel->fieldList($table_name);
			// echo "<pre>";print_r($fieldsList);exit();
			if(!empty($fieldsList)) {
				foreach ($fieldsList as $key => $row) {
					if($row == 'id' OR $row == 'created_at' OR $row == 'shift' OR $row == 'limit_tag' OR $row == 'limit_value' OR $row == 'Target' OR $row == 'total_count' OR $row == 'remark'){
						//$selectArr[] = $row;
					}else{
						$cond = ($row == 'limit_count' && $report_type == 'analog') ? false : true;
						if($cond) {
							$last_str = substr($row,-4);
							$first_str = substr($row,0,3);
							if($last_str == '_max' or $last_str == '_min' or $last_str == '_avg'){
								$field_name = "";
								$tag_id_str = substr($row, 0, -4);
								if(is_array($selTag_id) && in_array($tag_id_str,$selTag_id)) {
									$tag_id = substr($tag_id_str,3);
									$ank_tags = $this->IOTModel->getTags("ank_tags","tag_id",$tag_id,$report_type);
									if(!empty($ank_tags)){
										$field_name = !empty($ank_tags) && $ank_tags->tag_type != '' ? $ank_tags->tag_type : $row;
										$tag_status_check = true;
										$headerColArray[] = $row;
										if($report_type == 'analog'){
											$headerList[] = $field_name.$last_str;
										}else{
											$headerList[] = $field_name;
										}
									}else{
									}
								}
								
							}else {
								if($first_str == 'tag'){
									if(is_array($selTag_id) &&  in_array($row,$selTag_id)) {
										$field_name = "";
										$tag_id = substr($row,3);
										if($tag_id == 856 || $tag_id == 857){
											$ank_tags = $this->IOTModel->getTags("ank_tags","tag_id",$tag_id,'counter');
										}else{
											$ank_tags = $this->IOTModel->getTags("ank_tags","tag_id",$tag_id,$report_type);
										}
										if(!empty($ank_tags)){
											$tag_status_check = false;
											$field_name = !empty($ank_tags) && $ank_tags->tag_type != '' ? $ank_tags->tag_type : $row;
											$headerColArray[] = $row;
											$headerList[] = $field_name;
											// $selectArr[] = 'tag'.$tag_id;
										}else{

										}
									}
								}else{
									$headerList[] = $row;
									$headerColArray[] = $row;
								}
							}
						}
					}

				}
				
			}
			// echo "<pre>";print_r($headerList);exit();
			if($tag_status_check != '' && $tag_status_check != false){
				if($is_limit == 0) {
					if (($hkey = array_search("limit_count", $headerList)) !== false) {
					    unset($headerList[$hkey]);
					}

					if (($ckey = array_search("limit_count", $headerColArray)) !== false) {
					    unset($headerColArray[$ckey]);
					}
				}

				$this->data['header'] = $headerColArray;
				$this->data['table_header'] = $headerList;
				$array_arg['selected'] = $selectArr;
				// echo "<pre>";print_r($array_arg);exit();
				$this->data['datalist'] = $this->IOTModel->dataList($array_arg);
				// echo $this->db->last_query();exit();
			}
		}else{
			$this->data['header'] = array();
			$this->data['datalist'] = array();
		}
		
		$this->load->view('alarm/iot_report/batch_report_filter',$this->data);
	}
	/*end*/

	/*water balancing */
	public function waterBalancingDashboard(){
		$this->data['datalist'] = $this->db->query("SELECT tag227,tag228,tag229,tag230,tag887,tag888,tag883,tag884,tag889,tag890,tag891,tag892,tag1078,tag1079,tag1084,tag1085,tag1080,tag1081 ,tag1086,tag1087,tag1082,tag1083,tag1088,tag1089,tag893,tag894,tag885,tag886,tag901,tag902,tag897,tag898,tag895,tag896,tag873,tag874,tag875,tag876,tag879,tag880,tag903,tag904,tag905,tag906,tag909,tag910,tag1074,tag1075 from plc_floattable_1010 order by id desc limit 1")->row();
		$this->load->view('alarm/water_balancing/dashboard',$this->data);
	}
	/*end*/

	public function performanceReport(){
		$resourceids = $this->SitefunctionIot->get_data_by_id("tbl_performance_setting","module_id",$this->module_id,"group_concat(resource_id) as resource_id",array("comapny_id"=>$this->company_id,"deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
		$this->data['selectedID'] = !empty($resourceids) && !empty($resourceids->resource_id) ? explode(",", $resourceids->resource_id) : array(); 
		$selectedRID = !empty($resourceids) && !empty($resourceids->resource_id) ? $resourceids->resource_id : ''; 
		$this->data['location_list'] = $this->ModuleModel->getModuleResourceListNew($this->module_id,$selectedRID);
		$location_id = !empty($this->data['location_list']) ? $this->data['location_list'][0]->location_id : 0;
		if($location_id > 0){
			$table_name = "plc_floattable_".$location_id."_dashboard";
		}
		
		$tagids = $this->SitefunctionIot->get_data_by_id("tbl_performance_setting","module_id",$this->module_id,"group_concat(tag_id) as tag_id",array("comapny_id"=>$this->company_id,"deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
		$this->data['selectedTagID'] = !empty($tagids) && !empty($tagids->tag_id) ? explode(",", $tagids->tag_id) : array(); 
		$this->data['selectedTID'] = !empty($tagids) && !empty($tagids->tag_id) ? $tagids->tag_id : ''; 

		$this->data['dataTagList']  = $this->IOTModel->ank_tag_list($this->data['selectedID'],$this->data['selectedTagID']);
		// echo "<pre>";print_r($this->data['dataTagList']);exit();
		// echo $this->db->last_query();exit();
		// $this->data['search_data'] = $this->IOTModel->getUserFilterHistory($this->user_id,$this->company_id,$this->module_id,"counter");
		// if(!empty($this->data['search_data']) && $this->data['search_data']->resources_ids != ''){
		// 	$searchids = explode(",", $this->data['search_data']->resources_ids);
		// 	$this->data['dataTagList'] = $this->IOTModel->getAnkTagListResourcesWise($searchids,"counter");
		// }
		// $this->data['tag_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"));
		$this->data['report_data'] = $this->Sitefunction->getIdWiseData("tbl_performance_setting","module_id",$this->module_id);

		$this->data['todate'] = date('m/d/Y');
		$this->data['module_label'] = 'IOT SPC Report';
		$this->data['report_type'] = 'analog';
		$this->load->view('alarm/iot_report/performance/performance_report',$this->data);
	}
	public function get_tag(){
		$resource_id = $this->input->get("resource_id");
		$tagids = $this->input->get("tagids");
		if(!empty($resource_id)){
			$dataList = $this->IOTModel->ank_tag_list($resource_id,$tagids);
			// echo $this->db->last_query();
			// echo "<pre>";print_r($dataList);exit();
			echo json_encode($dataList);
		}
		exit;
	}
	public function performanceReportFilter()
	{
		$headerColArray = array();
		$fromdate = $this->input->get("fromdate");
		$todate = $this->input->get("todate");
		$locationIds = $this->input->get("resource_id");
		$selTag_id = $this->input->get("tag_id");
		$filter_type = $this->input->get("filter_type");
		$report_type = "counter";
		$reportDataList = array();
		if(!empty($locationIds) && !empty($selTag_id)){
			if(isset($todate) && $todate != ''){
				$toDate = $todate.':00:00';
				$todate = date("Y-m-d",strtotime($toDate));
			}else{
				$todate = date('Y-m-d');
			}
			if(isset($fromdate) && $fromdate != ''){
				$fromDate = $fromdate.':00:00';
				$fromdate = date("Y-m-d",strtotime($fromDate));
			}else{
				$fromdate = date('Y-m-01');
			}
			$headerList = array('shift_date'=>'Date');
			$headerColArray = array("shift_date");
			$group_by = "";
			if($filter_type == 'hourly'){
				$headerList['shift_hour'] = "Hours";
				$headerColArray[] = "shift_hour";
				$group_by = "GROUP BY DATE(t1.shift_date),t1.shift_hour";
			}else{
				$group_by = "GROUP BY DATE(t1.shift_date)";
			}
			$data_array = array();
			$startTime = strtotime( $fromdate );
        	$endTime = strtotime( $todate );
        	$j = 1;
        	$s = 1;
			$select_array = "";
			$from_array = "";
			$join_array = "";
			$where_condition = "";
        	// for ( $i = $startTime; $i <= $endTime; $i = $i + 86400 ) {
				// $shift_date = date('Y-m-d', $i);
        		foreach ($locationIds as $lkey => $l_row) {
					$locaitonName = $this->Sitefunction->getIdWiseData("locations","location_id",$l_row);
					$loaction_name = !empty($locaitonName) ? $locaitonName->location_name : ''; 
					$location_id = $l_row;
					// $table_name = "plc_floattable_".$location_id."_countbool";
					$table_name = "plc_floattable_".$location_id."_dashboard";
					if(!$this->db->table_exists($table_name)){
						continue;
					}
					$fieldsList = $this->IOTModel->fieldList($table_name);
					$selectedColName = "";
					if(!empty($fieldsList)) {
						foreach ($fieldsList as $key => $row) 
						{
							$tag_id = substr($row,3);
							if(is_array($selTag_id) && in_array($row,$selTag_id)) 
							{
								$ank_tags = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$tag_id);
								if(!empty($ank_tags)){
									$field_name = !empty($ank_tags) && $ank_tags->tag_type != '' ? $loaction_name.' / '.$ank_tags->tag_type : $row;
									if(!in_array($row,$headerColArray)){
										$headerColArray[] = $row;
									}
									$headerList[$row] = $field_name;
									if($j == 1){
										if($ank_tags->parameter_name == 'counter'){
											$selectedColName .= "SUM(t".$j.".".$row.") as ".$row.",";
										}else if($ank_tags->parameter_name == 'analog'){
											$selectedColName .= "AVG(t".$j.".".$row.") as ".$row.",";
										}else if($ank_tags->parameter_name == 'boolean'){
											$selectedColName .= "group_concat(t".$j.".".$row.") as ".$row.",";
										}else{
											$selectedColName .= "t".$j.".".$row.",";
										}
									}else{
										if($ank_tags->parameter_name == 'counter'){
											$selectedColName .= ",SUM(t".$j.".".$row.") as ".$row;
										}else if($ank_tags->parameter_name == 'analog'){
											$selectedColName .= ",AVG(t".$j.".".$row.") as ".$row;
										}else if($ank_tags->parameter_name == 'boolean'){
											$selectedColName .= ",group_concat(t".$j.".".$row.") as ".$row;
										}else{
											$selectedColName .= ",t".$j.".".$row;
										}
									}
								}
							}
						}
					}
					if($j == 1){
						$select_array .= "SELECT ".$selectedColName."t".$j.".shift_date,t".$j.".shift_hour ";
						$from_array .= " FROM ".$table_name." as t".$j." ";
						// $where_condition .= " WHERE DATE(t".$j.".shift_date) = '".$shift_date."' ".$group_by." order by t".$j.".id DESC ";
						$where_condition .= " WHERE DATE(t".$j.".shift_date) BETWEEN '".$fromdate."' AND '".$todate."' ".$group_by." order by t".$j.".id DESC ";
					}else{
						$select_array .= $selectedColName;
						$join_array .= " JOIN ".$table_name." as t".$j." ON (t".$s.".shift_date = t".$j.".shift_date and t".$s.".shift_hour = t".$j.".shift_hour) ";
					}
					$j++;
				}
				$sqlquery = $select_array.$from_array.$join_array.$where_condition;
				// echo $sqlquery.'<br>';
				$res = $this->db->query($sqlquery);
				if($res->num_rows() > 0){
					// echo $this->db->last_query();
					$data_array = $res->result_array();
					// echo "<pre>";print_r($data_array);exit();
				}else{
					$data_array = array();
				}
			// }
			// exit();
			/*old source code end*/

			$this->data['headerList'] = $headerList;
			$this->data['headerKey'] = $headerColArray;
			$this->data['data_array'] = $data_array;
		}

		$this->data['filter_type'] = $filter_type;
		// echo "<pre>";print_r($this->data);exit();
		// $this->load->view('alarm/iot_report/spc_report_multiple_filter',$this->data);
		$this->load->view('alarm/iot_report/performance/performance_report_filter',$this->data);
	}
	public function iotHoulyProcessReport() {
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $data['machine_list'] = $this->ModuleModel->getModuleResourceListNew($this->module_id);
        $data['tags_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$data['machine_list'][0]->location_id,"*",array("parameter_name"=>"analog","deleted_at"=>"0000-00-00 00:00:00"));
        // $data['quarter_data'] = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list","resource_id",$data['machine_list'][0]->location_id,"*",array("table_type"=>"row"),"table_id","asc");
        $data['quarter_data'] = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list","resource_id",$data['machine_list'][0]->location_id,"*",array("table_type"=>"countbool"),"table_id","asc");
        $data['shift_list'] = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"));
        $this->load->view('alarm/iot_report/hourly_report/iot_houly_report',$data);
    }
    public function iotHoulyProcessReportFilter(){
    	$resource_id = $this->input->get('resource_id');
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $tag_id = $this->input->get("tag_id");
        $shift_id = $this->input->get("shift_id");
        $quarter_table = $this->input->get("quarter_table");
        if(!empty($quarter_table) && $quarter_table == 'current_q'){
        	$this->data['table_name'] = "plc_floattable_".$resource_id."_countbool";
        }else{
        	$this->data['table_name'] = $quarter_table;
        }
        // $this->data['table_name'] = "plc_floattable_".$resource_id."_countbool";
        $arr_arg = " WHERE resource_id = ".$resource_id." AND parameter_name = 'analog' AND deleted_at = '0000-00-00 00:00:00' ";
        if(!empty($tag_id)){
        	$tagid = implode(",",$tag_id);
        	$arr_arg .= " AND tag_id IN(".$tagid.")";
        }
        $sql = "SELECT * FROM ank_tags ".$arr_arg;
        $res = $this->db->query($sql);
        $this->data['tag_list'] = $res->num_rows() > 0 ? $res->result() : array();
        $this->data['shift_hours'] = $this->ComputerVisionModel->shift_Hours_list($this->company_id,$shift_id);
        $this->data['fromdate'] = date('Y-m-d',strtotime($fromdate));
        $this->data['todate'] = date('Y-m-d',strtotime($todate));
        // echo "<pre>";print_r($this->data);exit();
        $this->data['resource'] = $this->Sitefunction->getIdWiseData("locations","location_id",$resource_id);
        $this->load->view('alarm/iot_report/hourly_report/iot_houly_report_filter',$this->data);
    }
    // multiple resources report
    public function iotMultiResourceReport(){
		$this->data['location_list'] = $this->ModuleModel->getModuleResourceListNew($this->module_id);
		$location_id = !empty($this->data['location_list']) ? $this->data['location_list'][0]->location_id : 0;
		if($location_id > 0){
			$table_name = "plc_floattable_".$location_id."_dashboard";
		}
		// $this->data['tag_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"*",array("parameter_name"=>"counter","deleted_at"=>"0000-00-00 00:00:00"));
		$res = $this->db->query("SELECT * FROM ank_tags WHERE resource_id = ".$location_id." AND deleted_at = '0000-00-00 00:00:00' AND (parameter_name = 'counter' OR parameter_name = 'boolean')");;
		$this->data['tag_list'] = $res->num_rows() > 0 ? $res->result() : false;
		// echo "<pre>";print_r($this->data['tag_list']);exit();
		$this->data['todate'] = date('m/d/Y');
		$this->data['module_label'] = 'IOT SPC Report';
		$this->data['report_type'] = 'analog';
		$this->data['quarter_data'] = $this->IOTReportModel->get_quarter("countbool");
		// echo "<pre>";print_r($this->data['quarter_data']);exit();
		$this->load->view('alarm/iot_report/performance/multi_resource_report',$this->data);
	}
	public function iotMultiResourceReportFilter()
	{
		$headerColArray = array();
		$fromdate = $this->input->get("fromdate");
		$todate = $this->input->get("todate");
		$location_id = $this->input->get("resource_id");
		$selTag_id = $this->input->get("tag_id");
		$filter_type = $this->input->get("filter_type");
		$quarter_table = $this->input->get("quarter_table");
		$report_type = "counter";
		$reportDataList = array();
		if(!empty($location_id) && !empty($selTag_id)){
			if(isset($todate) && $todate != ''){
				$toDate = $todate.':00:00';
				$todate = date("Y-m-d",strtotime($toDate));
			}else{
				$todate = date('Y-m-d');
			}
			if(isset($fromdate) && $fromdate != ''){
				$fromDate = $fromdate.':00:00';
				$fromdate = date("Y-m-d",strtotime($fromDate));
			}else{
				$fromdate = date('Y-m-01');
			}
			$headerList = array('shift_date'=>'Date');
			$headerColArray = array("shift_date");
			$group_by = "";
			if($filter_type == 'hourly'){
				$headerList['shift_hour'] = "Hours";
				$headerColArray[] = "shift_hour";
				$group_by = "GROUP BY DATE(t1.created_at),HOUR(t1.created_at)";
			}else{
				$group_by = "GROUP BY DATE(t1.created_at)";
			}
			$j = 1;
			$s = 1;
			$select_array = "";
			$from_array = "";
			$join_array = "";
			$where_condition = "";
			$locaitonName = $this->Sitefunction->getIdWiseData("locations","location_id",$location_id);
			$loaction_name = !empty($locaitonName) ? $locaitonName->location_name : ''; 
			if($location_id > 0){
				// $table_name = "plc_floattable_".$location_id."_dashboard";
				if(!empty($quarter_table) && $quarter_table == 'current_q'){
					$table_name = "plc_floattable_".$location_id."_countbool";
				}else{
					$table_name = $quarter_table."_".$location_id."_countbool";
					if(!$this->db->table_exists($table_name)){
						$table_name = "plc_floattable_".$location_id."_countbool";
					}
				}
			}
			if(!empty($table_name) && $table_name != ''){
				$fieldsList = $this->IOTModel->fieldList($table_name);
				// print_r($fieldsList);exit;
				$selectedColName = "";
				if(!empty($fieldsList)) {
					foreach ($fieldsList as $key => $row) 
					{
						$tag_id = substr($row,3);
						if(is_array($selTag_id) && in_array($row,$selTag_id)) 
						{
							$ank_tags = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$tag_id);
							if(!empty($ank_tags)){
								$field_name = !empty($ank_tags) && $ank_tags->tag_type != '' ? $loaction_name.' / '.$ank_tags->tag_type : $row;
								$headerColArray[] = $row;
								$headerList[$row] = $field_name;

								if($ank_tags->parameter_name == 'counter'){
									$selectedColName .= "SUM(t1.".$row.") AS ".$row.",";
								}
								if($ank_tags->parameter_name == 'boolean'){
									if($ank_tags->virtual_production_status == "1"){
										$selectedColName .= "group_concat(DISTINCT(t1.".$row.")) AS ".$row.",";
										// $group_by .= ",t1.".$row;
									}else{
										$selectedColName .= "group_concat(DISTINCT(t1.".$row.")) AS ".$row.",";
										// group_concat(DISTINCT(t1.tag2717)) as tag2717
									}
								}
							}
						}
					}
				}
				$select_array .= "SELECT ".$selectedColName."DATE(t1.created_at) AS shift_date,HOUR(t1.created_at) AS shift_hour ";
				$from_array .= " FROM ".$table_name." as t1 ";
				$where_condition .= " WHERE DATE(t1.created_at) BETWEEN '".$fromdate."' AND '".$todate."' ".$group_by." order by t1.id DESC ";
				
			}
			$sqlquery = $select_array.$from_array.$where_condition;
			// echo $sqlquery;exit();
			$res = $this->db->query($sqlquery);
			if($res->num_rows() > 0){
				$data_array = $res->result_array();
			}else{
				$data_array = array();
			}
			$this->data['headerList'] = $headerList;
			$this->data['headerKey'] = $headerColArray;
			$this->data['data_array'] = $data_array;
		}

		$this->data['filter_type'] = $filter_type;

		// echo "<pre>";print_r($this->data);exit();
		$this->load->view('alarm/iot_report/performance/multi_resource_report_filter',$this->data);
	}
	public function get_tag_new(){
		$resource_id = $this->input->get("resource_id");
		if(!empty($resource_id)){
			$res = $this->db->query("SELECT * FROM ank_tags WHERE resource_id = ".$resource_id." AND deleted_at = '0000-00-00 00:00:00' AND (parameter_name = 'counter' OR parameter_name = 'boolean')");
			$dataList = $res->num_rows() > 0 ? $res->result() : false;
			// $dataList = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,"*",array("deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"counter"));
			// $dataList = $this->IOTModel->getAnkTagListResourcesWise($resource_id,$report_type);
			echo json_encode($dataList);
		}
		exit;
	}
	// water consumption report shift wise
	public function iotShiftWiseProduction() {
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $data['machine_list'] = $this->ModuleModel->getModuleResourceListNew($this->module_id);
        $data['tags_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$data['machine_list'][0]->location_id,"*",array("parameter_name"=>"analog","deleted_at"=>"0000-00-00 00:00:00"));
        $data['quarter_data'] = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list","resource_id",$data['machine_list'][0]->location_id,"*",array("table_type"=>"countbool"),"table_id","asc");
        // echo "<pre>";print_r($data['quarter_data']);exit();
        $data['shift_list'] = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"));
        $this->load->view('alarm/iot_report/shift_report/shift_production_report',$data);
    }
    public function get_report_data() {
        $resource_id = $this->input->get("resource_id");
        $report_type = $this->input->get("report_type");
        $array_arg = array("resource_id"=>$resource_id, "deleted_at"=>"0000-00-00 00:00:00");
        if($report_type) {
            $array_arg['parameter_name'] = $report_type;
        }
        $data['quarter_data'] = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list","resource_id",$resource_id,"*",array("table_type"=>"countbool"),"table_id","asc");
        $data['tags_list'] = $this->Sitefunction->fetchData("ank_tags", $array_arg);
        echo json_encode($data);
    }
    public function iotShiftWiseProductionFilter(){
    	$resource_id = $this->input->get('resource_id');
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $tag_id = $this->input->get("tag_id");
        $shift_id = $this->input->get("shift_id");
        $quarter_table = $this->input->get("quarter_table");
        if(!empty($quarter_table) && $quarter_table == 'current_q'){
        	$this->data['table_name'] = "plc_floattable_".$resource_id."_countbool";
        }else{
        	$this->data['table_name'] = $quarter_table;
        }
        $arr_arg = " WHERE resource_id = ".$resource_id." AND parameter_name = 'analog' AND deleted_at = '0000-00-00 00:00:00' ";
        if(!empty($tag_id)){
        	$tagid = implode(",",$tag_id);
        	$arr_arg .= " AND tag_id IN(".$tagid.")";
        }
        $sql = "SELECT * FROM ank_tags ".$arr_arg;
        $res = $this->db->query($sql);
        $this->data['tag_list'] = $res->num_rows() > 0 ? $res->result() : array();
        // $this->data['shift_hours'] = $this->ComputerVisionModel->shift_Hours_list($this->company_id,$shift_id);
        // echo "<pre>";print_r($this->data['shift_list']);exit();
        $this->data['fromdate'] = date('Y-m-d',strtotime($fromdate));
        $this->data['todate'] = date('Y-m-d',strtotime($todate));
        $this->data['shift_id'] = $shift_id;
        // echo "<pre>";print_r($this->data);exit();
        $this->data['resource'] = $this->Sitefunction->getIdWiseData("locations","location_id",$resource_id);
        $this->load->view('alarm/iot_report/shift_report/shift_production_report_filter',$this->data);
    }
}