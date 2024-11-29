<?php
defined('BASEPATH') OR exit('No direct script access allowed');
 
class ResourceStatusController extends CI_Controller {
 
	public function __construct() {
        
        parent::__construct(); 
        $this->load->database();         
        $this->truncateTable();         
        
        $this->db->select('location_id as resource_id');   
        $this->db->from('locations');
        $this->db->where("(compatibility_status = '1' OR batch_compatible = '1') AND deleted_at = '0000-00-00 00:00:00'");
        $query = $this->db->get();
        $location_ids = $query->result_array();  

        $resource = 'plc_floattable';
        $created_at = date('Y-m-d H:i:s');

        foreach ($location_ids as $location_id) {
            
            $resource_last_active = $this->getResourceLastActive($resource, $location_id['resource_id']);  
             
            $location_name = $this->getLocationName($location_id['resource_id']);
            $data = array(
                'resource_id' => $location_id['resource_id'],
                'resource_name' => $location_name,
                'resource_last_active' => $resource_last_active,
                'created_at' => $created_at    
            );

           
            $this->insertData($data);
        } 
             
         
        echo "Data Inserted";      
    }
 
    public function resourceStatus() {
  
    }     
    
    public function truncateTable() {
     try {
            $this->db->truncate('machine_status_data');
            echo "Table 'machine_status_data' truncated successfully.";
     } catch (Exception $e) {
            log_message('error', 'Error truncating table machine_status_data: ' . $e->getMessage());
            echo "Error truncating table machine_status_data: " . $e->getMessage();
     }
    } 


    public function getResourceLastActive($resource, $location_id) {
        $table_name = $resource . '_' . $location_id;
        $this->db->select('created_at as resource_last_active');
        $this->db->from($table_name);
        $this->db->order_by('id', 'desc');
        $this->db->limit(1);
        $query = $this->db->get();
        $result = $query->row_array();
        return isset($result['resource_last_active']) ? $result['resource_last_active'] : null;
    }

    public function getLocationName($location_id) {
        $this->db->select('location_name as resource_name');
        $this->db->from('locations');
        $this->db->where('location_id', $location_id);
        $query = $this->db->get();
        $result = $query->row_array();
        return isset($result['resource_name']) ? $result['resource_name'] : null;
    }
   
    public function insertData($data) {
        $this->db->insert('machine_status_data', $data);
    }

}
?>

