<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class BarcodeConditionController extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function add($module_id)
    {

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        $list = $this->Sitefunction->fetchData("form_barcode_conditions", array("module_id" => $module_id));
        $module_data = $this->Sitefunction->fetchData("modules", array("module_id" => $module_id), "module_name")[0] ?? "";
        if (!$module_data) {
            redirect($_SERVER['HTTP_REFERER']);
        }
        $data['list'] = $list;
        $data['module_id'] = $module_id;
        $data['module_data'] = $module_data;
        $data['active_module'] = 'module_controls';

        $this->load->view("settings/barcode_conditions/add", $data);
    }

    public function store()
    {

        $module_id = $this->input->post('module_id');
        $start = $this->input->post('start');
        $end = $this->input->post('end');
        $delete_ids = $this->input->post('delete_ids');

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $module_id, "is_page" => "module"));

        if (!$module_id) {
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        if ($delete_ids) {
            $delete_id_ex = explode(',', $delete_ids);
            foreach ($delete_id_ex as $delete_id):
                $this->Sitefunction->deleteData("form_barcode_conditions", "id", $delete_id);
            endforeach;
        }

        foreach ($start as $key => $startvalue):

            if ($startvalue == '') {
                continue;
            }

            $insert_ar = array(
                "module_id" => $module_id,
                "start" => $startvalue,
                "end" => $end[$key]
            );

            if (strpos($key, 'id') !== false) {
                $key = str_replace('id', '', $key);
                $this->Sitefunction->updateData("form_barcode_conditions", "id", $key, $insert_ar);
                continue;
            }

            $insert_ar['created_at'] = CURRENT_DATETIME;
            $this->Sitefunction->insertData("form_barcode_conditions", $insert_ar);

        endforeach;

        $this->session->set_flashdata('success', 'Inserted Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }
}
