<?php
//@kiran@23092024#usersessionlogout - manage users being logged out when disabled, deleted, or when the password is changed across devices.
class UserHooks {

    // This function checks the user status and logs them out if necessary
    public function check_user_status()
    {
        $CI =& get_instance();  // Get the CodeIgniter instance to access models and session
        
        $user_id = $CI->session->userdata("is_user_logged_in")['USER_ID'] ?? null;
        $company_id = $CI->session->userdata('company_data')['company_id'] ?? null;#@mitesh@04202024

        if ($user_id) {
            
            $user = $CI->Sitefunction->fetchDataSingleRow('users',
                ["user_id"=>$user_id,
                "deleted_at" => '0000-00-00 00:00:00',
                "user_status"=>0],'user_id,password_updated_at');
            // Check if user exists and is not disabled
            if (!$user) {
                // Log the user out and destroy the session
                $CI->session->sess_destroy();
                $message = 'Your account has been disabled or deleted by the company admin.';
                redirect('login?clear=1&returnMsg='.$message, 'refresh');#clear=1 added by @mitesh@04022024
            }
            else if($company_id) #@mitesh@04022024
            {
                $company = $CI->Sitefunction->fetchDataSingleRow(
                    'companies',
                    [
                        "company_id"=>$company_id,
                        "deleted_at" => '0000-00-00 00:00:00',#Not deleted
                        "company_status"=>0#Active Company
                    ],
                    'company_id'
                );

                if(!$company)
                {
                    // Log the user out and destroy the session
                    $CI->session->sess_destroy();
                    $message = 'Your company account has been disabled by the administrator. Please contact support for further assistance.';
                    redirect('login?clear=1&returnMsg='.$message, 'refresh');
                }
            }

            //No need to check password updated if column is NULL
            if(!$user->password_updated_at){
                return true;
            }

            $sessionUser = $CI->session->userdata('is_user_logged_in');
            $userRole = (int) ($sessionUser['USER_ROLE'] ?? 0);
            if ($userRole === 1 || $userRole === 2 || !empty($CI->session->userdata('is_sociallogin'))) {
                return true;
            }
            
            // Check if the user's password has been updated
            $session_last_password_update = $sessionUser['last_password_update'] ?? null;
            if (strtotime($user->password_updated_at) > strtotime($session_last_password_update)) {
                // Log the user out and destroy the session
                $message = 'Your login password has been changed. Please log in with your new password.';
                $CI->session->sess_destroy();
                redirect('login?returnMsg='.$message, 'refresh');
            }
        }
    }
}
