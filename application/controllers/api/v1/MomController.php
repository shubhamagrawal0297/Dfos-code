<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class MomController extends REST_Controller {

    public function __construct()
    {  
        parent::__construct();
        $this->load->model('MomModel');
        $this->load->model('EmailModel');
        $this->load->model('ImageUpload');
        $techfiles = array();
    }

    function is_json($string,$return_data = false) {
        $data = json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE) ? ($return_data ? $data : TRUE) : FALSE;
    }
    
   public function momVendorTaskToMeInsert_post()
    {
        $user_id = trim($this->input->post("user_id"));
        $mom_task_id = trim($this->input->post("mom_task_id"));
        $mom_task_remark = trim($this->input->post("mom_task_remark"));
        $mom_task_completeddate = trim($this->input->post("mom_task_completeddate"));
        $mom_task_status = trim($this->input->post("mom_task_status"));

        if(isset($user_id) && $user_id !='' && $mom_task_id !='' && $mom_task_remark !='')
        {
            $headers = $this->input->request_headers();

               
                    $mom_task_status = $mom_task_status !='' ? $mom_task_status : 1;

                    $insert_task = array(
                        "mom_task_remark"=>$mom_task_remark,
                        "mom_task_status"=>$mom_task_status,
                        "mom_task_completeddate"=>$mom_task_completeddate ? $mom_task_completeddate : '0000-00-00',
                        "task_submitted_date"=>CURRENT_DATETIME
                    );
                    
                    $inserted_id = $this->Sitefunction->updateData("mom_tasks","mom_task_id",$mom_task_id,$insert_task);
                    
                    if($inserted_id)
                    {
                        $status = "success";
                        $message = "Task assigned Successfully.";
                        $techfiles = array($inserted_id);
                    }
                    else
                    {
                        $status = "error";
                        $message = "Something went wrong.";
                        $techfiles = array(); 
                    }
                
        }
        else
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
        }
        
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    public function momList_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $module_id = trim($this->input->get("module_id"));
        
        if(isset($user_id) && $user_id !='' && $module_id)
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {   
                    $array_arg = array("user_id"=>$user_id,"company_id"=>$decodedToken->company_id,"module_id"=>$module_id);
                    $mom_list = $this->MomModel->getMomListApi($array_arg);
                    
                    if(isset($mom_list) && $mom_list !='false' && !empty($mom_list))
                    {
                        $data = array();

                        foreach ($mom_list as $key => $value) {
                            $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->user_id);
                            $value->assigned_by = $user_data !='' ? $user_data->firstname." ".$user_data->lastname : '';
                            $data[] = $value;
                        }

                        $status = "success";
                        $message = "Record found Successfully.";
                        $techfiles = $data;
                    }
                    else
                    {
                        $status = EMPTY_STATUS;
                        $message = "Record not found.";
                        $techfiles = array(); 
                    }
                }
                else
                {
                    $status = "invalid";
                    $message = SESSION_EXPIRE_MSG;
                    $techfiles = array();
                }
            }
            else
            {
                $status = "header request failed";
                $message = '';
                $techfiles =  array();
            }
        }
        else
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
        }
        
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function momView_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $mom_id = trim($this->input->get("mom_id"));
        
        if(isset($user_id) && $user_id !='' && $mom_id !='')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];   
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {   
                    $mom_data = $this->MomModel->getMomViewApi($mom_id);
                    
                    if(isset($mom_data) && $mom_data !='false' && !empty($mom_data))
                    {
                        $mom_data->mom_start_time = date("g:i a", strtotime($mom_data->mom_start_time));
                        $mom_data->mom_end_time = date("g:i a", strtotime($mom_data->mom_end_time));
                        $mom_data->mom_date = date("d M, Y",strtotime($mom_data->mom_date));

                        $employee_list = $this->MomModel->getMomPersonsList($mom_id,"Employee");
                        $mom_data->employee_list = $employee_list;

                        $vendor_3p_list = $this->MomModel->getMomVendorPersonsList($mom_id,"Vendor_3p");
                        $mom_data->vendor_3p_list = $vendor_3p_list;

                        $status = "success";
                        $message = "Record found Successfully.";
                        $techfiles = $mom_data;
                    }
                    else
                    {
                        $status = EMPTY_STATUS;
                        $message = "Record not found.";
                        $techfiles = (object)$user_id;
                    }
                }
                else
                {
                    $status = "invalid";
                    $message = SESSION_EXPIRE_MSG;
                    $techfiles = (object)$user_id;
                }
            }
            else
            {
                $status = "header request failed";
                $message = '';
                $techfiles =  (object)$user_id;
            }
        }
        else
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = (object)$user_id;
        }
        
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function vendormomView_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $mom_id = trim($this->input->get("mom_id"));
        
        if(isset($user_id) && $user_id !='' && $mom_id !='')
        {
            $headers = $this->input->request_headers();
            
                    $mom_data = $this->MomModel->getMomViewApi($mom_id);
                    
                    if(isset($mom_data) && $mom_data !='false' && !empty($mom_data))
                    {
                        $mom_data->mom_start_time = date("g:i a", strtotime($mom_data->mom_start_time));
                        $mom_data->mom_end_time = date("g:i a", strtotime($mom_data->mom_end_time));
                        $mom_data->mom_date = date("d M, Y",strtotime($mom_data->mom_date));

                        $employee_list = $this->MomModel->getMomPersonsList($mom_id,"Employee");
                        $mom_data->employee_list = $employee_list;

                        $vendor_3p_list = $this->MomModel->getMomPersonsList($mom_id,"Vendor_3p");
                        $mom_data->vendor_3p_list = $vendor_3p_list;

                        $status = "success";
                        $message = "Record found Successfully.";
                        $techfiles = $mom_data;
                    }
                    else
                    {
                        $status = EMPTY_STATUS;
                        $message = "Record not found.";
                        $techfiles = (object)$user_id;
                    }
        }
        else
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = (object)$user_id;
        }
        
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function momTaskToMeList_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $module_id = trim($this->input->get("module_id"));
        
        if(isset($user_id) && $user_id !='' && $module_id)
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {   
                    $array_arg = array("user_id"=>$user_id,"company_id"=>$decodedToken->company_id,"module_id"=>$module_id);
                    $mom_list = $this->MomModel->getMomTaskTomeListApi($array_arg);
                    
                    if(isset($mom_list) && $mom_list !='false' && !empty($mom_list))
                    {
                        $data = array();

                        foreach ($mom_list as $key => $value) {

                            $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->user_id);
                            $value->assigned_by = $user_data !='' ? $user_data->firstname." ".$user_data->lastname : '';


                            $status_task_data = $this->MomModel->checkTaskStatus($value->mom_id,$user_id);

                            $status_task = $status_task_data->mom_task_status !='' ? explode(',', $status_task_data->mom_task_status) : array();
                            if(in_array(0, $status_task)){
                                $mom_task_status = "Pending";
                            }else if(in_array(2, $status_task)){
                                $mom_task_status = "WIP";
                            }else if(in_array(1, $status_task)){
                                $mom_task_status = "Completed";
                            }else{
                                $mom_task_status = "Pending";
                            }
                            $value->mom_task_status = $mom_task_status;

                            $data[] = $value;
                        }

                        $status = "success";
                        $message = "Record found Successfully.";
                        $techfiles = $data;
                    }
                    else
                    {
                        $status = EMPTY_STATUS;
                        $message = "Record not found.";
                        $techfiles = array(); 
                    }
                }
                else
                {
                    $status = "invalid";
                    $message = SESSION_EXPIRE_MSG;
                    $techfiles = array();
                }
            }
            else
            {
                $status = "header request failed";
                $message = '';
                $techfiles =  array();
            }
        }
        else
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
        }
        
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function momTaskToMeView_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $mom_id = trim($this->input->get("mom_id"));
        
        if(isset($user_id) && $user_id !='' && $mom_id !='')
        {
            $headers = $this->input->request_headers();
             //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization']; 
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {   
                    $mom_data = $this->MomModel->getMomTaskToMeViewApi($mom_id,$user_id);
                    
                    if(isset($mom_data) && $mom_data !='false' && !empty($mom_data))
                    {
                        $data = array();

                        foreach ($mom_data as $key => $value) {
                            if($value->mom_task_status == 0){
                                $value->mom_task_status = "Pending";
                            }else if($value->mom_task_status == 2){
                                $value->mom_task_status = "WIP";
                            }else{
                                $value->mom_task_status = "Completed";
                            }

                            $data[] = $value;
                        }

                        $status = "success";
                        $message = "Record found Successfully.";
                        $techfiles = $data;
                    }
                    else
                    {
                        $status = EMPTY_STATUS;
                        $message = "Record not found.";
                        $techfiles = (object)$user_id;
                    }
                }
                else
                {
                    $status = "invalid";
                    $message = SESSION_EXPIRE_MSG;
                    $techfiles = (object)$user_id;
                }
            }
            else
            {
                $status = "header request failed";
                $message = '';
                $techfiles =  (object)$user_id;
            }
        }
        else
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = (object)$user_id;
        }
        
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function momTaskToMeInsert_post()
    {
        $user_id = trim($this->input->post("user_id"));
        $mom_task_id = trim($this->input->post("mom_task_id"));
        $mom_task_remark = trim($this->input->post("mom_task_remark"));
        $mom_task_completeddate = trim($this->input->post("mom_task_completeddate"));
        $mom_task_status = trim($this->input->post("mom_task_status"));

        if(isset($user_id) && $user_id !='' && $mom_task_id !='' && $mom_task_remark !='')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {     
                    $mom_task_status = $mom_task_status !='' ? $mom_task_status : 1;

                    $insert_task = array(
                        "mom_task_remark"=>$mom_task_remark,
                        "mom_task_status"=>$mom_task_status,
                        "mom_task_completeddate"=>$mom_task_completeddate ? $mom_task_completeddate : '0000-00-00',
                        "task_submitted_date"=>CURRENT_DATETIME
                    );
                    
                    $inserted_id = $this->Sitefunction->updateData("mom_tasks","mom_task_id",$mom_task_id,$insert_task);
                    
                    if($inserted_id)
                    {
                        $status = "success";
                        $message = "Task assigned Successfully.";
                        $techfiles = array($inserted_id);
                    }
                    else
                    {
                        $status = "error";
                        $message = "Something went wrong.";
                        $techfiles = array(); 
                    }
                }
                else
                {
                    $status = "invalid";
                    $message = SESSION_EXPIRE_MSG;
                    $techfiles = array();
                }
            }
            else
            {
                $status = "header request failed";
                $message = '';
                $techfiles =  array();
            }
        }
        else
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
        }
        
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    
     
    public function momInsert_post()
    {   
        $user_id = trim($this->input->post("user_id"));
        //$mom_task_file = trim($this->input->post("mom_task_file"));
        $mom_data_json = trim($this->input->post("mom_data_json"));

        if(isset($user_id) && $user_id !='' && $mom_data_json !='')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {     
                    if($this->is_json($mom_data_json)){

                       $mom_data_array = json_decode($mom_data_json);
                       //$mom_task_file = json_decode($mom_task_file_json);
                        
                          $task_image = '';   
                               if(isset($_FILES['mom_task_file']) && $_FILES['mom_task_file'] !='')
                                {
                                 $upload_path = TASK_IMAGE_PATH;
                                 $task_image = $this->ImageUpload->file_upload($upload_path,'mom_task_file');

                                } 
                                 
                        
                        foreach ($mom_data_array as $key => $value) {

                            $data_insert = array(
                            "module_id"=>$value->module_id,
                            "plant_id"=> $value->plant_id ? $value->plant_id : 0,
                            "department_id"=> $value->department_id ? $value->department_id : 0,
                            "location_id"=> $value->location_id ? $value->location_id : 0,
                            "subresource_id"=> $value->subresource_id ? $value->subresource_id : 0,
                            "user_id"=>$user_id,
                            "mom_no"=>$value->mom_no,
                            "meeting_type"=>$value->meeting_type,
                            "mom_subject"=>$value->mom_subject,
                            "mom_description"=>$value->mom_description,
                            "mom_date"=>$value->mom_date,
                            "mom_start_time"=>$value->mom_start_time,
                            "mom_end_time"=>$value->mom_end_time,
                            "mom_location"=>$value->mom_location,
                            'created_at'=>CURRENT_DATETIME
                           );
                            $inserted_id = $this->Sitefunction->insertData("mom_data",$data_insert);
                            
                            /* Delete Temp Vendor start */
                            if($value->mom_persons_temp_id != '')
                          {
                            $deleted_id = $this->Sitefunction->deleteData("mom_vendor_temp","temp_mom_id",$value->mom_persons_temp_id);     
                           }
                           /* Delete Temp Vendor end */
                            $mom_employee = $value->mom_employee;
                            $login_user = $this->CommonConnectionModel->getIdWiseData("users","user_id",$user_id);

                          if($inserted_id && $mom_employee != '')
                          {
                                foreach ($mom_employee as $key => $row)
                                 {
                                    $emp_data_insert = array(
                                    'person_id'   => $row->person_id,
                                    'person_type'    => $row->person_type,
                                    'person_name'    => $row->person_name,
                                    'mom_id'=>$inserted_id,
                                    'created_at'=>CURRENT_DATETIME
                                );
                                $emp_inserted_id = $this->Sitefunction->insertData("mom_persons",$emp_data_insert);
                                $person_id = $row->person_id; 
                                $noti_arg = array("user_id"=>$user_id,"person_id"=>$person_id,"name"=>$login_user->firstname." ".$login_user->lastname,"mom_id"=>$inserted_id);
                                $this->EmailModel->sendEmailToMeetingEmployee($noti_arg);

                                 }
                          }
                            $vendor_third_person = $value->vendor_third_person;

                          if($inserted_id && $vendor_third_person != '')
                          {  
                                foreach ($vendor_third_person as $key => $row1)
                                 {
                                    $vendor_data_insert = array(
                                    'person_id'   => $row1->person_id,
                                    'person_type'    => $row1->person_type,
                                    'person_name'    => $row1->person_name,
                                    'mom_id'=>$inserted_id,
                                    'created_at'=>CURRENT_DATETIME
                                );
                                

                                $vendor_inserted_id = $this->Sitefunction->insertData("mom_persons",$vendor_data_insert);

                                $publicurl = site_url()."vendorlogin/".$inserted_id;        
        
                                $login_user = $this->CommonConnectionModel->getIdWiseData("users","user_id",$user_id);
                               $email = $row1->person_name; 
                               $noti_arg = array("user_id"=>$user_id,"email"=>$email,"name"=>$login_user->firstname." ".$login_user->lastname,"mom_id"=>$inserted_id,"publicurl"=>$publicurl,"module_id"=>$value->module_id);
                                $this->EmailModel->sendEmailTootherperson($noti_arg);
                                 }
                          }
                        $mom_task_responsibility = $value->mom_task_responsibility;

                        if($inserted_id && $mom_task_responsibility != '')
                          {    

                                foreach ($mom_task_responsibility as $key => $row2)
                                 { 

                                    $responsibility_id = $row2->task_responsibility_id;

                                // if($mom_task_file[$key]) && $mom_task_file[$key] !='')
                                // {
                                //   $filename = $mom_task_file['name'][$key]);
                                //   $tmpfile =  $mom_task_file['tmp_name'][$key];
                                //   //$_FILES['mom_task_file']['type'][$key]  
                                //  $upload_path = TASK_IMAGE_PATH;
                                //  $task_image = $this->ImageUpload->file_upload($upload_path,$filename,$tmpfile);

                                //  }
                                            
                                     if(filter_var($responsibility_id, FILTER_VALIDATE_EMAIL))
                                     { 
                                       $task_data_insert = array(
                                        "user_id"=>$user_id,
                                        "mom_id"=>$inserted_id,
                                        "task_responsibility_id"=>'0',
                                        "vendor_email"=>$responsibility_id,
                                        "mom_task_targetdate"=>$row2->mom_task_targetdate,
                                        "mom_task_question"=>$row2->mom_task_question,
                                        "mom_task_image"=>$row2->mom_task_image,
                                      );
                                     }
                                     else
                                     {
                                        $task_data_insert = array(
                                        "user_id"=>$user_id,
                                        "mom_id"=>$inserted_id,
                                        "task_responsibility_id"=>$responsibility_id,
                                        "mom_task_targetdate"=>$row2->mom_task_targetdate,
                                        "mom_task_question"=>$row2->mom_task_question,
                                        "mom_task_image"=>$row2->mom_task_image,
                                       );
                                     }

                                 $task_data_insert['created_at'] = CURRENT_DATETIME;
                                $task_inserted_id = $this->Sitefunction->insertData("mom_tasks",$task_data_insert);

                                if(filter_var($responsibility_id, FILTER_VALIDATE_EMAIL))
                                    { 
                                       $noti_arg = array("user_id"=>$user_id,"task_responsibility_id"=>"0","vendor_email"=>$responsibility_id, "name"=>$login_user->firstname." ".$login_user->lastname,"mom_task_id"=>$task_inserted_id,"mom_no"=>$inserted_id);
                                    }
                                      else
                                    {
                                       $noti_arg = array("user_id"=>$user_id,"task_responsibility_id"=>$responsibility_id,"name"=>$login_user->firstname." ".$login_user->lastname,"mom_task_id"=>$task_inserted_id,"mom_no"=>$inserted_id);
                                       $this->EmailModel->sendEmailToMeetingTaskUser($noti_arg);
                                       $this->NotificationModel->sendNotificationMeetingTaskUser($noti_arg);
                                    }

                                 }
                          }

                    }
                    if($inserted_id)
                    {
                        $status = "success";
                        $message = "Mom data inserted Successfully.";
                        $techfiles = array($inserted_id);
                    }
                    else
                    {
                        $status = "error";
                        $message = "Something went wrong.";
                        $techfiles = array(); 
                    }
                  }else{
                        $status = "error";
                        $message = "Something went wrong with json.";
                        $techfiles = array(); 
                    }
                }
                else
                {
                    $status = "invalid";
                    $message = SESSION_EXPIRE_MSG;
                    $techfiles = array();
                }
            }
            else
            {
                $status = "header request failed";
                $message = '';
                $techfiles =  array();
            }
        }
        else
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
        }
        
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    
    public function MomTaskImage_post()
    {
        $user_id = trim($this->input->post("user_id"));
        $task_id = trim($this->input->post("task_id"));
        $mom_task_image = trim($this->input->post("mom_task_image"));

        if(isset($user_id) && $user_id !='' && $task_id !='')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {  
                    
                    $mom_task_image = '';   
                    
                    if(isset($_FILES['mom_task_image']) && $_FILES['mom_task_image'] !='')
                    {
                        $upload_path = TASK_IMAGE_PATH;
                        $mom_task_image = $this->ImageUpload->file_upload($upload_path,'mom_task_image');
                    } 
                    
                    $insert_image = array(
                        "task_temp_image"=>$mom_task_image,
                        "user_id"=>$user_id,
                        "task_id"=>$task_id,
                        "created_at"=>CURRENT_DATETIME
                    );

                    $inserted_id = $this->Sitefunction->insertData("mom_task_temp_image",$insert_image);

                    if($inserted_id)
                    {
                        //$task_image_url = site_url().$upload_path.$mom_task_image;
                        $data = array("mom_task_image"=>$mom_task_image);
                        
                        $status = "success";
                        $message = "Task assigned Successfully.";
                        $techfiles = $data;
                    }
                    else
                    {
                        $status = "error";
                        $message = "Something went wrong.";
                        $techfiles = array(); 
                    }
                }
                else
                {
                    $status = "invalid";
                    $message = SESSION_EXPIRE_MSG;
                    $techfiles = array();
                }
            }
            else
            {
                $status = "header request failed";
                $message = '';
                $techfiles =  array();
            }
        }
        else
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
        }
        
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }        
}

?>