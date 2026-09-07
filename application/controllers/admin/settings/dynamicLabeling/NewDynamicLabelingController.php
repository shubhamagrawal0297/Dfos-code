<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
/* This controller is used for dynamic labelling for website level and module label 
*    Created By: Vipin
*    Created On: 19oct2023
*/
class NewDynamicLabelingController extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model("DynamicLabelingNewModel");
        $this->load->model('User');
        $this->load->model('ModuleModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
    }
    /*  In this, view for dynamic label for website and module 
    *   Created By: Vipin
    *   Created On: 19oct2023
    */
    public function LabelAdd()
    {
        $this->UrlAccessModel->canAcessSettings([2, 7]); //@mitesh@14112024#brokenaccesscontrol
        $labeltype = $this->input->get("labeltype");
        $moduletype = $this->input->get("module_id");
        $labeltype_list = array(
            (object) array("label_type" => "1", "label_name" => "Website"),
            (object) array("label_type" => "2", "label_name" => "Module")
        );

        $label_type = $labeltype ? $labeltype : $labeltype_list[0]->label_type;

        if ($label_type == 2) {
            // @maulik@03092024 - show module list that are assigned admin purpose only if user role is 7: IT Admin
            if ($this->user_role == 7) {
                $user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $this->user_id);
                $user_admin_modules = $user_data->user_admin_modules ? $user_data->user_admin_modules : '';
                $arg = array("company_id" => $this->company_id, 'user_modules' => $user_admin_modules);
                $module_list = $this->ModuleModel->module_list($arg);
            } else {
                $module_list = $this->db->select('module_id,module_name')->get_where('modules', array('deleted_at' => '0000-00-00 00:00:00', 'module_status' => 0, 'company_id' => $this->company_id))->result();
            }
            // @Nilesh@30012026#defualt module selected null user need to select first module then module label data plot 
            // $module_id = $moduletype ? $moduletype : $module_list[0]->module_id;
            $module_id = $moduletype ? $moduletype : '';
            if($module_id){
                $array_arg = array("label_type" => $label_type, 'module_id' => $module_id);
                $dynamicLabel = $this->DynamicLabelingNewModel->dynamicLabel($array_arg);
                // echo $this->db->last_query();exit;
            }
        } else {
            $array_arg = array("label_type" => $label_type, "company_id" => $this->company_id);
            $dynamicLabel = $this->DynamicLabelingNewModel->dynamicLabel($array_arg);
            
        }
        $this->data['labeltype_list'] = $labeltype_list;
        $this->data['dynamicLabel'] = $dynamicLabel;
        $this->data['label_type'] = $label_type;
        $this->data['module_id'] = $module_id;
        $this->data['module_list'] = $module_list;
        $this->data['active_label'] = $label_type == 1 ? 'website' : ($label_type == 2 ? 'module' : '');
        $this->load->view('settings/newdynamiclabeling/labeldynamic', $this->data);
    }

    /*  In this, default label is store. 
    *   Created By: Vipin
    *   Created On: 19oct2023
    */

    public function LabelStore()
    {
        $this->UrlAccessModel->canAcessSettings([2, 7]); //@mitesh@14112024#brokenaccesscontrol
        $platform_type = $this->input->post("platform_type");
        $label_type = $this->input->post("label_type");
        $label_slug = $this->input->post("label_slug");
        $label_name = $this->input->post("label_name");

        if (!$label_type || !$label_slug || !$label_name) {
            $this->session->set_flashdata('error_defaultcolumn', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $insert_array = array(
            "platform_type" => $platform_type,
            "label_type" => $label_type,
            "label_slug" => $label_slug,
            "label_name" => $label_name
        );
        $array_arg = array("label_type" => $label_type, "label_slug" => $label_slug);
        $alreadydata = $this->Sitefunction->fetchData("new_dynamic_label", $array_arg);

        if ($alreadydata) {
            $this->session->set_flashdata('error_defaultcolumn', 'This column type already exits.');
        } else {
            $insert_array['created_at'] = CURRENT_DATETIME;
            $this->Sitefunction->insertData("new_dynamic_label", $insert_array);
            $this->session->set_flashdata('success_defaultcolumn', 'Column Inserted');
        }
        redirect("admin/dynamiclabelnew/?labeltype=" . $label_type . "&columnadd=yes");
    }

    /*  In this, data store of dynamic label on basis of company with their module. 
    *   Created By: Vipin
    *   Created On: 19oct2023
    */
    public function LabelDynamicStore()
    {
        $this->UrlAccessModel->canAcessSettings([2, 7]); //@mitesh@14112024#brokenaccesscontrol
        $module_id = $this->input->post("module_id");
        $company_id = $this->company_id;
        $dynamic_label_id = $this->input->post("id");
        $web_name = $this->input->post("web_name");
        $app_name = $this->input->post("app_name");
        $is_column_display = $this->input->post("is_column_display");
        $label_type = $this->input->post("label_type");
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
                    "web_name" => $web_name[$value],
                    "app_name" => $app_name[$value],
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

            //@mitesh@18112024#QueryCaching - Delete the saved cache for label
            $this->Sitefunction->deleteLabelCache($module_id, $company_id);

            $this->session->set_flashdata('success', 'Renamed Successfully.');
            redirect("admin/dynamiclabelnew/?labeltype=" . $label_type . "&module_id=" . $module_id);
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
                    "web_name" => $web_name[$value],
                    "app_name" => $app_name[$value],
                    "is_column_display" => $is_column_display[$value] ? 1 : 0
                );

                // @maulik@22112024 - ## change module_id to company_id for website level dynamic label
                $array_arg = array("company_id" => $company_id, "dynamic_label_id" => $value);
                $alreadydata = $this->Sitefunction->fetchData("new_dynamic_label_modulwise", $array_arg);

                if ($alreadydata) {
                    $insert_array['updated_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->updateData("new_dynamic_label_modulwise", "id", $alreadydata[0]->id, $insert_array);
                } else {
                    $insert_array['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("new_dynamic_label_modulwise", $insert_array);
                }
            }

            //@mitesh@18112024#QueryCaching - Delete the saved cache for label
            $this->Sitefunction->deleteLabelCache($module_id, $company_id);

            $this->session->set_flashdata('success', 'Renamed Successfully.');
            redirect("admin/dynamiclabelnew/?labeltype=" . $label_type);
        }
    }
}
