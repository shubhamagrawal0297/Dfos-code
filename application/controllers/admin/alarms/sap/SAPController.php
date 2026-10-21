<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class SAPController extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Sitefunction');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in") ['USER_ID'];
        $this->company_id = $this->session->userdata('company_data') ['company_id'];
    }
    public function addSAP(){
        $sap_name = $this->input->post('sap_name');
        $sap_url = $this->input->post('sap_url');
        $sap_id  = $this->input->post('sap_id');
        $dataArray = array(
            "company_id"=>$this->company_id,
            "sap_name"=> $sap_name,
            "sap_url" => $sap_url,
        );

        if(!empty($sap_id) && $sap_id > 0){
            $dataArray['updated_at'] = CURRENT_DATETIME;
            $this->Sitefunction->updateData("sap","sap_id",$sap_id,$dataArray);
            $this->session->set_flashdata('success', 'Updated Successfully.');
        }else{
            $dataArray['created_at'] = CURRENT_DATETIME;
            $dataArray['updated_at'] = CURRENT_DATETIME;
            $this->Sitefunction->insertData("sap",$dataArray);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
        }
        $_GET['machine'] = 4;
        redirect($_SERVER['HTTP_REFERER'],'refresh');
    }
    public function deleteSAP($id = 0){
        if($id !=''){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("sap","sap_id",$id,$deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            $_GET['machine'] = 4;
            redirect('admin/digital/twin','refresh');
        }
    }
    public function sapList(){
        $this->data['sap_list'] = $this->Sitefunction->getIdWiseDataAllData("sap","company_id",$this->company_id);
        $this->load->view('alarm/sap/sap_list',$this->data);
    }
}