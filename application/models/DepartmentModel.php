<?php

Class DepartmentModel extends CI_Model
{
    protected $table_departments = 'departments';
    protected $table_user_department_locations = "user_department_locations";

    public function getDepartmentList($company_id)
    {
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];

        $this->db->select('dt.*,pl.plant_name');
        $this->db->from($this->table_departments." dt");
        $this->db->join("plants pl", 'dt.plant_id = pl.plant_id');
        $this->db->where("dt.deleted_at","0000-00-00 00:00:00");

        if($user_role == 4){
            $this->db->where("pl.site_id",$SITE_ID);
        }else if($user_role == 5){
            $this->db->where("dt.plant_id",$PLANT_ID);
        }else{
            $this->db->where("pl.site_id IN (SELECT site_id FROM sites WHERE company_id = '".$company_id."')");
        }

        $this->db->group_by("dt.department_id");
        $this->db->order_by("dt.created_at","DESC");

        $res = $this->db->get($this->table_departments);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }


    public function getAllDepartmentList($company_id)
    {
        $this->db->select('dt.*,pl.plant_name');
        $this->db->from($this->table_departments." dt");
        $this->db->join("plants pl", 'dt.plant_id = pl.plant_id');
        $this->db->where("dt.deleted_at","0000-00-00 00:00:00");
        // added #vipin@13092023
        $this->db->where("pl.deleted_at","0000-00-00 00:00:00");
        $this->db->where("pl.site_id IN (SELECT site_id FROM sites WHERE company_id = '".$company_id."')");    
        $this->db->group_by("dt.department_id");
        $this->db->order_by("dt.created_at","DESC");

        $res = $this->db->get($this->table_departments);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function getDepartmentListApi($user_data)
    {
        $res = $this->db->query("SELECT * from $this->table_departments where department_id IN (SELECT department_id from $this->table_user_department_locations where user_id = '".$user_data->user_id."') AND plant_id = '".$user_data->plant_id."' AND deleted_at = '0000-00-00 00:00:00' AND status = 0");
        
        //$res = $this->db->query("SELECT * from $this->table_departments where department_id IN (SELECT department_id from $this->table_user_department_locations where user_id = ".$user_data->user_id.") AND deleted_at = '0000-00-00 00:00:00'");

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

    public function departmentListChecksheetAjax($plant_id)
    {
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];

        $this->db->select('*');
        $this->db->where("plant_id",$plant_id);
        if($user_role == 6){
            $this->db->where("department_id IN (SELECT department_id FROM user_department_locations WHERE user_id = '".$user_id."')");
        }
        $this->db->where("department_id IN (SELECT department_id FROM locations)");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("status",0);
        $res = $this->db->get("departments");
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }

    public function departmentListPlantWise($plant_id)
    {
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];

        $this->db->select('*');
        $this->db->where("plant_id",$plant_id);
        if($user_role == 6){
            $this->db->where("department_id IN (SELECT department_id FROM user_department_locations WHERE user_id = '".$user_id."')");
        }
        
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("status",0);
        $res = $this->db->get("departments");
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }
    public function departmentListPlantWise_new($plantids = array())
    {
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        if(!empty($plantids) && count($plantids) > 0){
            $this->db->select('*');
            if(count($plantids) == 1){
                $this->db->where("plant_id",$plantids[0]);
            }else{
                $this->db->where_in("plant_id",$plantids);
            }
            if($user_role == 6){
                $this->db->where("department_id IN (SELECT department_id FROM user_department_locations WHERE user_id = '".$user_id."')");
            }
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $this->db->where("status",0);
            $res = $this->db->get("departments");
            // echo $this->db->last_query();exit();
            if ($res->num_rows() > 0)
            {
                return $res->result();
            }
            else
            {
                return array();
            }
        }
    }

    /* Digital twin new*/

    public function areasListDigitalTwinNew($arg){

        $this->db->select("dt.*,dt.department_id as area_id,dt.department_name as area_name,pt.plant_name,(SELECT GROUP_CONCAT(ls.location_id) FROM locations AS ls WHERE ls.department_id = dt.department_id AND deleted_at = '0000-00-00 00:00:00' AND location_status = 1) AS resource_id ");
        $this->db->from("departments dt");
        $this->db->join("plants pt","dt.plant_id = pt.plant_id");
        $this->db->where("pt.site_id IN (SELECT site_id FROM sites WHERE company_id = '".$arg['company_id']."')");
        $this->db->where("dt.deleted_at","0000-00-00 00:00:00");
        $this->db->where("pt.deleted_at","0000-00-00 00:00:00");
        if($arg['site_id'] && $arg['user_role'] == 5){
            $this->db->where("pt.site_id",$arg['site_id']);
        }
        if($arg['searchValue']){
            $this->db->having("(dt.department_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR dt.department_id LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR dt.area_modules LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR resource_id LIKE " . $this->sqlSearchLike($arg['searchValue']) . ")", null, false);
        }
        if($arg['is_limit']){
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }
        if($arg['area_id']){
            $this->db->where("dt.department_id",$arg['area_id']);
        }
        $this->db->order_by('dt.department_id','DESC');
        $res = $this->db->get();

        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();

        if($arg['is_total']){
            return count($result);
        }

        $data = $result;
        return $data;
    }

    /* end */



    private function sqlSearchLike($value)
    {
        return $this->db->escape('%' . (string) $value . '%');
    }

}

?>