<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Hero_sap_integration
{
    protected $CI;

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->load->library('Integrations');
        $this->CI->load->model('SitefunctionIot');
    }

    public function sendSapData($fvf_main_audit_id)
    {
        if (!$fvf_main_audit_id) {
            echo json_encode(array("status" => 0, "message" => "fvf_main_audit_id requried!"));
            return false;
        }

        $login_url = "https://" . HERO_URL . "/hero-gurgaon/getAPI.php?aid=" . $fvf_main_audit_id;
        $audit_data = $this->fetchAuditData($login_url);

        if (!$audit_data) {
            $this->logSapStatus($fvf_main_audit_id, 'Audit Data Not found!');
            echo json_encode(array("status" => 0, "message" => "Audit Data Not found!"));
            return false;
        }

        try {
            $sapConfig = $this->CI->integrations->heroSap();
            $json_data = json_encode($audit_data);

            $ch = curl_init($sapConfig['url']);
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            curl_setopt($ch, CURLOPT_USERPWD, $sapConfig['username'] . ':' . $sapConfig['password']);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
            ));

            $response = curl_exec($ch);

            if (curl_errno($ch)) {
                $error = curl_error($ch);
                curl_close($ch);
                $this->logSapStatus($fvf_main_audit_id, $error);
                echo json_encode(array("status" => 0, "message" => $error));
                exit();
            }

            curl_close($ch);
            $jsonString = preg_replace('/([{,])(\s*)([A-Za-z0-9_\-]+?)\s*:/', '$1"$3":', $response);
            $res_arr = json_decode($jsonString, true);

            $this->logSapStatus($fvf_main_audit_id, $res_arr[0]['msg'] ?? '');
            echo json_encode(array("status" => 1, "message" => 'NCs send to SAP successfully', 'data' => $jsonString));
            exit();
        } catch (Exception $e) {
            $this->logSapStatus($fvf_main_audit_id, $e->getMessage());
            echo json_encode(array("status" => 0, "message" => $e->getMessage()));
        }
    }

    public function triggerAirflowSapDagRun($fvf_main_audit_id)
    {
        if (!$fvf_main_audit_id) {
            echo json_encode(array("status" => 0, "message" => "fvf_main_audit_id requried!"));
            return false;
        }

        try {
            $utc_datetime = gmdate('Y-m-d\TH:i:s\Z');
            $future_utc_datetime = gmdate('Y-m-d\TH:i:s\Z', strtotime('-10 minutes', strtotime($utc_datetime)));

            $data = (object) array(
                "conf" => array(
                    "aid" => $fvf_main_audit_id
                ),
                "dag_run_id" => (string) strtotime(CURRENT_DATETIME),
                "data_interval_start" => $future_utc_datetime,
                "data_interval_end" => $future_utc_datetime,
                "execution_date" => $utc_datetime,
                "logical_date" => $utc_datetime,
                "note" => "string"
            );

            $json_data = json_encode($data);

            $this->CI->load->model('Sitefunction');
            $airflowQaURL = $this->CI->Sitefunction->getAirflowUrl("qa");
            $url = $airflowQaURL . "/api/v1/dags/HMCL_Supply_SendSAP/dagRuns";
            $airflowConfig = $this->CI->integrations->airflow();

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_ENCODING, '');
            curl_setopt($ch, CURLOPT_MAXREDIRS, 10);
            curl_setopt($ch, CURLOPT_TIMEOUT, 0);
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            curl_setopt($ch, CURLOPT_USERPWD, $airflowConfig['username'] . ':' . $airflowConfig['password']);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
            ));

            $response = curl_exec($ch);

            if (curl_errno($ch)) {
                echo json_encode(array("status" => 0, "message" => curl_error($ch)));
                exit;
            }

            echo "<pre>";print_r($response);exit;

            curl_close($ch);
            $jsonString = preg_replace('/([{,])(\s*)([A-Za-z0-9_\-]+?)\s*:/', '$1"$3":', $response);
            $dataResp = json_decode($jsonString);
            $alert_message = $dataResp->detail ?? "SAP Send Successfully.";
            echo json_encode(array("status" => 1, "message" => $alert_message ?? ''));
            exit();
        } catch (Exception $e) {
            echo json_encode(array("status" => 0, "message" => $e->getMessage()));
        }
    }

    private function fetchAuditData($url)
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'x-access-token: '
        ));

        $response = curl_exec($ch);
        curl_close($ch);

        $response_data = json_decode($response);
        if (!empty($response_data)) {
            return $response_data;
        }

        return array();
    }

    private function logSapStatus($fvf_main_audit_id, $status_message)
    {
        $this->CI->SitefunctionIot->insertData("form_via_form_sap_data_log", array(
            "fvf_main_audit_id" => $fvf_main_audit_id,
            "status_message" => $status_message,
            "created_at" => CURRENT_DATETIME
        ));
    }
}
