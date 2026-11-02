<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class DigitalTwinNewUserController extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        // error_reporting(E_ALL);
        // ini_set('display_errors', '1');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->site_id = $this->session->userdata("is_user_logged_in")['SITE_ID'];
        $this->UserPersona->blockDirectAccessIfHidden('man_digital_twin', 'man_digital_twin_hide_from_sidebar'); //@mitesh@24082026#hideFromSidebar
    }

    public function digitalTwinUsers()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed
        $data['active_twin'] = 'man';
        $data['module_list'] = $this->ModuleModel->getModulesFromCompanyIds(array('id' => $this->company_id));
        $this->load->view("digital_twin_new/users/digital_twin_user", $data);
    }

    public function usersFilter()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed

        $postData = $this->input->post();

        ## Read value
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length']; // Rows display per page
        $columnIndex = $postData['order'][0]['column']; // Column index
        $columnName = $postData['columns'][$columnIndex]['data']; // Column name
        $searchValue = $postData['search']['value']; // Search value
        $module = $postData['module'] ?? '';    //search module

        $arg_total = array("company_id" => $this->company_id, "site_id" => $this->site_id, "user_role" => $this->user_role, "is_total" => 1, "module" => $module);
        $totalRecords = $this->User->usersListDigitalTwinNew($arg_total);
        //print_r($this->db->last_query()); die;

        $arg = array("company_id" => $this->company_id, "site_id" => $this->site_id, "searchValue" => $searchValue, "is_limit" => 1, "rowperpage" => $rowperpage, "start" => $start, "user_role" => $this->user_role, "module" => $module);
        $records = $this->User->usersListDigitalTwinNew($arg);

        $arg['is_limit'] = 0;
        $arg['is_total'] = 1;
        $totalRecordsWithFilter = $this->User->usersListDigitalTwinNew($arg);

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter,
            "aaData" => $records
        );
        echo json_encode($response);
    }

    //@udit@01072025#389429 - Digital Twin Welcome email Mail to be triggered on Send Email Button to users
    public function sendDigitalTwinWelcomeEmail()
    {
        try {

            $user_id = $this->input->post("user_id");

            $user_data = $this->Sitefunction->fetchData("users", array("user_id" => $user_id))[0] ?? "";
            if (!$user_data) :
                return false;
            endif;

            //@kiran@22082026#passwordHashMigration - password is now a one-way bcrypt hash and can no longer be included in the welcome email; user must use "Forgot password" to set one
            $this->load->model('v3/BotModel');
            $botdataarg = array(
                "user_id" => $user_id,
                "url" => site_url()
            );
            $result = $this->BotModel->sendMailUserBotStatic($botdataarg);
            if (!$result) {
                return false;
            }
            return true;
        } catch (Exception $e) {
            return false;
        }
    }






    public function digitalTwinSubUsers()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed
        $data['active_twin'] = 'subusers';
        $this->load->view("digital_twin_new/users/digital_twin_subuser", $data);
    }



    public function SubUsersFilter()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(array(1, 2, 5, 7)); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed
        $postData = $this->input->post();

        ## Read value
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length']; // Rows display per page
        $columnIndex = $postData['order'][0]['column']; // Column index
        $columnName = $postData['columns'][$columnIndex]['data']; // Column name
        $searchValue = $postData['search']['value']; // Search value

        $arg_total = array("company_id" => $this->company_id, "site_id" => $this->site_id, "user_role" => $this->user_role, "is_total" => 1);
        $totalRecords = $this->User->SubUsersListDigitalTwinNew($arg_total);

        $arg = array("company_id" => $this->company_id, "site_id" => $this->site_id, "searchValue" => $searchValue, "is_limit" => 1, "rowperpage" => $rowperpage, "start" => $start, "user_role" => $this->user_role);
        $records = $this->User->SubUsersListDigitalTwinNew($arg);

        $arg['is_limit'] = 0;
        $arg['is_total'] = 1;
        $totalRecordsWithFilter = $this->User->SubUsersListDigitalTwinNew($arg);

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter,
            "aaData" => $records
        );
        echo json_encode($response);
    }

    public function userMapView()
    {
        $user_id = $this->input->get("user_id");
        if (!$user_id) {
            return;
        }

        $arg = array("company_id" => $this->company_id, "user_id" => $user_id);
        $user_data = $this->User->usersListDigitalTwinNew($arg)[0] ?? "";
        if (!$user_data) {
            return;
        }

        $resource_list = $this->User->resourcesFromUserModules(array("user_id" => $user_id, "user_modules" => $user_data->user_modules));
        $module_list = $this->ModuleModel->getModulesFromCompanyIds(array('id' => $this->company_id));

        // echo $this->db->last_query();exit;
        // @maulik@29-08-2024 ##Userpersona
        $user_group = $this->Sitefunction->fetchData("user_persona_groups", array("company_id" => $this->company_id, "deleted_at" => Null), "id,name");

        $data['module_list'] = $module_list;
        $data['resource_list'] = $resource_list;
        $data['user_data'] = $user_data;
        $data['user_group'] = $user_group; // @maulik@29-08-2024 ##Userpersona

        $this->load->view("digital_twin_new/users/user_map_new", $data);
    }
    // @Nilesh@10072024##modules wise resources list 
    public function getModulesWiseResources()
    {
        $modules_ids = $this->input->get("modules_ids");
        $resource_list = "";
        if (!empty($modules_ids)) {
            $resource_list = $this->SitefunctionIot->get_modules_wise_resource($modules_ids);
        }
        echo json_encode($resource_list);
        exit;
    }
    // end
    public function userSiteMapView()
    {
        $user_id = $this->input->get("user_id");
        $company_id = $this->session->userdata('company_data')['company_id'];
        $user_data = $this->Sitefunction->getIdWiseData("users", "user_id", $user_id);
        $site_list = $this->Sitefunction->fetchData("sites", array("company_id" => $company_id, "deleted_at" => '0000-00-00 00:00:00'), "site_id,site_name");
        $user_data = $user_data;
        $assigned_data = $this->User->userAssignedAreas($user_id);
        $user_data->assigned_areas = $assigned_data->area_assigned ?? "";
        $this->load->view("digital_twin_new/users/user_site_map_new", ["user_id" => $user_id, "user_data" => $user_data, "site_list" => $site_list]);
    }
    public function userPlantMapView()
    {
        /*$user_id = $this->input->get("user_id");
        $company_id = $this->session->userdata('company_data')['company_id'];
        $user_data = $this->Sitefunction->getIdWiseData("users","user_id",$user_id);
        $site_list = $this->Sitefunction->fetchData("sites",array("company_id"=>$company_id,"deleted_at"=>'0000-00-00 00:00:00'),"site_id,site_name");
        $user_plants = $this->Sitefunction->getIdWiseDataAllData("user_plants","user_id",$user_id);
        $plant_list = $this->SitefunctionIot->get_data_by_id("plants","site_id",$user_data->site_id,"*",array("deleted_at"=>"0000-00-00 00:00:00","plant_status"=>"0"));
        $user_area = $this->SitefunctionIot->get_data_by_id("user_areas","user_id",$user_id,"GROUP_CONCAT(area_id) AS area_ids",array(),"","","","row");
        $selected_area = !empty($user_area) && !empty($user_area->area_ids) ? explode(",",$user_area->area_ids) : array();
        $user_data = $user_data;
        $assigned_data = $this->User->userAssignedPlants($user_id);
        $user_data->assigned_plants = $assigned_data->plant_assigned ?? "";
        $assigneduser_data = $this->User->userAssignedAreas($user_id);
        $user_data->assigned_areas = $assigneduser_data->area_assigned ?? "";
        $this->load->view("digital_twin_new/users/user_plant_map_new",["user_id"=>$user_id,"user_data"=>$user_data,"site_list"=>$site_list,'user_plants'=>$user_plants,'plant_list'=>$plant_list,'selected_area'=>$selected_area]);*/

        //New code kiran 28022023
        $user_id = $this->input->get("user_id");
        $user_data = $this->Sitefunction->fetchData("users", array("user_id" => $user_id), "user_id,site_id,firstname,lastname")[0] ?? "";
        if (!$user_data) {
            return false;
        }

        $assigned_data = $this->User->userAssignedPlants($user_id);
        $sites = $this->Sitefunction->fetchData("sites", array("company_id" => $this->company_id, "deleted_at" => "0000-00-00 00:00:00"), "site_id,site_name");
        $all_plants = array();
        if (!empty($assigned_data->sites_assigned)) {
            $sites_assigned_array = explode(',', $assigned_data->sites_assigned);
            $all_plants = $this->db->where_in("site_id", $sites_assigned_array)->get_where("plants", array("plant_status" => 0, "deleted_at" => "0000-00-00 00:00:00"))->result();
        }
        $user_plants = $this->Sitefunction->fetchData("user_plants", array("user_id" => $user_id));
        $user_area = $this->SitefunctionIot->get_data_by_id("user_areas", "user_id", $user_id, "GROUP_CONCAT(area_id) AS area_ids", array(), "", "", "", "row");
        $selected_area = $user_area->area_ids ? explode(",", $user_area->area_ids) : array();

        $user_line = $this->SitefunctionIot->get_data_by_id("user_lines", "user_id", $user_id, "GROUP_CONCAT(line_id) AS line_ids", array(), "", "", "", "row");
        $selected_line = $user_line->line_ids ? explode(",", $user_line->line_ids) : array();

        $data['user_id'] = $user_id;
        $data['user_data'] = $user_data;
        $data['assigned_data'] = $assigned_data;
        $data['sites'] = $sites;
        $data['user_plants'] = $user_plants;
        $data['selected_area'] = $selected_area;
        $data['selected_line'] = $selected_line;
        $data['all_plants'] = $all_plants;
        // echo '<pre>';
        // print_r($data);
        $this->load->view("digital_twin_new/users/user_plant_map_new", $data);
    }

    public function userAddView()
    {
        $user_id = $this->input->get('user_id');
        $data['user_id'] = $user_id;
        $data['module_list'] = $this->ModuleModel->getModulesFromCompanyIds(array('id' => $this->company_id));
        $data['is_mobile_verified'] = false;
        $data['masked_mobile'] = '';

        if ($user_id) {
            $user_data = $this->Sitefunction->fetchData("users", array("user_id" => $user_id))[0] ?? "";
            $user_data->user_modules = $user_data->user_modules ? explode(',', $user_data->user_modules) : array();
            //@kiran@22082026#passwordHashMigration - password is now a one-way bcrypt hash and can't be decrypted for display; admin must re-enter a password on every edit
            $user_data->password_de = '';
            $data['user_data'] = $user_data;

            $this->load->model('OtpServiceModel');
            if (!empty($user_data->mobile_number)
                && $this->OtpServiceModel->isMobileVerifiedViaOtpLogin($user_id)) {
                $data['is_mobile_verified'] = true;
                $data['masked_mobile'] = $this->OtpServiceModel->getMaskedMobileForUser($user_data);
            }
        }
        //#vipin@24Apr2024 
        $data['user_role'] = $this->user_role;
        //end
        //@kiran for emp id prefix feature
        // @maulik@20012025 ## show distinct role types dynamically from table
        $roleTypes = $this->db->distinct()
            ->select("role_type")
            ->from("users")
            ->where("role_type IS NOT NULL") // Exclude NULL values
            ->where("role_type != ''")     // Exclude blank values
            ->where("company_id", $this->company_id) // @maulik@27012025 - Add company id condition to get role types of current company
            ->get()
            ->result_array();
        $data['role_types'] = $roleTypes;
        $data['emp_id_prefix'] = $this->Sitefunction->fetchData("companies", array("company_id" => $this->company_id), "emp_id_prefix")[0]->emp_id_prefix ?? "";

        //start@mitesh@28082025#DigitalTwinDepartmentDesignationDropdown
        $userDesignations = $this->db->distinct()
            ->select("user_designation")
            ->from("users")
            ->where("user_designation IS NOT NULL") // Exclude NULL values
            ->where("user_designation != ''")     // Exclude blank values
            ->where("company_id", $this->company_id)
            ->get()
            ->result_array();
        $data['user_designations'] = $userDesignations;

        $userDepartment = $this->db->distinct()
            ->select("department")
            ->from("users")
            ->where("department IS NOT NULL") // Exclude NULL values
            ->where("department != ''")     // Exclude blank values
            ->where("company_id", $this->company_id)
            ->get()
            ->result_array();
        $data['user_departments'] = $userDepartment;
        //end@mitesh@28082025#DigitalTwinDepartmentDesignationDropdown

        $data['employee_salary_status'] = $this->SitefunctionIot->get_data_by_id("companies","company_id",$this->company_id,"employee_salary_status",array(),"","","","row")->employee_salary_status ?? 0;

        // echo "<pre>";print_r($data['employee_salary_status']); exit;

        $this->load->view("digital_twin_new/users/user_add_new", $data);
    }

    public function subUserAddView()
    {
        $user_id = $this->input->get('user_id');

        if ($user_id) {
            $data['user_id'] = $user_id;
            $data['company_list'] = $this->ModuleModel->getCompanyListFromUsersRole();
            //@kiran@22082026#passwordHashMigration - signup_temp.password is now a one-way bcrypt hash and can no longer be decrypted for display; userInsertFromTemporary() carries it straight through to users.password instead
            $user_data = $this->Sitefunction->fetchData("signup_temp", array("id" => $user_id))[0] ?? "";
            $data['user_data'] = $user_data;
        }
        $this->load->view("digital_twin_new/users/subuser_add_new", $data);
    }

    //@mitesh@02042025#UserLog
    public function showUserLog($user_id)
    {
        //Chagne 7 from 2 at below in canAcessDigitalTwin(2) for IT Admin test, Also change following line in file application/views/digital_twin_new/users/digital_twin_user.php
        //$showLogHistoryIcon = $this->user_role == 7?true:false;#2 = Company Admin

        $this->UrlAccessModel->canAcessDigitalTwin(2); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed

        $data['user'] = $this->Sitefunction->fetchDataSingleRow(
            "users",
            array(
                "user_id" => $user_id
            )
        );
        $query = "SELECT ul.*,CONCAT(u.firstname, ' ', u.lastname) AS changed_by_name,u.email as changed_by_email from operational_logs ul
                    JOIN users u ON u.user_id = ul.changed_by
                    WHERE ul.user_id={$user_id} 
                    ORDER BY ul.id desc";
        $result = $this->db->query($query)->result();

        // echo "<pre>";
        // print_r($data);
        // die;

        $data['log_data'] = $result;
        $data['active_twin'] = 'man';
        $this->load->view("digital_twin_new/users/user_log", $data);
    }
}
