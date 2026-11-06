<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class BOTController extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Sitefunction');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in") ['USER_ID'];
        $this->company_id = $this->session->userdata('company_data') ['company_id'];
    }

    public function addBOT(){
        $bot_name = $this->input->post('bot_name');
        $bot_url = $this->input->post('bot_url');
        $bot_id  = $this->input->post('bot_id');

        $dataArray = array(
            "company_id"=>$this->company_id,
            "bot_name"=> $bot_name,
            "bot_url" => $bot_url,
        );

        if(!empty($bot_id) && $bot_id > 0){
            $dataArray['updated_at'] = CURRENT_DATETIME;
            $this->Sitefunction->updateData("bot","bot_id",$bot_id,$dataArray);
            $this->session->set_flashdata('success', 'Updated Successfully.');
        }else{
            $dataArray['created_at'] = CURRENT_DATETIME;
            $dataArray['updated_at'] = CURRENT_DATETIME;
            $this->Sitefunction->insertData("bot",$dataArray);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
        }
        $_GET['machine'] = 5;
        redirect($_SERVER['HTTP_REFERER'],'refresh');
    }
    public function deleteBOT($id = 0){
        if($id !=''){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("bot","bot_id",$id,$deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            $_GET['machine'] = 5;
            redirect('admin/digital/twin','refresh');
        }
    }
    public function botList(){
        $this->data['bot_list'] = $this->Sitefunction->getIdWiseDataAllData("bot","company_id",$this->company_id);
        $this->load->view('alarm/bot/bot_list',$this->data);
    }
    
}