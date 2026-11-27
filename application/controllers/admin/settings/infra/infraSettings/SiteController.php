<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class SiteController extends CI_Controller {

    protected $table_users = 'users';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User');
        $this->load->model('Sitefunction');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->company_id = $this->session->userdata("company_data")['company_id'];
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        
    }

    public function site_list()
    {   
        $this->UrlAccessModel->canAcessSetupInfra();//@mitesh@27112024#brokenaccesscontrol

        $site_id = $this->input->get("site_id");
        if($site_id !=''){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("sites","site_id",$site_id);
            $data['site_id'] = $site_id;
        }

        $data['site_list'] = $this->Sitefunction->get_data_by_id("sites","company_id",$this->company_id);
        $this->load->view('settings/infra/infraSettings/site/site_list',$data);
    }

    public function site_add()
    {
        $this->UrlAccessModel->canAcessSetupInfra();//@mitesh@27112024#brokenaccesscontrol

        $site_name = $this->input->post("site_name");
        $site_name = is_string($site_name) ? trim($site_name) : '';
        $referer = $_SERVER['HTTP_REFERER'];

        $baseUrl = strtok($referer, '?');
        $url = $baseUrl;

        $id= $this->input->post("site_id"); //update
        $spaceOnlyMessage = $this->siteNameSpaceOnlyMessage($site_name);
        if ($spaceOnlyMessage !== '') {
            $this->session->set_flashdata('error', $spaceOnlyMessage);
            redirect($url);die();
        }

        $data_insert = array("site_name"=>$site_name,"user_id"=>$this->user_id,"site_status"=>0,"company_id"=>$this->company_id);
        $array_arg_check = array("table"=>"sites","fieldname"=>"site_name","id"=>$site_name,"fieldname2"=>"company_id","id2"=>$this->company_id,"fieldnotequal"=>"site_id","fieldnotid"=>$id);
        $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);
        
        if($already !='') {
            $this->session->set_flashdata('error', 'Name is already exists.');
            redirect($url);die();
        }

        if(isset($id) && $id !='') {    
            $data_insert['updated_at'] = CURRENT_DATETIME;                    
            $data_insert_id = $this->Sitefunction->updateData("sites","site_id",$id,$data_insert);
            //@maulik@mixpanel-13/11/2024
            $locationData = $this->Sitefunction->fetchData("locations",array("location_id"=>$machine_id),"location_name")[0]??"";//@maulik@mixpanel-11/11/2024
            $this->MixPanelModal->trackActivity(
                $this->user_id,
                'Admin - Site Updated',
                array(
                    "Company ID" =>  $this->company_id,
                    'Site Id' => $id,
                    'Site Name' => $site_name,
                )
            );
            $this->session->set_flashdata('success', 'Site Updated Successfully.'); 
        } else {
            $data_insert['created_at'] = CURRENT_DATETIME;
            $data_insert_id = $this->Sitefunction->insertData("sites",$data_insert);
            $this->session->set_flashdata('success', 'Site Inserted Successfully.');
        }
        redirect($url);
    }

    public function siteDelete($id)
    {
        $this->UrlAccessModel->canAcessSetupInfra();//@mitesh@27112024#brokenaccesscontrol

        //@uditPrajapati@28022025
        $referer = $_SERVER['HTTP_REFERER'] ?? '';

        $baseUrl = strtok($referer, '?');

        // Define new query parameters
        $newParams = [
        ];
        
        // Build the new URL
        $url = $baseUrl . '?' . http_build_query($newParams);


        //Commented code @kiran@06022024
        /*if($id !=''){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("sites","site_id",$id,$deleteUp);

            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("plants","site_id",$id,$deleteUp);

            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->CommonConnectionModel->updateData("users","site_id",$id,$deleteUp);

            $this->session->set_flashdata('success', 'Site Deleted Successfully.'); 
            redirect($_SERVER['HTTP_REFERER']);
        }*/

        /* ---- @kiran@06022024*/
        //Delete site and plant

        $this->db->trans_start(); #StartTransaction

        $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
        $this->Sitefunction->updateData("sites","site_id",$id,$deleteUp);
        $this->Sitefunction->updateData("plants","site_id",$id,$deleteUp);

        #ActivityLog-start
        $logData = [
            "action"=>"delete",
            "table_name"=>"sites",
            "table_id"=>$id,
            "log_type"=>'site_delete',
            "additional_data"=>"site_id = $id",
            "existing_entry"=>null
        ];
        $this->ActivityLogModel->log_activity($logData);

        $logData = [
            "action"=>"delete",
            "table_name"=>"plants",
            "table_id"=>$id,
            "log_type"=>'plant_delete',
            "additional_data"=>"site_id = $id, deleted after site delete, also deleted departments,locations,user_areas and in users set site_id = 0 and deleted user_plants having site_id = $id",
            "existing_entry"=>null
        ];
        $this->ActivityLogModel->log_activity($logData);
        #ActivityLog-end

        //Delete Department(Area)
        $currenttime = CURRENT_DATETIME;
        $this->db->query("UPDATE departments dt
            JOIN plants pt
            ON pt.plant_id = dt.plant_id
            SET dt.deleted_at='".$currenttime."'
            WHERE pt.site_id =".$id);
        $this->db->query("UPDATE locations lt
            JOIN departments dt
            ON dt.department_id = lt.department_id
            JOIN plants pt
            ON pt.plant_id = dt.plant_id
            SET lt.department_id = 0,lt.updated_at = '".$currenttime."'
            WHERE pt.site_id =".$id);
        //Delete area mapping with user
        $this->db->query("DELETE lt FROM user_areas lt
            JOIN departments dt ON dt.department_id = lt.area_id
            JOIN plants pt ON pt.plant_id = dt.plant_id
            WHERE pt.site_id = ?",
            [$id]);

        //Remove site_id from users
        $deleteUp = array("site_id"=>0,"updated_at"=>CURRENT_DATETIME);
        $this->Sitefunction->updateData("users","site_id",$id,$deleteUp);
        //Remove user site mapping
        $this->Sitefunction->deleteData("user_plants","site_id",$id);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback(); #Rollback
            $this->session->set_flashdata('error', 'Something went wrong! Please try again');
        } else {
            $this->db->trans_complete(); #Commit
            $this->session->set_flashdata('success', 'Site Deleted Successfully.');
        }
        //@maulik@mixpanel-13/11/2024
        $site_data = $this->Sitefunction->fetchData("sites",array("site_id"=>$id),"site_name")[0]??"";
        $this->MixPanelModal->trackActivity(
            $this->user_id,
            'Admin - Site Deleted',
            array(
                "Company ID" =>  $this->company_id,
                'Site Id' => $id,
                'Site Name' => $site_data->site_name,
            )
        );
        redirect($url);
    }

    private function siteNameSpaceOnlyMessage($siteName)
    {
        $name = is_string($siteName) ? trim($siteName) : '';
        if ($name === '') {
            return 'Site name cannot contain only spaces.';
        }
        $length = function_exists('mb_strlen') ? mb_strlen($name, 'UTF-8') : strlen($name);
        if ($length > 100) {
            return 'Site name cannot be longer than 100 characters.';
        }
        return '';
    }
}

?>