<?php

Class PlantModel extends CI_Model
{
    protected $table_plants = 'plants';
	
	/********************** Ankit Code ********************************/
	
	protected $table_pclModel = 'plc_models';
	protected $table_device_allocation = 'device_allocation';
	protected $table_locations = 'locations';
	protected $table_ank_tag_groups = 'ank_tag_groups';
	
	/********************** End Ankit Code********************************/
    
    public function getPlantList($site_id)
    {
        $this->db->select('*');
        $this->db->where("site_id",$site_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("created_at","DESC");
        $res = $this->db->get($this->table_plants);
           
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function getPlantListMenu($company_id)
    {
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];

        $this->db->select('pl.*,st.site_name');
        $this->db->from($this->table_plants." pl");
        $this->db->join("sites st", 'st.site_id = pl.site_id');
        $this->db->where("pl.deleted_at",'0000-00-00 00:00:00');
        if($user_role == 4){
            $this->db->where("pl.site_id",$SITE_ID);
        }else{
            $this->db->where("pl.site_id IN (SELECT site_id FROM sites WHERE company_id = '".$company_id."')");
        }
        $this->db->group_by("pl.plant_id");
        $this->db->order_by("pl.created_at","DESC");

        $res = $this->db->get($this->table_plants);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }
	
	/************************ Ankit Code ***************************************/
	
	public function getPCLModeltList($pc_model_id)
    {
        $this->db->select('*');
		if($pc_model_id != ''){
			$this->db->where("plc_model_id",$pc_model_id);
			
		}
        
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get($this->table_pclModel);
		//$this->db->last_query(); //exit;
           
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }
	
	public function getPCLModeltListAll($device_brand_id)
    {
        $this->db->select('*');
		$this->db->where("plc_brand_id",$device_brand_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get($this->table_pclModel);
		//$this->db->last_query(); //exit;
           
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }
	
	public function getResouurceModeltList($location_resource_id)
    {
		
		$this->db->select('ank_device_allocation.device_id,locations.location_name');
		$this->db->from('ank_device_allocation');
		$this->db->join('locations', 'locations.location_id=ank_device_allocation.location_id', 'INNER JOIN'); 
		$this->db->where("ank_device_allocation.deleted_at","0000-00-00 00:00:00");
		//$this->db->where("ank_device_allocation.company_id",$company_id);
		$this->db->where("ank_device_allocation.plc_id",$location_resource_id);
		$query = $this->db->get();
		//echo $this->db->last_query();
		return $query->result();
		
		
    }
	
	public function getResouurceNameModeltList($resource_id)
    {
		
		$this->db->select('ank_device_allocation.device_id,ank_device_allocation.location_id,locations.location_name,locations.location_id');
		$this->db->from('ank_device_allocation');
		$this->db->join('locations', 'ank_device_allocation.location_id = locations.location_id', 'INNER JOIN'); 
		$this->db->where("ank_device_allocation.deleted_at","0000-00-00 00:00:00");
		//$this->db->where("device_allocation.company_id",$company_id);
		$this->db->where("ank_device_allocation.device_id",$resource_id);
		$query = $this->db->get();
		return $query->result();
		
		
    }
	
	public function getResouurceNameModeltRowList($company_id,$tag_group_id)
    {
		
		$this->db->select('ank_tag_groups.tag_group_id,ank_tag_groups.company_id,ank_tag_groups.device_id,ank_tag_groups.tag_group_name,ank_tag_groups.collection_method,ank_tag_groups.frequency_sec,ank_device_allocation.location_id,ank_device_allocation.plc_id,locations.location_name,device_add.device_id,device_add.plc_name');
		$this->db->from('ank_tag_groups');
		$this->db->join('ank_device_allocation', 'ank_tag_groups.device_id=ank_device_allocation.device_id', 'INNER JOIN'); 
		$this->db->join('locations', 'locations.location_id=ank_device_allocation.location_id', 'INNER JOIN'); 
		$this->db->join('device_add', 'ank_device_allocation.plc_id=device_add.device_id', 'INNER JOIN'); 
		$this->db->where("ank_tag_groups.deleted_at","0000-00-00 00:00:00");
		$this->db->where("ank_tag_groups.company_id",$company_id);
		//$this->db->where("ank_tag_groups.tag_group_id",$tag_group_id);
		$query = $this->db->get();
		return $query->result();
	
    }
	 
	public function getTagModelRowList($company_id)
    {
		$this->db->select('ank_tags.tag_id,ank_tags.company_id,ank_tags.tag_group_id,ank_tags.tag_type,ank_tags.function_call,ank_tags.register_address,ank_tags.data_type,ank_tags.data_type_endian,		ank_tags.data_type_byteswap,ank_tags.data_size,ank_tags.multiplication_factor,ank_tags.scaling_1,ank_tags.scaling_2,ank_tags.scaling_3,ank_tags.scaling_4,		ank_tag_groups.tag_group_id,ank_tag_groups.device_id,ank_tag_groups.tag_group_name,ank_device_allocation.location_id,ank_device_allocation.plc_id,locations.location_name,device_add.plc_name');
		$this->db->from('ank_tags');
		$this->db->join('ank_tag_groups', 'ank_tag_groups ON ank_tags.tag_group_id=ank_tag_groups.tag_group_id', 'INNER JOIN'); 
		$this->db->join('ank_device_allocation', 'ank_tag_groups.device_id = ank_device_allocation.device_id', 'INNER JOIN'); 
		$this->db->join('locations', 'locations.location_id=ank_device_allocation.location_id', 'INNER JOIN'); 
		$this->db->join('device_add', 'ank_device_allocation.plc_id=device_add.device_id', 'INNER JOIN'); 
		$this->db->where("ank_tag_groups.deleted_at","0000-00-00 00:00:00");
		$this->db->where("ank_tags.deleted_at","0000-00-00 00:00:00");
		$this->db->where("ank_tag_groups.company_id",$company_id);
		
		//$this->db->where("ank_tag_groups.tag_group_id",$tag_group_id);
		$query = $this->db->get();
		return $query->result();
	
    }
	
	public function getTagGroupModeltName($resource_name)
    {
		
        $this->db->select('tag_group_id,tag_group_name');
		$this->db->where("device_id",$resource_name);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("company_id",$this->session->userdata('company_data')['company_id']);
        $res = $this->db->get($this->table_ank_tag_groups);   
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }
	
	/************************ End Ankit Code ***************************************/
	
}

?>