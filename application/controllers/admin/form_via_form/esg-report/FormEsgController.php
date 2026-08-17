<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

// Uncomment the following lines for debugging purposes
//error_reporting(E_ALL);
//ini_set('display_errors',1);

class FormEsgController extends CI_Controller {

    /*
    * @kiran@17-01-2024
    * This controller is created for generating complied report of ESG forms.
    */

    public function __construct(){
        parent::__construct();
        $this->load->model('v3/Form_esg_model');
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        if(!$this->user_id){
            redirect("/login");
        }
    }
    
    public function compliedReport(){

        // @Nilesh@06032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"esg_complied_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end
        
        $active_type = $this->input->get('type') ?? 1;

        $data = [];

        // Retrieve available forms, years, and months
        $forms = $this->Form_esg_model->getForms($this->module_id);
        $years = $this->Form_esg_model->getYears();
        $selected_year = '2023-2024';//end($years);
        $months = ($active_type == 1) ? $this->Form_esg_model->getMonths($selected_year) : $years;

        $selected_form_id = $forms[0]->fvf_main_form_id ?? "";

        $areas = $this->Form_esg_model->getAreas([
            "module_id" => $this->module_id,
            "user_id" => $this->user_id,
            "user_role" => $this->user_role,
            "areas" => $forms[0]->fvf_main_areas ?? ""
        ]);

        $scnQuestionData = $this->Form_esg_model->getSectionQuestions(array('form_id'=>$selected_form_id));
        
        $argans = [
            "form_id" => $selected_form_id,
            "active_type" => $active_type,
            "area_id" => NULL,
            "year" => $selected_year
        ];
        if($active_type == 1)://Monthly
            $answers = $this->Form_esg_model->getEsgAnswers($argans);
        else:
            //@kiran@29012024-Yearly YOY report
            $argans['years'] = $years;//Fy-Year List
            $argans['active_type'] = 1;//For yearly data month wise
            $answers = $this->Form_esg_model->getEsgAnswersYearly($argans);
        endif;
        
        $data['forms'] = $forms;
        $data['years'] = $years;
        $data['months'] = $months;
        $data['areas'] = $areas;
        $data['selected_year'] = $selected_year;
        $data['active_type'] = $active_type;
        $data['scnQuestions'] = $scnQuestionData;
        $data['selected_form_id'] = $selected_form_id;
        $data['selected_area_id'] = NULL;
        $data['answers'] = $answers;

        $this->load->view('form_via_form/report/esg_complied_new/esg_complied',$data);
    }
    
