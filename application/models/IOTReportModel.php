<?php 
class IOTReportModel extends CI_Model
{
	function __construct()
	{
		parent::__construct();
		$this->order = array("id"=>"desc");
	}
	public function get_row_data($array_arg){
		if($this->db->table_exists($array_arg['table'])){
			$this->row_query($array_arg);
	        if($array_arg['length'] != -1){
	            $this->db->limit($array_arg['length'], $array_arg['start']);
	        }
	        $query = $this->db->get();
	        // echo $this->db->last_query();exit();
	        return $query->result();
		}else{
			return array();
		}
	}
	public function row_query($post){
		if($this->db->table_exists($post['table'])){
			$dbColumns = array();
			if(!empty($post['columns_list'])){
				foreach ($post['columns_list'] as $column) {
					if ($this->db->field_exists($column, $post['table'])) {
						$dbColumns[] = $column;
					}
				}
			}
			if(!empty($dbColumns)){
				$this->db->select(implode(",", $dbColumns));
			}
	    	if(!empty($post['fromdate'])){
	    		$this->db->where('DATE(created_at)  >=',date('Y-m-d',strtotime($post['fromdate'])));
	    	}
	    	if(!empty($post['todate'])){
	    		$this->db->where('DATE(created_at)  <= ',date('Y-m-d',strtotime($post['todate'])));
	    	}
			$this->db->from($post['table']);
	        $i = 0;
	        // loop searchable columns 
	        if(!empty($dbColumns)){
	        	foreach($dbColumns as $item){
		            if($post['search']['value']){
		                // first loop
		                if($i===0){
		                    // open bracket
		                    $this->db->group_start();
		                    $this->db->like($item, $post['search']['value']);
		                }else{
		                    $this->db->or_like($item, $post['search']['value']);
		                }
		                // last loop
		                if(count($dbColumns) - 1 == $i){
		                    // close bracket
		                    $this->db->group_end();
		                }
		            }
		            $i++;
		        }
	        }
	        if(isset($post['order']) && !empty($dbColumns)){
				$orderColumnIndex = $post['order']['0']['column'];
				$orderColumn = $post['columns_list'][$orderColumnIndex] ?? '';
				if ($orderColumn !== '' && in_array($orderColumn, $dbColumns, true)) {
	            	$this->db->order_by($orderColumn, $this->productionOrderDir($post['order']['0']['dir'] ?? ''));
				} else if(isset($this->order)){
		            $order = $this->order;
		            $this->db->order_by(key($order), $order[key($order)]);
		        }
	        }else if(isset($this->order)){
	            $order = $this->order;
	            $this->db->order_by(key($order), $order[key($order)]);
	        }
		}else{
			return false;
		}
		
	}
	public function row_count($array_arg){
		if($this->db->table_exists($array_arg['table'])){
			if(!empty($array_arg['fromdate'])){
	    		$this->db->where('DATE(created_at)  >=',date('Y-m-d',strtotime($array_arg['fromdate'])));
	    	}
	    	if(!empty($array_arg['todate'])){
	    		$this->db->where('DATE(created_at)  <= ',date('Y-m-d',strtotime($array_arg['todate'])));
	    	}
        	$this->db->from($array_arg['table']);
        	return $this->db->count_all_results();
		}else{
			return false;
		}
    }
    public function row_count_filter($postData){
    	if($this->db->table_exists($postData['table'])){
    		$this->row_query($postData);
        	$query = $this->db->get();
        	return $query->num_rows();
    	}else{
    		return false;
    	}
        
    }
    public function get_production_data($array_arg){
		// form_via_form_main_audit_answers
		$this->production_query($array_arg);
        if($array_arg['length'] != -1){
            $this->db->limit($array_arg['length'], $array_arg['start']);
        }
        $query = $this->db->get();
        return $query->num_rows() > 0 ? $query->result() : array();
	}
	public function production_query($post){
		// if(!empty($post['columns_list'])){
			// $this->db->select(implode(",", $post['columns_list']));
		// }
		$this->db->select("fvf_main_audit_id,fvf_main_form_id,fvf_main_field_id,section_repeat_id");
		$this->db->from('form_via_form_main_audit_answers');
		$this->db->where("fvf_main_form_id",$post['fvf_main_form_id']);
        if(!empty($post['location_id'])){
            $this->db->where_in("location_id",$post['location_id']);
        }
        if(!empty($post['product_type'])){
            $this->db->where_in("answer",$post['product_type']);
        }
        if(!empty($post['fromdate']) && $post['fromdate'] != ''){
            $this->db->where('DATE(created_at)',$post['fromdate']);
        }
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("created_at","desc");
        $this->db->group_by("fvf_main_audit_id,section_repeat_id");
        $dbColumns = $this->productionColumns($post['columns_list'] ?? array());
        $i = 0;
        if(!empty($dbColumns) && !empty($post['search']['value'])){
        	foreach($dbColumns as $item){
                if($i===0){
                    $this->db->group_start();
                    $this->db->like($item, $post['search']['value']);
                }else{
                    $this->db->or_like($item, $post['search']['value']);
                }
                if(count($dbColumns) - 1 == $i){
                    $this->db->group_end();
                }
	            $i++;
	        }
        }
        if(isset($post['order']['0']['column'])){
            $orderColumn = $post['columns_list'][$post['order']['0']['column']] ?? '';
            if ($orderColumn !== '' && in_array($orderColumn, $dbColumns, true)) {
                $this->db->order_by($orderColumn, $this->productionOrderDir($post['order']['0']['dir'] ?? ''));
            }
        }
        // else if(isset($this->order)){
            // $order = $this->order;
            // $this->db->order_by(key($order), $order[key($order)]);
        // }
	}
	public function production_count($post){
    	$this->db->from('form_via_form_main_audit_answers');
    	$this->db->where("fvf_main_form_id",$post['fvf_main_form_id']);
        if(!empty($post['location_id'])){
            $this->db->where_in("location_id",$post['location_id']);
        }
        if(!empty($post['product_type'])){
            $this->db->where_in("answer",$post['product_type']);
        }
        if(!empty($post['fromdate']) && $post['fromdate'] != ''){
            $this->db->where('DATE(created_at)',$post['fromdate']);
        }
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("created_at","desc");
        $this->db->group_by("fvf_main_audit_id,section_repeat_id");
    	return $this->db->count_all_results();
    }
    public function production_count_filter($postData){
        $this->production_query($postData);
        $query = $this->db->get();
        return $query->num_rows();
    }
    public function get_quarter($quater_type = "countbool"){
    	$this->db->select("table_id,qtr_year,qtr_q,table_name_quarter_name,concat('plc_floattable_' , qtr_year , '_' , qtr_q , '_' , qtr_year) AS que,concat('processed_', qtr_q , '_' , qtr_year) as qua_table");
    	$this->db->from("plc_floattable_table_list");
    	$this->db->where("table_type",$quater_type);
    	$this->db->group_by("qtr_year,qtr_q");
    	$res = $this->db->get();
    	return $res->num_rows() > 0 ? $res->result() : array();
    }
    public function get_actual_score($array_arg){
    	$location_id = (int) ($array_arg['location_id'] ?? 0);
    	$tag_id = (int) ($array_arg['tag_id'] ?? 0);
    	$quarter_table = $array_arg['quarter_table'] ?? '';
    	if ($location_id <= 0 || $tag_id <= 0) {
    		return 0;
    	}
    	if ($quarter_table === 'current_q') {
    		$table_name = 'plc_floattable_' . $location_id . '_countbool';
    	} elseif (is_string($quarter_table) && preg_match('/^processed_q([1-4])_([0-9]{4})$/', $quarter_table, $quarter_match)) {
    		$table_name = 'plc_floattable_' . $location_id . '_processed_q' . (int) $quarter_match[1] . '_' . (int) $quarter_match[2];
    	} else {
    		return 0;
    	}
    	$column_name = 'tag' . $tag_id;
    	if (!$this->db->table_exists($table_name) || !$this->db->field_exists($column_name, $table_name)) {
    		return 0;
    	}
    	$sql = 'SELECT SUM(' . $column_name . ') AS total_production FROM ' . $table_name;
    	$binds = array();
    	if (($array_arg['date_mode'] ?? '') === 'timestamp') {
    		$sql .= ' WHERE TIMESTAMP(created_at) BETWEEN ? AND ?';
    		$binds = array($array_arg['range_start'], $array_arg['range_end']);
    	} elseif (($array_arg['date_mode'] ?? '') === 'date') {
    		$sql .= ' WHERE DATE(created_at) BETWEEN ? AND ?';
    		$binds = array($array_arg['range_start'], $array_arg['range_end']);
    	}
    	$res = $this->db->query($sql, $binds);
    	if ($res->num_rows() > 0) {
    		return $res->row()->total_production;
    	}
    	return 0;
    }

    private function productionColumns($columns)
    {
    	$allowed = array();
    	if (!is_array($columns)) {
    		return $allowed;
    	}
    	foreach ($columns as $column) {
    		$column = (string) $column;
    		if ($column !== '' && $this->db->field_exists($column, 'form_via_form_main_audit_answers')) {
    			$allowed[] = $column;
    		}
    	}
    	return $allowed;
    }

    private function productionOrderDir($dir)
    {
    	return strtolower((string) $dir) === 'asc' ? 'ASC' : 'DESC';
    }
}