<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class FormViaFormAreaQRcodeController extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model("FormViaFormQRCodeModel");
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();
    }

    public function areaQrcodeList($form_id)
    {

        $qr_type = $this->input->get("qr_type");
        if (!$form_id || !$qr_type) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        $form_data = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $form_id);

        $area_list = array();
        $resource_list = array();
        if ($qr_type == "area" && $form_data && $form_data->fvf_main_areas) {
            $fvf_area_ex = explode(',', $form_data->fvf_main_areas);
            $array_arg = array("area_ids" => $fvf_area_ex, "form_id" => $form_id);
            $area_list = $this->FormViaFormQRCodeModel->formArealistQrcodes($array_arg);
        }
        if ($qr_type == "resource" && $form_data && $form_data->fvf_main_resources) {
            $fvf_resource_ex = explode(',', $form_data->fvf_main_resources);
            $array_arg = array("area_ids" => $fvf_resource_ex, "form_id" => $form_id);
            $resource_list = $this->FormViaFormQRCodeModel->formResourcelistQrcodes($array_arg);
        }

        $array_arg = array("form_id" => $form_id);
        if ($qr_type == "area") {
            $qrcodes = $this->FormViaFormQRCodeModel->formAreaQrcodes($array_arg);
        }
        if ($qr_type == "resource") {
            $qrcodes = $this->FormViaFormQRCodeModel->formResourceQrcodes($array_arg);
        }

        $data['form_data'] = $form_data;
        $data['area_list'] = $area_list;
        $data['resource_list'] = $resource_list;
        $data['qrcodes'] = $qrcodes;
        $data['form_id'] = $form_id;
        $data['qr_type'] = $qr_type;
        $user_data = $this->session->userdata("is_user_logged_in");
        $selected_theme = isset($user_data['selected_theme']) ? $user_data['selected_theme'] : 1;

        if (isset($selected_theme) && $selected_theme == 2) {

            $this->load->view("form_via_form/area_qrcode/area_qrcode", $data);
        } else {

            $this->load->view("form_via_form/area_qrcode/area_qrcode_old_ui", $data);
        }
    }

    public function areaQrcodeStore()
    {

        $form_id = $this->input->post("form_id");
        $area_id = $this->input->post("area_id");
        $qr_type = $this->input->post("qr_type");

        if (!$form_id || !$area_id) {
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $insert_array = array(
            "form_id" => $form_id,
            "area_id" => $area_id,
            "qr_type" => $qr_type,
            "created_at" => CURRENT_DATETIME
        );

        $inserted_id = $this->Sitefunction->insertData("form_via_form_areaqrcodes", $insert_array);

        if (!$inserted_id) {
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $qrdata_array = array(
            "fvf_main_form_id" => $form_id,
            "fvf_areaqrcode_id" => (string)$inserted_id,
            "type" => "form_area_qrcode",
        );
        $qrcode = $this->FormViaFormQRCodeModel->generateFvfAreaQRcodes($qrdata_array);
        $update_qr = array("qrcode" => $qrcode);
        $this->Sitefunction->updateData("form_via_form_areaqrcodes", "fvf_areaqrcode_id", $inserted_id, $update_qr);

        $this->session->set_flashdata('success', 'Created Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function AreaQrcodeDelete($qrcode_id)
    {
        $qrdata = $this->Sitefunction->getIdWiseData("form_via_form_areaqrcodes", "fvf_areaqrcode_id", $qrcode_id);
        if ($qrcode_id && $qrdata) {
            $this->Sitefunction->deleteData("form_via_form_areaqrcodes", "fvf_areaqrcode_id", $qrcode_id);
            $file_url = IMAGES_UPLOAD_DISPLAY_PATH . "form_via_form/areaqrcodes/" . $qrdata->qrcode;
            if (file_exists($file_url)) {
                unlink($file_url);
            }
            $this->session->set_flashdata('success', 'Deleted Successfully.');
        }
        redirect($_SERVER['HTTP_REFERER']);
    }
}
