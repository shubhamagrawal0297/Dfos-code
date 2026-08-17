<?php 

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
require APPPATH . '/libraries/REST_Controller.php';

class DashboardMultipleDatabaseControllerApi extends REST_Controller {
    
    public function __construct(){
        parent::__construct();
        // error_reporting(E_ALL);
        // ini_set('display_errors',1);
        $this->load->library('authorizationcheck');
    }
    
    /*@Nilesh @01022024 machine status udpate */
    public function machineUpdate_get()
    {
    	try {
            $server_id = $this->input->get("server_id");
            $param_req = ['server_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
            if ($param_error):
                $this->response($param_error, 403);
            endif;
            $data = array();
            $arg = array("db_host"=>DFOS_DB_HOST,"db_user"=>DFOS_DB_USER,"db_password"=>DOFS_DB_PASSWORD,"db_name"=>DFOS_DB_NAME);
            $multi_db = $this->get_connection($arg);
            $sq_server = "SELECT * FROM database_server_data WHERE server_id = ".$server_id;
            $res_server = $multi_db->query($sq_server);
            $server_data = $res_server->num_rows() > 0 ? $res_server->row() : "";
            // $server_data = $this->get_connection_details($server_id);
            // echo "<pre>";print_r($server_data);exit;
            if(empty($server_data)) :
                $response = "server data not found!";
               /* $response = [
                    // 'status' => 'error',
                    'message' => 'server data not found!'
                ];*/
                $this->response($response, 403);
            endif;
            /*prod database connection*/
            $arg = array(
                "db_host"=>$server_data->server_host ?? '',
                "db_user"=>$server_data->server_user ?? '',
                "db_password"=>$server_data->server_password ?? '',
                "db_name"=>$server_data->server_database ?? '',
            );
            // echo "<pre>";print_r($arg);exit();
            $prod_db = $this->get_connection($arg);
            // echo "<pre>";print_r($prod_db);exit();
            /*get machine list */
            $res = $prod_db->query("SELECT l.location_id,l.company_id,(SELECT CONCAT('tag',tag_id) AS running_status_tag FROM ank_tags WHERE resource_id = l.location_id AND virtual_production_status = '1' AND parameter_name = 'boolean' AND deleted_at = '0000-00-00 00:00:00' LIMIT 1) AS status_tag,(SELECT CONCAT(start_date,' ',start_time) FROM tbl_production_planning WHERE DATE('".date('Y-m-d',strtotime(CURRENT_DATETIME))."') BETWEEN start_date AND end_date AND location_id = l.location_id ORDER BY id DESC LIMIT 1) AS last_plan FROM locations AS l WHERE l.location_status = 1 AND l.compatibility_status = '1' AND l.deleted_at = '0000-00-00 00:00:00' HAVING status_tag IS NOT NULL");
            // echo $prod_db->last_query();exit();
            $result = $res->num_rows() > 0 ? $res->result() : array();

            // echo "<pre>";print_r($result);exit();
            // $multi_db = $this->get_connection($arg);
            $banch_array = array();
            foreach ($result as $key => $value) :
                $table_name = 'plc_floattable_'.$value->location_id.'_countbool';
                $last_status = 0;
                $last_active_status = null;
                if ($this->db->table_exists($table_name)) :
                    $stats_tag = $value->status_tag ?? "";
                    /* last machine status data */
                    $sq_status = "SELECT ".$stats_tag." FROM ".$table_name." ORDER BY id DESC";
                    $res_status = $prod_db->query($sq_status);
                    if($res_status->num_rows() > 0) :
                        $last_status = $res_status->row()->$stats_tag;
                    endif;

                    /*last machine active date*/
                    $sq_last_active = "SELECT created_at FROM ".$table_name." WHERE ".$value->status_tag." = 1 ORDER BY id DESC";
                    $res_last_active = $prod_db->query($sq_last_active);
                    if($res_last_active->num_rows() > 0) :
                        $last_active_status = $res_last_active->row()->created_at;
                    endif;
                endif;
                // insert banch array 
                $data_array = array(
                    "server_id" => $server_id,
                    "resource_id"=>$value->location_id,
                    "company_id"=>$value->company_id,
                    "resource_status"=>$last_status,
                    "resource_last_active"=>$last_active_status,
                    "resource_last_planning"=>$value->last_plan,
                );
                $checkAllready = $multi_db->query("SELECT id FROM machine_status_data WHERE resource_id = ".$value->location_id." AND server_id = ".$server_id." AND DATE(created_at) = '".date('Y-m-d',strtotime(CURRENT_DATETIME))."'");
                if($checkAllready->num_rows() > 0) : 
                    $last_row_id = $checkAllready->row()->id;
                    $multi_db->where('id', $last_row_id);
                    $multi_db->update("machine_status_data", $data_array);
                    continue;
                endif;
                $data_array["created_at"] = CURRENT_DATETIME; 
                $banch_array[] = (object)$data_array; 
            endforeach;
            $prod_db->close(); //closed database connection
            
            if(!empty($banch_array) && count($banch_array) > 0) :
                $multi_db->insert_batch("machine_status_data", $banch_array);
                 
            endif;
            $multi_db->close(); //closed database connection
            $response = "data updated successfully";
            // $data = $banch_array;
           /* $response = [
                // 'status' => 'success',
                'message' => 'data updated successfully',
                // 'Root'=> $data
            ];*/
            $this->response($response, 200);

        }catch (Exception $e) {
            $response = [
                // 'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }
    /*end*/
    /*@Nilesh @02022024 main form submission data*/
    public function submissionUpdate_get()
    {
        try {
            $server_id = $this->input->get("server_id");
            $param_req = ['server_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
            if ($param_error):
                $this->response($param_error, 403);
            endif;
            $data = array();
            $arg = array("db_host"=>DFOS_DB_HOST,"db_user"=>DFOS_DB_USER,"db_password"=>DOFS_DB_PASSWORD,"db_name"=>DFOS_DB_NAME);
            $multi_db = $this->get_connection($arg);
            $sq_server = "SELECT * FROM database_server_data WHERE server_id = ".$server_id;
            $res_server = $multi_db->query($sq_server);
            $server_data = $res_server->num_rows() > 0 ? $res_server->row() : "";
            if(empty($server_data)) :
                $response = 'server data not found!';
               /* $response = [
                    // 'status' => 'error',
                    'message' => 'server data not found!'
                ];*/
                $this->response($response, 403);
            endif;
            /*prod database connection*/
            $arg = array(
                "db_host"=>$server_data->server_host ?? '',
                "db_user"=>$server_data->server_user ?? '',
                "db_password"=>$server_data->server_password ?? '',
                "db_name"=>$server_data->server_database ?? '',
            );
            $prod_db = $this->get_connection($arg);

            /*get machine list */
            $res = $prod_db->query("SELECT ad.fvf_main_form_id,mf.company_id,ad.user_id,ad.module_id,COUNT(ad.fvf_main_audit_id) AS no_of_submission FROM form_via_form_main_audits AS ad JOIN form_via_form_main_forms AS mf ON mf.fvf_main_form_id = ad.fvf_main_form_id WHERE mf.deleted_at = '0000-00-00 00:00:00' AND ad.deleted_at = '0000-00-00 00:00:00' AND (ad.nc_id IS NULL OR ad.nc_id = 0) AND ad.is_draft_save = 0 AND ad.alarm_notification_id = 0 AND ad.is_secondary_audit = 0 GROUP BY ad.user_id,ad.fvf_main_form_id,ad.module_id ORDER BY ad.user_id ASC");
            $result = $res->num_rows() > 0 ? $res->result() : array();

            $banch_array = array();
            foreach ($result as $key => $value) :
                
                // insert banch array 
                $data_array = array(
                    "server_id" => $server_id,
                    "fvf_main_form_id"=>$value->fvf_main_form_id,
                    "company_id"=>$value->company_id,
                    "user_id"=>$value->user_id,
                    "module_id"=>$value->module_id,
                    "no_of_submission"=>$value->no_of_submission,
                );
                $checkAllready = $multi_db->query("SELECT id FROM main_form_submission_data WHERE fvf_main_form_id = ".$value->fvf_main_form_id." AND user_id = ".$value->user_id." AND module_id = ".$value->module_id." AND server_id = ".$server_id." AND DATE(created_at) = '".date('Y-m-d',strtotime(CURRENT_DATETIME))."'");
                if($checkAllready->num_rows() > 0) : 
                    $last_row_id = $checkAllready->row()->id;
                    $multi_db->where('id', $last_row_id);
                    $multi_db->update("main_form_submission_data", $data_array);
                    continue;
                endif;
                $data_array["created_at"] = CURRENT_DATETIME; 
                $banch_array[] = (object)$data_array; 
            endforeach;
            $prod_db->close(); //closed database connection

            if(!empty($banch_array) && count($banch_array) > 0) :
                $multi_db->insert_batch("main_form_submission_data", $banch_array);
                 
            endif;
            $multi_db->close(); //closed database connection
            // $data = $banch_array;
            $response = 'data updated successfully';
           /* $response = [
                // 'status' => 'success',
                'message' => 'data updated successfully',
                // 'Root'=> $data
            ];*/
            $this->response($response, 200);

        }catch (Exception $e) {
            $response = [
                // 'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }
    /*end*/
    /*@Nilesh @01022024 database connection */
    public function get_connection($arg = array()){
        $external_db_config = array(
            'hostname' => $arg['db_host'] ?? '',
            'username' => $arg['db_user'] ?? '',
            'password' => $arg['db_password'] ?? '',
            'database' => $arg['db_name'] ?? '',
            'dbdriver' => 'mysqli',  // or any other supported driver
            'dbprefix' => '',
            'pconnect' => FALSE,
            'db_debug' => FALSE,
            'cache_on' => FALSE,
            'cachedir' => '',
            'char_set' => 'utf8',
            'dbcollat' => 'utf8_general_ci',
            'swap_pre' => '',
            'encrypt' => FALSE,
            'compress' => FALSE,
            'stricton' => FALSE,
            'failover' => array(),
            'save_queries' => TRUE
        );
        // Load the Database Utility class
        $this->load->database();

        // Initialize a new database connection
        $external_db = $this->load->database($external_db_config, TRUE);

        if($arg['db_name'] != 'dfos_combined_db'){
            // echo "<pre>";print_r($external_db_config);exit();
        }
        // Check if the database connection is successful
        if ($external_db->initialize()) {
            return $external_db;
        } else {
            // Unable to connect to the external database
            $response = "Unable to connect to the external database.";
            $error = $this->db->error();
            if(!empty($error) && $error['message'] != ''){
                $response = $error['message'];
            }
            $this->response($response, 403);
        }
    }
    /*end*/
    
    // @Nilesh @09/02/2024 return database connection data
    // public function get_connection_details($server_id){
    // }
}