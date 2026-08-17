<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class ApproverAuditDashModuleController extends CI_Controller {
    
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
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
    }

    /* task by me */
    public function approverList()
    {   
        $url  = site_url()."api/v1/checksheet/audit/approve/list?user_id=".$this->user_id."&module_id=".$this->module_id;
        $data['approval_audit_list'] = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        $this->load->view('audit/webaudit/approver/audit_approver_list',$data);
    }

    public function approverView($audit_unique_id)
    {
        $url  = site_url()."api/v1/checksheet/audit/approve/view/".$audit_unique_id."?user_id=".$this->user_id;
        $data['audit_unique_id'] = $audit_unique_id;
        $data['approver_view'] = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        $this->load->view('audit/webaudit/approver/audit_approver_view',$data);
    }

    public function approverInsert()
    {
        $audit_unique_id = $this->input->post("audit_unique_id");
        $btn_approve = $this->input->post("btn_approve");
        $btn_reject = $this->input->post("btn_reject");

        $approve_status = 2;
        if($btn_approve !='' && $btn_approve == 'btn_approve'){
            $approve_status = 1;
        }
        
        $post_data = array("audit_unique_id"=>$audit_unique_id,"user_id"=>$this->user_id,"approve_status"=>$approve_status);
        $url  = site_url()."api/v1/checksheet/audit/approve/insert";
        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization);

        if($api_response !=''){
            $this->session->set_flashdata('success', 'Approval Successfully');
            redirect('admin/audit/approver/list');die();
        }
        $this->session->set_flashdata('error', 'Something went wrong.');
        redirect($_SERVER['HTTP_REFERER']);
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