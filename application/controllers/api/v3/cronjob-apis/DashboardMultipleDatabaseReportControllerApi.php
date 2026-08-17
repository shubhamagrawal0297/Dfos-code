<?php 

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
require APPPATH . '/libraries/REST_Controller.php';

class DashboardMultipleDatabaseReportControllerApi extends REST_Controller {
    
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
            //echo "<pre>";print_r($server_data);exit;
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
            /*$sq_last_active = "SELECT created_at FROM plc_floattable_2031_countbool ORDER BY id DESC LIMIT 1";
            $res_last_active = $prod_db->query($sq_last_active);
            print_r($res_last_active->num_rows());
        
            if($res_last_active->num_rows() > 0) :
                echo "------ok1";
            
                echo $last_active_status = $res_last_active->row()->created_at;
            endif;
            exit; */

           //$a= $prod_db->list_tables();
           //echo "<pre>";print_r($a);exit();
            /*get machine list */
           //$res = $prod_db->query("SELECT l.location_id,l.company_id,(SELECT CONCAT('tag',tag_id) AS running_status_tag FROM ank_tags WHERE resource_id = l.location_id AND virtual_production_status = '1' AND parameter_name = 'boolean' AND deleted_at = '0000-00-00 00:00:00' LIMIT 1) AS status_tag,(SELECT CONCAT(start_date,' ',start_time) FROM tbl_production_planning WHERE DATE('".date('Y-m-d',strtotime(CURRENT_DATETIME))."') BETWEEN start_date AND end_date AND location_id = l.location_id ORDER BY id DESC LIMIT 1) AS last_plan FROM locations AS l WHERE l.location_status = 1 AND l.compatibility_status = '1' AND l.deleted_at = '0000-00-00 00:00:00' HAVING status_tag IS NOT NULL");
           $res = $prod_db->query("SELECT * FROM locations WHERE deleted_at='0000-00-00 00:00:00' AND (compatibility_status='1' OR batch_compatible='1')");
           //echo $prod_db->last_query();exit();
           $result = $res->num_rows() > 0 ? $res->result() : array();

          //echo "<pre>";print_r($result);exit();
            $banch_array = array();
            foreach ($result as $value) :
                //echo "<pre>";print_r($value);exit();
                $table_name = 'plc_floattable_'.$value->location_id.'';
                //echo $table_name;
                $last_status = 0;
                $last_active_status = null;
                if($prod_db->table_exists($table_name)):
                    $sq_status = "SELECT id,location_id,created_at,production_status FROM tbl_production_planning WHERE location_id=".$value->location_id." ORDER BY created_at DESC LIMIT 1 ";
                    $res_status = $prod_db->query($sq_status);
                    //echo $prod_db->last_query();exit();
                    if($res_status->num_rows() > 0) :
                        $last_status = $res_status->row();
                        $last_plan = $res_status->row();
                    endif;
                    /*last machine active date*/
                    $sq_last_active = "SELECT created_at FROM ".$table_name." ORDER BY id DESC LIMIT 1";
                    $res_last_active = $prod_db->query($sq_last_active);
                    
                    //echo $prod_db->last_query();exit();
                    if($res_last_active->num_rows() > 0) :
                        
                     $last_active_status = $res_last_active->row();

                    endif;
                endif;
                //echo "---------ok2";
               
                /* echo "<pre>";
                print_r($last_active_status->created_at);
                echo "</pre>"; */
                //exit;
                $companyData = $prod_db->query("SELECT * FROM companies WHERE company_id = ".$value->company_id."")->result();
                $companyData =  $companyData[0];
                
                $locationData = $prod_db->query("SELECT * FROM locations WHERE location_id = ".$value->location_id."")->result();
                $locationData = $locationData[0];
                
                //@14-06-2024@prem module data get
                $moduleData = $prod_db->query("SELECT * FROM modules WHERE company_id = ". $locationData->company_id."")->result();
                $moduleData = $moduleData[0];
               
