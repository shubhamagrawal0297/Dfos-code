<?php

Class ChatModel extends CI_Model
{
    protected $table_users = "users";
    protected $table_chats = "chats";

    public function getCompanyWiseChatUserList($company_id,$user_id)
    {

        /*$this->db->select("*");
        $this->db->where("company_id",$company_id);
        $this->db->where("user_id !=",$user_id);
        $this->db->where("user_status",0);
        $res = $this->db->get($this->table_users);*/
        
        $res = $this->db->query('SELECT other, message, created_at, deleted_at, url FROM (
                            SELECT id, message, created_at, deleted_at, from_id as other, url FROM '.$this->table_chats.' WHERE to_id = '.$user_id.'
                            UNION
                            SELECT id, message, created_at, deleted_at, to_id, url FROM '.$this->table_chats.' WHERE from_id = '.$user_id.'
                             order by id desc
                            ) as x
                            group by other
                            UNION
                            SELECT user_id, "", "", "", "" FROM '.$this->table_users.' 
                            WHERE company_id = 1 AND 
                            user_id != '.$user_id.' AND 
                            user_status = 0 AND 
                            user_id NOT IN(
                                SELECT other FROM (
                                    SELECT id, message, created_at, deleted_at, from_id as other, url FROM '.$this->table_chats.' WHERE to_id = '.$user_id.'
                                    UNION
                                    SELECT id, message, created_at, deleted_at, to_id, url FROM '.$this->table_chats.' WHERE from_id = '.$user_id.'
                                ) as x
                                group by other
                            )
                            order by created_at desc
                        ');

        //print_r($data);die();
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        } 
    }
    
    public function getLatestChatMsgForUser($otherUser_id, $user_id)
    {
        $this->db->select("*");
        $this->db->where('created_at !=', 'NULL');
        $this->db->where("(from_id = $user_id AND to_id = $otherUser_id )",NULL, FALSE);
        $this->db->or_where("(from_id = $otherUser_id AND to_id = $user_id )",NULL, FALSE);
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        $res = $this->db->get($this->table_chats);
        //echo $this->db->last_query();//die();
        if ($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return false;
        } 
    }

    public function getChatListBtwUsers($user_id, $otherUser_id, $offset = 0)
    {
        $this->db->select("*");
        $this->db->where('created_at !=', 'NULL');
        $this->db->where("(from_id = $user_id AND to_id = $otherUser_id )",NULL, FALSE);
        $this->db->or_where("(from_id = $otherUser_id AND to_id = $user_id )",NULL, FALSE);
        $this->db->order_by('id', 'DESC');
        //$this->db->limit(10, $offset);
        $res = $this->db->get($this->table_chats);
        //echo $this->db->last_query();//die();
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function getUnreadCountChatUser($user_id, $otherUser_id = '')
    {
        $this->db->select('count(*) as cnt');
        $this->db->where("to_id", $user_id);
        if($otherUser_id){
            $this->db->where("from_id", $otherUser_id);    
        }
        $this->db->where("status",0);
        $res = $this->db->get($this->table_chats)->row();
        return $res->cnt;
    }

    public function readChatBtwUser($user_id, $otherUser_id)
    {
        $data = array( 
            'status'  => 1,
        );
        $this->db->where('to_id', $user_id);
        $this->db->where('from_id', $otherUser_id);
        $this->db->update($this->table_chats, $data);
        return true;
    }
    
    /*public function chatMsgDelete()
    {
        
    }
    
    public function chatMsgReload()
    {
        
    }*/
    
}

?>