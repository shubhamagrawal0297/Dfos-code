<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
//session_start();
ini_set('max_execution_time', 300); //300 seconds = 5 minutes
class WebDashboardController extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('IOTModel');
        $this->load->model("ModuleModel");
        $this->load->model("ComputerVisionModel");

        $this->user_id = $this->session->userdata("is_user_logged_in") ['USER_ID'];
        $this->module_id = $this->session->userdata("is_user_logged_in") ['module_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in") ['USER_ROLE'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
        $this->company_id = $this->session->userdata('company_data') ['company_id'];
    }
    public function dashboard(){
        $resource_id = $this->input->get('resource_id');
        $module_id = $this->input->get('module_id');
        if(isset($module_id) && $module_id != ''){
            $this->module_id = $module_id;
        }
        $headerList = array();
        $dataList = array();
        $chartList = array();
        $chartList2 = array();
        $headerArray = array();
        $data['selectedModule'] = $this->Sitefunction->getIdWiseData('modules','module_id',$this->module_id);
        $this->company_id = !empty($data['selectedModule']) ? $data['selectedModule']->company_id : 0;
        $data['location_list'] = $this->IOTModel->getLocationList($this->company_id);
        
        if(isset($resource_id) && $resource_id > 0){
            $table_name = "plc_floattable_".$resource_id."_dashboard";
            if(!empty($data['selectedModule']) && $data['selectedModule']->row_table_reporting == '0'){
                $table_name_temp = "plc_floattable_".$resource_id;
            }else{
                $table_name_temp = "plc_floattable_".$resource_id."_countbool"; 
            }
        }else{
            $location_id = !empty($data['location_list']) ? $data['location_list'][0]->location_id : 0;
            if($location_id > 0){
                $table_name = "plc_floattable_".$location_id."_dashboard";
                if(!empty($data['selectedModule']) && $data['selectedModule']->row_table_reporting == '0'){
                    $table_name_temp = "plc_floattable_".$location_id;
                }else{
                    $table_name_temp = "plc_floattable_".$location_id."_countbool";
                }
                $resource_id = $location_id;
            }
        }
        $kpiLabelArray = array();
        $graphLabelArray = array();
        $gaugeChartLabel = array();
        $piearray = array();
        $chartGroupArray = array();
        $complexKpi = array();
        $dataArray = array();
        $spcArray = array();
        $calculationKPI = array();

        if(!empty($resource_id) && $resource_id > 0){
            $todate = date('Y-m-d');
            $kpi_label = $this->IOTModel->iotKPIDashboardLabel($resource_id,'asc');
            $boolean_label = $this->IOTModel->getBooleanKpiLabelNew($resource_id);
            $graph_label = $this->IOTModel->iotGraphDashboardLabel($resource_id,'asc');
            $gauge_label = $this->IOTModel->gaugeChartLabel_temp($resource_id,'asc');
            $pie_chart = $this->IOTModel->getTagListDatatypewise($resource_id);
            $chart_group = $this->IOTModel->getAnkTagChartList($resource_id,$this->module_id);
            $complex_kpi = $this->IOTModel->getComplexKpi($resource_id,$this->module_id);
            $booleankpi = $this->IOTModel->getBooleanKpi($resource_id);
            $groupLabel = $this->IOTModel->getGroupList($resource_id,$this->module_id);
            $spcKpiLabel = $this->IOTModel->getSPCKpiList($resource_id);

            if(!empty($groupLabel)){
                foreach ($groupLabel as $gkey => $grow) {
                    $unit_graphList = $this->functionGetUnitGraph($resource_id,$grow->group_id);
                    $unit_kpiList = $this->functionGetUnitKPI($resource_id,$grow->group_id);
                    $group_label = $this->kpiLabelList($resource_id,$grow->group_id);
                    $booleanKPINew = $this->booleanKPILabelNew($resource_id,$grow->group_id);
                    $boolean_kpi = $this->booleankpiLabelList($resource_id,$grow->group_id);
                    $spcKpi = $this->spcKpiList($resource_id,$grow->group_id);
                    $gauge_list = $this->gaugeLabelList($resource_id,$grow->group_id);
                    $chart_list = $this->chartLabelList($resource_id,$grow->group_id);
                    $group_chart = $this->groupCharList($resource_id,$grow->group_id);
                    $complexList = $this->complexKpiList($resource_id,$grow->group_id);
                    $limit_graph = $this->limitGraphList($resource_id,$grow->group_id);
                    $formulakpi = $this->formulaBaseKPI($resource_id,$grow->group_id);

                    $groupLabel[$gkey]->labelList = $group_label;
                    $groupLabel[$gkey]->boolean_kpi = $boolean_kpi;
                    $groupLabel[$gkey]->booleanKPINew = $booleanKPINew;
                    $groupLabel[$gkey]->gaugeList = $gauge_list;
                    $groupLabel[$gkey]->chartList = $chart_list;
                    $groupLabel[$gkey]->group_chart = $group_chart;
                    $groupLabel[$gkey]->complexList = $complexList;
                    $groupLabel[$gkey]->limit_graph = $limit_graph;
                    $groupLabel[$gkey]->spcKpi = $spcKpi;
                    $groupLabel[$gkey]->unitgraph = $unit_graphList;
                    $groupLabel[$gkey]->unitkpiList = $unit_kpiList;
                    $groupLabel[$gkey]->formulakpi = $formulakpi;
                }
            }
            // echo "<pre>";print_r($groupLabel);exit();
            if(!empty($graph_label)){
                $i_counter = 0;
                foreach ($graph_label as $g_key => $g_row) {

                    $tag_link = !empty($g_row->tag_link) ? $g_row->tag_link : '';
                    $is_live = !empty($g_row->is_live) ? $g_row->is_live : '';
                    if($g_row->parameter_name == 'analog' && $g_row->tag_classification == 'Sensor'){
                        $alalog_control_limit = $this->Sitefunction->getIdWiseData("analog_control_limits","tag_id",$g_row->tag_id);
                        $control_limit = array();
                        if(!empty($alalog_control_limit)){
                            // echo "<pre>";print_r($alalog_control_limit);exit();
                             $j_counter = 0;
                            foreach ($alalog_control_limit as $key => $value) {
                                if($key != 'id' && $key != 'is_deviation' && $key != 'tag_id' && $key != 'created_at' && $key != 'lower_limit' && $key != 'upper_limit' && $key != 'islinespeed' && $key != 'linespeed_limit' && $key != 'tags' && !is_null($value)){
                                    if(!empty($value) && $value != ''){
                                        $control_limit[$j_counter]['label'] = $key.'('.$value.')';
                                        $control_limit[$j_counter]['value'] = $value;
                                        $j_counter++;
                                    }
                                    
                                }
                            }

                        }
                        if($g_row->graph_trend_label_status == '1'){
                            $i_counter++;
                            $columns = "tag".$g_row->tag_id;
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$g_row->tag_id);
                            $controlLimit = $this->Sitefunction->getIdWiseData("analog_control_limits","tag_id",$g_row->tag_id);
                            $control_limit_temp = array();
                            if(!empty($controlLimit)){
                                if(!empty($controlLimit->tags) && $controlLimit->tags != '' && !empty($controlLimit->lower_limit) && !empty($controlLimit->upper_limit)){
                                    $lower_limit = $controlLimit->lower_limit;
                                    $upper_limit = $controlLimit->upper_limit;
                                    $tags_data = $controlLimit->tags;
                                    $limitArray = $this->IOTModel->getLastHourData($table_name_temp,$tags_data,"","200",$todate,"row","dashboard");
                                    if(!empty($limitArray)){
                                        $dataArray_min = array();
                                        $dataArray_max = array();
                                        foreach ($limitArray as $limit_key => $limit_row) {
                                            $var_data = (float)$limit_row->tdata;
                                            $per_val_min = ($var_data * $lower_limit / 100);
                                            $per_val_max = ($var_data * $upper_limit / 100);
                                            $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                            $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                        }
                                        $control_limit_temp[0]['label'] = 'Limit Min';
                                        $control_limit_temp[0]['value'] = $dataArray_min;
                                        $control_limit_temp[1]['label'] = 'Limit Max';
                                        $control_limit_temp[1]['value'] = $dataArray_max;
                                    }
                                }else if(!empty($controlLimit->lower_limit) && !empty($controlLimit->upper_limit)){
                                    $lower_limit = $controlLimit->lower_limit;
                                    $upper_limit = $controlLimit->upper_limit;
                                    $limitArray = $this->IOTModel->getLastHourData($table_name_temp,$columns,"","200",$todate,"row","dashboard");
                                    if(!empty($limitArray)){
                                        $dataArray_min = array();
                                        $dataArray_max = array();
                                        foreach ($limitArray as $limit_key => $limit_row) {
                                            $var_data = (float)$limit_row->tdata;
                                            $per_val_min = ($var_data * $lower_limit / 100);
                                            $per_val_max = ($var_data * $upper_limit / 100);
                                            $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                            $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                        }
                                        $control_limit_temp[0]['label'] = 'Limit Min';
                                        $control_limit_temp[0]['value'] = $dataArray_min;
                                        $control_limit_temp[1]['label'] = 'Limit Max';
                                        $control_limit_temp[1]['value'] = $dataArray_max;
                                    }
                                } else{
                                    $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                                }
                                $graphLabelArray[$i_counter]['analoglimit'] = $control_limit_temp;
                                // echo "<pre>";print_r($graphLabelArray[$i_counter]['analoglimit']);exit();
                            }else{
                                $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                            }
                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name_temp,$columns,"","200",$todate,"row","dashboard");
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                            
                            $graphLabelArray[$i_counter]['change_option'] = false;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "analog_sensor_graph_trend";
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph1';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;

                        }
                        if($g_row->graph_trend_label_second_status == '1'){
                            $i_counter++;
                            $columns_avg = "tag".$g_row->tag_id."_avg";
                            $columns_max = "tag".$g_row->tag_id."_max";
                            $columns_min = "tag".$g_row->tag_id."_min";
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$g_row->tag_id);
                            $data_array = array();
                            $data_array[1]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type.' Avg' : $columns_avg;
                            $data_array[1]['data'] = $this->IOTModel->getLastHourData($table_name,$columns_avg,"multiple","24",$todate,"dashboard");
                            // echo $this->db->last_query();exit();
                            $data_array[2]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type.' Max' : $columns_max;
                            $data_array[2]['data'] = $this->IOTModel->getLastHourData($table_name,$columns_max,"multiple","24",$todate,"dashboard");

                            $data_array[3]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type.' Min' : $columns_min;
                            $data_array[3]['data'] = $this->IOTModel->getLastHourData($table_name,$columns_min,"multiple","24",$todate,"dashboard");
                            
                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            // $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['dataArray'] = $data_array;
                            $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                            $graphLabelArray[$i_counter]['change_option'] = false;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "analog_sensor_graph_trend_second";
                            $graphLabelArray[$i_counter]['type'] = 'multiple';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                            // echo "<pre>";print_r($graphLabelArray[$i_counter]);exit();
                        }
                    }else if($g_row->parameter_name == 'analog' && $g_row->tag_classification == 'Manual'){
                        // echo "<pre>";print_r($alalog_control_limit);exit();
                        $alalog_control_limit = $this->Sitefunction->getIdWiseData("analog_control_limits","tag_id",$g_row->tag_id);
                        $control_limit = array();
                        if(!empty($alalog_control_limit)){
                             $j_counter = 0;
                            foreach ($alalog_control_limit as $key => $value) {
                                if($key != 'id' && $key != 'is_deviation' && $key != 'tag_id' && $key != 'created_at' && $key != 'lower_limit' && $key != 'upper_limit' && $key != 'islinespeed' && $key != 'linespeed_limit' && $key != 'tags' && !is_null($value)){
                                    if(!empty($value) && $value != ''){
                                        $control_limit[$j_counter]['label'] = $key.'('.$value.')';
                                        $control_limit[$j_counter]['value'] = $value;
                                        $j_counter++;
                                    }
                                    
                                }
                            }

                        }
                        if($g_row->graph_trend_label_second_status == '1'){
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$g_row->tag_id);
                            $i_counter++;
                            $columns = "tag".$g_row->tag_id."_avg";
                            
                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            // $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name,$columns,"","24",$todate,"dashboard");
                            $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                            $graphLabelArray[$i_counter]['change_option'] = false;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "analog_manual_graph_trend_second";
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                    }else if($g_row->parameter_name == 'counter' && $g_row->tag_classification == 'Sensor'){
                        if($g_row->graph_trend_label_status == '1'){
                            $i_counter++;
                            $controlLimit = $this->Sitefunction->getIdWiseData("analog_control_limits","tag_id",$g_row->tag_id);
                            $control_limit_temp = array();
                            if(!empty($controlLimit)){
                                if(!empty($controlLimit->tags) && $controlLimit->tags != '' && !empty($controlLimit->lower_limit) && !empty($controlLimit->upper_limit)){
                                    $lower_limit = $controlLimit->lower_limit;
                                    $upper_limit = $controlLimit->upper_limit;
                                    $tags_data = $controlLimit->tags;
                                    $limitArray = $this->IOTModel->getLastHourData($table_name_temp,$tags_data,"","200",$todate,"row","dashboard");
                                    if(!empty($limitArray)){
                                        $dataArray_min = array();
                                        $dataArray_max = array();
                                        foreach ($limitArray as $limit_key => $limit_row) {
                                            $var_data = (float)$limit_row->tdata;
                                            $per_val_min = ($var_data * $lower_limit / 100);
                                            $per_val_max = ($var_data * $upper_limit / 100);
                                            $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                            $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                        }
                                        $control_limit_temp[0]['label'] = 'Limit Min';
                                        $control_limit_temp[0]['value'] = $dataArray_min;
                                        $control_limit_temp[1]['label'] = 'Limit Max';
                                        $control_limit_temp[1]['value'] = $dataArray_max;
                                    }
                                }else if(!empty($controlLimit->lower_limit) && !empty($controlLimit->upper_limit)){
                                    $lower_limit = $controlLimit->lower_limit;
                                    $upper_limit = $controlLimit->upper_limit;
                                    $limitArray = $this->IOTModel->getLastHourData($table_name_temp,$columns,"","200",$todate,"row","dashboard");
                                    if(!empty($limitArray)){
                                        $dataArray_min = array();
                                        $dataArray_max = array();
                                        foreach ($limitArray as $limit_key => $limit_row) {
                                            $var_data = (float)$limit_row->tdata;
                                            $per_val_min = ($var_data * $lower_limit / 100);
                                            $per_val_max = ($var_data * $upper_limit / 100);
                                            $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                            $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                        }
                                        $control_limit_temp[0]['label'] = 'Limit Min';
                                        $control_limit_temp[0]['value'] = $dataArray_min;
                                        $control_limit_temp[1]['label'] = 'Limit Max';
                                        $control_limit_temp[1]['value'] = $dataArray_max;
                                    }
                                } else{
                                    $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                                }
                                $graphLabelArray[$i_counter]['analoglimit'] = $control_limit_temp;
                            }else{
                                $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                            }
                            $columns = "tag".$g_row->tag_id;
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$g_row->tag_id);
                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name_temp,$columns,"","200",$todate,"row");
                            $graphLabelArray[$i_counter]['change_option'] = true;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "counter_sensor_graph_trend";
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph1';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                        if($g_row->graph_trend_label_second_status == '1'){
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$g_row->tag_id);
                            $i_counter++;
                            $columns = "tag".$g_row->tag_id;
                            
                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            // $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name,$columns,"","24",$todate,"dashboard");
                            $graphLabelArray[$i_counter]['change_option'] = true;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "counter_sensor_graph_trend_second";
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                    }else if($g_row->parameter_name == 'counter' && $g_row->tag_classification == 'Manual'){
                        if($g_row->graph_trend_label_second_status == '1'){
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$g_row->tag_id);
                            $i_counter++;
                            $columns = "tag".$g_row->tag_id;
                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            // $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name,$columns,"","24",$todate,"dashboard");
                            $graphLabelArray[$i_counter]['change_option'] = true;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "counter_manual_graph_trend_second";
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                    }
                }
            }
            if(!empty($kpi_label)){
                $j_counter = 0;
                foreach ($kpi_label as $key => $value) {
                    $tags = !empty($value->tags) ? 'tag'.$value->tags : '';
                    $tag_link = !empty($value->tag_link) ? $value->tag_link : '';
                    $kpi_resize = !empty($value->kpi_resize) ? $value->kpi_resize : '';
                    $label_limit = !empty($value->label_limit) ? (int)$value->label_limit : 0;
                    $label_limit_max = !empty($value->label_limit_max) ? (int)$value->label_limit_max : 0;
                    $lowar_limit = !empty($value->lowar_limit) ? (float)$value->lowar_limit : 0;
                    $uppar_limit = !empty($value->uppar_limit) ? (float)$value->uppar_limit : 0;
                    $dataType = false;
                    if(!empty($value->parameter_datatype)){

                    }
                    if($dataType == false){

                    // }else{
                        if($value->parameter_name == 'analog' && $value->tag_classification == 'Sensor' || $value->parameter_name == 'boolean'){
                            if($value->tag_dashboard_status == '1'){
                                $columns = "tag".$value->tag_id;
                                $lastValue = $this->IOTModel->lastDataRow($table_name_temp,$columns);
                                $j_counter++;
                                $kpiLabelArray[$j_counter]['col'] = $value->tag_dashboard;
                                $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                                $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                                $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                                if(!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)){
                                    $last_row_val = 0;
                                    if(!empty($tags) && $tags != ''){
                                        $last_row_val = $this->IOTModel->lastDataRow($table_name_temp,$tags);
                                    }else{
                                        $last_row_val = $lastValue;
                                    }
                                    $valUpperPer = ($last_row_val * $uppar_limit / 100); 
                                    $valLowarPer = ($last_row_val * $lowar_limit / 100); 
                                    $kpiLabelArray[$j_counter]['label_limit']=($last_row_val - $valLowarPer);
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                                }else{
                                    $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                                }
                            }
                            if($value->tag_avg_status == '1'){
                                $columns = "tag".$value->tag_id."_avg";
                                $lastValue = $this->IOTModel->lastDataRow($table_name,$columns);
                                $j_counter++;
                                $kpiLabelArray[$j_counter]['col'] = $value->tag_avg;
                                $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                                $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                                $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                                if(!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)){
                                    $last_row_val = 0;
                                    if(!empty($tags) && $tags != ''){
                                        $last_row_val = $this->IOTModel->lastDataRow($table_name,$tags);
                                    }else{
                                        $last_row_val = $lastValue;
                                    }
                                    $valUpperPer = ($last_row_val * $uppar_limit / 100); 
                                    $valLowarPer = ($last_row_val * $lowar_limit / 100); 
                                    $kpiLabelArray[$j_counter]['label_limit']=($last_row_val - $valLowarPer);
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                                }else{
                                    $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                                }
                            }
                            if($value->tag_max_status == '1'){
                                $columns = "tag".$value->tag_id."_max";
                                $lastValue = $this->IOTModel->lastDataRow($table_name,$columns);
                                $j_counter++;
                                $kpiLabelArray[$j_counter]['col'] = $value->tag_max;
                                $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                                $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                                $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                                if(!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)){
                                    $last_row_val = 0;
                                    if(!empty($tags) && $tags != ''){
                                        $last_row_val = $this->IOTModel->lastDataRow($table_name,$tags);
                                    }else{
                                        $last_row_val = $lastValue;
                                    }
                                    $valUpperPer = ($last_row_val * $uppar_limit / 100); 
                                    $valLowarPer = ($last_row_val * $lowar_limit / 100); 
                                    $kpiLabelArray[$j_counter]['label_limit'] =($last_row_val - $valLowarPer);
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                                }else{
                                    $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                                }
                            }
                            if($value->tag_min_status == '1'){
                                $columns = "tag".$value->tag_id."_min";
                                $lastValue = $this->IOTModel->lastDataRow($table_name,$columns);
                                $j_counter++;
                                $kpiLabelArray[$j_counter]['col'] = $value->tag_min;
                                $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                                $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                                $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                                if(!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)){
                                    $last_row_val = 0;
                                    if(!empty($tags) && $tags != ''){
                                        $last_row_val = $this->IOTModel->lastDataRow($table_name,$tags);
                                    }else{
                                        $last_row_val = $lastValue;
                                    }
                                    $valUpperPer = ($last_row_val * $uppar_limit / 100); 
                                    $valLowarPer = ($last_row_val * $lowar_limit / 100); 
                                    $kpiLabelArray[$j_counter]['label_limit'] =($last_row_val - $valLowarPer);
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                                }else{
                                    $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                                }
                            }
                        }else if($value->parameter_name == 'analog' && $value->tag_classification == 'Manual'){
                            if($value->tag_avg_status == '1'){
                                $columns = "tag".$value->tag_id."_avg";
                                $lastValue = $this->IOTModel->lastDataRow($table_name,$columns);
                                $j_counter++;
                                $kpiLabelArray[$j_counter]['col'] = $value->tag_avg;
                                $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                                $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                                $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                                if(!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)){
                                    $last_row_val = 0;
                                    if(!empty($tags) && $tags != ''){
                                        $last_row_val = $this->IOTModel->lastDataRow($table_name,$tags);
                                    }else{
                                        $last_row_val = $lastValue;
                                    }
                                    $valUpperPer = ($last_row_val * $uppar_limit / 100); 
                                    $valLowarPer = ($last_row_val * $lowar_limit / 100); 
                                    $kpiLabelArray[$j_counter]['label_limit'] =($last_row_val - $valLowarPer);
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                                }else{
                                    $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                                }
                            }
                        }else if($value->parameter_name == 'counter' && $value->tag_classification == 'Sensor'){
                            if($value->tag_dashboard_status == '1'){
                                $columns = "tag".$value->tag_id;
                                $lastValue = $this->IOTModel->lastDataRow($table_name_temp,$columns);
                                $j_counter++;
                                $kpiLabelArray[$j_counter]['col'] = $value->tag_dashboard;
                                $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                                $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                                $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                                if(!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)){
                                    $last_row_val = 0;
                                    if(!empty($tags) && $tags != ''){
                                        $last_row_val = $this->IOTModel->lastDataRow($table_name_temp,$tags);
                                    }else{
                                        $last_row_val = $lastValue;
                                    }
                                    $valUpperPer = ($last_row_val * $uppar_limit / 100); 
                                    $valLowarPer = ($last_row_val * $lowar_limit / 100); 
                                    $kpiLabelArray[$j_counter]['label_limit']=($last_row_val - $valLowarPer);
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                                }else{
                                    $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                                }
                            }
                            if($value->tag_label_status == '1'){
                                $columns = "tag".$value->tag_id;
                                $lastValue = $this->IOTModel->lastDataRow($table_name,$columns);
                                $j_counter++;
                                $kpiLabelArray[$j_counter]['col'] = $value->tag_label;
                                $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                                $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                                $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                                if(!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)){
                                    $last_row_val = 0;
                                    if(!empty($tags) && $tags != ''){
                                        $last_row_val = $this->IOTModel->lastDataRow($table_name,$tags);
                                    }else{
                                        $last_row_val = $lastValue;
                                    }
                                    $valUpperPer = ($last_row_val * $uppar_limit / 100); 
                                    $valLowarPer = ($last_row_val * $lowar_limit / 100); 
                                    $kpiLabelArray[$j_counter]['label_limit'] =($last_row_val - $valLowarPer);
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                                }else{
                                    $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                                }
                            }

                        }else if($value->parameter_name == 'counter' && $value->tag_classification == 'Manual'){
                            if($value->tag_label_status == '1'){
                                $columns = "tag".$value->tag_id;
                                $lastValue = $this->IOTModel->lastDataRow($table_name,$columns);
                                $j_counter++;
                                $kpiLabelArray[$j_counter]['col'] = $value->tag_label;
                                $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                                $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                                $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                                if(!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)){
                                    $last_row_val = 0;
                                    if(!empty($tags) && $tags != ''){
                                        $last_row_val = $this->IOTModel->lastDataRow($table_name,$tags);
                                    }else{
                                        $last_row_val = $lastValue;
                                    }
                                    $valUpperPer = ($last_row_val * $uppar_limit / 100); 
                                    $valLowarPer = ($last_row_val * $lowar_limit / 100); 
                                    $kpiLabelArray[$j_counter]['label_limit']=($last_row_val - $valLowarPer);
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                                }else{
                                    $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                                }
                            }
                        }
                    }
                    
                }
            }
            if(!empty($gauge_label)){
                $g_counter = 0;
                foreach ($gauge_label as $key => $value) {
                    $tag_link = !empty($value->tag_link) ? $value->tag_link : '';
                    $is_live = !empty($value->is_live) ? $value->is_live : '';
                    if($value->parameter_name == 'analog' && $value->tag_classification == 'Sensor' || $value->parameter_name == 'boolean'){
                        if($value->tag_dashboard_status == '1'){
                            $columns = "tag".$value->tag_id;
                            $lastValue = $this->IOTModel->lastDataRow($table_name_temp,$columns);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_dashboard;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if(!empty($value->lower_limit) && !empty($value->upper_limit)){
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            }else{
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if(!empty($value->max_val) && $value->max_val != ''){
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                }else{
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if($last_val > 0){
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    }else{
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                    
                                }
                            }
                            
                        }
                        if($value->tag_avg_status == '1'){
                            $columns = "tag".$value->tag_id."_avg";
                            $lastValue = $this->IOTModel->lastDataRow($table_name,$columns);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_avg;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            if(!empty($value->lower_limit) && !empty($value->upper_limit)){
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            }else{
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if(!empty($value->max_val) && $value->max_val != ''){
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                }else{
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if($last_val > 0){
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    }else{
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                    
                                }
                            }
                        }
                        if($value->tag_max_status == '1'){
                            $columns = "tag".$value->tag_id."_max";
                            $lastValue = $this->IOTModel->lastDataRow($table_name,$columns);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_max;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                             if(!empty($value->lower_limit) && !empty($value->upper_limit)){
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            }else{
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if(!empty($value->max_val) && $value->max_val != ''){
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                }else{
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if($last_val > 0){
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    }else{
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                    
                                }
                            }
                        }
                        if($value->tag_min_status == '1'){
                            $columns = "tag".$value->tag_id."_min";
                            $lastValue = $this->IOTModel->lastDataRow($table_name,$columns);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_min;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            if(!empty($value->lower_limit) && !empty($value->upper_limit)){
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            }else{
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if(!empty($value->max_val) && $value->max_val != ''){
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                }else{
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if($last_val > 0){
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    }else{
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                    
                                }
                            }
                        }
                    }else if($value->parameter_name == 'analog' && $value->tag_classification == 'Manual'){
                        if($value->tag_avg_status == '1'){
                            $columns = "tag".$value->tag_id."_avg";
                            $lastValue = $this->IOTModel->lastDataRow($table_name,$columns);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_avg;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            if(!empty($value->lower_limit) && !empty($value->upper_limit)){
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            }else{
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if(!empty($value->max_val) && $value->max_val != ''){
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                }else{
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if($last_val > 0){
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    }else{
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                    
                                }
                            }
                        }
                    }else if($value->parameter_name == 'counter' && $value->tag_classification == 'Sensor'){
                        if($value->tag_dashboard_status == '1'){
                            $columns = "tag".$value->tag_id;
                            // echo $columns;exit;
                            $lastValue = $this->IOTModel->lastDataRow($table_name_temp,$columns);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_dashboard;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if(!empty($value->lower_limit) && !empty($value->upper_limit)){
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            }else{
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if(!empty($value->max_val) && $value->max_val != ''){
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                }else{
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if($last_val > 0){
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    }else{
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }       
                                }
                            }
                        }
                        if($value->tag_label_status == '1'){
                            $columns = "tag".$value->tag_id;
                            $lastValue = $this->IOTModel->lastDataRow($table_name,$columns);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_label;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            if(!empty($value->lower_limit) && !empty($value->upper_limit)){
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            }else{
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if(!empty($value->max_val) && $value->max_val != ''){
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                }else{
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if($last_val > 0){
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    }else{
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }       
                                }
                            }
                        }

                    }else if($value->parameter_name == 'counter' && $value->tag_classification == 'Manual'){
                        if($value->tag_label_status == '1'){
                            $columns = "tag".$value->tag_id;
                            $lastValue = $this->IOTModel->lastDataRow($table_name,$columns);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_label;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            // $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if(!empty($value->lower_limit) && !empty($value->upper_limit)){
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            }else{
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if(!empty($value->max_val) && $value->max_val != ''){
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                }else{
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if($last_val > 0){
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    }else{
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }       
                                }
                            }
                        }
                    }
                }
            }
            if(!empty($pie_chart)){
                foreach ($pie_chart as $p_key => $p_row) {
                    $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$p_row->tag_id);
                    $columns = "tag".$p_row->tag_id;

                    $total_count = $this->IOTModel->getTotalSumTagWise($table_name,$columns,$todate);
                    if(!empty($total_count) && $total_count > 0){
                        $piearray[$p_key]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                        // $todate
                        $piearray[$p_key]['data_total'] =$total_count;
                        $piearray[$p_key]['tag_id'] = $p_row->tag_id;
                        $piearray[$p_key]['label_id'] = $p_row->label_id;
                        $piearray[$p_key]['parameter_name'] = $p_row->parameter_name;
                        $piearray[$p_key]['tag_classification'] = $p_row->tag_classification;
                    }
                    
                }
            }

            if(!empty($chart_group)){
                $i_counter = 0;
                foreach ($chart_group as $g_key => $c_row) {
                    if($c_row->tags_ids != ""){
                        $tag_ids = explode(",",$c_row->tags_ids);
                        if(!empty($tag_ids)){
                            if(!empty($c_row->graph_type) && $c_row->graph_type == 'row'){
                                $array_data = array();
                                $analog_array = array();
                                foreach ($tag_ids as $key_id => $ids) {
                                    $i_counter++;
                                    $column_name = "tag".$ids;
                                    $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$ids);
                                    $array_data[$key_id]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns_avg;
                                    $post = array("table"=>$table_name_temp,"select"=>$column_name,"graph_type"=>"multiple","limit"=>"","fromdate"=>$todate,"todate"=>$todate);
                                    // ,"x_axis"=>"datetime"
                                    $array_data[$key_id]['data'] = $this->IOTModel->rowTableData($post);
                                }
                                $analog_array[0]['label'] = 'Limit Min';
                                $analog_array[0]['value'] = $c_row->limit_min;
                                $analog_array[1]['label'] = 'Limit Max';
                                $analog_array[1]['value'] = $c_row->limit_max;
                                $chartGroupArray[$g_key]['graph_label'] = $c_row->chart_title;
                                $chartGroupArray[$g_key]['second_scale'] = $c_row->second_scale;
                                $chartGroupArray[$g_key]['dataArray'] = $array_data;
                                $chartGroupArray[$g_key]['chart_id'] = $c_row->chart_id;
                                $chartGroupArray[$g_key]['group_id'] = $c_row->group_id;
                                $chartGroupArray[$g_key]['limit'] = $analog_array;
                            }else{
                                $array_data = array();
                                $analog_array = array();
                                $iik_counter = 0;
                                $todate = date('Y-m-d');
                                foreach ($tag_ids as $key_id => $ids) {
                                    $columns_avg = "tag".$ids."_avg";
                                    $columns_max = "tag".$ids."_max";
                                    $columns_min = "tag".$ids."_min";
                                    $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$ids);

                                    $iik_counter++;
                                    $array_data[$iik_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type.' Avg' : $columns_avg;
                                    $array_data[$iik_counter]['data'] = $this->IOTModel->getLastHourData($table_name,$columns_avg,"multiple","24",$todate,"dashboard");
                                }
                                $analog_array[0]['label'] = 'Limit Min';
                                $analog_array[0]['value'] = $c_row->limit_min;
                                $analog_array[1]['label'] = 'Limit Max';
                                $analog_array[1]['value'] = $c_row->limit_max;
                                $chartGroupArray[$g_key]['graph_label'] = $c_row->chart_title;
                                $chartGroupArray[$g_key]['second_scale'] = $c_row->second_scale;
                                $chartGroupArray[$g_key]['dataArray'] = $array_data;
                                $chartGroupArray[$g_key]['chart_id'] = $c_row->chart_id;
                                $chartGroupArray[$g_key]['group_id'] = $c_row->group_id;
                                $chartGroupArray[$g_key]['limit'] = $analog_array;
                            }
                        }
                    }           
                }
                
            }
            if(!empty($complex_kpi)){
                $sql = "SELECT * FROM ".$table_name_temp;
                // $k_count = count($complex_kpi);
                $jk_count = 0;
                $kpi_lbl = "";
                $kpi_val = "";
                $kpi_else_val = "";
                foreach ($complex_kpi as $kkey => $krow) {
                    $kpi_lbl = $krow->tag_disp_label;
                    $kpi_val = $krow->tag_disp_val;
                    $kpi_else_val = $krow->tag_disp_else_val;
                    // $k_count--;
                    $columnName = 'tag'.$krow->tag_id;
                    if($jk_count == 0){
                        $sql .= " WHERE ".$columnName." ".$krow->operator." ".$krow->tag_val;
                    }else{
                        $sql .= " AND ".$columnName." ".$krow->operator." ".$krow->tag_val;
                    }
                    $jk_count++;
                }
                $result = $this->db->query($sql);
                if($result->num_rows() > 0){
                    $complexKpi[0]['kpi_lbl'] = $kpi_lbl;
                    $complexKpi[0]['kpi_val'] = $kpi_val;
                }else{
                    $complexKpi[0]['kpi_lbl'] = $kpi_lbl;
                    $complexKpi[0]['kpi_val'] = $kpi_else_val;
                }
                // echo $sql;exit();
            }

            if(!empty($booleankpi) && $booleankpi != false){
                foreach ($booleankpi as $key => $value) {
                    $columns = "tag".$value->tag_id;
                    $tag_operator = $value->operator_type;
                    $boolean_val = $value->kpi_value;
                    $background_color = "#FFFFFF";
                    $lastValue = $this->IOTModel->lastDataRow($table_name_temp,$columns);
                    if($lastValue != '' && $boolean_val != '' && !empty($tag_operator)){
                        if($tag_operator == '='){
                            if($lastValue == $boolean_val){
                                $dataArray[$key]['kpi_value'] = $value->if_value;
                                $background_color = $value->if_color;
                            }else{
                                $dataArray[$key]['kpi_value'] = $value->else_kpi_value;
                                $background_color = $value->else_color;
                            }
                        }
                        if($tag_operator == '!='){
                            if($lastValue != $boolean_val){
                                $dataArray[$key]['kpi_value'] = $value->if_value;
                                $background_color = $value->if_color;
                            }else{
                                $dataArray[$key]['kpi_value'] = $value->else_kpi_value;
                                $background_color = $value->else_color;
                            }
                        }
                        if($tag_operator == '<='){
                            if($lastValue <= $boolean_val){
                                $dataArray[$key]['kpi_value'] = $value->if_value;
                                $background_color = $value->if_color;
                            }else{
                                $dataArray[$key]['kpi_value'] = $value->else_kpi_value;
                                $background_color = $value->else_color;
                            }
                        }
                        if($tag_operator == '>='){
                            if($lastValue >= $boolean_val){
                                $dataArray[$key]['kpi_value'] = $value->if_value;
                                $background_color = $value->if_color;
                            }else{
                                $dataArray[$key]['kpi_value'] = $value->else_kpi_value;
                                $background_color = $value->else_color;
                            }
                        }
                        $dataArray[$key]['kpi_label'] = $value->kpi_label;
                        $dataArray[$key]['tag_color'] = $background_color;
                    }
                    
                }
            }
            // echo "<pre>";print_r($dataArray);exit();
            if(!empty($spcKpiLabel) && $spcKpiLabel != false){
                foreach ($spcKpiLabel as $key => $value) {
                    $spcArray[$key]['label'] = !empty($value->spc_label) ? $value->spc_label : '';
                    $columns = "tag".$value->tag_id."_dev"; //tag202_dev
                    $columns_mean = "tag".$value->tag_id."_avg"; //tag202_avg
                    $control_limit = $this->Sitefunction->getIdWiseData("analog_control_limits","tag_id",$value->tag_id);
                    $sd = $this->IOTModel->getSDRoute($table_name,$columns,$todate,$todate);
                    $mean = $this->IOTModel->getMEAN($table_name,$columns_mean,$todate,$todate);
                    
                    $upper_limit = (!empty($control_limit->limit2) ? $control_limit->limit2 : 0); 
                    $lower_limit = (!empty($control_limit->limit1) ? $control_limit->limit1 : 0);
                    $squer_root = (!empty($sd) && $sd != false ? $sd : 0);
                    $mean_sd = (!empty($mean) && $mean != false ? $mean : 0);

                    $cp_value = (($upper_limit - $lower_limit) / 6 * $sd);
                    $cpk_u_value = (($upper_limit - $mean_sd) / 3 * $sd);
                    $cpk_l_value = (($mean_sd - $lower_limit) / 3 * $sd);
                    $cpk_a_value = ($cpk_u_value > $cpk_l_value ? $cpk_l_value : $cpk_u_value);

                    if($value->report_form_type == 'cp'){
                        $spcArray[$key]['kpi_value'] = $cp_value;
                    }else if($value->report_form_type == 'cpk_u'){
                        $spcArray[$key]['kpi_value'] = $cpk_u_value;
                    }else if($value->report_form_type == 'cpk_l'){
                        $spcArray[$key]['kpi_value'] = $cpk_l_value;
                    }else if($value->report_form_type == 'cpk_a'){
                        $spcArray[$key]['kpi_value'] = $cpk_a_value;
                    }
                }
            }
            if(!empty($boolean_label) && $boolean_label != false ){
                foreach ($boolean_label as $key => $row) {
                    $kpi_type = $row->kpi_type;
                    $kpi_tag = 'tag'.$row->tag_id;
                    $operator_type = !empty($row->tag_formula) ? $row->tag_formula : 'sum';
                    $select_list = '';
                    if($operator_type == 'avg'){
                        $select_list  = "ROUND(AVG(".$kpi_tag."),2) as total";
                    }else if($operator_type == 'min'){
                        $select_list  = "ROUND(MIN(".$kpi_tag."),2) as total";
                    }else if($operator_type == 'max'){
                        $select_list  = "ROUND(MAX(".$kpi_tag."),2) as total";
                    }else if($operator_type == 'count'){
                        $select_list  = "ROUND(COUNT(".$kpi_tag."),2) as total";
                    }else{
                        $select_list  = "ROUND(SUM(".$kpi_tag."),2) as total";
                    }
                    $where_array = '';
                    if($kpi_type == 'current_day'){
                        $where_array = " where date(created_at) = '".$todate."'"; 
                    }else if($kpi_type == 'current_hour'){
                        $hour = date('H');
                        $where_array = " where hour(created_at) = '".$hour."' and date(created_at) = '".$todate."'";
                    }else{
                        $currenttime = date('H').':00:00';
                        $orwhere = "select * from tbl_shift where company_id = ".$this->company_id." and start_time < '".$currenttime."' and  end_time > '".$currenttime."'";
                        $rowResult = $this->db->query($orwhere)->row();
                        if(!empty($rowResult)){
                            $starttime = $rowResult->start_time;
                            $endtime = $rowResult->end_time;
                            $where_array = " where time(created_at) between  '".$starttime."' and '".$endtime."' and date(created_at) = '".$todate."'";
                        }
                    }
                    $sql_query_list = "select ".$select_list." from ".$table_name_temp.$where_array;
                    $sumResult = $this->db->query($sql_query_list);
                    $calculationKPI[$key]['kpi_label'] = $row->display_label;
                    $calculationKPI[$key]['kpi_val'] = !empty($sumResult) ? $sumResult->row()->total : 0;
                }
            }
            $locationList = $this->Sitefunction->getIdWiseData("locations","location_id",$resource_id);
        }
        $data['gaugeList'] = $gaugeChartLabel;
        $data['calculationKPI'] = $calculationKPI;
        $data['headerList'] = $kpiLabelArray;
        $data['resource_id'] = $resource_id;
        $data['graphLabelArray'] = $graphLabelArray;
        $data['piearray'] = $piearray;
        $data['groupLabel'] = $groupLabel;
        $data['locationList'] = $locationList;
        $data['group_chart_list'] = $chartGroupArray;
        $data['complex_kpi'] = $complexKpi;
        $data['booleankpi'] = $dataArray;
        $data['spc_list'] = $spcArray;
        $data['location_list'] = $this->SitefunctionIot->getModuleResourceList($this->module_id,"");
        // echo "<pre>";print_r();exit();
        $this->load->view('dashboard/iot/dashboard_iot_new',$data);
    }
    public function functionGetUnitGraph($resource_id = 0, $group_id = 0){
        $todate = date('Y-m-d');
        $dataArray = array();
        if($resource_id > 0){
            $moduledata = $this->Sitefunction->getIdWiseData('modules','module_id',$this->module_id);
            if(!empty($moduledata) && $moduledata->row_table_reporting == '0'){
                $table_name_temp = "plc_floattable_".$resource_id;
            }else{
                $table_name_temp = "plc_floattable_".$resource_id."_countbool"; 
            }
            $table_name = "plc_floattable_".$resource_id."_dashboard";
            // $table_name_temp = "plc_floattable_".$resource_id;
            // $table_name_temp = "plc_floattable_".$resource_id."_countbool";
            $graphList = $this->IOTModel->getUnitGraphList($group_id,$resource_id);
            if(!empty($graphList) && $graphList != false){
                foreach ($graphList as $gkey => $grow) {
                    $tag1 = !empty($grow->tag1) ? 'tag'.$grow->tag1 : '';
                    $tag2 = !empty($grow->tag2) ? 'tag'.$grow->tag2 : '';
                    $operator_type = !empty($grow->operator_type) ? $grow->operator_type : 'division';
                    $tag1Title = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$grow->tag1);
                    $tag2Title = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$grow->tag2);
                    $dataArray[$gkey]['id'] = $grow->id;
                    $dataArray[$gkey]['graph_title'] = !empty($grow->graph_label) ? $grow->graph_label : '';
                    $dataArray[$gkey]['columns_label'] = !empty($grow->legend_label) ? $grow->legend_label : '';
                    $dataArray[$gkey]['dataList'] =  $this->IOTModel->getUnitGraphDataList($table_name,$tag1,$tag2,$todate,$todate,$operator_type);
                }
            }
        }
        return $dataArray;
    }
    public function functionGetUnitKPI($resource_id = 0, $group_id = 0){
        $todate = date('Y-m-d');
        $dataArray = array();
        if($resource_id > 0){
            $table_name = "plc_floattable_".$resource_id;
            $graphList = $this->IOTModel->getUnitGraphList($group_id,$resource_id,"kpi");
            if(!empty($graphList) && $graphList != false){
                foreach ($graphList as $gkey => $grow) {
                    $tag1 = !empty($grow->tag1) ? 'tag'.$grow->tag1 : '';
                    $tag2 = !empty($grow->tag2) ? 'tag'.$grow->tag2 : '';
                    $operator_type = !empty($grow->operator_type) ? $grow->operator_type : 'division';
                    $tag1Title = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$grow->tag1);
                    $tag2Title = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$grow->tag2);
                    $dataArray[$gkey]['id'] = $grow->id;
                    $dataArray[$gkey]['kpi_label'] = !empty($grow->graph_label) ? $grow->graph_label : '';
                    $dataArray[$gkey]['kpi_data'] =  $this->IOTModel->getUnitKPIDataList($table_name,$tag1,$tag2,$todate,$todate,$operator_type);
                }
            }
        }
        return $dataArray;
    }
    public function kpiLabelList($resource_id = 0, $group_id = 0)
    {
        $kpiLabelArray = array();
        if($resource_id > 0){
            $table_name = "plc_floattable_".$resource_id."_dashboard";
            $moduledata = $this->Sitefunction->getIdWiseData('modules','module_id',$this->module_id);
            if(!empty($moduledata) && $moduledata->row_table_reporting == '0'){
                $table_name_temp = "plc_floattable_".$resource_id;
            }else{
                $table_name_temp = "plc_floattable_".$resource_id."_countbool"; 
            }

            $kpi_label = $this->IOTModel->getgroupWiseKpi($resource_id,$group_id);
            if(!empty($kpi_label)){
                $j_counter = 0;
                foreach ($kpi_label as $key => $value) {
                    $tags = !empty($value->tags) ? 'tag'.$value->tags : '';
                    $kpi_resize = !empty($value->kpi_resize) ? $value->kpi_resize : '';
                    $tag_link = !empty($value->tag_link) ? $value->tag_link : '';
                    $label_limit = !empty($value->label_limit) ? (int)$value->label_limit : 0;
                    $label_limit_max = !empty($value->label_limit_max) ? (int)$value->label_limit_max : 0;
                    $lowar_limit = !empty($value->lowar_limit) ? (float)$value->lowar_limit : 0;
                    $uppar_limit = !empty($value->uppar_limit) ? (float)$value->uppar_limit : 0;
                    if($value->parameter_name == 'analog' && $value->tag_classification == 'Sensor' || $value->parameter_name == 'boolean'){
                        if($value->tag_dashboard_status == '1'){
                            $columns = "tag".$value->tag_id;
                            $lastValue = $this->IOTModel->lastDataRow($table_name_temp,$columns);
                            $j_counter++;
                            $kpiLabelArray[$j_counter]['col'] = $value->tag_dashboard;
                            $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                            $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                            $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                            if(!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)){
                                $last_row_val = 0;
                                if(!empty($tags) && $tags != ''){
                                    $last_row_val = $this->IOTModel->lastDataRow($table_name_temp,$tags);
                                }else{
                                    $last_row_val = $lastValue;
                                }
                                $valUpperPer = ($last_row_val * $uppar_limit / 100); 
                                $valLowarPer = ($last_row_val * $lowar_limit / 100); 
                                $kpiLabelArray[$j_counter]['label_limit'] =($last_row_val - $valLowarPer);
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                            }else{
                                $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                            }
                        }
                        if($value->tag_avg_status == '1'){
                            $columns = "tag".$value->tag_id."_avg";
                            $lastValue = $this->IOTModel->lastDataRow($table_name,$columns);
                            $j_counter++;
                            $kpiLabelArray[$j_counter]['col'] = $value->tag_avg;
                            $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                            $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                            $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                            if(!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)){
                                $last_row_val = 0;
                                if(!empty($tags) && $tags != ''){
                                    $last_row_val = $this->IOTModel->lastDataRow($table_name,$tags);
                                }else{
                                    $last_row_val = $lastValue;
                                }
                                $valUpperPer = ($last_row_val * $uppar_limit / 100); 
                                $valLowarPer = ($last_row_val * $lowar_limit / 100); 
                                $kpiLabelArray[$j_counter]['label_limit']=($last_row_val - $valLowarPer);
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                            }else{
                                $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                            }
                        }
                        if($value->tag_max_status == '1'){
                            $columns = "tag".$value->tag_id."_max";
                            $lastValue = $this->IOTModel->lastDataRow($table_name,$columns);
                            $j_counter++;
                            $kpiLabelArray[$j_counter]['col'] = $value->tag_max;
                            $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                            $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                            $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                            if(!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)){
                                $last_row_val = 0;
                                if(!empty($tags) && $tags != ''){
                                    $last_row_val = $this->IOTModel->lastDataRow($table_name,$tags);
                                }else{
                                    $last_row_val = $lastValue;
                                }
                                $valUpperPer = ($last_row_val * $uppar_limit / 100); 
                                $valLowarPer = ($last_row_val * $lowar_limit / 100); 
                                $kpiLabelArray[$j_counter]['label_limit']=($last_row_val - $valLowarPer);
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                            }else{
                                $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                            }
                        }
                        if($value->tag_min_status == '1'){
                            $columns = "tag".$value->tag_id."_min";
                            $lastValue = $this->IOTModel->lastDataRow($table_name,$columns);
                            $j_counter++;
                            $kpiLabelArray[$j_counter]['col'] = $value->tag_min;
                            $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                            $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                            $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                            if(!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)){
                                $last_row_val = 0;
                                if(!empty($tags) && $tags != ''){
                                    $last_row_val = $this->IOTModel->lastDataRow($table_name,$tags);
                                }else{
                                    $last_row_val = $lastValue;
                                }
                                $valUpperPer = ($last_row_val * $uppar_limit / 100); 
                                $valLowarPer = ($last_row_val * $lowar_limit / 100); 
                                $kpiLabelArray[$j_counter]['label_limit'] =($last_row_val - $valLowarPer);
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                            }else{
                                $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                            }
                        }
                    }else if($value->parameter_name == 'analog' && $value->tag_classification == 'Manual'){
                        if($value->tag_avg_status == '1'){
                            $columns = "tag".$value->tag_id."_avg";
                            $lastValue = $this->IOTModel->lastDataRow($table_name,$columns);
                            $j_counter++;
                            $kpiLabelArray[$j_counter]['col'] = $value->tag_avg;
                            $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                            $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                            $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                            if(!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)){
                                $last_row_val = 0;
                                if(!empty($tags) && $tags != ''){
                                    $last_row_val = $this->IOTModel->lastDataRow($table_name,$tags);
                                }else{
                                    $last_row_val = $lastValue;
                                }
                                $valUpperPer = ($last_row_val * $uppar_limit / 100); 
                                $valLowarPer = ($last_row_val * $lowar_limit / 100); 
                                $kpiLabelArray[$j_counter]['label_limit']=($last_row_val - $valLowarPer);
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                            }else{
                                $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                            }
                        }
                    }else if($value->parameter_name == 'counter' && $value->tag_classification == 'Sensor'){
                        if($value->tag_dashboard_status == '1'){
                            $columns = "tag".$value->tag_id;
                            // echo $columns;exit;
                            $lastValue = $this->IOTModel->lastDataRow($table_name_temp,$columns);
                            $j_counter++;
                            $kpiLabelArray[$j_counter]['col'] = $value->tag_dashboard;
                            $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                            $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                            $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                            if(!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)){
                                $last_row_val = 0;
                                if(!empty($tags) && $tags != ''){
                                    $last_row_val = $this->IOTModel->lastDataRow($table_name_temp,$tags);
                                }else{
                                    $last_row_val = $lastValue;
                                }
                                $valUpperPer = ($last_row_val * $uppar_limit / 100); 
                                $valLowarPer = ($last_row_val * $lowar_limit / 100); 
                                $kpiLabelArray[$j_counter]['label_limit'] =($last_row_val - $valLowarPer);
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                            }else{
                                $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                            }
                        }
                        if($value->tag_label_status == '1'){
                            $columns = "tag".$value->tag_id;
                            $lastValue = $this->IOTModel->lastDataRow($table_name,$columns);
                            $j_counter++;
                            $kpiLabelArray[$j_counter]['col'] = $value->tag_label;
                            $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                            $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                            $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                            if(!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)){
                                $last_row_val = 0;
                                if(!empty($tags) && $tags != ''){
                                    $last_row_val = $this->IOTModel->lastDataRow($table_name,$tags);
                                }else{
                                    $last_row_val = $lastValue;
                                }
                                $valUpperPer = ($last_row_val * $uppar_limit / 100); 
                                $valLowarPer = ($last_row_val * $lowar_limit / 100); 
                                $kpiLabelArray[$j_counter]['label_limit']=($last_row_val - $valLowarPer);
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                            }else{
                                $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                            }
                        }

                    }else if($value->parameter_name == 'counter' && $value->tag_classification == 'Manual'){
                        if($value->tag_label_status == '1'){
                            $columns = "tag".$value->tag_id;
                            $lastValue = $this->IOTModel->lastDataRow($table_name,$columns);
                            $j_counter++;
                            $kpiLabelArray[$j_counter]['col'] = $value->tag_label;
                            $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                            $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                            $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                            if(!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)){
                                $last_row_val = 0;
                                if(!empty($tags) && $tags != ''){
                                    $last_row_val = $this->IOTModel->lastDataRow($table_name,$tags);
                                }else{
                                    $last_row_val = $lastValue;
                                }
                                $valUpperPer = ($last_row_val * $uppar_limit / 100); 
                                $valLowarPer = ($last_row_val * $lowar_limit / 100); 
                                $kpiLabelArray[$j_counter]['label_limit']=($last_row_val - $valLowarPer);
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                            }else{
                                $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                            }
                        }
                    }
                }
            }
        }
        return $kpiLabelArray;
        
    }
    public function booleanKPILabelNew($resource_id = 0,$group_id = 0){
        $dataArray = array();
        $todate = date('Y-m-d');
        if(!empty($resource_id) && !empty($group_id)){
            $moduledata = $this->Sitefunction->getIdWiseData('modules','module_id',$this->module_id);
            if(!empty($moduledata) && $moduledata->row_table_reporting == '0'){
                $table_row = "plc_floattable_".$resource_id;
            }else{
                $table_row = "plc_floattable_".$resource_id."_countbool"; 
            }
            $data_list = $this->IOTModel->getBooleanKpiLabelNew($resource_id,$group_id);
            // echo "<pre>";print_r($data_list);exit();
            if(!empty($data_list)){
                foreach ($data_list as $key => $row) {
                    $kpi_type = $row->kpi_type;
                    $kpi_tag = 'tag'.$row->tag_id;
                    $operator_type = !empty($row->tag_formula) ? $row->tag_formula : 'sum';
                    $select_list = '';
                    if($operator_type == 'avg'){
                        $select_list  = "ROUND(AVG(".$kpi_tag."),2) as total";
                    }else if($operator_type == 'min'){
                        $select_list  = "ROUND(MIN(".$kpi_tag."),2) as total";
                    }else if($operator_type == 'max'){
                        $select_list  = "ROUND(MAX(".$kpi_tag."),2) as total";
                    }else if($operator_type == 'count'){
                        $select_list  = "ROUND(COUNT(".$kpi_tag."),2) as total";
                    }else{
                        $select_list  = "ROUND(SUM(".$kpi_tag."),2) as total";
                    }
                    $where_array = '';
                    if($kpi_type == 'current_day'){
                        $where_array = " where date(created_at) = '".$todate."'"; 
                    }else if($kpi_type == 'current_hour'){
                        $hour = date('H');
                        $where_array = " where hour(created_at) = '".$hour."' and date(created_at) = '".$todate."'";
                    }else{
                        $currenttime = date('H').':00:00';
                        $orwhere = "select * from tbl_shift where company_id = ".$this->company_id." and start_time < '".$currenttime."' and  end_time > '".$currenttime."'";
                        $rowResult = $this->db->query($orwhere)->row();
                        if(!empty($rowResult)){
                            $starttime = $rowResult->start_time;
                            $endtime = $rowResult->end_time;
                            $where_array = " where time(created_at) between  '".$starttime."' and '".$endtime."' and date(created_at) = '".$todate."'";
                        }
                    }
                    $sql_query_list = "select ".$select_list." from ".$table_row.$where_array;
                    $sumResult = $this->db->query($sql_query_list);
                    $dataArray[$key]['kpi_label'] = $row->display_label;
                    $dataArray[$key]['kpi_val'] = !empty($sumResult) ? $sumResult->row()->total : 0;
                }
            }
        }
        return $dataArray;
    }
    public function booleankpiLabelList($resource_id = 0,$group_id = 0){
        $dataArray = array();
        if(!$resource_id && !$group_id){
            return false;
        }
        $moduledata = $this->Sitefunction->getIdWiseData('modules','module_id',$this->module_id);
        if(!empty($moduledata) && $moduledata->row_table_reporting == '0'){
            $table_name_temp = "plc_floattable_".$resource_id;
        }else{
            $table_name_temp = "plc_floattable_".$resource_id."_countbool"; 
        }
        $data_list = $this->IOTModel->getBooleanKpi($resource_id,$group_id);
        if(!$data_list){
            return false;
        }
        foreach ($data_list as $key => $value) {
            $columns = "tag".$value->tag_id;
            $tag_operator = $value->operator_type;
            $boolean_val = $value->kpi_value;
            $background_color = "#FFFFFF";
            $lastValue = $this->IOTModel->lastDataRow($table_name_temp,$columns);
            if($lastValue >= 0 && !empty($boolean_val) && !empty($tag_operator)){
                if($tag_operator == '='){
                    if($lastValue == $boolean_val){
                        $dataArray[$key]['kpi_value'] = $value->if_value;
                        $background_color = $value->if_color;
                    }else{
                        $dataArray[$key]['kpi_value'] = $value->else_kpi_value;
                        $background_color = $value->else_color;
                    }
                }
                if($tag_operator == '!='){
                    if($lastValue != $boolean_val){
                        $background_color = $value->if_color;
                        $dataArray[$key]['kpi_value'] = $value->if_value;
                    }else{
                        $dataArray[$key]['kpi_value'] = $value->else_kpi_value;
                        $background_color = $value->else_color;
                    }
                }
                if($tag_operator == '<='){
                    if($lastValue <= $boolean_val){
                        $background_color = $value->if_color;
                        $dataArray[$key]['kpi_value'] = $value->if_value;
                    }else{
                        $dataArray[$key]['kpi_value'] = $value->else_kpi_value;
                        $background_color = $value->else_color;
                    }
                }
                if($tag_operator == '>='){
                    if($lastValue >= $boolean_val){
                        $background_color = $value->if_color;
                        $dataArray[$key]['kpi_value'] = $value->if_value;
                    }else{
                        $dataArray[$key]['kpi_value'] = $value->else_kpi_value;
                        $background_color = $value->else_color;
                    }
                }
                $dataArray[$key]['kpi_label'] = $value->kpi_label;
                $dataArray[$key]['tag_color'] = $background_color;
            }
        }
        return $dataArray;
    }
    public function spcKpiList($resource_id = 0,$group_id = 0){
        $dataArray = array();
        $todate = date('Y-m-d');
        if(!empty($resource_id) && !empty($group_id)){
            $moduledata = $this->Sitefunction->getIdWiseData('modules','module_id',$this->module_id);
            if(!empty($moduledata) && $moduledata->row_table_reporting == '0'){
                $table_name_temp = "plc_floattable_".$resource_id;
            }else{
                $table_name_temp = "plc_floattable_".$resource_id."_countbool"; 
            }
            // $table_name_temp = "plc_floattable_".$resource_id;
            // $table_name_temp = "plc_floattable_".$resource_id."_countbool";
            $table_name = "plc_floattable_".$resource_id."_dashboard";
            $data_list = $this->IOTModel->getSPCKpiList($resource_id,$group_id);
            if(!empty($data_list) && $data_list != false){
                foreach ($data_list as $key => $value) {
                    $dataArray[$key]['label'] = !empty($value->spc_label) ? $value->spc_label : '';
                    $columns = "tag".$value->tag_id."_dev"; //tag202_dev
                    $columns_mean = "tag".$value->tag_id."_avg"; //tag202_avg
                    $control_limit = $this->Sitefunction->getIdWiseData("analog_control_limits","tag_id",$value->tag_id);
                    $sd = $this->IOTModel->getSDRoute($table_name,$columns,$todate,$todate);
                    $mean = $this->IOTModel->getMEAN($table_name,$columns_mean,$todate,$todate);
                    
                    $upper_limit = (!empty($control_limit->limit2) ? $control_limit->limit2 : 0); 
                    $lower_limit = (!empty($control_limit->limit1) ? $control_limit->limit1 : 0);
                    $squer_root = (!empty($sd) && $sd != false ? $sd : 0);
                    $mean_sd = (!empty($mean) && $mean != false ? $mean : 0);

                    $cp_value = (($upper_limit - $lower_limit) / 6 * $sd);
                    $cpk_u_value = (($upper_limit - $mean_sd) / 3 * $sd);
                    $cpk_l_value = (($mean_sd - $lower_limit) / 3 * $sd);
                    $cpk_a_value = ($cpk_u_value > $cpk_l_value ? $cpk_l_value : $cpk_u_value);

                    if($value->report_form_type == 'cp'){
                        $dataArray[$key]['kpi_value'] = $cp_value;
                    }else if($value->report_form_type == 'cpk_u'){
                        $dataArray[$key]['kpi_value'] = $cpk_u_value;
                    }else if($value->report_form_type == 'cpk_l'){
                        $dataArray[$key]['kpi_value'] = $cpk_l_value;
                    }else if($value->report_form_type == 'cpk_a'){
                        $dataArray[$key]['kpi_value'] = $cpk_a_value;
                    }
                }
            }
            // echo "<pre>";print_r($dataArray);exit();
        }
        return $dataArray;
    }
    public function gaugeLabelList($resource_id = 0, $group_id = 0){
        $gaugeChartLabel = array();
        if($resource_id > 0){
            $moduledata = $this->Sitefunction->getIdWiseData('modules','module_id',$this->module_id);
            if(!empty($moduledata) && $moduledata->row_table_reporting == '0'){
                $table_name_temp = "plc_floattable_".$resource_id;
            }else{
                $table_name_temp = "plc_floattable_".$resource_id."_countbool"; 
            }
            $table_name = "plc_floattable_".$resource_id."_dashboard";
            // $table_name_temp = "plc_floattable_".$resource_id;
            // $table_name_temp = "plc_floattable_".$resource_id."_countbool";
            $gauge_label = $this->IOTModel->gaugeChartLabel($resource_id,$group_id);
            if($group_id == 29){
                // echo "<pre>";print_r($gauge_label);exit();
            }
            if(!empty($gauge_label)){
                $g_counter = 0;
                foreach ($gauge_label as $key => $value) {
                    $is_live = !empty($value->is_live) ? $value->is_live : '';
                    $tag_link = !empty($value->tag_link) ? $value->tag_link : '';
                    if($value->parameter_name == 'analog' && $value->tag_classification == 'Sensor' || $value->parameter_name == 'boolean'){
                        if($value->tag_dashboard_status == '1'){
                            $columns = "tag".$value->tag_id;
                            $lastValue = $this->IOTModel->lastDataRow($table_name_temp,$columns);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_dashboard;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if(!empty($value->lower_limit) && !empty($value->upper_limit)){
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            }else{
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if(!empty($value->max_val) && $value->max_val != ''){
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                }else{
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if($last_val > 0){
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    }else{
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }       
                                }
                            }
                        }
                        if($value->tag_avg_status == '1'){
                            $columns = "tag".$value->tag_id."_avg";
                            $lastValue = $this->IOTModel->lastDataRow($table_name,$columns);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_avg;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            // $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if(!empty($value->lower_limit) && !empty($value->upper_limit)){
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            }else{
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if(!empty($value->max_val) && $value->max_val != ''){
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                }else{
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if($last_val > 0){
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    }else{
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }       
                                }
                            }
                        }
                        if($value->tag_max_status == '1'){
                            $columns = "tag".$value->tag_id."_max";
                            $lastValue = $this->IOTModel->lastDataRow($table_name,$columns);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_max;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            // $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if(!empty($value->lower_limit) && !empty($value->upper_limit)){
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            }else{
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if(!empty($value->max_val) && $value->max_val != ''){
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                }else{
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if($last_val > 0){
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    }else{
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }       
                                }
                            }
                        }
                        if($value->tag_min_status == '1'){
                            $columns = "tag".$value->tag_id."_min";
                            $lastValue = $this->IOTModel->lastDataRow($table_name,$columns);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_min;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            // $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if(!empty($value->lower_limit) && !empty($value->upper_limit)){
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            }else{
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if(!empty($value->max_val) && $value->max_val != ''){
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                }else{
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if($last_val > 0){
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    }else{
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                }
                            }
                        }
                    }else if($value->parameter_name == 'analog' && $value->tag_classification == 'Manual'){
                        if($value->tag_avg_status == '1'){
                            $columns = "tag".$value->tag_id."_avg";
                            $lastValue = $this->IOTModel->lastDataRow($table_name,$columns);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_avg;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            // $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if(!empty($value->lower_limit) && !empty($value->upper_limit)){
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            }else{
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if(!empty($value->max_val) && $value->max_val != ''){
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                }else{
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if($last_val > 0){
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    }else{
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                }
                            }
                        }
                    }else if($value->parameter_name == 'counter' && $value->tag_classification == 'Sensor'){
                        if($value->tag_dashboard_status == '1'){
                            $columns = "tag".$value->tag_id;
                            // echo $columns;exit;
                            $lastValue = $this->IOTModel->lastDataRow($table_name_temp,$columns);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_dashboard;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if(!empty($value->lower_limit) && !empty($value->upper_limit)){
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            }else{
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if(!empty($value->max_val) && $value->max_val != ''){
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                }else{
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if($last_val > 0){
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    }else{
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                    
                                }
                            }
                        }
                        if($value->tag_label_status == '1'){
                            $columns = "tag".$value->tag_id;
                            $lastValue = $this->IOTModel->lastDataRow($table_name,$columns);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_label;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            // $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if(!empty($value->lower_limit) && !empty($value->upper_limit)){
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            }else{
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if(!empty($value->max_val) && $value->max_val != ''){
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                }else{
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if($last_val > 0){
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    }else{
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                    
                                }
                            }
                        }

                    }else if($value->parameter_name == 'counter' && $value->tag_classification == 'Manual'){
                        if($value->tag_label_status == '1'){
                            $columns = "tag".$value->tag_id;
                            $lastValue = $this->IOTModel->lastDataRow($table_name,$columns);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_label;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            // $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if(!empty($value->lower_limit) && !empty($value->upper_limit)){
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            }else{

                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if(!empty($value->max_val) && $value->max_val != ''){
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                }else{
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if($last_val > 0){
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    }else{
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                    
                                }
                            }
                        }
                    }
                }
            }
        }
        return $gaugeChartLabel;
    }
    public function chartLabelList($resource_id = 0, $group_id = 0){
        $graphLabelArray = array();
        $todate = date('Y-m-d');
        // $todate = date('Y-m-d',strtotime('-1 days'));
        if($resource_id > 0){
            $moduledata = $this->Sitefunction->getIdWiseData('modules','module_id',$this->module_id);
            if(!empty($moduledata) && $moduledata->row_table_reporting == '0'){
                $table_name_temp = "plc_floattable_".$resource_id;
            }else{
                $table_name_temp = "plc_floattable_".$resource_id."_countbool"; 
            }
            $table_name = "plc_floattable_".$resource_id."_dashboard";
            // $table_name_temp = "plc_floattable_".$resource_id;
            // $table_name_temp = "plc_floattable_".$resource_id."_countbool";
            $graph_label = $this->IOTModel->iotChartLabel($resource_id,$group_id);
            // echo "<pre>";print_r($graph_label);exit();
            if(!empty($graph_label)){
                $i_counter = 0;
                foreach ($graph_label as $g_key => $g_row) {
                    $is_live = !empty($g_row->is_live) ? $g_row->is_live : '';
                    $tag_link = !empty($g_row->tag_link) ? $g_row->tag_link : '';
                    if($g_row->parameter_name == 'analog' && $g_row->tag_classification == 'Sensor'){
                        $alalog_control_limit = $this->Sitefunction->getIdWiseData("analog_control_limits","tag_id",$g_row->tag_id);
                        $control_limit = array();
                        if(!empty($alalog_control_limit)){
                             $j_counter = 0;
                            foreach ($alalog_control_limit as $key => $value) {
                                if($key != 'id' && $key != 'is_deviation' && $key != 'tag_id' && $key != 'created_at' && $key != 'lower_limit' && $key != 'upper_limit' && $key != 'islinespeed' && $key != 'tags' && $key != 'linespeed_limit' && !is_null($value)){
                                    if(!empty($value) && $value != ''){
                                        $control_limit[$j_counter]['label'] = $key.'('.$value.')';
                                        $control_limit[$j_counter]['value'] = $value;
                                        $j_counter++;
                                    }
                                }
                            }

                        }
                        if($g_row->graph_trend_label_status == '1'){
                            $i_counter++;
                            $columns = "tag".$g_row->tag_id;
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$g_row->tag_id);

                            $controlLimit = $this->Sitefunction->getIdWiseData("analog_control_limits","tag_id",$g_row->tag_id);
                            // echo "<pre>";print_r($controlLimit);exit();
                            $control_limit_temp = array();
                            if(!empty($controlLimit)){
                                if(!empty($controlLimit->tags) && $controlLimit->tags != '' && !empty($controlLimit->lower_limit) && !empty($controlLimit->upper_limit)){
                                    $lower_limit = $controlLimit->lower_limit;
                                    $upper_limit = $controlLimit->upper_limit;
                                    $tags_data = $controlLimit->tags;
                                    $limitArray = $this->IOTModel->getLastHourData($table_name_temp,$tags_data,"","200",$todate,"row","dashboard");
                                    if(!empty($limitArray)){
                                        $dataArray_min = array();
                                        $dataArray_max = array();
                                        foreach ($limitArray as $limit_key => $limit_row) {
                                            $var_data = (float)$limit_row->tdata;
                                            $per_val_min = ($var_data * $lower_limit / 100);
                                            $per_val_max = ($var_data * $upper_limit / 100);
                                            $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                            $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                        }
                                        $control_limit_temp[0]['label'] = 'Limit Min';
                                        $control_limit_temp[0]['value'] = $dataArray_min;
                                        $control_limit_temp[1]['label'] = 'Limit Max';
                                        $control_limit_temp[1]['value'] = $dataArray_max;
                                    }
                                }else if(!empty($controlLimit->lower_limit) && !empty($controlLimit->upper_limit)){
                                    $lower_limit = $controlLimit->lower_limit;
                                    $upper_limit = $controlLimit->upper_limit;
                                    $limitArray = $this->IOTModel->getLastHourData($table_name_temp,$columns,"","200",$todate,"row","dashboard");
                                    if(!empty($limitArray)){
                                        $dataArray_min = array();
                                        $dataArray_max = array();
                                        foreach ($limitArray as $limit_key => $limit_row) {
                                            $var_data = (float)$limit_row->tdata;
                                            $per_val_min = ($var_data * $lower_limit / 100);
                                            $per_val_max = ($var_data * $upper_limit / 100);
                                            $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                            $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                        }
                                        $control_limit_temp[0]['label'] = 'Limit Min';
                                        $control_limit_temp[0]['value'] = $dataArray_min;
                                        $control_limit_temp[1]['label'] = 'Limit Max';
                                        $control_limit_temp[1]['value'] = $dataArray_max;
                                    }
                                } 
                                else{
                                    $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                                }
                                // else{
                                //     $lower_limit = $controlLimit->limit1;
                                //     $upper_limit = $controlLimit->limit2;
                                //     $limitArray = $this->IOTModel->getLastHourData($table_name_temp,$columns,"","200",$todate,"row","dashboard");
                                //     if(!empty($limitArray)){
                                //         $dataArray_min = array();
                                //         $dataArray_max = array();
                                //         foreach ($limitArray as $limit_key => $limit_row) {
                                //             $var_data = (float)$limit_row->tdata;
                                //             $per_val_min = ($var_data * $lower_limit / 100);
                                //             $per_val_max = ($var_data * $upper_limit / 100);
                                //             $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                //             $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                //         }
                                //         $control_limit_temp[0]['label'] = 'Limit Min';
                                //         $control_limit_temp[0]['value'] = $dataArray_min;
                                //         $control_limit_temp[1]['label'] = 'Limit Max';
                                //         $control_limit_temp[1]['value'] = $dataArray_max;
                                //     }
                                // }
                                $graphLabelArray[$i_counter]['analoglimit'] = $control_limit_temp;
                            }else{
                                $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                            }

                            // echo "<pre>";print_r($controlLimit);exit();
                            
                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name_temp,$columns,"","200",$todate,"row","dashboard");
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                            // $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                            $graphLabelArray[$i_counter]['change_option'] = false;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "analog_sensor_graph_trend";
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph1';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                            // echo "<pre>";print_r($graphLabelArray);exit();

                        }
                        if($g_row->graph_trend_label_second_status == '1'){
                            $i_counter++;
                            $columns_avg = "tag".$g_row->tag_id."_avg";
                            $columns_max = "tag".$g_row->tag_id."_max";
                            $columns_min = "tag".$g_row->tag_id."_min";
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$g_row->tag_id);
                            $data_array = array();
                            $data_array[1]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type.' Avg' : $columns_avg;
                            $data_array[1]['data'] = $this->IOTModel->getLastHourData($table_name,$columns_avg,"multiple","24",$todate,"dashboard");

                            $data_array[2]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type.' Max' : $columns_max;
                            $data_array[2]['data'] = $this->IOTModel->getLastHourData($table_name,$columns_max,"multiple","24",$todate,"dashboard");

                            $data_array[3]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type.' Min' : $columns_min;
                            $data_array[3]['data'] = $this->IOTModel->getLastHourData($table_name,$columns_min,"multiple","24",$todate,"dashboard");
                            
                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            // $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['dataArray'] = $data_array;
                            $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                            $graphLabelArray[$i_counter]['change_option'] = false;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "analog_sensor_graph_trend_second";
                            $graphLabelArray[$i_counter]['type'] = 'multiple';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                    }else if($g_row->parameter_name == 'analog' && $g_row->tag_classification == 'Manual'){
                        // echo "<pre>";print_r($alalog_control_limit);exit();
                        $alalog_control_limit = $this->Sitefunction->getIdWiseData("analog_control_limits","tag_id",$g_row->tag_id);
                        $control_limit = array();
                        if(!empty($alalog_control_limit)){
                             $j_counter = 0;
                            foreach ($alalog_control_limit as $key => $value) {
                                if($key != 'id' && $key != 'is_deviation' && $key != 'tag_id' && $key != 'created_at' && $key != 'lower_limit' && $key != 'upper_limit' && $key != 'tags' && $key != 'islinespeed' && $key != 'linespeed_limit' && !is_null($value)){
                                    if(!empty($value) && $value != ''){
                                        $control_limit[$j_counter]['label'] = $key.'('.$value.')';
                                        $control_limit[$j_counter]['value'] = $value;
                                        $j_counter++;
                                    }
                                }
                            }

                        }
                        if($g_row->graph_trend_label_second_status == '1'){
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$g_row->tag_id);
                            $i_counter++;
                            $columns = "tag".$g_row->tag_id."_avg";
                            
                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            // $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name,$columns,"","24",$todate,"dashboard");
                            $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                            $graphLabelArray[$i_counter]['change_option'] = false;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "analog_manual_graph_trend_second";
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                    }else if($g_row->parameter_name == 'counter' && $g_row->tag_classification == 'Sensor'){
                        if($g_row->graph_trend_label_status == '1'){
                            $i_counter++;
                            $columns = "tag".$g_row->tag_id;
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$g_row->tag_id);
                            $controlLimit = $this->Sitefunction->getIdWiseData("analog_control_limits","tag_id",$g_row->tag_id);
                            $control_limit_temp = array();
                            if(!empty($controlLimit)){
                                if(!empty($controlLimit->tags) && $controlLimit->tags != '' && !empty($controlLimit->lower_limit) && !empty($controlLimit->upper_limit)){
                                    $lower_limit = $controlLimit->lower_limit;
                                    $upper_limit = $controlLimit->upper_limit;
                                    $tags_data = $controlLimit->tags;
                                    $limitArray = $this->IOTModel->getLastHourData($table_name_temp,$tags_data,"","200",$todate,"row","dashboard");
                                    if(!empty($limitArray)){
                                        $dataArray_min = array();
                                        $dataArray_max = array();
                                        foreach ($limitArray as $limit_key => $limit_row) {
                                            $var_data = (float)$limit_row->tdata;
                                            $per_val_min = ($var_data * $lower_limit / 100);
                                            $per_val_max = ($var_data * $upper_limit / 100);
                                            $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                            $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                        }
                                        $control_limit_temp[0]['label'] = 'Limit Min';
                                        $control_limit_temp[0]['value'] = $dataArray_min;
                                        $control_limit_temp[1]['label'] = 'Limit Max';
                                        $control_limit_temp[1]['value'] = $dataArray_max;
                                    }
                                }else if(!empty($controlLimit->lower_limit) && !empty($controlLimit->upper_limit)){
                                    $lower_limit = $controlLimit->lower_limit;
                                    $upper_limit = $controlLimit->upper_limit;
                                    $limitArray = $this->IOTModel->getLastHourData($table_name_temp,$columns,"","200",$todate,"row","dashboard");
                                    if(!empty($limitArray)){
                                        $dataArray_min = array();
                                        $dataArray_max = array();
                                        foreach ($limitArray as $limit_key => $limit_row) {
                                            $var_data = (float)$limit_row->tdata;
                                            $per_val_min = ($var_data * $lower_limit / 100);
                                            $per_val_max = ($var_data * $upper_limit / 100);
                                            $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                            $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                        }
                                        $control_limit_temp[0]['label'] = 'Limit Min';
                                        $control_limit_temp[0]['value'] = $dataArray_min;
                                        $control_limit_temp[1]['label'] = 'Limit Max';
                                        $control_limit_temp[1]['value'] = $dataArray_max;
                                    }
                                } else{
                                    // $lower_limit = $controlLimit->limit1;
                                    // $upper_limit = $controlLimit->limit2;
                                    // $limitArray = $this->IOTModel->getLastHourData($table_name_temp,$columns,"","200",$todate,"row","dashboard");
                                    // if(!empty($limitArray)){
                                    //     $dataArray_min = array();
                                    //     $dataArray_max = array();
                                    //     foreach ($limitArray as $limit_key => $limit_row) {
                                    //         $var_data = (float)$limit_row->tdata;
                                    //         $per_val_min = ($var_data * $lower_limit / 100);
                                    //         $per_val_max = ($var_data * $upper_limit / 100);
                                    //         $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                    //         $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                    //     }
                                    //     $control_limit_temp[0]['label'] = 'Limit Min';
                                    //     $control_limit_temp[0]['value'] = $dataArray_min;
                                    //     $control_limit_temp[1]['label'] = 'Limit Max';
                                    //     $control_limit_temp[1]['value'] = $dataArray_max;
                                    // }
                                }
                                $graphLabelArray[$i_counter]['analoglimit'] = $control_limit_temp;
                            }else{
                                // $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                            }
                            
                            // echo "<pre>";print_r($controlLimit);exit();
                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name_temp,$columns,"","200",$todate,"row");
                            $graphLabelArray[$i_counter]['change_option'] = true;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "counter_sensor_graph_trend";
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph1';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                        if($g_row->graph_trend_label_second_status == '1'){
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$g_row->tag_id);
                            $i_counter++;
                            $columns = "tag".$g_row->tag_id;
                            
                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            // $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name,$columns,"","24",$todate,"dashboard");
                            $graphLabelArray[$i_counter]['change_option'] = true;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "counter_sensor_graph_trend_second";
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                    }else if($g_row->parameter_name == 'counter' && $g_row->tag_classification == 'Manual'){
                        if($g_row->graph_trend_label_second_status == '1'){
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$g_row->tag_id);
                            $i_counter++;
                            $columns = "tag".$g_row->tag_id;
                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            // $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name,$columns,"","24",$todate,"dashboard");
                            $graphLabelArray[$i_counter]['change_option'] = true;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "counter_manual_graph_trend_second";
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                    }
                }
            }
        }
        return $graphLabelArray;
    }
    public function groupCharList($resource_id = 0, $group_id = 0){
        $graphLabelArray = array();
        $todate = date('Y-m-d');
        if($resource_id > 0){
            $moduledata = $this->Sitefunction->getIdWiseData('modules','module_id',$this->module_id);
            if(!empty($moduledata) && $moduledata->row_table_reporting == '0'){
                $table_name_temp = "plc_floattable_".$resource_id;
            }else{
                $table_name_temp = "plc_floattable_".$resource_id."_countbool"; 
            }
            $table_name = "plc_floattable_".$resource_id."_dashboard";
            $graph_label = $this->IOTModel->groupChartList($resource_id,$group_id);
            if(!empty($graph_label)){
                $i_counter = 0;
                foreach ($graph_label as $g_key => $g_row) {
                    if($g_row->tags_ids != ""){
                        $tag_ids = explode(",",$g_row->tags_ids);
                        if(!empty($tag_ids)){
                            if(!empty($g_row->graph_type) && $g_row->graph_type == 'row'){
                                $array_data = array();
                                $analog_array = array();
                                foreach ($tag_ids as $key_id => $ids) {
                                    $i_counter++;
                                    $column_name = "tag".$ids;
                                    $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$ids);
                                    $array_data[$key_id]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns_avg;
                                    $post = array("table"=>$table_name_temp,"select"=>$column_name,"graph_type"=>"multiple","limit"=>"","fromdate"=>$todate,"todate"=>$todate);
                                    // ,"x_axis"=>"datetime"
                                    $array_data[$key_id]['data'] = $this->IOTModel->rowTableData($post);
                                }
                                $analog_array[0]['label'] = 'Limit Min';
                                $analog_array[0]['value'] = $g_row->limit_min;
                                $analog_array[1]['label'] = 'Limit Max';
                                $analog_array[1]['value'] = $g_row->limit_max;
                                $graphLabelArray[$g_key]['graph_label'] = $g_row->chart_title;
                                $graphLabelArray[$g_key]['second_scale'] = $g_row->second_scale;
                                $graphLabelArray[$g_key]['dataArray'] = $array_data;
                                $graphLabelArray[$g_key]['chart_id'] = $g_row->chart_id;
                                $graphLabelArray[$g_key]['group_id'] = $g_row->group_id;
                                $graphLabelArray[$g_key]['limit'] = $analog_array;
                            }else{
                                $array_data = array();
                                $analog_array = array();
                                $iik_counter = 0;
                                // $todate = date('Y-m-d',strtotime('2021-09-14'));
                                foreach ($tag_ids as $key_id => $ids) {
                                    $columns_avg = "tag".$ids."_avg";
                                    $columns_max = "tag".$ids."_max";
                                    $columns_min = "tag".$ids."_min";

                                    

                                    $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$ids);
                                    $iik_counter++;
                                    $array_data[$iik_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type.' Avg' : $columns_avg;
                                    $array_data[$iik_counter]['data'] = $this->IOTModel->getLastHourData($table_name,$columns_avg,"multiple","24",$todate,"dashboard");
                                }
                                if(isset($g_row->target_status) && $g_row->target_status == 1){
                                    $columns_Target = "Target";
                                    $iik_counter++;
                                    $array_data[$iik_counter]['label'] = "Target";
                                    $array_data[$iik_counter]['data'] = $this->IOTModel->getLastHourData($table_name,$columns_Target,"multiple","24",$todate,"dashboard");
                                }
                                $analog_array[0]['label'] = 'Limit Min';
                                $analog_array[0]['value'] = $g_row->limit_min;
                                $analog_array[1]['label'] = 'Limit Max';
                                $analog_array[1]['value'] = $g_row->limit_max;
                                $graphLabelArray[$g_key]['graph_label'] = $g_row->chart_title;
                                $graphLabelArray[$g_key]['second_scale'] = $g_row->second_scale;
                                $graphLabelArray[$g_key]['dataArray'] = $array_data;
                                $graphLabelArray[$g_key]['chart_id'] = $g_row->chart_id;
                                $graphLabelArray[$g_key]['group_id'] = $g_row->group_id;
                                $graphLabelArray[$g_key]['limit'] = $analog_array;
                            }
                        }

                    }           
                }
                
            }
        }
        return $graphLabelArray;
    }
    public function complexKpiList($resource_id = 0, $group_id = 0){
        $complexKpi = array();
        if($resource_id > 0){
            $moduledata = $this->Sitefunction->getIdWiseData('modules','module_id',$this->module_id);
            if(!empty($moduledata) && $moduledata->row_table_reporting == '0'){
                $table_name_temp = "plc_floattable_".$resource_id;
            }else{
                $table_name_temp = "plc_floattable_".$resource_id."_countbool"; 
            }
            $table_name_temp = "plc_floattable_".$resource_id."_countbool";
            $complex_kpi = $this->IOTModel->getComplexKpi($resource_id,$this->module_id,$group_id);
            if(!empty($complex_kpi)){
                $sql = "SELECT * FROM ".$table_name_temp;
                $jk_count = 0;
                $kpi_lbl = "";
                $kpi_val = "";
                $kpi_else_val = "";
                foreach ($complex_kpi as $kkey => $krow) {
                    $kpi_lbl = $krow->tag_disp_label;
                    $kpi_val = $krow->tag_disp_val;
                    $kpi_else_val = $krow->tag_disp_else_val;
                    // $k_count--;
                    $columnName = 'tag'.$krow->tag_id;
                    if($jk_count == 0){
                        $sql .= " WHERE ".$columnName." ".$krow->operator." ".$krow->tag_val;
                    }else{
                        $sql .= " AND ".$columnName." ".$krow->operator." ".$krow->tag_val;
                    }
                    $jk_count++;
                }
                $result = $this->db->query($sql);
                if($result->num_rows() > 0){
                    $complexKpi[0]['kpi_lbl'] = $kpi_lbl;
                    $complexKpi[0]['kpi_val'] = $kpi_val;
                }else{
                    $complexKpi[0]['kpi_lbl'] = $kpi_lbl;
                    $complexKpi[0]['kpi_val'] = $kpi_else_val;
                }
            }
        }
        return $complexKpi;
    }
    public function formulaBaseKPI($resource_id,$group_id){
        $labelList = $this->IOTModel->getFormulaBaseKPILabel($resource_id,$group_id);
        $dataArray = array();
        if(!empty($labelList)){
            $table_name = "plc_floattable_".$resource_id."_countbool"; 
            foreach ($labelList as $key => $lb_row) {
                $formula_total = 0;
                $actual_production_tag = $lb_row->actual_production_tag;  
                $ideal_production_tag = $lb_row->ideal_production_tag;  
                $kpi_type = $lb_row->kpi_type;  
                $dataArray[$key]['kpi_label'] = $lb_row->kpi_label;
                if($kpi_type == 'performance'){
                    $formula_total = $this->IOTModel->performanceFormula($table_name,$actual_production_tag,$ideal_production_tag);
                }
                if($kpi_type == 'availablity'){
                    $formula_total = $this->IOTModel->availablityFormula($table_name,$actual_production_tag,$resource_id);
                }
                if($kpi_type == 'quality'){
                    $formula_total = $this->IOTModel->qualityFormula($table_name,$actual_production_tag,$resource_id);
                }
                if($kpi_type == 'oee'){
                    $formula_total = $this->IOTModel->oeeFormula($table_name,$resource_id,$group_id);
                }
                if($kpi_type == 'downtime'){
                    $formula_total = $this->IOTModel->downtimeFormula($table_name,$resource_id);
                }
                $dataArray[$key]['kpi_value'] = $formula_total;

            }
        }
        return $dataArray;
    }
    public function limitGraphList($resource_id = 0, $group_id = 0){
        $limitgraph = array();
        if($resource_id > 0){
            $todate = date('Y-m-d');
            $table_name = "plc_floattable_".$resource_id."_dashboard";
            $limit_graph = $this->IOTModel->getLimitGraphLabel($resource_id,$group_id);
            if(!empty($limit_graph) && $limit_graph != false){
                $post = array('table'=>$table_name,'graph_type'=>'','select'=>'limit_count','fromdate'=>$todate,'todate'=>$todate);
                $limitgraph['label_id'] = $limit_graph->id;
                $limitgraph['label'] = $limit_graph->graph_label;
                $limitgraph['data'] = $this->IOTModel->getLimitGraphData($post);
            }
        }
        return $limitgraph;
    }
}