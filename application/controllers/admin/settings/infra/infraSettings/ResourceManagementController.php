<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class ResourceManagementController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->data = array();
        $this->load->model('ResourceModel','resource');
    }
    public function gridSetting(){
        $this->Sitefunction->checkIsUserLogin();
        $resource_grid_id = $this->input->get('grid_id');
        $company_id = $this->session->userdata('company_data')['company_id'];
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];

        $this->data['resource_grid'] = $this->resource->getResourceGrid($resource_grid_id);
        if (count($this->data['resource_grid']) === 0) {
            $this->data['resource_grid'] = $this->resource->get_column('assets_manage_resources_grid');
        }

        $grid = $this->Sitefunction->getIdWiseData('assets_manage_area_grid','grid_id',$this->data['resource_grid']['area_grid_id']);
        $area_id = (!empty($grid->area_id) ? $grid->area_id : 0);
        $this->data['resources'] = $this->Sitefunction->getIdWiseDataAllData('locations','department_id',$area_id);
        $this->data['plant_grid'] = $this->resource->gridUserWise($user_id);
        $this->data['area_grid'] = $this->resource->getAreaGrid($user_id);

        if($user_role == 2){
            $this->load->model("DepartmentModel");
            $this->data['department_list'] = $this->DepartmentModel->getDepartmentList($company_id);
            if($this->data['department_list']){
                $this->load->model("LocationModel");
                $this->data['resource_list'] = $this->LocationModel->getLocationListTagsTypeWise($data['department_list'][0]->department_id);
            }
        }
        $this->data['grid_data'] = $this->resource->getResourceGridList($user_id);
        $this->load->view('settings/infra/infraSettings/resource/resource_grid_list',$this->data);
    }
    public function AreaGridListAjax()
    {
        $this->Sitefunction->checkIsUserLogin();
        $plant_grid_id = $this->input->get("plant_grid_id");
        $plant_grid = $this->Sitefunction->getIdWiseDataAllData('assets_manage_area_grid','plant_grid_id',$plant_grid_id);
        echo json_encode($plant_grid);
    }
    public function resourcesListAjax()
    {
        $this->Sitefunction->checkIsUserLogin();
        $area_grid_id = $this->input->get("area_id");
        $grid = $this->Sitefunction->getIdWiseData('assets_manage_area_grid','grid_id',$area_grid_id);
        $area_id = (!empty($grid->area_id) ? $grid->area_id : 0);
        $resources_list = $this->resource->getLocationListTagsTypeWise($area_id);
        
        if(!empty($resources_list)){
            foreach ($resources_list as $key => $value) {
                $checkResource = $this->resource->checkResourceExist($area_grid_id,$value['location_id']);
                if(!empty($checkResource)){
                    unset($resources_list[$key]);
                }
            }
        }
        echo json_encode($resources_list);
    }
    public function resourceGridAdd(){

        $this->Sitefunction->checkIsUserLogin();
        $url = $_SERVER['HTTP_REFERER'];
        $this->form_validation->set_rules('plant_grid_id', 'Plant Grid', 'required');
        $this->form_validation->set_rules('area_grid_id', 'Area Grid', 'required');
        $this->form_validation->set_rules('resource_id', 'Resource', 'required');
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', $this->form_validation->error_array());
            $i = 0;
            foreach ($this->form_validation->error_array() as $key => $value) {
                if ($i != 0) {
                    continue;
                }
                $this->session->set_flashdata('error', $value);
                $i++;
            }
        }else{
            $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
            $post = $this->input->post();
            $grid_id = (!empty($post['grid_id']) && $post['grid_id'] > 0 ? $post['grid_id'] : 0);
            $_dataArray = array(
                'user_id' => $user_id,
                'plant_grid_id' => $post['plant_grid_id'],
                'area_grid_id' => $post['area_grid_id'],
                'resource_id' => $post['resource_id'],
                'updated_at' => CURRENT_DATETIME
            );
            if(isset($grid_id) && $grid_id > 0)
            {               
                $_POST['grid_id'] = $grid_id;      
                $this->Sitefunction->updateData("assets_manage_resources_grid","grid_id",$grid_id,$_dataArray);
                $this->resource->addImages($this->input->post());
                $this->session->set_flashdata('success', 'Resource Grid Updated Successfully.'); 
                redirect('admin/dashboard/grid/resource','refresh');   
            }
            else
            {
                $_dataArray['created_at'] = CURRENT_DATETIME;
                $grid_id = $this->Sitefunction->insertData("assets_manage_resources_grid",$_dataArray);
                if($grid_id > 0){
                    $_POST['grid_id'] = $grid_id;
                    $this->resource->addImages($this->input->post());
                }
                $this->session->set_flashdata('success', 'Resource Grid Added Successfully.'); 
            }
        }
        redirect($url,'refresh');
    }
    public function gridDelete($id)
    {
        if($id !=''){
            $_dataArray = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("assets_manage_resources_grid","grid_id",$id,$_dataArray);
            $this->session->set_flashdata('success', 'Resource Grid Deleted Successfully.'); 
            redirect('admin/dashboard/grid/resource','refresh');
        }
    }
    public function gridImages($id = 0){
        $this->Sitefunction->checkIsUserLogin();
        $this->data['grid'] = $this->Sitefunction->getIdWiseData('assets_manage_resources_grid','grid_id',$id);
        $this->data['images'] = $this->resource->getImages($id);
        $this->load->view('settings/infra/infraSettings/resource/resource_grid_images_list',$this->data);
    }
    public function imageDelete($id)
    {
        if($id !=''){
            $_dataArray = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("assets_manage_resources_grid_images","img_id",$id,$_dataArray);
            $this->session->set_flashdata('success', 'Image Deleted Successfully.'); 
            redirect($_SERVER['HTTP_REFERER'],'refresh');  
        }
    }
    public function deletedMultipleAjax(){
        $content = array();
        $content['status'] = 404;
        $check = $this->resource->deleteMultiple($this->input->post('ids'), 'assets_manage_resources_grid_images', 'img_id',FALSE);
        if ($check['status'] == 200) {
            $content = $check;
        }
        echo json_encode($content);
        exit();
    }
}

?>