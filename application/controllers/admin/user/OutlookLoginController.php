<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
//require "vendor/autoload.php";
//use Api\Microsoft\Auth;
class OutlookLoginController extends CI_Controller {

    public function __construct()
    {   
        // error_reporting(E_ALL);
        // ini_set('display_errors', '1');
        parent::__construct();
        $this->load->model('User');
        
    }

    public function login()
    {
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("admin/dashboard",'refresh');die();
        }else{
            $this->load->view('user/login/login');
        }
    }

    public function loginAction_17052022()
    {
        $email = trim($this->input->post('email'));
        $password = trim($this->input->post('password'));

        if(!$email && !$password){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect('admin', 'refresh');die();
        }

        $password_en = $this->Sitefunction->encrypt($password);
        $res = $this->CommonConnectionModel->login_admin($email, $password_en);
        // echo "<pre>";print_r($res);exit;
        if (!$res) { 
            $usrres = $this->CommonConnectionModel->getIdWiseData("users","email",$email);
            if($usrres && $usrres->user_status == 1){
                $this->session->set_flashdata('error', 'You are not allowed to login into app as your account has been disabled by admin.');   
            }else{
                $this->session->set_flashdata('error', 'Incorrect Credentials.');
            }
            redirect('admin', 'refresh');die();
        }

        if($res->company_id !=0){
            $company_data = $this->CommonConnectionModel->getIdWiseData("companies","company_id",$res->company_id);
            if($company_data !='' && $company_data->company_status ==1){
                $this->session->set_flashdata('error', 'Your account is pending.');
                redirect('login', 'refresh');
            }
        }

        $session_data = array(
            'USER_ID' => $res->user_id,
            'USER_NAME' => $res->firstname." ".$res->lastname,
            'USER_EMAIL'=>$res->email,
            'logged_in' => TRUE,
            'SITE_ID'=>$res->site_id,
            'PLANT_ID'=>$res->plant_id,
            'USER_ROLE' => $res->user_role,
            'user_avatar'=>$res->user_avatar
        );

        if(in_array($res->user_role, array(2,3,4,5,6,7))){
            $company_session = array("company_id"=>$res->company_id,"company_name"=>$company_data->company_name,"company_logo"=>$company_data->company_logo,"super_dashboard_status"=>$company_data->super_dashboard_status);
            $this->session->set_userdata('company_data' ,$company_session); 
        }

        $this->session->set_userdata('is_user_logged_in', $session_data);
        $this->session->set_flashdata('success', 'Login Successfully.');
        
        if($res->user_role == 1){
            redirect("admin/company/list");
        }
        if($res->user_role == 7){
            redirect("admin/digital/twin");
        }
        
        redirect("admin/dashboard");
    }
    
    










    public function OutlookLoginCallback(){

          

            


            $tenant = "common";
            $client_id = "f6e12fd3-c628-4694-9c44-290e89e71543";
            $client_secret = "s_cB1Aj-0I.0XWa3eVJ6SSf~1EQS3E5r~3";
            $callback = "http://localhost:8080/callback.php";
            $scopes = ["User.Read"];

             // /$microsoft = new Auth($tenant, $client_id, $client_secret,$callback, $scopes);
    }
    public function loginAction(){

        $email = trim($this->input->post('email'));
        $password = trim($this->input->post('password'));

        if(!$email && !$password){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect('admin', 'refresh');die();
        }

        $post_data = array("email"=>$email,"password"=>$password,"is_admin"=>1);
        $url = site_url()."api/v1/login";
        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization,"return_status");

        if($api_response && $api_response->status != "success"){
            $this->session->set_flashdata('error', $api_response->message);
            redirect($_SERVER['HTTP_REFERER']);
        }

        $login_data = $api_response->Root;

        $session_data = array(
            'USER_ID' => $login_data->user_id,
            'USER_NAME' => $login_data->firstname." ".$login_data->lastname,
            'USER_EMAIL'=>$login_data->email,
            'logged_in' => TRUE,
            'USER_ROLE' => $login_data->user_role,
            'user_avatar'=>$login_data->user_avatar,
            "token"=>$login_data->Authorization
        );
        // echo "<pre>";print_r($session_data);exit();
        $this->session->set_userdata('is_user_logged_in', $session_data);

        $company_data = $this->CommonConnectionModel->getIdWiseData("companies","company_id",$login_data->company_id);
        $company_session = array("company_id"=>$login_data->company_id,"company_name"=>$company_data->company_name,"company_logo"=>$company_data->company_logo,"super_dashboard_status"=>$company_data->super_dashboard_status);
        $this->session->set_userdata('company_data' ,$company_session);

        $this->session->set_flashdata('success', 'Login Successfully.');
        




        //code added
        $logArr = array(
                         'refuser_id' =>  $login_data->user_id,
                         'email' => $login_data->email,
                         'ip_address' => $this->input->ip_address(),
                         'session_intial_datetime' => date('Y-m-d H:i:s')
                       );
              
        
        $usrid = $this->CommonConnectionModel->insertLogs("login_logs",$logArr);

        $this->session->set_userdata('user_logs', array('logged_user_id' => $usrid));

        if($login_data->user_role == 1){
            redirect("admin/company/list");
        }
        if($login_data->user_role == 7){
            redirect("admin/digital/twin");
        }
        
        redirect("admin/dashboard");
    }

    public function logout(){
         
        $usid = $this->session->userdata['user_logs']['logged_user_id'];
        $updateData['session_logout_datetime'] = date('Y-m-d H:i:s');
        


        $this->CommonConnectionModel->updateLogs('login_logs',$updateData,'id', $usid);



        $this->output->set_header('Last-Modified: ' . gmdate("D, d M Y H:i:s") . ' GMT');
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
        $this->output->set_header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
        $this->session->unset_userdata('is_user_logged_in');
        $this->session->unset_userdata('company_data');
        $this->session->unset_userdata('token');
        $this->session->sess_destroy();
        redirect('login', 'refresh');
    }

    public function resetpassword()
    {
        $link = $this->input->get("link");

        if($link !=''){
            $user_id = $this->Sitefunction->decrypt($link);
            $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$user_id);
            if($user_data !=''){
                $data['user_id'] = $user_id;
                $this->load->view('user/login/resetpassword',$data);
            }else{
                echo "User Not Exits";
            }
        }
    }

    public function resetpassword_action()
    {
        $user_id = $this->input->post("user_id");
        $password = $this->input->post("password");

        if($user_id && $password)
        {
            $password = $this->Sitefunction->encrypt($password);
            $update_pass = array("password"=>$password);
            $this->CommonConnectionModel->updateData("users","user_id",$user_id,$update_pass);
            $this->session->set_flashdata('success','Password changed Successfully.');
            redirect("/login");
        }
        else
        {
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    //Bhavesh
    public function registerUser()
    {
        if ($this->session->userdata('is_user_logged_in'))
        {
            redirect("admin/dashboard",'refresh');
        }
        else
        {
            $this->load->view('user/login/register');
        }   
    }

    public function registerUserStore()
    {   
        $company_name = trim($this->input->post('company_name'));
        $company_postal_code = trim($this->input->post('company_postal_code'));
        $company_address = trim($this->input->post('company_address'));
        $industry_id = trim($this->input->post('industry_id'));
        $company_logo = trim($this->input->post('company_logo'));

        $firstname = trim($this->input->post('firstname'));
        $lastname = trim($this->input->post('lastname'));
        $email = trim($this->input->post('email'));
        $password = trim($this->input->post('password'));
        $company_base_url = trim($this->input->post('company_base_url'));

        $id = trim($this->input->post('company_id'));
        $company_admin_id = trim($this->input->post('company_admin_id'));

        $register_admin = trim($this->input->post('register_admin'));
        
        if($company_name !='' && $firstname !='' && $email !='')
        {

            $id = $id !=null && $id !='' ? $id : null;
            $company_already = $this->CommonConnectionModel->checkValueAlreadyExits("companies","company_name",$company_name,"company_id",$id);
            
            if($company_already !=''){
                $this->session->set_flashdata('error', 'This company already registered with us.');
                redirect($_SERVER['HTTP_REFERER']);
            }

            $insert_company = array(
                "company_name"=>$company_name,
                "company_postal_code"=>$company_postal_code ? $company_postal_code : '' ,
                "company_address"=>$company_address ? $company_address : '', 
                "industry_id"=>$industry_id ? $industry_id : 1,
                "company_logo"=>$company_logo ? $company_logo : '',
                "company_status"=>$register_admin !=null && $register_admin !='' ? 0 : 1,
                "company_base_url"=>$company_base_url !=null ? $company_base_url : site_url(),
            );

            if($id){
                $insert_company['updated_at'] = CURRENT_DATETIME;
                $id_update = $this->CommonConnectionModel->updateData("companies","company_id",$id,$insert_company);
                $company_id = $id;
            }else{

                $insert_company['created_at'] = CURRENT_DATETIME;
                $company_id = $this->CommonConnectionModel->insertData("companies",$insert_company);
            }
            
            if($company_id)
            {
                $password_en = $this->Sitefunction->encrypt($password);

                $insert_admin = array(
                    "company_id"=>$company_id,
                    "firstname"=>$firstname,
                    "lastname"=>$lastname,
                    "email"=>$email,
                    "password"=>$password_en,
                    "user_role"=>2,
                    "user_status"=>0,
                );

                if($id !=null && $id !=''){
                    $insert_company['updated_at'] = CURRENT_DATETIME;
                    $user_id = $this->CommonConnectionModel->updateData("users","user_id",$company_admin_id,$insert_admin);
                    $user_id = $company_admin_id;
                }else{
                    $insert_company['created_at'] = CURRENT_DATETIME;
                    $user_id = $this->CommonConnectionModel->insertData("users",$insert_admin);
                }
                
                if($user_id)
                {
                    if($register_admin !=null && $register_admin !=''){
                        if($id !=null && $id !=''){
                            $this->session->set_flashdata('success', 'Updated Successfully.');
                            redirect("login");
                        }else{
                            $this->session->set_flashdata('success', 'Inserted Successfully.');
                            redirect("login");
                        }
                    }else{
                        $this->session->set_flashdata('success', 'You are Successfully registerd with us be patient we are review your account and inform you soon.');
                        redirect('admin', 'refresh');
                    }
                }
                else
                {
                    $this->session->set_flashdata('error', 'Register Fail.');
                    if($register_admin !=null && $register_admin !=''){
                        redirect($_SERVER['HTTP_REFERER']);
                    }else{
                        redirect('signup', 'refresh');
                    }
                }
            }
            else
            {
                $this->session->set_flashdata('error', 'Something went wrong.');
                if($register_admin !=null && $register_admin !=''){
                    redirect($_SERVER['HTTP_REFERER']);
                }else{
                    redirect('signup', 'refresh');
                }
            }
        }
        else
        {
            $this->session->set_flashdata('error', 'Please fill all field.');
            if($register_admin !=null && $register_admin !=''){
                redirect($_SERVER['HTTP_REFERER']);
            }else{
                redirect('user/signup');
            }
        }
    }

    public function checkEmailAlready(){
        $email = $this->input->get("email");
        $user_id = $this->input->get("user_id");
        if($email){
            $data = $this->CommonConnectionModel->checkValueAlreadyExits("users","email",$email,"user_id",$user_id);
        }
        echo $data ? 'false' : 'true';
    }

    public function checkEmployeeIdAlready(){
        $employee_id = $this->input->get("employee_id");
        $user_id = $this->input->get("user_id");
        $data = $this->CommonConnectionModel->checkEmployeeIdAlreadyExits("users","employee_id",$employee_id,"user_id",$user_id);
        echo $data ? 'false' : 'true';
    }

    public function checkUserEmailAlready(){
        $email = $this->input->get("email");
        $phone = $this->input->get("phone");

        $this->load->model('Signup');
        
        $data = $this->Signup->checkUserCredential($email,$phone);
        if($data){
            echo 'false';
        }else{
            $temp = $this->Signup->checkUserInTemp($email,$phone);
            if($temp){
                echo 'false';
            }else{
                echo 'true';
            }
        }
    }
}

?>