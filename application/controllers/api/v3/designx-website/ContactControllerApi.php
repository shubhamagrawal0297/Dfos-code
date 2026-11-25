<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
require APPPATH . '/libraries/REST_Controller.php';

class ContactControllerApi extends REST_Controller {
    
    public function __construct(){
        parent::__construct();
        $this->load->library('authorizationcheck');

        // Allow from any origin
        if (isset($_SERVER['HTTP_ORIGIN'])) {
            header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
        }
    }

    /*
    For dxwebsite contact form
    Created by : Vipin
    created At : 27Jan2024 
    */

    public function saveContactDetail_post()
    {
        // Retired website contact endpoint. Do not store the submission or send mail.
        $this->response([
            'status' => 'error',
            'message' => 'This service is no longer available.',
        ], 410);
    }
}
?>