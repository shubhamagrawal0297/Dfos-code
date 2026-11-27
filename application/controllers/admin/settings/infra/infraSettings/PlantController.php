<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class PlantController extends CI_Controller {

    protected $table_users = 'users';

    public function __construct()
    {
            parent::__construct();
            $this->load->model('User');
            $this->load->model('Sitefunction');
            $this->load->model('PlantModel');
            
    }

    public function plant_list($site_id)
    {
        $this->Sitefunction->checkIsUserLogin();
        $plant_id = $this->input->get("plant_id");
        if($plant_id !=''){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("plants","plant_id",$plant_id);
            $data['plant_id'] = $plant_id;
        }

        $data['site_id'] = $site_id;
        $data['plant_list'] = $this->PlantModel->getPlantList($site_id);
        $this->load->view('settings/infra/infraSettings/plant/plant_list',$data);
    }

    public function plant_list_menu()
    {
        $this->Sitefunction->checkIsUserLogin();
        $plant_id = $this->input->get("plant_id");
        if($plant_id !=''){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("plants","plant_id",$plant_id);
            $data['plant_id'] = $plant_id;
        }

        $data['plant_list_menu'] = 'yes';
        $company_id = $this->session->userdata("company_data")['company_id'];

        $data['site_list'] = $this->Sitefunction->get_data_by_id("sites","company_id",$company_id);

        $data['plant_list'] = $this->PlantModel->getPlantListMenu($company_id);
        $this->load->view('settings/infra/infraSettings/plant/plant_list',$data);
    }

    public function plant_add()
    {
        $this->UrlAccessModel->canAcessSetupInfra();//@mitesh@27112024#brokenaccesscontrol
        
        $this->Sitefunction->checkIsUserLogin();
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $plant_name = $this->input->post("plant_name");
        $site_id = $this->input->post("site_id");
        $referer = $_SERVER['HTTP_REFERER'] ?? '';

        $baseUrl = strtok($referer, '?');

        // Define new query parameters
        $newParams = [
            'site_id' => $_POST['site_id'] ?? '',
        ];
        
        // Build the new URL
        $url = $baseUrl . '?' . http_build_query($newParams);

        $id= $this->input->post("plant_id"); //update
        $is_tracking_allowed= $this->input->post("is_tracking_allowed");
        $plant_name = is_string($plant_name) ? trim($plant_name) : '';
        $nameError = $this->infraNameError($plant_name, 'Name');
        if ($nameError !== '') {
            $this->session->set_flashdata('error', $nameError);
            redirect($url);die();
        }

        if(!$site_id)
        {
            redirect($url);die();
        }

        $data_insert = array("plant_name"=>$plant_name,"user_id"=>$user_id,'site_id'=>$site_id,"plant_status"=>0);
        $data_insert['is_tracking_allowed'] = $is_tracking_allowed == 1 ? 1 : 0;
        $array_arg_check = array("table"=>"plants","fieldname"=>"plant_name","id"=>$plant_name,"fieldname2"=>"site_id","id2"=>$site_id,"fieldnotequal"=>"plant_id","fieldnotid"=>$id);
        $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);
        if($already !='')
        {
            $this->session->set_flashdata('error', 'Name is already exits.');
            redirect($url);die();
        }
        
        if(isset($id) && $id !='')
        {     
            $url = "admin/plant/list/".$_POST['site_id'];
            if(isset($_POST['plant_list_menu'])){
                $url = "admin/plant/list/";
                unset($insertData['plant_list_menu']);
            }

            //@kiran@13062025
            if($this->input->post('return_url')){
                $url = $this->input->post('return_url');
                unset($data_insert['return_url']);
            }

            $data_insert['updated_at'] = CURRENT_DATETIME;                
            $data_insert_id = $this->Sitefunction->updateData("plants","plant_id",$id,$data_insert);
            //@maulik@mixpanel-13/11/2024
            $this->MixPanelModal->trackActivity(
                $this->user_id,
                'Admin - Plant Updated',
                array(
                    "Company ID" =>  $this->company_id,
                    'Plant Id' => $id,
                    'Plant Name' => $plant_name,
                )
            );

            $this->session->set_flashdata('success', 'Updated Successfully.');
            redirect($url,'refresh');
        }
        else
        {
            //@kiran@13062025
            if($this->input->post('return_url')){
                $url = $this->input->post('return_url');
                unset($data_insert['return_url']);
            }
            
            $data_insert['created_at'] = CURRENT_DATETIME;
            $data_insert_id = $this->Sitefunction->insertData("plants",$data_insert);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
            redirect($url);
        }
    }

    public function plantListAjax()
    {
        $this->UrlAccessModel->canAcessSetupInfra();//@mitesh@27112024#brokenaccesscontrol

        $this->Sitefunction->checkIsUserLogin();
        $site_id = $this->input->get("site_id");
        $plant_list = $this->PlantModel->getPlantList($site_id);
        echo json_encode($plant_list);
    }
    
    public function plantDelete($id)
    {
        $this->UrlAccessModel->canAcessSetupInfra();//@mitesh@27112024#brokenaccesscontrol

         //@uditPrajapati@28022025
         $referer = $_SERVER['HTTP_REFERER'] ?? '';

         $baseUrl = strtok($referer, '?');
 
         // Define new query parameters
         $newParams = [
             'site_id' => $_GET['site_id'] ?? '',
         ];
         
         // Build the new URL
         $url = $baseUrl . '?' . http_build_query($newParams);
 

        $this->Sitefunction->checkIsUserLogin();
        if($id !=''){

            $this->db->trans_start(); #StartTransaction

            /*$deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("plants","plant_id",$id,$deleteUp);*/

            /*$deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->CommonConnectionModel->updateData("users","plant_id",$id,$deleteUp);*/

            /*----- @kiran@06022024*/
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("plants","plant_id",$id,$deleteUp);

            #ActivityLog-start
            $logData = [
                "action"=>"delete",
                "table_name"=>"plants",
                "table_id"=>$id,
                "log_type"=>'plant_delete',
                "additional_data"=>"plant_id = $id",
                "existing_entry"=>null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end

            $this->Sitefunction->updateData("departments","plant_id",$id,$deleteUp);

            #ActivityLog-start
            $logData = [
                "action"=>"delete",
                "table_name"=>"departments",
                "table_id"=>$id,
                "log_type"=>'department_delete',
                "additional_data"=>"plant_id = $id, deleted after plant_delete",
                "existing_entry"=>null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
            
            $deleteUp = array("plant_id"=>0,"updated_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("users","plant_id",$id,$deleteUp);

            #ActivityLog-start
            $logData = [
                "action"=>"update",
                "table_name"=>"users",
                "table_id"=>$id,
                "log_type"=>'users_update',
                "additional_data"=>"plant_id = $id set plant_id = 0, updated after department_delete",
                "existing_entry"=>null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end

            //Remove user plant mapping
            $this->Sitefunction->deleteData("user_plants","plant_id",$id);

            #ActivityLog-start
            $logData = [
                "action"=>"delete",
                "table_name"=>"user_plants",
                "table_id"=>$id,
                "log_type"=>'user_plant_delete',
                "additional_data"=>"plant_id = $id, deleted after users_update",
                "existing_entry"=>null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end

            //Delete Line
            $currenttime = CURRENT_DATETIME;
            //Delete area mapping with user
            $this->db->query("DELETE lt FROM user_areas lt
                JOIN departments dt ON dt.department_id = lt.area_id
                WHERE dt.plant_id = ?",
                [$id]);
            //Remove mapping Resource(Location)
            $this->db->query("UPDATE locations lt
                JOIN departments dt
                ON dt.department_id = lt.department_id
                SET lt.department_id = 0,lt.line_id=0,lt.updated_at = '".$currenttime."'
                WHERE dt.plant_id =".$id);

            //@kiran@14102024 - Set department & line 0 in locations table
            $this->db->query("UPDATE `lines` lt
                JOIN departments dt
                ON dt.department_id = lt.department_id
                SET lt.department_id = 0,lt.updated_at = '".$currenttime."'
                WHERE dt.department_id =".$id);

            /*---end---*/

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback(); #Rollback
                $this->session->set_flashdata('error', 'Something went wrong! Please try again');
            } else {
                $this->db->trans_complete(); #Commit
                $this->session->set_flashdata('success', 'Deleted Successfully.');
            }
            //@maulik@mixpanel-13/11/2024
            $plant_data = $this->Sitefunction->fetchData("plants",array("plant_id"=>$id),"plant_name")[0]??"";
            $this->MixPanelModal->trackActivity(
                $this->user_id,
                'Admin - Plant Deleted',
                array(
                    "Company ID" =>  $this->company_id,
                    'Plant Id' => $id,
                    'Plant Name' => $plant_data->plant_name,
                )
            );
            redirect($url);
        }
    }
	
	/****************** Ankit Code *******************/
	
	public function pclModelListAjax()
    {
        $pc_model_id = $this->input->get("pc_model_id");
        $pclm_list = $this->PlantModel->getPCLModeltList($pc_model_id);
        echo json_encode($pclm_list);
    }
	
	public function pclModelListAjaxAll()
    {
        $device_brand_id = $this->input->get("device_brand_id");
        $pclm_list = $this->PlantModel->getPCLModeltListAll($device_brand_id);
        echo json_encode($pclm_list);
    }
	
	/****************** End Ankit Code *******************/
    public function plantListAjaxMultiple(){
        $site_ids = $this->input->get("site_ids");
        if(!$site_ids) {
            echo json_encode(array());die();
        }

        $this->db->where_in("site_id",$site_ids);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("plant_status",0);
        $res = $this->db->get("plants");
        if($res->num_rows() == 0){
            echo json_encode(array());die();
        }
        echo json_encode($res->result());
    }
    public function departmentListAjaxMultiple(){
        $plant_ids = $this->input->get("plant_ids");
        if(!$plant_ids){
            echo json_encode(array());die();
        }

        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        if($module_id){
            $this->db->where("FIND_IN_SET('".$module_id."',area_modules) !=", 0);
        }
        
        $this->db->where_in("plant_id",$plant_ids);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("status",0);
        $res = $this->db->get("departments");
        if($res->num_rows() == 0) {
            echo json_encode(array());die();
        }
        echo json_encode($res->result());
    }

    public function LineListAjaxMultiple(){
        $area_ids = $this->input->get("area_ids");
        if(!$area_ids){
            echo json_encode(array());die();
        }

        // $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        // if($module_id){
        //     $this->db->where("FIND_IN_SET('".$module_id."',area_modules) !=", 0);
        // }
        
        $this->db->where_in("department_id",$area_ids);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("status",0);
        $res = $this->db->get("lines");
        if($res->num_rows() == 0) {
            // echo $this->db->last_query();
            echo json_encode(array());die();
        }
        echo json_encode($res->result());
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

?>