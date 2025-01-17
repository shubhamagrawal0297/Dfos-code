<?php

Class DashboardMpmModel extends CI_Model
{
    public function getConsolidateAttendanceChart($user_data)
    {
        $wherecondition = " AND ma.mpm_asset_shift = '".$user_data->shift."'";

        if(isset($user_data->location_id) && $user_data->location_id){
            $wherecondition .=" AND ma.location_id ='".$user_data->location_id."'";
        }

        $sql = "SELECT count(*) as total_attendance,ma.location_id,(SELECT location_name FROM locations WHERE location_id = ma.location_id) as location_name FROM mpm_assets ma where 1=1 AND ma.deleted_at = '0000-00-00 00:00:00' ".$wherecondition." AND ma.module_id = '".$user_data->module_id."' AND ma.company_id = '".$user_data->company_id."' GROUP BY ma.location_id";
        $res = $this->db->query($sql);

        //echo $this->db->last_query();die();

        if ($res->num_rows() > 0)
        {
            $data = array();
            foreach ($res->result() as $key => $value) {
                $user_data->location_id = $value->location_id;
                $value->total_present = $this->getConsolidateAttendancePresent($user_data);
                $data[] = $value;
            }
            return json_encode($data);
        }
        else
        {
            return false;
        }
    }

    public function getConsolidateAttendancePresent($user_data)
    {
        $this->db->where("mpm_asset_id IN (SELECT mpm_asset_id FROM mpm_assets WHERE location_id = '".$user_data->location_id."' AND mpm_asset_shift = '".$user_data->shift."' AND deleted_at = '0000-00-00 00:00:00' AND module_id = '".$user_data->module_id."')");
        $this->db->where("attendance_date",$user_data->date);
        $this->db->where("in_time !=","00:00:00");
        $res = $this->db->get("mpm_assets_attendance");
        return $res->num_rows();
    }
}

?>