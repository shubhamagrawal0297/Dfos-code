<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class ScheduleDashModuleController extends CI_Controller {
    
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User');
        $this->load->model('Sitefunction');
        $this->load->model('ChecksheetAuditModel');
        $this->load->model('AuditDashModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
    }

    public function ScheduleList()
    {   
        $url  = site_url()."api/v1/schedule/list?user_id=".$this->user_id."&date=".date("Y-m-d");
        $data['schedule_list'] = $this->callAPI("GET",$url,"",$this->Authorization);

        /* status data api */
        $url_status_api  = site_url()."api/v1/schedule/audit_status/list?user_id=".$this->user_id."&date=".date("Y-m-d");
        $schedule_statusdata = $this->callAPI("GET",$url_status_api,"",$this->Authorization);

        $pending_schedule_date = array();
        $skip_schedule_date = array();
        $completed_schedule_date = array(); 
        foreach ($schedule_statusdata as $key => $value) {
            if($value->schedule_audit_status == "Orange"){
                $pending_schedule_date[] = date("d-m-Y",strtotime($value->date));
            }

            if($value->schedule_audit_status == "Red"){
                $skip_schedule_date[] = date("d-m-Y",strtotime($value->date));
            }

            if($value->schedule_audit_status == "Green"){
                $completed_schedule_date[] = date("d-m-Y",strtotime($value->date));
            }
        }
        $data['pending_schedule_date'] = $pending_schedule_date !='' ? implode("##",$pending_schedule_date) : "";
        $data['skip_schedule_date'] = $skip_schedule_date ? implode("##",$skip_schedule_date) : "";
        $data['completed_schedule_date'] = $completed_schedule_date ? implode("##",$completed_schedule_date) : "";
        /* end */

        $this->load->view('audit/webaudit/schedule/schedule_audit_list',$data);
    }

    public function ScheduleDateWise()
    {
        $date = date("Y-m-d",strtotime($this->input->get("date")));
        $url  = site_url()."api/v1/schedule/list?user_id=".$this->user_id."&date=".$date;
        $data['schedule_list'] = $this->callAPI("GET",$url,"",$this->Authorization);
        $data['date'] = $date;
        $this->load->view('audit/webaudit/schedule/schedule_audit_list_filter',$data);
    }

    function callAPI($method, $url, $data,$token)
    {
        $curl = curl_init();
        switch ($method){

            case "POST":
                curl_setopt($curl, CURLOPT_POST, 1);
                if ($data)
                    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

                break;
            case "PUT":
                curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "PUT");
                if ($data)
                    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);                              
                break;
            default:
                if ($data)
                    $url = sprintf("%s?%s", $url, http_build_query($data));
        }
        // OPTIONS:
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array(
          'Authorization:'.$token,
          'Content-Type: multipart/form-data',
        ));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);

        // EXECUTE:
        $result = curl_exec($curl);
        if(!$result){die("Connection Failure");}
        curl_close($curl);

        if($result !=''){
            $result_data = json_decode($result);
            if($result_data->status == 'success'){
                return $result_data->Root;
            }else{
                return array();
            }
        }else{
            return array();
        }
    }
}

?>