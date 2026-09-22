<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class ImageMigrationController extends CI_Controller {
    
    public function __construct(){
    	parent::__construct();
    }
    
    public function _migrateAnswerImage21(){
    	
    	//SELECT `fvf_main_ans_id` as `answer_id`, `answer`, `answer_image`, `created_at`, "1"as `type` FROM `form_via_form_main_audit_answers` WHERE (`answer_image` != '' OR `fvf_main_field_type` = 'MultipleImage') AND `deleted_at` = '0000-00-00 00:00:00' AND `imgup_flag` = 0 ORDER BY `created_at` ASC LIMIT 1

		$this->db->select('fvf_main_ans_id as answer_id,answer,answer_image,created_at,"3"as type');
		$this->db->from('form_via_form_main_audit_answers_2021');
		$this->db->where("(answer_image !='' OR (fvf_main_field_type = 'MultipleImage' AND answer !=''))");
		$this->db->where("deleted_at","0000-00-00 00:00:00");
		$this->db->where("imgup_flag",0);
		$this->db->order_by("created_at","asc");
		$this->db->limit(1);
		$query1 = $this->db->get();
		$audits = $query1->num_rows() > 0 ? $query1->result() : array();

		if(empty($audits)){
			echo "No Record Found";
			return false;
		}
				
		foreach($audits as $ans_data):
			$createdDate = date('Y/m', strtotime($ans_data->created_at));
			$images_name = $ans_data->answer_image ? $ans_data->answer_image : $ans_data->answer;
			$images_ar = is_array($images_name) ? array_filter(explode(',',$images_name)) : [];
			if(empty($images_ar))continue;
			foreach($images_ar as $img):
				$oldImagePath = ANSWER_IMAGE_PATH.$img;
				if(file_exists($oldImagePath)):
					$newDirectory = ANSWER_IMAGE_PATH.$createdDate. '/';
					if (!is_dir($newDirectory)) {
		                mkdir($newDirectory, DIR_WRITE_MODE, true);
		                $this->createIndexHtmlDirectory($createdDate);
		            }
		            $newImagePath = $newDirectory . $img;
		            // Move the image file to the new directory
				    copy($oldImagePath, $newImagePath);
				    //rename($oldImagePath, $newImagePath);
				endif;
			endforeach;

			//Update flag
			$data_up = array("imgup_flag"=>1);
			$this->db->where("fvf_main_ans_id", $ans_data->answer_id);
        	$this->db->update('form_via_form_main_audit_answers_2021', $data_up);

		endforeach;

		echo "File transfer completed successfully";die();
    }
    public function _migrateAnswerImage(){
    	
    	//SELECT `fvf_main_ans_id` as `answer_id`, `answer`, `answer_image`, `created_at`, "1"as `type` FROM `form_via_form_main_audit_answers` WHERE (`answer_image` != '' OR `fvf_main_field_type` = 'MultipleImage') AND `deleted_at` = '0000-00-00 00:00:00' AND `imgup_flag` = 0 ORDER BY `created_at` ASC LIMIT 1

		$this->db->select('fvf_main_ans_id as answer_id,answer,answer_image,created_at,"1"as type');
		$this->db->from('form_via_form_main_audit_answers');
		$this->db->where("(answer_image !='' OR (fvf_main_field_type = 'MultipleImage' AND answer !=''))");
		$this->db->where("deleted_at","0000-00-00 00:00:00");
		$this->db->where("imgup_flag",0);
		$this->db->order_by("created_at","asc");
		$this->db->limit(1);
		$query1 = $this->db->get();
		$audits = $query1->num_rows() > 0 ? $query1->result() : array();
		
		if(empty($audits)){
			return false;
		}
		
		foreach($audits as $ans_data):
			$createdDate = date('Y/m', strtotime($ans_data->created_at));
			$images_name = $ans_data->answer_image ? $ans_data->answer_image : $ans_data->answer;
			$images_ar = is_string($images_name) ? array_filter(explode(',',$images_name)) : [];
			if(empty($images_ar))continue;
			foreach($images_ar as $img):
				$oldImagePath = ANSWER_IMAGE_PATH.$img;
				if(file_exists($oldImagePath)):
					$newDirectory = ANSWER_IMAGE_PATH.$createdDate. '/';
					if (!is_dir($newDirectory)) {
		                mkdir($newDirectory, DIR_WRITE_MODE, true);
		                $this->createIndexHtmlDirectory($createdDate);
		            }
		            $newImagePath = $newDirectory . $img;
		            // Move the image file to the new directory
				    copy($oldImagePath, $newImagePath);
				    //rename($oldImagePath, $newImagePath);
				endif;
			endforeach;

			//Update flag
			$data_up = array("imgup_flag"=>1);
			$this->db->where("fvf_main_ans_id", $ans_data->answer_id);
        	$this->db->update('form_via_form_main_audit_answers', $data_up);

			$auditIdQueue = $this->Sitefunction->getAuditId($ans_data->answer_id);
            if($auditIdQueue)
            {
                //@mitesh@16122025#ProcessQueueForFvfCombined
                $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/controllers/admin/form_via_form/ImageMigrationController.php > _migrateAnswerImage');
                //end@mitesh@16122025#ProcessQueueForFvfCombined
            }

		endforeach;

		echo "File transfer completed successfully-".$audits[0]->answer_id;die();
    }
    public function _migrateAnswerImageSub(){
    	
    	//SELECT `fvf_main_ans_id` as `answer_id`, `answer`, `answer_image`, `created_at`, "1"as `type` FROM `form_via_form_main_audit_answers` WHERE (`answer_image` != '' OR `fvf_main_field_type` = 'MultipleImage') AND `deleted_at` = '0000-00-00 00:00:00' AND `imgup_flag` = 0 ORDER BY `created_at` ASC LIMIT 1

		$this->db->select('fvf_sub_ans_id as answer_id,answer,answer_image,created_at,"2"as type');
		$this->db->from('form_via_form_sub_audit_answers');
		$this->db->where("deleted_at","0000-00-00 00:00:00");
		$this->db->where("(answer_image !='' OR (fvf_sub_field_type = 'MultipleImage' AND answer !=''))");
		$this->db->where("imgup_flag",0);
		$this->db->order_by("created_at","asc");
		$this->db->limit(1);
		$query2 = $this->db->get();
		$audits = $query2->num_rows() > 0 ? $query2->result() : array();
		
		if(empty($audits)){
			echo "No record found";
			return false;
		}
				
		foreach($audits as $ans_data):
			$createdDate = date('Y/m', strtotime($ans_data->created_at));
			$images_name = $ans_data->answer_image ? $ans_data->answer_image : $ans_data->answer;
			$images_ar = is_string($images_name) ? array_filter(explode(',',$images_name)) : [];
			if(empty($images_ar))continue;
			foreach($images_ar as $img):
				$oldImagePath = ANSWER_IMAGE_PATH.$img;
				if(file_exists($oldImagePath)):
					$newDirectory = ANSWER_IMAGE_PATH.$createdDate. '/';
					if (!is_dir($newDirectory)) {
		                mkdir($newDirectory, DIR_WRITE_MODE, true);
		                $this->createIndexHtmlDirectory($createdDate);
		            }
		            $newImagePath = $newDirectory . $img;
		            // Move the image file to the new directory
				    copy($oldImagePath, $newImagePath);
				    //rename($oldImagePath, $newImagePath);
				endif;
			endforeach;

			//Update flag
			$data_up = array("imgup_flag"=>1);
			$this->db->where("fvf_sub_ans_id", $ans_data->answer_id);
        	$this->db->update('form_via_form_sub_audit_answers', $data_up);

		endforeach;

		echo "File transfer completed successfully";die();
    }
    public function _migrateHideQuestionImage(){

    	$this->db->select('fvf_main_op_quest_audit_id,fvf_main_op_quest_answer,answer_type,created_at');
		$this->db->from('form_via_form_main_opt_quest_audits');
		$this->db->where("answer_type","Image");
		$this->db->where("fvf_main_op_quest_answer !=",'');
		$this->db->where("imgup_flag",0);
		$this->db->where("deleted_at","0000-00-00 00:00:00");
		$this->db->order_by("created_at","asc");
		$this->db->limit(1);
		$query1 = $this->db->get();
		$hide_audits = $query1->num_rows() > 0 ? $query1->result() : array();

		if(empty($hide_audits)){
			return false;
		}
		
		foreach($hide_audits as $ans_data):
			$createdDate = date('Y/m', strtotime($ans_data->created_at));
			$images_name = $ans_data->fvf_main_op_quest_answer;
			$images_ar = is_string($images_name) ? array_filter(explode(',',$images_name)) : [];
			if(empty($images_ar))continue;
			foreach($images_ar as $img):
				$oldImagePath = ANSWER_IMAGE_PATH.$img;
				if(file_exists($oldImagePath)):
					$newDirectory = ANSWER_IMAGE_PATH.$createdDate. '/';
					if (!is_dir($newDirectory)) {
		                mkdir($newDirectory, DIR_WRITE_MODE, true);
		                $this->createIndexHtmlDirectory($createdDate);
		            }
		            $newImagePath = $newDirectory . $img;
		            // Move the image file to the new directory
				    copy($oldImagePath, $newImagePath);
				    //rename($oldImagePath, $newImagePath);
				endif;
			endforeach;
			
			//Update flag
			$data_up = array("imgup_flag"=>1);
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