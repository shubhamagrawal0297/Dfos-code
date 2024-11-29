<?php

Class TableFilterModel extends CI_Model
{
    public function areaDropdown()
    {
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $site_id = $this->session->userdata("is_user_logged_in")['SITE_ID'];
        $company_id = $this->session->userdata('company_data')['company_id'];

        $this->db->select('d.department_id,d.department_name');
        $this->db->from("departments d");
        $this->db->join("plants pl", 'd.plant_id = pl.plant_id');
        $this->db->where('d.deleted_at','0000-00-00 00:00:00');
        if($user_role == 4){
            $this->db->where("pl.site_id",$site_id);
        }else if($user_role == 5){
            $this->db->where("d.plant_id",$plant_id);
        }else if($user_role == 6){
            $this->db->where("d.department_id IN (SELECT department_id FROM user_department_locations WHERE user_id = '".$user_id."')");
        }else{
            $this->db->where("pl.site_id IN (SELECT site_id FROM sites WHERE company_id = '".$company_id."')");
        }
        $this->db->group_by("d.department_id");
        $res = $this->db->get("departments");
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function resourceDropdown()
    {
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $module_type = $this->session->userdata("is_user_logged_in")['module_type'];
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $site_id = $this->session->userdata("is_user_logged_in")['SITE_ID'];
        $company_id = $this->session->userdata('company_data')['company_id'];

        $this->db->select('l.location_id,l.location_name');
        $this->db->from("locations l");
        $this->db->join("departments dpt", 'l.department_id = dpt.department_id');
        $this->db->join("plants pl", 'dpt.plant_id = pl.plant_id');
        $this->db->where('l.deleted_at','0000-00-00 00:00:00');

        if($user_role == 4){
            $this->db->where("pl.site_id",$site_id);
        }else if($user_role == 5){
            $this->db->where("dpt.plant_id",$plant_id);
        }else if($user_role == 6){
            $this->db->where("l.department_id IN (SELECT department_id FROM user_department_locations WHERE user_id = '".$user_id."')");
        }else{
            $this->db->where("pl.site_id IN (SELECT site_id FROM sites WHERE company_id = '".$company_id."')");
        }

        if($module_type !='general_module'){
            $this->db->where("FIND_IN_SET('".$module_id."',l.resource_modules) !=", 0);
        }

        $this->db->group_by("l.location_id");
        $res = $this->db->get("locations");
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function checksheetDropdown()
    {
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $site_id = $this->session->userdata("is_user_logged_in")['SITE_ID'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $company_id = $this->session->userdata('company_data')['company_id'];

        $this->db->select('check.checksheet_id,check.checksheet_name');
        $this->db->from("checksheets check");
        $this->db->join("plants pt", 'check.plant_id = pt.plant_id');
        $this->db->join("sites st", 'pt.site_id = st.site_id');

        if($user_role == 4){
            $this->db->where("pt.site_id",$site_id);
        }else if($user_role == 5){
            $this->db->where("check.plant_id",$plant_id);
        }else if($user_role == 6){
            $this->db->where("check.checksheet_id IN (SELECT checksheet_id FROM checksheet_department_locations WHERE department_id IN (SELECT department_id FROM user_department_locations where user_id = '".$user_id."'))");
        }else{
            $this->db->where("st.company_id",$company_id);
        }

        $this->db->where("check.module_id",$module_id);
        $this->db->where("check.deleted_at",'0000-00-00 00:00:00');
        $this->db->group_by("check.checksheet_id");

        $res = $this->db->get("checksheets");
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function getUserListDropdownFilter()
    {
        
        $company_id = $this->session->userdata("company_data")['company_id'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $site_id = $this->session->userdata("is_user_logged_in")['SITE_ID'];
        
        if($user_role == 2 || $user_role == 4){
            $this->db->where("company_id",$company_id);
        }else if($user_role == 5){
            $this->db->where("plant_id",$plant_id);
        }else if($user_role == 6 || $user_role == 3){
            $this->load->model("DashboardModel");
            $user_department_locations = $this->DashboardModel->getUserDepartmentLocation($user_id);
            $user_departments = $user_department_locations->department_id;
            $user_locations = $user_department_locations->location_id;
            $this->db->where("user_id IN (SELECT user_id FROM user_department_locations WHERE location_id IN (".$user_locations."))");
        }
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("user_status",0);
        $this->db->where("(user_role = 3 OR user_role = 5 OR user_role = 6)");
        $res = $this->db->get("users");
        
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }

    public function recordsChecksheetDropdown()
    {
        $plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];

        $res = $this->db->query("SELECT * from records_checksheet where plant_id = ".$plant_id." AND module_id = ".$module_id." AND deleted_at = '0000-00-00 00:00:00'");
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }
}

?>