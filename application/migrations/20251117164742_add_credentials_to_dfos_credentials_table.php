<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_credentials_to_dfos_credentials_table extends CI_Migration {

    public function up() {
        // Define all data
        $all_data = array(
            array(
                'slug' => 'airflow_qa_url',
                'value' => 'https://airflow.dfos.co:8080',
                'cred_type' => 'airflow',
                'created_at' => CURRENT_DATETIME
            ),
            array(
                'slug' => 'airflow_prod_url',
                'value' => 'https://airflowprod.dfos.co:8080',
                'cred_type' => 'airflow',
                'created_at' => CURRENT_DATETIME
            ),
        );
        
        // Extract slugs to check
        $slugs_to_check = array_column($all_data, 'slug');
        
        // Check which slugs already exist
        $this->db->select('slug');
        $this->db->from('dfos_credentials');
        $this->db->where_in('slug', $slugs_to_check);
        $existing_slugs = array_column($this->db->get()->result_array(), 'slug');
        
        // Filter out existing slugs
        $data_to_insert = array_filter($all_data, function($item) use ($existing_slugs) {
            return !in_array($item['slug'], $existing_slugs);
        });
        
        // Insert only new records
        if (!empty($data_to_insert)) {
            $this->db->insert_batch('dfos_credentials', $data_to_insert);
        }
        
    }

    public function down() {
        // Add your rollback logic here
    }
}
