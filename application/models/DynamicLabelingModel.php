<?php

Class DynamicLabelingModel extends CI_Model
{
    protected $table_dynamic_labels = 'dynamic_labels';
    protected $table_plants = 'plants';
    
    public function getLabelingList($company_id)
    {
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("company_id",$company_id);
        $this->db->order_by("created_at","DESC");
        $res = $this->db->get($this->table_dynamic_labels);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }

    public function dynamicLabelsNew($array_arg){
        $columndataQ = $this->db->query("SELECT dld.dynamiclabel_id,dld.dynamiclabel_name,dld.dynamiclabel_type,dldm.dynamiclabel_modulwise_name,dldm.dynamiclabel_module_id FROM `dynamic_labels_default` dld LEFT JOIN dynamic_labels_modulewise dldm ON (dld.dynamiclabel_id = dldm.dynamiclabel_id AND dldm.module_id = ".$array_arg['module_id'].")");
        return $columndata = $columndataQ->num_rows() > 0 ? $columndataQ->result() : array();
    }
    
    public function getDynamicLablesApi($array_arg){
        if($array_arg['module_id']){
            $columndataQ = $this->db->query("SELECT dld.dynamiclabel_type,IFNULL(dldm.dynamiclabel_modulwise_name,dld.dynamiclabel_name) as dynamiclabel_name FROM `dynamic_labels_default` dld LEFT JOIN dynamic_labels_modulewise dldm ON (dld.dynamiclabel_id = dldm.dynamiclabel_id AND dldm.module_id = ".$array_arg['module_id'].") WHERE dld.dynamiclabel_screen = 'app'");
        }else{
            $columndataQ = $this->db->query("SELECT dld.dynamiclabel_type,dld.dynamiclabel_name FROM `dynamic_labels_default` dld WHERE dld.dynamiclabel_screen = 'app'");
        }
        return $columndata = $columndataQ->num_rows() > 0 ? $columndataQ->result() : array();
    }

    //dynamic labeling like site,plant,area
    public function getDynamicLabelCompany($data){
        //commented 24-6-22 : kiran
        /*$this->db->select("dynamic_label,default_label");
        $res = $this->db->get_where("dynamic_labels_new",$data);
        if(!$res->num_rows() > 0){
            return $this->getDefaultLabels();
        }
        return $res->result();*/

        $default_labels = $this->getDefaultLabels();
        $data_return = array();
        foreach($default_labels as $dlab){
            $this->db->select("dynamic_label,default_label,label_type");
            $this->db->where("company_id",$data['company_id']);
            $this->db->where("default_label",$dlab->default_label);
            $res = $this->db->get("dynamic_labels_new");
            if($res->num_rows() > 0){
                $dynamic_row = $res->row();
                $dlab->dynamic_label = $dynamic_row->dynamic_label;
                $dlab->default_label = $dynamic_row->default_label;
                $dlab->label_type = $dynamic_row->label_type;
            }
            $data_return[] = $dlab;
        }
        return $data_return;
    }
    function getDefaultLabels(){
        $default_ar = array(
            (object) array("default_label"=>"site","dynamic_label"=>"Site","label_type"=>"infra"),
            (object) array("default_label"=>"plant","dynamic_label"=>"Plant","label_type"=>"infra"),
            (object) array("default_label"=>"area","dynamic_label"=>"Area","label_type"=>"infra"),
            (object) array("default_label"=>"resource","dynamic_label"=>"Resource","label_type"=>"infra"),
            (object) array("default_label"=>"subresource","dynamic_label"=>"Sub Resource","label_type"=>"infra"),
            (object) array("default_label"=>"line","dynamic_label"=>"Line","label_type"=>"infra")//@kiran@04042025
        );
        return $default_ar; 
    }

}

?>