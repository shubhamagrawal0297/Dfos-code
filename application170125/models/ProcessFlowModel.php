<?php

Class ProcessFlowModel extends CI_Model
{
    public function listProcessFlow($company_id)
    {
        $this->db->where("company_id",$company_id);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $this->db->order_by("created_at","asc");
        $res = $this->db->get("module_processflow");
        
        if ($res->num_rows() > 0){
            
            $result = $res->result();
            $data = array();

            foreach ($result as $key => $value) {
            	$module_data = $this->CommonConnectionModel->getIdWiseData("modules","module_id",$value->module_id);
            	$value->module_name = $module_data ? $module_data->module_name : "";
            	$data[] = $value;
            }
            return $data;
        }else{
            return array();
        }
    }

    public function processFlowListModules($array_arg)
    {
        

        $this->db->where("company_id",$array_arg->company_id);
        $this->db->where("module_id IN (SELECT module_id FROM module_processflow WHERE company_id = '".$array_arg->company_id."')");
        if(isset($array_arg->module_group_id)){
            $this->db->where("module_group_id",$array_arg->module_group_id);
        }
        $res = $this->db->get("modules");
        
        if ($res->num_rows() > 0){
            $result = $res->result();
            $data = array();
            foreach ($result as $key => $value) {
                $processData = $this->getProcessflowModulwise($value->module_id);
                if($processData){
                    $return_ar = array();
                    $return_ar['module_id'] = $value->module_id;
                    $return_ar['module_name'] = $value->module_name;
                    $return_ar['process_flows'] = $processData;
                    $data[] = (object) $return_ar;
                }
            }
            return $data;
        }else{
            return array();
        }
    }

    function getProcessflowModulwise($module_id){
    	$this->db->where("module_id",$module_id);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $this->db->where("process_status",0);
        $res = $this->db->get("module_processflow");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
}

?>