                /* $poData = $prod_db->query("SELECT * FROM po_details")->result();
                $poData = $poData[0]; */
                /* echo "<pre>";
                print_r($last_active_status->created_at); */
                //exit;
                // insert banch array 
                $data_array = array(
                    "server_id" => $server_id,
                    "server_name" => $server_data->server_name,
                    "resource_id"=>$value->location_id,
                    "resource_name"=>$locationData->location_name,
                    "module_id"=>$moduleData->module_id,       //@14-06-2024@module id data fetch
                    "module_name"=>$moduleData->module_name,    //@14-06-2024@module name data fetch
                    "company_id"=>$value->company_id,
                    "company_name"=>$companyData->company_name,
                    "resource_status"=>$last_status->production_status,
                    "resource_last_active"=>$last_active_status->created_at,
                    "resource_last_planning"=>$last_plan->created_at,
                );
                 
                /* $checkAllready = $multi_db->query("SELECT id FROM machine_status_data WHERE resource_id = ".$value->location_id." AND server_id = ".$server_id." AND DATE(created_at) = '".date('Y-m-d',strtotime(CURRENT_DATETIME))."'");
                if($checkAllready->num_rows() > 0) : 
                    $last_row_id = $checkAllready->row()->id;
                    $multi_db->where('id', $last_row_id);
                    $multi_db->update("machine_status_data", $data_array);
                    // continue;
                endif; */
                $data_array["created_at"] = CURRENT_DATETIME; 
                $banch_array[] = (object)$data_array; 
                
            endforeach;
            $prod_db->close(); //closed database connection
            
            if(!empty($banch_array) && count($banch_array) > 0) :
                $multi_db->insert_batch("machine_status_data", $banch_array);
                 
            endif;
            $multi_db->close(); //closed database connection
            $response = "data updated successfully";
            $data = $banch_array;
            /* echo "<pre>";
            print_r($data);
            exit; */
           $response = [
                // 'status' => 'success',
                'message' => 'data updated successfully',
                'Root'=> $data
            ];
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
             //$a= $prod_db->list_tables();
             
            /*get machine list */
            $res = $prod_db->query("SELECT ad.fvf_main_form_id,mf.company_id,ad.user_id,ad.module_id,COUNT(ad.fvf_main_audit_id) AS no_of_submission FROM form_via_form_main_audits AS ad JOIN form_via_form_main_forms AS mf ON mf.fvf_main_form_id = ad.fvf_main_form_id WHERE mf.deleted_at = '0000-00-00 00:00:00' AND ad.deleted_at = '0000-00-00 00:00:00' AND (ad.nc_id IS NULL OR ad.nc_id = 0) AND ad.is_draft_save = 0 AND ad.alarm_notification_id = 0 AND ad.is_secondary_audit = 0 GROUP BY ad.user_id,ad.fvf_main_form_id,ad.module_id ORDER BY ad.user_id ASC");
            $result = $res->num_rows() > 0 ? $res->result() : array();
           
            $banch_array = array();
            foreach ($result as $key => $value) :
            
                $companyData = $prod_db->query("SELECT * FROM companies WHERE company_id = ".$value->company_id."")->result();
                $companyData =  $companyData[0];

                $otherdb = $this->load->database('otherdb', TRUE); 
                $serverData = $otherdb->query("SELECT * FROM database_server_data WHERE server_id = ".$server_id." ")->result();
                $serverData = $serverData[0];
                $otherdb->close();
                $resourceData = $prod_db->query("SELECT * FROM machines WHERE user_id = ".$value->user_id."")->result();
                $resourceData = $resourceData[0];
                
                // insert banch array 
                $data_array = array(
                    "server_id" => $server_id,
                    "server_name" => $serverData->server_name,
                    "fvf_main_form_id"=>$value->fvf_main_form_id,
                    "company_id"=>$value->company_id,
                    "company_name"=>$companyData->company_name,
                    "user_id"=>$value->user_id,
                    "resource_id"=>$resourceData->resource_id,
                    "resource_name"=>$resourceData->resource_name,
                    "module_id"=>$value->module_id,
                    "no_of_submission"=>$value->no_of_submission,
                );
                $checkAllready = $multi_db->query("SELECT id FROM main_form_submission_data WHERE fvf_main_form_id = ".$value->fvf_main_form_id." AND user_id = ".$value->user_id." AND module_id = ".$value->module_id." AND server_id = ".$server_id." AND DATE(created_at) = '".date('Y-m-d',strtotime(CURRENT_DATETIME))."'");
                if($checkAllready->num_rows() > 0) : 
                    $last_row_id = $checkAllready->row()->id;
                    $multi_db->where('id', $last_row_id);
                    $multi_db->update("main_form_submission_data", $data_array);
                    //continue;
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
            //$response = 'data updated successfully';
           $response = [
                // 'status' => 'success',
                'message' => 'data updated successfully',
                 'Root'=> $banch_array

            ];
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
    
