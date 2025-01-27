<?php

Class MomMeetingReportModel extends CI_Model
{
    public function getMeetingsWeekly($arg)
    {
        $month_year = $arg['year']."-".$arg['month'];
        $this->db->where("module_id",$arg['module_id']);
        $this->db->where("('".$month_year."' BETWEEN DATE_FORMAT(start_date,'%Y-%m') AND DATE_FORMAT(end_date,'%Y-%m'))");
        $this->db->where("frequency","weekly");
        $this->db->where("deleted_at",NULL);
        $res = $this->db->get("mom_meetings");
        if(!$res->num_rows() > 0){
            return array();
        }
        $results = $res->result();
        $data = array();

        $month_start_date = date('Y-m-d',strtotime('first day of '.$month_year));
        $month_end_date = date('Y-m-d',strtotime('last day of '.$month_year));
        $weekdates = $this->getWeekDates($month_start_date,$month_end_date);
        
        foreach($results as $value):
            
            $data_query = $this->db->query("SELECT name FROM mom_user_groups WHERE id = '".$value->user_group_id."' UNION ALL SELECT name FROM mom_projects WHERE id = '".$value->project_id."' UNION ALL SELECT CONCAT(firstname,' ',lastname) as name FROM users WHERE user_id IN (SELECT group_guide FROM mom_user_groups WHERE id = '".$value->user_group_id."') UNION ALL SELECT GROUP_CONCAT( CONCAT(firstname,' ',lastname),'##',user_id) as name FROM users WHERE user_id IN (SELECT group_leader FROM mom_user_groups WHERE id = '".$value->user_group_id."')");
            $meet_data = $data_query->num_rows() > 0 ? $data_query->result() : "";

            $value->group_name = $meet_data[0]->name ?? "";
            $value->project_name = $meet_data[1]->name ?? "";
            $value->group_guide_name = $meet_data[2]->name ?? "";
            $value->group_leader_name = explode('##',$meet_data[3]->name)[0] ?? "";
            $value->group_leader = explode('##',$meet_data[3]->name)[1] ?? "";
            $value->project_status = "WIP";

            $value->leader_area = "";
            if($value->group_leader){
                $data_query_1 = $this->db->query("SELECT department_name as name FROM departments WHERE department_id IN (SELECT department_id FROM users WHERE user_id = '".$value->group_leader."')");
                $infra_data = $data_query_1->num_rows() > 0 ? $data_query_1->result() : "";
                $value->leader_area = $infra_data[0]->name ?? "";
            }

            $weeks_ar = array();

            $wk = 1;
            $total_scheduled = 0;
            $total_actual = 0;
            foreach ($weekdates as $keyD => $dates):
                $is_closed = $this->checkAnyClosedMeetings($value->id,$dates['start'],$dates['end']);
                $meeting_range_date = $this->getMeetingDateFromWeekDate($value->start_date,$dates['end'],"WEEK");
                $weeks_ar[$wk] = '';
                $is_date_range = 0;
                foreach($meeting_range_date as $meetrange){
                    if($meetrange >= $dates['start'] && $meetrange <= $dates['end']){
                        $is_date_range = 1;
                        if($is_date_range){
                            $weeks_ar[$wk] = $is_closed ? 'yes' : ( $meetrange > date('Y-m-d') ? 'no' : 'no');
                            $total_scheduled += 1;
                            if($weeks_ar[$wk] == 'yes'){
                                $total_actual += 1;
                            }
                            if($is_closed->closure_document){
                                $value->project_status = 'Completed';
                            }
                        }
                        break;
                    }
                }
                $wk++;
            endforeach;

            $value->total_scheduled = $total_scheduled;
            $value->total_actual = $total_actual;
            $value->compliance = ( ($value->total_actual * 100) / $total_scheduled )."%";
            $value->weeks_ar = $weeks_ar;

            $data[] = $value;

        endforeach;

        return $data; 
    }

    public function getMeetingDateFromWeekDate($meeting_date,$date,$type){
        $sql = "SELECT date('".$meeting_date."')+INTERVAL (SELECT TIMESTAMPDIFF(".$type.",'".$meeting_date."','".$date."')) ".$type." as date";
        $res = $this->db->query($sql);
        if ($res->num_rows() > 0){
            $result = $res->row();
            $start_date = $result->date;
            $end_date = date("Y-m-d", strtotime("$start_date +1 ".$type.""));
            return array($start_date);
        }else{
            return false;
        }
    }

    public function checkAnyClosedMeetings($meeting_id,$wk_start_date,$wk_end_date){
        $this->db->select("closure_date,closure_document");
        $this->db->where("closure_date >=",$wk_start_date);
        $this->db->where("closure_date <=",$wk_end_date);
        $this->db->where("meeting_id",$meeting_id);
        $this->db->where("status",1);
        $res = $this->db->get("mom_meeting_closures");
        if(!$res->num_rows() > 0){
            return "";
        }
        return $res->row();
    }

    function getWeekDates($start_date,$end_date){
        $date = date_create($start_date);
        $end = date_create($end_date);
        $dates = [];
        while($date < $end){
            $key = $date->format('M-d');
            $start_weekdate = $date->format('Y-m-d');
            $end_weekdate = $date->modify('next Sunday')->format('Y-m-d');
            
            if( date("m",strtotime($start_weekdate)) != date("m",strtotime($end_weekdate)) ) {
                $last_date_month=date("Y-m-t", strtotime($start_weekdate));
                $end_weekdate = $last_date_month;
            }

            $dates[$key] = [
                'start' => $start_weekdate,
                'end'   => $end_weekdate
            ];

            $date->modify('next Monday'); 
        }
        return $dates;
    }
    public function getMeetingsWeeklyData($arg)
    {
        $month_year = $arg['year']."-".$arg['month'];
        $this->db->where("module_id",$arg['module_id']);
        $this->db->where("('".$month_year."' BETWEEN DATE_FORMAT(start_date,'%Y-%m') AND DATE_FORMAT(end_date,'%Y-%m'))");
        $this->db->where("frequency","weekly");
        $this->db->where("deleted_at",NULL);
        $res = $this->db->get("mom_meetings");
        if(!$res->num_rows() > 0){
            return array();
        }
        $results = $res->result();
        $data = array();

        $month_start_date = date('Y-m-d',strtotime('first day of '.$month_year));
        $month_end_date = date('Y-m-d',strtotime('last day of '.$month_year));
        $weekdates = $this->getWeekDates($month_start_date,$month_end_date);
        
        foreach($results as $value):
            
            $data_query = $this->db->query("SELECT name FROM mom_user_groups WHERE id = '".$value->user_group_id."' UNION ALL SELECT name FROM mom_projects WHERE id = '".$value->project_id."' UNION ALL SELECT CONCAT(firstname,' ',lastname) as name FROM users WHERE user_id IN (SELECT group_guide FROM mom_user_groups WHERE id = '".$value->user_group_id."')");
            $meet_data = $data_query->num_rows() > 0 ? $data_query->result() : "";

            $value->group_name = $meet_data[0]->name ?? "";
            $value->project_name = $meet_data[1]->name ?? "";
            $value->group_guide_name = $meet_data[2]->name ?? "";
            $value->project_status = "WIP";

            $weeks_ar = array();

            $wk = 1;
            $total_scheduled = 0;
            $total_actual = 0;
            foreach ($weekdates as $keyD => $dates):
                $is_closed = $this->checkAnyClosedMeetings($value->id,$dates['start'],$dates['end']);
                $meeting_range_date = $this->getMeetingDateFromWeekDate($value->start_date,$dates['end'],"WEEK");
                $weeks_ar[$wk] = '';
                $is_date_range = 0;
                foreach($meeting_range_date as $meetrange){
                    if($meetrange >= $dates['start'] && $meetrange <= $dates['end']){
                        $is_date_range = 1;
                        if($is_date_range){
                            $weeks_ar[$wk] = $is_closed ? 'yes' : ( $meetrange > date('Y-m-d') ? 'no' : 'no');
                            $total_scheduled += 1;
                            if($weeks_ar[$wk] == 'yes'){
                                $total_actual += 1;
                            }
                            if($is_closed->closure_document){
                                $value->project_status = 'Completed';
                            }
                        }
                        break;
                    }
                }
                $wk++;
            endforeach;

            $value->total_scheduled = $total_scheduled;
            $value->total_actual = $total_actual;
            $value->compliance = ( ($value->total_actual * 100) / $total_scheduled );
            $value->weeks_ar = $weeks_ar;

            $data[] = $value;

        endforeach;

        return $data; 
    }
    public function getMonthWiseMeetingDone($module_id){
        $dataList = array();
        for ($i = 11; $i >= 0; $i--) {
            $dataList[$i]['month_list'] = date("F Y", strtotime( date( 'Y-m-01' )." -$i months"));
            $month = date("m", strtotime( date( 'Y-m-01' )." -$i months"));
            $year = date("Y", strtotime( date( 'Y-m-01' )." -$i months"));
            $this->db->select("COUNT(mmc.id) as total_meeting_done");
            $this->db->from("mom_meeting_closures as mmc");
            $this->db->join("mom_meetings as mm","mm.id = mmc.meeting_id");
            $this->db->where("mm.module_id",$module_id);
            $this->db->where("(mm.deleted_at IS NULL OR mm.deleted_at='0000-00-00 00:00:00')");
            $this->db->where("mmc.status","1");
            $this->db->where("month(mm.start_date)",$month);
            $this->db->where("year(mm.start_date)",$year);
            $this->db->where("month(mm.end_date)",$month);
            $this->db->where("year(mm.end_date)",$year);
            $res = $this->db->get();
            // echo $this->db->last_query();exit();
            if($res->num_rows() > 0){
                $dataList[$i]['total_meeting_done'] = $res->row()->total_meeting_done;
            }else{
                $dataList[$i]['total_meeting_done'] = 0;
            }
        }
        return $dataList;
    }
    public function getMonthWiseCompilation($module_id){
        $dataArray = array();
        for ($i = 11; $i >= 0; $i--) {
            $dataArray[$i]['month_list'] = date("F Y", strtotime( date( 'Y-m-01' )." -$i months"));
            $month = date("m", strtotime( date( 'Y-m-01' )." -$i months"));
            $year = date("Y", strtotime( date( 'Y-m-01' )." -$i months"));
            $compilation = 0;
            $count = 0;
            $meetings = $this->getMeetingsWeeklyData(["year"=>$year,"month"=>$month,"module_id"=>$module_id]);
            if(!empty($meetings)){
                foreach ($meetings as $mkey => $row) {
                    if(!empty($mtng->compliance) && $mtng->compliance > 0){
                        $compilation = $compilation + $mtng->compliance;
                        $count++;
                    }
                }
            }
            if($compilation > 0 && $count > 0){
                $dataArray[$i]['compilation'] = round($compilation / $count,2);   
            }else{
                $dataArray[$i]['compilation'] = 0;
            }
        }
        return $dataArray;
    }
}

?>