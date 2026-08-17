<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class DFDController extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('FormViaFormMainModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->company_id = $this->session->userdata('company_data')['company_id'];

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();
    }
    
    public function index($form_id){
        $data['form_id'] = $form_id;
        $diagramData = $this->FormViaFormMainModel->getDiagramData($form_id);
        if($diagramData->company_id != $this->company_id)
        {
            $this->session->set_flashdata('success', 'Unauthorized activity');
            redirect(site_url(). "admin/formviaform/gui/flow-new/view-controls/$form_id");
        }
        $data['diagramData'] = $diagramData->diagram_data;
        $this->load->view('form_via_form/dfd/manage_dfd',$data);
    }

    public function saveDfd()
    {
        $mainFormId = $_POST['form_id'];
        $data['diagram_data'] = ($_POST['diagram_data']);
        $update = $this->FormViaFormMainModel->updateDiagramData($this->company_id,$mainFormId,$data);
        if($update)
        {
            $this->session->set_flashdata('success', 'DFD Diagram saved successfully.');
        }
        else
        {
            $this->session->set_flashdata('error', 'Something went wrong! Please try again.');
        }
        redirect(site_url(). "admin/formviaform/sub/form/manage-dfd/$mainFormId");
    }
}
