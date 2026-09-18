<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class MaterialTagController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('MaterialModel');
        $this->load->model('DepartmentModel');
        $this->load->model('ImageUpload');
        $this->load->model("SubResourceModel");
        $this->load->model("ReportColumnDynamicModel");
        $this->load->model("LocationModel");
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
    }
    
    public function materialtypetagList()
    {   
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed
        $materialtag_id = $this->input->get("materialtag_id");  
        if($materialtag_id !=''){

             $this->db->where('materialtag_id', $materialtag_id);
             $this->db->where("deleted_at","0000-00-00 00:00:00");
             $this->db->select('*');
             $res_login = $this->db->get('material_tags');
             $data['edit_data'] = $res_login->result();
             $data['materialtag_id'] = $materialtag_id;
        }  
        $data['department_list'] = $this->DepartmentModel->departmentListPlantWise($this->plant_id);
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);

        $this->db->where('company_id', $this->company_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->select('*');
        $res_login = $this->db->get('material_tags');
        $data['materialtag_list'] = $res_login->result();
        
        if($this->user_role == 2){
            $data['plant_list'] = $this->MaterialModel->getPlantListCompanywise($this->company_id);
        }
        $data['active_twin'] = 'material';
        $data['active_material'] = 'material tag';
        $this->load->view('material/material_type_tag',$data);
    }

    public function materialTagStore()
    {   
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        $material_tag = $this->input->post("material_tag");
        $id = $this->input->post("materialtag_id");
        $url = $_SERVER['HTTP_REFERER'];
        if($material_tag == '') {
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect('admin/material/type/tag');
        }

        $insert_data = array(
            "material_tag"=>$material_tag,
            "user_id"=>$this->user_id,
            "company_id"=>$this->company_id,
            "module_id"=>$this->module_id ? $this->module_id : 0,
        );  
        $id = $id !='' ? $id : null;
        $array_arg_check = array("table"=>"material_tags","fieldname"=>"material_tag","id"=>$material_tag,"fieldname2"=>"company_id","id2"=>$this->company_id,"fieldnotequal"=>"materialtag_id","fieldnotid"=>$id);  
        $array_arg_check['fieldname3'] = "module_id";
        $array_arg_check['id3'] = $this->module_id ? $this->module_id : NULL;
        
        $this->db->select('materialtag_id');
        $this->db->from('material_tags');
        $this->db->where(array('material_tag' => $material_tag,));
        $already_name = $this->db->count_all_results();
    

        if($already_name !='' &&  $already_name > 0)
        {
            $msg = "Name";
            $this->session->set_flashdata('error', $msg.' is already exits.');
             //redirect('admin/digital/twin?machine=3','refresh');die();
            redirect('admin/material/type/tag');
        }
        
        if($id !='' && $id !=null){
            $insert_data['updated_at'] = CURRENT_DATETIME;

            $this->db->where('materialtag_id', $id);
            $this->db->update('material_tags', $insert_data);
            $inserted_id = $id;
            $this->session->set_flashdata('success', 'Updated Successfully.');
            redirect('admin/material/type/tag');
        }else{
            $insert_data['created_at'] = CURRENT_DATETIME;
            $inserted_id = $this->db->insert("material_tags",$insert_data);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
        }
        redirect('admin/material/type/tag');
    }

    public function addEditMaterial(){
        $url = $_SERVER['HTTP_REFERER'];
        $material_id = $this->input->post('material_id');
        $material_name = $this->input->post("material_name");
        $material_type = $this->input->post("material_type");
        $material_code = $this->input->post("material_code");
        $unit = $this->input->post("unit");
        $initial_quantity = $this->input->post("initial_quantity");
        $minimum_quantity = $this->input->post("minimum_quantity");
        $maximum_quantity = $this->input->post("maximum_quantity");
        $lead_time = $this->input->post("lead_time");
        $contact_no = $this->input->post("contact_no");
        $contact_person = $this->input->post("contact_person");
        $supplier_name = $this->input->post("supplier_name");
        $supplier_address = $this->input->post("supplier_address");
        $consumption = $this->input->post("consumption");
        $avg_consumption = $this->input->post("avg_consumption");
        $material_cost = $this->input->post("material_cost");
        $material_image = $this->input->post("material_image");
        $material_formula = $this->input->post("material_formula");

        if(empty($material_name)){
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');die();
        }


        $dataArray = array(
            'user_id' => $this->user_id,
            'company_id ' => $this->company_id,
            'material_name ' => $material_name,
            'materialtype_id ' => $material_type,
            'material_code ' => $material_code,
            'unit ' => $unit,
            'initial_quantity ' => $initial_quantity,
            'minimum_quantity ' => $minimum_quantity,
            'maximum_quantity ' => $maximum_quantity,
            'lead_time ' => $lead_time,
            'contact_no ' => $contact_no,
            'contact_person ' => $contact_person,
            'supplier_name ' => $supplier_name,
            'supplier_address ' => $supplier_address,
            'consumption ' => $consumption,
            'avg_consumption ' => $avg_consumption,
            'material_cost'=>$material_cost,
            'material_formula' => $material_formula ?? null
        );
        
        if($_FILES['material_image'] && $_FILES['material_image']['name']) {
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."material_images/";
            $dataArray['material_image'] = $this->ImageUpload->file_upload($upload_path,'material_image');
        }

        if(empty($material_id) || $material_id == 0) {
            $dataArray['created_at'] = CURRENT_DATETIME;
            $dataArray['updated_at'] = CURRENT_DATETIME;
            $inserted_id = $this->Sitefunction->insertData("materials_new",$dataArray);
            
            #Add by ankit
            $material_qrcode = $this->generateMaterialQRCode($inserted_id);
            $array_up = array("material_qrcode"=>$material_qrcode);
            $id1 = $this->Sitefunction->updateData("materials_new","material_id",$inserted_id,$array_up);
            #End by ankit
            
            $this->session->set_flashdata('success', 'Inserted Successfully.');
            redirect('admin/digital-twin-new/materials','refresh');die();
        }

        $dataArray['updated_at'] = CURRENT_DATETIME;
        $this->Sitefunction->updateData("materials_new","material_id",$material_id,$dataArray);
        
        #Add by ankit
        $material_qrcode = $this->generateMaterialQRCode($material_id);
        $array_up = array("material_qrcode"=>$material_qrcode);
        $id1 = $this->Sitefunction->updateData("materials_new","material_id",$material_id,$array_up);
        #End by ankit
        
        $this->session->set_flashdata('success', 'Updated Successfully.');
        redirect('admin/digital-twin-new/materials','refresh');
    }
    public function insertMaterial(){
        $id = $this->input->post('id');
        $material_name = $this->input->post("material_name");
        $url = $_SERVER['HTTP_REFERER'];
        if(empty($material_name)) {
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect('admin/digital/twin?machine=3','refresh');die();
        }

        foreach ($material_name as $key => $value) {
            $insert_data = array(
                "material_name"=>$value,
                "user_id"=>$this->user_id,
                "company_id"=>$this->company_id
            );
            if($id !='' && $id !=null){
                $insert_data['updated_at'] = CURRENT_DATETIME;
                $unit_inserted_id = $this->Sitefunction->updateData("materials_new","material_id",$id,$insert_data);
                $inserted_id = $id;

                $this->session->set_flashdata('success', 'Updated Successfully.');
                $url = "admin/material/type";
            }else{
                $insert_data['created_at'] = CURRENT_DATETIME;
                $insert_data['updated_at'] = CURRENT_DATETIME;
                $inserted_id = $this->Sitefunction->insertData("materials_new",$insert_data);

                $this->session->set_flashdata('success', 'Inserted Successfully.');
            }   

            #Add by ankit
            $material_qrcode = $this->generateMaterialQRCode($inserted_id);
            $array_up = array("material_qrcode"=>$material_qrcode);
            $id1 = $this->Sitefunction->updateData("materials_new","material_id",$inserted_id,$array_up); 
            #End By Ankit
        }
        
        #comit by ankit
        //redirect($url,'refresh');
        #Add by ankit 
        redirect('admin/digital/twin?machine=3','refresh');
    }
    public function editMaterial()
    {
        $material_id = $this->input->get("material_id");
        if($material_id !=''){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("materials_new","material_id",$material_id);
            $data['material_id'] = $material_id;
        }
        $data['material_units'] = $this->MaterialModel->getMaterialUnits();
        
        $data['material_type_list'] = $this->Sitefunction->getIdWiseDataAllData("material_types","company_id",$this->company_id);
        $this->load->view('material/material_add',$data);
    }
    public function deleteMaterial($id)
    {   
        if($id !=''){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("materials_new","material_id",$id,$deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function materialTypeTagDelete($id)
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        if($id !=''){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            
            $this->db->where('materialtag_id', $id);
            $this->db->update('material_tags', $deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function materialList()
    {
        $material_id = $this->input->get("material_id");
        $type = $this->input->get("type");

        if($material_id !=''){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("materials","material_id",$material_id);
            $data['material_id'] = $material_id;
        }
        $data['type'] = !empty($type) ? $type : "";
        $data['department_list'] = $this->DepartmentModel->departmentListPlantWise($this->plant_id);
        $data['material_type_list'] = $this->MaterialModel->MaterialtypeList($this->plant_id,$this->module_id);
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $data['material_list'] = $this->MaterialModel->getMaterialList($array_arg);

        $data['material_units'] = $this->MaterialModel->getMaterialUnits();
        if($this->user_role == 2){
            $data['plant_list'] = $this->MaterialModel->getPlantListCompanywise($this->company_id);
        }
        $this->load->view('material/material',$data);
    }

    public function getLocationMaterialPlantWise()
    {
        $plant_id = $this->input->get("plant_id");
        if($plant_id){
            $materialtype = $this->MaterialModel->getPlantMaterialTypeDropdown($plant_id,$this->module_id);
            $location = $this->MaterialModel->getPlantLocationDropdown($plant_id);
            $data = array("materialtype"=>$materialtype,"location"=>$location);
            echo json_encode($data);
        }
    }

    public function getMaterialLocationWise()
    { 
        $location_id = $this->input->get("location_id");
        if(!$location_id) {
            echo "";die();
        }

        $materialtype = $this->MaterialModel->getLocationMaterialTypeDropdown($location_id,$this->module_id);
        echo json_encode($materialtype);
    }

    public function materialStore()
    {
        $material_name = $this->input->post("material_name");
        $materialtype_id = $this->input->post("materialtype_id");
        $unit = $this->input->post("unit");
        $initial_quantity = $this->input->post("initial_quantity");
        $minimum_quantity = $this->input->post("minimum_quantity");
        $maximum_quantity = $this->input->post("maximum_quantity");
        $material_code = $this->input->post("material_code");
        $supplier_name = $this->input->post("supplier_name");
        $supplier_address = $this->input->post("supplier_address");
        $lead_time = $this->input->post("lead_time");
        $contact_person = $this->input->post("contact_person");
        $contact_no = $this->input->post("contact_no");
        $consumption = $this->input->post("consumption");
        $avg_consumption = $this->input->post("avg_consumption");
        $plant_id = $this->input->post("plant_id");
        $id = $this->input->post("material_id");
        $url = $_SERVER['HTTP_REFERER'];
        if($material_name =='' || $materialtype_id =='') {
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($url);die();
        }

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
            "user_id"=>$this->user_id,
        );

        $id = $id !='' ? $id : null;
        $array_arg_check = array("table"=>"materials","fieldname"=>"material_name","id"=>$material_name,"fieldname2"=>"materialtype_id","id2"=>$materialtype_id,"fieldnotequal"=>"material_id","fieldnotid"=>$id);
        $already_name = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);

        if($already_name !='') {
            $msg = "Name";
            $this->session->set_flashdata('error', $msg.' is already exits.');
            redirect($url);die();
        }

        if($id !='' && $id !=null){
            $insert_data['updated_at'] = CURRENT_DATETIME;
            $unit_inserted_id = $this->Sitefunction->updateData("materials","material_id",$id,$insert_data);
            $inserted_id = $id;
            $this->session->set_flashdata('success', 'Updated Successfully.');
            $url = "admin/material";
        }else{
            $insert_data['created_at'] = CURRENT_DATETIME;
            $inserted_id = $this->Sitefunction->insertData("materials",$insert_data);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
        }

        if(!$initial_quantity) {
            $initial_quantity = '0';
        }

        $data_insert = array(
                           'material_id'  => $inserted_id,
                           'available_stock'  => $initial_quantity,
                           'user_id'=>$this->user_id,
                           'material_updated_date' => CURRENT_DATETIME,
                           'created_at'=>CURRENT_DATETIME
                    );
        $insert_id = $this->MaterialModel->insertORupdateMaterialStock($data_insert);

        $insert_data = array(
                        "quantity"=>$initial_quantity,
                        "user_id"=>$this->user_id,
                        "flag"=>'1',
                        "material_id" => $inserted_id,
                     );
        $inserted_id = $this->Sitefunction->insertData("material_store",$insert_data);
        redirect($url);
    }

   public function materialstoreList()
    {
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
            $material_id = $this->input->get("material_id");
            $company_id = $this->session->userdata('company_data')['company_id'];
            $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
            $plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
            $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
            $rid = $this->input->get("rid");
            if(!empty($rid)){
                $data['report_data'] = $this->Sitefunction->getIdWiseData("tbl_iot_report_label","id",$rid);
            }
            $last_row_data = $this->db->select('*')->order_by('id','desc')->get_where('recipe_report',array('company_id' => $this->company_id))->row();
            $last_id = $last_row_data->last_id;
            if(empty($last_id)){
                $last_id = 0;
            }
             // $date = date('Y-m-d');
             $sql= "SELECT *,sum(`unrestricted`) as `total_unrestricted`, sum(`in_quality`)  as `total_in_quality`, sum(`blocked`)  as `totalblocked`, sum(`internal_intransit`)  as `total_internal_intransit` FROM `recipe_report` where `company_id` = $this->company_id AND `last_id` = '$last_id' GROUP BY `material`"; 
             
             $all_detail = $this->db->query($sql);            
             $data['material_tag_lists'] = $all_detail->result();
             $sql1 ="SELECT * FROM `recipe_report` where `company_id` = $this->company_id AND `last_id` = '$last_id' ORDER BY `id` DESC LIMIT 1"; 
             $record = $this->db->query($sql1);            
             $data['record'] = $record->result();  
             $data['date'] =    $date;      
             $data['last_id'] =    $last_id;      
             $this->load->view('material/material_type_tag_store',$data);
        } 
        else
        {
            redirect('/', 'refresh');
        }
    }

    public function material_log_list(){
        // $machine_id = $this->input->get("machine_id");
        // if($machine_id){
            $this->data['log_list'] = $this->SitefunctionIot->get_data_by_id("tbl_material_excel_log","user_id",$this->user_id);

        // }
        $this->load->view("material/import_log_view",$this->data);
        // echo "<pre>";print_r($this->data);exit();
    }

    public function materialmapList()
    {
        $material_map_id = $this->input->get("material_map_id");
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"plant_id"=>$this->plant_id);
        $data['material_list'] = $this->MaterialModel->getMaterialList($array_arg);

        if($material_map_id !=''){
            $edit_data = $this->Sitefunction->getIdWiseData("material_maps","material_map_id",$material_map_id);
            $data['edit_data'] = $edit_data;
            $data['material_map_id'] = $material_map_id;
            $material_id  = $edit_data->material_id;
            $data['edit_material_data'] = $this->Sitefunction->getIdWiseData("materials","material_id",$material_id);
        }

        $data['department_list'] = $this->DepartmentModel->departmentListPlantWise($this->plant_id);
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $data['material_map_list'] = $this->MaterialModel->getMaterialmapList($array_arg);
        if($this->user_role == 2){
            $data['plant_list'] = $this->MaterialModel->getPlantListCompanywise($this->company_id);
        }
        $this->load->view('material/material_map',$data);
    } 

    public function materialmapStore()
    {
        $material_id = $this->input->post("material_id");
        $department_id = $this->input->post("department_id"); 
        $location_id = $this->input->post("location_id");
        $plant_id = $this->input->post("plant_id");
        $allocated_quantity = $this->input->post("allocated_quantity");
        
        $id = $this->input->post("material_map_id");

        $url = $_SERVER['HTTP_REFERER'];
        
        if($material_id =='' || !$department_id) {
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($url);die();
        }

        $insert_data = array(
            "material_id"=>$material_id,
            "department_id"=>$department_id,
            "location_id"=>$location_id,
            "plant_id"=>$plant_id,
            "user_id"=>$this->user_id,
            "allocated_quantity"=>$allocated_quantity,
        );

        $id = $id !='' ? $id : null;
        $array_arg_check = array("table"=>"material_maps","fieldname"=>"location_id","id"=>$location_id,"fieldname2"=>"material_id","id2"=>$material_id,"fieldnotequal"=>"material_map_id","fieldnotid"=>$id);
        $already_name = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);
       
         
        if($already_name !='') {
            $msg = "Material and location";
            $this->session->set_flashdata('error', $msg.' is already exits.');
            redirect($url);die();
        }

        if($id !='' && $id !=null){
            $insert_data['updated_at'] = CURRENT_DATETIME;
            $unit_inserted_id = $this->Sitefunction->updateData("material_maps","material_map_id",$id,$insert_data);
            $inserted_id = $id;
            $this->session->set_flashdata('success', 'Updated Successfully.');
            $url = "admin/material/map";
        }else{
            $insert_data['created_at'] = CURRENT_DATETIME;
            $inserted_id = $this->Sitefunction->insertData("material_maps",$insert_data);
             
            $data_insert = array(
                    'material_id'  => $material_id,
                    'material_map_id'  => $inserted_id,
                    'available_stock'    => $allocated_quantity,
                    'last_available_stock'    => '0',
                    'user_id'=>$this->user_id,
                    'material_updated_date'   => CURRENT_DATETIME,
                    'created_at'=>CURRENT_DATETIME
                );
            $inserted_id = $this->MaterialModel->insertORupdateMaterialStock($data_insert);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
        }
        redirect($url);
    }

    public function materialquantityStore()
    {
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
            $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
            $company_id = $this->session->userdata('company_data')['company_id'];
            
            $material_id = $this->input->post("material_id");
         
            $quantity = $this->input->post("quantity");

           if (isset($_POST['add_quantity']))
            { 
                $flag = '1';
            } 
            else {
               $flag = '2';
            }
            $url = $_SERVER['HTTP_REFERER'];
            

            if($user_id !='' && $quantity && count($quantity) > 0)
            {
               
                    foreach ($quantity as $key => $value) {
                        if($value && $value !=''){


                   $material_data = $this->Sitefunction->getIdWiseData("materials_new","material_id",$key);
                   
                   $initial_quantity = $material_data->initial_quantity;
                   //print_r($material_data); die;
                    $totalqty = $this->MaterialModel->totalquantity($key); 
                   $total_quantity = $totalqty + $initial_quantity;
                    
                 
                   $totalconsumeqty = $this->MaterialModel->totalconsumequantity($key);
                  
                  
                   $total_available_quantity = $total_quantity - $totalconsumeqty;
                  
                          if($flag == 1)//
                          {
                            $insert_data = array(
                            "quantity"=>$value,
                            "user_id"=>$user_id,
                            "flag"=>$flag,
                             "material_id" => $key,
                             );
                          $insert_data['created_at'] = CURRENT_DATETIME;
                          $inserted_id = $this->Sitefunction->insertData("material_store",$insert_data);
                          $this->session->set_flashdata('success', 'Inserted Successfully.');
                        }
                        else if($flag == 2 && $total_available_quantity >= $value)
                        {  
                          $insert_data = array(
                            "quantity"=>$value,
                            "user_id"=>$user_id,
                            "flag"=>$flag,
                             "material_id" => $key,
                             );
                          $insert_data['created_at'] = CURRENT_DATETIME;
                          $inserted_id = $this->Sitefunction->insertData("material_store",$insert_data);
                          $this->session->set_flashdata('success', 'Consumed Successfully.');
                        }
                        else
                        {
                           $this->session->set_flashdata('error', 'Insufficient Quantity.');
                        } 

                        }
                    }   
            }else{
                $this->session->set_flashdata('error', 'please complete all fields.');
            }

            redirect($url);
        }
        else
        {
            redirect('/', 'refresh');
        } 
    }

    public function locationmaterialquantitystore()
    {
        $material_id = $this->input->post("material_id");
        $quantity = $this->input->post("quantity");
        if (isset($_POST['add_quantity'])) { 
            $flag = '1';
        } 
        
        $url = $_SERVER['HTTP_REFERER'];
        if($this->user_id !='' && $quantity && count($quantity) > 0) {
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($url);die();
        }
               
        foreach ($quantity as $key => $value) {
            $available_stock_data = $this->MaterialModel->getAvailableStockMaterialMapWise($key);
            $available_stock = $available_stock_data->available_stock;
            $consume = $available_stock_data->consume;

            if(!$available_stock) {
                $available_stock = '0';
            }
           
            $current_available_stock = $available_stock + $value;

            if($value && $value !=''){
                $insert_data = array(
                                "available_stock"=>$current_available_stock,
                                "last_available_stock"=>$available_stock,
                                "user_id"=>$this->user_id,
                                "consume"=>$consume,
                                "material_id" => $material_id[$key],
                                "flag"=> '1',
                                 "material_map_id" => $key,
                             );
                $insert_data['created_at'] = CURRENT_DATETIME;
                $insert_data['material_updated_date'] = CURRENT_DATETIME;

                $inserted_id = $this->Sitefunction->insertData("material_stocks",$insert_data);
                $this->session->set_flashdata('success', 'Inserted Successfully.');
            }
        }
        redirect($url);
    }
    
    public function materialDelete($id)
    {
        if($id !=''){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("materials","material_id",$id,$deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
    
    public function materialmapDelete($id)
    {
        if($id !=''){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("material_maps","material_map_id",$id,$deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
    
    public function materialValueUpdate()
    {   
        $data['plant_list'] = $this->MaterialModel->getPlantListCompanywise($this->company_id);
        $this->load->view('material/material_update',$data);
    }

    public function materialValueUpdateStore()
    {
        $plant_id = $this->input->post("plant_id");
        if($plant_id =='' || $_FILES['material_update_file']['size'] == 0) {
            $this->session->set_flashdata('error_csv', 'Please fill all field.');
            redirect($_SERVER['HTTP_REFERER']);die();
        }

        $ext = pathinfo($_FILES['material_update_file']['name'], PATHINFO_EXTENSION);
        $this->load->library('excel');

        $path = $_FILES["material_update_file"]["tmp_name"];
        $object = PHPExcel_IOFactory::load($path);

        $data_insert = array();

        foreach($object->getWorksheetIterator() as $worksheet)
        {
            $highestRow = $worksheet->getHighestRow();
            $highestColumn = $worksheet->getHighestColumn();
            
            for($row=2; $row<=$highestRow; $row++)
            {
                $material_name = $worksheet->getCellByColumnAndRow(0, $row)->getValue();
                $location_name = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
                $available_stock = $worksheet->getCellByColumnAndRow(2, $row)->getValue();
                
                if($material_name && $available_stock && $location_name){
                    $array_arg = array("location_name"=>$location_name,"material_name"=>$material_name,"plant_id"=>$plant_id,"module_id"=>$this->module_id);
                    $id_data = $this->MaterialModel->findMaterialLocationId($array_arg);
                    
                    if($id_data !='' && $id_data['material_id'] !=''){
                        $data_insert = array(
                            'material_id'   => $id_data['material_id'],
                            'available_stock'    => $available_stock,
                            'user_id'=>$this->user_id,
                            'material_updated_date'   => CURRENT_DATETIME,
                            'created_at'=>CURRENT_DATETIME
                        );
                        $inserted_id = $this->MaterialModel->insertORupdateMaterialStock($data_insert);
                    }
                }
            }
        }
        
        $this->session->set_flashdata('success', 'Material stock updated.');
        if(!isset($inserted_id)){
            $this->session->set_flashdata('error', 'Update error.');
        }
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function materialDatabase()
    {
        $array_arg = array("user_id"=>$this->user_id,"company_id"=>$this->company_id,"plant_id"=>$this->plant_id,"user_role"=>$this->user_role,"module_id"=>$this->module_id);
        $data['mm_database_list'] = $this->MaterialModel->getMaterialDatabase($array_arg);
        $this->load->view('material/material_database',$data);
    }

    public function SubresourceListFromlocationWise()
    {
        $location_id = $this->input->get("location_id");
        if($location_id !='') {
            echo "";die();
        }
            
        $subresource_list = $this->SubResourceModel->getSubResourceFromLocationArray($location_id);
        echo json_encode($subresource_list);
    }

    public function materialstorereport()
    {
        $material_id = $this->input->get("material_id");
        if($material_id !=''){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("materials","material_id",$material_id);
            $data['material_id'] = $material_id;
        }
        $data['material_type_list'] = $this->MaterialModel->MaterialtypeList($this->plant_id,$this->module_id);
        $data['material_list'] = $this->MaterialModel->getmapmoduleAllData($this->module_id);
        $data['material_units'] = $this->MaterialModel->getMaterialUnits();
        if($this->user_role == 2){
            $data['plant_list'] = $this->MaterialModel->getPlantListCompanywise($this->company_id);
        }
        
        $parameters = array('deleted_at'=>'0000-00-00 00:00:00', 'user_status'=>0, 'company_id'=>$this->company_id);
        $data['user_list'] = $this->CommonConnectionModel->fetchData('users', $parameters);
        $this->load->view('material/report/material_store_reports',$data);
    }

    public function SendMaterialStoreReport()
    {
        $email_id = $this->input->get("email");
        $emails = is_array($email_id) ? array_filter($email_id) : [];
        $fromdate = date("Y-m-d", strtotime("-1 months"));
        $todate =  date("Y-m-d");
        $email = implode(',', $emails);
        $subject = "Audit Material Store Report";
        $message = "<p>Hello,</p>";
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"fromdate"=>$fromdate,"todate"=>$todate);

        //$material_list = $this->MaterialModel->getMaterialListLimit("materials_new","company_id",$this->company_id);
        $material_list = $this->MaterialModel->getmapmoduleAllData($this->module_id);
      
        if($material_list)
        {
            $message.= "<p>Pls find following Material Store Report</p>";
            $message.= "<html>".
                        "<head>".
                        "</head>".
                        "<body>".
                        "<table width='100%' border='1px' cellspacing='0px'>".
                        "<tr>".
                         "<th align='center' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Material</th>".
                        "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Total Inward Quantity</th>".
                        "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Consumed Quantity</th>".
                        "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Consumtion (%)</th>".
                        "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Available Quantity</th>".
                        "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Last Updated On</th>".
                        "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Last Updated By</th>".
                        "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Range</th>".
                        "</tr>";


            foreach($material_list as $key => $value) {
                
                $material_id = $value->material_id;
 
                if($material_id != '0')
                {   
                    $material_data = $this->Sitefunction->getIdWiseData("material_store","material_id",$material_id);
                    $material_details = $this->Sitefunction->getIdWiseData("materials_new","material_id",$material_id);
                    if($material_data)
                    { 
                        $updated_on = $material_data->created_at;
                        $this->user_id = $material_data->user_id;

                        $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$this->user_id);
                    }
                } 

                $totalqty = $this->MaterialModel->totalquantity($material_id); 
                $total_quantity = $totalqty + $material_details->initial_quantity;
                $totalconsumeqty = $this->MaterialModel->totalconsumequantity($material_id);
                $per = round(($totalconsumeqty * 100) / $total_quantity, 2 );

                if(is_nan($per)) {
                  $percent =  "0%";
                } else {
                    $percent =  $per. "%";
                }
                $total_available_quantity = $total_quantity - $totalconsumeqty;

                if($total_available_quantity > $material_details->minimum_quantity && $total_available_quantity < $material_details->maximum_quantity){
                    $range_status = "In Range";
                    $range_color = "green_color";
                } else if ($total_available_quantity < $material_details->minimum_quantity) {
                    $range_status = "Underflow";
                    $range_color = "red_color";
                } else {
                    $range_status = "Overflow";
                    $range_color = "sky_blue_color";
                }
            
                $message.= "<tr>".
                "<td align='center' style='padding:5px;'>".$value->material_name."</td>".
                "<td align='right' style='padding:5px;'>".$total_quantity."</td>".
                "<td align='right' style='padding:5px;'>".$totalconsumeqty."</td>".
                "<td align='right' style='padding:5px;'>".$percent."</td>".
                "<td align='right' style='padding:5px;'>".$total_available_quantity."</td>".
                "<td align='right' style='padding:5px;'>".date("d M, Y",strtotime($updated_on))."</td>".
                "<td align='right' style='padding:5px;'>".$user_data->firstname." ".$user_data->lastname."</td>";

                if($range_color == 'green_color')
                {
                    $message.= "<td align='right' style='padding:5px; background-color: green; color: white; '><strong>".$range_status."</strong></td>";
                } elseif ($range_color == 'red_color') {
                    $message.= "<td align='right' style='padding:5px;background-color: red; color: white;'><strong>".$range_status."</strong></td>";
                } else {
                    $message.= "<td align='right' style='padding:5px; background-color: #87ceeb; color: white;'><strong>".$range_status."</strong></td>";
                }
            
                $message.= "</tr>";
            }

            $message.= "</table>".
                       "</body>".
                       "</html>";
        }
        else
        {
           $message.= "No Data Found !";
        }
               
        $message.= "<br>Thanks";
        //$email = 'abhiswits@gmail.com'; 
        //die; 
        $res = $this->EmailModel->sendEmail($email, null, $subject, $message);
        if($res) {
            echo "Email send successfully";
        } else {
            echo "error";
        }
        redirect('admin/material/store/report');
    } 
	
	# Code By Ankit
    public function materialStatusChange()
    {
        $status = $this->input->post("status");
        $material_id = $this->input->post("material_id");
        
        if($material_id !=''){
            $status = $status == 'Enable' ? 0 : 1;
            $data_up = array(
                "material_status"=>$status,
            );
			$this->Sitefunction->updateData("materials_new","material_id",$material_id,$data_up);
        }
    }
	
	function generateMaterialQRCode($material_id)
    {
        /* QR Code*/
        $imagedir = QR_CODE_PATH."material/";
        if (!file_exists($imagedir)) {
            mkdir($imagedir, DIR_WRITE_MODE, true);
        }

        $image_name = "material_qr_".$material_id .".png";
        $codeContents = "";
        $codeContents .= "material_id:";
        $codeContents .= $material_id;
        $codeContents .= "\n";
        $codeContents .= "type:";
        $codeContents .= 'material';
        $codeContents .= "\n";
        $data['codeContents'] = $codeContents;
        $data['image_name'] = $image_name;
        $data['imagedir'] = $imagedir;
        $image_name = $this->Sitefunction->generateQRcode($data);
        return $image_name;
        /* End*/
    }
	# End Code By Ankit 

    public function materialCSV(){
        $location_id = $this->input->get("location_id");
        if($location_id !=''){
            $data['edit_data'] = $this->LocationModel->getLocationIdWiseData($location_id);
            $data['location_id'] = $location_id;
            $data['edit_data']->resource_owner = $data['edit_data']->resource_owner ? explode(',',$data['edit_data']->resource_owner) : array();
        }

        $data['material_type_list'] = $this->Sitefunction->getIdWiseDataAllData("material_types","company_id",$this->company_id);
        $data['material_units'] = $this->MaterialModel->getMaterialUnits();
        $module_list = $this->ModuleModel->getModulesFromCompanyIds(array('id'=>$this->company_id));
        $data['module_list'] = $module_list;
        $this->load->view('material/material_csv',$data);
    }

    public function materialCSVStore()
    {
        $url = $_SERVER['HTTP_REFERER'];
        $materialtype_id = $this->input->post("material_type_id");
        $material_unit = $this->input->post("material_unit");
        $modules = $this->input->post("modules");
        if($modules){
            $map_modules = implode(',', $modules);
        }

        if($this->user_id =='' || $_FILES['material_csv_file']['size'] == 0) {
            $this->session->set_flashdata('error_csv', 'Please fill all field.');
            redirect($_SERVER['HTTP_REFERER']);die();
        }

        $ext = pathinfo($_FILES['material_csv_file']['name'], PATHINFO_EXTENSION);
        if($ext != 'csv') {
            $this->session->set_flashdata('error_csv', 'Please upload file in csv format.');
            redirect($_SERVER['HTTP_REFERER']);die();
        }

        $file = $_FILES['material_csv_file']['tmp_name'];
        $handle = fopen($file,"r");
        
        $w=0;
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE)
        { 
            if($w > 0){
                $material_name = addslashes($data[0]);
                $material_code = addslashes($data[1]);
                $initial_quantity = addslashes($data[2]);
                $minimum_quantity = addslashes($data[3]);
                $maximum_quantity = addslashes($data[4]);
                $lead_time = addslashes($data[5]);
                $contact_no = addslashes($data[6]);
                $contact_person = addslashes($data[7]);
                $supplier_name = addslashes($data[8]);
                $supplier_address = addslashes($data[9]);
                $consumption = addslashes($data[10]);
                $avg_consumption = addslashes($data[11]);


                if($material_name != '' && $material_code != '' && $initial_quantity != '' && $minimum_quantity != '' && $maximum_quantity != ''){
                    $loc_arg_check = array("table"=>"materials_new","fieldname"=>"material_name","id"=>$material_name,"fieldname2"=>"company_id","id2"=>$this->company_id);
                    $localready = $this->Sitefunction->checkAlreadyExitsName($loc_arg_check);
                   
                    if($localready == '')
                    {
                        $insert_data = array(
                            "material_name"=>$material_name,
                            "materialtype_id"=>$materialtype_id,
                            "unit"=>$material_unit,
                            "company_id"=>$this->company_id,
                            "initial_quantity"=>$initial_quantity,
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
                            "user_id"=>$this->user_id,
                            'created_at'=>CURRENT_DATETIME,
                        );

                        $data_insert_mat_id = $this->Sitefunction->insertData("materials_new",$insert_data);
                        
                        $resource_qrcode = $this->generateMaterialQRCode($data_insert_mat_id);
                        $array_up = array("material_qrcode"=>$resource_qrcode);
                        $id1 = $this->Sitefunction->updateData("materials_new","material_id",$data_insert_mat_id,$array_up);

                        $in_data = array(
                                        "user_id"=>$this->user_id,
                                        "material_id"=>$data_insert_mat_id,
                                        "module_id"=>$map_modules ? $map_modules : "",
                                        "created_at"=>CURRENT_DATETIME,
                                     );
                         
                         //print_r($in_data); die;
                        $in_data['created_at'] = CURRENT_DATETIME;
                        $unit_inserted_id = $this->Sitefunction->insertData("material_map",$in_data);
                    }    
                }
            }
            $w++;
        }
        fclose($handle);
        
        $this->session->set_flashdata('success_csv', 'Material inserted successfully.');
        if(!isset($data_insert_mat_id)) {
            $this->session->set_flashdata('error_csv', 'Insert Error.');   
        }
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function materialMapView(){
        $material_id = $this->input->get("material_id");
        if(!$material_id){
            return "";
        }
        
        $material_data = $this->Sitefunction->getIdWiseData("materials_new","material_id",$material_id);
        $assigned_data = $this->MaterialModel->getMaterialAssignedModules($material_id);
        $module_list = $this->ModuleModel->getModulesFromCompanyIds(array('id'=>$this->company_id));
        
        $data['module_list'] = $module_list;
        $data['modules_assigned'] = $assigned_data->module_assigned;
        $data['material_data'] = $material_data;
        $data['material_id'] = $material_id;

        $this->load->view("material/material_maps",$data);
    }

    public function mapmaterialStore(){
       
        $user_modules = $this->input->post("user_modules");
        $material_id = $this->input->post("material_id");

        $user_modules = is_array($user_modules) ? array_filter($user_modules) : [];

        if(!$material_id){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect('admin/digital/twin?machine=3','refresh');
        }

        if(!$user_modules){
            $this->Sitefunction->deleteData("material_map","material_id",$material_id); 
            $this->session->set_flashdata('success', 'Material map succesfully.');
            redirect('admin/digital/twin?machine=3','refresh');
        }

        $assigned_data = $this->MaterialModel->getMaterialAssignedModules($material_id);
        $assigned_modules = ($assigned_data->module_assigned && is_string($assigned_data->module_assigned)) ? explode(',', $assigned_data->module_assigned) : [];

        $add_array = array_diff($user_modules, $assigned_modules);
        $add_array = is_array($add_array) ? array_filter($add_array) : [];
        $remove_array = array_diff($assigned_modules, $user_modules);
        $remove_array = array_filter($remove_array);

        if($add_array){
            foreach ($add_array as $key => $value) {
                $insert_data = array(
                    "user_id"=>$this->user_id,
                    "material_id"=>$material_id,
                    "module_id"=>$value,
                    "created_at"=>CURRENT_DATETIME,
                );
                $id = $this->Sitefunction->insertData("material_map",$insert_data);
            }
        }

        if($remove_array){
            foreach ($remove_array as $key => $value) {
                $this->db->query("DELETE FROM material_map WHERE module_id = '".$value."' AND material_id = '".$material_id."'");
            }
        }

        $this->session->set_flashdata('success', 'Material map succesfully.');
        redirect('admin/digital/twin?machine=3','refresh');
    }














    public function DataAddexcel(){
        
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
         
        $company_id = $this->session->userdata("company_data")['company_id'];
        $file = $_FILES['data_file']['tmp_name']; 
        //validation#vipin@20june2023
        $ext = pathinfo($_FILES['user_csv']['name'], PATHINFO_EXTENSION);
        if($ext != 'xlsx'){
            $resdata['status'] = true;
            $resdata['message'] = 'Please upload valid excel(xlsx) file.';
            echo json_encode($resdata); die;
        }
         ob_end_clean();

         $this->load->library("excel");
         $object = PHPExcel_IOFactory::load($file);
         $worksheet = $object->getSheet(0);
         $lastRow = $worksheet->getHighestRow();

         
         $last_id = 0;
         for ($row = 2; $row <= ($lastRow - 1); $row++) {

            $material = $worksheet->getCell('A'.$row)->getValue();  
            $material_description = $worksheet->getCell('B'.$row)->getValue();
            $sloc = $worksheet->getCell('C'.$row)->getValue();
            $bun = $worksheet->getCell('D'.$row)->getValue();
            $unrestricted = $worksheet->getCell('E'.$row)->getValue(); 
            $in_quality = $worksheet->getCell('F'.$row)->getValue();
            $blocked = $worksheet->getCell('G'.$row)->getValue();
            $internal_intransit = $worksheet->getCell('H'.$row)->getValue();
            $plnt = $worksheet->getCell('I'.$row)->getValue();
            $mtype = $worksheet->getCell('J'.$row)->getValue();
            $material_group = $worksheet->getCell('K'.$row)->getValue();
            $created_on = CURRENT_DATETIME;
            $updated_on = CURRENT_DATETIME;
            // $last_id  = 0;

            $insert_data = array(
                    "plnt"=>$plnt ?? '',
                    "material"=>$material ?? '',
                    "material_description"=>$material_description ?? '',
                    "bun"=>$bun,
                    "sloc"=>$sloc,
                    "unrestricted"=>$unrestricted ?? 0.000,
                    "in_quality"=>$in_quality ?? 0,
                    "blocked"=>$blocked ?? 0,
                    "internal_intransit"=>$internal_intransit ?? 0,
                    "mtype"=>$mtype,
                    "material_group"=>$material_group,
                    "created_on"=>$created_on,
                    "updated_on"=>$updated_on,
                    "last_id"=>$last_id,
                    "company_id" => $company_id,
                    "date" => date('Y-m-d')
                );
            
            $insert_data = $this->db->insert('recipe_report', $insert_data); 
            if(!$last_id){
                $last_id = $this->db->insert_id();
                $this->db->update('recipe_report',array('last_id' => $last_id),array('id' => $last_id));
            }
        }

        $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."material_csv/";
        $upload_csv = $this->ImageUpload->file_upload($upload_path,'data_file');
        $start_date = CURRENT_DATETIME;
        $log_data = array(
            "company_id" => $company_id,
            "user_id" => $user_id,
            "start_datetime" => $start_date,
            "end_datetime" => CURRENT_DATETIME,
            "upload_path" => $upload_csv,
            "log_status" => 0,
            "created_at" => CURRENT_DATETIME
        );
        $this->SitefunctionIot->insertData("tbl_material_excel_log",$log_data);

        $resdata['status'] = true;
        $resdata['message'] = 'Data inserted successfully.';
        echo json_encode($resdata); die;
    }

}

?>