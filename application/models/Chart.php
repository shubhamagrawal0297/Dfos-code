<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
class Chart extends CI_Model {
    protected $table_checksheet_audits = 'checksheet_audits';
    protected $table_checksheet_approvers = 'checksheet_approvers';
    protected $table_users = "users";
    protected $table_view_planned_CS = "view_planned_CS";
    protected $table_view_actual_CS = "view_actual_CS";
    protected $table_view_planned_vs_actual = "view_planned_vs_actual";
	protected $table_view_ncclosedvsobservation="view_ncclosedvsobservation";
	protected $table_view_LocationToCompany="view_LocationToCompany";
    public function __destruct() {
        $this->db->close();
    }
    //////get month year from checksheet audit.
    public function getMonthYearData($company_id = "") {
        $sql = 'select distinct DATE_FORMAT(db_date,"%m-%Y") month_year from calendar_1750 where id between 20190101 and 20251231;';
        $sql = $this->db->query($sql);
        if ($sql->num_rows() > 0) {
            return $sql->result();
        } else {
            return false;
        }
    }
    //get Year
    //////get month year from checksheet audit.
    public function getYearData() {
        $sql = 'select distinct DATE_FORMAT(db_date,"%Y") month_year from calendar_1750 where id between 20190101 and 20251231;';
        $sql = $this->db->query($sql);
        if ($sql->num_rows() > 0) {
            return $sql->result();
        } else {
            return false;
        }
    }
    ///tabs counts//////
    public function observation($user_data) ///company id
    {
        ///section autid adherence= (total scheduled audit done/scheduled audit)*100;
        $module_id = $this->session->userdata("is_user_logged_in") ['module_id'];
        $company_id = $this->session->userdata("company_data") ['company_id'];
        $site_id = $user_data->site_id;
        $sql = "select
(select count(qa.question_id) from questions qa 
join checksheets checks on qa.checksheet_id = checks.checksheet_id 
join plants pt ON pt.plant_id = checks.plant_id JOIN sites st ON st.site_id = pt.site_id
where checks.module_id=" . $module_id . " and st.company_id=" . $company_id . " and qa.deleted_at='0000-00-00 00:00:00' 
and checks.deleted_at='0000-00-00 00:00:00') total_checkpoints,

(select count(ca.audit_unique_id) from checksheet_audits ca 
join checksheets checks on ca.checksheet_id = checks.checksheet_id
join checksheet_department_locations cdl on checks.checksheet_id=cdl.checksheet_id
join view_LocationToCompany vlc on  cdl.location_id=vlc.location_id
where checks.module_id=" . $module_id . " and vlc.company_id=" . $company_id . " and ca.deleted_at='0000-00-00 00:00:00' 
and checks.deleted_at='0000-00-00 00:00:00') total_observation, 

(select count(ca.audit_unique_id) from checksheet_audits ca 
join checksheets checks on ca.checksheet_id = checks.checksheet_id 
join view_LocationToCompany vlc on  ca.location_id=vlc.location_id
where ca.ans_option_note='NotOk' and checks.module_id=" . $module_id . " and vlc.company_id=" . $company_id . " and ca.deleted_at='0000-00-00 00:00:00' 
and checks.deleted_at='0000-00-00 00:00:00') total_deviation,

(select count(ca.audit_unique_id) from checksheet_audits ca 
join checksheets checks on ca.checksheet_id = checks.checksheet_id 
join checksheet_department_locations cdl on checks.checksheet_id=cdl.checksheet_id
join view_LocationToCompany vlc on  cdl.location_id=vlc.location_id
where ca.ans_option_note='NotOk' and ca.task_status=2 and checks.module_id=" . $module_id . " and vlc.company_id=" . $company_id . " and ca.deleted_at='0000-00-00 00:00:00' 
and checks.deleted_at='0000-00-00 00:00:00') nc_closed,

(select count(ca.audit_unique_id) from checksheet_audits ca 
join checksheets checks on ca.checksheet_id = checks.checksheet_id 
join checksheet_department_locations cdl on checks.checksheet_id=cdl.checksheet_id
join view_LocationToCompany vlc on  cdl.location_id=vlc.location_id
where ca.ans_option_note='NotOk' and (ca.task_status=0 OR ca.task_status = 1) and checks.module_id=" . $module_id . " and vlc.company_id=" . $company_id . " and ca.deleted_at='0000-00-00 00:00:00' 
and checks.deleted_at='0000-00-00 00:00:00') nc_pending,

(select count(ca.audit_unique_id) from checksheet_audits ca 
join checksheets checks on ca.checksheet_id = checks.checksheet_id 
join checksheet_department_locations cdl on checks.checksheet_id=cdl.checksheet_id
join view_LocationToCompany vlc on  cdl.location_id=vlc.location_id
where ca.ans_option_note='NotOk' and (ca.task_status=0 OR ca.task_status = 1) and datediff(curdate(),date(ca.created_at))>15 and checks.module_id=" . $module_id . " and vlc.company_id=" . $company_id . " and ca.deleted_at='0000-00-00 00:00:00' 
and checks.deleted_at='0000-00-00 00:00:00') nc_pending_gt_15,

(select count(ca.audit_unique_id) from checksheet_audits ca 
join checksheets checks on ca.checksheet_id = checks.checksheet_id
join questions qa on ca.checksheet_id = qa.checksheet_id 
join checksheet_department_locations cdl on checks.checksheet_id=cdl.checksheet_id
join view_LocationToCompany vlc on  cdl.location_id=vlc.location_id
where ca.ans_option_note='NotOk' and checks.module_id=".$module_id." and vlc.company_id=".$company_id . " and ca.deleted_at='0000-00-00 00:00:00' 
and checks.deleted_at='0000-00-00 00:00:00' and qa.is_critical_point_mapping=1) total_critical_deviation,

(select count(ca.audit_unique_id) from checksheet_audits ca 
join checksheets checks on ca.checksheet_id = checks.checksheet_id
join questions qa on ca.checksheet_id = qa.checksheet_id 
join checksheet_department_locations cdl on checks.checksheet_id=cdl.checksheet_id
join view_LocationToCompany vlc on  cdl.location_id=vlc.location_id
where ca.ans_option_note='NotOk' and ca.task_status=2 and checks.module_id=".$module_id." and vlc.company_id=".$company_id." and ca.deleted_at='0000-00-00 00:00:00' 
and checks.deleted_at='0000-00-00 00:00:00' and qa.is_critical_point_mapping=1) critical_nc_closed,

(select count(ca.audit_unique_id) from checksheet_audits ca 
join checksheets checks on ca.checksheet_id = checks.checksheet_id
join checksheet_department_locations cdl on checks.checksheet_id=cdl.checksheet_id
join view_LocationToCompany vlc on  cdl.location_id=vlc.location_id
join questions qa on ca.checksheet_id = qa.checksheet_id 
where ca.ans_option_note='NotOk' and ca.task_status=0 and checks.module_id=".$module_id." and vlc.company_id=".$company_id." and ca.deleted_at='0000-00-00 00:00:00' 
and checks.deleted_at='0000-00-00 00:00:00' and qa.is_critical_point_mapping=1) critical_nc_pending,

(select count(ca.audit_unique_id) from checksheet_audits ca 
join checksheets checks on ca.checksheet_id = checks.checksheet_id
join questions qa on ca.checksheet_id = qa.checksheet_id 
join checksheet_department_locations cdl on checks.checksheet_id=cdl.checksheet_id
join view_LocationToCompany vlc on  cdl.location_id=vlc.location_id
where ca.ans_option_note='NotOk' and ca.task_status=0 and datediff(curdate(),date(ca.created_at))>15 and checks.module_id=1 
and vlc.company_id=".$company_id." and ca.deleted_at='0000-00-00 00:00:00' and checks.deleted_at='0000-00-00 00:00:00' 
and qa.is_critical_point_mapping=1) critical_nc_pending_gt_15,

(select  if(sum(planned)=0,0,round((sum(actual)/sum(planned))*100,2)) from view_planned_vs_actual ca where ca.module_id=1 
and ca.company_id=".$company_id." ) adherence;";
        $sql = $this->db->query($sql);
        if ($sql->num_rows() > 0) {
            return $sql->result();
        } else {
            return false;
        }
    }
	
