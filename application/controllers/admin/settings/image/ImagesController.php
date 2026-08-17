<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class ImagesController extends CI_Controller {

    protected $table_users = 'users';

    public function __construct()
    {
        parent::__construct();
        $this->data = array();
        $this->load->model('ImagesModel','image_model');
        $this->load->model("AuditDashModel");
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
    }
    public function imageList()
    {
        $this->Sitefunction->checkIsUserLogin();
        $this->data['grid'] = $this->image_model->gridUserWise($this->user_id);
        $this->data['images_list'] = $this->image_model->getImagesUserWise($this->user_id);
        $this->load->view('settings/images/dashboard_images_list',$this->data);
    }
    public function gridImages($id = 0){
        $this->Sitefunction->checkIsUserLogin();
        $this->data['grid'] = $this->Sitefunction->getIdWiseData('assets_manage_dashboard_grid','grid_id',$id);
        $PLANT_ID = (!empty($this->data['grid']) ? $this->data['grid']->plant_id : 0);
        if($this->user_role == 2){
            $this->load->model("DepartmentModel");
            $this->data['department_list'] = $this->DepartmentModel->departmentListPlantWise($PLANT_ID);
        }
        $_plant_id = (!empty($this->data['grid']->plant_id) ? $this->data['grid']->plant_id : 0);
        $this->data['images'] = $this->image_model->getImages($_plant_id);
        $this->load->view('settings/images/dashboard_images_view',$this->data);
    }
    public function imageAdd(){
        $this->Sitefunction->checkIsUserLogin();
        $url = $_SERVER['HTTP_REFERER'];
        $this->form_validation->set_rules('grid_id', 'Grid', 'required');
        if (empty($_FILES['images']['name'][0])) {
            $this->form_validation->set_rules('images', 'Images', 'required');
        }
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
            $_POST['user_id'] = $this->session->userdata("is_user_logged_in")['USER_ID'];
            $grid_id = $this->input->post('grid_id');
            $grid_data = $this->Sitefunction->getIdWiseData('assets_manage_dashboard_grid','grid_id',$grid_id);
            $_POST['site_id'] = (!empty($grid_data->site_id) ? $grid_data->site_id : 0);
            $_POST['plant_id'] = (!empty($grid_data->plant_id) ? $grid_data->plant_id : 0);
            $status = $this->image_model->addImages($this->input->post());

            if(!empty($status) && $status['status'] == 200){
                $this->session->set_flashdata('success', 'Image Inserted Successfully.');
            }else{
                $this->session->set_flashdata('error', 'Something went wrong. Please try again!');
            }
        }
        redirect($url);
    }
    public function gridSetting(){
        $this->Sitefunction->checkIsUserLogin();
        $this->data['grid'] = $this->image_model->dashboard_grid($this->PLANT_ID);
        if (count($this->data['grid']) === 0) {
            $this->data['grid'] = $this->image_model->get_column('assets_manage_dashboard_grid');
        }
        $this->data['grid_list'] = $this->image_model->gridUserWise($this->user_id);
        $this->load->view('settings/images/dashboard_grid_list',$this->data);
    }
    public function gridAdd(){
        $this->Sitefunction->checkIsUserLogin();
        $url = $_SERVER['HTTP_REFERER'];
        $this->form_validation->set_rules('name', 'Grid Name', 'required');
        $this->form_validation->set_rules('site_id', 'Site', 'required');
        $this->form_validation->set_rules('plant_id', 'Plant', 'required');
        $this->form_validation->set_rules('num_rows', 'Rows', 'required');
        $this->form_validation->set_rules('num_cols', 'Columns', 'required');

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
            $_POST['user_id'] = $this->user_id;
            $post = $this->input->post();
            $grid_id = (!empty($post['grid_id']) && $post['grid_id'] > 0 ? $post['grid_id'] : 0);

            $_dataArray = array(
                'user_id' => $this->user_id,
                'site_id' => $post['site_id'],
                'plant_id' => $post['plant_id'],
                'name' => $post['name'],
                'num_rows' => $post['num_rows'],
                'num_cols' => $post['num_cols'],
                'updated_at' => CURRENT_DATETIME
            );
            if(isset($grid_id) && $grid_id > 0)
            {                     
                $this->Sitefunction->updateData("assets_manage_dashboard_grid","grid_id",$grid_id,$_dataArray);
                $this->image_model->addImages($this->input->post());
                $this->session->set_flashdata('success', 'Grid Setting Updated Successfully.'); 
                redirect('admin/dashboard/grid/setting','refresh');
            }
            else
            {
                $_dataArray['created_at'] = CURRENT_DATETIME;
                $this->Sitefunction->insertData("assets_manage_dashboard_grid",$_dataArray);
                $this->image_model->addImages($this->input->post());
                $this->session->set_flashdata('success', 'Grid Setting Created Successfully.'); 
            }
        }
        redirect($url,'refresh');
    }

    public function imageDelete($id)
    {
        if($id !=''){
            $_dataArray = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("assets_manage_dashboard_images","image_id",$id,$_dataArray);
            $this->session->set_flashdata('success', 'Image Deleted Successfully.'); 
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
    public function GridListAjax()
    {
        $this->Sitefunction->checkIsUserLogin();
        $grid_data = $this->image_model->checkGridExiest($this->input->get());
        if(!empty($grid_data)){
            echo json_encode($grid_data);
        }else{
            echo json_encode("");
        }
    }
    public function imagesDepartmentAjax(){
        $content['status'] = 404;
        $this->Sitefunction->checkIsUserLogin();
        
        $dept_id = $this->input->post('dept_id');
        $img_id = $this->input->post('img_id');
        $_dataArray = array('department_id' => $dept_id);
        $check =  $this->Sitefunction->updateData("assets_manage_dashboard_images","image_id",$img_id,$_dataArray);
        if($check){
            $content['status'] = 200;
        }
        echo json_encode($content);
    }
    public function deletedMultipleAjax(){
        $content = array();
        $content['status'] = 404;
        $check = $this->image_model->deleteMultiple($this->input->post('ids'), 'assets_manage_dashboard_images', 'image_id',FALSE);
        if ($check['status'] == 200) {
            $content = $check;
        }
        echo json_encode($content);
        exit();
    }
    public function gridDelete($id)
    {
        if($id !=''){
            $_dataArray = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("assets_manage_dashboard_grid","grid_id",$id,$_dataArray);
            $this->session->set_flashdata('success', 'Grid Deleted Successfully.'); 
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
    public function plantListAjax()
    {
        $this->Sitefunction->checkIsUserLogin();
        $site_id = $this->input->get("site_id");
        $grid_id = $this->input->get("grid_id");
        $plant_list = $this->image_model->getPlantList($site_id);
        if(!empty($plant_list)){
            foreach ($plant_list as $key => $row) {
                $checkPlant = $this->image_model->checkPlantExiets($site_id,$row->plant_id);
                if(!empty($checkPlant) && $checkPlant->grid_id != $grid_id){
                    unset($plant_list[$key]);
                }
            }
        }

        echo json_encode($plant_list);
    }
    public function gridEdit(){
        $this->Sitefunction->checkIsUserLogin();
        
        $grid_id = $this->input->get('grid_id');
        $this->data['grid'] = $this->image_model->gridIdWise($grid_id);
        $this->data['grid_list'] = $this->image_model->gridUserWise($this->user_id);
        $this->load->view('settings/images/dashboard_grid_list',$this->data);
    }

}

?>