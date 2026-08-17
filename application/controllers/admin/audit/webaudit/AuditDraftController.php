<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class AuditDraftController extends CI_Controller {
    
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User');
        $this->load->model('Sitefunction');
        $this->load->model('ChecksheetAuditModel');
        $this->load->model('AuditDashModel');
        $this->load->helper('cookie');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
    }
   
    public function MyDraftAudits()
    {   
        $url  = site_url()."api/v1/checksheet/audit_draft/list?user_id=".$this->user_id."&module_id=".$this->module_id;
        $data['myaudit_list'] = $this->callAPI("GET",$url,"",$this->Authorization);
        $this->load->view('audit/webaudit/audit_draft/audit_draft_list',$data);
    }

    public function MyDraftAuditsView($audit_unique_id)
    {
        $section_id = $this->input->get("section_id");
        $section_id = $section_id && $section_id !='' ? $section_id : "";

        $url  = site_url()."api/v1/checksheet/audit_draft/view/".$audit_unique_id."?user_id=".$this->user_id."&section_id=".$section_id;
        $data['question_list'] = $this->callAPI("GET",$url,"",$this->Authorization);

        $audit_data = $this->Sitefunction->getIdWiseData("checksheet_audit_drafts","audit_unique_id",$audit_unique_id);
        
        $data['audit_unique_id'] = $audit_data->audit_unique_id;
        $data['checksheet_id'] = $audit_data->checksheet_id;
        $data['department_id'] = $audit_data->department_id;
        $data['location_id'] = $audit_data->location_id;
        $data['schedule_id'] = $audit_data->schedule_id;
        $data['schedule_date'] = '';  
        
        if($section_id !=''){
            $data['is_section_wise_audit'] = 1;
        }
        
        $url  = site_url()."api/v1/checksheet/audit/task/responsibility_list?user_id=".$this->user_id;
        $data['responsibility_list'] = $this->callAPI("GET",$url,"",$this->Authorization);

        $this->load->view('audit/webaudit/audit_draft/audit_draft_view',$data);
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