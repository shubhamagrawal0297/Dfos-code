<?php 

if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . '/libraries/REST_Controller.php';

class UserController extends REST_Controller {

	protected $table_users = 'users';

	public function __construct() 
	{  
		parent::__construct();
		$this->load->model('User');
        $this->load->model('Sitefunction');
        $this->load->model('EmailModel');
        $this->load->model('ImageUpload');
        $this->load->model('ModuleModel');
        $techfiles = array();
	}

	public function login_post()
    {
        header("Access-Control-Allow-Origin: *");
        $email = trim($this->input->post('email'));
        $password = trim($this->input->post('password'));
        $is_admin = trim($this->input->post('is_admin'));
        $device_type = trim($this->input->post('device_type'));
        $device_token = trim($this->input->post('device_token'));

        if (isset($email) && $email != '' && $password !='')
        {
            $password_en = $this->Sitefunction->encrypt($password);
            $res = $this->User->login_app($email, $password_en,$is_admin);
            
            if ($res)
            {   
                $res->company_base_url = "";

                if($res->company_id !=0){
                    $company_data = $this->Sitefunction->getIdWiseData("companies","company_id",$res->company_id);
                    if($company_data !='' && $company_data->company_status ==1){
                        $message = "Your Company Disabled by our admin";
                        $status = "error";
                        $techfiles = array();
                        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
                    }
                    if($company_data !='' && $company_data->valid_till != '0000-00-00'){
                        if(strtotime(date('Y-m-d')) > strtotime($company_data->valid_till)){
                            $message = "Validity Expired, Please Contact Admin for Renewal.";
                            $status = "error";
                            $techfiles = array();
                            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
                        }
                    }
                    $res->company_base_url = $company_data !='' ? $company_data->company_base_url : "";

                    unset($res->device_android);
                    unset($res->device_iphone);
                } 

                //@kiran@25092023 - Company-logo-pass
                $res->company_logo_url = "";
                $res->company_name = $company_data->company_name ?? "";
                if($company_data->company_logo && file_exists('uploads/company_logos/'.$company_data->company_logo)){
                    $res->company_logo_url = site_url()."uploads/company_logos/".$company_data->company_logo;
                }

                // Save Token
                //@kiran@21-6-2023 User must not log out from the app if they log in to the web
                $is_updatetoken = ($is_admin == 1 && $res->Authorization) ? false : true;
                if($is_updatetoken):
                    $tokenArg = array("user_id"=>$res->user_id,"email"=>$res->email,"timestamp"=>now(),"company_id"=>$res->company_id);
                    $token = $this->User->saveGenerateJwtToken($tokenArg);
                    $res->Authorization = $token;
                endif;
                
                $this->save_device_token($res->user_id,$device_type,$device_token);

                $res->user_avatar = $res->user_avatar !='' ? site_url().IMAGES_UPLOAD_DISPLAY_PATH."profile_pic/".$res->user_avatar : site_url().IMAGES_UPLOAD_DISPLAY_PATH."user_avatar_default.png";
                
                unset($res->password);
                
                $res->selected_module_detail = (object)array();
                if($res->selected_module_id){
                    $res->selected_module_detail = $this->Sitefunction->fetchData("modules",array("module_id"=>$res->selected_module_id,"deleted_at"=>"0000-00-00 00:00:00"),"module_id,module_name,module_type,selected_tab_id,selected_page_id")[0] ?? (object)array();
                    $res->selected_module_detail->app_labels = $this->ModuleModel->getModuleLabel($res->selected_module_id);
                }

                $status = "success";
                $message = "Login Successfully.";
                $techfiles = $res;
            }
            else
            {
                $res = $this->Sitefunction->getIdWiseData("users","email",$email);
                
                $res_temp = $this->Sitefunction->getIdWiseData("signup_temp","email",$email);
 
                $message = "Username or password does not match.";
                if($res->user_status == 1){
                    $message = "You are not allowed to login into app as your account has been disabled by admin.";    
                }
                elseif($res_temp != null && !$res){
                    $message = "Your account is inactive";  
                }

                $status = "invalid";
                $techfiles = (object)$email;
            }
        }
        else
        {
            $status = "incomplete";
            $message = "Please fill all the mandatory fields.";
            $techfiles = (object)$email;
        }

        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function login_postBackup_11102024()
    {
        header("Access-Control-Allow-Origin: *");
        $email = trim($this->input->post('email'));
        $password = trim($this->input->post('password'));
        $is_admin = trim($this->input->post('is_admin'));
        $device_type = trim($this->input->post('device_type'));
        $device_token = trim($this->input->post('device_token'));

        if (isset($email) && $email != '' && $password !='')
        {
            $password_en = $this->Sitefunction->encrypt($password);
            $res = $this->User->login_app($email, $password_en,$is_admin);
            
            if ($res)
            {    
                $res->company_base_url = "";

                if($res->company_id !=0){
                    $company_data = $this->Sitefunction->getIdWiseData("companies","company_id",$res->company_id);
                    if($company_data !='' && $company_data->company_status ==1){
                        $message = "Your Company Disabled by our admin";
                        $status = "error";
                        $techfiles = array();
                        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
                    }
                    if($company_data !='' && $company_data->valid_till != '0000-00-00'){
                        if(strtotime(date('Y-m-d')) > strtotime($company_data->valid_till)){
                            $message = "Validity Expired, Please Contact Admin for Renewal.";
                            $status = "error";
                            $techfiles = array();
                            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
                        }
                    }
                    $res->company_base_url = $company_data !='' ? $company_data->company_base_url : "";

                    unset($res->device_android);
                    unset($res->device_iphone);

                    //@gunjan@27092024 - Feature - User login 3 failed attempt lockout user for 10 minutes 
                    // Check if the user has been locked out due to failed attempts
                    if ($res->failed_attempts >= 3) {
                        $lockout_time = strtotime($res->last_failed_login);
                        $current_time = time();
                        $lockout_duration = 10 * 60; // 10 minutes in seconds

                        if (($current_time - $lockout_time) < $lockout_duration) {
                            $remaining_time = ($lockout_duration - ($current_time - $lockout_time)) / 60;
                            $message = 'Too many failed login attempts. Try again in ' . ceil($remaining_time) . ' minutes.';
                            $this->response(array('status'=>'error','message'=>$message,'Root'=>[]), 200);
                            return;
                        } else { 
                            // Reset failed attempts after lockout time expires
                            $this->User->reset_failed_attempts($res->user_id);
                        }
                    }
                    //@end
                } 

                //@kiran@25092023 - Company-logo-pass
                $res->company_logo_url = "";
                $res->company_name = $company_data->company_name ?? "";
                if($company_data->company_logo && file_exists('uploads/company_logos/'.$company_data->company_logo)){
                    $res->company_logo_url = site_url()."uploads/company_logos/".$company_data->company_logo;
                }

                // Save Token
                //@kiran@21-6-2023 User must not log out from the app if they log in to the web
                $is_updatetoken = ($is_admin == 1 && $res->Authorization) ? false : true;
                if($is_updatetoken):
                    $tokenArg = array("user_id"=>$res->user_id,"email"=>$res->email,"timestamp"=>now(),"company_id"=>$res->company_id);
                    $token = $this->User->saveGenerateJwtToken($tokenArg);
                    $res->Authorization = $token;
                endif;
                
                $this->save_device_token($res->user_id,$device_type,$device_token);

                $res->user_avatar = $res->user_avatar !='' ? site_url().IMAGES_UPLOAD_DISPLAY_PATH."profile_pic/".$res->user_avatar : site_url().IMAGES_UPLOAD_DISPLAY_PATH."user_avatar_default.png";
                
                unset($res->password);
                
                $res->selected_module_detail = (object)array();
                if($res->selected_module_id){
                    $res->selected_module_detail = $this->Sitefunction->fetchData("modules",array("module_id"=>$res->selected_module_id,"deleted_at"=>"0000-00-00 00:00:00"),"module_id,module_name,module_type,selected_tab_id,selected_page_id")[0] ?? (object)array();
                    $res->selected_module_detail->app_labels = $this->ModuleModel->getModuleLabel($res->selected_module_id);
                }

                // @gunjan@30092024 -  reset failed_attempts and last_failed_login column while login is successfull after 10 min or before 3 unsuccessfull attempt
                $this->User->reset_failed_attempts($res->user_id);
                //@end

                $status = "success";
                $message = "Login Successfully.";
                $techfiles = $res;
            }
            else
            {
                $res = $this->Sitefunction->getIdWiseData("users","email",$email);
                
                $res_temp = $this->Sitefunction->getIdWiseData("signup_temp","email",$email);

                // @gunjan@30092024 -  If the password is wrong, increment failed attempts
                // Check how many failed attempts the user has made
                $remaining_attempts = 4 - $res->failed_attempts - 1;
                
                if ($remaining_attempts > 0) {
                    // If the password is wrong, increment failed attempts
                    $this->User->increment_failed_attempts($res->user_id);
                    
                    $message = "Username or password does not match. You have " . $remaining_attempts . " remaining attempt(s).";
                } else {
                    $message = "You have exceeded the maximum number of login attempts. Please try again after 10 minutes.";
                }
                //$message = "Username or password does not match. You have " . $remaining_attempts . " remaining attempt(s).";
                //@end
                
                //$message = "Username or password does not match.";
                if($res->user_status == 1){
                    $message = "You are not allowed to login into app as your account has been disabled by admin.";    
                }
                elseif($res_temp != null && !$res){
                    $message = "Your account is inactive";  
                }

                $status = "invalid";
                $techfiles = (object)$email;
            }
        }
        else
        {
            $status = "incomplete";
            $message = "Please fill all the mandatory fields.";
            $techfiles = (object)$email;
        }

        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function forgotpassword_post()
    {
        $email = trim($this->input->post('email'));

        if (isset($email) && $email != '') {
            $user_data = $this->Sitefunction->getIdWiseData("users", "email", $email);
            if ($user_data) {
                // $email_content = $this->EmailModel->getEmailContent('1');
                $token = $this->Sitefunction->encrypt($user_data->user_id);
                $subject = "DFOS : Forgot your password";
                $password_link = site_url() . "user/resetpassword?link=" . $token;
                $email_content = array(
                    'firstname' => $user_data->firstname,
                    'lastname' => $user_data->lastname,
                    'password_link' => $password_link,
                );
                // $message = str_replace('%firstname%', $email_content['firstname'] . " " . $email_content['lastname'], str_replace('%link_reset%', $password_link, $email_content));
    
                //@kiran@12072024#phpmailerRemove
                //$res = $this->EmailModel->sendEmailV($email,$subject, $email_content);//commented kiran
                $email_message = $this->load->view('emailtemplate/forgot_password_template', $email_content, true);
                $argmail = (object)array(
                    "email"=>$email,
                    "subject"=>$subject,
                    "message"=>$email_message
                );
                $res = $this->EmailModel->sendMailNew($argmail);
                //End

                if($res){

                    $arg_lg = array("company_id"=>$user_data->company_id,"module_id"=>null,"email_id"=>$user_data->email,"type"=>"forgot_password","success_flag"=>1);
                    $this->EmailModel->storeEmailLog($arg_lg);

                    $status = "success";
                    $message = "Please check your email to reset your password.";
                    $techfiles = $user_data;
                }else{

                    $status = "error";
                    $message = "Something went wrong.";
                    $techfiles = (object)$email;
                }
            }
            else
            {
                $status = "error";
                $message = "This email not exits.";
                $techfiles = (object)$email;
            }
        }
        else
        {
            $status = "incomplete";
            $message = "Please fill all the mandatory fields.";
            $techfiles = (object)$email;
        }

        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    // public function forgotpassword_post()
    // {
    //     $email = trim($this->input->post('email'));

    //     if (isset($email) && $email != '')
    //     {
    //         $user_data = $this->Sitefunction->getIdWiseData("users","email",$email);
    //         if ($user_data)
    //         {  
    //             $email_content = $this->EmailModel->getEmailContent('1');
    //             $token = $this->Sitefunction->encrypt($user_data->user_id);
    //             $subject = $email_content->subject;
    //             $password_link = site_url()."user/resetpassword?link=".$token;

    //             $message = str_replace('%firstname%', $user_data->firstname." ".$user_data->lastname, str_replace('%link_reset%', $password_link, $email_content->message));
    //             $res = $this->EmailModel->sendEmailV($email,$subject,$message);
                
    //             if($res){

    //                 $arg_lg = array("company_id"=>$user_data->company_id,"module_id"=>null,"email_id"=>$user_data->email,"type"=>"forgot_password","success_flag"=>1);
    //                 $this->EmailModel->storeEmailLog($arg_lg);

    //                 $status = "success";
    //                 $message = "Please check your email to reset your password.";
    //                 $techfiles = $user_data;
    //             }else{

    //                 $status = "error";
    //                 $message = "Something went wrong.";
    //                 $techfiles = (object)$email;
    //             }
    //         }
    //         else
    //         {
    //             $status = "error";
    //             $message = "This email not exits.";
    //             $techfiles = (object)$email;
    //         }
    //     }
    //     else
    //     {
    //         $status = "incomplete";
    //         $message = "Please fill all the mandatory fields.";
    //         $techfiles = (object)$email;
    //     }

    //     $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    // }

    public function gmailLogin_post()
    {
        $email = trim($this->input->post('email'));
        $gmail_id = trim($this->input->post('gmail_id'));
        $device_type = trim($this->input->post('device_type'));
        $device_token = trim($this->input->post('device_token'));
        
        if (isset($email) && $email != '' && $gmail_id !='')
        {
            $res = $this->User->checkEmailRegistered($email);
            
            if ($res)
            {   
                if($res->company_id !=0){
                    $company_data = $this->Sitefunction->getIdWiseData("companies","company_id",$res->company_id);
                    if($company_data !='' && $company_data->company_status ==1){
                        $message = "Your Company Disabled by our admin";
                        $status = "error";
                        $techfiles = array();
                        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
                    }
                    $res->company_base_url = $company_data !='' ? $company_data->company_base_url : "";
                } 
                
                // Save Token
                $tokenArg = array("user_id"=>$res->user_id,"email"=>$res->email,"timestamp"=>now(),"company_id"=>$res->company_id);
                $token = $this->User->saveGenerateJwtToken($tokenArg);
                $res->Authorization = $token;
                
                $this->save_device_token($res->user_id,$device_type,$device_token);
                
                $res->user_avatar = $res->user_avatar !='' ? site_url().IMAGES_UPLOAD_DISPLAY_PATH."profile_pic/".$res->user_avatar : site_url().IMAGES_UPLOAD_DISPLAY_PATH."user_avatar_default.png";
                
                unset($res->password);
                
                if($gmail_id !=''){
                    $update_id = array("gmail_id"=>$gmail_id);
                    $this->Sitefunction->updateData("users","user_id",$res->user_id,$update_id);
                }

                $res->selected_module_detail = (object)array();
                if($res->selected_module_id){
                    $res->selected_module_detail = $this->Sitefunction->fetchData("modules",array("module_id"=>$res->selected_module_id,"deleted_at"=>"0000-00-00 00:00:00"),"module_id,module_name,module_type")[0] ?? (object)array();
                }
                
                $status = "success";
                $message = "Login Successfully.";
                $techfiles = $res;
            }
            else
            {
                $res = $this->Sitefunction->getIdWiseData("users","email",$email);

                $message = "Email does not exits.";
                if($res->user_status == 1){
                    $message = "You are not allowed to login into app as your account has been disabled by admin.";    
                }
                $status = "invalid";
                $techfiles = (object)$email;
            }
        }
        else
        {
            $status = "incomplete";
            $message = "Please fill all the mandatory fields.";
            $techfiles = (object)$email;
        }

        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    function save_device_token($user_id,$device_type,$device_token){

        /*$update_token['last_logged_in'] = CURRENT_DATETIME;
        
        if($device_type == 'Android'){
            $update_token = array("device_android"=>$device_token);
        }
        if($device_type =='Iphone'){
            $update_token = array("device_iphone"=>$device_token);
        }
        if($update_token){
            $this->Sitefunction->updateData("users","user_id",$user_id,$update_token);    
        }*/

        //@kiran@8-5-23 Logout still push notification issue resolved
        $update_token = array(
            "last_logged_in"=>CURRENT_DATETIME,
            "device_android"=>$device_token && $device_type == 'Android' ? $device_token : "",
            "device_iphone"=>$device_token && $device_type == 'Iphone' ? $device_token : ""
        );
        $this->Sitefunction->updateData("users","user_id",$user_id,$update_token);
    }
    
    function save_access_token($user_id,$token){
        $res = $this->db->query("UPDATE users SET Authorization = '".$token."' WHERE user_id = '".$user_id."'");
    }

    public function profileview_get()
    {
        header("Access-Control-Allow-Origin: *"); 

        $user_id = trim($this->input->get("user_id"));

        if(isset($user_id) && $user_id !='')
        {
            $headers = $this->input->request_headers();

            if ((array_key_exists('Authorization', $headers) && !empty($headers['Authorization']))  || (array_key_exists('authorization', $headers) && !empty($headers['authorization']))) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                $decodedTokenGenerateForReact = $this->Sitefunction->validateHeaderTokenGenerateForReact($headers['authorization'],$user_id);
                if($decodedToken != false  || $decodedTokenGenerateForReact != false) 
                {
                    $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$user_id);

                    $user_data->is_present = false;
                    $parameters = array("user_id"=>$user_id,"attendance_date"=>date('Y-m-d'));
                    $attendanceData = $this->Sitefunction->fetchData('user_attendance',$parameters);
                    if(count($attendanceData) > 0){
                        $user_data->is_present = true;
                    }

                    $plantdata = $this->Sitefunction->getIdWiseData("plants","plant_id",$user_data->plant_id);
                    $user_data->is_tracking_allowed = $plantdata && $plantdata->is_tracking_allowed ? $plantdata->is_tracking_allowed : 0;

                    if($user_data){
                        $user_data->user_avatar = $user_data->user_avatar ? site_url().IMAGES_UPLOAD_DISPLAY_PATH."profile_pic/".$user_data->user_avatar : site_url().IMAGES_UPLOAD_DISPLAY_PATH."user_avatar_default.png";
                        $status = "success";
                        $message = "Record found Successfully.";
                        $techfiles = $user_data;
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

    public function editprofile_post()
    {
        $user_id = trim($this->input->post("user_id"));
        $firstname = trim($this->input->post("firstname"));
        $lastname = trim($this->input->post("lastname"));
        $user_avatar = trim($this->input->post("user_avatar"));
        $selected_module_id = trim($this->input->post("selected_module_id"));

        if(isset($user_id) && $user_id !='')
        {
            $headers = $this->input->request_headers();
            $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (!empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);

                if($decodedToken != false) 
                {
                    $update_data = array("updated_at"=>CURRENT_DATETIME);

                    if(isset($_FILES['user_avatar']) && $_FILES['user_avatar'] !='')
                    {
                        $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."profile_pic/";
                        $update_data['user_avatar'] = $this->ImageUpload->file_upload($upload_path,'user_avatar');
                    } 

                    if($firstname !=''){
                        $update_data['firstname'] = $firstname;
                    }
                    if($lastname !=''){
                        $update_data['lastname'] = $lastname;
                    }
                    
                    $update_data['selected_module_id'] = $selected_module_id;

                    $up_res = $this->CommonConnectionModel->updateData("users","user_id",$user_id,$update_data);

                    if($up_res){

                        $res = $this->CommonConnectionModel->getIdWiseData("users","user_id",$user_id);

                        $res->user_avatar = $res->user_avatar !='' ? site_url().IMAGES_UPLOAD_DISPLAY_PATH."profile_pic/".$res->user_avatar : site_url().IMAGES_UPLOAD_DISPLAY_PATH."user_avatar_default.png";
                        
                        $status = "success";
                        $message = "Profile updated successfully.";
                        $techfiles = $res;

                    }else{
                        
                        $status = "error";
                        $message = "Something went wrong.";
                        $techfiles = (object)$res;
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

    public function changePassword_post()
    {
        $user_id = trim($this->input->post("user_id"));
        $oldpassword = trim($this->input->post('oldpassword'));
        $password = trim($this->input->post('password'));
        $password = $this->Sitefunction->encrypt($password);

        if(isset($user_id) && $user_id !='' && $oldpassword !='' && $password !='')
        {
            $headers = $this->input->request_headers();
            $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (!empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);

                if($decodedToken != false) 
                {
                    $oldpassword = $this->Sitefunction->encrypt($oldpassword);
                    
                    $oldpasswordcheck = $this->CommonConnectionModel->oldpasswordcheck($user_id,$oldpassword);
                    
                    if(isset($oldpasswordcheck) && $oldpasswordcheck !='')
                    {
                        $update_data = array("updated_at"=>CURRENT_DATETIME,"password"=>$password,'is_new_password'=>0); //add is_new_password for mandatory password change #vipin@24Apr2024
                        $update_data['password_updated_at'] = CURRENT_DATETIME; //@kiran@23092024#usersessionlogout
                        $up_res = $this->CommonConnectionModel->updateData("users","user_id",$user_id,$update_data);

                        if($up_res){

                            $status = "success";
                            $message = "Password changed successfully.";
                            $techfiles = array();

                        }else{
                            
                            $status = "error";
                            $message = "Something went wrong.";
                            $techfiles = array();
                        }
                    }
                    else
                    {
                        $status = "error";
                        $message = "Password does not match with current password.";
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

    public function logout_post(){

        $user_id = $this->input->post('user_id');
        $device_type = $this->input->post('device_type');
        //add device token 
        $device_token = $this->input->post('device_token');
        
        if(!$user_id || !$device_type) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $headers = $this->input->request_headers();
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        /*$device_type = strtolower($device_type);
        
        if($device_type == "android"){
            $audit_approve = array(
                "device_android"=>"",
                "device_iphone"=>""
            );
            $up_res = $this->CommonConnectionModel->updateData("users","user_id",$user_id,$audit_approve);
        }
        if($device_type == "iphone"){
            $audit_approve = array(
                "device_iphone"=>"",
                "device_iphone"=>""
            );
            $up_res = $this->CommonConnectionModel->updateData("users","user_id",$user_id,$audit_approve);
        }*/

        //@kiran@01022024
        $logoutclear = array(
            "device_android"=>"",
            "device_iphone"=>""
        );
        $up_res = $this->Sitefunction->updateData("users","user_id",$user_id,$logoutclear);
        
        $status = "success";
        $message = "Logout successfully.";
        $techfiles = (object) array();
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);       
    }
    
    //@kiran@09092024 - Refresh Device token api re-added
    public function refreshToken_post(){

        $user_id = $this->input->post('user_id');
        $device_type = $this->input->post('device_type');
        $device_token = $this->input->post('device_token');
        
        if(!$user_id || !$device_type || !$device_token) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $headers = $this->input->request_headers();
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $device_type = strtolower($device_type);
        
        if($device_type == "android"){
            $token_up = array(
                "device_android"=>$device_token,
            );
            $up_res = $this->Sitefunction->updateData("users","user_id",$user_id,$token_up);
        }
        if($device_type == "iphone"){
            $token_up = array(
                "device_iphone"=>$device_token
            );
            $up_res = $this->Sitefunction->updateData("users","user_id",$user_id,$token_up);
        }
        
        $status = "success";
        $message = "Token refreshed successfully.";
        $techfiles = (object) array();
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);       
    }

    public function appleLogin_post()
    {
        $email = trim($this->input->post('email'));
        $apple_id = trim($this->input->post('apple_id'));
        $device_type = trim($this->input->post('device_type'));
        $device_token = trim($this->input->post('device_token'));

        if(!$apple_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        if(!$email){
            $status = 'incomplete';
            $message = 'User does not exist.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $res = $this->User->checkEmailRegistered($email);

        if(!$res){
            $status = 'invalid';
            $techfiles = (object)$email;
            $message = "Your account is under approval of admin, we will update you via email for the same.";
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        if($res->company_id !=0){
            $company_data = $this->Sitefunction->getIdWiseData("companies","company_id",$res->company_id);
            if($company_data && $company_data->company_status ==1){
                $message = "Your Company Disabled by our admin";
                $status = "error";
                $techfiles = array();
                $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
            }
        }
        
        // Save Token
        $tokenArg = array("user_id"=>$res->user_id,"email"=>$res->email,"timestamp"=>now(),"company_id"=>$res->company_id);
        $token = $this->User->saveGenerateJwtToken($tokenArg);
        $res->Authorization = $token;
        
        $this->save_device_token($res->user_id,$device_type,$device_token);
        
        $res->user_avatar = $res->user_avatar !='' ? site_url().IMAGES_UPLOAD_DISPLAY_PATH."profile_pic/".$res->user_avatar : site_url().IMAGES_UPLOAD_DISPLAY_PATH."user_avatar_default.png";

        $res->selected_module_detail = (object)array();
        if($res->selected_module_id){
            $res->selected_module_detail = $this->Sitefunction->fetchData("modules",array("module_id"=>$res->selected_module_id,"deleted_at"=>"0000-00-00 00:00:00"),"module_id,module_name,module_type")[0] ?? (object)array();
        }
        
        unset($res->password);
        
        $update_id = array("apple_id"=>$apple_id);
        $this->Sitefunction->updateData("users","user_id",$res->user_id,$update_id);
                
        $status = "success";
        $message = "Login Successfully.";
        $techfiles = $res;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    /* Delete account api */
    
    public function deleteUserAccount_post()
    {
        $user_id = $this->input->post('user_id');

        if(!$user_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        // Delete code here

        $this->Sitefunction->deleteData("form_via_form_sub_opt_quest_audits","user_id",$user_id);
        $this->Sitefunction->deleteData("form_via_form_main_opt_quest_audits","user_id",$user_id);
        $this->Sitefunction->deleteData("form_via_form_sub_audit_answers","user_id",$user_id);
        $this->Sitefunction->deleteData("form_via_form_sub_audits","user_id",$user_id);
        $this->Sitefunction->deleteData("form_via_form_main_audit_answers","user_id",$user_id);
        $this->Sitefunction->deleteData("form_via_form_main_audits","user_id",$user_id);
        $this->Sitefunction->deleteData("ttat_alarm_notifications","user_id",$user_id);
        $this->Sitefunction->deleteData("user_areas","user_id",$user_id);
        $this->Sitefunction->deleteData("users_latitude_longitude","user_id",$user_id);
        $this->Sitefunction->deleteData("user_attendance","user_id",$user_id);
        $this->Sitefunction->deleteData("users","user_id",$user_id);

        //$this->db->query("UPDATE form_via_form_main_forms SET assigned_users = TRIM(BOTH ',' FROM REGEXP_REPLACE(assigned_users, '(,(\s)?)?$user_id', ''))");
        //$this->db->query("UPDATE form_via_form_sub_forms SET assigned_users = TRIM(BOTH ',' FROM REGEXP_REPLACE(assigned_users, '(,(\s)?)?$user_id', ''))");
        //$this->db->query("UPDATE form_via_form_schedules SET fvf_schedule_users = TRIM(BOTH ',' FROM REGEXP_REPLACE(fvf_schedule_users, '(,(\s)?)?$user_id', ''))");

        $this->db->query("UPDATE form_via_form_main_forms SET `assigned_users` = TRIM(BOTH ',' FROM REPLACE( REPLACE(CONCAT(',',REPLACE(`assigned_users`, ',', ',,'), ','),',$user_id,', ''), ',,', ',')) WHERE FIND_IN_SET('".$user_id."', `assigned_users`)");
        $this->db->query("UPDATE form_via_form_sub_forms SET `assigned_users` = TRIM(BOTH ',' FROM REPLACE( REPLACE(CONCAT(',',REPLACE(`assigned_users`, ',', ',,'), ','),',$user_id,', ''), ',,', ',')) WHERE FIND_IN_SET('".$user_id."', `assigned_users`)");
        $this->db->query("UPDATE form_via_form_schedules SET `fvf_schedule_users` = TRIM(BOTH ',' FROM REPLACE( REPLACE(CONCAT(',',REPLACE(`fvf_schedule_users`, ',', ',,'), ','),',$user_id,', ''), ',,', ',')) WHERE FIND_IN_SET('".$user_id."', `fvf_schedule_users`)");
        
        $status = "success";
        $message = "Account deleted permanently.";
        $techfiles = (object)array("user_id"=>$user_id);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    } 


    public function outlookLogin_post()
    {
        $email = trim($this->input->post('email'));
        //$outlook_id = trim($this->input->post('outlook_id'));
        $outlook_token = trim($this->input->post('outlook_token'));
        $device_type = trim($this->input->post('device_type'));
        $device_token = trim($this->input->post('device_token'));
     
        /*if (isset($email) && $email != '' && $outlook_id !='')*/

        if (isset($email) && $email != '' && $outlook_token !='')
        {
            $res = $this->User->checkEmailRegistered($email);
            
            if ($res)
            {   
                if($res->company_id !=0){
                    $company_data = $this->Sitefunction->getIdWiseData("companies","company_id",$res->company_id);
                    if($company_data !='' && $company_data->company_status ==1){
                        $message = "Your Company Disabled by our admin";
                        $status = "error";
                        $techfiles = array();
                        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
                    }
                    $res->company_base_url = $company_data !='' ? $company_data->company_base_url : "";
                } 
                
                // Save Token
                $tokenArg = array("user_id"=>$res->user_id,"email"=>$res->email,"timestamp"=>now(),"company_id"=>$res->company_id);
                $token = $this->User->saveGenerateJwtToken($tokenArg);
                $res->Authorization = $token;
                
                $this->save_device_token($res->user_id,$device_type,$device_token);
                
                $res->user_avatar = $res->user_avatar !='' ? site_url().IMAGES_UPLOAD_DISPLAY_PATH."profile_pic/".$res->user_avatar : site_url().IMAGES_UPLOAD_DISPLAY_PATH."user_avatar_default.png";
                
                unset($res->password);
                
                /*if($outlook_id !=''){
                    $update_id = array("outlook_id"=>$outlook_id);
                    $this->Sitefunction->updateData("users","user_id",$res->user_id,$update_id);
                
                }*/
                
                if($outlook_token !=''){
                    $update_id = array("outlook_token"=>$outlook_token);
                    $this->Sitefunction->updateData("users","user_id",$res->user_id,$update_id);
                }
                
                $res->selected_module_detail = (object)array();
                if($res->selected_module_id){
                    $res->selected_module_detail = $this->Sitefunction->fetchData("modules",array("module_id"=>$res->selected_module_id,"deleted_at"=>"0000-00-00 00:00:00"),"module_id,module_name,module_type")[0] ?? (object)array();
                }
                
                $status = "success";
                $message = "Login Successfully.";
                $techfiles = $res;
            }
            else
            {
                $res = $this->Sitefunction->getIdWiseData("users","email",$email);

                $message = "Email does not exits.";
                if($res->user_status == 1){
                    $message = "You are not allowed to login into app as your account has been disabled by admin.";    
                }
                $status = "invalid";
                $techfiles = (object)$email;
            }
        }
        else
        {
            $status = "incomplete";
            $message = "Please fill all the mandatory fields.";
            $techfiles = (object)$email;
        }

        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    
    //Update notification of user #vipin@27mar2023
    public function notificationUpdate_post(){

        $user_id = $this->input->post('user_id');
        // $id = $this->input->post('id');
        $status = $this->input->post('status');
        $type = $this->input->post('type');
        
        if(!$user_id || !$type) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $headers = $this->input->request_headers();
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        if($user_id){
            //for email notification
            if($type == "email"){
                $statusData = array("is_email_notification"=>$status);
                $update = $this->Sitefunction->updateData("users","user_id",$user_id,$statusData);
            }
            //for push notification
            if($type == "push"){
                $statusData = array("is_push_notification"=>$status);
                $update = $this->Sitefunction->updateData("users","user_id",$user_id,$statusData);
            }
        }

        if($update){
            $status = "success";
            $message = "Status Change Successfully.";
        }
        else
        {
            $status = "error";
            $message = "Some Error Occur.";
        }
        
        $techfiles = (object) array();
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);       
    }

    //fetch notification of user #vipin@27mar2023
    public function notificationStatus_get(){

        $user_id = $this->input->get('user_id');
        if(!$user_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $headers = $this->input->request_headers();
        // print_r($headers);
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        //get user data
        $user_data = $this->db->select('is_email_notification,is_push_notification')->where('user_id',$user_id)->get('users')->result();
        if(!empty($user_data)){
            $status = "success";
            $message = "Fetch Data Successfully.";
        }
        else
        {
            
            $message = "User not exists.";
            $status = "invalid";

        }

        $techfiles = $user_data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);       
    }

}

?>