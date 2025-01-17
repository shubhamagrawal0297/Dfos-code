<?php class AlarmReportController extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model("AlarmModel");
        $this->load->model("LocationModel");
		$this->load->library('Curl');
        $this->load->model('ImageUpload');
        $this->load->model("AuditDashModel");
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata("company_data")['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
    }

    public function alarm_list()
    {   
        // echo 'vipin';
        // exit;
        $alarm_id = $this->input->get("alarm_id");
        $resource_id = $this->input->get("resource_id");
        $fromdate = date('Y-m-d',strtotime('-7 days'));
        $todate = date('Y-m-d');
        if($alarm_id){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("alarms","alarm_id",$alarm_id);
            $data['alarm_id'] = $alarm_id;
        }
        if($resource_id){
            $data['resourceData'] = $this->Sitefunction->getIdWiseData("locations","location_id",$resource_id);
            // echo "<pre>";print_r($data['resourceData']);exit;location_name
        }
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $userList = $this->AlarmModel->getUserListAlarm($array_arg);
        $resource_list = $this->LocationModel->getResourceListCompanyWise($array_arg);
        $array_arg['resource_id'] = $resource_id;
        $array_arg['fromdate'] = $fromdate;
        $array_arg['todate'] = $todate;
        // $data['alarm_list'] = $this->AlarmModel->listAlarmNew($array_arg);
        $data['alarm_list'] = $this->AlarmModel->alarmListNew($this->module_id,$this->company_id,$resource_id);
        $data['user_list'] = $userList;
        $data['resource_list'] = $resource_list;
        $data['resource_id'] = $resource_id;
        $this->load->view('alarm/report/report_iot_alarm_list',$data);
    }

    public function alarm_list_filter(){
        $fromdate = $this->input->get('fromdate');
        $todate = $this->input->get('todate');
        $resource_id = $this->input->get("resource_id");
        if($fromdate != '' && $todate != ''){
            $fromdate = date('Y-m-d',strtotime($fromdate));
            $todate = date('Y-m-d',strtotime($todate));
        }else{
            $fromdate = date('Y-m-d');
            $todate = date('Y-m-d');
        }
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"fromdate"=>$fromdate,"todate"=>$todate,"resource_id"=>$resource_id);

        $data['alarm_list'] = $this->AlarmModel->listAlarmNew($array_arg);
        $this->load->view('alarm/report/report_iot_alarm_list_filter',$data);
    }

    public function sendMailNotificationList()
    {
        if(!empty($this->uri->segment(5)) && $this->uri->segment(5) !='')
        {
            $alarm_id = $this->uri->segment(5);
            $fromdate = date('Y-m-d',strtotime('-6 day'));
            $todate = date('Y-m-d');
            $post = array("fromdate"=>$fromdate,"todate"=>$todate);
            // echo "<pre>";print_r($post);exit();
          
            $post = array("fromdate"=>$fromdate,"todate"=>$todate);

            $data['result'] = $this->AlarmModel->triggerListMailDataReport($this->module_id,$this->company_id,$alarm_id,$post);
            $data['alarmData'] = $this->Sitefunction->getIdWiseData("alarms","alarm_id",$alarm_id);

            $data['alarm_id'] = $alarm_id;
            $this->load->view('alarm/report/report_alarm_list',$data);
        }
    }

    public function sendMailNotificationListFilter()
    {
        // $alarm_id = $_GET['alarm_id'];
        $alarm_id = $this->input->get('alarm_id');
        $fromdate = $this->input->get('fromdate');
        $todate = $this->input->get('todate');

        if($fromdate != '' && $todate != ''){
            $fromdate = date('Y-m-d',strtotime($fromdate));
            $todate = date('Y-m-d',strtotime($todate));
        }else{
            $fromdate = "";
            $todate = "";
        }
        $post = array("fromdate"=>$fromdate,"todate"=>$todate);
        $data['result'] = $this->AlarmModel->triggerListMailDataReport($this->module_id,$this->company_id,$alarm_id,$post);
            $data['alarmData'] = $this->Sitefunction->getIdWiseData("alarms","alarm_id",$alarm_id);

            // echo "<pre>";print_r($alarmData);exit();
            // echo $this->db->last_query();exit();
            // $url = site_url('api/v1/trigger/list?module_id='.$this->module_id.'&alarm_id='.$alarm_id);
            // $apiData  = $this->curl->simple_get($url);
            // $data['result'] = json_decode($apiData);
            $data['alarm_id'] = $alarm_id;
        $this->load->view('alarm/report/report_alarm_list_filter',$data);
    }

    public function uploadDetails($row_id)
    {
        $rurl  = site_url()."api/v1/iot/resource/list?user_id=".$this->user_id."&company_id=".$this->company_id."&module_id=".$this->module_id."&view_type=dashboard";
        $iot_resource = $this->callAPI("GET",$rurl,"",$this->Authorization);
        $location_id = $iot_resource[0]->location_id;
        $data['data'] = $this->AlarmModel->alarmUploadDetails($location_id,$row_id);
        $this->load->view('alarm/report/report_alarm_upload_file',$data); 

        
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

        //print_r($result);die();

        if(!$result){die("Connection Failure");}
        curl_close($curl);

        if($result !=''){
            $result_data = json_decode($result);
            if(isset($result_data->status) && $result_data->status == 'success'){
                return $result_data->Root;
            }else{
                return array();
            }
        }else{
            return array();
        }
    }
}