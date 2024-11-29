<?php

Class ServiceTicketModel extends CI_Model
{
	public function getServiceTicketsApi($arg){

		$this->db->select("id,module_id,service_ticket_no,service_subject,service_type,user_name,service_remark,service_image,status,closed_by,closed_remark,closed_at,created_at,is_escalation_send");
		$this->db->where("user_id",$arg['user_id']);
		$this->db->where("deleted_at",NULL);
		$this->db->where("DATE(created_at) BETWEEN DATE_SUB(NOW(), INTERVAL 60 DAY) AND NOW()");
		$this->db->order_by("id","desc");
		$res = $this->db->get("service_tickets");
		
		if(!$res->num_rows() > 0){
			return array();
		}

		$result = $res->result();
		$data = array();
		foreach($result as $value):
			$value->raised_by = $arg['name'];
            if($value->closed_by):
                $closed_user = $this->User->getUserdataFromId($value->closed_by);
                $value->closed_by = $closed_user->name ?? "";
            endif;

            $value->module_name = $value->module_id ? '' : 'Other';
            if($value->module_id):
                $module_data = $this->Sitefunction->fetchData("modules",array("module_id"=>$value->module_id),"module_name")[0] ?? "";
                $value->module_name = $module_data->module_name ?? "";
            endif;

            $image_url = IMAGES_UPLOAD_DISPLAY_PATH."service_images/".$value->service_image;
            $value->service_image = $value->service_image && file_exists($image_url) ? site_url().$image_url : "";

            $value->status_name = $value->status == 1 ? "Pending" : ($value->status == 2 ? 'Completed' : "");

            $data[] = $value;

		endforeach;

		return $data;
	}

	public function getServiceTicketsApi15102024_maulik($arg){

		$this->db->select("id,module_id,service_ticket_no,service_subject,service_type,user_name,service_remark,service_image,status,closed_by,closed_remark,closed_at,created_at");
		$this->db->where("user_id",$arg['user_id']);
		$this->db->where("deleted_at",NULL);
		$this->db->where("DATE(created_at) BETWEEN DATE_SUB(NOW(), INTERVAL 60 DAY) AND NOW()");
		$this->db->order_by("id","desc");
		$res = $this->db->get("service_tickets");
		
		if(!$res->num_rows() > 0){
			return array();
		}

		$result = $res->result();
		
		$data = array();

		foreach($result as $value):

			$value->raised_by = $arg['name'];
			
            if($value->closed_by):
                $closed_user = $this->User->getUserdataFromId($value->closed_by);
                $value->closed_by = $closed_user->name ?? "";
            endif;

            $value->module_name = $value->module_id ? '' : 'Other';
            if($value->module_id):
                $module_data = $this->Sitefunction->fetchData("modules",array("module_id"=>$value->module_id),"module_name")[0] ?? "";
                $value->module_name = $module_data->module_name ?? "";
            endif;

            $image_url = IMAGES_UPLOAD_DISPLAY_PATH."service_images/".$value->service_image;
            $value->service_image = $value->service_image && file_exists($image_url) ? site_url().$image_url : "";

            $value->status_name = $value->status == 1 ? "Pending" : ($value->status == 2 ? 'Completed' : "");

            $data[] = $value;

		endforeach;

		return $data;
	}

	public function getServiceTickets($arg){
		$this->db->select("tkt.*,CONCAT(ur.firstname,' ',ur.lastname) as raised_by");
		$this->db->from("service_tickets as tkt");
		$this->db->join("users ur","ur.user_id = tkt.user_id");
		if($arg['user_id']){
			$this->db->where("tkt.user_id",$arg['user_id']);
		}
		$this->db->where("ur.company_id",$arg['company_id']);
		$this->db->where("tkt.deleted_at",NULL);
		if($arg['fromdate'] && $arg['todate']){
			$this->db->where("DATE(tkt.created_at) >=",$arg['fromdate']);
			$this->db->where("DATE(tkt.created_at) <=",$arg['todate']);
		}
		$this->db->order_by("tkt.id","desc");
		$res = $this->db->get();
		if(!$res->num_rows() > 0){
			return array();
		}
		$result = $res->result();
		$data = array();

		foreach($result as $value):

            if($value->closed_by):
                $closed_user = $this->User->getUserdataFromId($value->closed_by);
                $value->closed_by = $closed_user->name ?? "";
            endif;

            $value->module_name = $value->module_id ? '' : 'Other';
            if($value->module_id):
                $module_data = $this->Sitefunction->fetchData("modules",array("module_id"=>$value->module_id),"module_name")[0] ?? "";
                $value->module_name = $module_data->module_name ?? "";
            endif;

            $image_url = IMAGES_UPLOAD_DISPLAY_PATH."service_images/".$value->service_image;
            $value->service_image = $value->service_image && file_exists($image_url) ? site_url().$image_url : "";

            $value->status_name = $value->status == 1 ? "Pending" : ($value->status == 2 ? 'Completed' : "");

            $data[] = $value;

		endforeach;

		return $data;
	}
}

?>