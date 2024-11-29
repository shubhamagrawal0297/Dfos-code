<?php

Class LoginAttemptModel extends CI_Model
{
    protected $table_failed_login_attempts = 'failed_login_attempts';
    
    public function __construct()
    {
        parent::__construct();
         $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
    }

    //@gunjan@27092024 -  reset_failed_attempts column while user login sucessfully
    public function reset_failed_attempts($user_id)
    {
        // Update the user record, setting failed_attempts to 0 and resetting last_failed_login
        $data = array(
            'failed_attempts' => 0,
            'last_failed_login' => NULL
        );
        $this->db->where('id', $user_id);
        $this->db->update('failed_login_attempts', $data);
    }

    //@gunjan@30092024 -  increment_failed_attempts while user attempt login unsucessfully
    public function increment_failed_attempts($user_id)
    {
        // Get the current failed attempts for the user
        $this->db->select('failed_attempts');
        $this->db->where('id', $user_id);
        $user = $this->db->get('failed_login_attempts')->row();

        if ($user) {
            // Increment the failed attempts and update the last_failed_login timestamp
            $failed_attempts = $user->failed_attempts + 1;

            $data = array(
                'failed_attempts' => $failed_attempts,
                'last_failed_login' => date('Y-m-d H:i:s')  // Update the current time of failed login
            );

            $this->db->where('id', $user_id);
            $this->db->update('failed_login_attempts', $data);
        }
    }
}
?>