<?php

Class DashboardModel extends CI_Model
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
    public function getDashboardBoxCount($user_data)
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
            $role_check = " AND pt.site_id = '".$site_id."'";
        }else if($user_role == 5){
            $role_check = " AND pt.plant_id = '".$plant_id."'";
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
            $datefilter .= " AND (DATE(ca.created_at) BETWEEN '".$fromdate."' AND '".$todate."')";
        }

        $user_department_locations = $this->getUserDepartmentLocation($user_data->user_id);
        $user_departments = $user_department_locations->department_id;
        $user_locations = $user_department_locations->location_id;

        $count_query = "SELECT";

        $total_check_points ="(SELECT count(DISTINCT qa.question_id) FROM questions qa  JOIN checksheets checks on qa.checksheet_id = checks.checksheet_id JOIN checksheet_department_locations cht ON cht.checksheet_id = checks.checksheet_id JOIN plants pt ON pt.plant_id = checks.plant_id WHERE checks.module_id=" .$module_id." ".$role_check." AND qa.deleted_at='0000-00-00 00:00:00' AND checks.deleted_at='0000-00-00 00:00:00'";

        if($department_filter =='yes'){
            $total_check_points .=" AND checks.checksheet_id IN (SELECT checksheet_id FROM checksheet_department_locations WHERE department_id = '".$user_data->department_id."')";
        }else{
            if($user_data->user_role == 6){
                $total_check_points .=" AND checks.checksheet_id IN (SELECT checksheet_id FROM checksheet_department_locations WHERE department_id IN (".$user_departments."))";
            }
        }

        if($location_filter =='yes'){
            $total_check_points .=" AND checks.checksheet_id IN (SELECT checksheet_id FROM checksheet_department_locations WHERE location_id = '".$user_data->location_id."')";
        }

        $total_check_points .= " ) total_checkpoints,";

        $total_observation = "(SELECT count(ca.audit_unique_id) FROM checksheet_audits ca join checksheets checks ON ca.checksheet_id = checks.checksheet_id JOIN plants pt ON pt.plant_id = checks.plant_id where checks.module_id=" . $module_id . " ".$role_check." AND ca.deleted_at='0000-00-00 00:00:00' AND checks.deleted_at='0000-00-00 00:00:00'";

        if($department_filter =='yes'){
            $total_observation .=" AND ca.department_id = '".$user_data->department_id."'";
        }else{
            if($user_data->user_role == 6){
                $total_observation .=" AND ca.department_id IN (".$user_departments.")";
            }
        }

        if($location_filter =='yes'){
            $total_observation .=" AND ca.location_id = '".$user_data->location_id."'";
        }

        $total_observation .= $datefilter;

        $total_observation .= " ) total_observation,";

        $total_deviation = "(SELECT count(ca.audit_id) FROM checksheet_audits ca join checksheets checks ON ca.checksheet_id = checks.checksheet_id JOIN plants pt ON pt.plant_id = checks.plant_id where ca.ans_option_note = 'NotOk' AND checks.module_id=" . $module_id . " ".$role_check." AND ca.deleted_at='0000-00-00 00:00:00' AND checks.deleted_at='0000-00-00 00:00:00'";

        if($department_filter =='yes'){
            $total_deviation .=" AND ca.department_id = '".$user_data->department_id."'";
        }else{
            if($user_data->user_role == 6){
                $total_deviation .=" AND ca.department_id IN (".$user_departments.")";
            }
        }

        if($location_filter =='yes'){
            $total_deviation .=" AND ca.location_id = '".$user_data->location_id."'";
        }

        $total_deviation .= $datefilter;

        $total_deviation .= " ) total_deviation,";

        $nc_closed = "(SELECT count(ca.audit_id) FROM checksheet_audits ca join checksheets checks ON ca.checksheet_id = checks.checksheet_id JOIN plants pt ON pt.plant_id = checks.plant_id where ca.ans_option_note = 'NotOk' AND ca.task_status=2 AND checks.module_id=" . $module_id . " ".$role_check." AND ca.deleted_at='0000-00-00 00:00:00' AND checks.deleted_at='0000-00-00 00:00:00'";

        if($department_filter =='yes'){
            $nc_closed .=" AND ca.department_id = '".$user_data->department_id."'";
        }else{
            if($user_data->user_role == 6){
                $nc_closed .=" AND ca.department_id IN (".$user_departments.")";
            }
        }

        if($location_filter =='yes'){
            $nc_closed .=" AND ca.location_id = '".$user_data->location_id."'";
        }

        $nc_closed .= $datefilter;

        $nc_closed .= " ) nc_closed,";

        $nc_pending = "(SELECT count(ca.audit_id) FROM checksheet_audits ca join checksheets checks ON ca.checksheet_id = checks.checksheet_id JOIN plants pt ON pt.plant_id = checks.plant_id where ca.ans_option_note = 'NotOk' AND (ca.task_status=0 OR ca.task_status = 1) AND checks.module_id=" . $module_id . " ".$role_check." AND ca.deleted_at='0000-00-00 00:00:00' AND checks.deleted_at='0000-00-00 00:00:00'";

        if($department_filter =='yes'){
            $nc_pending .=" AND ca.department_id = '".$user_data->department_id."'";
        }else{
            if($user_data->user_role == 6){
                $nc_pending .=" AND ca.department_id IN (".$user_departments.")";
            }
        }

        if($location_filter =='yes'){
            $nc_pending .=" AND ca.location_id = '".$user_data->location_id."'";
        }

        $nc_pending .= $datefilter;

        $nc_pending .= " ) nc_pending,";

        $nc_pending_gt_15 = "(SELECT count(ca.audit_id) FROM checksheet_audits ca join checksheets checks ON ca.checksheet_id = checks.checksheet_id JOIN plants pt ON pt.plant_id = checks.plant_id where ca.ans_option_note = 'NotOk' AND (ca.task_status=0 OR ca.task_status = 1) AND datediff(curdate(),date(ca.created_at))>15 AND checks.module_id=" . $module_id . " ".$role_check." AND ca.deleted_at='0000-00-00 00:00:00' AND checks.deleted_at='0000-00-00 00:00:00'";

        if($department_filter =='yes'){
            $nc_pending_gt_15 .=" AND ca.department_id = '".$user_data->department_id."'";
        }else{
            if($user_data->user_role == 6){
                $nc_pending_gt_15 .=" AND ca.department_id IN (".$user_departments.")";
            }
        }

        if($location_filter =='yes'){
            $nc_pending_gt_15 .=" AND ca.location_id = '".$user_data->location_id."'";
        }

        $nc_pending_gt_15 .= $datefilter;

        $nc_pending_gt_15 .= " ) nc_pending_gt_15,";

        
        $audit_adherance = "(select  if(sum(planned)=0,0,round((sum(actual)/sum(planned))*100,2)) from view_planned_vs_actual ca where ca.module_id=1 and ca.company_id=".$company_id."";
        if($user_role == 4){
            $audit_adherance .= " AND ca.site_id = '".$site_id."'";
        }else if($user_role == 5){
            $audit_adherance .= " AND ca.checksheet_id IN (SELECT checksheet_id FROM checksheets WHERE plant_id = '".$plant_id."')";
        }
        if($department_filter =='yes'){
            $audit_adherance .= " AND ca.location_id IN (SELECT location_id FROM locations WHERE department_id = '".$user_data->department_id."')";
        }else{
            if($user_data->user_role == 6){
                $audit_adherance .=" AND ca.location_id IN (SELECT location_id FROM locations WHERE department_id IN (".$user_departments."))";
            }
        }

        if($location_filter == 'yes'){
            $audit_adherance .=" AND ca.location_id = '".$user_data->location_id."'";
        }

        $audit_adherance .= " ) adherence,";


        $total_critical_deviation = "(SELECT count(ca.audit_id) FROM checksheet_audits ca join checksheets checks ON ca.checksheet_id = checks.checksheet_id JOIN plants pt ON pt.plant_id = checks.plant_id JOIN questions qa ON ca.checksheet_id = qa.checksheet_id where ca.ans_option_note = 'NotOk' AND checks.module_id=" . $module_id . " ".$role_check." AND ca.deleted_at='0000-00-00 00:00:00' AND checks.deleted_at='0000-00-00 00:00:00' AND qa.is_critical_point_mapping=1";

        if($department_filter =='yes'){
            $total_critical_deviation .=" AND ca.department_id = '".$user_data->department_id."'";
        }else{
            if($user_data->user_role == 6){
                $total_critical_deviation .=" AND ca.department_id IN (".$user_departments.")";
            }
        }

        if($location_filter =='yes'){
            $total_critical_deviation .=" AND ca.location_id = '".$user_data->location_id."'";
        }

        $total_critical_deviation .= $datefilter;

        $total_critical_deviation .= " ) total_critical_deviation,";

        $critical_nc_closed = "(SELECT count(ca.audit_id) FROM checksheet_audits ca join checksheets checks ON ca.checksheet_id = checks.checksheet_id JOIN plants pt ON pt.plant_id = checks.plant_id JOIN questions qa ON ca.checksheet_id = qa.checksheet_id where ca.ans_option_note = 'NotOk' AND ca.task_status=2 AND checks.module_id=" . $module_id . " ".$role_check." AND ca.deleted_at='0000-00-00 00:00:00' AND checks.deleted_at='0000-00-00 00:00:00' AND qa.is_critical_point_mapping=1";

        if($department_filter =='yes'){
            $critical_nc_closed .=" AND ca.department_id = '".$user_data->department_id."'";
        }else{
            if($user_data->user_role == 6){
                $critical_nc_closed .=" AND ca.department_id IN (".$user_departments.")";
            }
        }

        if($location_filter =='yes'){
            $critical_nc_closed .=" AND ca.location_id = '".$user_data->location_id."'";
        }

        $critical_nc_closed .= $datefilter;

        $critical_nc_closed .= " ) critical_nc_closed,";

        $critical_nc_pending = "(SELECT count(ca.audit_id) FROM checksheet_audits ca join checksheets checks ON ca.checksheet_id = checks.checksheet_id JOIN plants pt ON pt.plant_id = checks.plant_id JOIN questions qa ON ca.checksheet_id = qa.checksheet_id where ca.ans_option_note = 'NotOk' AND (ca.task_status=0 OR ca.task_status = 1) AND checks.module_id=" . $module_id . " ".$role_check." AND ca.deleted_at='0000-00-00 00:00:00' AND checks.deleted_at='0000-00-00 00:00:00' AND qa.is_critical_point_mapping=1";

        if($department_filter =='yes'){
            $critical_nc_pending .=" AND ca.department_id = '".$user_data->department_id."'";
        }else{
            if($user_data->user_role == 6){
                $critical_nc_pending .=" AND ca.department_id IN (".$user_departments.")";
            }
        }

        if($location_filter =='yes'){
            $critical_nc_pending .=" AND ca.location_id = '".$user_data->location_id."'";
        }

        $critical_nc_pending .= $datefilter;

        $critical_nc_pending .= " ) critical_nc_pending,";

        $critical_nc_pending_gt_15 = "(SELECT count(ca.audit_id) FROM checksheet_audits ca join checksheets checks ON ca.checksheet_id = checks.checksheet_id JOIN plants pt ON pt.plant_id = checks.plant_id JOIN questions qa ON ca.checksheet_id = qa.checksheet_id where ca.ans_option_note = 'NotOk' AND (ca.task_status=0 OR ca.task_status = 1) AND datediff(curdate(),date(ca.created_at))>15 AND checks.module_id=" . $module_id . " ".$role_check." AND ca.deleted_at='0000-00-00 00:00:00' AND checks.deleted_at='0000-00-00 00:00:00' AND qa.is_critical_point_mapping=1";

        if($department_filter =='yes'){
            $critical_nc_pending_gt_15 .=" AND ca.department_id = '".$user_data->department_id."'";
        }else{
            if($user_data->user_role == 6){
                $critical_nc_pending_gt_15 .=" AND ca.department_id IN (".$user_departments.")";
            }
        }

        if($location_filter =='yes'){
            $critical_nc_pending_gt_15 .=" AND ca.location_id = '".$user_data->location_id."'";
        }

        $critical_nc_pending_gt_15 .= $datefilter;

        $critical_nc_pending_gt_15 .= " ) critical_nc_pending_gt_15,";

        $improvement_points = "(SELECT count(ca.audit_id) FROM checksheet_audits ca join checksheets checks ON ca.checksheet_id = checks.checksheet_id JOIN plants pt ON pt.plant_id = checks.plant_id WHERE checks.module_id=" . $module_id . " ".$role_check." AND ca.deleted_at='0000-00-00 00:00:00' AND checks.deleted_at='0000-00-00 00:00:00' AND ca.is_improvement_point=1";

        if($department_filter =='yes'){
            $improvement_points .=" AND ca.department_id = '".$user_data->department_id."'";
        }else{
            if($user_data->user_role == 6){
                $improvement_points .=" AND ca.department_id IN (".$user_departments.")";
            }
        }

        if($location_filter =='yes'){
            $improvement_points .=" AND ca.location_id = '".$user_data->location_id."'";
        }

        $improvement_points .= $datefilter;

        $improvement_points .= " ) improvement_points";

        //this is not working we have to insert is_critical in audit table

        if(isset($user_data->filter_type) && $user_data->filter_type){
            if($user_data->filter_type == "total_checkpoints"){
                $count_query .= $total_check_points;
            }
            if($user_data->filter_type == "total_observation"){
                $count_query .= $total_observation;
            }
            if($user_data->filter_type == "adherance"){
                $count_query .= $audit_adherance;
            }
            if($user_data->filter_type == "improvement_points"){
                $count_query .= $improvement_points;
            }
            if($user_data->filter_type == "total_critical_deviation"){
                $count_query .= $total_critical_deviation;
            }
            if($user_data->filter_type == "nc_graph"){
                $count_query .= $total_deviation;
                $count_query .= $nc_closed;
                $count_query .= $nc_pending;
            }
            if($user_data->filter_type == "nccritical_graph"){
                $count_query .= $total_critical_deviation;
                $count_query .= $critical_nc_closed;
                $count_query .= $critical_nc_pending;
            }
            
            $count_query = trim($count_query,',');

        }else{
            $count_query .= $total_check_points;
            $count_query .= $total_observation;
            $count_query .= $total_deviation;
            $count_query .= $nc_closed;
            $count_query .= $nc_pending;
            $count_query .= $nc_pending_gt_15;
            $count_query .= $audit_adherance;
            $count_query .= $total_critical_deviation;
            $count_query .= $critical_nc_closed;
            $count_query .= $critical_nc_pending;
            $count_query .= $critical_nc_pending_gt_15;
            $count_query .= $improvement_points;
        }

        $count_res = $this->db->query($count_query);

        if ($count_res->num_rows() > 0) {
            return $count_res->row();
        } else {
            return false;
        }
    }

    public function getAuditNotOkQuestionListDashboard($user_data)
    {
        $user_avatar = site_url().IMAGES_UPLOAD_DISPLAY_PATH."profile_pic/";
        $user_avatar_default = site_url()."user_avatar_default.png";
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];

        //DROP VIEW IF EXISTS `view_audit_list_data`;CREATE ALGORITHM = UNDEFINED VIEW view_audit_list_data AS SELECT `ca`.*, `check`.`checksheet_name`, (CASE WHEN ca.approve_status = 0 THEN "Pending" WHEN ca.approve_status = 1 THEN "Approved" ELSE "Rejected" END) as approve_status_display, (CASE WHEN ca.task_status = 0 THEN "Pending" WHEN ca.task_status = 1 THEN "Submitted" ELSE "Completed" END) as task_status_display, ifnull(dp.department_name, "") as department_name, ifnull(la.location_name, "") as location_name, `ur`.`firstname`, `ur`.`lastname`, ifnull(CONCAT(apr.firstname, " ", apr.lastname), "") as approved_by, ifnull(CONCAT(trs.firstname, " ", trs.lastname), "") as task_responsibility_name,pl.site_id,pl.plant_id FROM (`checksheet_audits` `ca`, `checksheet_audits`) JOIN `checksheets` `check` ON `ca`.`checksheet_id` = `check`.`checksheet_id` LEFT JOIN `departments` `dp` ON `dp`.`department_id` = `ca`.`department_id` LEFT JOIN `locations` `la` ON `la`.`location_id` = `ca`.`location_id` LEFT JOIN `users` `apr` ON `ca`.`approver_id` = `apr`.`user_id` LEFT JOIN `users` `trs` ON `ca`.`task_responsibility_id` = `trs`.`user_id` JOIN `users` `ur` ON `ur`.`user_id` = `ca`.`user_id` LEFT JOIN `plants` `pl` ON `pl`.`plant_id` = `check`.`plant_id` WHERE 1=1 GROUP BY `ca`.`audit_id` ORDER BY `ca`.`created_at` DESC

        $sql_dev = 'SELECT `ca`.*, `check`.`checksheet_name`, (CASE WHEN ca.approve_status = 0 THEN "Pending" WHEN ca.approve_status = 1 THEN "Approved" ELSE "Rejected" END) as approve_status_display, (CASE WHEN ca.task_status = 0 THEN "Pending" WHEN ca.task_status = 1 THEN "Submitted" ELSE "Completed" END) as task_status_display, ifnull(dp.department_name, "") as department_name, ifnull(la.location_name, "") as location_name, `ur`.`firstname`, `ur`.`lastname`, ifnull(CONCAT(apr.firstname, " ", apr.lastname), "") as approved_by, ifnull(CONCAT(trs.firstname, " ", trs.lastname), "") as task_responsibility_name,pl.site_id,pl.plant_id FROM (`checksheet_audits` `ca`, `checksheet_audits`) JOIN `checksheets` `check` ON `ca`.`checksheet_id` = `check`.`checksheet_id` LEFT JOIN `departments` `dp` ON `dp`.`department_id` = `ca`.`department_id` LEFT JOIN `locations` `la` ON `la`.`location_id` = `ca`.`location_id` LEFT JOIN `users` `apr` ON `ca`.`approver_id` = `apr`.`user_id` LEFT JOIN `users` `trs` ON `ca`.`task_responsibility_id` = `trs`.`user_id` JOIN `users` `ur` ON `ur`.`user_id` = `ca`.`user_id` LEFT JOIN `plants` `pl` ON `pl`.`plant_id` = `check`.`plant_id` WHERE 1=1';
        if($user_data->user_role == 6){ // Plant Admin
            $sql_dev .= ' AND ca.department_id IN (SELECT department_id FROM user_department_locations WHERE user_id = "'.$user_data->user_id.'")';
        }else{
            $sql_dev .= ' AND pl.site_id IN (SELECT site_id FROM sites WHERE company_id = "'.$user_data->company_id.'")';
        }
        if($user_data->user_role == 4){
            $sql_dev .= ' AND pl.site_id = "'.$user_data->site_id.'"';
        }
        if($user_data->user_role == 5){
            $sql_dev .= ' AND pl.plant_id = "'.$user_data->plant_id.'"';
        }
        if(isset($user_data->location_id) && $user_data->location_id !=''){
            $sql_dev .= ' AND ca.location_id = "'.$user_data->location_id.'"';
        }
        if(isset($user_data->department_id) && $user_data->department_id !=''){
            $sql_dev .= ' AND ca.department_id = "'.$user_data->department_id.'"';
        }

        $sql_dev .= ' AND ca.ans_option_note = "NotOk"';
        $sql_dev .= ' AND ca.module_id = "'.$module_id.'"';
        
        if(isset($user_data->interval_month) && $user_data->interval_month == 1)
        {
            $sql_dev .= ' AND DATE(ca.created_at) > DATE_SUB(CURDATE(), INTERVAL 1 MONTH)';
        }

        if(isset($user_data->fromdate) && $user_data->fromdate !='' && $user_data->todate !=''){

            $fromdate = date("Y-m-d",strtotime($user_data->fromdate));
            $todate = date("Y-m-d",strtotime($user_data->todate));

            $sql_dev .= ' AND DATE(ca.created_at) BETWEEN "'.$fromdate.'" AND "'.$todate.'"';
        }

        $sql_dev .= ' GROUP BY `ca`.`audit_id` ORDER BY `ca`.`created_at` DESC';

        $res = $this->db->query($sql_dev);

        if ($res->num_rows() > 0)
        {
            $result = $res->result();
            return $result;
        }
        else
        {
            return false;
        }
    }
    
    public function getAuditReportList($user_data)
    {
        $user_avatar = site_url().IMAGES_UPLOAD_DISPLAY_PATH."profile_pic/";
        $user_avatar_default = site_url()."user_avatar_default.png";
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];

        $sql_dev = 'SELECT `ca`.*, `check`.`checksheet_name`, (CASE WHEN ca.approve_status = 0 THEN "Pending" WHEN ca.approve_status = 1 THEN "Approved" ELSE "Rejected" END) as approve_status_display, (CASE WHEN ca.task_status = 0 THEN "Pending" WHEN ca.task_status = 1 THEN "Submitted" ELSE "Completed" END) as task_status_display, ifnull(dp.department_name, "") as department_name, ifnull(la.location_name, "") as location_name, `ur`.`firstname`, `ur`.`lastname`, ifnull(CONCAT(apr.firstname, " ", apr.lastname), "") as approved_by, ifnull(CONCAT(trs.firstname, " ", trs.lastname), "") as task_responsibility_name,pl.site_id,pl.plant_id FROM (`checksheet_audits` `ca`, `checksheet_audits`) JOIN `checksheets` `check` ON `ca`.`checksheet_id` = `check`.`checksheet_id` LEFT JOIN `departments` `dp` ON `dp`.`department_id` = `ca`.`department_id` LEFT JOIN `locations` `la` ON `la`.`location_id` = `ca`.`location_id` LEFT JOIN `users` `apr` ON `ca`.`approver_id` = `apr`.`user_id` LEFT JOIN `users` `trs` ON `ca`.`task_responsibility_id` = `trs`.`user_id` JOIN `users` `ur` ON `ur`.`user_id` = `ca`.`user_id` LEFT JOIN `plants` `pl` ON `pl`.`plant_id` = `check`.`plant_id` WHERE 1=1';
        if($user_data->user_role == 6){ // Plant Admin
            $sql_dev .= ' AND ca.department_id IN (SELECT department_id FROM user_department_locations WHERE user_id = "'.$user_data->user_id.'")';
        }else{
            $sql_dev .= ' AND pl.site_id IN (SELECT site_id FROM sites WHERE company_id = "'.$user_data->company_id.'")';
        }
        if($user_data->user_role == 4){
            $sql_dev .= ' AND pl.site_id = "'.$user_data->site_id.'"';
        }
        if($user_data->user_role == 5){
            $sql_dev .= ' AND pl.plant_id = "'.$user_data->plant_id.'"';
        }
        if(isset($user_data->location_id) && $user_data->location_id !=''){
            $sql_dev .= ' AND ca.location_id = "'.$user_data->location_id.'"';
        }
        if(isset($user_data->department_id) && $user_data->department_id !=''){
            $sql_dev .= ' AND ca.department_id = "'.$user_data->department_id.'"';
        }

        $sql_dev .= ' AND ca.ans_option_note = "NotOk"';
        $sql_dev .= ' AND ca.module_id = "'.$module_id.'"';
        
        if(isset($user_data->interval_month) && $user_data->interval_month == 1)
        {
            $sql_dev .= ' AND DATE(ca.created_at) > DATE_SUB(CURDATE(), INTERVAL 1 MONTH)';
        }

        if(isset($user_data->fromdate) && $user_data->fromdate !='' && $user_data->todate !=''){

            $fromdate = date("Y-m-d",strtotime($user_data->fromdate));
            $todate = date("Y-m-d",strtotime($user_data->todate));

            $sql_dev .= ' AND DATE(ca.created_at) BETWEEN "'.$fromdate.'" AND "'.$todate.'"';
        }

        //$sql_dev .= ' GROUP BY `ca`.`audit_id` ORDER BY `ca`.`created_at` DESC';
        $sql_dev .= ' GROUP BY `ca`.`checksheet_id` ORDER BY `ca`.`checksheet_id` DESC';

        $res = $this->db->query($sql_dev);

        if ($res->num_rows() > 0)
        {
            $result = $res->result();
            return $result;
        }
        else
        {
            return false;
        }
    }

    public function getLocationWiseNcTrend($user_data)
    {
        //
        $module_id = $user_data->module_id;
        $company_id = $user_data->company_id;
        $site_id = $user_data->site_id;
        $user_role = $user_data->user_role;
        $plant_id = $user_data->plant_id;

        $role_check = "";
        if($user_role == 4){
            $role_check = " AND pt.site_id = '".$site_id."'";
        }else if($user_role == 5){
            $role_check = " AND pt.plant_id = '".$plant_id."'";
        }

        $department_filter = "";
        $location_filter = "";
        if(isset($user_data->department_id) && $user_data->department_id !=''){
            $department_filter = "yes";
        }
        if(isset($user_data->location_id) && $user_data->location_id !=''){
            $location_filter = "yes";
        }

        $user_department_locations = $this->getUserDepartmentLocation($user_data->user_id);
        $user_departments = $user_department_locations->department_id;
        $user_locations = $user_department_locations->location_id;

        $nc_trend_query = "SELECT la.location_name,count(ca.audit_id) as TotalNc FROM checksheet_audits ca JOIN locations la ON ca.location_id = la.location_id JOIN checksheets checks ON  checks.checksheet_id = ca.checksheet_id JOIN plants pt ON pt.plant_id = checks.plant_id WHERE 1=1 AND ca.ans_option_note = 'NotOk'";

        if($department_filter =='yes'){
            $nc_trend_query .=" AND ca.department_id = '".$user_data->department_id."'";
        }else{
            if($user_data->user_role == 6){
                $nc_trend_query .=" AND ca.department_id IN (".$user_departments.")";
            }
        }

        if($location_filter =='yes'){
            $nc_trend_query .=" AND ca.location_id = '".$user_data->location_id."'";
        }

        $nc_trend_query .=" AND ca.module_id=" .$module_id." ".$role_check." AND ca.deleted_at='0000-00-00 00:00:00' AND la.deleted_at='0000-00-00 00:00:00'";

        $datefilter = "";
        if($user_data->fromdate !='' && $user_data->todate !=''){
            $fromdate = date("Y-m-d",strtotime($user_data->fromdate));
            $todate = date("Y-m-d",strtotime($user_data->todate));
            $nc_trend_query .= " AND (DATE(ca.created_at) BETWEEN '".$fromdate."' AND '".$todate."')";
        }

        $nc_trend_query .=" GROUP BY ca.location_id";

        $nc_trend_res = $this->db->query($nc_trend_query);

        if ($nc_trend_res->num_rows() > 0) {
            return json_encode($nc_trend_res->result());
        } else {
            return false;
        }
    }

    public function getPlannedVsActualGraph($user_data)
    {
        $group_by = $user_data->group_by;
        $order_by = $user_data->order_by;
        
        $module_id = $user_data->module_id;
        $company_id = $user_data->company_id;
        $site_id = $user_data->site_id;
        $user_role = $user_data->user_role;
        $plant_id = $user_data->plant_id;

        $role_check = "";
        if($user_role == 4){
            $role_check = " AND site_id = '".$site_id."'";
        }else if($user_role == 5){
            $role_check = " AND checksheet_id IN (SELECT checksheet_id FROM checksheets WHERE plant_id = '".$plant_id."')";
        }

        $department_filter = "";
        $location_filter = "";
        if(isset($user_data->department_id) && $user_data->department_id !=''){
            $department_filter = "yes";
        }
        if(isset($user_data->location_id) && $user_data->location_id !=''){
            $location_filter = "yes";
        }

        $user_department_locations = $this->getUserDepartmentLocation($user_data->user_id);
        $user_departments = $user_department_locations->department_id;
        $user_locations = $user_department_locations->location_id;

        $nc_trend_query = "SELECT SUM(planned) as planned,SUM(actual) as actual,monthyear,location_name,fullname,checksheet_name FROM view_planned_vs_actual WHERE 1=1";

        if($department_filter =='yes'){
            $nc_trend_query .= " AND location_id IN (SELECT location_id FROM locations WHERE department_id = '".$user_data->department_id."')";
        }else{
            if($user_data->user_role == 6){
                $nc_trend_query .=" AND location_id IN (SELECT location_id FROM locations WHERE department_id IN (".$user_departments."))";
            }
        }

        if($location_filter == 'yes'){
            $nc_trend_query .=" AND location_id = '".$user_data->location_id."'";
        }

        $nc_trend_query .=" AND module_id=" .$module_id." ".$role_check."";
        
        if($group_by !=''){
            $nc_trend_query .=" GROUP BY ".$group_by." ORDER BY ".$order_by." ASC";
        }

        $nc_trend_res = $this->db->query($nc_trend_query);

        if ($nc_trend_res->num_rows() > 0) {
            return json_encode($nc_trend_res->result());
        } else {
            return false;
        }
    }

    public function getLocationWiseCheckSheetAuditChart($user_data)
    {
        $user_role = $user_data->user_role;
        $user_department_locations = $this->getUserDepartmentLocation($user_data->user_id);
        $user_departments = $user_department_locations->department_id;

        $query = 'SELECT location_id FROM locations WHERE 1=1';
        if($user_role == 4)
        {
            $query .= " AND department_id IN (SELECT department_id FROM departments WHERE plant_id IN (SELECT plant_id FROM plants WHERE site_id = $user_data->site_id ))
group by location_id";
        }

        if($user_role == 5)
        {
            $query .= " AND department_id IN (SELECT department_id FROM departments WHERE plant_id = $user_data->plant_id ) group by location_id";
        }

        if($user_role == 6)
        {
            $query .= " AND department_id IN ($user_departments) group by location_id";
        }


        if(isset($user_data->department_id) && $user_data->department_id !=''){
            $query .= " AND department_id = $user_data->department_id ";
        }

        if(isset($user_data->location_id) && $user_data->location_id !=''){
            $query .= " AND location_id = $user_data->location_id ";
        }

        if($user_data->fromdate !='' && $user_data->todate !=''){
            $fromdate = date("Y-m-d",strtotime($user_data->fromdate));
            $todate = date("Y-m-d",strtotime($user_data->todate));
            $query .= " AND (DATE(created_at) BETWEEN '".$fromdate."' AND '".$todate."')";
        }

        $locationIDs = $this->db->query($query)->result();  //echo $this->db->last_query();die;
        $color = array('rgb(255, 99, 132)','rgb(54, 162, 235)','rgb(255, 205, 86)','rgb(102, 0, 204)','rgb(153, 0, 153)','rgb(255, 0, 127)','rgb(204, 0, 0)','rgb(0, 102, 0)','rgb(51, 255, 255)');
        $i=0;
        foreach($locationIDs as $row)
        {
            $locationData = $this->Sitefunction->getIdWiseData("locations","location_id",$row->location_id);
            $location_name = $locationData->location_name;
            $locationCheetSheeetAuditCount = $this->db->query("SELECT count(*) as cnt FROM (SELECT * FROM checksheet_audits where location_id = $row->location_id group by checksheet_id) as x")->row();

            $location[] = $location_name;
            $counts[] = $locationCheetSheeetAuditCount->cnt;
            $bgColor[] = $color[$i];
            $i++;
        }
        $locationImp = implode(',', $location);
        $locationArr = explode(',', $locationImp);

        $cntImp = implode(',', $counts);
        $cntArr = explode(',', $cntImp);   

        $bgColorImp = implode('&&&', $bgColor);
        $bgColorArr = explode('&&&', $bgColorImp);       

        $data['labels'] = $locationArr;
        $data['datasets'] = array(array('label'=>'Checksheet Location Wise', 'data'=>$cntArr, 'backgroundColor'=>$bgColorArr));

        return json_encode($data); 

    }

    public function getUserWiseCheckSheetAuditChart($user_data)
    {
        $user_role = $user_data->user_role;
        $user_department_locations = $this->getUserDepartmentLocation($user_data->user_id);
        $user_departments = $user_department_locations->department_id;

        $query = 'SELECT user_id FROM checksheet_audits WHERE 1=1';
        if($user_role == 4)
        {
            $query .= " AND department_id IN (SELECT department_id FROM departments WHERE plant_id IN (SELECT plant_id FROM plants WHERE site_id = $user_data->site_id ))
group by user_id";
        }

        if($user_role == 5)
        {
            $query .= " AND department_id IN (SELECT department_id FROM departments WHERE plant_id = $user_data->plant_id ) group by user_id";
        }

        if($user_role == 6)
        {
            $query .= " AND department_id IN ($user_departments) group by user_id";
        }


        if(isset($user_data->department_id) && $user_data->department_id !=''){
            $query .= " AND department_id = $user_data->department_id ";
        }

        if(isset($user_data->location_id) && $user_data->location_id !=''){
            $query .= " AND location_id = $user_data->location_id ";
        }

        if($user_data->fromdate !='' && $user_data->todate !=''){
            $fromdate = date("Y-m-d",strtotime($user_data->fromdate));
            $todate = date("Y-m-d",strtotime($user_data->todate));
            $query .= " AND (DATE(created_at) BETWEEN '".$fromdate."' AND '".$todate."')";
        }


        $userIDs = $this->db->query($query)->result();  //echo $this->db->last_query();die;
        $color = array('rgb(255, 99, 132)','rgb(54, 162, 235)','rgb(255, 205, 86)','rgb(102, 0, 204)','rgb(153, 0, 153)','rgb(255, 0, 127)','rgb(204, 0, 0)','rgb(0, 102, 0)','rgb(51, 255, 255)');
        $i=0;
        foreach($userIDs as $row)
        {
            $userData = $this->CommonConnectionModel->getIdWiseData("users","user_id",$row->user_id);
            $user_name = $userData->firstname;
            $userCheetSheeetAuditCount = $this->db->query("SELECT count(*) as cnt FROM (SELECT * FROM checksheet_audits where user_id = $row->user_id group by checksheet_id) as x")->row();

            $user[] = $user_name;
            $counts[] = $userCheetSheeetAuditCount->cnt;
            $bgColor[] = $color[$i];
            $i++;
        }
        $userImp = implode(',', $user);
        $userArr = explode(',', $userImp);

        $cntImp = implode(',', $counts);
        $cntArr = explode(',', $cntImp);   

        $bgColorImp = implode('&&&', $bgColor);
        $bgColorArr = explode('&&&', $bgColorImp);       

        $data['labels'] = $userArr;
        $data['datasets'] = array(array('label'=>'Checksheet User Wise', 'data'=>$cntArr, 'backgroundColor'=>$bgColorArr));

        return json_encode($data); 

    }
}

?>