<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class MaterialSKUController extends REST_Controller {

	public function __construct()
	{  
		parent::__construct();
		$this->load->model('MaterialModel');
        $this->load->model('LocationModel');
        $this->load->model('MaterialReportModel');
        $this->load->model('DigitalTwinModel');
        $techfiles = array();
	}

    public function materialList_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $module_id = trim($this->input->get("module_id"));
        // $module_type = trim($this->input->get("module_type"));

        if(isset($user_id) && $user_id !='')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {
                    $material_list = $this->MaterialReportModel->skuList($decodedToken->company_id); 
                    
                    if(isset($material_list) && $material_list !='false' && !empty($material_list))
                    {
                        $status = "success";
                        $message = "Record found Successfully.";
                        $techfiles = $material_list;
                    }
                    else
                    {
                        $status = EMPTY_STATUS;
                        $message = "Record not found.";
                        $techfiles = array(); 
                    }
                }
                else
                {
                    $status = "invalid";
                    $message = SESSION_EXPIRE_MSG;
                    $techfiles = array();
                }
            }
            else
            {
                $status = "header request failed";
                $message = '';
                $techfiles =  array();
            }
        }
        else
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
        }
        
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }


    public function materialPlanList_get()
    {
        $page_limit = 20;
        $user_id = trim($this->input->get("user_id"));
        $plan_id = trim($this->input->get("plan_id"));
        $module_id = trim($this->input->get("module_id"));
        $offset = trim($this->input->get("offset"));
        $is_more_data = false;

        if(isset($user_id) && $user_id !='')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {
                    $arg = array(
                        'plan_id' => $plan_id,
                        'company_id' => $decodedToken->company_id,
                        // 'module_id' => $module_id,
                        'page_limit' => $page_limit,
                        'offset' => $offset
                    );
                    $material_plan_list = $this->MaterialReportModel->planList($arg);
                    if($offset !==''):
                        if(count($material_plan_list) == $page_limit ){
                            $is_more_data = true;
                        }
                        $offset = count($material_plan_list) + (int) $offset;
                    endif;
                    
                    if(isset($material_plan_list) && $material_plan_list !='false' && !empty($material_plan_list))
                    {
                        $status = "success";
                        $message = "Record found Successfully.";
                        $techfiles = $material_plan_list;
                    }
                    else
                    {
                        $status = EMPTY_STATUS;
                        $message = "Record not found.";
                        $techfiles = array(); 
                    }
                }
                else
                {
                    $status = "invalid";
                    $message = SESSION_EXPIRE_MSG;
                    $techfiles = array();
                }
            }
            else
            {
                $status = "header request failed";
                $message = '';
                $techfiles =  array();
            }
        }
        else
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
        }
        
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles,'offset'=>$offset,'is_more_data' => $is_more_data), 200);
    }

    public function materialAddPlan_post()
    {
        $user_id = trim($this->input->post("user_id"));
        $add_plan_json = $this->input->post('add_plan_json');
        $techfiles = array();
        $is_exist = array();
        
        if(isset($user_id) && $user_id !='' && $add_plan_json !='')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {   
                    if($this->is_json($add_plan_json)){

                        $add_plan_array = json_decode($add_plan_json,true);
                        $sku_id = $add_plan_array["sku_id"];
                        $total_plan_production = $add_plan_array["total_plan_production"];
                        $start_time = '';
                        $start_date = $add_plan_array["start_date"];
                        $end_time = '';
                        $end_date = $add_plan_array["end_date"];
                        $id = $add_plan_array['id'];
                        $is_exist = array();
                        if(!empty($sku_id[0])){
                            foreach ($sku_id as $key => $skuId) {
                                $dataArray = array(
                                    "sku_id" => $skuId,
                                    "total_production_quantity" => !empty($total_plan_production[$key]) ? $total_plan_production[$key] : 0,
                                    "start_time" => !empty($start_time[$key]) ? date('H:i:s',strtotime($start_time[$key])) : '00:00:00',
                                    "start_date" => !empty($start_date[$key]) ? date('Y-m-d',strtotime($start_date[$key])) : '',
                                    "end_time" => !empty($end_time[$key]) ? date('H:i:s',strtotime($end_time[$key])) : '00:00:00',
                                    "end_date" => !empty($end_date[$key]) ? date('Y-m-d',strtotime($end_date[$key])) : '',
                                    "updated_at" => CURRENT_DATETIME,
                                    "company_id" => $decodedToken->company_id
                                );

                                if(!empty($id[$key]) && $id[$key] > 0){
                                    $this->db->group_start()
                                        ->where("(`start_date` <= '$dataArray[end_date]' AND `end_date` >= '$dataArray[end_date]')")
                                        ->or_where("(`start_date` <= '$dataArray[start_date]' AND `end_date` >= '$dataArray[start_date]')")
                                        ->group_end();
                                    $exist =$this->db->get_where('tbl_sku_production_material_planning',array('sku_id' => $skuId, 'id !=' => $id[$key],'deleted_at' => '000-00-00 00:00:00' ))->row_array();
                                    if(!empty($exist)){
                                        $is_exist[] = $skuId;
                                        continue;
                                    }
                                    $this->db->where('id', $id[$key]);
                                    $this->db->update('tbl_sku_production_material_planning', $dataArray);
                                    $status = "success";
                                    $message = "Planning updated Successfully.";
                                    $techfiles = array();
                                    // $this->session->set_flashdata('success', 'Updated succesfully.'); 
                                    // $url = site_url('admin/material/sku/material/production/list');                 
                                }else{
                                    $this->db->group_start()
                                        ->where("(`start_date` <= '$dataArray[end_date]' AND `end_date` >= '$dataArray[end_date]')")
                                        ->or_where("(`start_date` <= '$dataArray[start_date]' AND `end_date` >= '$dataArray[start_date]')")
                                        ->group_end();
                                    $exist =$this->db->get_where('tbl_sku_production_material_planning',array('sku_id' => $skuId,'deleted_at' => '000-00-00 00:00:00'))->row_array();
                                    if(!empty($exist)){
                                        $is_exist[] = $skuId;
                                        continue;
                                    }
                                    $dataArray['created_at'] = CURRENT_DATETIME;

                                    $this->db->insert("tbl_sku_production_material_planning",$dataArray);
                                    $status = "success";
                                    $message = "Planning created Successfully.";
                                    $techfiles = array();
                                }
                            }
                        }
                        else
                        {
                            $status = 'error';
                            $message = 'Please complete all fields1.';
                            $techfiles = array();
                        }

                    }else{
                        $status = "error";
                        $message = "Something went wrong with json.";
                        $techfiles = array(); 
                    }
                }
                else
                {
                    $status = "invalid";
                    $message = SESSION_EXPIRE_MSG;
                    $techfiles = array();
                }
            }
            else
            {
                $status = "header request failed";
                $message = '';
                $techfiles =  array();
            }
        }
        else
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
        }

        if(!empty($is_exist)){
            $status = "success";
            $message = "Some Plan Already Exist";
        }
        
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles,'is_exist'=>$is_exist), 200);
    }

    public function materialDeletePlan_post()
    {
        $user_id = trim($this->input->post("user_id"));
        $plan_id = $this->input->post('plan_id');
        $techfiles = array();
        
        if(isset($user_id) && $user_id !='' && isset($plan_id) && $plan_id !='')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {
                    $update['deleted_at'] = CURRENT_DATETIME;
                    $where['id'] = $plan_id;
                    $where['company_id'] = $decodedToken->company_id;
                    $res = $this->db->update('tbl_sku_production_material_planning',$update,$where);
                    if ($this->db->affected_rows() > 0) {
                        $status = "success";
                        $message = 'Deleted Successfully';
                        $techfiles = array();
                    }
                    else
                    {
                        $status = "error";
                        $message = 'Some error on delete data';
                        $techfiles = array();

                    }   
                }
                else
                {
                    $status = "invalid";
                    $message = SESSION_EXPIRE_MSG;
                    $techfiles = array();
                }
            }
            else
            {
                $status = "header request failed";
                $message = '';
                $techfiles =  array();
            }
        }
        else
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
        }

        if(!empty($is_exist)){
            $status = "success";
            $message = "Some Plan Already Exist";
        }
        
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function digitalTwinUser_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $module_id = trim($this->input->get("module_id"));

        if(isset($user_id) && $user_id !='')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {
                    $arg = array(
                        'module_id' => $module_id,
                        'company_id' => $decodedToken->company_id,
                    );

                    $this->db->select("user_id,firstname,lastname,email");
                    $this->db->where("company_id", $decodedToken->company_id);
                    $this->db->where("deleted_at","0000-00-00 00:00:00");
                    $this->db->where("user_role >",2);
                    $this->db->where("user_role !=",4);
                    // if($array_arg['module_id']){
                    $this->db->where("FIND_IN_SET('".$module_id."',user_modules) !=", 0);
                    $this->db->order_by("created_at","desc");
                    $digitaltwinUsers = $this->db->get("users")->result();
                    // }
                    // $digitaltwinUsers = $this->DigitalTwinModel->digitaltwinUsers($arg);
                    if(isset($digitaltwinUsers) && $digitaltwinUsers !='false' && !empty($digitaltwinUsers))
                    {
                        $status = "success";
                        $message = "Record found Successfully.";
                        $techfiles = $digitaltwinUsers;
                    }
                    else
                    {
                        $status = EMPTY_STATUS;
                        $message = "Record not found.";
                        $techfiles = array(); 
                    }
                }
                else
                {
                    $status = "invalid";
                    $message = SESSION_EXPIRE_MSG;
                    $techfiles = array();
                }
            }
            else
            {
                $status = "header request failed";
                $message = '';
                $techfiles =  array();
            }
        }
        else
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
        }
        
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles,'offset'=>$offset,'is_more_data' => $is_more_data), 200);
    }

    public function productionPlaningMaterial_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $module_id = trim($this->input->get("module_id"));

        if(isset($user_id) && $user_id !='')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {
                    $arg = array(
                        'company_id' => $decodedToken->company_id,
                    );
                    $productionPlaningMaterial = $this->MaterialReportModel->productionPlaningMaterial($arg);
                    if(isset($productionPlaningMaterial) && $productionPlaningMaterial !='false' && !empty($productionPlaningMaterial))
                    {
                        $status = "success";
                        $message = "Record found Successfully.";
                        $techfiles = $productionPlaningMaterial;
                    }
                    else
                    {
                        $status = EMPTY_STATUS;
                        $message = "Record not found.";
                        $techfiles = array(); 
                    }
                }
                else
                {
                    $status = "invalid";
                    $message = SESSION_EXPIRE_MSG;
                    $techfiles = array();
                }
            }
            else
            {
                $status = "header request failed";
                $message = '';
                $techfiles =  array();
            }
        }
        else
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
        }
        
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function materialRequirement_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $module_id = trim($this->input->get("module_id"));

        if(isset($user_id) && $user_id !='')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {
                    $arg = array(
                        'company_id' => $decodedToken->company_id,
                    );

                    $this->db->join('material_subSku as ms','md.materialsubsku_id = ms.materialsubsku_id','left');
                    // $sku_list = $this->db->get_where('materials_description as md',array('md.deleted_at' => '0000-00-00 00:00:00','ms.company_id' => $decodedToken->company_id))->result_array();
                    $sku_list = $this->db->get_where('materials_description as md',array('md.deleted_at' => '0000-00-00 00:00:00'))->result_array();
                    foreach ($sku_list as $value) {
                        $data['sort_sku_list'][$value['materialsubsku_id']][$value['materialtype_id']] = $value;
                        $data['sort_sku_list'][$value['materialsubsku_id']]['name'] = $value['material_sub_sku'];
                        $data['sort_sku_list'][$value['materialsubsku_id']]['code'] = $value['material_sub_sku_code'];
                        $data['sort_sku_list'][$value['materialsubsku_id']]['type'] = $value['material_sub_sku_type'];
                    }

                    $last_row_data = $this->db->select('*')->order_by('id','desc')->get_where('recipe_report',array('company_id' => $decodedToken->company_id))->row();
                    $last_id = $last_row_data->last_id;
                    $this->db->select('rr.*,ms.*,sum(rr.unrestricted) as available_qty,sum(rr.in_quality) as t_in_quality,sum(rr.blocked) as t_blocked')->where(array('rr.last_id' => $last_id))
                    ->join('material_subSku as ms','ms.material_sub_sku_code = rr.material')->group_by('rr.material')
                    ;
                    $material_list = $this->db->get('recipe_report as rr')->result();
                    
                    foreach ($material_list as $value) {
                        $data['material_list'][$value->materialsubsku_id] = $value;
                    }
                    $productionPlaningMaterial = $data;
                    // $productionPlaningMaterial = $this->MaterialReportModel->productionPlaningMaterial($arg);
                    if(isset($productionPlaningMaterial) && $productionPlaningMaterial !='false' && !empty($productionPlaningMaterial))
                    {
                        $status = "success";
                        $message = "Record found Successfully.";
                        $techfiles = $productionPlaningMaterial;
                    }
                    else
                    {
                        $status = EMPTY_STATUS;
                        $message = "Record not found.";
                        $techfiles = array(); 
                    }
                }
                else
                {
                    $status = "invalid";
                    $message = SESSION_EXPIRE_MSG;
                    $techfiles = array();
                }
            }
            else
            {
                $status = "header request failed";
                $message = '';
                $techfiles =  array();
            }
        }
        else
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
        }
        
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    

    function is_json($string,$return_data = false) {
        $data = json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE) ? ($return_data ? $data : TRUE) : FALSE;
    }
}

?>