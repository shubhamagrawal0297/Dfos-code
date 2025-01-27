<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require APPPATH . '/libraries/REST_Controller.php';

class ThingsConnectReportController extends REST_Controller {
    
    public function __construct(){
        parent::__construct();
        error_reporting(E_ALL);
        ini_set('display_errors',1);
        $this->load->library('authorizationcheck');
        $this->load->model('v3/ThingsConnectReportModel');
        $this->load->model("IOTModel");
    }
    public function HPRReport_get(){
        try {

            $resource_id = $this->input->get("resource_id");
            // $user_id = $this->input->get("user_id");
            $offset = $this->input->get("offset");
            $filter_search = $this->input->get("filter_search");
            $fromdate = $this->input->get("fromdate");
            $shift_id = $this->input->get("shift_id");
            $pagelimit = $this->input->get("pagelimit");

            $param_req = ['resource_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
            if ($param_error):
                $this->response($param_error, 403);
            endif;
            // $decodedToken = $this->authorizationcheck->checkAuthorization();
            // if (!$decodedToken):
            //     $response = [
            //         'status' => 'invalid',
            //         'message' => SESSION_EXPIRE_MSG
            //     ];
            //     $this->response($response, 403);
            // endif;
            if($fromdate){
                $fromdate = date('Y-m-d',strtotime($fromdate));
            }else{
                $fromdate = date('Y-m-d');
            }

            $location = $this->SitefunctionIot->get_data_by_id("locations","location_id",$resource_id,"location_id,company_id,location_name",array("deleted_at"=>"0000-00-00 00:00:00","compatibility_status"=>"1"),"","","","row") ?? "";
            $company_id  = $location->company_id ?? 0;

            $arg = (object) array("resource_id"=>$resource_id,"company_id"=>$company_id,"fromdate"=>$fromdate,"filter_search"=>$filter_search,"shift_id"=>$shift_id,"offset"=>$offset ?? 0,"pagelimit"=>$pagelimit ?? 0);
            // echo "<pre>";print_r($arg);exit;
            $shift_data = $this->ThingsConnectReportModel->shiftHourData($arg);

            // echo "<pre>";print_r($shift_data);exit;

            if(!$shift_data):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;

            $tablename = "plc_floattable_".$resource_id."_countbool";

            $tagdata = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row");
            $tag_id = !empty($tagdata) ? 'tag'.$tagdata->tag_id : '';
            $tagid = !empty($tagdata) ? $tagdata->tag_id : '';
            $productionTagList = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$resource_id, 'parameter_datatype'=>1,'parameter_name'=>'counter'));
            $production_tag = !empty($productionTagList) && $productionTagList->tag_id != '' ? "tag".$productionTagList->tag_id : "";
            $data = array();
            $model_ids_arr = array();
            foreach($shift_data as $row){
                $reason_hours = !empty($row->hour_start_time) ? date('H',strtotime($row->hour_start_time)) : 0;
                $minutes_diff = $row->available_minutes ?? 0;
                $npa_time = $row->npa_time ?? 0;

                $plant_list = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"model_id,mould_name,total_plan_production,starttime_working,endtime_working,available_minutes,total_hourly_npa",array("DATE(report_date)"=>$fromdate,"starttime_working >= "=>$row->starttime,"endtime_working <= "=>$row->endtime),"starttime_working","ASC");
                // echo $this->db->last_query();exit;


                if(empty($plant_list) || count($plant_list) == 0) : 
                    $row_data = new stdClass();
                    $row_data->fromdate = $fromdate;
                    $row_data->shift_name = $row->shift_name;
                    $row_data->shift_hours = $row->starttime.'-'.$row->endtime;
                    $row_data->location_name = $location->location_name ?? "";
                    $row_data->model_name = '';
                    $row_data->model_id = '0';
                    $row_data->sap_code = '';
                    $row_data->minutes_diff =  $minutes_diff;
                    $row_data->npa_time = $npa_time ?? 0;
                    $row_data->plan_production = 0;
                    $row_data->production_weight = 0;
                    $row_data->actual_production = 0;
                    $row_data->total_shot = 0;
                    $row_data->difference = 0;
                    $row_data->achivement = 0;
                    $row_data->total_rejection = 0;
                    $row_data->rejection_parc = 0;
                    $row_data->total_downtime = 0;
                    $row_data->uptime = 0;
                    $row_data->downtime_new = 0;
                    $row_data->downtime_parcentage = 0;
                    $row_data->availability_total = 0;
                    $row_data->parformance_today = 0;
                    $row_data->total_quality = 0;
                    $row_data->total_oee = 0;
                    $data[] = $row_data;
                    continue;
                endif;

                $minutes_wise_npa = 0;
        		if($npa_time > 0 && $minutes_diff > 0){
        			$minutes_wise_npa = round($npa_time/$minutes_diff,2);
        		}
        		foreach ($plant_list as $pkey => $prow){
                    $actual_production = 0;
                    $total_rejection = 0;
                    $rejection_parc = 0;
                    $downtime_parcentage = 0;
                    $total_downtime_count = 0;
                    $todayuptime = 0;
                    $total_today_production = 0;
                    $downtime_new = 0;
                    $achivement = 0;
                    $sap_code = "";

        			$available_minutes = $prow->available_minutes ?? 0;
        			$total_hourly_npa = $prow->total_hourly_npa ?? 0;
        			$totime1 = strtotime($prow->endtime_working);
		            $fromtime1 = strtotime($prow->starttime_working);
					$minutes_diff1 = round(abs($totime1 - $fromtime1) / 60,2);
					$working_npa = 0;
					$model_id = $prow->model_id ?? 0;
					$non_working_npa_time = 0;
					if($minutes_wise_npa){
						$non_working_npa_time = round($minutes_wise_npa * $minutes_diff1,2);
					}
					if(!in_array($model_id,$model_ids_arr)) :
						$model_ids_arr[] = $model_id;
					endif;
					$model_data = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$model_id,"*",array(),"","","","row");
					$sap_code = $model_data->sap_code ?? ''; 
					$ict_frequency = !empty($model_data->ict_frequency) && $model_data->ict_frequency > 0 ? $model_data->ict_frequency : 1; 
                	$active_cavities = !empty($model_data) ? $model_data->active_cavities : 1;
                	$cavity_weight = !empty($model_data) && $model_data->cavity_weight > 0 ? round($model_data->cavity_weight / 1000,7) : 0;
        			$hourly_plan_production = round($prow->total_plan_production) ?? 0;
					
        			if(!empty($cavity_weight) && !empty($hourly_plan_production)){
        				$production_weight = round($hourly_plan_production * $cavity_weight,3);
        			}else{
        				$production_weight = 0;
        			}

                    $array_arg2 = array("tablename"=>$tablename,"tag_id"=>$tag_id,"production_tag"=>$production_tag,"fromdate"=>$prow->starttime_working,"todate"=>$prow->endtime_working);
                    $tag_data = $this->IOTModel->get_count_bool_data($array_arg2);
                    $actual_production = !empty($tag_data->$production_tag) ? round($tag_data->$production_tag * $active_cavities,2) : 0;

                    $total_today_production = !empty($tag_data->$production_tag) ? $tag_data->$production_tag : 0;
                    $array_arg_new = array("resource_id"=>$resource_id,"tag_id"=>$tagid,"reason_date"=>$fromdate,"reason_hour"=>$reason_hours,"hour_id"=>$row->hour_id);
                    $rejection_qty = $this->SitefunctionIot->rejected_qty($array_arg_new);
                    $total_rejection = 0;
                    if($rejection_qty){
                        $per_minutes = ($rejection_qty / $minutes_diff);
                        $total_rejection = round($per_minutes * $minutes_diff);
                    }
                    if($total_rejection && $actual_production){
                        $rejection_parc = round((($total_rejection / $actual_production) * 100),2);
                    }
                    if(!empty($actual_production)){
                        $ok_production = round($actual_production - $total_rejection);
                    }
                    $count_downtime = 0;
                    $downtime = 0;
                    if($hourly_plan_production > 0){

                        $array_downtime= array("table_name"=>$tablename,"fromdate"=>$prow->starttime_working,"todate"=>$prow->endtime_working,"tag_id"=>$tag_id,"tag_status"=>"0");
                        $downtime = $this->IOTModel->getUptime($array_downtime);
                        $count_downtime = $this->SitefunctionIot->get_downtime_count($resource_id,$fromdate,$row->hour_id);
                    }
                    $downtimecount = 0;
                    if($count_downtime){
                        $per_downtime = ($count_downtime / $minutes_diff);
                        $downtimecount = round($per_downtime * $minutes_diff1);
                    }
                    ;
                    $total_downtime = !empty($downtime) ? round($downtime - $non_working_npa_time) : 0;
                    
                    if($total_downtime){
                        $total_downtime_count = $total_downtime + $downtimecount;
                    }
                    if($hourly_plan_production > 0){
                        $array_arg = array("table_name"=>$tablename,"fromdate"=>$prow->starttime_working,"todate"=>$prow->endtime_working,"tag_id"=>$tag_id,"tag_status"=>"1");
                        $total_timeup = $this->IOTModel->getUptime($array_arg);
                        $todayuptime = !empty($total_timeup) ? ($total_timeup * $ict_frequency) : 0;
                    }else{
                        $todayuptime = 0;
                    }

                    $downtime_new = round($available_minutes - $todayuptime);
                    if(!empty($available_minutes) && !empty($downtime_new)){
                        $downtime_parcentage  = round((($downtime_new / $available_minutes)  * 100),2);
                    }
		            
		            $difference =  $hourly_plan_production - $actual_production;
		            if(!empty($hourly_plan_production) && !empty($actual_production)){
		                $achivement = round(round($actual_production) / round($hourly_plan_production) * 100);
		            }
		            $shift_running_time = 0;
		            if(strtotime($prow->endtime_working) <= strtotime(CURRENT_DATETIME)){
		                $shift_running_time = $minutes_diff1;
		            }else{
		                if(strtotime($prow->starttime_working) <= strtotime(CURRENT_DATETIME)){
		                    $totime = strtotime(CURRENT_DATETIME);
		                    $fromtime = strtotime($prow->starttime_working);
		                    $shift_running_time = round((abs($totime - $fromtime) / 60) - $npa_time,2);
		                }
		            }
		            $availability_total = 0;
		            if($shift_running_time && $todayuptime){
		                $availability_total = round((($todayuptime / $available_minutes) * 100),2);
		            }
		            $parformance_today = 0;
		            $ideal_cycle_time = $this->ThingsConnectReportModel->get_ideal_cycle_time_new($model_id,$resource_id);
		            if($ideal_cycle_time && $todayuptime && $total_today_production){
		            	if($company_id == 113){
		            		$parformance_today = round(($actual_production / ($todayuptime / $ideal_cycle_time)) * 100,2);
		            	}else{
		                	$parformance_today = round(((($ideal_cycle_time * $total_today_production) / $todayuptime) * 100),2);
		            	}
		            }
		            $total_quality = 0;
            		if(!empty($actual_production)){
                		$total_quality = round(((($actual_production - $total_rejection) / $actual_production) * 100),2);
            		}

            		$total_oee = round(($availability_total * $parformance_today * $total_quality) / 10000,2);
                    $row_data = new stdClass();
                    if($company_id == 100 || $company_id == 150){
                        $row_data->fromdate = date('d/m/Y',strtotime($fromdate));
                    }else{
                        $row_data->fromdate = $fromdate;
                    }
                    $row_data->shift_name = $row->shift_name;
                    $row_data->shift_hours = $prow->starttime_working.'-'.$prow->endtime_working;
                    $row_data->location_name = $location->location_name ?? "";
                    $row_data->model_name = $prow->mould_name ?? '';
                    $row_data->model_id = $model_id ?? '';
                    $row_data->sap_code = $sap_code;
                    $row_data->minutes_diff =  $hourly_plan_production > 0 ? $available_minutes : 0;
                    $row_data->npa_time = $npa_time ?? 0;
                    $row_data->plan_production = $hourly_plan_production ?? 0;
                    $row_data->production_weight = $production_weight ?? 0;
                    $row_data->actual_production = $actual_production;
                    $row_data->total_shot = $total_today_production;
                    $row_data->difference = $difference;
                    $row_data->achivement = $achivement;
                    $row_data->total_rejection = $total_rejection;
                    $row_data->rejection_parc = $rejection_parc;
                    $row_data->total_downtime = $total_downtime_count;
                    $row_data->uptime = $todayuptime;
                    $row_data->downtime_new = $downtime_new;
                    $row_data->downtime_parcentage = $downtime_parcentage;
                    $row_data->availability_total = $availability_total;
                    $row_data->parformance_today = $parformance_today;
                    $row_data->total_quality = $total_quality;
                    $row_data->total_oee = $total_oee;
                    $data[] = $row_data;
                }

            }

            $is_more_data = count($data) === $pagelimit;
            $offset = $is_more_data ? count($data) + (int) $offset : $offset;

            $response = [
                'status' => 'success',
                'message' => 'Listed successfully',
                'is_more_data'=> $is_more_data,
                'offset' => $offset,
                'Root'=> $data
            ];
            $this->response($response, 200);

        }catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }

    public function combinedOEEData_get(){
        try {

            $module_id = $this->input->get("module_id");
            $machine_id = $this->input->get("machine_id");
            $fromdate = $this->input->get("fromdate");
            $todate = $this->input->get("todate");
            $month = $this->input->get("month");
            $year = $this->input->get("year");

            $param_req = ['module_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
            if ($param_error):
                $this->response($param_error, 403);
            endif;
            // $decodedToken = $this->authorizationcheck->checkAuthorization();
            // if (!$decodedToken):
            //     $response = [
            //         'status' => 'invalid',
            //         'message' => SESSION_EXPIRE_MSG
            //     ];
            //     $this->response($response, 403);
            // endif;

            if(!empty($fromdate) && !empty($todate)){
                $fromdate = date('Y-m-d',strtotime($fromdate));
                $todate = date('Y-m-d',strtotime($todate));
            }else{
                if(!empty($month) && !empty($year)){
                    $fromdate = date('Y-m-d', strtotime($year."-".$month."-01"));
                    $todate = date('Y-m-t', strtotime($year."-".$month."-01"));
                }else{
                    $fromdate = date('Y-m-d');
                    $todate = date('Y-m-d');
                    $month = date('Y-m-d',strtotime($fromdate));
                }
            }

            $month = date('m',strtotime($fromdate));
            $year = date('Y',strtotime($fromdate));
            $combined_table = "tbl_combined_oee_".$module_id."_".$month."_".$year;


            if(!$this->db->table_exists($combined_table)):
                $response = [
                    'status' => 'error',
                    'message' => 'Combined Data Table '.$combined_table.' does not exists!'
                ];
                $this->response($response, 404);
            endif;

            $whrr = "";
            if(!empty($machine_id) && $machine_id > 0){
                $whrr = " AND cm.machine_id = ".$machine_id;
            }

            $result = $this->db->query("SELECT cm.id,cm.company_id,cm.module_id,cm.created_at AS report_datetime,cm.shift_date,cm.starttime_working,cm.endtime_working,cm.shift,cm.machine_id,cm.machine_name,cm.model_id,cm.model_name,cm.ideal_cycle_time,cm.per_min_ideal_cycle_time_min,cm.available_minutes,cm.npa,cm.uptime,cm.downtime,cm.plan_production,cm.active_multipler,cm.ict_frequency,cm.cavity_weight,cm.machine_production,cm.actual_production FROM ".$combined_table." AS cm WHERE cm.module_id = ".$module_id." AND cm.shift_date BETWEEN '".$fromdate."' AND '".$todate."'".$whrr)->result() ?? array();

            $data = $result;

            $response = [
                'status' => 'success',
                'message' => 'Listed successfully',
                'Root'=> $data
            ];
            $this->response($response, 200);

        }catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }
}
?>