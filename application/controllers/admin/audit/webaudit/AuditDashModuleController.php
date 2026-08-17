<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class AuditDashModuleController extends CI_Controller {
    
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User');
        $this->load->model('Sitefunction');
        $this->load->model('ChecksheetAuditModel');
        $this->load->model('AuditDashModel');
        $this->load->helper('cookie');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
    }
    
    public function auditMyChecksheet()
    {
        $url_chk  = site_url()."api/v1/checksheet/list?user_id=".$this->user_id."&module_id=".$this->module_id;
        $data['checksheet_list'] = $this->Sitefunction->callAPI("GET",$url_chk,"",$this->Authorization);
        
        $prefix_data = $this->Sitefunction->getIdWiseData("module_prefix","module_id",$this->module_id);
        $data['module_prefix'] = $prefix_data->prefix;  

        $this->load->view('audit/webaudit/audit_mychecksheet',$data);
    }

    public function auditDepartment()
    {
        $url  = site_url()."api/v1/department/list?user_id=".$this->user_id;
        $data['department_list'] = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        $this->load->view('audit/webaudit/audit_department_list',$data);
    }

    public function auditLocation()
    {
        $department_id = $this->input->get("department_id");
        $url  = site_url()."api/v1/location/list?user_id=".$this->user_id."&department_id=".$department_id."&module_type=audit&module_id=".$this->module_id;
        $data['department_id'] = $department_id;
        $data['location_list'] = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        $this->load->view('audit/webaudit/audit_location_list',$data);
    }
    
    public function auditChecksheet()
    {
        $location_id = $this->input->get("location_id");
        $department_id = $this->input->get("department_id");
        $url  = site_url()."api/v1/checksheet/list?user_id=".$this->user_id."&location_id=".$location_id."&module_id=".$this->module_id;
        $data['checksheet_list'] = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        $data['location_id'] = $location_id;
        $data['department_id'] = $department_id;

        $this->load->view('audit/webaudit/audit_checksheet_list',$data);
    }

    public function CheckSheetListFromLocation()
    {
        $location_id = $this->input->get("location_id");
        $department_id = $this->input->get("department_id");
        $url  = site_url()."api/v1/checksheet/list?user_id=".$this->user_id."&location_id=".$location_id."&module_id=".$this->module_id;
        $data['checksheet_list'] = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        $data['location_id'] = $location_id;
        $location_name = $this->Sitefunction->getIdWiseData("locations","location_id",$location_id);
        $data['location_name'] = $location_name->location_name;
        $data['department_id'] = $department_id;
        $department_name = $this->Sitefunction->getIdWiseData("departments","department_id",$department_id);
        $data['department_name'] = $department_name->department_name;
        $prefix_data = $this->Sitefunction->getIdWiseData("module_prefix","module_id",$this->module_id);
        $data['module_prefix'] = $prefix_data->prefix;
        print_r(json_encode($data));
    }

    public function auditQuestionList()
    {
        $checksheet_id = $this->input->get("checksheet_id");
        $section_id = $this->input->get("section_id");
        $section_id = $section_id && $section_id !='' ? $section_id : "";
        $department_id = $this->input->get("department_id");
        $location_id = $this->input->get("location_id");
        $schedule_id = $this->input->get("schedule_id");
        $schedule_date = $this->input->get("schedule_date");
        $url  = site_url()."api/v1/question/list?user_id=".$this->user_id."&checksheet_id=".$checksheet_id."&section_id=".$section_id;

        $data['checksheet_id'] = $checksheet_id;
        $data['department_id'] = $department_id;
        $data['location_id'] = $location_id;
        $data['schedule_id'] = $schedule_id;
        $data['schedule_date'] = $schedule_date !='' && $schedule_date !=null ? $schedule_date : '';
        $data['schedule_data'] = $this->Sitefunction->getIdWiseData("schedules","schedule_id",$schedule_id);

        if($section_id !=''){
            $data['is_section_wise_audit'] = 1;
        }

        $data['question_list'] = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        $url  = site_url()."api/v1/checksheet/audit/task/responsibility_list?user_id=".$this->user_id;
        $data['responsibility_list'] = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);

        $this->load->view('audit/webaudit/audit_question_list',$data);
    }

    //change reschedule
    public function reschedule(){
        $this->user_id = $this->input->post("user_id");
        $schedule_id = $this->input->post("schedule_id");
        $schedule_date = $this->input->post("schedule_date");
        $reschedule_date = date('Y-m-d', strtotime('+1 day', strtotime($schedule_date)));

        $data_insert = array(
                            'user_id' => $this->user_id,
                            'schedule_id' => $schedule_id,
                            'schedule_date' => date('Y-m-d', strtotime($schedule_date)),
                            'reschedule_date' => $reschedule_date,
                            'created_at'=>CURRENT_DATETIME
                        );
        
        $inserted_id = $this->Sitefunction->insertData("reschedule",$data_insert);

        return $inserted_id;
    }

    public function auditSectionWiseList()
    {
        $checksheet_id = $this->input->get("checksheet_id");
        $department_id = $this->input->get("department_id");
        $location_id = $this->input->get("location_id");
        $schedule_id = $this->input->get("schedule_id");
        $schedule_date = $this->input->get("schedule_date");
        $audit_unique_id = $this->input->get("audit_unique_id");

        $data['checksheet_id'] = $checksheet_id;
        $data['department_id'] = $department_id;
        $data['location_id'] = $location_id;
        $data['schedule_id'] = $schedule_id;
        $data['audit_unique_id'] = $audit_unique_id;
        $data['schedule_date'] = $schedule_date !='' && $schedule_date !=null ? $schedule_date : '';

        $url  = site_url()."api/v1/section/list?user_id=".$this->user_id."&checksheet_id=".$checksheet_id."&audit_unique_id=".$audit_unique_id;

        $data['section_list'] = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        $this->load->view('audit/webaudit/audit_sectionwise_list',$data);
    }

    public function auditInsert()
    {
        $checksheet_id = trim($this->input->post("checksheet_id"));
        $schedule_id = trim($this->input->post("schedule_id"));
        $department_id = trim($this->input->post("department_id"));
        $location_id = trim($this->input->post("location_id"));
        $schedule_date = trim($this->input->post("schedule_date"));
        $question_id = $this->input->post("question_id");
        $section_id = $this->input->post("section_id");
        $section_name = $this->input->post("section_name");
        $question_name = $this->input->post("question_name");
        $ans_option_note = $this->input->post("ans_option_note");
        $answer = $this->input->post("answer");
        $is_value_comment = $this->input->post("is_value_comment");
        $is_scoring_value_comment = $this->input->post("is_scoring_value_comment");
        $answer_remark = $this->input->post("answer_remark");
        $answer_type = $this->input->post("answer_type");
        $answer_description = $this->input->post("answer_description");
        $save_draft = $this->input->post("save_draft");
        $audit_unique_id = $this->input->post("audit_unique_id");
        $total_score = $this->input->post("total_score");
        $answer_deviation = $this->input->post("answer_deviation");
        $is_improvement_point = $this->input->post("is_improvement_point");
        $is_repeated_nc = $this->input->post("is_repeated_nc");
        /* task post field*/
        $task_target_date = $this->input->post("task_target_date");
        $task_responsibility_id = $this->input->post("task_responsibility_id");
        $task_counter_measure = $this->input->post("task_counter_measure");
        /* end */
        $answer_image_name = $this->input->post("answer_image_name");
        $audit_temp_image = $this->input->post("audit_temp_image");
        $question_answer_json = array();

        $answer_check = array_filter(is_array($answer)?$answer:[]);
        $answer_deviation = @array_filter(is_array($answer_deviation)?$answer_deviation:[]);
        $is_section_wise_audit = $this->input->post("is_section_wise_audit");
        $audit_start_time = $this->input->post("audit_start_time");
        $auditor_signature = $this->input->post("auditor_signature");
        $opt_question_id = $this->input->post("opt_question_id");
        $opt_question_name = $this->input->post("opt_question_name");
        $opt_answer_type = $this->input->post("opt_answer_type");
        $opt_quest_answer = $this->input->post("opt_quest_answer");
        $opt_quest_answer = array_filter(is_array($opt_quest_answer)?$opt_quest_answer:[]);

        if($checksheet_id =='' || $question_id =='' || empty($answer_check)){
            $this->session->set_flashdata('error', 'Please Complete all fied.');
            redirect($_SERVER['HTTP_REFERER']);die();
        }
        
        foreach ($question_id as $key => $value) {
            $insert_array = array();
            $insert_array['section_name'] = $section_name[$key];
            $insert_array['section_id'] = $section_id[$key];
            $insert_array['question_id'] = $question_id[$key];
            $insert_array['question_name'] = $question_name[$key];

            $ques_key = $question_id[$key];
            $insert_array['ans_option_note'] = isset($ans_option_note[$ques_key]) ? $ans_option_note[$ques_key] : '';

            if($answer_type[$ques_key] == 'Radio'){
                $answer_radio = isset($answer[$ques_key]) ? explode("####", $answer[$ques_key]) : '';
                $insert_array['answer'] = $answer_radio[0];
                $insert_array['ans_option_note'] = $answer_radio[1];
            }else if($answer_type[$ques_key] == 'Checkbox'){
                $answer_checkbox = isset($answer[$ques_key]) ? implode(',',$answer[$ques_key]) : '';
                $insert_array['answer'] = $answer_checkbox;
                if(isset($answer_deviation[$ques_key]) && $answer_deviation[$ques_key] == 1){
                    $insert_array['ans_option_note'] = 'NotOk';
                    $insert_array['ans_deviation'] = 'NotOk';
                }
            }else{
                $insert_array['answer'] = isset($answer[$ques_key]) ? $answer[$ques_key] : '';
                if(isset($answer_deviation[$ques_key]) && $answer_deviation[$ques_key] == 1){
                    $insert_array['ans_option_note'] = 'NotOk';
                    $insert_array['ans_deviation'] = 'NotOk';
                }
            }
            
            $insert_array['is_value_comment'] = isset($is_value_comment[$ques_key]) ? $is_value_comment[$ques_key] : '';
            $insert_array['is_scoring_value_comment'] = isset($is_scoring_value_comment[$ques_key]) ? $is_scoring_value_comment[$ques_key] : '';
            $insert_array['is_improvement_point'] = isset($is_improvement_point[$ques_key]) ? $is_improvement_point[$ques_key] : 0;
            $insert_array['is_repeated_nc'] = isset($is_repeated_nc[$ques_key]) ? $is_repeated_nc[$ques_key] : 0;
            $insert_array['answer_remark'] = isset($answer_remark[$ques_key]) ? $answer_remark[$ques_key] : '';
            $insert_array['answer_type'] = isset($answer_type[$ques_key]) ? $answer_type[$ques_key] : '';
            $insert_array['answer_description'] = isset($answer_description[$ques_key]) ? $answer_description[$ques_key] : '';

            /* Task field pass change */
            if(isset($insert_array['ans_option_note']) && $insert_array['ans_option_note'] == "NotOk"){
                $insert_array['task_target_date'] = isset($task_target_date[$ques_key]) ? $task_target_date[$ques_key] : '';
                $insert_array['task_responsibility_id'] = isset($task_responsibility_id[$ques_key]) ? $task_responsibility_id[$ques_key] : '';
                $insert_array['task_counter_measure'] = isset($task_counter_measure[$ques_key]) ? $task_counter_measure[$ques_key] : '';
            }
            /* end task field */

            $insert_array['audit_temp_image'] = isset($audit_temp_image[$ques_key]) ? $audit_temp_image[$ques_key] : '';

            /* option question */
            $option_question_answer = array();
            $opt_quest_answer_new = array_filter(is_array($opt_quest_answer[$value])?$opt_quest_answer[$value]:[]);
            foreach ($opt_quest_answer_new as $keyoq => $value_opq) {
                if($value_opq){
                    $ar_add = array();
                    $ar_add['check_op_quest_answer'] = $value_opq;
                    $ar_add['check_op_quest_answer_remark'] = '';
                    $ar_add['answer_type'] = $opt_answer_type[$value][$keyoq];
                    $ar_add['opt_question_name'] = $opt_question_name[$value][$keyoq];
                    $ar_add['opt_question_id'] = $opt_question_id[$value][$keyoq];
                    $option_question_answer[] = $ar_add;
                }
            }
            $insert_array['option_question_answer'] = $option_question_answer;
            /* end */
            
            $question_answer_json[] = $insert_array;
        }

        $checksheet_id = $this->input->post("checksheet_id");

        /* Draft save*/
        $draft_save = "";
        if($save_draft !='' && $save_draft !=null){
            $draft_save = "yes";
        }
        $audit_unique_id = $audit_unique_id !=null ? $audit_unique_id : '';

        $url  = site_url()."api/v1/checksheet/audit/insert";
        if($draft_save == 'yes' || $is_section_wise_audit == 1){
            $url  = site_url()."api/v1/checksheet/audit_draft/insert";
        }
        /* end */

        $audit_image = '';
        if(isset($_FILES['audit_image']) && $_FILES['audit_image'] && $_FILES['audit_image'] !=''){
            $tmpfile = $_FILES['audit_image']['tmp_name'];
            $filename = basename($_FILES['audit_image']['name']);
            $audit_image = curl_file_create($tmpfile, $_FILES['audit_image']['type'], $filename);
        }
        
        $audit_duration = "";
        if($audit_start_time){
            $timecurrent = time();
            $audit_duration = $timecurrent - $audit_start_time;
        }
        
        $post_data = array("module_id"=>$this->module_id,"checksheet_id"=>$checksheet_id,"user_id"=>$this->user_id,"department_id"=>$department_id,"location_id"=>$location_id,"schedule_id"=>$schedule_id,"schedule_date"=>$schedule_date,"question_answer_json"=>json_encode($question_answer_json),"draft_save"=>$draft_save,"audit_unique_id"=>$audit_unique_id,"audit_image"=>$audit_image,"total_score"=>$total_score,"is_section_wise_audit"=>$is_section_wise_audit,"audit_duration"=>$audit_duration,"auditor_signature_base64"=>$auditor_signature);

        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization);
        if(!$api_response){
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);die();
        }

        if($is_section_wise_audit == 1){
            if(isset($api_response->section_final_submit) && $api_response->section_final_submit == 1){
                $url_redirect = "admin/audit/myaudit/list";
                redirect($url_redirect);die();
            }
            $url_redirect = "admin/audit/section/list?checksheet_id=".$checksheet_id."&location_id=".$location_id."&department_id=".$department_id."&audit_unique_id=".$api_response->audit_unique_id;
            redirect($url_redirect);
        }

        if($draft_save == 'yes'){
            redirect('admin/audit/draft/list');die();
        }

        //redirect to schedule calendar when you audit from schedule calendar
        if($schedule_id && $schedule_id !=0){
            redirect("admin/audit/schedule/v2/list");
        }

        if($api_response->notok_question == 'yes'){
            delete_cookie("taskassign_view_display");
            /* for display task by me list popup display */
            $name   = 'taskassign_view_display';
            $value  = $api_response->audit_unique_id;
            $expire = time()+1000;
            $path  = '/';
            $secure = TRUE;
            //setcookie($name,$value,$expire,$path); 
            /* end */
            //$url_redirect = "admin/audit/question/list?checksheet_id=".$checksheet_id."&location_id=".$location_id."&department_id=".$department_id;
            $url_redirect = "admin/audit/myaudit/list";

            redirect($url_redirect);
        }
        $this->session->set_flashdata('success', 'Audit submmited Successfully');
        redirect('admin/audit/myaudit/list');
    }

    public function MyAudits()
    {   
        $url  = site_url()."api/v1/checksheet/audit/list?user_id=".$this->user_id."&module_id=".$this->module_id;
        $data['myaudit_list'] = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);

        // $rurl  = site_url()."api/v1/iot/resource/list?user_id=".$this->user_id."&company_id=".$this->company_id."&view_type=dashboard";
        $rurl  = site_url()."api/v1/iot/resource/list?user_id=".$this->user_id."&company_id=".$this->company_id."&module_id=".$this->module_id."&view_type=dashboard";
        $data['iotResource_list'] = $this->Sitefunction->callAPI("GET",$rurl,"",$this->Authorization);
        // echo "<pre>";print_r($data['iotResource_list']);exit();

        $this->load->view('audit/webaudit/audit_myaudit_list',$data);
    }

    public function MyAuditsView($audit_unique_id)
    {   
        $url  = site_url()."api/v1/checksheet/audit/view/".$audit_unique_id."?user_id=".$this->user_id;
        $data['myaudit_view'] = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        $data['audit_unique_id'] = $audit_unique_id;
        $this->load->view('audit/webaudit/audit_myaudit_view',$data);
    }

    public function answerImageUpload()
    {
        $question_id = $this->input->get("question_id");
        $checksheet_id = $this->input->get("checksheet_id");

        if($question_id !='' && $_FILES['answer_image']['name'] !='')
        {
            $audit_image = '';
            if($_FILES['answer_image'] && $_FILES['answer_image'] !=''){
                $tmpfile = $_FILES['answer_image']['tmp_name'];
                $filename = basename($_FILES['answer_image']['name']);
                $answer_image = curl_file_create($tmpfile, $_FILES['answer_image']['type'], $filename);
            }
            
            $url = site_url()."api/v2/checksheet/audit/tempimageupload";
            $post_data = array("checksheet_id"=>$checksheet_id,"user_id"=>$this->user_id,"question_id"=>$question_id,"audit_temp_image"=>$answer_image);
            $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization);
            print_r(json_encode($api_response));die();
        } 
    }

    public function fetchDataApiCall()
    {
        $question_id = $this->input->get("question_id");
        $map_assets_id = $this->input->get("map_assets_id");

        $url  = site_url()."api/v1/audit/fetchdata?user_id=".$this->user_id."&question_id=".$question_id."&map_assets_id=".$map_assets_id;
        $data = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);

        if($data !=''){
            print_r($data->counter);
        }else{
            echo "";
        }
    }

    public function auditUpdateView($audit_unique_id)
    {
        $auditdata = $this->Sitefunction->getIdWiseData("checksheet_audits","audit_unique_id",$audit_unique_id);
        $checksheet_id = $auditdata->checksheet_id;
        $department_id = $auditdata->department_id;
        $location_id = $auditdata->location_id;
        
        $url  = site_url()."api/v1/checksheet/audit/update/view/".$audit_unique_id."?user_id=".$this->user_id;

        $data['checksheet_id'] = $checksheet_id;
        $data['department_id'] = $department_id;
        $data['location_id'] = $location_id;
        $data['question_list'] = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);

        $url  = site_url()."api/v1/checksheet/audit/task/responsibility_list?user_id=".$this->user_id;
        $data['responsibility_list'] = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        
        $this->load->view('audit/webaudit/audit_update_view/audit_update_view',$data);
    }

    function callAPI($method, $url, $data,$token)
    {
        $curl = curl_init();
        switch ($method){

            case "POST":
                curl_setopt($curl, CURLOPT_POST, 1);
                if ($data)
                    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

                break;
            case "PUT":
                curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "PUT");
                if ($data)
                    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);                              
                break;
            default:
                if ($data)
                    $url = sprintf("%s?%s", $url, http_build_query($data));
        }
        // OPTIONS:
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array(
          'Authorization:'.$token,
          'Content-Type: multipart/form-data',
        ));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        // curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false); // @maulik@20022025

        // EXECUTE:
        $result = curl_exec($curl);

        //print_r($result);die();

        if(!$result){die("Connection Failure");}
        curl_close($curl);

        if($result !=''){
            $result_data = json_decode($result);
            if(isset($result_data->status) && $result_data->status == 'success'){
                return $result_data->Root;
            }else{
                return array();
            }
        }else{
            return array();
        }
    }
    // @Nilesh@15042024-batch data add/edit
    public function editBatchData($resource_id){
        $limit = 25; // Show 10 records per page
        $page = $this->input->get('page') ?? 0;
        $offset = $page;

        $tablename = "plc_floattable_" . $resource_id;
        if(!$this->db->table_exists($tablename)){
            $this->session->set_flashdata('error', 'Raw Table not exists.');
            redirect($_SERVER['HTTP_REFERER'],"refresh");
        }

         // Get total record count
        $total_rows = $this->db->where('created_at != ','0000-00-00 00:00:00')
                            ->count_all_results($tablename);

        // Fetch limited records
        $row_list = $this->db->where('created_at != ','0000-00-00 00:00:00')
                            ->limit($limit, $offset)
                            ->order_by('id','ASC')
                            ->get($tablename)
                            ->result();

        // Fetch columns list as before
        $columns_list = $this->SitefunctionIot->tableFieldList($tablename);

        $tags_list = $this->db->select('*')->from('ank_tags')->where('resource_id',$resource_id)->where('deleted_at','0000-00-00 00:00:00')->order_by("CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN tag_id ELSE order_sequence END", "ASC")->get()->result();

        // Generate pagination links (optional, using CI pagination library)
        $this->load->library('pagination');
        $config['base_url'] = site_url('admin/audit/batch/data/edit/'.$resource_id);
        $config['total_rows'] = $total_rows;
        $config['per_page'] = $limit;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'page';
        $this->pagination->initialize($config);

        $pagination_links = $this->pagination->create_links();
        $this->load->view('audit/webaudit/batch_data/add_batch_data', [
            'row_list' => $row_list,
            'columns_list' => $columns_list,
            'tags_list' => $tags_list,
            'pagination_links' => $pagination_links,
            'resource_id' => $resource_id,
        ]);

        // $this->data['resource_id'] = $resource_id;
        // if($this->db->table_exists("plc_floattable_".$resource_id)){
        //     $this->data['columns_list'] = $this->SitefunctionIot->tableFieldList("plc_floattable_".$resource_id);
        //     $this->data['row_list'] = $this->SitefunctionIot->get_data_by_id("plc_floattable_".$resource_id,"created_at != ","0000-00-00 00:00:00");
        //     // echo "<pre>";print_r($this->data['row_list']);exit;
        //     $this->load->view('audit/webaudit/batch_data/add_batch_data',$this->data);
        // }else{
        //     $this->session->set_flashdata('error', 'Raw Table not exists.');
        //     redirect($_SERVER['HTTP_REFERER']);die();
        // }
    }
    // @Nilesh@15042024-update batch row table data
    public function updateBatchTableData(){
        $resource_id = $this->input->post('resource_id');
        $id = $this->input->post('id');
        if($resource_id && $id) {
            $tablename = "plc_floattable_".$resource_id;
            $columns = $this->SitefunctionIot->tableFieldList($tablename);
            $postData = $this->input->post();
            // echo "<pre>";print_r($columns);exit;
            foreach ($id as $key => $idvalue) {
                $insert_data = array();
                foreach ($columns as $ckey => $colName) {
                    if($colName != 'created_at' && $colName != 'id'){
                        // echo "<pre>";print_r($colName);exit;
                        $insert_data[$colName] = $postData[$colName][$key] ?? '';
                    }
                }
                if(!empty($idvalue) && $idvalue > 0){
                    $this->SitefunctionIot->updateData($tablename,"id",$idvalue,$insert_data);
                    $this->session->set_flashdata('success', 'Raw Table data updated successfully.');
                }else{
                    $insert_data['created_at'] = CURRENT_DATETIME;
                    $this->SitefunctionIot->insertData($tablename,$insert_data);
                    $this->session->set_flashdata('success', 'Raw Table data inserted successfully.');
                }
            }
        }else{
            $this->session->set_flashdata('error', 'Resource Id Required.');
        }
        redirect($_SERVER['HTTP_REFERER']);die();
    }
    // @Nilesh@15042024 delete batch table row data
    public function deleteBatchTableRow(){
        $resource_id = $this->input->get('resource_id');
        $id = $this->input->get('id');
        if($id && $resource_id){
            $tablename = "plc_floattable_".$resource_id;
            $this->SitefunctionIot->deleteData($tablename,"id",$id);
            echo json_encode("success");
        }
    }
}

?>