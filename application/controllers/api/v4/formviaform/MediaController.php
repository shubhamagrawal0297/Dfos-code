<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');
require APPPATH . '/libraries/REST_Controller.php';
//error_reporting(E_ALL);
//ini_set('display_errors',1);

class MediaController extends REST_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('authorizationcheck');
    }

    public function removeImageBackup_post()
    {
        // Set response headers
        header('Content-Type: application/json');
        header("Access-Control-Allow-Origin: *");

        // Get the image name from POST request
        $image_name = $this->input->post('image_path');

        if (!$image_name) {
            // If image name is not provided
            $response = [
                'status' => 'error',
                'message' => 'Image path is required.'
            ];
            echo json_encode($response);
            return;
        }

        // Full path of the image
        //$image_path = MAIN_UPLOAD_PATH.$image_name; 
        $image_path = $image_name;

        // Check if the image exists in the directory
        if (file_exists($image_path)) {
            // Try to delete the file
            if (unlink($image_path)) {
                // Success response
                $response = [
                    'status' => 'true',
                    'message' => 'Image Deleted Successfully.'
                ];
                http_response_code(200);
            } else {
                // Error response if unable to delete the file
                $response = [
                    'status' => 'false',
                    'message' => 'Unable to remove the image.'
                ];
                http_response_code(500);
            }
        } else {
            // If the file does not exist
            $response = [
                'status' => 'false',
                'message' => 'Image not found.'
            ];
            http_response_code(404);
        }

        // Send the response as JSON
        echo json_encode($response);
    }

    public function removeImage_post()
    {
        //@gunjan@17092024 - Temporary api response... Till New Audit Submission not done
        $response = [
            'status' => 'success',
            'message' => 'Image Deleted Successfully.'
        ];
        $this->response($response, 200);
        die;
        //@end
        
        try {
            // Get the image name from POST request
            $image_name = $this->input->post('file_path');
            $column_type = $this->input->post('column_type');
            $answer_id = $this->input->post('answer_id');
            $user_id = $this->input->get("user_id");

            $this->Authorization = $this->AuditDashModel->getUserAuthToken($user_id);

            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken) :
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;

            if (!$image_name) {
                // If image name is not provided
                $response = [
                    'status' => 'error',
                    'message' => 'Image path is required.'
                ];
                $this->response($response, 400);
            }

            if ($answer_id != '') {
                if ($column_type == 1) {
                    $columnName = 'answer_attachment';
                }
                elseif ($column_type == 2) {
                    $columnName = 'answer';
                } else {
                    $columnName = 'answer_image';
                }

                $data = $this->Sitefunction->fetchData("form_via_form_main_audit_answers", array("fvf_main_ans_id" => $answer_id))[0] ?? "";
                $original_value = $data->$columnName;
                $file_name = basename($image_name); //get image name from url

                // Convert the comma-separated list into an array
                $files = $original_value ? explode(',', $original_value) : [];

                // Remove empty entries caused by extra commas
                $files = array_filter($files);

                // Search for the file name and remove it
                if (in_array($file_name, $files)) {
                    //echo "File name found: " . $file_name;

                    // Remove the file name from the array
                    $files = array_diff($files, [$file_name]);

                    // Rejoin the remaining files into a comma-separated string
                    $updated_value = implode(',', $files);

                    // update the value back in the database
                    $updateData = array($columnName => $updated_value);
                    $this->Sitefunction->updateData("form_via_form_main_audit_answers", "fvf_main_ans_id", $answer_id, $updateData);

                    $auditIdQueue = $this->Sitefunction->getAuditId($answer_id);
                    if($auditIdQueue)
                    {
                        //@mitesh@16122025#ProcessQueueForFvfCombined
                        $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/controllers/api/v4/formviaform/MediaController.php > removeImage_post');
                        //end@mitesh@16122025#ProcessQueueForFvfCombined
                    }
                }
            }

            // Full path of the image
            // Remove the base URL from the image name
            $image_path = str_replace(base_url(), '', $image_name);
            //$image_path = $image_name;

            // Check if the image exists in the directory
            if (file_exists($image_path)) {
                // Try to delete the file
                if (unlink($image_path)) {
                    // Success response
                    $response = [
                        'status' => 'success',
                        'message' => 'Image Deleted Successfully.'
                    ];
                    $this->response($response, 200);
                } else {
                    // Error response if unable to delete the file
                    $response = [
                        'status' => 'error',
                        'message' => 'Unable to remove the image.'
                    ];
                    $this->response($response, 500);
                }
            } else {
                // If the file does not exist
                $response = [
                    'status' => 'error',
                    'message' => 'Image not found.'
                ];
                $this->response($response, 404);
            }
        } catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }
}
