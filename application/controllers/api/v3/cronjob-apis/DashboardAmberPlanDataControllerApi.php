<?php 

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
require APPPATH . '/libraries/REST_Controller.php';

class DashboardAmberPlanDataControllerApi extends REST_Controller {
    
    public function __construct(){
        parent::__construct();
        // error_reporting(E_ALL);
        // ini_set('display_errors',1);
        $this->load->library('authorizationcheck');

    }
    /*@Prem @28062024 database connection */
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

        if($arg['db_name'] != 'dfos_dellorto_combined_db'){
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
    
    /*@prem @05072024 dellorto status udpate */
    public function amberPlanProductionData_get()
    {
        $this->config->load('integrations', true);
        $conn = mysqli_connect(
            $this->config->item('amber_db_host', 'integrations'),
            $this->config->item('amber_db_user', 'integrations'),
            $this->config->item('amber_db_password', 'integrations'),
            $this->config->item('amber_db_name', 'integrations')
        );

        $otherdb = $this->load->database('otherdb', TRUE);

        $cronPlanData = $otherdb->query("SELECT max(id) as id FROM amber_plan_production_data")->result();
        $cronPlanData = $cronPlanData[0];
       
        if($cronPlanData->id == '')
        {
            $planData = "SELECT * FROM tbl_amber_plan_production_data WHERE shift_date = DATE_SUB(CURDATE(), INTERVAL 1 DAY) ORDER BY machine_id";
        }else{
            $planData = "SELECT * FROM tbl_amber_plan_production_data WHERE id > ".$cronPlanData->id." AND shift_date = DATE_SUB(CURDATE(), INTERVAL 1 DAY) ORDER BY machine_id";
        }
        $planDataQry = $conn->query($planData);
        $planDatas = $planDataQry-> fetch_all(MYSQLI_ASSOC);

        
        $data = array();
        $count = 1;
        $firstTime = true;
        foreach($planDatas as $key=> $value)
        {
            if($firstTime== true){
                   
                $serialData = $otherdb->query("SELECT serial_no FROM amber_plan_production_data WHERE machine_id = ".intval($planDatas[$key]['machine_id'])." order by id desc LIMIT 1;")->result();
                $serialData = $serialData[0];
                
                if($serialData->serial_no != ''){
                $count=intval($serialData->serial_no)+1;
               
                }  
            }
            
           $data_array[] = array(
                        "serial_no" => $count,
                        //"sl_no"     => $modelId,
                        //"id" => $key,
                        "company_id" => $value['company_id'],
                        "module_id" => $value['module_id'],
                        "countbool_id" => $value['countbool_id'],
                        "report_date" => $value['report_date'],
                        "report_time" => $value['report_time'],
                        "shift_date" => $value['shift_date'],
                        "starttime_working" => $value['starttime_working'],
                        "endtime_working" => $value['endtime_working'],
                        "shift" => $value['shift'],
                        "machine_id" => $value['machine_id'],
                        "machine_name" => $value['machine_name'],
                        "model_id" => $value['model_id'],
                        "model_name" => $value['model_name'],
                        "ideal_cycle_time" => $value['ideal_cycle_time'],
                        "per_min_ideal_cycle_time_min" => $value['per_min_ideal_cycle_time_min'],
                        "available_minutes" => $value['available_minutes'],
                        "npa" => $value['npa'],
                        "uptime" => $value['uptime'],
                        "downtime" => $value['downtime'],
                        "plan_production" => $value['plan_production'],
                        "active_multipler" => $value['active_multipler'],
                        "ict_frequency" => $value['ict_frequency'],
                        "machine_production" =>$value['machine_production'],
                        "actual_production" =>$value['actual_production'],
                        "performance" => $value['performance'],
                        "availability" => $value['availability'],
                        "quality" => $value['quality'],
                        "oee" => $value['oee'],
                        "created_at" => $value['created_at']
                        
                    );
                    if (intval($planDatas[$key]['model_id']) != intval($planDatas[$key + 1]['model_id']))
                    {
                        $count++;
                    }

                if($firstTime== false){
                    if (intval($planDatas[$key]['machine_id']) != intval($planDatas[$key + 1]['machine_id']))
                    {
                        $serialData = $otherdb->query("SELECT serial_no FROM amber_plan_production_data WHERE machine_id = ".intval($planDatas[$key+1]['machine_id'])." order by id desc LIMIT 1")->result();
                        $serialData = $serialData[0];
                        
                        if($serialData->serial_no != ''){
                        $count=intval($serialData->serial_no)+1;
                        }else{
                            $count=1;
                        }
                    }
                }
                $firstTime = false;
                

       
        } 
        $banch_array = $data_array; 
        mysqli_close($conn);
        mysqli_close($otherdb);
        $response = "data updated successfully";
        $data = $banch_array;
       
       $response = [
            // 'status' => 'success',
            'message' => 'data updated successfully',
            'Root'=> $data
        ];

        $this->response($response, 200);
    }
    
   
    
}