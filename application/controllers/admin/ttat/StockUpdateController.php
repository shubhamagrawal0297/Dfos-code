<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

// ini_set('display_errors',1);

class StockUpdateController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }
        $this->module_id = $this->session->userdata("is_user_logged_in") ['module_id'];
        $this->user_id = $this->session->userdata("is_user_logged_in") ['USER_ID'];
        $this->load->model('TTAT_model');
    }
    
    public function add(){
        $stock_value = $this->TTAT_model->ttatCurrentStock($this->module_id)->stock_value ?? 0;
        $this->load->view('ttat/stocks/add',["stock_value"=>$stock_value]);
    }

    public function store(){

        $stock_value = trim($this->input->post("stock_value"));

        if(!$stock_value){
            redirect($_SERVER['HTTP_REFERER']);
        }

        $insert = array(
            "stock_value"=>$stock_value,
            "module_id"=>$this->module_id,
            "created_at"=>CURRENT_DATETIME
        );

        $is_inserted = $this->Sitefunction->insertData("ttat_stocks",$insert);

        if(!$is_inserted){
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->session->set_flashdata('success', 'Stock added.');
        redirect('admin/ttat/stocks');
    }

}