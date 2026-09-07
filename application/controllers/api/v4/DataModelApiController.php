<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class DataModelApiController extends REST_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Sitefunction');
        // $this->load->library('authorizationcheck'); 

    }

    public function storeDataModelData_post()
    {
        try {

            // Handle both raw JSON & form POST
            $post = json_decode($this->input->raw_input_stream, true);
            if (empty($post)) {
                $response = [
                    'status' => 'error',
                    'message' => 'Record not found'
                ];
                $this->response($response, 200);
            }

            // Loop through each record and insert
            foreach ($post as $row) {
                // Only insert allowed columns
                $insertData = [
                    'process_order_id' => $row['process_order_id'] ?? null,
                    'material_one'     => $row['material_one'] ?? null,
                    'material_two'     => $row['material_two'] ?? null,
                    'created_at'       => CURRENT_DATETIME
                ];

                $this->db->insert("data_model_8", $insertData);
            }
          
            // Success response
            $response = [
                'status' => 'success',
                'message' => 'Data inserted successfully',
                'inserted_count' => count($post)
            ];
            $this->response($response, 200);

          
        } catch (Exception $e) {
            $error = [
                'status' => 'error',
                'message' => $e->getMessage() //$e->getLine()
            ];
            $this->response($error, 500);
        }
    }
}
