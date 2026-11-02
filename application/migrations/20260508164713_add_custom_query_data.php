<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@mitesh@08052026
class Migration_Add_custom_query_data extends CI_Migration {

    public function up() {
        $data = array(
            'query_string' => "WITH cte1 AS (
                SELECT t1.created_at dt,t1.fvf_main_audit_id 
                FROM form_via_form_main_audit_answers t1 
                WHERE deleted_at = '0000-00-00 00:00:00'
                GROUP BY 2),
                cte2 AS (
                SELECT audit_id aa2
                FROM fvf_combined t1 
                WHERE deleted_at = '0000-00-00 00:00:00'
                GROUP BY 1)
                SELECT cte1.fvf_main_audit_id AS audit_id 
                FROM cte1
                LEFT JOIN cte2 ON fvf_main_audit_id = aa2
                WHERE aa2 IS NULL 
                GROUP BY fvf_main_audit_id
                ORDER BY 1 DESC",
        );

        $exists = $this->db->where('id', 1)
                        ->get('custom_query')
                        ->row();

        if ($exists) {

            // Update
            $data['updated_at'] = date('Y-m-d H:i:s');
            $this->db->where('id', 1);
            $this->db->update('custom_query', $data);

            echo "Custom Query updated successfully\n";

        } else {

            // Insert
            $data['created_at'] = date('Y-m-d H:i:s');
            $this->db->insert('custom_query', $data);
            echo "Custom Query added successfully\n";

        }
        
    }

    public function down() {
        // Add your rollback logic here
    }
}