    function getFormAreas(){
        $form_id = $this->input->post('form_id');
        $form_areas = $this->input->post('form_areas');
        if(!$form_id){
            http_response_code(204); // No Content
            exit;
        }
        $areas = $this->Form_esg_model->getAreas(array("module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"areas"=>$form_areas ?? ""));
        header('Content-Type: application/json');
        echo json_encode($areas);
    }
    
    public function compliedReportFilter()
    {
        $selected_form_id = $this->input->post('form_id');
        $area_id = $this->input->post('area_id');
        $selected_year = $this->input->post('year');
        $active_type = $this->input->post('active_type');
        if(!$selected_form_id){
            return false;
        }
        if($active_type == 1):
            $months = $this->Form_esg_model->getMonths($selected_year);
        else:
            $years = $this->Form_esg_model->getYears();
            $months = $years;
        endif;
        
        $scnQuestionData = $this->Form_esg_model->getSectionQuestions(array('form_id'=>$selected_form_id));

        $argans = [
            "form_id" => $selected_form_id,
            "active_type" => $active_type,
            "area_id" => $area_id,
            "year" => $selected_year
        ];
        if($active_type == 1)://Monthly
            $answers = $this->Form_esg_model->getEsgAnswers($argans);
        else:
            //@kiran@29012024-Yearly YOY report
            $argans['years'] = $years;//Fy-Year List
            $argans['active_type'] = 1;//For yearly data month wise
            $answers = $this->Form_esg_model->getEsgAnswersYearly($argans);
        endif;

        $data['months'] = $months;
        $data['scnQuestions'] = $scnQuestionData;
        $data['selected_year'] = $selected_year;
        $data['selected_form_id'] = $selected_form_id;
        $data['selected_area_id'] = $area_id;
        $data['active_type'] = $active_type;
        $data['answers'] = $answers;

        if($active_type == 1):
            $this->load->view('form_via_form/report/esg_complied_new/esg_complied_filter_monthly',$data);
        else:
            $this->load->view('form_via_form/report/esg_complied_new/esg_complied_filter_yearly',$data);
        endif;
    }

    public function syncData(){
        // Delete stored cache files from application/cache folder
        $this->deleteCacheData($this->module_id);
        $arg = array("module_id"=>$this->module_id);
        $this->Form_esg_model->syncEsgAudits($arg);
        redirect($_SERVER['HTTP_REFERER']);
    }
    function deleteCacheData(){
        $forms = $this->Form_esg_model->getForms($this->module_id);
        foreach($forms as $form):
            $this->Form_esg_model->deleteCache('esg-questions-'.$form->fvf_main_form_id);
        endforeach;
        $this->Form_esg_model->deleteCache('esg-forms-'.$this->module_id);
    }

    // @Nilesh @29/02/2024 amber esg compiled report new 
    public function esgCompliedReportAmber(){

        // @Nilesh@06032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"esg_complied_report_amber");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end

        $active_type = $this->input->get('type') ?? 1;
        $data = [];

        // Retrieve available forms, years, and months
        $forms = $this->Form_esg_model->getForms($this->module_id);
        $years = $this->Form_esg_model->getYears();
        $selected_year = '2023-2024';//end($years);
        $months = ($active_type == 1) ? $this->Form_esg_model->getMonths($selected_year) : $years;

        $selected_form_id = $forms[0]->fvf_main_form_id ?? "";

        $areas = $this->Form_esg_model->getAreas([
            "module_id" => $this->module_id,
            "user_id" => $this->user_id,
            "user_role" => $this->user_role,
            "areas" => $forms[0]->fvf_main_areas ?? ""
        ]);

        $scnQuestionData = $this->Form_esg_model->getSectionQuestions(array('form_id'=>$selected_form_id));
        
        $argans = [
            "form_id" => $selected_form_id,
            "active_type" => $active_type,
            "area_id" => NULL,
            "year" => $selected_year
        ];
        if($active_type == 1)://Monthly
            $answers = $this->Form_esg_model->getEsgAnswers($argans);
        else:
            //@kiran@29012024-Yearly YOY report
            $argans['years'] = $years;//Fy-Year List
            $argans['active_type'] = 1;//For yearly data month wise
            $answers = $this->Form_esg_model->getEsgAnswersYearly($argans);
        endif;
        $data['audit_data'] = $this->Form_esg_model->get_submission_details($argans);
        $data['forms'] = $forms;
        $data['years'] = $years;
        $data['months'] = $months;
        $data['areas'] = $areas;
        $data['selected_year'] = $selected_year;
        $data['active_type'] = $active_type;
        $data['scnQuestions'] = $scnQuestionData;
        $data['selected_form_id'] = $selected_form_id;
        $data['selected_area_id'] = NULL;
        $data['answers'] = $answers;
        // echo "<pre>";print_r($data);exit();
        $this->load->view('form_via_form/report/esg_complied_amber/esg_complied',$data);
    }

    public function esgCompliedReportAmberFilter()
    {
        $selected_form_id = $this->input->post('form_id');
        $area_id = $this->input->post('area_id');
        $selected_year = $this->input->post('year');
        $active_type = $this->input->post('active_type');
        if(!$selected_form_id){
            return false;
        }
        if($active_type == 1):
            $months = $this->Form_esg_model->getMonths($selected_year);
        else:
            $years = $this->Form_esg_model->getYears();
            $months = $years;
        endif;
        
        $scnQuestionData = $this->Form_esg_model->getSectionQuestions(array('form_id'=>$selected_form_id));

        $argans = [
            "form_id" => $selected_form_id,
            "active_type" => $active_type,
            "area_id" => $area_id,
            "year" => $selected_year
        ];
        if($active_type == 1)://Monthly
            $answers = $this->Form_esg_model->getEsgAnswers($argans);

            // echo $this->db->last_query();exit;
        else:
            //@kiran@29012024-Yearly YOY report
            $argans['years'] = $years;//Fy-Year List
            $argans['active_type'] = 1;//For yearly data month wise
            $answers = $this->Form_esg_model->getEsgAnswersYearly($argans);
        endif;
        $data['audit_data'] = $this->Form_esg_model->get_submission_details($argans);
        $data['months'] = $months;
        $data['scnQuestions'] = $scnQuestionData;
        $data['selected_year'] = $selected_year;
        $data['selected_form_id'] = $selected_form_id;
        $data['selected_area_id'] = $area_id;
        $data['active_type'] = $active_type;
        $data['answers'] = $answers;
        // echo "<pre>";print_r($data['audit_data']);exit();
        if($active_type == 1):
            $this->load->view('form_via_form/report/esg_complied_amber/esg_complied_filter_monthly',$data);
        else:
            $this->load->view('form_via_form/report/esg_complied_amber/esg_complied_filter_yearly',$data);
        endif;
    }
    
    //@kiran@17052024 - "Fresh Sync New" means that whenever a user changes any formula or modifies a submitted audit answer, pressing the fresh sync button will update all existing audits and hide question-related answers.
    public function freshSync()
    {
        $year = $this->input->get('fy_year');
        $month = $this->input->get('fy_month');
        $form_id = $this->input->get('form_id');
        
        if(!$year || !$month || !$form_id){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        $fy_year_ex = explode('-',$year); 
        $fy_yearcheck = $month >= 4 && $month <=12 ? $fy_year_ex[0] : $fy_year_ex[1];
        $month_year = $fy_yearcheck."-".$month;
                
        $res = $this->db->query("UPDATE form_via_form_main_audits SET is_hide_inserted = 0 WHERE fvf_main_form_id = {$form_id} AND (DATE_FORMAT(proxy_date, '%Y-%m') = '{$month_year}') AND deleted_at = '0000-00-00 00:00:00'");
        
        $this->session->set_flashdata('success', 'Fresh sync applied. Please click on the sync audits button to update the latest data.');
        redirect($_SERVER['HTTP_REFERER']);

    }
}
?>