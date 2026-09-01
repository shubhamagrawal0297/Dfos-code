<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * 
 */
class OPDDashboardController extends CI_Controller
{
	
	function __construct()
	{
		parent::__construct();
        $this->load->model('Sitefunction');
        $this->load->model('User');
        $this->load->model('OPDModel');
        $this->load->model('ModuleModel');
        $this->load->model('DigitalTwinModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
            redirect("login",'refresh');
            die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in") ['USER_ID'];
        $this->module_id = $this->session->userdata("is_user_logged_in") ['module_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in") ['USER_ROLE'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
        $this->company_id = $this->session->userdata('company_data') ['company_id'];
	}
	public function dashboard(){
		// echo "<pre>";print_r($this->input->get());exit;
		$month = $this->input->get("month");
		$year = $this->input->get("year");
		if(!empty($month) && !empty($year)){
		}else{
			$month = date('m');
			$year = date('Y');
		}
		$module_id = $this->input->get("module_id");
		$array_arg = array("company_id"=>$this->company_id,"month"=>$month,"year"=>$year);
		$this->data['num_visit'] = $this->OPDModel->getNumOfVisit($array_arg);

		// echo $this->db->last_query();exit;
		$this->data['total_serious_case'] = $this->OPDModel->getNumOfPatient($array_arg);
		$this->data['symptoms_data'] = $this->OPDModel->getSymptomsVisit($array_arg);
		$this->data['patient_visit'] = $this->OPDModel->getPatientVisit($array_arg);
		$this->data['department_visit'] = $this->OPDModel->getDepartmentVisit($array_arg);
		// echo "<pre>";print_r($this->data['department_visit']);exit;
		$this->data['month'] = $month;
        $this->data['year'] = $year;
		$yms_array = array();
        $now = date('Y-m');
        for($x = 11; $x >= 1; $x--) {
            $ym = date('F Y', strtotime($now . " -$x month"));
            $year = date('Y', strtotime($now . " -$x month"));
            $month = date('m', strtotime($now . " -$x month"));
            $yms_array[] = array('year_month'=>$ym,'year_name'=>$year,'month_name'=>$month);
        }
        $current_data = array('year_month'=>date('F Y'),'year_name'=>date('Y'),'month_name'=>date('m'));
        $yms_array[] = $current_data;
        foreach ($yms_array as $key => $row) {
            $where_array = array("company_id"=>$this->company_id,"month"=>$row['month_name'],"year"=>$row['year_name']);
            $yms_array[$key]['total_visit'] = $this->OPDModel->getMonthVisit($where_array);
        }
		// echo "<pre>";print_r($yms_array);exit();

        $this->data['month_visit'] = $yms_array;
        $this->data['module_id'] = $module_id;

		$this->load->view('opd/opd_dashboard',$this->data);
	}
	public function opdSetting(){
		$employee_id = $this->input->get("employee_id");
		$medicine_id = $this->input->get("medicine_id");
		$doctor_id = $this->input->get("doctor_id");
		$tag_id = $this->input->get("tag_id");
		$this->data['module_id'] = $this->module_id;
		if(!empty($employee_id) && $employee_id > 0){
			$this->data['emp_edit'] = $this->Sitefunction->getIdWiseData("opd_employee","emp_id",$employee_id);
			$this->data['active_tab'] = 'employee';
		}
		if(!empty($medicine_id) && $medicine_id > 0){
			$this->data['medicines_edit'] = $this->Sitefunction->getIdWiseData("opd_medicines","medicine_id",$medicine_id);
			$this->data['active_tab'] = 'medicine';
		}
		if(!empty($doctor_id) && $doctor_id > 0){
			$this->data['doctor_edit'] = $this->Sitefunction->getIdWiseData("opd_doctor","doctor_id",$doctor_id);
			$this->data['active_tab'] = 'doctor';
		}
		if(!empty($tag_id) && $tag_id > 0){
			$this->data['tag_edit'] = $this->Sitefunction->getIdWiseData("opd_tags","tag_id",$tag_id);
			$this->data['active_tab'] = 'tag';
		}
		$array_arg = array("company_id"=>$this->company_id);
        $resource_list = $this->DigitalTwinModel->digitaltwinResourcesNotAssigned($array_arg);
        // echo $this->db->last_query();exit();
        // echo "<pre>"; print_r($resource_list); exit();
        $this->data['resource_list'] = $resource_list;

		$module_list = $this->ModuleModel->getModulesFromCompanyIds(array('id'=>$this->company_id));
        $this->data['module_list'] = $module_list;

		$this->data['department_list'] = $this->OPDModel->getDepartmentList($this->company_id);
		$this->data['users'] = $this->Sitefunction->getIdWiseDataAllData("opd_employee","module_id",$this->module_id);
		$this->data['medicines'] = $this->Sitefunction->getIdWiseDataAllData("opd_medicines","module_id",$this->module_id);
		
		$this->data['doctor'] = $this->Sitefunction->getIdWiseDataAllData("opd_doctor","module_id",$this->module_id);
		$this->data['tags'] = $this->Sitefunction->getIdWiseDataAllData("opd_tags","module_id",$this->module_id);


		// echo "<pre>";print_r($this->data['medicines']);exit();

		$this->load->view('opd/setting/admin_control',$this->data);
	}
	public function employeeList(){
		$employee_id = $this->input->get("employee_id");
		$this->data['module_id'] = $this->module_id;
		if(!empty($employee_id) && $employee_id > 0){
			$this->data['emp_edit'] = $this->Sitefunction->getIdWiseData("opd_employee","emp_id",$employee_id);
			$this->data['active_tab'] = 'employee';
		}
		$this->data['department_list'] = $this->OPDModel->getDepartmentList($this->company_id);
		$array_arg = array("company_id"=>$this->company_id);
        $resource_list = $this->DigitalTwinModel->digitaltwinResourcesNotAssigned($array_arg);
        $this->data['resource_list'] = $resource_list;
        $this->data['users'] = $this->OPDModel->getEmployeeList($this->company_id,true);

        // echo "<pre>";print_r($this->data['users']);exit;
        $this->load->view('opd/employee/employee_list',$this->data);
	}
	public function employeeFilter(){
		$this->data['users'] = $this->OPDModel->getEmployeeList($this->company_id,false);
		$this->load->view('opd/employee/employee_list_filter',$this->data);
	}
	public function areaAdd(){
		// echo "<pre>";print_r($this->input->post());exit();
		$module_id = $this->input->post('module_id');
		$plant_id = $this->input->post('plant_id');
		$area_name = $this->input->post('area_name');
		$id = $this->input->post("id");
		if(!empty($module_id) && !empty($area_name) && !empty($plant_id)){
			$dataArray = array(
				"user_id" => $this->user_id,
				"plant_id" => $plant_id,
				"department_name" => $area_name,
				"area_modules" => $module_id,
				"updated_at" => CURRENT_DATETIME
			);
			if(!empty($id) && $id > 0){
				$this->Sitefunction->updateData("departments","department_id",$id,$dataArray);
				$this->session->set_flashdata('success', 'Area Updated successfully.');
			}else{
				$dataArray['created_at'] = CURRENT_DATETIME;
				$this->Sitefunction->insertData("departments",$dataArray);
				$this->session->set_flashdata('success', 'Area Added successfully.');
			}
		}else{
			$this->session->set_flashdata('error', 'field must be required!');
		}
		redirect($_SERVER['HTTP_REFERER'],'refresh');
		exit();
	}
	public function addEmployee(){
		// echo "<pre>";print_r($_FILES);exit();
		$this->load->model('ImageUpload');
		$department_id = $this->input->post('department_id');
		$module_id = $this->input->post('module_id');
		$firstname = $this->input->post('firstname');
		$lastname = $this->input->post('lastname');
		$father_name = $this->input->post('father_name');
		$employee_email = $this->input->post('employee_email');
		$mobile = $this->input->post('mobile');
		$blood_group = $this->input->post('blood_group');
		$gender = $this->input->post('gender');
		$dob = $this->input->post('dob');
		$age = $this->input->post('age');
		$employeePhoto = $this->input->post('employeePhoto');
		$employee_id_no = $this->input->post('employee_id_no');
		$emp_grand = $this->input->post('emp_grand');
		$emp_lvl = $this->input->post('emp_lvl');
		$contract_type = $this->input->post('contract_type');
		$designation = $this->input->post('designation');
		$height = $this->input->post('height');
		$weight = $this->input->post('weight');
		$contractor_name = $this->input->post('contractor_name');
		$emp_grade = $this->input->post('emp_grade');
		$emp_id = $this->input->post("emp_id");

		if(!empty($department_id) && !empty($firstname) && !empty($module_id)){
			$dataArray = array(
				"module_id" => $module_id,
				"department_id" => $department_id,
				"company_id" => $this->company_id,
				"user_id" => $this->user_id,
				"employee_id_no" => $employee_id_no,
				"firstname" => $firstname,
				"lastname" => $lastname,
				"father_name" => $father_name,
				"employee_email" => $employee_email,
				"age" => $age,
				"status" => '1',
				// "gmail_id" => $module_id,
				"gender" => $gender,
				"blood_group" => $blood_group,
				"mobile" => $mobile,
				"profile_picture" => $employeePhoto,
				"emp_grade" => $emp_grade,
				"emp_lvl" => $emp_lvl,
				"contract_type" => $contract_type,
				"designation" => $designation,
				"height" => $height,
				"weight" => $weight,
				"emp_dob" => !empty($dob) ? date('Y-m-d',strtotime($dob)) : '',
				"contractor_name" => $contractor_name,
				"updated_at" => CURRENT_DATETIME
			);
			if(isset($_FILES['employeePhoto']) && $_FILES['employeePhoto']['name'] !=''){
				//vipin@19062023
 				$valid_img = $this->Sitefunction->uploadFileExtensionValidity($_FILES['employeePhoto']['name'],'image');
 				if($valid_img){
		            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."employee_image/";
		            $dataArray['profile_picture'] = $this->ImageUpload->file_upload($upload_path,'employeePhoto');
		            // echo "<pre>";print_r($dataArray['profile_picture']);exit();
		        }
	        }
			if(!empty($emp_id) && $emp_id > 0){
				$this->Sitefunction->updateData("opd_employee","emp_id",$emp_id,$dataArray);
				$this->session->set_flashdata('success', 'Employee Updated successfully.');
			}else{
				$dataArray['created_at'] = CURRENT_DATETIME;
				$this->Sitefunction->insertData("opd_employee",$dataArray);
				$this->session->set_flashdata('success', 'Employee Added successfully.');
			}
		}else{
			$this->session->set_flashdata('error', 'field must be required!');
		}
		// $redirect_url = 'admin/opd/setting?active_tab=employee';
		redirect($_SERVER['HTTP_REFERER'],'refresh');
		exit();
	}
	public function updateEmployeeStatus(){
		$status = $this->input->get("status");
        $emp_id = $this->input->get("emp_id");
        
        if($emp_id !=''){

            $status = $status == 'Enable' ? '1' : '0';

            $data_up = array(
                "status"=>$status,
            );
            $this->Sitefunction->updateData("opd_employee","emp_id",$emp_id,$data_up);
        }
	}
	public function deleteEmployee($emp_id){
		if($emp_id !=''){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("opd_employee","emp_id",$emp_id,$deleteUp);
            $this->session->set_flashdata('success', 'Employee Deleted Successfully.');
            // $redirect_url = 'admin/opd/setting?active_tab=employee';
			redirect($_SERVER['HTTP_REFERER'],'refresh');
        }
	}

	public function addMadicine(){
		// echo "<pre>";print_r($this->input->post());exit();
		$module_id = $this->input->post('module_id');
		$medicine_name = $this->input->post('medicine_name');
		$medicine_unique_id = $this->input->post('medicine_unique_id');
		$medicine_qty = $this->input->post('medicine_qty');
		$expiry_date = $this->input->post('expiry_date');
		$lower_limit = $this->input->post('lower_limit');
		$medicine_id = $this->input->post("medicine_id");
		$remark = $this->input->post("remark");

		if(!empty($medicine_name) && !empty($medicine_qty) && !empty($module_id) && !empty($expiry_date)){
			$dataArray = array(
				"user_id" => $this->user_id,
				"company_id" => $this->company_id,
				"module_id" => $module_id,
				"medicine_name" => $medicine_name,
				"medicine_unique_id" => $medicine_unique_id,
				"medicine_qty" => $medicine_qty,
				"medicine_status" => '1',
				"expiry_date" => !empty($expiry_date) ? date('Y-m-d',strtotime($expiry_date)) : '',
				// "upper_limit" => $lower_limit,
				"lower_limit" => $lower_limit,
				"remark" => $remark,
				"updated_at" => CURRENT_DATETIME
			);
			if(!empty($medicine_id) && $medicine_id > 0){
				$this->Sitefunction->updateData("opd_medicines","medicine_id",$medicine_id,$dataArray);
				$this->session->set_flashdata('success', 'Medicine Updated successfully.');
			}else{
				$dataArray['created_at'] = CURRENT_DATETIME;
				$this->Sitefunction->insertData("opd_medicines",$dataArray);
				$this->session->set_flashdata('success', 'Medicine Added successfully.');
			}
		}else{
			$this->session->set_flashdata('error', 'field must be required!');
		}
		$redirect_url = 'admin/opd/setting?active_tab=medicine';
		redirect($redirect_url,'refresh');
		exit();
	}
	public function stockUpdate(){
		// echo "<pre>";print_r($this->input->post());exit();
		$stock_type = $this->input->post('stock_type');
		$medicine_id = $this->input->post('medicine_id');
		$stock_qty = $this->input->post('stock_qty');
		if(!empty($stock_type) && !empty($medicine_id) && !empty($stock_qty)){
			$dataArray = array(
				"company_id" => $this->company_id,
				"user_id" => $this->user_id,
				"module_id" => $this->module_id,
				"medicine_id" => $medicine_id,
				"qty" => $stock_qty,
				"created_at" => CURRENT_DATETIME,
				"updated_at" => CURRENT_DATETIME
			);
			if($stock_type == 'add'){
				$dataArray['stock_flag'] = "1";
			}else{
				$dataArray['stock_flag'] = "2";
			}
			$last_id = $this->Sitefunction->insertData("opd_medicine_stock",$dataArray);
			if(!empty($last_id) && $last_id > 0){
				$last_medicine = $this->Sitefunction->getIdWiseData('opd_medicines','medicine_id',$medicine_id);
				if(!empty($last_medicine)){
					$available_stock = !empty($last_medicine->medicine_qty) ? $last_medicine->medicine_qty : 0;
					if($stock_type == 'add'){
						$updateArray["medicine_qty"] = $available_stock + $stock_qty;
					}else{
						$updateArray["medicine_qty"] = $available_stock - $stock_qty;
					}
					$updateArray["updated_at"] = CURRENT_DATETIME;
					$this->Sitefunction->updateData("opd_medicines","medicine_id",$medicine_id,$updateArray);
				}
				$this->session->set_flashdata('success', 'Medicine Stock Updated successfully.');
			}
		}else{
			$this->session->set_flashdata('error', 'field must be required!');
		}
		$redirect_url = 'admin/opd/setting?active_tab=medicine';
		redirect($redirect_url,'refresh');
		exit;
	}
	public function deleteMedicine($medicine_id){
		if($medicine_id !=''){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("opd_medicines","medicine_id",$medicine_id,$deleteUp);
            $this->session->set_flashdata('success', 'Medicine Deleted Successfully.');
            $redirect_url = 'admin/opd/setting?active_tab=medicine';
			redirect($redirect_url,'refresh');
        }
	}
	public function changeMadicineStatus(){
		// echo "<pre>";print_r($this->input->post());exit();
		$status = $this->input->get("status");
        $medicine_id = $this->input->get("medicine_id");
        if($medicine_id !=''){
            $status = $status == 'Enable' ? '1' : '0';
            $data_up = array(
                "medicine_status"=>$status,
            );
            $this->Sitefunction->updateData("opd_medicines","medicine_id",$medicine_id,$data_up);
        }
	}
	public function addDoctor(){
		// echo "<pre>";print_r($this->input->post());exit();
		$module_id = $this->input->post('module_id');
		$doctor_name = $this->input->post('doctor_name');
		$doctor_id = $this->input->post("doctor_id");

		if(!empty($doctor_name) && !empty($module_id)){
			$dataArray = array(
				"company_id" => $this->company_id,
				"module_id" => $module_id,
				"user_id" => $this->user_id,
				"doctor_name" => $doctor_name,
				"doctor_status" => '1',
				"updated_at" => CURRENT_DATETIME
			);
			if(!empty($doctor_id) && $doctor_id > 0){
				$this->Sitefunction->updateData("opd_doctor","doctor_id",$doctor_id,$dataArray);
				$this->session->set_flashdata('success', 'Doctor Updated successfully.');
			}else{
				$dataArray['created_at'] = CURRENT_DATETIME;
				$this->Sitefunction->insertData("opd_doctor",$dataArray);
				$this->session->set_flashdata('success', 'Doctor Added successfully.');
			}
		}else{
			$this->session->set_flashdata('error', 'field must be required!');
		}
		$redirect_url = 'admin/opd/setting?active_tab=doctor';
		redirect($redirect_url,'refresh');
		exit();
	}
	public function deleteDoctor($doctor_id){
		if($doctor_id !=''){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("opd_doctor","doctor_id",$doctor_id,$deleteUp);
            $this->session->set_flashdata('success', 'Doctor Deleted Successfully.');
            $redirect_url = 'admin/opd/setting?active_tab=doctor';
			redirect($redirect_url,'refresh');
        }
	}
	public function changeDoctorStatus(){
		// echo "<pre>";print_r($this->input->post());exit();
		$status = $this->input->get("status");
        $doctor_id = $this->input->get("doctor_id");
        if($doctor_id !=''){
            $status = $status == 'Enable' ? '1' : '0';
            $data_up = array(
                "doctor_status"=>$status,
            );
            $this->Sitefunction->updateData("opd_doctor","doctor_id",$doctor_id,$data_up);
        }
	}

	public function addSicknessTag(){
		// echo "<pre>";print_r($this->input->post());exit();
		$module_id = $this->input->post('module_id');
		$tag_name = $this->input->post('tag_name');
		$tag_id = $this->input->post("tag_id");

		if(!empty($tag_name) && !empty($module_id)){
			$dataArray = array(
				"user_id" => $this->user_id,
				"company_id" => $this->company_id,
				"module_id" => $module_id,
				"tag_name" => $tag_name,
				"tag_status" => '1',
				"updated_at" => CURRENT_DATETIME
			);
			if(!empty($tag_id) && $tag_id > 0){
				$this->Sitefunction->updateData("opd_tags","tag_id",$tag_id,$dataArray);
				$this->session->set_flashdata('success', 'Sickness Tag Updated successfully.');
			}else{
				$dataArray['created_at'] = CURRENT_DATETIME;
				$this->Sitefunction->insertData("opd_tags",$dataArray);
				$this->session->set_flashdata('success', 'Sickness Tag Added successfully.');
			}
		}else{
			$this->session->set_flashdata('error', 'field must be required!');
		}
		$redirect_url = 'admin/opd/setting?active_tab=tag';
		redirect($redirect_url,'refresh');
		exit();
	}
	public function deleteTag($tag_id){
		if($tag_id !=''){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("opd_tags","tag_id",$tag_id,$deleteUp);
            $this->session->set_flashdata('success', 'Sickness Tag Deleted Successfully.');
            $redirect_url = 'admin/opd/setting?active_tab=tag';
			redirect($redirect_url,'refresh');
        }
	}
	public function changeTagStatus(){
		// echo "<pre>";print_r($this->input->post());exit();
		$status = $this->input->get("status");
        $tag_id = $this->input->get("tag_id");
        if($tag_id !=''){
            $status = $status == 'Enable' ? '1' : '0';
            $data_up = array(
                "tag_status"=>$status,
            );
            $this->Sitefunction->updateData("opd_tags","tag_id",$tag_id,$data_up);
        }
	}
	public function areaMappingStore(){
        $area_id = $this->input->post("area_id");
        $area_modules = $this->input->post("area_modules");
        $area_resources = $this->input->post("area_resources");
        if($area_id){
            $area_modules_imp = $area_modules && is_array($area_modules) ? implode(',', array_filter($area_modules)) : NULL;
            $area_update = array("area_modules"=>$area_modules_imp);
            $this->Sitefunction->updateData("departments","department_id",$area_id,$area_update);

            /* Area resources*/
            $area_resources = $area_resources ? $area_resources : array();
            $assigned_resources = $this->DigitalTwinModel->digitaltwinAssignedResources(array("department_id"=>$area_id));
            $add_array = array_diff($area_resources, $assigned_resources);
            $add_array = is_array($add_array) ? array_filter($add_array) : [];
            $remove_array = array_diff($assigned_resources, $area_resources);
            $remove_array = array_filter($remove_array);
            if($add_array){
                foreach ($add_array as $key => $value) {
                    $this->Sitefunction->updateData("locations","location_id",$value,array("department_id"=>$area_id));
                }
            }
            if($remove_array){
                foreach ($remove_array as $key => $value) {
                    $this->Sitefunction->updateData("locations","location_id",$value,array("department_id"=>0));
                }
            }
            /* end */

            $this->session->set_flashdata('success', 'Area map succesfully.');
            // redirect('admin/digital/twin?machine=6','refresh');
        }
        redirect($_SERVER['HTTP_REFERER']);
    }
    public function employeeVisit($employee_id){
    	$this->data['visit_list'] = $this->Sitefunction->getIdWiseDataAllData("opd_patient_visits","employee_id",$employee_id);
    	$this->data['employee'] = $this->Sitefunction->getIdWiseData("opd_employee","emp_id",$employee_id);
    	$this->company_id = $this->session->userdata('company_data') ['company_id'];
    	$this->data['tag_list'] = $this->OPDModel->getTagList($this->company_id);
    	$this->data['doctory_list'] = $this->OPDModel->getDoctorList($this->company_id);
    	// echo "<pre>";print_r($this->data['visit_list']);exit();

    	$this->load->view('opd/visit/employee_visits',$this->data);
    }
    public function patientVisit()
    {
    	// echo "<pre>";print_r($this->input->post());exit();
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
            $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
            $company_id = $this->session->userdata("company_data")['company_id'];
            $url = $_SERVER['HTTP_REFERER'];

            $id = $this->input->post("patient_id"); //update
            $employee_id = $this->input->post("employee_id"); //update
            $remark = $this->input->post("remark"); //update
            $serious_case = $this->input->post("serious_case"); //update
            $tag_ids = $this->input->post("tag_ids"); //update
            $blood_pressure = $this->input->post("blood_pressure"); //update
            $medicine_ids = $this->input->post("medicine_ids"); //update
            $qty = $this->input->post("qty"); 
            $prescribed_by = $this->input->post("prescribed_by"); 
            $referred_outside = $this->input->post("referred_outside"); 
            $referred_by = $this->input->post("referred_by"); 
            $department_id = $this->input->post("department_id"); //update
            if(!empty($employee_id) && $employee_id !='')
            {
            	$employee_data = $this->Sitefunction->getIdWiseData("opd_employee","emp_id",$employee_id);
            	$user_department_id = !empty($employee_data) ? $employee_data->department_id : 0; 
            	// echo $user_department_id;exit;
            	$dataArray = array(
            		'remark' => $remark,
            		'tag_ids' => !empty($tag_ids) ? implode(',',$tag_ids) : '',
            		'medicine_ids' => !empty($medicine_ids) ? implode(',',$medicine_ids) : '',
            		'employee_id' => $employee_id,
            		'department_id' => $user_department_id,
            		'serious_case' => $serious_case,
            		'blood_pressure' => $blood_pressure,
            		'prescribed_by' => $prescribed_by,
            		'company_id' => $company_id,
            		'user_id' => $user_id,
            		// 'department_id' => $department_id,
            		'created_at' => CURRENT_DATETIME,
            		'updated_at' => CURRENT_DATETIME
            	);
            	// echo "<pre>";print_r($dataArray);exit();
				if($referred_outside !='' && $referred_outside =='on')
				{
					$dataArray['referred_outside'] = 1;
					$dataArray['referred_by'] = $referred_by;
				}	
				$data_insert_id = $this->Sitefunction->insertData("opd_patient_visits",$dataArray);
				if(!empty($medicine_ids))
				{	
					foreach($medicine_ids as $key => $val)
					{
						if($val != '')
						{
							$qty_use = !empty($qty[$key]) ? $qty[$key] : 0;
							$medicine['company_id'] = $company_id; 
							$medicine['user_id'] = $user_id; 
							$medicine['module_id'] = $this->module_id; 
							$medicine['medicine_id'] = $val; 
							$medicine['employee_id'] = $employee_id;
							$medicine['qty'] = $qty_use;
							$medicine['stock_flag'] = 2; 
							$medicine['created_at'] = CURRENT_DATETIME;
							$medicine['updated_at'] = CURRENT_DATETIME;
							$this->Sitefunction->insertData("opd_medicine_stock",$medicine);
							$medicine_data = $this->Sitefunction->getIdWiseData("opd_medicines","medicine_id",$val);

							if(!empty($medicine_data) && $qty_use > 0){
								$update_array['medicine_qty'] = $medicine_data->medicine_qty - $qty_use; 
								$this->Sitefunction->updateData("opd_medicines","medicine_id",$val,$update_array);
							}
							$available_qty = $this->OPDModel->getTotalquntity($val,"2");
							$totalQty = $medicine_data->medicine_qty - $available_qty;
							if($totalQty <= 0)
							{
								if($this->user_role == 2){
									$user_email = $this->session->userdata("is_user_logged_in")['USER_EMAIL'];
									$medicine_name = $this->db->query("SELECT * FROM `opd_medicines` where medicine_id = $val")->row();
									// $email = "chandrma.verma@designx.in,srijan.srivastava@designx.in";
									$subject = "Redile Medicine stock";
									$message = "Kindly Redile ".$medicine_name->medicine_name." Medicine stock";
									$res = $this->EmailModel->sendEmail($user_email,null,$subject,$message);
								}
								
							}
							
						}
					}
				}
				$this->session->set_flashdata('success', 'Inserted Successfully.');
				redirect($url);
			}
        	else
       		{
            	redirect('/', 'refresh');
       		} 
		}
	    else
       	{
            redirect('/', 'refresh');
       	} 
	}
	public function printVisit()
	{
		$employee_id = $this->input->get('employee_id');
		
		if(!empty($employee_id) && $employee_id > 0)
		{
			$user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
			$company_id = $this->session->userdata('company_data')['company_id'];
			$patientData = $this->Sitefunction->getIdWiseData("opd_employee","emp_id",$employee_id);
			$mapping=$this->Sitefunction->getIdWiseData("departments","department_id",$patientData->department_id);
			
			$company_data = $this->db->query("SELECT company_name FROM `companies` where company_id= $company_id")->row();
			// $c_data = $this->db->query("SELECT upload_signature FROM `users` where company_id= $company_id")->row();
			$data = $this->db->query("SELECT tag_ids,remark,medicine_ids,referred_by,prescribed_by FROM `opd_patient_visits` where employee_id= '$employee_id' order by visit_id desc limit 1")->row();
			$tagList = "";
			$md_list = "";
			if(!empty($data->tag_ids)){
				$tglist = explode(",",$data->tag_ids);
				foreach ($tglist as $tkey => $trow) {
					$opd_tags = $this->Sitefunction->getIdWiseData("opd_tags","tag_id",$trow);
					$tagList .= $opd_tags->tag_name."<br>";
				}
			}
			if(!empty($data->medicine_ids)){
				$mdList = explode(",",$data->medicine_ids);
				foreach ($mdList as $mkey => $mrow) {
					$opd_md = $this->Sitefunction->getIdWiseData("opd_medicines","medicine_id",$mrow);
					$md_list .= $opd_md->medicine_name."<br>";
				}
			} 

			
			if(!empty($data->referred_by) && $data->referred_by==1)
			{
				$ref = 'By Company Ambulance';
			}
			else if(!empty($data->referred_by) && $data->referred_by==2)
			{
				$ref = 'By Self';
			}
			else
			{
				$ref = '';
			}
			
			if(!empty($data->prescribed_by) && $data->prescribed_by==1)
			{
				$pre = 'Mr Yogesh Kumar';
			}
			else if(!empty($data->prescribed_by) && $data->prescribed_by==2)
			{
				$pre = 'Ms Sonee Bisht';
			}
			else if(!empty($data->prescribed_by) && $data->prescribed_by==3)
			{
				$pre = 'Mr Mukesh Goswami';
			}
			else
			{
				$pre = '';
			}
			if(!empty($patientData) && $patientData->profile_picture != ''){
				$profile_img = '<img src="'.base_url().'uploads/employee_image/'.$patientData->profile_picture.'" width="150" height="150" />';
			}else{
				$profile_img = '<img src="'.base_url().'uploads/employee_image/default.png" width="150" height="150" />';
			}
									// <table width="100%" style="border: none;">
							// <tr>
			// </tr>
						// </table>
			// error_reporting(E_ALL);
			// ini_set('display_errors', '1');
			/*<img src="'.base_url("assets/image_used/favicon.png").'" width="100" height="100"/>*/
			$patient_visits = $this->Sitefunction->getIdWiseDataAllData("opd_patient_visits","employee_id",$employee_id);
			$html = '';
			$html = '
			<div style="width:100%;padding:0px;">
			<table class="m-datatable" width="100%" style="border: 1px solid #ddd;" cellspacing="0" id="sample_1" >
				<tr>
					<td>
						<img src="'.base_url("assets/image_used/favicon.png").'" width="100" height="100"/>
					</td>
					<td> 
						&nbsp; <h2 align="center">'.$company_data->company_name.'</h2>
					</td>
					<td colspan="4"></td>
				</tr>
				<tr>
					<td align="left">Name :</td>
					<td colspan="4" align="left">
						<strong>'.$patientData->firstname.' '.$patientData->lastname.'</strong>
					</td>
					<td rowspan="5" align="center" valign="middle" style="border: 1px solid black;" >';
			if($patientData->profile_picture !='')
			{
				$html .= '<img src="'.base_url("uploads/employee_image/".$patientData->profile_picture."").'" width="100" height="100" />';
			}
			else
			{
				if($patientData->gender == 'Male'){
					$html .= '<img src="'.site_url("assets/image_used/male_default.png").'" width="100" height="100" />';
				}else{
					$html .= '<img src="'.site_url("assets/image_used/female_default.png").'" width="100" height="100" />';
				}
			}
			$html .= '</td>
				</tr>
					<tr>
						<td>Fathers Name :</td>
						<td colspan="4" align="left"><strong>'.$patientData->father_name.'</strong></td>
					</tr>
					<tr>
						<td colspan="2">Employee Id :<strong> '.$patientData->employee_id_no.'</strong></td>
						<td width="30%" >Mobile No. :<strong> '.$patientData->mobile.'</strong></td>
						<td colspan="2" >Email Id. :<strong> '.$patientData->employee_email.'</strong></td>
					</tr>
					<tr>
						<td colspan="2">Age :<strong> '. date_diff(date_create($patientData->emp_dob), date_create('today'))->y .'</strong><br/></td>
						<td width="30%">Gender :<strong> '.$patientData->gender.'</strong><br/></td>
						<td colspan="2">Blood Group :<strong> '.$patientData->blood_group.'</strong> <br/></td>
					</tr>
					<tr>
						<td colspan="2">Grade :<strong> '.$patientData->emp_grade.' </strong></td>
						<td width="30%">Level :<strong> '.$patientData->emp_lvl.' </strong></td>
						<td colspan="2">Type Of Employment :<strong> '.$patientData->contract_type.' </strong></td>
					</tr>
					<tr>
						<td colspan="2">Description / Remark :<strong> '.(!empty($data->remark) ? $data->remark : '').' </strong></td>
						<td width="30%">Prescription :<strong> '.$md_list.' </strong></td>
						<td colspan="3">Sickness Tags : <strong> '.$tagList.'</strong></td>
					</tr>
					<tr>
						<td colspan="2">Department :<strong> '.$mapping->department_name.' </strong></td>
						<td width="30%">Prescribed By :<strong> '. $pre .' </strong></td>
						<td colspan="3"> Referred Outside :<strong> '. $ref .' </strong></td>
					</tr>
				</table>
				</div>
					<h1 align="center">Patients Visits</h1>
					<style>th,td {padding: 10px;border: 1px solid black;border-collapse: collapse;}</style> <p></p>';
			
			$html .= '<table class="m-datatable" style="border: 1px solid #ddd;" cellspacing="0" id="html_table" width="100%"><thead><tr><th >Visit No</th><th>Visit Date &amp; Time</th><th>Symptoms</th><th>Medicine Furnished</th><th>Remark</th></tr></thead><tbody>';
			$sno=0;
			if(!empty($patient_visits)){
				foreach($patient_visits as $pv){
					$tagList = "";
					$md_list = "";
					if(!empty($data->tag_ids)){
						$tglist = explode(",",$data->tag_ids);
						foreach ($tglist as $tkey => $trow) {
							$opd_tags = $this->Sitefunction->getIdWiseData("opd_tags","tag_id",$trow);
							$tagList .= $opd_tags->tag_name."<br>";
						}
					}
					if(!empty($data->medicine_ids)){
						$mdList = explode(",",$data->medicine_ids);
						foreach ($mdList as $mkey => $mrow) {
							$opd_md = $this->Sitefunction->getIdWiseData("opd_medicines","medicine_id",$mrow);
							$md_list .= $opd_md->medicine_name."<br>";
						}
					} 
					$html .= '<tr><td>'.++$sno.'</td><td>'.date("d-m-Y H:m:s",strtotime($pv->created_at)).'</td><td>'.$tagList.'</td><td>'.$md_list.'</td><td>'.$pv->remark.'</td></tr>';
					
				}
			}
			
			// <img  src="'.base_url('uploads/profile_pic/'.$c_data->upload_signature.'').'" width="120px" height="400%">
			$html .= '</tbody><p cellpadding="10" cellspacing="0" align="right"><br><br>Attend By</p></table>'; 
			// echo $html;exit;
			$this->load->library('pdf');
	        $dompdf = new Dompdf\Dompdf();
	        $dompdf->loadHtml($html);
	        $dompdf->setPaper('A4', 'landscape');
	        $dompdf->render();
	        $curr_time = strtotime(CURRENT_DATETIME);
            $pdf_name = 'PatientsVisitHistory_'.$curr_time.rand(5,50).".pdf";
			$dompdf->stream($pdf_name);
			
		}
			
	}
	public function patientList(){
		// $this->data['patient_list'] = $this->OPDModel->patientList($this->company_id);
		// echo "<pre>";print_r($this->data['patient_list']);exit();
		$this->load->view('opd/patient/patient_list',$this->data);
	}
	public function PatientFilter(){
		$search_val = $this->input->get('search_val');

		$this->data['patient_list'] = $this->OPDModel->patientList($this->company_id,$search_val);
		$this->load->view('opd/patient/patient_list_filter',$this->data);
	}
	public function empVisitDelete($employee_id){
		if($employee_id !=''){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("opd_patient_visits","employee_id",$employee_id,$deleteUp);
            $this->session->set_flashdata('success', 'Employee visit deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
        }
	}
	public function departmentReport(){
		// echo $this->company_id;exit;
		$this->data['department_list'] = $this->OPDModel->getDepartmentList($this->company_id);
		// echo "<pre>";print_r($this->data['department_list']);exit();
		if(!empty($this->data['department_list'])){
			$department_id = $this->data['department_list'][0]->department_id;

			$this->data['report_list'] = $this->OPDModel->departmentReportList($department_id,$this->company_id,"","");
			$this->data['department_id'] = $department_id;
		}
		$this->load->view('opd/report/department_report',$this->data);
	}
	public function filterDepartmentReport(){
		$fromdate = $this->input->get('fromdate');
		$todate = $this->input->get('todate');
		$department_id = $this->input->get('department_id');
		if(!empty($fromdate) && !empty($todate)){
			$todate = date('Y-m-d',strtotime($todate));
			$fromdate = date('Y-m-d',strtotime($fromdate));
		}
		if(!empty($department_id) && $department_id > 0){
			$this->data['report_list'] = $this->OPDModel->departmentReportList($department_id,$this->company_id,$fromdate,$todate);
			$this->load->view('opd/report/department_report_filter',$this->data);
		}

	}
	public function userVisitsReport(){
		$month = date('m');
		$year = date('Y');
		$array_arg = array("company_id"=>$this->company_id,"month"=>$month,"year"=>$year);
		$this->data['patient_visit'] = $this->OPDModel->getPatientVisit($array_arg);
		$this->load->view('opd/report/user_wise_visits_report',$this->data);
	}
	public function filterUserWiseVisitsReport(){
		$fromdate = $this->input->get("fromdate");
		$todate = $this->input->get("todate");
		if(!empty($fromdate) && !empty($todate)){
			$fromdate = date('Y-m-d',strtotime($fromdate));
			$todate = date('Y-m-d',strtotime($todate));
		}else{
			$fromdate = date('Y-m-d');
			$todate = date('Y-m-d');
		}
		$array_arg = array("company_id"=>$this->company_id,"fromdate"=>$fromdate,"todate"=>$todate);
		$this->data['patient_visit'] = $this->OPDModel->getPatientVisitFilterList($array_arg);
		$this->load->view('opd/report/user_wise_visits_report_filter',$this->data);

	}
	public function madecineReport(){
		$this->data['report_list'] = $this->OPDModel->reportList($this->company_id,"","");
		// echo "<pre>";print_r($this->data['report']);exit();
		$this->load->view('opd/report/medicine_report',$this->data);
	}
	public function filterVisitsReport(){
		$fromdate = $this->input->get('fromdate');
		$todate = $this->input->get('todate');
		if(!empty($fromdate) && !empty($todate)){
			$todate = date('Y-m-d',strtotime($todate));
			$fromdate = date('Y-m-d',strtotime($fromdate));
		}
		$this->data['report_list'] = $this->OPDModel->reportList($this->company_id,$fromdate,$todate);
		$this->load->view('opd/report/medicine_report_filter',$this->data);
	}
	public function bulkUploadEmp(){
		// echo "string";
		$this->load->view("opd/employee/employee_bulk_upload");
	}
	public function employeeInsertCSV()
    {
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
            $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
            $company_id = $this->session->userdata("company_data")['company_id'];
            if($user_id !='' && $_FILES['user_csv']['size'] > 0) 
            {   
            	$dataArray = array();
                $ext = pathinfo($_FILES['user_csv']['name'], PATHINFO_EXTENSION);
                if($ext == 'csv'){
                    $file = $_FILES['user_csv']['tmp_name'];
                    $handle = fopen($file,"r");
                    $w=0;
                    $second_incre = 1;
                    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE)
                    {
                        $duration = "10".$second_incre;
                        $current_date =  date("Y-m-d H:i:s", strtotime("+$duration sec"));
                        if($w > 0){
                            // $already = $this->CommonConnectionModel->checkAlreadyInserted("users",'email',addslashes($data[2]),"company_id",$company_id);
                        	$already = "";
                            if($already ==''){
                                $password = $this->Sitefunction->hashPassword(addslashes($data[5]));
                                $insert_user = array(
                                    "department_id"=>addslashes($data[0]),
                                    "employee_id_no"=>addslashes($data[1]),
                                    "firstname"=>addslashes($data[2]),
                                    "lastname"=>addslashes($data[3]),
                                    "father_name"=>addslashes($data[4]),
                                    "employee_email"=>addslashes($data[5]),
                                    "age"=>addslashes($data[6]),
                                    "emp_dob"=> !empty($data[7]) ? date('Y-m-d',strtotime($data[7])) : '',
                                    "gender"=>addslashes($data[8]),
                                    "blood_group"=>addslashes($data[9]),
                                    "mobile"=>addslashes($data[10]),
                                    "emp_grade"=>addslashes($data[11]),
                                    "emp_lvl"=>addslashes($data[12]),
                                    "contract_type"=>addslashes($data[13]),
                                    "designation"=>addslashes($data[14]),
                                    "height"=>addslashes($data[15]),
                                    "weight"=>addslashes($data[16]),
                                    "contractor_name"=>addslashes($data[17]),
                                    "status"=>1,
                                    "module_id" => $this->module_id,
                                    "company_id" => $company_id,
                                    "user_id" => $this->user_id,
                                    "created_at"=>$current_date,
                                    "updated_at"=>$current_date
                                );

                               $user_id = $this->Sitefunction->insertData("opd_employee",$insert_user);
                            } else {
                                $user_id = $already->user_id;
                            }
                        }
                        $second_incre++;
                        $w++;
                    }
                    fclose($handle);
                    if($user_id)
                    {
                        $this->session->set_flashdata('success', 'Employee inserted successfully.');
                    }
                    else
                    {
                        $this->session->set_flashdata('error_csv', 'Insert Error.');   
                    }
                }
                else
                {
                    $this->session->set_flashdata('error_csv', 'Please upload file in csv format.');
                    redirect($_SERVER['HTTP_REFERER']);
                }
            } 
            else
            {
                $this->session->set_flashdata('error_csv', 'Please fill all field.');
            	redirect($_SERVER['HTTP_REFERER']);
            }
            $r_url = "admin/opd/setting?active_tab=employee";
            redirect($r_url,'refresh');
        }
        $r_url = "admin/opd/setting?active_tab=employee";
        redirect($r_url,'refresh');
    }
    public function cronJobExpiryMedicineNotification()
	{
		$module_id = $this->input->get('module_id');
		if(!empty($module_id) && $module_id > 0){
			$sql = "select email from users where find_in_set(".$module_id.",user_modules)";
			$users = $this->db->query($sql)->result_array();
			$emails = "";
			if(!empty($users) && count($users) > 0){
				$i = 1;
				foreach ($users as $ukey => $urow) {
					if(count($users) == $i){
						$emails .= $urow['email'];
					}else{
						$emails .= $urow['email'].',';
					}
					$i++;

				}
			}
			$current_date =  date("Y-m-d");
			$month_3 = date("Y-m-d", strtotime("+3 months"));
			$this->db->select('*');
			$this->db->where('deleted_at','0000-00-00 00:00:00');
			$this->db->where('date(expiry_date) BETWEEN "'. $current_date . '" and "'. $month_3 .'"');
			$result_data = $this->db->get('opd_medicines')->result();
			if(!empty($result_data) && $emails != ""){
	    		foreach($result_data as $key=>$value)
	    		{
	    			$medicine_name = $value->medicine_name;
					$medicine_id = $value->medicine_id;
					$expiry_date = $value->expiry_date;
					$days = (strtotime($expiry_date) - strtotime($current_date)) / (60 * 60 * 24);
	    			// $emails = "ankit.kumar@designx.in,srijan.srivastava@designx.in";
	    			$cc_mail = "srijan.srivastava@designx.in";
	    			$subject = "Reminder for Expiry Date !";
	    			$message = "Dear Sir, <br><br>Expiry Date is ". date("d-M-Y", strtotime($expiry_date)) ." of the Medicine : ".$medicine_name." <br><br>Only ".$days." Days are left to update medicine Stock. <br><br>
							Thanks !";
	    			$res = $this->EmailModel->sendEmail($emails,null,$subject,$message,$cc_mail);
	    			if($res){
	    				echo "Email Send Successfully.";
	    			}else{
	    				echo "error!";
	    			}
	                
	    		}
			}
		}else{
			echo "error! module_id required.";
		}
		
	}
}
 ?>