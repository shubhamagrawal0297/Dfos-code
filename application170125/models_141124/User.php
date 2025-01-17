<?php

Class User extends CI_Model
{
    protected $table_users = 'users';
    protected $table_user_department_locations = 'user_department_locations';
    protected $table_mom_persons = 'mom_persons';
    public function __construct()
    {
        parent::__construct();
         $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
    }

    public function login_admin($email, $password)
    {
        $res_login = $this->db
                ->where('email', trim($email))
                ->where('password', trim($password))
                ->where("deleted_at","0000-00-00 00:00:00")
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

    public function vendor_login($email, $mom_id)
    {
        $res_login = $this->db
                ->where('person_name', trim($email))
                ->where('mom_id', trim($mom_id))
                ->where("person_type","Vendor_3p")
                ->get($this->table_mom_persons);

        if ($res_login->num_rows() > 0)
        {
            return $res_login->row();
        }
        else
        {
            return false;
        }
    }
    
    public function login_app($email, $password,$is_admin=null)
    {
        $email = trim($email);
        $password = trim($password);

        $this->db->select("user_id,firstname,lastname,email,user_avatar,user_type,mobile_number,company_id,user_role,selected_module_id,site_id,Authorization,is_new_password,group_id,password_updated_at,created_at"); 
        $this->db->where("password",$password);
        $this->db->where("(email = '".$email."' OR unique_id = '".$email."' OR employee_id = '".$email."')");
        $this->db->where("user_status",0);  
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        if(!$is_admin):
            $this->db->where_in("user_role",[3,4,5,6,7,8]);
        endif;
        $res = $this->db->get("users");

        if(!$res->num_rows() > 0){
            return;
        }

        return $res->row();
    }

    public function checkEmailRegistered($email) //Gmail Login
    {
        $res_login = $this->db
                ->where('email', trim($email))
                ->where("deleted_at","0000-00-00 00:00:00")
                ->where("user_status",0)
                ->where("(user_role = 3 OR user_role = 5 OR user_role = 6)")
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
    
    public function UserList($user_type=null)
    {
        $company_id = $this->session->userdata("company_data")['company_id'];
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        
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
            $this->db->where("(user_role = 3 OR user_role = 5 OR user_role = 6)");
        }
        
        if($user_type !=null)
        {
           $this->db->where("user_type",$user_type); 
        }

        $this->db->where("company_id",$company_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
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

    public function getSelectedDepartmentLocation($user_id)
    {
        $res = $this->db->query("SELECT group_concat(department_id) as department_id, group_concat(location_id) as location_id FROM user_department_locations where user_id = '".$user_id."'");

        if($res->num_rows() > 0)
        {
            return $res->result()[0];
        }
        else
        {
            return false;
        }
    }

    public function oldpasswordcheck($user_id,$password)
    {
        $res_login = $this->db
                ->where('user_id', trim($user_id))
                ->where('password', trim($password))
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
    
    public function getUserSelectedDepartmentName($user_id)
    {
        $res = $this->db->query("SELECT group_concat(department_name) as department_name FROM departments WHERE department_id IN (SELECT department_id FROM $this->table_user_department_locations where user_id = '".$user_id."' AND deleted_at ='0000-00-00 00:00:00')");

        if($res->num_rows() > 0)
        {
            return $res->result()[0]->department_name;
        }
        else
        {
            return false;
        }
    }
    public function getUserSelectedLocationName($user_id)
    {
        $res = $this->db->query("SELECT group_concat(location_name) as location_name FROM locations WHERE location_id IN (SELECT location_id FROM $this->table_user_department_locations where user_id = '".$user_id."' AND deleted_at ='0000-00-00 00:00:00')");
        
        if($res->num_rows() > 0)
        {
            return $res->result()[0]->location_name;
        }
        else
        {
            return false;
        }
    }

    public function UserListLoginWiseWeb()
    {
        $company_id = $this->session->userdata("company_data")['company_id'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $site_id = $this->session->userdata("is_user_logged_in")['SITE_ID'];

        if($user_role == 2){
            $this->db->where("company_id",$company_id);
        }else if($user_role == 3){
            $this->db->where("company_id",$company_id);
        }else if($user_role == 4){
            $this->db->where("site_id",$site_id);
        }else if($user_role == 5){
            $this->db->where("plant_id",$plant_id);
        }else if($user_role == 6){
            $this->load->model("DashboardModel");
            $user_department_locations = $this->DashboardModel->getUserDepartmentLocation($user_id);
            $user_departments = $user_department_locations->department_id;
            $user_locations = $user_department_locations->location_id;
            $this->db->where("user_id IN (SELECT user_id FROM user_department_locations WHERE location_id IN (".$user_locations."))");
        }
        
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("user_status",0);
        $this->db->where("user_type","Operator");
        $this->db->where("(user_role = 3 OR user_role = 5 OR user_role = 6)");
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

    public function getUserGroupsAndModules($module_id)
    {   
        if($module_id){
            $module_id = implode(',',array_filter(explode(',',$module_id)));
        }

        $res = $this->db->query("SELECT group_concat(module_name) as module_name FROM modules WHERE module_id IN (".$module_id.")");
        
        if($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return false;
        }
    }

    public function getPlantAdmins($company_id){

        $userlist = $this->db->query("SELECT CONCAT(firstname,' ',lastname) as name,user_id FROM users WHERE company_id = '".$company_id."' AND user_role = 5 AND deleted_at = '0000-00-00 00:00:00' AND user_status = 0");

        if($userlist->num_rows() > 0){
            return $userlist->result();
        }else{
            return array();
        }
    }
    
    public function getUsernamesFromIds($userids){
        if(!$userids){
            return "";
        }
        $userids = trim($userids,",");
        $userlist = $this->db->query("SELECT GROUP_CONCAT(CONCAT(firstname,' ',lastname)) as name,user_id FROM users WHERE user_id IN ($userids) AND deleted_at = '0000-00-00 00:00:00'");
        if($userlist->num_rows() > 0){
            return $userlist->row()->name;
        }else{
            return "";
        }
    }

    public function getUserdataFromIds($userids)
    {
        if(!$userids){
            return "";
        }
        $userids = trim($userids,",");
        $userlist = $this->db->query("SELECT CONCAT(CONCAT(firstname,' ',lastname)) as name,user_id,user_type FROM users WHERE user_id IN ($userids) AND deleted_at = '0000-00-00 00:00:00' AND user_status = 0");
        if($userlist->num_rows() > 0){
            return $userlist->result();
        }else{
            return array();
        }
    }

    public function getUserdataFromId($user_id){
        if(!$user_id){
            return "";
        }
        $userlist = $this->db->query("SELECT CONCAT(firstname,' ',lastname) as name,user_id,user_type,mobile_number FROM users WHERE user_id = ".$user_id."");
        if($userlist->num_rows() > 0){
            return $userlist->row();
        }else{
            return "";
        }
    }
	
	public function getUserEmailFromIds($userids)
    {
        if(!$userids){
            return "";
        }
        $userids = trim($userids,",");
		$userlist = $this->db->query("SELECT GROUP_CONCAT(CONCAT(email)) as email,user_id FROM users WHERE user_id IN ($userids)");
        if($userlist->num_rows() > 0){
            return $userlist->row()->email;
        }else{
            return "";
        }
		
    }
    public function getUserResources($user_id = 0){
        $this->db->select("*");
        $this->db->from('locations l');
        $this->db->join('user_department_locations dt','dt.location_id=l.location_id');
        $this->db->where('dt.user_id',$user_id);
        $res = $this->db->get();

        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function getUserlistResponsiblity($array_arg){
        $sql = "SELECT CONCAT(firstname,' ',lastname) as name,user_id,user_type FROM users where company_id = '".$array_arg['company_id']."' AND (user_role > 2 AND user_role !=4) AND deleted_at = '0000-00-00 00:00:00' AND user_status = 0";
        if($array_arg['module_id']){
            $sql .= " AND (FIND_IN_SET('".$array_arg['module_id']."', user_modules))";//OR user_modules = ''
        }
        //@kiran@07072023 - based on area selection set NC userlist
        if($array_arg['area_id']):
            $sql .=" AND user_id IN (SELECT user_id FROM user_areas WHERE area_id = '".$array_arg['area_id']."')";
        endif;
        if(isset($array_arg['formdata']) && $array_arg['formdata']):
            $fvf_nc_users = $array_arg['formdata']->fvf_nc_users;
            //if(!$array_arg['area_id'] && $fvf_nc_users)://@kiran@25042024#areawisencusers
            if($fvf_nc_users)://@kiran@25042024#areawisencusers
                $sql .= " AND (user_id IN (".$fvf_nc_users."))";
            endif;
        endif;
        /*if(isset($array_arg['formdata']) && $array_arg['formdata']) {
            $fvf_nc_users = $array_arg['formdata']->fvf_nc_users;
            $sql .= " AND (user_id IN (".$fvf_nc_users."))";
            
            //check area assigned to user
            if($array_arg['area_id']):
                $sql .=" AND user_id IN (SELECT user_id FROM user_areas WHERE area_id = '".$array_arg['area_id']."')";
            endif;
        }*/
        $res = $this->db->query($sql);
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }  







    public function getNcuserLists(){

         $sql = "SELECT CONCAT(`firstname`,' ',`lastname`) as name, `email` FROM `users` WHERE (user_role > 2 AND user_role !=4) AND deleted_at = '0000-00-00 00:00:00' AND user_status = 0"; 
         

         $res = $this->db->query($sql);
         if($res->num_rows() > 0)
         {
            return $res->result();
         }
         else{
            return array();
         }
    }




    public function getDistictCompanyIdLists(){

         $sql = "SELECT DISTINCT(`company_id`) FROM `users` GROUP BY `company_id`"; 
         $res = $this->db->query($sql);
         if($res->num_rows() > 0)
         {
            return $res->result();
         }
         else{
            return array();
         }
    
    }


    public function getAllModuleIdLists($company_id){

        $sql = "SELECT `module_id` FROM `modules` WHERE `company_id` = ".$company_id;
        $res = $this->db->query($sql);
        if($res->num_rows() > 0)
         {
            return $res->result();
         }
         else{
            return array();
         }
    }

    

    public function saveGenerateJwtToken($tokenData){
        $token = AUTHORIZATION::generateToken($tokenData);
        $res = $this->db->query("UPDATE users SET Authorization = '".$token."' WHERE user_id = '".$tokenData['user_id']."'");
        return $token;
    }

    public function validateIsWebViewCall($arg){
        $is_web_view = $this->session->userdata("is_user_logged_in")['is_web_view'];
        if( (!$arg['module_id'] || !$arg['Authorization']) && !$is_web_view ){
            return false;
        }
        if($is_web_view){
            return true;
        }
        $is_valid  = AUTHORIZATION::validateToken($arg['Authorization']);
        if(!$is_valid){
            return false;
        }
        $module_data = $this->Sitefunction->fetchData("modules",array("module_id"=>$arg['module_id']),"module_id,module_name,module_type,company_id")[0] ?? "";
        $module_session = $this->session->userdata("is_user_logged_in");
        $module_session['module_id'] = $module_data->module_id;
        $module_session['module_insert_id'] = $module_data->module_id;
        $module_session['module_name'] = $module_data->module_name;
        $module_session['module_type'] = $module_data->module_type;
        $module_session['is_web_view'] = 1;

        $company_data = $this->CommonConnectionModel->getIdWiseData("companies","company_id",$module_data->company_id);
        $company_session = array("company_id"=>$company_data->company_id,"company_name"=>$company_data->company_name,"company_logo"=>$company_data->company_logo,"super_dashboard_status"=>$company_data->super_dashboard_status);
        $this->session->set_userdata('company_data' ,$company_session);

        $this->session->set_userdata('is_user_logged_in' ,$module_session);
        return true;
    }

    public function userAssignedAreas($user_id){
        $userareas = $this->db->query("SELECT GROUP_CONCAT(area_id) as area_assigned,user_id FROM user_areas WHERE user_id = $user_id AND deleted_at IS NULL");
        if(!$userareas->num_rows() > 0){
            return "";
        }
        return $userareas->row();
    }
    public function userAssignedPlants($user_id){
        $userplants = $this->db->query("SELECT GROUP_CONCAT(plant_id) as plant_assigned,user_id,GROUP_CONCAT(DISTINCT site_id) as sites_assigned FROM user_plants WHERE user_id = $user_id AND deleted_at = '0000-00-00 00:00:00'");
        if(!$userplants->num_rows() > 0){
            return "";
        }
        return $userplants->row();
    }
    /*  Get user assigned Lines List
    *   Created By: Vipin
    *   Created At: 03july2023
    */
    public function userAssignedLines($user_id){
        $userareas = $this->db->query("SELECT GROUP_CONCAT(line_id) as line_assigned,user_id FROM user_lines WHERE user_id = $user_id AND deleted_at IS NULL");
        if(!$userareas->num_rows() > 0){
            return "";
        }
        return $userareas->row();
    }
    public function departmentList_plant_wise($plant_id)
    {
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        if(!empty($plant_id)){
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
    }

    public function lineList_department_wise($department_id)
    {
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        if(!empty($department_id)){
            $this->db->select('*');
            $this->db->where_in("department_id",$department_id);
            // if($user_role == 6){
            //     $this->db->where("department_id IN (SELECT department_id FROM user_department_locations WHERE user_id = '".$user_id."')");
            // }
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $this->db->where("status",0);
            $res = $this->db->get("lines");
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

    /* New digital twin : Kiran : 16-09-22 */
    public function usersListDigitalTwinNew($arg){
        //show users mapped with modules and site #Vipin@13Dec2023
        if($arg['user_role'] == 5){
            $admin_data = $this->db->select('user_modules')->get_where('users',array('user_id' => $this->user_id))->row_array();
            //@maulik@05092024 - // Exclude user roles 7 and 5
            $this->db->where_not_in("user_role", [7, 5]); 
            $this->db->group_start();
            if($arg['site_id']){
                $this->db->where("site_id",$arg['site_id']);
            }
            $admin_modules = explode(',', $admin_data['user_modules']);
            foreach ( $admin_modules as $admin_module) {
                $this->db->or_where("FIND_IN_SET('$admin_module', user_modules) > 0");
            }
            $this->db->group_end();
        }
        // @maulik@19072024 If user_role is 7, exclude users with user_role 7 from the list
        if ($arg['user_role'] == 7) {
            $this->db->where("user_role <>", 7);
        }
        //end@maulik
        // @maulik@12092024 ##user role search
        $this->db->join('user_role', 'user_role.role_id = users.user_role', 'left');
        $this->db->select("users.*, user_role.role_name as user_role_name, (SELECT GROUP_CONCAT(module_name) FROM modules WHERE FIND_IN_SET(module_id, users.user_modules) AND deleted_at = '0000-00-00 00:00:00') as user_modules_name");
        $this->db->where("company_id",$arg['company_id']);
        //commented by Vipin@13Dec2023
        // if($arg['site_id'] && $arg['user_role'] == 5){
        //     $this->db->where("site_id",$arg['site_id']);
        // }
        // @maulik@08112024 - ## add user_id field also when search user with their id
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        if($arg['searchValue']){
            $this->db->having("(user_id LIKE '%".$arg['searchValue']."%' OR firstname LIKE '%".$arg['searchValue']."%' OR lastname LIKE '%".$arg['searchValue']."%' OR CONCAT(firstname,' ',lastname) LIKE '%".$arg['searchValue']."%' OR email LIKE '%".$arg['searchValue']."%' OR employee_id LIKE '%".$arg['searchValue']."%' OR user_modules_name LIKE '%".$arg['searchValue']."%' OR user_type LIKE '%".$arg['searchValue']."%' OR user_role.role_name LIKE '%".$arg['searchValue']."%')");
        }
        if($arg['is_limit']){
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }
        if($arg['user_id']){
            $this->db->where("user_id",$arg['user_id']);
        }
        $this->db->where("user_role > ",2);
        $this->db->order_by('user_id','DESC');
        $res = $this->db->get('users');

        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();

        if($arg['is_total']){
            return count($result);
        }

        $data = array();
        foreach($result as $value):
            $value->name = $value->firstname." ".$value->lastname;
            $value->user_role_name = $this->Sitefunction->fetchData("user_role",array("role_id"=>$value->user_role),"role_name")[0]->role_name ?? "";
            $value->user_qrcode_url = $value->user_qrcode && file_exists(QR_CODE_PATH."users/".$value->user_qrcode) ? site_url().QR_CODE_PATH."users/".$value->user_qrcode : "";
            $data[] = $value;
        endforeach;

        return $data;
    }
    public function resourcesFromUserModules($arg){
        if(!$arg['user_modules']){
            return array();
        }
        $this->db->select("location_id as resource_id,location_name as resource_name");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("location_status",1);
        $this->db->where("location_id IN (SELECT location_id FROM machine_maps WHERE module_id IN (".$arg['user_modules'].") AND deleted_at = '0000-00-00 00:00:00')");
        $res = $this->db->get('locations');
        if (!$res->num_rows() > 0){
            return array();
        }
        return $res->result();
    }
    /*END*/ 




    public function SubUsersListDigitalTwinNew($arg){
        
        $this->db->select("id,firstname,lastname,email,phone,is_assigned,created_at,updated_at");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        
        if($arg['searchValue']){
            $this->db->having("(firstname LIKE '%".$arg['searchValue']."%' OR lastname LIKE '%".$arg['searchValue']."%' OR CONCAT(firstname,' ',lastname) LIKE '%".$arg['searchValue']."%' OR email LIKE '%".$arg['searchValue']."%')");
        }
        if($arg['is_limit']){
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }
        /*if($arg['id']){
            $this->db->where("id",$arg['id']);
        }*/
        //$this->db->where("user_role > ",2);
        $this->db->order_by('id','DESC');
        $res = $this->db->get('signup_temp');

        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();

        if($arg['is_total']){
            return count($result);
        }

        $data = array();
        foreach($result as $value):
            $value->name = $value->firstname." ".$value->lastname;
            $data[] = $value;
        endforeach;

        return $data;
    }

    public function getUsernamesFromIdsNew($userids)
    {
        if (!$userids) {
            return "";
        }
        $userids = trim($userids,",");
        $userlist = $this->db->query("SELECT GROUP_CONCAT(CONCAT(firstname,' ',lastname)) as name,user_id FROM users WHERE user_id IN ($userids) AND deleted_at = '0000-00-00 00:00:00'");
        if ($userlist->num_rows() > 0) {
            return $userlist->row()->name;
        } else {
            return "";
        }
    }
    /*@Nilesh @05-01-2024*/
    /*get module wise users list */
    public function get_users_module_wise($module_id,$user_role = 3,$user_ids = ""){
        $this->db->select("user_id,CONCAT(firstname,' ',lastname) as name,user_type,user_role");
        $this->db->from("users");
        $this->db->where("FIND_IN_SET('".$module_id."', `user_modules`)");
        $this->db->where("user_status",0);
        if(!empty($user_ids)){
            $this->db->where_in("user_id",$user_ids);
        }
        $this->db->where("user_role",$user_role);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("firstname",'ASC');
        $res = $this->db->get();
        return $res->num_rows() > 0 ? $res->result() : array();
    }
    /*get selected users list */
    public function getActiveUsers($userids){
        $this->db->select("GROUP_CONCAT(CONCAT(firstname,' ',lastname)) as name");
        $this->db->from("users");
        $this->db->where_in("user_id",explode(",",$userids));
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get();
        return $res->num_rows() > 0 ? $res->row()->name : "";
    }
    public function getSelectedUsers($userids){
        $this->db->select("user_id,CONCAT(firstname,' ',lastname) as name");
        $this->db->from("users");
        $this->db->where_in("user_id",explode(",",$userids));
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get();
        return $res->num_rows() > 0 ? $res->result() : array();
    }
    /*end*/

    // @maulik@06082024 - modified code
    public function loginWithExtenralDB($email, $password)
    {
        $arg = array(
            "db_host"=>DFOS_DB_HOST,
            "db_user"=>DFOS_DB_USER,
            "db_password"=>DOFS_DB_PASSWORD,
            "db_name"=>DFOS_DB_NAME
        );

        $connection = $this->get_connection($arg);
        if($connection)
        {
            $email = trim($email);
            $password = trim($password);
            $parts = explode('@', $email);
            $domain = isset($parts[1])?$parts[1]:false;
            $domain_id = false;
            if ($domain) {
                // Check if the domain is present in the email_domains table
                $domainQuery = "SELECT id FROM email_domains WHERE domain = '$domain' AND deleted_at IS NULL";
                $domainResult = $connection->query($domainQuery);
                $domainResult = $domainResult->num_rows() > 0 ? $domainResult->row() : "";
                $domain_id = $domainResult->id;
            }

            $serverDataQuery = "SELECT * FROM database_server_data where is_used_for_oauth_login = 1";
            if ($domain_id) {
                $serverDataQuery .= " AND FIND_IN_SET('$domain_id', domain_ids) > 0";
            }

            $serverData = $connection->query($serverDataQuery);
            $serverData = $serverData->num_rows() > 0 ? $serverData->result() : "";

            if(empty($serverData))
            {
                $serverDataQuery = "SELECT * FROM database_server_data where is_used_for_oauth_login = 1 AND domain_ids = ''";
                $serverData = $connection->query($serverDataQuery);
                $serverData = $serverData->num_rows() > 0 ? $serverData->result() : "";
            }

            if(!empty($serverData))
            {
                foreach($serverData as $server)
                {
                    $arg = array(
                        "db_host"=>$server->server_host ?? '',
                        "db_user"=>$server->server_user ?? '',
                        "db_password"=>$server->server_password ?? '',
                        "db_name"=>$server->server_database ?? '',
                    );

                    $prodDb = $this->get_connection($arg);
                    
                    if($prodDb)
                    {
                        $prodDb->select("user_id,firstname,lastname,email,user_avatar,user_type,mobile_number,company_id");
                        $prodDb->where("password",$password);
                        $prodDb->where("(email = '".$email."' OR unique_id = '".$email."' OR employee_id = '".$email."')");
                        $prodDb->where("user_status",0);
                        $prodDb->where("deleted_at","0000-00-00 00:00:00");
                        $res = $prodDb->get("users");

                        if($res->num_rows() > 0){
                            return $res->row();
                        }
                    }
                }
            }
        }
        return false;
    }


    // mitesh code : working fine  
    // public function loginWithExtenralDB06082024($email, $password)
    // {
    //     $arg = array(
    //         "db_host"=>DFOS_DB_HOST,
    //         "db_user"=>DFOS_DB_USER,
    //         "db_password"=>DOFS_DB_PASSWORD,
    //         "db_name"=>DFOS_DB_NAME
    //     );

    //     $connection = $this->get_connection($arg);
    //     if($connection)
    //     {
    //         $email = trim($email);
    //         $password = trim($password);
    //         $parts = explode('@', $email);
    //         $domain = isset($parts[1])?$parts[1]:false;

    //         $serverDataQuery = "SELECT * FROM database_server_data where is_used_for_oauth_login = 1";

    //         if($domain)
    //         {
    //             $serverDataQuery .= " AND FIND_IN_SET('$domain', server_domain) > 0";
    //         }

    //         $serverData = $connection->query($serverDataQuery);
    //         $serverData = $serverData->num_rows() > 0 ? $serverData->result() : "";

    //         if(empty($serverData))
    //         {
    //             $serverDataQuery = "SELECT * FROM database_server_data where is_used_for_oauth_login = 1 AND server_domain = ''";
    //             $serverData = $connection->query($serverDataQuery);
    //             $serverData = $serverData->num_rows() > 0 ? $serverData->result() : "";
    //         }

    //         if(!empty($serverData))
    //         {
    //             foreach($serverData as $server)
    //             {
    //                 $arg = array(
    //                     "db_host"=>$server->server_host ?? '',
    //                     "db_user"=>$server->server_user ?? '',
    //                     "db_password"=>$server->server_password ?? '',
    //                     "db_name"=>$server->server_database ?? '',
    //                 );

    //                 $prodDb = $this->get_connection($arg);
                    
    //                 if($prodDb)
    //                 {
    //                     $prodDb->select("user_id,firstname,lastname,email,user_avatar,user_type,mobile_number,company_id");
    //                     $prodDb->where("password",$password);
    //                     $prodDb->where("(email = '".$email."' OR unique_id = '".$email."' OR employee_id = '".$email."')");
    //                     $prodDb->where("user_status",0);
    //                     $prodDb->where("deleted_at","0000-00-00 00:00:00");
    //                     $res = $prodDb->get("users");

    //                     if($res->num_rows() > 0){
    //                         return $res->row();
    //                     }
    //                 }
    //             }
    //         }
    //     }
    //     return false;
    // }
    public function get_connection($arg = [])
    {
        $external_db_config = array(
            'hostname' => $arg['db_host'] ?? '',
            'username' => $arg['db_user'] ?? '',
            'password' => $arg['db_password'] ?? '',
            'database' => $arg['db_name'] ?? '',
            'dbdriver' => 'mysqli',  // or any other supported driver
            'dbprefix' => '',
            'pconnect' => FALSE,
            'db_debug' => FALSE,
            'cache_on' => FALSE,
            'cachedir' => '',
            'char_set' => 'utf8',
            'dbcollat' => 'utf8_general_ci',
            'swap_pre' => '',
            'encrypt' => FALSE,
            'compress' => FALSE,
            'stricton' => FALSE,
            'failover' => array(),
            'save_queries' => TRUE
        );
        // Load the Database Utility class
        $this->load->database();

        // Initialize a new database connection
        $external_db = $this->load->database($external_db_config, TRUE);

        // Check if the database connection is successful
        if ($external_db->initialize()) {
            return $external_db;
        } else {
            return false;
        }
    }

    /*
    ** function to save selected module id of user 
    ** Aim : To redirect user to intented (Previous) url after logged in, during that time have to get this stored
    ** module id of user and then save that module id into session so that remaining flow can work smoothly
    */
    public function setSessionModuleId($userId,$moduleId)
    {
        $this->db->where('user_id', $userId);
        $this->db->update($this->table_users, array('web_session_module_id' => $moduleId));
    }

    public function getSessionModuleId($userId)
    {
        $this->db->select('web_session_module_id');
        $this->db->from($this->table_users);
        $this->db->where('user_id', $userId);
        return $this->db->get()->row();
    }

    //@kiran@20062024#userAdminModule - Check Login User Is Module Admin of current module
    public function checkModuleAdmin(){
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        if($user_role == 2)return true;//Company Admin
        if($user_role == 3)return false;//Normal User
        if($user_id && $module_id && ($user_role == 5 || $user_role == 7)): // @#ITADMINCHANGES @maulik@18072024 - add it admin role same as normal admin
            $loginData = $this->Sitefunction->fetchData("users",["user_id"=>$user_id],"user_admin_modules")[0] ?? false;
            $adminModules = $loginData->user_admin_modules ? array_filter(explode(',',$loginData->user_admin_modules)) : false;
            if($adminModules && !in_array($module_id,$adminModules)):
                return false; // This module is not assigned to current login user....
            endif;
        endif;
        return true;
    }
    //End@kiran@20062024

    // @maulik@02082024 - get server names from database_server_data db
    public function getServerNames()
    {
        $arg = array(
            "db_host"=>DFOS_DB_HOST,
            "db_user"=>DFOS_DB_USER,
            "db_password"=>DOFS_DB_PASSWORD,
            "db_name"=>DFOS_DB_NAME
        );
        $connection = $this->get_connection($arg);
        if($connection)
        {
            $serverDataQuery = "SELECT * FROM database_server_data";
            
            $serverData = $connection->query($serverDataQuery);
            $serverData = $serverData->num_rows() > 0 ? $serverData->result() : "";
            return $serverData ?? [];
        }
    }

    public function getDomainsList()
    {
        $arg = array(
            "db_host"=>DFOS_DB_HOST,
            "db_user"=>DFOS_DB_USER,
            "db_password"=>DOFS_DB_PASSWORD,
            "db_name"=>DFOS_DB_NAME
        );
        $connection = $this->get_connection($arg);
        if($connection)
        {
            $serverDataQuery = "SELECT * FROM email_domains where deleted_at IS NULL order by id desc";
            
            $serverData = $connection->query($serverDataQuery);
            $serverData = $serverData->num_rows() > 0 ? $serverData->result() : "";
            return $serverData ?? [];
        }
    }

    public function getDomainById($domain_id)
    {
        $arg = array(
            "db_host"=>DFOS_DB_HOST,
            "db_user"=>DFOS_DB_USER,
            "db_password"=>DOFS_DB_PASSWORD,
            "db_name"=>DFOS_DB_NAME
        );
        $connection = $this->get_connection($arg);
        if($connection)
        {
            $serverDataQuery = "SELECT * FROM email_domains where id = $domain_id";
            
            $serverData = $connection->query($serverDataQuery);
            $serverData = $serverData->num_rows() > 0 ? $serverData->row() : "";
            return $serverData ?? [];
        }
    }
    // end@maulik

}

?>