	///graph0 observation vs. closed
//    public function getobservationvsClosed($company_id,$module_id,$location,$monthyear) {
//         
//	   $sql="SELECT 
//       name,
//       SUM(A) ncclosed,
//       SUM(B) ncobservation
//       FROM 
//       (
//       select CAST(DATE_FORMAT(ca.created_at, '%MMM') AS CHAR(3)) as name, 
//              CASE WHEN ca.task_status = 2 THEN 1 ELSE 0 END A,
//              CASE WHEN ca.task_status = 1 OR ca.task_status = 2 OR ca.task_status = 0 THEN 1 ELSE 0 END B
//       from  checksheet_audits ca 
//       join checksheets checks on ca.checksheet_id = checks.checksheet_id 
//	   where checks.module_id='".$module_id"' and checks.company_id='".$company_id"' and ca.deleted_at='0000-00-00 00:00:00' 
//	   and checks.deleted_at='0000-00-00 00:00:00' and year(ca.created_at)='".$monthyear"' and ca.location_id='".$location."'
//	   ) t
//	   GROUP BY name";
//       $sql = $this->db->query($sql);
//        if ($sql->num_rows() > 0) {
//            return $sql->result();
//        } else {
//            return false;
//        }
//		
//    }
	
	
    ////planned vs. actual single functoin....
    public function getPlannedvsActual($tablename,$fields, $f1, $v1, $f2, $v2, $f3, $v3, $f4, $v4, $gpby, $orderby, $orderbytype) {
		$tablename="table_".$tablename;
        $this->db->select($fields);
        if ($f1 != "" && $v1 != "") $this->db->where($f1, $v1);
        if ($f2 != "" && $v2 != "") $this->db->where($f2, $v2);
        if ($f3 != "" && $v3 != "") $this->db->where($f3, $v3);
        if ($f4 != "" && $v4 != "") $this->db->where($f4, $v4);
        $this->db->group_by($gpby);
        if ($orderby != '' && $orderbytype != '') $this->db->order_by($orderby, $orderbytype);
        $res = $this->db->get($this->$tablename);
        return $res;
    }
    ////////popup table on clicking on tabs
    public function popupListDashboard($user_data) {
        $user_avatar = site_url() . IMAGES_UPLOAD_DISPLAY_PATH . "profile_pic/";
        $user_avatar_default = site_url() . "user_avatar_default.png";
        $module_id = $this->session->userdata("is_user_logged_in") ['module_id'];
        $tab_id = $user_data->tab_id;
        $this->db->select('check.checksheet_name,ca.*,ur.firstname,ur.lastname,(CASE WHEN ca.approve_status = 0 THEN "Pending" WHEN ca.approve_status = 1 THEN "Approved" ELSE "Rejected" END)  as approve_status,ca.checksheet_id,ifnull(CONCAT(apr.firstname," ",apr.lastname),"") as approved_by,(CASE WHEN ca.task_status = 0 THEN "Pending" WHEN ca.task_status = 1 THEN "Submitted" ELSE "Completed" END)  as task_status,ifnull(CONCAT(trs.firstname," ",trs.lastname),"") as task_responsibility_id,ifnull(vlc.department_name,"") as department_name,ifnull(vlc.location_name,"") as location_name')
		->from($this->table_checksheet_audits . " ca")
		->join("checksheets check", 'ca.checksheet_id = check.checksheet_id')
		->join("users apr", 'ca.approver_id = apr.user_id', 'LEFT')
		->join("users trs", 'ca.task_responsibility_id = trs.user_id', 'LEFT')
		->join("users ur", 'ur.user_id = ca.user_id')
		->join("view_LocationToCompany vlc", 'ca.location_id = vlc.location_id');
        //->join("questions qa", 'qa.checksheet_id = check.checksheet_id');
        /*if($user_data->user_role == 4){ // Site Admin
            $this->db->where('ca.user_id IN (SELECT user_id FROM  '.$this->table_users.' WHERE site_id = '.$user_data->site_id.')', NULL, FALSE);
        }else if($user_data->user_role == 5){ // Plant Admin
            $this->db->where('ca.user_id IN (SELECT user_id FROM  '.$this->table_users.' WHERE site_id = '.$user_data->site_id.' AND plant_id = '.$user_data->plant_id.')', NULL, FALSE);
        }else if($user_data->user_role == 6){ // Plant Admin
            $this->db->where('ca.department_id IN (SELECT department_id FROM user_department_locations WHERE user_id = '.$user_data->user_id.')', NULL, FALSE);
        }*/
        if ($tab_id == 1 || $tab_id == 2 || $tab_id == 3 || $tab_id == 4 || $tab_id = 5 || $tab_id == 6) ////total observation
        {
            $this->db->where("ca.ans_option_note", "NotOk");
        }
        if ($tab_id == 2 || $tab_id == 4) ////pending observation
        {
            $this->db->where("ca.approve_status", 0);
        }
        /*if($tab_id==3 || $tab_id==4 )////critical observation && ////pending critical observation
        {
        $this->db->where("qa.is_critical_point_mapping",1);
        }*/
        $this->db->where("vlc.company_id", $user_data->company_id);
        $this->db->where("ca.module_id", $module_id);
        $this->db->group_by("ca.audit_id");
        $this->db->order_by("ca.created_at", "DESC");
        $res = $this->db->get($this->table_checksheet_audits);
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }
    ////////end of popup table on clicking on tabs
    
} //end of class...

?>