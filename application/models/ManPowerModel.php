<?php
// @Nilesh@28012025##-manpower planning model
Class ManPowerModel extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function get_lines($module_id){
        $databaseName = $this->db->database;
        return $this->db->query("SELECT line_id,line_name  FROM ".$databaseName.".lines  WHERE department_id IN(SELECT department_id FROM departments WHERE department_id IN(SELECT area_id FROM machine_maps WHERE module_id = ".$module_id.") GROUP BY department_id) AND deleted_at = '0000-00-00 00:00:00' GROUP BY line_id ORDER BY line_id ASC;")->result() ?? array();
    }

    public function manpower_planning_data_filter($arg){

        $databaseName = $this->db->database;
        $this->db->select("op.id,mp.module_id,mp.shift_id,mp.shift_date,sf.shift_name,TIME(op.shift_start) AS start_time,TIME(op.shift_end) AS end_time,CONCAT(qi.firstname,' ',qi.lastname) AS quality_incharge,l.location_id,l.location_name,l.order_sequence,(CASE WHEN op.machine_operator = 1000000001 THEN 'No Manpower Planning' ELSE CONCAT(mo.firstname,' ',mo.lastname)END) AS machine_operator,mpl.created_at,mps.line_id,ls.line_name,(CASE WHEN mpl.line_incharge = 1000000001 THEN 'No Manpower Planning' ELSE CONCAT(spv.firstname,' ',spv.lastname)END) AS shift_supervisor,(SELECT COUNT(*) AS man_power_count FROM tbl_manpower_planning_machine_operator WHERE manpower_id = mp.id AND machine_id = l.location_id) AS man_power_count");
        $this->db->from("tbl_manpower_planning_machine_operator AS op");
        $this->db->join("locations AS l", "l.location_id = op.machine_id");
        $this->db->join("machine_maps AS mps","mps.location_id = l.location_id");
        $this->db->join("tbl_manpower_planning AS mp", " mp.id = op.manpower_id");
        $this->db->join("tbl_manpower_planning_line AS mpl","(mpl.manpower_id = mp.id AND mpl.line_id = mps.line_id)");
        $this->db->join($databaseName.".lines AS ls","ls.line_id = mps.line_id");
        $this->db->join("tbl_shift AS sf", "sf.shift_id = mp.shift_id");
        $this->db->join("users AS qi", "qi.user_id = mp.quality_incharg", "left");
        $this->db->join("users AS mo", "mo.user_id = op.machine_operator", "left");
        $this->db->join("users AS spv","spv.user_id = mpl.line_incharge","left");
        $this->db->where("mp.module_id", $arg['module_id']);
        $this->db->where("mp.shift_date",$arg['fromdate']);
        $this->db->where("l.location_status","1");
        if(!empty($arg['shift_id']) && $arg['shift_id'] > 0){
            $this->db->where("mp.shift_id",$arg['shift_id']);
        }
        if($arg['searchValue']){
            $this->db->having("(l.location_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR ls.line_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR sf.shift_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR shift_supervisor LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR machine_operator LIKE " . $this->sqlSearchLike($arg['searchValue']) . ")", null, false);

            // echo $arg['searchValue'];exit;
        }
        if(!empty($arg['rowperpage']) && $arg['rowperpage'] > 1 && $arg['is_limit']){
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }
        $this->db->group_by("op.id,op.machine_id,op.machine_operator");

        // added for machine order wise listing 
        $this->db->order_by("(CASE WHEN (l.order_sequence = 0 OR l.order_sequence IS NULL) THEN l.location_id ELSE l.order_sequence END)","ASC");

        // $this->db->order_by("op.id","desc");
        
        $res = $this->db->get();

        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();

        // echo $this->db->last_query();exit;
    
        if($arg['is_total']){
            return count($result);
        }

        $data = $result;
        return $data;
    }

    // @Nilesh@31012025##-machine operator list 
    public function machine_operator($company_id,$manpower_id){
        return $this->db->query("SELECT user_id, CONCAT(firstname, ' ', lastname) AS username FROM users WHERE company_id = ".$company_id." AND user_designation = 'Operator' AND user_status = 0 AND deleted_at = '0000-00-00 00:00:00' AND user_id NOT IN(SELECT machine_operator FROM tbl_manpower_planning_machine_operator WHERE manpower_id = ".$manpower_id.") ORDER BY created_at DESC")->result() ?? array();
    }

    // @Nilesh@07022025 machine list from line wise 
    public function lineMachine($module_id){
        $databaseName = $this->db->database;

        // @Nilesh@26032026##-machine list order wise updated. l.order_sequence
        return $this->db->query("SELECT l.location_id,l.location_name,l.order_sequence,ln.line_id,ln.line_name,l.company_id  FROM locations AS l JOIN machine_maps AS mp ON mp.location_id = l.location_id JOIN ".$databaseName.".lines AS ln ON ln.line_id = mp.line_id WHERE l.deleted_at = '0000-00-00 00:00:00' AND mp.module_id = ".$module_id." AND l.location_status = '1' AND l.compatibility_status = '1' AND l.planning_required_status = 1 GROUP BY l.location_id ORDER BY (CASE WHEN (l.order_sequence = 0 OR l.order_sequence IS NULL) THEN l.location_id ELSE l.order_sequence END) ASC")->result() ?? "";
    }
    // @Nilesh@11032026##- get user base on designation role for man power
    public function getManPowerUser($arg){
        // Check if required keys exist to prevent errors
        if (!isset($arg['company_id']) || !isset($arg['user_designation'])) {
            return array();
        }
        $this->db->select("u.user_id,CONCAT(u.firstname,' ',u.lastname) AS username,user_modules");
        $this->db->from("users AS u");
        $this->db->where("u.company_id",$arg['company_id']);
        $this->db->where("u.user_status",0);
        $this->db->where("u.deleted_at","0000-00-00 00:00:00");
        $this->db->where("u.user_designation",$arg['user_designation']);

        // Adding the FIND_IN_SET condition
        // We pass FALSE as the second parameter to prevent CI from escaping the string incorrectly
        $this->db->where("FIND_IN_SET('".$arg['module_id']."', u.user_modules) !=", 0);

        $result = $this->db->get();
        return $result->num_rows() > 0 ? $result->result() : array();

    }
    // end


    private function sqlSearchLike($value)
    {
        return $this->db->escape('%' . (string) $value . '%');
    }

}