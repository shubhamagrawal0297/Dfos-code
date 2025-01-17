<?php

Class ShiftModel extends CI_Model
{
    protected $table_shifts = 'shifts';

    public function getShiftList($company_id)
    {
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];

        $this->db->select('s.*,pl.plant_name');
        $this->db->from($this->table_shifts." s");
        $this->db->join("plants pl", 's.plant_id = pl.plant_id');
        $this->db->where("pl.site_id IN (SELECT site_id FROM sites WHERE company_id = '".$company_id."')");
        //$this->db->where("s.plant_id",$PLANT_ID);
        $this->db->where("s.deleted_at","0000-00-00 00:00:00");

        $this->db->group_by("s.shift_id");

        $res = $this->db->get($this->table_shifts);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }
    public function getShiftCompanyWise($company_id = 0){
        $this->db->select('s.*');
        $this->db->from($this->table_shifts." s");
        $this->db->where("s.company_id",$company_id);
        $this->db->where("s.deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("s.shift_id","DESC");
        $res = $this->db->get();
        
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