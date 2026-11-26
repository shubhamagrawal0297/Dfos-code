<?php
// @Nilesh@28012025##-partition report model
Class PartitionModel extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function partition_report_filter($arg){

        $databaseName = $this->db->database;
        $this->db->select("shift_date,CONCAT(report_date,' ',report_time) AS report_datetime,shift,machine_id,machine_name,model_id,model_name,ideal_cycle_time,per_min_ideal_cycle_time_min,available_minutes,npa,uptime,downtime,plan_production,actual_production,active_multipler,ict_frequency,cavity_weight,machine_production,created_at");
        $this->db->from($arg['tablename']);
        $this->db->where("module_id", $arg['module_id']);
        $this->db->where("shift_date",$arg['fromdate']);
        $this->db->where("machine_id",$arg['resource_id']);
        $this->db->where("available_minutes > 0");
        if(!empty($arg['shift']) && $arg['shift'] != ''){
            $this->db->where("shift",$arg['shift']);
        }
        if($arg['searchValue']){
            $this->db->having("(machine_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR shift LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR model_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR machine_id LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR model_id LIKE " . $this->sqlSearchLike($arg['searchValue']) . ")", null, false);

            // echo $arg['searchValue'];exit;
        }
        if(!empty($arg['rowperpage']) && $arg['rowperpage'] > 1 && $arg['is_limit']){
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }

        $this->db->order_by("id","desc");
        
        $res = $this->db->get();

        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();

        // echo $this->db->last_query();exit;
    
        if($arg['is_total']){
            return count($result);
        }

        return $result;
    }


    private function sqlSearchLike($value)
    {
        return $this->db->escape('%' . (string) $value . '%');
    }

}