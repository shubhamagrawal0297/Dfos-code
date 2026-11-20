<?php 
class IOTReportControllerNew extends CI_Controller
{
	
	function __construct()
	{
		parent::__construct();
		$this->load->model("IOTReportModel");
		$this->load->model("IOTModel");
		$this->load->model("ModuleModel");
        $this->load->model("FormViaFormReportModel");
		if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->data = array();
	}

    // row data report start
	public function rowReport()
	{
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
		$array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $this->data['machine_list'] = $this->ModuleModel->getModuleResourceListNew($this->module_id);

        // echo $this->db->last_query();exit;

        // $this->data['search_data'] = $this->IOTModel->getUserFilterHistory($this->user_id,$this->company_id,$this->module_id,"row");
        if(!empty($this->data['search_data']) && $this->data['search_data']->resources_ids != ''){
            $this->data['tags_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$this->data['machine_list'][0]->location_id,'tag_id,tag_type',array("deleted_at"=>"0000-00-00 00:00:00"));
            // $this->data['quarter_data'] = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list","resource_id",$this->data['search_data']->resources_ids,"*",array("table_type"=>"row"),"table_id","asc");
        }else{
            $this->data['tags_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$this->data['machine_list'][0]->location_id,'tag_id,tag_type',array("deleted_at"=>"0000-00-00 00:00:00"));
        	// $this->data['quarter_data'] = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list","resource_id",$this->data['machine_list'][0]->location_id,"*",array("table_type"=>"row"),"table_id","asc");
        }
        $this->load->view('computer_vision/iot_report/row_report/row_report',$this->data);
	}
	public function row_data_filter(){
        // Fetch member's records
        $resource_id = $this->input->post('resource_id');
        $selTag = $this->input->post("tag_id");
        $fromdate = $this->input->post("fromdate");
        $todate = $this->input->post("todate");
        // $quarter_table = $this->input->post("quarter_table");
        $today = $this->input->post("today");
        // if(!empty($quarter_table) && $quarter_table != 'current_q'){
        //     $table_name = $quarter_table;
        //     if(!$this->db->table_exists($table_name)){
        //         $table_name = "plc_floattable_".$resource_id;
        //     }
        // }else{
        // 	$table_name = "plc_floattable_".$resource_id;
        // }

        $table_name = "plc_floattable_".$resource_id;
        $rowReportColArray = array();

        if(!empty($selTag)){
    		foreach ($selTag as $key => $tid) {
                if ($tid === 'machine_name') {
                    $rowReportColArray[] = 'machine_name';
                } else {
                    if ($this->db->field_exists($tid, $table_name)) {
                        $rowReportColArray[] = $tid;
                    }
                }
    		}
    	}

        $machine_name = "";
        if(in_array('machine_name',$rowReportColArray)){
            $location_data = $this->SitefunctionIot->get_data_by_id("locations","location_id",$resource_id,"location_name",array(),"","","","row");
            $machine_name = !empty($location_data) ? ($location_data->location_name ?? '') : '';
        }

        if(!empty($today) && $today == 'checked'){
            $fromdate = date('Y-m-d');
            $todate = date('Y-m-d');
        }else{
            $fromdate = date('Y-m-d',strtotime($fromdate));
            $todate = date('Y-m-d',strtotime($todate));
        }
        $checkUserHistoryList = $this->SitefunctionIot->get_data_by_id("tbl_multiple_resource_filter_log","resources_ids",$resource_id,"*",array("user_id"=>$this->user_id,"module_id"=>$this->module_id,"report_type"=>"row"),"","","","row");
        $historyDataArray = array(
            "user_id"=>$this->user_id,
            "company_id"=>$this->company_id,
            "module_id"=>$this->module_id,
            "resources_ids"=>$resource_id,
            "tag_ids"=> (!empty($selTag) ? implode(",",$rowReportColArray) : ''),
            "report_type" => "row",
            "formdate" => $fromdate,
            "todate" => $todate,
            "updated_at" => CURRENT_DATETIME,
        );
        if(!empty($checkUserHistoryList) && $checkUserHistoryList != false){
            $this->Sitefunction->updateData("tbl_multiple_resource_filter_log","id",$checkUserHistoryList->id,$historyDataArray);
            // echo "<pre>";print_r($checkUserHistoryList);
        }else{
            $historyDataArray['created_at'] = CURRENT_DATETIME;
            $this->Sitefunction->insertData("tbl_multiple_resource_filter_log",$historyDataArray);
        }
        $_POST["table"] = $table_name;
        $_POST["resource_id"] = $resource_id;
        $_POST["fromdate"] = $fromdate;
        $_POST["todate"] = $todate;
        $array_arg = array('table'=>$table_name,'resource_id'=>$resource_id, "fromdate"=>$fromdate, "todate"=>$todate);
        $array_header = array('id','created_at');
        if(!empty($rowReportColArray)){
            $array_header = array_merge($array_header,$rowReportColArray);
        }

        $_POST["columns_list"] = $array_header;
        $result = $this->IOTReportModel->get_row_data($_POST);
        if ($machine_name !== '' && in_array('machine_name', $rowReportColArray)) {
            foreach ($result as $row) {
                $row->machine_name = $machine_name;
            }
        }
        $i = $_POST['start'];
        $result_array = array();
        foreach($result as $row){
            $i++;
            $object = array($i, $row->id, $row->created_at);
            foreach ($rowReportColArray as $tag_id) {
            	$object[] = $row->$tag_id ?? '';
            }
            $result_array[] = $object;
        }
        // echo "<pre>";print_r($result_array);exit();
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->IOTReportModel->row_count($_POST),
            "recordsFiltered" => $this->IOTReportModel->row_count_filter($_POST),
            "data" => $result,
        );
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($output));
    }
	public function tags_quarters() {
        $resource_id = $this->input->get("resource_id");
        $report_type = $this->input->get("report_type");
        $array_arg = array("resource_id"=>$resource_id, "deleted_at"=>"0000-00-00 00:00:00");
        if($report_type) {
            $array_arg['parameter_name'] = $report_type;
        }
        $data['quarter_data'] = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list","resource_id",$resource_id,"*",array("table_type"=>"row"),"table_id","asc");
        $data['tags_list'] = $this->Sitefunction->fetchData("ank_tags", $array_arg);
        echo json_encode($data);
    }
    public function tags_quarters_boolean() {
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
    
    public function get_booleantag() {
        $resource_id = $this->input->get("resource_id");
        $data['tags_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"));
        $data['quarter_data'] = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list","resource_id",$resource_id,"*",array("table_type"=>"countbool"),"table_id","asc");
        echo json_encode($data);
    }
    public function get_table_header(){
    	$tag_id = $this->input->get("tag_id");
        // $quarter_table = $this->input->get("quarter_table");
        $resource_id = $this->input->get("resource_id");
        $table_name = "plc_floattable_".$resource_id;
        $response = array();
    	if(!empty($tag_id)){
    		foreach ($tag_id as $key => $id) {
                if ($id === 'machine_name') {
                    $response[] = (object) array('tag_id' => 'machine_name', 'tag_type' => 'Machine Name');
                } elseif ($this->db->field_exists($id, $table_name)) {
                    $res_id = substr($id, 3);
                    $tag_data = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$res_id);
                    $response[] = $tag_data;
                }
            }
    	}
    	echo json_encode($response);
    }
    // row data report end

    // temp production report 
    public function production_report($fvf_main_form_id = 1021){
        $shift_id = $this->input->get("shift");
        $today = date('Y-m-d');
        $array_arg = array("fvf_main_form_id"=>$fvf_main_form_id);
        $this->data['fvf_main_form_id'] = $fvf_main_form_id;
        $this->data['form_id'] = $fvf_main_form_id;
        $this->data['today'] = $today;
        $this->data['shift_id'] = !empty($shift_id) ? $shift_id : 0;
        $this->data['resource_list'] = $this->FormViaFormReportModel->getSubmittedResourceList($fvf_main_form_id);
        // echo "<pre>";print_r($this->data['resource_list']);exit();
        $this->data['product_list'] = $this->FormViaFormReportModel->getSubmittedProductList($fvf_main_form_id);
        // $array_arg = array("fvf_main_form_id"=>$fvf_main_form_id,"fromdate"=>$today,"field_id1"=>28525,"field_id2"=>28526);
        // $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        $this->data['quarter_data'] = $this->IOTReportModel->get_quarter("countbool");
        $this->load->view('computer_vision/iot_report/production_report/production_report_temp',$this->data);
    }
    public function production_report_temp_filter(){
        $resource_id = $this->input->get("resource_id");
        $fromdate = $this->input->get("fromdate");
        if(!empty($fromdate)){
            $fromdate = date('Y-m-d',strtotime($fromdate));
        }else{
            $fromdate = date('Y-m-d');
        }
        $quarter_table = $this->input->get("quarter_table");
        $shift_id = $this->input->get("shift_id");
        $product_type = $this->input->get("product_type");
        $fvf_main_form_id = 1021;
        $this->data['target_run_time'] = 1440;
        if(!empty($shift_id)){
            $this->data['target_run_time'] = 720;
        }
        $this->data['shift_data'] = $this->Sitefunction->getIdWiseData("tbl_shift","shift_id",$shift_id);
        $array_arg = array("fvf_main_form_id"=>$fvf_main_form_id,"fromdate"=>$fromdate,"field_id1"=>28525,"field_id2"=>28526);
         $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        $this->data['resource_list'] = $this->FormViaFormReportModel->getSubmittedResourceList($fvf_main_form_id);
        $this->data['todate'] = $fromdate;
        $this->data['quarter_table'] = $quarter_table;
        $this->load->view('computer_vision/iot_report/production_report/production_report_temp_filter',$this->data);
    }
    // prodcution report start 
    public function productionReport($fvf_main_form_id = 1021){
        $shift_id = $this->input->get("shift");
        $today = date('Y-m-d');
        $array_arg = array("fvf_main_form_id"=>$fvf_main_form_id);
        $this->data['fvf_main_form_id'] = $fvf_main_form_id;
        $this->data['form_id'] = $fvf_main_form_id;
        $this->data['today'] = $today;
        $this->data['shift_id'] = !empty($shift_id) ? $shift_id : 0;
        $this->data['resource_list'] = $this->FormViaFormReportModel->getSubmittedResourceList($fvf_main_form_id);
        $this->data['product_list'] = $this->FormViaFormReportModel->getSubmittedProductList($fvf_main_form_id);
        $array_arg = array("fvf_main_form_id"=>$fvf_main_form_id,"fromdate"=>$today,"field_id1"=>28525,"field_id2"=>28526);
        // $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        $this->data['quarter_data'] = $this->IOTReportModel->get_quarter("countbool");
        // echo "<pre>";print_r($this->data['quarter_data']);exit;

        $this->load->view('computer_vision/iot_report/production_report/production_report',$this->data);
    }
    public function get_pheader(){
        $fromdate = $this->input->get("fromdate");
        if(!empty($fromdate)){
            $fromdate = date("Y-m-d",strtotime($fromdate));  
        }else{
            $fromdate = date("Y-m-d");  
        }
        $location_id = $this->input->get("location_id");
        $product_type = $this->input->get("product_type");
        $fvf_main_form_id = 1021;
        $array_arg = array("fvf_main_form_id"=>1021,"location_id"=>$location_id,"product_type"=>$product_type,"fromdate"=>$fromdate,"field_id1"=>28525,"field_id2"=>28526);
        $formquestions = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        if(!empty($formquestions)){
            foreach ($formquestions as $key => $row) {
                $response[] = $row;
            }
        }
        echo json_encode($response);
    }
    public function get_production_data(){
        $fromdate = $this->input->get("fromdate");
        if(!empty($fromdate)){
            $todate = date("Y-m-d",strtotime($fromdate));  
        }else{
            $todate = date("Y-m-d");  
        }
        $shift_id = $this->input->get("shift_id");
        $location_id = $this->input->get("resource_id");
        $product_type = $this->input->get("product_type");
        $quarter_table = $this->input->get("quarter_table");
        $fvf_main_form_id = 1021;
        $data['today'] = $todate;
        $dataArray = array();
        $target_run_time = 1440;
        if(!empty($shift_id)){
            $target_run_time = 720;
        }
        $shift_data = $this->Sitefunction->getIdWiseData("tbl_shift","shift_id",$shift_id);
        $shift_arg = "";
        $date_mode = '';
        $range_start = '';
        $range_end = '';
        if(!empty($shift_data)){
            $start_time = $shift_data->start_time != '' ? $shift_data->start_time : '';
            $end_time = $shift_data->end_time != '' ? $shift_data->end_time : '';
            if($start_time != '' && $end_time != ''){
                $date_mode = 'timestamp';
                if($shift_id == 11){
                    $end_date = date('Y-m-d', strtotime($todate . ' +1 day'));
                    $range_start = $todate.' '.$start_time;
                    $range_end = $end_date.' '.$end_time;
                }else{
                    $range_start = $todate.' '.$start_time;
                    $range_end = $todate.' '.$end_time;
                }
            }
        }else{
            $date_mode = 'date';
            $range_start = $todate;
            $range_end = $todate;
        }
        $_GET['fvf_main_form_id'] = $fvf_main_form_id;
        $_GET['location_id'] = $location_id;
        $_GET['product_type'] = $product_type;
        $_GET['fromdate'] = $todate;
        $array_arg = array("fvf_main_form_id"=>1021,"location_id"=>$location_id,"product_type"=>$product_type,"fromdate"=>$todate);
        $formquestions = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);

        $result = $this->IOTReportModel->get_production_data($_GET);
        $i = $_GET['start'];
        $dataArray = array();
        foreach($result as $key => $value){
            $i++;
            $rowArray = array('srno'=>$i);
            $resource_name = "";
            $product_type = "";
            $actul_run_time = 0;
            $start_datetime = "";
            $end_datetime = "";
            foreach ($formquestions as $keyQ => $value_q){
                $array_answer = array("fvf_main_audit_id"=>$value->fvf_main_audit_id,"question_id"=>$value_q->fvf_main_field_id,"section_repeat_id"=>$value->section_repeat_id);
                $multiAnswers = $this->FormViaFormReportModel->mainFormAnswerListSectionWise($array_answer);
                if($value_q->fvf_main_field_id == '28525'){
                    $start_datetime = !empty($multiAnswers) ? $multiAnswers->answer : "";
                }
                if($value_q->fvf_main_field_id == '28526'){
                    $end_datetime = !empty($multiAnswers) ? $multiAnswers->answer : "";
                }
                if($value_q->fvf_main_field_id == '28523')
                {
                    $resource_name = $multiAnswers->answer;
                    $location_id = 0;
                    $location_data = $this->db->query(
                        "select location_id from locations where location_name = ? and deleted_at = '0000-00-00 00:00:00'",
                        array($resource_name)
                    );
                    if($location_data->num_rows() > 0){
                        $location_id = $location_data->row()->location_id;
                    }
                    if($location_id > 0){
                        $tag_id = '';
                        $tag_data = $this->db->query(
                            "SELECT tag_id FROM ank_tags where resource_id = ? AND tag_type = 'Machine ON' and deleted_at = '0000-00-00 00:00:00'",
                            array((int) $location_id)
                        );
                        if($tag_data->num_rows() > 0){
                            $tag_id = $tag_data->row()->tag_id;
                        }
                        $actul_run_time = $this->productionMachineOnSum($location_id, $quarter_table, $tag_id, $date_mode, $range_start, $range_end);
                    }
                }
                if($value_q->fvf_main_field_id == '28524')
                {
                    $product_type = $multiAnswers->answer;
                }
                if($value_q->fvf_main_field_id != '28525' && $value_q->fvf_main_field_id != '28526')
                {
                    $rowArray[$value_q->fvf_main_field_id] = !empty($multiAnswers) ? $multiAnswers->answer : "";
                }
            }
            $product_kg_daywise =  0;
            if(!empty($product_type) && !empty($resource_name)){
                $fvf_main_form_id_new = 1020;
                $sql_query = "select fvf_main_audit_id from form_via_form_main_audit_answers where fvf_main_audit_id in(select fvf_main_audit_id from form_via_form_main_audit_answers where fvf_main_form_id = 1020 and answer = ? and fvf_main_field_type = 'Material') and fvf_main_form_id = 1020  and answer = ? and fvf_main_field_type = 'Resource'";
                $last_result = $this->db->query($sql_query, array($product_type, $resource_name));
                $fvf_main_audit_id = $last_result->num_rows() > 0 ? $last_result->row()->fvf_main_audit_id : "";
                if(!empty($fvf_main_audit_id)){
                    $product_kg = $this->db->query(
                        "SELECT answer FROM form_via_form_main_audit_answers where fvf_main_form_id = 1020 and fvf_main_audit_id = ? and fvf_main_field_id = 28522",
                        array($fvf_main_audit_id)
                    );
                    if(!empty($shift_id)){
                        $product_kg_daywise = $product_kg->num_rows() > 0 ? round($product_kg->row()->answer / 2,2) : '';
                    }else{
                        $product_kg_daywise = $product_kg->num_rows() > 0 ? $product_kg->row()->answer : '';
                    }
                }
            }
            $actual_production = (($product_kg_daywise / $target_run_time) * (float) $actul_run_time);
            $rowArray['product_output'] = $product_kg_daywise;
            $rowArray['target_runtime'] = $target_run_time;
            $rowArray['actual_runtime'] = $actul_run_time;
            $rowArray['actual_production'] = round($actual_production,2);
          /*  if($end_datetime != "" && $start_datetime != ""){
                $selectedDate = strtotime($todate);
                $startdate = strtotime($start_datetime);
                $enddate = strtotime($end_datetime);
                if (($selectedDate >= $startdate) && ($selectedDate <= $enddate)){
                }
            }*/
            $dataArray[$key] = $rowArray;
        }
        // echo "<pre>";print_r($dataArray);exit();
        $output = array(
            "draw" => $_GET['draw'],
            "recordsTotal" => $this->IOTReportModel->production_count($_GET),
            "recordsFiltered" => $this->IOTReportModel->production_count_filter($_GET),
            "data" => $dataArray,
        );
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($output));
    }
    // end production report 

    /*process report start */
    public function processReport(){
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $data['machine_list'] = $this->ModuleModel->getModuleResourceListNew($this->module_id);
        $data['tags_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$data['machine_list'][0]->location_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"));
        // $data['quarter_data'] = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list","resource_id",$data['machine_list'][0]->location_id,"*",array("table_type"=>"countbool"),"table_id","asc");
        // echo $this->db->last_query();exit();
        $this->load->view('computer_vision/iot_report/processed_report/process_report',$data);
    }
    public function get_process_header(){
        $tag_id = $this->input->get("tag_id");
        $resource_id = $this->input->get("resource_id");
        // $quarter_table = $this->input->get("quarter_table");
        // if(!empty($quarter_table) && $quarter_table != 'current_q'){
        //     $table_name = $quarter_table;
        // }else{
        //     $table_name = "plc_floattable_".$resource_id."_countbool";
        // }
        $table_name = "plc_floattable_".$resource_id."_countbool";
        if(!empty($tag_id)){
            foreach ($tag_id as $key => $id) {
                $rCheck = $this->db->query("SHOW COLUMNS FROM ".$table_name." LIKE '".$id."' ");
                if($rCheck->num_rows() > 0) {
                    $res_id = substr($id, 3);
                    $tag_data = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$res_id);
                    $response[] = $tag_data;
                }
            }
        }
        echo json_encode($response);
    }
    public function process_data_filter(){
        $resource_id = $this->input->post("resource_id");
        $tag_id = $this->input->post("tag_id");
        // $quarter_table = $this->input->post("quarter_table");
        $fromdate = $this->input->post("fromdate");
        $todate = $this->input->post("todate");
        if(!empty($fromdate) && !empty($todate)){
            $fromdate = date('Y-m-d',strtotime($fromdate));
            $todate = date('Y-m-d',strtotime($todate));
        }else{
            $fromdate = date('Y-m-d');
            $todate = date('Y-m-d');
        }
        // if(!empty($quarter_table) && $quarter_table != 'current_q'){
        //     $table_name = $quarter_table;
        // }else{
        //     $table_name = "plc_floattable_".$resource_id."_countbool";
        // }
        $table_name = "plc_floattable_".$resource_id."_countbool";
        $_POST["table"] = $table_name;
        $_POST["resource_id"] = $resource_id;
        $_POST["fromdate"] = $fromdate;
        $_POST["todate"] = $todate;

        $array_header = array('id','created_at');
        if(!empty($tag_id)){
            foreach ($tag_id as $key => $id) {
                $rCheck = $this->db->query("SHOW COLUMNS FROM ".$table_name." LIKE '".$id."' ");
                if($rCheck->num_rows() > 0) {
                    $array_header[] = $id;
                }
            }
            // $array_header = array_merge($array_header,$tag_id);
        }
        $_POST["columns_list"] = $array_header;
        $result = $this->IOTReportModel->get_row_data($_POST);
        // echo $this->db->last_query();exit();
        $i = $_POST['start'];
        $result_array = array();
        // echo "<pre>";
        foreach($result as $row){
            // $i++;
            // $object = array($i, $row->id, $row->created_at);
            foreach ($tag_id as $tagid) {
                $ntagId = substr($tagid, 3);
                $checkTagData = $this->SitefunctionIot->get_data_by_id("ank_tags","tag_id",$ntagId,"*",array("parameter_name"=>"boolean"));
                if(!empty($checkTagData)){
                    $alias_data = $this->SitefunctionIot->get_data_by_id("tbl_boolean_tag_alias","tag_id",$ntagId,"alias_value",array("actual_value"=>$row->$tagid),"","","","row");
                    if(!empty($alias_data)){
                        $row->$tagid = $alias_data->alias_value ?? '';
                    }

                }

            }
            $result_array[] = $row;
        }
         // print_r($result_array);exit();
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->IOTReportModel->row_count($_POST),
            "recordsFiltered" => $this->IOTReportModel->row_count_filter($_POST),
            "data" => $result_array,
        );
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($output));
    }
    /*process report end */

    /*formula report start */
    public function formulaReport(){
        $rid = $this->input->get("rid");
        $this->data['report_data'] = $this->SitefunctionIot->get_data_by_id("tbl_iot_report_label","id",$rid,"id,report_name,",array("report_status"=>"1","deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
        $this->data['result'] = $this->SitefunctionIot->get_data_by_id("tbl_formulas","created_at != ","0000-00-00 00:00:00");
        $this->load->view("things_connect/report/formula_report",$this->data);
        // echo "<pre>";print_r($this->data['result']);
    }
    /*end*/

    private function productionMachineOnSum($location_id, $quarter_table, $tag_id, $date_mode, $range_start, $range_end)
    {
        $location_id = (int) $location_id;
        $tag_id = (int) $tag_id;
        if ($location_id <= 0 || $tag_id <= 0) {
            return 0;
        }
        if ($quarter_table === 'current_q') {
            $table_name = 'plc_floattable_' . $location_id . '_countbool';
        } elseif (is_string($quarter_table) && preg_match('/^processed_q([1-4])_([0-9]{4})$/', $quarter_table, $quarter_match)) {
            $table_name = 'plc_floattable_' . $location_id . '_processed_q' . (int) $quarter_match[1] . '_' . (int) $quarter_match[2];
        } else {
            return 0;
        }
        $columns_name = 'tag' . $tag_id;
        if (!$this->db->table_exists($table_name) || !$this->db->field_exists($columns_name, $table_name)) {
            return 0;
        }
        $date_sql = '';
        $date_binds = array();
        if ($date_mode === 'timestamp') {
            $date_sql = " where(timestamp(created_at) between ? and ?) ";
            $date_binds = array($range_start, $range_end);
        } elseif ($date_mode === 'date') {
            $date_sql = " where(date(created_at) between ? and ?) ";
            $date_binds = array($range_start, $range_end);
        }
        $sql_qq = "select sum(" . $columns_name . ") as total_tag_sum from " . $table_name . " " . $date_sql;
        $total_tagdata = $this->db->query($sql_qq, $date_binds);
        if ($total_tagdata->num_rows() > 0) {
            return $total_tagdata->row()->total_tag_sum;
        }
        return 0;
    }
}