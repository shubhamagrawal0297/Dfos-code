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

    // Test method to check if controller is accessible
    public function test_get()
    {
        error_log("=== test_get Method Called ===");
        $this->response([
            'status' => 'success',
            'message' => 'Controller is working!',
            'timestamp' => time()
        ], 200);
    }
    
    public function execute_get($filename)
    {
        // Log the received filename for debugging
        log_message('info', 'Get Proceeding with filename: ' . $filename);
        $this->_execute_api($filename, 'GET');
    }
    
    public function execute_post($filename)
    {
        $this->_execute_api($filename, 'POST');
    }
    
    public function execute_put($filename)
    {
        $this->_execute_api($filename, 'PUT');
    }
    
    public function execute_delete($filename)
    {
        $this->_execute_api($filename, 'DELETE');
    }
    
    private function _execute_api($filename, $method)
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
            
            $filePath = FCPATH . "uploads/apis/{$filename}.php";
            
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
            $apiInstance->index();
            
        } catch (Exception $e) {
            $this->response([
                'status' => 'error',
                'message' => 'API execution failed: ' . $e->getMessage()
            ], 500);
        }
    }
}