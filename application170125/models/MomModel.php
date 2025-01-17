<?php

Class MomModel extends CI_Model
{
    protected $table_users = 'users';
    protected $table_mom_data = 'mom_data';
    protected $table_mom_persons = "mom_persons";
    protected $table_mom_tasks = "mom_tasks";
    
    
    public function getMomList($array_arg=null)
    {
        $plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        
        $this->db->where("plant_id",$plant_id);
        $this->db->where("module_id",$module_id);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $this->db->order_by("created_at","desc");
        $res = $this->db->get($this->table_mom_data);

        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }
     
    public function getMomListApi($array_arg=null)
    {        
        //$this->db->where("company_id",$array_arg['company_id']);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $this->db->where("(mom_id IN (SELECT mom_id FROM mom_persons WHERE person_id = '".$array_arg['user_id']."') OR user_id = '".$array_arg['user_id']."')");
        $this->db->where("module_id",$array_arg['module_id']);
        $this->db->order_by("created_at","desc");
        $res = $this->db->get($this->table_mom_data);
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function getMomViewApi($mom_id)
    {
        $this->db->where("mom_id",$mom_id);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get($this->table_mom_data);
        if ($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return false;
        }
    }

    public function getMomTaskBymeListApi($array_arg)
    {
        //$this->db->where("company_id",$array_arg['company_id']);
        $this->db->where("user_id",$array_arg['user_id']);
        if(isset($array_arg['module_id'])){
            $this->db->where("module_id",$array_arg['module_id']);
        }
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $this->db->order_by("created_at","desc");
        $res = $this->db->get($this->table_mom_data);
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function getMomPersonsList($mom_id,$type=null)
    {
        $this->db->where("mom_id",$mom_id);
        if($type !=null)
        {
            $this->db->where("person_type",$type);
        }
        $res = $this->db->get($this->table_mom_persons);
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }
    
    public function getMomVendorPersonsList($mom_id,$type=null)
    {
        $this->db->where("mom_id",$mom_id);
        if($type !=null)
        {
            $this->db->where("person_type",$type);
        }
        $this->db->where("flag",'0');
        $res = $this->db->get($this->table_mom_persons);
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }
    
    public function getMomTaskEmployeeList($mom_id)
    {
        $this->db->where("person_type","Employee");
        $this->db->where("mom_id",$mom_id);
        $res = $this->db->get($this->table_mom_persons);
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        } 
    }

    public function getMomTaskTomeListApi($array_arg)
    {
        //$this->db->where("company_id",$array_arg['company_id']);
        //$this->db->where("user_id",$array_arg['user_id']);
        $this->db->where("mom_id IN (SELECT mom_id FROM mom_tasks WHERE task_responsibility_id = '".$array_arg['user_id']."')");
        if(isset($array_arg['module_id'])){
            $this->db->where("module_id",$array_arg['module_id']);
        }

        if(isset($array_arg['todate'])){
            $this->db->where('date_format(created_at,"%Y-%m-%d")', 'CURDATE()', FALSE);    
        }
        
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $this->db->order_by("created_at","desc");
        $res = $this->db->get($this->table_mom_data);
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function getMomTaskToMeViewApi($mom_id,$user_id)
    {
        $this->db->where("task_responsibility_id",$user_id);
        $this->db->where("mom_id",$mom_id);
        $res = $this->db->get($this->table_mom_tasks);
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        } 
    }

    public function getMomTaskList($mom_id)
    {
        $this->db->select("tk.*");
        $this->db->from($this->table_mom_tasks." tk");
        $this->db->where("tk.mom_id",$mom_id);
        $this->db->group_by("tk.mom_task_id");
        $this->db->order_by("tk.created_at","desc");
        $res = $this->db->get($this->table_mom_tasks);
        if ($res->num_rows() > 0){
            $result = $res->result();
            $data = array();
            foreach ($result as $key => $value) {
                $taskuser_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->task_responsibility_id);
                $value->firstname = $taskuser_data->firstname;
                $value->lastname = $taskuser_data->lastname;
                $data[] = $value;
            }
            return $data;
        }else
        {
            return array();
        } 
    }
    
    public function getMomTaskListvendor($mom_id)
    {
        $this->db->select("tk.*");
        $this->db->from($this->table_mom_tasks." tk");
        $this->db->where("tk.mom_id",$mom_id);
        $this->db->where("tk.task_responsibility_id", '0');
        $this->db->group_by("tk.mom_task_id");
        $this->db->order_by("tk.created_at","desc");
        $res = $this->db->get($this->table_mom_tasks);
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        } 
    }

    public function getMomTaskListvendorlogin($mom_id)
    {
        $this->db->select("*");
        $this->db->where("mom_id",$mom_id);
        $this->db->where("deleted_at", '0000-00-00 00:00:00');
        $res = $this->db->get($this->table_mom_tasks);
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        } 
    }

    public function checkTaskStatus($mom_id,$user_id=null)
    {
        $this->db->select('GROUP_CONCAT(mom_task_status) as mom_task_status');
        $this->db->where("mom_id",$mom_id);
        if($user_id !=null){
            $this->db->where("task_responsibility_id",$user_id);
        }
        $res = $this->db->get($this->table_mom_tasks);
        
        if ($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return false;
        } 
    }

    public function UserListMOM($company_id)
    {
        
        $this->db->select("firstname,lastname,user_id,user_role,email");
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $this->db->where("user_status",0);
        $this->db->where("company_id",$company_id);
        $this->db->order_by("created_at","desc");
        $res = $this->db->get("users");

        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function getMomListdatewise($array_arg=null)
    {        
        //$this->db->where("company_id",$array_arg['company_id']);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $this->db->where("(mom_id IN (SELECT mom_id FROM mom_persons WHERE person_id = '".$array_arg['user_id']."') OR user_id = '".$array_arg['user_id']."')");
        $this->db->where("module_id",$array_arg['module_id']);
        $this->db->where('DATE(created_at) >=',$array_arg['fromdate']);
        $this->db->where('DATE(created_at) <=',$array_arg['todate']);
        $this->db->order_by("created_at","desc");
        $res = $this->db->get($this->table_mom_data);
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }
}

?>