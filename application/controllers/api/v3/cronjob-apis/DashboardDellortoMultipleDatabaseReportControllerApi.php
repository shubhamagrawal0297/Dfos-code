<?php 

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
require APPPATH . '/libraries/REST_Controller.php';

class DashboardDellortoMultipleDatabaseReportControllerApi extends REST_Controller {
    
    public function __construct(){
        parent::__construct();
        // error_reporting(E_ALL);
        // ini_set('display_errors',1);
        $this->load->library('authorizationcheck');

    }
    /*@Prem @18062024 database connection */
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
    
    /*@prem @18062024 dellorto status udpate */
    public function dellortoPlanProductionData_get()
    {
        $machine_id = $this->input->get("machine_id");
       /*  echo "<pre>";
        print_r($machine_id);
        echo "</pre>";
        exit; */
        $param_req = ['machine_id'];
        $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
        if ($param_error):
            $this->response($param_error, 403);
        endif;
        $this->config->load('integrations', true);
    	$conn = mysqli_connect(
            $this->config->item('dellorto_source_db_host', 'integrations'),
            $this->config->item('dellorto_source_db_user', 'integrations'),
            $this->config->item('dellorto_source_db_password', 'integrations'),
            $this->config->item('dellorto_source_db_name', 'integrations')
        );

        $delComConn = mysqli_connect(
            $this->config->item('dellorto_db_host', 'integrations'),
            $this->config->item('dellorto_db_user', 'integrations'),
            $this->config->item('dellorto_db_password', 'integrations'),
            $this->config->item('dellorto_db_name', 'integrations')
        );
        $delComData = $delComConn->query("SELECT max(id) as id FROM dellorto_plan_production_data");
        $delDatas = $delComData -> fetch_all(MYSQLI_ASSOC);
        $delDatas =$delDatas[0];
       
        /* echo "<pre>";
        print_r($delDatas);
        echo "</pre>";
        exit; */
        if($delDatas['id'] == '')
        {
            $res = $conn->query("WITH cte3 AS (
                WITH cte1 AS (
                    SELECT
                       id,
                        report_date,
                        report_time,
                        minutes,
                        machine_id,
                        machine_name,
                        minutes - LAG(minutes) OVER (PARTITION BY report_date ORDER BY report_time) AS minutes_diff,
                        CASE
                            WHEN minutes - LAG(minutes) OVER (PARTITION BY report_date ORDER BY report_time) >
                            1.1 THEN 1
                            ELSE 0
                        END AS new_column
                    FROM (
                        SELECT
                           id,
                            report_date,
                            report_time,
                            TIME_TO_SEC(report_time) / 60 AS minutes,
                            machine_id,
                            machine_name
                        FROM
                            tbl_dellorto_plan_production_data
                        WHERE
                            machine_id = ".$machine_id."
                    ) subquery
                )
                SELECT
                    id,
                    report_date,
                    report_time,
                    minutes,
                    minutes_diff,
                    new_column,
                    CASE
                        WHEN new_column = 1 OR LAG(new_column) OVER (ORDER BY report_date, report_time DESC) = 1 THEN 1
                        ELSE 0
                    END AS new_column_above,
                    machine_id,
                    machine_name
                FROM
                    cte1
                ORDER BY
                    report_date,
                    report_time,
                    machine_id,
                    machine_name
            )
            SELECT
                id,
                report_date,
                report_time,
                minutes_diff,
                machine_id,
                machine_name
            FROM
                cte3
            WHERE
                new_column_above = 1
                #$filters
            ORDER BY
                report_date,
                report_time
           
");
/* $planDatas = $res -> fetch_all(MYSQLI_ASSOC);
echo "<pre>";
print_r($planDatas);
echo "</pre>";
exit; */

        }else{
            $res = $conn->query("WITH cte3 AS (
                WITH cte1 AS (
                    SELECT
                        id,
                        report_date,
                        report_time,
                        minutes,
                        machine_id,
                        machine_name,
                        minutes - LAG(minutes) OVER (PARTITION BY report_date ORDER BY report_time) AS minutes_diff,
                        CASE
                            WHEN minutes - LAG(minutes) OVER (PARTITION BY report_date ORDER BY report_time) >
                            1.1 THEN 1
                            ELSE 0
                        END AS new_column
                    FROM (
                        SELECT
                            id,
                            report_date,
                            report_time,
                            TIME_TO_SEC(report_time) / 60 AS minutes,
                            machine_id,
                            machine_name
                        FROM
                            tbl_dellorto_plan_production_data
                        WHERE
                            machine_id = ".$machine_id."
                    ) subquery
                )
                SELECT
                    id,
                    report_date,
                    report_time,
                    minutes,
                    minutes_diff,
                    new_column,
                    CASE
                        WHEN new_column = 1 OR LAG(new_column) OVER (ORDER BY report_date, report_time DESC) = 1 THEN 1
                        ELSE 0
                    END AS new_column_above,
                    machine_id,
                    machine_name
                FROM
                    cte1
                ORDER BY
                    report_date,
                    report_time,
                    machine_id,
                    machine_name
            )
            SELECT
                id,
                report_date,
                report_time,
                minutes_diff,
                machine_id,
                machine_name
            FROM
                cte3
            WHERE
                new_column_above = 1
                AND id > ".$delDatas['id']."
                #$filters
            ORDER BY
                report_date,
                report_time
");
//$planDatas = $res -> fetch_all(MYSQLI_ASSOC);
//echo $conn->last_query();exit();
/* echo "<pre>";
print_r($planDatas);
echo "</pre>";
exit; */
           // $res = $conn->query("SELECT * FROM tbl_dellorto_plan_production_data where id > ".$delDatas['id']." LIMIT 1000");
       }
       //$res = $conn->query("SELECT COUNT(*) AS count FROM tbl_dellorto_plan_production_data where machine_id = 15425");
        $planDatas = $res -> fetch_all(MYSQLI_ASSOC);
       /*  echo "<pre>";
        print_r($planDatas);
        echo "</pre>";
        exit; */

        $banch_array = array();
        foreach($planDatas as $planData)
        {
            $computerData = $conn->query("SELECT * FROM tbl_dellorto_plan_production_data where id = ".$planData['id']." ");
            $planDataDetail = $computerData->fetch_all(MYSQLI_ASSOC);
            $planDataDetail = $planDataDetail[0];
            /* echo "<pre>";
            print_r($planDataDetail);
            echo "</pre>";
            exit; */
            $data_array = array(
                "plan_production_id" => $planData['id'],
                "company_id" => $planDataDetail['company_id'],
                "module_id" => $planDataDetail['module_id'],
                "countbool_id" => $planDataDetail['countbool_id'],
                "report_date" => $planDataDetail['report_date'],
                "report_time" => $planDataDetail['report_time'],
                //"missing_report_times" => $planDataDetail[0]['missing_report_times'],
                "shift_date" => $planDataDetail['shift_date'],
                "starttime_working" => $planDataDetail['starttime_working'],
                "endtime_working" => $planDataDetail['endtime_working'],
                "shift" => $planDataDetail['shift'],
                "machine_id" => $planDataDetail['machine_id'],
                "machine_name" => $planDataDetail['machine_name'],
                "model_id" => $planDataDetail['model_id'],
                "model_name" => $planDataDetail['model_name'],
                "ideal_cycle_time" => $planDataDetail['ideal_cycle_time'],
                "per_min_ideal_cycle_time_min" => $planDataDetail['per_min_ideal_cycle_time_min'],
                "available_minutes" => $planDataDetail['available_minutes'],
                "npa" => $planDataDetail['npa'],
                "uptime" => $planDataDetail['uptime'],
                "downtime" => $planDataDetail['downtime'],
                "plan_production" => $planDataDetail['plan_production'],
                "active_multipler" => $planDataDetail['active_multipler'],
                "ict_frequency" => $planDataDetail['ict_frequency'],
                "machine_production" => $planDataDetail['machine_production'],
                "actual_production" => $planDataDetail['actual_production'],
                "performance" => $planDataDetail['performance'],
                "availability" => $planDataDetail['availability'],
                "quality" =>$planDataDetail['quality'],
                "oee" => $planDataDetail['oee'],
                "created_at" => $planDataDetail['created_at'],
            );
           /*  echo "<pre>";
            print_r($data_array);
            echo "</pre>";
            exit; */
            
           $banch_array[] = $data_array; 
           
        }
        /* echo "<pre>";
        print_r($banch_array);
        echo "</pre>";
        exit; */
        mysqli_close($delComConn);
        mysqli_close($conn);
        $response = "data updated successfully";
        $data = $banch_array;
       
       $response = [
            // 'status' => 'success',
            'message' => 'data updated successfully',
            'Root'=> $data,
            //'missing_report_times' => $missingData, // Include missing report_times in the response
        ];
        $this->response($response, 200);

       
    }
    
   
    
}