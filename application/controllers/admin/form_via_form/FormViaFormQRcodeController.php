<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class FormViaFormQRcodeController extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('FormViaFormQRCodeModel');
        $this->load->model('LocationModel');
        $this->load->model('MaterialModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();
    }

    public function qrcodeList($form_id){

        $form_type = $this->input->get("form_type");

        if(!$form_type || !$form_id){
            redirect($_SERVER['HTTP_REFERER']);
        }

        $form_name = "";
        if($form_type){
            if($form_type == "main"){
                $form_data = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$form_id);
                $form_name = $form_data ? $form_data->fvf_main_form_name : "";
            }
            if($form_type == "sub"){
                $form_data = $this->Sitefunction->getIdWiseData("form_via_form_sub_forms","fvf_sub_form_id",$form_id);
                $form_name = $form_data ? $form_data->fvf_sub_form_name : "";
            }
        }
        
        $form_type_check = $form_type == "main" ? 1 : 2;
        $qrcodes = $this->FormViaFormQRCodeModel->getMainFormQRcodeList(array("form_id"=>$form_id,"form_type"=>$form_type_check));
        
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $resource_list = $this->LocationModel->getResourceListCompanyWise($array_arg);

        $material_list = $this->MaterialModel->getMaterialListLimit("materials_new","company_id",$this->company_id);
        
        $data['resource_list'] = $resource_list;
        $data['material_list'] = $material_list;
        $data['qrcodes'] = $qrcodes;
        $data['form_id'] = $form_id;
        $data['form_type'] = $form_type;
        $data['form_name'] = $form_name;

        $this->load->view("form_via_form/qrcode/form_qrcode_list",$data);
    }

    public function qrcodeStore(){

        $form_id = $this->input->post("form_id");
        $form_type = $this->input->post("form_type");
        $resource_id = $this->input->post("resource_id");
        $material_id = $this->input->post("material_id");

        if(!$form_id || !$form_type || (!$resource_id && !$material_id)){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        $form_type_check = $form_type == "main" ? 1 : 2;
        $array_arg = array("form_id"=>$form_id,"form_type"=>$form_type_check,"resource_id"=>$resource_id,"material_id"=>$material_id);
        $already = $this->FormViaFormQRCodeModel->checkQRcodeAlready($array_arg);

        if($already){
            $this->session->set_flashdata('error', 'Combination of QRCODE already Exits.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $qrcode = null;

        $insert_array = array(
            "form_id"=>$form_id,
            "form_type"=>$form_type_check,
            "resource_id"=>$resource_id ? $resource_id : null,
            "material_id"=>$material_id ? $material_id : null,
            "qrcode"=>$qrcode,
            "created_at"=>CURRENT_DATETIME
        );

        $inserted_id = $this->Sitefunction->insertData("form_via_form_qrcodes",$insert_array);

        if(!$inserted_id){
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $qrcode_type = $form_type."_resource_material";
        $qrdata_array = array(
            "fvf_main_form_id"=>$form_type == "main" ? $form_id : "0",
            "fvf_sub_form_id"=>$form_type == "sub" ? $form_id : "0",
            "fvf_qrcode_id"=>(string)$inserted_id,
            "type"=>$qrcode_type,
        );
        $qrcode = $this->FormViaFormQRCodeModel->generateFvfQRcodes($qrdata_array);
        $update_qr = array("qrcode"=>$qrcode);
        $this->Sitefunction->updateData("form_via_form_qrcodes","fvf_qrcode_id",$inserted_id,$update_qr);

        $this->session->set_flashdata('success', 'Created Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function qrcodeDelete($qrcode_id){
        
        $qrdata = $this->Sitefunction->getIdWiseData("form_via_form_qrcodes","fvf_qrcode_id",$qrcode_id);
        if($qrcode_id && $qrdata){
            $this->Sitefunction->deleteData("form_via_form_qrcodes","fvf_qrcode_id",$qrcode_id);
            $file_url = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/qrcodes/".$qrdata->qrcode;
            if(file_exists($file_url)){
                unlink($file_url);
            }
            $this->session->set_flashdata('success', 'Deleted Successfully.');
        }
        redirect($_SERVER['HTTP_REFERER']);
    }
    
}

?>