<?php
defined('BASEPATH') or exit('No direct script access allowed');

//@mitesh@22092026#OptimizeMissedAuditsQuery
class Migration_Optimize_missed_audits_custom_query extends CI_Migration
{
    const OPTIMIZED_QUERY = "SELECT a.fvf_main_audit_id AS audit_id
FROM form_via_form_main_audits a
WHERE a.deleted_at = '0000-00-00 00:00:00'
AND EXISTS (
    SELECT 1
    FROM form_via_form_main_audit_answers ans
    WHERE ans.fvf_main_audit_id = a.fvf_main_audit_id
      AND ans.deleted_at = '0000-00-00 00:00:00'
)
AND NOT EXISTS (
    SELECT 1
    FROM fvf_combined c
    WHERE c.audit_id = a.fvf_main_audit_id
      AND c.deleted_at = '0000-00-00 00:00:00'
)
ORDER BY a.fvf_main_audit_id DESC";

    const LEGACY_QUERY = "WITH cte1 AS (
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
                ORDER BY 1 DESC";

    public function up()
    {
        $this->saveCustomQuery(self::OPTIMIZED_QUERY);
        echo "Missed audits custom query optimized (query only, no table locks).\n";
    }

    public function down()
    {
        $this->saveCustomQuery(self::LEGACY_QUERY);
        echo "Missed audits custom query restored to previous CTE.\n";
    }

    private function saveCustomQuery($sql)
    {
        $exists = $this->db->where('id', 1)->get('custom_query')->row();
        $data = array(
            'query_string' => $sql,
            'updated_at' => date('Y-m-d H:i:s'),
        );

        if ($exists) {
            $this->db->where('id', 1);
            $this->db->update('custom_query', $data);
            return;
        }

        $data['created_at'] = date('Y-m-d H:i:s');
        $this->db->insert('custom_query', $data);
    }
}
