<?php
class ResourceAuditWebController extends CI_Controller
{
	public function __construct(){
        parent::__construct();
        $this->load->model('AuditDashModel');
        $this->load->model('FormViaFormMainModel');
        $this->load->model('FormViaFormSubModel');

        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }

        $this->user_id = $this->session->userdata("is_user_logged_in") ['USER_ID'];
        $this->module_id = $this->session->userdata("is_user_logged_in") ['module_id'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);

    }
    public function resourceAudit($location_id){
    	$question_id = $this->input->get("question_id");
        $formdate = date('Y-m-d');
        if($location_id){
            $this->data['location'] = $this->Sitefunction->getIdWiseData("locations","location_id",$location_id);
            // $this->data['datalist'] = $this->db->query("SELECT * FROM plc_calculation WHERE resource_id = ".$location_id." AND DATE(start_time) BETWEEN '2022-09-01' AND '2022-09-12'")->result();
            $this->data['datalist'] = $this->SitefunctionIot->get_data_by_id("plc_calculation","resource_id",$location_id,"*",array("DATE(start_time)"=>$formdate),'start_time','desc');
            $this->data['location_id'] = $location_id;
        }
        if($question_id){
        	$this->data['edit_data'] = $this->Sitefunction->getIdWiseData("tbl_resource_form_audit","id",$question_id);
        }
        $this->load->view('audit/resource_audit/resource_mainform_audit',$this->data);
    }
    public function filterResourceAudit(){
        $location_id = $this->input->get("location_id");
        $formdate = $this->input->get("fromdate");
        if($formdate){
            $formdate = date('Y-m-d',strtotime($formdate));
        }else{
            $formdate = date('Y-m-d');
        }
        if($location_id){
            $this->data['location'] = $this->Sitefunction->getIdWiseData("locations","location_id",$location_id);
            // $this->data['datalist'] = $this->db->query("SELECT * FROM plc_calculation WHERE resource_id = ".$location_id." AND DATE(start_time) BETWEEN '2022-09-01' AND '2022-09-12'")->result();
            $this->data['datalist'] = $this->SitefunctionIot->get_data_by_id("plc_calculation","resource_id",$location_id,"*",array("DATE(start_time)"=>$formdate),'start_time','desc');
            
            // echo "<pre>";print_r($this->data['datalist']);exit();
        }
        $this->load->view('audit/resource_audit/resource_mainform_audit_filter',$this->data);
    }
    public function store_audit(){
    	$location_id = $this->input->post('location_id');
    	$job_number = $this->input->post('job_number');
    	$material_code = $this->input->post('material_code');
    	$batch_id = $this->input->post('batch_id');
    	$die_set_point = $this->input->post('die_set_point');
    	$max_dia_limit = $this->input->post('max_dia_limit');
    	$min_dia_limit = $this->input->post('min_dia_limit');
    	$operator_name = $this->input->post('operator_name');
    	$remark = $this->input->post('remark');
    	$id = $this->input->post('id');
    	$url = "admin/web/resource/audit/fields/".$location_id;
    	if($location_id && $job_number){
    		$dataArray =  array(
                "location_id"=>$location_id,
                "job_number" => $job_number,
                "material_code" => $material_code ?? '',
                "batch_id" => $batch_id ?? '',
                "die_set_point" => $die_set_point ?? 0,
                "max_dia_limit" => $max_dia_limit ?? 0,
                "min_dia_limit" => $min_dia_limit ?? 0,
                "operator_name" => $operator_name ?? '',
                "remark" => $remark ?? '',
                "updated_at"=>CURRENT_DATETIME
            );
    		if(!empty($id) && $id > 0){
                $this->Sitefunction->updateData("tbl_resource_form_audit","id",$id,$dataArray);
                $this->session->set_flashdata("success","Updated Successfully");
            }else{
                $dataArray['created_at'] = CURRENT_DATETIME;
                $this->Sitefunction->insertData("tbl_resource_form_audit",$dataArray);
                $this->session->set_flashdata("success","Inserted Successfully");
            }
    	}else{
    		$this->session->set_flashdata('error','field must be required!');
    	}
    	redirect($url,'refresh');
    }
    public function delete_audit(){
    	$id = $this->input->get('id');
    	if($id !=''){
            $this->Sitefunction->deleteData("tbl_resource_form_audit","id",$id);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
    public function updateRecord(){
        $job_number = $this->input->get('job_number');
        $material_code = $this->input->get('material_code');
        $batch_id = $this->input->get('batch_id');
        $die_set_point = $this->input->get('die_set_point');
        $max_dia_limit = $this->input->get('max_dia_limit');
        $min_dia_limit = $this->input->get('min_dia_limit');
        $operator_name = $this->input->get('operator_name');
        $remark = $this->input->get('remark');
        $tag_id = $this->input->get('tag_id');
        $resource_id = $this->input->get('resource_id');
        $id = $this->input->get('id');
        $seq_id = $this->input->get('seq_id');
        $response = array();
        if($batch_id && $seq_id){
            $dataArray =  array(
                // "job_number" => $job_number,
                // "material_code" => $material_code ?? '',
                "batch_id" => $batch_id ?? '',
                // "die_set_point" => $die_set_point ?? 0,
                // "max_dia_limit" => $max_dia_limit ?? 0,
                // "min_dia_limit" => $min_dia_limit ?? 0,
                // "operator_name" => $operator_name ?? '',
                // "remark" => $remark ?? ''
            );
            if(!empty($seq_id) && $seq_id > 0){
                $this->SitefunctionIot->updateData("plc_calculation","seq_id",$seq_id,$dataArray,array("resource_id"=>$resource_id,"tag_id"=>$tag_id));
                $response['message'] = "Data Updated Successfully.";
                $response['status'] = "success";
            }
        }else{
            $response['message'] = "Batch Id must be required!";
            $response['status'] = "error";
        }
        echo json_encode($response);exit();
    }
}