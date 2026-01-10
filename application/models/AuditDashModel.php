<?php

Class AuditDashModel extends CI_Model
{
    protected $table_checksheet_audits = 'checksheet_audits';
    protected $table_checksheet_approvers = 'checksheet_approvers';
    protected $table_users = "users";

    public function getUserAuthToken($user_id)
    {
        

        $this->db->select("Authorization,user_id,email");
        $this->db->where('deleted_at','0000-00-00 00:00:00');//@kiran@15072025 - User not able to log production while scanning the qr amber //Validate is user available
    	$this->db->where("user_id",$user_id);
        $res = $this->db->get($this->table_users);
        
        if ($res->num_rows() > 0)
        {
            $Authorization = $res->row()->Authorization;
            
            if(!$Authorization)
            {
                // Save Token
                $tokenArg = array("user_id"=>$res->user_id,"email"=>$res->email,"timestamp"=>now());
                $token = $this->User->saveGenerateJwtToken($tokenArg);

                return $token;
            }
            else
            {
                return $Authorization;
            }
        }
        else
        {
            return false;
        }  
    }
    
    public function getAuditDetail($audit_id)
    {
        $this->db->where("audit_id", $audit_id);
        $res_login = $this->db->get($this->table_checksheet_audits);

        if ($res_login->num_rows() > 0)
        {
            $res = $res_login->row();

            $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$res->task_responsibility_id);
            if($user_data !=''){
                $res->task_responsibility_id = $user_data->firstname." ".$user_data->lastname;
            }

            return $res;
        }
        else
        {
            return false;
        }


    }
}

?>