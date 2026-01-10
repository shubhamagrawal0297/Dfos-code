<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');
require APPPATH . '/libraries/REST_Controller.php';
//@kiran@25062025#qrlabelredirection - 386950 - Client requires a QR code printed on each route card to show the current state. - (Audit QR)
ini_set('display_errors',1);
class QRcodeValidateController extends REST_Controller
{
    public function __construct() {
        parent::__construct();
        $this->load->library('authorizationcheck');
    }

    public function QrcodeValidate_post(){
        try {

            $user_id = $this->input->post("user_id");
            $qrcode_data = $this->input->post("qrcode_data");

            $param_req = ['user_id', 'qrcode_data'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req,"post");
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

            $qrData = json_decode($qrcode_data, true);
            $error = json_last_error();

            if($error || !$qrData['fvf_main_audit_id']){
                $response = [
                    'status' => 'error',
                    'message' => 'Wrong JSON format.'
                ];
                $this->response($response, 403);
            }

            $type = $qrData['type'];
            $fvf_main_audit_id = $qrData['fvf_main_audit_id'];

            $auditData = $this->db->from('form_via_form_main_audits')
                ->select('fvf_main_form_id,fvf_main_audit_id,module_id')
                ->where('fvf_main_audit_id' , $fvf_main_audit_id)
                ->where('deleted_at','0000-00-00 00:00:00')
                ->get()
                ->row();
            if(!$auditData){
                $response = [
                    'status' => 'error',
                    'message' => 'Audit Data not found.'
                ];
                $this->response($response, 403);
            }

            $redirect_type = 1; //1 as Audit screen 2 : as Report Screen
            $report_url = null;

            $data = array(
                'user_id' => $user_id,
                'fvf_main_audit_id' => $auditData->fvf_main_audit_id,
                'fvf_main_form_id' => $auditData->fvf_main_form_id,
                "qrcode_data" => $qrcode_data,
                "redirect_type" => $redirect_type,
                "report_url" => $report_url 
            );

            //@kiran@25062025#qrlabelredirection - 386950 - Client requires a QR code printed on each route card to show the current state. - (Audit QR)
            $isReportData = $this->db->from('modules_url')
                ->select('url,modules_url_id')
                ->where('button_url_type', '4')
                ->order_by('modules_url_id', 'desc')
                ->where('module_id', $auditData->module_id)
                ->where('checksheet_id',$auditData->fvf_main_form_id)
                ->get()
                ->row();
            if($isReportData) {
                $report_url_new = $this->recreateReportURL($isReportData->url,$data);
                $data['report_url'] = $report_url_new;
                $data['redirect_type'] = 2; //Bold-report
            }
            //end@kiran

            $response = [
                'status' => 'success',
                'message' => 'QR code scannned successfully.',
                'Root' => $data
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
    
    function recreateReportURL($url,$data)
    {
        // Replace {audit_id}, {form_id} in the report URL with the actual audit ID
        $url = str_replace('{audit_id}', $data['fvf_main_audit_id'], $url);
        $url = str_replace('{form_id}', $data['fvf_main_form_id'], $url);

        //Check is report url is bold-report URL if yes then append embeded based bold-report url
        $report_url_final = $url;
        $parsedUrl = parse_url($url);
        $host = isset($parsedUrl['host']) ? $parsedUrl['host'] : '';
        if ($host === 'xreport.dfos.co') {
            $user_id_encrypted = $this->Sitefunction->encrypt($data['user_id']);
            $report_url_final = site_url() . "admin/bold-report/view?reporturl=" . urlencode($url);
            $separator = strpos($report_url_final, '?') !== false ? '&' : '?';
            $report_url_final .= $separator . 'login-userid=' . $user_id_encrypted;
        }
        //@kiran@18112025#heronewurlchanges
        if ($host === 'dfosreport.heromotocorp.com') {
            $user_id_encrypted = $this->Sitefunction->encrypt($data['user_id']);
            $report_url_final = site_url() . "admin/bold-report/view?reporturl=" . urlencode($url);
            $separator = strpos($report_url_final, '?') !== false ? '&' : '?';
            $report_url_final .= $separator . 'login-userid=' . $user_id_encrypted;
        }
        //end

        return $report_url_final;

    }
}
?>