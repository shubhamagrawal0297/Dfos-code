<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Load REST_Controller if you're using it
require_once APPPATH . '/libraries/REST_Controller.php';

class DynamicDataApiController extends REST_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Sitefunction');
    }

    public function dataApi_get($filename)
    {
        $user_token = $this->input->get("token");
        $user_id    = $this->input->get("user_id");
        // Log the received filename for debugging
        //log_message('info', 'Get Proceeding with filename: ' . $filename);

        $this->_execute_api($filename, 'GET', $user_token, $user_id);
    }
    
    public function drillDown_post($filename)
    {
        $user_token = $this->input->post("token") ?? $this->input->get("token");
        $user_id    = $this->input->post("user_id") ?? $this->input->get("user_id");
        $this->_execute_api($filename, 'POST', $user_token, $user_id);
    }

    public function validation_post($filename)
    {
        $user_token = $this->input->post("token") ?? $this->input->get("token");
        $user_id    = $this->input->post("user_id") ?? $this->input->get("user_id");
        $this->_execute_api($filename, 'POST', $user_token, $user_id);
    }
    
    public function execute_put($filename)
    {
        $this->_execute_api($filename, 'PUT');
    }
    
    public function execute_delete($filename)
    {
        $this->_execute_api($filename, 'DELETE');
    }
    
    private function _execute_api($filename, $method, $user_token='', $user_id='')
    {
        try {
            // Validate request method matches what the API expects
            if ($_SERVER['REQUEST_METHOD'] !== $method) {
                $this->response([
                    'status' => 'error',
                    'message' => 'Method not allowed'
                ], 405);
                return;
            }
            
            $filename = basename(str_replace('\\', '/', (string) $filename));
            if (preg_match('/^[A-Za-z0-9_]+$/', $filename) !== 1) {
                $this->response([
                    'status' => 'error',
                    'message' => 'API not found'
                ], 404);
                return;
            }

            $filePath = FCPATH . 'uploads/apis/' . $filename . '.php';
            
            if (!file_exists($filePath)) {
                $this->response([
                    'status' => 'error',
                    'message' => 'API not found'
                ], 404);
                return;
            }
            
            // Include the external file
            require_once $filePath;
            
            // The class name should match the filename
            $className = $filename;
            if (!class_exists($className)) {
                $this->response([
                    'status' => 'error',
                    'message' => 'API class not found'
                ], 500);
                return;
            }
            
            // Create instance and call method
            $apiInstance = new $className();
            
            // Pass CI instance to the external class if needed
            if (property_exists($apiInstance, 'ci')) {
                $apiInstance->ci =& get_instance();
            }

            // Use setter method instead of direct property access
            // if (method_exists($apiInstance, 'setCiInstance')) {
            //     $apiInstance->setCiInstance(get_instance());
            // }
            
            // Call the index method
            $apiInstance->index($user_token, $user_id);
            
        } catch (Exception $e) {
            $this->response([
                'status' => 'error',
                'message' => 'API execution failed: ' . $e->getMessage()
            ], 500);
        }
    }
}