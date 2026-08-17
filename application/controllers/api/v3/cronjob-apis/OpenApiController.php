<?php 

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
require APPPATH . '/libraries/REST_Controller.php';

class OpenApiController extends REST_Controller {
    
    public function __construct(){
        parent::__construct();
        error_reporting(E_ALL);
        ini_set('display_errors',1);
        $this->load->library('authorizationcheck');
    }
    // @Nilesh@16042024#update audit data to row table 
    public function updateAuditDataToIotData_get()
    {
    	try {
            // requried fvf main form audit id
            $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");

            // check requried parameter 
            $param_req = ['fvf_main_audit_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
            if ($param_error):
                $this->response($param_error, 200);
            endif;

            // main form audit data
            $main_audit_data = $this->SitefunctionIot->get_data_by_id("form_via_form_main_audits","fvf_main_audit_id",$fvf_main_audit_id,"*",array(),"","","","row");
            // return false or error if audit data not found 
            if(!$main_audit_data):
                $response = [
                    // 'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 202);
            endif;

            $location_id = $main_audit_data->resource_id ?? 0; // location id from main audit data
            $tag_list = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id); // get tag list data
            $tbl_name = "plc_floattable_".$location_id; // row table 
            $insert_array = array();
            foreach ($tag_list as $key => $trow) {
                $checkTagIdColumns = 'tag'.$trow->tag_id;
                // check tag columns exists in row table 
                $rCheck = $this->db->query("SHOW COLUMNS FROM ".$tbl_name." LIKE 'tag".$trow->tag_id."' ");
                if($rCheck->num_rows() > 0) {
                    // check tag name wise question name match audit answer data exists
                    $audit_ans = $this->SitefunctionIot->get_data_by_id("form_via_form_main_audit_answers","fvf_main_audit_id",$fvf_main_audit_id,"answer",array("fvf_main_field_name"=>$trow->tag_type),"","","","row")->answer ?? "";
                    $insert_array[$checkTagIdColumns] = $audit_ans; // add audit answer data to row table array
                }
            }
            // check row table insert data not null
            if(!$insert_array){
                $response = [
                    // 'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 202);
            }

            $insert_array["created_at"] = CURRENT_DATETIME; // add created date
            $this->SitefunctionIot->insertData($tbl_name,$insert_array); // insert row table data
            $response = [
                'status' => 'success',
                'message' => 'Inserted successfully',
                'Root'=> $insert_array
            ];
            $this->response($response, 200);

        }catch (Exception $e) {
            $response = [
                // 'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 200);
        }
    }
    // end
}