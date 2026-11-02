<?php

Class CommonConnectionModel extends CI_Model
{
    protected $table_users = 'users';
    protected $table_user_role = 'user_role';
    protected $table_companies = 'companies';
    protected $table_industries = 'industries';
    protected $table_modules = 'modules';
    protected $table_module_assigned = 'module_assigned';
    protected $table_module_static = 'module_static';
    protected $table_module_groups = 'module_groups';
    protected $table_module_linking = 'module_linking';

    protected $table_signup_temp = 'signup_temp';

    public function __construct()
    {
        parent::__construct();
        
    }

    //@kiran@22082026#passwordHashMigration - password compared via password_verify() in PHP
    public function login_app($email, $password)
    {
        $res_login = $this->db
                ->where("(email='".trim($email)."' OR unique_id='".trim($email)."' OR employee_id='".trim($email)."')")
                ->where("deleted_at","0000-00-00 00:00:00")
                ->where("user_status",0)
                ->where("(user_role = 3 OR user_role = 5 OR user_role = 6)")
                ->get($this->table_users);

        if ($res_login->num_rows() > 0)
        {
            $row = $res_login->row();
            if ($this->Sitefunction->verifyPassword(trim($password), $row->password))
            {
                return $row;
            }
        }
        return false;
    }

    //@kiran@22082026#passwordHashMigration - password compared via password_verify() in PHP
    public function login_admin($email,$password){
        $this->db->where("(email='".trim($email)."' OR unique_id='".trim($email)."' OR employee_id='".trim($email)."' OR mobile_number='".trim($email)."')");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("user_status",0);
        //$this->db->where("user_role !=",1);
        $res = $this->db->get($this->table_users);
        if(!$res->num_rows() > 0){
            return false;
        }
        $dataLogin = $res->row();
        if (!$this->Sitefunction->verifyPassword(trim($password), $dataLogin->password)) {
            return false;
        }
        return $dataLogin;//Without url check return data
        $this->db->where("company_id", $dataLogin->company_id);
        $company_data = $this->db->get($this->table_companies)->row();
        $current_url = rtrim(site_url(),"/");
        if($current_url == rtrim($company_data->company_base_url,"/") ){
            return $dataLogin;
        }else{
            return false;
        }
        
    }

    public function save_device_token($user_id,$device_type,$device_token)
    {   
        if($device_type == 'Android'){
            $update_token = array("device_android"=>$device_token);
        }
        if($device_type =='Iphone'){
            $update_token = array("device_iphone"=>$device_token);
        }
        if(isset($update_token) && $update_token !=''){
            $this->CommonConnectionModel->updateData("users","user_id",$user_id,$update_token);    
        }
    }
    
    public function save_access_token($user_id,$token){
        $res = $this->db->query("UPDATE users SET Authorization = '".$token."' WHERE user_id = '".$user_id."'");
    }

    public function getIdWiseData($table, $fieldname, $id)
    {
        $tablename = 'table_'.$table;
        $this->db->where($fieldname, $id);
        $res = $this->db->get($this->$tablename)->row();
        return $res;
    }
    public function insertData($table, $data1)
    {
        //remove html js tags
        $data = array();
        $exclude_fields = array("flowdata","trigger_condition");
        $csrf_fields = array('csrf_token', 'ci_csrf_token');
        foreach ($data1 as $key => $value):
            if (in_array($key, $csrf_fields, true)) {
                continue;
            }
            if(!in_array($key, $exclude_fields)):
                $value = trim(strip_tags($value));
            endif;
            $data[$key] = $value;
        endforeach;

        $tablename = 'table_'.$table;
        $this->db->set($data);
        $this->db->insert($this->$tablename, $data);
        return $this->db->insert_id();
    }
    public function updateData($table, $id_field_name, $id, $data1)
    {
        //remove html js tags
        $data = array();
        $exclude_fields = array("flowdata","trigger_condition");
        $csrf_fields = array('csrf_token', 'ci_csrf_token');
        foreach ($data1 as $key => $value):
            if (in_array($key, $csrf_fields, true)) {
                continue;
            }
            if(!in_array($key, $exclude_fields)):
                $value = trim(strip_tags($value));
            endif;
            $data[$key] = $value;
        endforeach;
        
        $tablename = 'table_'.$table;
        $this->db->where($id_field_name, $id);
        $this->db->update($this->$tablename, $data);
        return true;
    }
    public function getIdWiseDataAllData($table, $fieldname, $id)
    {
        $tablename = 'table_'.$table;
        $this->db->where($fieldname, $id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->select('*');
        $res_login = $this->db->get($this->$tablename);
        if ($res_login->num_rows() > 0)
        {
                return $res_login->result();
        }
        else
        {
                return false;
        }
    }

    public function getTableData($table)
    {
        $tablename = 'table_'.$table;
        $this->db->select('*');
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res_login = $this->db->get($this->$tablename);
        
        if ($res_login->num_rows() > 0)
        {
            return $res_login->result();
        }
        else
        {
            return false;
        }
    }
    
    //@kiran@22082026#passwordHashMigration - password compared via password_verify() in PHP
    public function oldpasswordcheck($user_id,$password)
    {
        $res_login = $this->db
                ->where('user_id', trim($user_id))
                ->get($this->table_users);

        if ($res_login->num_rows() > 0)
        {
            $row = $res_login->row();
            if ($this->Sitefunction->verifyPassword(trim($password), $row->password))
            {
                return $row;
            }
        }
        return false;
    }
    public function checkEmailRegistered($email) //Gmail Login
    {
        $res_login = $this->db
                ->where('email', trim($email))
                ->where("deleted_at","0000-00-00 00:00:00")
                //->where("(user_role = 3 OR user_role = 5 OR user_role = 6)")
                ->get($this->table_users);
                
        if ($res_login->num_rows() > 0)
        {
            return $res_login->row();
        }
        else
        {
            return false;
        }
    }

    public function getResponsibilityUserList($user_data)
    {   
        $this->db->select("CONCAT(firstname,' ',lastname) as name,user_id");
        $this->db->where("(user_role = 3 OR user_role = 5 OR user_role = 6)");
        $this->db->where("company_id",$user_data->company_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("user_status",0);
        $res = $this->db->get($this->table_users);

        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function UserList($user_type=null)
    {
        $company_id = $this->session->userdata("company_data")['company_id'];
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];

        if($user_role == 1){
            $this->db->where("user_role !=",1);
            $this->db->where("user_role !=",2);
        }else if($user_role ==2){
            $this->db->where("user_role !=",1);
            $this->db->where("user_role !=",2);
        }else if($user_role ==4){
            $this->db->where("user_role !=",1);
            $this->db->where("user_role !=",2);
            $this->db->where("user_role !=",4);
        }else if($user_role ==5){
            // $this->db->where("plant_id",$plant_id);
            // $this->db->where("user_status",0);
            $this->db->where("(user_role = 3 OR user_role = 5 OR user_role = 6)");
        }else if($user_role ==7){
            $this->db->where("user_role !=",1);
            $this->db->where("user_role !=",2);
            $this->db->where("user_role !=",4);
            $this->db->where("user_role !=",7);
        }
        
        if($user_type !=null)
        {
           $this->db->where("user_type",$user_type); 
        }

        $this->db->where("company_id",$company_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by('user_id','DESC');
        $res = $this->db->get($this->table_users);

        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function UserListLimit($user_type=null)
    {
        $company_id = $this->session->userdata("company_data")['company_id'];
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];

        if($user_role == 1){
            $this->db->where("user_role !=",1);
            $this->db->where("user_role !=",2);
        }else if($user_role ==2){
            $this->db->where("user_role !=",1);
            $this->db->where("user_role !=",2);
        }else if($user_role ==4){
            $this->db->where("user_role !=",1);
            $this->db->where("user_role !=",2);
            $this->db->where("user_role !=",4);
        }else if($user_role ==5){
            // $this->db->where("plant_id",$plant_id);
            // $this->db->where("user_status",0);
            $this->db->where("(user_role = 3 OR user_role = 5 OR user_role = 6)");
        }else if($user_role ==7){
            $this->db->where("user_role !=",1);
            $this->db->where("user_role !=",2);
            $this->db->where("user_role !=",4);
            $this->db->where("user_role !=",7);
        }
        
        if($user_type !=null)
        {
           $this->db->where("user_type",$user_type); 
        }

        $this->db->where("company_id",$company_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by('user_id','DESC');
        $this->db->limit(5);
        $res = $this->db->get($this->table_users);

        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function checkAlreadyExitsName($array_arg)
    {
        $tablename = 'table_'.$array_arg['table'];
        $this->db->select("*",false);
        $this->db->where($array_arg['fieldname'], $array_arg['id']);
        if(isset($array_arg['fieldname2']) && isset($array_arg['id2']) && $array_arg['fieldname2'] !=null && $array_arg['id2'] !=null){
            $this->db->where($array_arg['fieldname2'], $array_arg['id2']);
        }
        if($array_arg['fieldnotequal'] !=null && $array_arg['fieldnotid'] !=null && $array_arg['fieldnotid'] !=''){
            $this->db->where($array_arg['fieldnotequal']."!=", $array_arg['fieldnotid']);
        }
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get($this->$tablename)->row();
        //echo $this->db->last_query();die();
        return $res;
    }

    public function checkValueAlreadyExits($table, $fieldname, $id,$fieldname2,$id2)
    {
        $tablename = 'table_'.$table;
        if (($table === 'companies' || $table === 'table_companies') && $fieldname === 'company_name') {
            $normalized_name = strtolower(trim(preg_replace('/\s+/', ' ', (string)$id)));
            $this->db->where("LOWER(TRIM(REGEXP_REPLACE(company_name, '[[:space:]]+', ' '))) = " . $this->db->escape($normalized_name), NULL, FALSE);
        } else {
            $this->db->where($fieldname, $id);
        }
        if($fieldname2 !=null && $id2 !=null){
            $this->db->where($fieldname2."!=", $id2);
        }
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get($this->$tablename)->row();
        return $res;
    }

    public function checkEmployeeIdAlreadyExits($table, $fieldname, $id,$fieldname2,$id2)
    {
        $company_id = $this->session->userdata("company_data")['company_id'];

        $tablename = 'table_'.$table;
        $this->db->where($fieldname, $id);
        if($fieldname2 !=null && $id2 !=null){
            $this->db->where($fieldname2."!=", $id2);
        }
        $this->db->where("company_id", $company_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get($this->$tablename)->row();
        //echo $this->db->last_query();
        return $res;
    }

    public function checkAlreadyInserted($table, $fieldname, $id,$fieldname2=null,$id2=null)
    {
        $tablename = 'table_'.$table;
        $this->db->where($fieldname, $id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        if($fieldname2 !=null && $id2 !=null){
            $this->db->where($fieldname2, $id2);
        }
        $res = $this->db->get($this->$tablename)->row();
        return $res;
    }
    
    public function getRoleList()
    {
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];

        if($user_role == 4){
            $this->db->where("role_id !=",4);
        }else if($user_role ==5){
            $this->db->where("role_id !=",5);
            $this->db->where("role_id !=",4);   
        }

        $this->db->where("role_id !=",1);
        $this->db->where("role_id !=",2);
        $this->db->select('*');

        $role_list = $this->db->get($this->table_user_role);
        if ($role_list->num_rows() > 0)
        {
            return $role_list->result();
        }
        else
        {
            return false;
        }
    }

    public function getIdWiseDataArrayConditions($array_arg)
    {
        $tablename = $array_arg['table'];
        $this->db->select("*",false);
        $this->db->where($array_arg['fieldname'], $array_arg['id']);

        if(isset($array_arg['fieldname2']) && isset($array_arg['id2']) && $array_arg['fieldname2'] !=null && $array_arg['id2'] !=null){
            $this->db->where($array_arg['fieldname2'], $array_arg['id2']);
        }
        if(isset($array_arg['fieldname3']) && isset($array_arg['id3']) && $array_arg['fieldname3'] !=null && $array_arg['id3'] !=null){
            $this->db->where($array_arg['fieldname3'], $array_arg['id3']);
        }

        if($array_arg['table'] == "modules"){
            $this->db->where("module_status",0);
        }

        $this->db->where("(deleted_at = '0000-00-00 00:00:00' OR deleted_at IS NULL)");

        $res = $this->db->get($tablename);

        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }
    
    public function getModuleLinkingData($array_arg)
    {   
        $plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];

        $this->db->where("module_type", $array_arg['module_type']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->select('*');
        $res_login = $this->db->get("module_linking");

        if ($res_login->num_rows() > 0)
        {
            return $res_login->result();
        }
        else
        {
            return false;
        }
    }

    public function deleteData($table, $id_field_name, $id)
    {
        $tablename = 'table_'.$table;
        $this->db->where($id_field_name, $id);
        return $this->db->delete($this->$tablename);
    }

    public function fetchData($table, $data)
    {
        //pass array in data for conditional passing
        $result = $this->db->get_where($table, $data);
        return $result->result();
    }

    public function fetchSingleData($table, $data)
    {
        //pass array in data for conditional passing
        $result = $this->db->get_where($table, $data);
        return $result->row();
    }

    public function getUserListFromPlantModuleWise($parameters){
        if($parameters['module_id'] != ''){
            $this->db->where(' CONCAT(",", `user_modules`, ",") REGEXP ",('.$parameters['module_id'].')," ');
        }

        if($parameters['module_group_id'] != ''){
            $this->db->where(' CONCAT(",", `user_modules`, ",") REGEXP ",('.$parameters['module_group_id'].')," ');
        }

        $this->db->where('plant_id',$parameters['plant_id']);
        $this->db->where('user_status',0);
        $this->db->where('deleted_at',"0000-00-00 00:00:00");

        $res = $this->db->get('users');
        //echo $this->db->last_query();die;
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }

    public function getUserlistTaskResponsiblity($array_arg){
        $sql = "SELECT CONCAT(firstname,' ',lastname) as name,user_id,user_type FROM users where company_id = '".$array_arg['company_id']."' AND (user_role > 2 AND user_role !=4) AND deleted_at = '0000-00-00 00:00:00' AND user_status = 0";
        if($array_arg['module_id']){
            $sql .= " AND (FIND_IN_SET('".$array_arg['module_id']."', user_modules) OR user_modules = '')";
        }
        $res = $this->db->query($sql);
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

     function insertLogs($table='',$insertData=array())
     {

        $result=$this->db->insert($table,$insertData);
        if($result)
            return $this->db->insert_id();
        else
            return 0;
     }


    
     function updateLogs($table='', $updateData = array(), $col, $colval)
     {
        $this->db->where($col, $colval);
        $check = $this->db->update($table, $updateData);
        if($check)
        {
            $this->db->select('id');
            $this->db->where($col, $colval);
            $ret = $this->db->get($table);
            if($ret->num_rows() >= 1)
            {
                foreach ($ret->result()as $res) {
                    return $res->user_id;
                }
            }
        }
        else{
            return 0;
        }
     
     }

    //  @pravesh @14052024 @for get a login user details
    public function getLoginUserDetails($table,$condition){
        return $this->db->get_where($table,$condition)->row_array();
    }

 }
 
?> 