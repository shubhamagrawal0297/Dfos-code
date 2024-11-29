<?php

Class SubResourceModel extends CI_Model
{
    public function getSubResourceList($location_id)
    {
        $this->db->select('tg.*,la.location_name')
            ->from("subresources"." tg")
            ->join("locations la", 'la.location_id = tg.resource_id')
            ->where("tg.resource_id",$location_id)
            ->where("tg.deleted_at",'0000-00-00 00:00:00')
            ->group_by("tg.subresource_id");
        $res = $this->db->get("subresources");

        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }

    }

    public function getSubResourceListDropdown($location_id)
    {
        $this->db->select('subresource_id,subresource_name,resource_id,subresource_image');
        $this->db->where("resource_id",$location_id);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("subresources");

        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }

    public function getSubResourceFromLocationArray($location_ids)
    {
        $this->db->select('subresource_id,subresource_name,resource_id');
        $this->db->where_in("resource_id",$location_ids);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("subresources");

        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }

    public function getSelectedSubResources($ids){

        $res = $this->db->query("SELECT group_concat(subresource_name) as subresource_name FROM subresources where subresource_id IN (".$ids.")");
        
        if($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return "";
        }
    }
}

?>