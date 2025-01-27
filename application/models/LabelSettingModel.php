<?php 
class LabelSettingModel extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}
	public function getDefaultLabels($module_id){
		$array_mcheck = array("module_id"=>$module_id);
        $module_data = $this->Sitefunction->fetchData("modules",$array_mcheck);
        $module_type = 'default';
        if($module_data[0]->module_type == 'material_management'){
        	$module_type = 'material';
        }
		$res = $this->db->query("SELECT al.id AS app_id,al.label_key AS label_type,al.label AS defualt_name,al.is_display as defualt_display,lm.is_display as is_display,lm.id AS edit_id,lm.label AS labelName FROM app_labels AS al LEFT JOIN app_label_modulewise AS lm ON (lm.applabel_id = al.id AND lm.module_id = ".$module_id.") where al.module_type = '".$module_type."'");
		return $res->num_rows() > 0 ? $res->result() : array();
	}
	public function getModuleLabelList($module_id = 0,$screen_type = ""){
		$this->db->select("al.id AS app_id,al.label_key AS label_key,al.label AS defualt_label,al.screen_name,lm.id,lm.label AS label_name,lm.module_id");
		$this->db->from("app_labels AS al");
		$this->db->join("app_label_modulewise AS lm","lm.applabel_id = al.id","left");
		if($module_id > 0){
			$this->db->where("lm.module_id",$module_id);
		}
		if($screen_type != ''){
			$this->db->where("al.screen_name",$screen_type);
		}
		$res = $this->db->get();
		return $res->num_rows() > 0 ? $res->result() : array();
	}
}