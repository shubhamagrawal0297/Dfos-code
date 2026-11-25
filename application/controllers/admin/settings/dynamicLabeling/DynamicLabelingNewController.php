<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class DynamicLabelingNewController extends CI_Controller {
    
    public function __construct(){
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }
        $this->load->model("DynamicLabelingModel");
        $this->data = array();
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
    }
    
    public function labelDynamicList($module_id){
        
        $array_mcheck = array("module_id"=>$module_id,"company_id"=>$this->company_id);
        $module_data = $this->Sitefunction->fetchData("modules",$array_mcheck);
        if(!$module_data){
            redirect($_SERVER['HTTP_REFERER']);
        }
        $module_data = $module_data[0];

        $array_arg = array("module_id"=>$module_id);
        $dynamiclabels = $this->DynamicLabelingModel->dynamicLabelsNew($array_arg);
        $this->data['module_id'] = $module_id;
        $this->data['dynamiclabels'] = $dynamiclabels;
        $this->data['module_name'] = $module_data->module_name;
        $this->data['active_module'] = 'module_controls';
        $this->load->view('settings/dynamiclabeling/new/dynamiclabels',$this->data);
    }

    public function labelDynamicStore(){

        $module_id = $this->input->post("module_id");
        $dynamiclabel_id = $this->input->post("dynamiclabel_id");
        $dynamiclabel_modulwise_name = $this->input->post("dynamiclabel_modulwise_name");

        if(!$module_id || !$dynamiclabel_modulwise_name || !$dynamiclabel_id){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        foreach ($dynamiclabel_id as $key => $value) {
            $insert_array = array(
                "dynamiclabel_id"=>$value,
                "module_id"=>$module_id,
                "dynamiclabel_modulwise_name"=>$dynamiclabel_modulwise_name[$value],
            );
            $array_arg = array("module_id"=>$module_id,"dynamiclabel_id"=>$value);
            $alreadydata = $this->Sitefunction->fetchData("dynamic_labels_modulewise",$array_arg);

            if($alreadydata){
                $insert_array['updated_at'] = CURRENT_DATETIME;
                $this->Sitefunction->updateData("dynamic_labels_modulewise","dynamiclabel_module_id",$alreadydata[0]->dynamiclabel_module_id,$insert_array);
            }else{
                $insert_array['created_at'] = CURRENT_DATETIME;
                $this->Sitefunction->insertData("dynamic_labels_modulewise",$insert_array);
            }

        }

        $this->session->set_flashdata('success', 'Renamed Successfully.');
        redirect("admin/settings/dynamiclabel/".$module_id);

    }

    public function labelDefaultStore(){

        $dynamiclabel_type = $this->input->post("dynamiclabel_type");
        $dynamiclabel_name = $this->input->post("dynamiclabel_name");
        $dynamiclabel_screen = $this->input->post("dynamiclabel_screen");
        $module_id = $this->input->post("module_id");

        if(!$dynamiclabel_type || !$dynamiclabel_name || !$dynamiclabel_screen){
            $this->session->set_flashdata('error_defaultcolumn', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $insert_array = array(
            "dynamiclabel_type"=>$dynamiclabel_type,
            "dynamiclabel_name"=>$dynamiclabel_name,
            "dynamiclabel_screen"=>$dynamiclabel_screen
        );
        $array_arg = array("dynamiclabel_type"=>$dynamiclabel_type,"dynamiclabel_screen"=>$dynamiclabel_screen);
        $alreadydata = $this->Sitefunction->fetchData("dynamic_labels_default",$array_arg);

        if($alreadydata){
            $this->session->set_flashdata('error_defaultcolumn', 'This column type already exits.');
        }else{
            $insert_array['created_at'] = CURRENT_DATETIME;
            $this->Sitefunction->insertData("dynamic_labels_default",$insert_array);
            $this->session->set_flashdata('success_defaultcolumn', 'Label Inserted');
        }
        redirect("admin/settings/dynamiclabel/".$module_id."?labeladd=yes");
            
    }

    public function LabelAddNew()
    {
        $this->UrlAccessModel->canAcessSettings([2,7]); //@mitesh@14112024#brokenaccesscontrol
        $dynamic_labels = $this->DynamicLabelingModel->getDynamicLabelCompany(array("company_id"=>$this->company_id));
        $this->data['dynamic_labels'] = $dynamic_labels;
        $this->data['active_label'] = 'infra';
        $this->load->view('settings/dynamiclabeling/new/dynamic_company_labels',$this->data);
    }

    public function LabelStoreNew()
    {
        $this->UrlAccessModel->canAcessSettings([2,7]); //@mitesh@14112024#brokenaccesscontrol
        $default_label = $this->input->post('default_label');
        $dynamic_label = $this->input->post('dynamic_label');
        $label_type = $this->input->post('label_type');

        if(!$default_label){
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        foreach ($default_label as $key => $value) {

            $insert_array = array(
                "default_label"=>$value,
                "dynamic_label"=>$dynamic_label[$value] ?? $value,
                "label_type"=>$label_type ?? null,
                "company_id"=>$this->company_id ?? null
            );

            $array_arg = array("default_label"=>$value,"company_id"=>$this->company_id);
            $alreadydata = $this->Sitefunction->fetchData("dynamic_labels_new",$array_arg);

            if($alreadydata){
                $insert_array['updated_at'] = CURRENT_DATETIME;
                $this->Sitefunction->updateData("dynamic_labels_new","id",$alreadydata[0]->id,$insert_array);
            }else{
                $insert_array['created_at'] = CURRENT_DATETIME;
                $this->Sitefunction->insertData("dynamic_labels_new",$insert_array);
            }
        }

        redirect("admin/dynamiclabel/new");
    }

}

?>