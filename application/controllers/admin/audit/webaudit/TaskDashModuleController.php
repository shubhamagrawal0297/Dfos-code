<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class TaskDashModuleController extends CI_Controller {
    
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
    public function TaskByMeListNew()
    {   
        $url  = site_url()."api/v1/checksheet/audit/task/by_me?user_id=".$this->user_id."&module_id=".$this->module_id;
        $data['taskbyme_list'] = $this->callAPI("GET",$url,"",$this->Authorization);
        $this->load->view('audit/webaudit/task_new/task_new',$data);
    }
    
    public function TaskByMeList()
    {
        $url  = site_url()."api/v1/checksheet/audit/task/by_me?user_id=".$this->user_id."&module_id=".$this->module_id;
        $data['taskbyme_list'] = $this->callAPI("GET",$url,"",$this->Authorization);
        $this->load->view('audit/webaudit/task/audit_taskbyme_list',$data);
    }

    public function TaskByMeView($audit_unique_id)
    {
        $url  = site_url()."api/v1/checksheet/audit/task/notok_view/".$audit_unique_id."?user_id=".$this->user_id;
        $data['taskbyme_view'] = $this->callAPI("GET",$url,"",$this->Authorization);
        $this->load->view('audit/webaudit/task/audit_taskbyme_view',$data);
    }

    public function TaskByMeTaskAssignView($audit_id)
    {
        $url  = site_url()."api/v1/checksheet/audit/task/responsibility_list?user_id=".$this->user_id;
        $data['responsibility_list'] = $this->callAPI("GET",$url,"",$this->Authorization);
        $data['audit_data'] = $this->AuditDashModel->getAuditDetail($audit_id);
        $this->load->view('audit/webaudit/task/audit_taskassign_view',$data);
    }

    public function TaskByMeTaskAssignInsert()
    {
        $audit_id = $this->input->post("audit_id");
        $audit_unique_id = $this->input->post("audit_unique_id");
        $task_counter_measure = $this->input->post("task_counter_measure");
        $task_target_date = $this->input->post("task_target_date");
        $task_responsibility_id = $this->input->post("task_responsibility_id");
        $task_image = '';
        if($_FILES['task_image'] && $_FILES['task_image']['name'] !=''){
            //vipin@20062023
            $valid_img = $this->Sitefunction->uploadFileExtensionValidity($_FILES['task_image']['name'],'image');
            if($valid_img){
                $tmpfile = $_FILES['task_image']['tmp_name'];
                $filename = basename($_FILES['task_image']['name']);
                $task_image = curl_file_create($tmpfile, $_FILES['task_image']['type'], $filename);
            }
        }

        $post_data = array("audit_id"=>$audit_id,"user_id"=>$this->user_id,"task_counter_measure"=>$task_counter_measure,"task_target_date"=>$task_target_date,"task_responsibility_id"=>$task_responsibility_id,"task_image"=>$task_image);
        $url  = site_url()."api/v1/checksheet/audit/task/by_me_insert";
        $api_response = $this->callAPI("POST",$url,$post_data,$this->Authorization);

        if($api_response !=''){
            $this->session->set_flashdata('success', 'Task Assigned Successfully');
            redirect('admin/audit/taskbyme/view/'.$audit_unique_id);die();
        }
        $this->session->set_flashdata('error', 'Something went wrong.');
        redirect($_SERVER['HTTP_REFERER']);
    }

    /* task to me */
    public function TaskToMeListNew()
    {
        $url  = site_url()."api/v1/checksheet/audit/task/to_me?user_id=".$this->user_id."&module_id=".$this->module_id;
        $data['tasktome_list'] = $this->callAPI("GET",$url,"",$this->Authorization);
        $this->load->view('audit/webaudit/task_new/task_tome_new',$data);
    }

    public function TaskToMeList()
    {
        $url  = site_url()."api/v1/checksheet/audit/task/to_me?user_id=".$this->user_id."&module_id=".$this->module_id;
        $data['tasktome_list'] = $this->callAPI("GET",$url,"",$this->Authorization);
        $url  = site_url()."api/v1/module/list?user_id=".$this->user_id."&screen_name=myaudits";
        $data['module_list'] = $this->callAPI("GET",$url,"",$this->Authorization);
        $this->load->view('audit/webaudit/task/audit_tasktome_list',$data);
    }

    public function TaskToMeView($audit_unique_id)
    {
        $url  = site_url()."api/v1/checksheet/audit/task/notok_view/".$audit_unique_id."?user_id=".$this->user_id."&task_to_me=yes";
        $data['taskbyme_view'] = $this->callAPI("GET",$url,"",$this->Authorization);
        $this->load->view('audit/webaudit/task/audit_tasktome_view',$data);
    }

    public function TaskToMeTaskAssignView($audit_id)
    {
        $data['audit_data'] = $this->AuditDashModel->getAuditDetail($audit_id);
        /* General Form Answer */
        $this->load->model("GeneralTaskFormModel");
        $array_arg = array("task_type"=>"audit","task_id"=>$audit_id);
        $data['taskform_answer'] = $this->GeneralTaskFormModel->taskFormFieldAnswerApi($array_arg);
        /* end */
        
        $this->load->view('audit/webaudit/task/audit_tasktomeassign_view',$data);
    }

    public function TaskToMeTaskInsert()
    {
        $audit_id = $this->input->post("audit_id");
        $audit_unique_id = $this->input->post("audit_unique_id");
        $task_remark = $this->input->post("task_remark");
        $task_completion_date = $this->input->post("task_completion_date");

        $task_completion_image = '';
        if($_FILES['task_completion_image'] && $_FILES['task_completion_image']['name'] !=''){
            //vipin@20062023
            $valid_img = $this->Sitefunction->uploadFileExtensionValidity($_FILES['task_completion_image']['name'],'image');
            if($valid_img){
                $tmpfile = $_FILES['task_completion_image']['tmp_name'];
                $filename = basename($_FILES['task_completion_image']['name']);
                $task_completion_image = curl_file_create($tmpfile, $_FILES['task_completion_image']['type'], $filename);
            }
        }

        $post_data = array("audit_id"=>$audit_id,"user_id"=>$this->user_id,"task_remark"=>$task_remark,"task_completion_date"=>$task_completion_date,"task_completion_image"=>$task_completion_image);
        $url  = site_url()."api/v1/checksheet/audit/task/to_me_insert";
        $api_response = $this->callAPI("POST",$url,$post_data,$this->Authorization);

        if($api_response !=''){
            $this->session->set_flashdata('success', 'Task Completed Successfully');
            redirect('admin/audit/tasktome/view/'.$audit_unique_id);die();
        }
        $this->session->set_flashdata('error', 'Something went wrong.');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function NcApprovReject()
    {
        $audit_id = $this->input->get("audit_id");
        $approve_status = $this->input->get("status");
        
        $post_data = array("audit_id"=>$audit_id,"user_id"=>$this->user_id,"nc_approve_status"=>$approve_status);
        $url  = site_url()."api/v2/nc/approvereject";
        $api_response = $this->callAPI("POST",$url,$post_data,$this->Authorization);
        
        if($api_response !=''){
            $approve_status = $approve_status == 1 ? "Approved" : "Rejected"; 
            $this->session->set_flashdata('success', $approve_status.' Successfully');
            redirect($_SERVER['HTTP_REFERER']);die();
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