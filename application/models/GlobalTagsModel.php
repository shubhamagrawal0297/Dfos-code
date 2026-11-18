<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class GlobalTagsModel extends CI_Model {
    
    public function __construct()
    {
        parent::__construct();
    }
    
    public function globalTagsListDropdown($array_arg)
    {
    	$this->db->select("global_tag_id,global_tag_name");
        $this->db->where("company_id",$array_arg['company_id']);
        $this->db->where("global_tag_type",$array_arg['global_tag_type']);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("global_tags");

        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }

    public function getGlobalTagsList($array_arg)
    {
        $this->db->select("*");
        $this->db->where("company_id",$array_arg['company_id']);
        if($array_arg['global_tag_type']){
            $this->db->where("global_tag_type",$array_arg['global_tag_type']);
        }
        if($array_arg['global_tag_type_array']){
            $this->db->where_in("global_tag_type",$array_arg['global_tag_type_array']);
        }
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("global_tags");

        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }

    public function getSelectedModuleName($module_ids)
    {
        
        $this->db->select("GROUP_CONCAT(module_name) as module_name");
        $this->db->where_in("module_id",$module_ids);
        $res = $this->db->get("modules");
        
        if ($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return "";
        } 
    }

    public function getTagsPlantWiseDropdown($plant_id)
    {
        $this->db->select("global_tag_id,global_tag_name");
        $this->db->where("plant_id",$plant_id);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("global_tags");
        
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

?>