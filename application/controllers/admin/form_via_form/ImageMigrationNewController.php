<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class ImageMigrationNewController extends CI_Controller {
    
    public function __construct(){
    	parent::__construct();
    }
    
    public function transferMainAuditImages(){
		$this->db->select('fn.fvf_main_ans_id as answer_id,fn.answer,fn.answer_image,fn.created_at,fn.imgup_flag,(SELECT company_id FROM form_via_form_main_forms WHERE fvf_main_form_id = fn.fvf_main_form_id) AS company_id');
		$this->db->from('form_via_form_main_audit_answers AS fn');
		$this->db->where("(fn.answer_image !='' OR (fn.fvf_main_field_type = 'MultipleImage' AND fn.answer !=''))");
		$this->db->where("fn.deleted_at","0000-00-00 00:00:00");
		$this->db->where("fn.imgup_flag != ",2);
		$this->db->order_by("fn.fvf_main_ans_id","DESC");
		$this->db->limit(1);
		$query1 = $this->db->get();
		$audits = $query1->num_rows() > 0 ? $query1->result() : array();

		// echo "<pre>";print_r($audits);exit();
		if(empty($audits)){
			echo "No Record Found";
			return false;
		}
				
		foreach($audits as $ans_data):
			$createdDate = date('Y/m', strtotime($ans_data->created_at));
			$images_name = $ans_data->answer_image ? $ans_data->answer_image : $ans_data->answer;
			$images_ar = is_string($images_name) ? array_filter(explode(',',$images_name)) : [];
			// echo "<pre>";print_r($images_ar);exit();
			$imagesPath = "";
			if(empty($images_ar))continue;
			foreach($images_ar as $img):
				$oldImagePath = ANSWER_IMAGE_PATH.$createdDate. '/'.$img;
				if(file_exists($oldImagePath)):
					$newDirectory = 'uploads/'.$ans_data->company_id.'/form_via_form/answer_images/'.$createdDate.'/';
					
					// $newDirectory = ANSWER_IMAGE_PATH.$createdDate. '/';
					if (!is_dir($newDirectory)) {
		                mkdir($newDirectory, DIR_WRITE_MODE, true);
		                $this->createIndexHtmlDirectory($newDirectory);
		            }
		            $newImagePath = $newDirectory . $img;
		            if($imagesPath == ""){
		            	$imagesPath = $newImagePath;
		            }else{
		            	$imagesPath .= ','.$newImagePath;
		            }
		            // Move the image file to the new directory
				    copy($oldImagePath, $newImagePath);
				    //rename($oldImagePath, $newImagePath);
				endif;
			endforeach;

			//Update flag
			$data_up = array("imgup_flag"=>2);
			if($imagesPath != ''){
				$data_up["answer_image"] = $imagesPath; 
			}
			$this->db->where("fvf_main_ans_id", $ans_data->answer_id);
        	$this->db->update('form_via_form_main_audit_answers', $data_up);

			$auditIdQueue = $this->Sitefunction->getAuditId($ans_data->answer_id);
            if($auditIdQueue)
            {
                //@mitesh@16122025#ProcessQueueForFvfCombined
                $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/controllers/admin/form_via_form/ImageMigrationNewController.php > transferMainAuditImages');
                //end@mitesh@16122025#ProcessQueueForFvfCombined
            }
		endforeach;

		echo "File transfer completed successfully";die();
    }
    public function transferSubAuditImages(){
    	$this->db->select('sa.fvf_sub_ans_id as answer_id,sa.answer,sa.answer_image,sa.created_at,sf.company_id,sa.imgup_flag');
		$this->db->from('form_via_form_sub_audit_answers AS sa');
		$this->db->join("form_via_form_sub_forms AS sf","sf.fvf_sub_form_id = sa.fvf_sub_form_id");
		$this->db->where("sa.deleted_at","0000-00-00 00:00:00");
		$this->db->where("(sa.answer_image !='' OR (sa.fvf_sub_field_type = 'MultipleImage' AND sa.answer !=''))");
		$this->db->where("sa.imgup_flag != ",2);
		$this->db->order_by("sa.fvf_sub_ans_id","asc");
		$this->db->limit(1);
		$query2 = $this->db->get();
		$audits = $query2->num_rows() > 0 ? $query2->result() : array();
		
		// echo $this->db->last_query();
		// echo "<pre>";print_r($audits);exit();

		if(empty($audits)){
			echo "No record found";
			return false;
		} 
		foreach($audits as $ans_data):
			$createdDate = date('Y/m', strtotime($ans_data->created_at));
			$images_name = $ans_data->answer_image ? $ans_data->answer_image : $ans_data->answer;
			$images_ar = is_string($images_name) ? array_filter(explode(',',$images_name)) : [];
			if(empty($images_ar))continue;
			$imagesPath = "";
			foreach($images_ar as $img):
				$oldImagePath = ANSWER_IMAGE_PATH.$createdDate. '/'.$img;
				if(file_exists($oldImagePath)):
					$newDirectory = 'uploads/'.$ans_data->company_id.'/form_via_form/answer_images/'.$createdDate.'/';
					// echo $newDirectory;exit();
					if (!is_dir($newDirectory)) {
		                mkdir($newDirectory, DIR_WRITE_MODE, true);
		                $this->createIndexHtmlDirectory($createdDate);
		            }
		            $newImagePath = $newDirectory . $img;
		            if($imagesPath == ""){
		            	$imagesPath = $newImagePath;
		            }else{
		            	$imagesPath .= ",".$newImagePath;
		            }
		            // Move the image file to the new directory
				    copy($oldImagePath, $newImagePath);
				    //rename($oldImagePath, $newImagePath);
				endif;
			endforeach;

			//Update flag
			$data_up = array("imgup_flag"=>2);
			if($imagesPath != ''){
				$data_up["answer_image"] = $imagesPath;
			}
			$this->db->where("fvf_sub_ans_id", $ans_data->answer_id);
        	$this->db->update('form_via_form_sub_audit_answers', $data_up);

		endforeach;

		echo "File transfer completed successfully";die();

    }
    public function transferHideQuestionImage(){

    	$this->db->select('opt.fvf_main_op_quest_audit_id,opt.fvf_main_op_quest_answer,opt.answer_type,opt.created_at,(SELECT company_id FROM users WHERE user_id = opt.user_id LIMIT 1) AS company_id');
		$this->db->from('form_via_form_main_opt_quest_audits AS opt');
		$this->db->where("opt.answer_type","Image");
		$this->db->where("opt.fvf_main_op_quest_answer !=",'');
		$this->db->where("opt.imgup_flag != ",2);
		$this->db->where("opt.deleted_at","0000-00-00 00:00:00");
		$this->db->order_by("opt.fvf_main_op_quest_audit_id","asc");
		$this->db->limit(1);
		$query1 = $this->db->get();
		$hide_audits = $query1->num_rows() > 0 ? $query1->result() : array();

		// echo $this->db->last_query();
		// echo "<pre>";print_r($hide_audits);exit();

		if(empty($hide_audits)){
			return false;
		}
		
		foreach($hide_audits as $ans_data):
			$createdDate = date('Y/m', strtotime($ans_data->created_at));
			$images_name = $ans_data->fvf_main_op_quest_answer;
			$images_ar = is_string($images_name) ? array_filter(explode(',',$images_name)) : [];
			if(empty($images_ar))continue;
			$imagesPath = "";
			foreach($images_ar as $img):
				$oldImagePath = ANSWER_IMAGE_PATH.$createdDate. '/'.$img;
				if(file_exists($oldImagePath)):
					$newDirectory = 'uploads/'.$ans_data->company_id.'/form_via_form/answer_images/'.$createdDate.'/';
					if (!is_dir($newDirectory)) {
		                mkdir($newDirectory, DIR_WRITE_MODE, true);
		                $this->createIndexHtmlDirectory($createdDate);
		            }
		            $newImagePath = $newDirectory . $img;
		            if($imagesPath == ""){
		            	$imagesPath = $newImagePath;
		            }else{
		            	$imagesPath = ','.$newImagePath;
		            }
		            // Move the image file to the new directory
				    copy($oldImagePath, $newImagePath);
				    //rename($oldImagePath, $newImagePath);
				endif;
			endforeach;
			
			//Update flag
			$data_up = array("imgup_flag"=>2);
			if($imagesPath != ""){
				$data_up["fvf_main_op_quest_answer"] = $imagesPath;
			}
			$this->db->where("fvf_main_op_quest_audit_id", $ans_data->fvf_main_op_quest_audit_id);
        	$this->db->update('form_via_form_main_opt_quest_audits', $data_up);
        	
		endforeach;

		echo "Hide-File transfer completed successfully";die();
    }
    
    function createIndexHtmlDirectory($yearDatePath){
    	$directories = explode('/', $yearDatePath);
    	$fixpath = ANSWER_IMAGE_PATH;
		foreach ($directories as $directory) {
			$fixpath .= $directory.'/';
		    $indexPath = $fixpath.'index.html';
		    if (!file_exists($indexPath)) {
		        $indexContent = '<!DOCTYPE html><html><head><title>403 Forbidden</title></head><body><p>Directory access is forbidden.</p></body></html>';
		        file_put_contents($indexPath, $indexContent);
		    }
		}
    }
}

?>