<?php

Class CompanyModel extends CI_Model
{
    protected $table_companies = 'companies';

    protected $table_modules = 'modules';
    protected $table_module_linking = 'module_linking';
    protected $table_module_static = 'module_static';
    
    public function __destruct() {  
        $this->db->close();  
    }
    
    public function getCompanyList($table, $list_type = 'all') {
        $filterStatus = $this->input->get('filterStatus');
    
        // Select only necessary columns to reduce data load
        $this->db->select('cm.*, ind.industry_name');
        $this->db->from($this->table_companies . " cm");
        $this->db->join("industries ind", 'ind.industry_id = cm.industry_id', 'inner');
    
        // Filter conditions for deleted and inactive companies
        if ($list_type == 'deleted') {
            $this->db->where('cm.deleted_at', '0000-00-00 00:00:00');
        } elseif ($list_type == 'inActive') {  // Changed to 'elseif' to prevent unnecessary checks
            $this->db->where('cm.deleted_at !=', '0000-00-00 00:00:00');
        }
    
        // Apply filter for company status
        if ($filterStatus == 1) {
            $this->db->where('cm.company_status', 1);
        } else {
            $this->db->where('cm.company_status', 0); 
        }
    
        // Remove group_by for performance optimization
        //$this->db->group_by("cm.company_id"); // Removed
        // @Nilesh@11092026: Added order by company_id in descending order for company list
        $this->db->order_by('cm.company_id', 'DESC');

        // Execute query
        $res = $this->db->get();
    
        // Return results if available
        return ($res->num_rows() > 0) ? $res->result() : false;
    }
    

    public function getCompanyAdminDetail($company_id){
        $this->db->where("company_id",$company_id);
        $this->db->where("user_role",2);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("users");
        if ($res->num_rows() > 0){
            return $res->row();
        }else
        {
            return false;
        }
    }

    public function getCompanyModuleList($company_id)
    {
        

        $this->db->select('mg.company_id,m.*');
        $this->db->from("modules m");
        $this->db->where("m.deleted_at",'0000-00-00 00:00:00');
        $this->db->where("mg.company_id",$company_id);
        $this->db->join("module_groups mg", 'mg.module_group_id = m.module_group_id ');
        $this->db->group_by("m.module_id ");
        $res = $this->db->get($this->table_modules);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }

    }

    public function getCompanyModuleTypeList($company_id)
    {
        

        $this->db->select('*');
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get($this->table_module_static);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }

    }

    public function getCompanyLinkModuleList($company_id)
    {
        $this->db->where('company_id', $company_id);
        $this->db->where('deleted_at', '0000-00-00 00:00:00');

        $res = $this->db->get($this->table_module_linking);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function moduleName($module_id)
    {
        

        $this->db->where('module_id', $module_id);
        $res = $this->db->get('modules');
        
        if ($res->num_rows() > 0)
        {
            return $res->row()->module_name;
        }
        else
        {
            return false;
        }
    }
    
    public function getIdWiseData($table, $fieldname, $id)
    {   
        
        $tablename = 'table_'.$table;
        $this->db->where($fieldname, $id);
        $res = $this->db->get($this->$tablename)->row();
        return $res;
    }
    
    public function getIdWiseDataAllData($table, $fieldname, $id)
    {   
        
        $tablename = 'table_'.$table;
        $this->db->where($fieldname, $id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->select('*');
        $res_login = $this->db->get($this->$tablename);
        if ($res_login->num_rows() > 0)
        {
                return $res_login->result();
        }
        else
        {
                return false;
        }
    }
    public function getJObList($company_id = 0){
        $this->db->select("cj.*,jt.job_url,jt.id as jobid");
        $this->db->from("tbl_company_jobs as cj");
        $this->db->join("tbl_company_job_type as jt","jt.id=cj.job_id");
        $this->db->where("cj.company_id",$company_id);
        $this->db->where("jt.job_status","1");
        $this->db->order_by("cj.created_at","desc");
        $res = $this->db->get();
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