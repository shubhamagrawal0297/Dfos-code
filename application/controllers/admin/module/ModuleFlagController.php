<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/*
    created by Maulik 13March2024
    Use: Created for Dynamic labels for Module flag
*/
class ModuleFlagController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // error_reporting(E_ALL);
        // ini_set('display_errors', '1');
        $this->load->model('Sitefunction');
        $this->load->model("DynamicLabelingNewModel");
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
        $this->company_id = $this->session->userdata('company_data')['company_id'];
    }

    public function moduleFlag($module_id)
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id"=>$module_id,"is_page"=>"module"));
        
        $this->data['module_id'] = $module_id;
        $array_arg = array("label_type" => 2, 'module_id' => $module_id, "is_flag" => 1);
        $this->data['dynamic_labels'] = $this->getDynamicLabels($array_arg);
        // echo '<pre>';print_r($this->data); echo '</pre>';exit;
        //@bhavesh@26062025 - module list as a dropdown
        $user_admin_modules = '';
        if ($this->user_role == 5 || $this->user_role == 7) { // @maulik@18072024 - add condition for it admin to get only admin purpose modules list for edit
            $user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $this->user_id);
            $user_admin_modules = $user_data->user_admin_modules ? $user_data->user_admin_modules : '';
        }

        $arg = array("company_id" => $this->company_id, 'user_modules' => $user_admin_modules);
        $this->data['module_list'] = $this->ModuleModel->module_list($arg);
        $this->data['active_label'] = 'ui';
        //end @bhavesh

        $this->load->view("module/module_new/module_flag_dynamic", $this->data);
    }
    
    public function getDynamicLabels($array_arg)
    {
        if ($array_arg['label_type'] == 2) {
            $columndataQ = $this->db->query("SELECT dl.id,dl.is_on_off,dl.is_flag,dl.label_description,dl.label_name,dl.label_type,dl.label_slug,dlm.web_name,dlm.app_name,dlm.is_column_display,dlm.id as dynamic_label_modulwise_id,dlm.module_id FROM `new_dynamic_label` dl  LEFT JOIN new_dynamic_label_modulwise dlm ON (dl.id = dlm.dynamic_label_id AND dlm.module_id = " . $array_arg['module_id'] . ") WHERE dl.label_type = '" . $array_arg['label_type'] ."' and dl.is_flag = '" . $array_arg['is_flag'] ."' ");
        } 
        return $columndata = $columndataQ->num_rows() > 0 ? $columndataQ->result() : array();
    }

    public function LabelDynamicStore()
    {
        $module_id = $this->input->post("module_id");
        $company_id = $this->company_id;
        $dynamic_label_id = $this->input->post("id");
        // $web_name = $this->input->post("web_name");
        $web_name = $this->input->post("app_name");
        $app_name = $this->input->post("app_name");
        $is_column_display = $this->input->post("is_column_display");
        $label_type = $this->input->post("label_type");

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id"=>$module_id,"is_page"=>"module"));
        
        if ($label_type == 2) {
            if (!$module_id || !$web_name || !$app_name || !$dynamic_label_id) {
                $this->session->set_flashdata('error', 'Please complete all fields.');
                redirect($_SERVER['HTTP_REFERER']);
            }

            foreach ($dynamic_label_id as $key => $value) {
                $insert_array = array(
                    "dynamic_label_id" => $value,
                    "module_id" => $module_id,
                    "company_id" => $company_id,
                    "web_name" => $web_name[$value] ?? "", // @maulik@17092024 - allow blank value also
                    "app_name" => $app_name[$value] ?? "", // @maulik@17092024 - allow blank value also
                    "is_column_display" => $is_column_display[$value] ? 1 : 0
                );

                $array_arg = array("module_id" => $module_id, "dynamic_label_id" => $value);
                $alreadydata = $this->Sitefunction->fetchData("new_dynamic_label_modulwise", $array_arg);

                if ($alreadydata) {
                    $insert_array['updated_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->updateData("new_dynamic_label_modulwise", "id", $alreadydata[0]->id, $insert_array);
                } else {
                    $insert_array['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("new_dynamic_label_modulwise", $insert_array);
                }
            }
            $this->session->set_flashdata('success', 'Renamed Successfully.');
            redirect("admin/module/module-flag/".$module_id);
        } else {
            if (!$web_name || !$app_name || !$dynamic_label_id) {
                $this->session->set_flashdata('error', 'Please complete all fields.');
                redirect($_SERVER['HTTP_REFERER']);
            }

            foreach ($dynamic_label_id as $key => $value) {
                $insert_array = array(
                    "dynamic_label_id" => $value,
                    "module_id" => 0,
                    "company_id" => $company_id,
                    "web_name" => $web_name[$value] ?? "", // @maulik@17092024 - allow blank value also
                    "app_name" => $app_name[$value] ?? "", // @maulik@17092024 - allow blank value also
                    "is_column_display" => $is_column_display[$value] ? 1 : 0
                );

                $array_arg = array("module_id" => $module_id, "dynamic_label_id" => $value);
                $alreadydata = $this->Sitefunction->fetchData("new_dynamic_label_modulwise", $array_arg);

                if ($alreadydata) {
                    $insert_array['updated_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->updateData("new_dynamic_label_modulwise", "id", $alreadydata[0]->id, $insert_array);
                } else {
                    $insert_array['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("new_dynamic_label_modulwise", $insert_array);
                }
            }
            $this->session->set_flashdata('success', 'Renamed Successfully.');
            redirect("admin/module/module-flag/" . $module_id);
        }
    }

    public function dynamicUILabels()
    {
        $user_admin_modules = '';
        if ($this->user_role == 5 || $this->user_role == 7) { // @maulik@18072024 - add condition for it admin to get only admin purpose modules list for edit
            $user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $this->user_id);
            $user_admin_modules = $user_data->user_admin_modules ? $user_data->user_admin_modules : '';
        }

        $arg = array("company_id" => $this->company_id, 'user_modules' => $user_admin_modules);
        $module_list = $this->ModuleModel->module_list($arg);

        $module_id = !empty($module_list) ? $module_list[0]->module_id : '';

        //@kiran@24022026#newvapt2026
        $this->UrlAccessModel->validateModuleAccess(array("module_id"=>$module_id,"is_page"=>"module"));

        $data['module_id'] = $module_id;
        $data['module_list'] = $module_list;
        $array_arg = array("label_type" => 2, 'module_id' => $module_id, "is_flag" => 1);
        $data['dynamic_labels'] = $this->getDynamicLabels($array_arg);
        $data['active_label'] = 'ui';
        
        $this->load->view("module/module_new/module_flag_dynamic", $data);
    }
}
