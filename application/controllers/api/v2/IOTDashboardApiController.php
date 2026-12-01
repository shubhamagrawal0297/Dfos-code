<?php 

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
require APPPATH . '/libraries/REST_Controller.php';

class IOTDashboardApiController extends REST_Controller {

    public function __construct()
    {  
        parent::__construct();
        $this->load->model('User');
        $this->load->model('Sitefunction');
        $this->load->model('AuditDatabaseModel');
        $this->load->model('ComputerVisionModel');
        $this->load->model('DeviceModel');
        $this->load->model('PlantModel');
        $this->load->model('EmailModel');
        $this->load->model('NotificationModel');
        $this->load->model("DigitalTwinModel");
        $this->load->model('IOTModel');
        $this->load->model('ModuleModel');
        $this->load->model('SitefunctionIot');
        $techfiles = array();
    }
    public function booleanDataList_get(){
        $resource_id = $this->input->get("resource_id");
        $user_id = $this->input->get("user_id");
        $tag_id = $this->input->get("boolean_tag_id");
        if(!$resource_id || !$tag_id ){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        if(!empty($tag_id)){
            $tag_id = "tag".$tag_id;
        }
        $tablename = "plc_floattable_".$resource_id."_boolean_dashboard";
        $tableColumnsList = $this->IOTModel->fieldList($tablename);
        $header_list = array();
        $selectedTag = array();
        $data = array();
        if(!empty($tableColumnsList)){
            foreach ($tableColumnsList as $key => $kVal) {
                if($kVal != 'id' && $kVal != 'tag_data' && $kVal != 'tag' && $kVal != 'count' && $kVal != 'start_at' && $kVal != 'end_at' && $kVal != 'time_span' && $kVal != 'actual_production'){
                    $selectedTag[] = $kVal;
                    $tagName = substr($kVal, 3);
                    $tag_data = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$tagName);
                    $header_list[] = !empty($tag_data) && $tag_data->tag_type != '' ? $tag_data->tag_type : $kVal;
                }
            }
        }
        $data['selected_tag_list_name'] = $header_list;
        $data['selected_tag_list_key'] = $selectedTag;
        $table_name = "plc_floattable_".$resource_id;
        $table_columns = $this->IOTModel->fieldList($table_name);
        $dataArrayList = array();
        if(!empty($tag_id) && !empty($resource_id) && is_array($table_columns) && in_array($tag_id,$table_columns)){
            // $sql_q = "SELECT distinct(".$tag_id.")  FROM ".$table_name." order by created_at desc limit 2;";
            $sql_start_query = "SELECT * FROM ".$table_name." WHERE id IN (SELECT max(id)+1 FROM ".$table_name." GROUP BY ".$tag_id.") ORDER BY created_at DESC LIMIT 1;";
            // echo $sql_start_query;exit;
            $start_result = $this->db->query($sql_start_query)->row();
            // echo "<pre>";print_r($start_result);exit;
            // $result = $this->db->query($sql_q)->result();
            if(!empty($start_result)){
                $lastRow = "SELECT id,".$tag_id.",created_at FROM ".$table_name." order by created_at desc limit 1;";
                $last_result = $this->db->query($lastRow)->row();

                $dataArrayList['tagdata'] = $last_result->$tag_id;
                $start_time = !empty($start_result) ? $start_result->created_at : '';
                $end_time = !empty($last_result) ? $last_result->created_at : "";

                // $lastVal = isset($result[1]->$tag_id) ? $result[1]->$tag_id : 0;
                // $sql_q = "SELECT id,created_at FROM ".$table_name." where ".$tag_id." = ".$lastVal." order by created_at desc limit 1;";
                // $l_result = $this->db->query($sql_q)->row();
                if(!empty($selectedTag)){
                    foreach ($selectedTag as $st_key => $st_val) {
                        $tagAvg = $this->IOTModel->getAVGofTags($table_name,$st_val,$start_time,$end_time);
                        $dataArrayList[$header_list[$st_key]] = $tagAvg;
                    }
                }
                $time_span = 0;
                if(!empty($start_time) && !empty($end_time)){
                    $d1 = strtotime($start_time);
                    $d2 = strtotime($end_time);
                    $totalSecondsDiff = abs($d1-$d2);
                    $time_span = round($totalSecondsDiff/60);
                }
                $dataArrayList['time_span'] = $time_span;
                $dataArrayList['end_time'] = $end_time;
                $dataArrayList['start_time'] = $start_time;
            }
        }else{
            $dataArrayList["tagdata"] = "";
            $dataArrayList["time_span"] = "";
            $dataArrayList["end_time"] = "";
            $dataArrayList["start_time"] = "";
        }
        $data['data_dashboard'] = $dataArrayList;
        $data['resource_id'] = $resource_id;
        $data['tagid'] = substr($tag_id, 3);
        echo(json_encode(array($dataArrayList)));
        // $status = "success";
        // $message = "Boolean Tag Current Status.";
        // $techfiles = $data;
        // $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    public function resourceTopFill_get(){
        $module_id = $this->input->get("module_id");
        $location_id = $this->input->get("location_id");
        $user_id = $this->input->get("user_id");
        if(!$module_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
 //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        // echo "<pre>";print_r($decodedToken);exit();
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $company_id = $decodedToken->company_id;
        $data = array();
        $location_list = $this->SitefunctionIot->getModuleResourceList($module_id,"");
        if(!empty($location_list)){
            foreach ($location_list as $key => $row) {

                $formulakpi = $this->SitefunctionIot->get_data_by_id("tbl_formula_based_kpi","resource_id",$row->location_id,"*",array("module_id"=>$module_id,"top_fill"=>"1","status"=>"1","deleted_at"=>"0000-00-00 00:00:00"),"kpi_order","asc");
                if($row->default_image_status == '1'){
                  $location_list[$key]->resource_photo = site_url().'assets/image_used/default-machine.jpg';
                }else if($row->default_image_status == '2'){
                  $location_list[$key]->resource_photo = site_url().'uploads/resource/resource_photo/'.$row->resource_photo;
                }
                $b_topfill = $this->SitefunctionIot->get_data_by_id("tbl_tag_boolean_kpi","resource_id",$row->location_id,"tag_id,kpi_label,kpi_value,topfill,if_value,else_kpi_value,operator_type,if_color,else_color",array('topfill'=>'1','kpi_status'=>'1'));

                $topfillSum = $this->SitefunctionIot->get_data_by_id("tbl_boolean_tag_kpi","resource_id",$row->location_id,"*",array('label_topfill'=>'1','kpi_status'=>'1'));
                                                 
                $topfill = $this->SitefunctionIot->get_data_by_id("tbl_top_fill_kpi","resource_id",$row->location_id,"disp_status,tag_id,divided_by,disp_label",array(),"","","","row");
                $disp_label = "";
                if(!empty($topfill) && $topfill->disp_status == '1'){
                    $tagIds = $topfill->tag_id;
                    $divided_by = $topfill->divided_by;
                    $disp_label = $topfill->disp_label;
                    $tableName = "plc_floattable_".$row->location_id."_dashboard";
                    $tag_dta_avg = $this->IOTModel->getAvrageProduction($tableName,$tagIds);
                    if($divided_by > 0 && $tag_dta_avg != false ){
                        $prod_avg = round($tag_dta_avg / $divided_by,2);
                    }else{
                        $prod_avg = round($tag_dta_avg,2);
                    }
                }                          
                $resourceStatus = $this->SitefunctionIot->checkResourceStatus($row->location_id);
                if(!$resourceStatus){
                  $last_seen = $this->SitefunctionIot->checkLastSeenData($row->location_id);
                }else{
                  $last_seen = false;
                }

                $ic = 0;
                $resourceParameter = $this->SitefunctionIot->iotDashboardResourceTopFillParameters(array('resource_id'=>$row->location_id));
                if($resourceParameter) :
                    foreach($resourceParameter as $pKey=>$pValue) {
                        $resourceParameters = $this->ComputerVisionModel->resourceRawTableData(array('resource_id'=>$row->location_id, 'limit'=>1, 'start'=>0));
                        $tagID = 'tag'.$pValue->tag_id;
                        $counterLimit = $this->SitefunctionIot->get_data_by_id("analog_control_limits","tag_id",$pValue->tag_id,"tags,lower_limit,upper_limit,limit1,limit2",array(),"","","","row");
                        if($counterLimit->tags){
                            $tagCol = $counterLimit->tags;
                            $tagLimitValue = $resourceParameters[0]->$tagCol;
                            $lowerLimit = $tagLimitValue - (($tagLimitValue * $counterLimit->lower_limit)/100);
                            $upperLimit = $tagLimitValue + (($tagLimitValue * $counterLimit->upper_limit)/100);

                            $colorCode = 'red';
                            if( ($resourceParameters[0]->$tagID >= $lowerLimit) && ($resourceParameters[0]->$tagID <= $upperLimit) ) {
                                $colorCode = 'fa fa-check green';
                            }
                        } 
                        else{
                            $colorCode = 'red';
                            if($counterLimit->limit1 != NULL && $counterLimit->limit2 != NULL) {
                                if( ($resourceParameters[0]->$tagID >= $counterLimit->limit1) && ($resourceParameters[0]->$tagID <= $counterLimit->limit2) ) {
                                    $colorCode = 'fa fa-check green';
                                }
                            }
                        }
                        if(!$counterLimit) {
                            $colorCode = '';  
                        }
                        $countData = $this->db->query("SELECT count(*) as count FROM ank_trigger_push_notification as n left join alarms as a ON n.alarm_id = a.alarm_id left join ank_tags_label as l ON a.parameter_id = l.tag_id where a.resource_id = ".$row->location_id." and l.isalarm = '1' and DATE_FORMAT(n.created_at, '%Y-%m-%d') = CURDATE() order by id desc")->row();
                        if($pValue->parameter_name == 'boolean'){
                            $alias_val = $this->SitefunctionIot->get_data_by_id("tbl_boolean_tag_alias","tag_id",$pValue->tag_id,"actual_value,alias_value");
                            $last_val = !empty($resourceParameters[0]->$tagID) ? $resourceParameters[0]->$tagID : 0;
                            if(!empty($alias_val))
                            {
                                foreach ($alias_val as $ak => $avalue) {
                                    if($avalue->actual_value == $last_val){
                                        $alias_val_tot = $avalue->alias_value;
                                        break;
                                    }else{
                                        $alias_val_tot =  'N/A';
                                    }
                                }
                            }
                            else{
                                $alias_val_tot = $last_val;
                            }
                            $kpiArray[$ic]['kpi_label'] = !empty($pValue->tag_dashboard) ? $pValue->tag_dashboard : $pValue->default_label;
                            $kpiArray[$ic]['kpi_value'] = isset($alias_val_tot) ? (string)$alias_val_tot : "0";
                            $ic++;
                        }else{ 
                            $kpiArray[$ic]['kpi_label'] = !empty($pValue->tag_dashboard) ? $pValue->tag_dashboard : $pValue->default_label;
                            $kpiArray[$ic]['kpi_value'] = (string)$resourceParameters[0]->$tagID;
                            $ic++;
                        }
                    }
                endif;

                if(isset($disp_label) && $disp_label != '' && !empty($topfill)) :
                    $kpiArray[$ic]['kpi_label'] = $disp_label;
                    $kpiArray[$ic]['kpi_value'] = isset($prod_avg) && $prod_avg != false ? (string)$prod_avg : "0";
                    $ic++;
                endif;

                if(!empty($topfillSum)){
                    foreach ($topfillSum as $top_key => $top_val) {
                        $operator_type = !empty($top_val->tag_formula) ? $top_val->tag_formula : 'sum';
                        $array_arg = array('resource_id'=>$row->location_id,'kpi_type'=>$top_val->kpi_type,'kpi_tag'=>'tag'.$top_val->tag_id,"operator_type"=>$operator_type,'company_id'=>$company_id,'module_id'=>$module_id);
                        // echo "<pre>";print_r($array_arg);exit();
                        $top_sumkpi = $this->IOTModel->getSumOfKpi($array_arg);
                        $kpiArray[$ic]['kpi_label'] = $top_val->display_label;
                        $kpiArray[$ic]['kpi_value'] = isset($top_sumkpi) && $top_sumkpi != false ? (string)$top_sumkpi : "0";
                        $ic++;
                    }
                }

                if(!empty($formulakpi)) {
                    foreach ($formulakpi as $fkey => $fval) { 
                        $result_total = 0;
                        $tablenamen = "plc_floattable_".$fval->resource_id."_countbool"; 
                        $actual_tag = $fval->actual_production_tag;
                        $ideal__tag = $fval->ideal_production_tag;
                        if($fval->kpi_type == 'performance'){
                            $result_total = $this->IOTModel->performanceFormula($tablenamen,$actual_tag,$ideal__tag);
                        }
                        if($fval->kpi_type == 'availablity'){
                            $result_total = $this->IOTModel->availablityFormula($tablenamen,$actual_tag,$fval->resource_id);
                        }
                        if($fval->kpi_type == 'quality'){
                            $result_total = $this->IOTModel->qualityFormula($tablenamen,$actual_tag,$fval->resource_id);
                        }
                        if($fval->kpi_type == 'oee'){
                            $result_total = $this->IOTModel->oeeFormula($tablenamen,$fval->resource_id,$fval->group_id);
                        }
                        if($fval->kpi_type == 'downtime'){
                            $result_total = $this->IOTModel->downtimeFormula($tablenamen,$fval->resource_id);
                        }
                        $kpiArray[$ic]['kpi_label'] = $fval->kpi_label;
                        $kpiArray[$ic]['kpi_value'] = (string)$result_total;
                        $ic++;
                    } 
                } 

                if(!empty($b_topfill)){
                    foreach ($b_topfill as $b_key => $b_val) {
                        $kpitopfill_total = $this->IOTModel->getBooleanTagKPIData($row->location_id,$b_val->tag_id,$b_val->operator_type,$b_val->kpi_value,$b_val->if_value,$b_val->else_kpi_value);
                        $text_color = $b_val->if_color;
                        if($kpitopfill_total == $b_val->else_kpi_value){
                            $text_color = $b_val->else_color;
                        }

                        $kpiArray[$ic]['kpi_label'] = $b_val->kpi_label;
                        $kpiArray[$ic]['kpi_value'] = isset($kpitopfill_total) && $kpitopfill_total != false ? (string)$kpitopfill_total : "0";
                        $ic++;

                    }
                }
                $location_list[$key]->dashboard_url = site_url('admin/iot/dashboard/new').'?resource_id='.$row->location_id.'&module_id='.$module_id;
                $location_list[$key]->kpi_list =  $kpiArray;
            }
        }

        $data['location_list'] = $location_list;
        $status = "success";
        $message = "Dashboard Count listed.";
        $techfiles = $data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
}