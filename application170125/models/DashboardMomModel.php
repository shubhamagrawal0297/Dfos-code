<?php

Class DashboardMomModel extends CI_Model
{
    protected $table_companies = 'companies';
    protected $table_checksheet_audits = 'checksheet_audits';
    protected $table_checksheet_approvers = 'checksheet_approvers';
    protected $table_users = "users";
    protected $table_schedules = 'schedules';
    protected $table_audit_temp_image = "audit_temp_image";
    protected $table_checksheets = "checksheets";
    protected $table_departments = "departments";
    protected $table_locations = "locations";
    protected $table_questions = "questions";
    protected $table_view_audit_database = "view_audit_database";
    
    public function getUserDepartmentLocation($user_id)
    {
        $res = $this->db->query("SELECT group_concat(department_id) as department_id, group_concat(location_id) as location_id FROM user_department_locations where user_id = '".$user_id."'");

        if($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return false;
        }
    }
    public function getMomDashboardBoxCount($user_data)
    {        
        $module_id = $user_data->module_id;
        $company_id = $user_data->company_id;
        $site_id = $user_data->site_id;
        $user_role = $user_data->user_role;
        $plant_id = $user_data->plant_id;
        $fromdate = $user_data->fromdate;
        $todate = $user_data->todate;
        
        $role_check = "";
        if($user_role == 4){
            $role_check = " AND md.plant_id = '".$site_id."'";
        }else if($user_role == 5){
            $role_check = " AND md.plant_id = '".$plant_id."'";
        }

        $department_filter = "";
        $location_filter = "";
        if(isset($user_data->department_id) && $user_data->department_id !=''){
            $department_filter = "yes";
        }
        if(isset($user_data->location_id) && $user_data->location_id !=''){
            $location_filter = "yes";
        }
        
        $datefilter = "";
        if($fromdate !='' && $todate !=''){
            $fromdate = date("Y-m-d",strtotime($fromdate));
            $todate = date("Y-m-d",strtotime($todate));
            $datefilter .= " AND (md.mom_date BETWEEN '".$fromdate."' AND '".$todate."')";
        }
        
        $date_today = date("Y-m-d");

        $count_query = "SELECT";

        $total_meetings = "(SELECT count(md.mom_id) FROM mom_data md JOIN plants pt ON pt.plant_id = md.plant_id where 1=1 AND md.module_id=" . $module_id . " ".$role_check." AND md.deleted_at='0000-00-00 00:00:00'";
        $total_meetings .= $datefilter;
        $total_meetings .= " ) total_meetings,";

        $total_meetings_pending = "(SELECT count(md.mom_id) FROM mom_data md JOIN plants pt ON pt.plant_id = md.plant_id where 1=1 AND md.module_id=" . $module_id . " ".$role_check." AND md.deleted_at='0000-00-00 00:00:00'";
        $total_meetings_pending .=" AND mom_date >= '".$date_today."'";
        $total_meetings_pending .= $datefilter;
        $total_meetings_pending .= " ) total_meetings_pending,";

        $total_meetings_completed = "(SELECT count(md.mom_id) FROM mom_data md JOIN plants pt ON pt.plant_id = md.plant_id where 1=1 AND md.module_id=" . $module_id . " ".$role_check." AND md.deleted_at='0000-00-00 00:00:00'";
        $total_meetings_completed .=" AND mom_date < '".$date_today."'";
        $total_meetings_completed .= $datefilter;
        $total_meetings_completed .= " ) total_meetings_completed,";

        $total_tasks_pending = "(SELECT count(mt.mom_task_id) FROM mom_tasks mt JOIN mom_data md ON mt.mom_id = md.mom_id JOIN plants pt ON pt.plant_id = md.plant_id where 1=1 AND md.module_id=" . $module_id . " ".$role_check." AND md.deleted_at='0000-00-00 00:00:00' AND mt.mom_task_status = 0";
        $total_tasks_pending .= $datefilter;
        $total_tasks_pending .= " ) total_tasks_pending,";

        $total_tasks_completed = "(SELECT count(mt.mom_task_id) FROM mom_tasks mt JOIN mom_data md ON mt.mom_id = md.mom_id JOIN plants pt ON pt.plant_id = md.plant_id where 1=1 AND md.module_id=" . $module_id . " ".$role_check." AND md.deleted_at='0000-00-00 00:00:00' AND mt.mom_task_status = 1";
        $total_tasks_completed .= $datefilter;
        $total_tasks_completed .= " ) total_tasks_completed";

        $count_query .= $total_meetings;
        $count_query .= $total_meetings_pending;
        $count_query .= $total_meetings_completed;
        $count_query .= $total_tasks_pending;
        $count_query .= $total_tasks_completed;
        
        $count_res = $this->db->query($count_query);

        if ($count_res->num_rows() > 0) {
            return $count_res->row();
        } else {
            return false;
        }
    }
}

?>