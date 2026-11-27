<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

//session_start();

class DepartmentController extends CI_Controller {

	public function __construct()
    {
        parent::__construct();
        $this->load->model('Sitefunction');
        $this->load->model('User');
        $this->load->model('DepartmentModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }

        $this->company_id = $this->session->userdata('company_data')['company_id'];
        
    }

	public function departmentList($plant_id)
    {        
    	$department_id = $this->input->get("department_id");
        if($department_id !=''){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("departments","department_id",$department_id);
            $data['department_id'] = $department_id;
        }

        $data['plant_id'] = $plant_id;
        $plant_data = $this->Sitefunction->getIdWiseData("plants","plant_id",$plant_id);
        $data['site_id'] = $plant_data->site_id;

        $data['department_list'] = $this->Sitefunction->getIdWiseDataAllData("departments","plant_id",$plant_id);            
        $this->load->view('settings/infra/infraSettings/department/department_list',$data);
    }

    public function departmentList_menu()
    {
        $department_id = $this->input->get("department_id");
        if($department_id !=''){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("departments","department_id",$department_id);
            $plant_data = $this->Sitefunction->getIdWiseData("plants","plant_id",$data['edit_data']->plant_id);
            $data['department_id'] = $department_id;
            $data['edit_data']->site_id = $plant_data->site_id;
            $data['edit_data']->area_owner = $data['edit_data']->area_owner ? explode(',',$data['edit_data']->area_owner) : array();
        }

        $data['department_list_menu'] = 'yes';
        $data['site_list'] = $this->Sitefunction->get_data_by_id("sites","company_id",$this->company_id);
        $data['department_list'] = $this->DepartmentModel->getDepartmentList($this->company_id); 
        $data['plantadmins'] = $this->User->getPlantAdmins($this->company_id);
        $this->load->view('settings/infra/infraSettings/department/department_list',$data);
    }

    public function departmentInsert()
    {
        $this->UrlAccessModel->canAcessSetupInfra();//@mitesh@27112024#brokenaccesscontrol

        
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
            redirect("login",'refresh');die();
        }
        
        $user_id_login = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $referer = $_SERVER['HTTP_REFERER'] ?? '';

        $baseUrl = strtok($referer, '?');

        // Define new query parameters
        $newParams = [
            'site_id' => $_POST['site_id'] ?? '',
            'plant_id' => $_POST['plant_id'] ?? '',
            'department_id' => $_POST['department_id'] ?? ''
        ];
        
        // Build the new URL
        $url = $baseUrl . '?' . http_build_query($newParams);

        
        $insertData = $_POST;

        unset($insertData['csrf_token']);
        unset($insertData['ci_csrf_token']);

// echo "<pre>";print_r($insertData);exit();

        if(isset($_POST['area_owner'])){
            $insertData['area_owner'] = implode(',', $_POST['area_owner']);
        }
        unset($insertData['site_id']);
        // if(isset($insertData['csrf_token'])){
        //     unset($insertData['csrf_token']);
        // }
        unset($insertData['ci_csrf_token']);
        $insertData['user_id'] = $user_id_login;
        $departmentName = isset($_POST['department_name']) ? trim((string) $_POST['department_name']) : '';
        $nameError = $this->infraNameError($departmentName, 'Name');
        if ($nameError !== '') {
            $this->session->set_flashdata('error', $nameError);
            redirect($url, 'refresh');
            die();
        }
        $insertData['department_name'] = $departmentName;
        $_POST['department_name'] = $departmentName;
        $array_arg_check = array("table"=>"departments","fieldname"=>"department_name","id"=>$departmentName,"fieldname2"=>"plant_id","id2"=>$_POST['plant_id'],"fieldnotequal"=>"department_id","fieldnotid"=>isset($_POST['department_id']) ? $_POST['department_id'] : null);
        $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);
        
        if($already !='') {
            $this->session->set_flashdata('error', 'Name is already exits.');
            redirect($url,'refresh');die();
        }

        if(isset($_POST['department_id']) && !empty($_POST['department_id'])){
            if(isset($_POST['department_list_menu'])){
                $url = "admin/department/list"; 
                unset($insertData['department_list_menu']);
            }else{
                $url = "admin/department/list/".$_POST['plant_id'];
            }

            //@kiran@13062025
            if($this->input->post('return_url')){
                $url = $this->input->post('return_url');
                unset($insertData['return_url']);
            }

            $department_id = $_POST['department_id'];
            $insertData['updated_at'] = CURRENT_DATETIME;                
            $id = $this->Sitefunction->updateData("departments","department_id",$department_id,$insertData);
            //@maulik@mixpanel-13/11/2024
            $this->MixPanelModal->trackActivity(
                $this->user_id,
                'Admin - Department Updated',
                array(
                    // "Module ID" => $this->module_id,
                    "Company ID" =>  $this->company_id,
                    'Department Id' => $department_id,
                    'Department Name' => $_POST['department_name'],
                )
            );
            $msg = "Updated";
            $this->session->set_flashdata('success', $msg.' Successfully.');
            redirect($url,'refresh');
            
        }else{
            
            //@kiran@13062025
            if($this->input->post('return_url')){
                $url = $this->input->post('return_url');
                unset($insertData['return_url']);
            }
            
            if(isset($_POST['department_list_menu'])){
                unset($insertData['department_list_menu']);
            }
            
            $insertData['created_at'] = CURRENT_DATETIME;
            $id = $this->Sitefunction->insertData("departments",$insertData);
            $msg = "Inserted";
            $this->session->set_flashdata('success', $msg.' Successfully.');
        }

