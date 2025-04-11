<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
session_start();
require "vendor/autoload.php";
use myPHPnotes\Microsoft\Auth;
use myPHPnotes\Microsoft\Handlers\Session;
use myPHPnotes\Microsoft\Models\User;
class OutlookLoginController extends CI_Controller {

    public function __construct()
    {   
        // error_reporting(E_ALL);
        // ini_set('display_errors', '1');
        

        parent::__construct();
        $this->load->model('User');
        
        $this->site_url = base_url();
        $this->Authorization = '';


        if($this->site_url == 'https://designai.tvsmotor.com/dfos/'){
            $this->clientId = "990178d0-daf8-4c3c-a5df-2f917e154064";
            $this->tenantId = "d30feff3-78f9-476a-81e4-c71b80743988";
            $this->client_secret = "vVa8Q~3NCVKFkL0BjMy5soxPgG2MqE15sQHIobyu";
        }else{

            $this->clientId = "a3b6a9ad-bc76-4498-a83f-252aa47153c6";
            $this->tenantId = "common";//4244aabd-0060-4324-a188-b683e653be9c
            $this->client_secret = "5uA8Q~HxtktVSHv5e407CaUO.fd.8BZKPwQb7bPK";//BDN8Q~gsGTbXJQn.ct3DrFmTz7wh1r2r8MZxJcec//@kiran@21032025  
        }
        $this->callback = base_url()."signin/data";
        $this->scopes = ["User.Read"]; 
    }
    
    public function OutlookLogin(){
        
        $microsoft = new Auth($this->tenantId, $this->clientId,$this->client_secret,$this->callback,$this->scopes);
        
        header("location: " . $microsoft->getAuthUrl());
        
    }





    public function OutlookLoginCallback(){
         
         
         $auth = new Auth(Session::get("tenant_id"),Session::get("client_id"),  Session::get("client_secret"), Session::get("redirect_uri"), Session::get("scopes"));
         $tokens = $auth->getToken($_REQUEST['code'], Session::get("state"));
         $accessToken = $tokens->access_token; 
         $auth->setAccessToken($accessToken);   
         $user = new User;
         $email = $user->data->getUserPrincipalName();  
         
        if(!$email){
            $this->session->set_flashdata('error', $api_response->message);
            redirect('login');
        }

        $post_data = array("outlook_token"=>$accessToken,"email"=>$email); 
        $url = site_url()."api/v1/login/outlook";
        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization,"return_status");
         
        if($api_response && $api_response->status != "success"){
            $this->session->set_flashdata('error', $api_response->message);
            redirect('login');
        }
        
        $login_data = $api_response->Root;
        //@kiran@24032025#ssoMultiEmail
        if (in_array($login_data->user_role, [2, 7])) {
            // Find email users
            $totalEmail = $this->db->from("users u")
                ->select('u.email')
                ->join("companies c", "c.company_id = u.company_id", "inner") // Join instead of subquery
                ->where("u.email", $email)
                ->where("u.deleted_at", "0000-00-00 00:00:00")
                ->where("u.user_status", 0)
                ->where_in("u.user_role", [2, 7])
                ->where("c.company_status", 0) // Applying company status filter
                ->where("c.deleted_at", "0000-00-00 00:00:00") // Ensuring company is not deleted
                ->get()
                ->result();
            if (count($totalEmail) > 1) {
                $this->session->set_userdata('login_email_id', $email);
                $this->session->set_userdata('accessToken', $accessToken);
                redirect("admin/user/outlook/OutlookLoginController/selectCompany");
            }
        }
        // end


         $session_data = array(
            'USER_ID' => $login_data->user_id,
            'SITE_ID' => $login_data->site_id,
            'USER_NAME' => $login_data->firstname." ".$login_data->lastname,
            'USER_EMAIL'=>$login_data->email,
            'logged_in' => TRUE,
            'USER_ROLE' => $login_data->user_role,
            'user_avatar'=>$login_data->user_avatar,
            "token"=>$login_data->Authorization,
            "last_password_update" => $login_data->password_updated_at,
            'group_id' => $login_data->group_id, //@maulik@29-08-2024 ##userpersona
            'ipaddress' => $_SERVER['REMOTE_ADDR'],
            'useragent' => $_SERVER['HTTP_USER_AGENT']
         );

