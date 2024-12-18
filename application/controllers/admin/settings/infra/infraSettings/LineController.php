<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

//session_start();

class LineController extends CI_Controller {

	public function __construct()
    {
        parent::__construct();
        // error_reporting(E_ALL);
        // ini_set('display_errors', '1');
        $this->load->model('Sitefunction');
        $this->load->model('User');
        $this->load->model('LineModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }

        $this->company_id = $this->session->userdata('company_data')['company_id'];
        
    }

    public function lineInsert()
    {   
        $this->UrlAccessModel->canAcessSetupInfra();//@mitesh@27112024#brokenaccesscontrol

        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
            redirect("login",'refresh');die();
        }
        $user_id_login = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $url = $_SERVER['HTTP_REFERER'];
        $insertData = $_POST;

        $insertData['user_id'] = $user_id_login;
        $array_arg_check = array("table"=>"lines","fieldname"=>"line_name","id"=>$_POST['line_name'],"fieldname2"=>"department_id","id2"=>$_POST['department_id'],"fieldnotequal"=>"line_id","fieldnotid"=>isset($_POST['line_id']) ? $_POST['line_id'] : null);
        $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);
        
        if($already !='') {
            $this->session->set_flashdata('error', 'Name is already exists.');
            redirect($url,'refresh');die();
        }

        if(isset($_POST['line_id']) && !empty($_POST['line_id'])){
            $line_id = $_POST['line_id'];
            $insertData['updated_at'] = CURRENT_DATETIME;                
            $id = $this->Sitefunction->updateData("lines","line_id",$line_id,$insertData);
            $msg = "Updated";
            //@maulik@mixpanel-13/11/2024
            $this->MixPanelModal->trackActivity(
                $this->user_id,
                'Admin - Line Updated',
                array(
                    "Company ID" =>  $this->company_id,
                    'Line Id' => $line_id,
                    'Line Name' => $_POST['line_name'],
                )
            );
            $this->session->set_flashdata('success', $msg.' Successfully.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            
        }else{
            
            $insertData['created_at'] = CURRENT_DATETIME;
            $id = $this->Sitefunction->insertData("lines",$insertData);
            $msg = "Inserted";
            $this->session->set_flashdata('success', $msg.' Successfully.');
        }

        // $this->session->set_flashdata('error', 'Insert Error.');
        // if($id){
            // $this->session->set_flashdata('success', $msg.' Successfully.');
        // }
        redirect($url);
    }

    public function lineDelete($id)
    {
        $this->UrlAccessModel->canAcessSetupInfra();//@mitesh@27112024#brokenaccesscontrol

        if($id !=''){
            $this->db->trans_start(); #StartTransaction
            
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("lines","line_id",$id,$deleteUp);
            #ActivityLog-start
            $logData = [
                "action"=>"delete",
                "table_name"=>"lines",
                "table_id"=>$id,
                "log_type"=>'line_delete',
                "additional_data"=>"line_id = $id",
                "existing_entry"=>null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end

            //@kiran@06022024
            $deleteLine = array("line_id"=>0);
            $this->Sitefunction->updateData("locations","line_id",$id,$deleteLine);
            #ActivityLog-start
            $logData = [
                "action"=>"update",
                "table_name"=>"locations",
                "table_id"=>$id,
                "log_type"=>'location_delete',
                "additional_data"=>"line_id = $id, set line_id = 0 after line_delete",
                "existing_entry"=>null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
            
            //@maulik@mixpanel-13/11/2024
            $line_data = $this->Sitefunction->fetchData("lines",array("line_id"=>$id),"line_name")[0]??"";
            $this->MixPanelModal->trackActivity(
                $this->user_id,
                'Admin - Line Deleted',
                array(
                    "Company ID" =>  $this->company_id,
                    'Department Id' => $id,
                    'Department Name' => $line_data->line_name,
                )
            );

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback(); #Rollback
                $this->session->set_flashdata('error', 'Something went wrong! Please try again');
            } else {
                $this->db->trans_complete(); #Commit
                $this->session->set_flashdata('success', 'Deleted Successfully.');
            }

            redirect($_SERVER['HTTP_REFERER']);
        }
    }
    
    public function lineListAjaxNew()
    {
        $area_id = $this->input->get("area_id");
        if(!$area_id && empty($area_id))://@kiran@29042024-URI's too long issue resolved
            $area_id = $this->input->post("area_id");
        endif;
        if(!is_array($area_id)){
            $area_id = explode(",", $area_id);
        }
        $line_list = $this->LineModel->lineListAreaWise($area_id);
        // echo $this->db->last_query();exit();
        echo json_encode($line_list);
    }

    
}
