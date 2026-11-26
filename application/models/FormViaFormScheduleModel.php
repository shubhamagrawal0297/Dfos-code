<?php

Class FormViaFormScheduleModel extends CI_Model
{
    protected $table_form_via_form_schedules = 'form_via_form_schedules';
    
    public function getScheduleListFvF($array_arg, $sort_order){
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("company_id",$array_arg['company_id']);
        $this->db->where("module_id",$array_arg['module_id']);
        $this->db->where("fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $this->db->order_by('created_at', $sort_order);
        $res = $this->db->get($this->table_form_via_form_schedules);
        if ($res->num_rows() > 0){
            return $res->result();
        } else{
            return array();
        }
    }

    public function getUserListForSCheduleFvF($array_arg){
        
        $res = "SELECT CONCAT(firstname,' ',lastname) as name,user_id,user_type FROM users where company_id = " . $this->scheduleSqlText($array_arg['company_id']) . " AND (FIND_IN_SET(" . $this->scheduleSqlText($array_arg['module_id']) . ", user_modules) OR user_modules = '') AND (user_role > 2 AND user_role !=4) AND deleted_at = '0000-00-00 00:00:00' AND user_status = 0";
        if($array_arg['fvf_main_form_id'] && $array_arg['assigned_users']){
            $res .=" AND user_id IN (".$array_arg['assigned_users'].")";
        }
        $res = $this->db->query($res);
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }

    public function checkAlreadyScheduleFvF($array_arg){
        $this->db->select("fvf_schedule_id");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("fvf_main_form_id",$array_arg['fvf_main_form_id']);
        if($array_arg['area_id']){
            $this->db->where("area_id",$array_arg['area_id']);
        }
        if($array_arg['resource_id']){
            $this->db->where("resource_id",$array_arg['resource_id']);
        }
        if($array_arg['subresource_id']){
            $this->db->where("subresource_id",$array_arg['subresource_id']);
        }
        if($array_arg['shift_id']){
            $this->db->where("shift_id",$array_arg['shift_id']);
        }
        $rangeStart = $this->scheduleSqlText($array_arg['startdate']);
        $rangeEnd = $this->scheduleSqlText($array_arg['enddate']);
        $this->db->where("((fvf_schedule_startdate BETWEEN $rangeStart AND $rangeEnd) OR (fvf_schedule_enddate BETWEEN $rangeStart AND $rangeEnd))", null, false);
        if($array_arg['schedule_user_id']){
            $this->db->where("FIND_IN_SET(" . (int) $array_arg['schedule_user_id'] . ",fvf_schedule_users) !=", 0);
        }
        if($array_arg['id']){
            $this->db->where("fvf_schedule_id !=",$array_arg['id']);
        }
        $res = $this->db->get($this->table_form_via_form_schedules);
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }

    public function getScheduleListFvFApi($array_arg){

        $this->db->select("fs.*,fm.fvf_main_form_id,fm.fvf_main_form_name,fm.is_section_wise_audit,dt.department_name,dt.plant_id,(SELECT location_name FROM locations WHERE location_id = fs.resource_id) as resource_name");
        $this->db->from("form_via_form_schedules fs");
        $this->db->join("form_via_form_main_forms fm","fm.fvf_main_form_id = fs.fvf_main_form_id");
        $this->db->join("departments dt","dt.department_id = fs.area_id",'LEFT');
        if($array_arg['module_id']){
            $this->db->where("fs.module_id",$array_arg['module_id']);    
        }
        if($array_arg['search_value']){
            $like = $this->scheduleLike($array_arg['search_value']);
            $this->db->having("( fm.fvf_main_form_name LIKE $like OR dt.department_name LIKE $like OR resource_name LIKE $like)", null, false);
        }
        $this->db->where("fs.company_id",$array_arg['company_id']);
        $this->db->where("fm.deleted_at","0000-00-00 00:00:00");
        $this->db->where("fs.deleted_at","0000-00-00 00:00:00");

        //$this->db->where("('".$array_arg['monthyear']."' BETWEEN DATE_FORMAT(fs.fvf_schedule_startdate,'%Y-%m') AND DATE_FORMAT(fs.fvf_schedule_enddate,'%Y-%m'))");//month all schedule
        $this->db->where("(" . $this->scheduleSqlText($array_arg['date']) . " BETWEEN DATE_FORMAT(fs.fvf_schedule_startdate,'%Y-%m-%d') AND DATE_FORMAT(fs.fvf_schedule_enddate,'%Y-%m-%d'))", null, false);

        $this->db->where("FIND_IN_SET(" . (int) $array_arg['user_id'] . ",fs.fvf_schedule_users) !=", 0);
        $res = $this->db->get();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }

        /*$this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("company_id",$array_arg['company_id']);
        if($array_arg['module_id']){
            $this->db->where("module_id",$array_arg['module_id']);    
        }
        $this->db->where("fvf_main_form_id IN (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE deleted_at = '0000-00-00 00:00:00')");
        
        //$this->db->where("('".$array_arg['monthyear']."' BETWEEN DATE_FORMAT(fvf_schedule_startdate,'%Y-%m') AND DATE_FORMAT(fvf_schedule_enddate,'%Y-%m'))");//month all schedule
        
        $this->db->where("(" . $this->scheduleSqlText($array_arg['date']) . " BETWEEN DATE_FORMAT(fvf_schedule_startdate,'%Y-%m-%d') AND DATE_FORMAT(fvf_schedule_enddate,'%Y-%m-%d'))", null, false);//day schedule

        $this->db->where("FIND_IN_SET(" . (int) $array_arg['user_id'] . ",fvf_schedule_users) !=", 0);
        $res = $this->db->get($this->table_form_via_form_schedules);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }*/
    }
    public function checkFormAuditedforSchedule($array_arg){
        $this->db->select('fvf_main_audit_id,created_at');
        if(!$array_arg['is_allow_once']){
            $this->db->where("user_id",$array_arg['user_id']);
        }
        $this->db->where("DATE(created_at) BETWEEN " . $this->scheduleSqlText($array_arg['schedule_startdate']) . " AND " . $this->scheduleSqlText($array_arg['schedule_enddate']), null, false);
        $this->db->where('fvf_main_form_id',$array_arg['fvf_main_form_id']);
        $this->db->where("fvf_schedule_id",$array_arg['fvf_schedule_id']);
        $this->whereScheduleCountedAudit();
        $res = $this->db->get("form_via_form_main_audits");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return false;
        }
    }

    public function getTotalAuditsSchedule($array_arg){
        //@kiran@10062025 - Bug :- Backdated Schedules: Some Users are able to see backdated schedules, and in some cases, are even able to perform audits on those, which should ideally be restricted.
        if($array_arg['shift_id']){
            $shiftData = $this->db->select('shift_id')
                ->where('shift_id', $array_arg['shift_id'])
                ->where('deleted_at', '0000-00-00 00:00:00')
                ->where('end_day', '1')
                ->get('tbl_shift');
            if($shiftData->num_rows() > 0){
                $array_arg['schedule_startdate'] = date('Y-m-d', strtotime('-1 day', strtotime($array_arg['schedule_startdate'])));
            }
        }
        //end@kiran@10062025
        $this->db->select('fvf_main_audit_id,created_at');
        $this->db->where("DATE(created_at) BETWEEN " . $this->scheduleSqlText($array_arg['schedule_startdate']) . " AND " . $this->scheduleSqlText($array_arg['schedule_enddate']), null, false);
        $this->db->where('fvf_main_form_id',$array_arg['fvf_main_form_id']);
        $this->db->where("fvf_schedule_id",$array_arg['fvf_schedule_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->whereScheduleCountedAudit();
        $res = $this->db->get("form_via_form_main_audits");
        if ($res->num_rows() > 0){
            return (string)count($res->result());
        }else{
            return "0";
        }
    }
    
    public function getWeekMonthDateFromScheduleDate($schedule_date,$date,$type){
        //$res = $this->FormViaFormScheduleModel->getWeekMonthDateFromScheduleDate("2020-1-3","2020-2-24","MONTH");
        $type = strtoupper((string) $type);
        if (!in_array($type, array('DAY', 'WEEK', 'MONTH', 'YEAR'), true)) {
            return false;
        }
        $scheduleDateSql = $this->scheduleSqlText($schedule_date);
        $dateSql = $this->scheduleSqlText($date);
        $sql = "SELECT date($scheduleDateSql)+INTERVAL (SELECT TIMESTAMPDIFF($type,$scheduleDateSql,$dateSql)) $type as date";
        $res = $this->db->query($sql);
        if ($res->num_rows() > 0){
            $result = $res->row();
            $start_date = $result->date;
            $end_date = date("Y-m-d", strtotime("$start_date +1 ".$type.""));
            return array("start_date"=>$start_date,"end_date"=>$end_date);
        }else{
            return false;
        }
    }

    public function getWeekMonthRangeDynamicSchedule($array_arg){
        $isformaudited = $this->FormViaFormScheduleModel->checkFormAuditedforSchedule($array_arg);
        if($isformaudited){
            if(date("Y-m-d",strtotime($isformaudited->created_at)) == $array_arg['schedule_enddate']){
                return array("start_date"=>$array_arg['schedule_enddate'],"end_date"=>$array_arg['schedule_enddate']);
            }
            $start_date = date("Y-m-d",strtotime($isformaudited->created_at));
            $start_date = date("Y-m-d",strtotime("+1 day",strtotime($start_date)));
            $end_date = date("Y-m-d", strtotime("$start_date +1 ".$array_arg['type'].""));
            return array("start_date"=>$start_date,"end_date"=>$end_date);
        }
    }

    public function checkAnyScheduleExitsForUserApi($array_arg){
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $this->db->where("(" . $this->scheduleSqlText($array_arg['date']) . " BETWEEN fvf_schedule_startdate AND fvf_schedule_enddate)", null, false);
        if($array_arg['area_id']){
            //$this->db->where("area_id",$array_arg['area_id']);
            $this->db->group_start();
            $this->db->where('area_id', $array_arg['area_id']);
            $this->db->or_where('area_id IS NULL');
            $this->db->or_where('area_id', 0);
            $this->db->group_end();
        }
        if($array_arg['resource_id']){
            //$this->db->where("resource_id",$array_arg['resource_id']);
            $this->db->group_start();
            $this->db->where('resource_id', $array_arg['resource_id']);
            $this->db->or_where('resource_id IS NULL');
            $this->db->or_where('resource_id', 0);
            $this->db->group_end();
        }
        if($array_arg['subresource_id']){
            //$this->db->where("subresource_id",$array_arg['subresource_id']);
            $this->db->group_start();
            $this->db->where('subresource_id', $array_arg['subresource_id']);
            $this->db->or_where('subresource_id IS NULL');
            $this->db->or_where('subresource_id', 0);
            $this->db->group_end();
        }
        $this->db->where("FIND_IN_SET(" . (int) $array_arg['user_id'] . ",fvf_schedule_users) !=", 0);
        $res = $this->db->get($this->table_form_via_form_schedules);
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }

    public function findScheduleRemark($array_arg){
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("fvf_schedule_id",$array_arg['fvf_schedule_id']);
        $this->db->where("user_id",$array_arg['user_id']);
        if ($this->db->field_exists('created_on', 'schedule_user_remarks')) {
            $this->db->where("DATE(COALESCE(created_on, created_at)) >=", $array_arg['fromdate']);
            $this->db->where("DATE(COALESCE(created_on, created_at)) <=", $array_arg['todate']);
        } else {
            $this->db->where("DATE(created_at) >=", $array_arg['fromdate']);
            $this->db->where("DATE(created_at) <=", $array_arg['todate']);
        }
        $this->db->order_by("created_at","desc");
        $res = $this->db->get("schedule_user_remarks");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }

    /* New calendar schedule list 27-09-2022 */
    public function getSchedulesCalendar($arg){

        $user_id = $arg['user_id'];
        $module_id = $arg['module_id'];
        $company_id = $arg['company_id'];
        $date = $arg['date'];
        $search_value = $arg['search_value'];
        $filter_status = 0;//$arg['filter_status'];
        $offset = $arg['offset'] == 1 ? 0 : $arg['offset'];

        $this->db->select("fs.*,fm.fvf_main_form_id,fm.fvf_main_form_name,fm.is_section_show,fm.is_section_shift_audit,fm.is_section_wise_audit,dt.department_name,dt.plant_id,(SELECT location_name FROM locations WHERE location_id = fs.resource_id) as resource_name");
        $this->db->from("form_via_form_schedules fs");
        $this->db->join("form_via_form_main_forms fm","fm.fvf_main_form_id = fs.fvf_main_form_id");
        $this->db->join("departments dt","dt.department_id = fs.area_id",'LEFT');
        if($module_id){
            $this->db->where("fs.module_id",$module_id);    
        }
        if($search_value){
            $like = $this->scheduleLike($search_value);
            $prefix = $this->scheduleLike($search_value, true);
            $this->db->having("( fm.fvf_main_form_name LIKE $like OR dt.department_name LIKE $like OR resource_name LIKE $like OR fs.fvf_schedule_id LIKE $prefix)", null, false);
        }
        $this->db->where("fs.company_id",$company_id);
        $this->db->where("fm.deleted_at","0000-00-00 00:00:00");
        $this->db->where("fs.deleted_at","0000-00-00 00:00:00");
        $this->db->where("(" . $this->scheduleSqlText($date) . " BETWEEN DATE_FORMAT(fs.fvf_schedule_startdate,'%Y-%m-%d') AND DATE_FORMAT(fs.fvf_schedule_enddate,'%Y-%m-%d'))", null, false);
        $this->db->where("FIND_IN_SET(" . (int) $user_id . ",fs.fvf_schedule_users) !=", 0);
        if($offset){
            $this->db->limit(50, $offset);
        }
        $this->applyScheduleOrder('fs');
        $res = $this->db->get();

        if(!$res->num_rows() > 0){
            return array();
        }

        $result = $res->result();

        $data = array();

        $infra_label = $this->Sitefunction->infraLabels(array("company_id"=>$company_id,"label_type"=>"infra"));

        foreach($result as $value):

            $return_response = array(
                "fvf_schedule_id"=>$value->fvf_schedule_id,
                "form_name"=>$value->fvf_main_form_name,
                "is_section_wise_audit"=>$value->is_section_wise_audit,
                "fvf_main_form_id"=>$value->fvf_main_form_id,
                "fvf_schedule_type"=>$value->fvf_schedule_type,
                "fvf_schedule_frequency"=>$value->fvf_schedule_frequency,
                "schedule_user_remark"=>"",
                "is_not_planned" => $value->is_not_planned ?? 0,
                "is_notplanned_marked"=>"0",
                "is_daily_frequency"=>0,
                "is_section_shift_audit"=>$value->is_section_shift_audit,
                "is_section_show"=>$value->is_section_show,
            );
            $plant_data = $this->Sitefunction->fetchData("plants",array("plant_id"=>$value->plant_id ?? 0),"plant_name")[0] ?? "";
            $subresource_data = $this->Sitefunction->fetchData("subresources",array("subresource_id"=>$value->subresource_id),"subresource_name")[0] ?? "";
            $return_response['area_name'] = $value->department_name ?? "";
            $return_response['resource_name'] = $value->resource_name ?? "";
            $return_response['subresource_name'] = $subresource_data->subresource_name ?? "";
            $return_response['plant_name'] = $plant_data->plant_name ?? "";
            $return_response['plant_label'] = $infra_label->plant;
            $return_response['area_label'] = $infra_label->area;
            $return_response['resource_label'] = $infra_label->resource;
            $return_response['subresource_label'] = $infra_label->subresource;
            $return_response['audit_done_today'] = "0";
            $return_response['audit_total_today'] = $value->fvf_schedule_frequency_daily ?? "0";

            /*$return_response['fvf_section_id'] = "";
            if($value->is_section_wise_audit):
                $fvf_section_data = $this->FormViaFormMainModel->getMainFormSectionListApi(array("fvf_main_form_id"=>$value->fvf_main_form_id,"is_first"=>1));
                $return_response['fvf_section_id'] = $fvf_section_data->fvf_section_id ?? "";
            endif;*/

            /*
            @kiran@4-5-23 
            -> If the form is marked for section-wise audit and the 'show section list' flag is disabled, then pass the 'fvf_section_id'.
            */
            $return_response['fvf_section_id'] = "";
            if($value->is_section_wise_audit == 1 && $value->is_section_show != 1):
                $sectionData = $this->FormViaFormMainModel->nextSectionIdApi(array("fvf_main_form_id"=>$value->fvf_main_form_id,"user_id"=>$user_id));
                $return_response['fvf_section_id'] = $sectionData->fvf_section_id ?? "";
            endif;
            
            /*$first_date_this_month = date('Y-m-01',strtotime($date));
            $last_date_this_month  = date('Y-m-t',strtotime($date));
            $first_day = date("d",strtotime($first_date_this_month));
            $last_day = date("d",strtotime($last_date_this_month));
            $year_month = date("Y",strtotime($date))."-".date("m",strtotime($date));*/

            $first_day = date("d",strtotime($date));
            $last_day = date("d",strtotime($date));
            $year_month = date("Y",strtotime($date))."-".date("m",strtotime($date));

            $compare_date = "";

            for ($i=$first_day; $i <= $last_day ; $i++) {

                $loopDate = $year_month."-".$i;
                $loopDate_new = date('Y-m-d', strtotime($loopDate));

                if(strtotime($value->fvf_schedule_startdate) <= strtotime($loopDate) && strtotime($value->fvf_schedule_enddate) >= strtotime($loopDate)){

                    $is_meeting = 0;
                    $is_closed_data = "";

                    $audit_check_start_date = "";
                    $audit_check_end_date = "";

                    if($value->fvf_schedule_frequency== 'Daily'){
                        $return_response['schedule_date'] = $loopDate_new;
                        $audit_check_start_date = $return_response['schedule_date'];
                        $audit_check_end_date = $return_response['schedule_date'];
                        $is_meeting = 1;
                    }
                    
                    if($value->fvf_schedule_frequency== 'Weekly'){

                        $return_response['schedule_date'] = $loopDate_new;

                        $date_week = $this->getWeekMonthDateFromScheduleDate($value->fvf_schedule_startdate,$return_response['schedule_date'],"WEEK");

                        if($value->fvf_schedule_type == 1){ //Dynamic Schedule
                            $array_dyn = array("user_id"=>$user_id,"fvf_main_form_id"=>$value->fvf_main_form_id,"schedule_startdate"=>$value->fvf_schedule_startdate,"schedule_enddate"=>$loopDate_new,"fvf_schedule_id"=>$value->fvf_schedule_id,"is_allow_once"=>$value->is_allow_once,"type"=>"WEEK");
                            $dynamic_dates = $this->FormViaFormScheduleModel->getWeekMonthRangeDynamicSchedule($array_dyn);
                            $date_week = $dynamic_dates ? $dynamic_dates : $date_week;
                        }

                        $audit_check_start_date = $date_week['start_date'];
                        $audit_check_end_date = $date_week['end_date'];
                        $is_meeting = 1;
                    }

                    if($value->fvf_schedule_frequency== 'Monthly'){
                        
                        $return_response['schedule_date'] = $loopDate_new;

                        $date_month = $this->getWeekMonthDateFromScheduleDate($value->fvf_schedule_startdate,$return_response['schedule_date'],"MONTH");

                        if($value->fvf_schedule_type == 1){ //Dynamic Schedule
                            $array_dyn = array("user_id"=>$user_id,"fvf_main_form_id"=>$value->fvf_main_form_id,"schedule_startdate"=>$value->fvf_schedule_startdate,"schedule_enddate"=>$loopDate_new,"fvf_schedule_id"=>$value->fvf_schedule_id,"is_allow_once"=>$value->is_allow_once,"type"=>"MONTH");
                            $dynamic_dates = $this->FormViaFormScheduleModel->getWeekMonthRangeDynamicSchedule($array_dyn);
                            $date_month = $dynamic_dates ? $dynamic_dates : $date_month;
                        }
                        
                        $audit_check_start_date = $date_month['start_date'];
                        $audit_check_end_date = $date_month['end_date'];
                        $is_meeting = 1;
                    }

                    if($value->fvf_schedule_frequency== 'Custom'){
                        
                        $return_response['schedule_date'] = $loopDate_new;

                        $sql = "SELECT DATEDIFF('".$loopDate_new."', '".$value->fvf_schedule_startdate."') as days";
                        $res_d = $this->db->query($sql);
                        $days_diff = $res_d->row()->days;
                        
                        $day_count = 0;
                        if($value->fvf_schedule_frequency_days){
                            $day_count = $days_diff % $value->fvf_schedule_frequency_days;
                        }

                        if($day_count == 0){
                            $compare_date = $return_response['schedule_date'];
                            $audit_check_start_date = $return_response['schedule_date'];
                            $audit_check_end_date = $return_response['schedule_date'];
                            $is_meeting = 1;
                        }else{
                            
                            /*if($compare_date){
                                $Timestamp = strtotime($compare_date);
                                $TotalTimeStamp = strtotime('+ '.$value->fvf_schedule_frequency_days.' days', $Timestamp);
                                $compare_enddate =  date('Y-m-d', $TotalTimeStamp);
                                if($compare_enddate == $return_response['schedule_date']){
                                    $audit_check_start_date = $compare_date;
                                    $audit_check_end_date = $compare_enddate;
                                    $is_meeting = 1;
                                }
                            }*/

                            $this->load->model('FormViaFormReportModel');
                            $frequency_days = $value->fvf_schedule_frequency_days;
                            $start_date_schedule = date('Y-m-d', strtotime('-'.$frequency_days.' days', strtotime($value->fvf_schedule_startdate)));
                            $array_date = array("start_date"=>$start_date_schedule,"end_date"=>$value->fvf_schedule_enddate,"frequency"=>'DAY',"frequency_days"=>$frequency_days,"frequency_value"=>$value->fvf_schedule_frequency);
                            $dates = $this->FormViaFormReportModel->findDateRangeBetweenDates($array_date);
                            $custom_range_date = array();
                            $loopDate_new_str = strtotime($loopDate_new);
                            foreach($dates as $date_cm):
                                $start_date_str = strtotime($date_cm->start_date);
                                $end_date_str = strtotime($date_cm->end_date);
                                if($start_date_str <= $loopDate_new_str && $end_date_str >= $loopDate_new_str):
                                    $custom_range_date = $date_cm;
                                    $audit_check_start_date = $date_cm->start_date;
                                    $audit_check_end_date = $date_cm->end_date;
                                    $is_meeting = 1;
                                    break;
                                endif;
                            endforeach;
                        }
                    }

                    if($is_meeting){

                        $argSchRrm = array('fvf_schedule_id'=>$value->fvf_schedule_id,"user_id"=>$user_id,"fromdate"=>$audit_check_start_date,"todate"=>$audit_check_end_date);
                        $scheduleUserRemark = $this->FormViaFormScheduleModel->findScheduleRemark($argSchRrm);
                        $return_response['schedule_user_remark'] = $scheduleUserRemark ? $scheduleUserRemark->schedule_user_remark : '';

                        $array_check = array("user_id"=>$user_id,"fvf_main_form_id"=>$value->fvf_main_form_id,"schedule_startdate"=>$audit_check_start_date,"schedule_enddate"=>$audit_check_end_date,"fvf_schedule_id"=>$value->fvf_schedule_id,"is_allow_once"=>$value->is_allow_once);
                        $is_closed_data = $this->FormViaFormScheduleModel->checkFormAuditedforSchedule($array_check);

                        if($value->fvf_schedule_frequency == 'Daily'){
                            $total_audited = $this->FormViaFormScheduleModel->getTotalAuditsSchedule($array_check);
                        }

                        if($value->fvf_schedule_frequency == 'Daily' && $value->fvf_schedule_frequency_daily && $total_audited == $value->fvf_schedule_frequency_daily){
                            $return_response['audit_done_today'] = $total_audited ?? 0;
                            $return_response['schedule_audit_status'] = "Completed";
                        }else if($value->fvf_schedule_frequency == 'Daily' && !$value->fvf_schedule_frequency_daily && $is_closed_data){
                            $return_response['schedule_audit_status'] = "Completed";
                        }else if($is_closed_data){
                            $return_response['schedule_audit_status'] = "Completed";
                        }else if($return_response['schedule_date'] > $date){
                            $return_response['schedule_audit_status'] = 'Pending';
                        }else if($return_response['schedule_date'] == $date){
                            $return_response['schedule_audit_status'] = 'Pending';
                        }else{
                            $return_response['schedule_audit_status'] = 'Skip';
                        }
                        
                        if($filter_status && $filter_status == 1):
                            if($return_response['schedule_audit_status'] == 'Pending'):
                                $data[] = $return_response;
                            endif;
                        elseif($filter_status && $filter_status == 2):
                            if($return_response['schedule_audit_status'] == 'Completed'):
                                $data[] = $return_response;
                            endif;
                        else:
                            $data[] = $return_response;
                        endif;
                    }
                }
            }

        endforeach;

        return $data;
    }
    public function getSchedulesCalendarNew_query($arg){
        
        $user_id = $arg['user_id'];
        $module_id = $arg['module_id'];
        $company_id = $arg['company_id'];
        $date = $arg['date'];
        $search_value = $arg['search_value'];
        $filter_status = $arg['filter_status'];
        $offset = $arg['offset'];
        $defaultlimit = 10;

        // $this->db->query("SET @maxRecursion = ( SELECT ROUND(  CASE WHEN fvf_schedule_frequency = 'Monthly' THEN  TIMESTAMPDIFF(MONTH, fvf_schedule_startdate, fvf_schedule_enddate) + 1 WHEN fvf_schedule_frequency = 'Weekly' THEN TIMESTAMPDIFF(WEEK, fvf_schedule_startdate, fvf_schedule_enddate) + 1 WHEN fvf_schedule_frequency = 'Daily' THEN TIMESTAMPDIFF(DAY, fvf_schedule_startdate, fvf_schedule_enddate) + 1
        //     WHEN fvf_schedule_frequency = 'Custom' THEN ( TIMESTAMPDIFF(DAY, 
        //     fvf_schedule_startdate, fvf_schedule_enddate) + 1 ) / 
        //     fvf_schedule_frequency_days END ) as diff FROM 
        //     form_via_form_schedules HAVING MAX(diff) )");

        $this->db->query("SET @maxRecursion = 10");

        $schedule_startdatequery ="CASE WHEN fvf_schedule_frequency = 'Monthly' THEN  DATE_ADD(A.fvf_schedule_startdate, INTERVAL Iterator.Iterations-1 MONTH) WHEN fvf_schedule_frequency = 'Weekly' THEN  DATE_ADD(A.fvf_schedule_startdate, INTERVAL Iterator.Iterations-1 WEEK) WHEN fvf_schedule_frequency = 'Daily' THEN  DATE_ADD(A.fvf_schedule_startdate, INTERVAL Iterator.Iterations-1 DAY) WHEN fvf_schedule_frequency = 'Custom' THEN  DATE_ADD(A.fvf_schedule_startdate, INTERVAL ( (Iterator.Iterations - 1) * A.fvf_schedule_frequency_days) DAY) END";
        $schedule_enddatequery ="CASE WHEN fvf_schedule_frequency = 'Monthly' THEN  IF(DATE_SUB(DATE_ADD(A.fvf_schedule_startdate, INTERVAL Iterator.Iterations MONTH),INTERVAL 1 DAY) <= A.fvf_schedule_enddate, DATE_SUB(DATE_ADD(A.fvf_schedule_startdate, INTERVAL Iterator.Iterations MONTH),INTERVAL 1 DAY), A.fvf_schedule_enddate) WHEN fvf_schedule_frequency = 'Weekly' THEN  IF(DATE_SUB(DATE_ADD(A.fvf_schedule_startdate, INTERVAL Iterator.Iterations WEEK),INTERVAL 1 DAY) <= A.fvf_schedule_enddate, DATE_SUB(DATE_ADD(A.fvf_schedule_startdate, INTERVAL Iterator.Iterations WEEK),INTERVAL 1 DAY), A.fvf_schedule_enddate) WHEN fvf_schedule_frequency = 'Daily' THEN IF(DATE_ADD(A.fvf_schedule_startdate, INTERVAL Iterator.Iterations-1 DAY) <= A.fvf_schedule_enddate, DATE_ADD(A.fvf_schedule_startdate, INTERVAL Iterator.Iterations-1 DAY), A.fvf_schedule_enddate) WHEN fvf_schedule_frequency = 'Custom' THEN IF( DATE_ADD(A.fvf_schedule_startdate, INTERVAL ( ( (Iterator.Iterations) * A.fvf_schedule_frequency_days) -1 ) DAY) <= A.fvf_schedule_enddate, DATE_ADD(A.fvf_schedule_startdate, INTERVAL ( ( (Iterator.Iterations) * A.fvf_schedule_frequency_days) -1 ) DAY), A.fvf_schedule_enddate) END";
        $having_where = " AND (" . $this->scheduleSqlText($date) . " BETWEEN startdate AND enddate)";
        $limit = "";
        if($filter_status == 1): 
            $having_where .=" AND schedule_audit_status = 'Pending'";
        endif;
        if($filter_status == 2): 
            $having_where .=" AND schedule_audit_status = 'Completed'";
        endif;
        if($search_value): 
            $having_where .= " AND form_name LIKE " . $this->scheduleLike($search_value); 
        endif;
        if($offset):
            $offset = $offset == 1 ? 0 : $offset;
        endif;
        $limit = " LIMIT 10";

        $schedulequery = $this->db->query("WITH RECURSIVE Iterator AS  ( SELECT 1 AS Iterations UNION ALL SELECT Iterations + 1 FROM Iterator WHERE Iterations < @maxRecursion ) SELECT A.*, Iterator.Iterations as sequence_no,".$schedule_startdatequery." as startdate,".$schedule_enddatequery." as enddate, IFNULL( ( SELECT 'Completed' FROM `form_via_form_main_audits` as adt WHERE DATE(adt.created_at) >= ".$schedule_startdatequery." AND DATE(adt.created_at) <= ".$schedule_enddatequery." AND adt.fvf_schedule_id = A.fvf_schedule_id LIMIT 1),'Pending') as schedule_audit_status FROM form_via_form_schedules AS A RIGHT JOIN Iterator ON Iterator.Iterations <= @maxRecursion WHERE A.deleted_at = '0000-00-00 00:00:00' AND A.module_id = " . (int) $module_id . " AND FIND_IN_SET(" . $this->scheduleSqlText($user_id) . ",A.fvf_schedule_users) HAVING ( startdate <= enddate) ".$having_where." ORDER BY fvf_schedule_id,sequence_no ASC ".$limit."");
        if(!$schedulequery->num_rows() > 0):
            return array();
        endif;
        $schedules = $schedulequery->result();
        
        $infra_label = $this->Sitefunction->infraLabels(array("company_id"=>$company_id,"label_type"=>"infra"));
        $this->load->model('FormViaFormMainModel');

        foreach($schedules as $scheduledata):
                        
            $form_data = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$scheduledata->fvf_main_form_id ?? 0),"fvf_main_form_name,is_section_wise_audit,fvf_main_form_id")[0] ?? "";
            $plant_data = $this->Sitefunction->fetchData("plants",array("plant_id"=>$scheduledata->plant_id ?? 0),"plant_name")[0] ?? "";
            $area_data = $this->Sitefunction->fetchData("departments",array("department_id"=>$scheduledata->area_id ?? 0),"department_name")[0] ?? "";
            $resource_data = $this->Sitefunction->fetchData("locations",array("location_id"=>$scheduledata->resource_id ?? 0),"location_name")[0] ?? "";
            $subresource_data = $this->Sitefunction->fetchData("subresources",array("subresource_id"=>$scheduledata->subresource_id),"subresource_name")[0] ?? "";

            $fvf_section_id = "";
            if($form_data->is_section_wise_audit):
                $fvf_section_data = $this->FormViaFormMainModel->getMainFormSectionListApi(array("fvf_main_form_id"=>$form_data->fvf_main_form_id,"is_first"=>1));
                $fvf_section_id = $fvf_section_data->fvf_section_id ?? "";
            endif;

            $return_response = array(
                "fvf_schedule_id"=>$scheduledata->fvf_schedule_id,
                "form_name"=>$scheduledata->form_name,
                "is_section_wise_audit"=>$form_data->is_section_wise_audit ?? "0",
                "fvf_section_id"=>$fvf_section_id,
                "fvf_main_form_id"=>$scheduledata->fvf_main_form_id,
                "fvf_schedule_type"=>$scheduledata->fvf_schedule_type,
                "fvf_schedule_frequency"=>$scheduledata->fvf_schedule_frequency,
                "schedule_user_remark"=>"",
                "schedule_date"=>$date,
                "schedule_startdate"=>$scheduledata->startdate,
                "schedule_enddate"=>$scheduledata->enddate,
                "fvf_main_audit_id"=>$scheduledata->audit_id ?? "",
                "audit_done_today"=>"0",
                "plant_name"=>$plant_data->plant_name ?? "",
                "area_name"=>$area_data->department_name ?? "",
                "resource_name"=>$resource_data->location_name ?? "",
                "subresource_name"=>$subresource_data->subresource_name ?? "",
                "plant_label"=>$infra_label->plant ?? "",
                "area_label"=>$infra_label->area ?? "",
                "resource_label"=>$infra_label->resource ?? "",
                "subresource_label"=>$infra_label->subresource ?? "",
                "schedule_audit_status"=>$scheduledata->schedule_audit_status
            );

            if($scheduledata->fvf_schedule_frequency == 'Daily'):
                $array_check = array("schedule_startdate"=>$scheduledata->startdate,"schedule_enddate"=>$scheduledata->enddate,"fvf_schedule_id"=>$scheduledata->fvf_schedule_id,"fvf_main_form_id"=>$scheduledata->fvf_main_form_id);
                $return_response['audit_done_today'] = $this->FormViaFormScheduleModel->getTotalAuditsSchedule($array_check);
            endif;

            $argSchRrm = array('fvf_schedule_id'=>$scheduledata->fvf_schedule_id,"user_id"=>$user_id,"fromdate"=>$scheduledata->startdate,"todate"=>$scheduledata->enddate);
            $scheduleUserRemark = $this->FormViaFormScheduleModel->findScheduleRemark($argSchRrm);
            $return_response['schedule_user_remark'] = $scheduleUserRemark ? $scheduleUserRemark->schedule_user_remark : '';

            $data[] = $return_response;
        endforeach;
        
        return $data;
    }

    //final Working
    public function getSchedulesCalendarNew($arg){
        
        $user_id = $arg['user_id'];
        $module_id = $arg['module_id'];
        $company_id = $arg['company_id'];
        $date = $arg['date'];
        $search_value = $arg['search_value'];
        $filter_status = $arg['filter_status'];
        $offset = $arg['offset'];
        //$filter_status = $offset && !$filter_status ? 1 : $filter_status;

        //@kiran@05112025#scheduledayselection - 397874 // Map current date to numeric day: Monday=1 ... Sunday=7
        $today = date('N', strtotime($date));
        //end@kiran

        //@mitesh@24032026#ShowPQCSLinkedDetailsInSchedule - mf.pqcs_linked_with, mf.workflow_approve_status, linked.fvf_main_form_name as linked_form_name added to select list
        $this->db->select("
            sd.*,
            sdinter.id,
            sdinter.startdate,
            sdinter.enddate,
            sdinter.audit_id,
            sdinter.is_notplanned_marked,
            mf.fvf_main_form_name as form_name,
            mf.is_section_wise_audit,
            mf.is_section_shift_audit,
            mf.is_section_show,
            mf.is_checksheet_offline,
            mf.pqcs_linked_with,
            mf.workflow_approve_status,
            linked.fvf_main_form_name as linked_form_name,
            (SELECT department_name FROM departments WHERE department_id = sd.area_id) as area_name,
            (SELECT location_name FROM locations WHERE location_id = sd.resource_id) as resource_name
        ");
        $this->db->from("form_via_form_schedule_intervals sdinter");
        $this->db->join("form_via_form_schedules sd","sdinter.fvf_schedule_id = sd.fvf_schedule_id");
        $this->db->join("form_via_form_main_forms mf","sd.fvf_main_form_id = mf.fvf_main_form_id"); //@kiran@02122024
        $this->db->join("tbl_shift sh", "sd.shift_id = sh.shift_id", "LEFT"); //@kiran@01072025 - 389042 - Show schedule on basis of shift timing in Calendar - API // Join shifts table
        $this->db->join("form_via_form_main_forms linked", "linked.fvf_main_form_id = mf.pqcs_linked_with", "LEFT"); //@mitesh@24032026#ShowPQCSLinkedDetailsInSchedule

        $this->db->where("sd.module_id",$module_id);
        $this->db->where("fvf_schedule_status",0);//@kiran@15092023
        //@kiran for skip schedule feature (1 as skip)
        $this->db->where("sdinter.is_skip",0);
        //@kiran marked as not planned check
        $this->db->where("sdinter.is_notplanned_marked",0);

        $this->db->where("sd.deleted_at","0000-00-00 00:00:00");
        $this->db->where("mf.deleted_at","0000-00-00 00:00:00"); //@kiran@02122024

        $this->db->where("(" . $this->scheduleSqlText($date) . " BETWEEN sdinter.startdate AND sdinter.enddate)", null, false);

        //@kiran@02072024 - Bug :- Schedule has expired in 2023, but even after that it is still visible in today's date.
        $this->db->where("(" . $this->scheduleSqlText($date) . " BETWEEN DATE(sd.fvf_schedule_startdate) AND DATE(sd.fvf_schedule_enddate))", null, false);
        //End

        //@kiran@05112025#scheduledayselection - 397874 - A feature for weekly & monthly schedules by which admin will be able to select any particular date withing these intervals. Now this audit will be visible to user on schedule screen on that day only which is selected // If sd.active_days is NULL or empty -> allow (no restriction), else require today's day to be present in active_days
        $this->db->group_start();
            $this->db->where("sd.active_days IS NULL");
            $this->db->or_where("sd.active_days = ''");
            $this->db->or_where("FIND_IN_SET(".$today.",sd.active_days) !=",0);
        $this->db->group_end();
        //end@kiran@05112025

        $this->db->where("FIND_IN_SET(" . (int) $user_id . ",sdinter.user_id) !=", 0);

        $this->applyScheduleOrder('sd');


        // Shift time based condition
        // $date is in 'Y-m-d' format, get current time in 'H:i:s'
        $currentTime = date('H:i:s');
        $currentDate = $date;
        $todayDate = date('Y-m-d');
        
        $yesterdayDate = date('Y-m-d', strtotime('-1 day'));

        //@kiran@01072025 - 389042 - Show schedule on basis of shift timing in Calendar - API Add shift time logic
        // Also match working_days column of tbl_shift table
        $currentDay = date('l', strtotime($currentDate)); // e.g., 'Monday'
        $this->db->group_start()
            // Option 1: No shift assigned (shift_id = 0)
            ->where('sd.shift_id', 0)
            ->or_group_start()
            // Option 2: Shift is assigned (shift_id != 0)
            ->where('sd.shift_id !=', 0)
            ->group_start()
            // Sub-option 2.1: Overnight shift (end_day = 1)
            ->group_start()
            ->where('sh.end_day', '1')
            ->where("(
                (TIME('".$currentTime."') >= sh.start_time) 
                OR 
                (TIME('".$currentTime."') < sh.end_time)
            )", null, false)
            ->group_start()
                // If working_days is blank, allow all days, else check current day
                ->where("sh.working_days = ''")
                ->or_where("FIND_IN_SET('".$currentDay."', sh.working_days) !=", 0)
            ->group_end()
            ->group_end()
            // Sub-option 2.2: Same-day shift (end_day = 0)
            ->or_group_start()
            ->where('sh.end_day', '0')
            ->where("(
                TIME('".$currentTime."') >= sh.start_time AND 
                TIME('".$currentTime."') < sh.end_time
            )", null, false)
            ->group_start()
                // If working_days is blank, allow all days, else check current day
                ->where("sh.working_days = ''")
                ->or_where("FIND_IN_SET('".$currentDay."', sh.working_days) !=", 0)
            ->group_end()
            ->group_end()
            ->group_end()
            ->group_end()
        ->group_end();
        //end@kiran@01072025

        if($search_value): 
            $like = $this->scheduleLike($search_value);
            $prefix = $this->scheduleLike($search_value, true);
            $this->db->having(" ( form_name LIKE $like OR area_name LIKE $like OR resource_name LIKE $like OR sd.fvf_schedule_id LIKE $prefix )", null, false);
        endif;
        if($filter_status == 1): 
            //$this->db->where("(sdinter.audit_id = 0 OR sdinter.audit_id IS NULL)");//@kiran@19082025 - line commented
            //@kiran@19082025 - Improvement: On the Schedule Calendar screen, add a 'View Detail' button for submitted schedules.
            $this->db->group_start();
            $this->db->where("(sdinter.audit_id = 0 OR sdinter.audit_id IS NULL)");
            $this->db->or_where("sdinter.audit_id IS NOT NULL AND sdinter.audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE is_draft_save = 1 AND deleted_at = '0000-00-00 00:00:00' AND (is_schedule_audit IS NULL OR is_schedule_audit = 1))"); //@mitesh@05102026#ScheduleVsNormalAudit
            $this->db->group_end();
            //end@kiran
        endif;
        if($filter_status == 2): 
            $this->db->where("sdinter.audit_id > ",0);
            $this->db->where("sdinter.audit_id NOT IN (SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE is_draft_save = 1 AND deleted_at = '0000-00-00 00:00:00' AND (is_schedule_audit IS NULL OR is_schedule_audit = 1))"); //@kiran@03062026 - Show only completed audit schedules //@mitesh@05102026#ScheduleVsNormalAudit
        endif;
        if($offset !==''):
            $this->db->limit(50, $offset);
        endif;
        $res = $this->db->get();
        if(!$res->num_rows() > 0):
            return array();
        endif;

       

        $schedules = $res->result();

        $infra_label = $this->Sitefunction->infraLabels(array("company_id"=>$company_id,"label_type"=>"infra"));
        $this->load->model('FormViaFormMainModel');

        foreach($schedules as $scheduledata):

            //$form_data = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$scheduledata->fvf_main_form_id ?? 0),"is_section_wise_audit,fvf_main_form_id,is_section_shift_audit,is_section_show")[0] ?? "";
            //@kiran@02122024 - Bug :Even after deleting checksheet, Schedule is visible for the user.
            $form_data = (object) array("fvf_main_form_id"=>$scheduledata->fvf_main_form_id,"is_section_wise_audit"=>$scheduledata->is_section_wise_audit,"is_section_shift_audit"=>$scheduledata->is_section_shift_audit,"is_section_show"=>$scheduledata->is_section_show,"is_checksheet_offline"=>$scheduledata->is_checksheet_offline);

            $plant_data = $this->Sitefunction->fetchData("plants",array("plant_id"=>$scheduledata->plant_id ?? 0),"plant_name")[0] ?? "";
            $subresource_data = $this->Sitefunction->fetchData("subresources",array("subresource_id"=>$scheduledata->subresource_id),"subresource_name")[0] ?? "";


            /*$fvf_section_id = "";
            if($form_data->is_section_wise_audit):
                $fvf_section_data = $this->FormViaFormMainModel->getMainFormSectionListApi(array("fvf_main_form_id"=>$form_data->fvf_main_form_id,"is_first"=>1));
                $fvf_section_id = $fvf_section_data->fvf_section_id ?? "";
            endif;*/

            /*
            @kiran@4-5-23 
            -> If the form is marked for section-wise audit and the 'show section list' flag is disabled, then pass the 'fvf_section_id'.
            */
            $fvf_section_id = "";
            if($form_data->is_section_wise_audit == 1 && $form_data->is_section_show != 1):
                $sectionData = $this->FormViaFormMainModel->nextSectionIdApi(array("fvf_main_form_id"=>$form_data->fvf_main_form_id,"user_id"=>$user_id));
                $fvf_section_id = $sectionData->fvf_section_id ?? "";
            endif;

            $return_response = array(
                "fvf_schedule_id"=>$scheduledata->fvf_schedule_id,
                "interval_id"=>$scheduledata->id,
                "fvf_schedule_interval_id"=>$scheduledata->id, //@kiran@22092026 - This is the interval ID for the schedule. This will be used to identify the interval for the schedule. pass same parameter in submit api
                "form_name"=>$scheduledata->form_name,
                "is_section_wise_audit"=>$form_data->is_section_wise_audit ?? "0",
                "is_section_shift_audit"=>$form_data->is_section_shift_audit,
                "is_section_show"=>$form_data->is_section_show,
                "fvf_section_id"=>$fvf_section_id,
                "fvf_main_form_id"=>$scheduledata->fvf_main_form_id,
                "fvf_schedule_type"=>$scheduledata->fvf_schedule_type,
                "fvf_schedule_frequency"=>$scheduledata->fvf_schedule_frequency,
                "schedule_user_remark"=>"",
                "schedule_date"=>$date,
                "schedule_startdate"=>$scheduledata->startdate,
                "schedule_enddate"=>$scheduledata->enddate,
                "fvf_main_audit_id"=>$scheduledata->audit_id,
                "is_not_planned" => $scheduledata->is_not_planned ?? 0,
                "is_notplanned_marked"=>$scheduledata->is_notplanned_marked ?? 0,
                "pqcs_linked_with"=>$scheduledata->pqcs_linked_with ?? "",//@mitesh@24032026#ShowPQCSLinkedDetailsInSchedule
                "workflow_approve_status"=>$scheduledata->workflow_approve_status ?? "",//@mitesh@24032026#ShowPQCSLinkedDetailsInSchedule
                "linked_form_name"=>$scheduledata->linked_form_name ?? "",//@mitesh@24032026#ShowPQCSLinkedDetailsInSchedule
                "audit_done_today"=>"0",
                "plant_name"=>$plant_data->plant_name ?? "",
                "area_name"=>$scheduledata->area_name ?? "",
                "resource_name"=>$scheduledata->resource_name ?? "",
                "subresource_name"=>$subresource_data->subresource_name ?? "",
                "plant_label"=>$infra_label->plant ?? "",
                "area_label"=>$infra_label->area ?? "",
                "resource_label"=>$infra_label->resource ?? "",
                "subresource_label"=>$infra_label->subresource ?? "",
                "is_checksheet_offline" => $form_data->is_checksheet_offline //@kiran@14102025#checksheetofflineapi
            );

            $return_response['schedule_audit_status'] = $scheduledata->audit_id > 0 ? 'Completed' : 'Pending';

            $return_response['is_daily_frequency'] = 0;
            if($scheduledata->fvf_schedule_frequency == 'Daily' && $scheduledata->fvf_schedule_frequency_daily):
                $array_check = array("schedule_startdate"=>$scheduledata->startdate,"schedule_enddate"=>$scheduledata->enddate,"fvf_schedule_id"=>$scheduledata->fvf_schedule_id,"fvf_main_form_id"=>$scheduledata->fvf_main_form_id,"shift_id"=>$scheduledata->shift_id);
                $return_response['audit_done_today'] = $this->FormViaFormScheduleModel->getTotalAuditsSchedule($array_check);
                $return_response['audit_total_today'] = $scheduledata->fvf_schedule_frequency_daily;
                //@kiran@10062025 - Bug :- Backdated Schedules: Some Users are able to see backdated schedules, and in some cases, are even able to perform audits on those, which should ideally be restricted. (Current Date comparison added)
                if($scheduledata->fvf_schedule_frequency_daily > $return_response['audit_done_today'] && $return_response['schedule_audit_status'] == 'Completed' && $date == date('Y-m-d',strtotime(CURRENT_DATETIME))):
                    $return_response['is_daily_frequency'] = 1;
                endif;
            endif;

            $argSchRrm = array('fvf_schedule_id'=>$scheduledata->fvf_schedule_id,"user_id"=>$user_id,"fromdate"=>$scheduledata->startdate,"todate"=>$scheduledata->enddate);
            $scheduleUserRemark = $this->FormViaFormScheduleModel->findScheduleRemark($argSchRrm);
            $return_response['schedule_user_remark'] = $scheduleUserRemark ? $scheduleUserRemark->schedule_user_remark : '';

            //@kiran@22112024 - Feature - Scheduling cards to display schedule description JSON - API
            $return_response['schedule_json_data'] = ""; // Initialize with an empty string
            $scheduleJsonArr = array(); //@Nilesh@19082026
            if ($scheduledata->schedule_json_data) {
                $decodedScheduleJson = json_decode($scheduledata->schedule_json_data, true); //@Nilesh@19082026
                if (json_last_error() === JSON_ERROR_NONE) {
                    $return_response['schedule_json_data'] = $scheduledata->schedule_json_data;
                    // @Nilesh@19082026## decodedScheduleJson is array then assign to scheduleJsonArr
                    if (is_array($decodedScheduleJson)) {
                        $scheduleJsonArr = $decodedScheduleJson;
                    }
                    // end@Nilesh@
                }
            }

            // @Nilesh@19082026## shift data for schedule calendar API
            $shift_data = "";
            if($scheduledata->shift_id){
                $shift_data = $this->SitefunctionIot->get_data_by_id("tbl_shift", "shift_id", $scheduledata->shift_id, "*", array("deleted_at" => "0000-00-00 00:00:00"))[0] ?? "";
            }
            // @Nilesh@19082026## if shift_data is object then assign shift_name to scheduleJsonArr
            if (is_object($shift_data)) {
                $scheduleJsonArr['Shift'] = $shift_data->shift_name ?? "";
                $return_response['schedule_json_data'] = json_encode($scheduleJsonArr);
            }
            // end@Nilesh@19082026

            //@kiran@19082025 - Improvement: On the Schedule Calendar screen, add a 'View Detail' button for submitted schedules.
            if($scheduledata->audit_id){
                $this->db->select('fvf_main_audit_id, is_draft_save');
                $this->db->from('form_via_form_main_audits');
                $this->db->where('fvf_schedule_interval_id' , $scheduledata->id);
                $this->db->where('deleted_at', '0000-00-00 00:00:00');
                $this->whereScheduleCountedAudit();
                $auditData = $this->db->order_by('fvf_main_audit_id', 'DESC')
                    ->limit(1)
                    ->get()
                    ->row();
                if($auditData){
                    $return_response['fvf_main_audit_id'] = $auditData->fvf_main_audit_id;
                    if($auditData->is_draft_save == 1){
                        $return_response['schedule_audit_status'] = "Draft"; //Show color code as blue in case of audit saved as draft
                        $return_response['is_daily_frequency'] = 0; 
                    }
                }
            }
            //end@kiran@19082025

            //@kiran@26082026 - Schedule Calendar: API flag to control Start Audit button visibility (Pending on today OR daily completed with remaining audits)
            $isPendingAllowedDate = ($date == $todayDate);
            if (!empty($scheduledata->is_allow_previous_day_schedule)) {
                $isPendingAllowedDate = ($date == $todayDate || $date == $yesterdayDate);
            }
            $return_response['show_start_audit_btn'] = 0;
            if (
                ($return_response['schedule_audit_status'] == 'Pending' && $isPendingAllowedDate)
                || ($return_response['schedule_audit_status'] == 'Completed' && $return_response['is_daily_frequency'] == 1)
            ) {
                $return_response['show_start_audit_btn'] = 1;
            }
            //end@kiran@26082026
            
            //@kiran@03092025#reschedulebutton - 394460 - Feature - Dynamic Button for Schedule (Re-Schedule) - Pass data of reschedule button ////@kiran@22122025 - Bug :-Once pm (schedule) done reschedule option should not be visible or clickable
            $return_response['reschedule_data'] = null;
            if($return_response['schedule_audit_status'] == 'Pending')
            {
                $rescheduleButtonData = $this->db->select('title as button_name,url as button_url,checksheet_id,disp_new_tab')
                    ->from('modules_url')
                    ->where('module_id' , $scheduledata->module_id)
                    ->where('checksheet_id' , $scheduledata->fvf_main_form_id)
                    ->where('is_button_location',12)
                    ->where('button_url_type','1')
                    ->where("url != '' AND url IS NOT NULL")
                    ->get()
                    ->row();
                if($rescheduleButtonData){
                    $reschedule_data['reschedule_btn_status'] = $date == $todayDate ? 1 : 0; //0 : Hide button , 1 as Pending(Blue), 2 : Completed(Green)
                    $reschedule_data['reschedule_button_name'] = $rescheduleButtonData->button_name;
                    $reschedule_data['fvf_main_form_id'] = $rescheduleButtonData->checksheet_id;
                    $reschedule_data['reschedule_button_url'] = $rescheduleButtonData->button_url;
                    $reschedule_data['disp_new_tab'] = $rescheduleButtonData->disp_new_tab;
                    
                    $reschedule_data['reschedule_form_id'] = null;
                    $reschedule_data['reschedule_audit_id'] = null;
                    // Extract form id from URL (e.g., .../formfields/8670) Find reschedule audit id for current user for current date
                    if (preg_match('/formfields\/(\d+)/', $rescheduleButtonData->button_url, $matches)) {
                        $reschedule_data['reschedule_form_id'] = $matches[1];
                    }
                    if($reschedule_data['reschedule_form_id']){
                        $findAuditData = $this->db->select('fvf_main_audit_id')
                            ->from('form_via_form_main_audits')
                            ->where('fvf_main_form_id' , $reschedule_data['reschedule_form_id'])
                            ->where('user_id' , $user_id)
                            ->where('DATE(created_at)',$date) //Calendar selected date
                            ->where('deleted_at', '0000-00-00 00:00:00')
                            ->where('bot_engine',$scheduledata->fvf_schedule_id) //@kiran@16092025#reschedulebutton - In the bot_engine, we store the value passed as the botref_schedule_id parameter in the submit API as the re-scheduled schedule ID.
                            ->order_by('fvf_main_audit_id', 'DESC')
                            ->limit(1)
                            ->get()
                            ->row();
                        if($findAuditData){
                            $reschedule_data['reschedule_btn_status'] = 2; //1 as Pending(Blue), 2 : Completed(Green)
                            $reschedule_data['reschedule_audit_id'] = $findAuditData->fvf_main_audit_id;
                        }
                    }
                    $return_response['reschedule_data'] = $reschedule_data;
                }
            }
            //end@kiran@03092025

            $data[] = $return_response;

        endforeach;

        return $data;
    }
    /* end */

    public function getAllSchedules($arg){

        $this->db->select("fs.fvf_schedule_id,fs.fvf_main_form_id,fs.plant_id,fs.area_id,fs.resource_id,fs.subresource_id,fs.fvf_schedule_users,fs.fvf_schedule_frequency,fs.fvf_schedule_frequency_daily,fs.shift_id,fs.fvf_schedule_frequency_days,fs.is_allow_once,fs.is_not_planned,fs.fvf_schedule_startdate,fs.fvf_schedule_enddate,fs.created_at,fm.fvf_main_form_name,fs.schedule_order_no,fs.active_days,(SELECT department_name FROM departments WHERE department_id = fs.area_id) as area_name,fs.is_overdue_reminder,fs.fvf_overdue_reminder_users");
        $this->db->from("form_via_form_schedules fs");
        $this->db->join("form_via_form_main_forms fm","fs.fvf_main_form_id = fm.fvf_main_form_id");
        $this->db->where("fs.deleted_at","0000-00-00 00:00:00");
        $this->db->where("fm.deleted_at","0000-00-00 00:00:00");
        $this->db->where("fs.module_id",$arg['module_id']);
        $this->applyScheduleOrder('fs');


        // @maulik@28012025 ## frequency_filter
        if($arg['frequency'] != '' && ($arg['frequency'] == 1)){
            $this->db->having("fvf_schedule_frequency","Daily");
        }
        if($arg['frequency'] != '' && $arg['frequency'] == 2){
            $this->db->having("fvf_schedule_frequency","Weekly");

        }
        if($arg['frequency'] != '' && $arg['frequency'] == 3){
            $this->db->having("fvf_schedule_frequency","Monthly");
        }

        if($arg['frequency'] != '' && $arg['frequency'] == 4){
            $this->db->having("fvf_schedule_frequency","Custom");
        }
        // end
        if($arg['searchValue']){
            $like = $this->scheduleLike($arg['searchValue']);
            $searchDate = $this->scheduleLike(date('Y-m-d', strtotime($arg['searchValue'])));
            $this->db->having("(fm.fvf_main_form_name LIKE $like OR fs.fvf_schedule_frequency LIKE $like OR fs.fvf_schedule_startdate LIKE $searchDate OR area_name LIKE $like OR fs.fvf_schedule_id LIKE $like)", null, false);
        }
        if($arg['is_limit']){
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }

        $res = $this->db->get();

        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();

        if($arg['is_total']){
            return count($result);
        }
        
        $data = array();

        foreach($result as $value){
            
            $users = $this->User->getUsernamesFromIds($value->fvf_schedule_users);
            $value->fvf_schedule_users_name = $users;

            $plant_data = $this->Sitefunction->fetchData("plants",array("plant_id"=>$value->plant_id),"plant_name")[0] ?? "";
            $resource_data = $this->Sitefunction->fetchData("locations",array("location_id"=>$value->resource_id),"location_name")[0] ?? "";
            $subresource_data = $this->Sitefunction->fetchData("subresources",array("subresource_id"=>$value->subresource_id),"subresource_name")[0] ?? "";
            
            //@kiran@24112023
            $value->area_id = $value->area_id ? $value->area_id : "";
            $value->resource_id = $value->resource_id ? $value->resource_id : "";
            $value->subresource_id = $value->subresource_id ? $value->subresource_id : "";
            $value->fvf_schedule_users_ids = str_replace(',','##',$value->fvf_schedule_users);
            $value->fvf_schedule_frequency_days = $value->fvf_schedule_frequency == 'Custom' ? $value->fvf_schedule_frequency_days : "";
            $value->shift_id = $value->shift_id ? $value->shift_id : "";
            //End@24112023

            $value->plant_name = $plant_data->plant_name ?? "";
            $value->resource_name = $resource_data->location_name ?? "";
            $value->subresource_name = $subresource_data->subresource_name ?? "";
            
            $value->fvf_schedule_startdate = date('d-m-Y',strtotime($value->fvf_schedule_startdate));
            $value->fvf_schedule_enddate = date('d-m-Y',strtotime($value->fvf_schedule_enddate));

            $value->fvf_schedule_type_name = $value->fvf_schedule_type == 1 ? 'Dynamic' : 'Static';
            $value->is_allow_once_name = $value->is_allow_once ? "Yes" : "No";
            $value->is_not_planned = $value->is_not_planned ? "Yes" : "No";

            $value->fvf_schedule_frequency_days = htmlspecialchars((string)$value->fvf_schedule_frequency_days, ENT_QUOTES, 'UTF-8');
            $value->fvf_schedule_frequency_daily = htmlspecialchars((string)$value->fvf_schedule_frequency_daily, ENT_QUOTES, 'UTF-8');
            $value->fvf_schedule_frequency_name = $value->fvf_schedule_frequency == 'Custom' ? $value->fvf_schedule_frequency." - (".$value->fvf_schedule_frequency_days." Days)" : $value->fvf_schedule_frequency;
            
            //@kiran@10112025#scheduledayselection - 397874
            $active_days_selection = $this->getScheduleActiveDaysName($value->active_days);
            $value->active_days = $active_days_selection ?? "All Days";
            //end@kiran

            // @Nilesh@07042026##overdue reminder and users added.
            if(!empty($value->is_overdue_reminder) && $value->is_overdue_reminder == 1){
                $value->is_overdue_reminder = "Yes";
                $overdue_users = $this->User->getUsernamesFromIds($value->fvf_overdue_reminder_users);
                $value->fvf_overdue_reminder_users = $overdue_users;
            }else{
                $value->is_overdue_reminder = "No";
                $value->fvf_overdue_reminder_users = "";
            }
            // end@nilesh

            $data[] = $value;
            
        }
        return $data;
    }

    /*Schedule Intervals insert */
    public function findInsertFrequencyIntervals_21022023($scheduledata){
        $scheduledata->frequency = ($scheduledata->fvf_schedule_frequency == 'Weekly') ? 'WEEK' : ($scheduledata->fvf_schedule_frequency == 'Monthly' ? 'MONTH' : 'DAY');
        $scheduledata->frequency_days = 1;
        if($scheduledata->fvf_schedule_frequency == 'Custom'):
            $scheduledata->frequency_days = $scheduledata->fvf_schedule_frequency_days;
            $frequency_daysminus = $scheduledata->frequency_days > 1 ? ($scheduledata->frequency_days - 1) : $scheduledata->frequency_days;
            $scheduledata->fvf_schedule_startdate = date('Y-m-d', strtotime('-'.$frequency_daysminus.' days', strtotime($scheduledata->fvf_schedule_startdate)));
        endif;

        $res = $this->db->query("SELECT ADDDATE('".$scheduledata->fvf_schedule_startdate."', INTERVAL @i:=@i+".$scheduledata->frequency_days." ".$scheduledata->frequency.") AS date FROM ( SELECT a.a FROM (SELECT 0 AS a UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) AS a  CROSS JOIN (SELECT 0 AS a UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) AS b CROSS JOIN (SELECT 0 AS a UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) AS c ) a JOIN (SELECT @i := -1) r1 WHERE @i <= TIMESTAMPDIFF(".$scheduledata->frequency.",'".$scheduledata->fvf_schedule_startdate."', '".$scheduledata->fvf_schedule_enddate."')");
        $date_intervals = $res->num_rows() > 0 ? $res->result() : "";

        if(!$date_intervals) return false;

        foreach ($date_intervals as $key => $datedata):
            
            $array_new = (object) array();
            if($key == 0): $array_new->start_date = $datedata->date;
            else:
                $temp = $datedata->date;
                $array_new->start_date = $scheduledata->fvf_schedule_frequency != 'Daily' ? date('Y-m-d', strtotime('+1 days', strtotime($datedata->date))) : $datedata->date;
            endif;
            $array_new->end_date = $scheduledata->fvf_schedule_frequency != 'Daily' ? $date_intervals[$key+1]->date : $datedata->date;

            $is_value = 1;
            if($array_new->end_date >= $scheduledata->fvf_schedule_enddate):
                $array_new->end_date = $scheduledata->fvf_schedule_enddate;
                $is_value = 0;
            endif;
            
            foreach($scheduledata->add_array as $userid):

                $audit_id = NULL;
                if(isset($scheduledata->is_checkaudit)):
                    $audit_userin = " user_id = ".$userid."";
                    if($scheduledata->is_allow_once):
                        $audit_userin = " user_id IN (".$userid.")";
                    endif;
                    $checkaudit = $this->db->query("SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE fvf_schedule_id = ".$scheduledata->fvf_schedule_id." AND ".$audit_userin." AND deleted_at = '0000-00-00 00:00:00' AND (is_schedule_audit IS NULL OR is_schedule_audit = 1) AND (DATE(created_at) BETWEEN '".$array_new->start_date."' AND '".$array_new->end_date."')");
                    $audit_id = $checkaudit->num_rows() > 0 ? $checkaudit->row()->fvf_main_audit_id : NULL;
                endif;

                $insert_ar = array(
                    "fvf_schedule_id"=>$scheduledata->fvf_schedule_id,
                    "user_id"=>$userid,
                    "startdate"=>$array_new->start_date,
                    "enddate"=>$array_new->end_date,
                    "is_allow_once"=>$scheduledata->is_allow_once,
                    "audit_id"=>$audit_id,
                    "created_at"=>CURRENT_DATETIME
                );

                $this->Sitefunction->insertData("form_via_form_schedule_intervals",$insert_ar);
            endforeach;
            if(!$is_value) break;
        endforeach;
    }
    public function findInsertFrequencyIntervals($scheduledata){
        
        $is_schedule = $this->FormViaFormScheduleModel->checkScheduleEnabled($scheduledata->company_id);
        if(!$is_schedule):
            return false;
        endif;
        
        $scheduledata->frequency = ($scheduledata->fvf_schedule_frequency == 'Weekly') ? 'WEEK' : ($scheduledata->fvf_schedule_frequency == 'Monthly' ? 'MONTH' : 'DAY');
        $scheduledata->frequency_days = $scheduledata->fvf_schedule_frequency_days > 0 && $scheduledata->fvf_schedule_frequency == 'Custom' ? $scheduledata->fvf_schedule_frequency_days : 1;

        $this->db->query("set @i = 0,@j=0;");
        $res = $this->db->query("SELECT ADDDATE('".$scheduledata->fvf_schedule_startdate."', INTERVAL @i:=@j ".$scheduledata->frequency.") AS start_date,@j:=@i + ".$scheduledata->frequency_days." as j FROM ( SELECT a.a FROM (SELECT 0 AS a UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) AS a  CROSS JOIN (SELECT 0 AS a UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) AS b CROSS JOIN (SELECT 0 AS a UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) AS c ) a JOIN (SELECT @i := 0) r1 WHERE @j <= TIMESTAMPDIFF(".$scheduledata->frequency.",'".$scheduledata->fvf_schedule_startdate."', '".$scheduledata->fvf_schedule_enddate."')");
        $date_intervals = $res->num_rows() > 0 ? $res->result() : "";
        
        if(!$date_intervals) return false;
        foreach ($date_intervals as $key => $datedata):
            if(isset($date_intervals[$key+1])):
                $end_date = date('Y-m-d',strtotime('-1 day',strtotime($date_intervals[$key+1]->start_date)));
            else:
                $end_date = $datedata->start_date;
                if($datedata->start_date < $scheduledata->fvf_schedule_enddate):
                    $end_date = $scheduledata->fvf_schedule_enddate;
                endif;
            endif;
            if($scheduledata->fvf_schedule_frequency =='Daily' || $scheduledata->fvf_schedule_startdate == $scheduledata->fvf_schedule_enddate):
                $end_date = $datedata->start_date;
            endif;
            $array_new = (object) array("start_date"=>$datedata->start_date,"end_date"=>$end_date);
            foreach($scheduledata->add_array as $userid):
                $audit_id = NULL;
                if(isset($scheduledata->is_checkaudit)):
                    $audit_userin = " user_id = ".$userid."";
                    if($scheduledata->is_allow_once):
                        $audit_userin = " user_id IN (".$userid.")";
                    endif;
                    $checkaudit = $this->db->query("SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE fvf_schedule_id = ".$scheduledata->fvf_schedule_id." AND ".$audit_userin." AND deleted_at = '0000-00-00 00:00:00' AND (is_schedule_audit IS NULL OR is_schedule_audit = 1) AND (DATE(created_at) BETWEEN '".$array_new->start_date."' AND '".$array_new->end_date."')");
                    $audit_id = $checkaudit->num_rows() > 0 ? $checkaudit->row()->fvf_main_audit_id : NULL;
                endif;
                $insert_ar = array(
                    "fvf_schedule_id"=>$scheduledata->fvf_schedule_id,
                    "user_id"=>$userid,
                    "startdate"=>$array_new->start_date,
                    "enddate"=>$array_new->end_date,
                    "is_allow_once"=>$scheduledata->is_allow_once,
                    "audit_id"=>$audit_id,
                    "created_at"=>CURRENT_DATETIME
                );
                $this->Sitefunction->insertData("form_via_form_schedule_intervals",$insert_ar);
            endforeach;
        endforeach;
    }
    public function updateScheduleIntervalStatus($arg){
        $interval = $this->getScheduleIntervalForStatusUpdate($arg);
        if (!$interval) {
            return false;
        }

        $this->Sitefunction->updateData(
            "form_via_form_schedule_intervals",
            "id",
            $interval->id,
            array("audit_id" => $arg['audit_id'])
        );
        $this->Sitefunction->updateData(
            "form_via_form_main_audits",
            "fvf_main_audit_id",
            $arg['audit_id'],
            array("fvf_schedule_interval_id" => $interval->id)
        );

        return true;
    }

    private function getScheduleIntervalForStatusUpdate($arg){
        $intervalId = !empty($arg['fvf_schedule_interval_id']) ? (int) $arg['fvf_schedule_interval_id'] : 0;
        if ($intervalId > 0) {
            return $this->db->select("id")
                ->where("id", $intervalId)
                ->get("form_via_form_schedule_intervals")
                ->row();
        }

        $this->db->select("id");
        $this->db->where("FIND_IN_SET(".(int) $arg['user_id'].",user_id) !=", 0);
        $this->db->where("(" . $this->scheduleSqlText($arg['date']) . " BETWEEN startdate AND enddate)", null, false);
        $this->db->where("fvf_schedule_id", $arg['fvf_schedule_id']);

        return $this->db->get("form_via_form_schedule_intervals")->row();
    }
    /* end */

    /*@kiran@14092023 - Schedule-bulk upload*/
    public function generateDates($start_date, $end_date, $frequency, $custom_frequency_days = null) {
        $query = $this->db->query("
            SELECT
                CASE
                    WHEN frequency = 'DAY' THEN DATE_ADD(start_date, INTERVAL n DAY)
                    WHEN frequency = 'WEEK' THEN DATE_ADD(start_date, INTERVAL n WEEK)
                    WHEN frequency = 'MONTH' THEN DATE_ADD(start_date, INTERVAL n MONTH)
                    WHEN frequency = 'Custom' THEN DATE_ADD(start_date, INTERVAL n * custom_frequency_days DAY)
                    ELSE NULL
                END AS interval_start_date
                -- ,
                -- CASE
                --     WHEN frequency = 'DAY' THEN DATE_ADD(start_date, INTERVAL n DAY)
                --     WHEN frequency = 'WEEK' THEN DATE_ADD(start_date, INTERVAL (n + 1) WEEK)
                --     WHEN frequency = 'MONTH' THEN DATE_ADD(start_date, INTERVAL (n + 1) MONTH)
                --     WHEN frequency = 'Custom' THEN
                --         CASE
                --             WHEN custom_frequency_days = 1 THEN DATE_ADD(start_date, INTERVAL n DAY) -- Set to start_date if custom_frequency_days is 1
                --             ELSE DATE_ADD(start_date, INTERVAL (n + 1) * custom_frequency_days DAY)
                --         END
                --     ELSE NULL
                -- END AS interval_end_date
            FROM (
                SELECT '".$start_date."' AS start_date, '".$end_date."' AS end_date, '".$frequency."' AS frequency, ".$custom_frequency_days." AS custom_frequency_days
            ) params
            CROSS JOIN (
                SELECT
                    a.a + (10 * b.a) + (100 * c.a) + (1000 * d.a) AS n
                FROM (
                    SELECT 0 AS a UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9
                ) AS a
                CROSS JOIN (
                    SELECT 0 AS a UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9
                ) AS b
                CROSS JOIN (
                    SELECT 0 AS a UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9
                ) AS c
                CROSS JOIN (
                    SELECT 0 AS a UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9
                ) AS d
            ) numbers
            WHERE
                CASE
                    WHEN frequency = 'DAY' THEN DATE_ADD(start_date, INTERVAL n DAY) <= end_date
                    WHEN frequency = 'WEEK' THEN DATE_ADD(start_date, INTERVAL n WEEK) <= end_date
                    WHEN frequency = 'MONTH' THEN DATE_ADD(start_date, INTERVAL n MONTH) <= end_date
                    WHEN frequency = 'Custom' THEN DATE_ADD(start_date, INTERVAL n * custom_frequency_days DAY) <= end_date
                    ELSE FALSE
                END
            ORDER BY interval_start_date;
        ");
        return $query->result();
    }
    public function createScheduleIntervals($scheduledata){

        $scheduledata->fvf_schedule_frequency = strtolower(trim($scheduledata->fvf_schedule_frequency));
        if ($scheduledata->fvf_schedule_frequency == 'weekly') {
            $scheduledata->frequency = 'WEEK';
        } elseif ($scheduledata->fvf_schedule_frequency == 'monthly') {
            $scheduledata->frequency = 'MONTH';
        } elseif ($scheduledata->fvf_schedule_frequency == 'daily') {
            $scheduledata->frequency = 'DAY';
        }elseif (strtolower($scheduledata->fvf_schedule_frequency) == 'custom'){
            $scheduledata->frequency = 'Custom';
        }
        
        if(!$scheduledata->fvf_schedule_frequency_days && $scheduledata->fvf_schedule_frequency == 'custom'){
            $scheduledata->fvf_schedule_frequency_days = 1;
        }

        //@kiran@18112024 - Schedule create issue resolved
        if($scheduledata->fvf_schedule_frequency_days && !is_numeric($scheduledata->fvf_schedule_frequency_days)){
            $scheduledata->fvf_schedule_frequency_days = 1;
        }

        $intervals = $this->generateDates($scheduledata->fvf_schedule_startdate,$scheduledata->fvf_schedule_enddate,$scheduledata->frequency,$scheduledata->fvf_schedule_frequency_days);
        if(!$intervals)return false;
        $insert_bulk = [];
        foreach($intervals as $key => $interval){

            //Find-end-date
            $interval->interval_end_date = false;
            if($scheduledata->frequency == 'DAY'):
                $interval->interval_end_date = $interval->interval_start_date;
            else:
                if(array_key_exists($key+1,$intervals)):
                    $interval->interval_end_date = date('Y-m-d',strtotime('-1 day',strtotime($intervals[$key+1]->interval_start_date)));
                else:
                    $interval->interval_end_date = $interval->interval_start_date;
                    if($interval->interval_start_date < $scheduledata->fvf_schedule_enddate):
                        $interval->interval_end_date = $scheduledata->fvf_schedule_enddate;
                    endif;
                endif;
            endif;

            if($scheduledata->fvf_schedule_frequency == 'daily' && $scheduledata->active_days){
                $active_days_selection = explode(",", $scheduledata->active_days);
                if(!in_array(date('N', strtotime($interval->interval_start_date)), $active_days_selection)){
                    continue;
                }
            }

            $insert_array = array(
                "fvf_schedule_id"=>$scheduledata->fvf_schedule_id,
                "user_id"=>isset($scheduledata->user_id) ? $scheduledata->user_id : NULL,
                "startdate"=>$interval->interval_start_date,
                "enddate"=>$interval->interval_end_date,
                "is_allow_once"=>$scheduledata->is_allow_once,
                "audit_id"=>NULL,
                "created_at"=>CURRENT_DATETIME
            );
            if($scheduledata->is_allow_once):
                $insert_array['user_id'] = $scheduledata->fvf_schedule_users;
                $insert_bulk[] = $insert_array;
            else:
                $users_ex = $scheduledata->fvf_schedule_users && is_string($scheduledata->fvf_schedule_users) ? array_filter(explode(',',$scheduledata->fvf_schedule_users)) : [];
                foreach($users_ex as $userid):
                    $insert_array['user_id'] = $userid;
                    $insert_bulk[] = $insert_array;
                endforeach;
            endif;
        }
        
        //$is_bulk_done = $this->db->insert_batch('form_via_form_schedule_intervals', $insert_bulk);
        //@kiran@13102023 - lock wait timeout issue solution
        $is_bulk_done = 0;
        $chunkSize = 50;
        $rows_chunks = array_chunk($insert_bulk, $chunkSize);
        foreach ($rows_chunks as $row) {
            $is_done = $this->db->insert_batch('form_via_form_schedule_intervals', $row);
            if($is_done)://@kiran@20112023
                $is_bulk_done = 1;
            endif;
        }
        return $is_bulk_done;
    }
    /*End bulk-upload*/

    //@kiran@21092023 - Schedule enabled for company check
    public function checkScheduleEnabled($company_id){
        $check = $this->db->query("SELECT company_id FROM companies WHERE company_id = {$company_id} AND is_schedule_fun = 1")->row();
        return $check ? true : false;
    }

    //@kiran@06032025 - Improvement : QA Server : After adding Schedule from bulk upload, we need a validation for schedule node whether it is present in the flowy or not
    public function isScheduleIconAvailable($arg){
        $nodeData = $this->db->from('form_via_form_node_connector')
            ->select('fvf_node_connector_id')
            ->where('fvf_main_form_id',$arg['fvf_main_form_id'])
            ->where('deleted_at','0000-00-00 00:00:00')
            ->where('nodeName','schedule')
            ->limit(1)
            ->get()
            ->row();
        return $nodeData ? $nodeData : false;
    }

    //@kiran@05112025#scheduledayselection - 397874
    function getScheduleActiveDaysName($active_days){
        if(!$active_days) return "All Days";
        $dayFull = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
        $active_days_names = [];
        $active_days_array = explode(',',$active_days);
        foreach($active_days_array as $day_index){
            $day_index = trim($day_index);
            if(is_numeric($day_index) && isset($dayFull[$day_index - 1])){
                $active_days_names[] = $dayFull[$day_index - 1];
            }
        }
        $active_days_names = implode(', ',$active_days_names);
        return $active_days_names;
    }
    function getScheduleActiveDaysValue($active_days){
        if(!$active_days) return null;
        if($active_days == 'All Days') return null;
        $dayMap = [
            'monday'    => 1,
            'tuesday'   => 2,
            'wednesday' => 3,
            'thursday'  => 4,
            'friday'    => 5,
            'saturday'  => 6,
            'sunday'    => 7,
        ];

        $parts = explode(',', $active_days);
        $numbers = [];

        foreach($parts as $part){
            $token = strtolower(trim($part));
            if($token === '') continue;

            // If already numeric and in valid range, accept it
            if(is_numeric($token)){
                $n = (int)$token;
                if($n >= 1 && $n <= 7) $numbers[] = $n;
                continue;
            }

            // Exact match to full name
            if(isset($dayMap[$token])){
                $numbers[] = $dayMap[$token];
                continue;
            }

            // Try prefix match (e.g., "mon" -> "monday")
            foreach($dayMap as $name => $num){
                if(strpos($name, $token) === 0 || strpos($token, $name) === 0){
                    $numbers[] = $num;
                    break;
                }
            }
        }

        // Remove duplicates while preserving order
        $numbers = array_values(array_unique($numbers));

        return count($numbers) ? implode(',', $numbers) : null;
    }
    //end@kiran@05112025

    /**
     * My Forms sends is_schedule_audit=0. Web requests with no schedule id are also normal audits.
     * Mobile clients that omit the flag still auto-link to today's schedule.
     */
    public function shouldStoreAsNormalAudit($postedFlag, $postedScheduleId, $platformType)
    {
        if ((string) $postedFlag === '0') {
            return true;
        }
        $hasSchedule = !empty($postedScheduleId) && (int) $postedScheduleId !== 0;
        if ((string) $platformType === '1' && !$hasSchedule && (string) $postedFlag !== '1') {
            return true;
        }
        return false;
    }

    public function scheduleFlagFromStoredAudit($auditRow)
    {
        if (!$auditRow || empty($auditRow->fvf_schedule_id)) {
            return 0;
        }
        if (!isset($auditRow->is_schedule_audit) || $auditRow->is_schedule_audit === null || $auditRow->is_schedule_audit === '') {
            return 1;
        }
        return (int) $auditRow->is_schedule_audit === 1 ? 1 : 0;
    }

    private function whereScheduleCountedAudit()
    {
        $this->db->where('(is_schedule_audit IS NULL OR is_schedule_audit = 1)', null, false);
    }

    private function applyScheduleOrder($alias)
    {
        if ($alias !== 'fs' && $alias !== 'sd') {
            return;
        }

        $column = $alias . '.schedule_order_no';
        $this->db->order_by('CASE WHEN ' . $column . ' IS NULL OR ' . $column . ' = 0 THEN 1 ELSE 0 END', 'ASC', FALSE);
        $this->db->order_by($column, 'ASC');
        $this->db->order_by($alias . '.fvf_schedule_id', 'DESC');
    }

    private function scheduleSqlText($value)
    {
        return $this->db->escape((string) $value);
    }

    private function scheduleLike($value, $prefixOnly = false)
    {
        $value = (string) $value;
        if ($prefixOnly) {
            return $this->db->escape($value . '%');
        }
        return $this->db->escape('%' . $value . '%');
    }

}

?>