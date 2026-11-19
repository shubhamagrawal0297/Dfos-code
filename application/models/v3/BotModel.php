<?php
//@kiran@01072024#botApiImplementation
class BotModel extends CI_Model{
    
    public function __destruct(){
        $this->db->close();
    }
    
    public function auditSubmitBotApi($arg){
        /*
        //@kiran@01072024#botApiImplementation - Call bot api after audit submit
        $this->load->model("v3/BotModel");
        $argb = array("form_id"=>$fvf_main_form_id,"audit_id"=>$fvf_main_audit_id,"audit_date"=>$insert_audit['created_at']);
        $this->BotModel->auditSubmitBotApi($argb);
        //End@kiran@01072024#botApiImplementation
        */
        try{
            $form_id = $arg['form_id'];
            $audit_id = $arg['audit_id'];
            $audit_date = isset($arg['audit_date']) ? $arg['audit_date'] : null;
            $is_debug = isset($arg['is_debug']) ? $arg['is_debug'] : null ; // Pass 1 for debug mode
            $nc_id = isset($arg['nc_id']) ? $arg['nc_id'] : null; //@kiran@16082024 - pass nc_id in bot
            $this->load->model("v3/Form_audit_model"); //@kiran@28072026
            
            //Check Bot Exits
            $botcheck = $this->db->query("SELECT fvf_node_connector_id FROM form_via_form_node_connector WHERE left_node_id = {$form_id} AND nodeName = 'bot'")->row();
            if(!$botcheck):
                //@kiran@28072026
                $this->Form_audit_model->upsertAuditTriggerLog($audit_id, [
                    'form_bot_called_at' => defined('CURRENT_DATETIME') ? CURRENT_DATETIME : date('Y-m-d H:i:s'),
                    'form_bot_status' => 'skipped',
                    'form_bot_skip_reason' => 'no_bot_node'
                ]);
                if($is_debug):
                    return "There are not any bot connected with this form.";
                endif;
                return false;//There are not any bot connected with this form.
            endif;

            //GET Bot configuration data like api url , user & pass
            $botData = $this->Sitefunction->fetchData("bot_configurations",["form_id"=>$form_id,"modules_url_id"=>null,"deleted_at"=>null])[0] ?? false;
            if(!$botData || !$botData->bot_url):
                //@kiran@28072026
                $this->Form_audit_model->upsertAuditTriggerLog($audit_id, [
                    'form_bot_called_at' => defined('CURRENT_DATETIME') ? CURRENT_DATETIME : date('Y-m-d H:i:s'),
                    'form_bot_status' => 'skipped',
                    'form_bot_skip_reason' => 'no_bot_config'
                ]);
                if($is_debug):
                    return "Bot is connected but api data not exits";
                endif;
                return false;//Bot is connected but api data not exits
            endif;
            
            if(!$this->isBotUrlWhitelisted($botData->bot_url)):
                //@kiran@28072026
                $this->Form_audit_model->upsertAuditTriggerLog($audit_id, [
                    'form_bot_called_at' => defined('CURRENT_DATETIME') ? CURRENT_DATETIME : date('Y-m-d H:i:s'),
                    'form_bot_status' => 'skipped',
                    'form_bot_skip_reason' => 'hostname_not_whitelisted'
                ]);
                if($is_debug):
                    return "Not a valid hostname";
                endif;
                return false;
            endif;

            //Pass audit datetime as UTC time
            $audit_date_utc = gmdate('Y-m-d\TH:i:s\Z',strtotime($audit_date));
            $audit_date_utc_interval = $audit_date_utc;
            //$audit_date_utc_interval = gmdate('Y-m-d\TH:i:s\Z', strtotime('-10 minutes', strtotime($audit_date_utc)));

            $apiUrl = $botData->bot_url;
            
            //@kiran@14052025 -Improvement - Delete bot_user & bot_pass from bot_config table
            $botCredData = $this->botCredentials();
            $apiUser = $botCredData['username'];
            $apiPass = $botCredData['password'];
            //end

            $param_conf = $botData->bot_conf ? json_decode($botData->bot_conf) : (object)[]; //Ex : { "test" : "hello", "wow" : "What"}
            $paramNote = $botData->bot_note;

            if ($param_conf === null) {
                $param_conf = (object)[];
            }
            
            //@kiran@11072024#botApiImplementation - Feature - Variables to be added in bot - (audit_id, form_id)
            $param_conf->form_id= isset($form_id) ? $form_id : '';
            $param_conf->audit_id = $audit_id;
            $param_conf->nc_id = $nc_id;//@kiran@16082024 - pass nc_id in bot
            //End

            //@kiran@14052025#botApiImplementation #findnextformidbot //@kiran@10952025
            if($arg['next_form_json']){
                $param_conf->conf = $arg['next_form_json'];
            }
            if($arg['url']){
                $param_conf->url = $arg['url'];
            }
            //End

            //@kiran@16052025 - Duplicate dag_run_id in airflow resolved
            $dag_run_id = $this->getDagRunID($audit_date);

            $data = (object) array(
                "dag_run_id" => $dag_run_id,
                //"data_interval_start" => $audit_date_utc_interval,//@kiran@18062025-Remove dates from bot call confirmed with aviral
                //"data_interval_end" => $audit_date_utc_interval,//@kiran@18062025-Remove dates from bot call confirmed with aviral
                //"execution_date" => $audit_date_utc,//@kiran@18062025-Remove dates from bot call confirmed with aviral
                //"logical_date" => $audit_date_utc,//@kiran@18062025-Remove dates from bot call confirmed with aviral
                "note" => $paramNote
            );
            if($param_conf):
                $data->conf = $param_conf;
            endif;
            $dataJson = json_encode($data);
            $ch = curl_init($apiUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER ,true);
            curl_setopt($ch, CURLOPT_ENCODING ,'');
            curl_setopt($ch, CURLOPT_MAXREDIRS ,10);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30); //@kiran@19112025
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            if($apiUser && $apiPass):
                curl_setopt($ch, CURLOPT_USERPWD, "$apiUser:$apiPass");
            endif;
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $dataJson);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
            ));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, dfos_curl_ssl_verify_peer());
            $response = curl_exec($ch);
            
            //@kiran@18092024 - BOT Log to be stored in DB
            $responseData = $response ? json_decode($response) : '';
            $logArg = array('bot_name'=>$botData->bot_name,'bot_url'=>$botData->bot_url,'bot_data'=>$dataJson,"dag_run_id"=>$data->dag_run_id,"response_status"=>$responseData->status ?? '', "response_data"=>$response ?? '');
            $this->storeAirflowLog($logArg);

            $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlErrNo = curl_errno($ch);
            $curlErrMsg = $curlErrNo ? curl_error($ch) : '';
            curl_close($ch);

            //@kiran@30072026 - Mark failed when bot/Airflow returns error; store response in skip_reason
            $botErrorReason = $this->getBotTriggerErrorReason($curlErrNo, $curlErrMsg, $httpCode, $response, $responseData);
            if($botErrorReason !== null){
                $this->Form_audit_model->upsertAuditTriggerLog($audit_id, [
                    'form_bot_called_at' => defined('CURRENT_DATETIME') ? CURRENT_DATETIME : date('Y-m-d H:i:s'),
                    'form_bot_status' => 'failed',
                    'form_bot_skip_reason' => $botErrorReason,
                    'form_bot_dag_run_id' => $data->dag_run_id ?? null
                ]);
                if($is_debug):
                    return $botErrorReason;
                endif;
                return false;
            }

            $this->Form_audit_model->upsertAuditTriggerLog($audit_id, [
                'form_bot_called_at' => defined('CURRENT_DATETIME') ? CURRENT_DATETIME : date('Y-m-d H:i:s'),
                'form_bot_status' => 'success',
                'form_bot_skip_reason' => null,
                'form_bot_dag_run_id' => $data->dag_run_id ?? null
            ]);

            if($is_debug):
                return $response;
            endif;
            return true;
        }catch(Exception $e){
            //@kiran@28072026
            if (!empty($arg['audit_id'])) {
                $this->load->model("v3/Form_audit_model");
                $this->Form_audit_model->upsertAuditTriggerLog($arg['audit_id'], [
                    'form_bot_called_at' => defined('CURRENT_DATETIME') ? CURRENT_DATETIME : date('Y-m-d H:i:s'),
                    'form_bot_status' => 'failed',
                    'form_bot_skip_reason' => 'exception: ' . $e->getMessage()
                ]);
            }
            return false;
        }
    }

    //@kiran@05072024#botforbutton - Dynamic button bot api
    public function dynamicButtonBotApi($arg){
        try{
            $id = $arg['id'];
            
            //GET Bot configuration data like api url , user & pass
            $botData = $this->Sitefunction->fetchData("bot_configurations",["modules_url_id"=>$id,"deleted_at"=>null])[0] ?? false;
            if(!$botData || !$botData->bot_url):
                return false;//Bot is connected but api data not exits
            endif;
            
            if(!$this->isBotUrlWhitelisted($botData->bot_url)):
                return false;
            endif;

            $audit_date_utc = gmdate('Y-m-d\TH:i:s\Z',strtotime(CURRENT_DATETIME));
            $audit_date_utc_interval = $audit_date_utc;

            $apiUrl = $botData->bot_url;

            //@kiran@14052025 -Improvement - Delete bot_user & bot_pass from bot_config table
            $botCredData = $this->botCredentials();
            $apiUser = $botCredData['username'];
            $apiPass = $botCredData['password'];
            //end

            $param_conf = $botData->bot_conf ? json_decode($botData->bot_conf) : (object)[];
            $paramNote = $botData->bot_note;

            //@kiran@11072024#botforbuttonNew
            if($arg['form_id'] && $arg['audit_id']):
                $param_conf->form_id= $arg['form_id'];
                $param_conf->audit_id = $arg['audit_id'];
            endif;
            
            //@maulik@12092024#botforbuttonNew ##botapinewmenu
            if($arg['param_id']){
                $param_conf->id = $arg['param_id'];
            }
            //end@maulilk

            //@kiran@20032025#botApiImplementation #findnextformidbot //@kiran@19052025
            if($arg['next_form_json']){
                $param_conf->conf = $arg['next_form_json'];
            }
            $param_conf->url = site_url();
            //End

            // @Nilesh@01072025##audit date pass as argument 
            if($arg['audit_date']){
                $param_conf->audit_date = $arg['audit_date'];
            }
            // end
            
            //@kiran@16052025 - Duplicate dag_run_id in airflow resolved
            $dag_run_id = $this->getDagRunID(CURRENT_DATETIME);

            $data = (object) array(
                "dag_run_id" => $dag_run_id,
                //"data_interval_start" => $audit_date_utc_interval,//@kiran@18062025-Remove dates from bot call confirmed with aviral
                //"data_interval_end" => $audit_date_utc_interval,//@kiran@18062025-Remove dates from bot call confirmed with aviral
                //"execution_date" => $audit_date_utc,//@kiran@18062025-Remove dates from bot call confirmed with aviral
                //"logical_date" => $audit_date_utc,//@kiran@18062025-Remove dates from bot call confirmed with aviral
                "note" => $paramNote
            );
            if($param_conf):
                $data->conf = $param_conf;
            endif;
            $dataJson = json_encode($data);
            log_message("debug","bot-data".$dataJson);
            $ch = curl_init($apiUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER ,true);
            curl_setopt($ch, CURLOPT_ENCODING ,'');
            curl_setopt($ch, CURLOPT_MAXREDIRS ,10);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            if($apiUser && $apiPass):
                curl_setopt($ch, CURLOPT_USERPWD, "$apiUser:$apiPass");
            endif;
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $dataJson);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
            ));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, dfos_curl_ssl_verify_peer());
            $response = curl_exec($ch);

            //@kiran@18092024 - BOT Log to be stored in DB
            $responseData = $response ? json_decode($response) : '';
            $logArg = array('bot_name'=>$botData->bot_name,'bot_url'=>$botData->bot_url,'bot_data'=>$dataJson,"dag_run_id"=>$data->dag_run_id,"response_status"=>$responseData->status ?? '',"response_data"=>$response ?? '');
            $this->storeAirflowLog($logArg);

            if(curl_errno($ch)){
                return false;//curl_error($ch) // There are some errors in api
            }
            curl_close($ch);
            return true;
        }catch(Exception $e){
            //$e->getMessage()
            return false;
        }
    }

    //@kiran@18092024 - BOT Log to be stored in DB
    function storeAirflowLog($arg){
        try{
            $bot_name = $arg['bot_name'];
            $bot_url = $arg['bot_url'];
            $bot_data = $arg['bot_data'];
            $dag_run_id = $arg['dag_run_id'];
            $response_status = $arg['response_status'];
            $response_data = $arg['response_data'] ?? ''; //@kiran@13062025 - Improvement - Airflow log to be stored at product end
            if(!$bot_url){
                return false;
            }
            $data = array(
                'bot_name'=>$bot_name,
                "bot_url"=>$bot_url,
                "dag_run_id"=>$dag_run_id,
                "bot_data"=>$bot_data ?? null,
                "response_status"=>$response_status,
                "response_data" => $response_data,
                "created_at"=>CURRENT_DATETIME
            );
            $this->db->set($data);
            $this->db->insert('airflow_logs', $data);
        }catch(Exception $e){
            return false;
        }
    }

    //@kiran@30072026 - Detect bot/Airflow error; return clear skip_reason text, or null if success
    private function getBotTriggerErrorReason($curlErrNo, $curlErrMsg, $httpCode, $response, $responseData)
    {
        $responseText = is_string($response) ? trim($response) : '';
        $maxLen = 60000; // keep within TEXT column

        // Curl transport failure (timeout, DNS, SSL, connection refused, etc.)
        if ($curlErrNo) {
            $msg = $curlErrMsg !== '' ? $curlErrMsg : ('errno_' . $curlErrNo);
            $reason = 'curl_failed: ' . $msg;
            if ($responseText !== '') {
                $reason .= ' | response: ' . $responseText;
            }
            return mb_substr($reason, 0, $maxLen);
        }

        // No body returned
        if ($response === false || $response === null || $responseText === '') {
            return 'empty_bot_response' . ($httpCode > 0 ? (': HTTP ' . $httpCode) : '');
        }

        // HTTP error from Airflow/bot API
        if ($httpCode >= 400 || $httpCode === 0) {
            return mb_substr('http_error_' . $httpCode . ': ' . $responseText, 0, $maxLen);
        }

        // Application-level error in JSON body (even if HTTP 2xx)
        if (is_object($responseData)) {
            if (isset($responseData->detail)) {
                $detail = is_string($responseData->detail)
                    ? $responseData->detail
                    : json_encode($responseData->detail);
                return mb_substr('bot_error: ' . $detail, 0, $maxLen);
            }
            if (isset($responseData->error)) {
                $err = is_string($responseData->error)
                    ? $responseData->error
                    : json_encode($responseData->error);
                return mb_substr('bot_error: ' . $err, 0, $maxLen);
            }
            if (isset($responseData->status) && is_numeric($responseData->status) && (int)$responseData->status >= 400) {
                return mb_substr('bot_error_status_' . (int)$responseData->status . ': ' . $responseText, 0, $maxLen);
            }
            if (isset($responseData->title) && stripos((string)$responseData->title, 'error') !== false) {
                return mb_substr('bot_error: ' . $responseText, 0, $maxLen);
            }
            if (isset($responseData->state) && in_array(strtolower((string)$responseData->state), ['failed', 'error'], true)) {
                return mb_substr('bot_state_' . $responseData->state . ': ' . $responseText, 0, $maxLen);
            }
        }

        return null;
    }
    // @maulik@31012025 ## bot_credentials
    public function botCredentials()
    {
        $CI =& get_instance();
        $CI->config->load('integrations', true);

        return array(
            "username" => $CI->config->item('bot_engine_username', 'integrations'),
            "password" => $CI->config->item('bot_engine_password', 'integrations'),
        );
    }

    //@kiran@16052025 - Duplicate dag_run_id in airflow resolved
    function getDagRunID($audit_date) {
        $audit_date_utc = strtotime(gmdate('Y-m-d\TH:i:s\Z', strtotime($audit_date)));
        $miliseconds = substr(str_replace('.', '', microtime(true)), -3); // Ensures 3 digits without a dot
        $randomNo = random_int(100, 999);
        $dagRunID = (string) $audit_date_utc . $miliseconds . $randomNo;
        return $dagRunID;
    }

    //@kiran@22052025#botcallsubmit - BOT call on audit submit
    public function auditSubmitStaticBot($arg){
        try{
            $audit_id = $arg['audit_id'];
            if(!$audit_id){
                return false;
            }
            $this->load->model("v3/Form_audit_model"); //@kiran@28072026

            $botCredData = $this->botCredentials();
            $apiUser = $botCredData['username'];
            $apiPass = $botCredData['password'];

            $airflowProdURL = $this->Sitefunction->getAirflowUrl(); //@kiran@18112025#heronewurlchanges

            //@kiran@16052025 - Duplicate dag_run_id in airflow resolved
            $dag_run_id = $this->getDagRunID(CURRENT_DATETIME);
            $audit_date_utc = gmdate('Y-m-d\TH:i:s\Z',strtotime(CURRENT_DATETIME));
            $audit_date_utc_interval = $audit_date_utc;
            $botUrl = $airflowProdURL.'/api/v1/dags/php_api_hit/dagRuns'; //Fixed
            $param_conf = (object)$arg;
            
            //Mention api urls which is going to called on this bot
            $param_conf->call_api_urls = [
                site_url()."api/v3/audit/bot-call-submit"
            ];

            //Token validation
            $authToken = $this->Sitefunction->encrypt($dag_run_id);
            $param_conf->dag_run_id = $dag_run_id;
            $param_conf->token = $authToken;

            $data = (object) array(
                "dag_run_id" => $dag_run_id,
                //"data_interval_start" => $audit_date_utc_interval,//@kiran@13062025-Remove dates from bot call confirmed with aviral
                //"data_interval_end" => $audit_date_utc_interval,//@kiran@13062025-Remove dates from bot call confirmed with aviral
                //"execution_date" => $audit_date_utc,//@kiran@13062025-Remove dates from bot call confirmed with aviral
                //"logical_date" => $audit_date_utc,//@kiran@13062025-Remove dates from bot call confirmed with aviral
                "note" => 'This bot is called on audit submit api'
            );
            $data->conf = $param_conf;
            $dataJson = json_encode($data);

            //@mitesh
            // Build headers for logging
            $headers = [
                'Content-Type: application/json',
            ];

            // Build equivalent cURL command for Postman
            $curlCommand = "curl -X POST '$botUrl' \\\n";
            foreach ($headers as $h) {
                $curlCommand .= "  -H '$h' \\\n";
            }
            if ($apiUser && $apiPass) {
                $curlCommand .= "  -u '$apiUser:$apiPass' \\\n";
            }
            $curlCommand .= "  -d '$dataJson'";
            $curlCommand = trim($curlCommand);

            // Log all parameters
            $logData = [
                'url' => $botUrl,
                'api_user' => $apiUser,
                'api_pass' => $apiPass,
                'headers' => $headers,
                'payload' => $dataJson,
                'curl_for_postman' => $curlCommand,
            ];

            //log_message('error', "BOT REQUEST: " . print_r($logData, true));
            //end@mitesh

            $ch = curl_init($botUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER ,true);
            curl_setopt($ch, CURLOPT_ENCODING ,'');
            curl_setopt($ch, CURLOPT_MAXREDIRS ,10);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10); // Set timeout to 10 seconds
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            if($apiUser && $apiPass):
                curl_setopt($ch, CURLOPT_USERPWD, "$apiUser:$apiPass");
            endif;
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $dataJson);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
            ));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, dfos_curl_ssl_verify_peer());
            $response = curl_exec($ch);
            
            //@kiran@18092024 - BOT Log to be stored in DB
            // Log the attempt regardless of success/failure
            $responseData = $response ? json_decode($response) : null;
            $logArg = array(
                'bot_name' => 'Audit Submit Fixed bot',
                'bot_url' => $botUrl,
                'bot_data' => $dataJson,
                "dag_run_id" => $data->dag_run_id,
                "response_status" => $responseData->status ?? 'ERROR',
                "response_data"=>$response ?? ''
            );
            $this->storeAirflowLog($logArg);

            $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlErrNo = curl_errno($ch);
            $curlErrMsg = $curlErrNo ? curl_error($ch) : '';
            curl_close($ch);

            //@kiran@30072026 - Mark failed when bot/Airflow returns error; store response in skip_reason
            $botErrorReason = $this->getBotTriggerErrorReason($curlErrNo, $curlErrMsg, $httpCode, $response, $responseData);
            if($botErrorReason !== null){
                $this->Form_audit_model->upsertAuditTriggerLog($audit_id, [
                    'static_bot_called_at' => defined('CURRENT_DATETIME') ? CURRENT_DATETIME : date('Y-m-d H:i:s'),
                    'static_bot_status' => 'failed',
                    'static_bot_skip_reason' => $botErrorReason,
                    'static_bot_dag_run_id' => $data->dag_run_id ?? null
                ]);
                return false;
            }

            $this->Form_audit_model->upsertAuditTriggerLog($audit_id, [
                'static_bot_called_at' => defined('CURRENT_DATETIME') ? CURRENT_DATETIME : date('Y-m-d H:i:s'),
                'static_bot_status' => 'success',
                'static_bot_skip_reason' => null,
                'static_bot_dag_run_id' => $data->dag_run_id ?? null
            ]);
            
            return true;

        } catch(Exception $e){
            //@kiran@28072026
            if (!empty($arg['audit_id'])) {
                $this->load->model("v3/Form_audit_model");
                $this->Form_audit_model->upsertAuditTriggerLog($arg['audit_id'], [
                    'static_bot_called_at' => defined('CURRENT_DATETIME') ? CURRENT_DATETIME : date('Y-m-d H:i:s'),
                    'static_bot_status' => 'failed',
                    'static_bot_skip_reason' => 'exception: ' . $e->getMessage()
                ]);
            }
            return false;
        }
    }

    //@kiran@20062025#combinedtablebotcall - 387970 - Need to call this dag and pass audit id and url on any form audit, edit of an audit, or deletion in an audit:
    public function auditSubmitCombinedTableBotStatic($arg){
        if(isWorkspaceUrl())
        {
            return true;
        }
        
        try{
            $audit_id = $arg['audit_id'];
            if(!$audit_id){
                return false;
            }

            $botCredData = $this->botCredentials();
            $apiUser = $botCredData['username'];
            $apiPass = $botCredData['password'];

            $airflowQaURL = $this->Sitefunction->getAirflowUrl("qa"); //@kiran@18112025#heronewurlchanges

            //@kiran@16052025 - Duplicate dag_run_id in airflow resolved
            $dag_run_id = $this->getDagRunID(CURRENT_DATETIME);
            $audit_date_utc = gmdate('Y-m-d\TH:i:s\Z',strtotime(CURRENT_DATETIME));
            $audit_date_utc_interval = $audit_date_utc;
            // $botUrl = $airflowQaURL.'/api/v1/dags/fvf_bot/dagRuns'; //Fixed
            $botUrl = $airflowQaURL.'/api/v1/dags/fvf_bot_2/dagRuns'; //@mitesh@29012026
            $param_conf = (object)$arg;
            
            $data = (object) array(
                "dag_run_id" => $dag_run_id,
                "note" => 'This bot is called after final audit submission for combined table related activity'
            );
            $data->conf = $param_conf;
            $dataJson = json_encode($data);
            $ch = curl_init($botUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER ,true);
            curl_setopt($ch, CURLOPT_ENCODING ,'');
            curl_setopt($ch, CURLOPT_MAXREDIRS ,10);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10); // Set timeout to 10 seconds
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            if($apiUser && $apiPass):
                curl_setopt($ch, CURLOPT_USERPWD, "$apiUser:$apiPass");
            endif;
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $dataJson);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
            ));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, dfos_curl_ssl_verify_peer());
            $response = curl_exec($ch);
            
            //@kiran@18092024 - BOT Log to be stored in DB
            // Log the attempt regardless of success/failure
            $responseData = $response ? json_decode($response) : null;
            $logArg = array(
                'bot_name' => 'Audit Combine Table Bot',
                'bot_url' => $botUrl,
                'bot_data' => $dataJson,
                "dag_run_id" => $data->dag_run_id,
                "response_status" => $responseData->status ?? 'ERROR',
                "response_data"=>$response ?? ''
            );
            $this->storeAirflowLog($logArg);
            
            if(curl_errno($ch)){
                return false;//curl_error($ch) // There are some errors in api
            }
            curl_close($ch);
            
            return true;

        } catch(Exception $e){
            return false;
        }
    }

    //@udit@01072025 389429 - Digital Twin Welcome email Mail to be triggered on Send Email Button to users 
    public function sendMailUserBotStatic($arg){
       
        try{
            $user_id = $arg['user_id'];
            if(!$user_id){
                return false;
            }
            $botCredData = $this->botCredentials();
            $apiUser = $botCredData['username'];
            $apiPass = $botCredData['password'];

            $airflowProdURL = $this->Sitefunction->getAirflowUrl(); //@kiran@18112025#heronewurlchanges

            $dag_run_id = $this->getDagRunID(CURRENT_DATETIME);
            $audit_date_utc = gmdate('Y-m-d\TH:i:s\Z',strtotime(CURRENT_DATETIME));
            $audit_date_utc_interval = $audit_date_utc;
            $botUrl = $airflowProdURL.'/api/v1/dags/universal_standard_bot_user_onboarding_mail/dagRuns'; //Fixed
            $param_conf = (object)$arg;

            
            
            $data = (object) array(
                "dag_run_id" => $dag_run_id,
                "note" => 'Digital Twin Welcome email will be triggered to users upon clicking the Send Email button.'
            );
            $data->conf = $param_conf;
            $dataJson = json_encode($data);
            $ch = curl_init($botUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER ,true);
            curl_setopt($ch, CURLOPT_ENCODING ,'');
            curl_setopt($ch, CURLOPT_MAXREDIRS ,10);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10); // Set timeout to 10 seconds
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            if($apiUser && $apiPass):
                curl_setopt($ch, CURLOPT_USERPWD, "$apiUser:$apiPass");
            endif;
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $dataJson);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
            ));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, dfos_curl_ssl_verify_peer());
            $response = curl_exec($ch);
          
            //@kiran@18092024 - BOT Log to be stored in DB
            // Log the attempt regardless of success/failure
            $responseData = $response ? json_decode($response) : null;


            $logArg = array(
                'bot_name' => 'User send mail Bot',
                'bot_url' => $botUrl,
                'bot_data' => $dataJson,
                "dag_run_id" => $data->dag_run_id,
                "response_status" => $responseData->status ?? 'ERROR',
                "response_data"=>$response ?? ''
            );
            $this->storeAirflowLog($logArg);
            
            if(curl_errno($ch)){
                return false;//curl_error($ch) // There are some errors in api
            }
            curl_close($ch);
            
            return true;

        } catch(Exception $e){
            return false;
        }
    }

    //@kiran@09072025 - send mail button - Send mail to all users of module
    public function sendMailModuleBotStatic($arg){
        try{
            $module_id = $arg['module_id'];
            if(!$module_id){
                return false;
            }
            $botCredData = $this->botCredentials();
            $apiUser = $botCredData['username'];
            $apiPass = $botCredData['password'];

            $airflowProdURL = $this->Sitefunction->getAirflowUrl(); //@kiran@18112025#heronewurlchanges

            $dag_run_id = $this->getDagRunID(CURRENT_DATETIME);
            $audit_date_utc = gmdate('Y-m-d\TH:i:s\Z',strtotime(CURRENT_DATETIME));
            $audit_date_utc_interval = $audit_date_utc;
            $botUrl = $airflowProdURL.'/api/v1/dags/universal_standard_bot_module_live_info_mail/dagRuns'; //Fixed
            $param_conf = (object)$arg;
            
            $data = (object) array(
                "dag_run_id" => $dag_run_id,
                "note" => 'Module Welcome email will be triggered to users upon clicking the Send Email button.'
            );
            $data->conf = $param_conf;
            $dataJson = json_encode($data);
            $ch = curl_init($botUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER ,true);
            curl_setopt($ch, CURLOPT_ENCODING ,'');
            curl_setopt($ch, CURLOPT_MAXREDIRS ,10);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10); // Set timeout to 10 seconds
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            if($apiUser && $apiPass):
                curl_setopt($ch, CURLOPT_USERPWD, "$apiUser:$apiPass");
            endif;
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $dataJson);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
            ));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, dfos_curl_ssl_verify_peer());
            $response = curl_exec($ch);
          
            //@kiran@18092024 - BOT Log to be stored in DB
            // Log the attempt regardless of success/failure
            $responseData = $response ? json_decode($response) : null;

            $logArg = array(
                'bot_name' => 'Module send mail Bot',
                'bot_url' => $botUrl,
                'bot_data' => $dataJson,
                "dag_run_id" => $data->dag_run_id,
                "response_status" => $responseData->status ?? 'ERROR',
                "response_data"=>$response ?? ''
            );
            $this->storeAirflowLog($logArg);
            
            if(curl_errno($ch)){
                return false;//curl_error($ch) // There are some errors in api
            }
            curl_close($ch);
            
            return true;

        } catch(Exception $e){
            return false;
        }
    }
    //end@kiran

    //@Nilesh#22072025 - Create alarm button 
    public function createAlarmButtonStatic($arg){
        try{
            $alarm_id = $arg['alarm_id'];
            if(!$alarm_id){
                return false;
            }
            $botCredData = $this->botCredentials();
            $apiUser = $botCredData['username'];
            $apiPass = $botCredData['password'];

            $airflowProdURL = $this->Sitefunction->getAirflowUrl(); //@kiran@18112025#heronewurlchanges

            $dag_run_id = $this->getDagRunID(CURRENT_DATETIME);
            $audit_date_utc = gmdate('Y-m-d\TH:i:s\Z',strtotime(CURRENT_DATETIME));
            $audit_date_utc_interval = $audit_date_utc;
            // $botUrl = 'https://airflow.dfos.co:8080/api/v1/dags/universal_standard_bot_alarm_creation_mail/dagRuns'; //dev testing url 
            $botUrl = $airflowProdURL.'/api/v1/dags/universal_standard_bot_alarm_creation_mail/dagRuns'; //production url 
            $param_conf = (object)$arg;
            
            $data = (object) array(
                "dag_run_id" => $dag_run_id,
                "note" => 'Alarm create button submit bot api call.'
            );
            $data->conf = $param_conf;
            $dataJson = json_encode($data);
            $ch = curl_init($botUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER ,true);
            curl_setopt($ch, CURLOPT_ENCODING ,'');
            curl_setopt($ch, CURLOPT_MAXREDIRS ,10);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10); // Set timeout to 10 seconds
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            if($apiUser && $apiPass):
                curl_setopt($ch, CURLOPT_USERPWD, "$apiUser:$apiPass");
            endif;
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $dataJson);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
            ));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, dfos_curl_ssl_verify_peer());
            $response = curl_exec($ch);
          
            //@kiran@18092024 - BOT Log to be stored in DB
            // Log the attempt regardless of success/failure
            $responseData = $response ? json_decode($response) : null;

            $logArg = array(
                'bot_name' => 'Alarm Create button bot',
                'bot_url' => $botUrl,
                'bot_data' => $dataJson,
                "dag_run_id" => $data->dag_run_id,
                "response_status" => $responseData->status ?? 'ERROR',
                "response_data"=>$response ?? ''
            );
            $this->storeAirflowLog($logArg);
            
            if(curl_errno($ch)){
                return false;//curl_error($ch) // There are some errors in api
            }
            curl_close($ch);
            
            return true;

        } catch(Exception $e){
            return false;
        }
    }
    // EndNilesh

    //@mitesh@25082026#PqcsVendorMaterialBot - Bot call after PQCS master forms are generated for vendor material entries
    public function pqcsVendorMaterialFormBot($arg){
        try{
            $module_id = $arg['module_id'] ?? null;
            $form_id_list = $arg['form_id_list'] ?? '';
            if(!$module_id || !$form_id_list){
                return false;
            }

            $botCredData = $this->botCredentials();
            $apiUser = $botCredData['username'];
            $apiPass = $botCredData['password'];

            //QA and production run on the same host with a different base path, so the DAG is picked from base_url()
            $isQaEnv = strpos(base_url(), '/hero_qa') !== false;
            $dagName = $isQaEnv ? 'HMCL_PQCS_new_clone_mail_trigger_qa' : 'hmcl_pqcs_new_clone_mail_trigger_v5_1';
            $airflowURL = $this->Sitefunction->getAirflowUrl($isQaEnv ? "qa" : null);
            $botUrl = $airflowURL.'/api/v1/dags/'.$dagName.'/dagRuns';

            if(!$this->isBotUrlWhitelisted($botUrl)):
                log_message('error', 'PQCS vendor material bot skipped, host not whitelisted - '.$botUrl);
                return false;
            endif;

            $dag_run_id = $this->getDagRunID(CURRENT_DATETIME);

            $param_conf = (object) array(
                "url" => site_url(),
                "module_id" => (int) $module_id,
                "form_id_list" => (string) $form_id_list
            );

            $data = (object) array(
                "dag_run_id" => $dag_run_id,
                "note" => 'This bot is called after PQCS master forms are generated for vendor material entries'
            );
            $data->conf = $param_conf;
            $dataJson = json_encode($data);

            $ch = curl_init($botUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER ,true);
            curl_setopt($ch, CURLOPT_ENCODING ,'');
            curl_setopt($ch, CURLOPT_MAXREDIRS ,10);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            if($apiUser && $apiPass):
                curl_setopt($ch, CURLOPT_USERPWD, "$apiUser:$apiPass");
            endif;
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $dataJson);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
            ));
            $response = curl_exec($ch);

            //@kiran@18092024 - BOT Log to be stored in DB
            $responseData = $response ? json_decode($response) : null;
            $logArg = array(
                'bot_name' => 'PQCS Vendor Material Clone Bot',
                'bot_url' => $botUrl,
                'bot_data' => $dataJson,
                "dag_run_id" => $data->dag_run_id,
                "response_status" => $responseData->status ?? 'ERROR',
                "response_data" => $response ?? ''
            );
            $this->storeAirflowLog($logArg);

            $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlErrNo = curl_errno($ch);
            $curlErrMsg = $curlErrNo ? curl_error($ch) : '';
            curl_close($ch);

            $botErrorReason = $this->getBotTriggerErrorReason($curlErrNo, $curlErrMsg, $httpCode, $response, $responseData);
            if($botErrorReason !== null){
                log_message('error', 'PQCS vendor material bot failed - '.$botErrorReason);
                return false;
            }

            return true;
        } catch(Exception $e){
            log_message('error', 'PQCS vendor material bot exception - '.$e->getMessage());
            return false;
        }
    }

    //@kiran@25092025 - Added two new url in bot whitelisted urls
    function botWhitelistedURLs(){
        return array("airflow.dfos.co","airflowprod.dfos.co","qabot.dfos.co","bot.dfos.co","dfosreport.heromotocorp.com:8080","dfosreport.heromotocorp.com");
    }

    //@kiran@06082026 - Reuse same validation for popup/save/runtime bot URL checks
    //@kiran@07082026 - Also reject multiline / spaced / malformed URLs with clear reason
    function getBotUrlValidationError($botUrl){
        if($botUrl === null || trim((string)$botUrl) === ''){
            return 'BOT URL is required.';
        }

        if(preg_match('/[\r\n]/', $botUrl)){
            return 'BOT URL cannot contain line breaks. Enter a single URL only (no Enter / no multiple URLs).';
        }

        $botUrl = trim($botUrl);
        if(preg_match('/\s/', $botUrl)){
            return 'BOT URL cannot contain spaces. Enter a single valid URL.';
        }

        //@kiran@07082026 - reject concatenated multiple URLs (e.g. .../dagRunshttps://...)
        if(preg_match('/https?:\/\//i', $botUrl) && preg_match_all('/https?:\/\//i', $botUrl) > 1){
            return 'BOT URL looks like multiple URLs joined together. Enter only one URL.';
        }

        if(!filter_var($botUrl, FILTER_VALIDATE_URL)){
            return 'BOT URL format is invalid. Example: https://qabot.dfos.co:8080/api/v1/dags/your_dag/dagRuns';
        }

        $parsedUrl = parse_url($botUrl);
        $scheme = strtolower($parsedUrl['scheme'] ?? '');
        if(!in_array($scheme, ['http', 'https'], true)){
            return 'BOT URL must start with http:// or https://';
        }

        $host = $parsedUrl['host'] ?? '';
        if($host === ''){
            return 'BOT URL host is missing.';
        }

        $hostWithPort = isset($parsedUrl['port']) ? $host . ':' . $parsedUrl['port'] : $host;
        $urlArray = $this->botWhitelistedURLs();
        if(!in_array($host, $urlArray, true) && !in_array($hostWithPort, $urlArray, true)){
            return 'BOT URL host is not whitelisted. Allowed hosts: ' . implode(', ', $urlArray);
        }

        return null;
    }

    function isBotUrlWhitelisted($botUrl){
        return $this->getBotUrlValidationError($botUrl) === null;
    }

    // @Nilesh@27052026## bot for raised ticket creation/closed/reopen
    public function raisedTicketBot($arg){
        try{
            $ticket_id = $arg['ticket_id'];
            if(!$ticket_id){
                return false;
            }
            $botCredData = $this->botCredentials();
            $apiUser = $botCredData['username'];
            $apiPass = $botCredData['password'];

            $airflowProdURL = $this->Sitefunction->getAirflowUrl(); //@kiran@18112025#heronewurlchanges

            $dag_run_id = $this->getDagRunID(CURRENT_DATETIME);
            $audit_date_utc = gmdate('Y-m-d\TH:i:s\Z',strtotime(CURRENT_DATETIME));
            $audit_date_utc_interval = $audit_date_utc;
            // $botUrl = 'https://bot.dfos.co:8080/api/v1/dags/universal_standard_ticket_on_submission/dagRuns'; //dev testing url 
            $botUrl = $airflowProdURL.'/api/v1/dags/universal_standard_ticket_on_submission/dagRuns'; //production url 
            $param_conf = (object)$arg;
            
            $data = (object) array(
                "dag_run_id" => $dag_run_id,
                "note" => 'Raised ticket bot api call.'
            );
            $data->conf = $param_conf;
            $dataJson = json_encode($data);
            $ch = curl_init($botUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER ,true);
            curl_setopt($ch, CURLOPT_ENCODING ,'');
            curl_setopt($ch, CURLOPT_MAXREDIRS ,10);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10); // Set timeout to 10 seconds
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            if($apiUser && $apiPass):
                curl_setopt($ch, CURLOPT_USERPWD, "$apiUser:$apiPass");
            endif;
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $dataJson);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
            ));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, dfos_curl_ssl_verify_peer());
            $response = curl_exec($ch);
          
            //@kiran@18092024 - BOT Log to be stored in DB
            // Log the attempt regardless of success/failure
            $responseData = $response ? json_decode($response) : null;

            $logArg = array(
                'bot_name' => 'Raised Ticket bot',
                'bot_url' => $botUrl,
                'bot_data' => $dataJson,
                "dag_run_id" => $data->dag_run_id,
                "response_status" => $responseData->status ?? 'ERROR',
                "response_data"=>$response ?? ''
            );
            $this->storeAirflowLog($logArg);
            
            if(curl_errno($ch)){
                return false;//curl_error($ch) // There are some errors in api
            }
            curl_close($ch);
            
            return true;

        } catch(Exception $e){
            return false;
        }
    }
    // EndNilesh
 
}
?>