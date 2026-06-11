<?php

Class ServiceTicketModel extends CI_Model
{
	// public function getServiceTicketsApi($arg){

	// 	$this->db->select("id,module_id,service_ticket_no,service_subject,service_type,user_name,service_remark,service_image,status,closed_by,closed_remark,closed_at,created_at,issue_attachment,is_escalation_send,contact_number,issue_related_to");

	// 	// Apply role-based filtering
	// 	if ($arg['user_role'] != 2 && $arg['user_role'] != 7) {
	// 		$this->db->where("user_id", $arg['user_id']);
	// 	}

	// 	$this->db->where("deleted_at", NULL);
	// 	$this->db->where("DATE(created_at) BETWEEN DATE_SUB(NOW(), INTERVAL 60 DAY) AND NOW()");

	// 	// Apply search filter
	// 	if (!empty($arg['search'])) {
	// 		$this->db->group_start();
	// 		$this->db->like("service_ticket_no", $arg['search']);
	// 		$this->db->or_like("service_subject", $arg['search']);
	// 		$this->db->or_like("user_name", $arg['search']);
	// 		$this->db->group_end();
	// 	}

	// 	// Clone the query to count total filtered records
	// 	$countQuery = clone $this->db;
	// 	$totalFilteredRecords = $countQuery->count_all_results("service_tickets", FALSE);

	// 	// Apply pagination
	// 	if (isset($arg['start']) && isset($arg['length'])) {
	// 		$this->db->limit($arg['length'], $arg['start']);
	// 	}
	// 	$this->db->order_by("id","desc");
	// 	$res = $this->db->get("service_tickets");

	// 	if(!$res->num_rows() > 0){
	// 		return array();
	// 	}

	// 	$result = $res->result();
	// 	$data = [];
	// 	$current_time = time(); // @maulik@15102024 - ## check if ticket is 48 hours old or not.
	// 	foreach($result as $value):
	// 		$value->raised_by = $arg['name'];
	// 		// @maulik@15102024 - ## Check if the ticket is pending and more than 48 hours old
	// 		$created_time = strtotime($value->created_at);
	// 		$time_diff = ($current_time - $created_time) / 3600; // Calculate time difference in hours
	
	// 		// Add 'is_escalation_show = 1' if ticket is created more than 48 hours ago and status is still pending and escation mail is not send
	// 		$value->is_escalation_show = 0;
	// 		if($value->status == 1 && $time_diff >= 48 && $value->is_escalation_send == 0) {
	// 			$value->is_escalation_show = 1;
	// 		}
	// 		// end @maulik
    //         if($value->closed_by):
    //             $closed_user = $this->User->getUserdataFromId($value->closed_by);
    //             $value->closed_by = $closed_user->name ?? "";
    //         endif;

    //         $value->module_name = $value->module_id ? '' : 'Other';
    //         if($value->module_id):
    //             $module_data = $this->Sitefunction->fetchData("modules",array("module_id"=>$value->module_id),"module_name")[0] ?? "";
    //             $value->module_name = $module_data->module_name ?? "";
    //         endif;

	// 		// Process service images
	// 		// @maulik@01112024 - ## show multiple images
	// 		$image_urls = [];
	// 		if ($value->service_image) {
	// 			$images = explode(',', $value->service_image); // Split comma-separated image names
	// 			foreach ($images as $image_name) {
	// 				$image_url = IMAGES_UPLOAD_DISPLAY_PATH . "service_images/" . trim($image_name);
	// 				if (file_exists($image_url)) {
	// 					$image_urls[] = site_url() . $image_url; // Add full URL if image exists
	// 				}
	// 			}
	// 		}
	// 		$value->service_image = $image_urls;
	// 		// echo '<pre>';print_r($value);exit;
	// 		// @maulik@25-11-2024 - ## raise ticket ui changes
	// 		$issue_attach = null;
	// 		if ($value->issue_attachment) {
	// 			$attachment_url = IMAGES_UPLOAD_DISPLAY_PATH . "closure_attachment/" . trim($value->issue_attachment);
	// 			if (file_exists($attachment_url)) {
	// 				$issue_attach = site_url() . $attachment_url; // Add full URL if image exists
	// 			}
	// 		}
	// 		$value->issue_attachment = $issue_attach;
	// 		// end
	// 		// end
	// 		// old
    //         // $image_url = IMAGES_UPLOAD_DISPLAY_PATH."service_images/".$value->service_image;
    //         // $value->service_image = $value->service_image && file_exists($image_url) ? site_url().$image_url : "";
	// 		// old end

    //         $value->status_name = $value->status == 1 ? "Pending" : ($value->status == 2 ? 'Completed' : "");

    //         $data[] = $value;

	// 	endforeach;

	// 	return [
	// 		"recordsTotal" => $totalFilteredRecords,
	// 		"recordsFiltered" => $totalFilteredRecords,
	// 		"data" => $data,
	// 	];
	// }

	// new change add company_id check by kiran sir
	public function getServiceTicketsApi($arg)
	{
		// echo '<pre>';print_r($arg);exit;
		$this->db->select("st.id,st.module_id,st.service_ticket_no,st.service_subject,st.service_type,st.user_name,st.service_remark,st.service_image,st.status,st.closed_by,st.closed_remark,st.closed_at,st.created_at,st.issue_attachment,st.is_escalation_send,st.contact_number,st.issue_related_to,st.user_id,st.rating,st.feedback_description,st.service_severity,st.service_category,st.reopen_description,st.reopen_images,st.reopen_created_at");
		$this->db->from("service_tickets st");
		$this->db->join("users ur","ur.user_id = st.user_id"); //@kiran@20122024
		// @maulik@11122024 ## pass logged in user role
		if ($arg['user_role'] != 2 && $arg['user_role'] != 7) {
			// Fetch records only for the logged-in user for roles other than 2 or 7
			$this->db->where("st.user_id", $arg['user_id']);
		}

		if(isset($arg['filter_status']) && in_array($arg['filter_status'],[1,3,4])){
			$this->db->where("st.status", 1);
			if($arg['filter_status'] && $arg['filter_status'] == 4){ 
				$this->db->where('st.reopen_description IS NOT NULL', NULL, FALSE);
				$this->db->where("st.is_escalation_send", 0);
			}
			if($arg['filter_status'] && $arg['filter_status'] == 3){ 
				$this->db->where("st.is_escalation_send", 1);
			}
			if($arg['filter_status'] && $arg['filter_status'] == 1){ 
				$this->db->where("st.is_escalation_send", 0);
				$this->db->where('st.reopen_description IS NULL', NULL, FALSE);
			}
		}
		if(isset($arg['filter_status']) && in_array($arg['filter_status'],[2])){
			$this->db->where_in("st.status", [2, 3, 4]);
		}

		// $this->db->where("st.user_id", 8033);
		$this->db->where("ur.company_id", $arg['company_id']); //@kiran@20122024
		// end
		// $this->db->where("user_id",$arg['user_id']);
		$this->db->where("st.deleted_at",NULL);
		//$this->db->where("DATE(st.created_at) BETWEEN DATE_SUB(NOW(), INTERVAL 60 DAY) AND NOW()");

		// @Nilesh@210325##date-range filter parameter apply
		if(!empty($arg['fromdate']) && !empty($arg['todate'])){
			$this->db->where("DATE(st.created_at) BETWEEN '".$arg['fromdate']."' AND '".$arg['todate']."'");
		}

		//Apply search filter
		if (!empty($arg['search'])) {
			$this->db->group_start();
			$this->db->like("st.service_ticket_no", $arg['search']);
			$this->db->or_like("st.service_subject", $arg['search']);
			$this->db->or_like("st.user_name", $arg['search']);
			$this->db->group_end();
		}

		// @maulik@20122024 ## raise ticket ajax pagination
		// Clone the query for counting total filtered records
		$countQuery = clone $this->db; 

		// Count total filtered records
		$totalFilteredRecords = $countQuery->get()->num_rows();
		// Apply pagination
		if (isset($arg['start']) && isset($arg['length']) && $arg['platform_type'] == 1) {
			$this->db->limit($arg['length'], $arg['start']);
		}else{
			if(isset($arg['offset'])){
				$this->db->limit(20, $arg['offset']); // Default limit for non-web platforms
			}
		}
		// end
		$this->db->order_by("st.updated_at","desc");
		$res = $this->db->get();
		if(!$res->num_rows() > 0){
			return array();
		}

		$result = $res->result();
		$data = array();
		foreach($result as $value):

			// @Nilesh@30032026##show rating button if user raised ticket
			$value->is_rating = 0;
			if($value->user_id == $arg['user_id']){
				$value->is_rating = 1;
			}
			// end@Nilesh

			$value->raised_by = $arg['name'];
			// @Nilesh@06042026 - ## Check if the ticket is pending and more than 752 hours old
			$current_time = strtotime(CURRENT_DATETIME); 
			if(!empty($value->reopen_description) && !empty($value->reopen_created_at)){
				$created_time = strtotime($value->reopen_created_at);
			}else{
				$created_time = strtotime($value->created_at);
			}
			$time_diff = ($current_time - $created_time) / 3600; // Calculate time difference in hours
			// Add 'is_escalation_show = 1' if ticket is created more than 72 hours ago and status is still pending and escation mail is not send
			$value->is_escalation_show = 0;
			if($value->status == 1 && $time_diff >= 48 && $value->is_escalation_send == 0 && $value->user_id == $arg['user_id']) {
				$value->is_escalation_show = 1;
			}
			// @Nilesh@17042026##reopen service ticket status
			$value->is_reopen_data = 0;
			if($value->reopen_description){
				$value->is_reopen_data = 1;
			}

			$value->is_reopen_ticket = 0;
			if(isset($arg['platFormType']) && $arg['platFormType'] == 'admin'){
				if(in_array($value->status,[2]) && $value->user_id == $arg['user_id']){
					$value->is_reopen_ticket = 1;
				}
			}else{
				if(in_array($value->status,[2]) && $value->user_id == $arg['user_id'] && $value->is_reopen_data == 0 ){
					$value->is_reopen_ticket = 1;
				}
			}

            if($value->closed_by):
                $closed_user = $this->User->getUserdataFromId($value->closed_by);
                $value->closed_by = $closed_user->name ?? "";
            endif;

            $value->module_name = $value->module_id ? '' : 'Other';
            if($value->module_id):
                $module_data = $this->Sitefunction->fetchData("modules",array("module_id"=>$value->module_id),"module_name")[0] ?? "";
                $value->module_name = $module_data->module_name ?? "";
            endif;

			// Process service images
			// @maulik@01112024 - ## show multiple images
			$image_urls = [];
			if ($value->service_image) {
				$images = explode(',', $value->service_image); // Split comma-separated image names
				foreach ($images as $image_name) {
					$image_url = IMAGES_UPLOAD_DISPLAY_PATH . "service_images/" . trim($image_name);
					if (file_exists($image_url)) {
						$image_urls[] = site_url() . $image_url; // Add full URL if image exists
					}
				}
			}
			$value->service_image = $image_urls;
			// echo '<pre>';print_r($value);exit;
			// @maulik@25-11-2024 - ## raise ticket ui changes
			$issue_attach = null;
			if ($value->issue_attachment) {
				$attachment_url = IMAGES_UPLOAD_DISPLAY_PATH . "closure_attachment/" . trim($value->issue_attachment);
				if (file_exists($attachment_url)) {
					$issue_attach = site_url() . $attachment_url; // Add full URL if image exists
				}
			}
			$value->issue_attachment = $issue_attach;

			// @Nilesh@17042026##reopen images 
			$reopen_images = [];
			if ($value->reopen_images) {
				$images = explode(',', $value->reopen_images); // Split comma-separated image names
				foreach ($images as $image_name) {
					$image_url = IMAGES_UPLOAD_DISPLAY_PATH . "service_images/" . trim($image_name);
					if (file_exists($image_url)) {
						$reopen_images[] = site_url() . $image_url; // Add full URL if image exists
					}
				}
			}
			$value->reopen_images = $reopen_images;
			// end@nilesh

            $value->status_name = $value->status == 1 ? ($value->is_reopen_data == 1 && $value->is_escalation_send == 0 ? "Reopened" : ($value->is_escalation_send == 1 ? 'Escalated' : 'Pending')) : ((in_array($value->status,[2, 3, 4])) ? 'Completed' : "");

			// @Nilesh@1105206##app api changes for service ticket status
			// If rating is NOT empty AND description is NOT empty
			$hasFeedback = !empty($value->rating) || !empty($value->feedback_description);

			$value->show_acknowledge = 0;
			$value->feedback_button_text = $hasFeedback ? 'View Feedback' : 'Share Feedback';
			if($value->status == 2 && $value->user_id == $arg['user_id']){
				$value->show_acknowledge = 1;
			}
			$value->is_feedback_given = 0;
			if($value->status == 3 && $value->user_id == $arg['user_id']){
				if($hasFeedback){
					$value->is_feedback_given = 2; //View Feedback
				}else{
					$value->is_feedback_given = 1; //Share Feedback
				}
			}
			$value->is_escalation_btn_show = 0;
			if ($value->is_escalation_show == 1 && $value->is_escalation_send == 0 && $value->status == 1) {
				$value->is_escalation_btn_show = 1;
			}

			$value->is_close_ticket_show = 0;
			if(in_array($arg['user_role'], [2, 7]) && $value->status == 1){
				$value->is_close_ticket_show = 1;
			}
			// end

			// if ($value->status == 1) {
			// 	if ($value->is_reopen_data == 1 && $value->is_escalation_send == 0) {
			// 		$value->status_name = "Reopened";
			// 	} elseif ($value->is_escalation_send == 1) {
			// 		$value->status_name = "Escalated";
			// 	} else {
			// 		$value->status_name = "Pending";
			// 	}
			// } else {
			// 	if (in_array($value->status, [2, 3, 4])) {
			// 		$value->status_name = "Completed";
			// 	} else {
			// 		$value->status_name = "";
			// 	}
			// }



            $data[] = $value;

		endforeach;

		if($arg['platform_type'] == 1){
			// @maulik@20122024 ## raise ticket ajax pagination
			return [
				"recordsTotal" => $totalFilteredRecords,
				"recordsFiltered" => $totalFilteredRecords,
				"ticket_data" => $data,
			];
			// end
		}else{
			return $data;
		}
	}

	public function getServiceTicketsApi20122024($arg){

		$this->db->select("st.id,st.module_id,st.service_ticket_no,st.service_subject,st.service_type,st.user_name,st.service_remark,st.service_image,st.status,st.closed_by,st.closed_remark,st.closed_at,st.created_at,st.issue_attachment,st.is_escalation_send,st.contact_number,st.issue_related_to");
		$this->db->from("service_tickets st");
		$this->db->join("users ur","ur.user_id = st.user_id"); //@kiran@20122024
		// @maulik@11122024 ## pass logged in user role
		if ($arg['user_role'] != 2 && $arg['user_role'] != 7) {
			// Fetch records only for the logged-in user for roles other than 2 or 7
			$this->db->where("st.user_id", $arg['user_id']);
		}
		$this->db->where("ur.company_id", $arg['company_id']); //@kiran@20122024
		// end
		// $this->db->where("user_id",$arg['user_id']);
		$this->db->where("st.deleted_at",NULL);
		$this->db->where("DATE(st.created_at) BETWEEN DATE_SUB(NOW(), INTERVAL 60 DAY) AND NOW()");
		$this->db->order_by("st.id","desc");
		$res = $this->db->get();
		
		if(!$res->num_rows() > 0){
			return array();
		}

		$result = $res->result();
		$data = array();
		$current_time = time(); // @maulik@15102024 - ## check if ticket is 48 hours old or not.
		foreach($result as $value):
			$value->raised_by = $arg['name'];
			// @maulik@15102024 - ## Check if the ticket is pending and more than 48 hours old
			$created_time = strtotime($value->created_at);
			$time_diff = ($current_time - $created_time) / 3600; // Calculate time difference in hours
	
			// Add 'is_escalation_show = 1' if ticket is created more than 48 hours ago and status is still pending and escation mail is not send
			$value->is_escalation_show = 0;
			if($value->status == 1 && $time_diff >= 48 && $value->is_escalation_send == 0) {
				$value->is_escalation_show = 1;
			}
			// end @maulik
            if($value->closed_by):
                $closed_user = $this->User->getUserdataFromId($value->closed_by);
                $value->closed_by = $closed_user->name ?? "";
            endif;

            $value->module_name = $value->module_id ? '' : 'Other';
            if($value->module_id):
                $module_data = $this->Sitefunction->fetchData("modules",array("module_id"=>$value->module_id),"module_name")[0] ?? "";
                $value->module_name = $module_data->module_name ?? "";
            endif;

			// Process service images
			// @maulik@01112024 - ## show multiple images
			$image_urls = [];
			if ($value->service_image) {
				$images = explode(',', $value->service_image); // Split comma-separated image names
				foreach ($images as $image_name) {
					$image_url = IMAGES_UPLOAD_DISPLAY_PATH . "service_images/" . trim($image_name);
					if (file_exists($image_url)) {
						$image_urls[] = site_url() . $image_url; // Add full URL if image exists
					}
				}
			}
			$value->service_image = $image_urls;
			// echo '<pre>';print_r($value);exit;
			// @maulik@25-11-2024 - ## raise ticket ui changes
			$issue_attach = null;
			if ($value->issue_attachment) {
				$attachment_url = IMAGES_UPLOAD_DISPLAY_PATH . "closure_attachment/" . trim($value->issue_attachment);
				if (file_exists($attachment_url)) {
					$issue_attach = site_url() . $attachment_url; // Add full URL if image exists
				}
			}
			$value->issue_attachment = $issue_attach;
			// end
			// end
			// old
            // $image_url = IMAGES_UPLOAD_DISPLAY_PATH."service_images/".$value->service_image;
            // $value->service_image = $value->service_image && file_exists($image_url) ? site_url().$image_url : "";
			// old end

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

	public function getServiceTicketsApiData($arg)
	{
		// echo '<pre>';print_r($arg);exit;
		$this->db->select("st.id,st.module_id,ur.company_id,st.service_ticket_no,st.service_subject,st.service_type,st.user_id AS raised_by_user_id,ur.email AS raised_by_email,st.user_name AS raised_by,st.service_remark,st.service_image,st.status,st.closed_by,st.closed_remark,st.closed_at,st.created_at,st.issue_attachment,st.is_escalation_send,st.contact_number,st.issue_related_to,st.rating,st.feedback_description,st.feedback_date,st.service_severity,st.service_category,st.reopen_description,st.reopen_images,st.reopen_created_at");
		$this->db->from("service_tickets st");
		$this->db->join("users ur","ur.user_id = st.user_id"); 

		$this->db->where("st.service_ticket_no",$arg['ticket_no']);
		
		// $this->db->where("ur.company_id", $arg['company_id']); 
		$this->db->where("st.deleted_at",NULL);

		//date-range filter parameter apply
		if(!empty($arg['fromdate']) && !empty($arg['todate'])){
			$this->db->where("DATE(st.created_at) BETWEEN '".$arg['fromdate']."' AND '".$arg['todate']."'");
		}

		$this->db->order_by("st.id","desc");
		$res = $this->db->get();
		if(!$res->num_rows() > 0){
			return array();
		}

		$result = $res->result();
		$data = array();
		$current_time = time(); // @maulik@15102024 - ## check if ticket is 48 hours old or not.
		foreach($result as $value):
			// $value->raised_by = $arg['name'];
			$created_time = strtotime($value->created_at);
			$time_diff = ($current_time - $created_time) / 3600; // Calculate time difference in hours
	
			// Add 'is_escalation_show = 1' if ticket is created more than 48 hours ago and status is still pending and escation mail is not send
			$value->is_escalation_show = 0;
			if($value->status == 1 && $time_diff >= 48 && $value->is_escalation_send == 0) {
				$value->is_escalation_show = 1;
			}
			// end
			// @Nilesh@17042026##reopen service ticket status
			$value->is_reopen_data = 0;
			if($value->reopen_description){
				$value->is_reopen_data = 1;
			}

			$value->is_reopen_ticket = 0;
			if($value->is_reopen_data == 0 && in_array($value->status,[2]) && $value->user_id == $arg['user_id']){
				$value->is_reopen_ticket = 1;
			}
			// end @nilesh
			
            if($value->closed_by):
                $closed_user = $this->User->getUserdataFromId($value->closed_by);
                $value->closed_by = $closed_user->name ?? "";
            endif;

            $value->module_name = $value->module_id ? '' : 'Other';
            if($value->module_id):
                $module_data = $this->Sitefunction->fetchData("modules",array("module_id"=>$value->module_id),"module_name")[0] ?? "";
                $value->module_name = $module_data->module_name ?? "";
            endif;

			$value->company_name = '';
			if($value->company_id){
				$company_data = $this->Sitefunction->fetchData("companies",array("company_id"=>$value->company_id),"company_name")[0] ?? "";
                $value->company_name = $company_data->company_name ?? "";
			}

			// Process service images
			// show multiple images
			$image_urls = [];
			if ($value->service_image) {
				$images = explode(',', $value->service_image); // Split comma-separated image names
				foreach ($images as $image_name) {
					$image_url = IMAGES_UPLOAD_DISPLAY_PATH . "service_images/" . trim($image_name);
					if (file_exists($image_url)) {
						$image_urls[] = site_url() . $image_url; // Add full URL if image exists
					}
				}
			}
			$value->service_image = $image_urls;
			$issue_attach = null;
			if ($value->issue_attachment) {
				$attachment_url = IMAGES_UPLOAD_DISPLAY_PATH . "closure_attachment/" . trim($value->issue_attachment);
				if (file_exists($attachment_url)) {
					$issue_attach = site_url() . $attachment_url; // Add full URL if image exists
				}
			}
			$value->issue_attachment = $issue_attach;

			// @Nilesh@17042026##reopen images 
			$reopen_images = [];
			if ($value->reopen_images) {
				$images = explode(',', $value->reopen_images); // Split comma-separated image names
				foreach ($images as $image_name) {
					$image_url = IMAGES_UPLOAD_DISPLAY_PATH . "service_images/" . trim($image_name);
					if (file_exists($image_url)) {
						$reopen_images[] = site_url() . $image_url; // Add full URL if image exists
					}
				}
			}
			$value->reopen_images = $reopen_images;
			// end@nilesh

            $value->status_name = $value->status == 1 ? ($value->is_reopen_data == 1 && $value->is_escalation_send == 0 ? "Reopened" : ($value->is_escalation_send == 1 ? 'Escalated' : 'Pending')) : ((in_array($value->status,[2, 3, 4])) ? 'Completed' : "");

            // $value->status_name = $value->status == 1 ? "Pending" : 'Completed';

            $data[] = $value;

		endforeach;

		return $data;
		
	}
	// @Nilesh@13052026##get list of severity category for dropdown in raise ticket form
	public function getSeverityCategoryList(){
		$this->db->select("sc.category_id,sc.category_name,sv.severity_id,sv.severity_name");
		$this->db->from("service_ticket_severity_category AS sc");
		$this->db->join("service_ticket_severity AS sv","sv.severity_id = sc.severity_id");
		$this->db->where("sc.deleted_at","0000-00-00 00:00:00");
		$this->db->where("sv.deleted_at","0000-00-00 00:00:00");
		$this->db->order_by("(sc.category_name = 'Others') ASC");
		$this->db->order_by("sc.severity_id", "DESC");
		$this->db->order_by("sc.category_name", "ASC");
		$res = $this->db->get();
		if(!$res->num_rows() > 0){
			return array();
		}
		return $res->result();
	}
	// @end@Nilesh

	// @Nilesh@22052026##get service ticket history by ticket number
	public function getServiceTicketHistoryByTicketNo($ticket_no){
		$this->db->select("hs.*,st.service_ticket_no");
		$this->db->from("service_ticket_history hs");
		$this->db->join("service_tickets st","st.id = hs.tickets_id");
		$this->db->where("hs.tickets_id",$ticket_no);
		
		$this->db->where("hs.deleted_at","0000-00-00 00:00:00");
		$this->db->order_by("hs.id","desc");
		$res = $this->db->get();
		if(!$res->num_rows() > 0){
			return array();
		}

		$result = $res->result();
		$data = [];
		foreach($result as $value):
			$reopen_images = [];
			if ($value->reopen_images) {
				$images = explode(',', $value->reopen_images); // Split comma-separated image names
				foreach ($images as $image_name) {
					$image_url = IMAGES_UPLOAD_DISPLAY_PATH . "service_images/" . trim($image_name);
					if (file_exists($image_url)) {
						$reopen_images[] = site_url() . $image_url; // Add full URL if image exists
					}
				}
			}
			$value->reopen_images = $reopen_images;

			$issue_attach = null;
			if ($value->close_images) {
				$attachment_url = IMAGES_UPLOAD_DISPLAY_PATH . "closure_attachment/" . trim($value->close_images);
				if (file_exists($attachment_url)) {
					$issue_attach = site_url() . $attachment_url; // Add full URL if image exists
				}
			}
			$value->close_images = $issue_attach;

			$data[] = $value;

		endforeach;

		return $data;
	}
}

?>