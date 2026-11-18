<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
require APPPATH . '/libraries/REST_Controller.php';
class AppVersionControllerApi extends REST_Controller {
    public function __construct(){
        parent::__construct();
    }
    public function appVersion_get(){
    	$version_data = $this->db->order_by('id','desc')->get('app_versions')->row();
    	if(!$version_data){
    		$status = "error";
            $message = "No record found";
            $techfiles = (object)array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    	}
    	$status = "success";
        $message = "Latest app versions-data.";
        $techfiles = $version_data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
}
?>
