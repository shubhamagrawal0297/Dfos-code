<?php 
/**
 * 
 */
class LogModal extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
		// email log data load 
		$this->table_email = 'email_logs';
		$this->column_order_email = array(null, 'id','email_id','company_id','module_id','type','success_flag','created_at');
        $this->column_search_email = array('id','email_id','company_id','module_id','type','success_flag','created_at');


        // cron job log data
		$this->table = 'tbl_cron_job_logs';
		$this->column_order = array(null, 'id','job_id','company_id','created_at');
        $this->column_search = array('id','job_id','company_id','created_at');

        // cron job log data
		$this->table_user = 'users';
		$this->column_order_user = array(null, 'user_id','company_id','firstname','lastname','email','user_type','mobile_number','user_status','gender','created_at');
        $this->column_search_user = array('user_id','company_id','firstname','lastname','email','user_type','user_role','mobile_number','user_status','gender','created_at');

        $this->order = array('id' => 'desc');
        $this->user_order = array('user_id' => 'desc');
	}

	public function getRows($postData){
        $this->get_datatables_query($postData);
        if($postData['length'] != -1){
            $this->db->limit($postData['length'], $postData['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }
    // count all record
    public function countAll($type){
    	if($type == 'job'){
        	$this->db->from($this->table);
    	}else if($type == 'users'){
        	$this->db->from($this->table_user);
			$this->db->where('deleted_at','0000-00-00 00:00:00'); //@kiran@28032025 - Show only active company users
			$this->db->where('company_id IN (SELECT company_id FROM companies WHERE company_status = 0 AND deleted_at = "0000-00-00 00:00:00")');//@kiran@26032025 - Show only active company users
    	}
    	else{
        	$this->db->from($this->table_email);
    	}
        return $this->db->count_all_results();
    }
    // filter count all record
    public function countFiltered($postData){
        $this->get_datatables_query($postData);
        $query = $this->db->get();
        return $query->num_rows();
    }
    private function get_datatables_query($postData){
    	$company_id = $postData['company_id'] ?? 0;
    	$formdate = $postData['formdate'] ?? "";
    	if($company_id){
    		$this->db->where('company_id',$company_id);
    	}
		$this->db->where('company_id IN (SELECT company_id FROM companies WHERE company_status = 0 AND deleted_at = "0000-00-00 00:00:00")');//@kiran@26032025 - Show only active company users
		$this->db->where('deleted_at','0000-00-00 00:00:00'); //@kiran@28032025 - Show only active company users
    	if($formdate){
    		$this->db->where('DATE(created_at)',date('Y-m-d',strtotime($formdate)));
    	}
    	if($postData['type'] == 'job'){
    		$this->db->from($this->table);
	        $i = 0;
	        // loop searchable columns 
	        foreach($this->column_search as $item){
	            if($postData['search']['value']){
	                // first loop
	                if($i===0){
	                    // open bracket
	                    $this->db->group_start();
	                    $this->db->like($item, $postData['search']['value']);
	                }else{
	                    $this->db->or_like($item, $postData['search']['value']);
	                }
	                
	                // last loop
	                if(count($this->column_search) - 1 == $i){
	                    // close bracket
	                    $this->db->group_end();
	                }
	            }
	            $i++;
	        }
	        if(isset($postData['order'])){
	            $this->db->order_by($this->column_order[$postData['order']['0']['column']], $postData['order']['0']['dir']);
	        }else if(isset($this->order)){
	            $order = $this->order;
	            $this->db->order_by(key($order), $order[key($order)]);
	        }
    	}else if($postData['type'] == 'users'){
    		$this->db->from($this->table_user);
	        $i = 0;
	        // loop searchable columns 
	        foreach($this->column_search_user as $item){
	            if($postData['search']['value']){
	                // first loop
	                if($i===0){
	                    // open bracket
	                    $this->db->group_start();
	                    $this->db->like($item, $postData['search']['value']);
	                }else{
	                    $this->db->or_like($item, $postData['search']['value']);
	                }
	                
	                // last loop
	                if(count($this->column_search_user) - 1 == $i){
	                    // close bracket
	                    $this->db->group_end();
	                }
	            }
	            $i++;
	        }
	        if(isset($postData['order'])){
	            $this->db->order_by($this->column_order_user[$postData['order']['0']['column']], $postData['order']['0']['dir']);
	        }else if(isset($this->user_order)){
	            $order = $this->user_order;
	            $this->db->order_by(key($order), $order[key($order)]);
	        }
    	} else{
    		$this->db->from($this->table_email);
	        $i = 0;
	        // loop searchable columns 
	        foreach($this->column_search_email as $item){
	            if($postData['search']['value']){
	                // first loop
	                if($i===0){
	                    // open bracket
	                    $this->db->group_start();
	                    $this->db->like($item, $postData['search']['value']);
	                }else{
	                    $this->db->or_like($item, $postData['search']['value']);
	                }
	                
	                // last loop
	                if(count($this->column_search_email) - 1 == $i){
	                    // close bracket
	                    $this->db->group_end();
	                }
	            }
	            $i++;
	        }
	        if(isset($postData['order'])){
	            $this->db->order_by($this->column_order_email[$postData['order']['0']['column']], $postData['order']['0']['dir']);
	        }else if(isset($this->order)){
	            $order = $this->order;
	            $this->db->order_by(key($order), $order[key($order)]);
	        }
    	}
        
    }
}