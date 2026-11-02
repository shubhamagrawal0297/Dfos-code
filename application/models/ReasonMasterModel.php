<?php
Class ReasonMasterModel extends CI_Model
{
    public function getReportModelListFilter($array_arg)
    
    {
        $this->db->select('md.*',false)
            ->from("tbl_mould_planning md")
            ->where("md.company_id",$array_arg['company_id'])
            ->where("md.deleted_at",'0000-00-00 00:00:00');
        if($array_arg['is_limit']){
            $this->db->limit($array_arg['rowperpage'], $array_arg['start']);
        }
        if(!empty($array_arg['searchValue'])){
            $this->db->group_start();
            $this->db->like('md.mould_id',$array_arg['searchValue'] );
            $this->db->or_like('md.mould_name', $array_arg['searchValue']); 
            $this->db->or_like('md.sap_code', $array_arg['searchValue']); 
            // $this->db->or_like('CONCAT(ur.firstname," ",ur.lastname)', $array_arg['searchValue']);
            // $this->db->or_like("date_format(fa.created_at, '%d/%m/%Y')", $array_arg['searchValue']);
            $this->db->group_end();
        }
        $this->db->order_by("md.created_at","desc");
        $res = $this->db->get();
        if($array_arg['is_total']){
            return $res->num_rows();
        }

        if ($res->num_rows() > 0){
            $data = $res->result();

            // echo "<pre>";print_r($data);exit;

            $result = array();
            foreach ($data as $key => $value) {
                $value->sr_no = $key + 1;
                $modelqrpath = QR_CODE_PATH."models/".$value->model_qrcode;
                $value->model_qrcode = file_exists($modelqrpath) ? site_url().$modelqrpath : '';

                if($value->sap_code_qrcode != ''){
                    $sapqrpath = QR_CODE_PATH."models/".$value->sap_code_qrcode;
                    $value->sap_code_qrcode = file_exists($sapqrpath) ? site_url().$sapqrpath : '';
                }else{
                    $value->sap_code_qrcode = "";
                }

                if($value->model_image != ""){
                    $modelImage = IMAGES_UPLOAD_DISPLAY_PATH . "model_image/" . $value->model_image;
                    $value->model_image = file_exists($modelImage) ? site_url().$modelImage : '';
                }else{
                    $value->model_image = "";
                }

                $location_name = "";
				if (!empty($value->resource_ids)) {
					$location_name = $this->db->query("SELECT GROUP_CONCAT(location_name) AS location_name FROM locations WHERE location_id IN(" . $value->resource_ids . ") AND planning_required_status = 1 ")->row()->location_name ?? "";
			    }
                $value->location_name = $location_name;
                $result[] = $value;
            }
            return $result;
        }else{
            return array();
        }
    }
    // @Nilesh @14/02/2024 get model qr_code data 
    public function get_model_qr_data($company_id,$limit,$offset,$mould_id = ""){
        $this->db->select("*");
        $this->db->from("tbl_mould_planning");
        $this->db->where("company_id",$company_id);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');

        if(!empty($mould_id)){
            $array_mould_ids = explode(",",$mould_id);
            $this->db->where_in('mould_id', array_filter($array_mould_ids)); // List of machine_ids to update
        }

        // $this->db->where("model_qrcode IS NOT NULL");
        if($limit > 0 && $offset >= 0){
            $this->db->limit($limit, $offset);
        }
        $this->db->order_by("created_at","desc");
        $res = $this->db->get();
        $result =  $res->num_rows() > 0 ? $res->result() : array();
        $response_array = array();
        foreach ($result as $value) {
            // $modelqrpath = QR_CODE_PATH."models/".$value->model_qrcode;
            // $value->model_qrcode = !empty($value->model_qrcode) && file_exists($modelqrpath) ? site_url().$modelqrpath : "";
            

            $modelqrpath = QR_CODE_PATH."models/".$value->model_qrcode;
            $value->model_qrcode = file_exists($modelqrpath) ? site_url().$modelqrpath : '';

            $location_name = "";
            if (!empty($value->resource_ids)) {
                $location_name = $this->db->query("SELECT GROUP_CONCAT(location_name) AS location_name FROM locations WHERE location_id IN(" . $value->resource_ids . ")")->row()->location_name ?? "";
            }
            $value->location_name = $location_name;
            $response_array[] = $value;
        }
        return $response_array;
    }
}