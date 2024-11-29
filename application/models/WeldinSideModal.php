<?php
	class WeldinSideModal extends CI_Model
	{
		function __construct()
		{
			parent::__construct();
		}
		public function getActiveMachineList($post){
			$sql = "SELECT ls.location_id,ls.location_name,wd.energy_tag_id,wd.wire_tag_id FROM locations AS ls JOIN tbl_weld_insight_label_config AS wd ON wd.resource_id = ls.location_id WHERE wd.module_id =  ".$post['module_id']." AND wd.label_status = '1' AND ls.location_status = '1' AND wd.deleted_at = '0000-00-00 00:00:00' AND ls.deleted_at = '0000-00-00 00:00:00'";
			$result = $this->db->query($sql);
			if($result->num_rows() > 0){
				return $result->result();
			}else{
				return false;
			}

		}
		public function getEnarguData($post){

			$todate = !empty($post['fromdate']) ? date('Y-m-d',strtotime($post['fromdate'])) : date('Y-m-d');

			$sql = "SELECT ls.location_id,ls.location_name,wd.energy_tag_id,wd.wire_tag_id FROM locations AS ls JOIN tbl_weld_insight_label_config AS wd ON wd.resource_id = ls.location_id WHERE wd.module_id =  ".$post['module_id']." AND wd.label_status = '1' AND ls.location_status = '1' AND wd.deleted_at = '0000-00-00 00:00:00' AND ls.deleted_at = '0000-00-00 00:00:00'";
			$result = $this->db->query($sql);
			if($result->num_rows() > 0){
				$result_data = $result->result();
				foreach ($result_data as $key => $row) {
					$tablename = "plc_floattable_".$row->location_id."_countbool";
					$energyTag = 'tag'.$row->energy_tag_id;
					$wireTag = 'tag'.$row->wire_tag_id;
					$dCheck = $this->db->query("SHOW COLUMNS FROM ".$tablename." LIKE '".$energyTag."' ");
					$energy_total = 0;
					$wire_total = 0;
                    if($dCheck->num_rows() > 0) {
                    	$energy_result = $this->db->query("SELECT SUM(".$energyTag.") AS energy_sum FROM ".$tablename." WHERE created_at BETWEEN  '".$post['shift_starttime']."' AND '".$post['shift_endtime']."' ");
                    	$energy_total = $energy_result->num_rows() > 0 ? $energy_result->row()->energy_sum : 0;
                    	// echo $this->db->last_query().'<br>';
                    }
                    $wCheck = $this->db->query("SHOW COLUMNS FROM ".$tablename." LIKE '".$wireTag."' ");
                    if($wCheck->num_rows() > 0) {
                    	$wire_result = $this->db->query("SELECT SUM(".$wireTag.") AS wire_sum FROM ".$tablename." WHERE created_at BETWEEN  '".$post['shift_starttime']."' AND '".$post['shift_endtime']."' ");
                    	$wire_total = $wire_result->num_rows() > 0 ? $wire_result->row()->wire_sum : 0;
                    	// echo $this->db->last_query().'<br>';
                    }
                    $result_data[$key]->energy_total = !empty($energy_total) ? $energy_total : 0;
                    $result_data[$key]->wire_total = !empty($wire_total) ? $wire_total : 0;
				}
				return $result_data;
			}else{
				return false;
			}
		}
		public function getEnarguDataShiftHoursWise($post){
			echo "<pre>";print_r($post);exit();
		}

	}
 ?> 