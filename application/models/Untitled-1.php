if(!$arg['module_id']){ //condition added by @mitesh@19072024
            return [];
        }
        $this->db->select("global_tag_id,global_tag_name");
        //$this->db->where("module_id",$arg['module_id']);
        //$this->db->where_in('module_id',$arg['module_id']);//@pravesh@13062024-Multiple selection of module in Tag creations
        $this->db->where("FIND_IN_SET({$arg['module_id']}, module_id)", null, false);//@kiran@19062024 - Tag assigned to multiple module
        $this->db->where("global_tag_type",'checksheet');
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("global_tags");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }