<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class SettingController extends CI_Controller {

    protected $table_users = 'users';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User');
        $this->load->model('Sitefunction');
        $this->load->model('CompanyModel');
        $this->load->model("FormViaFormReportModel");
        $this->load->model("ModuleModel");
        $this->data = array();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->load->helper('custom'); //Load the custom helper //@mitesh@30102024
    }

    public function companySubscribeList()
    {
        $data['company_list'] = $this->CompanyModel->getCompanyList("companies");
        $this->load->view('settings/email_subscribe/subscribe_company_list',$data);
    }

    public function changeSubscribeStatus()
    {
        $company_id = $this->input->get("company_id");
        $email_subscribe = $this->input->get("email_subscribe");  
        $data = array("updated_at"=>CURRENT_DATETIME,"email_subscribe"=>$email_subscribe);
        $this->Sitefunction->updateData("companies","company_id",$company_id,$data);
        $this->session->set_flashdata('success', 'Email Subscribed.');
    }

    public function auditListDeleteOption(){
        
        if($this->user_role !=7){
            redirect("/login");
        }
        
        $array_md = array('id'=>$this->company_id,"module_type"=>"form_via_form");
        $module_list = $this->ModuleModel->getModulesFromCompanyIds($array_md);

        $module_id_session = $this->session->userdata("lastmodule_deleteaudit");
        $module_id = $module_list ? $module_list[0]->module_id : "";
        if($module_id_session){
            $moduleids = array_column($module_list, 'module_id', 'module_id');
            if(isset($moduleids[$module_id_session])){ 
                $module_id = $module_id_session; 
            }
        }

        $this->data['audit_list'] = $this->FormViaFormReportModel->getReportAuditList(array("company_id"=>$this->company_id,"module_id"=>$module_id));
        $this->data['module_list'] = $module_list;
        $this->data['module_id'] = $module_id;

        $token = generate_csrf_token("custom_csrf_token_fvf_audit_delete");
        $this->data['csrf'] = $token;
        $this->load->view('settings/auditdeleteoption/auditdeleteoption',$this->data);
    }
    public function auditListDeleteOptionFilter(){
        $module_id = $this->input->get("module_id");
        if(!$module_id){ return;}
        $this->session->set_userdata('lastmodule_deleteaudit', $module_id);
        $this->data['audit_list'] = $this->FormViaFormReportModel->getReportAuditList(array("company_id"=>$this->company_id,"module_id"=>$module_id));
        $this->data['module_list'] = $module_list;
        $this->load->view('settings/auditdeleteoption/auditdeleteoption_filter',$this->data);
    }
}

?>