        // $this->session->set_flashdata('error', 'Insert Error.');
        // if($id){
            // $this->session->set_flashdata('success', $msg.' Successfully.');
        // }
        redirect($url);
    }

    public function departmentDelete($id)
    {
        $this->UrlAccessModel->canAcessSetupInfra();//@mitesh@27112024#brokenaccesscontrol


        //@uditPrajapati@28022025
        $referer = $_SERVER['HTTP_REFERER'] ?? '';

        $baseUrl = strtok($referer, '?');

        // Define new query parameters
        $newParams = [
            'site_id' => $_GET['site_id'] ?? '',
            'plant_id' => $_GET['plant_id'] ?? '',
//            'department_id' => $_GET['department_id'] ?? ''
        ];
        
        // Build the new URL
        $url = $baseUrl . '?' . http_build_query($newParams);
        
       
        if($id !=''){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("departments","department_id",$id,$deleteUp);

            #ActivityLog-start
            $logData = [
                "action"=>"delete",
                "table_name"=>"departments",
                "table_id"=>$id,
                "log_type"=>'department_delete',
                "additional_data"=>"department_id = $id",
                "existing_entry"=>null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end

            //@maulik@mixpanel-13/11/2024
            $dept_data = $this->Sitefunction->fetchData("departments",array("department_id"=>$id),"department_name")[0]??"";
            $this->MixPanelModal->trackActivity(
                $this->user_id,
                'Admin - Department Deleted',
                array(
                    // "Module ID" => $this->module_id,
                    "Company ID" =>  $this->company_id,
                    'Department Id' => $id,
                    'Department Name' => $dept_data->department_name,
                )
            );

            //@kiran@14102024 - Set department & line 0 in locations table
            $currenttime = CURRENT_DATETIME;
            $this->db->query("UPDATE locations lt
                SET lt.department_id = 0,lt.line_id = 0,lt.updated_at = '".$currenttime."'
                WHERE lt.department_id =".$id);
            $this->db->query("UPDATE `lines` lt
                SET lt.department_id = 0,lt.updated_at = '".$currenttime."',lt.deleted_at = '".$currenttime."'
                WHERE lt.department_id =".$id);

            $this->session->set_flashdata('success', 'Deleted Successfully.'); 
            redirect($url);
        }
    }

    public function departmentListAjax()
    {
        $plant_id = $this->input->get("plant_id");
        $department_list = $this->DepartmentModel->departmentListPlantWise($plant_id);
        echo json_encode($department_list);
    }
    public function departmentListAjaxNew()
    {
        $plant_id = $this->input->get("plant_id");
        if(!is_array($plant_id)){
            $plant_id = explode(",", $plant_id);
        }
        $department_list = $this->DepartmentModel->departmentListPlantWise_new($plant_id);
        // echo $this->db->last_query();exit();
        echo json_encode($department_list);
    }

    public function departmentListChecksheetAjax()
    {
        $plant_id = $this->input->get("plant_id");
        $department_list = $this->DepartmentModel->departmentListChecksheetAjax($plant_id);
        echo json_encode($department_list);
    }

    public function changeStatus()
    {
        $department_id = $this->input->get("department_id");
        $status = $this->input->get("status");  
        
        $data = array("updated_at"=>CURRENT_DATETIME,"status"=>$status);
        $this->Sitefunction->updateData("departments","department_id",$department_id,$data);
        $this->session->set_flashdata('success', 'Department Updated.');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function departmentCSVStore()
    {
        $url = $_SERVER['HTTP_REFERER'];
        if($_FILES['department_csv_file']['size'] == 0) {
            $this->session->set_flashdata('error_csv', 'Please fill all field.');
            redirect($_SERVER['HTTP_REFERER']);die();
        }

        $ext = pathinfo($_FILES['department_csv_file']['name'], PATHINFO_EXTENSION);
        if($ext != 'csv'){
            $this->session->set_flashdata('error_csv', 'Please upload file in csv format.');
            redirect($_SERVER['HTTP_REFERER']);die();
        }

        $file = $_FILES['department_csv_file']['tmp_name'];
        $handle = fopen($file,"r");
        
        $w=0;
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE)
        {
            if($w > 0){
                $department = addslashes($data[0]);
                $location = addslashes($data[1]);

                $array_arg_check = array("table"=>"departments","fieldname"=>"department_name","id"=>$department,"fieldname2"=>"plant_id","id2"=>$_POST['plant_id'],"fieldnotequal"=>"department_id","fieldnotid"=>isset($_POST['department_id']) ? $_POST['department_id'] : null);
                $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);

                if($already !='')
                {
                    $department_id = $already->department_id; 

                    $loc_arg_check = array("table"=>"locations","fieldname"=>"location_name","id"=>$location,"fieldname2"=>"department_id","id2"=>$department_id,"fieldnotequal"=>"location_id","fieldnotid"=>isset($_POST['location_id']) ? $_POST['location_id'] : null);
                    $localready = $this->Sitefunction->checkAlreadyExitsName($loc_arg_check);

                    if($localready == '')
                    {
                        $locationInsert = array('department_id'=>$department_id, 'user_id'=>$this->user_id, 'location_name'=>$location, 'created_at'=>CURRENT_DATETIME);
                        $data_insert_loc_id = $this->Sitefunction->insertData("locations",$locationInsert);
                    }
                }
                else
                {
                    $departmentInsert = array('plant_id'=>$_POST['plant_id'], 'user_id'=>$this->user_id, 'department_name'=>$department, 'status'=>0, 'created_at'=>CURRENT_DATETIME);
                    $data_insert_id = $this->Sitefunction->insertData("departments",$departmentInsert);

                    $locationInsert = array('department_id'=>$data_insert_id, 'user_id'=>$this->user_id, 'location_name'=>$location, 'created_at'=>CURRENT_DATETIME);
                    $data_insert_loc_id = $this->Sitefunction->insertData("locations",$locationInsert);
                }
            }
            $w++;
        }
        fclose($handle);
        
        $this->session->set_flashdata('error_csv', 'Insert Error.');
        if(isset($data_insert_loc_id))
        {
            $this->session->set_flashdata('success_csv', 'Department inserted successfully.');
        }
        
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function areaMapView(){
        $area_id = $this->input->get("area_id");
        if(!$area_id){
            return "";
        }

        $this->load->model('DigitalTwinModel');
        
        $array_arg = array("department_id"=>$area_id);
        $data['area_resources'] = $this->DigitalTwinModel->digitaltwinAreaResources($array_arg);

        $module_list = $this->ModuleModel->getModulesFromCompanyIds(array('id'=>$this->company_id));
        $data['module_list'] = $module_list;

        $array_arg = array("company_id"=>$this->company_id);
        $resource_list = $this->DigitalTwinModel->digitaltwinResourcesNotAssigned($array_arg);
        $data['resource_list'] = $resource_list;
        $data['area_id'] = $area_id;

        $data['area_data'] = $this->Sitefunction->fetchData("departments",array("department_id"=>$area_id))[0] ?? "";

        $this->load->view("settings/digital_twin/area_map",$data);
    }

    public function approverMapView(){
        $area_id = $this->input->get("area_id");
        if(!$area_id){
            return "";
        }

        $this->load->model('DigitalTwinModel');
        
        $data['area_id'] = $area_id;

        $q_area = $this->db->query("SELECT user_id,(SELECT GROUP_CONCAT(firstname,' ',lastname) FROM users WHERE user_id = user_areas.user_id) as name FROM user_areas WHERE area_id = '".$area_id."' AND user_id IN (SELECT user_id FROM users WHERE user_type = 'Approver')");
        $data['user_areas'] = $q_area->num_rows() > 0 ? $q_area->result() : array();

        $approver_1 = $this->Sitefunction->fetchData("user_areas",array("area_id"=>$area_id,"approval_sequence"=>1),"user_id")[0] ?? "";
        $data['approver_1'] = $approver_1->user_id ?? "";

        $approver_2 = $this->Sitefunction->fetchData("user_areas",array("area_id"=>$area_id,"approval_sequence"=>2),"user_id")[0] ?? "";
        $data['approver_2'] = $approver_2->user_id ?? "";

        $approver_3 = $this->Sitefunction->fetchData("user_areas",array("area_id"=>$area_id,"approval_sequence"=>3),"user_id")[0] ?? "";
        $data['approver_3'] = $approver_3->user_id ?? "";

        $this->load->view("settings/digital_twin/area_approver_map",$data);
    }

    private function infraNameError($name, $label)
    {
        $clean = is_string($name) ? trim($name) : '';
        if ($clean === '') {
            return $label . ' cannot contain only spaces.';
        }
        $length = function_exists('mb_strlen') ? mb_strlen($clean, 'UTF-8') : strlen($clean);
        if ($length > 100) {
            return $label . ' cannot be longer than 100 characters.';
        }
        return '';
    }
}
