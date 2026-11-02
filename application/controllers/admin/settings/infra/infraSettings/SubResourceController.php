<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class SubResourceController extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('SubResourceModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
    }

    public function subresourceList($resource_id)
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed
        
        $subresource_id = $this->input->get("id");
        if ($subresource_id != '') {
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("subresources", "subresource_id", $subresource_id);
            $data['subresource_id'] = $subresource_id;
            // echo '<pre>';print_r($data); echo '</pre>';exit;
        }
        $data['resource_id'] = $resource_id;
        $data['subresource_list'] = $this->SubResourceModel->getSubResourceList($resource_id);
        // echo '<pre>';print_r($data['subresource_list']); echo '</pre>';exit;
        $data['location_id'] = $resource_id;
        $data['active_twin'] = 'machine';
        $data['active_info'] = 'resource';
        $this->load->view('settings/infra/infraSettings/resource/subresource/subresource_list', $data);
    }

    public function subresourceStore()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol
        
        $subresource_name = $this->input->post("subresource_name");
        $resource_id = $this->input->post("resource_id");
        $id = $this->input->post("id");
        $url = $_SERVER['HTTP_REFERER'];

        if (!$subresource_name || !$resource_id) {
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($url);
            die();
        }

        $insert_data = array(
            "subresource_name" => $subresource_name,
            "resource_id" => $resource_id,
        );

        $id = $id != '' ? $id : null;
        $array_arg_check = array(
            "table" => "subresources",
            "fieldname" => "subresource_name",
            "id" => $subresource_name,
            "fieldname2" => "resource_id",
            "id2" => $resource_id,
            "fieldnotequal" => "subresource_id",
            "fieldnotid" => $id
        );
        $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);
        if ($already != '') {
            $msg = "Name";
            $this->session->set_flashdata('error', $msg . ' is already exists.');
            redirect($url);
            die();
        }

        $isImageValid = true;

        // Check if the uploaded file is an image
        if (isset($_FILES['subresource_image']) && $_FILES['subresource_image']['name']) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            $fileType = $_FILES['subresource_image']['type'];

            if (!in_array($fileType, $allowedTypes)) {
                $this->session->set_flashdata('error', 'Only image files are allowed!');
                redirect($url);
                die();
            }
        }

        if ($id != '' && $id != null) {
            ini_set("display_errors", 1);
            $insert_data['updated_at'] = CURRENT_DATETIME;
            $inserted_id = $id;

            if ($isImageValid && isset($_FILES['subresource_image']) && $_FILES['subresource_image']['name']) {
                $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id . '/subresource-photo/';
                $argFile = (object)array("fileName" => 'subresource_image', "upload_path" => $upload_path);
                $audit_temp_image = $this->ImageUpload->imageUploadNew($argFile);

                if ($audit_temp_image) {
                    $new_image_name = $inserted_id . '.' . pathinfo($audit_temp_image, PATHINFO_EXTENSION);
                    $new_image_path = $upload_path . $new_image_name;

                    if (rename($upload_path . $audit_temp_image, $new_image_path)) {
                        $insert_data['subresource_image'] = 'uploads/' . $this->company_id . '/subresource-photo/' . $new_image_name;
                    }
                }
            }

            $unit_inserted_id = $this->Sitefunction->updateData("subresources", "subresource_id", $id, $insert_data);
            $this->session->set_flashdata('success', 'Updated Successfully.');
            $url = "admin/subresource/list/" . $resource_id;
        } else {
            ini_set("display_errors", 1);
            $insert_data['created_at'] = CURRENT_DATETIME;
            $inserted_id = $this->Sitefunction->insertData("subresources", $insert_data);

            if ($isImageValid && isset($_FILES['subresource_image']) && $_FILES['subresource_image']['name']) {
                $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id . '/subresource-photo/';
                $argFile = (object)array("fileName" => 'subresource_image', "upload_path" => $upload_path);
                $audit_temp_image = $this->ImageUpload->imageUploadNew($argFile);

                if ($audit_temp_image) {
                    $new_image_name = $inserted_id . '.' . pathinfo($audit_temp_image, PATHINFO_EXTENSION);
                    $new_image_path = $upload_path . $new_image_name;

                    if (rename($upload_path . $audit_temp_image, $new_image_path)) {
                        $insert_data['subresource_image'] = 'uploads/' . $this->company_id . '/subresource-photo/' . $new_image_name;
                    }

                    $this->Sitefunction->updateData("subresources", "subresource_id", $inserted_id, $insert_data);
                }
            }

            $this->session->set_flashdata('success', 'Inserted Successfully.');
        }

        redirect($url);
    }
    // public function subresourceStore()
    // {
    //     $subresource_name = $this->input->post("subresource_name");
    //     $resource_id = $this->input->post("resource_id");
    //     $id = $this->input->post("id");
    //     $url = $_SERVER['HTTP_REFERER'];

    //     if (!$subresource_name || !$resource_id) {
    //         $this->session->set_flashdata('error', 'please complete all fields.');
    //         $url = $_SERVER['HTTP_REFERER'];
    //         redirect($url);
    //         die();
    //     }

    //     $insert_data = array(
    //         "subresource_name" => $subresource_name,
    //         "resource_id" => $resource_id,
    //     );

    //     $id = $id != '' ? $id : null;
    //     $array_arg_check = array("table" => "subresources", "fieldname" => "subresource_name", "id" => $subresource_name, "fieldname2" => "resource_id", "id2" => $resource_id, "fieldnotequal" => "subresource_id", "fieldnotid" => $id);
    //     $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);
    //     if ($already != '') {
    //         $msg = "Name";
    //         $this->session->set_flashdata('error', $msg . ' is already exits.');
    //         redirect($url);
    //         die();
    //     }

    //     // echo '<pre>';print_r($_REQUEST); echo '</pre>';exit;        
    //     if ($id != '' && $id != null) {
    //         ini_set("display_errors", 1);
    //         $insert_data['updated_at'] = CURRENT_DATETIME;
    //         $inserted_id = $id;
    //         // @Maulik @07-05-2024 add subresource image
    //         if (isset($_FILES['subresource_image']) && $_FILES['subresource_image']) {
    //             // echo '<pre>';print_r($inserted_id); echo '</pre>';exit;
    //             $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id . '/subresource-photo/';
    //             $argFile = (object)array("fileName" => 'subresource_image', "upload_path" => $upload_path); //is_date=>1
    //             $audit_temp_image = $this->ImageUpload->imageUploadNew($argFile);
    //             // echo '<pre>';
    //             // print_r($audit_temp_image);
    //             // echo '</pre>';
    //             // exit;
    //             if ($audit_temp_image) {
    //                 // Rename the uploaded image to the subresource ID
    //                 $new_image_name = $inserted_id . '.' . pathinfo($audit_temp_image, PATHINFO_EXTENSION);
    //                 $new_image_path = $upload_path . $new_image_name;

    //                 if (rename($upload_path . $audit_temp_image, $new_image_path)) {
    //                     $insert_data['subresource_image'] = 'uploads/' . $this->company_id . '/subresource-photo/' . $new_image_name;
    //                 }
    //             }
    //         }
    //         $unit_inserted_id = $this->Sitefunction->updateData("subresources", "subresource_id", $id, $insert_data);
    //         $this->session->set_flashdata('success', 'Updated Successfully.');
    //         $url = "admin/subresource/list/" . $resource_id;
    //     } else {
    //         ini_set("display_errors", 1);
    //         $insert_data['created_at'] = CURRENT_DATETIME;
    //         $inserted_id = $this->Sitefunction->insertData("subresources", $insert_data);
    //         // @Maulik @07-05-2024 add subresource image
    //         if (isset($_FILES['subresource_image']) && $_FILES['subresource_image']) {
    //             $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id . '/subresource-photo/';
    //             $argFile = (object)array("fileName" => 'subresource_image', "upload_path" => $upload_path); //is_date=>1
    //             $audit_temp_image = $this->ImageUpload->imageUploadNew($argFile);
    //             if ($audit_temp_image) {
    //                 // Rename the uploaded image to the subresource ID
    //                 $new_image_name = $inserted_id . '.' . pathinfo($audit_temp_image, PATHINFO_EXTENSION);
    //                 $new_image_path = $upload_path . $new_image_name;

    //                 if (rename($upload_path . $audit_temp_image, $new_image_path)) {
    //                     $insert_data['subresource_image'] = 'uploads/' . $this->company_id . '/subresource-photo/' . $new_image_name;
    //                 }
    //                 $this->Sitefunction->updateData("subresources", "subresource_id", $inserted_id, $insert_data);
    //             }
    //         }
    //         $this->session->set_flashdata('success', 'Inserted Successfully.');
    //     }
    //     redirect($url);
    // }

    public function subresourceDelete($id)
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        if ($id != '') {
            $deleteUp = array("deleted_at" => CURRENT_DATETIME);
            $this->Sitefunction->updateData("subresources", "subresource_id", $id, $deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
    public function resourcesListAjax()
    {
        $this->Sitefunction->checkIsUserLogin();
        $resource_id = $this->input->get("resource_id");
        $resources_list =  $this->SubResourceModel->getSubResourceList($resource_id);
        echo json_encode($resources_list);
    }

    public function subresourceCSVStore()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        $resource_id = $this->input->post("resource_id");

        $url = $_SERVER['HTTP_REFERER'];
        if ($_FILES['subresource_csv_file']['size'] == 0 || !$resource_id) {
            $this->session->set_flashdata('error_csv', 'Please fill all field.');
            redirect($_SERVER['HTTP_REFERER']);
            die();
        }

        $ext = pathinfo($_FILES['subresource_csv_file']['name'], PATHINFO_EXTENSION);
        if ($ext != 'csv') {
            $this->session->set_flashdata('error_csv', 'Please upload file in csv format.');
            redirect($_SERVER['HTTP_REFERER']);
            die();
        }

        $file = $_FILES['subresource_csv_file']['tmp_name'];
        $handle = fopen($file, "r");
        $w = 0;
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            if ($w > 0) {
                $subresource_name = addslashes($data[0]);
                //@kiran@04042024 - Remove � character from subresource name
                if (function_exists('mb_convert_encoding')) {
                    $subresource_name = @mb_convert_encoding($subresource_name, 'UTF-8', 'UTF-8');
                }
                if ($subresource_name) {
                    $sub_arg_check = array("resource_id" => $resource_id, "subresource_name" => $subresource_name, "deleted_at" => "0000-00-00 00:00:00");
                    $already_exits = $this->Sitefunction->fetchData("subresources", $sub_arg_check, "subresource_name,subresource_id")[0] ?? "";
                    if (!$already_exits) {
                        $subresourceInsert = array('resource_id' => $resource_id, 'subresource_name' => $subresource_name, 'created_at' => CURRENT_DATETIME);
                        $data_insert_loc_id = $this->Sitefunction->insertData("subresources", $subresourceInsert);
                    }
                }
            }
            $w++;
        }

        fclose($handle);
        $this->session->set_flashdata('success_csv', 'Sub Resource inserted successfully.');
        if (!isset($data_insert_loc_id)) {
            $this->session->set_flashdata('error_csv', 'Insert Error.');
        }
        redirect($_SERVER['HTTP_REFERER']);
    }
}
