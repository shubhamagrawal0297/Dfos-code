<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class ProcessFlowController extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('ProcessFlowModel');
        $this->load->model('ModuleModel');
        $this->load->model('ImageUpload');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("/login");die();
        }
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
        $this->PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
    }

    public function processFlowAdd()
    {
        $array_arg = (object) array("company_id"=>$this->company_id);
        $module_list = $this->ModuleModel->getModulesFromCompanyIds($this->company_id);
        $data['module_list'] = $module_list;
        $data['list'] = $this->ProcessFlowModel->listProcessFlow($this->company_id);
        $this->load->view('settings/process_flow/process_flow_add',$data);
    }

    public function processFlowStore()
    {   
        $process_file_type = $this->input->post("process_file_type");
        $module_id = $this->input->post("module_id");
        $process_flow_file = $this->input->post("process_flow_file");
        
        if(!$process_file_type || !$module_id || !$_FILES['process_flow_file']){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        $valid_ext = $this->Sitefunction->uploadFileExtensionValidity($_FILES['process_flow_file']['name'],'all');
        if(!$valid_ext){
            $this->session->set_flashdata('error', 'Please upload a valid file.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        $process_flow_file = $_FILES['process_flow_file'];
        $idname = time();
        $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."process_flow/document/";
        if($process_file_type == "video"){
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."process_flow/video/";
        }
        $process_flow_file_name = $this->ImageUpload->trainingVideoUpload($upload_path,'process_flow_file',$idname);
        
        $insert_array = array(
            "company_id"=>$this->company_id,
            "module_id"=>$module_id,
            "module_group_id"=>0,
            "process_file_type"=>$process_file_type,
            "process_flow_file"=>$process_flow_file_name
        );

        if($id){
            $insert_array['updated_at'] = CURRENT_DATETIME; 
            $data_insert_id = $this->Sitefunction->updateData("module_processflow","process_id",$id,$insert_array);
            $data_insert_id = $id;
            $this->session->set_flashdata('success', 'Updated Successfully.');
            $url = "admin/processflow/add";
        }else{
            $insert_array['created_at'] = CURRENT_DATETIME;
            $data_insert_id = $this->Sitefunction->insertData("module_processflow",$insert_array);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
            $url = "admin/processflow/list";
        }

        redirect($url);
    }

    public function processFlowList()
    {   
        $array_arg = (object) array("company_id"=>$this->company_id);
        $data['list'] = $this->ProcessFlowModel->processFlowListModules($array_arg);
        $this->load->view('settings/process_flow/process_flow_list',$data);
    }
    
    public function processFlowDelete($process_id)
    {
        if($process_id){
            $flowdata = $this->Sitefunction->getIdWiseData("module_processflow","process_id",$process_id);
            if($flowdata){
                $file_type = $flowdata->process_file_type;
                $file_url = IMAGES_UPLOAD_DISPLAY_PATH."process_flow/document/".$flowdata->process_flow_file;
                if($file_type == "video"){
                    $file_url = IMAGES_UPLOAD_DISPLAY_PATH."process_flow/video/".$flowdata->process_flow_file;
                }

                if(file_exists($file_url)){
                    unlink($file_url);
                }

                $this->Sitefunction->deleteData("module_processflow","process_id",$process_id);
                $this->session->set_flashdata('success', 'Deleted Successfully.');
                $url = $_SERVER['HTTP_REFERER'];
                redirect($url);
            }
        }
    }
    
    public function processFlowModuleWise($module_id){
        
        $flowdata = "";
        $res = $this->db->query("SELECT * FROM module_flowdiagram WHERE module_id = $module_id AND plant_id = $this->PLANT_ID ORDER BY flowdiagram_id DESC LIMIT 1");
        if($res->num_rows() > 0){
            $flowdata = $res->row();
        }
        $data['flowdata'] = $flowdata;
        $data['module_id'] = $module_id;
        $this->load->view('settings/process_flow/process_flow_diagram',$data);
    }
    
    public function processFlowDiagramModuleWise($module_id){
        $data['module_id'] = $module_id;
        $this->load->view('settings/process_flow/process_flow_modulewise',$data);
    }

    //Flowdiagram
    public function processFlowDiagramImage(){
        $module_id = $this->input->post("module_id");
        $img = $_POST['imgBase64'];  
        $img = str_replace('data:image/png;base64,', '', $img);  
        $img = str_replace(' ', '+', $img);  
        $data = base64_decode($img);  
        $filename = uniqid() . '.png';
        $file = FLOWDIAGRAM_IMAGE_PATH . $filename;  
        $success = file_put_contents($file, $data);  

        $insert_array['company_id'] = $this->company_id;
        $insert_array['site_id'] = $this->SITE_ID;
        $insert_array['plant_id'] = $this->PLANT_ID;
        $insert_array['module_id'] = $module_id;
        $insert_array['user_id'] = $this->user_id;
        $insert_array['diagram'] = $filename;
        $insert_array['created_at'] = CURRENT_DATETIME;
        $data_insert_id = $this->Sitefunction->insertData("module_flowdiagram",$insert_array);
        $this->session->set_flashdata('success', 'Inserted Successfully.');

        $url = $_SERVER['HTTP_REFERER'];
        redirect($url);
    }
}

?>