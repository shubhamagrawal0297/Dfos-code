<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class ShopController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
    }
    
    public function shopview()
    {
        $this->load->view("shop/shop_view");
    }

}

?>