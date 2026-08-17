<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

// ini_set('display_errors',1);

class ServiceTicketController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in") ['USER_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->company_id = $this->session->userdata("company_data")['company_id'];
        $this->load->model('ServiceTicketModel');
    }
    
    public function list(){
        $this->UrlAccessModel->canAcessSettings([2,7]); //@mitesh@14112024#brokenaccesscontrol
        $todate = date('Y-m-d');
        $fromdate = date('Y-m-d',strtotime("-15 days"));
        $arg = array("company_id"=>$this->company_id,"fromdate"=>$fromdate,"todate"=>$todate);
        $list = $this->ServiceTicketModel->getServiceTickets($arg);
        $this->load->view('service_ticket/list',["list"=>$list,"fromdate"=>$fromdate,"todate"=>$todate]);
    }

    public function listFilter(){
        $this->UrlAccessModel->canAcessSettings([2,7]); //@mitesh@14112024#brokenaccesscontrol
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $fromdate = date('Y-m-d',strtotime($fromdate));
        $todate = date('Y-m-d',strtotime($todate));
        $arg = array("company_id"=>$this->company_id,"fromdate"=>$fromdate,"todate"=>$todate);
        $list = $this->ServiceTicketModel->getServiceTickets($arg);
        $this->load->view('service_ticket/list_filter',["list"=>$list]);
    }

    public function closeTicket(){
        $this->UrlAccessModel->canAcessSettings([2,7]); //@mitesh@14112024#brokenaccesscontrol
        $id = trim($this->input->post("id"));
        $closed_remark = trim($this->input->post("closed_remark"));

        if(!$id || !$closed_remark){
            redirect($_SERVER['HTTP_REFERER']);
        }

        $close_ticket = array(
            "closed_remark"=>$closed_remark,
            "closed_by"=>$this->user_id,
            "status"=>2,
            "closed_at"=>CURRENT_DATETIME
        );

        $is_closed = $this->Sitefunction->updateData("service_tickets","id",$id,$close_ticket);

        if(!$is_closed){
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->session->set_flashdata('success', 'Ticket Closed.');
        redirect($_SERVER['HTTP_REFERER']);
    }

}