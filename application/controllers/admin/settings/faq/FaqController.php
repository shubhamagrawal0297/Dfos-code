<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class FaqController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Sitefunction');
        $this->load->model('FaqModel','faq');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
    }
    
    public function faqList()
    {
        $faq_id = $this->input->get('faq_id');
        $this->data['faq'] = $this->faq->getFaqListIdWise($faq_id);
        if(empty($this->data['faq'])){
            $this->data['faq'] = $this->faq->get_column('app_faqs');
        }
        $this->data['faq_list'] = $this->faq->getFaqList($this->user_id);
        $this->load->view('settings/faq/faq_list',$this->data);
    } 
    public function addFaq(){
        $url = $_SERVER['HTTP_REFERER'];
        $this->form_validation->set_rules('faq_question', 'Question', 'required');
        $this->form_validation->set_rules('faq_answer', 'Answer', 'required');
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', $this->form_validation->error_array());
            $i = 0;
            foreach ($this->form_validation->error_array() as $key => $value) {
                if ($i != 0) {
                    continue;
                }
                $this->session->set_flashdata('error', $value);
                $i++;
            }
            redirect($url);
        }else{
            $faq_id = $this->input->post('faq_id');
            $faq_question = $this->input->post('faq_question');
            $faq_answer = $this->input->post('faq_answer');

            $_dataArray = array(
                'user_id' => $this->user_id,
                'faq_question' => $faq_question,
                'faq_answer' => $faq_answer,
                'updated_at' => CURRENT_DATETIME
            );

            if(!empty($faq_id) && $faq_id > 0)
            {                     
                $this->Sitefunction->updateData("app_faqs","faq_id",$faq_id,$_dataArray);
                $this->session->set_flashdata('success', 'FAQ Updated Successfully.'); 
                redirect('admin/dashboard/faq','refresh');
            }
            else
            {
                $_dataArray['created_at'] = CURRENT_DATETIME;
                $this->Sitefunction->insertData("app_faqs",$_dataArray);
                $this->session->set_flashdata('success', 'FAQ Inserted Successfully.'); 
                redirect($url);
            }
        }
    }
    public function faqDelete($id)
    {
        if($id !=''){
            $_dataArray = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("app_faqs","faq_id",$id,$_dataArray);
            $this->session->set_flashdata('success', 'FAQ Deleted Successfully.'); 
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
}

?>