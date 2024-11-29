<?php

Class Signup extends CI_Model
{
    protected $table_users = 'users';
    protected $table_signup_temp = "signup_temp";

    public function checkUserCredential($email, $phone)
    {
        
        $this->db->where("deleted_at","0000-00-00 00:00:00");

        if($email != '' && $phone != ''){
            $this->db->where("(email='".trim($email)."' OR unique_id='".trim($phone)."')");
        }

        if($email != ''){
            $this->db->where("email",trim($email));
        }

        if($phone != ''){
         $this->db->where("unique_id",trim($phone));
        }
        //->where("(email='".trim($email)."' OR unique_id='".trim($phone)."')")
        $res_login = $this->db->get($this->table_users);
        //echo $this->db->last_query();die;
        if ($res_login->num_rows() > 0)
        {
            return $res_login->row();
        }
        else
        {
            return false;
        }
    }

    public function checkUserInTemp($email, $phone)
    {
        /*$this->db
                ->where("(email='".trim($email)."' OR phone='".trim($phone)."')")
                ->where("deleted_at",NULL)*/
        
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        //$this->db->or_where("deleted_at",null);
        if($email != '' && $phone != ''){
            $this->db->where("(email='".trim($email)."' OR phone='".trim($phone)."')");
        }
        else if($email != ''){
            $this->db->where("email",trim($email));
        }

        else if($phone != ''){
         $this->db->where("phone",trim($phone));
        }

        $res_login = $this->db->get($this->table_signup_temp);
        
        if ($res_login->num_rows() > 0)
        {
            return $res_login->row();
        }
        else
        {
            return false;
        }
    }

    public function getUserList()
    {
        $this->db->where("deleted_at",NULL);
        $this->db->order_by("created_at","desc");
        $res = $this->db->get($this->table_signup_temp);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        } 
    }
    
    public function getCompanyList()
    {
        $this->db->select('*');
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("company_status",0);
        $res_login = $this->db->get("companies");
        
        if ($res_login->num_rows() > 0)
        {
            return $res_login->result();
        }
        else
        {
            return array();
        }
    }

    public function getCompanyUserList($company_id)
    {
        $this->db->where("company_id",$company_id);
        $this->db->where("deleted_at",NULL);
        $this->db->order_by("created_at","desc");
        $res = $this->db->get($this->table_signup_temp);
        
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