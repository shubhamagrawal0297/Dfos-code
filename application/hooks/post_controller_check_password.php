<?php 
// for mandatory password change #vipin@24Apr2024
class Post_controller_check_password
{
    public function check_password_compulsion()
    {
        $CI =& get_instance();
        $user_id = $CI->session->userdata('is_user_logged_in')['USER_ID'] ?? null;
        $user_role = $CI->session->userdata('is_user_logged_in')['USER_ROLE'] ?? null;
        if($user_role > 2){
            $current_uri = $CI->uri->uri_string();
            $CI->load->model('AuditDashModel');
            $data = $CI->db->select('Authorization,is_new_password')->get_where('users',array('user_id'=> $user_id))->row();

            // Handle GET or POST requests
            $request_method = $_SERVER['REQUEST_METHOD']; 
            if ($request_method === 'GET') {

                $is_sociallogin = $CI->session->userdata('is_sociallogin'); //@kiran@08052025 #socialloginenable

                if($data->is_new_password == '1' && !$is_sociallogin){ #socialloginenable
                    $Authorization = $data->Authorization;
                    if($current_uri != 'login'){
                        if(empty($Authorization)){
                            redirect('logout');
                        }
                        else
                        {
                            if(strpos($current_uri, 'user/reset/mandatorypassword') === false){
                                $CI->session->set_flashdata('success', 'Your session has expired. Please change your password for your account security.'); //@gunjan@10122024 - Display message on the change password screen if mandatory password change request is enabled
                                $encrypt_user_id = $CI->Sitefunction->encrypt($user_id);
                                //redirect('user/reset/mandatorypassword/'.$encrypt_user_id);
                                //$CI->session->set_flashdata('password_reset_alert', $encrypt_user_id);
                                redirect('admin/mandatoryPasswordAlert/'); //@gunjan@12122024 -  redirect page to show alert before sending to change password screen
                                

                            }
                        }
                    }
                }
            }
        }
    }

}


?>