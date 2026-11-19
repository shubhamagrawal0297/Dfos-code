<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class ActivityLogModel extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function log_activity($data)
    {

        $data["user_id"] = $this->session->userdata("is_user_logged_in")['USER_ID'] ? $this->session->userdata("is_user_logged_in")['USER_ID'] : $data['user_id']; //@kiran@20052025 - modified
        $data["ip_address"] = $this->input->ip_address();
        $data["created_at"] = date("Y-m-d H:i:s");

        $this->db->insert('activity_log', $data);
    }
}