    // 27/05/2024 return database connection data
    public function poDetails_get()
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
            
           //$a= $prod_db->list_tables();
            //echo "<pre>";print_r($prod_db);exit();
            /*get machine list */
            $res = $prod_db->query("SELECT l.location_id,l.company_id,(SELECT CONCAT('tag',tag_id) AS running_status_tag FROM ank_tags WHERE resource_id = l.location_id AND virtual_production_status = '1' AND parameter_name = 'boolean' AND deleted_at = '0000-00-00 00:00:00' LIMIT 1) AS status_tag,(SELECT CONCAT(start_date,' ',start_time) FROM tbl_production_planning WHERE DATE('".date('Y-m-d',strtotime(CURRENT_DATETIME))."') BETWEEN start_date AND end_date AND location_id = l.location_id ORDER BY id DESC LIMIT 1) AS last_plan FROM locations AS l WHERE l.location_status = 1 AND l.compatibility_status = '1' AND l.deleted_at = '0000-00-00 00:00:00' HAVING status_tag IS NOT NULL");
            // echo $prod_db->last_query();exit();
            $result = $res->num_rows() > 0 ? $res->result() : array();

          //echo "<pre>";print_r($result);exit();
            // $multi_db = $this->get_connection($arg);
            $poDatas = $prod_db->query("SELECT * FROM po_details")->result();
            $banch_array = array();

            foreach($poDatas as $poData):
            
            // insert banch array 
                $data_array = array(
                    "Srno" =>$poData->Srno,
                    "server_id" => $server_id,
                    "server_name" => $server_data->server_name,
                    "PoNo"=>$poData->PoNo,
                    "CreatedDate"=>$poData->CreatedDate,
                    "LotNo"=>$poData->LotNo,
                    "PartyName"=>$poData->PartyName,
                    "Station"=>$poData->Station,
                    "TruckNo"=>$poData->TruckNo,
                    "NoBags"=>$poData->NoBags,
                    "Rate"=>$poData->Rate,
                    "Qty"=>$poData->Qty,
                    "company_id"=>$poData->company_id,
                    "created_at"=>$poData->created_at,
                );
               
                /* $checkAllready = $multi_db->query("SELECT * FROM po_details WHERE server_id = ".$server_id." AND DATE(created_at) = '".date('Y-m-d',strtotime(CURRENT_DATETIME))."'")->result();
                
                if($checkAllready->num_rows() > 0) : 
                    $last_row_id = $checkAllready->row()->id;
                    $multi_db->where('id', $last_row_id);
                    $multi_db->update("po_details", $data_array); */
                    // continue;
               // endif;
                $data_array["created_at"] = CURRENT_DATETIME; 
                $banch_array[] = (object)$data_array; 
            endforeach;
            $prod_db->close(); //closed database connection
            
            if(!empty($banch_array) && count($banch_array) > 0) :
                $multi_db->insert_batch("po_details", $banch_array);
                 
            endif;
            $multi_db->close(); //closed database connection
            $response = "data updated successfully";
            $data = $banch_array;
            
