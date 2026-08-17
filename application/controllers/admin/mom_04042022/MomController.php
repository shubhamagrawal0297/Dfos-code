<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

//ini_set('display_errors', 1);

class MomController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User');
        $this->load->model('MomModel');
        $this->load->model('DepartmentModel');
        $this->load->model('AuditDashModel');
        $this->load->model('ImageUpload');
        $this->load->model('NotificationModel');
        $this->load->model('LocationModel');
        //$this->load->model("GeneralTaskFormModel");
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
    }

    public function momlist()
    {
        if ($this->session->userdata("is_user_logged_in")['USER_ROLE'] == 1 ) {
            redirect('/', 'refresh');die();
        }

        $array_arg = array("company_id"=>$this->company_id,"user_id"=>$this->user_id,"module_id"=>$this->module_id);
        $data['mom_list'] = $this->MomModel->getMomListApi($array_arg);

        $prefix_data = $this->Sitefunction->getIdWiseData("module_prefix","module_id",$this->module_id);
        $data['module_prefix'] = $prefix_data->prefix;

        $parameters = array('deleted_at'=>'0000-00-00 00:00:00', 'user_status'=>0, 'plant_id'=>$this->plant_id);
        $data['user_list'] = $this->CommonConnectionModel->fetchData('users', $parameters);
        
        $this->load->view('mom/mom_list',$data);
    }

    public function momAdd()
    {
        if ($this->session->userdata("is_user_logged_in")['USER_ROLE'] == 1)
        {
            redirect('/', 'refresh');die();
        }
        $mom_id = $this->input->get("mom_id");
        if($mom_id !=''){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("mom_data","mom_id",$mom_id);
            $data['mom_id'] = $mom_id;
        }
        
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $data['location_list'] = $this->LocationModel->getResourceListCompanyWise($array_arg);

        $data['department_list'] = $this->DepartmentModel->getDepartmentList($this->company_id);
        $data['user_list'] = $this->MomModel->UserListMOM($this->company_id);
        $this->load->view('mom/mom_add',$data);
    }

    public function sheduleAdd()
    {
        if ($this->session->userdata("is_user_logged_in")['USER_ROLE'] == 1) {
            redirect('/', 'refresh');die();
        }

        $mom_id = $this->input->get("mom_id");
        if($mom_id !=''){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("mom_data","mom_id",$mom_id);
            $data['mom_id'] = $mom_id;
        }

        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $data['location_list'] = $this->LocationModel->getResourceListCompanyWise($array_arg);

        $data['department_list'] = $this->DepartmentModel->getDepartmentList($this->company_id);
        $data['user_list'] = $this->MomModel->UserListMOM($this->company_id);
        $this->load->view('mom/shedule_mom',$data);
    }

   public function VendorMomreport()
    {
        $mom_id = $this->session->userdata('is_user_logged_in')['MOM_ID'];
        $this->Authorization = '';
        $url  = site_url()."api/v1/vendormom/view?user_id=".$this->user_id."&mom_id=".$mom_id;
        $data['mom_data'] = $this->callAPI("GET",$url,"",$this->Authorization);
        if($data['mom_data'] !='') {
            $task_list_vendors = $this->MomModel->getMomTaskListvendorlogin($mom_id);
            $data['task_list_vendors'] = $task_list_vendors;                
        }
        $this->load->view('mom/mom_report',$data);
    }


    public function momInsert()
    {
        if($this->session->userdata("is_user_logged_in")['USER_ROLE'] == 1) {
            redirect('/', 'refresh');die();
        }

        $mom_id = $this->input->post("mom_id");
        $mom_subject = $this->input->post("mom_subject");
        $mom_description = $this->input->post("mom_description");
        $mom_location = $this->input->post("mom_location");
        $mom_department_id = $this->input->post("department_id");
        $mom_persons_temp_id = $this->input->post('random_mom_id');
        $mom_person_name = $this->input->post('mom_person_name');
        $mom_persons_name_third_ven = $this->input->post('mom_persons_name_third_ven');
        $mom_task_person_name = $this->input->post('mom_task_person_name');
        $meeting_type = $this->input->post("meeting_type");
        $mom_task_question = $this->input->post("mom_task_question");
        $mom_task_targetdate = $this->input->post("mom_task_targetdate");
        
        $files = $_FILES; 
                         
        if($mom_person_name !='' && count($mom_person_name) > 0)
        {
            $mom_person_name = is_array($mom_person_name) ? array_filter($mom_person_name) : [];
                
            $login_user = $this->CommonConnectionModel->getIdWiseData("users","user_id",$this->user_id);

            $available_person_name_array = array();
            $email_to_employee_array = array();

                foreach ($mom_person_name as $key => $value)
                {
                    $value_ex = explode("####", $value);
                    $person_id = isset($value_ex[0]) ? $value_ex[0] : 0;
                    $person_name = isset($value_ex[1]) ? $value_ex[1] : '';
                                                
                    if($person_id !=0)
                    {  
                        $person_type = "Employee";
                        $ans_array = array();
                        $ans_array['person_id'] = $person_id;
                        $ans_array['person_type'] = $person_type;
                        $ans_array['person_name'] = $person_name;
                        $available_person_name_array[] = $ans_array;
                        
                        /* Send Notification for metting employee */
                        $noti_arg = array("person_id"=>$person_id,"name"=>$login_user->firstname." ".$login_user->lastname);
                        $email_to_employee_array[] = $noti_arg;
                        //$this->EmailModel->sendEmailToMeetingEmployee($noti_arg);          
                    }
                    
                } 

         /* Employee Person Name End */

          }   

                      /* mom task person start */      
                        if($mom_task_person_name !='' && count($mom_task_person_name) > 0)
                        {
                            $mom_task_person_name = is_array($mom_task_person_name) ? array_filter($mom_task_person_name) : [];
                            $mom_task_responsibility = array();
                          
                            foreach ($mom_task_person_name as $key => $value)
                             {   
                                $_FILES['mom_task_file']['name']= $files['mom_task_file']['name'][$key];
                                $_FILES['mom_task_file']['type']= $files['mom_task_file']['type'][$key];
                                $_FILES['mom_task_file']['tmp_name']= $files['mom_task_file']['tmp_name'][$key];
                                $_FILES['mom_task_file']['error']= $files['mom_task_file']['error'][$key];
                                $_FILES['mom_task_file']['size']= $files['mom_task_file']['size'][$key];

                                if(isset($_FILES['mom_task_file']) && $_FILES['mom_task_file'] !='' && $_FILES['mom_task_file']['name'] !='')
                                {
                                    $upload_path = TASK_IMAGE_PATH;
                                    $mom_task_image = $this->ImageUpload->file_upload($upload_path,'mom_task_file');
                                } 
                           
                                if(filter_var($value, FILTER_VALIDATE_EMAIL))
                                { 
                                     
                                   $task_data_insert = array(
                                    "task_responsibility_id"=>$value,
                                    "mom_task_targetdate"=>isset($mom_task_targetdate[$key]) && $mom_task_targetdate[$key] !='' ? $mom_task_targetdate[$key] : '',
                                    "mom_task_question"=>isset($mom_task_question[$key]) && $mom_task_question[$key] !='' ? $mom_task_question[$key] : '',
                                    "mom_task_image"=>$mom_task_image,
                                    );
                                   $mom_task_responsibility_array[] =  $task_data_insert;
                                } 
                                else
                                { 
                                   $value_ex = explode("####", $value);
                                    $person_id = isset($value_ex[0]) ? $value_ex[0] : 0;

                                     if($person_id !=0)
                                      {
                                        $task_data_insert = array(
                                        "task_responsibility_id"=>$person_id,
                                        "mom_task_targetdate"=>isset($mom_task_targetdate[$key]) && $mom_task_targetdate[$key] !='' ? $mom_task_targetdate[$key] : '',
                                        
                                        "mom_task_question"=>isset($mom_task_question[$key]) && $mom_task_question[$key] !='' ? $mom_task_question[$key] : '',
                                        "mom_task_image"=>$mom_task_image,
                                       );
                                        $mom_task_responsibility_array[] =  $task_data_insert;
                                      }
                                 }
                                                                      
                             }
                             
                       } /* mom task person end */   

         /* third vendor person start */                  
        if($mom_persons_name_third_ven !='')
        {                    
            $mom_persons_name_third_ven = (explode(";", $mom_persons_name_third_ven));
            $available_third_person_array = array();
            foreach ($mom_persons_name_third_ven as $key => $value)
            {
                $person_type = "Vendor_3p";
                $person_id = '0';
                $ans_arr = array();
                $ans_arr['person_id'] = $person_id;
                $ans_arr['person_type'] = $person_type;
                $ans_arr['person_name'] = $value;
                $available_third_person_array[] = $ans_arr;                   
            }
        }

        /* third vendor person end */
        if($_POST['mom_subject'] == '')
        {
            redirect($_SERVER['HTTP_REFERER']);die();
        }

        $insertData = $_POST;
        $mom_no = strtotime(CURRENT_DATETIME);
        $mom_date = isset($insertData['mom_date']) ? date("Y-m-d",strtotime($insertData['mom_date'])) : '';
        $mom_start_time = isset($insertData['mom_start_time']) ? date("H:i:s",strtotime($insertData['mom_start_time'])) : '';
        $mom_end_time = isset($insertData['mom_end_time']) ? date("H:i:s",strtotime($insertData['mom_end_time'])) : '';

        $mom_data_array = array();

        $data_insert = array();
        $data_insert['module_id'] = $this->module_id;
        $data_insert['plant_id'] = $this->plant_id;                   
        $data_insert['department_id'] = !empty($mom_department_id) ? $mom_department_id : "";
        $data_insert['location_id'] = $insertData['location_id'] ? implode(',',$insertData['location_id']) : "";
        $data_insert['subresource_id'] = !empty($insertData['subresource_id']) ? implode(',',$insertData['subresource_id']) : "";
        $data_insert['mom_no'] = $mom_no;
        $data_insert['meeting_type'] = $meeting_type;
        $data_insert['mom_subject'] = $mom_subject;
        $data_insert['mom_description'] = $mom_description;
        $data_insert['mom_date'] = $mom_date;
        $data_insert['mom_start_time'] = $mom_start_time;
        $data_insert['mom_end_time'] = $mom_end_time;
        $data_insert['mom_location'] = $mom_location;
        $data_insert['mom_persons_temp_id'] = $mom_persons_temp_id;
          //for delete temp vendor
        $data_insert['mom_employee'] = $available_person_name_array;
        $data_insert['vendor_third_person'] = $available_third_person_array;
        $data_insert['mom_task_responsibility'] = $mom_task_responsibility_array;
        $mom_data_array[] = $data_insert;
        $post_data = array("user_id"=>$this->user_id,"mom_data_json"=>json_encode($mom_data_array));
        $url  = site_url()."api/v1/mom/insert";
        $api_response = $this->callAPI("POST",$url,$post_data,$this->Authorization);
        $api_response = json_encode($api_response);
        $mom_inserted_id = str_replace(array( '[', ']' ), '', $api_response);
            
        if($mom_inserted_id !='') {
            redirect('admin/mom/list');die();
        }
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function momDelete($id)
    {
        if($id !=''){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("mom_data","mom_id",$id,$deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function momPdf($mom_id,$mom_no)
    {   
        $url  = site_url()."api/v1/mom/view?user_id=".$this->user_id."&mom_id=".$mom_id;
        $data['mom_data'] = $this->callAPI("GET",$url,"",$this->Authorization);
        $task_list = $this->MomModel->getMomTaskList($mom_id);
        $data['task_list'] = $task_list;
        $html = $this->load->view('mom/mom_pdf',$data,true);
        $array_arg = array("html"=>$html,"filename"=>$mom_no);
        $this->Sitefunction->generatePdf($array_arg);
    }

    public function sendMOMpdfEmail($id)
    {
        $email_ids = $this->input->post("email_ids");
        if($email_ids !='' && count($email_ids) > 0){
            $url  = site_url()."api/v1/mom/view?user_id=".$this->user_id."&mom_id=".$id;
            $data['mom_data'] = $this->callAPI("GET",$url,"",$this->Authorization);
            $task_list = $this->MomModel->getMomTaskList($id);
            $data['task_list'] = $task_list;
            $html = $this->load->view('mom/mom_pdf',$data,true);
            $array_arg = array("html"=>$html,"filename"=>$data['mom_data']->mom_no,"emailsend"=>"yes");
            $attachment = $this->Sitefunction->generatePdf($array_arg);
        
            foreach ($email_ids as $key => $value) {
                $email = $value;
                $subject = "TechFiles MOM pdf";
                $message = "<p>Hello,</p>";
                $message .= "<p>Pls find following attachment of MOM for techfiles.</p>";
                $res = $this->EmailModel->sendEmail($email,null,$subject,$message,null,$attachment,"pdf");
            }
            $this->session->set_flashdata('success', 'Email sent.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        $this->session->set_flashdata('error', 'Something went wrong.');
        redirect($_SERVER['HTTP_REFERER']);
    }
    
    public function sendpublicURLtootherPEmail($id)
    {
        $publicurl = $this->input->post("url");
        $email_ids = $this->input->post("email_ids");
        $mom_id = $id;
        if($email_ids !='' && count($email_ids) > 0){
            $login_user = $this->CommonConnectionModel->getIdWiseData("users","user_id",$this->user_id);
            foreach ($email_ids as $key => $value) {
                $email = $value;
                $noti_arg = array("user_id"=>$this->user_id,"email"=>$value,"name"=>$login_user->firstname." ".$login_user->lastname,"mom_no"=>$mom_id,"publicurl"=>$publicurl);
                    $this->EmailModel->sendEmailTootherperson($noti_arg);
                 $insert_vendor = array("person_id"=>"0","person_type"=>"Vendor_3p","person_name"=>$email,"mom_id"=>$id,"flag"=>"1","created_at"=>CURRENT_DATETIME);
                $person_id = $this->Sitefunction->insertData("mom_persons",$insert_vendor);
                //$res = $this->EmailModel->sendEmail($email,null,$subject,$message,null,$attachment,"pdf");
            }
            $this->session->set_flashdata('success', 'Email sent.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        $this->session->set_flashdata('error', 'Something went wrong.');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function momTaskByMeView($mom_id)
    {
        if ($this->session->userdata("is_user_logged_in")['USER_ROLE'] == 1) {   
            redirect('/', 'refresh');die();
        }
            
        $mom_data = $this->Sitefunction->getIdWiseData("mom_data","mom_id",$mom_id);
        if($mom_data == '') { 
            redirect($_SERVER['HTTP_REFERER']);die();
        }

        $data['mom_id'] = $mom_id;
        $task_list = $this->MomModel->getMomTaskList($mom_id);
        $data['task_list'] = $task_list;
        $url  = site_url()."api/v1/mom/view?user_id=".$this->user_id."&mom_id=".$mom_id;
        $data['mom_data'] = $this->callAPI("GET",$url,"",$this->Authorization);
    
        $data['user_list'] = $this->MomModel->UserListMOM($this->company_id);
        $this->load->view('mom/task/mom_task_byme_view',$data);
    }

    public function momTaskByMeInsert()
    {
        $mom_id = $this->input->post("mom_id");
        $mom_responsibility_id = $this->input->post("mom_responsibility_id");
        $mom_task_question = $this->input->post("mom_task_question");
        $mom_task_targetdate = $this->input->post("mom_task_targetdate");
        
      
        if($mom_responsibility_id =='' || count($mom_responsibility_id) == 0 || $mom_id =='' || $mom_task_question =='' || count($mom_task_question) == 0)
        {
            redirect($_SERVER['HTTP_REFERER']);die();
        }

        $mom_responsibility_id = is_array($mom_responsibility_id) ? array_filter($mom_responsibility_id) : [];

        $login_user = $this->CommonConnectionModel->getIdWiseData("users","user_id",$this->user_id);
        $mom_data = $this->Sitefunction->getIdWiseData("mom_data","mom_id",$mom_id);

        foreach ($mom_responsibility_id as $key => $value) {
            if(filter_var($value, FILTER_VALIDATE_EMAIL))
            { 
                $data_insert = array(
                                    "user_id"=>$this->user_id,
                                    "mom_id"=>$mom_id,
                                    "task_responsibility_id"=>'0',
                                    "vendor_email"=>$value,
                                    "mom_task_targetdate"=>isset($mom_task_targetdate[$key]) && $mom_task_targetdate[$key] !='' ? $mom_task_targetdate[$key] : '',
                                    "mom_task_question"=>isset($mom_task_question[$key]) && $mom_task_question[$key] !='' ? $mom_task_question[$key] : '',
                                );
            }
            else
            {
                $data_insert = array(
                                    "user_id"=>$this->user_id,
                                    "mom_id"=>$mom_id,
                                    "task_responsibility_id"=>$value,
                                    "mom_task_targetdate"=>isset($mom_task_targetdate[$key]) && $mom_task_targetdate[$key] !='' ? $mom_task_targetdate[$key] : '',
                                    
                                    "mom_task_question"=>isset($mom_task_question[$key]) && $mom_task_question[$key] !='' ? $mom_task_question[$key] : '',
                                );
            }

            if(isset($_FILES['mom_task_file']) && $_FILES['mom_task_file'] !='' && $_FILES['mom_task_file']['name'][$key] !='')
            {   
                $files = $_FILES; 
                $_FILES['mom_task_file']['name'] = $files['mom_task_file']['name'][$key];
                $_FILES['mom_task_file']['type']= $files['mom_task_file']['type'][$key];
                $_FILES['mom_task_file']['tmp_name']= $files['mom_task_file']['tmp_name'][$key];
                $upload_path = TASK_IMAGE_PATH;
                $data_insert['mom_task_image'] = $this->ImageUpload->file_upload($upload_path,'mom_task_file');
            }                     
            $data_insert['created_at'] = CURRENT_DATETIME;
            $mom_task_id = $this->Sitefunction->insertData("mom_tasks",$data_insert);
            
            /* Send Notification for metting employee */
            if(filter_var($value, FILTER_VALIDATE_EMAIL))
            { 
                $noti_arg = array("user_id"=>$this->user_id,"task_responsibility_id"=>"0","vendor_email"=>$value, "name"=>$login_user->firstname." ".$login_user->lastname,"mom_task_id"=>$mom_task_id,"mom_no"=>$mom_data->mom_no);
            }
            else
            {
                $noti_arg = array("user_id"=>$this->user_id,"task_responsibility_id"=>$value,"name"=>$login_user->firstname." ".$login_user->lastname,"mom_task_id"=>$mom_task_id,"mom_no"=>$mom_data->mom_no);
                $this->EmailModel->sendEmailToMeetingTaskUser($noti_arg);
                $this->NotificationModel->sendNotificationMeetingTaskUser($noti_arg);
            }
            
            
            /* end */
        }
        
        if($mom_task_id == '')
        {
            redirect($_SERVER['HTTP_REFERER']);die();
        }
        if(isset($_POST['task_insertfrom']) && $_POST['task_insertfrom'] == "mom_insert"){
            redirect('admin/mom/list');die();
        }
        redirect($_SERVER['HTTP_REFERER']);
        
    }
    public function momTaskToMeAInsertView($mom_task_id)
    {
        $mom_data = $this->Sitefunction->getIdWiseData("mom_tasks","mom_task_id",$mom_task_id);
        if($mom_data == '') {
            redirect($_SERVER['HTTP_REFERER']);die();
        }

        $data['mom_task_id'] = $mom_task_id;
        $data['mom_data'] = $mom_data;

        /* General Form Answer */
        //$array_arg = array("task_type"=>"mom","task_id"=>$mom_task_id);
        //$data['taskform_answer'] = $this->GeneralTaskFormModel->taskFormFieldAnswerApi($array_arg);
        /* end */
        
        $this->load->view('mom/task/mom_task_tome_insertview',$data);
    }
    
    /* ======================= User flow ========================= */

    public function momView($mom_id)
    {
        $url  = site_url()."api/v1/mom/view?user_id=".$this->user_id."&mom_id=".$mom_id;
        $data['mom_data'] = $this->callAPI("GET",$url,"",$this->Authorization);
        $data['user_list'] = $this->MomModel->UserListMOM($this->company_id);

        if($data['mom_data'] == '') {
            redirect($_SERVER['HTTP_REFERER']);die();
        }

        $task_list = $this->MomModel->getMomTaskList($mom_id);
        $data['task_list'] = $task_list;
        $task_list_vendors = $this->MomModel->getMomTaskListvendor($mom_id);
        $data['task_list_vendors'] = $task_list_vendors;
        
        $this->load->view('mom/mom_view',$data);
    }

    public function momTaskToMeList()
    {
        $url  = site_url()."api/v1/mom/task/tome/list?user_id=".$this->user_id."&module_id=".$this->module_id;
        $data['mom_list'] = $this->callAPI("GET",$url,"",$this->Authorization);
        $this->load->view('mom/task/mom_task_tome_list',$data);
    }
    
    public function momTaskToMeView($mom_id)
    {
        $url  = site_url()."api/v1/mom/task/tome/view?user_id=".$this->user_id."&mom_id=".$mom_id;
        $data['mom_data'] = $this->callAPI("GET",$url,"",$this->Authorization);
        $this->load->view('mom/task/mom_task_tome_view',$data);
    }

    public function momTaskToMeInsert()
    {
        $mom_task_id = $this->input->post("mom_task_id");
        $mom_task_remark = $this->input->post("mom_task_remark");
        $mom_task_completeddate = $this->input->post("mom_task_completeddate");
        $mom_task_status = $this->input->post("mom_task_status");
        $refferal_url = $this->input->post("referal_url");
        
        $post_data = array("mom_task_id"=>$mom_task_id,"user_id"=>$this->user_id,"mom_task_remark"=>$mom_task_remark,"mom_task_completeddate"=>$mom_task_completeddate,"mom_task_status"=>$mom_task_status);
        if ( strstr( $referal_url, 'admin/mom/task/tome/view' ) ) {
            $refferal_url = 'admin/mom/task/tome/list';
        }
        
        $url  = site_url()."api/v1/mom/task/tome/insert";
        $api_response = $this->callAPI("POST",$url,$post_data,$this->Authorization);
        if($api_response !=''){
            $this->session->set_flashdata('success', 'Task Completed Successfully');
            redirect($refferal_url);die();
        }
        $this->session->set_flashdata('error', 'Something went wrong.');
        redirect($_SERVER['HTTP_REFERER']);
    }
    
    public function momTaskToMeAInsertViewVendor($mom_task_id)
    {
        $mom_data = $this->Sitefunction->getIdWiseData("mom_tasks","mom_task_id",$mom_task_id);
        if($mom_data =='') {
            redirect($_SERVER['HTTP_REFERER']);die();
        }

        $data['mom_task_id'] = $mom_task_id;
        $data['mom_data'] = $mom_data;
        $this->load->view('mom/task/mom_task_tome_insertview_vendor',$data);
    }
    
    public function momVendorTaskToMeInsert()
    {
        $mom_task_id = $this->input->post("mom_task_id");
        $mom_task_remark = $this->input->post("mom_task_remark");
        $mom_task_completeddate = $this->input->post("mom_task_completeddate");
        $mom_task_status = $this->input->post("mom_task_status");
        $post_data = array("mom_task_id"=>$mom_task_id,"user_id"=>$this->user_id,"mom_task_remark"=>$mom_task_remark,"mom_task_completeddate"=>$mom_task_completeddate,"mom_task_status"=>$mom_task_status);

        $Authorization = '';
        $url  = site_url()."api/v1/mom/vendortask/tome/insert";
        $api_response = $this->callAPI("POST",$url,$post_data,$Authorization);
        if($api_response !=''){
            $this->session->set_flashdata('success', 'Task Submitted Successfully');
            redirect('admin/vendor_mom_report');die();
        }
        $this->session->set_flashdata('error', 'Something went wrong.');
        redirect($_SERVER['HTTP_REFERER']);
    }
    
    public function insertvendoremail()
    {
        $email_id = $this->input->get("email_id");
        $r_mom_id = $this->input->get("r_mom_id");
        // ex . 1
        if($email_id =='') {
            echo "";die();
        }

        $data_insert['created_at'] = CURRENT_DATETIME;
        $data_insert['vendor_email'] = $email_id;
        $data_insert['temp_mom_id'] = $r_mom_id;       
        $mom_task_id = $this->Sitefunction->insertData("mom_vendor_temp",$data_insert);
        echo json_encode($mom_task_id);
    }

    public function vendoremailList()
    {
        $r_mom_id = $this->input->get("id");// ex . 1
        if($r_mom_id ==''){ 
            echo "";die();
        }

        $vendor_list = $this->Sitefunction->getIdWiseDataAllData("mom_vendor_temp","id",$r_mom_id);
        echo json_encode($vendor_list);
    }

    public function MomReport()
    {
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {   
            $email_id = $this->input->get("email");
            $emails = is_array($email_id) ? array_filter($email_id) : [];
            $fromdate = date("Y-m-d", strtotime("-1 months"));
            $todate =  date("Y-m-d");
            
            $email = implode(',', $emails);

                    $subject = "MOM  Report";

                    $message = "<p>Hello,</p>";

                    $array_arg = array("company_id"=>$this->company_id,"user_id"=>$this->user_id,"module_id"=>$this->module_id,"fromdate"=>$fromdate,"todate"=>$todate);
                    $mom_list = $this->MomModel->getMomListdatewise($array_arg);
                   
                   $prefix_data = $this->Sitefunction->getIdWiseData("module_prefix","module_id",$this->module_id);
                   $module_prefix = $prefix_data->prefix;

                   if($mom_list)
                      { 
                            $message.= "<p>Pls find following MOM Report</p>";
 
                            $message.= "<html>".
                                        "<head>".
                                        "</head>".
                                        "<body>".
                                        "<table width='100%' border='1px' cellspacing='0px'>".
                                        "<tr>".
                                         "<th align='left' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Subject</th>".
                                        // "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>MOM Prefix</th>".
                                        "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Meeting Date</th>".
                                        "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Percent Completion</th>".
                                        "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Task Created</th>".
                                        "<th align='right' bgcolor='#50F6BC'   style=' font-weight:bold; padding:5px;'>Task Completed</th>".
                                        "</tr>";
                           $total_task_created = [];
                              $total_task_completed = [];

                        foreach($mom_list as $key => $value) {

                             $completed_task = [];
                              $com = '0'; 
                              $total = '0';  
                              $mom_id = $value->mom_id;
                              $tasklist = $this->Sitefunction->getIdWiseDataAllData("mom_tasks","mom_id",$mom_id);
                              if($tasklist){
                             $total = count($tasklist);
                              foreach($tasklist as $key => $data) {
                                  
                                  $task = $data->mom_task_status;
                                  $total_task_created[] = $task;
                                  if($task == '1')
                                   {
                                 $completed_task[] = $task;
                                  $com = count($completed_task);
                                  $total_task_completed[]= $com;
                                   }
                                 
                              }


                               $com_percent = round(($com * 100) / $total) . '%'; 
                              }

                        $message.= "<tr>".
                        "<td align='center' style='padding:5px;'>".$value->mom_subject."</td>".
                        "<td align='right' style='padding:5px;'>".date("d M, Y",strtotime($value->mom_date))."</td>";

                        if($com_percent == '100%')
                              { 
                                 $message.= "<td align='right' style='padding:5px;'><p style='color:green'>".$com_percent."</p></td>";
                                 
                             }
                        else if ($com_percent == '0%') {

                            $message.= "<td align='right' style='padding:5px;'><p style='color:red'>".$com_percent."</p></td>";
                                 
                              }
                              else
                              {
                                 $message.= "<td align='right' style='padding:5px;'><p style='color:blue'>".$com_percent."</p></td>";
                              } 

                       $message.= "<td align='right' style='padding:5px;'>".$total."</td>".
                        "<td align='right' style='padding:5px;'>".$com."</td>";
                        
                        
                       $message.= "</tr>";
                    }

                            $message.= "</table>".
                                       "</body>".
                                       "</html>";
                            $message.= "<br>Thanks";

                             }
                           else
                             {
                               $message.= "No Data Found !";
                             }
                            $res = $this->EmailModel->sendEmail($email, null, $subject, $message);

                            if($res)
                            {
                            echo "Email send successfully";
                            }
                            else
                            {
                            echo "error";
                            }
                    redirect('admin/mom/list');
        }
        else
        {
            redirect('/', 'refresh');
        }
    } 

    public function momTaskInsert()
    {
        $mom_id = $this->input->post("mom_id");
        $mom_responsibility_id = $this->input->post("mom_task_person_name");
        $mom_task_question = $this->input->post("mom_task_question");
        $mom_task_targetdate = $this->input->post("mom_task_targetdate");

        if($mom_responsibility_id =='' || count($mom_responsibility_id) == 0 || $mom_id =='' || $mom_task_question =='' || count($mom_task_question) == 0) {
            redirect($_SERVER['HTTP_REFERER']);die();
        }

        $mom_responsibility_id = is_array($mom_responsibility_id) ? array_filter($mom_responsibility_id) : [];
        $login_user = $this->CommonConnectionModel->getIdWiseData("users","user_id",$this->user_id);
        $mom_data = $this->Sitefunction->getIdWiseData("mom_data","mom_id",$mom_id);
        foreach ($mom_responsibility_id as $key => $value) {

            if(filter_var($value, FILTER_VALIDATE_EMAIL))
             { 
               $data_insert = array(
                "user_id"=>$this->user_id,
                "mom_id"=>$mom_id,
                "task_responsibility_id"=>'0',
                "vendor_email"=>$value,
                "mom_task_targetdate"=>isset($mom_task_targetdate[$key]) && $mom_task_targetdate[$key] !='' ? $mom_task_targetdate[$key] : '',
                "mom_task_question"=>isset($mom_task_question[$key]) && $mom_task_question[$key] !='' ? $mom_task_question[$key] : '',
            );
             }
             else
             {  

                $value_ex = explode("####", $value);
                $person_id = isset($value_ex[0]) ? $value_ex[0] : 0;

                $data_insert = array(
                "user_id"=>$this->user_id,
                "mom_id"=>$mom_id,
                "task_responsibility_id"=>$person_id,
                "mom_task_targetdate"=>isset($mom_task_targetdate[$key]) && $mom_task_targetdate[$key] !='' ? $mom_task_targetdate[$key] : '',
                
                "mom_task_question"=>isset($mom_task_question[$key]) && $mom_task_question[$key] !='' ? $mom_task_question[$key] : '',
            );
             }

          if(isset($_FILES['mom_task_file']) && $_FILES['mom_task_file'] !='' && $_FILES['mom_task_file']['name'][$key] !='')
            {   
                 $files = $_FILES; 
              $_FILES['mom_task_file']['name'] = $files['mom_task_file']['name'][$key];
              $_FILES['mom_task_file']['type']= $files['mom_task_file']['type'][$key];
              $_FILES['mom_task_file']['tmp_name']= $files['mom_task_file']['tmp_name'][$key];
                $upload_path = TASK_IMAGE_PATH;
                $data_insert['mom_task_image'] = $this->ImageUpload->file_upload($upload_path,'mom_task_file');
            }                     
            $data_insert['created_at'] = CURRENT_DATETIME;

           // print_r($data_insert); die;
            
            $mom_task_id = $this->Sitefunction->insertData("mom_tasks",$data_insert);
            
            /* Send Notification for metting employee */
            if(filter_var($value, FILTER_VALIDATE_EMAIL))
             { 
                $noti_arg = array("user_id"=>$this->user_id,"task_responsibility_id"=>"0","vendor_email"=>$value, "name"=>$login_user->firstname." ".$login_user->lastname,"mom_task_id"=>$mom_task_id,"mom_no"=>$mom_data->mom_no);
             }
             else
             {
                $noti_arg = array("user_id"=>$this->user_id,"task_responsibility_id"=>$person_id,"name"=>$login_user->firstname." ".$login_user->lastname,"mom_task_id"=>$mom_task_id,"mom_no"=>$mom_data->mom_no);
                $this->EmailModel->sendEmailToMeetingTaskUser($noti_arg);
                $this->NotificationModel->sendNotificationMeetingTaskUser($noti_arg);
             }
            
            
            /* end */
        }
        
        if($mom_task_id == '') { 
            redirect($_SERVER['HTTP_REFERER']);die();
        }

        $this->session->set_flashdata('success', 'Task Added Successfully');
        redirect('admin/mom/list');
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

        // EXECUTE:
        $result = curl_exec($curl);
        //print_r($result);die();
        if(!$result){die("Connection Failure");}
        curl_close($curl);
        
        if($result !=''){
            $result_data = json_decode($result);
            if($result_data->status == 'success'){
                return $result_data->Root;
            }else{
                return array();
            }
        }else{
            return array();
        }
    }

}

?>