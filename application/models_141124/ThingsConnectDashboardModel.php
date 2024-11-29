<?php 
/**
 * 
 */
class ThingsConnectDashboardModel extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}
	public function get_machine_list($module_id){
		$sql = $this->db->query("SELECT l.location_id,l.location_name,l.company_id,(SELECT tag_id FROM ank_tags WHERE resource_id = l.location_id AND parameter_name = 'boolean' AND virtual_production_status = '1' AND deleted_at = '0000-00-00 00:00:00' LIMIT 1) AS tag_id,(SELECT tag_id FROM ank_tags WHERE resource_id = l.location_id AND parameter_name = 'counter' AND parameter_datatype = 1 AND deleted_at = '0000-00-00 00:00:00' LIMIT 1) AS prod_tag_id FROM locations AS l JOIN machine_maps AS mp ON mp.location_id = l.location_id WHERE l.deleted_at = '0000-00-00 00:00:00' AND mp.module_id = ".$module_id." AND l.location_status = '1' AND l.compatibility_status = '1' GROUP BY l.location_id");
		return $sql->num_rows() > 0 ? $sql->result() : false;
	}
}