<?php

Class MpmUserReportModel extends CI_Model
{
    // protected $mpm_history = 'ank_tags';

    public function getAuditsFromAssets($array_arg)
    {   
    	$sql = "SELECT ca.audit_unique_id,ca.checksheet_id,ca.user_id,DATE_FORMAT(ca.created_at,'%d %M %Y') as created_at,ch.checksheet_name,la.location_name,CONCAT(ur.firstname,' ',ur.lastname) as auditor FROM checksheet_audits ca JOIN checksheets ch ON ca.checksheet_id = ch.checksheet_id JOIN locations la ON ca.location_id = la.location_id JOIN users ur ON ca.user_id = ur.user_id WHERE ca.module_id = '".$array_arg['module_id']."' AND ca.user_id = '".$array_arg['user_id']."' AND ch.deleted_at = '0000-00-00 00:00:00'";

        $sql .=" GROUP BY ca.audit_unique_id ORDER BY ca.created_at DESC";

    	$res = $this->db->query($sql);

    	if($res->num_rows() > 0){
    		return $res->result();
    	}else{
    		return array();
    	}
    }

    public function getGeneratedTagsFromAssets($array_arg)
    {
        $sql = "SELECT ta.tags_audit_id,ta.location_id,ta.user_id,DATE_FORMAT(ta.created_at,'%d %M %Y') as created_at,la.location_name,CONCAT(ur.firstname,' ',ur.lastname) as auditor FROM tags_audits ta JOIN locations la ON ta.location_id = la.location_id JOIN users ur ON ta.user_id = ur.user_id WHERE ta.module_id = '".$array_arg['module_id']."' AND ta.user_id = '".$array_arg['user_id']."'";

        $sql .=" GROUP BY ta.tags_audit_id ORDER BY ta.created_at DESC";

        $res = $this->db->query($sql);

        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function getQuestionAuditsFromAssets($array_arg)
    {   
        $sql = "SELECT ca.audit_unique_id,ca.user_id,DATE_FORMAT(ca.created_at,'%d %M %Y') as created_at,la.location_name,CONCAT(ur.firstname,' ',ur.lastname) as auditor FROM questionwise_audit ca JOIN locations la ON ca.location_id = la.location_id JOIN users ur ON ca.user_id = ur.user_id WHERE ca.module_id = '".$array_arg['module_id']."' AND ca.user_id = '".$array_arg['user_id']."'";
        
        $sql .=" GROUP BY ca.audit_unique_id ORDER BY ca.created_at DESC";

        $res = $this->db->query($sql);
        
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function getGeneratedMeetingsFromAssets($array_arg)
    {
        $sql = "SELECT md.*,DATE_FORMAT(md.mom_date,'%d %M %Y') as mom_date,la.location_name,CONCAT(ur.firstname,' ',ur.lastname) as created_by FROM mom_data md JOIN locations la ON md.location_id = la.location_id JOIN users ur ON md.user_id = ur.user_id WHERE md.module_id = '".$array_arg['module_id']."' AND md.user_id = '".$array_arg['user_id']."' AND md.deleted_at = '0000-00-00 00:00:00'";
        
        $sql .=" GROUP BY md.mom_id ORDER BY md.created_at DESC";

        $res = $this->db->query($sql);

        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function getUserDetail($user_id)
    {
        $this->load->model("User");
        $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$user_id);
        $user_data->department_name = "";
        $user_data->location_name = "";
        if($user_data->user_role !=4){
            $user_data->department_name = $this->User->getUserSelectedDepartmentName($user_data->user_id);
            $user_data->location_name = $this->User->getUserSelectedLocationName($user_data->user_id);
        }
        return $user_data;
    }
    public function getUserHistory($user_id = 0){
        $this->db->select("h.*,sf.shift_name,l.location_name,s.subresource_name");
        $this->db->from("mpm_history h");
        $this->db->join("shifts sf","sf.shift_id=h.shift_id");
        $this->db->join("locations l","l.location_id=h.resource_id");
        $this->db->join("subresources s","s.subresource_id=h.sub_resource_id","left");
        $this->db->where("h.user_id",$user_id);
        $this->db->where("h.deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("h.mpm_id","DESC");
        $res = $this->db->get();
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
}

?>