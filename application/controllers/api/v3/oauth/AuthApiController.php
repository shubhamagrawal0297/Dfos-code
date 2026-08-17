<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
require APPPATH . '/libraries/REST_Controller.php';

class AuthApiController extends REST_Controller {
        
    public function __construct(){
        parent::__construct();
        #error_reporting(E_ALL);#remove
        #ini_set('display_errors', '1');#remove
    }

    #DB connection API
    public function dbLoginFn_get()
    {
        if(isset($_SERVER['HTTP_AUTHORIZATION']) && $_SERVER['HTTP_AUTHORIZATION'])
        {
            $response = [];
            log_message('debug', 'dbLoginFn_get function call from oauth2.0 console');
            try{
                $email = $_SERVER['PHP_AUTH_USER'];
                $password = $_SERVER['PHP_AUTH_PW'];

                if($email && $password)
                {
                    $password_en = $this->Sitefunction->encrypt($password);
                    $res = $this->User->loginWithExtenralDB($email, $password_en);
                    if (!$res){
                        log_message('debug', 'Login Failed');
                        $this->response($response, 403);
                    }
                    else
                    {
                        log_message('debug', 'Login success');
                        $response = [
                            'user_id'=>$res->user_id,
                            'firstname'=>ucwords($res->firstname),
                            'lastname'=>ucwords($res->lastname),
                            'nickname'=>ucwords($res->firstname." ".$res->lastname),
                            'email'=>$res->email,
                            'phone'=>$res->mobile_number,
                            'profile'=> $res->user_avatar !='' ? site_url().IMAGES_UPLOAD_DISPLAY_PATH."profile_pic/".$res->user_avatar : site_url().IMAGES_UPLOAD_DISPLAY_PATH."user_avatar_default.png"
                        ];
                        $this->response($response, 200);
                    }
                }
                else
                {
                    log_message('debug', 'Email and/or password is missing');
                    $this->response($response, 403);
                }
                
            }
            catch(Exception $e) {
                $this->response($response, 403);
            }
        }
        exit('Access Forbidden');
    }
}
?>