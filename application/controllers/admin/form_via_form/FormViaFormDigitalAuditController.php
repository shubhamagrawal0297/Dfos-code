<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class FormViaFormDigitalAuditController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();
    }
    
    public function digitalAudit($fvf_main_form_id){
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $user_data = $this->session->userdata("is_user_logged_in");
        $selected_theme = isset($user_data['selected_theme']) ? $user_data['selected_theme'] : 1;
        if(isset($selected_theme) && $selected_theme == 2){

            $this->load->view('form_via_form/digitalaudit/digitalaudit_add',$data);
        
        }else{
        
            $this->load->view('form_via_form/digitalaudit/digitalaudit_add_old_ui',$data);
 
        }

    }
    public function digitalAuditStore(){
        
        $fvf_main_form_id = $this->input->post('fvf_main_form_id');

        $form_data = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$fvf_main_form_id),"fvf_main_form_name,module_id");
        
        $auditfile = $_FILES['auditfile'];

        if(!$auditfile || !$form_data){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $form_data = $form_data[0];
        
        $tmpfile = $_FILES['auditfile']['tmp_name'];
        $filename = basename($_FILES['auditfile']['name']);
        $auditfile_new = curl_file_create($tmpfile, $_FILES['auditfile']['type'], $filename);
        
        $post_data = array("file"=>$auditfile_new);

        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => "https://izdox.bizamica.com:5000/uploader",
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => "",
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => "POST",
          CURLOPT_POSTFIELDS =>$post_data,
          CURLOPT_HTTPHEADER => array(
            'Content-Type: multipart/form-data',
          ),
        ));

        $response = curl_exec($curl);

        if(curl_exec($curl) === false){
            $this->session->set_flashdata('error', 'Issue with parcing data.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        curl_close($curl);
        
        if(!$response){
            $this->session->set_flashdata('error', 'No record found -Curl .');
            redirect($_SERVER['HTTP_REFERER']);
        }

        //$response = '[{"Dough Down Stack Log":[{"Batch No.":"2 ","Dough Cross Stack Time":"8.49 ","Dough Down Stack Temp (F)":"37.6 ","Dough Down Stack Time":"11:26 ","Dough Size":"D ","Down Stacker Initials":"sarex "},{"Batch No.":"3 ","Dough Cross Stack Time":"8:54 ","Dough Down Stack Temp (F)":"37-8 ","Dough Down Stack Time":"11:30 ","Dough Size":"P ","Down Stacker Initials":"sanex "}],"Headers":{"Date":"11/11/2021","Document No":""},"Page Number":1},{"Dough Down Stack Log":[{"Batch No.":"39 ","Dough Cross Stack Time":"15:13 ","Dough Down Stack Temp (F)":"39.4 ","Dough Down Stack Time":"18:00 ","Dough Size":"M ","Down Stacker Initials":"Songry "},{"Batch No.":"40 ","Dough Cross Stack Time":"15:17 ","Dough Down Stack Temp (F)":"39.5 ","Dough Down Stack Time":"10105 ","Dough Size":"M ","Down Stacker Initials":"Sandy "}],"Headers":{"Date":"","Document No":""},"Page Number":2}]';

        $response_decode = json_decode($response);
        $insert_data = array();
        $date_ar = array();

        foreach ($response_decode as $value_start) {
            $audit_date = $value_start->Headers->Date;
            foreach ($value_start as $key1 => $value_check) {
                foreach ($value_check as $key_q => $value_question) {
                    $insert_qr = array();
                    if(is_object($value_question)){
                        foreach ($value_question as $qname => $answer) {
                            $qdata = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_form_id"=>$fvf_main_form_id,"fvf_main_field_name"=>$qname),"fvf_main_field_id,fvf_section_id,fvf_main_field_name,fvf_main_field_type");
                            if($qdata && $qdata[0]){
                                
                                $question_data = $qdata[0];

                                $sdata = $this->Sitefunction->fetchData("form_via_form_main_sections",array("fvf_section_id"=>$question_data->fvf_section_id),"fvf_section_name");

                                $insert1 = array(
                                    "fvf_main_field_name"=>$qname,
                                    "answer"=>$answer,
                                    "fvf_main_field_id"=>$question_data->fvf_main_field_id,
                                    "fvf_main_field_type"=>$fvf_main_field_type,
                                    "fvf_section_id"=>$question_data->fvf_section_id,
                                    "fvf_section_name"=>$sdata ? $sdata[0]->fvf_section_name : "",
                                    "fvf_main_form_id"=>$fvf_main_form_id,
                                );
                                $insert_qr[] = $insert1;
                            }
                        }
                    }
                    if($insert_qr){
                        $audit_date = $audit_date ? date("Y-m-d",strtotime($audit_date)) : date("Y-m-d");
                        $date_ar[] = $audit_date.date(" H:i:s");
                        $insert_data[] = $insert_qr;
                    }
                }
            }
        }

        if(count($insert_data) == 0){
            $this->session->set_flashdata('error', 'No record found.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        foreach ($insert_data as $key => $value_audit) {
            
            $insert_audit = array(
                "user_id"=>$this->user_id,
                "fvf_main_form_id"=>$fvf_main_form_id,
                "module_id"=>$form_data->module_id,
                "resource_question"=>NULL,
                "auditor_signature"=>"",
                "created_at"=>$date_ar[$key],
                "updated_at"=>$date_ar[$key]
            );

            $fvf_main_audit_id = $this->Sitefunction->insertData("form_via_form_main_audits",$insert_audit);

            if($fvf_main_audit_id){
                foreach ($value_audit as $keyAns => $value) {
                    $insert_ar = $value;
                    $insert_ar['fvf_main_audit_id'] = $fvf_main_audit_id;
                    $insert_ar['created_at'] = $date_ar[$key];
                    $audited_id = $this->Sitefunction->insertData("form_via_form_main_audit_answers",$insert_ar);
                }

                //@mitesh@16122025#ProcessQueueForFvfCombined
                $this->Sitefunction->addQueueForFvfCombined($fvf_main_audit_id,'application/controllers/admin/form_via_form/FormViaFormDigitalAuditController.php > digitalAuditStore');
                //end@mitesh@16122025#ProcessQueueForFvfCombined
            }
        }

        $this->session->set_flashdata('success', 'Audited Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }

}

?>