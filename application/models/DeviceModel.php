<?php

Class DeviceModel extends CI_Model
{
    protected $table_devices = 'devices';
    
    public function getDeviceList($company_id,$alreaycheck=null,$checksheet_id=null)
    {
        $this->db->select('*');
        $this->db->where("company_id",$company_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        if($alreaycheck !=null){
            if($checksheet_id !=null && $checksheet_id !=''){
                $this->db->where("device_id NOT IN (SELECT device_id FROM checksheets WHERE deleted_at = '0000-00-00 00:00:00' AND checksheet_id != '".$checksheet_id."')");
            }else{
                $this->db->where("device_id NOT IN (SELECT device_id FROM checksheets WHERE deleted_at = '0000-00-00 00:00:00')");
            }
        }

        $res = $this->db->get($this->table_devices);
        
        //echo $this->db->last_query();die();

        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

}

?>