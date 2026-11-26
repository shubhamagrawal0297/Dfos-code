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

        if($ids && is_string($ids)){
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

    // public function machinesListDigitalTwinNew($arg){

    //     $qrcodepath = site_url().QR_CODE_PATH."resources/";

    //     $this->db->select("*,resource_address as machine_address,location_id as machine_id,location_name as machine_name,CASE WHEN resource_qrcode !='' THEN CONCAT('".$qrcodepath."',resource_qrcode) ELSE '' END as resource_qrcode_url");
    //     $this->db->where("company_id",$arg['company_id']);
    //     $this->db->where("deleted_at","0000-00-00 00:00:00");
    //     if($arg['searchValue']){
    //         $this->db->having("(location_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR location_id LIKE " . $this->sqlSearchLike($arg['searchValue']) . ")");
    //     }
    //     if($arg['is_limit']){
    //         $this->db->limit($arg['rowperpage'], $arg['start']);
    //     }
    //     if($arg['machine_id']){
    //         $this->db->where("location_id",$arg['machine_id']);
    //     }
    //     if($arg['site_id'] && $arg['user_role'] == 5){
    //         $this->db->where("( department_id IN (SELECT department_id FROM departments WHERE plant_id IN (SELECT plant_id FROM plants WHERE site_id = '".$arg['site_id']."' ) ) OR department_id = 0 ) ");
    //     }
    //     $this->db->order_by('location_id','DESC');
    //     $res = $this->db->get('locations');

    //     if (!$res->num_rows() > 0){
    //         return $arg['is_total'] ? 0 : array();
    //     }
    //     $result = $res->result();

    //     if($arg['is_total']){
    //         return count($result);
    //     }

    //     $data = $result;
    //     return $data;
    // }

    // get assigned modules without using joins
    // public function machinesListDigitalTwinNew($arg){

    //     $qrcodepath = site_url().QR_CODE_PATH."resources/";

    //     $this->db->select("*,resource_address as machine_address,location_id as machine_id,location_name as machine_name,CASE WHEN resource_qrcode !='' THEN CONCAT('".$qrcodepath."',resource_qrcode) ELSE '' END as resource_qrcode_url");
    //     $this->db->from("locations");
    //     $this->db->where("company_id",$arg['company_id']);
    //     $this->db->where("locations.deleted_at","0000-00-00 00:00:00");
    //     if($arg['searchValue']){
    //         $this->db->having("(location_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR location_id LIKE " . $this->sqlSearchLike($arg['searchValue']) . ")");
    //     }
    //     if($arg['is_limit']){
    //         $this->db->limit($arg['rowperpage'], $arg['start']);
    //     }
    //     if($arg['machine_id']){
    //         $this->db->where("locations.location_id",$arg['machine_id']);
    //     }
    //     if($arg['site_id'] && $arg['user_role'] == 5){
    //         $this->db->where("( department_id IN (SELECT department_id FROM departments WHERE plant_id IN (SELECT plant_id FROM plants WHERE site_id = '".$arg['site_id']."' ) ) OR department_id = 0 ) ");
    //     }
    //     $this->db->order_by('locations.location_id','DESC');
    //     $res = $this->db->get();

    //     if (!$res->num_rows() > 0){
    //         return $arg['is_total'] ? 0 : array();
    //     }
    //     $result = $res->result();

    //     // Fetch assigned modules for each location
    //     foreach ($result as $key => $location) {
    //         $assigned_modules = $this->getMachineAssignedModules($location->location_id);
    //         $result[$key]->module_assigned = $assigned_modules ? $assigned_modules->module_assigned : '';

    //         // Fetch module names for the assigned modules
    //         $module_ids = explode(",", $result[$key]->module_assigned);
    //         $module_names = array();
    //         foreach ($module_ids as $module_id) {
    //             $module_name = $this->getModuleName($module_id);
    //             if ($module_name) {
    //                 $module_names[] = $module_name;
    //             }
    //         }
    //         $result[$key]->assigned_module_names = implode(", ", $module_names);
    //     }

    //     if($arg['is_total']){
    //         return count($result);
    //     }

    //     $data = $result;
    //     return $data;
    // }

    // get assigned modules using joins
    public function machinesListDigitalTwinNew($arg){
        $qrcodepath = site_url().QR_CODE_PATH."resources/";
    
        $this->db->select("locations.*, locations.location_id as machine_id,
                            CASE WHEN locations.resource_qrcode != '' THEN CONCAT('".$qrcodepath."', locations.resource_qrcode) ELSE '' END as resource_qrcode_url,
                            GROUP_CONCAT(DISTINCT machine_maps.module_id) as module_assigned,
                            GROUP_CONCAT(DISTINCT modules.module_name) as assigned_module_names");
        $this->db->from("locations");
        $this->db->join("machine_maps", "locations.location_id = machine_maps.location_id", "left");
        $this->db->join("modules", "FIND_IN_SET(modules.module_id, machine_maps.module_id)", "left");
        $this->db->where("locations.company_id", $arg['company_id']);
        // $this->db->where("locations.location_id IN(SELECT l.location_id FROM locations AS l JOIN users AS u ON FIND_IN_SET(locations.location_id, u.user_resources) WHERE u.user_id = ".$arg['user_id'].")");
        // $this->db->where("locations.user_id", $arg['user_id']);  //@preamshankar@13062024 - To verify machines based on user
        $this->db->where("locations.deleted_at", "0000-00-00 00:00:00");
        //echo $this->db->last_query();//exit();
         if($arg['searchValue']){
            // @pravesh @13052024 @Module name search
            $this->db->having("(locations.location_id LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR locations.location_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR assigned_module_names LIKE " . $this->sqlSearchLike($arg['searchValue']) . ")", null, false);
            //old code
            //$this->db->having("(locations.location_name LIKE '%".$arg['git']."%' OR locations.location_id LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR assigned_module_names LIKE " . $this->sqlSearchLike($arg['searchValue']) . ")");
        }

        #@Nilesh@12112025# module filter apply to machine list 
        if($arg['module'] && !empty($arg['module'])){
            // $this->db->where_in("machine_maps.module_id",array_filter($arg['module']));
            $module_ids = array_filter($arg['module']);
            $module_list = implode(',', $module_ids);
            $where_clause = "locations.location_id IN (SELECT location_id FROM machine_maps WHERE module_id IN({$module_list}))";
            $this->db->where($where_clause);
        }
        // end

        if($arg['is_limit']){
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }
        if($arg['machine_id']){
            $this->db->where("locations.location_id", $arg['machine_id']);
        }
        if($arg['site_id'] && $arg['user_role'] == 5){
            $this->db->where("( locations.department_id IN (SELECT department_id FROM departments WHERE departments.plant_id IN (SELECT plant_id FROM plants WHERE plants.site_id = '".$arg['site_id']."' ) ) OR locations.department_id = 0 ) ");
        }

        // @nilesh@22072024## show all location when login to company admin 
        // @maulik@03092024 ## show all location to IT admin same like company admin
        if($arg['user_role'] != 2 && $arg['user_role'] != 8 && $arg['user_role'] != 7){
            $this->db->where("locations.location_id IN (SELECT location_id FROM machine_maps WHERE FIND_IN_SET(module_id, (SELECT user_modules FROM users WHERE user_id = ".$arg['user_id'].")))");
        }
        if($arg['user_role'] == 8){
            // $this->db->where("locations.user_id", $arg['user_id']);
            $this->db->where("locations.location_id IN(SELECT l.location_id FROM locations AS l JOIN users AS u ON FIND_IN_SET(l.location_id, u.user_resources) WHERE u.user_id = ".$arg['user_id'].")");
        }

        $this->db->group_by("locations.location_id");
        $this->db->order_by('locations.location_id', 'DESC');
        $res = $this->db->get();

        // echo $this->db->last_query();exit;
        // echo "<br>";

    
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
    //vipin@10july2023
    public function getLocationMapDepartment($department_id)
    {
        $result = array();
        if($department_id){
            // add deleted_at #vipin@19Dec2023
            $result = $this->db->select('l.location_id,l.location_name')->join('locations l','l.location_id = mm.location_id')->where(array('mm.area_id'=>$department_id,'mm.line_id'=>0,'l.deleted_at' => '0000-00-00 00:00:00'))->group_by('mm.location_id')->get('machine_maps mm')->result();
        }
        return $result;
    }

    public function productionPlanningDatafilter($arg){
        $qrcodepath = site_url().QR_CODE_PATH."resources/";
    
        $this->db->select("p.id,l.location_id,l.location_name,CASE WHEN l.resource_qrcode != '' THEN CONCAT('".$qrcodepath."', l.resource_qrcode) ELSE '' END as resource_qrcode_url,(CASE WHEN p.created_at IS NOT NULL AND md.mould_name IS NOT NULL THEN p.created_at ELSE '-' END) AS plan_datetime,(CASE WHEN md.mould_name IS NOT NULL THEN md.mould_name ELSE 'No Plan' END) AS model_name,(CASE WHEN md.ideal_cycle_time IS NOT NULL THEN md.ideal_cycle_time ELSE '-' END) AS ideal_cycle_time,(CASE WHEN md.sap_code IS NOT NULL THEN md.sap_code ELSE '-' END) AS model_code,(CASE WHEN p.total_plan_production IS NOT NULL AND md.mould_name IS NOT NULL THEN p.total_plan_production ELSE '-' END) AS plan_production,(CASE WHEN md.no_of_cavities IS NOT NULL THEN md.no_of_cavities ELSE '-' END) AS multiplier,(CASE WHEN md.active_cavities IS NOT NULL THEN md.active_cavities ELSE '-' END) AS active_multiplier,(CASE WHEN CONCAT(p.start_date, ' ', p.start_time) IS NOT NULL AND md.mould_name IS NOT NULL THEN CONCAT(p.start_date, ' ', p.start_time) ELSE '-' END) AS start_datetime,(CASE WHEN CONCAT(p.end_date, ' ', p.end_time) IS NOT NULL AND md.mould_name IS NOT NULL THEN CONCAT(p.end_date, ' ', p.end_time) ELSE '-' END) AS end_datetime,CASE WHEN p.production_status IS NOT NULL AND md.mould_name IS NOT NULL AND p.production_status = 1 AND ('".CURRENT_DATETIME."' BETWEEN CONCAT(p.start_date, ' ', p.start_time) AND CONCAT(p.end_date, ' ', p.end_time) OR CONCAT(p.start_date, ' ', p.start_time) > '".CURRENT_DATETIME."') THEN 'Active'ELSE CASE WHEN p.production_status IS NOT NULL AND md.mould_name IS NOT NULL AND p.production_status = 1 THEN 'Expired' ELSE CASE WHEN p.production_status IS NOT NULL AND md.mould_name IS NOT NULL AND p.production_status = 0 THEN 'Stopped' ELSE '-' END END END AS plan_status,CASE WHEN p.production_status IS NOT NULL AND md.mould_name IS NOT NULL AND p.production_status = 0 AND p.stopped_datetime IS NOT NULL THEN p.stopped_datetime ELSE '-' END AS stopped_time");
        $this->db->from("locations AS l");

        $this->db->join("machine_maps AS mp","mp.location_id = l.location_id");

        if(strtotime($arg['fromdate']) <= strtotime(date('Y-m-d',strtotime(CURRENT_DATETIME)))){
            // $this->db->join("tbl_production_planning AS p", "(p.location_id = l.location_id AND ('".$arg['fromdate']."' BETWEEN p.start_date AND p.end_date))", "left");
            $this->db->join("tbl_production_planning AS p", "(p.location_id = l.location_id AND ('".$arg['fromdate']."' BETWEEN p.start_date AND p.end_date OR p.start_date > '".$arg['fromdate']."'))", "left");
        }else{
            $this->db->join("tbl_production_planning AS p", "(p.location_id = l.location_id AND ('".$arg['fromdate']."' BETWEEN p.start_date AND p.end_date OR p.start_date > '".$arg['fromdate']."'))", "left");
        }
        $this->db->join("tbl_mould_planning AS md", "md.mould_id = p.mould_id", "left");
        $this->db->where("l.company_id", $arg['company_id']);
        $this->db->where("mp.module_id", $arg['module_id']);
        // $this->db->where("l.user_id", $arg['user_id']);  //@preamshankar@13062024 - To verify machines based on user
        $this->db->where("l.deleted_at", "0000-00-00 00:00:00");
        $this->db->where("l.location_id IN(SELECT l.location_id FROM locations AS l JOIN users AS u ON FIND_IN_SET(l.location_id, u.user_resources) WHERE u.user_id = ".$arg['user_id'].")");
        $this->db->where("l.location_status",1);
        $this->db->where("compatibility_status",'1');
        $this->db->where("planning_required_status",'1');

        if($arg['status'] != '' && ($arg['status'] == 1 || $arg['status'] == 5)){
            $this->db->having("plan_status","Active");
        }
        if($arg['status'] != '' && $arg['status'] == 2){
            $this->db->having("plan_status","Expired");
        }
        if($arg['status'] != '' && $arg['status'] == 3){
            $this->db->having("plan_status","Stopped");
        }
        // @Nilesh@27112024##-not planned status 
        if($arg['status'] != '' && $arg['status'] == 4){
            // $this->db->having("plan_status",'-');
            // $this->db->having("plan_status = '-' OR plan_status = 'Expired'");
            $this->db->having("plan_status",'-');
        }

        if($arg['searchValue']){
            $this->db->having("(l.location_id LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR l.location_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . ")", null, false);
        }
        if(!empty($arg['rowperpage']) && $arg['rowperpage'] > 1 && $arg['is_limit']){
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }
        $this->db->where("l.location_id IN(SELECT l.location_id FROM locations AS l JOIN users AS u ON FIND_IN_SET(l.location_id, u.user_resources) WHERE u.user_id = ".$arg['user_id'].")");

        if(empty($arg['status']) || $arg['status'] == ''){
            $this->db->group_by("l.location_id");
        }
        $this->db->order_by('(CASE WHEN (l.order_sequence = 0 OR l.order_sequence IS NULL) THEN l.location_id ELSE l.order_sequence END)', 'ASC');
        $res = $this->db->get();

        // echo $this->db->last_query();exit;
        // echo "<br>";
        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();
    
        if($arg['is_total']){
            return count($result);
        }
        $data = array();
        foreach ($result as $key => $value) {

            $value->is_delete = false;
            if($value->resource_qrcode_url == '' || !file_exists($value->resource_qrcode_url)){
                $value->resource_qrcode_url = "";
            }

            $value->plan_datetime = !empty($value->plan_datetime) && $value->plan_datetime != '-' ? date('d-m-Y H:i:s',strtotime($value->plan_datetime)) : '-';
            $value->start_datetime = !empty($value->start_datetime) && $value->start_datetime != '-' ? date('d-m-Y H:i:s',strtotime($value->start_datetime)) : '-';
            $value->end_datetime = !empty($value->end_datetime) && $value->end_datetime != '-' ? date('d-m-Y H:i:s',strtotime($value->end_datetime)) : '-';
            $value->stopped_time = !empty($value->stopped_time) && $value->stopped_time != '-' ? date('d-m-Y H:i:s',strtotime($value->stopped_time)) : '-';

            if($value->plan_status == 'Active' && $arg['status'] == 5){
                if(strtotime(CURRENT_DATETIME) > strtotime($value->start_datetime)){
                    continue;
                }
            }
            if($value->plan_status == 'Stopped'){
                $value->is_delete = true;
                $value->plan_status = '<span class="m-badge m-badge--success m-badge--wide" style="color:#fff;background-color:red;">'.$value->plan_status.'</span>';
            }
            if($value->plan_status == 'Expired'){
                $value->plan_status = '<span class="m-badge m-badge--success m-badge--wide" style="color:#fff;background-color:gray;">'.$value->plan_status.'</span>';
            }
            if($value->plan_status == 'Active'){
                if(strtotime(CURRENT_DATETIME) < strtotime($value->start_datetime)){
                    if($arg['status'] == 1){
                        continue;
                    }
                    $value->plan_status = '<span class="m-badge m-badge--success m-badge--wide" style="color:#fff;background-color:#b6b606;">Future Plan</span>';
                }else{
                    // $value->plan_status = '<span style="padding: 10px;color:#fff;background-color:green;">'.$value->plan_status.'</span>';
                    $value->plan_status = 'Active';
                }
            }

            if(strtotime(CURRENT_DATETIME) >= strtotime($value->start_datetime) && strtotime(CURRENT_DATETIME) <= strtotime($value->end_datetime)){
                $data[] = $value;
            }else{
                $checkPlan = $this->db->query("SELECT * FROM tbl_production_planning WHERE location_id = ".$value->location_id." AND '".CURRENT_DATETIME."' BETWEEN CONCAT(start_date, ' ', start_time) AND CONCAT(end_date, ' ', end_time)")->row() ?? "";
                if(empty($checkPlan)){
                    $data[] = $value;
                }else{
                    if($arg['status'] != '' && $arg['status'] != 1){
                        $data[] = $value;
                    }
                }
            }
        }
        // $data = $result;
        return $data;
    }

    // @Nilesh @28102025 get machine qr_code data 
    public function get_machine_qr_data($company_id,$user_role,$user_id,$limit,$offset,$machine_ids = ""){
       $qrcodepath = site_url().QR_CODE_PATH."resources/";
    
        $this->db->select("locations.location_id,locations.location_name,locations.resource_qrcode");
        $this->db->from("locations");
        $this->db->join("machine_maps", "locations.location_id = machine_maps.location_id", "left");
        $this->db->join("modules", "FIND_IN_SET(modules.module_id, machine_maps.module_id)", "left");
        $this->db->where("locations.deleted_at", "0000-00-00 00:00:00");
        $this->db->where("locations.company_id",$company_id);

        if(!empty($machine_ids)){
            $array_machine_ids = explode(",",$machine_ids);
            $this->db->where_in('locations.location_id', array_filter($array_machine_ids)); // List of machine_ids to update
        }

        if($user_role != 2 && $user_role != 8 && $user_role != 7){
            $this->db->where("locations.location_id IN (SELECT location_id FROM machine_maps WHERE FIND_IN_SET(module_id, (SELECT user_modules FROM users WHERE user_id = ".$user_id.")))");
        }
        if($user_role == 8){
            $this->db->where("locations.location_id IN(SELECT l.location_id FROM locations AS l JOIN users AS u ON FIND_IN_SET(l.location_id, u.user_resources) WHERE u.user_id = ".$user_id.")");
        }

        $this->db->group_by("locations.location_id");
        $this->db->order_by('locations.location_id', 'DESC');

        if($limit > 0 && $offset >= 0){
            $this->db->limit($limit, $offset);
        }
        $res = $this->db->get();
        $result =  $res->num_rows() > 0 ? $res->result() : array();
        $response_array = array();
        foreach ($result as $value) {
            if($value->resource_qrcode != ''){
                $machineqrpath = QR_CODE_PATH."resources/".$value->resource_qrcode;
                $value->resource_qrcode = file_exists($machineqrpath) ? site_url().$machineqrpath : '';
            }else{
                $value->resource_qrcode = "";
            }
            $response_array[] = $value;
        }
        return $response_array;
    }


    public function getMachineListFromModules($company_id){
        // @maulik@10022025 - add user_status = 0 check so that only active user will be show in list
        $res = $this->db->query("SELECT location_name as name,location_id FROM locations where company_id = '".$company_id."' AND location_status = 1 AND deleted_at = '0000-00-00 00:00:00'");
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }


    private function sqlSearchLike($value)
    {
        return $this->db->escape('%' . (string) $value . '%');
    }

}

?>