<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class MaterialController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('MaterialModel');
        $this->load->model('DepartmentModel');
        $this->load->model('ImageUpload');
        $this->load->model("SubResourceModel");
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
    //get all sku data
    public function materialtypeList()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed

        $materialtype_id = $this->input->get("materialtype_id");
        $data['selected_sub_sku'] = array();
        //in case of edit
        if($materialtype_id !=''){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("material_types","materialtype_id",$materialtype_id);
            $data['materialtype_id'] = $materialtype_id;
            $where = array(
                'md.materialtype_id' => $materialtype_id,
                'ms.deleted_at' => '0000-00-00 00:00:00',
                'md.deleted_at' => '0000-00-00 00:00:00'
            );

            //get all mapped sub sku 
            $data['selected_sub_sku'] = $this->db->select('ms.material_sub_sku_code,ms.material_sub_sku,ms.materialsubsku_id')->join('material_subSku as ms','md.materialsubsku_id = ms.materialsubsku_id')->where($where)->get('materials_description as md')->result();
            
        }
        //get all units
        $data['material_units'] = $this->MaterialModel->getMaterialUnits();
        //get all department list
        $data['department_list'] = $this->DepartmentModel->departmentListPlantWise($this->plant_id);
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        //get all sku list
        $data['materialtype_list'] = $this->Sitefunction->getIdWiseDataAllData("material_types","company_id",$this->company_id);
        if($this->user_role == 2){
            //get all plant list
            $data['plant_list'] = $this->MaterialModel->getPlantListCompanywise($this->company_id);
        }
        //get all subsku list
        $data['sub_sku_list'] = $this->Sitefunction->getIdWiseDataAllData("material_subSku","company_id",$this->company_id);

        // echo '<pre>';print_r($data); echo '</pre>';exit;
        $data['active_material'] = 'sku';
        $data['active_twin'] = 'material';
        $this->load->view('material/material_type',$data);
    }

    public function materialTypeStore()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        $material_type = $this->input->post("material_type");
        $material_sku_code = $this->input->post("material_sku_code");
        $material_unit = $this->input->post("material_unit");
        $id = $this->input->post("materialtype_id");
        $subSkuList = $this->input->post("sub_sku_map");

        // Add min_weight, max_weight, target, sg_max
        $min_weight = $this->input->post("min_weight");
        $max_weight = $this->input->post("max_weight");
        $target = $this->input->post("target");
        $sg_max = $this->input->post("sg_max");

        $url = $_SERVER['HTTP_REFERER'];

        if ($material_type == '') {
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect('admin/material/type');
        }

        $insert_data = array(
            "material_type" => $material_type,
            "material_sku_code" => $material_sku_code,
            "material_unit" => $material_unit,
            "user_id" => $this->user_id,
            "min_weight" => $min_weight,
            "max_weight" => $max_weight,
            "target" => $target,
            "sg_max" => $sg_max,
            "company_id" => $this->company_id,
            "module_id" => '',
        );

        $id = $id != '' ? $id : null;

        $array_arg_check = array(
            "table" => "material_types",
            "fieldname" => "material_sku_code",
            "id" => $material_sku_code,
            "fieldname2" => "company_id",
            "id2" => $this->company_id,
            "fieldnotid" => $id,
            "fieldnotequal" => "materialtype_id"
        );

        $already_name = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);

        if ($already_name != '') {
            $msg = "SKU Code";
            $this->session->set_flashdata('error', $msg . ' is already exists.');
            redirect('admin/material/type');
        }

        if ($id != '' && $id != null) {
            $insert_data['updated_at'] = CURRENT_DATETIME;
            unset($insert_data['module_id']);
            $this->Sitefunction->updateData("material_types", "materialtype_id", $id, $insert_data);
            $inserted_id = $id;
            $this->session->set_flashdata('success', 'Updated Successfully.');
        } else {
            $insert_data['created_at'] = CURRENT_DATETIME;
            $inserted_id = $this->Sitefunction->insertData("material_types", $insert_data);
            // Insert into `materials_description` with the new `materialtype_id`
            if ($inserted_id) {
                $insert_description_data = array(
                    "materialtype_id" => $inserted_id,
                    "user_id" => $this->user_id,
                    "company_id" => $this->company_id,
                    "created_at" => CURRENT_DATETIME
                );
                $this->db->insert('materials_description', $insert_description_data);
            }
            $this->session->set_flashdata('success', 'Inserted Successfully.');
        }

        // Fetch existing sub SKU IDs from the database for the current material type
        $existing_sub_sku_ids = $this->db->select('materialsubsku_id')
            ->where('materialtype_id', $inserted_id)
            ->get('materials_description')
            ->result_array();

        // Convert to a simple array of IDs
        $existing_sub_sku_ids = array_column($existing_sub_sku_ids, 'materialsubsku_id');

        // Identify the sub SKUs to delete (deselected)
        $deselected_sub_sku_ids = array_diff($existing_sub_sku_ids, $subSkuList);

        // Delete deselected sub SKUs from the database
        if (!empty($deselected_sub_sku_ids)) {
            $this->db->where('materialtype_id', $inserted_id)
                ->where_in('materialsubsku_id', $deselected_sub_sku_ids)
                ->delete('materials_description');
        }

        // Insert or update sub SKUs
        foreach ($subSkuList as $value) {
            // Check if record already exists
            $this->db->where('materialsubsku_id', $value);
            $this->db->where('materialtype_id', $inserted_id);
            $existingRecord = $this->db->get('materials_description')->row();

            if (!$existingRecord) {
                // Record does not exist, proceed with insertion
                $insert_batch = array(
                    "materialsubsku_id" => $value,
                    "materialtype_id" => $inserted_id,
                    "user_id" => $this->user_id,
                    "company_id" => $this->company_id,
                    "created_at" => CURRENT_DATETIME
                );

                $this->db->insert('materials_description', $insert_batch);
                $last_id = $this->db->insert_id();

                // Generate QR code
                $material_qrcode = $this->generateMaterialQRCode($last_id);
                $array_up = array("material_qrcode" => $material_qrcode);

                // Update the record with the QR code
                $this->db->where('material_id', $last_id);
                $this->db->update('materials_description', $array_up);
            } else {
                // Record exists, proceed with update
                $update_data = array(
                    "user_id" => $this->user_id,
                    "company_id" => $this->company_id,
                    "updated_at" => CURRENT_DATETIME
                );

                // Generate QR code
                $material_qrcode = $this->generateMaterialQRCode($existingRecord->material_id);
                $update_data["material_qrcode"] = $material_qrcode;

                // Update the record
                $this->db->where('material_id', $existingRecord->material_id);
                $this->db->update('materials_description', $update_data);
            }
        }

        redirect('admin/material/type');
    }


    // @maulik@17072024 - showing selected sub sku while edit main sku
    // public function materialTypeStore()
    // {
    //     // echo '<pre>';print_r($_REQUEST); echo '</pre>';exit;
    //     $material_type = $this->input->post("material_type");
    //     $material_sku_code = $this->input->post("material_sku_code");
    //     $material_unit = $this->input->post("material_unit");
    //     $id = $this->input->post("materialtype_id");
    //     $subSkuList = $this->input->post("sub_sku_map");
    //     //add min_weight,max_weight,target,sg_max #vipin@27june2023
    //     $min_weight = $this->input->post("min_weight");
    //     $max_weight = $this->input->post("max_weight");
    //     $target = $this->input->post("target");
    //     $sg_max = $this->input->post("sg_max");
    //     // end
    //     $url = $_SERVER['HTTP_REFERER'];
    //     if ($material_type == '') {
    //         $this->session->set_flashdata('error', 'please complete all fields.');
    //         redirect('admin/material/type');
    //     }

    //     $insert_data = array(
    //         "material_type" => $material_type,
    //         "material_sku_code" => $material_sku_code,
    //         "material_unit" => $material_unit,
    //         "user_id" => $this->user_id,
    //         "min_weight" => $min_weight,
    //         "max_weight" => $max_weight,
    //         "target" => $target,
    //         "sg_max" => $sg_max,
    //         "company_id" => $this->company_id,
    //         "module_id" => '',
    //     );
    //     $id = $id != '' ? $id : null;
    //     // add company_id condition@vipin@11Jan2024
    //     $array_arg_check = array("table" => "material_types", "fieldname" => "material_sku_code", "id" => $material_sku_code, "fieldname2" => "company_id", "id2" => $this->company_id, "fieldnotid" => $id, "fieldnotequal" => "materialtype_id");
    //     //end
    //     // $array_arg_check['fieldname3'] = "module_id";
    //     // $array_arg_check['id3'] = $this->module_id ? $this->module_id : NULL;
    //     $already_name = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);

    //     if ($already_name != '') {
    //         $msg = "SKU Code";
    //         $this->session->set_flashdata('error', $msg . ' is already exists.');
    //         //redirect('admin/digital/twin?machine=3','refresh');die();
    //         redirect('admin/material/type');
    //     }

    //     if ($id != '' && $id != null) {
    //         $insert_data['updated_at'] = CURRENT_DATETIME;
    //         //@vipin@11Jan2024
    //         unset($insert_data['module_id']);
    //         //end
    //         $unit_inserted_id = $this->Sitefunction->updateData("material_types", "materialtype_id", $id, $insert_data);
    //         $inserted_id = $id;
    //         $this->session->set_flashdata('success', 'Updated Successfully.');
    //         // redirect('admin/material/type');
    //     } else {
    //         $insert_data['created_at'] = CURRENT_DATETIME;
    //         $inserted_id = $this->Sitefunction->insertData("material_types", $insert_data);
    //         $this->session->set_flashdata('success', 'Inserted Successfully.');
    //     }

    //     // Fetch existing sub SKU IDs from the database for the current material type
    //     $existing_sub_sku_ids = $this->db->select('materialsubsku_id')
    //     ->where('materialtype_id', $inserted_id)
    //     ->get('materials_description')
    //     ->result_array();

    //     // Convert to a simple array of IDs
    //     $existing_sub_sku_ids = array_column($existing_sub_sku_ids, 'materialsubsku_id');

    //     // Identify the sub SKUs to delete (deselected)
    //     $deselected_sub_sku_ids = array_diff($existing_sub_sku_ids, $subSkuList);

    //     // // Delete deselected sub SKUs from the database
    //     if (!empty($deselected_sub_sku_ids)) {
    //         $this->db->where('materialtype_id', $inserted_id)
    //         ->where_in('materialsubsku_id', $deselected_sub_sku_ids)
    //         ->delete('materials_description');
    //     }

    //     // Insert or update sub SKUs
    //     foreach ($subSkuList as $key => $value) {
    //         // Check if record already exists
    //         $this->db->where('materialsubsku_id', $value);
    //         $this->db->where('materialtype_id', $inserted_id);
    //         $existingRecord = $this->db->get('materials_description')->row();
    //         if (!$existingRecord) {
    //             // Record does not exist, proceed with insertion
    //             $insert_batch = array(
    //                 "materialsubsku_id" => $value,
    //                 "materialtype_id" => $inserted_id,
    //                 "user_id" => $this->user_id,
    //                 "company_id" => $this->company_id,
    //                 "created_at"=>CURRENT_DATETIME
    //             );

    //             $this->db->insert('materials_description', $insert_batch);
    //             $last_id = $this->db->insert_id();

    //             // Generate QR code
    //             $material_qrcode = $this->generateMaterialQRCode($last_id);
    //             $array_up = array("material_qrcode" => $material_qrcode);

    //             // Update the record with the QR code
    //             $this->db->where('material_id', $last_id);
    //             $this->db->update('materials_description', $array_up);
    //         } else {
    //             // Record exists, proceed with update
    //             $update_data = array(
    //                 "user_id" => $this->user_id,
    //                 "company_id" => $this->company_id,
    //                 "updated_at"=>CURRENT_DATETIME
    //             );

    //             // Generate QR code
    //             $material_qrcode = $this->generateMaterialQRCode($existingRecord->material_id);
    //             $update_data["material_qrcode"] = $material_qrcode;

    //             // Update the record
    //             $this->db->where('material_id', $existingRecord->material_id);
    //             $this->db->update('materials_description', $update_data);
    //         }
    //     }
    //     redirect('admin/material/type');
    // }
    // end@maulik

    public function materialTypeStore17072024()
    {
        $material_type = $this->input->post("material_type");
        $material_sku_code = $this->input->post("material_sku_code");
        $material_unit = $this->input->post("material_unit");
        $id = $this->input->post("materialtype_id");
        $subSkuList = $this->input->post("sub_sku_map");
        //add min_weight,max_weight,target,sg_max #vipin@27june2023
        $min_weight = $this->input->post("min_weight");
        $max_weight = $this->input->post("max_weight");
        $target = $this->input->post("target");
        $sg_max = $this->input->post("sg_max");
        // end
        $url = $_SERVER['HTTP_REFERER'];
        if($material_type == '') {
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect('admin/material/type');
        }

        $insert_data = array(
            "material_type"=>$material_type,
            "material_sku_code"=>$material_sku_code,
            "material_unit"=>$material_unit,
            "user_id"=>$this->user_id,
            "min_weight"=>$min_weight,
            "max_weight"=>$max_weight,
            "target"=>$target,
            "sg_max"=>$sg_max,
            "company_id"=>$this->company_id,
            "module_id"=>'',
        );
        $id = $id !='' ? $id : null;
        // add company_id condition@vipin@11Jan2024
        $array_arg_check = array("table"=>"material_types","fieldname"=>"material_sku_code","id"=>$material_sku_code,"fieldname2"=>"company_id","id2"=>$this->company_id,"fieldnotid"=>$id,"fieldnotequal"=>"materialtype_id");
        //end
        // $array_arg_check['fieldname3'] = "module_id";
        // $array_arg_check['id3'] = $this->module_id ? $this->module_id : NULL;
        $already_name = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);

        if($already_name !='')
        {
            $msg = "SKU Code";
            $this->session->set_flashdata('error', $msg.' is already exists.');
             //redirect('admin/digital/twin?machine=3','refresh');die();
            redirect('admin/material/type');
        }
        
        if($id !='' && $id !=null){
            $insert_data['updated_at'] = CURRENT_DATETIME;
            //@vipin@11Jan2024
            unset($insert_data['module_id']);
            //end
            $unit_inserted_id = $this->Sitefunction->updateData("material_types","materialtype_id",$id,$insert_data);
            $inserted_id = $id;
            $this->session->set_flashdata('success', 'Updated Successfully.');
            // redirect('admin/material/type');
        }else{
            $insert_data['created_at'] = CURRENT_DATETIME;
            $inserted_id = $this->Sitefunction->insertData("material_types",$insert_data);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
        }

        if(!empty($inserted_id)){
            foreach ($subSkuList as $key => $value) {
                $insert_batch = array(
                    "materialsubsku_id"=>$value,
                    "materialtype_id"=>$inserted_id,
                    "user_id"=>$this->user_id,
                    "company_id"=>$this->company_id,
                );

                
                $this->db->insert('materials_description',$insert_batch);
                $last_id = $this->db->insert_id();

                $material_qrcode = $this->generateMaterialQRCode($last_id);
                $array_up = array("material_qrcode"=>$material_qrcode);   
                $this->db->where('material_id', $last_id);
                $id1 = $this->db->update('materials_description', $array_up); 
            }
        }



        redirect('admin/material/type');
    }

    public function materialTypeUpload()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
         
        $company_id = $this->session->userdata("company_data")['company_id'];
        $file = $_FILES['data_file']['tmp_name']; 
        //validation#vipin@20june2023
        $ext = pathinfo($_FILES['data_file']['name'], PATHINFO_EXTENSION);
        if($ext != 'xlsx'){
            $this->session->set_flashdata('success', 'Please upload valid excel(xlsx) file');
            redirect('admin/material/type');
        }
        ob_end_clean();

        $this->load->library("excel");
        $object = PHPExcel_IOFactory::load($file);
        $worksheet = $object->getSheet(0);
        $lastRow = $worksheet->getHighestRow();
        $last_id = 0;
        $error = array();
        for ($row = 2; $row <= $lastRow; $row++) {
            $material_type = $worksheet->getCell('A'.$row)->getValue();  
            $material_sku_code = $worksheet->getCell('B'.$row)->getValue();
            $material_unit = $worksheet->getCell('C'.$row)->getValue();

            $insert_data = array(
                "material_type"=>$material_type,
                "material_sku_code"=>$material_sku_code,
                "material_unit"=>$material_unit,
                "user_id"=>$this->user_id,
                "company_id"=>$this->company_id,
                "module_id"=> 0,
            );

            if($material_type == '' || $material_sku_code == '') {
                $error['empty'][] = $insert_data;
                continue;
            }

            $array_arg_check = array("table"=>"material_types","fieldname"=>"material_sku_code","id"=>$material_sku_code,"fieldname2"=>"company_id","id2"=>$this->company_id);
            $already_name = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);

            if($already_name !='')
            {
                $error['already_found'][] = $insert_data;
                continue;
            }
            
            $insert_data['created_at'] = CURRENT_DATETIME;
            $inserted_id = $this->Sitefunction->insertData("material_types",$insert_data);
        }


        if(!empty($error)){
            $this->session->set_flashdata('success', 'Some SKU Not Inserted.');
        }
        else
        {
            $this->session->set_flashdata('success', 'Inserted Successfully.');
        }
        redirect('admin/material/type');
    }
    // get sku module view #vipin@03042023
    public function skuMapView(){

        $this->load->model('MaterialModel');

        $material_id = $this->input->get("material_id");
        if(!$material_id){
            return "";
        }
        $material_data = $this->Sitefunction->getIdWiseData("material_types","materialtype_id",$material_id);
        $module_list = $this->ModuleModel->getModulesFromCompanyIds(array('id'=>$this->company_id));
        $data['module_list'] = $module_list;
        $data['modules_assigned'] = $material_data->module_id;
        $data['material_data'] = $material_data;
        $data['material_id'] = $material_id;
        $this->load->view("material/material_map_new",$data);
    }
    // store modules mapping with SKU #vipin@03042023
    public function materialModuleMapStore()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        $user_modules = $this->input->post("user_modules");
        $material_id = $this->input->post("material_id");

        $user_modules = is_array($user_modules) ? array_filter($user_modules) : [];
        $user_modules = implode(',', $user_modules);

        $is_update = $this->db->update('material_types',array('module_id' => $user_modules),array('materialtype_id' =>$material_id ));
        if($is_update){
            $this->session->set_flashdata('success', 'Material map succesfully.');
           echo json_encode(array("message"=>"Material map succesfully","status"=>'success'));die();
        }
        else
        {
            $this->session->set_flashdata('error', 'Some error in material mapping.');

        }
    }

    public function addEditMaterial(){
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        $url = $_SERVER['HTTP_REFERER'];
        $material_id = $this->input->post('material_id');
        // $material_name = $this->input->post("material_name");
        $material_type = $this->input->post("material_type"); 
        $sku_new = $this->input->post("sku_new"); 
        $material_tag = $this->input->post("material_tag");
        // $material_code = $this->input->post("material_code");
        $unit = $this->input->post("unit");
        $unit_in_sect = $this->input->post("unit_in_sect"); 
        $material_type_data = $this->input->post("material_type_data");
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

        // if(empty($material_name)){
        //     $this->session->set_flashdata('error', 'please complete all fields.');
        //     redirect($_SERVER['HTTP_REFERER'],'refresh');die();
        // }
        $id = !empty($material_id) ? $material_id : null;
        if(empty($id)){
            $msg = 'Material Id';
            $this->session->set_flashdata('error', 'Some error Occured.'.$msg.' Not Found!!!');
            redirect($_SERVER['HTTP_REFERER'],'refresh');die();
        }

        // $array_arg_check = array("table"=>"materials_new","fieldname"=>"material_code","id"=>$material_code,"fieldnotequal"=>"material_id","fieldnotid"=>$id);
        // $already_name = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);
        // // echo $this->db->last_query();
        // // exit;
        // if($already_name !='') {
        //     $msg = "Material Code";
        //     $this->session->set_flashdata('error', $msg.' is already exits.');
        //     redirect($_SERVER['HTTP_REFERER'],'refresh');die();
        // }


        $dataArray = array(
            'user_id' => $this->user_id,
            'company_id ' => $this->company_id,
            // 'material_name ' => $material_name,
            'materialtype_id ' => $material_type,
            'materialtag_id' => $material_tag,
            // 'material_code ' => $material_code,
            'unit_in_sect' => $unit_in_sect,
            'material_type_data' => $material_type_data,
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
            'sub_sku_qty' => $sku_new,
            'material_formula' => $material_formula ?? null 

        );
        
        if($_FILES['material_image'] && $_FILES['material_image']['name']) {
             //validation#vipin@20june2023
            $valid_img = $this->Sitefunction->uploadFileExtensionValidity($_FILES['material_image']['name'],'image');
            if($valid_img){
                $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."material_images/";
                $dataArray['material_image'] = $this->ImageUpload->file_upload($upload_path,'material_image');
            }
        }

        $dataArray['updated_at'] = CURRENT_DATETIME;
        $this->db->where('material_id', $material_id);
        $this->db->update('materials_description', $dataArray);
        
        
        #Add by ankit    
        $material_qrcode = $this->generateMaterialQRCode($material_id);
        $array_up = array("material_qrcode"=>$material_qrcode);   
        $this->db->where('material_id', $material_id);
        $id1 = $this->db->update('materials_description', $array_up); 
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
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol
        
        $material_id = $this->input->get("material_id");
        if($material_id !=''){
            $where = array(
                'md.material_id' => $material_id,
                'md.deleted_at' => '0000-00-00 00:00:00'
            );
            $this->db->select('*')
            ->join('material_subSku as ms','md.materialsubsku_id = ms.materialsubsku_id','Left')
            ->join('material_types as mt','md.materialtype_id = mt.materialtype_id','Left')
            ->where($where);
            $data['edit_data'] = $this->db->get('materials_description as md')->row();
            // $data['edit_data'] = $this->Sitefunction->getIdWiseData("materials_description","material_id",$material_id);
            $data['material_id'] = $material_id;
        }
        $data['material_units'] = $this->MaterialModel->getMaterialUnits();
        
        $data['material_type_list'] = $this->Sitefunction->getIdWiseDataAllData("material_types","company_id",$this->company_id);

        $this->db->where('company_id', $this->company_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->select('*');
        $res = $this->db->get('material_tags');
        $data['material_tag_list'] = $res->result();
        // print_r($data['edit_data']);
        // exit;  
        $data['active_twin'] = 'material';
        $data['active_material'] = 'material';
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

    public function materialTypeDelete($id)
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        if($id !=''){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("material_types","materialtype_id",$id,$deleteUp);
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

            if($material_id !=''){
                $data['edit_data'] = $this->Sitefunction->getIdWiseData("materials","material_id",$material_id);
                $data['material_id'] = $material_id;
            }
            $data['material_type_list'] = $this->MaterialModel->MaterialtypeList($plant_id,$module_id);
            $array_arg = array("company_id"=>$company_id,"module_id"=>$module_id);
            
            //$data['material_list'] = $this->MaterialModel->getMaterialListLimit("materials_new","company_id",$company_id);
            $data['material_list'] = $this->MaterialModel->getmapmoduleAllData($module_id);

            $data['material_units'] = $this->MaterialModel->getMaterialUnits();
            if($user_role == 2){
                $data['plant_list'] = $this->MaterialModel->getPlantListCompanywise($company_id);
            }
            $this->load->view('material/material_store',$data);
        }
        else
        {
            redirect('/', 'refresh');
        }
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

        //validation#vipin@20june2023
        $ext = pathinfo($_FILES['material_update_file']['name'], PATHINFO_EXTENSION);
        if($ext != 'xlsx'){
            $this->session->set_flashdata('success', 'Please upload valid excel(xlsx) file');
            $url = $_SERVER['HTTP_REFERER'];
            redirect($url,'refresh');
        }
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
        $rid = $this->input->get("rid");
        if(!empty($rid)){
            $data['report_data'] = $this->Sitefunction->getIdWiseData("tbl_iot_report_label","id",$rid);
        }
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
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        $status = $this->input->post("status");
        $material_id = $this->input->post("material_id");
        
        if($material_id !=''){
            if($status == 'Enable'){
                 $statusnew  = 0;
            }
           if($status == 'Disable'){
                $statusnew  = 1;
            }
            $data_up = array(
                "material_status"=>$statusnew,
            );  
            $this->Sitefunction->updateData("materials_description","material_id",$material_id,$data_up);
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
        $data['active_twin'] = 'material';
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
                    $loc_arg_check = array("table"=>"material_subSku","fieldname"=>"material_sub_sku_code","id"=>$material_code,"fieldname2"=>"company_id","id2"=>$this->company_id);
                    $localready = $this->Sitefunction->checkAlreadyExitsName($loc_arg_check);
                   
                    if($localready == '')
                    {
                        $insert_subsku_data = array(
                            "material_sub_sku"=>$material_name,
                            "material_sub_sku_code"=>$material_code,
                            "user_id"=>$this->user_id,
                            "company_id"=>$this->company_id,
                        );
                        $data_insert_subsku_id = $this->Sitefunction->insertData("material_subSku",$insert_subsku_data);
                        // create qr code
                        // $material_qrcode = $this->generateMaterialQRCode($data_insert_subsku_id);
                        // $array_up = array("material_qrcode"=>$material_qrcode);
                        // $this->db->update("material_subSku",$array_up,array("materialsubsku_id" => $material_id));
                        //end

                        if(!empty($data_insert_subsku_id)){
                            $insert_data = array(
                                // "material_name"=>$material_name,
                                "materialtype_id"=>$materialtype_id,
                                "unit"=>$material_unit,
                                "company_id"=>$this->company_id,
                                "initial_quantity"=>$initial_quantity,
                                "minimum_quantity"=>$minimum_quantity,
                                "maximum_quantity"=>$maximum_quantity,
                                "materialsubsku_id"=>$data_insert_subsku_id,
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

                            $data_insert_mat_id = $this->Sitefunction->insertData("materials_description",$insert_data);
                            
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
    //store mapping of sku and sub sku 
    public function mapmaterialStore(){
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol
        
        $user_modules = $this->input->post("user_modules");
        $material_id = $this->input->post("material_id");

        $user_modules = is_array($user_modules) ? array_filter($user_modules) : [];
        //if material id exist
        if(!$material_id){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            respond_ajax_or_redirect_back('admin/digital-twin-new/materials', array('success' => false, 'error' => 'Please complete all fields.'), 'refresh');
            return;
        }

        if(!$user_modules){
            $this->Sitefunction->deleteData("materials_description","material_id",$material_id); 
            $this->session->set_flashdata('success', 'Material map succesfully.');
            respond_ajax_or_redirect_back('admin/digital-twin-new/materials', array('success' => true), 'refresh');
            return;
        }
        #changes by vipin@15mar2023
        $user_modules = implode(',', $user_modules);
        $is_update = $this->db->update('materials_description',array('module_id' => $user_modules),array('material_id' =>$material_id ));
        if($is_update){
            //@maulik@mixpanel-11/11/2024
            $materialData = $this->Sitefunction->fetchData("materials_description",array("material_id"=>$material_id))[0]??"";
            if($materialData){
                $materialTypeData = $this->Sitefunction->fetchData("material_types",array("materialtype_id"=>$materialData->materialtype_id),"material_type")[0]??"";
                if($materialTypeData){

                    $this->MixPanelModal->trackActivity(
                        $this->user_id,
                        'Admin - Material mapping changed',
                        array(
                            // "Module ID" => $this->module_id,
                            "Company ID" =>  $this->company_id,
                            'Material Id' => $material_id,
                            'Material Name' => $materialTypeData->material_type
                        )
                    );
                }
            }
            
           $this->session->set_flashdata('success', 'Material map succesfully.');
           echo json_encode(array("message"=>"Material map succesfully","status"=>'success'));die();
        }
        else
        {
            $this->session->set_flashdata('error', 'Some error in material mapping.');

        }
        // redirect('admin/digital/twin?machine=3','refresh');



        //commented on 15mar2023
        // $assigned_data = $this->MaterialModel->getMaterialAssignedModules($material_id);
        // $assigned_modules = $assigned_data->module_assigned ? explode(',', $assigned_data->module_assigned) : array();

        // $add_array = array_diff($user_modules, $assigned_modules);
        // $add_array = array_filter($add_array);
        // $remove_array = array_diff($assigned_modules, $user_modules);
        // $remove_array = array_filter($remove_array);
        // print_r($add_array);
        // print_r($remove_array);
        // echo 'vipin';
        // exit;
        // if($add_array){
        //     foreach ($add_array as $key => $value) {
        //         $insert_data = array(
        //             "user_id"=>$this->user_id,
        //             "material_id"=>$material_id,
        //             "module_id"=>$value,
        //             "created_at"=>CURRENT_DATETIME,
        //         );
        //         $id = $this->Sitefunction->insertData("materials_description",$insert_data);
        //     }
        // }

        // if($remove_array){
        //     foreach ($remove_array as $key => $value) {
        //         $this->db->query("DELETE FROM material_map WHERE module_id = '".$value."' AND material_id = '".$material_id."'");
        //     }
        // }

        // $this->session->set_flashdata('success', 'Material map succesfully.');
        // redirect('admin/digital/twin?machine=3','refresh');
    }
    // sub sku list @vipin
    public function materialsubskuList()
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed
        $materialsubsku_id = $this->input->get("materialsubsku_id");
        // in case of edit
        if($materialsubsku_id !=''){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("material_subSku","materialsubsku_id",$materialsubsku_id);
            $data['materialsubsku_id'] = $materialsubsku_id;
            
        }
        //get all material units
        $data['material_units'] = $this->MaterialModel->getMaterialUnits();
        //get all department list
        $data['department_list'] = $this->DepartmentModel->departmentListPlantWise($this->plant_id);
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        //get all sub sku list
        $data['materialsubsku_list'] = $this->Sitefunction->getIdWiseDataAllData("material_subSku","company_id",$this->company_id);
        if($this->user_role == 2){
            //get all plant list
            $data['plant_list'] = $this->MaterialModel->getPlantListCompanywise($this->company_id);
        }

        // $data['sub_sku_list'] = $this->Sitefunction->getIdWiseDataAllData("material_subSku","company_id",$this->company_id);
        $data['active_twin'] = 'material';
        $data['active_material'] = 'sub sku';
        $this->load->view('material/material_subsku',$data);
    }
    //add subsku data @vipin
    public function materialsubSkuStore(){
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol
        
        $material_name = $this->input->post("material_name");
        $material_code = $this->input->post("material_code");
        $material_sub_sku_unit = $this->input->post("material_sub_sku_unit");
        $material_sub_sku_type = $this->input->post("material_sub_sku_type");
        $material_id = $this->input->post("material_id");
        $material_qrcode = $this->input->post("material_qrcode");
        //if name and code exist
        if(!$material_name || !$material_code){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect('admin/material/subsku','refresh');die();
        }

        $check_condi = array("deleted_at"=>"0000-00-00 00:00:00","company_id"=>$this->company_id,"material_sub_sku_code"=>$material_code);
        //In case of edit
        if($material_id):
            $check_condi['materialsubsku_id !='] = $material_id;
        endif;
        $location_already = $this->db->get_where("material_subSku",$check_condi)->result()[0] ?? "";

        //if subsku already exist
        if($location_already):
            $this->session->set_flashdata('error', 'Sub Sku Code Already Existed.');
            redirect('admin/material/subsku','refresh');die();
        endif;

        $insert_data = array(
            "material_sub_sku"=>$material_name,
            "material_sub_sku_code"=>$material_code,
            "material_sub_sku_unit"=>$material_sub_sku_unit,
            "material_sub_sku_type"=>$material_sub_sku_type,
            "user_id"=>$this->user_id,
            "company_id"=>$this->company_id,
        );
        //in case of edit
        if($material_id){
            $insert_data['updated_at'] = CURRENT_DATETIME;                
            $this->db->update("material_subSku",$insert_data,array("materialsubsku_id"=>$material_id));
        }else{
            //if inserted new
            $insert_data['created_at'] = CURRENT_DATETIME;
            $material_id = $this->db->insert("material_subSku",$insert_data);
        }
        //if qr code not available then create new
        if(!$material_qrcode){
            $material_qrcode = $this->generateMaterialQRCode($material_id);
            $array_up = array("material_qrcode"=>$material_qrcode);
            $this->db->update("material_subSku",$array_up,array("materialsubsku_id" => $material_id));
        }

        $this->session->set_flashdata('success', 'Sub Sku added succesfully.');
        redirect('admin/material/subsku','refresh');exit();
    }
    // to delete sub sku
    public function materialSubskuDelete($id)
    {
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        //check if id already exist
        if($id !=''){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("material_subSku","materialsubsku_id",$id,$deleteUp);

            #ActivityLog-start
            $logData = [
                "action"=>"delete",
                "table_name"=>"material_subSku",
                "table_id"=>$id,
                "log_type"=>'material_sub_sku_delete',
                "additional_data"=>"materialsubsku_id = $id",
                "existing_entry"=>null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end

            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function test()
    {
        $this->load->model('FormViaFormSubModel');
        $this->load->model('FormViaFormMainModel');
        $fvf_sub_audit_id = 6223;
        $is_QRscan = 1;
        $res['id'] = $fvf_sub_audit_id;
        // $array_arg = array("user_id"=>$this->user_id,"fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_sub_form_id"=>$fvf_sub_form_id,"fvf_sub_audit_id"=>$fvf_sub_audit_id);
        $subauditlist = $this->Sitefunction->getIdWiseData("form_via_form_sub_audits","fvf_sub_audit_id",$fvf_sub_audit_id);
        echo '<pre>';
        print_r($subauditlist);
         $auditor_data = $this->Sitefunction->getIdWiseData("users","user_id",$subauditlist->user_id);
        print_r($auditor_data);
        $res['sub_audit_data']['audit_data']['auditor'] = $auditor_data ? $auditor_data->firstname." ".$auditor_data->lastname : '';
        $res['sub_audit_data']['audit_data']['created_at'] = $subauditlist->created_at;
        // $array_arg = array("user_id"=>$this->user_id,"fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_sub_form_id"=>$fvf_sub_form_id,"fvf_sub_audit_id"=>$fvf_sub_audit_id);
        $array_arg = array("fvf_sub_audit_id"=>$fvf_sub_audit_id,"is_QRscan"=>$is_QRscan);
         $subauditdetail = $this->FormViaFormSubModel->getSubAuditDetailApiCond($array_arg);
        print_r($subauditdetail);
        // exit;
        foreach ($subauditdetail as $key => $value_d) {

            if($value_d->fvf_sub_field_type == "Attachment"){
                $value_d->answer = $value_d->answer ?  site_url()."uploads/form_via_form/answertype_attachment/".$value_d->answer : "";
            }

            $value_d->answer_image = $value_d->answer_image ?  site_url()."uploads/form_via_form/answer_images/".$value_d->answer_image : "";
            $option_audit = $this->FormViaFormSubModel->getFvFOptionAuditListApi($value_d->fvf_sub_ans_id);
            $value_d->option_audit = $option_audit;

            $auditdata[] = array(
                'question' => $value_d->fvf_sub_field_name,
                'answer' => $value_d->answer,
                'answer_image' => $value_d->answer_image
            );
        }
        $res['sub_audit_data']['audit_answers'] = $auditdata;

            print_r($auditdata);
            $fvf_main_audit_id = 50772;
            $mainauditlist = $this->Sitefunction->getIdWiseData("form_via_form_main_audits","fvf_main_audit_id",$subauditlist->fvf_main_audit_id);
            print_r($subauditlist);
             $main_auditor_data = $this->Sitefunction->getIdWiseData("users","user_id",$mainauditlist->user_id);
            print_r($auditor_data);
            $res['main_audit_data']['audit_data']['auditor'] = $main_auditor_data ? $main_auditor_data->firstname." ".$main_auditor_data->lastname : '';
            $res['main_audit_data']['audit_data']['created_at'] = $mainauditlist->created_at;

            $array_arg = array("fvf_main_audit_id"=>$fvf_main_audit_id,"is_QRscan"=>$is_QRscan);
            $auditdetail = $this->FormViaFormMainModel->getMainAuditDetailNewApi($array_arg);
             print_r($auditdetail);
             $auditdata = array();
             foreach ($auditdetail as $key => $value) {

                if($value->fvf_main_field_type == "Attachment"){
                    $value->answer = $value->answer ?  site_url()."uploads/form_via_form/answertype_attachment/".$value->answer : "";
                }

                if($value->answer_image):
                    $answer_image_ex = explode(',',$value->answer_image);
                    $answer_multi = array();
                    foreach($answer_image_ex as $multi_img):
                        $image_url_multi = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/answer_images/".$multi_img;
                        if(file_exists($image_url_multi)):
                            $answer_multi[] = site_url().$image_url_multi;
                        endif;
                    endforeach;
                    $value->answer_image = implode(',',$answer_multi);
                endif;

                $option_audit = $this->FormViaFormMainModel->getFvFOptionAuditListApi($value->fvf_main_ans_id);
                $value->option_audit = $option_audit;

                $value->is_edit_icon = "0";
                $edit_arr = array("Textbox","Number","Dropdown","Checkbox","Radio","User","Resource","Date","DateTime","Scoring");
                if(in_array($value->fvf_main_field_type,$edit_arr) && $value->task_status <= 1 && $value->user_id == $user_id && !$value->workflow_userids && $value->is_hide_question == 0){
                    $is_edit_btn = $this->FormViaFormMainModel->checkAuditEditBtn(array("audit_id"=>$fvf_main_audit_id,"approve_status"=>$approve_data->approve_status));
                    $value->is_edit_icon = $is_edit_btn ? "1" : "0";
                }

                if($value->fvf_main_field_type == "MultipleImage" && $value->answer):
                    $answer_ex = explode(',',$value->answer);
                    $answer_multi = array();
                    foreach($answer_ex as $multi_img):
                        $image_url_multi = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/answer_images/".$multi_img;
                        if(file_exists($image_url_multi)):
                            $answer_multi[] = site_url().$image_url_multi;
                        endif;
                    endforeach;
                    $value->answer = implode(',',$answer_multi);
                endif;

                $value->is_qty_apr_btn = 0;
                $field_data = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_field_id"=>$value->fvf_main_field_id),"is_value_approval,order_sequence")[0] ?? "";
                if($field_data->is_value_approval):
                    $qty_data = $this->Sitefunction->fetchData("material_store",array("answer_id"=>$value->fvf_main_ans_id),"is_approved")[0] ?? "";
                    $value->is_qty_apr_btn = $qty_data && !$qty_data->is_approved ? 1 : 0;
                endif;

                /* Planned Value*/
                $planned_value = $this->FormViaFormMainModel->getQuestionPlannedValueApi($value->fvf_main_field_id);
                $value->is_answer_color = "";
                if($planned_value && is_numeric($value->answer) && $value->answer > $planned_value):
                    $value->is_answer_color = "#F54819";
                endif;
                /* end*/
                

                //@kiran : Proper Sequencing of Section and Question
                $section_data = $this->Sitefunction->fetchData("form_via_form_main_sections",array("fvf_section_id"=>$value->fvf_section_id),"order_sequence")[0] ?? "";
                $value->order_sequence_question = $field_data->order_sequence ?? 0;
                $value->order_sequence_section = $section_data->order_sequence ?? 0;
                // $auditdata[] = $value;
                 $auditdata[] = array(
                    'question' => $value->fvf_main_field_name,
                    'answer' => $value->answer,
                    'answer_image' => $value->answer_image
                );
                
            }
            $res['main_audit_data']['audit_answers'] = $auditdata;
            print_r($auditdata);
             echo json_encode($res);
            exit;
             echo json_encode($res);
             echo '{
    "main_audit_data": {
        "audit_data": {
                "auditor": "Kiran",
                "created_at":"2022-01-01 05:00:00"
        },
        "audit_answers": [
            {
              "question": "Test question",
              "answer": "My answer"
            }
        ]
    }
    ,
    "sub_audit_data": {
        "audit_data": {
                "auditor": "Kiran",
                "created_at":"2022-01-01 05:00:00"
        },
        "audit_answers": [
            {
              "question": "Test sub question",
              "answer": "My sub answer"
            }
        ]
    }
}';

    }
}

?>