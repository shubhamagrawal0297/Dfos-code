<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class FormViaFormExternalformController extends CI_Controller {

    public function __construct(){
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
    }

    public function index($form_id){
        $formdata = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$form_id),"fvf_main_form_name")[0] ?? "";
        $questions = $this->Sitefunction->fetchData("form_via_form_external_questions",array("form_id"=>$form_id,"deleted_at"=>null));
        $data = array('form_id'=>$form_id,"formdata"=>$formdata,"questions"=>$questions);
        $this->load->view('form_via_form/external-form/list',$data);
    }

    public function store(){
        
        $form_id = $this->input->post('form_id');
        $name = $this->input->post('name');
        $type = $this->input->post('type');
        $answer = $this->input->post('answer');
        $remove_ids = $this->input->post('remove_ids');

        $name_ar = array_filter(is_array($name)?$name:[]);

        if(!$form_id || !$name_ar){
            redirect($_SERVER['HTTP_REFERER']);
        }

        if($remove_ids):
            $this->db->query("DELETE FROM form_via_form_external_questions WHERE id IN (".$remove_ids.")");
        endif;

        foreach($name_ar as $key => $qname):
            $insert_qn = array(
                "name"=>$qname,
                "type"=>$type[$key] ?? "",
                "form_id"=>$form_id,
                "answer"=>$answer[$key] ?? "",
                "created_at"=>CURRENT_DATETIME,
                "updated_at"=>CURRENT_DATETIME
            );
            $id = "";
            if (strpos($key, 'id') !== false):
                $id = str_replace("id", "",$key);
            endif;
            if($id):
                $insert_qn['updated_at'] = CURRENT_DATETIME;
                $this->Sitefunction->updateData("form_via_form_external_questions","id",$id,$insert_qn);
            else:
                $this->Sitefunction->insertData("form_via_form_external_questions",$insert_qn);
            endif;
        endforeach;

        redirect($_SERVER['HTTP_REFERER']);
    }
}

?>