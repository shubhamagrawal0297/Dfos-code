<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class FormViaFormSubController extends CI_Controller {

    public function __construct()
    {   /*error_reporting(E_ALL);
        ini_set('display_errors', '1'); */
        parent::__construct();
        $this->load->model('FormViaFormSubModel');
        $this->load->model('FormViaFormMainModel');
        $this->load->model('LocationModel');
        $this->load->model('MaterialModel');
        $this->load->model('ImageUpload');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
    }
    
    /* sub form start */
    public function formViaFormSub(){
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $fvf_sub_form_id = $this->input->get("id");
        if($fvf_sub_form_id !=''){
            $data['edit_data'] = $this->FormViaFormSubModel->getDataOnEditSub($fvf_sub_form_id);
            $data['fvf_sub_form_id'] = $fvf_sub_form_id;
        }
        $data['form_list'] = $this->FormViaFormSubModel->formViaFormSubList(array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"fvf_main_form_id"=>$fvf_main_form_id));
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $userList = $this->FormViaFormMainModel->getUserListFormViaForm($array_arg);
        $resource_list = $this->LocationModel->getResourceListCompanyWise($array_arg);
        $data['user_list'] = $userList;
        $mainform_list = $this->FormViaFormSubModel->getMainFormsPlantWise($this->company_id);
        $data['mainform_list'] = $mainform_list;
        $data['resource_list'] = $resource_list;

        if($fvf_main_form_id){
            $data['mainform_data'] = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id);
        }

        $this->load->view('form_via_form/sub/form_via_form_sub',$data);
    }
    
    public function formViaFormSubStore(){
        $fvf_sub_form_name = $this->input->post("fvf_sub_form_name");
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $this->plant_id = $this->input->post("plant_id");
        $assigned_users = $this->input->post("assigned_users");
        $approver_users = $this->input->post("approver_users");
        $is_allow_multiple_audit = $this->input->post("is_allow_multiple_audit");
        $id = $this->input->post("id");
        $url = $_SERVER['HTTP_REFERER'];
        
        if(!$fvf_sub_form_name || !$fvf_main_form_id){
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($url,'refresh');die();
        }
        
        $insert_data = array(
                        "fvf_sub_form_name"=>$fvf_sub_form_name,
                        "fvf_main_form_id"=>$fvf_main_form_id,
                        "company_id"=>$this->company_id,
                        "module_id"=>$this->module_id,
                        "plant_id"=>$this->plant_id ? $this->plant_id : 0,
                        "is_allow_multiple_audit"=>$is_allow_multiple_audit ? $is_allow_multiple_audit : 0,
                    );
            
        $insert_data['assigned_users'] = $assigned_users ? implode(',', $assigned_users) : "";
        $insert_data['approver_users'] = $approver_users ? implode(',', $approver_users) : "";
        $id = $id !='' ? $id : null;
        $array_arg_check = array("table"=>"form_via_form_sub_forms","fieldname"=>"fvf_sub_form_name","id"=>$fvf_sub_form_name,"fieldname2"=>"fvf_main_form_id","id2"=>$fvf_main_form_id,"fieldnotequal"=>"fvf_sub_form_id","fieldnotid"=>$id);
        $array_arg_check['fieldname3'] = "module_id";
        $array_arg_check['id3'] = $this->module_id;
        $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);
        if($already !=''){
            $msg = "Name";
            $this->session->set_flashdata('error', $msg.' is already exits.');
            redirect($url,'refresh');die();
        }
        
        if($id !='' && $id !=null){
            $insert_data['updated_at'] = CURRENT_DATETIME;
            $unit_inserted_id = $this->Sitefunction->updateData("form_via_form_sub_forms","fvf_sub_form_id",$id,$insert_data);
            $inserted_id = $id;
            $this->session->set_flashdata('success', 'Updated Successfully.');
            redirect($url,'refresh');die();
        }
        $insert_data['created_at'] = CURRENT_DATETIME;
        $insert_data['order_sequence'] = $this->FormViaFormSubModel->getOrderSequenceNumberSubForm($fvf_main_form_id);
        $inserted_id = $this->Sitefunction->insertData("form_via_form_sub_forms",$insert_data);
        $this->session->set_flashdata('success', 'Inserted Successfully.');
        redirect($url,'refresh');die();
    }
    public function formViaFormSubDelete($id){
        if($id !=''){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("form_via_form_sub_forms","fvf_sub_form_id",$id,$deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
    /* sub form end */

    /* subform field*/
    public function formViaFormSubField($fvf_sub_form_id){
        $fvf_sub_field_id = $this->input->get("id");
        $module_flow_id = $this->input->get("module_flow_id");
        if($fvf_sub_field_id !=''){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("form_via_form_sub_fields","fvf_sub_field_id",$fvf_sub_field_id);
            $data['field_options'] = $this->FormViaFormSubModel->getSubFieldOptions($fvf_sub_field_id);
            $data['fvf_sub_field_id'] = $fvf_sub_field_id;
        }
        $data['module_flow_id'] = $module_flow_id;
        $mainform = $this->Sitefunction->getIdWiseData('form_via_form_sub_forms','fvf_sub_form_id',$fvf_sub_form_id);
        $fvf_main_form_id = !empty($mainform) ? $mainform->fvf_main_form_id : ''; 
        $data['fvf_main_form_id'] = $fvf_main_form_id; 

        $data['fvf_sub_form_id'] = $fvf_sub_form_id;
        $data['formfield_list'] = $this->FormViaFormSubModel->formViaFormSubFieldsList(array("fvf_sub_form_id"=>$fvf_sub_form_id));
        $data['formfieldtype_list'] = $this->FormViaFormSubModel->formViaFormFieldTypes();

        $this->load->model("GlobalTagsModel");
        $array_arg = array("company_id"=>$this->company_id,"global_tag_type"=>"question");
        $data['globaltag_list'] = $this->GlobalTagsModel->globalTagsListDropdown($array_arg);

        $this->load->view('form_via_form/sub/form_via_form_sub_field',$data);
    }
    
    public function formViaFormSubFieldStore(){
        $fvf_sub_field_name = $this->input->post("fvf_sub_field_name");
        $fvf_sub_field_type = $this->input->post("fvf_sub_field_type");
        $fvf_sub_form_id = $this->input->post("fvf_sub_form_id");
        $global_tag_id = $this->input->post("global_tag_id");
        $is_nc_flag = $this->input->post("is_nc_flag");
        $is_answer_image = $this->input->post("is_answer_image");
        $fvf_sub_field_options = $this->input->post("fvf_sub_field_options");
        $id = $this->input->post("id");
        $url = $_SERVER['HTTP_REFERER'];
        
        if(!$fvf_sub_field_name || !$fvf_sub_form_id || !$fvf_sub_field_type){
            $this->session->set_flashdata('error', 'please complete all fields.');
            $url = "admin/formviaform/sub/field/create/".$fvf_sub_form_id;
            redirect($url);die();
        }
        
        $insert_data = array(
                "fvf_sub_field_name"=>$fvf_sub_field_name,
                "fvf_sub_field_type"=>$fvf_sub_field_type,
                "fvf_sub_form_id"=>$fvf_sub_form_id,
                "is_nc_flag"=>$is_nc_flag ? 1 : 0,
                "is_answer_image"=>$is_answer_image ? 1 : 0,
                "global_tag_id"=>$global_tag_id ? $global_tag_id : 0,
            );

        $id = $id !='' ? $id : null;
        $array_arg_check = array("table"=>"form_via_form_sub_fields","fieldname"=>"fvf_sub_field_name","id"=>$fvf_sub_field_name,"fieldname2"=>"fvf_sub_form_id","id2"=>$fvf_sub_form_id,"fieldnotequal"=>"fvf_sub_field_id","fieldnotid"=>$id);
        $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);
        if($already !='')
        {
            $msg = "Name";
            $this->session->set_flashdata('error', $msg.' is already exits.');
            redirect($url);die();
        }
        
        if($id && $id !=null){
            $insert_data['updated_at'] = CURRENT_DATETIME;
            $unit_inserted_id = $this->Sitefunction->updateData("form_via_form_sub_fields","fvf_sub_field_id",$id,$insert_data);
            $inserted_id = $id;
            $this->session->set_flashdata('success', 'Updated Successfully.');
            $url = "admin/formviaform/sub/field/create/".$fvf_sub_form_id;

            $this->Sitefunction->deleteData("form_via_form_sub_field_options","fvf_sub_field_id",$inserted_id);
        }else{
            $insert_data['created_at'] = CURRENT_DATETIME;
            $inserted_id = $this->Sitefunction->insertData("form_via_form_sub_fields",$insert_data);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
        }

        if($fvf_sub_field_type == "Dropdown" || $fvf_sub_field_type == "Radio" || $fvf_sub_field_type == "Checkbox") {
            if($fvf_sub_field_options && count($fvf_sub_field_options) > 0){
                $fvf_sub_field_options = is_array($fvf_sub_field_options) ? array_values(array_filter($fvf_sub_field_options)) : [];
                foreach ($fvf_sub_field_options as $key => $value) {
                    $insert_option = array(
                        "fvf_sub_field_option_name"=>$value,
                        "fvf_sub_field_type"=>$fvf_sub_field_type,
                        "fvf_sub_field_id"=>$inserted_id,
                        "created_at"=>CURRENT_DATETIME
                    );
                    $inserted_option = $this->Sitefunction->insertData("form_via_form_sub_field_options",$insert_option);
                }                    
            }
        }
        redirect($url);
    }

    public function formViaFormSubFieldDelete($id){
        if($id !=''){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("form_via_form_sub_fields","fvf_sub_field_id",$id,$deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
    /* subform field end */

    public function formViaFormFieldSubOrderChange($fvf_sub_form_id)
    {
        $data['fvf_sub_form_id'] = $fvf_sub_form_id;
        // add order_by by #vipin@05dec 
        $data['formfield_list'] = $this->FormViaFormSubModel->formViaFormSubFieldsList(array("fvf_sub_form_id"=>$fvf_sub_form_id,"order_by" =>'order_sequence'));
        $this->load->view('form_via_form/sub/form_via_form_sub_field_orderchange',$data);
    }
    
    public function changeSubFieldOrderSequence()
    {
        $position = is_array($_POST['position']) ? array_filter($_POST['position']) : [];
        $i=1;
        foreach($position as $k=>$v){
            $sql = $this->db->query("UPDATE form_via_form_sub_fields SET order_sequence=".$i." WHERE fvf_sub_field_id=".$v."");
            $i++;
        }
    }

    public function formViaFormSubFormOrderChange()
    {
        $fvf_main_form_id = $this->input->get('fvf_main_form_id');
        $list = $this->FormViaFormSubModel->getSubFormMainFormWise($fvf_main_form_id);
        $data['subform_list'] = $list;
        $data['main_form'] = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id);
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $this->load->view('form_via_form/sub/form_via_form_sub_orderchange',$data);
    }
    
    public function changeSubFormOrderSequence()
    {
        $position = is_array($_POST['position']) ? array_filter($_POST['position']) : [];
        $i=1;
        foreach($position as $k=>$v){
            $sql = $this->db->query("UPDATE form_via_form_sub_forms SET order_sequence=".$i." WHERE fvf_sub_form_id=".$v."");
            $i++;
        }
    }

    public function formExcelGenerate($fvf_sub_form_id)
    {   
        $array_arg = array("fvf_sub_form_id"=>$fvf_sub_form_id);
        $questions = $this->FormViaFormSubModel->getSubFormFieldsListApi($array_arg);
        if(!$questions){
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->load->library("excel");
        $object = new PHPExcel();
        $object->setActiveSheetIndex(0);
        
        $table_columns = array("Question Name", "Answer");
        $column = 0;
        foreach($table_columns as $field){
            $object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
            $column++;
        }

        $excel_row = 2;

        foreach($questions as $row){
            $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $row->fvf_sub_field_name);
            $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, "");
            $excel_row++;
        }

        $object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="Form Questions.xls"');
        $object_writer->save('php://output');
    }

    /* New Design */
    public function formViaFormSubFieldNew($fvf_sub_form_id){
        $fvf_sub_field_id = $this->input->get("id");
        $module_flow_id = $this->input->get("module_flow_id");
        if($fvf_sub_field_id !=''){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("form_via_form_sub_fields","fvf_sub_field_id",$fvf_sub_field_id);
            $data['field_options'] = $this->FormViaFormSubModel->getSubFieldOptions($fvf_sub_field_id);
            $data['fvf_sub_field_id'] = $fvf_sub_field_id;
        }
        $submainform = $this->Sitefunction->getIdWiseData('form_via_form_sub_forms','fvf_sub_form_id',$fvf_sub_form_id);
        $module_flow = $this->Sitefunction->fetchData("form_module_flow",array('form_id'=>$submainform->fvf_main_form_id));
        $data['module_flow_id'] = ($module_flow_id) ? $module_flow_id : $module_flow[0]->module_flow_id;

        //$data['module_flow_id'] = $module_flow_id;
        $mainform = $this->Sitefunction->getIdWiseData('form_via_form_sub_forms','fvf_sub_form_id',$fvf_sub_form_id);
        $fvf_main_form_id = !empty($mainform) ? $mainform->fvf_main_form_id : ''; 
        $data['fvf_main_form_id'] = $fvf_main_form_id; 

        $data['fvf_sub_form_id'] = $fvf_sub_form_id;
        $data['formfield_list'] = $this->FormViaFormSubModel->formViaFormSubFieldsList(array("fvf_sub_form_id"=>$fvf_sub_form_id));
        $data['formfieldtype_list'] = $this->FormViaFormSubModel->formViaFormFieldTypes();

        $this->load->model("GlobalTagsModel");
        $array_arg = array("company_id"=>$this->company_id,"global_tag_type"=>"question");
        $data['globaltag_list'] = $this->GlobalTagsModel->globalTagsListDropdown($array_arg);

        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $resource_list = $this->LocationModel->getResourceListCompanyWise($array_arg);
        $data['resource_list'] = $resource_list;

        $company_user_list = $this->CommonConnectionModel->UserList();
        $data['company_user_list'] = $company_user_list;

        $data['material_list'] = $this->MaterialModel->getAssignedMaterialDropdown($array_arg);
       
        /* Infra */
        $data['subform_data'] = $mainform;
        $data['site_list'] = $this->Sitefunction->getIdWiseDataAllData("sites","company_id",$this->company_id);
        /* end*/

        /* modules fvf */
        $fvf_modules = $this->Sitefunction->fetchData("modules",array("module_type"=>"form_via_form","deleted_at"=>"0000-00-00 00:00:00","company_id"=>$this->company_id,"module_status"=>0),"module_id,module_name");
        $data['fvf_modules'] = $fvf_modules;
        /* end */ 



        $forms = $this->Sitefunction->fetchData("form_via_form_sub_forms",array("module_id"=>$this->module_id,"deleted_at"=>"0000-00-00 00:00:00"),"fvf_sub_form_id,fvf_sub_form_name") ?? array();
        $data['forms'] = $forms; 
        $this->load->view('form_via_form/sub/form_via_form_sub_field_new',$data);
    
    }    
    
    public function formViaFormSubFieldStoreNew(){  

        // echo "<pre>"; print_r($this->input->post()); die;         
        $fvf_sub_field_name = $this->input->post("question_name");
        $fvf_sub_field_name_edit = $this->input->post("question_name_edit");
        $fvf_sub_field_type = $this->input->post("answer_type");
        $fvf_sub_field_type_edit = $this->input->post("answer_type_edit");
        $fvf_sub_form_id = $this->input->post("fvf_sub_form_id");
        $global_tag_id = $this->input->post("global_tag_id");
        $is_nc_flag = $this->input->post("is_nc_flag");
        $is_answer_image = $this->input->post("is_answer_image");
        $is_answer_remark = $this->input->post("is_answer_remark");

        $fvf_sub_field_options = $this->input->post("answer_option");

        $scoring_min_range = $this->input->post("scoring_min_range");
        $scoring_max_range = $this->input->post("scoring_max_range");
        $scoring_step_range = $this->input->post("scoring_step_range");

        $question_info = $this->input->post('question_info');
        $question_mask = $this->input->post('question_mask');
        $question_nc = $this->input->post('question_nc');
        $image_attachment = $this->input->post('image_attachment');
        $image_attachment_mandatory = $this->input->post('image_attachment_mandatory');
        $is_critical_point_mapping = $this->input->post('is_critical_point_mapping');

        $show_external_view_flag = $this->input->post('show_external_view_flag');
        $is_improvement = $this->input->post('is_improvement');
        $is_rnc = $this->input->post('is_rnc');
        $is_task_completion_image_required = $this->input->post('is_task_completion_image_required');
        $is_dynamic_completion_date = $this->input->post('is_dynamic_completion_date');
        $id = $this->input->post("id");
        $url = $_SERVER['HTTP_REFERER'];

        $is_value = $this->input->post('is_value');

        $fvf_max_question_number = $this->input->post('fvf_max_question_number');

        $is_repeat_question = $this->input->post('is_repeat_question');
        $is_displayIn_QR = $this->input->post('is_displayIn_QR');
        

        //Linked code_added
        $linked_module_id = $this->input->post("linked_module_id");
        $linked_checksheet_id = $this->input->post("linked_checksheet_id");
        $linked_question_id = $this->input->post("linked_question_id"); 
        $linked_range_type = $this->input->post("linked_range_type");
       
        $special_barcode_module_id = $this->input->post("special_barcode_module_id");
        $special_barcode_checksheet_id = $this->input->post("special_barcode_checksheet_id");
        $special_barcode_subform_id = $this->input->post("special_barcode_subform_id");
        $special_barcode_question_id = $this->input->post("special_barcode_question_id");
        $special_barcode_parameters = $this->input->post("special_barcode_parameters");

        // Nilesh 19/04/2023 radio option new 
        $is_notok_flag = $this->input->post("is_notok_flag");
        $enable_color_code_flag = $this->input->post("enable_color_code_flag");
        $is_color_flag = $this->input->post("is_color_flag");
        $ans_option_value = $this->input->post("ans_option_value");
        $is_option_remark_required = $this->input->post("is_option_remark_required");
        
        if(!$fvf_sub_form_id)
        {
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect("admin/formviaform/sub/field/create/".$fvf_sub_form_id);die();
        }

        foreach ($fvf_sub_field_name_edit as $ekey => $evalue) {
            $insert_data = array(
                "fvf_sub_field_name"=>$evalue,
                "fvf_sub_field_type"=>$fvf_sub_field_type_edit[$ekey],
                "fvf_sub_form_id"=>$fvf_sub_form_id,
                "is_nc_flag"=>$is_nc_flag[$ekey] ? 1 : 0,
                "show_external_view_flag"=> !empty($show_external_view_flag[$ekey]) ? 1 : 0,
                "is_improvement"=> !empty($is_improvement[$ekey]) ? 1 : 0,
                "is_rnc"=> !empty($is_rnc[$ekey]) ? 1 : 0,
                "is_task_completion_image_required"=> !empty($is_task_completion_image_required[$ekey]) ? 1 : 0,
                "is_dynamic_completion_date"=> !empty($is_dynamic_completion_date[$ekey]) ? 1 : 0,
                "is_answer_image"=>$is_answer_image[$ekey] ? 1 : 0,
                "is_answer_remark"=>$is_answer_remark[$ekey] ? 1 : 0,
                "global_tag_id"=>$global_tag_id[$ekey] ? $global_tag_id[$ekey] : 0,
                "is_value"=>$is_value[$ekey] ? 1 : 0,
                "is_repeat_question"=>$is_repeat_question[$ekey] ? 1 : 0,
                "is_displayIn_QR"=>$is_displayIn_QR[$ekey] ? 1 : 0
            );

            $array_arg_check = array("table"=>"form_via_form_sub_fields","fieldname"=>"fvf_sub_field_name","id"=>$evalue,"fieldname2"=>"fvf_sub_form_id","id2"=>$fvf_sub_form_id,"fieldnotequal"=>"fvf_sub_field_id","fieldnotid"=>$ekey);
            $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);

            if($fvf_sub_field_type_edit[$ekey] == 'Scoring'){
                $insert_data['scoring_min_range'] = $scoring_min_range[$ekey];
                $insert_data['scoring_max_range'] = $scoring_max_range[$ekey];
                $insert_data['scoring_step_range'] = $scoring_step_range[$ekey];
            }
            if($fvf_sub_field_type_edit[$ekey] == 'Resource'){
                $insert_data['question_resources'] = implode(',',$_REQUEST['question_resources'][$ekey]);
            }
            if($fvf_sub_field_type_edit[$ekey] == 'Material'){
                $insert_data['question_material'] = implode(',',$_REQUEST['question_material'][$ekey]);
            }
            if($fvf_sub_field_type_edit[$ekey] == 'User'){
                $insert_data['question_user'] = implode(',',$_REQUEST['question_user'][$ekey]);
            }
           
            if($fvf_sub_field_type_edit[$ekey] == 'SpecialBarcode'){
                $insert_data['special_barcode_module_id'] = $special_barcode_module_id[$ekey];
                $insert_data['special_barcode_checksheet_id'] = $special_barcode_checksheet_id[$ekey];
                $insert_data['special_barcode_subform_id'] = $special_barcode_subform_id[$ekey];
                $insert_data['special_barcode_question_id'] = $special_barcode_question_id[$ekey];   
                $insert_data['special_barcode_parameters'] = implode(',',$special_barcode_parameters[$ekey]);
            }

            
            if($fvf_sub_field_type_edit[$ekey] == 'Linked'){  

            $insert_data['linked_module_id'] = $linked_module_id[$ekey] ? $linked_module_id[$ekey] : '';
            $insert_data['linked_checksheet_id'] = $linked_checksheet_id[$ekey] ? $linked_checksheet_id[$ekey] : '';
            if(is_array($linked_question_id[$ekey])){
                $insert_data['linked_question_id'] = $linked_question_id[$ekey] ? implode(',',$linked_question_id[$ekey]) : '';
            }else{
                $insert_data['linked_question_id'] = $linked_question_id[$ekey] ? $linked_question_id[$ekey] : '';     
            }
            $insert_data['fvf_sub_field_type'] = 'Linked'; 
            $insert_data['linked_range_type'] = $linked_range_type[$ekey] ? $linked_range_type[$ekey] : '';
            }

            if($already !='')
            {
                $msg = "Name";
            }else{
                $insert_data['fvf_sub_field_info'] = !empty($question_info[$ekey]) ? $question_info[$ekey] : "";
                $insert_data['fvf_sub_field_mask_name'] = !empty($question_mask[$ekey]) ? $question_mask[$ekey] : "";
                $insert_data['fvf_sub_field_nc_name'] = !empty($question_nc[$ekey]) ? $question_nc[$ekey] : "";
                $insert_data['image_attachment'] = !empty($image_attachment[$ekey]) && $image_attachment[$ekey] == '1' ? $image_attachment[$ekey] : "0";
                $insert_data['image_attachment_mandatory'] = !empty($image_attachment_mandatory[$ekey]) && $image_attachment_mandatory[$ekey] == '1' ? $image_attachment_mandatory[$ekey] : "0";
                $insert_data['is_critical_point_mapping'] = !empty($is_critical_point_mapping[$ekey]) && $is_critical_point_mapping[$ekey] == '1' ? $is_critical_point_mapping[$ekey] : "0";

                $insert_data['fvf_max_question_number'] = !empty($fvf_max_question_number[$ekey]) ? $fvf_max_question_number[$ekey] : "";

                if(!empty($_FILES['question_image']['name'][$ekey])){
                    $_FILES['fvf_main_field_image'] = array(
                        'name'=>$_FILES['question_image']['name'][$ekey],
                        'type'=>$_FILES['question_image']['type'][$ekey],
                        'tmp_name'=>$_FILES['question_image']['tmp_name'][$ekey],
                        'error'=>$_FILES['question_image']['error'][$ekey],
                        'size'=>$_FILES['question_image']['size'][$ekey]
                    );
                    if($_FILES['fvf_main_field_image']['name']){
                        $upload_path = FVF_QUESTION_IMAGE_PATH;
                        $insert_data['fvf_sub_field_image'] = $this->ImageUpload->file_upload($upload_path,'fvf_main_field_image');
                    }
                }
                $insert_data['updated_at'] = CURRENT_DATETIME;
                $unit_inserted_id = $this->Sitefunction->updateData("form_via_form_sub_fields","fvf_sub_field_id",$ekey,$insert_data);

                /*if($fvf_sub_field_type_edit[$ekey] == 'Dropdown' || $fvf_sub_field_type_edit[$ekey] == 'Checkbox' || $fvf_sub_field_type_edit[$ekey] == 'Radio'){
                    $this->Sitefunction->deleteData("form_via_form_sub_field_options","fvf_sub_field_id",$ekey);
                    $ans_arr = $fvf_sub_field_options[$ekey];
                    foreach ($ans_arr as $edkey => $edvalue) {
                        $insert_option = array(
                            "fvf_sub_field_option_name"=>$edvalue,
                            "fvf_sub_field_type"=>$fvf_sub_field_type_edit[$ekey],
                            "fvf_sub_field_id"=>$ekey,
                            "created_at"=>CURRENT_DATETIME
                        );

                        $inserted_option = $this->Sitefunction->insertData("form_via_form_sub_field_options",$insert_option);
                    }
                }*/

                /* New code for option insert */
                $subanswer_type = $fvf_sub_field_type_edit[$ekey];
                $subfield_id = $ekey;
                $options_ar = $fvf_sub_field_options[$ekey];
                if(in_array($subanswer_type,['Dropdown','Checkbox','Radio'])):
                    //Remove all options if type changed
                    $this->db->where('fvf_sub_field_id', $subfield_id);
                    $this->db->where('fvf_sub_field_type !=', $subanswer_type);
                    $this->db->delete('form_via_form_sub_field_options');
                    //end
                    foreach($options_ar as $keyop => $value):
                        $is_notok_flag_value = $is_notok_flag[$ekey][$keyop];

                        $enable_color_code_flag_value = $enable_color_code_flag[$ekey][$keyop];
                        $is_color_flag_value = $is_color_flag[$ekey][$keyop];
                        
                        $ans_option_value_val = $ans_option_value[$ekey][$keyop];
                        $is_option_remark_required_value = $is_option_remark_required[$ekey][$keyop];

                        $insert_option = array(
                            "fvf_sub_field_option_name"=>$value,
                            "fvf_sub_field_type"=>$subanswer_type,
                            "fvf_sub_field_id"=>$subfield_id,
                            "is_notok_flag"=>$is_notok_flag_value ? 1 : 0,
                            "enable_color_code_flag"=>$enable_color_code_flag_value ? 1 : 0,
                            "is_color_flag"=>$is_color_flag_value ? $is_color_flag_value : '',
                            "fvf_sub_field_option_value"=>$ans_option_value_val ? $ans_option_value_val : null,
                            "is_option_remark_required"=>$is_option_remark_required_value ? 1 : 0,
                            "created_at"=>CURRENT_DATETIME
                        );
                        if(!empty($_FILES['ans_option_image']['name'][$ekey][$keyop])){
                            $_FILES['fvf_sub_field_option_image'] = array(
                                'name'=>$_FILES['ans_option_image']['name'][$ekey][$keyop],
                                'type'=>$_FILES['ans_option_image']['type'][$ekey][$keyop],
                                'tmp_name'=>$_FILES['ans_option_image']['tmp_name'][$ekey][$keyop],
                                'error'=>$_FILES['ans_option_image']['error'][$ekey][$keyop],
                                'size'=>$_FILES['ans_option_image']['size'][$ekey][$keyop]
                            );
                            if($_FILES['fvf_sub_field_option_image']['name']){
                                $upload_path = 'uploads/form_via_form/option_image/';
                                $insert_option['fvf_sub_field_option_image'] = $this->ImageUpload->file_upload($upload_path,'fvf_sub_field_option_image');
                            }
                        }
                        if (strpos($keyop, 'id') !== false) {
                            $option_id_edit = str_replace('id','',$keyop);
                            $this->Sitefunction->updateData("form_via_form_sub_field_options","fvf_sub_field_option_id",$option_id_edit,$insert_option);
                            continue;
                        }
                        $inserted_option = $this->Sitefunction->insertData("form_via_form_sub_field_options",$insert_option);
                    endforeach;
                endif;
                /* end */
                
            }
        }

        //Add
        foreach ($fvf_sub_field_name as $key => $value) {
            
            $insert_data = array(
                "fvf_sub_field_name"=>$value,
                "fvf_sub_field_type"=>$fvf_sub_field_type[$key],
                "fvf_sub_form_id"=>$fvf_sub_form_id,
                "is_nc_flag"=>$is_nc_flag[$key] ? 1 : 0,
                "show_external_view_flag"=> !empty($show_external_view_flag[$key]) ? 1 : 0,
                "is_improvement"=> !empty($is_improvement[$key]) ? 1 : 0,
                "is_rnc"=> !empty($is_rnc[$key]) ? 1 : 0,
                "is_task_completion_image_required"=> !empty($is_task_completion_image_required[$key]) ? 1 : 0,
                "is_dynamic_completion_date"=> !empty($is_dynamic_completion_date[$key]) ? 1 : 0,
                "is_answer_remark"=>$is_answer_remark[$key] ? 1 : 0,
                "is_answer_image"=>$is_answer_image[$key] ? 1 : 0,
                "global_tag_id"=>$global_tag_id[$key] ? $global_tag_id[$key] : 0,
                "is_value"=>$is_value[$key] ? 1 : 0,
                "is_repeat_question"=>$is_repeat_question[$key] ? 1 : 0,
                "is_displayIn_QR"=>$is_displayIn_QR[$key] ? 1 : 0
            );

            $array_arg_check = array("table"=>"form_via_form_sub_fields","fieldname"=>"fvf_sub_field_name","id"=>$value,"fieldname2"=>"fvf_sub_form_id","id2"=>$fvf_sub_form_id,"fieldnotequal"=>"fvf_sub_field_id","fieldnotid"=>null);
            $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);

            if($fvf_sub_field_type[$key] == 'Scoring'){
                $insert_data['scoring_min_range'] = $scoring_min_range[$key];
                $insert_data['scoring_max_range'] = $scoring_max_range[$key];
                $insert_data['scoring_step_range'] = $scoring_step_range[$key];
            }
            if($fvf_sub_field_type[$key] == 'Resource'){
                $insert_data['question_resources'] = implode(',',$_REQUEST['question_resources'][$key]);
            }
            if($fvf_sub_field_type[$key] == 'Material'){
                $insert_data['question_material'] = implode(',',$_REQUEST['question_material'][$key]);
            }
            if($fvf_sub_field_type[$key] == 'User'){
                $insert_data['question_user'] = implode(',',$_REQUEST['question_user'][$key]);
            }
        
            
            if($fvf_sub_field_type_edit[$ekey] == 'Linked'){  
            $insert_data['linked_module_id'] = $linked_module_id[$key] ? $linked_module_id[$key] : '';
            $insert_data['linked_checksheet_id'] = $linked_checksheet_id[$key] ? $linked_checksheet_id[$key] : '';
            if(is_array($linked_question_id[$key])){
                $insert_data['linked_question_id'] = $linked_question_id[$key] ? implode(',',$linked_question_id[$key]) : '';
            }else
            {
               $insert_data['linked_question_id'] = $linked_question_id[$key] ? $linked_question_id[$key] : '';
            }
            $insert_data['fvf_sub_field_type'] = 'Linked';
            $insert_data['linked_range_type'] = $linked_range_type[$key] ? $linked_range_type[$key] : '';
            }
        
        
            if($fvf_sub_field_type[$key] == 'SpecialBarcode'){
                $insert_data['special_barcode_module_id'] = $special_barcode_module_id[$key];
                $insert_data['special_barcode_checksheet_id'] = $special_barcode_checksheet_id[$key];
                $insert_data['special_barcode_subform_id'] = $special_barcode_subform_id[$key];
                $insert_data['special_barcode_question_id'] = $special_barcode_question_id[$key];
                $insert_data['special_barcode_parameters'] = $special_barcode_parameters[$key] ? implode(',',$special_barcode_parameters[$key]) : "";
            }

            if($already !='')
            {
                $msg = "Name";
            }else{
                $insert_data['fvf_sub_field_info'] = !empty($question_info[$key]) ? $question_info[$key] : "";
                $insert_data['fvf_sub_field_mask_name'] = !empty($question_mask[$key]) ? $question_mask[$key] : "";
                $insert_data['fvf_sub_field_nc_name'] = !empty($question_nc[$key]) ? $question_nc[$key] : "";
                $insert_data['image_attachment'] = !empty($image_attachment[$key]) && $image_attachment[$key] == '1' ? $image_attachment[$key] : "0";
                $insert_data['image_attachment_mandatory'] = !empty($image_attachment_mandatory[$key]) && $image_attachment_mandatory[$key] == '1' ? $image_attachment_mandatory[$key] : "0";
                $insert_data['is_critical_point_mapping'] = !empty($is_critical_point_mapping[$key]) && $is_critical_point_mapping[$key] == '1' ? $is_critical_point_mapping[$key] : "0";

                $insert_data['fvf_max_question_number'] = !empty($fvf_max_question_number[$key]) ? $fvf_max_question_number[$key] : "";
                

                if($fvf_sub_field_type_edit[$ekey] == 'Linked'){  
                  $insert_data['linked_module_id'] = $linked_module_id[$key] ? $linked_module_id[$key] : '';
                  $insert_data['linked_checksheet_id'] = $linked_checksheet_id[$key] ? $linked_checksheet_id[$key] : ''; 
                  if(is_array($linked_question_id[$key])){
                     $insert_data['linked_question_id'] = $linked_question_id[$key] ? implode(',',$linked_question_id[$key]) : '';
                  }else{
                     $insert_data['linked_question_id'] = $linked_question_id[$key] ? $linked_question_id[$key] : ''; 
                  }
                     $insert_data['linked_range_type'] = $linked_range_type[$key] ? $linked_range_type[$key] : '';
                     $insert_data['fvf_sub_field_type'] = 'Linked';
                 }

                if(!empty($_FILES['question_image']['name'][$key])){
                    $_FILES['fvf_main_field_image'] = array(
                        'name'=>$_FILES['question_image']['name'][$key],
                        'type'=>$_FILES['question_image']['type'][$key],
                        'tmp_name'=>$_FILES['question_image']['tmp_name'][$key],
                        'error'=>$_FILES['question_image']['error'][$key],
                        'size'=>$_FILES['question_image']['size'][$key]
                    );
                    if($_FILES['fvf_main_field_image']['name']){
                        $upload_path = FVF_QUESTION_IMAGE_PATH;
                        $insert_data['fvf_sub_field_image'] = $this->ImageUpload->file_upload($upload_path,'fvf_main_field_image');
                    }
                }
                $insert_data['created_at'] = CURRENT_DATETIME;
                

                $inserted_id = $this->Sitefunction->insertData("form_via_form_sub_fields",$insert_data);
                //print_r($inserted_id); die;
                        
                
                //echo "hii"; print_r($fvf_sub_field_type); echo "__"; echo  $fvf_sub_field_type[$key];  die;
                if($fvf_sub_field_type[$key] == 'Dropdown' || $fvf_sub_field_type[$key] == 'Checkbox' || $fvf_sub_field_type[$key] == 'Radio'){
                    $ans_arr = $fvf_sub_field_options[$key];
                    foreach ($ans_arr as $dkey => $dvalue) {
                        $is_notok_flag_value = $is_notok_flag[$key][$dkey];

                        $enable_color_code_flag_value = $enable_color_code_flag[$key][$dkey];
                        $is_color_flag_value = $is_color_flag[$key][$dkey];
                        
                        $ans_option_value_val = $ans_option_value[$key][$dkey];
                        $is_option_remark_required_value = $is_option_remark_required[$key][$dkey];

                        $insert_option = array(
                            "fvf_sub_field_option_name"=>$dvalue,
                            "fvf_sub_field_type"=>$fvf_sub_field_type[$key],
                            "fvf_sub_field_id"=>$inserted_id,
                            "is_notok_flag"=>$is_notok_flag_value ? 1 : 0,
                            "enable_color_code_flag"=>$enable_color_code_flag_value ? 1 : 0,
                            "is_color_flag"=>$is_color_flag_value ? $is_color_flag_value : '',
                            "fvf_sub_field_option_value"=>$ans_option_value_val ? $ans_option_value_val : null,
                            "is_option_remark_required"=>$is_option_remark_required_value ? 1 : 0,
                            "created_at"=>CURRENT_DATETIME
                        );

                        if(!empty($_FILES['ans_option_image']['name'][$key][$dkey])){
                            $_FILES['fvf_sub_field_option_image'] = array(
                                'name'=>$_FILES['ans_option_image']['name'][$key][$dkey],
                                'type'=>$_FILES['ans_option_image']['type'][$key][$dkey],
                                'tmp_name'=>$_FILES['ans_option_image']['tmp_name'][$key][$dkey],
                                'error'=>$_FILES['ans_option_image']['error'][$key][$dkey],
                                'size'=>$_FILES['ans_option_image']['size'][$key][$dkey]
                            );
                            if($_FILES['fvf_sub_field_option_image']['name']){
                                $upload_path = 'uploads/form_via_form/option_image/';
                                $insert_option['fvf_sub_field_option_image'] = $this->ImageUpload->file_upload($upload_path,'fvf_sub_field_option_image');
                            }
                        }

                        $inserted_option = $this->Sitefunction->insertData("form_via_form_sub_field_options",$insert_option);
                        //print_r($this->db->last_query()); die;
                    }
                }
                
            }
        }

        $this->session->set_flashdata('success', 'Inserted Successfully.');
        redirect($url);
    }
    //@Nilesh created function for remove radion option image
    // 19/04/2023
    public function removesubFormOptionImage(){
        // echo "<pre>";print_r($this->input->post());exit();
        $fvf_sub_field_option_id = $this->input->post('fvf_sub_field_option_id');
        $fvf_sub_field_option_image = $this->input->post('fvf_main_field_option_image');
        if(!$fvf_sub_field_option_id || !$fvf_sub_field_option_image){
            return false;
        }

        $upload_file_option = 'uploads/form_via_form/option_image/'.$fvf_sub_field_option_image;
        if(file_exists($upload_file_option)){
            unlink($upload_file_option);
        }

        $update_im = array("fvf_sub_field_option_image"=>NULL);
        $this->Sitefunction->updateData("form_via_form_sub_field_options","fvf_sub_field_option_id",$fvf_sub_field_option_id,$update_im);
        return 1;
    }


    public function removeDropdownOption()
    {
        $id = $this->input->get("ans_option_id");
        if($id){
            $this->Sitefunction->deleteData("form_via_form_sub_field_options","fvf_sub_field_option_id",$id);
        }
    }

    public function fvfSubInfraStore()
    {
        $fvf_sub_form_id = $this->input->post("fvf_sub_form_id");
        $is_fvf_sub_site = $this->input->post("is_fvf_sub_site");
        $fvf_sub_sites = $this->input->post("fvf_sub_sites");
        $is_fvf_sub_plant = $this->input->post("is_fvf_sub_plant");
        $fvf_sub_plants = $this->input->post("fvf_sub_plants");
        $is_fvf_sub_area = $this->input->post("is_fvf_sub_area");
        $fvf_sub_areas = $this->input->post("fvf_sub_areas");
        
        if(!$fvf_sub_form_id){
            $this->session->set_flashdata('error', 'Please fill all field.');
            redirect($_SERVER['HTTP_REFERER']);die();
        }

        $update_check = array(
            "is_fvf_sub_site"=>$is_fvf_sub_site ? 1 : 0,
            "fvf_sub_sites"=>$fvf_sub_sites ? implode(',', $fvf_sub_sites) : "",
            "is_fvf_sub_plant"=>$is_fvf_sub_plant ? 1 : 0,
            "fvf_sub_plants"=>$fvf_sub_plants ? implode(',', $fvf_sub_plants) : "",
            "is_fvf_sub_area"=>$is_fvf_sub_area ? 1 : 0,
            "fvf_sub_areas"=>$fvf_sub_areas ? implode(',',$fvf_sub_areas) : "",
        );
        
        $updated = $this->Sitefunction->updateData("form_via_form_sub_forms","fvf_sub_form_id",$fvf_sub_form_id,$update_check);
        $this->session->set_flashdata('success', 'Updated Successfully.');
        if(!$updated){
            $this->session->set_flashdata('error', 'Something went wrong.');
        }
        redirect($_SERVER['HTTP_REFERER']);
    }

    /* Form via form excel upload sub form*/
    public function excelUploadSubForm(){
        $fvf_sub_form_id = $this->input->post("fvf_sub_form_id");
        if(!isset($_FILES["question_excel_file"]["name"])) {
            $this->session->set_flashdata('error', 'Please select excel file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $path = $_FILES["question_excel_file"]["tmp_name"];

        $this->load->library("excel");
        $object = PHPExcel_IOFactory::load($path);

        foreach($object->getWorksheetIterator() as $worksheet)
        {
            $highestRow = $worksheet->getHighestRow();
            $highestColumn = $worksheet->getHighestColumn();

            for($row=2; $row<=$highestRow; $row++)
            {
                $question_name = $worksheet->getCellByColumnAndRow(0, $row)->getValue();

                if(!$question_name){
                    continue;
                }
                
                $array_arg = array("fvf_sub_field_name"=>$question_name,"fvf_sub_form_id"=>$fvf_sub_form_id);
                $checkalready = $this->Sitefunction->fetchData("form_via_form_sub_fields",$array_arg);

                if(!$checkalready){
                    $insert_question = array(
                        "fvf_sub_form_id"=>$fvf_sub_form_id,
                        "fvf_sub_field_name"=>$question_name,
                        "fvf_sub_field_type"=>"Textbox",
                        "created_at"=>CURRENT_DATETIME
                    );
                    $questionID = $this->Sitefunction->insertData("form_via_form_sub_fields",$insert_question);
                }

            }
        }

        $this->session->set_flashdata('success', 'Excel Imported Successfully');
        redirect($_SERVER['HTTP_REFERER']);
    }
    /* end*/

    public function getChecksheetSubforms()
    {
        $checksheet_id = $this->input->get("checksheet_id");
        if(!$checksheet_id){
            return;
        }
        $subforms = $this->Sitefunction->fetchData("form_via_form_sub_forms",array("fvf_main_form_id"=>$checksheet_id,"deleted_at"=>"0000-00-00 00:00:00","fvf_sub_form_status"=>0),"fvf_sub_form_id,fvf_sub_form_name");
        echo json_encode($subforms);
    }

    public function getSubformQuestions()
    {
        $subform_id = $this->input->get("subform_id");
        if(!$subform_id){
            return;
        }
        $subform_questions = $this->Sitefunction->fetchData("form_via_form_sub_fields",array("fvf_sub_form_id"=>$subform_id,"deleted_at"=>"0000-00-00 00:00:00","fvf_sub_field_status"=>0),"fvf_sub_field_id,fvf_sub_field_name");
        echo json_encode($subform_questions);
    }

    public function allowMultipleAuditStore()
    {
        $is_allow_multiple_audit = $this->input->post('is_allow_multiple_audit');
        $fvf_sub_form_id = $this->input->post('fvf_sub_form_id');
        if(!$fvf_sub_form_id){
            redirect($_SERVER['HTTP_REFERER']);
        }
        $update = array("is_allow_multiple_audit"=>$is_allow_multiple_audit ? 1 : 0);
        $this->Sitefunction->updateData("form_via_form_sub_forms","fvf_sub_form_id",$fvf_sub_form_id,$update);
        redirect($_SERVER['HTTP_REFERER']);
    } 


    //nc function_added


    public function ncformStore(){
        $fvf_sub_form_id = $this->input->post("fvf_sub_form_id");
        $nc_form_id = $this->input->post("nc_form_id");
        if($fvf_sub_form_id){
            $updateArray = array("nc_form_id"=>$nc_form_id ?? NULL);
            $this->Sitefunction->updateData("form_via_form_sub_forms","fvf_sub_form_id",$fvf_sub_form_id,$updateArray);
        }
        redirect($_SERVER['HTTP_REFERER']);
    }

    //nc function_added

   
     public function getChecksheetQuestions(){
        $checksheet_id = $this->input->get("checksheet_id");
        if(!$checksheet_id){
            return;
        }
        $fetch_subforms_details = $this->Sitefunction->fetchData("form_via_form_sub_forms",array("fvf_main_form_id"=>$checksheet_id,"deleted_at"=>"0000-00-00 00:00:00"),"fvf_sub_form_id,fvf_sub_form_name"); 
        
        $subform_detail = array();
        
        foreach ($fetch_subforms_details as $subform) {
           $fvf_sub_form_id = $subform->fvf_sub_form_id;
           $detail = $this->Sitefunction->fetchData("form_via_form_sub_fields",array("fvf_sub_form_id"=>$fvf_sub_form_id,"deleted_at"=>"0000-00-00 00:00:00","fvf_sub_field_status"=>0),"fvf_sub_field_id,fvf_sub_field_name"); 
           if(!empty($detail)){
              $subform_detail[] = $detail;
           }
          
        }
        echo json_encode($subform_detail);
    }

}


?>