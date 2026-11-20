<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class ResourceController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('ResourceModel');
        $this->load->model('ChecksheetAuditModel');
        $this->load->model('ChecksheetAuditTaskModel');
        $this->load->model('MomModel');
        $this->load->model('TagsFormAuditModel');
        $this->load->model('RecordsModel');
        $this->load->model('RecordReportModel');
        $this->load->model('QuestionAuditTaskModel');
        $this->load->model('TrainingVideoModel');
        $this->load->model("ModuleModel");
        $this->load->model("ModuleGroupModel");
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->module_group_id = $this->session->userdata("is_user_logged_in")['module_group_id'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
    }
    
    public function myresources()
    {   
        $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$this->user_id);
        $module_groups_data = $this->setModuleGroupSession($user_data);
        if($this->module_group_id){
            $data['module_groups_data'] = $module_groups_data;
            $data['module_group_id'] = $this->module_group_id;
            $data['user_data'] = $user_data;
            $data['search_option'] = true;
            $this->load->view('settings/infra/infraSettings/resource/dashboard_myresources', $data);
        }
    }

    public function setModuleGroupSession($user_data)
    {
        $module_group_id = $this->input->get("module_group_id");
        $clear = $this->input->get("clear");
        $decodedToken = $user_data;
        $modulegroups_data = $this->ModuleGroupModel->getModuleGroupPlantWiseApi($decodedToken);
        if(in_array($decodedToken->user_role, array(2,4))) {
            $modulegroups_data = $this->ModuleGroupModel->getModuleGroupCompanyWiseApi($decodedToken);
        }

        if(!$modulegroups_data){
            echo $htmlpage = $this->load->view("login/module_notassigned",null,true);
            die();
        }
        
        $module_session = $this->session->userdata("is_user_logged_in");
        $module_session['module_group_id'] = $module_group_id;
        if(!$module_group_id){
            $module_session['module_group_id'] = $modulegroups_data ? $modulegroups_data[0]->module_group_id : "";
        }

        if($clear){
            $module_session['selected_module'] = "";
            $this->User->setSessionModuleId($this->user_id,null);
        }

        $this->session->set_userdata('is_user_logged_in' ,$module_session);
        return $modulegroups_data;
    }

    public function resourceModuleList($resource_id)
    {
        $subresource_id = $this->input->get("id");
        if($subresource_id !=''){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("subresources","subresource_id",$subresource_id);
            $data['subresource_id'] = $subresource_id;
        }
        $data['resource_id'] = $resource_id;
        $data['subresource_list'] = $this->SubResourceModel->getSubResourceList($resource_id);
        $this->load->view('settings/infra/infraSettings/resource/subresource/subresource_list',$data);
    }

}

?>