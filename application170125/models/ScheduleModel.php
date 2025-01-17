<?php

Class ScheduleModel extends CI_Model
{
    protected $table_checksheets = 'checksheets';
    protected $table_checksheet_department_locations="checksheet_department_locations";
    protected $table_schedules = 'schedules';
    protected $table_users = 'users';
    protected $table_checksheet_audits = "checksheet_audits";
    
    public function ScheduleList_08122020($company_id)
    {
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        
        $this->db->select('check.checksheet_name,la.location_name,la.department_id,pt.plant_name,sd.*');
        $this->db->from($this->table_schedules." sd");
        $this->db->join("checksheets check", 'check.checksheet_id = sd.checksheet_id');
        $this->db->join("locations la", 'la.location_id = sd.location_id');
        $this->db->join("plants pt", 'pt.plant_id = check.plant_id');

        if($user_role == 4){
            $this->db->where("pt.site_id",$SITE_ID);
        }else if($user_role == 5){
            $this->db->where("check.plant_id",$PLANT_ID);
        }else if($user_role == 6){
            $this->db->where("la.department_id IN (SELECT department_id FROM user_department_locations WHERE user_id = '".$user_id."')");
        }else{
            $this->db->where("pt.site_id IN (SELECT site_id FROM sites WHERE company_id = '".$company_id."')");
        }

        /* where condition start*/
        
        $this->db->where("check.module_id",$module_id);
        $this->db->where("sd.deleted_at",'0000-00-00 00:00:00');
        $this->db->where("check.deleted_at",'0000-00-00 00:00:00');
        $this->db->group_by("sd.schedule_unique_id");

        $res = $this->db->get($this->table_schedules);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function ScheduleList($array_arg){
        $this->db->select('sd.*,check.checksheet_name');
        $this->db->from($this->table_schedules." sd");
        $this->db->join("checksheets check", 'check.checksheet_id = sd.checksheet_id');
        $this->db->where("check.module_id",$array_arg['module_id']);
        $this->db->where("check.company_id",$array_arg['company_id']);
        if(isset($array_arg['checksheet_id']) && $array_arg['checksheet_id']){
            $this->db->where("sd.checksheet_id",$array_arg['checksheet_id']);
        }
        $this->db->where("sd.deleted_at",'0000-00-00 00:00:00');
        $this->db->where("check.deleted_at",'0000-00-00 00:00:00');
        $this->db->group_by("sd.schedule_unique_id");
        $res = $this->db->get($this->table_schedules);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function getUserListChecksheetWiseModel($checksheet_data)
    {
        
        if($checksheet_data->selected_user_id){
            $this->db->where("user_id IN (".$checksheet_data->selected_user_id.")");
        }
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $this->db->where("user_status",0);
        $this->db->where("company_id",$checksheet_data->company_id);
        $res = $this->db->get($this->table_users);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function getScheduleSelectedUser($schedule_unique_id)
    {   
        $res = $this->db->query("SELECT group_concat(user_id) as user_id FROM $this->table_schedules where schedule_unique_id = '".$schedule_unique_id."' AND deleted_at = '0000-00-00 00:00:00'");
        
        if ($res->num_rows() > 0)
        {
            return $res->result()[0]->user_id;
        }
        else
        {
            return false;
        }
    }

    public function getScheduleSelectedUserName($schedule_unique_id)
    {   
        //$res = $this->db->query("SELECT group_concat(firstname,' ' ,lastname) as selected_username FROM users where user_id IN (SELECT user_id FROM $this->table_schedules where schedule_unique_id = '".$schedule_unique_id."' AND deleted_at = '0000-00-00 00:00:00')");

        $res = $this->db->query("SELECT user_id FROM $this->table_schedules where schedule_unique_id = '".$schedule_unique_id."' AND deleted_at = '0000-00-00 00:00:00'");
        
        if ($res->num_rows() > 0)
        {
            $result = $res->result();

            $data = array();

            foreach ($result as $key => $value) {
                $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->user_id);
                if($user_data !=''){
                    $data[] = $user_data->firstname." ".$user_data->lastname;
                }
            }

            return $data !='' ? implode(',',$data) : "";

            //return $res->result()[0]->selected_username;
        }
        else
        {
            return false;
        }
    }

    public function deleteUserFromSchedule($id,$user_delete)
    {
        $data = array("deleted_at"=>CURRENT_DATETIME);
        $this->db->where("schedule_unique_id", $id);
        $this->db->where_in("user_id",$user_delete);
        return $this->db->update($this->table_schedules, $data);
    }

    public function checkAlreadyEntryScheduleUser($id,$user_id)
    {
        $this->db->where("schedule_unique_id", $id);
        $this->db->where("user_id", $user_id);
        $res = $this->db->get($this->table_schedules)->row();
        return $res;
    }

    public function getScheduleUniqueIdWiseRow($schedule_unique_id)
    {
        $this->db->where("schedule_unique_id", $schedule_unique_id);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get($this->table_schedules)->row();
        return $res;
    }

    public function ScheduleListApi($array_arg)
    {
        $this->db->select('check.checksheet_name,check.is_section_wise_audit,sd.*,ifnull(la.location_name,"") as location_name,ifnull(dt.department_name,"") as department_name');
        $this->db->from($this->table_schedules." sd");
        $this->db->join("checksheets check", 'check.checksheet_id = sd.checksheet_id');
        $this->db->join("locations la", 'la.location_id = sd.location_id');
        $this->db->join("departments dt", 'dt.department_id = la.department_id');
        $this->db->where("sd.schedule_date <= ",$array_arg['date']);
        $this->db->where("sd.user_id",$array_arg['user_id']);
        if(isset($array_arg['module_id'])){
            $this->db->where("check.module_id",$array_arg['module_id']);
        }
        $this->db->where("sd.deleted_at",'0000-00-00 00:00:00');
        $this->db->where("la.deleted_at",'0000-00-00 00:00:00');
        $this->db->where("check.deleted_at",'0000-00-00 00:00:00');
        $this->db->group_by("sd.schedule_unique_id");
        
        $res = $this->db->get($this->table_schedules);
        
        //echo $this->db->last_query();die();

        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }
    
    public function checkAlreadyScheduledChecksheet($array_arg)
    {
        $this->db->where("checksheet_id", $array_arg['checksheet_id']);
        if($array_arg['id'] !=null){
            $this->db->where("schedule_unique_id !=", $array_arg['id']);    
        }
        $this->db->where_in("user_id", $array_arg['users']);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get($this->table_schedules)->row();
        return $res;
    }

    public function checkAuditSubmitedForSchedule($pass_argument)
    {
        $sql = "select * from $this->table_checksheet_audits where schedule_id = '".$pass_argument['schedule_id']."'";

        if($pass_argument['frequency'] == 'Daily')
        {
            $sql .=" AND DATE(created_at) = '".$pass_argument['date']."'";
        }
        
        if($pass_argument['frequency'] == 'Weekly'){

            if($pass_argument['schedule_type'] == 'Dynamic'){

                $date_range = $this->getLastSubmittedAuditDateWeekly($pass_argument['schedule_id'],$pass_argument['user_id'],$pass_argument['schedule_date']);

                $sql .=" AND '".$pass_argument['date']."' BETWEEN '".$date_range['start_date']."' AND '".$date_range['end_date']."'";

            }else{ //static

                $date_range = $this->getWeeklyStartEndDate($pass_argument['schedule_date'],$pass_argument['date']);

                if($date_range !=''){

                    $sql .=" AND DATE(created_at) BETWEEN '".$date_range['start_date']."' AND '".$date_range['end_date']."'";
                }
            }
        }
        
        if($pass_argument['frequency'] == 'Monthly'){

            if($pass_argument['schedule_type'] == 'Dynamic'){
                
                $date_range = $this->getLastSubmittedAuditDateMonthly($pass_argument['schedule_id'],$pass_argument['user_id'],$pass_argument['schedule_date']);
                
                $sql .=" AND '".$pass_argument['date']."' BETWEEN '".$date_range['start_date']."' AND '".$date_range['end_date']."'";

            }else{

                $date_range = $this->getMonthlyStartEndDate($pass_argument['schedule_date'],$pass_argument['date']);
                
                if($date_range !=''){
                    $sql .=" AND DATE(created_at) BETWEEN '".$date_range['start_date']."' AND '".$date_range['end_date']."'";
                }
            }
        }

        $res = $this->db->query($sql);

        /*if($pass_argument['schedule_id'] ==26){
            echo $this->db->last_query();die();    
        }*/
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function getLastSubmittedAuditDateWeekly($schedule_id,$user_id,$schedule_date)
    {
        $this->db->select("created_at");
        $this->db->where("schedule_id", $schedule_id);
        $this->db->where("user_id", $user_id);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get($this->table_checksheet_audits)->row();

        if($res !=''){

            $start_date = date("Y-m-d",strtotime($res->created_at));
            $end_date = date("Y-m-d",strtotime("+7 day",strtotime($start_date)));
            
            return array("start_date"=>$start_date,"end_date"=>$end_date);

        }else{
            $start_date = date("Y-m-d",strtotime($schedule_date));
            $end_date = date("Y-m-d",strtotime("+7 day",$start_date));

            return array("start_date"=>$start_date,"end_date"=>$end_date);
        }
    }

    public function getLastSubmittedAuditDateMonthly($schedule_id,$user_id,$schedule_date)
    {
        $this->db->select("created_at");
        $this->db->where("schedule_id", $schedule_id);
        $this->db->where("user_id", $user_id);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get($this->table_checksheet_audits)->row();
        
        if($res !=''){

            $start_date = date("Y-m-d",strtotime($res->created_at));
            $end_date = date("Y-m-d",strtotime("+1 month",strtotime($start_date)));

            return array("start_date"=>$start_date,"end_date"=>$end_date);

        }else{
            $start_date = date("Y-m-d",strtotime($schedule_date));
            $end_date = date("Y-m-d",strtotime("+1 month",$start_date));

            return array("start_date"=>$start_date,"end_date"=>$end_date);
        }
    }

    function datediffInWeeks($date1, $date2){
        if($date1 > $date2) return datediffInWeeks($date2, $date1);
        $first = DateTime::createFromFormat('m/d/Y', $date1);
        $second = DateTime::createFromFormat('m/d/Y', $date2);
        return floor($first->diff($second)->days/7);
    }

    public function getWeeklyStartEndDate($date_schedule,$date_pass)
    {
        //ini_set('error_reporting', E_STRICT);

        $date_schedule = date('m/d/Y',strtotime($date_schedule));
        $date_pass = date('m/d/Y',strtotime($date_pass));

        $week = $this->datediffInWeeks($date_schedule, $date_pass);// 21

        $temp = strtotime($date_schedule);
        $data = array();

        for ($i=0; $i <= $week; $i++) { 
            $end_date = strtotime("+7 day",$temp);
            $start_date = strtotime("-7 day",$end_date);
            $temp = $end_date;
            $data[$i]['start_date'] = date('Y-m-d', $start_date);
            $data[$i]['end_date'] = date('Y-m-d', $end_date);
        }

        end($data);
        $last_index = key($data);

        return $data[$last_index];
    }

    public function getMonthlyStartEndDate($date_schedule,$date_pass)
    {
        $month =  (int)abs((strtotime($date_schedule) - strtotime($date_pass))/(60*60*24*30)); // 8

        $temp = $date_schedule;
        $data = array();

        for ($i=0; $i <= $month; $i++) { 

            $end_date = date("Y-m-d", strtotime("$temp +1 month"));
            $start_date = date("Y-m-d", strtotime("$end_date -1 month"));
            $temp = $end_date;
            $data[$i]['start_date'] = date('Y-m-d', strtotime($start_date));
            $data[$i]['end_date'] = date('Y-m-d', strtotime($end_date));
        }
        end($data);
        $last_index = key($data);

        return $data[$last_index];
    }

    public function ScheduleAuditStatusCheckApi($user_id,$date,$module_id=null)
    {
        $this->db->select('*');
        $this->db->where("user_id",$user_id);
        $this->db->where('schedule_date <=',$date);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        if($module_id !=null){
            $this->db->where("checksheet_id IN (SELECT checksheet_id from checksheets WHERE module_id = '".$module_id."')");
        }
        $res = $this->db->get($this->table_schedules);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    /* New changes - 29-12-2020 */

    public function getScheduleListOfMonth($array_arg)
    {
        $this->db->select('sd.*,check.checksheet_name,check.is_section_wise_audit');
        $this->db->from($this->table_schedules." sd");
        $this->db->join("checksheets check", 'check.checksheet_id = sd.checksheet_id');
        $this->db->where("sd.user_id",$array_arg->user_id);
        if($array_arg->module_id){
            $this->db->where("check.module_id",$array_arg->module_id);    
        }
        $this->db->where(" ((sd.`schedule_repeat` = 0 AND sd.`schedule_date` = '".date('Y-m-d')."') OR (sd.`schedule_repeat` = 1 AND (sd.`schedule_end_date` >= '".date('Y-m-d')."' OR sd.`schedule_end_date` IS NULL OR sd.`schedule_end_date` = '0000-00-00')) )");
        if($array_arg->company_id){
            $this->db->where("check.company_id",$array_arg->company_id);    
        }
        $this->db->where("sd.deleted_at",'0000-00-00 00:00:00');
        $this->db->where("check.deleted_at",'0000-00-00 00:00:00');
        $this->db->group_by("sd.schedule_unique_id");
        $res = $this->db->get($this->table_schedules);
        
        if ($res->num_rows() > 0)
        {
            $result = $res->result();

            $date = $array_arg->date;
            $user_id = $array_arg->user_id;

            $data = array();

            foreach ($result as $key => $value) {

                $schedule_ar = array(
                    "schedule_id"=>$value->schedule_id,
                    "scheduled_by_id"=>$value->scheduled_by_id,
                    "user_id"=>$value->user_id,
                    "checksheet_id"=>$value->checksheet_id,
                    "schedule_type"=>$value->schedule_type,
                    "frequency"=>$value->frequency,
                    "is_filled"=>$value->is_filled,
                    "schedule_unique_id"=>$value->schedule_unique_id,
                    "created_at"=>$value->created_at,
                    "module_type"=>$value->module_type,
                    "module_id"=>$value->module_id,
                    "checksheet_name"=>$value->checksheet_name,
                    "is_section_wise_audit"=>$value->is_section_wise_audit
                );

                if(date("m",strtotime($value->schedule_date)) == date("m")){
                    $date_start = date("d",strtotime($value->schedule_date));
                }else{
                    $date_start = "1";
                }
                //date("Y",strtotime($value->schedule_date))
                if( date('Y') >= date("Y",strtotime($value->schedule_date)) ){
                    $year = date('Y');
                } else {
                    $year = date("Y",strtotime($value->schedule_date));
                }
                $date_set = $year."-".date("m",strtotime($date));

                $date_end = date("d",strtotime(date("Y-m-t", strtotime($date))));

                //Daily
                if($value->frequency == "Daily"){

                    if($value->schedule_repeat == 0){

                        $ar_new = $schedule_ar;
                        $ar_new['schedule_date'] = $value->schedule_date;
                        $ar_arg = array("user_id"=>$user_id,"schedule_date"=>$value->schedule_date,"checksheet_id"=>$value->checksheet_id,"module_type"=>$value->module_type);
                        $audit_check = $this->checkAnyAuditSubmittedForSchedule($ar_arg);

                        if($audit_check !=''){
                            $ar_new['schedule_audit_status'] = "Completed";
                        }else if($ar_new['schedule_date'] > $date){
                            $ar_new['schedule_audit_status'] = 'Pending';
                        }else if($ar_new['schedule_date'] == $date){
                            $ar_new['schedule_audit_status'] = 'Pending';
                        }else{
                            $ar_new['schedule_audit_status'] = 'Skip';
                        }

                        $data[] = (object) $ar_new;
                    }else{
                        for ($i=$date_start; $i <= $date_end; $i++) {
                            $ar_new = $schedule_ar;
                            $loopDate = $date_set."-".$i;
                            $ar_new['schedule_date'] = date('Y-m-d', strtotime($loopDate));

                            $ar_arg = array("user_id"=>$user_id,"schedule_date"=>$ar_new['schedule_date'],"checksheet_id"=>$value->checksheet_id,"module_type"=>$value->module_type);
                            $audit_check = $this->checkAnyAuditSubmittedForSchedule($ar_arg);

                            if($audit_check !=''){
                                $ar_new['schedule_audit_status'] = "Completed";
                            }else if($ar_new['schedule_date'] > $date){
                                $ar_new['schedule_audit_status'] = 'Pending';
                            }else if($ar_new['schedule_date'] == $date){
                                $ar_new['schedule_audit_status'] = 'Pending';
                            }else{
                                $ar_new['schedule_audit_status'] = 'Skip';
                            }

                            $data[] = (object) $ar_new;
                        }
                    }
                }
                //Daily end

                //Weekly
                if($value->frequency == "Weekly"){
                    $data_final = array();
                    $temp = 1;
                    $last_compare_date = "";
                    for ($i=$date_start; $i <= $date_end; $i++) {
                        $date_compare = $date_set."-".$i;
                        $data_date_ar = $this->getWeekMonthDateFromScheduleDate($value->schedule_date,$date_compare,"WEEK");
                        $ar_new = $schedule_ar;
                        //checking whether it's reschedule or not
                        $this->db->select('*');
                        $this->db->where("user_id",$user_id);
                        $this->db->where("schedule_id",$value->schedule_id);
                        $this->db->where('schedule_date',date('Y-m-d', strtotime($date_compare)) );
                        $res = $this->db->get('reschedule');
                        if ($res->num_rows() > 0){
                            $ar_new['schedule_date'] = date('Y-m-d', strtotime($date_compare));
                            $ar_new['schedule_audit_status'] = "Scheduled Skip";
                        }else{
                            //checking whether any audit is reschedule on this date
                            $this->db->select('*');
                            $this->db->where("user_id",$user_id);
                            $this->db->where("schedule_id",$value->schedule_id);
                            $this->db->where('reschedule_date',date('Y-m-d', strtotime($date_compare)) );
                            $res = $this->db->get('reschedule');
                            if ($res->num_rows() > 0){
                                $ar_new['schedule_date'] = date('Y-m-d', strtotime($date_compare));
                                $ar_arg = array("user_id"=>$user_id,"start_date"=>$data_date_ar['start_date'],"end_date"=>$data_date_ar['end_date'],"checksheet_id"=>$value->checksheet_id,"module_type"=>$value->module_type);
                                $audit_check = $this->checkAnyAuditSubmittedBetweenSchedule($ar_arg);
                                if($audit_check !=''){
                                    $ar_new['schedule_audit_status'] = "Completed";
                                }else if($ar_new['schedule_date'] > $date){
                                    $ar_new['schedule_audit_status'] = 'Rescheduled';
                                }else if($ar_new['schedule_date'] == $date){
                                    $ar_new['schedule_audit_status'] = 'Rescheduled';
                                }else{
                                    $ar_new['schedule_audit_status'] = 'Skip';
                                }
                            }

                            if(date('Y-m-d',strtotime($date_compare)) == $data_date_ar['start_date']){
                                $ar_new['schedule_date'] = date('Y-m-d', strtotime($date_compare));
                                $ar_arg = array("user_id"=>$user_id,"start_date"=>$data_date_ar['start_date'],"end_date"=>$data_date_ar['end_date'],"checksheet_id"=>$value->checksheet_id,"module_type"=>$value->module_type);
                                $audit_check = $this->checkAnyAuditSubmittedBetweenSchedule($ar_arg);
                                if($audit_check !=''){
                                    $ar_new['schedule_audit_status'] = "Completed";
                                }else if($ar_new['schedule_date'] > $date){
                                    $ar_new['schedule_audit_status'] = 'Pending';
                                }else if($ar_new['schedule_date'] == $date){
                                    $ar_new['schedule_audit_status'] = 'Pending';
                                }else{
                                    $ar_new['schedule_audit_status'] = 'Skip';
                                }
                            }
                        }

                        if(isset($ar_new['schedule_date'])){
                            $data[] = (object) $ar_new;
                        }
                    }  
                }
                //Weekly end

                //Monthly
                if($value->frequency == "Monthly"){
                    $res = $this->getWeekMonthDateFromScheduleDate($value->schedule_date,$date,"MONTH");
                    $month_current = date("m",strtotime($date));
                    $month_start = date("m",strtotime($res['start_date']));
                    $month_end = date("m",strtotime($res['end_date']));
                    $month_start_day = date("d",strtotime($res['start_date']));
                    $month_end_day = date("d",strtotime($res['end_date']));

                    if($month_start == $month_current){
                        $chkDates = $date_set."-".$month_start_day;
                    }else if($month_end == $month_current){
                        $chkDates = $date_set."-".$month_end_day;
                    }

                    for ($i=$month_start_day; $i <= $date_end; $i++) {
                        $loopDate = $date_set."-".$i;
                    
                        $ar_new = $schedule_ar;
                        //checking whether it's reschedule or not
                        $this->db->select('*');
                        $this->db->where("user_id",$user_id);
                        $this->db->where("schedule_id",$value->schedule_id);
                        $this->db->where('schedule_date',date('Y-m-d', strtotime($loopDate)) );
                        $res1 = $this->db->get('reschedule');
                        if ($res1->num_rows() > 0){
                            $ar_new['schedule_date'] = date('Y-m-d', strtotime($loopDate));
                            $ar_new['schedule_audit_status'] = "Scheduled Skip";
                        }else{
                            //checking whether any audit is reschedule on this date
                            $this->db->select('*');
                            $this->db->where("user_id",$user_id);
                            $this->db->where("schedule_id",$value->schedule_id);
                            $this->db->where('reschedule_date',date('Y-m-d', strtotime($loopDate)) );
                            $res2 = $this->db->get('reschedule');
                            if ($res2->num_rows() > 0){
                                $ar_new['schedule_date'] = date('Y-m-d', strtotime($loopDate));

                                $ar_arg = array("user_id"=>$user_id,"start_date"=>$res['start_date'],"end_date"=>$res['end_date'],"checksheet_id"=>$value->checksheet_id,"location_id"=>$value->location_id,"module_type"=>$value->module_type);
                                $audit_check = $this->checkAnyAuditSubmittedBetweenSchedule($ar_arg);

                                if($audit_check !=''){
                                    $ar_new['schedule_audit_status'] = "Completed";
                                }else if($loopDate > $date){
                                    $ar_new['schedule_audit_status'] = 'Rescheduled';
                                }else if($loopDate == $date){
                                    $ar_new['schedule_audit_status'] = 'Rescheduled';
                                }else{
                                    $ar_new['schedule_audit_status'] = 'Skip';
                                }
                            }

                            if($loopDate == $chkDates){
                                $ar_new['schedule_date'] = date('Y-m-d', strtotime($loopDate));

                                $ar_arg = array("user_id"=>$user_id,"start_date"=>$res['start_date'],"end_date"=>$res['end_date'],"checksheet_id"=>$value->checksheet_id,"location_id"=>$value->location_id,"module_type"=>$value->module_type);
                                $audit_check = $this->checkAnyAuditSubmittedBetweenSchedule($ar_arg);

                                if($audit_check !=''){
                                    $ar_new['schedule_audit_status'] = "Completed";
                                }else if($loopDate > $date){
                                    $ar_new['schedule_audit_status'] = 'Pending';
                                }else if($loopDate == $date){
                                    $ar_new['schedule_audit_status'] = 'Pending';
                                }else{
                                    $ar_new['schedule_audit_status'] = 'Skip';
                                }
                            }
                        }

                        if(isset($ar_new['schedule_date'])){
                            $data[] = (object) $ar_new;
                        }
                    }
                }
                //Monthly End

                //Custom
                if($value->frequency == "Custom"){
                    $loopDate = date('Y-m-d');
                    $ar_new = $schedule_ar;
                    if($value->schedule_date <= $loopDate){
                        $sql = "SELECT DATEDIFF('".$loopDate."', '".$value->schedule_date."') as days";//die();
                        $res = $this->db->query($sql);
                        $days = $res->row()->days;
                        if(($days % $value->frequency_days == 0) ) {
                            //checking whether it's reschedule or not
                            $this->db->select('*');
                            $this->db->where("user_id",$user_id);
                            $this->db->where("schedule_id",$value->schedule_id);
                            $this->db->where('schedule_date',date('Y-m-d', strtotime($loopDate)) );
                            $res = $this->db->get('reschedule');
                            if ($res->num_rows() > 0){
                                $ar_new['schedule_date'] = date('Y-m-d', strtotime($loopDate));
                                $ar_new['schedule_audit_status'] = "Scheduled Skip";
                            }else{
                                $ar_new['schedule_date'] = date('Y-m-d', strtotime($loopDate));
                                $ar_arg = array("user_id"=>$user_id,"schedule_date"=>$ar_new['schedule_date'],"checksheet_id"=>$value->checksheet_id,"module_type"=>$value->module_type);
                                $audit_check = $this->checkAnyAuditSubmittedForSchedule($ar_arg);

                                if($audit_check !=''){
                                    $ar_new['schedule_audit_status'] = "Completed";
                                }else if($ar_new['schedule_date'] > $date){
                                    $ar_new['schedule_audit_status'] = 'Pending';
                                }else if($ar_new['schedule_date'] == $date){
                                    $ar_new['schedule_audit_status'] = 'Pending';
                                }else{
                                    $ar_new['schedule_audit_status'] = 'Skip';
                                }    
                            }
                        }
                        else{
                            //checking whether it's reschedule or not
                            $this->db->select('*');
                            $this->db->where("user_id",$user_id);
                            $this->db->where("schedule_id",$value->schedule_id);
                            $this->db->where('schedule_date',date('Y-m-d', strtotime($loopDate)) );
                            $res = $this->db->get('reschedule');
                            if ($res->num_rows() > 0){
                                $ar_new['schedule_date'] = date('Y-m-d', strtotime($loopDate));
                                $ar_new['schedule_audit_status'] = "Scheduled Skip";
                            }else{

                                //checking whether any audit is reschedule on this date
                                $this->db->select('*');
                                $this->db->where("user_id",$user_id);
                                $this->db->where("schedule_id",$value->schedule_id);
                                $this->db->where('reschedule_date',date('Y-m-d', strtotime($loopDate)) );
                                $res = $this->db->get('reschedule');
                                if ($res->num_rows() > 0){
                                    $ar_new['schedule_date'] = date('Y-m-d', strtotime($loopDate));
                                    //$ar_new['schedule_audit_status'] = "Rescheduled";

                                    $ar_arg = array("user_id"=>$user_id,"schedule_date"=>$ar_new['schedule_date'],"checksheet_id"=>$value->checksheet_id,"module_type"=>$value->module_type);
                                    $audit_check = $this->checkAnyAuditSubmittedForSchedule($ar_arg);

                                    if($audit_check !=''){
                                        $ar_new['schedule_audit_status'] = "Completed";
                                    }else if($ar_new['schedule_date'] > $date){
                                        $ar_new['schedule_audit_status'] = 'Rescheduled';
                                    }else if($ar_new['schedule_date'] == $date){
                                        $ar_new['schedule_audit_status'] = 'Rescheduled';
                                    }else{
                                        $ar_new['schedule_audit_status'] = 'Skip';
                                    }
                                }else{
                                    
                                    $ar_new['schedule_date'] = date('Y-m-d', strtotime($loopDate));
                                    $ar_arg = array("user_id"=>$user_id,"schedule_date"=>$ar_new['schedule_date'],"checksheet_id"=>$value->checksheet_id,"module_type"=>$value->module_type);
                                    $audit_check = $this->checkAnyAuditSubmittedForSchedule($ar_arg);
                                    if($audit_check){
                                        $ar_new['schedule_audit_status'] = "Completed";
                                    }else if($ar_new['schedule_date'] > $date){
                                        $ar_new['schedule_audit_status'] = 'Pending';
                                    }else if($ar_new['schedule_date'] == $date){
                                        $ar_new['schedule_audit_status'] = 'Pending';
                                    }else{
                                        $ar_new['schedule_audit_status'] = 'Skip';
                                    }
                                    
                                }
                            }
                            
                        }
                    }

                    if(isset($ar_new['schedule_date'])){
                        $data[] = (object) $ar_new;    
                    }
                }
                //Custom end
            }

            return $data;
        }
        else
        {
            return array();
        }
    }

    public function checkAnyAuditSubmittedForSchedule($ar_arg)
    {
        $this->db->select('audit_id');
        $this->db->where("user_id",$ar_arg['user_id']);
        $this->db->where('DATE(created_at)',$ar_arg['schedule_date']);
        $this->db->where('checksheet_id',$ar_arg['checksheet_id']);
        $res = $this->db->get("checksheet_audits");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return false;
        }
    }

    public function getWeekMonthDateFromScheduleDate($schedule_date,$date,$type)
    {
        //$res = $this->ScheduleModel->getWeekMonthDateFromScheduleDate("2020-1-3","2020-2-24","MONTH");
        $sql = "SELECT date('".$schedule_date."')+INTERVAL (SELECT TIMESTAMPDIFF(".$type.",'".$schedule_date."','".$date."')) ".$type." as date";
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

    public function checkAnyAuditSubmittedBetweenSchedule($ar_arg)
    {
        $this->db->select('audit_id');
        $this->db->where("user_id",$ar_arg['user_id']);
        $this->db->where("DATE(created_at) BETWEEN '".$ar_arg['start_date']."' AND '".$ar_arg['end_date']."'");
        $this->db->where('checksheet_id',$ar_arg['checksheet_id']);
        $res = $this->db->get("checksheet_audits");
        if ($res->num_rows() > 0){
            return $res->row();
        }
        else
        {
            return false;
        }
    }
}

?>