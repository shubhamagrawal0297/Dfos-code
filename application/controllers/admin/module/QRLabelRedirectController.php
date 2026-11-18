<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
//@kiran@25062025#qrlabelredirection - 386950 - Client requires a QR code printed on each route card to show the current state. - (Audit QR)
class QRLabelRedirectController extends CI_Controller
{
    //protected $company_id;
    
    public function __construct(){
        parent::__construct();
        #Nilesh@20112025 missing login detail check condition 
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
            redirect("login",'refresh');
            die();
        }
        #end
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];

        $this->load->model('ImageUpload');
    }

    public function index(){
        $module_id = $this->input->get('module_id');
        //@bhavesh@01072025 - module list dropdown based on new design
        $module_id = $this->input->get("module_id");
        $user_admin_modules = '';
        if ($this->user_role == 5 || $this->user_role == 7) { // @maulik@18072024 - add condition for it admin to get only admin purpose modules list for edit
            $user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $this->user_id);
            $user_admin_modules = $user_data->user_admin_modules ? $user_data->user_admin_modules : '';
        }

        $arg = array("company_id" => $this->company_id, 'user_modules' => $user_admin_modules);
        $module_list = $this->ModuleModel->module_list($arg);

        $module_id = $module_id ? $module_id : (!empty($module_list) ? $module_list[0]->module_id : '');
        //End

        $this->UrlAccessModel->validateModuleAccess(array("module_id"=>$module_id,"is_page"=>"module"));//@kiran@23022026#newvapt2026
        
        $data = [];
        
        $this->db->where('module_id', $module_id);
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        $this->db->where('fvf_main_form_status', 0);
        $checksheets = $this->db->get('form_via_form_main_forms')->result();

        $this->db->where('module_id', $module_id);
        $this->db->where('company_id', $this->company_id);
        $this->db->where('button_url_type', '4');
        $this->db->order_by('modules_url_id', 'asc');
        $list = $this->db->get('modules_url')->result();

        $data['forms'] = $checksheets;
        $data['qrlabel_rows'] = $list;
        $data['module_id'] = $module_id;
        $data['module_list'] = $module_list;
        $data['active_report'] = 'qr-label';
        $this->load->view("module/module_new/qrlabel_redirection",$data);
    }

    public function store()
    {
        $this->load->library('form_validation');

        $module_id = $this->input->post('module_id');
        $rows = $this->input->post('rows');

        //echo "<pre>";print_r($rows);die();

        // Example validation (customize as needed)
        if (empty($rows) || !is_array($rows) || !$module_id) {
            $this->session->set_flashdata('error', 'No rows submitted.');
            redirect('admin/module/formviaform/qrlabel-redirection?module_id=' . $module_id);
        }

        foreach ($rows as $row) {

            // Validate each row (add more validation as needed)
            if (empty($row['form_id']) || empty($row['report_url'])) {
                continue; // Skip incomplete rows
            }

            // Prepare data for insert/update
            $data = [
                'company_id'  => $this->company_id,
                'module_id'    => $module_id,
                'checksheet_id'      => $row['form_id'],
                'button_url_type' => '4', //4 : QRcode Report URL
                'url'   => $row['report_url'],
                'url_status' => $row['url_status'] ? '1' : '0', //1 active
                'title' => 'QR Report'
            ];

            // Insert or update logic
            if (!empty($row['modules_url_id'])) {
                $data['updated_at'] = CURRENT_DATETIME;
                // Update existing row
                $this->update_qrlabel_row($row['modules_url_id'], $data);
            } else {
                $data['created_at'] = CURRENT_DATETIME;
                // Insert new row
                $this->insert_qrlabel_row($data);
            }
        }

        $this->session->set_flashdata('success', 'QR Label Redirection saved successfully.');
        redirect('admin/module/formviaform/qrlabel-redirection?module_id=' . $module_id);
    }

    // In your model (application/models/YourModel.php):
    function insert_qrlabel_row($data)
    {
        $this->db->insert('modules_url', $data);
    }

    function update_qrlabel_row($id, $data)
    {
        $this->db->where('modules_url_id', $id);
        $this->db->update('modules_url', $data);
    }

    public function delete(){
        $id = $this->input->get('delete_row');
        if($id){
            $this->Sitefunction->deleteData("modules_url","modules_url_id",$id);
        }
        redirect($_SERVER['HTTP_REFERER']);
    }

    #@Nilesh@20112025# qrlable file upload and create url from uploaded file
    public function qrLabelFileUpload(){
        $this->db->where('company_id', $this->company_id);
        $this->db->order_by('qr_label_id', 'DESC');
        $data['data_list'] = $this->db->get('qr_label_upload')->result();
        $data['active_report'] = 'qr-label';
        $this->load->view("module/module_new/qrlabel_file_upload",$data);
    }
    public function qrLabelStore(){

        $qr_label_url = $this->input->post('qr_label_url');
        $qr_file_name = $this->input->post('qr_file_name');
        $qr_file_type = $this->input->post('qr_file_type');

        // 1. Check if a file was actually uploaded
        $file_uploaded = (isset($_FILES['qr_label_file']) && $_FILES['qr_label_file']['name'] != '');

        // 2. Check if a URL was provided
        $url_provided = !empty(trim($qr_label_url));

        // 3. Validation: If neither is provided, throw an error
        if (!$file_uploaded && !$url_provided) {
            $this->session->set_flashdata('error', 'Please provide either a QR Label File or a URL.');
            redirect($_SERVER['HTTP_REFERER']); // Or return to view
        }

        // 4. Proceed with Data Preparation
        $dataArray = array(
            'company_id'    => $this->company_id,
            'qr_file_name'  => $qr_file_name ?? "",
            'qr_label_url'  => $qr_label_url ?? "",
            'qr_label_type' => $qr_file_type ?? "file",
            'created_at'    => CURRENT_DATETIME,
            'updated_at'    => CURRENT_DATETIME
        );

        // 5. Handle File Upload only if it exists
        if ($file_uploaded) {
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . "/qr_label/";
            $uploaded_file_name = $this->ImageUpload->file_upload($upload_path, 'qr_label_file');
            
            if ($uploaded_file_name) {
                $dataArray['qr_label_file'] = $uploaded_file_name;
            }
        }

        // 6. Insert Data
        $this->SitefunctionIot->insertData("qr_label_upload", $dataArray);
        $this->session->set_flashdata('success', 'Information saved successfully.');

        redirect($_SERVER['HTTP_REFERER'],'refresh'); 

        // if(isset($_FILES['qr_label_file']) && $_FILES['qr_label_file'] !='' && $_FILES['qr_label_file']['name'] !='')
        // {
            
        //     $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."/qr_label/";
        //     $dataArray['qr_label_file'] = $this->ImageUpload->file_upload($upload_path,'qr_label_file');
        //     $dataArray['company_id'] = $this->company_id;
        //     $dataArray['qr_file_name'] = $qr_file_name ?? "";
        //     $dataArray['qr_label_url'] = $qr_label_url ?? "";
        //     $dataArray['created_at'] = CURRENT_DATETIME;
        //     $dataArray['updated_at'] = CURRENT_DATETIME;
        //     $this->SitefunctionIot->insertData("qr_label_upload",$dataArray);
        //     $this->session->set_flashdata('success', 'Inserted succesfully.');
        // }else{
        //     $this->session->set_flashdata('error', 'please complete all fields.');
        // }
        
    }

    public function deleteQrLabelFile($id){
        if(!empty($id) && $id > 0){
            $this->SitefunctionIot->deleteData("qr_label_upload","qr_label_id",$id);
            $this->session->set_flashdata('success', 'Deleted succesfully.');
        }
        redirect($_SERVER['HTTP_REFERER'],'refresh');
    }
    #end
    // @Nilesh@02042026##qr-label iframe view
    public function qrLabelIFrameeView($qr_label,$qr_label_id){
        $qr_label_data = $this->SitefunctionIot->get_data_by_id("qr_label_upload","qr_label_id",$qr_label_id,"*",array(),"","","","row");
        $this->load->view("module/module_new/qrlabel_iframe",['qr_data'=>$qr_label_data]);
    }
    // end@Nilesh
}
?>