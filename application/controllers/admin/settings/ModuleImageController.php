<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class ModuleImageController extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->model('ImageUpload');
        $this->data = array();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
    }

    public function addModuleImage()
    {
        // $module_list = $this->Sitefunction->fetchData("modules",array('company_id' => $this->company_id, 'deleted_at' => '0000-00-00 00:00:00'),"module_id,module_name,module_status,module_type");
        // echo '<pre>';print_r($module_list);exit;
        $this->load->view('settings/module_images/module_image');
    }

    // @maulik@01012025 - ## new changes add images into selected company's folder
    public function storeModuleImage()
    {
        $companyId = $this->input->post("company_id");
        if (isset($_FILES['module_images']) && is_array($_FILES['module_images']['tmp_name'])) {
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . $companyId . "/module_logos/";
            
            // Ensure the directory exists, create it if not
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0777, true);
            }
            // echo '<pre>';print_r($upload_path);exit;
            foreach ($_FILES["module_images"]['tmp_name'] as $index => $tmp_name) {
                if ($_FILES["module_images"]['error'][$index] == UPLOAD_ERR_OK) {
                    // Call the file_upload function for each file
                    $_FILES['module_image']['name'] = $_FILES['module_images']['name'][$index];
                    $_FILES['module_image']['type'] = $_FILES['module_images']['type'][$index];
                    $_FILES['module_image']['tmp_name'] = $_FILES['module_images']['tmp_name'][$index];
                    $_FILES['module_image']['error'] = $_FILES['module_images']['error'][$index];
                    $_FILES['module_image']['size'] = $_FILES['module_images']['size'][$index];

                    $file_path = $this->ImageUpload->file_upload($upload_path, 'module_image', null);
                    if($file_path){
                        $this->session->set_flashdata('success', "Uploaded Successfully");
                    } else {
                        $this->session->set_flashdata('error', "Upload Failed");
                    }
                    
                }
            }
            redirect($_SERVER['HTTP_REFERER']);
        } else {
            // If no files are uploaded, set an error message
            $this->session->set_flashdata('error', "No files selected for upload.");
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    // old code backup
    public function storeModuleImageOLD()
    {
        // echo '<pre>';print_r($_FILES);exit;
        if (isset($_FILES['module_images']) && is_array($_FILES['module_images']['tmp_name'])) {
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . "module_logos/";

            foreach ($_FILES["module_images"]['tmp_name'] as $index => $tmp_name) {
                if ($_FILES["module_images"]['error'][$index] == UPLOAD_ERR_OK) {
                    // Call the file_upload function for each file
                    $_FILES['module_image']['name'] = $_FILES['module_images']['name'][$index];
                    $_FILES['module_image']['type'] = $_FILES['module_images']['type'][$index];
                    $_FILES['module_image']['tmp_name'] = $_FILES['module_images']['tmp_name'][$index];
                    $_FILES['module_image']['error'] = $_FILES['module_images']['error'][$index];
                    $_FILES['module_image']['size'] = $_FILES['module_images']['size'][$index];

                    $file_path = $this->ImageUpload->file_upload($upload_path, 'module_image', null);
                    if($file_path){
                        $this->session->set_flashdata('success', "Uploaded Successfully");
                    } else {
                        $this->session->set_flashdata('error', "Upload Failed");
                    }
                    
                }
            }
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function deleteModuleLogo()
    {
        $filename = $this->input->post('filename');
        $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . "module_logos/";
        $file_path = $upload_path . $filename;

        // Set JSON header
        header('Content-Type: application/json');

        if (file_exists($file_path)) {
            if (unlink($file_path)) {
                echo json_encode(['success' => true, 'message' => 'Deleted Successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete the image.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'File does not exist.']);
        }
    }
}