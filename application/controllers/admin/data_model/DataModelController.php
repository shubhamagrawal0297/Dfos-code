<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class DataModelController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
    }
    // @Nilesh@29092025# data model tag creation 
    public function dataTagsAdd($location_id = 0){
        if ($location_id) {
            $tag_id = $this->input->get('tag_id');
            if($tag_id){
                $this->data['tag_id'] = $tag_id;
                $this->data['edit_data'] = $this->SitefunctionIot->get_data_by_id("data_model_tags","data_tag_id",$tag_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
            }
            $this->data['location_id'] = $location_id;
            $this->data['tag_list'] = $this->SitefunctionIot->get_data_by_id("data_model_tags","location_id",$location_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"));
            $this->data['location_data'] = $this->Sitefunction->getIdWiseData("locations", "location_id", $location_id);
            $this->data['active_twin'] = 'machine';
            $this->load->view('data_model/add_data_model', $this->data);
        }else{
            redirect('/', 'refresh');
        }
    }
    // end

    //@Nilesh@29092025# store data tag id
    public function dataTagStore(){
        // echo "<pre>";print_r($this->input->post());exit;
        $location_id = $this->input->post('location_id');
        $id = $this->input->post('id');
        $data_tag_name = $this->input->post('data_tag_name');
        $data_tag_column = $this->input->post('data_tag_column');
        $data_tag_data_type = $this->input->post('data_tag_data_type');
        $data_tag_length = $this->input->post('data_tag_length');
        if($location_id && !empty($data_tag_name)){
            foreach ($data_tag_name as $key => $value) {
                $insert_array = array(
                    "location_id" => $location_id,
                    "data_tag_name" => $value,
                    "data_tag_column" => $data_tag_column[$key] ?? '',
                    "data_tag_data_type" => $data_tag_data_type[$key] ?? '',
                    "data_tag_length" => $data_tag_length[$key] ?? '',
                    "updated_at" => CURRENT_DATETIME
                );

                if(!empty($id[$key]) && $id[$key] > 0){
                    $this->SitefunctionIot->updateData("data_model_tags", "data_tag_id", $id[$key], $insert_array);
                    $this->session->set_flashdata('success', 'Update Successfully.');
                }else{
                    $insert_array['created_at'] = CURRENT_DATETIME;
                    $this->SitefunctionIot->insertData("data_model_tags", $insert_array);
                    $this->session->set_flashdata('success', 'Inserted Successfully.');
                }
            }
            redirect('admin/data/model/tags/add/'.$location_id,'refresh');
        }else{
            redirect('/', 'refresh');
        }
    }
    // end

    //@Nilesh@29092025# delete data tag id
    public function dataTagDelete($id)
    {
        if ($id != '') {
            $deleteUp = array("deleted_at" => CURRENT_DATETIME);
            $this->SitefunctionIot->updateData("data_model_tags", "data_tag_id", $id, $deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
    // end

}
