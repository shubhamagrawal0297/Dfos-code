<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class QuestionController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User');
        $this->load->model('LocationModel');
        $this->load->model('QuestionModel');
        $this->load->model('SectionModel');
        $this->load->model('ImageUpload');
        $this->load->model('ChecksheetModel');
        $this->load->model('MaterialModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
    }


    public function questionList($checksheet_id)
    {
        $question_id = $this->input->get("question_id");
        if($question_id !=''){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("questions","question_id",$question_id);
            $data['question_id'] = $question_id;
        }
        $data['checksheet_id'] = $checksheet_id;
        $checksheet_data = $this->Sitefunction->getIdWiseData("checksheets","checksheet_id",$checksheet_id);
        $data['plant_id'] = $checksheet_data !='' ? $checksheet_data->plant_id : 0;
        $data['checksheet_name'] = $checksheet_data !='' ? $checksheet_data->checksheet_name : '';
        $data['question_list'] = $this->QuestionModel->QuestionListChecksheetWise($checksheet_id);
        $data['is_resource_question'] = $this->QuestionModel->checkIsResourceQuestion($checksheet_id,$question_id);

        $this->load->model("GlobalTagsModel");
        $array_arg = array("company_id"=>$this->company_id,"global_tag_type"=>"question");
        $data['globaltag_list'] = $this->GlobalTagsModel->globalTagsListDropdown($array_arg);

        $data['company_id'] = $this->company_id;
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $resource_list = $this->LocationModel->getResourceListCompanyWise($array_arg);
        $data['resource_list'] = $resource_list;

        $this->load->view('audit/question/question_list',$data);
    }
    //New DEsign changes//
    public function questionListNew($checksheet_id)
    {
        $question_id = $this->input->get("question_id");
        if($question_id !=''){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("questions","question_id",$question_id);
            $data['question_id'] = $question_id;
        }
        $data['checksheet_id'] = $checksheet_id;
        $checksheet_data = $this->Sitefunction->getIdWiseData("checksheets","checksheet_id",$checksheet_id);
        $data['plant_id'] = $checksheet_data !='' ? $checksheet_data->plant_id : 0;
        $data['checksheet_name'] = $checksheet_data !='' ? $checksheet_data->checksheet_name : '';
        $data['question_list'] = $this->QuestionModel->QuestionListChecksheetWise($checksheet_id);
        $data['is_resource_question'] = $this->QuestionModel->checkIsResourceQuestion($checksheet_id,$question_id);
        $data['checksheet_main_question'] = $checksheet_data ? $checksheet_data->checksheet_main_question : "";

        $this->load->model("GlobalTagsModel");
        $array_arg = array("company_id"=>$this->company_id,"global_tag_type"=>"question");
        $data['globaltag_list'] = $this->GlobalTagsModel->globalTagsListDropdown($array_arg);

        $data['section_list'] = $this->QuestionModel->SectionBasedOnChecksheet($checksheet_id);
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $resource_list = $this->LocationModel->getmapmoduleAllData($this->module_id);
        $data['resource_list'] = $resource_list;

        $company_user_list = $this->CommonConnectionModel->UserList();
        $data['company_user_list'] = $company_user_list;
        $data['material_list'] = $this->MaterialModel->getmapmoduleAllData($this->module_id);
        /* Infra */
        $data['checksheet_data'] = $checksheet_data;
        $data['site_list'] = $this->Sitefunction->getIdWiseDataAllData("sites","company_id",$this->company_id);
        /* end*/
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $resource_list = $this->LocationModel->getResourceListCompanyWise($array_arg);
        $data['resource_list'] = $resource_list;
        $data['material_list'] = $this->MaterialModel->getMaterialListLimit("materials_new","company_id",$this->company_id);

        $this->load->view('audit/question/question_list_new',$data);
    }
    public function question_add_new()
    {   
        $checksheet_id = $this->input->post("checksheet_id");
        //Edit Part
        foreach ($_REQUEST['section_id_edit'] as $key => $value) {
            $array_arg_check = array("table"=>"sections","fieldname"=>"section_name","id"=>$value,"fieldname2"=>"plant_id","id2"=>$this->PLANT_ID,"fieldnotequal"=>null,"fieldnotid"=>null);
            $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);
            if(!$already){
                $sectionData = array(
                    "section_name"=>$value,
                    "plant_id"=>$this->PLANT_ID,
                    "user_id"=>$this->user_id,
                    "company_id"=>$this->company_id,
                    "updated_at"=>CURRENT_DATETIME
                );
                $this->Sitefunction->updateData("sections","section_id",$key,$sectionData);
            }
            $sectionID = $key;
            $sec_que = $_REQUEST['question_name_edit'][$key];
            foreach ($sec_que as $qkey => $qvalue) {
                $ans_type = $_REQUEST['answer_type_edit'][$key][$qkey];
                if (!$ans_type) { continue; }

                $number_min_range = '';
                $number_max_range = '';
                $scoring_min_range = '';
                $scoring_max_range = '';
                $scoring_step_range = '';
                $is_value = 0;
                $is_description = 0;
                $is_number_range = 0;
                $is_nc_form = 0;
                $is_scoring_value = 0;

                if($ans_type == 'Radio'){
                    $is_value = isset($_REQUEST['is_value'][$key][$qkey]) ? 1 : 0;
                    $is_description = isset($_REQUEST['is_description'][$key][$qkey]) ? 1 : 0;
                    $is_scoring_value = isset($_REQUEST['is_scoring_value'][$key][$qkey]) ? 1 : 0;
                    $is_nc_form = isset($_REQUEST['is_nc_form'][$key][$qkey]) ? 1 : 0;
                    if($is_scoring_value == 1){
                        $scoring_min_range = $_REQUEST['scoring_min_range_radio'][$key][$qkey];
                        $scoring_max_range = $_REQUEST['scoring_max_range_radio'][$key][$qkey];
                    }
                }

                if($ans_type == 'Scoring'){
                    $scoring_min_range = $_REQUEST['scoring_min_range'][$key][$qkey];
                    $scoring_max_range = $_REQUEST['scoring_max_range'][$key][$qkey];
                    $scoring_step_range = $_REQUEST['scoring_step_range'][$key][$qkey];
                }

                if($ans_type == 'Number'){
                    $is_number_range = isset($_REQUEST['is_number_range'][$key][$qkey]) ? 1 : 0;
                    if($is_number_range == 1){
                        $number_min_range = $_REQUEST['number_min_range'][$key][$qkey];
                        $number_max_range = $_REQUEST['number_max_range'][$key][$qkey];
                    }
                }
                
                $question_info = isset($_REQUEST['question_info'][$key][$qkey]) ? $_REQUEST['question_info'][$key][$qkey] : '';
                $global_tag_id = isset($_REQUEST['global_tag_id'][$key][$qkey]) ? $_REQUEST['global_tag_id'][$key][$qkey] : '';
                $question_nc = isset($_REQUEST['question_nc'][$key][$qkey]) ? $_REQUEST['question_nc'][$key][$qkey] : 'NC';
                $question_mask = isset($_REQUEST['question_mask'][$key][$qkey]) ? $_REQUEST['question_mask'][$key][$qkey] : '';
                $is_critical_point_mapping = isset($_REQUEST['is_critical_point_mapping'][$key][$qkey]) ? $_REQUEST['is_critical_point_mapping'][$key][$qkey] : 0;
                $show_external_view_flag = isset($_REQUEST['show_external_view_flag'][$key][$qkey]) ? $_REQUEST['show_external_view_flag'][$key][$qkey] : 0;
                $image_attachment = isset($_REQUEST['image_attachment'][$key][$qkey]) ? $_REQUEST['image_attachment'][$key][$qkey] : '';
                $image_attachment_mandatory = isset($_REQUEST['image_attachment_mandatory'][$key][$qkey]) ? $_REQUEST['image_attachment_mandatory'][$key][$qkey] : '';

                $is_question_remark = isset($_REQUEST['is_question_remark'][$key][$qkey]) ? $_REQUEST['is_question_remark'][$key][$qkey] : 0;
                $is_question_nc = isset($_REQUEST['is_question_nc'][$key][$qkey]) ? $_REQUEST['is_question_nc'][$key][$qkey] : 0;
                $is_question_improvement = isset($_REQUEST['is_question_improvement'][$key][$qkey]) ? $_REQUEST['is_question_improvement'][$key][$qkey] : 0;
                $is_question_rnc = isset($_REQUEST['is_question_rnc'][$key][$qkey]) ? $_REQUEST['is_question_rnc'][$key][$qkey] : 0;
                $is_task_completion_image_required = isset($_REQUEST['is_task_completion_image_required'][$key][$qkey]) ? $_REQUEST['is_task_completion_image_required'][$key][$qkey] : 0;
                $is_dynamic_completion_date = isset($_REQUEST['is_dynamic_completion_date'][$key][$qkey]) ? $_REQUEST['is_dynamic_completion_date'][$key][$qkey] : 0;

                $insert_question = array(
                    "user_id"=>$this->user_id,
                    "checksheet_id"=>$checksheet_id,
                    "section_id"=>$sectionID,
                    "global_tag_id"=>$global_tag_id,
                    "question_name"=>$qvalue,
                    "question_info"=>$question_info,
                    "question_nc"=>$question_nc,
                    "question_mask"=>$question_mask,
                    "answer_type"=>$ans_type,
                    "number_min_range"=>$number_min_range,
                    "number_max_range"=>$number_max_range,
                    "scoring_min_range"=>$scoring_min_range,
                    "scoring_max_range"=>$scoring_max_range,
                    "scoring_step_range"=>$scoring_step_range,
                    "is_critical_point_mapping"=>$is_critical_point_mapping,
                    "is_value"=>$is_value,
                    "is_description"=>$is_description,
                    "is_number_range"=>$is_number_range,
                    "is_scoring_value"=>$is_scoring_value,
                    "show_external_view_flag"=>$show_external_view_flag,
                    "is_nc_form"=>$is_nc_form,
                    "map_assets_id"=>0,
                    "question_status"=>0,
                    "image_attachment"=>$image_attachment ? $image_attachment : 0,
                    "image_attachment_mandatory"=>$image_attachment_mandatory ? $image_attachment_mandatory : 0,
                    "is_question_remark"=>$is_question_remark,
                    "is_question_nc"=>$is_question_nc,
                    "is_question_improvement"=>$is_question_improvement,
                    "is_question_rnc"=>$is_question_rnc,
                    "is_task_completion_image_required"=>$is_task_completion_image_required,
                    "is_dynamic_completion_date"=>$is_dynamic_completion_date,
                );

                if($ans_type == 'Resource'){
                    $insert_question['question_resources'] = implode(',',$_REQUEST['question_resources'][$key][$qkey]);
                }

                if($ans_type == 'Material'){
                    $insert_question['question_material'] = implode(',',$_REQUEST['question_material'][$key][$qkey]);
                }

                if($ans_type == 'User'){
                    $insert_question['question_user'] = implode(',',$_REQUEST['question_user'][$key][$qkey]);
                }

                if(!empty($_FILES['question_image']['name'][$key][$qkey])){
                    $_FILES['fvf_main_field_image'] = array(
                        'name'=>$_FILES['question_image']['name'][$key][$qkey],
                        'type'=>$_FILES['question_image']['type'][$key][$qkey],
                        'tmp_name'=>$_FILES['question_image']['tmp_name'][$key][$qkey],
                        'error'=>$_FILES['question_image']['error'][$key][$qkey],
                        'size'=>$_FILES['question_image']['size'][$key][$qkey]
                    );
                    if($_FILES['fvf_main_field_image']['name']){
                        $upload_path = QUESTION_IMAGE_PATH;
                        $insert_question['question_image'] = $this->ImageUpload->file_upload($upload_path,'fvf_main_field_image');
                    }
                }

                // if($_FILES['question_image']['name'][$key][$qkey]){
                //     $upload_path = QUESTION_IMAGE_PATH;
                //     $insert_question['question_image'] = $this->ImageUpload->file_upload($upload_path,'question_image');
                // }
                //echo '<pre>';print_r($insert_question);//die();
                $chkArr = array('question_id'=>$qkey, 'section_id'=>$sectionID, 'checksheet_id'=>$checksheet_id, 'deleted_at'=>'0000-00-00 00:00:00');
                $check_question = $this->Sitefunction->fetchData("questions",$chkArr);
                if(count($check_question) > 0){
                    $insert_question['updated_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->updateData("questions", "question_id", $qkey, $insert_question);
                    $ques_insert_id = $qkey;
                }else{
                    $insert_question['created_at'] = CURRENT_DATETIME;
                    $ques_insert_id = $this->Sitefunction->insertData("questions",$insert_question);   
                }

                /*if($_FILES['answer_type_images'] && $_FILES['answer_type_images']['name'][0] && $ans_type == "Image"){
                    $answer_type_images = $_FILES['answer_type_images'];
                    $question_id = $ques_insert_id;
                    $directory = $checksheet_id."_".$question_id;
                    $upload_path = "uploads/answer_type_images/".$directory."/";
                    if (!file_exists($upload_path)) {
                        mkdir($upload_path, DIR_WRITE_MODE, true);
                    }
                    $answer_type_images_name = array();
                    foreach ($answer_type_images['name'] as $key => $value) {
                        $_FILES['answer_type_images']['name'] = $answer_type_images['name'][$key];
                        $_FILES['answer_type_images']['type'] = $answer_type_images['type'][$key];
                        $_FILES['answer_type_images']['tmp_name'] = $answer_type_images['tmp_name'][$key];
                        $_FILES['answer_type_images']['error'] = $answer_type_images['error'][$key];
                        $_FILES['answer_type_images']['size'] = $answer_type_images['size'][$key];
                        $answer_type_images_name[] = $this->ImageUpload->file_upload($upload_path,"answer_type_images",$value);
                    }
                    if(count($answer_type_images_name) > 0){
                        $answer_type_images_name = implode(',', $answer_type_images_name);
                        $data_up = array("answer_type_images"=>$answer_type_images_name);
                        $update_data = $this->Sitefunction->updateData("questions","question_id",$question_id,$data_up);
                    }
                }*/


                if($ans_type == 'Radio'){
                    $ans_opt = $_REQUEST['answer_option_radio'][$key][$qkey];
                    $ans_opt_val = $_REQUEST['ans_option_value'][$key][$qkey];
                    foreach ($ans_opt as $okey => $ovalue) {
                        $insert_option = array(
                            "ans_option_name"=>$ovalue,
                            "ans_option_value"=>$ans_opt_val[$okey],
                            "answer_type"=>$ans_type,
                            "question_id"=>$ques_insert_id
                        );

                        if($okey == 1){
                            $insert_option['ans_option_note'] = 'NotOk';
                        }
                        if($okey == 2){
                            $insert_option['ans_option_note'] = 'N/A';
                        }

                        $chkOptArr = array('question_id'=>$ques_insert_id, 'answer_type'=>$ans_type, 'ans_option_id'=>$okey, 'deleted_at'=>'0000-00-00 00:00:00');
                        $check_question_option = $this->Sitefunction->fetchData("question_answer_options",$chkOptArr);
                        if(count($check_question_option) > 0){
                            $inserted_option = $this->Sitefunction->updateData("question_answer_options","ans_option_id",$okey,$insert_option);
                        }else{
                            $inserted_option = $this->Sitefunction->insertData("question_answer_options",$insert_option);
                        }
                        
                    }
                }

                if($ans_type == 'Dropdown' || $ans_type == 'Checkbox'){
                    $ans_arr = $_REQUEST['answer_option'][$key][$qkey];
                    foreach ($ans_arr as $akey => $avalue) {
                        //echo '<span style="margin-left: 40px;">answer: '. $avalue .'</span></br>';

                        $insert_option = array(
                            "ans_option_name"=>$avalue,
                            "ans_option_value"=>0,
                            "answer_type"=>$ans_type,
                            "question_id"=>$ques_insert_id
                        );

                        $chkOptArr = array('question_id'=>$ques_insert_id, 'answer_type'=>$ans_type, 'ans_option_id'=>$akey, 'deleted_at'=>'0000-00-00 00:00:00');
                        $check_question_option = $this->Sitefunction->fetchData("question_answer_options",$chkOptArr);
                        if(count($check_question_option) > 0){
                            $inserted_option = $this->Sitefunction->updateData("question_answer_options","ans_option_id",$akey,$insert_option);
                        }else{
                            $inserted_option = $this->Sitefunction->insertData("question_answer_options",$insert_option);
                        }
                    }
                }                
            }
        }

        //Add Part
        foreach ($_REQUEST['section_id'] as $key => $value) {
            $array_arg_check = array("table"=>"sections","fieldname"=>"section_name","id"=>$value,"fieldname2"=>"plant_id","id2"=>$this->PLANT_ID,"fieldnotequal"=>null,"fieldnotid"=>null);
            $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);
            
            if($already){
                $sectionID = $already->section_id;
            }else{
                $sectionData = array(
                    "section_name"=>$value,
                    "plant_id"=>$this->PLANT_ID,
                    "user_id"=>$this->user_id,
                    "company_id"=>$this->company_id,
                    "created_at"=>CURRENT_DATETIME
                );
                
                $sectionID = $this->Sitefunction->insertData("sections",$sectionData);
            }
            //echo $sectionID;die();
            $sec_que = $_REQUEST['question_name'][$key];
            foreach ($sec_que as $qkey => $qvalue) {
                $ans_type = $_REQUEST['answer_type'][$key][$qkey];
                if (!$ans_type) { continue; }

                $number_min_range = '';
                $number_max_range = '';
                $scoring_min_range = '';
                $scoring_max_range = '';
                $scoring_step_range = '';
                $is_value = 0;
                $is_description = 0;
                $is_number_range = 0;
                $is_nc_form = 0;
                $is_scoring_value = 0;
                $question_resources = '';
                $question_material = '';
                $question_user = '';

                if($ans_type == 'Radio'){
                    $is_value = isset($_REQUEST['is_value'][$key][$qkey]) ? 1 : 0;
                    $is_description = isset($_REQUEST['is_description'][$key][$qkey]) ? 1 : 0;
                    $is_scoring_value = isset($_REQUEST['is_scoring_value'][$key][$qkey]) ? 1 : 0;
                    $is_nc_form = isset($_REQUEST['is_nc_form'][$key][$qkey]) ? 1 : 0;
                    if($is_scoring_value == 1){
                        $scoring_min_range = $_REQUEST['scoring_min_range_radio'][$key][$qkey];
                        $scoring_max_range = $_REQUEST['scoring_max_range_radio'][$key][$qkey];
                    }
                }

                if($ans_type == 'Scoring'){
                    $scoring_min_range = $_REQUEST['scoring_min_range'][$key][$qkey];
                    $scoring_max_range = $_REQUEST['scoring_max_range'][$key][$qkey];
                    $scoring_step_range = $_REQUEST['scoring_step_range'][$key][$qkey];
                }

                if($ans_type == 'Number'){
                    $is_number_range = isset($_REQUEST['is_number_range'][$key][$qkey]) ? 1 : 0;
                    if($is_number_range == 1){
                        $number_min_range = $_REQUEST['number_min_range'][$key][$qkey];
                        $number_max_range = $_REQUEST['number_max_range'][$key][$qkey];
                    }
                }

                if($ans_type == 'Resource'){
                    $question_resources = implode(',',$_REQUEST['question_resources'][$key][$qkey]);
                }

                if($ans_type == 'Material'){
                    $question_material = implode(',',$_REQUEST['question_material'][$key][$qkey]);
                }

                if($ans_type == 'User'){
                    $question_user = implode(',',$_REQUEST['question_user'][$key][$qkey]);
                }

                $question_info = isset($_REQUEST['question_info'][$key][$qkey]) ? $_REQUEST['question_info'][$key][$qkey] : '';
                $question_mask = isset($_REQUEST['question_mask'][$key][$qkey]) ? $_REQUEST['question_mask'][$key][$qkey] : '';
                $global_tag_id = isset($_REQUEST['global_tag_id'][$key][$qkey]) ? $_REQUEST['global_tag_id'][$key][$qkey] : '';
                $question_nc = isset($_REQUEST['question_nc'][$key][$qkey]) ? $_REQUEST['question_nc'][$key][$qkey] : 'NC';

                $is_critical_point_mapping = isset($_REQUEST['is_critical_point_mapping'][$key][$qkey]) ? $_REQUEST['is_critical_point_mapping'][$key][$qkey] : 0;
                $show_external_view_flag = isset($_REQUEST['show_external_view_flag'][$key][$qkey]) ? $_REQUEST['show_external_view_flag'][$key][$qkey] : 1;
                $image_attachment = isset($_REQUEST['image_attachment'][$key][$qkey]) ? $_REQUEST['image_attachment'][$key][$qkey] : '';
                $image_attachment_mandatory = isset($_REQUEST['image_attachment_mandatory'][$key][$qkey]) ? $_REQUEST['image_attachment_mandatory'][$key][$qkey] : '';

                $is_question_remark = isset($_REQUEST['is_question_remark'][$key][$qkey]) ? $_REQUEST['is_question_remark'][$key][$qkey] : 0;
                $is_question_nc = isset($_REQUEST['is_question_nc'][$key][$qkey]) ? $_REQUEST['is_question_nc'][$key][$qkey] : 0;
                $is_question_improvement = isset($_REQUEST['is_question_improvement'][$key][$qkey]) ? $_REQUEST['is_question_improvement'][$key][$qkey] : 0;
                $is_question_rnc = isset($_REQUEST['is_question_rnc'][$key][$qkey]) ? $_REQUEST['is_question_rnc'][$key][$qkey] : 0;
                $is_task_completion_image_required = isset($_REQUEST['is_task_completion_image_required'][$key][$qkey]) ? $_REQUEST['is_task_completion_image_required'][$key][$qkey] : 0;
                $is_dynamic_completion_date = isset($_REQUEST['is_dynamic_completion_date'][$key][$qkey]) ? $_REQUEST['is_dynamic_completion_date'][$key][$qkey] : 0;

                $insert_question = array(
                    "user_id"=>$this->user_id,
                    "checksheet_id"=>$checksheet_id,
                    "section_id"=>$sectionID,
                    "global_tag_id"=>$global_tag_id,
                    "question_name"=>$qvalue,
                    "question_info"=>$question_info,
                    "question_nc"=>$question_nc,
                    "question_mask"=>$question_mask,
                    "answer_type"=>$ans_type,
                    "number_min_range"=>$number_min_range,
                    "number_max_range"=>$number_max_range,
                    "scoring_min_range"=>$scoring_min_range,
                    "scoring_max_range"=>$scoring_max_range,
                    "scoring_step_range"=>$scoring_step_range,
                    "is_critical_point_mapping"=>$is_critical_point_mapping,
                    "is_value"=>$is_value,
                    "is_description"=>$is_description,
                    "is_number_range"=>$is_number_range,
                    "is_scoring_value"=>$is_scoring_value,
                    "show_external_view_flag"=>$show_external_view_flag,
                    "is_nc_form"=>$is_nc_form,
                    "order_sequence"=>0,
                    "map_assets_id"=>0,
                    "question_status"=>0,
                    "image_attachment"=>$image_attachment ? $image_attachment : 0,
                    "image_attachment_mandatory"=>$image_attachment_mandatory ? $image_attachment_mandatory : 0,
                    "question_resources"=>$question_resources,
                    "question_material"=>$question_material,
                    "question_user"=>$question_user,
                    "is_question_remark"=>$is_question_remark,
                    "is_question_nc"=>$is_question_nc,
                    "is_question_improvement"=>$is_question_improvement,
                    "is_question_rnc"=>$is_question_rnc,
                    "is_task_completion_image_required"=>$is_task_completion_image_required,
                    "is_dynamic_completion_date"=>$is_dynamic_completion_date,
                );

                if(!empty($_FILES['question_image']['name'][$key][$qkey])){
                    $_FILES['fvf_main_field_image'] = array(
                        'name'=>$_FILES['question_image']['name'][$key][$qkey],
                        'type'=>$_FILES['question_image']['type'][$key][$qkey],
                        'tmp_name'=>$_FILES['question_image']['tmp_name'][$key][$qkey],
                        'error'=>$_FILES['question_image']['error'][$key][$qkey],
                        'size'=>$_FILES['question_image']['size'][$key][$qkey]
                    );
                    if($_FILES['fvf_main_field_image']['name']){
                        $upload_path = QUESTION_IMAGE_PATH;
                        $insert_question['question_image'] = $this->ImageUpload->file_upload($upload_path,'fvf_main_field_image');
                    }
                }
                // if($_FILES['question_image']['name'][$key][$qkey]){
                //     $upload_path = QUESTION_IMAGE_PATH;
                //     $insert_question['question_image'] = $this->ImageUpload->file_upload($upload_path,'question_image');
                // }

                $insert_question['created_at'] = CURRENT_DATETIME;
                $ques_insert_id = $this->Sitefunction->insertData("questions",$insert_question);

                if($_FILES['answer_type_images'] && $_FILES['answer_type_images']['name'][0] && $ans_type == "Image"){
                    $answer_type_images = $_FILES['answer_type_images'];
                    $question_id = $ques_insert_id;
                    $directory = $checksheet_id."_".$question_id;
                    $upload_path = "uploads/answer_type_images/".$directory."/";
                    if (!file_exists($upload_path)) {
                        mkdir($upload_path, DIR_WRITE_MODE, true);
                    }
                    $answer_type_images_name = array();
                    foreach ($answer_type_images['name'] as $key => $value) {
                        $_FILES['answer_type_images']['name'] = $answer_type_images['name'][$key];
                        $_FILES['answer_type_images']['type'] = $answer_type_images['type'][$key];
                        $_FILES['answer_type_images']['tmp_name'] = $answer_type_images['tmp_name'][$key];
                        $_FILES['answer_type_images']['error'] = $answer_type_images['error'][$key];
                        $_FILES['answer_type_images']['size'] = $answer_type_images['size'][$key];
                        $answer_type_images_name[] = $this->ImageUpload->file_upload($upload_path,"answer_type_images",$value);
                    }
                    if(count($answer_type_images_name) > 0){
                        $answer_type_images_name = implode(',', $answer_type_images_name);
                        $data_up = array("answer_type_images"=>$answer_type_images_name);
                        $update_data = $this->Sitefunction->updateData("questions","question_id",$question_id,$data_up);
                    }
                }


                if($ans_type == 'Radio'){
                    $ans_opt = $_REQUEST['answer_option_radio'][$key][$qkey];
                    $ans_opt_val = $_REQUEST['ans_option_value'][$key][$qkey];
                    foreach ($ans_opt as $okey => $ovalue) {
                        //echo '<span style="margin-left: 40px;">answer option: '. $ovalue .'</span></br>';
                        //echo '<span style="margin-left: 40px;">answer option value: '. $ans_opt_val[$okey] .'</span></br>';

                        $insert_option = array(
                            "ans_option_name"=>$ovalue,
                            "ans_option_value"=>$ans_opt_val[$okey],
                            "answer_type"=>$ans_type,
                            "question_id"=>$ques_insert_id
                        );

                        if($okey == 1){
                            $insert_option['ans_option_note'] = 'NotOk';
                        }
                        if($okey == 2){
                            $insert_option['ans_option_note'] = 'N/A';
                        }

                        $inserted_option = $this->Sitefunction->insertData("question_answer_options",$insert_option);
                    }
                }

                if($ans_type == 'Dropdown'){
                    $ans_arr = $_REQUEST['answer_option'][$key][$qkey];
                    foreach ($ans_arr as $akey => $avalue) {
                        //echo '<span style="margin-left: 40px;">answer: '. $avalue .'</span></br>';

                        $insert_option = array(
                            "ans_option_name"=>$avalue,
                            "ans_option_value"=>0,
                            "answer_type"=>$ans_type,
                            "question_id"=>$ques_insert_id
                        );

                        $inserted_option = $this->Sitefunction->insertData("question_answer_options",$insert_option);
                    }
                }

                if($ans_type == 'Checkbox'){
                    $ans_arr = $_REQUEST['answer_option'][$key][$qkey];
                    foreach ($ans_arr as $akey => $avalue) {
                        //echo '<span style="margin-left: 40px;">answer: '. $avalue .'</span></br>';

                        $insert_option = array(
                            "ans_option_name"=>$avalue,
                            "ans_option_value"=>0,
                            "answer_type"=>$ans_type,
                            "question_id"=>$ques_insert_id
                        );

                        $inserted_option = $this->Sitefunction->insertData("question_answer_options",$insert_option);
                    }   
                }
                
            }

        }

        $this->session->set_flashdata('success', 'Inserted Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
        //$url = site_url()."admin/process/flow/create/new?checksheet_id=".$checksheet_id;
    }

    public function QuestionDeleteBasedOnSection()
    {
        $checksheet_id = $this->input->post("checksheet_id");
        $secton_id = $this->input->post("section_id");
        if($secton_id !='' && $checksheet_id !=''){
            $this->QuestionModel->deleteQuestionsFromSection($secton_id, $checksheet_id);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
    //End New Design Changes

    public function questionlistwithoutanswer($checksheet_id)
    {
        $question_id = $this->input->get("question_id");
        if($question_id !=''){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("questions","question_id",$question_id);
            $data['question_id'] = $question_id;
        }
        $data['checksheet_id'] = $checksheet_id;

        $checksheet_data = $this->Sitefunction->getIdWiseData("checksheets","checksheet_id",$checksheet_id);
        $data['plant_id'] = $checksheet_data !='' ? $checksheet_data->plant_id : 0;
        $data['checksheet_name'] = $checksheet_data !='' ? $checksheet_data->checksheet_name : '';
        $data['question_list'] = $this->QuestionModel->QuestionListChecksheetWiseWithoutAnswer($checksheet_id);

        $this->load->model("GlobalTagsModel");
        $array_arg = array("company_id"=>$this->company_id,"global_tag_type"=>"question");
        $data['globaltag_list'] = $this->GlobalTagsModel->globalTagsListDropdown($array_arg);

        $this->load->view('audit/question/question_answer_type',$data);
    }

    public function question_add()
    {
        $checksheet_id = $this->input->post("checksheet_id");
        $section_id = $this->input->post("section_id");
        $PLANT_ID = $this->input->post("plant_id");
        $answer_type = $this->input->post("answer_type");
        $question_name = $this->input->post("question_name");
        $question_info = $this->input->post("question_info");
        $is_scoring_value = $this->input->post("is_scoring_value");
        $is_value = $this->input->post("is_value");
        $is_scoring_value = $this->input->post("is_scoring_value");
        $is_critical_point_mapping = $this->input->post("is_critical_point_mapping");
        $show_external_view_flag = $this->input->post("show_external_view_flag");
        $is_nc_form = $this->input->post("is_nc_form");
        $scoring_min_range_radio = $this->input->post("scoring_min_range_radio");
        $scoring_max_range_radio = $this->input->post("scoring_max_range_radio");
        $scoring_min_range = $this->input->post("scoring_min_range");
        $scoring_max_range = $this->input->post("scoring_max_range");
        $scoring_step_range = $this->input->post("scoring_step_range");
        $is_number_range = $this->input->post("is_number_range");
        $number_min_range = $this->input->post("number_min_range");
        $number_max_range = $this->input->post("number_max_range");
        $answer_type_images = $this->input->post("answer_type_images");
        $question_image = $this->input->post("question_image");
        $global_tag_id = $this->input->post("global_tag_id");
        $ans_option_value = $this->input->post("ans_option_value");
        $ans_option_id = $this->input->post("ans_option_id");
        $answer_option = $this->input->post("answer_option");
        $answer_option_radio = $this->input->post("answer_option_radio");
        $map_assets_id = $this->input->post("map_assets_id");
        $image_attachment = $this->input->post("image_attachment");
        $image_attachment_mandatory = $this->input->post("image_attachment_mandatory");
        $question_resources = $this->input->post("question_resources");
        $id = $this->input->post("question_id");

        if($checksheet_id && $question_name && $section_id)
        {
            $answer_option = array_unique(array_filter(is_array($answer_option)?$answer_option:[],'strlen'));
            $answer_option_check = array_values($answer_option);

            if($answer_option_check && $answer_type !="Radio"){
                if(count($answer_option_check) == 0){
                    $this->session->set_flashdata('error', 'Please provide all option name.');
                    redirect($_SERVER['HTTP_REFERER']);
                }
            }

            if($answer_option_radio && $answer_type == "Radio"){
                $answer_option = array_unique(array_filter(is_array($answer_option_radio)?$answer_option_radio:[],'strlen'));
                $answer_option_check = array_values($answer_option);
                if(count($answer_option_check) <= 2){
                    $this->session->set_flashdata('error', 'Please provide all option name.');
                    redirect($_SERVER['HTTP_REFERER']);
                }
            }

            $array_arg_check = array("table"=>"questions","fieldname"=>"question_name","id"=>$question_name,"fieldname2"=>"section_id","id2"=>$section_id,"fieldnotequal"=>"question_id","fieldnotid"=>$id ? $id : null);
            $array_arg_check['fieldname3'] = "checksheet_id";
            $array_arg_check['id3'] = $checksheet_id;
            $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);
            if($already){
                $this->session->set_flashdata('error', 'Name is already exits.');
                redirect($_SERVER['HTTP_REFERER']);
            }

            if($is_scoring_value == 1){
                $scoring_min_range = $scoring_min_range_radio;
                $scoring_max_range = $scoring_max_range_radio;
            }

            if($question_resources){
                $question_resources = implode(',',$question_resources);
            }

            $insert_question = array(
                "user_id"=>$this->user_id,
                "checksheet_id"=>$checksheet_id,
                "section_id"=>$section_id,
                "global_tag_id"=>$global_tag_id,
                "question_name"=>$question_name,
                "question_info"=>$question_info,
                "answer_type"=>$answer_type,
                "number_min_range"=>$number_min_range,
                "number_max_range"=>$number_max_range,
                "scoring_min_range"=>$scoring_min_range,
                "scoring_max_range"=>$scoring_max_range,
                "scoring_step_range"=>$scoring_step_range,
                "is_critical_point_mapping"=>$is_critical_point_mapping ? $is_critical_point_mapping : 0,
                "is_value"=>$is_value ? $is_value : 0,
                "is_description"=>$is_description ? $is_description : 0,
                "is_number_range"=>$is_number_range ? $is_number_range : 0,
                "is_scoring_value"=>$is_scoring_value ? $is_scoring_value : 0,
                "show_external_view_flag"=>$show_external_view_flag ? $show_external_view_flag : 0,
                "is_nc_form"=>$is_nc_form ? $is_nc_form : 0,
                //"order_sequence"=>0,
                "map_assets_id"=>$map_assets_id ? $map_assets_id : 0,
                "question_status"=>0,
                "image_attachment"=>$image_attachment ? $image_attachment : 0,
                "image_attachment_mandatory"=>$image_attachment_mandatory ? $image_attachment_mandatory : 0,
                "question_resources"=>$question_resources,
            );

            if($_FILES['question_image'] && $_FILES['question_image']['name']){
                //vipin@20062023
                $valid_img = $this->Sitefunction->uploadFileExtensionValidity($_FILES['question_image']['name'],'image');
                if($valid_img){
                    $upload_path = QUESTION_IMAGE_PATH;
                    $insert_question['question_image'] = $this->ImageUpload->file_upload($upload_path,'question_image');
                }
            }

            if($id){        
                $insertData['updated_at'] = CURRENT_DATETIME; 
                $data_insert_id = $this->Sitefunction->updateData("questions","question_id",$id,$insert_question);
                $this->session->set_flashdata('success', 'Updated Successfully.');
                $data_insert_id = $id;
            }else{
                $insertData['created_at'] = CURRENT_DATETIME;
                $data_insert_id = $this->Sitefunction->insertData("questions",$insert_question);
                $this->session->set_flashdata('success', 'Inserted Successfully.');
            }

            if($_FILES['answer_type_images'] && $_FILES['answer_type_images']['name'][0] && $answer_type == "Image"){
                $answer_type_images = $_FILES['answer_type_images'];
                $question_id = $data_insert_id;
                $directory = $checksheet_id."_".$question_id;
                $upload_path = "uploads/answer_type_images/".$directory."/";
                if (!file_exists($upload_path)) {
                    mkdir($upload_path, DIR_WRITE_MODE, true);
                }
                $answer_type_images_name = array();
                foreach ($answer_type_images['name'] as $key => $value) {
                    //vipin@20062023
                    $valid_img = $this->Sitefunction->uploadFileExtensionValidity($answer_type_images['name'][$key],'image');
                    if($valid_img){
                        $_FILES['answer_type_images']['name'] = $answer_type_images['name'][$key];
                        $_FILES['answer_type_images']['type'] = $answer_type_images['type'][$key];
                        $_FILES['answer_type_images']['tmp_name'] = $answer_type_images['tmp_name'][$key];
                        $_FILES['answer_type_images']['error'] = $answer_type_images['error'][$key];
                        $_FILES['answer_type_images']['size'] = $answer_type_images['size'][$key];
                        $answer_type_images_name[] = $this->ImageUpload->file_upload($upload_path,"answer_type_images",$value);
                    }
                }
                if(count($answer_type_images_name) > 0){
                    $answer_type_images_name = implode(',', $answer_type_images_name);
                    $data_up = array("answer_type_images"=>$answer_type_images_name);
                    $update_data = $this->Sitefunction->updateData("questions","question_id",$question_id,$data_up);
                }
            }

            if($answer_option){
                $ans_option_value = array_unique(array_filter(is_array($ans_option_value)?$ans_option_value:[],'strlen'));
                foreach ($answer_option as $key => $value) {
                    $key_id_ex = explode('-',$key);
                    $key_id = $key_id_ex ? $key_id_ex[0] : $key;
                    $ans_option_value_name = isset($ans_option_value[$key_id]) ? $ans_option_value[$key_id] : "";
                    $insert_option = array(
                        "ans_option_name"=>$value,
                        "ans_option_value"=>$ans_option_value_name,
                        "answer_type"=>$answer_type,
                        "question_id"=>$data_insert_id
                    );
                    if($answer_type =='Radio'){
                        if($key == 1){
                            $insert_option['ans_option_note'] = 'NotOk';
                        }
                        if($key == 2){
                            $insert_option['ans_option_note'] = 'N/A';
                        }
                    }

                    if($key_id_ex && isset($key_id_ex[1])){
                        $this->db->where('ans_option_id',$key_id_ex[0]);
                        $q = $this->db->get('question_answer_options');
                        if ( $q->num_rows() > 0 ) {
                          $this->db->where('ans_option_id',$key_id_ex[0]);
                          $this->db->update('question_answer_options',$insert_option);
                        } else {
                            $inserted_option = $this->Sitefunction->insertData("question_answer_options",$insert_option);
                        }
                    }else{
                        $inserted_option = $this->Sitefunction->insertData("question_answer_options",$insert_option);
                    }
                }
            }

            if($id){
                redirect("admin/question/list/".$_POST['checksheet_id']);die();
            }
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
    
    public function question_answertype_add()
    {
        $url = $_SERVER['HTTP_REFERER'];
        $checksheet_id = $this->input->post("checksheet_id");
        $answer_type = $this->input->post("answer_type");
        $question_id_withoutanswer = $this->input->post("question_select");
        foreach ($question_id_withoutanswer as $key => $value)
        {
            $id = $value;
            if(isset($_POST['question_select'])) {
                unset($_POST['question_select']);
                unset($_POST['escalation_length']);
            }

            if(!$checksheet_id || !$answer_type || !$id){
                $this->session->set_flashdata('error', 'Please complete all fields.');
                redirect($url);die();
            }

            if(($_POST['answer_type'] =='Dropdown') && isset($_POST['answer_option_dropdown']) && $_POST['answer_option_dropdown'] !=''){
                $_POST['answer_option'] = $_POST['answer_option_dropdown'];
                unset($_POST['answer_option_dropdown']);
            }else{
                if(isset($_POST['answer_option_dropdown'])) {
                    unset($_POST['answer_option_dropdown']);
                }
            }
            
            if(isset($_POST['answer_option']) && $_POST['answer_option'] !=''){
                $answer_option = array_values(array_unique(array_filter(is_array($_POST['answer_option'])?$_POST['answer_option']:[])));
            }
            
            if(($_POST['answer_type'] =='Radio') && isset($_POST['answer_option']) && $_POST['answer_option'] !=''){
                $answer_option = array_filter(is_array($_POST['answer_option'])?$_POST['answer_option']:[]);
                if(count($answer_option) <= 2){
                    $this->session->set_flashdata('error', 'Please provide all option name.');
                    redirect($_SERVER['HTTP_REFERER']);
                }
            }
            $insertData = $_POST;

            $insertData['user_id'] = $this->user_id;
            $answer_type = $_POST['answer_type'];

            if(isset($insertData['answer_option'])) {
                unset($insertData['answer_option']);
            }
            if(isset($insertData['ans_option_id'])) {
                unset($insertData['ans_option_id']);
            }
            if(isset($insertData['ans_option_value'])) {
                unset($insertData['ans_option_value']);
            }

            if(isset($insertData['is_value']) && isset($insertData['answer_type']) && ($insertData['answer_type'] == 'Radio')){
                $insertData['is_value'] = $insertData['is_value'];
            }else{
                if(isset($insertData['is_value'])){
                    unset($insertData['is_value']);
                }else{
                    $insertData['is_value'] = 0;
                }
            }
            if(isset($insertData['is_description']) && isset($insertData['answer_type']) && ($insertData['answer_type'] == 'Radio')){
                $insertData['is_description'] = $insertData['is_description'];
            }else{
                if(isset($insertData['is_description'])){
                    unset($insertData['is_description']);
                }else{
                    $insertData['is_description'] = 0;
                }
            }
            
            if(isset($insertData['is_scoring_value']) && isset($insertData['answer_type']) && ($insertData['answer_type'] == 'Radio')){
                $insertData['is_scoring_value'] = $insertData['is_scoring_value'];
                $insertData['scoring_min_range'] = isset($insertData['scoring_min_range_radio']) ? $insertData['scoring_min_range_radio'] : 0;
                $insertData['scoring_max_range'] = isset($insertData['scoring_max_range_radio']) ? $insertData['scoring_max_range_radio'] : 0;

                unset($insertData['scoring_min_range_radio']);
                unset($insertData['scoring_max_range_radio']);
            }else{
                if(isset($insertData['is_scoring_value'])){
                    unset($insertData['is_scoring_value']);
                }else{
                    $insertData['is_scoring_value'] = 0;
                }

                unset($insertData['scoring_min_range_radio']);
                unset($insertData['scoring_max_range_radio']);
            }
            
            if(isset($_FILES['question_image']) && $_FILES['question_image'] !='' && $_FILES['question_image']['name'] !='')
            {
                $upload_path = QUESTION_IMAGE_PATH;
                $insertData['question_image'] = $this->ImageUpload->file_upload($upload_path,'question_image');
            }

            $insertData['map_assets_id'] = isset($_POST['map_assets_id']) ? $_POST['map_assets_id'] : 0;
            $ajaxreturnalready = '';
            if(isset($id) && $id !='')
            {        
                $insertData['updated_at'] = CURRENT_DATETIME; 
                $data_insert_id = $this->Sitefunction->updateData("questions","question_id",$id,$insertData);
                $this->session->set_flashdata('success', 'Answer Type Assigned Successfully.');
                $data_insert_id = $id;
                $updated="yes";
            }
           
            /* answer type : Image */
            if(isset($_FILES['answer_type_images']) && $_FILES['answer_type_images']['name'][0] !='')
            {
                $answer_type_images = $_FILES['answer_type_images'];
                $question_id = $data_insert_id;
                $directory = $checksheet_id."_".$question_id;
                $upload_path = "uploads/answer_type_images/".$directory."/";
                if (!file_exists($upload_path)) {
                    mkdir($upload_path, DIR_WRITE_MODE, true);
                }
                $answer_type_images_name = array();
                foreach ($answer_type_images['name'] as $key => $value) {
                    //vipin@20062023
                    $valid_img = $this->Sitefunction->uploadFileExtensionValidity($answer_type_images['name'][$key],'image');
                    if($valid_img){
                        $_FILES['answer_type_images']['name'] = $answer_type_images['name'][$key];
                        $_FILES['answer_type_images']['type'] = $answer_type_images['type'][$key];
                        $_FILES['answer_type_images']['tmp_name'] = $answer_type_images['tmp_name'][$key];
                        $_FILES['answer_type_images']['error'] = $answer_type_images['error'][$key];
                        $_FILES['answer_type_images']['size'] = $answer_type_images['size'][$key];
                        $answer_type_images_name[] = $this->ImageUpload->file_upload($upload_path,"answer_type_images",$value);
                    }
                }
                if(count($answer_type_images_name) > 0){
                    $answer_type_images_name = implode(',', $answer_type_images_name);
                    $data_up = array("answer_type_images"=>$answer_type_images_name);
                    $update_data = $this->Sitefunction->updateData("questions","question_id",$question_id,$data_up);
                }
            }
            /* end */
            
            if(($answer_type == 'Radio' || $answer_type =='Radio4' || $answer_type == 'Radio5' || $answer_type == 'Checkbox' || $answer_type == 'Dropdown')){
                
                if(isset($_POST['answer_option']) && count($_POST['answer_option']) > 0){
                    $answer_option = array_values(array_filter(is_array($_POST['answer_option'])?$_POST['answer_option']:[],'strlen')); // allow to insert 0

                    if(isset($_POST['ans_option_id'])){
                        $ans_option_id = array_values(array_filter(is_array($_POST['ans_option_id'])?$_POST['ans_option_id']:[]));
                    }

                    $deleteoption = $this->Sitefunction->deleteData("question_answer_options","question_id",$data_insert_id);
                    $ans_option_value = array();
                    if(isset($_POST['ans_option_value'])){
                        $ans_option_value = array_values(array_filter(is_array($_POST['ans_option_value'])?$_POST['ans_option_value']:[],'strlen')); // allow to insert 0
                    }
                    
                    foreach ($answer_option as $key => $value) {
                        $ans_option_value_name = isset($ans_option_value[$key]) ? $ans_option_value[$key] : "";
                        $insert_option = array(
                            "ans_option_name"=>$value,
                            "ans_option_value"=>$ans_option_value_name,
                            "answer_type"=>$answer_type,
                            "question_id"=>$data_insert_id);

                        if($answer_type =='Radio'){
                            if($key == 1){
                                $insert_option['ans_option_note'] = 'NotOk';
                            }
                            if($key == 2){
                                $insert_option['ans_option_note'] = 'N/A';
                            }
                        }

                        $inserted_option = $this->Sitefunction->insertData("question_answer_options",$insert_option);
                    }
                }
            }
        }
    
        if(isset($updated) && $updated !=''){
            redirect("admin/questionlist/withoutanswer/".$_POST['checksheet_id']);die();
        }
        redirect($url);
    }

    public function QuestionDelete($id)
    {
        if($id !=''){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("questions","question_id",$id,$deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function questionListAjax($checksheet_id)
    {
        $data['checksheet_id'] = $checksheet_id;
        $data['question_list'] = $this->QuestionModel->QuestionListChecksheetWise($checksheet_id);
        $this->load->view('audit/question/question_list_filter',$data);
    }
    
    public function questionAddCSV()
    {
        $checksheet_id = $this->input->post("checksheet_id");
        if($checksheet_id !=''){
            $checkdata_data = $this->Sitefunction->getIdWiseData("checksheets","checksheet_id",$checksheet_id);
            $this->PLANT_ID = $checkdata_data !='' ? $checkdata_data->plant_id : 0;
        }
      
        if($this->user_id =='' || $_FILES['question_csv']['size'] == 0) 
        {
            $this->session->set_flashdata('error_csv', 'Please fill all field.');
        }

        $ext = pathinfo($_FILES['question_csv']['name'], PATHINFO_EXTENSION);
        if($ext != 'csv'){
            $this->session->set_flashdata('error_csv', 'Please upload file in csv format.');
            redirect($_SERVER['HTTP_REFERER']);die();
        }
        
        $file = $_FILES['question_csv']['tmp_name'];
        $handle = fopen($file,"r");
        
        $w=0;
        $second_incre = 1;

        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE)
        {
            $duration = "10".$second_incre;
            $current_date =  date("Y-m-d H:i:s", strtotime("+$duration sec"));

            if($w > 0){
                if( !addslashes($data[0]) || !addslashes($data[1]) || !addslashes($data[2]) ) {
                    $this->session->set_flashdata('error_csv', 'Some rows not have section name or question name or answer type please check again.'); 
                    redirect($_SERVER['HTTP_REFERER']);
                }

                $already = $this->Sitefunction->checkAlreadyInserted("sections",'section_name',addslashes($data[0]),"plant_id",$this->PLANT_ID);
                if($already) {
                    $section_id = $already->section_id;
                }
                if($already ==''){
                    $insert_section = array(
                        "section_name"=>addslashes($data[0]),
                        "plant_id"=>$this->PLANT_ID,
                        "user_id"=>$this->user_id,
                        "created_at"=>$current_date
                    );
                    $section_id = $this->Sitefunction->insertData("sections",$insert_section);
                }

                if($section_id !=''){
                    $already_qa = $this->QuestionModel->checkAlreadyInsertedQuestion(addslashes($data[1]),$checksheet_id,$section_id);
                    if($already_qa){
                        $question_id = $already_qa->question_id;
                    }
                    if($already_qa == ''){
                        $insert_question = array(
                            "user_id"=>$this->user_id,
                            "section_id"=>$section_id,
                            "checksheet_id"=>$checksheet_id,
                            "question_name"=>addslashes($data[1]),
                            "created_at"=>$current_date,
                            "answer_type"=>addslashes($data[2]),
                        );

                        if(addslashes($data[2]) == 'Radio'){
                            $insert_question['is_value'] = addslashes($data[6]) !='' ? 1 : 0;
                            $insert_question['is_description'] = addslashes($data[7]) !='' ? 1 : 0;
                        }

                        $insert_question['is_scoring_value'] = isset($data[8]) && addslashes($data[8]) !='' ? 1 : 0;
                        $insert_question['scoring_min_range'] = isset($data[9]) && addslashes($data[9]) !='' ? addslashes($data[9]) : 0;
                        $insert_question['scoring_max_range'] = isset($data[10]) && addslashes($data[10]) !='' ? addslashes($data[10]) : 0;
                        $insert_question['is_critical_point_mapping'] = isset($data[11]) && addslashes($data[11]) !='' ? 1 : 0;
                        $insert_question['is_number_range'] = isset($data[12]) && addslashes($data[12]) !='' ? 1 : 0;
                        $insert_question['number_min_range'] = isset($data[13]) && addslashes($data[13]) !='' ? addslashes($data[13]) : 0;
                        $insert_question['number_max_range'] = isset($data[14]) && addslashes($data[14]) !='' ? addslashes($data[14]) : 0;
                        $question_id = $this->Sitefunction->insertData("questions",$insert_question);
                    }

                    if(addslashes($data[2]) == 'Radio' && $already_qa ==''){

                        $insert_option_1 = array(
                            "ans_option_name"=>addslashes($data[3]),
                            "answer_type"=>addslashes($data[2]),
                            "question_id"=>$question_id,
                            "created_at"=>$current_date
                        );
                        $option_id = $this->Sitefunction->insertData("question_answer_options",$insert_option_1);

                        $insert_option_2 = array(
                            "ans_option_name"=>addslashes($data[4]),
                            "answer_type"=>addslashes($data[2]),
                            "ans_option_note"=>'NotOk',
                            "question_id"=>$question_id,
                            "created_at"=>$current_date
                        );
                        $option_id = $this->Sitefunction->insertData("question_answer_options",$insert_option_2);

                        $insert_option_3 = array(
                            "ans_option_name"=>addslashes($data[5]),
                            "answer_type"=>addslashes($data[2]),
                            "ans_option_note"=>'N/A',
                            "question_id"=>$question_id,
                            "created_at"=>$current_date
                        );
                        $option_id = $this->Sitefunction->insertData("question_answer_options",$insert_option_3);
                    }
                }
            }
            $second_incre++;

            $w++;
        }
        fclose($handle);
        
        $this->session->set_flashdata('error_csv', 'Insert Error.');   
        if(isset($question_id))
        {
            $this->session->set_flashdata('success_csv', 'Question and section inserted successfully.');
        }
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function questionAddCSVwithoutanswer()
    {
        $checksheet_id = $this->input->post("checksheet_id");
        if($checksheet_id !=''){
            $checkdata_data = $this->Sitefunction->getIdWiseData("checksheets","checksheet_id",$checksheet_id);
            $this->PLANT_ID = $checkdata_data !='' ? $checkdata_data->plant_id : 0;
        }
      
        if($this->user_id =='' || $_FILES['question_csv']['size'] == 0) {
            $this->session->set_flashdata('error_csv', 'Please fill all field.');
        }

        $ext = pathinfo($_FILES['question_csv']['name'], PATHINFO_EXTENSION);
        if($ext != 'csv'){
            $this->session->set_flashdata('error_csv', 'Please upload file in csv format.');
            redirect($_SERVER['HTTP_REFERER']);die();
        }

        $file = $_FILES['question_csv']['tmp_name'];
        $handle = fopen($file,"r");
        
        $w=0;
        $second_incre = 1;

        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE)
        {
            $duration = "10".$second_incre;
            $current_date =  date("Y-m-d H:i:s", strtotime("+$duration sec"));

            if($w > 0){
                if( !addslashes($data[0]) || !addslashes($data[1]) ) {
                    $this->session->set_flashdata('error_csv', 'Some rows not have section name or question name please check again.'); 
                    redirect($_SERVER['HTTP_REFERER']);
                }

                $already = $this->Sitefunction->checkAlreadyInserted("sections",'section_name',addslashes($data[0]),"plant_id",$this->PLANT_ID);
                if($already){
                    $section_id = $already->section_id;
                }
                if($already ==''){
                    $insert_section = array(
                        "section_name"=>addslashes($data[0]),
                        "plant_id"=>$this->PLANT_ID,
                        "user_id"=>$this->user_id,
                        "created_at"=>$current_date
                    );
                
                    $section_id = $this->Sitefunction->insertData("sections",$insert_section);
                } 

                if($section_id !=''){
                    $already_qa = $this->QuestionModel->checkAlreadyInsertedQuestion(addslashes($data[1]),$checksheet_id,$section_id);
                    if($already_qa == ''){
                        $question_id = $already_qa->question_id;
                    }
                    if($already_qa == ''){
                        $insert_question = array(
                            "user_id"=>$this->user_id,
                            "section_id"=>$section_id,
                            "checksheet_id"=>$checksheet_id,
                            "question_name"=>addslashes($data[1]),
                            "created_at"=>$current_date,
                        );
                        if(addslashes($data[2]) != ''){
                            $insert_question['question_info'] = addslashes($data[2]); 
                        }

                        $question_id = $this->Sitefunction->insertData("questions",$insert_question);
                    }
                }
            }

            $second_incre++;

            $w++;
        }
        fclose($handle);
        
        $this->session->set_flashdata('error_csv', 'Insert Error.');   
        if(isset($question_id)) {
            $this->session->set_flashdata('success_csv', 'Question and section inserted successfully.');
        }
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function removeDropdownOption()
    {
        $id = $this->input->post("ans_option_id");
        if($id){
            $this->Sitefunction->deleteData("question_answer_options","ans_option_id",$id);
        }
    }

    public function changeQuestionOrder()
    {
        $checksheet_id = $this->input->get("checksheet_id");
        $data['checksheet_id'] = $checksheet_id;
        $data['section_data'] = $this->QuestionModel->getSectionListApi($checksheet_id);
        $this->load->view("audit/question/question_order_change",$data);
    }

    public function changeQuestionOrderSequence()
    {
        $position = array_filter(is_array($_POST['position'])?$_POST['position']:[]);
        $checksheet_id = $this->input->post("checksheet_id");
        $type = $this->input->post("type");

        $i=1;
        foreach($position as $k=>$v){
            if($type == "section") {
                $sql = $this->db->query("DELETE from sections_order WHERE section_id=? AND checksheet_id = ?", array($v, $checksheet_id));
                $insert_data = array("order_sequence"=>$i,"section_id"=>$v,"checksheet_id"=>$checksheet_id);
                $this->Sitefunction->insertData("sections_order",$insert_data);
                $i++;
            }
            if($type != "section") {
                $sql = $this->db->query("UPDATE questions SET order_sequence=? WHERE question_id=? AND checksheet_id = ?", array($i, $v, $checksheet_id));
                $i++;
            }
        }
    }

    public function questionStatus()
    {
        $status = $this->input->post("status");
        $id = $this->input->post("id");

        $statusType = ($status == 'Enable') ? 0 : 1;
        if($id !=''){
            $statusData = array("question_status"=>$statusType, "updated_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("questions","question_id",$id,$statusData);
        }
    }
    public function updateQueAjax(){
        $question_name = $this->input->post('question_name');
        $que_id = $this->input->post('que_id');
        $dataArray = array('question_name' => $question_name);
        $this->Sitefunction->updateData("questions","question_id",$que_id,$dataArray);
        $content['status'] = 200;
        echo json_encode($content);
    }

    public function mainQuestionAssign()
    {
        $checksheet_id = $this->input->post("checksheet_id");
        $checksheet_main_question = $this->input->post("checksheet_main_question");
        if($checksheet_main_question && $checksheet_id){
            $array_up = array("checksheet_main_question"=>$checksheet_main_question);
            $inserted_id = $this->Sitefunction->updateData("checksheets","checksheet_id",$checksheet_id,$array_up);
        }
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function checksheetInfraStore()
    {
        $checksheet_id = $this->input->post("checksheet_id");
        $is_checksheet_site = $this->input->post("is_checksheet_site");
        $checksheet_sites = $this->input->post("checksheet_sites");
        $is_checksheet_plant = $this->input->post("is_checksheet_plant");
        $checksheet_plants = $this->input->post("checksheet_plants");
        $is_checksheet_area = $this->input->post("is_checksheet_area");
        $checksheet_areas = $this->input->post("checksheet_areas");
        if(!$checksheet_id){
            $this->session->set_flashdata('error', 'Please fill all field.');
            redirect($_SERVER['HTTP_REFERER']);die();
        }
        $update_check = array(
            "is_checksheet_site"=>$is_checksheet_site ? 1 : 0,
            "checksheet_sites"=>$checksheet_sites ? implode(',', $checksheet_sites) : "",
            "is_checksheet_plant"=>$is_checksheet_plant ? 1 : 0,
            "checksheet_plants"=>$checksheet_plants ? implode(',', $checksheet_plants) : "",
            "is_checksheet_area"=>$is_checksheet_area ? 1 : 0,
            "checksheet_areas"=>$checksheet_areas ? implode(',',$checksheet_areas) : "",
        );

        $updated = $this->Sitefunction->updateData("checksheets","checksheet_id",$checksheet_id,$update_check);
        if($updated){
            $this->session->set_flashdata('success', 'Updated Successfully.');
        }else{
            $this->session->set_flashdata('error', 'Something went wrong.');
        }
        redirect($_SERVER['HTTP_REFERER']);
    }
}

?>