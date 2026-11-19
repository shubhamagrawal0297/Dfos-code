<?php  
	/**
	 * 
	 */
	class CronJobsController extends CI_Controller
	{
		
		function __construct()
		{
			// code...
			parent::__construct();
			$this->load->model('CompanyModel');
			$this->load->model('LogModal');
		}
		public function jobList(){
			$this->UrlAccessModel->allowAccessForSuperAdmin([1]);//@mitesh@07082025
			$job_id = $this->input->get("job_id");
	        if(!empty($job_id) && $job_id > 0){
	            $this->data['edit_data'] = $this->Sitefunction->getIdWiseData("tbl_cron_job_list","job_id",$job_id);
	        }
	        $this->data['jobList'] = $this->Sitefunction->getIdWiseDataAllData("tbl_cron_job_list","deleted_at","0000-00-00 00:00:00");
	        $this->load->view('company/job/cron_job_list',$this->data);
		}
		public function addJobsType(){
	        $url = $_SERVER['HTTP_REFERER'];
	        $cron_job_url = $this->input->post('cron_job_url');
	        $remark = $this->input->post('remark');
	        $company_id = $this->input->post('company_id');
	        $job_id = $this->input->post('job_id');
	        if(!empty($cron_job_url)){
	            $dataArray =  array(
	                "company_id" => $company_id ?? 0,
	                "cron_job_url"=>$cron_job_url,
	                "remark" => $remark,
	                "updated_at"=>CURRENT_DATETIME
	            );
	            if(!empty($job_id) && $job_id > 0){
	                $this->Sitefunction->updateData("tbl_cron_job_list","job_id",$job_id,$dataArray);
	                $this->session->set_flashdata("success","Updated Successfully");
	                $url = "admin/company/cron/job/list";
	            }else{
	                $dataArray['created_at'] = CURRENT_DATETIME;
	                $this->Sitefunction->insertData("tbl_cron_job_list",$dataArray);
	                $this->session->set_flashdata("success","Inserted Successfully");
	            }
	        }else{
	            $this->session->set_flashdata("error","fields must be required!");
	        }
	        redirect($url,'refresh');
	    }
	    public function jobLog(){
			$this->UrlAccessModel->allowAccessForSuperAdmin([1]);//@mitesh@07082025
	    	// $this->data['jobList'] = $this->Sitefunction->getIdWiseDataAllData("tbl_cron_job_logs","deleted_at","0000-00-00 00:00:00");
	    	// $this->data['jobList'] = $this->SitefunctionIot->get_data_by_id("tbl_cron_job_logs","deleted_at","0000-00-00 00:00:00","",array(),"created_at","DESC");
	    	$this->data['company_list'] = $this->CompanyModel->getCompanyList("companies");
	    	// echo "<pre>";print_r($this->data['company_list']);exit();
	    	$this->load->view('company/job/cron_job_log_list',$this->data);
	    }
	    public function mailList(){
			$this->UrlAccessModel->allowAccessForSuperAdmin([1]);//@mitesh@07082025
	    	$this->data['company_list'] = $this->CompanyModel->getCompanyList("companies");
	    	$this->load->view('company/job/mail_log_list',$this->data);
	    }
	    public function getLists(){
	        $data = $row = array();
	        
	        // Fetch member's records
	        $_GET['type'] = 'job';

	        // echo "<pre>";print_r($_GET);exit();
	        $memData = $this->LogModal->getRows($_GET);
	        // echo $this->db->last_query();exit();
	        $i = $_GET['start'];
	        foreach($memData as $member){
	            $i++;
	            $company_data = $this->Sitefunction->getIdWiseData("companies","company_id",$member->company_id);
	            $company_name = $member->company_id.' - '.$company_data->company_name;
	            $job_data = $this->Sitefunction->getIdWiseData("tbl_cron_job_list","job_id",$member->job_id);
	            $remark = $job_data->remark ?? '';
	            $created_at = date( 'jS M Y', strtotime($member->created_at));
	            $data[] = array($i, $member->id, $member->job_id, $company_name,$remark,$member->created_at);
	        }
	        
	        $output = array(
	            "draw" => $_GET['draw'],
	            "recordsTotal" => $this->LogModal->countAll('job'),
	            "recordsFiltered" => $this->LogModal->countFiltered($_GET),
	            "data" => $data,
	        );
	        
	        // Output to JSON format
	        $this->output
	            ->set_content_type('application/json')
	            ->set_output(json_encode($output));
	    }
	    public function getEmailLists(){
	    	$data = $row = array();
	        
	        // Fetch member's records
	        $_GET['type'] = 'mail';
	        $memData = $this->LogModal->getRows($_GET);
	        
	        $i = $_GET['start'];
	        foreach($memData as $member){
	            $i++;
	            $company_data = $this->Sitefunction->getIdWiseData("companies","company_id",$member->company_id);
	            $company_name = $member->company_id.' - '.$company_data->company_name;
	            $created_at = date( 'jS M Y', strtotime($member->created_at));
	            $status = ($member->success_flag == 1)?'Success':'Failed';
	            $users = $this->Sitefunction->getIdWiseData("users","email",$member->email_id);
	            $user_role = "";
	            if($users->user_role){
	            	$userrole = $this->Sitefunction->getIdWiseData("user_role","role_id",$users->user_role);
	            	$user_role = $userrole->role_name ?? '';
	            }
	            $data[] = array($i, $member->id, $member->email_id, $user_role, $company_name,$member->module_id,$member->type,$status,$member->created_at);
	        }
	        $output = array(
	            "draw" => $_GET['draw'],
	            "recordsTotal" => $this->LogModal->countAll('mail'),
	            "recordsFiltered" => $this->LogModal->countFiltered($_GET),
	            "data" => $data,
	        );
	        
	        // Output to JSON format
	        $this->output
	            ->set_content_type('application/json')
	            ->set_output(json_encode($output));
	    }
	}
?>