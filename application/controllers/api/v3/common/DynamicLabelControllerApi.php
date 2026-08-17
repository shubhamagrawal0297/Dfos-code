<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
require APPPATH . '/libraries/REST_Controller.php';
//error_reporting(E_ALL);
//ini_set('display_errors',1);

class DynamicLabelControllerApi extends REST_Controller {
    
    public function __construct(){
        parent::__construct();
        $this->load->library('authorizationcheck');
        $this->load->model('v3/Dynamic_label_model');
    }
    /*  API To GET list of dynamic label
    *   Created By: Vipin
    *   Created At: 28oct2023
    */
    public function labelList_get()
    {
    	try {
            
            $module_id = $this->input->get("module_id");
            $user_id = $this->input->get("user_id");
            $is_flag = $this->input->get("is_flag");
            $is_web = $this->input->get("is_web");

            //@gunjan@06092024 - #vaptreport - ios - Application is Vulnerable to Time Based SQL Injection - (Added is numeric validation for user id and module id)
            if(!is_numeric($module_id) || !is_numeric($user_id)):
                $response = [
                    'status' => 'error',
                    'message' => 'Kindly fill all required data'
                ];
                $this->response($response, 403);
            endif;
            //@end

            $decodedToken = "";
            if(!$module_id){
                $param_req = [ 'user_id'];
                $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
                if ($param_error):
                    $this->response($param_error, 403);
                endif;
                $decodedToken = $this->authorizationcheck->checkAuthorization();
                if (!$decodedToken):
                    $response = [
                        'status' => 'invalid',
                        'message' => SESSION_EXPIRE_MSG
                    ];
                    $this->response($response, 403);
                endif;
            }

            $arg = (object) array("module_id"=>$module_id,"company_id"=>$decodedToken->company_id ?? "","is_flag"=>$is_flag,"is_web"=>$is_web); // add is_web to get labels for new audit screen #vipin@22Apr2024
            $list = $this->Dynamic_label_model->dynamicLabelApi($arg);
            if(!$list):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;

            $data = [];

            foreach($list as $row){

                //@kiran@09092025#ncassigntab_itc
                if($row->label_slug == 'tab_nc_assign' && $row->is_column_display == 0){
                    continue;
                }
                //@end@kiran

                $data[$row->label_slug] = $row->label_name;
            }

            $response = [
                'status' => 'success',
                'message' => 'Listed successfully',
                'Root'=> $data
            ];
            $this->response($response, 200);

        }catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }

}
?>