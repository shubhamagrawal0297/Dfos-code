<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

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
        $this->UrlAccessModel->allowAccessForSuperAdmin([1]);//@mitesh@07082025
        // @maulik@08012024 - ## pass company id
        $company_id = $this->input->get("company_id");
        $data['company_id'] = $company_id;
        // $module_list = $this->Sitefunction->fetchData("modules",array('company_id' => $this->company_id, 'deleted_at' => '0000-00-00 00:00:00'),"module_id,module_name,module_status,module_type");
        // echo '<pre>';print_r($module_list);exit;
        $this->load->view('settings/module_images/module_image', $data);
    }

    // @maulik@01012025 - ## new changes add images into selected company's folder
    public function storeModuleImage()
    {
        $this->UrlAccessModel->allowAccessForSuperAdmin([1]);//@mitesh@07082025
        $companyId = $this->input->post("company_id");
        if (isset($_FILES['module_images']) && is_array($_FILES['module_images']['tmp_name'])) {
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . $companyId . "/module_logos/";
            
            // Ensure the directory exists, create it if not
            if (!is_dir($upload_path)) {
                mkdir($upload_path, DIR_WRITE_MODE, true);
                $this->createIndexHtml($upload_path);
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

    // @maulik@01012025 - ## function for creating new directory if not present
    function createIndexHtml($path)
    {
        $directories = explode('/', $path);
        $fixpath = IMAGES_UPLOAD_DISPLAY_PATH; // Adjust the base path as per your requirement
        foreach ($directories as $directory) {
            $fixpath .= $directory . '/';
            $indexPath = $fixpath . 'index.html';
            if (!file_exists($indexPath)) {
                $indexContent = '<!DOCTYPE html><html><head><title>403 Forbidden</title></head><body><p>Directory access is forbidden.</p></body></html>';
                write_file($indexPath, $indexContent);
            }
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
        $filename = $this->uploadPathSegment($this->input->post('filename'));
        $company_id = $this->uploadPathSegment($this->input->post('company_id'));

        $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . $company_id . "/module_logos/";
        $file_path = $upload_path . $filename;
        // echo '<pre>';print_r($file_path);exit;
        // Set JSON header
        header('Content-Type: application/json');

        if ($filename === '' || $company_id === '') {
            echo json_encode(['success' => false, 'message' => 'File does not exist.']);
            return;
        }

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

    public function fetchImages()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $company_id = isset($_POST['company_id']) ? $_POST['company_id'] : $this->input->get("company_id");
            $company_id = basename($this->uploadPathSegment($company_id));
            $company_data = $this->Sitefunction->fetchData("companies", array('company_id' => $company_id, 'deleted_at' => '0000-00-00 00:00:00'), "company_id,company_name")[0] ?? '';
            $base_upload_path = IMAGES_UPLOAD_DISPLAY_PATH . $company_id . '/module_logos/';

            if ($company_id !== '' && is_dir($base_upload_path)) {
                $image_files = glob($base_upload_path . "*.{jpg,jpeg,png,gif}", GLOB_BRACE);

                if (!empty($image_files)) {
                    usort($image_files, function ($a, $b) {
                        return filemtime($b) - filemtime($a);
                    });

                    $id = 1;
                    foreach ($image_files as $image) {
                        $filename = basename($image);
                        $file_url = base_url() . "/" . $image;

                        $safeId = htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8');
                        $safeFileUrl = htmlspecialchars((string) $file_url, ENT_QUOTES, 'UTF-8');
                        $safeFilename = htmlspecialchars((string) $filename, ENT_QUOTES, 'UTF-8');
                        $safeCompanyName = htmlspecialchars((string) $company_data->company_name, ENT_QUOTES, 'UTF-8');
                        $safeCompanyId = htmlspecialchars((string) $company_id, ENT_QUOTES, 'UTF-8');

                        echo '<tr>'
                            . '<td>' . $safeId . '</td>'
                            . '<td><img src="' . $safeFileUrl . '" alt="' . $safeFilename . '" style="width:100px; height:auto;"></td>'
                            . '<td>' . $safeFilename . '</td>'
                            . '<td>' . $safeCompanyName . '</td>'
                            . '<td class="text-center">'
                            . '<div class="dropdown">'
                            . '<a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="custom-dropdown">'
                            . '<img src="' . site_url() . 'assets/image_used/Frame 26086365.svg" style="margin-top: 4px">'
                            . '</a>'
                            . '<div class="dropdown-menu dropdown-menu-right">'
                            . '<a class="dropdown-item" href="' . $safeFileUrl . '" target="_blank" rel="noopener noreferrer"><img src="' . site_url() . 'assets/image_used/Metrix.svg" alt="View"> View </a>'
                            . '<a class="dropdown-item delete-image" href="javascript:void(0)" data-filename="' . $safeFilename . '" data-company-id="' . $safeCompanyId . '"><img src="' . site_url() . 'assets/image_used/Delete.svg" alt="Delete"> Delete </a>'
                            . '</div>'
                            . '</div>'
                            . '</td>'
                            . '</tr>';
                        $id++;
                    }
                } else {
                    // Return a valid empty row with a message
                    echo "<tr><td colspan='5' style='text-align:center'>No images found for the selected company.</td></tr>";
                }
            } else {
                // Return a valid empty row with a message
                echo "<tr><td colspan='5' style='text-align:center'>No images available.</td></tr>";
            }
        } else {
            echo "<tr><td colspan='5' style='text-align:center'>Invalid request method.</td></tr>";
        }
    }

    private function uploadPathSegment($value)
    {
        $name = basename(str_replace('\\', '/', (string) $value));
        if ($name === '' || $name === '.' || $name === '..') {
            return '';
        }
        return $name;
    }
}