<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class MpmModel extends CI_Model {
    
    protected $table_users = 'users';
    public function __construct()
    {
        parent::__construct();
    }
    
    public function getMpmAssetsList($array_arg)
    {
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];

        $this->db->select('ast.*,dt.department_name,la.location_name');
        $this->db->from("mpm_assets ast");
        $this->db->join("locations la", 'la.location_id = ast.location_id');
        $this->db->join("departments dt", 'dt.department_id = la.department_id');
        $this->db->where("ast.deleted_at","0000-00-00 00:00:00");
        $this->db->where("ast.company_id",$array_arg['company_id']);
        $this->db->where("ast.module_id",$array_arg['module_id']);
        if($user_role == 6){
            $this->db->where("la.department_id IN (SELECT department_id FROM user_department_locations WHERE user_id = '".$user_id."')");
        }
        $this->db->group_by("ast.mpm_asset_id");
        $this->db->order_by("ast.created_at","desc");
        $res = $this->db->get("mpm_assets");
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }

    public function getMpmAssetsListApi($company_id,$array_arg=null)
    {
        /*$this->db->select("ast.firstname,ast.lastname,ast.employee_id,ast.mpm_asset_id,ast.mpm_asset_shift,dt.department_name,la.location_name");
        $this->db->from("mpm_assets ast");
        $this->db->join("locations la", 'la.location_id = ast.location_id');
        $this->db->join("departments dt", 'dt.department_id = la.department_id');
        $this->db->where("ast.company_id",$company_id);
        if($array_arg !=null){
            if(isset($array_arg['shift'])){
                $this->db->where("ast.mpm_asset_shift",$array_arg['shift']);
            }
        }
        $this->db->where("ast.deleted_at",'0000-00-00 00:00:00');
        $this->db->group_by("ast.mpm_asset_id");
        $this->db->order_by("ast.created_at","desc");
        $res = $this->db->get("mpm_assets");*/

        $this->db->select("ast.firstname,ast.lastname,ast.employee_id,ast.mpm_asset_id,ast.mpm_asset_shift");
        $this->db->from("mpm_assets ast");
        $this->db->where("ast.company_id",$company_id);
        if($array_arg !=null){
            if(isset($array_arg['shift'])){
                $this->db->where("ast.mpm_asset_shift",$array_arg['shift']);
            }
        }
        $this->db->where("ast.deleted_at",'0000-00-00 00:00:00');
        $this->db->group_by("ast.mpm_asset_id");
        $this->db->order_by("ast.created_at","desc");
        $res = $this->db->get("mpm_assets");
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }

    public function getMpmAssetsListDashboard($array_arg)
    {
        /*$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];

        $this->db->select("ast.*,dt.department_name,la.location_name");
        $this->db->from("mpm_assets ast");
        $this->db->join("locations la", 'la.location_id = ast.location_id');
        $this->db->join("departments dt", 'dt.department_id = la.department_id');
        $this->db->where("ast.deleted_at","0000-00-00 00:00:00");
        $this->db->where("ast.company_id",$array_arg['company_id']);
        $this->db->where("ast.module_id",$array_arg['module_id']);
        if($array_arg !=null){
            if(isset($array_arg['shift'])){
                $this->db->where("ast.mpm_asset_shift",$array_arg['shift']);
            }

            if(isset($array_arg['department_id']) && $array_arg['department_id'] != '' ){
                $this->db->where("ast.location_id IN (SELECT location_id FROM locations WHERE department_id = '".$array_arg['department_id']."')");
            }

            if(isset($array_arg['location_id']) && $array_arg['location_id'] != ''){
                $this->db->where("ast.location_id",$array_arg['location_id']);
            }
        }
        if($user_role == 6){
            $this->db->where("la.department_id IN (SELECT department_id FROM user_department_locations WHERE user_id = '".$user_id."')");
        }
        $this->db->group_by("ast.mpm_asset_id");
        $this->db->order_by("ast.created_at","desc");
        $res = $this->db->get("mpm_assets");
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }*/



        $this->db->select("u.*, dl.department_id, dl.location_id, la.location_name");
        // $this->db->select("u.*, dl.department_id, dl.location_id, dt.department_name, la.location_name");
        $this->db->from("users u");
        $this->db->join("user_department_locations dl", 'u.user_id = dl.user_id');
        $this->db->join("locations la", 'la.location_id = dl.location_id');
        $this->db->join("machine_maps m","m.location_id = la.location_id");
        // $this->db->join("departments dt", 'dt.department_id = dl.department_id');
        
        if($array_arg !=null){
            if(isset($array_arg['shift'])){
                $this->db->where("u.user_shift",$array_arg['shift']);
            }
            /*if(isset($array_arg['department_id']) && $array_arg['department_id'] != '' ){
                $this->db->where("dl.department_id",$array_arg['department_id']);
            }*/
            if(isset($array_arg['location_id']) && $array_arg['location_id'] != ''){
                $this->db->where("dl.location_id",$array_arg['location_id']);
            }
            if(isset($array_arg['subresource_id']) && $array_arg['subresource_id'] != ''){
                $this->db->join("subresources sr", 'sr.resource_id = dl.location_id');
                $this->db->where("FIND_IN_SET('".$array_arg['subresource_id']."', u.subresource_id)");
            }
            if(isset($array_arg['subresource_id']) && $array_arg['subresource_id'] == ''){
                $this->db->where("u.subresource_id","");
            }
            if(isset($array_arg['gender']) && $array_arg['gender'] != '' ){
                $this->db->where("u.gender",$array_arg['gender']);
            }
        }
        $this->db->where('find_in_set("'.$array_arg['module_id'].'", m.module_id) <> 0');
        $this->db->where("u.deleted_at","0000-00-00 00:00:00");
        $this->db->where("u.user_status",0);
        //$this->db->where("u.user_type","Operator");
        $this->db->where("(u.user_role = 3 OR u.user_role = 5 OR u.user_role = 6)");
        $this->db->group_by("u.user_id,dl.department_id, dl.location_id");
        $res = $this->db->get($this->table_users);
        if ($res->num_rows() > 0){
            return $res->result();
        }
        else
        {
            return false;
        }
    }
    public function getMpmAssetsListDashboardShiftWise($array_arg)
    {
        // $this->db->select("u.*, dl.department_id, dl.location_id, dt.department_name, la.location_name");
        $this->db->select("u.*, dl.department_id, dl.location_id, la.location_name");
        $this->db->from("users u");
        $this->db->join("user_department_locations dl", 'u.user_id = dl.user_id');
        $this->db->join("locations la", 'la.location_id = dl.location_id');
        // $this->db->join("departments dt", 'dt.department_id = dl.department_id');
        
        if($array_arg !=null){
            if(isset($array_arg['shift'])){
                $this->db->where("u.user_shift",$array_arg['shift']);
            }
        }
        $this->db->where("u.deleted_at","0000-00-00 00:00:00");
        $this->db->where("u.user_status",0);
        $this->db->where("(u.user_role = 3 OR u.user_role = 5 OR u.user_role = 6)");
        $this->db->group_by("u.user_id");
        $res = $this->db->get($this->table_users);
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0){
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function getMpmAssetsDetailApi($mpm_asset_id)
    {
        $this->db->select('ast.*,dt.department_name,la.location_name');
        $this->db->from("mpm_assets ast");
        $this->db->join("locations la", 'la.location_id = ast.location_id');
        $this->db->join("departments dt", 'dt.department_id = la.department_id');
        $this->db->where("ast.deleted_at","0000-00-00 00:00:00");
        $this->db->where("ast.mpm_asset_id",$mpm_asset_id);
        $this->db->group_by("ast.mpm_asset_id");
        $res = $this->db->get("mpm_assets");
        
        if ($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return array();
        }
    }

    public function getCurrentTemperature($array_arg)
    {
        $this->db->select("temperature,created_at");
        $this->db->where("mpm_asset_id",$array_arg['mpm_asset_id']);
        if(isset($array_arg['hour'])){
            $this->db->where("HOUR(created_at)",$array_arg['hour']);
        }
        if(isset($array_arg['date'])){
            $this->db->where("DATE(created_at)",$array_arg['date']);
        }
        $this->db->order_by("created_at","desc");
        $res = $this->db->get("mpm_assets_temperature");
                
        if ($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return array();
        }
    }

    public function getCurrentDateAttendance($array_arg)
    {
        $this->db->select("*");
        $this->db->where("mpm_asset_id",$array_arg['mpm_asset_id']);
        $this->db->where("attendance_date",$array_arg['date']);
        $this->db->order_by("created_at","desc");
        $res = $this->db->get("mpm_assets_attendance");
        
        if ($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return array();
        }
    }

    public function findAssetFromEmpId($array_arg)
    {
        $this->db->select("mpm_asset_id");
        $this->db->where("employee_id",$array_arg['employee_id']);
        $this->db->where("company_id",$array_arg['company_id']);
        $this->db->where("module_id",$array_arg['module_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("created_at","desc");
        $res = $this->db->get("mpm_assets");

        if ($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return false;
        }
    }

    public function insertORupdateAssetAttendance($data)
    {
        $this->db->where('mpm_asset_id',$data['mpm_asset_id']);
        $this->db->where('attendance_date',$data['attendance_date']);
        $q = $this->db->get('mpm_assets_attendance');
        
        if ( $q->num_rows() > 0 ) 
        {
            unset($data['created_at']);
            $this->db->where('mpm_asset_id',$data['mpm_asset_id']);
            $this->db->where('attendance_date',$data['attendance_date']);
            $this->db->update('mpm_assets_attendance',$data);
            return "Update Success";
        } 
        else
        {
            $this->db->insert('mpm_assets_attendance',$data);
            return "Insert Success";
        }
    }

    public function getAssetLocationId($array_arg)
    {
        $this->db->select("*");
        $this->db->where("department_id IN (SELECT department_id FROM departments WHERE department_name = '".$array_arg['department_name']."' AND plant_id ='".$array_arg['plant_id']."' AND deleted_at = '0000-00-00 00:00:00')");
        $this->db->where("location_name",$array_arg['location_name']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("locations");

        //echo $this->db->last_query();die();

        if ($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return false;
        }
    }

    public function getConsolidateAttendance($location, $shift, $date)
    {
        if($date){
            $date = $date;
        }else{
            $date = date('Y-m-d');
        }
        $this->db->where("mpm_asset_id IN (SELECT mpm_asset_id FROM mpm_assets WHERE location_id = '".$location."' AND mpm_asset_shift = '".$shift."' AND deleted_at = '0000-00-00 00:00:00')");
        $this->db->where("attendance_date",$date);
        //$this->db->where("in_time !=","00:00:00");
        $this->db->where("in_time_text !=","");
        $res = $this->db->get("mpm_assets_attendance");
        //echo $this->db->last_query();die();
        return $res->num_rows();
    }

    public function getAssetsListLocationShiftWise($location, $shift)
    {
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $company_id = $this->session->userdata('company_data')['company_id'];
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];

        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("company_id",$company_id);
        $this->db->where("module_id",$module_id);
        $this->db->where("location_id",$location);
        $this->db->where("mpm_asset_shift", $shift);
        $res = $this->db->get("mpm_assets");
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }

    public function getMpmAssetsRuleList($array_arg)
    {
        $this->db->where("company_id",$array_arg['company_id']);
        $this->db->where("module_id",$array_arg['module_id']);
        $res = $this->db->get("mpm_line_speed");
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }

    public function getPresentAttendanceLineupSpeed($number)
    {
        $this->db->where("min <=",$number);
        $this->db->where("max >=",$number);
        $this->db->select('lineSpeed');
        $res = $this->db->get('mpm_line_speed');

        if($res->num_rows() > 0){
            return $res->row();
        }else{
            return 0;
        }
    }

    public function getTotalAttendeInDepartmentShift($department, $shift)
    {
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $company_id = $this->session->userdata('company_data')['company_id'];
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];

        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("company_id",$company_id);
        $this->db->where("module_id",$module_id);
        $this->db->where("mpm_asset_shift", $shift);
        $this->db->where("location_id IN (SELECT location_id FROM locations WHERE department_id = '".$department."' )");
        $res = $this->db->get("mpm_assets");
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }

    public function getTotalPresentAttendeInDepartmentShift($department, $shift, $date)
    {
        if($date){
            $date = $date;
        }else{
            $date = date('Y-m-d');
        }
        $this->db->where("mpm_asset_id IN (SELECT mpm_asset_id FROM mpm_assets WHERE location_id IN (SELECT location_id FROM locations WHERE department_id = '".$department."' ) AND mpm_asset_shift = '".$shift."' AND deleted_at = '0000-00-00 00:00:00')");
        $this->db->where("attendance_date",$date);
        //$this->db->where("in_time !=","00:00:00");
        $this->db->where("in_time_text !=","");
        $res = $this->db->get("mpm_assets_attendance");
        //echo $this->db->last_query();die();
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }


    public function getTotalPresentAttendeOfLocationDateWise($location, $shift, $date='')
    {
        if($date){
            $date = $date;
        }else{
            $date = date('Y-m-d');
        }
        //$this->db->where("user_id IN (SELECT user_id FROM user_department_locations WHERE location_id = '".$location."' AND deleted_at = '0000-00-00 00:00:00')");

        $this->db->where("user_id IN (SELECT dl.user_id FROM user_department_locations dl left join users u ON u.user_id = dl.user_id WHERE dl.location_id = '".$location."' AND dl.deleted_at = '0000-00-00 00:00:00' AND u.user_shift = '".$shift."' AND u.user_status = 0 AND (u.user_role = 3 OR u.user_role = 5 OR u.user_role = 6) )");
        
        $this->db->where("attendance_date",$date);
        $res = $this->db->get("user_attendance");
        //echo $this->db->last_query();die();
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }

    public function getTotalMaleFemaleLocationWise($location,$gender,$shift=null)
    {
        $this->db->select("u.*");
        $this->db->from("users u");
        $this->db->join("user_department_locations dl", 'u.user_id = dl.user_id');
        $this->db->where("dl.location_id",$location);
        $this->db->where("u.gender",$gender);
        $this->db->where("u.deleted_at","0000-00-00 00:00:00");
        $this->db->where("u.user_status",0);
        $this->db->where("(u.user_role = 3 OR u.user_role = 5 OR u.user_role = 6)");
        if($shift){
            $this->db->where("u.user_shift",$shift);    
        }
        $this->db->group_by("u.user_id,dl.location_id");
        $res = $this->db->get($this->table_users);
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }

    //excel 
    public function getHighestUserCount($department, $location, $shift){
        $highestResourceUserCount = $this->db->query('SELECT sr.*, (SELECT COUNT(*) FROM users u where user_shift = "'.$shift.'" and FIND_IN_SET(sr.subresource_id, u.subresource_id)) as total FROM `subresources` sr WHERE sr.`resource_id` IN ('.$location.') ORDER BY total DESC LIMIT 1');
        $resHighestTotal = $highestResourceUserCount->row()->total;
        $ucount = 0;
        $locationArr = explode(',', $location);
        foreach ($locationArr as $key => $value) {
            # code...
            $unassignedSubResourceCount = $this->db->query("SELECT * FROM users u LEFT JOIN user_department_locations dl on u.user_id = dl.user_id LEFT JOIN locations l on l.location_id = dl.location_id where dl.location_id = '".$value."' AND user_shift = '".$shift."' AND (u.subresource_id = '' OR u.subresource_id IS NULL) AND u.user_status = 0 AND (u.user_role = 3 OR u.user_role = 5 OR u.user_role = 6) GROUP BY u.user_id, dl.department_id, dl.location_id");
            if($unassignedSubResourceCount->num_rows() > $ucount){
                $ucount = $unassignedSubResourceCount->num_rows();    
            }
        }

        if ($resHighestTotal > $ucount)
        {
            return $resHighestTotal;
        }else{
            return $ucount;
        }
    }

    public function traceabilityData($arr_argument){
        $query = $this->db->query("SELECT * FROM (SELECT u.user_id, company_id, plant_id, user_shift, dl.department_id, dl.location_id, DATE_FORMAT(u.created_at, '%Y-%m-%d') as created_at FROM `users` u LEFT JOIN user_department_locations dl ON u.user_id = dl.user_id WHERE `company_id` = '".$arr_argument['company_id']."' AND (FIND_IN_SET('".$arr_argument['module_id']."', user_modules) OR user_modules = '' OR user_modules IS NULL ) AND user_shift != 'no_shift' UNION SELECT user_id, company_id, plant_id, shift, department_id, location_id, DATE_FORMAT(created_at, '%Y-%m-%d') FROM `rooster_traceability` where `company_id` = '".$arr_argument['company_id']."' AND `module_id` = '".$arr_argument['module_id']."') as X WHERE location_id = '".$arr_argument['location_id']."' AND DATE(created_at) = '".$arr_argument['date']."' ORDER BY created_at desc");
        //echo $this->db->last_query();die();
        if($query->num_rows() > 0){
            return $query->result();    
        }else{
            return false;
        }
    }

    public function traceabilityUserFilterData($arr_argument){
        $query = $this->db->query("SELECT * FROM (SELECT u.user_id, company_id, plant_id, user_shift, dl.department_id, dl.location_id, DATE_FORMAT(u.created_at, '%Y-%m-%d') as created_at FROM `users` u LEFT JOIN user_department_locations dl ON u.user_id = dl.user_id WHERE `company_id` = '".$arr_argument['company_id']."' AND `plant_id` = '".$arr_argument['plant_id']."' AND (FIND_IN_SET('".$arr_argument['module_id']."', user_modules) OR user_modules = '' OR user_modules IS NULL ) AND user_shift != 'no_shift' AND dl.department_id IS NOT NULL UNION SELECT user_id, company_id, plant_id, shift, department_id, location_id, DATE_FORMAT(created_at, '%Y-%m-%d') FROM `rooster_traceability` where `company_id` = '".$arr_argument['company_id']."' AND `plant_id` = '".$arr_argument['plant_id']."' AND `module_id` = '".$arr_argument['module_id']."') as X WHERE DATE(created_at) = '".$arr_argument['date']."' AND user_id = '".$arr_argument['user_id']."' ORDER BY created_at desc");
        if($query->num_rows() > 0){
            return $query->row();    
        }else{
            return false;
        }
    }

    public function checkLastUpdateUser($arg)
    {
        $userIDList = '';
        $query = $this->db->query("SELECT GROUP_CONCAT(user_id) as user_id FROM `rooster_traceability` WHERE DATE_FORMAT(`created_at`, '%Y-%m-%d %H:%i') = (SELECT MAX(DATE_FORMAT(`created_at`,'%Y-%m-%d %H:%i')) from rooster_traceability where `plant_id` = '".$arg['plant_id']."')");
        if($query->num_rows() > 0){
            $userIDList = $query->row()->user_id;

            $qry = $this->db->query("SELECT * FROM `rooster_traceability` WHERE DATE_FORMAT(`created_at`, '%Y-%m-%d %H:%i') = (SELECT MAX(DATE_FORMAT(`created_at`,'%Y-%m-%d %H:%i')) from rooster_traceability where `plant_id` = '".$arg['plant_id']."') LIMIT 1");
            $department_id = $qry->row()->department_id;
            $location_id = $qry->row()->location_id;
            $shift_id = $qry->row()->shift;

            $userArry = $userIDList ? explode(',', $userIDList) : [];

            if(($arg['department_id'] == $department_id) && ($arg['location_id'] == $location_id) && ($arg['shift_id'] == $shift_id) && in_array($arg['user_id'], $userArry) )
            {
                return true;
            }else{
                return false;
            }
        }else{
            return false;
        }
    }

    public function userListManPower($array_arg){
        // echo "<pre>";print_r($array_arg);exit();
        // $res = $this->db->query("SELECT * FROM users where company_id = '".$array_arg['company_id']."' AND (FIND_IN_SET('".$array_arg['module_id']."', user_modules) OR user_modules = '') AND (user_role > 2 AND user_role !=4) AND deleted_at = '0000-00-00 00:00:00'");
        $res = $this->db->query("SELECT u.* FROM users u JOIN user_department_locations d ON d.user_id = u.user_id WHERE d.location_id = '".$array_arg['location_id']."' AND u.company_id = '".$array_arg['company_id']."' AND u.deleted_at = '0000-00-00 00:00:00' AND u.user_shift = ".$array_arg['shift_id']);
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function getLocationListCompWise($company_id = 0,$module_id = 0){
        // $current_date = date('Y-m-d');
        // $res = $this->db->query("SELECT count(DISTINCT ur.user_id) as user_count,ur.user_id,udt.location_id,sub.subresource_id,sub.subresource_name,ur.user_shift,(SELECT location_name FROM locations WHERE location_id = udt.location_id) as location_name,(SELECT count(attendance_id) FROM user_attendance WHERE user_id = ur.user_id AND attendance_date = '".$current_date."') as user_attendance_count FROM users ur JOIN user_department_locations udt ON udt.user_id = ur.user_id LEFT JOIN subresources sub ON sub.subresource_id = ur.subresource_id WHERE company_id = ".$company_id." GROUP BY udt.location_id,sub.subresource_id,ur.user_shift HAVING location_name IS NOT NULL");
        // if($res->num_rows() > 0){
            
        //     return $res->result();
        // }else{
        //     return array();
        // }

        // SELECT count(DISTINCT ur.user_id) as total_planned,ur.user_id,udt.location_id,sub.subresource_id,ur.user_shift,(SELECT location_name FROM locations WHERE location_id = udt.location_id) as location_name,(SELECT count(attendance_id) FROM user_attendance WHERE user_id = ur.user_id AND attendance_date = '2021-02-27') as total_attended FROM users ur JOIN user_department_locations udt ON udt.user_id = ur.user_id LEFT JOIN subresources sub ON sub.subresource_id = ur.subresource_id WHERE company_id = 1 GROUP BY udt.location_id,sub.subresource_id,ur.user_shift HAVING location_name IS NOT NULL
        $this->db->select("u.user_id,l.location_id,l.location_name,u.user_shift,s.shift_name,sr.subresource_id,sr.subresource_name");
        $this->db->from("users u");
        $this->db->join("user_department_locations d","d.user_id
             = u.user_id");
        $this->db->join("locations l","l.location_id = d.location_id");
        $this->db->join("machine_maps m","m.location_id = l.location_id");
        $this->db->join("shifts s","s.shift_id = u.user_shift");
        $this->db->join("subresources sr","sr.subresource_id = u.subresource_id","left");
        $this->db->where("l.company_id",$company_id);
        $this->db->where("u.company_id",$company_id);
        $this->db->where('find_in_set("'.$module_id.'", m.module_id) <> 0');
        $this->db->where("l.deleted_at","0000-00-00 00:00:00");
        $this->db->where("u.deleted_at","0000-00-00 00:00:00");
        $this->db->group_by("d.location_id");
        $this->db->group_by("sr.subresource_id");
        $this->db->group_by("u.user_shift");
        $this->db->order_by("l.location_id","DESC");
        $res = $this->db->get();
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function getUserCount($resource_id = 0,$shift_id = 0){
        $this->db->select('u.*');
        $this->db->from("users u");
        $this->db->join("user_department_locations d","d.user_id = u.user_id");
        $this->db->where("d.location_id",$resource_id);
        $this->db->where("u.user_shift",$shift_id);
        $this->db->where("u.deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get();
        if($res->num_rows() > 0){
            return $res->num_rows();
        }else{
            return array();
        }
    }
    public function getUserCountAttendance($resource_id = 0,$shift_id = 0){
        $current_date = date('Y-m-d');
        $this->db->select('u.*');
        $this->db->from("users u");
        $this->db->join("user_department_locations d","d.user_id = u.user_id");
        $this->db->join("user_attendance a","a.user_id = u.user_id");
        $this->db->where("a.attendance_date",$current_date);
        $this->db->where("d.location_id",$resource_id);
        $this->db->where("u.user_shift",$shift_id);
        $this->db->where("u.deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get();
        if($res->num_rows() > 0){
            return $res->num_rows();
        }else{
            return 0;
        }
    }
    public function getLocationListAttendanceWise($company_id = 0,$selected_date = ""){
        $today = date('Y-m-d');
        $this->db->select("a.*,l.location_id,l.location_name,u.user_shift,s.shift_name");
        $this->db->from("user_attendance a");
        $this->db->join("users u","u.user_id = a.user_id");
        $this->db->join("shifts s","s.shift_id = u.user_shift");
        $this->db->join("user_department_locations d","d.user_id = a.user_id");
        $this->db->join("locations l","l.location_id = d.location_id");
        if(!empty($selected_date) && $selected_date != ""){
            $this->db->where("a.attendance_date",$selected_date);
        }else{
            $this->db->where("a.attendance_date",$today);
        }
        $this->db->where("l.company_id",$company_id);
        $this->db->where("l.deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("l.location_id","DESC");
        $this->db->group_by("l.location_id");
        $res = $this->db->get();
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function getPresentUserCount($resource_id = 0,$shift_id = 0,$selected_date = ""){
        $today = date('Y-m-d');
        $this->db->select('a.*');
        $this->db->from("user_attendance a");
        $this->db->join("users u","u.user_id = a.user_id");
        $this->db->join("shifts s","s.shift_id = u.user_shift");
        $this->db->join("user_department_locations d","d.user_id = a.user_id");
        $this->db->join("locations l","l.location_id = d.location_id");
        if(!empty($selected_date) && $selected_date != ""){
            $this->db->where("a.attendance_date",$selected_date);
        }else{
            $this->db->where("a.attendance_date",$today);
        }
        $this->db->where("d.location_id",$resource_id);
        $this->db->where("u.user_shift",$shift_id);
        $this->db->where("u.deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get();
        if($res->num_rows() > 0){
            return $res->num_rows();
            // return $res->result();
        }else{
            return array();
        }
    }
    public function getLocationListModuleWise($company_id = 0, $module_id = 0,$location_name = "",$resulet = "array"){
        $this->db->select("l.location_id,l.location_name");
        $this->db->from("locations l");
        $this->db->join("machine_maps m","m.location_id = l.location_id");
        $this->db->where("l.deleted_at","0000-00-00 00:00:00");
        if(isset($location_name) && $location_name != ""){
            $this->db->where("l.location_name",$location_name);
        }
        $this->db->where("l.company_id",$company_id);
        $this->db->where('find_in_set("'.$module_id.'", m.module_id) <> 0');
        $this->db->order_by("l.location_id","DESC");
        $res = $this->db->get();
        if($res->num_rows() > 0){
            if(!empty($resulet) && $resulet == 'row'){
                return $res->row();
            }else{
                return $res->result();
            }
        }else{
            return array();
        }
    }
}

?>