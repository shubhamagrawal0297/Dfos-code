<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class CompanyController extends CI_Controller {

    protected $table_users = 'users';

    public function __construct(){
        parent::__construct();
        $this->load->model('User');
        $this->load->model('LogModal');
        $this->load->model('CompanyModel');
        
        $sessionUser = $this->session->userdata("is_user_logged_in");
        $sessionUser = is_array($sessionUser) ? $sessionUser : array();
        if (!isset($sessionUser['USER_ID'])) {
            redirect("login");
            die();
        }
        //@Nilesh@27112026## - A refresh redirect to login is an empty HTTP 200. Send a signed-in non-super-admin to the dashboard.
        if (isset($sessionUser['USER_ROLE']) && $sessionUser['USER_ROLE'] > 1) {
            $this->UrlAccessModel->allowAccessForSuperAdmin(array(1));
        }

        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
    }
    
    public function companyList()
    {
        $filterStatus = $this->input->get('filterStatus');
        $data['company_list'] = $this->CompanyModel->getCompanyList("companies","deleted");
        $data['filterStatus'] = $filterStatus;
        $this->load->view('company/company_list',$data);
    }
     public function companyAppUserList(){
        $data['active_twin'] = 'subusers';  
        $this->load->view("digital_twin_new/users/digital_twin_subuser",$data);
    } 
    
    public function companyResourcesList(){
        $company_id = $this->input->get("company_id");
        if($company_id){
            // $this->data['location_list'] = $this->Sitefunction->getIdWiseDeletedDataAllData("locations","company_id",$company_id);
            $this->data['location_list'] = $this->SitefunctionIot->get_data_by_id("locations","company_id",$company_id,"*",array("compatibility_status"=>"1","deleted_at !="=>"0000-00-00 00:00:00 "));
            $this->data['company_id'] = $company_id;
            $this->data['resource_type'] = 'deleted';
            $this->data['company_data'] = $this->Sitefunction->getIdWiseData("companies","company_id",$company_id);
            // echo "<pre>";print_r($this->data['company_data']);exit();
        }
        $this->load->view('company/resource_list',$this->data);
    }
    public function companyResourcesListNew(){
        $company_id = $this->input->get("company_id");
        if($company_id){
            // $this->data['location_list'] = $this->Sitefunction->getIdWiseDataAllData("locations","company_id",$company_id);
            $this->data['location_list'] = $this->SitefunctionIot->get_data_by_id("locations","company_id",$company_id,"*",array("compatibility_status"=>"1","deleted_at"=>"0000-00-00 00:00:00 "));
            $this->data['company_id'] = $company_id;
            $this->data['resource_type'] = 'active';
            $this->data['company_data'] = $this->Sitefunction->getIdWiseData("companies","company_id",$company_id);
        }
        $this->load->view('company/resource_list',$this->data);
    }
    public function updateResourceStatus($id)
    {
        if($id){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            // $this->Sitefunction->deleteData("tbl_company_jobs","id",$id);
            $this->Sitefunction->updateData("locations","location_id",$id,$deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function deleteResources($resource_id){
        $company_id = $this->input->get("company_id");
        if(!empty($resource_id)){
            $rowtable = "plc_floattable_".$resource_id;
            $booleantable = "plc_floattable_".$resource_id."_boolean_dashboard";
            $tabledashboard = "plc_floattable_".$resource_id."_dashboard";
            $temptable = "plc_floattable_".$resource_id."_temp";
            $countbool = "plc_floattable_".$resource_id."_countbool";
            $onchange = "plc_floattable_".$resource_id."_onchange";
            $plc_table_list = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list","resource_id",$resource_id);
            if(!empty($plc_table_list)){
                foreach ($plc_table_list as $key => $value) {
                    if(!empty($value->table_name_quarter_name)){
                        $this->SitefunctionIot->dropTable($value->table_name_quarter_name);
                    }
                }
            }
            $this->SitefunctionIot->dropTable($rowtable);
            $this->SitefunctionIot->dropTable($countbool);
            $this->SitefunctionIot->dropTable($onchange);
            $this->SitefunctionIot->dropTable($booleantable);
            $this->SitefunctionIot->dropTable($tabledashboard);
            $this->SitefunctionIot->dropTable($temptable);
            $this->SitefunctionIot->deleteData("ank_device_allocation","location_id",$resource_id);
            $this->SitefunctionIot->deleteData("ank_shift","location_id",$resource_id);
            $this->SitefunctionIot->deleteData("ank_tag_chart","resource_id",$resource_id);
            $this->SitefunctionIot->deleteData("ank_tags","resource_id",$resource_id);
            $this->SitefunctionIot->deleteData("ank_tags_graph_label","resource_id",$resource_id);
            $this->SitefunctionIot->deleteData("ank_tags_label","resource_id",$resource_id);
            $this->SitefunctionIot->deleteData("machine_maps","location_id",$resource_id);
            $this->SitefunctionIot->deleteData("machines","location_id",$resource_id);
            $this->SitefunctionIot->deleteData("locations","location_id",$resource_id);
            $this->SitefunctionIot->deleteData("plc_floattable_table_list","resource_id",$resource_id);
            $dataArray = array(
                "company_id" => $company_id,
                "resource_id" => $resource_id,
                "created_at" => CURRENT_DATETIME,
                "updated_at" => CURRENT_DATETIME
            );
            $this->Sitefunction->insertData("tbl_location_log",$dataArray);
            $this->session->set_flashdata('success', 'Deleted Successfully.');

        }
        redirect($_SERVER['HTTP_REFERER'],'refresh');
    }
    public function deleteMultipleResources(){
        $resource_ids = $this->input->get("resource_ids");
        if(!empty($resource_ids)){
            foreach ($resource_ids as $key => $resource_id) {
                $rowtable = "plc_floattable_".$resource_id;
                $booleantable = "plc_floattable_".$resource_id."_boolean_dashboard";
                $tabledashboard = "plc_floattable_".$resource_id."_dashboard";
                $temptable = "plc_floattable_".$resource_id."_temp";
                $countbool = "plc_floattable_".$resource_id."_countbool";
                $onchange = "plc_floattable_".$resource_id."_onchange";
                $plc_table_list = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list","resource_id",$resource_id);
                if(!empty($plc_table_list)){
                    foreach ($plc_table_list as $key => $value) {
                        if(!empty($value->table_name_quarter_name)){
                            $this->SitefunctionIot->dropTable($value->table_name_quarter_name);
                        }
                    }
                }


                $this->SitefunctionIot->dropTable($rowtable);
                $this->SitefunctionIot->dropTable($countbool);
                $this->SitefunctionIot->dropTable($onchange);
                $this->SitefunctionIot->dropTable($booleantable);
                $this->SitefunctionIot->dropTable($tabledashboard);
                $this->SitefunctionIot->dropTable($temptable);
                $this->SitefunctionIot->deleteData("ank_device_allocation","location_id",$resource_id);
                $this->SitefunctionIot->deleteData("ank_shift","location_id",$resource_id);
                $this->SitefunctionIot->deleteData("ank_tag_chart","resource_id",$resource_id);
                $this->SitefunctionIot->deleteData("ank_tags","resource_id",$resource_id);
                $this->SitefunctionIot->deleteData("ank_tags_graph_label","resource_id",$resource_id);
                $this->SitefunctionIot->deleteData("ank_tags_label","resource_id",$resource_id);
                $this->SitefunctionIot->deleteData("machine_maps","location_id",$resource_id);
                $this->SitefunctionIot->deleteData("machines","location_id",$resource_id);
                $this->SitefunctionIot->deleteData("locations","location_id",$resource_id);
                $this->SitefunctionIot->deleteData("plc_floattable_table_list","resource_id",$resource_id);
                $dataArray = array(
                    "company_id" => $company_id,
                    "resource_id" => $resource_id,
                    "created_at" => CURRENT_DATETIME,
                    "updated_at" => CURRENT_DATETIME
                );
                $this->Sitefunction->insertData("tbl_location_log",$dataArray);
                $this->session->set_flashdata('success', 'Deleted Successfully.');
            }
        }
        // redirect($_SERVER['HTTP_REFERER'],'refresh');
    }
    public function companyJobList()
    {
        $company_id = $this->input->get("company_id");
        if($company_id){
            $edit_data = $this->Sitefunction->getIdWiseData("companies","company_id",$company_id);
            $data['edit_data'] = $edit_data;
            $data['company_id'] = $company_id;
            $company_admindata = $this->CompanyModel->getCompanyAdminDetail($company_id);
            //@kiran@22082026#passwordHashMigration - password is now a one-way bcrypt hash and can't be decrypted; unused by views/company/job/job_list.php anyway
            $data['company_admindata'] = $company_admindata;
        }
        $data['company_list'] = $this->CompanyModel->getCompanyList("companies");
        $this->load->view('company/job/job_list',$data);
    }
    public function addJobType(){
        $job_id = $this->input->get("job_id");
        if(!empty($job_id) && $job_id > 0){
            $this->data['edit_data'] = $this->Sitefunction->getIdWiseData("tbl_company_job_type","id",$job_id);
        }
        $this->data['jobList'] = $this->Sitefunction->getIdWiseDataAllData("tbl_company_job_type","deleted_at","0000-00-00 00:00:00");
        // echo "<pre>";print_r($this->data);exit();
        $this->load->view('company/job/add_job_type',$this->data);
    }
    public function addJobsType(){
        $url = $_SERVER['HTTP_REFERER'];
        $job_url = $this->input->post('job_url');
        $job_type = $this->input->post('job_type');
        $id = $this->input->post('id');
        if(!empty($job_type) && !empty($job_url)){
            $dataArray =  array(
                "job_url"=>$job_url,
                "job_type" => $job_type,
                "job_status"=>"1",
                "updated_at"=>CURRENT_DATETIME
            );
            if(!empty($id) && $id > 0){
                $this->Sitefunction->updateData("tbl_company_job_type","id",$id,$dataArray);
                $this->session->set_flashdata("success","Updated Successfully");
                $url = "admin/company/job/type/add";
            }else{
                $dataArray['created_at'] = CURRENT_DATETIME;
                $this->Sitefunction->insertData("tbl_company_job_type",$dataArray);
                $this->session->set_flashdata("success","Inserted Successfully");
            }
        }else{
            $this->session->set_flashdata("error","fields must be required!");
        }
        redirect($url,'refresh');
    }
    public function addJobs(){
        $company_id = $this->input->get("company_id");
        $job_id = $this->input->get("job_id");
        $this->data['company_id'] = $company_id;
        $this->data['company'] = $this->Sitefunction->getIdWiseData("companies","company_id",$company_id);
        if(!empty($job_id) && $job_id > 0){
            $this->data['edit_data'] = $this->Sitefunction->getIdWiseData("tbl_company_jobs","id",$job_id);
        }
        $this->data['jobList'] = $this->CompanyModel->getJObList($company_id);
        $this->data['jobtype'] = $this->Sitefunction->getIdWiseDataAllData("tbl_company_job_type","job_status","1");
        // echo "<pre>";print_r($this->data['jobList']);exit();
        $this->load->view('company/job/job_add',$this->data);
    }
    public function addComapnyJobs(){
        $url = $_SERVER['HTTP_REFERER'];
        $company_id = $this->input->post('company_id');
        $job_url = $this->input->post('job_url');
        $job_id = $this->input->post('job_id');
        $remark = $this->input->post('remark');
        $id = $this->input->post('id');
        if(!empty($company_id) && $company_id > 0 && !empty($job_id)){
            $dataArray =  array(
                "company_id"=>$company_id,
                "job_url"=>!empty($job_url) ? $job_url.$company_id : '',
                "job_id"=>$job_id,
                "job_status"=>"1",
                "job_remark" => $remark,
                "updated_at"=>CURRENT_DATETIME
            );
            if(!empty($id) && $id > 0){
                $this->Sitefunction->updateData("tbl_company_jobs","id",$id,$dataArray);
                $this->session->set_flashdata("success","Updated Successfully");
                $url = "admin/company/job/add?company_id=".$company_id;
            }else{
                $dataArray['created_at'] = CURRENT_DATETIME;
                $this->Sitefunction->insertData("tbl_company_jobs",$dataArray);
                $this->session->set_flashdata("success","Inserted Successfully");
            }
        }else{
            $this->session->set_flashdata("error","fields must be required!");
        }
        redirect($url,'refresh');
    }
    public function jobView(){
        $job_id = $this->input->get('job_id');
        $this->data['jobList'] = $this->Sitefunction->getIdWiseDataAllData("tbl_company_job_log","job_id",$job_id);
        $this->data['job_id'] = $job_id;
        $this->load->view('company/job/job_view',$this->data);
        // echo "<pre>";print_r($this->data['jobList']);exit();
    }
    
    public function old_UserCompanyRegister()
    {        
        // echo "<pre>";print_r($this->input->post());exit;
        $company_name = trim($this->input->post('company_name'));
        $company_postal_code = trim($this->input->post('company_postal_code'));
        $company_address = trim($this->input->post('company_address'));
        $industry_id = trim($this->input->post('industry_id'));
        $company_logo = trim($this->input->post('company_logo'));

        $firstname = trim($this->input->post('firstname'));
        $lastname = trim($this->input->post('lastname'));
        $email = trim($this->input->post('email'));
        $password = trim($this->input->post('password'));
        $company_base_url = trim($this->input->post('company_base_url'));

        $id = trim($this->input->post('company_id'));
        $company_admin_id = trim($this->input->post('company_admin_id'));

        $register_admin = trim($this->input->post('register_admin'));
        $dashboard_status = trim($this->input->post('super_dashboard_status'));
        $production_planning_type = trim($this->input->post('production_planning_type'));
        
        if($company_name && $industry_id && $firstname && $email)
        {
            if (mb_strlen($company_name) > 100) {
                $this->session->set_flashdata('error', 'Company name cannot exceed 100 characters.');
                redirect($_SERVER['HTTP_REFERER']);
            }

            $id = $id !=null && $id !='' ? $id : null;
            $company_already = $this->Sitefunction->checkValueAlreadyExits("companies","company_name",$company_name,"company_id",$id);
            
            if($company_already !=''){
                $this->session->set_flashdata('error', 'This company already registered with us.');
                redirect($_SERVER['HTTP_REFERER']);
            }

            $insert_company = array(
                "company_name"=>$company_name,
                "company_postal_code"=>$company_postal_code,
                "company_address"=>$company_address,
                "industry_id"=>$industry_id,
                "company_logo"=>$company_logo ? $company_logo : '',
                "company_status"=>$register_admin !=null && $register_admin !='' ? 0 : 1,
                "super_dashboard_status"=>$dashboard_status !=null && $dashboard_status == '1' ? '1' : '0',
                "company_base_url"=>$company_base_url !=null ? $company_base_url : "",
                "production_planning_type"=>$production_planning_type !=null ? $production_planning_type : "quantity",
            );

            // echo "<pre>";print_r($insert_company);exit();
            if($id !=null && $id !=''){
                $insert_company['updated_at'] = CURRENT_DATETIME;
                $id_update = $this->Sitefunction->updateData("companies","company_id",$id,$insert_company);
                $company_id = $id;
            }else{

                $insert_company['created_at'] = CURRENT_DATETIME;
                $company_id = $this->Sitefunction->insertData("companies",$insert_company);

                /* audit module insert */
                if($company_id){
                    $insert_module = array("module_id"=>1,"company_id"=>$company_id,"created_at"=>CURRENT_DATETIME);
                    $this->Sitefunction->insertData("module_assigned",$insert_module);
                }
                /* end */
            }

            if($company_id)
            {
                $password_en = $this->Sitefunction->hashPassword($password);

                $insert_admin = array(
                    "company_id"=>$company_id,
                    "firstname"=>$firstname,
                    "lastname"=>$lastname,
                    "email"=>$email,
                    "password"=>$password_en,
                    "user_role"=>2,
                    "user_status"=>0,
                );

                if($id !=null && $id !=''){
                    $insert_company['updated_at'] = CURRENT_DATETIME;
                    $user_id = $this->Sitefunction->updateData("users","user_id",$company_admin_id,$insert_admin);
                    $user_id = $company_admin_id;
                }else{
                    $insert_company['created_at'] = CURRENT_DATETIME;
                    $user_id = $this->Sitefunction->insertData("users",$insert_admin);
                }
                
                if($user_id)
                {
                    if($register_admin !=null && $register_admin !=''){
                        if($id !=null && $id !=''){
                            $this->session->set_flashdata('success', 'Updated Successfully.');
                            redirect("admin/company/list");
                        }else{
                            $this->session->set_flashdata('success', 'Inserted Successfully.');
                            redirect($_SERVER['HTTP_REFERER']);
                        }
                    }else{
                        $this->session->set_flashdata('success', 'You are Successfully registerd with us be patient we are review your account and inform you soon.');
                        redirect('admin', 'refresh');
                    }
                }
                else
                {
                    $this->session->set_flashdata('error', 'Register Fail.');
                    if($register_admin !=null && $register_admin !=''){
                        redirect($_SERVER['HTTP_REFERER']);
                    }else{
                        redirect('signup', 'refresh');
                    }
                }
            }
            else
            {
                $this->session->set_flashdata('error', 'Something went wrong.');
                if($register_admin !=null && $register_admin !=''){
                    redirect($_SERVER['HTTP_REFERER']);
                }else{
                    redirect('signup', 'refresh');
                }
            }
        }
        else
        {
            $this->session->set_flashdata('error', 'Please fill all field.');
            if($register_admin !=null && $register_admin !=''){
                redirect($_SERVER['HTTP_REFERER']);
            }else{
                redirect('signup', 'refresh');
            }
        }
    }

    public function UserCompanyRegister()
    {     

        // echo "<pre>";print_r($this->input->post());exit;   
        $company_name = trim($this->input->post('company_name'));
        $company_postal_code = $this->input->post('company_postal_code')?trim($this->input->post('company_postal_code')):null;
        $company_address = $this->input->post('company_address')?trim($this->input->post('company_address')):null;
        $industry_id = $this->input->post('industry_id')?trim($this->input->post('industry_id')):null;
        $company_logo = $this->input->post('company_logo')?trim($this->input->post('company_logo')):null;

        $firstname = $this->input->post('firstname')?trim($this->input->post('firstname')):null;
        $lastname = $this->input->post('lastname')?trim($this->input->post('lastname')):null;
        $email = $this->input->post('email')?trim($this->input->post('email')):null;
        $password = $this->input->post('password')?trim($this->input->post('password')):null;
        $company_base_url = $this->input->post('company_base_url')?trim($this->input->post('company_base_url')):null;

        $id = $this->input->post('company_id')?trim($this->input->post('company_id')):null;
        $company_admin_id = $this->input->post('company_admin_id')?trim($this->input->post('company_admin_id')):null;

        $register_admin = $this->input->post('register_admin')?trim($this->input->post('register_admin')):null;
        $dashboard_status = $this->input->post('super_dashboard_status')?trim($this->input->post('super_dashboard_status')):null;
        $valid_till = $this->input->post('valid_till')?trim($this->input->post('valid_till')):null;
        $production_planning_type = $this->input->post('production_planning_type')?trim($this->input->post('production_planning_type')):null;
        $emp_id_prefix = $this->input->post('emp_id_prefix')?trim($this->input->post('emp_id_prefix')):null;

        //@gunjan@11062024-Add theme color
        $theme_color = $this->input->post('theme_color')?trim($this->input->post('theme_color')):null;

        //@kiran@23042025-Improvement - Welcome text color set option for either white or black
        $font_color = $this->input->post('font_color')?trim($this->input->post('font_color')):null;

        #@Nilesh@25112025#-employee salary status for company wise enable/disable option added
        $employee_salary_status = $this->input->post('employee_salary_status')?trim($this->input->post('employee_salary_status')):null;

        // if(!$company_name || !$industry_id || !$firstname || !$email || !$company_base_url){
        if(!$company_name || !$industry_id || !$firstname || !$email){
            $this->session->set_flashdata('error', 'Please fill all field.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        if (mb_strlen($company_name) > 100) {
            $this->session->set_flashdata('error', 'Company name cannot exceed 100 characters.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        // @gunjan@20092024 - Call the custom helper function to validate the password
        if($password)
        {
            $validation = validate_password($password);
            if ($validation !== true) {
                $this->session->set_flashdata('error', $validation);
                redirect($_SERVER['HTTP_REFERER']);
            }
        }
        //@end

        $id = $id !=null && $id !='' ? $id : null;
        $company_already = $this->Sitefunction->checkValueAlreadyExits("companies","company_name",$company_name,"company_id",$id);
        if($company_already){
            $this->session->set_flashdata('error', 'This company already registered with us.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $formatted_valid_till = '0000-00-00';
        if (!empty($valid_till)) {
            $clean_date_str = str_replace('/', '-', $valid_till);
            $parsed_time = strtotime($clean_date_str);
            if ($parsed_time !== false) {
                $formatted_valid_till = date('Y-m-d', $parsed_time);
            }
            if ($formatted_valid_till !== '0000-00-00') {
                $today = date('Y-m-d');
                if ($formatted_valid_till < $today) {
                    $existing_valid_till = null;
                    if ($id) {
                        $existing_company = $this->Sitefunction->getIdWiseData("companies", "company_id", $id);
                        $existing_valid_till = $existing_company ? $existing_company->valid_till : null;
                    }
                    if (!$id || $formatted_valid_till !== $existing_valid_till) {
                        $this->session->set_flashdata('error', 'Valid Till date cannot be a past date.');
                        redirect($_SERVER['HTTP_REFERER']);
                    }
                }
            }
        }

        $insert_company = array(
            "company_name"=>$company_name,
            "company_postal_code"=>$company_postal_code,
            "company_address"=>$company_address,
            "industry_id"=>$industry_id,
            "company_status"=>$register_admin !=null && $register_admin !='' ? 0 : 1,
            "super_dashboard_status"=>$dashboard_status !=null && $dashboard_status == '1' ? '1' : '0',
            "company_base_url"=>$company_base_url !=null ? $company_base_url : "",
            "valid_till" => $formatted_valid_till,
            "production_planning_type"=>$production_planning_type !=null ? $production_planning_type : "quantity",
            "emp_id_prefix"=>$emp_id_prefix ?? NULL,
            //@gunjan@11062024-Add theme color
            "theme_color"=>$theme_color ?? NULL,
            "font_color" => $font_color ?? NULL, //@kiran@23042025
            "employee_salary_status" => $employee_salary_status ?? 0
        ); //print_r($insert_company);die;
        if($_FILES['company_logo'] && $_FILES['company_logo']['tmp_name']){
            //vipin@21062023
            $valid_img = $this->Sitefunction->uploadFileExtensionValidity($_FILES['company_logo']['name'],'image');
            if($valid_img){
                $this->load->model('ImageUpload');
                $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."company_logos/";
                $insert_company['company_logo'] = $this->ImageUpload->file_upload($upload_path,'company_logo');
            }
        }

        if($id){
            $insert_company['updated_at'] = CURRENT_DATETIME;
            $id_update = $this->Sitefunction->updateData("companies","company_id",$id,$insert_company);
            $company_id = $id;
            // echo $company_id;exit;
        }else{
            $insert_company['created_at'] = CURRENT_DATETIME;
            $insert_company['company_logo'] = $insert_company['company_logo'] ? $insert_company['company_logo'] : $company_logo;
            $insert_company['is_schedule_fun'] = 1; //@Nilesh@11092026: Added is_schedule_fun = 1 for new company
            $company_id = $this->Sitefunction->insertData("companies",$insert_company);
        }

        if(!$company_id){
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $insert_admin = array(
            "company_id"=>$company_id,
            "firstname"=>$firstname,
            "lastname"=>$lastname,
            "email"=>$email,
            "user_role"=>2,
            "user_status"=>0,
            "updated_at"=>CURRENT_DATETIME
        );
        if ($password) {
            $insert_admin["password"] = $this->Sitefunction->hashPassword($password);
        } elseif (!$id) {
            $this->session->set_flashdata('error', 'Please fill all field.');
            redirect($_SERVER['HTTP_REFERER']);
            return;
        }
        if($id){
            $user_id = $this->Sitefunction->updateData("users","user_id",$company_admin_id,$insert_admin);
            $user_id = $company_admin_id;

            $this->session->set_flashdata('success', 'Updated Successfully.');
            redirect("admin/company/list");

        }else{
            $insert_admin['created_at'] = CURRENT_DATETIME;
            $user_id = $this->Sitefunction->insertData("users",$insert_admin);

            $this->session->set_flashdata('success', 'Inserted Successfully.');
            redirect("admin/company/list");
        }

    }

    public function changeStatus(){
        $company_id = $this->input->get("company_id");
        $company_status = $this->input->get("company_status");  
        
        //@mitesh@31012025 - #DisableCompanyRemoveAuthToken
        if($company_status == 1) 
        {
            $this->db->query("UPDATE users SET Authorization = '' WHERE company_id = '" . $company_id . "' AND user_role > 2");
        }

        $data = array("updated_at"=>CURRENT_DATETIME,"company_status"=>$company_status);
        $this->Sitefunction->updateData("companies","company_id",$company_id,$data);
        $this->session->set_flashdata('success', 'Company Updated.');
        redirect($_SERVER['HTTP_REFERER']);
    }
    public function changeNotificationStatus(){
        $company_id = $this->input->get("company_id");
        $notification_status = $this->input->get("notification_status");  
        $data = array("updated_at"=>CURRENT_DATETIME,"email_notification"=>$notification_status);
        $this->Sitefunction->updateData("companies","company_id",$company_id,$data);
        $this->session->set_flashdata('success', 'Company Updated.');
        redirect($_SERVER['HTTP_REFERER']);
    }
    //@kiran@22092023 - Enable/Disable Schedule functioanlity 1 as Enable
    public function changeScheduleFunctionalityStatus(){
        $company_id = $this->input->get("company_id");
        $schedule_fun_status = $this->input->get("schedule_fun_status");  
        $data = array("updated_at"=>CURRENT_DATETIME,"is_schedule_fun"=>$schedule_fun_status);
        $this->Sitefunction->updateData("companies","company_id",$company_id,$data);
        $this->session->set_flashdata('success', 'Company Updated.');
        redirect($_SERVER['HTTP_REFERER']);
    }

    //@kiran@18082026#mobileOtpLogin - Enable/Disable mobile OTP login (1 = enable, default 0)
    public function changeMobileOtpLoginStatus(){
        $company_id = $this->input->get("company_id");
        $otp_login_status = (int) $this->input->get("otp_login_status");
        $otp_login_status = $otp_login_status === 1 ? 1 : 0;
        $data = array("updated_at" => CURRENT_DATETIME, "is_mobile_otp_login" => $otp_login_status);
        $this->Sitefunction->updateData("companies", "company_id", $company_id, $data);
        $this->session->set_flashdata('success', 'Company Updated.');
        redirect($_SERVER['HTTP_REFERER']);
    }
    public function updatedStatus(){
        $job_id = $this->input->get("job_id");
        $job_status = $this->input->get("job_status");  
        $data = array("updated_at"=>CURRENT_DATETIME,"job_status"=>$job_status);
        $this->Sitefunction->updateData("tbl_company_jobs","id",$job_id,$data);
        $this->session->set_flashdata('success', 'Job Updated.');
        redirect($_SERVER['HTTP_REFERER']);
    }
    public function updateJobTypeStatus(){
        $job_id = $this->input->get("job_id");
        $job_status = $this->input->get("job_status");  
        $data = array("updated_at"=>CURRENT_DATETIME,"job_status"=>$job_status);
        $this->Sitefunction->updateData("tbl_company_job_type","id",$job_id,$data);
        $this->session->set_flashdata('success', 'Job Updated.');
        redirect($_SERVER['HTTP_REFERER']);
    }
    public function deleteJob($id)
    {
        if($id){
            // $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->deleteData("tbl_company_jobs","id",$id);
            // $this->CommonConnectionModel->updateData("tbl_company_jobs","id",$id,$deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
    public function deleteJobType($id)
    {
        if($id){
            // $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->deleteData("tbl_company_job_type","id",$id);
            // $this->CommonConnectionModel->updateData("tbl_company_jobs","id",$id,$deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
    public function get_cron_users(){
        $company_id = $this->input->get('company_id');
        $this->data['title'] = "Cron User Settings";
        if($company_id){
            $this->data['user_list'] = $this->SitefunctionIot->get_data_by_id("users","company_id",$company_id,"",array("deleted_at"=>"0000-00-00 00:00:00","is_email_notification"=>"1"));
            $this->data['company_id'] = $company_id;
            $this->data['company_data'] = $this->Sitefunction->getIdWiseData("companies","company_id",$company_id);
        }
        $this->load->view("company/cron_user_modal",$this->data);
        // $this->load->view('company/company_list',$data);

    }
    public function cronUserUpdate(){
        $company_id = $this->input->post('company_id');
        $cron_users = $this->input->post('cron_users');
        if(!empty($company_id)){
            $cron_active_users = (!empty($cron_users) && is_array($cron_users)) ? implode(",", array_filter($cron_users)) : "";
            $dataArray = array("cron_active_users" => $cron_active_users);
            $this->Sitefunction->updateData("companies","company_id",$company_id,$dataArray);
            $this->session->set_flashdata('success', 'Updated Successfully.');
        }else{
            $this->session->set_flashdata('error', 'Something went wrong.');
        }
        redirect(!empty($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'admin/company', 'refresh');
    }
    public function companyUserList(){
        $this->data['company_list'] = $this->CompanyModel->getCompanyList("companies","deleted");
        $this->load->view('user/user_new/user_list',$this->data);

    }
    public function get_users(){
        $data = $row = array();
        
        $_GET['type'] = 'users';
        $_GET['deleted_at'] = '0000-00-00 00:00:00';
        $memData = $this->LogModal->getRows($_GET);
        
        $i = $_GET['start'];
        foreach($memData as $member){
            $i++;
            $company_data = $this->Sitefunction->getIdWiseData("companies","company_id",$member->company_id);
            $company_name = $member->company_id.' - '.$company_data->company_name;
            // $created_at = date( 'jS M Y', strtotime($member->created_at));
            // $status = ($member->success_flag == 1)?'Success':'Failed';
            
            //@kiran@25032025#ssoMultiEmail
            $company_mapping = "";
            if(in_array($member->user_role,[2,7])):
                $company_mapping = '<button class="btn btn-success mapCompany" rel="'.$member->user_id.'" data-email="'.$member->email.'"><i class="la la-sitemap" style="margin-right: 6px; font-size: 14px;"></i>Map company</button>';
            endif;
            $member->user_role_name = $this->Sitefunction->fetchDataSingleRow("user_role",["role_id"=>$member->user_role],"role_name")->role_name ?? "";
            //end

            // @shiv-shankar - UI change showing the user created date as DD-MM-YYYY
            $createdAt = $this->formatListDate($member->created_at);
            $data[] = array($i, $member->user_id, $company_name, $member->firstname, $member->lastname,$member->email,$member->user_type,$member->user_role_name,$member->gender,$createdAt,$company_mapping);
            // $member->mobile_number
            // $member->user_status
        }
        $output = array(
            "draw" => $_GET['draw'],
            "recordsTotal" => $this->LogModal->countAll('users'),
            "recordsFiltered" => $this->LogModal->countFiltered($_GET),
            "data" => $data,
        );
        
        // Output to JSON format
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($output));
    }
    
    /*
    * @Nilesh 
    * @02/06/2023
    * @ get list of deleted company list and deleted company data 
    *
    */
    public function companyListInActive()
    {
        $data['company_list'] = $this->CompanyModel->getCompanyList("companies","inActive");
        
        //@mitesh@29102024 - CSRF Token Added
        //$token = generate_csrf_token("custom_csrf_token_company_list");
        //$data['csrf'] = $token;

        $this->load->view('company/company_list_inactive',$data);
    }
    // activate company 
    public function activeCompany(){
        $company_id = $this->input->get("company_id");
        if($company_id){
            $this->Sitefunction->updateData("companies","company_id",$company_id,array("deleted_at"=>"0000-00-00 00:00:00"));
            $this->session->set_flashdata('success', 'Company Active Successfully.');
        }else{
            $this->session->set_flashdata('error', 'Company Id required!.');
        }
        redirect($_SERVER['HTTP_REFERER'],'refresh');
    }
    // delete company wise all data 
    public function deleteCompanyData(){
        
        return false; //@kiran@31082026#deleteCompanyData - Disable delete company data functionality
        
        //Validate CSRF token
        //validateCsrf("custom_csrf_token_company_list"); //@mitesh@29102024
        
        $company_id = $this->Sitefunction->decrypt($this->input->post('company_id'));
        if($company_id){

            //@mitesh@29102024
            $companyData = $this->Sitefunction->fetchDataSingleRow("companies", ["company_id"=>$company_id,"deleted_at!="=>'0000-00-00 00:00:00']);
            if($companyData) //@mitesh@29102024 - Company found with inactive status
            {
                // location list 
                $location_list = $this->SitefunctionIot->get_data_by_id("locations","company_id",$company_id);
                if(!empty($location_list)){
                    foreach ($location_list as $lkey => $lrow) {
                        $row_table = "plc_floattable_".$lrow->location_id;
                        $boolean_table = "plc_floattable_".$lrow->location_id."_boolean_dashboard";
                        $countbool_table = "plc_floattable_".$lrow->location_id."_countbool";
                        $dashboard_table = "plc_floattable_".$lrow->location_id."_dashboard";
                        $this->SitefunctionIot->dropTable($row_table); // delete row table 
                        $this->SitefunctionIot->dropTable($boolean_table); // delete boolean dashboard table 
                        $this->SitefunctionIot->dropTable($countbool_table); // delete countbool table 
                        $this->SitefunctionIot->dropTable($dashboard_table); // delete dashboard table  table 

                        // check quarter table list 
                        $quarter_list = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list","resource_id",$lrow->location_id,"table_name_quarter_name");
                        if(!empty($quarter_list)){
                            foreach ($quarter_list as $qkey => $qtable) {
                                if(!empty($qtable->table_name_quarter_name)){
                                    $this->SitefunctionIot->dropTable($qtable->table_name_quarter_name); // delete quarter table
                                }
                            }
                        }
                    }
                }

                /*Delete department */
                $this->db->query("DELETE FROM departments WHERE plant_id IN(SELECT plant_id FROM plants WHERE site_id IN(SELECT site_id FROM sites WHERE company_id = ".$company_id."))");

                $this->db->query("DELETE FROM planned_count WHERE plant_id IN(SELECT plant_id FROM plants WHERE site_id IN(SELECT site_id FROM sites WHERE company_id = ".$company_id."))");

                /*Delete plants */
                $this->db->query("DELETE FROM plants WHERE site_id IN(SELECT site_id FROM sites WHERE company_id = ".$company_id.")");

                /*Delete Sites*/
                $this->db->query("DELETE FROM sites WHERE company_id = ".$company_id);

                /*delete ank trigger push notification*/
                $this->db->query("DELETE FROM ank_trigger_push_notification WHERE alarm_id IN(SELECT alarm_id FROM alarms WHERE company_id = ".$company_id.")");
                $this->db->query("DELETE FROM ank_trigger_push_notification WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                /*Delete alarms*/
                $this->db->query("DELETE FROM alarms WHERE company_id = ".$company_id);

                /*Delete machine maps*/
                $this->db->query("DELETE FROM machine_maps WHERE location_id IN (SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

                /*Delete material map*/
                $this->db->query("DELETE FROM material_map WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                /*delete material maps*/
                $this->db->query("DELETE FROM material_maps WHERE location_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

                /*delete fvf sku audit answer*/
                $this->db->query("DELETE FROM fvf_audit_answer_SKU WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")");

                /*delete hourly production data*/
                $this->db->query("DELETE FROM tbl_hourly_production_data WHERE resource_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

                /*delete audit planned count monthly*/
                $this->db->query("DELETE FROM fvf_audit_planned_count_monthly WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")");

                /*delete main form field options*/
                $this->db->query("DELETE FROM form_via_form_main_field_options WHERE fvf_main_field_id IN(SELECT fvf_main_field_id FROM form_via_form_main_fields WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id."))");

                /*delete form via form esg report data*/
                $this->db->query("DELETE FROM form_via_form_esg_report WHERE fvf_main_audit_id IN(SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id."))");

                /*delete checksheet question answer option */
                $this->db->query("DELETE FROM question_answer_options WHERE question_id IN(SELECT question_id FROM questions WHERE checksheet_id IN(SELECT checksheet_id FROM checksheets WHERE company_id = ".$company_id."))");

                /*delete checksheet question */
                $this->db->query("DELETE FROM questions WHERE checksheet_id IN(SELECT checksheet_id FROM checksheets WHERE company_id = ".$company_id.")");

                /*delete form via form node connector*/
                $this->db->query("DELETE FROM form_via_form_node_connector WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")");

                /*delete dashboard module report */
                $this->db->query("DELETE FROM dashboard_div_reports WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                /*delete form module flow*/
                $this->db->query("DELETE FROM form_module_flow WHERE company_id = ".$company_id);

                /*delete form approver*/
                $this->db->query("DELETE FROM form_via_form_audit_approvers WHERE audit_id IN(SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id."))");

                $this->db->query("DELETE FROM form_via_form_main_fields_opt_question_options WHERE opt_question_id IN(SELECT opt_question_id FROM form_via_form_main_fields_opt_questions WHERE question_id IN(SELECT fvf_main_field_id FROM form_via_form_main_fields WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")))");

                $this->db->query("DELETE FROM form_via_form_main_fields_opt_questions WHERE question_id IN(SELECT fvf_main_field_id FROM form_via_form_main_fields WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id."))");

                /*delete opd employee*/
                $this->db->query("DELETE FROM opd_employee WHERE company_id = ".$company_id);

                /*delete plc calculation*/
                $this->db->query("DELETE FROM plc_calculation WHERE resource_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

                /*delete recipe report */
                $this->db->query("DELETE FROM recipe_report WHERE company_id = ".$company_id);

                /*delete users areas */
                $this->db->query("DELETE FROM user_areas WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");

                /*delete tatt device lat log*/
                $this->db->query("DELETE FROM ttat_device_latlongs WHERE device_id IN(SELECT id FROM ttat_devices WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id."))");

                /*delete rejected reson and downtime reason*/
                $this->db->query("DELETE FROM tbl_up_down_time_reason WHERE company_id = ".$company_id);


                $this->db->query("DELETE FROM tbl_shift_hours WHERE shift_id IN(SELECT shift_id FROM tbl_shift WHERE company_id = ".$company_id.")"); // delete shift hour

                $this->db->query("DELETE FROM tbl_production_planning_log WHERE planning_id IN(SELECT id FROM tbl_production_planning WHERE location_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id."))"); //delete production planning data 

                $this->db->query("DELETE FROM tbl_production_planning WHERE location_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")"); //delete production planning data 

                $this->db->query("DELETE FROM tbl_production_planning_data WHERE resource_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")"); //delete production planning data 

                // delete main form fields data 
                $this->db->query("DELETE FROM form_via_form_main_fields WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")"); 

                // delete main form section data 
                $this->db->query("DELETE FROM form_via_form_main_sections WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")"); 

                // delete sub form audit data 
                $this->db->query("DELETE FROM form_via_form_sub_audits WHERE fvf_sub_form_id IN(SELECT fvf_sub_form_id FROM form_via_form_sub_forms WHERE company_id = ".$company_id.")");  

                // delete sub form audit answers data 
                $this->db->query("DELETE FROM form_via_form_sub_audit_answers WHERE fvf_sub_form_id IN(SELECT fvf_sub_form_id FROM form_via_form_sub_forms WHERE company_id = ".$company_id.")"); 

                $this->db->query("DELETE FROM form_via_form_sub_opt_quest_audits WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM mom_persons WHERE person_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM form_via_form_sub_fields_opt_questions WHERE option_id IN(SELECT fvf_sub_field_option_id FROM form_via_form_sub_field_options WHERE fvf_sub_field_id IN(SELECT fvf_sub_field_id FROM form_via_form_sub_fields WHERE fvf_sub_form_id IN(SELECT fvf_sub_form_id FROM form_via_form_sub_forms WHERE company_id = ".$company_id.")))");

                // delete sub form question option 
                $this->db->query("DELETE FROM form_via_form_sub_field_options WHERE fvf_sub_field_id IN(SELECT fvf_sub_field_id FROM form_via_form_sub_fields WHERE fvf_sub_form_id IN(SELECT fvf_sub_form_id FROM form_via_form_sub_forms WHERE company_id = ".$company_id."))");

                // delete sub form fields data 
                $this->db->query("DELETE FROM form_via_form_sub_fields WHERE fvf_sub_form_id IN(SELECT fvf_sub_form_id FROM form_via_form_sub_forms WHERE company_id = ".$company_id.")"); 

                // delete login logs 
                $this->db->query("DELETE FROM login_logs WHERE refuser_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");

                // delete form_via_form_workflows data 20/10/2023
                $this->db->query("DELETE FROM  form_via_form_workflows WHERE fvf_main_form_id IN (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")");


                // delete from actual_temp data 20/10/2023
                $this->db->query("DELETE FROM  actual_temp WHERE fvf_main_form_id IN (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")");

                // delete fvf_audit_actual_count_monthly data 20/10/2023
                $this->db->query("DELETE FROM  fvf_audit_actual_count_monthly WHERE fvf_main_form_id IN (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")");

                // delete fvf_audit_answer_nccount_monthly data 20/10/2023
                $this->db->query("DELETE FROM  fvf_audit_answer_nccount_monthly WHERE fvf_main_form_id IN (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")");

                // delete from actual_temp2 data 20/10/2023
                if($this->db->table_exists('actual_temp2')){
                    $this->db->query("DELETE FROM  actual_temp2 WHERE fvf_schedule_id IN (SELECT fvf_schedule_id FROM form_via_form_schedules WHERE company_id = ".$company_id.")");
                }

                // delete from analog_control_limits data 20/10/2023
                $this->db->query("DELETE FROM analog_control_limits WHERE tag_id IN(SELECT tag_id FROM ank_tags WHERE company_id = ".$company_id.")");

                // delete from ank_tag_chart data 20/10/2023
                $this->db->query("DELETE FROM ank_tag_chart WHERE module_id IN(SELECT module_id FROM modules WHERE  company_id = ".$company_id.")");

                // delete from ank_tags_graph_label data 20/10/2023
                $this->db->query("DELETE FROM ank_tags_graph_label WHERE module_id IN(SELECT module_id FROM modules WHERE  company_id = ".$company_id.")");

                // delete from ank_tags_label data 20/10/2023
                $this->db->query("DELETE FROM ank_tags_label WHERE module_id IN(SELECT module_id FROM modules WHERE  company_id = ".$company_id.")");

                // delete from app_label_modulewise data 20/10/2023
                $this->db->query("DELETE FROM app_label_modulewise WHERE module_id IN(SELECT module_id FROM modules WHERE  company_id = ".$company_id.")");

                // delete from checksheet_approvers data 20/10/2023
                $this->db->query("DELETE FROM checksheet_approvers WHERE checksheet_id IN(SELECT checksheet_id FROM checksheets WHERE company_id = ".$company_id.")");

                // delete from checksheet_audit_drafts data 20/10/2023
                $this->db->query("DELETE FROM checksheet_audit_drafts WHERE checksheet_id IN(SELECT checksheet_id FROM checksheets WHERE company_id = ".$company_id.")");

                // delete from checksheet_department_locations data 20/10/2023
                $this->db->query("DELETE FROM checksheet_department_locations WHERE checksheet_id IN(SELECT checksheet_id FROM checksheets WHERE company_id = ".$company_id.")");

                // delete from checksheet_opt_quest_audits data 20/10/2023
                $this->db->query("DELETE FROM checksheet_opt_quest_audits WHERE audit_id IN(SELECT audit_id FROM checksheet_audits WHERE checksheet_id IN(SELECT checksheet_id FROM checksheets WHERE company_id = ".$company_id."))");

                // delete from checksheet_workflows data 20/10/2023
                $this->db->query("DELETE FROM checksheet_workflows WHERE checksheet_id IN(SELECT checksheet_id FROM checksheets WHERE company_id = ".$company_id.")");

                /*delete checksheet audit data 20/10/2023*/
                $this->db->query("DELETE FROM checksheet_audits WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                /*delete dashboard module report 20/10/2023*/
                $this->db->query("DELETE FROM dashboard_div_reports_subforms WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                /*Delete device_hectos 20/10/2023*/
                if($this->db->table_exists('device_hectos')){
                    $this->db->query("DELETE FROM device_hectos WHERE site_id IN(SELECT site_id FROM sites WHERE company_id = ".$company_id.")");
                }

                /*delete dynamic_labels_modulewise 20/10/2023 */
                $this->db->query("DELETE FROM dynamic_labels_modulewise WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                /*delete facility_locked_dates 20/10/2023 */
                $this->db->query("DELETE FROM facility_locked_dates WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                /*delete facility_question_options 20/10/2023 */
                $this->db->query("DELETE FROM facility_question_options WHERE question_id IN(SELECT id FROM facility_questions WHERE facility_id IN(SELECT id FROM facilities WHERE module_id IN (SELECT module_id FROM modules WHERE company_id = ".$company_id.")))");

                /*delete facility_reservation_answers 20/10/2023 */
                $this->db->query("DELETE FROM facility_reservation_answers WHERE question_id IN(SELECT id FROM facility_questions WHERE facility_id IN(SELECT id FROM facilities WHERE module_id IN (SELECT module_id FROM modules WHERE company_id = ".$company_id.")))");

                /*delete facility_questions 20/10/2023 */
                $this->db->query("DELETE FROM facility_questions WHERE facility_id IN(SELECT id FROM facilities WHERE module_id IN (SELECT module_id FROM modules WHERE company_id = ".$company_id."));");

                /*delete facilities report 20/10/2023 */
                $this->db->query("DELETE FROM facilities WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                /*delete facility_locked_dates 20/10/2023 */
                $this->db->query("DELETE FROM facility_reservations WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                /*delete form_barcode_conditions 20/10/2023 */
                $this->db->query("DELETE FROM form_barcode_conditions WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                /*delete machine_planned_hours 20/10/2023 */
                $this->db->query("DELETE FROM machine_planned_hours WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                /*delete module_label_group 20/10/2023 */
                $this->db->query("DELETE FROM module_label_group WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                /*delete machine_planned_hours 20/10/2023 */
                $this->db->query("DELETE FROM material_map WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                /*delete module_plantwise 20/10/2023 */
                $this->db->query("DELETE FROM module_plantwise WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                /*delete module_plantwise 20/10/2023 */
                $this->db->query("DELETE FROM module_prefix WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                /*delete module_plantwise 20/10/2023 */
                $this->db->query("DELETE FROM modules_url WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                /*delete mom_data 20/10/2023 */
                $this->db->query("DELETE FROM mom_data WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                /*delete mom_data 20/10/2023 */
                $this->db->query("DELETE FROM mom_meetings WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");
                
                /*delete mom_projects 20/10/2023 */
                $this->db->query("DELETE FROM mom_projects WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                /*delete mom_user_groups 20/10/2023 */
                $this->db->query("DELETE FROM mom_user_groups WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");  

                /*delete notifications 20/10/2023 */
                $this->db->query("DELETE FROM notifications WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                /*delete notify_templates 20/10/2023 */
                $this->db->query("DELETE FROM notify_templates WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                /*delete performance_schedule 20/10/2023 */
                $this->db->query("DELETE FROM performance_schedule WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                // delete form_via_form_action_node_conditions 20/10/2023
                $this->db->query("DELETE FROM form_via_form_action_node_conditions WHERE form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")");

                // delete form_via_form_areaqrcodes 20/10/2023
                $this->db->query("DELETE FROM form_via_form_areaqrcodes WHERE form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")");

                // delete form_via_form_external_questions 20/10/2023 
                if($this->db->table_exists('form_via_form_external_questions')){
                    $this->db->query("DELETE FROM form_via_form_external_questions WHERE form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")"); 
                }

                // delete form_via_form_external_questions 20/10/2023 
                $this->db->query("DELETE FROM form_via_form_if_blocks WHERE form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")"); 

                // delete form_via_form_ifblock_status 20/10/2023 
                $this->db->query("DELETE FROM form_via_form_ifblock_status WHERE form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")"); 

                // delete main audit data 20/10/2023 
                $this->db->query("DELETE FROM form_via_form_main_audits WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")"); 

                // delete form_via_form_main_forms_mqtt_setting data 20/10/2023 
                $this->db->query("DELETE FROM form_via_form_main_forms_mqtt_setting WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")"); 

                // delete form_via_form_processcate_conditions data 20/10/2023 
                $this->db->query("DELETE FROM form_via_form_processcate_conditions WHERE form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")"); 

                // delete general_task_form_answers data 20/10/2023 
                if($this->db->table_exists('general_task_form_answers')){
                    $this->db->query("DELETE FROM general_task_form_answers WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");
                }

                // delete mom_tasks data 20/10/2023 
                $this->db->query("DELETE FROM mom_tasks WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");

                // delete mom_meeting_attendances data 20/10/2023 
                $this->db->query("DELETE FROM mom_meeting_attendances WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");

                // delete mom_meeting_closures data 20/10/2023 
                $this->db->query("DELETE FROM mom_meeting_closures WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 

                // delete mpm_assets_attendance data 20/10/2023 
                $this->db->query("DELETE FROM mpm_assets_attendance WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 

                // delete mpm_assets_temperature data 20/10/2023 
                $this->db->query("DELETE FROM mpm_assets_temperature WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");

                // delete mpm_history data 20/10/2023 
                $this->db->query("DELETE FROM mpm_history WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");

                // delete lines data 20/10/2023 
                // $this->db->query("DELETE FROM lines WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 

                // delete form_via_form_qrcodes data 20/10/2023 
                $this->db->query("DELETE FROM form_via_form_qrcodes WHERE form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")"); 

                // delete form_via_form_reportflow_area data 20/10/2023 
                $this->db->query("DELETE FROM form_via_form_reportflow_area WHERE form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")"); 

                // delete form_via_form_schedule_intervals data 20/10/2023 
                $this->db->query("DELETE FROM form_via_form_schedule_intervals WHERE fvf_schedule_id IN(SELECT fvf_schedule_id FROM form_via_form_schedules WHERE company_id = ".$company_id.")"); 

                // delete form_via_form_main_audit_answer_edit_logs 20/10/2023 
                $this->db->query("DELETE FROM form_via_form_main_audit_answer_edit_logs WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");

                // delete mapassets 20/10/2023 
                $this->db->query("DELETE FROM mapassets WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");

                // delete material_barcodes 20/10/2023 
                $this->db->query("DELETE FROM material_barcodes WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");
                
                // delete material_stocks 20/10/2023 
                $this->db->query("DELETE FROM material_stocks WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");

                // delete material_store 20/10/2023 
                $this->db->query("DELETE FROM material_store WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");

                // delete materials 20/10/2023 
                $this->db->query("DELETE FROM materials WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");

                // delete opd_patients 20/10/2023 
                $this->db->query("DELETE FROM opd_patients WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 

                // delete plc_brand 20/10/2023 
                $this->db->query("DELETE FROM plc_brand WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 

                // delete plc_models 20/10/2023 
                $this->db->query("DELETE FROM plc_models WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");

                // delete form_via_form_main_opt_quest_audits data 20/10/2023 
                $this->db->query("DELETE FROM form_via_form_main_opt_quest_audits WHERE fvf_main_ans_id IN(SELECT fvf_main_ans_id FROM form_via_form_main_audit_answers WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id."))");

                // delete form_via_form_nc_approvers data 20/10/2023 
                $this->db->query("DELETE FROM form_via_form_nc_approvers WHERE fvf_main_ans_id IN(SELECT fvf_main_ans_id FROM form_via_form_main_audit_answers WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id."))");

                // delete main audit answers data 20/10/2023 
                $this->db->query("DELETE FROM form_via_form_main_audit_answers WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")"); 

                //@mitesh@16122025#ProcessQueueForFvfCombined
                $this->Sitefunction->addQueueForDeleteCompany($company_id,'company_id');
                //end@mitesh@16122025#ProcessQueueForFvfCombined
                
                // delete iot_uploaded_data_table_test data 20/10/2023 
                $this->db->query("DELETE FROM iot_uploaded_data_table_test WHERE tag_id IN(SELECT tag_id FROM ank_tags WHERE company_id = ".$company_id.")");

                // delete location_user_assign data 20/10/2023 
                $this->db->query("DELETE FROM location_user_assign WHERE location_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

                // delete location_machines data 20/10/2023 
                $this->db->query("DELETE FROM location_machines WHERE location_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

                // delete machines data 20/10/2023 
                $this->db->query("DELETE FROM machines WHERE location_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

                if($this->db->table_exists('plc_calculation_temp')){
                    $this->db->query("DELETE FROM plc_calculation_temp WHERE resource_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");
                }

                /*Nilesh 23/10/2023*/
                // delete checksheet question 
                $this->db->query("DELETE FROM questions WHERE checksheet_id IN(SELECT checksheet_id FROM checksheets WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM raasta_hazards WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM raasta_routes WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM raasta_locations WHERE hazard_id IN(SELECT hazard_id FROM raasta_hazards WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id."))");

                $this->db->query("DELETE FROM records_checksheet_audits WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");


                $this->db->query("DELETE FROM records_checksheet WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM records_department_locations WHERE location_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM sublocations WHERE location_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM user_department_locations WHERE location_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM subresources WHERE resource_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM tbl_auto_mailer_tag WHERE resource_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM tbl_boolean_tag_alias WHERE resource_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM tbl_boolean_tag_kpi WHERE resource_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM tbl_counsuption_location_taglist WHERE location_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM tbl_hourly_production_mis_data WHERE location_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM tbl_limit_graph WHERE resource_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM tbl_iot_excel_log WHERE location_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM tbl_onchange_log WHERE location_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM tbl_resource_form_audit WHERE location_id IN(SELECT location_id FROM locations WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM records_questions WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM tbl_option_kpi_label WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM records_section WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM resource_assigned_modules WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM report_column_modulwise WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM schedules WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM service_tickets WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                if($this->db->table_exists("test")){
                    $this->db->query("DELETE FROM test WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");
                }

                $this->db->query("DELETE FROM sku WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM ttat_trucks WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM upload_data_table_csv WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM upload_data_table_detail WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");


                $this->db->query("DELETE FROM ttat_truck_trips WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM ttat_devices WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM ttat_stocks WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM ttat_trips WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                if($this->db->table_exists('tbl_analyse_cop_data')){
                    $this->db->query("DELETE FROM tbl_analyse_cop_data WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");
                }
                if($this->db->table_exists('tbl_analyse_nasik_data')){
                    $this->db->query("DELETE FROM tbl_analyse_nasik_data WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");
                }

                $this->db->query("DELETE FROM tbl_ank_tags_label WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM tbl_ank_tag_boolean_type WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM tbl_boolean_status_tag_kpi WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM tbl_counsumption_setting WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM tbl_form_via_form_main_fields_graph WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM tbl_form_via_form_main_fields_kpi WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM tbl_formula_based_kpi WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM tbl_module_report_list WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM tbl_mom_label_list WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM tbl_spc_report_label WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM tbl_tag_base_graph_label WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM tbl_tag_boolean_kpi WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM tbl_tag_status_blink WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM tbl_top_fill_kpi WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM tbl_unit_economics_graphs WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM tbl_weld_insight_graph_list WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM module_subscriptions WHERE module_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                // $this->db->query("DELETE FROM tbl_shots_cavities WHERE model_id IN(SELECT module_id FROM modules WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM reschedule WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 

                $this->db->query("DELETE FROM user_lines WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 
                $this->db->query("DELETE FROM user_plants WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 
                $this->db->query("DELETE FROM user_attendance WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 

                $this->db->query("DELETE FROM users_latitude_longitude WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 

                $this->db->query("DELETE FROM schedule_user_remarks WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 

                $this->db->query("DELETE FROM sections_order WHERE section_id IN(SELECT section_id FROM sections WHERE company_id = ".$company_id.")"); 

                $this->db->query("DELETE FROM sensors WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 
                $this->db->query("DELETE FROM site_settings_hec WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 

                $this->db->query("DELETE FROM tag_dropdown WHERE tag_id IN(SELECT tag_id FROM ank_tags WHERE company_id = ".$company_id.")");

                $this->db->query("DELETE FROM tbl_module_report_tag_list WHERE tag_id IN(SELECT tag_id FROM ank_tags WHERE company_id = ".$company_id.")");

                if($this->db->table_exists("temp")){
                    $this->db->query("DELETE FROM temp WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")");
                }
                if($this->db->table_exists("temp2")){
                    $this->db->query("DELETE FROM temp2 WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")");
                }
                if($this->db->table_exists("temp3")){
                    $this->db->query("DELETE FROM temp3 WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")");
                }
                if($this->db->table_exists('test_schedule')){
                    $this->db->query("DELETE FROM test_schedule WHERE fvf_main_form_id IN(SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE company_id = ".$company_id.")");
                }

                $this->db->query("DELETE FROM temp_audit_report_email WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 

                $this->db->query("DELETE FROM tickets WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 

                $this->db->query("DELETE FROM ttat_alarm_notifications WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 
                $this->db->query("DELETE FROM analog_control_limits_log WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")"); 
                $this->SitefunctionIot->deleteData("signup_temp","company_id",$company_id); // 23/10/2023
                $this->SitefunctionIot->deleteData("recipe_report","company_id",$company_id); // 23/10/2023
                $this->SitefunctionIot->deleteData("rooster_traceability","company_id",$company_id); // 23/10/2023
                $this->SitefunctionIot->deleteData("sap","company_id",$company_id); // 23/10/2023
                $this->SitefunctionIot->deleteData("sections","company_id",$company_id); // 23/10/2023
                $this->SitefunctionIot->deleteData("sensor_types","company_id",$company_id); // 23/10/2023
                $this->SitefunctionIot->deleteData("shifts","company_id",$company_id); // 23/10/2023
                $this->SitefunctionIot->deleteData("sites","company_id",$company_id); // 23/10/2023
                $this->SitefunctionIot->deleteData("tbl_auto_mailer_report","company_id",$company_id); // 23/10/2023
                // $this->SitefunctionIot->deleteData("tbl_company_jobs","company_id",$company_id); // 23/10/2023
                $this->SitefunctionIot->deleteData("tbl_cron_job_logs","company_id",$company_id); // 23/10/2023
                $this->SitefunctionIot->deleteData("tbl_department_master","company_id",$company_id); // 23/10/2023
                $this->SitefunctionIot->deleteData("tbl_external_reports","company_id",$company_id); // 23/10/2023
                $this->SitefunctionIot->deleteData("tbl_hourly_downtime_reason","company_id",$company_id); // 23/10/2023
                $this->SitefunctionIot->deleteData("tbl_iot_report_label","company_id",$company_id); // 23/10/2023
                $this->SitefunctionIot->deleteData("tbl_location_log","company_id",$company_id); // 23/10/2023
                $this->SitefunctionIot->deleteData("tbl_material_excel_log","company_id",$company_id); // 23/10/2023
                $this->SitefunctionIot->deleteData("tbl_model_mapping","company_id",$company_id); // 23/10/2023
                $this->SitefunctionIot->deleteData("tbl_module_report_users","company_id",$company_id); // 23/10/2023
                $this->SitefunctionIot->deleteData("tbl_multiple_resource_filter_log","company_id",$company_id); // 23/10/2023
                $this->SitefunctionIot->deleteData("tbl_reason_master","company_id",$company_id); // 23/10/2023
                if($this->db->table_exists("tbl_performance_setting")){
                    $this->SitefunctionIot->deleteData("tbl_performance_setting","comapny_id",$company_id);
                }
                $this->SitefunctionIot->deleteData("tbl_rejection","company_id",$company_id);
                $this->SitefunctionIot->deleteData("tbl_shift_dashboard_setting","company_id",$company_id);
                $this->SitefunctionIot->deleteData("tbl_shift_holidays","company_id",$company_id);
                $this->SitefunctionIot->deleteData("tbl_sku_production_material_planning","company_id",$company_id);
                $this->SitefunctionIot->deleteData("tbl_station_master","company_id",$company_id);
                $this->SitefunctionIot->deleteData("tbl_things_connect_dashboard_labels","company_id",$company_id);
                $this->SitefunctionIot->deleteData("tbl_weld_insight_dashboard_config","company_id",$company_id);
                $this->SitefunctionIot->deleteData("tbl_weld_insight_label_config","company_id",$company_id);
                /*End*/
                $this->SitefunctionIot->deleteData("ank_analog","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("ank_boolean","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("ank_counter","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("ank_device_allocation","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("ank_gateway","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("ank_shift","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("ank_tag_groups","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("bot","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("checksheets","company_id",$company_id); // 20/10/2023
                // $this->SitefunctionIot->deleteData("companies_users","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("company_databases","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("company_department","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("cron_schedule","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("device_add","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("device_types","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("devices","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("dynamic_labels","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("dynamic_labels","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("dynamic_labels_new","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("email_logs","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("form_via_form_report_esg_yearly","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("general_task_forms","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("global_tags","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("location_matrix","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("material_book","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("material_production_excel_log","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("material_production_planning_excel_log","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("material_production_upload","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("material_requirement_mail","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("material_subSku","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("material_tags","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("material_types","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("materials_description","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("materials_new","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("menu_labels","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("module_assigned","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("module_flow","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("module_flowdiagram","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("module_groups","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("module_linking","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("module_processflow","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("mpm_assets","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("mpm_line_speed","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("mpm_shift_update","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("opd_bmw_form","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("opd_bmw_signature","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("opd_doctor","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("opd_medicine_stock","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("opd_medicines","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("opd_patient_visits","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("opd_tags","company_id",$company_id); // 20/10/2023
                $this->SitefunctionIot->deleteData("po_details","company_id",$company_id); // 20/10/2023


                $this->SitefunctionIot->deleteData("ank_tags","company_id",$company_id); // tag delete
                $this->SitefunctionIot->deleteData("locations","company_id",$company_id); // location delete
                $this->SitefunctionIot->deleteData("plc_floattable_table_list","company_id",$company_id); //quarter delete
                $this->SitefunctionIot->deleteData("tbl_shift","company_id",$company_id); // shift delete
                $this->SitefunctionIot->deleteData("tbl_mould_planning","company_id",$company_id); // model delete
                $this->SitefunctionIot->deleteData("form_via_form_main_forms","company_id",$company_id); // Main form delete
                $this->SitefunctionIot->deleteData("form_via_form_schedules","company_id",$company_id);//main form schedule delete

                //@mitesh@22012026#ScheduleJobWorker
                $this->Sitefunction->addQueueForDeleteSchedule($company_id,'company_id');
                //end@mitesh@22012026#ScheduleJobWorkerined

                $this->SitefunctionIot->deleteData("form_via_form_sub_forms","company_id",$company_id); //sub form delete
                $this->db->query("SET FOREIGN_KEY_CHECKS = 0;");
                $this->SitefunctionIot->deleteData("modules","company_id",$company_id); //Module delete
                $this->db->query("SET FOREIGN_KEY_CHECKS = 0;");
                // $this->db->query("DELETE FROM industries WHERE user_id IN(SELECT user_id FROM users WHERE company_id = ".$company_id.")");
                $this->SitefunctionIot->deleteData("users","company_id",$company_id); //users delete 
                $this->db->query("SET FOREIGN_KEY_CHECKS = 0;");
                $this->SitefunctionIot->deleteData("companies","company_id",$company_id); // company delete

                $this->session->set_flashdata('success', 'Company Data Deleted Successfully.');
            }
            else
            {
                show_error('Unauthorized access.', 403);
                die;
            }
        }
        redirect($_SERVER['HTTP_REFERER'],'refresh');
    }


    /*  Get List of industry and edit data on industry id
    *   Created By: Vipin
    *   Created At: 16 june 2023
    */
    public function industryList()
    {
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        $this->output->set_header('Pragma: no-cache');
        $industry_id = $this->input->get("industry_id");
        if($industry_id){
            $edit_data = $this->Sitefunction->getIdWiseData("industries","industry_id",$industry_id);
            $data['edit_data'] = $edit_data;
            $data['industry_id'] = $industry_id;
        }
        $data['industry_list'] = $this->Sitefunction->getIdWiseDataAllData("industries","deleted_at",'0000-00-00 00:00:00');
        $this->load->view('company/industry_list',$data);
    }

    /*  add and edit of industry
    *   Created By: Vipin
    *   Created At: 16 june 2023
    */
    public function addIndustry()
    {
        $industry_names = $this->input->post('industry_name');
        $industry_id = $this->input->post('industry_id');
        $has_saved = false;
        $duplicate_found = false;
        $blank_found = false;

        if (!empty($industry_names) && is_array($industry_names)) {
            foreach ($industry_names as $industry_name) {
                $trimmed_name = trim(preg_replace('/\s+/', ' ', (string)$industry_name));
                if(empty($trimmed_name)){
                    $blank_found = true;
                    continue;
                }

                if ($this->industryNameAlreadyExists($trimmed_name, $industry_id)) {
                    $duplicate_found = true;
                    continue;
                }

                $dataArray = array(
                    "industry_name" => $trimmed_name,
                    "updated_at" => CURRENT_DATETIME
                );
                if(!empty($industry_id)){
                    //$this->db->update('industries',$dataArray,array('industry_id' => $industry_id));
                    $this->Sitefunction->updateData('industries','industry_id',$industry_id,$dataArray);
                    $this->session->set_flashdata('success', 'Updated Successfully.');
                    $has_saved = true;
                }
                else
                {
                    $dataArray['user_id'] = $this->user_id;
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    //$this->db->insert('industries',$dataArray);
                    $this->Sitefunction->insertData('industries',$dataArray);
                    $this->session->set_flashdata('success', 'Added Successfully.');
                    $has_saved = true;
                }
            }
        }

        if (!$has_saved) {
            $this->session->set_flashdata('error', $this->industrySaveErrorMessage($duplicate_found, $blank_found));
        }

        $this->redirectAfterIndustrySave($industry_id, $duplicate_found);
    }

    // @Nilesh@13102026 - case-insensitive match so Manufacturing and manufacturing are the same industry
    private function industryNameAlreadyExists($industryName, $excludeIndustryId)
    {
        $normalized = strtolower(trim(preg_replace('/\s+/', ' ', (string) $industryName)));
        if ($normalized === '') {
            return false;
        }

        $this->db->from('industries');
        $this->db->where(
            "LOWER(TRIM(REGEXP_REPLACE(industry_name, '[[:space:]]+', ' '))) = " . $this->db->escape($normalized),
            null,
            false
        );
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        if (!empty($excludeIndustryId)) {
            $this->db->where('industry_id !=', $excludeIndustryId);
        }
        $existing = $this->db->get()->row_array();
        return !empty($existing);
    }

    private function industrySaveErrorMessage($duplicateFound, $blankFound)
    {
        if ($duplicateFound) {
            return 'This industry name already exists.';
        }
        if ($blankFound) {
            return 'Industry name cannot be blank or whitespace only.';
        }
        return 'Please enter a valid industry name.';
    }

    private function redirectAfterIndustrySave($industryId, $duplicateFound)
    {
        if (!empty($industryId) && $duplicateFound) {
            redirect("admin/industry/list?industry_id=" . $industryId);
            return;
        }
        redirect("admin/industry/list");
    }

    /*  delete  of industry
    *   Created By: Vipin
    *   Created At: 16 june 2023
    */
    public function deleteIndustry()
    {
        $industry_id = $this->input->get('industry_id');       
        if(!empty($industry_id)){
            $this->db->update('industries',array("deleted_at" => CURRENT_DATETIME),array('industry_id' => $industry_id));
            $this->session->set_flashdata('success', 'Deleted Successfully.');
        }
   
        redirect("admin/industry/list",'refresh');
    }




    /*
    * @end
    */

    /*@kiran@24082023 - App-version-mangement */
    public function appVersionView(){
        $version_data = $this->db->order_by('id','desc')->get('app_versions')->row();
        $data['version_data'] = $version_data;
        $this->load->view('company/app_version_manage',$data);
    }
    public function appVersionStore(){
        $android = $this->input->post('android');
        $ios = $this->input->post('ios');
        $id = $this->input->post('id');
        if(!$android || !$ios){
            redirect($_SERVER['HTTP_REFERER']);
        }
        $insert_data = array(
            'android'=>$android,
            'ios'=>$ios,
            'created_at'=>CURRENT_DATETIME
        );
        if($id){
            $this->Sitefunction->updateData('app_versions','id',$id,$insert_data);
        }else{
            $this->Sitefunction->insertData('app_versions',$insert_data);
        }
        redirect($_SERVER['HTTP_REFERER']);
    }
    /*end*/

    // @maulik@04122024 - ## add new company
    public function addCompany(){
        $data = array();
        $company_id = $this->input->get("company_id");
        if($company_id){
            $edit_data = $this->Sitefunction->getIdWiseData("companies","company_id",$company_id);
            $data['edit_data'] = $edit_data;
            $data['company_id'] = $company_id;
            $company_admindata = $this->CompanyModel->getCompanyAdminDetail($company_id);
            //@kiran@22082026#passwordHashMigration - password is now a one-way bcrypt hash; never expose it to the view, admin must re-enter a password on every edit
            $company_admindata->password = '';
            $data['company_admindata'] = $company_admindata;
             // echo "<pre>";print_r($data['edit_data']);exit();
        }
        // $data['company_list'] = $this->CompanyModel->getCompanyList("companies","deleted");
        // echo $this->db->last_query();exit();
        $this->load->view('company/add_new_company', $data);
    }
    
    //@kiran@25032025#ssoMultiEmail
    public function mapCompanyView(){
        $id = $this->input->get('id');
        if(!$id){
            return false;
        }
        $userData = $this->Sitefunction->fetchDataSingleRow("users", ["user_id" => $id]);
        $email = $userData->email;
        $data['id'] = $id;
        $companies = $this->Sitefunction->fetchData("companies",["deleted_at"=>"0000-00-00 00:00:00","company_status"=>0]);
        $userCompany = $this->Sitefunction->fetchDataSingleRow("users",["deleted_at"=>"0000-00-00 00:00:00","email"=>$email],"GROUP_CONCAT(company_id) as company_ids");
        $data['selected_companies'] = $userCompany && $userCompany->company_ids ? explode(',',$userCompany->company_ids) : [];
        $data['companies'] = $companies;
        $data['email'] = $email;
        $this->load->view('user/user_new/user_company_map',$data);
    }
    public function mapCompanyStore() {
        $id = $this->input->post('id');
        $company_ids = $this->input->post('company_ids');

        // Validate required inputs
        if (empty($id) || empty($company_ids)) {
            $this->session->set_flashdata('error', 'Please select a company to map.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        // Filter out any empty company IDs
        $company_id_ar = array_filter($company_ids);
        if (empty($company_id_ar)) {
            $this->session->set_flashdata('error', 'Please select a company to map.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        // Fetch user data
        $userData = $this->Sitefunction->fetchDataSingleRow("users", ["user_id" => $id]);

        if (!$userData) {
            $this->session->set_flashdata('error', 'User not found.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        foreach ($company_id_ar as $company_id) {
            // Check if the user is already mapped to the company
            $checkAlready = $this->Sitefunction->fetchDataSingleRow("users", [
                "company_id" => $company_id,
                "email" => $userData->email,
                "deleted_at" => "0000-00-00 00:00:00"
            ], 'user_id');
            
            if ($checkAlready) {
                $this->session->set_flashdata('error', 'User with same email already exists in selected company.');
                redirect($_SERVER['HTTP_REFERER']);
            }

            // Prepare new user data for insertion
            $insert_data = (array) $userData;
            unset($insert_data['user_id']);
            $insert_data['user_modules'] = "";
            $insert_data['user_admin_modules'] = "";
            $insert_data['site_id'] = 0;
            $insert_data['plant_id'] = 0;
            $insert_data['selected_module_id'] = NULL;
            $insert_data['company_id'] = $company_id;
            $insert_data['last_logged_in'] = NULL;
            $insert_data['web_session_module_id'] = NULL;
            $insert_data['group_id'] = NULL;
            // @Nilesh@13102026 - new mapped user row should not keep a zero created_at
            $insert_data['created_at'] = $this->mappedUserCreatedAt(
                isset($insert_data['created_at']) ? $insert_data['created_at'] : ''
            );
            // Insert new mapping
            $this->Sitefunction->insertData("users", $insert_data);
        }

        $this->session->set_flashdata('success', 'Company mapped successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }
    // end@kiran

    public function changeInsightStatus(){
        $company_id = $this->input->get("company_id");
        $insight_status = $this->input->get("insight_status");  
        $data = array("updated_at"=>CURRENT_DATETIME,"dashboard_insight_status"=>$insight_status);
        $this->Sitefunction->updateData("companies","company_id",$company_id,$data);
        $this->session->set_flashdata('success', 'Company Updated.');
        redirect($_SERVER['HTTP_REFERER']);
    }

    // @Nilesh@10092026## - user acknowledgement list
    public function userAcknowledgementList(){
        $acknowledgement_id = (int) $this->input->get("acknowledgement_id");
        $data = array();
        if ($acknowledgement_id > 0) {
            $edit_data = $this->getLaunchableAcknowledgement($acknowledgement_id);
            if ($edit_data === null) {
                $this->session->set_flashdata('error', 'Only a draft consent can be edited.');
                redirect("admin/user/acknowledgement/list", 'refresh');
                return;
            }
            $data['edit_data'] = $edit_data;
            $data['acknowledgement_id'] = $acknowledgement_id;
        }
        $data['user_acknowledgement_list'] = $this->Sitefunction->fetchData(
            "user_acknowledgement",
            array("deleted_at" => "0000-00-00 00:00:00"),
            null,
            "id",
            "DESC"
        );
        $data['ack_field_limits'] = $this->getUserAcknowledgementFieldLimits();
        $this->load->view('company/user_acknowledgement_list', $data);
    }

    public function userAcknowledgementAdd(){
        $acknowledgement_id = $this->input->post('acknowledgement_id');
        if (!empty($acknowledgement_id) && $this->getLaunchableAcknowledgement((int) $acknowledgement_id) === null) {
            $this->session->set_flashdata('error', 'Only a draft consent can be updated.');
            redirect("admin/user/acknowledgement/list", 'refresh');
            return;
        }

        $fields = $this->getTrimmedUserAcknowledgementFields();
        $validationError = $this->getUserAcknowledgementFieldError($fields);
        if ($validationError !== '') {
            $this->session->set_flashdata('error', $validationError);
            redirect("admin/user/acknowledgement/list", 'refresh');
            return;
        }

        $payload = $this->buildUserAcknowledgementPayload($fields);

        if (!empty($acknowledgement_id)) {
            $this->Sitefunction->updateData("user_acknowledgement", "id", $acknowledgement_id, $payload);
            $this->session->set_flashdata('success', 'Consent Updated Successfully.');
        } else {
            $payload['created_at'] = CURRENT_DATETIME;
            $payload['deleted_at'] = '0000-00-00 00:00:00';
            $payload['acknowlegment_status'] = 0;
            $this->Sitefunction->insertData("user_acknowledgement", $payload);
            $this->session->set_flashdata('success', 'Consent Added Successfully.');
        }
        redirect("admin/user/acknowledgement/list", 'refresh');
    }

    public function userAcknowledgementChangeStatus(){
        $acknowledgement_id = (int) $this->input->post('acknowledgement_id');
        $status = (int) $this->input->post('acknowlegment_status');
        if ($status !== 0) {
            $status = 1;
        }

        if ($acknowledgement_id < 1) {
            echo json_encode(array('status' => false));
            return;
        }

        $this->Sitefunction->updateData("user_acknowledgement", "id", $acknowledgement_id, array(
            "acknowlegment_status" => $status,
            "updated_at" => CURRENT_DATETIME,
        ));
        echo json_encode(array('status' => true, 'new_value' => $status));
    }

    public function userAcknowledgementLaunch(){
        $acknowledgement_id = (int) $this->input->post('acknowledgement_id');
        $row = $this->getLaunchableAcknowledgement($acknowledgement_id);
        if ($row === null) {
            echo json_encode(array('status' => false, 'message' => 'Only a draft consent can be launched.'));
            return;
        }

        $validationError = $this->getUserAcknowledgementFieldError(
            $this->getUserAcknowledgementFieldsFromRow($row)
        );
        if ($validationError !== '') {
            echo json_encode(array(
                'status' => false,
                'message' => 'Cannot launch this consent. ' . $validationError
            ));
            return;
        }

        $this->Sitefunction->updateData("user_acknowledgement", "id", $acknowledgement_id, array(
            "acknowlegment_status" => 1,
            "updated_at" => CURRENT_DATETIME,
        ));
        $this->archiveOtherAcknowledgements($acknowledgement_id);
        echo json_encode(array('status' => true));
    }

    private function getLaunchableAcknowledgement($acknowledgement_id){
        if ($acknowledgement_id < 1) {
            return null;
        }
        $row = $this->Sitefunction->getIdWiseData("user_acknowledgement", "id", $acknowledgement_id);
        if (empty($row) || (string) $row->deleted_at !== '0000-00-00 00:00:00') {
            return null;
        }
        if ((int) $row->acknowlegment_status !== 0) {
            return null;
        }
        return $row;
    }

    private function archiveOtherAcknowledgements($acknowledgement_id){
        $this->Sitefunction->update_data(
            "user_acknowledgement",
            array(
                "id !=" => $acknowledgement_id,
                "deleted_at" => "0000-00-00 00:00:00",
                "acknowlegment_status" => 1,
            ),
            array(
                "acknowlegment_status" => 2,
                "updated_at" => CURRENT_DATETIME,
            )
        );
    }

    public function userAcknowledgementDelete(){
        $acknowledgement_id = $this->input->get('acknowledgement_id');
        if (!empty($acknowledgement_id)) {
            $deleteUp = array(
                "deleted_at" => CURRENT_DATETIME,
                "updated_at" => CURRENT_DATETIME
            );
            $this->Sitefunction->updateData("user_acknowledgement", "id", $acknowledgement_id, $deleteUp);
            $this->session->set_flashdata('success', 'Consent Deleted Successfully.');
        }
        redirect("admin/user/acknowledgement/list", 'refresh');
    }

    private function getTrimmedUserAcknowledgementFields(){
        return array(
            'title' => $this->getRawAcknowledgementPost('acknowlegment_title'),
            'description' => $this->getRawAcknowledgementPost('acknowlegment_description'),
            'checkbox_title' => $this->getRawAcknowledgementPost('acknowlegment_checkbox_title'),
            'button_title' => $this->getRawAcknowledgementPost('acknowlegment_button_title'),
        );
    }

    private function getRawAcknowledgementPost($fieldName){
        return trim((string) $this->input->post($fieldName, FALSE));
    }

    private function getUserAcknowledgementFieldsFromRow($row){
        return array(
            'title' => trim((string) $row->acknowlegment_title),
            'description' => trim((string) $row->acknowlegment_description),
            'checkbox_title' => trim((string) $row->acknowlegment_checkbox_title),
            'button_title' => trim((string) $row->acknowlegment_button_title),
        );
    }

    private function getUserAcknowledgementFieldLimits(){
        return array(
            'title' => 100,
            'description' => 1000,
            'checkbox_title' => 150,
            'button_title' => 50,
        );
    }

    private function getAcknowledgementCharLength($value){
        if (function_exists('mb_strlen')) {
            return mb_strlen($value, 'UTF-8');
        }
        return strlen($value);
    }

    private function getUserAcknowledgementFieldError($fields){
        $messages = array();
        if ($fields['title'] === '') {
            $messages[] = 'Acknowledgement title is required.';
        }
        if ($fields['description'] === '') {
            $messages[] = 'Acknowledgement description is required.';
        }
        if ($fields['checkbox_title'] === '') {
            $messages[] = 'Acknowledgement checkbox title is required.';
        }
        if ($fields['button_title'] === '') {
            $messages[] = 'Acknowledgement button title is required.';
        }

        $limits = $this->getUserAcknowledgementFieldLimits();
        $lengthLabels = array(
            'title' => 'Acknowledgement title',
            'description' => 'Acknowledgement description',
            'checkbox_title' => 'Acknowledgement checkbox title',
            'button_title' => 'Acknowledgement button title',
        );
        foreach ($limits as $fieldKey => $maxLength) {
            if ($fields[$fieldKey] === '') {
                continue;
            }
            if ($this->getAcknowledgementCharLength($fields[$fieldKey]) > $maxLength) {
                $messages[] = $lengthLabels[$fieldKey] . ' cannot exceed ' . $maxLength . ' characters.';
            }
        }

        if (empty($messages)) {
            return '';
        }
        return implode(' ', $messages);
    }

    private function buildUserAcknowledgementPayload($fields){
        return array(
            "acknowlegment_title" => $fields['title'],
            "acknowlegment_description" => $fields['description'],
            "acknowlegment_checkbox_title" => $fields['checkbox_title'],
            "acknowlegment_button_title" => $fields['button_title'],
            "updated_at" => CURRENT_DATETIME,
        );
    }

    // @shiv-shankar - UI change converting a stored date into DD-MM-YYYY for list tables
    private function formatListDate($value)
    {
        if (!is_string($value) && !is_numeric($value)) {
            return '';
        }
        $value = trim((string) $value);
        if ($value === '' || strpos($value, '0000-00-00') === 0) {
            return '';
        }
        $timestamp = strtotime($value);
        if ($timestamp === false) {
            return '';
        }
        return date('d-m-Y', $timestamp);
    }

    // @Nilesh@13102026 - keep a real created_at when a company mapping inserts a user row
    private function mappedUserCreatedAt($createdAt)
    {
        if (!is_string($createdAt)) {
            return CURRENT_DATETIME;
        }
        $createdAt = trim($createdAt);
        if ($createdAt === '' || strpos($createdAt, '0000-00-00') === 0) {
            return CURRENT_DATETIME;
        }
        $date = DateTime::createFromFormat('Y-m-d H:i:s', $createdAt);
        if (!$date instanceof DateTime || $date->format('Y-m-d H:i:s') !== $createdAt) {
            return CURRENT_DATETIME;
        }
        return $createdAt;
    }
    // end@Nilesh@10092026## - user acknowledgement list

}

?>
