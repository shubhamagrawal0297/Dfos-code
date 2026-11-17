<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class DigitalTwinNewController extends CI_Controller {

    public function __construct(){
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];     //@preamshankar@13062024 - To get userId
    }
    
    /* --------------------------- Materials ---------------- */
    public function digitalTwinMaterials(){
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed
        $data['active_twin'] = 'material';
        $data['active_material'] = 'material';
        $this->load->view("digital_twin_new/materials/digital_twin_materials",$data);
    }
    public function materialFilter(){
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        $this->load->model('MaterialModel');
        
        $postData = $this->input->post();
        
        ## Read value
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length']; // Rows display per page
        $columnIndex = $postData['order'][0]['column']; // Column index
        $columnName = $postData['columns'][$columnIndex]['data']; // Column name
        $searchValue = $postData['search']['value']; // Search value

        $arg_total = array("company_id"=>$this->company_id,"user_role"=>$this->user_role,"is_total"=>1);
        $totalRecords = $this->MaterialModel->materialsListDigitalTwinNew($arg_total);
        
        $arg = array("company_id"=>$this->company_id, "user_id"=>$this->user_id, "searchValue"=>$searchValue,"is_limit"=>1,"rowperpage"=>$rowperpage,"start"=>$start,"user_role"=>$this->user_role); //@preamshankar@13062024 - To add user_id in arg
        $records = $this->MaterialModel->materialsListDigitalTwinNew($arg);
        

        $arg['is_limit'] = 0;
        $arg['is_total'] = 1;
        $totalRecordsWithFilter = $this->MaterialModel->materialsListDigitalTwinNew($arg);

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter,
            "aaData" => $records
        );
        echo json_encode($response);  
    }
    public function materialDelete($id){
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@27112024#brokenaccesscontrol

        if(!$id){
            redirect_back('admin/digital-twin-new/materials');
        }
        $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
        $this->Sitefunction->updateData("materials_description","material_id",$id,$deleteUp);

        #ActivityLog-start
        $logData = [
            "action"=>"delete",
            "table_name"=>"materials_description",
            "table_id"=>$id,
            "log_type"=>'material_delete',
            "additional_data"=>"material_id = $id",
            "existing_entry"=>null
        ];
        $this->ActivityLogModel->log_activity($logData);
        #ActivityLog-end

        //@maulik@mixpanel-11/11/2024
        $materialData = $this->Sitefunction->fetchData("materials_description",array("material_id"=>$id))[0]??"";
        if($materialData){
            $materialTypeData = $this->Sitefunction->fetchData("material_types",array("materialtype_id"=>$materialData->materialtype_id),"material_type")[0]??"";
            if($materialTypeData){

                $this->MixPanelModal->trackActivity(
                    $this->user_id,
                    'Admin - Material Deleted',
                    array(
                        // "Module ID" => $this->module_id,
                        "Company ID" =>  $this->company_id,
                        'Material Id' => $id,
                        'Material Name' => $materialTypeData->material_type
                    )
                );
            }
        }

        $this->session->set_flashdata('success', 'Deleted Successfully.');
        redirect_back('admin/digital-twin-new/materials');
    }
    public function materialMapView(){

        $this->load->model('MaterialModel');

        $material_id = $this->input->get("material_id");
        if(!$material_id){
            return "";
        }
        $material_data = $this->Sitefunction->getIdWiseData("materials_description","material_id",$material_id);
        // $assigned_data = $this->MaterialModel->getMaterialAssignedModules($material_id);
        $module_list = $this->ModuleModel->getModulesFromCompanyIds(array('id'=>$this->company_id));
        $data['module_list'] = $module_list;
        // $data['modules_assigned'] = $assigned_data->module_assigned;
        $data['modules_assigned'] = $material_data->module_id;
        $data['material_data'] = $material_data;
        $data['material_id'] = $material_id;
        // print_r($data);
        // exit;
        $this->load->view("digital_twin_new/materials/material_map_new",$data);
    }
    public function materialAddView(){
        $material_id = $this->input->get('material_id');
        $data['material_id'] = $material_id;
        if($material_id){
            $material_data = $this->Sitefunction->fetchData("materials_new",array("material_id"=>$material_id))[0] ?? "";
            $data['material_data'] = $material_data;
        }
        $this->load->view("digital_twin_new/materials/material_add_new",$data);
    }
    public function materialInsert(){
        
        $material_name = $this->input->post("material_name");
        $material_code = $this->input->post("material_code");
        $material_id = $this->input->post("material_id");
        $material_qrcode = $this->input->post("material_qrcode");

        if(!$material_name || !$material_code){
            echo json_encode(array("message"=>"Please complete all fields","status"=>0));die();
        }

        $check_condi = array("deleted_at"=>"0000-00-00 00:00:00","company_id"=>$this->company_id,"material_code"=>$material_code);
        if($machine_id):
            $check_condi['material_id !='] = $material_id;
        endif;
        $location_already = $this->Sitefunction->fetchData("materials_new",$check_condi,"material_id,material_name")[0] ?? "";

        if($location_already):
            echo json_encode(array("message"=>"Name already exits.","status"=>0));die();
        endif;

        $insert_data = array(
            "material_name"=>$material_name,
            "material_code"=>$material_code,
            "user_id"=>$this->user_id,
            "company_id"=>$this->company_id,
        );
        
        if($material_id){
            $insert_data['updated_at'] = CURRENT_DATETIME;                
            $this->Sitefunction->updateData("materials_new","material_id",$material_id,$insert_data);
        }else{
            $insert_data['created_at'] = CURRENT_DATETIME;
            $material_id = $this->Sitefunction->insertData("materials_new",$insert_data);
        }
        
        if(!$material_qrcode){
            $material_qrcode = $this->generateMaterialQRCode($material_id);
            $array_up = array("material_qrcode"=>$material_qrcode);
            $this->Sitefunction->updateData("materials_new","material_id",$material_id,$array_up);
        }

        echo json_encode(array("status"=>1));die();
    }
    function generateMaterialQRCode($material_id){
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
    /* --------------------------- End -----------------------*/

    /* ------------ SAP ----------------*/

    public function digitalTwinSap(){
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed
        $data['active_twin'] = 'sap';
        $this->load->view("digital_twin_new/sap/digital_twin_sap",$data);
    }
    public function sapFilter(){
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed

        $this->load->model('DigitalTwinModel');

        $postData = $this->input->post();

        ## Read value
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length']; // Rows display per page
        $columnIndex = $postData['order'][0]['column']; // Column index
        $columnName = $postData['columns'][$columnIndex]['data']; // Column name
        $searchValue = $postData['search']['value']; // Search value

        $arg_total = array("company_id"=>$this->company_id,"user_role"=>$this->user_role,"is_total"=>1);
        $totalRecords = $this->DigitalTwinModel->sapListDigitalTwinNew($arg_total);
        
        $arg = array("company_id"=>$this->company_id,"searchValue"=>$searchValue,"is_limit"=>1,"rowperpage"=>$rowperpage,"start"=>$start,"user_role"=>$this->user_role);
        $records = $this->DigitalTwinModel->sapListDigitalTwinNew($arg);

        $arg['is_limit'] = 0;
        $arg['is_total'] = 1;
        $totalRecordsWithFilter = $this->DigitalTwinModel->sapListDigitalTwinNew($arg);

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter,
            "aaData" => $records
        );
        echo json_encode($response);
    }
    public function sapDelete($id){
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed

        if(!$id){
            redirect_back('admin/digital-twin-new/sap');
        }
        $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
        $this->Sitefunction->updateData("sap","sap_id",$id,$deleteUp);
        #ActivityLog-start @Nilesh@05112026 Digital Twin API delete
        $logData = [
            "action" => "delete",
            "table_name" => "sap",
            "table_id" => $id,
            "log_type" => 'sap_delete',
            "additional_data" => "Digital Twin API delete, sap_id = " . $id,
            "existing_entry" => null
        ];
        $this->ActivityLogModel->log_activity($logData);
        #ActivityLog-end
        $this->session->set_flashdata('success', 'Deleted Successfully.');
        $_GET['machine'] = 4;
        redirect_back('admin/digital-twin-new/sap');
    }
    public function sapAddView(){
        $sap_id = $this->input->get('sap_id');
        $data = array();
        if($sap_id){
            $data['sap_data'] = $this->Sitefunction->fetchData("sap",array("sap_id"=>$sap_id))[0] ?? "";
        }
        $this->load->view("digital_twin_new/sap/sap_add_new",$data);
    }
    public function sapInsert(){

        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed

        $sap_name = $this->input->post('sap_name');
        $sap_url = $this->input->post('sap_url');
        $sap_id  = $this->input->post('sap_id');

        if(!$sap_name || !$sap_url){
            echo json_encode(array("message"=>"Please complete all fields.","status"=>0));die();
        }

        $dataArray = array(
            "company_id"=>$this->company_id,
            "sap_name"=> $sap_name,
            "sap_url" => $sap_url,
        );

        if($sap_id){
            $dataArray['updated_at'] = CURRENT_DATETIME;
            $this->Sitefunction->updateData("sap","sap_id",$sap_id,$dataArray);
            $this->session->set_flashdata('success', 'Updated Successfully.');
        }else{
            $dataArray['created_at'] = CURRENT_DATETIME;
            $dataArray['updated_at'] = CURRENT_DATETIME;
            $this->Sitefunction->insertData("sap",$dataArray);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
        }
        $_GET['machine'] = 4;
        echo json_encode(array("status"=>1));die();
    }

    /* -------- End ------------ */

    /* ------------ BOT -------------*/

    public function digitalTwinBot(){
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed
        $data['active_twin'] = 'bot';
        $this->load->view("digital_twin_new/bot/digital_twin_bot",$data);
    }
    public function botFilter(){
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed
        
        $this->load->model('DigitalTwinModel');

        $postData = $this->input->post();

        ## Read value
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length']; // Rows display per page
        $columnIndex = $postData['order'][0]['column']; // Column index
        $columnName = $postData['columns'][$columnIndex]['data']; // Column name
        $searchValue = $postData['search']['value']; // Search value

        $arg_total = array("company_id"=>$this->company_id,"user_role"=>$this->user_role,"is_total"=>1);
        $totalRecords = $this->DigitalTwinModel->botListDigitalTwinNew($arg_total);
        
        $arg = array("company_id"=>$this->company_id,"searchValue"=>$searchValue,"is_limit"=>1,"rowperpage"=>$rowperpage,"start"=>$start,"user_role"=>$this->user_role);
        $records = $this->DigitalTwinModel->botListDigitalTwinNew($arg);

        $arg['is_limit'] = 0;
        $arg['is_total'] = 1;
        $totalRecordsWithFilter = $this->DigitalTwinModel->botListDigitalTwinNew($arg);

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter,
            "aaData" => $records
        );
        echo json_encode($response);
    }
    public function botDelete($id){
        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed

        if(!$id){
            redirect_back('admin/digital-twin-new/bot');
        }
        $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
        $this->Sitefunction->updateData("bot","bot_id",$id,$deleteUp);
        #ActivityLog-start @Nilesh@05112026 Digital Twin bot delete
        $logData = [
            "action" => "delete",
            "table_name" => "bot",
            "table_id" => $id,
            "log_type" => 'bot_delete',
            "additional_data" => "Digital Twin bot delete, bot_id = " . $id,
            "existing_entry" => null
        ];
        $this->ActivityLogModel->log_activity($logData);
        #ActivityLog-end
        $this->session->set_flashdata('success', 'Deleted Successfully.');
        redirect_back('admin/digital-twin-new/bot');
    }
    public function botAddView(){
        $bot_id = $this->input->get('bot_id');
        $data = array();
        if($bot_id){
            $data['bot_data'] = $this->Sitefunction->fetchData("bot",array("bot_id"=>$bot_id))[0] ?? "";
        }
        $this->load->view("digital_twin_new/bot/bot_add_new",$data);
    }
    public function botInsert(){

        $this->UrlAccessModel->canAcessDigitalTwin(); //@mitesh@14112024#brokenaccesscontrol, You can pass specific roles here if needed

        $bot_name = $this->input->post('bot_name');
        $bot_url = $this->input->post('bot_url');
        $bot_id  = $this->input->post('bot_id');

        if(!$bot_name || !$bot_url){
            echo json_encode(array("message"=>"Please complete all fields.","status"=>0));die();
        }
        
        $dataArray = array(
            "company_id"=>$this->company_id,
            "bot_name"=> $bot_name,
            "bot_url" => $bot_url,
        );

        if($bot_id){
            $dataArray['updated_at'] = CURRENT_DATETIME;
            $this->Sitefunction->updateData("bot","bot_id",$bot_id,$dataArray);
            $this->session->set_flashdata('success', 'Updated Successfully.');
        }else{
            $dataArray['created_at'] = CURRENT_DATETIME;
            $dataArray['updated_at'] = CURRENT_DATETIME;
            $this->Sitefunction->insertData("bot",$dataArray);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
        }
        echo json_encode(array("status"=>1));die();
    }

    /* ------- End -------------*/
    
}

?>