           $response = [
                // 'status' => 'success',
                'message' => 'data updated successfully',
                'Root'=> $data
            ];
            $this->response($response, 200);

        }catch (Exception $e) {
            $response = [
                // 'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }
    public function mainFormSubmissionData_get()
    {
    	try {
            $server_id = $this->input->get("server_id");

            // echo $server_id;exit;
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

           
            $prod_db = $this->get_connection($arg);
            // echo "<pre>";print_r($prod_db);exit();
            
           //$a= $prod_db->list_tables();
          
            /*get machine list */
            // $res = $prod_db->query("SELECT l.location_id,l.company_id,(SELECT CONCAT('tag',tag_id) AS running_status_tag FROM ank_tags WHERE resource_id = l.location_id AND virtual_production_status = '1' AND parameter_name = 'boolean' AND deleted_at = '0000-00-00 00:00:00' LIMIT 1) AS status_tag,(SELECT CONCAT(start_date,' ',start_time) FROM tbl_production_planning WHERE DATE('".date('Y-m-d',strtotime(CURRENT_DATETIME))."') BETWEEN start_date AND end_date AND location_id = l.location_id ORDER BY id DESC LIMIT 1) AS last_plan FROM locations AS l WHERE l.location_status = 1 AND l.compatibility_status = '1' AND l.deleted_at = '0000-00-00 00:00:00' HAVING status_tag IS NOT NULL");
            // echo $prod_db->last_query();exit();
            // $result = $res->num_rows() > 0 ? $res->result() : array();

            //   echo "<pre>";print_r($result);exit();

         //echo "<pre>";print_r($result);exit();
            // $multi_db = $this->get_connection($arg);
            $formDatas = $prod_db->query("SELECT * FROM modules")->result();


            //echo "<pre>";print_r($formDatas);exit();
            $banch_array = array();

            foreach($formDatas as $formData):
                //echo "<pre>";print_r($formData);exit();
                $companyData = $prod_db->query("SELECT * FROM companies WHERE company_id = ".$formData->company_id."")->result();
                $companyData =  $companyData[0];
                // echo "<pre>";print_r($companyData);exit();
                $userData = $prod_db->query("SELECT * FROM users WHERE company_id = ".$formData->company_id."")->result();
                $userData =  $userData[0];
                
                $moduleData = $prod_db->query("SELECT * FROM modules WHERE module_id = ".$formData->module_id."")->result();
                $moduleData =  $moduleData[0];

                //echo "<pre>";print_r($moduleData);exit();
                $submissionData = $prod_db->query("SELECT t1.fvf_main_audit_id,t1.module_id,t1.fvf_main_form_id,t1.created_at FROM form_via_form_main_audits t1 WHERE t1.module_id=".$formData->module_id." ORDER BY t1.fvf_main_audit_id DESC LIMIT 1")->result();
                $submissionData = $submissionData[0];
                //echo "<pre>";print_r($submissionData);exit();
                //echo $prod_db->last_query();exit();
                $NumberOfSubmission = $prod_db->query("SELECT COUNT(*) AS no_of_submission  FROM form_via_form_main_audits WHERE module_id = ".$formData->module_id."")->result();
                $NumberOfSubmission = $NumberOfSubmission[0];

            // insert banch array 
                $data_array = array(
                    "server_id" => $server_id,
                    "server_name" => $server_data->server_name,
                    "fvf_main_form_id"=>$submissionData->fvf_main_form_id,
                    "company_id"=>$formData->company_id,
                    "company_name"=>$companyData->company_name,
                    "user_id"=> $userData->user_id,
                    "user_name"=>$userData->firstname.' '.$userData->lastname,
                    "module_id"=>$formData->module_id,
                    "module_name"=>$moduleData->module_name,
                    "no_of_submission"=>$NumberOfSubmission->no_of_submission,
                    "submission_time"=>$submissionData->created_at,
                    "created_at"=>$formData->created_at,
                );
                
                $banch_array[] = (object)$data_array; 
            endforeach;
            $prod_db->close(); //closed database connection

            // echo "<pre>";print_r($banch_array);exit();
            
            if(!empty($banch_array) && count($banch_array) > 0) :
                $multi_db->insert_batch("po_details", $banch_array);
            endif;
            $multi_db->close(); //closed database connection
            $response = "data updated successfully";
            $data = $banch_array;
            /* echo "<pre>";
            print_r( $data);
            echo "</pre>";
            exit; */
           $response = [
                // 'status' => 'success',
                'message' => 'data updated successfully',
                'Root'=> $data
            ];
            $this->response($response, 200);

        }catch (Exception $e) {
            $response = [
                // 'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }
    public function formDetails_get()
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
        //    echo "<pre>";print_r($server_data);exit;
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
            
           //$a= $prod_db->list_tables();
            // echo "<pre>";print_r($prod_db);exit();
            /*get machine list */
            // $res = $prod_db->query("SELECT l.location_id,l.company_id,(SELECT CONCAT('tag',tag_id) AS running_status_tag FROM ank_tags WHERE resource_id = l.location_id AND virtual_production_status = '1' AND parameter_name = 'boolean' AND deleted_at = '0000-00-00 00:00:00' LIMIT 1) AS status_tag,(SELECT CONCAT(start_date,' ',start_time) FROM tbl_production_planning WHERE DATE('".date('Y-m-d',strtotime(CURRENT_DATETIME))."') BETWEEN start_date AND end_date AND location_id = l.location_id ORDER BY id DESC LIMIT 1) AS last_plan FROM locations AS l WHERE l.location_status = 1 AND l.compatibility_status = '1' AND l.deleted_at = '0000-00-00 00:00:00' HAVING status_tag IS NOT NULL");
            // echo $prod_db->last_query();exit();
            // $result = $res->num_rows() > 0 ? $res->result() : array();

            // echo "<pre>";print_r($result);exit();
            $multi_db = $this->get_connection($arg);
            //$formDatas = $prod_db->query("SELECT * FROM form_via_form_main_forms")->result();
            //$formDatas = $prod_db->query("SELECT * FROM form_via_form_main_forms")->result();
            //echo $prod_db->last_query();exit();
           
            $banch_array = array();
                //echo $prod_db->last_query();exit();
            $formDetailDatas = $prod_db->query("SELECT t1.fvf_main_audit_id, MAX(CASE WHEN t2.fvf_main_field_id = 363045 THEN t2.answer END) AS 'company_name',MAX(CASE WHEN t2.fvf_main_field_id = 363046 THEN t2.answer END) AS 'location',MAX(CASE WHEN t2.fvf_main_field_id = 363047 THEN t2.answer END) AS 'application_name',MAX(CASE WHEN t2.fvf_main_field_id = 363048 THEN t2.answer END) AS 'application_id',MAX(CASE WHEN t2.fvf_main_field_id = 365116 THEN t2.answer END) AS 'standard_freq',t1.created_at AS audit_date FROM form_via_form_main_audits t1 LEFT JOIN form_via_form_main_audit_answers t2 ON t1.fvf_main_audit_id = t2.fvf_main_audit_id WHERE t1.fvf_main_form_id = 20372 AND t1.deleted_at = '0000-00-00 00:00:00' GROUP BY t1.fvf_main_audit_id")->result();

            // echo $prod_db->last_query();exit();
    
            foreach($formDetailDatas as  $formDetailData):
                //echo $prod_db->last_query();exit();
                
                // insert banch array 
                $data_array = array(
                    "server_id" => $server_id,
                    "server_name" => $server_data->server_name,
                    "company_name" =>$formDetailData->company_name,
                    "application_id" => $formDetailData->application_id,
                    "application_name" => $formDetailData->application_name,
                    "location"=>$formDetailData->location,
                    "standard_freq" =>$formDetailData->standard_freq,
                    "audit_date" => $formDetailData->audit_date,
                );
               
                // $data_array["created_at"] = CURRENT_DATETIME; 
                $banch_array[] = (object)$data_array; 
               
            endforeach;
            $prod_db->close(); //closed database connection
            
            // if(!empty($banch_array) && count($banch_array) > 0) :
            //     $multi_db->insert_batch("po_details", $banch_array); 
            // endif;
            $multi_db->close(); //closed database connection
            $response = "data updated successfully";
            $data = $banch_array;
            
           $response = [
                // 'status' => 'success',
                'message' => 'data updated successfully',
                'Root'=> $data
            ];
            $this->response($response, 200);

        }catch (Exception $e) {
            $response = [
                // 'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }

    //@prem@14/06/2024 opd medicine stock data get
    public function opdMedicineStockData_get()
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
           //echo "<pre>";print_r($server_data);exit;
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
            
           //$a= $prod_db->list_tables();
            //echo "<pre>";print_r($prod_db);exit();
            /*get machine list */
            $res = $prod_db->query("SELECT l.location_id,l.company_id,(SELECT CONCAT('tag',tag_id) AS running_status_tag FROM ank_tags WHERE resource_id = l.location_id AND virtual_production_status = '1' AND parameter_name = 'boolean' AND deleted_at = '0000-00-00 00:00:00' LIMIT 1) AS status_tag,(SELECT CONCAT(start_date,' ',start_time) FROM tbl_production_planning WHERE DATE('".date('Y-m-d',strtotime(CURRENT_DATETIME))."') BETWEEN start_date AND end_date AND location_id = l.location_id ORDER BY id DESC LIMIT 1) AS last_plan FROM locations AS l WHERE l.location_status = 1 AND l.compatibility_status = '1' AND l.deleted_at = '0000-00-00 00:00:00' HAVING status_tag IS NOT NULL");
            // echo $prod_db->last_query();exit();
            $result = $res->num_rows() > 0 ? $res->result() : array();

          //echo "<pre>";print_r($result);exit();
            //$multi_db = $this->get_connection($arg);
            $otherdb = $this->load->database('otherdb', TRUE);

            $opdMedicineData = $otherdb->query("SELECT max(medicine_stock_id) as medicine_stock_id FROM opd_medicine_stock")->result();
            $opdMedicineData = $opdMedicineData[0];
          
            if($opdMedicineData->medicine_stock_id == '')
            {
                $opdMedicineDatas = $prod_db->query("SELECT * FROM opd_medicine_stock LIMIT 1000")->result();
            }else{
                $opdMedicineDatas = $prod_db->query("SELECT * FROM opd_medicine_stock where medicine_stock_id > ".$opdMedicineData->medicine_stock_id." LIMIT 1000")->result();
            }
            $banch_array = array();

            foreach($opdMedicineDatas as $opdMedicineData)
            {
                $companyData = $prod_db->query("SELECT * FROM companies WHERE company_id = ".$opdMedicineData->company_id."")->result();
                $companyData =  $companyData[0];

                $userData = $prod_db->query("SELECT * FROM users WHERE company_id = ".$opdMedicineData->company_id."")->result();
                $userData =  $userData[0];

                $moduleData = $prod_db->query("SELECT * FROM modules WHERE module_id = ".$opdMedicineData->module_id."")->result();
                $moduleData =  $moduleData[0];

                $medicineData = $prod_db->query("SELECT * FROM opd_medicines WHERE medicine_id = ".$opdMedicineData->medicine_id."")->result();
                $medicineData = $medicineData[0];

                $patientData = $prod_db->query("SELECT * FROM opd_patients WHERE user_id = ".$opdMedicineData->user_id."")->result();
                $patientData = $patientData[0];

               $employeeData = $prod_db->query("SELECT * FROM opd_employee WHERE emp_id = '$opdMedicineData->employee_id'")->result();
               $employeeData = $employeeData[0];

               
              $data_array = array(
                "medicine_stock_id" => $opdMedicineData->medicine_stock_id,
                "server_id" => $server_id,
                "server_name" => $server_data->server_name,
                "company_id" => $opdMedicineData->company_id,
                "company_name"=>$companyData->company_name,
                "user_id"=> $userData->user_id,
                "user_name"=>$userData->firstname.' '.$userData->lastname,
                "module_id"=>$opdMedicineData->module_id,
                "module_name"=>$moduleData->module_name,
                "medicine_id"=>$opdMedicineData->medicine_id,
                "medicine_name"=>$medicineData->medicine_name,
                "patient_id"=> $patientData->patient_id,
                "patient_name"=>$patientData->firstname.' '.$patientData->lastname,
                "employee_id"=> $employeeData->emp_id,
                "employee_name"=>$employeeData->firstname.' '.$employeeData->lastname,
                "qty"          =>$opdMedicineData->qty,
                "stock_flag"   =>$opdMedicineData->stock_flag,
                "created_at"=>$opdMedicineData->created_at,
                "updated_at" =>$opdMedicineData->updated_at,
                "deleted_at" =>$opdMedicineData->deleted_at,
            );
           
           // $data_array["created_at"] = CURRENT_DATETIME; 
            $banch_array[] = $data_array; 
              
            }
            
            $prod_db->close(); //closed database connection
            $otherdb->close(); //closed other database connection
            
            if(!empty($banch_array) && count($banch_array) > 0) :
                $multi_db->insert_batch("opd_medicine_stock", $banch_array);
                 
            endif;
            $multi_db->close(); //closed database connection
            $response = "data updated successfully";
            $data = $banch_array;
           
           $response = [
                // 'status' => 'success',
                'message' => 'data updated successfully',
                'Root'=> $data
            ];
            $this->response($response, 200);

        }catch (Exception $e) 
        {
            $response = [
                // 'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }
   
    
}