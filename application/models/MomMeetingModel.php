<?php

Class MomMeetingModel extends CI_Model
{
    public function getUserGroupsApi($arg)
    {
        $this->db->where("module_id",$arg['module_id']);
        $this->db->where("deleted_at",NULL);
        $res = $this->db->get("mom_user_groups");
        if(!$res->num_rows() > 0){
            return array();
        }
        return $res->result();
    }

    public function getMomProjects($arg)
    {
        $this->db->where("module_id",$arg['module_id']);
        $this->db->where("deleted_at",NULL);
        $res = $this->db->get("mom_projects");
        if(!$res->num_rows() > 0){
            return array();
        }
        return $res->result();
    }

    public function getMeetingsApi($arg)
    {
        $this->db->where("module_id",$arg['module_id']);
        $this->db->where("user_id",$arg['user_id']);
        $this->db->where("deleted_at",NULL);
        $this->db->order_by("created_at","desc");
        $res = $this->db->get("mom_meetings");
                
        if(!$res->num_rows() > 0){
            return array();
        }
        
        $result = $res->result();
        
        $data = array();

        foreach($result as $value){

            $usergroup_data = $this->Sitefunction->fetchData("mom_user_groups",array("id"=>$value->user_group_id,"deleted_at"=>null),"name")[0] ?? "";
            $value->user_group_name = $usergroup_data->name ?? '';

            $value->project_name = "";//Not used after 26-09-2022

            $value->frequency_label = ucfirst($value->frequency);

            $data[] = $value;
        }

        return $data;
    }

    public function getScheduledMeetingsApi($arg)
    {
        $user_id = $arg['user_id'];
        $module_id = $arg['module_id'];
        $date = $arg['date'];

        $this->db->where("module_id",$arg['module_id']);
        $this->db->where("user_group_id IN (SELECT user_group_id FROM mom_user_groups WHERE find_in_set(".$user_id.",group_users) )");
        $this->db->where("('".$date."' BETWEEN DATE_FORMAT(start_date,'%Y-%m-%d') AND DATE_FORMAT(end_date,'%Y-%m-%d'))");
        $this->db->where("deleted_at",NULL);
        $res = $this->db->get("mom_meetings");
        
        if(!$res->num_rows() > 0){
            return array();
        }
        
        $result = $res->result();

        $data = array();

        foreach($result as $value):

            $group_data = $this->Sitefunction->fetchData("mom_user_groups",array("id"=>$value->user_group_id,"deleted_at"=>null))[0] ?? "";

            $return_response = array(
                "id"=>$value->id,
                "name"=>$value->name,
                "user_group_id"=>$value->user_group_id,
                "project_name"=>"",//Not used after 26-09-2022
                "group_name"=>$group_data->name ?? "",
                "frequency"=>$value->frequency,
                "frequency_label"=>$value->frequency == 'custom' ? ucfirst($value->frequency)."-".$value->frequency_days : ucfirst($value->frequency)
            );
            
            $first_date_this_month = date('Y-m-01',strtotime($date));
            $last_date_this_month  = date('Y-m-t',strtotime($date));
            $first_day = date("d",strtotime($first_date_this_month));
            $last_day = date("d",strtotime($last_date_this_month));
            $year_month = date("Y",strtotime($date))."-".date("m",strtotime($date));

            $compare_date = "";

            for ($i=$first_day; $i <= $last_day ; $i++) {

                $loopDate = $year_month."-".$i;
                $loopDate_new = date('Y-m-d', strtotime($loopDate));

                if(strtotime($value->start_date) <= strtotime($loopDate) && strtotime($value->end_date) >= strtotime($loopDate)){
                    
                    $is_meeting = 0;
                    $is_closed_data = "";

                    if($value->frequency == 'daily'){
                        $return_response['date'] = $loopDate_new;
                        $arg = array("meeting_id"=>$value->id,"date"=>$return_response['date']);
                        $is_closed_data = $this->checkMeetingClosedApi($arg);
                        $is_meeting = 1;
                    }
                    
                    if($value->frequency == 'weekly'){
                        $return_response['date'] = $loopDate_new;
                        $date_week = $this->getWeekMonthDateFromMeetingDate($value->start_date,$return_response['date'],"WEEK");
                        if($date_week['start_date'] == $return_response['date']){
                            $arg = array("meeting_id"=>$value->id,"date"=>$return_response['date']);
                            $is_closed_data = $this->checkMeetingClosedApi($arg);
                            $is_meeting = 1;
                        }
                    }

                    if($value->frequency == 'monthly'){
                        $return_response['date'] = $loopDate_new;
                        $date_week = $this->getWeekMonthDateFromMeetingDate($value->start_date,$return_response['date'],"MONTH");
                        if($date_week['start_date'] == $return_response['date']){
                            $arg = array("meeting_id"=>$value->id,"date"=>$return_response['date']);
                            $is_closed_data = $this->checkMeetingClosedApi($arg);
                            $is_meeting = 1;
                        }
                    }

                    if($value->frequency == 'custom'){
                        
                        $return_response['date'] = $loopDate_new;

                        $sql = "SELECT DATEDIFF('".$loopDate_new."', '".$value->start_date."') as days";
                        $res_d = $this->db->query($sql);
                        $days_diff = $res_d->row()->days;
                        
                        $day_count = 0;
                        if($value->frequency_days){
                            $day_count = $days_diff % $value->frequency_days;
                        }

                        if($day_count == 0){
                            $compare_date = $return_response['date'];
                            $arg = array("meeting_id"=>$value->id,"date"=>$return_response['date']);
                            $is_closed_data = $this->checkMeetingClosedApi($arg);
                            $is_meeting = 1;
                        }else{
                            if($compare_date){
                                $Timestamp = strtotime($compare_date);
                                $TotalTimeStamp = strtotime('+ '.$value->frequency_days.' days', $Timestamp);
                                $compare_enddate =  date('Y-m-d', $TotalTimeStamp);
                                if($compare_enddate == $return_response['date']){
                                    $arg = array("meeting_id"=>$value->id,"date"=>$return_response['date']);
                                    $is_closed_data = $this->checkMeetingClosedApi($arg);
                                    $is_meeting = 1;
                                }
                            }
                        }
                    }

                    if($is_meeting){

                        $return_response['remark'] = '';

                        if($is_closed_data && $is_closed_data->status == 1){
                            $return_response['meeting_status'] = 'Completed';
                            $return_response['remark'] = $is_closed_data->remark ?? "";
                        }else if($is_closed_data && $is_closed_data->status == 2){
                            $return_response['meeting_status'] = 'Canceled';
                            $return_response['remark'] = $is_closed_data->remark ?? "";
                        }else if($return_response['date'] > date('Y-m-d')){
                            $return_response['meeting_status'] = 'UpComing';
                        }else if(!$is_closed_data && $return_response['date'] < date('Y-m-d')){
                            $return_response['meeting_status'] = 'Skip';
                        }else{
                            $return_response['meeting_status'] = 'Pending';
                        }

                        $return_response['is_meeting_closure'] = 0;//is meeting closing
                        if($group_data->group_guide == $user_id || $group_data->group_leader == $user_id) {
                            $return_response['is_meeting_closure'] = 1;
                        }
                        
                        $data[] = $return_response;
                    }
                }
            }

        endforeach;

        return $data;
    }

    public function checkMeetingClosedApi($array_arg){
        $this->db->where("closure_date",$array_arg['date']);
        $this->db->where('meeting_id',$array_arg['meeting_id']);
        $res = $this->db->get("mom_meeting_closures");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return false;
        }
    }
    public function getWeekMonthDateFromMeetingDate($meeting_date,$date,$type){
        //$res = $this->getWeekMonthDateFromMeetingDate("2020-1-3","2020-2-24","MONTH");
        $sql = "SELECT date('".$meeting_date."')+INTERVAL (SELECT TIMESTAMPDIFF(".$type.",'".$meeting_date."','".$date."')) ".$type." as date";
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

    public function getMeetingClosureDataApi($arg)
    {
        $id = $arg['id'];

        $meeting_data = $this->Sitefunction->fetchData("mom_meetings",array("id"=>$id))[0] ?? "";

        if(!$meeting_data){ return array(); }

        $usergroup_data = $this->Sitefunction->fetchData("mom_user_groups",array("id"=>$meeting_data->user_group_id))[0] ?? "";

        if(!$usergroup_data->group_users){ return array(); }

        $meeting_users = $this->User->getUserdataFromIds($usergroup_data->group_users);

        $projects = array( array("id"=>"","name"=>"") ); // Not used

        $closure_data = $this->Sitefunction->fetchData("mom_meeting_closures",array("meeting_id"=>$meeting_data->id,"user_id"=>$arg['user_id'],"closure_date"=>$arg['date']))[0] ?? "";

        $project_types = $this->Sitefunction->fetchData("mom_project_types",array("1"=>1)) ?? array();
        
        if($closure_data){

            $project_type_data = $this->Sitefunction->fetchData("mom_project_types",array("id"=>$closure_data->project_type_id),"name")[0] ?? "";
            $closure_data->project_type_name = $project_type_data->name ?? "";

            $closure_data->meeting_closed_by = $this->User->getUserdataFromId($closure_data->user_id)->name ?? "";
            $closure_data->closure_document = $closure_data->closure_document && file_exists(IMAGES_UPLOAD_DISPLAY_PATH."mom/closure_documents/".$closure_data->closure_document) ? site_url().IMAGES_UPLOAD_DISPLAY_PATH."mom/closure_documents/".$closure_data->closure_document : "";
            $meeting_users_new = array();
            foreach($meeting_users as $user):
                $closure_attendance = $this->Sitefunction->fetchData("mom_meeting_attendances",array("user_id"=>$user->user_id,"meeting_closure_id"=>$closure_data->id))[0] ?? "";
                $user->is_present_label = "";
                if(!$closure_attendance){ continue;}
                $user->is_present_label = $closure_attendance->is_present == 1 ? 'Present' : 'Absent';
                $meeting_users_new[] = $user;
            endforeach;
            $meeting_users = $meeting_users_new;
        }
        
        $data = (object) array(
            "meeting_name"=>$meeting_data->name,
            "frequency"=>$meeting_data->frequency,
            "project_name"=>$closure_data->project_name,
            "project_type_name"=>$closure_data->project_type_name ?? "",
            "projects"=>$projects,
            "project_types"=>$project_types,
            "meeting_users"=>$meeting_users,
            "closure_document"=>$closure_data->closure_document ?? '',
            "remark"=>$closure_data->remark ?? '',
            "created_at"=>$closure_data->created_at ?? '',
            "closure_id"=>$closure_data->id ?? '',
            "meeting_closed_by"=>$closure_data->meeting_closed_by ?? ''
        );

        return $data;
        
    }

    public function notificationMeetingUsers($arg){
        
        $user_group_id = $arg['user_group_id'];
        $start_date = date('d.m.Y',strtotime($arg['start_date']));

        $group_data = $this->Sitefunction->fetchData("mom_user_groups",array("id"=>$user_group_id,"deleted_at"=>null),'name,group_guide,group_leader,group_users')[0] ?? "";

        if(!$group_data){ return;}

        $users = explode(',',$group_data->group_users) ?? array();
        $users[] = $group_data->group_leader;
        $users[] = $group_data->group_guide;

        $users = is_array($users) ? array_filter(array_unique($users)) : false;

        if(!$users){ return; }

        $this->db->select("user_id,CONCAT(firstname,' ',lastname) as name,device_iphone,device_android,is_push_notification,is_email_notification");
        $this->db->where_in("user_id",$users);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $user_query = $this->db->get("users");
        $user_list = $user_query->num_rows() > 0 ? $user_query->result() : array();

        if(!$user_list){
            return;
        }

        foreach($user_list as $user_data){
            
            $message = $arg['meeting_name']." is scheduled on ".$start_date;

            if($arg['type'] == 'meeting_remainder'){
                $message = "Reminder !!!. You have a ".$arg['meeting_name']." scheduled for the day of ".$start_date."";
            }
            
            $insert_noti = array("sender_id"=>$arg['user_id'],"receiver_id"=>$user_data->user_id,"subject"=>"Meeting Created","message"=>$message,"type"=>"mom_meeting_created","module_id"=>$arg['module_id']);

            $this->NotificationModel->storeNotification($insert_noti);
            
            if($user_data->device_android){
                $this->NotificationModel->Android($user_data->device_android,$message);
            }
            if($user_data->device_iphone){
                $this->NotificationModel->Iphone($user_data->device_iphone,$message);
            }
        }
    }
}

?>