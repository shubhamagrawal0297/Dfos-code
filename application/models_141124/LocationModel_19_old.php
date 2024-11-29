<?php

Class LocationModel extends CI_Model
{
    protected $table_locations = 'locations';
    protected $table_sublocations = "sublocations";
    protected $table_user_department_locations = "user_department_locations";

    public function getLocationList_03122020($company_id)
    {
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];

        $this->db->select('la.*,pl.plant_name,dpt.department_name');
        $this->db->from($this->table_locations." la");
        $this->db->join("departments dpt", 'la.department_id = dpt.department_id');
        $this->db->join("plants pl", 'dpt.plant_id = pl.plant_id');
        $this->db->where("la.deleted_at","0000-00-00 00:00:00");

        if($user_role == 4){
            $this->db->where("pl.site_id",$SITE_ID);
        }else if($user_role == 5){
            $this->db->where("dpt.plant_id",$PLANT_ID);
        }else if($user_role == 6){
            $this->db->where("la.location_id IN (SELECT location_id FROM user_department_locations WHERE user_id = '".$user_id."')");
        }else{
            $this->db->where("pl.site_id IN (SELECT site_id FROM sites WHERE company_id = '".$company_id."')");
        }

        $this->db->group_by("la.location_id");

        $res = $this->db->get($this->table_locations);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function getLocationList($company_id){
        $this->db->select('la.*,pl.plant_name,dpt.department_name');
        $this->db->from($this->table_locations." la");
        $this->db->join("departments dpt", 'la.department_id = dpt.department_id','left');
        $this->db->join("plants pl", 'dpt.plant_id = pl.plant_id','left');
        $this->db->where("la.deleted_at","0000-00-00 00:00:00");
        $this->db->where("la.company_id",$company_id);
        $this->db->group_by("la.location_id");
        $this->db->order_by("la.created_at","DESC");
        $res = $this->db->get($this->table_locations);
        if ($res->num_rows() > 0){
            return $res->result();
        }else
        {
            return false;
        }
    }
    public function getLocationListfilter($company_id){
        $this->db->select('la.*,pl.plant_name,dpt.department_name');
        $this->db->from($this->table_locations." la");
        $this->db->join("departments dpt", 'la.department_id = dpt.department_id','left');
        $this->db->join("plants pl", 'dpt.plant_id = pl.plant_id','left');
        $this->db->where("la.deleted_at","0000-00-00 00:00:00");
        $this->db->where("la.company_id",$company_id);
        $this->db->group_by("la.location_id");
        $this->db->order_by("la.location_id","DESC");
        $this->db->limit(5);
        $res = $this->db->get($this->table_locations);
        if ($res->num_rows() > 0){
            return $res->result();
        }else
        {
            return false;
        }
    }
    
    public function getLocationListApi($array_arg){
        $query = "SELECT * from $this->table_locations where deleted_at = '0000-00-00 00:00:00' AND company_id = '".$array_arg['company_id']."' AND location_status = 1";
        $res = $this->db->query($query);
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function getLocationListApi_10122020($array_arg)
    {
        //OLd
        /*
        $query = "SELECT * from $this->table_locations where location_id IN (SELECT location_id from $this->table_user_department_locations where department_id = ".$array_arg['department_id']." AND user_id = '".$array_arg['user_id']."' AND deleted_at = '0000-00-00 00:00:00') AND deleted_at = '0000-00-00 00:00:00'";

        if(isset($array_arg['module_id']) && $array_arg['module_id']){
            $query .=" AND global_tag_id IN (SELECT global_tag_id from global_tags where FIND_IN_SET('".$array_arg['module_id']."', module_id) AND global_tag_type = 'resource' AND deleted_at = '0000-00-00 00:00:00')";
        }

        $res = $this->db->query($query);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }*/
        /*$module_id = $array_arg['module_id'];
        $qry = $this->db->query("SELECT  REPLACE( GROUP_CONCAT(global_tag_id), ',', '|') as global_tag_id, REPLACE( GROUP_CONCAT(global_tag_id), ',', '|') as new FROM `global_tags` WHERE FIND_IN_SET($module_id, `module_id`) and global_tag_type = 'resource' AND `company_id` = ".$array_arg['company_id']." AND deleted_at = '0000-00-00 00:00:00' ");
        
        if ($qry->num_rows() > 0)
        {
            $tags = $qry->row();

            $res = $this->db->query('SELECT * FROM `locations` WHERE location_id IN (SELECT location_id from '.$this->table_user_department_locations.' where department_id = '.$array_arg["department_id"].' AND user_id = '.$array_arg["user_id"].' AND deleted_at = "0000-00-00 00:00:00" AND CONCAT(",", `global_tag_id`, ",") REGEXP ",('.$tags->global_tag_id.')," )');

            //echo $this->db->last_query();
            if ($res->num_rows() > 0)
            {
                return $res->result();
            }
            else
            {
                return false;
            }
        }
        else
        {
            return false;
        }*/

        $module_id = $array_arg['module_id'];
        
        $query = "SELECT * from $this->table_locations where location_id IN (SELECT location_id from $this->table_user_department_locations where department_id = ".$array_arg['department_id']." AND user_id = '".$array_arg['user_id']."' AND deleted_at = '0000-00-00 00:00:00') AND deleted_at = '0000-00-00 00:00:00' AND FIND_IN_SET('".$module_id."', resource_modules)";

        $res = $this->db->query($query);
                
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function getLocationsFromDepartment($department_id)
    {
        $this->db->where_in('department_id', $department_id);//array as department_id
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get($this->table_locations);

        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }   
    }
    

    public function getSubLocation($location_id)
    {
        $this->db->where("location_id",$location_id);
        $res = $this->db->get($this->table_sublocations);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }  
    }

    public function getLocationIdWiseData($location_id)
    {
        $this->db->select('la.*,pl.plant_id,pl.site_id');
        $this->db->from($this->table_locations." la");
        $this->db->join("departments dpt", 'la.department_id = dpt.department_id');
        $this->db->join("plants pl", 'dpt.plant_id = pl.plant_id');
        $this->db->where("la.deleted_at","0000-00-00 00:00:00");
        $this->db->where("la.location_id",$location_id);
        $res = $this->db->get($this->table_locations);
        
        if ($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return false;
        }
    }

    public function getDepartmentAdminLocations($user_id)
    {
        $res = $this->db->query("SELECT * from $this->table_locations where location_id IN (SELECT location_id from $this->table_user_department_locations where user_id = '".$user_id."' AND deleted_at = '0000-00-00 00:00:00') AND deleted_at = '0000-00-00 00:00:00'");
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function getLocationListTagsTypeWise($department_id)
    {
        $module_type = $this->session->userdata("is_user_logged_in")['module_type'];
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $company_id = $this->session->userdata('company_data')['company_id'];
        
        if(is_array($department_id) && $department_id){
            $department_id = implode(',', $department_id);
        }
        
        /*$res = $this->db->query("SELECT * from $this->table_locations where department_id IN ('".$department_id."') AND global_tag_id IN (SELECT global_tag_id from global_tags where FIND_IN_SET('".$module_id."', module_id) AND global_tag_type = 'resource' AND deleted_at = '0000-00-00 00:00:00') AND deleted_at = '0000-00-00 00:00:00'");
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }

        */

        //New Query
        /*$qry = $this->db->query("SELECT  REPLACE( GROUP_CONCAT(global_tag_id), ',', '|') as global_tag_id, REPLACE( GROUP_CONCAT(global_tag_id), ',', '|') as new FROM `global_tags` WHERE FIND_IN_SET($module_id, `module_id`) and global_tag_type = 'resource' AND `company_id` = ".$company_id." AND deleted_at = '0000-00-00 00:00:00' ");
        
        if ($qry->num_rows() > 0)
        {
            $tags = $qry->row();

            $res = $this->db->query('SELECT * FROM `locations` WHERE CONCAT(",", `global_tag_id`, ",") REGEXP ",('.$tags->global_tag_id.')," AND department_id IN ("'.$department_id.'")');

            //echo $this->db->last_query();
            if ($res->num_rows() > 0)
            {
                return $res->result();
            }
            else
            {
                return false;
            }
        }
        else
        {
            return false;
        }*/

        $res = $this->db->query("SELECT * from $this->table_locations where department_id IN ('".$department_id."') AND FIND_IN_SET('".$module_id."', resource_modules) AND deleted_at = '0000-00-00 00:00:00'");
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function getLocationListdepartmentWise($department_id)
     {
        $module_type = $this->session->userdata("is_user_logged_in")['module_type'];
        
        $res = $this->db->query("SELECT * from $this->table_locations where department_id = '".$department_id."'  AND deleted_at = '0000-00-00 00:00:00'");
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
     }

     public function getLocationTaglist($ids){

        if($ids){
            $ids = implode(',',array_filter(explode(',',$ids)));
        }
        
        $res = $this->db->query("SELECT group_concat(global_tag_name) as global_tag_name FROM global_tags where global_tag_id IN (".$ids.")");
        
        if($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return "";
        }
    }
    
    public function getSelectedlocation($ids){

        $res = $this->db->query("SELECT group_concat(location_name) as location_name FROM locations where location_id IN (".$ids.")");
        
        if($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return "";
        }
    }

    public function getResourceListCompanyWise($array_arg){
        $this->db->where('company_id', $array_arg['company_id']);
        $this->db->where('location_status', 1);
        if($array_arg['module_id']){
            $this->db->where("location_id IN (SELECT location_id FROM machine_maps WHERE module_id = '".$array_arg['module_id']."')");
        }
        if($array_arg['iot_enable']){
            $this->db->where("(batch_compatible = '1' || compatibility_status = '1')");
        }
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get($this->table_locations);
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    public function getResourcesName($ids){
        $res = $this->db->query("SELECT group_concat(location_name) as name FROM locations where location_id IN (".$ids.")");
        if($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }

    public function getmapmoduleAllData($module_id)
    {   
        $query = "select machine_maps.location_id, locations.location_name,  substring_index(substring_index( machine_maps.module_id,  ',', n), ',', -1 ) as module_id from machine_maps join
           ank_numbers on char_length(machine_maps.module_id) - char_length(replace( machine_maps.module_id, ',', '')) >= n - 1 
          JOIN locations ON machine_maps.location_id = substring_index( substring_index( locations.location_id, ',', n), ',', -1 )
         where substring_index( substring_index( machine_maps.module_id,  ',', n), ',', -1 ) = '".$module_id."' group by locations.location_id";
         // echo $query;exit();
        $res = $this->db->query($query);
        
        if ($res->num_rows() > 0)
        {
             return $res->result();
        }
        else
        {
            return "";
        }
    }

    public function getMachineAssignedModules($machine_id){
        $this->db->select("*,GROUP_CONCAT(module_id) as module_assigned");
        $this->db->where("location_id",$machine_id);
        $query = $this->db->get("machine_maps");
        if($query->num_rows() > 0){
            return $query->row();
        }
    }

    /* Digital twin machines : kiran : 19-09-2022*/

    public function machinesListDigitalTwinNew($arg){

        $qrcodepath = site_url().QR_CODE_PATH."resources/";

        $this->db->select("*,location_id as machine_id,location_name as machine_name,CASE WHEN resource_qrcode !='' THEN CONCAT('".$qrcodepath."',resource_qrcode) ELSE '' END as resource_qrcode_url");
        $this->db->where("company_id",$arg['company_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        if($arg['searchValue']){
            $this->db->having("(location_name LIKE '%".$arg['searchValue']."%' OR location_id LIKE '%".$arg['searchValue']."%')");
        }
        if($arg['is_limit']){
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }
        if($arg['machine_id']){
            $this->db->where("location_id",$arg['machine_id']);
        }
        $this->db->order_by('location_id','DESC');
        $res = $this->db->get('locations');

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
}

?>