         $this->session->set_userdata('is_user_logged_in', $session_data);

         $company_data = $this->CommonConnectionModel->getIdWiseData("companies","company_id",$login_data->company_id);
         $company_session = array("company_id"=>$login_data->company_id,"company_name"=>$company_data->company_name,"company_logo"=>$company_data->company_logo,"super_dashboard_status"=>$company_data->super_dashboard_status,"theme_color"=>$company_data->theme_color);
         $this->session->set_userdata('company_data' ,$company_session);
         $this->session->set_flashdata('success', 'Login Successfully.'); 

         // if($login_data->user_role == 1){
         //    redirect("admin/company/list");
         // }
         // if($login_data->user_role == 7){
         //    redirect("admin/digital/twin");
         // }
         
         redirect("admin/dashboard");  
    
    }

    //@kiran@24032025#ssoMultiEmail
    public function selectCompany(){
        $login_email_id = $this->session->userdata('login_email_id');
        if(!$login_email_id){
            redirect('login');
        }
        $companies = $this->db->from('companies c')
            ->select('u.user_id,CONCAT(u.firstname," ",u.lastname) as username,c.company_id,c.company_name,u.user_role,c.company_logo')
            ->join('users u','c.company_id = u.company_id','inner')
            ->where('u.email',$login_email_id)
            ->where('u.deleted_at','0000-00-00 00:00:00')
            ->where('c.deleted_at','0000-00-00 00:00:00')
            ->where('c.company_status',0)
            ->where('u.user_status',0)
            ->get()
            ->result();
        $data = [];
        $data['companies'] = $companies;
        $data['username'] = $companies ? $companies[0]->username : $login_email_id;
        $this->load->view('login/select_company',$data);
    }

    //@kiran@24032025#ssoMultiEmail
    public function selectCompanyStore($company_id,$login_user_id){ 

        if(!$company_id || !$login_user_id){
            redirect('login');
        }

        $login_data = $this->Sitefunction->fetchDataSingleRow("users",["user_id"=>$login_user_id]);

        $session_data = array(
            'USER_ID' => $login_data->user_id,
            'SITE_ID' => $login_data->site_id,
            'USER_NAME' => $login_data->firstname." ".$login_data->lastname,
            'USER_EMAIL'=>$login_data->email,
            'logged_in' => TRUE,
            'USER_ROLE' => $login_data->user_role,
            'user_avatar'=>$login_data->user_avatar,
            "token"=>$login_data->Authorization,
            "last_password_update" => $login_data->password_updated_at,
            'group_id' => $login_data->group_id, //@maulik@29-08-2024 ##userpersona
            'ipaddress' => $_SERVER['REMOTE_ADDR'],
            'useragent' => $_SERVER['HTTP_USER_AGENT']
         );

         $this->session->set_userdata('is_user_logged_in', $session_data);

         $company_data = $this->CommonConnectionModel->getIdWiseData("companies","company_id",$company_id);
         $company_session = array("company_id"=>$company_id,"company_name"=>$company_data->company_name,"company_logo"=>$company_data->company_logo,"super_dashboard_status"=>$company_data->super_dashboard_status,"theme_color"=>$company_data->theme_color);
         $this->session->set_userdata('company_data' ,$company_session);
         $this->session->set_flashdata('success', 'Login Successfully.'); 

        //@kiran@02042025 - module listing issue
        $tokenArg = array("user_id" => $login_data->user_id, "email" => $login_data->email, "timestamp" => now(), "company_id" => $login_data->company_id);
        $token = $this->User->saveGenerateJwtToken($tokenArg);
        //end

        if($login_data->user_role == 1){
            redirect("admin/company/list");
        }
        
        redirect("admin/dashboard");  
    
    }


} ?>