<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class MaterialController extends REST_Controller {

	public function __construct()
	{  
		parent::__construct();
		$this->load->model('MaterialModel');
                $this->load->model('LocationModel');
                $techfiles = array();
	}

    public function mmLocationList_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $module_id = trim($this->input->get("module_id"));
        $module_type = trim($this->input->get("module_type"));

        if(isset($user_id) && $user_id !='' && $module_id)
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {
                    $decodedToken->module_id = $module_id;
                    $decodedToken->module_type = $module_type;
                    
                    $location_data = $this->MaterialModel->getMaterialLocationListApi($decodedToken);
                    
                    if(isset($location_data) && $location_data !='false' && !empty($location_data))
                    {
                        $status = "success";
                        $message = "Record found Successfully.";
                        $techfiles = $location_data;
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

    public function materialList_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $location_id = trim($this->input->get("location_id"));
        $module_id = trim($this->input->get("module_id"));

        if(isset($user_id) && $user_id !='' && $location_id !="" && $module_id)
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {
                    $array_arg = array("location_id"=>$location_id,"module_id"=>$module_id);
                    $material_data = $this->MaterialModel->getMaterialListLocationWise($array_arg);
                      //print($material_data); die;
                    if($material_data !='false' && !empty($material_data))
                    {
                        $data = array();

                        foreach ($material_data as $key => $value) {
                            $available_stock_data = $this->MaterialModel->getAvailableStockMaterialWise($value->material_id);
                            $value->available_stock = $available_stock_data->available_stock;
                            $last_stock_data = $this->MaterialModel->getLastUpdatedStockMaterialValue($value->material_id);
                            $value->last_updated_stock = $last_stock_data !='' ? $last_stock_data->last_available_stock : "";
                            $value->consume = $available_stock_data !='' ? $available_stock_data->consume : "";
                            $value->last_updated_date = $last_stock_data !='' ? $last_stock_data->material_updated_date : "";
                            $materialtype_data = $this->Sitefunction->getIdWiseData("material_types","materialtype_id",$value->materialtype_id);
                            $value->material_type = $materialtype_data ? $materialtype_data->material_type : "";
                            $data[] = $value;
                        }

                        $status = "success";
                        $message = "Record found Successfully.";
                        $techfiles = $data;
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

    public function materialStockInsert_post()
    {
    	$user_id = trim($this->input->post("user_id"));
        $location_id = trim($this->input->post("location_id"));
        $available_stock_json = trim($this->input->post("available_stock_json"));
       
        if(isset($user_id) && $user_id !='' && $location_id !='' && $available_stock_json !='')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {   
                    if($this->is_json($available_stock_json)){

                       $available_stock_array = json_decode($available_stock_json);
                        
                        foreach ($available_stock_array as $key => $value) {

                            $available_stock_data = $this->MaterialModel->getAvailableStockMaterialWise($value->material_id);
                            $value->available_stock = $available_stock_data->available_stock;
                            
                            $consume = $value->available_stock - $value->available_stock_value;

                            $material_map = $this->MaterialModel->getMaterialMapid($value->material_id,$location_id);
                            $material_map_id = $material_map->material_map_id;


                            $data_insert = array(
                                'material_id'   => $value->material_id,
                                'material_map_id'   => $material_map_id,
                                'available_stock'    => $value->available_stock_value,
                                'last_available_stock'    => $value->available_stock,
                                'user_id'=>$user_id,
                                'consume'=>$consume,
                                'material_updated_date'   => CURRENT_DATETIME,
                                'created_at'=>CURRENT_DATETIME,
                            );
                            $inserted_id = $this->MaterialModel->insertORupdateMaterialStock($data_insert);
                        }
    	                
                        if($inserted_id)
                        {
                            $status = "success";
                            $message = "Material inserted Successfully.";
                            $techfiles = array($location_id);
                        }
                        else
                        {
                            $status = "error";
                            $message = "Something went wrong.";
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
        
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function materialInsert_post()
    {
        $user_id = trim($this->input->post("user_id"));
        $material_name = trim($this->input->post("material_name"));
        $materialtype_id = trim($this->input->post("materialtype_id"));
        $unit = trim($this->input->post("unit"));
        $plant_id = trim($this->input->post("plant_id"));
        $initial_quantity = trim($this->input->post("initial_quantity"));
        $minimum_quantity = trim($this->input->post("minimum_quantity"));
        $maximum_quantity = trim($this->input->post("maximum_quantity"));
        $material_code = trim($this->input->post("material_code"));
        $supplier_name = trim($this->input->post("supplier_name"));
        $supplier_address = trim($this->input->post("supplier_address"));
        $lead_time = trim($this->input->post("lead_time"));
        $contact_person = trim($this->input->post("contact_person"));
        $contact_no = trim($this->input->post("contact_no"));
        $consumption = trim($this->input->post("consumption"));
        $avg_consumption = trim($this->input->post("avg_consumption"));

        if(isset($user_id) && $user_id !='' && $materialtype_id !='' && $material_name !='')
        {
            $headers = $this->input->request_headers();


                    $insert_data = array(
                    "material_name"=>$material_name,
                    "plant_id"=>$plant_id,
                    "materialtype_id"=>$materialtype_id,
                    "unit"=>$unit,
                    "minimum_quantity"=>$minimum_quantity,
                    "maximum_quantity"=>$maximum_quantity,
                    "material_code"=>$material_code,
                    "supplier_name"=>$supplier_name,
                    "supplier_address"=>$supplier_address,
                    "lead_time"=>$lead_time,
                    "contact_person"=>$contact_person,
                    "contact_no"=>$contact_no,
                    "consumption"=>$consumption,
                    "avg_consumption"=>$avg_consumption,
                    "user_id"=>$user_id,
                    "created_at"=>CURRENT_DATETIME,
                );

                    $inserted_id = $this->Sitefunction->insertData("materials",$insert_data);
                    
                    if($inserted_id)
                    {   

                        $data_insert = array(
                           'material_id'  => $inserted_id,
                           'available_stock'  => $initial_quantity,
                           'user_id'=>$user_id,
                           'material_updated_date' => CURRENT_DATETIME,
                           'created_at'=>CURRENT_DATETIME
                                );
                        $insert_id = $this->MaterialModel->insertORupdateMaterialStock($data_insert);

                        $insert_data = array(
                            "quantity"=>$initial_quantity,
                            "user_id"=>$user_id,
                            "flag"=>'1',
                             "material_id" => $inserted_id,
                             );
                          $inserted_store_id = $this->Sitefunction->insertData("material_store",$insert_data);

                        $status = "success";
                        $message = "Material Inserted Successfully.";
                        $techfiles = array($inserted_id);
                    }
                    else
                    {
                        $status = "error";
                        $message = "Something went wrong.";
                        $techfiles = array(); 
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

    public function materialMapInsert_post()
    {
        $user_id = trim($this->input->post("user_id"));
        $material_id = trim($this->input->post("material_id"));
        $department_id = trim($this->input->post("department_id"));
        $location_id = trim($this->input->post("location_id"));
        $plant_id = trim($this->input->post("plant_id"));
        $allocated_quantity = trim($this->input->post("allocated_quantity"));
        
        if(isset($user_id) && $user_id !='' && $material_id !='' && $plant_id !='')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {   
                    $insert_data = array(
                    "material_id"=>$material_id,
                    "department_id"=>$department_id,
                    "location_id"=>$location_id,
                    "plant_id"=>$plant_id,
                    "allocated_quantity"=>$allocated_quantity,
                    "user_id"=>$user_id,
                    "created_at"=>CURRENT_DATETIME,
                    );

                    $inserted_id = $this->Sitefunction->insertData("material_maps",$insert_data);
                         
                         $data_insert = array(
                                'material_id'  => $material_id,
                                'material_map_id'  => $inserted_id,
                                'available_stock'    => $allocated_quantity,
                                'last_available_stock'    => '0',
                                'user_id'=>$user_id,
                                'material_updated_date'   => CURRENT_DATETIME,
                                'created_at'=>CURRENT_DATETIME
                            );
                            $insert_id = $this->MaterialModel->insertORupdateMaterialStock($data_insert);
                    
                    if($inserted_id)
                    {
                        $status = "success";
                        $message = "Map inserted Successfully.";
                        $techfiles = array("material_map_id"=>$inserted_id);
                    }
                    else
                    {
                        $status = "error";
                        $message = "Something went wrong.";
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
            $message = 'Please completee all fields.';
            $techfiles = array();
        }
        
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function MaterialTypeList_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $module_id = trim($this->input->get("module_id"));
        $plant_id = trim($this->input->get("plant_id"));

        if(isset($user_id) && $user_id !='' && $module_id)
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {
                    
                    $material_type_list = $this->MaterialModel->MaterialtypeList($plant_id,$module_id);
                    
                    if(isset($material_type_list) && $material_type_list !='false' && !empty($material_type_list))
                    {
                        $status = "success";
                        $message = "Record found Successfully.";
                        $techfiles = $material_type_list;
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
   

    public function CreateMaterialList_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $module_id = trim($this->input->get("module_id"));
        $company_id = trim($this->input->get("company_id"));

        if(isset($user_id) && $user_id !='' && $module_id)
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {
                    
                    $array_arg = array("company_id"=>$company_id,"module_id"=>$module_id);
                    $material_list = $this->MaterialModel->getMaterialList($array_arg);;
                    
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

        public function MaterialstoreList_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $module_id = trim($this->input->get("module_id"));

        if(isset($user_id) && $user_id !='' && $module_id)
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {
                    $company_id = $decodedToken->company_id;
                    // $array_arg = array("company_id"=>$company_id,"module_id"=>$module_id);
                    // $material_list = $this->MaterialModel->getMaterialList($array_arg);

                    //$material_list = $this->MaterialModel->getMaterialListLimit("materials_new","company_id",$company_id);
                    $material_list = $this->MaterialModel->getmapmoduleAllData($module_id);


                    
                    if(isset($material_list) && $material_list !='false' && !empty($material_list))
                    {   
                       $data = array();

                        foreach ($material_list as $key => $value) {

                            unset($value->department_id);
                            unset($value->location_id);
                            //unset($value->initial_quantity);
                            unset($value->subresource_id);
                            unset($value->plant_id);
                            unset($value->updated_at);
                            unset($value->deleted_at);
                            unset($value->site_id);
                            unset($value->consumption);
                            unset($value->avg_consumption);
                            unset($value->minimum_quantity);
                            unset($value->maximum_quantity);
                            unset($value->supplier_name);
                            unset($value->supplier_address);
                            unset($value->lead_time);
                            unset($value->contact_person);
                            unset($value->contact_no);
                            $materialtype_id = $value->materialtype_id;
                             
                            $materials_data = $this->Sitefunction->getIdWiseData("materials_new","material_id",$value->material_id); 
                            $materialtype_data = $this->Sitefunction->getIdWiseData("material_types","materialtype_id",$materials_data->materialtype_id);
                            $value->material_type = $materialtype_data ? $materialtype_data->material_type : "";

                             $material_data = $this->Sitefunction->getIdWiseData("material_maps","material_id",$value->material_id);
                             if($material_data)
                             { 
                               $location_id = $material_data->location_id;
                             }
                                
                               if($location_id && $location_id != '')
                                  {  
                                    $location = $this->LocationModel->getSelectedlocation($location_id); 
                                     $value->location_name = $location->location_name;
                                  }
                              $totalqty = $this->MaterialModel->totalquantity($value->material_id); 
                              $total_quantity = $totalqty + $value->initial_quantity;
                              $value->total_quantity =  $total_quantity;

                               $totalconsumeqty = $this->MaterialModel->totalconsumequantity($value->material_id);
                               if(!$totalconsumeqty)
                               {
                                  $totalconsumeqty = '0';
                               }
                              $value->total_consume_quantity = $totalconsumeqty;

                              $value->total_available_quantity = strval( $total_quantity - $totalconsumeqty ) ; 

                              $value->total_quantity = $value->initial_quantity;
                            
                            $data[] = $value;
                        }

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

    public function MaterialMapList_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $module_id = trim($this->input->get("module_id"));
        $company_id = trim($this->input->get("company_id"));

        if(isset($user_id) && $user_id !='' && $module_id)
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {
                    
                    $array_arg = array("company_id"=>$company_id,"module_id"=>$module_id);
                    $material_list = $this->MaterialModel->getMaterialmapList($array_arg);;
                    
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

    public function materialTypeInsert_post()
    {
        $user_id = trim($this->input->post("user_id"));
        $plant_id = trim($this->input->post("plant_id")); 
        $module_id = trim($this->input->post("module_id"));
        $material_type = trim($this->input->post("material_type"));
        
        if(isset($user_id) && $user_id !='' && $module_id !='' && $material_type !='')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {   
                    $insert_data = array(
                    "user_id"=>$user_id,
                    "plant_id"=>$plant_id,     
                    "module_id"=>$module_id,
                    "material_type"=>$material_type,
                    "created_at"=>CURRENT_DATETIME,
                    );
                    $inserted_id = $this->Sitefunction->insertData("material_types",$insert_data);
                    
                    if($inserted_id)
                    {
                        $status = "success";
                        $message = "Materials Type inserted Successfully.";
                        $techfiles = array("material_type_id"=>$inserted_id);
                    }
                    else
                    {
                        $status = "error";
                        $message = "Something went wrong.";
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
            $message = 'Please completee all fields.';
            $techfiles = array();
        }
        
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function materialQuantityInsert_post()
    {   
        $user_id = trim($this->input->post("user_id"));
        $flag = trim($this->input->post("flag"));
        $material_data_json = trim($this->input->post("material_data_json"));

        if(isset($user_id) && $user_id !='' && $material_data_json !='')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {     
                    if($this->is_json($material_data_json)){

                       $material_data_array = json_decode($material_data_json);
                                                    
                        foreach ($material_data_array as $key => $value) {

                            $data_insert = array(
                            "user_id"=>$user_id,   
                            "material_id"=>$value->material_id,
                            "quantity"=>$value->quantity,
                            "flag"=>$flag,
                            'created_at'=>CURRENT_DATETIME
                           );
                            $inserted_id = $this->Sitefunction->insertData("material_store",$data_insert);
                            
                            
                                 }

                    if($inserted_id)
                    {
                        $status = "success";
                        $message = "Material Quantity inserted Successfully.";
                        $techfiles = array($inserted_id);
                    }
                    else
                    {
                        $status = "error";
                        $message = "Something went wrong.";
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
        
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }


    function is_json($string,$return_data = false) {
        $data = json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE) ? ($return_data ? $data : TRUE) : FALSE;
    }
}

?>