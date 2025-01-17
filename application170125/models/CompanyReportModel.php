<?php

Class CompanyReportModel extends CI_Model
{
    protected $table_machine_status_data = 'machine_status_data';
    
    public function getMachineList($company_id,$alreaycheck=null,$checksheet_id=null)
    {
       
        $res = $this->db->get($this->table_machine_status_data);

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