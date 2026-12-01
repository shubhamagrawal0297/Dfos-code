<?php

Class LineModel extends CI_Model
{
    protected $table_lines = 'lines';
    protected $table_user_department_locations = "user_department_locations";

   
    /*  Get list of lines in digital twin
    *   Created By: Vipin
    *   Created At: 07Aug2023
    */
    public function linesListDigitalTwinNew($arg){

        $this->db->select("l.*,dt.department_id as area_id,dt.department_name as area_name,pt.plant_id,pt.plant_name,(CASE WHEN (SELECT COUNT(*) FROM locations WHERE line_id = l.line_id AND compatibility_status = '1') THEN 1 ELSE 0 END) AS machine_status,(SELECT GROUP_CONCAT(location_id) FROM locations WHERE line_id = l.line_id) AS resource");
        $this->db->from("lines l");
        $this->db->join("departments dt","l.department_id = dt.department_id",'left');
        $this->db->join("plants pt","dt.plant_id = pt.plant_id");
        $this->db->where("pt.site_id IN (SELECT site_id FROM sites WHERE company_id = '".$arg['company_id']."')");
        $this->db->where("dt.deleted_at","0000-00-00 00:00:00");
        $this->db->where("pt.deleted_at","0000-00-00 00:00:00");
        $this->db->where("l.deleted_at","0000-00-00 00:00:00");
        if($arg['site_id'] && $arg['user_role'] == 5){
            $this->db->where("pt.site_id",$arg['site_id']);
        }
        if($arg['searchValue']){
            $this->db->having("(l.line_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR l.line_id LIKE " . $this->sqlSearchLike($arg['searchValue']) . ")", null, false);
        }
        if($arg['is_limit']){
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }
        // if($arg['area_id']){
        //     $this->db->where("dt.department_id",$arg['area_id']);
        // }
        $this->db->order_by('l.line_id','DESC');
        $res = $this->db->get();

        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();

        if($arg['is_total']){
            return count($result);
        }

        $data = $result;
        return $data;
    }

    /*  Get list of lines with area filter in digital twin
    *   Created By: Vipin
    *   Created At: 08Aug2023
    */
    public function lineListAreaWise($areaids = array())
    {
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        if(!empty($areaids) && count($areaids) > 0){
            $this->db->select('*');
            if(count($areaids) == 1){
                $this->db->where("department_id",$areaids[0]);
            }else{
                $this->db->where_in("department_id",$areaids);
            }
            // if($user_role == 6){
            //     $this->db->where("department_id IN (SELECT department_id FROM user_department_locations WHERE user_id = '".$user_id."')");
            // }
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $this->db->where("status",0);
            $res = $this->db->get("lines");
            // echo $this->db->last_query();exit();
            if ($res->num_rows() > 0)
            {
                return $res->result();
            }
            else
            {
                return array();
            }
        }
    }
    //vipin@10july2023
    public function getLocationMapLine($line_id)
    {
        $result = array();
        if($line_id){
            $result = $this->db->select('l.location_id,l.location_name')->join('locations l','l.location_id = mm.location_id')->where('mm.line_id',$line_id)->group_by('mm.location_id')->get('machine_maps mm')->result();
        }
        return $result;
    }



    private function sqlSearchLike($value)
    {
        return $this->db->escape('%' . (string) $value . '%');
    }

}

?>