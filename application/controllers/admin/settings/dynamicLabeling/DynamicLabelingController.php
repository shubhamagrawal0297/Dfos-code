<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class DynamicLabelingController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model("DynamicLabelingModel");
        $this->load->model('User');
        $this->load->model('ModuleModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->company_id = $this->session->userdata('company_data')['company_id'];
    }

    public function LabelAdd()
    {   
        $id = $this->input->get("dlabel_id");
        if($id){
            $edit_data = $this->Sitefunction->getIdWiseData("dynamic_labels","dlabel_id",$id);
            $data['edit_data'] = $edit_data;
            $data['id'] = $id;
        }

        $module_list = $this->ModuleModel->getModulesFromCompanyIds(array('id'=>$this->company_id));
        $data['module_list'] = $module_list;
        $data['dyamic_labellist'] = $this->DynamicLabelingModel->getLabelingList($this->company_id);
        $this->load->view('settings/dynamiclabeling/label_add',$data);
    }

    public function LabelStore()
    {
        $url = $_SERVER['HTTP_REFERER'];
        $module_group_id = $this->input->post("module_group_id");
        $module_id = $this->input->post("module_id");
        $area_label = $this->input->post("area_label");
        $resource_label = $this->input->post("resource_label");
        $id = $this->input->post("id");

        if(!$module_id || !$area_label) {
            redirect($url);die();
        }

        $module_id = $module_id ? implode(',', $module_id) : "";
        $insertData = array(
            "company_id"=>$this->company_id,
            "area_label"=>$area_label,
            "resource_label"=>$resource_label,
            "module_group_id"=>$module_group_id ? $module_group_id : 0,
            "module_id"=>$module_id
        );
        
        if(isset($id) && $id !='')
        {        
            $insertData['updated_at'] = CURRENT_DATETIME; 
            $data_insert_id = $this->Sitefunction->updateData("dynamic_labels","dlabel_id",$id,$insertData);
            $this->session->set_flashdata('success', 'Updated Successfully.');
            redirect("admin/dynamiclabeling");
        }
        else
        {
            $insertData['created_at'] = CURRENT_DATETIME;
            $data_insert_id = $this->Sitefunction->insertData("dynamic_labels",$insertData);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
            redirect($url);
        }
    }

    function moduleListGroupIdFilter()
    {
        $module_group_id = $this->input->get("module_group_id");
        $dlabel_id = $this->input->get("dlabel_id");
        if($module_group_id){
            $array_arg = array("id"=>$module_group_id);
            $module_list = $this->ModuleModel->getModulesFromGroupIds($array_arg);
            $data = $module_list;
            if(!$dlabel_id){
                $data = array();
                foreach ($module_list as $key => $value) {
                    $already = $this->db->query("SELECT module_id FROM dynamic_labels WHERE FIND_IN_SET('".$value->module_id."', module_id)");
                    if ($already->num_rows() == 0){
                        $data[] = $value;
                    }
                }
            }
            print_r(json_encode($data));
        }
    }

    /** Menu Dynamic Label Section **/
    function moduleListGroupIdFilterMenu()
    {
        $module_group_id = $this->input->get("module_group_id");
        $dlabel_id = $this->input->get("dlabel_id");
        if($module_group_id){
            $array_arg = array("id"=>$module_group_id);
            $module_list = $this->ModuleModel->getModulesFromGroupIdsMenu($array_arg);
            $data = $module_list;
            
            print_r(json_encode($data));
        }
    }
    public function MenuLabelAdd()
    {
        $id = $this->input->get("dlabel_id");
        if($id){
            $edit_data = $this->Sitefunction->getIdWiseData("dynamic_labels","dlabel_id",$id);
            $data['edit_data'] = $edit_data;
            $data['id'] = $id;
        }

        $module_list = $this->ModuleModel->getModulesFromCompanyIds(array('id'=>$this->company_id));
        $data['module_list'] = $module_list;

        $data['dyamic_labellist'] = $this->DynamicLabelingModel->getLabelingList($this->company_id);
        $this->load->view('settings/dynamiclabeling/menu_label_add',$data);
    }

    public function MenuLabelStore()
    {
        $url = $_SERVER['HTTP_REFERER'];
        $module_group_id = $this->input->post("module_group_id");
        $module_id = $this->input->post("module_id");
        if(!$module_id)
        {
            redirect($url);die();
        }

        $insertData = array(
            "company_id"=>$this->company_id,
            "module_group_id"=>$module_group_id ? $module_group_id : 0,
            "module_id"=>$module_id,
            "menuLabels"=>json_encode(array($_POST)),
        );
        
        $chkmenu = $this->ModuleModel->getMenuFromModule($insertData);
        if(count($chkmenu) > 0){
            $id = $chkmenu[0]->mlabel_id;

            $insertData['updated_at'] = CURRENT_DATETIME; 
            $data_insert_id = $this->Sitefunction->updateData("menu_labels","mlabel_id",$id,$insertData);
            $this->session->set_flashdata('success', 'Updated Successfully.');
            redirect("admin/menu/label");
        }else{
            $insertData['created_at'] = CURRENT_DATETIME;
            $data_insert_id = $this->Sitefunction->insertData("menu_labels",$insertData);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
            redirect($url);
        }
    }

    function menuListFromModuleFilter()
    {
        $module_id = $this->input->get("module_id");
        $array_arg = array("module_id"=>$module_id);
        $this->load->model("ModuleModel");
        $data['module_menu_list'] = $this->ModuleModel->getMenuFromModule($array_arg);
        $module_data = $this->CommonConnectionModel->getIdWiseData('modules', 'module_id', $module_id);
        $data['module_type'] = $module_data->module_type;
        $this->load->view('settings/dynamiclabeling/menu_label_filter',$data);
    }
    /** End Menu Dynamic Labelling **/
}

?>