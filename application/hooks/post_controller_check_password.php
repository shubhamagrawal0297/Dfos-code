<?php
// for mandatory password change #vipin@24Apr2024
class Post_controller_check_password
{
    public function check_password_compulsion()
    {
        $CI =& get_instance();
        $session = $CI->session->userdata('is_user_logged_in');
        if (!is_array($session)) {
            return;
        }

        $userId = $session['USER_ID'] ?? null;
        $userRole = (int) ($session['USER_ROLE'] ?? 0);
        if (!$userId || $userRole <= 2) {
            return;
        }
        if (!$this->isFullPageGet($CI)) {
            return;
        }

        $currentUri = (string) $CI->uri->uri_string();
        if ($this->isAuthFlowUri($currentUri)) {
            return;
        }

        $user = $this->loadPasswordResetUser($CI, $userId);
        if (!$user) {
            return;
        }

        $this->applyLivePasswordResetRedirect($CI, $user, $currentUri);
    }

    private function applyLivePasswordResetRedirect($CI, $user, $currentUri)
    {
        $resetRequired = $this->isPasswordResetRequired($CI, $user);
        $onResetPage = $this->isMandatoryPasswordUri($currentUri);

        if ($onResetPage && !$resetRequired) {
            redirect('admin/dashboard?clear=1');
            return;
        }
        if ($onResetPage || !$resetRequired) {
            return;
        }
        if (empty($user->Authorization)) {
            redirect('logout');
            return;
        }

        $CI->session->set_flashdata(
            'success',
            'Your session has expired. Please change your password for your account security.'
        ); //@gunjan@10122024
        redirect('admin/mandatoryPasswordAlert/'); //@gunjan@12122024
    }

    private function isFullPageGet($CI)
    {
        return $_SERVER['REQUEST_METHOD'] === 'GET' && !$CI->input->is_ajax_request();
    }

    private function loadPasswordResetUser($CI, $userId)
    {
        return $CI->db
            ->select('Authorization, is_new_password, is_reset_password, enable_sso')
            ->get_where('users', array('user_id' => $userId))
            ->row();
    }

    /**
     * In-session reset popup only for email/password sessions when Password Reset is ON and SSO is OFF.
     * Outlook/Google/Apple sessions and SSO-enabled accounts keep using the app without this popup.
     */
    private function isPasswordResetRequired($CI, $user)
    {
        if (!empty($CI->session->userdata('is_sociallogin'))) {
            return false;
        }
        if ((int) $user->enable_sso === 1) {
            return false;
        }

        return (int) $user->is_reset_password === 1
            || (int) $user->is_new_password === 1;
    }

    private function isAuthFlowUri($currentUri)
    {
        if ($currentUri === 'login' || strpos($currentUri, 'login/') === 0) {
            return true;
        }

        return strpos($currentUri, 'logout') !== false;
    }

    private function isMandatoryPasswordUri($currentUri)
    {
        $fragments = array(
            'user/reset/mandatorypassword',
            'admin/mandatoryPasswordAlert',
        );
        foreach ($fragments as $fragment) {
            if (strpos($currentUri, $fragment) !== false) {
                return true;
            }
        }

        return false;
    }
}
