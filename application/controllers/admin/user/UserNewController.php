<?php if (! defined('BASEPATH')) exit('No direct script access allowed');
//@kiran@24022026#newvapt2026 - Created by Kiran-Designx
class UserNewController extends CI_Controller
{
    public function __construct(){
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }
    }

    public function profile_store()
    {
        // CSRF Validation
        //validateCsrf("custom_csrf_token_user_controller");

        // Check login
        $session = $this->session->userdata("is_user_logged_in");

        if (!$session || empty($session['USER_ID'])) {
            redirect("login", 'refresh');
            exit;
        }

        $user_id = $session['USER_ID'];

        // Fetch and sanitize inputs
        $firstname = strip_tags(trim($this->input->post("firstname", TRUE)));
        $lastname  = strip_tags(trim($this->input->post("lastname", TRUE)));

        //@kiran@24072026#mobileOtpLogin - Optional mobile + country code on web edit profile
        $mobile_number = trim((string) $this->input->post('mobile_number'));
        $country_code = trim((string) $this->input->post('country_code'));
        $mobile_number = $mobile_number !== '' ? preg_replace('/\D/', '', $mobile_number) : '';
        

        if (empty($firstname) || empty($lastname)) {
            $this->session->set_flashdata('error', 'First name and last name are required.');
            redirect($_SERVER['HTTP_REFERER']);
            exit;
        }

        $array_update = array(
            "firstname"  => htmlspecialchars($firstname, ENT_QUOTES, 'UTF-8'),
            "lastname"   => htmlspecialchars($lastname, ENT_QUOTES, 'UTF-8'),
            "updated_at" => CURRENT_DATETIME
        );

        //@kiran@24072026#mobileOtpLogin - Optional: update only when mobile number is entered
        if ($mobile_number !== '') {
            $mobileValidation = validate_mobile_number($country_code, $mobile_number, [
                'require_country_code' => true,
            ]);
            if ($mobileValidation !== true) {
                $this->session->set_flashdata('error', $mobileValidation);
                redirect($_SERVER['HTTP_REFERER']);
                return;
            }

            //@kiran@28072026#mobileOtpLogin - IT admin (role 7): mobile uniqueness scoped to company_id
            $currentUser = $this->db->select('user_role, company_id')
            ->from('users')
            ->where('user_id', $user_id)
            ->where('deleted_at', DELETED_AT_DEFAULT_VAL)
            ->limit(1)
            ->get()
            ->row();

            //@kiran@28072026#mobileOtpLogin - IT admin (role 7): mobile uniqueness scoped to company_id
            if ($this->User->isMobileNumberAlreadyInUse(
                $mobile_number,
                $user_id,
                $currentUser ? $currentUser->user_role : null,
                $currentUser ? $currentUser->company_id : null
            )) {
                $this->session->set_flashdata('error', 'This mobile number is already in use.');
                redirect($_SERVER['HTTP_REFERER']);
                return;
            }

            $array_update['mobile_number'] = $mobile_number;
            $array_update['country_code'] = $country_code;
        }else{
            $array_update['mobile_number'] = null;
            $array_update['country_code'] = null;
        }

        // Avatar Upload with Try-Catch
        if (!empty($_FILES['user_avatar']['name'])) {

            try {

                $valid_img = $this->Sitefunction->uploadFileExtensionValidity(
                    $_FILES['user_avatar']['name'],
                    'image'
                );

                if (!$valid_img) {
                    throw new Exception('Invalid image file type.');
                }

                $this->load->model('ImageUpload');
                $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . "profile_pic/";

                $uploaded_file = $this->ImageUpload->file_upload($upload_path, 'user_avatar');

                if (!$uploaded_file) {
                    throw new Exception('Image upload failed.');
                }

                $array_update['user_avatar'] = $uploaded_file;

            } catch (Exception $e) {

                // Log actual error internally (important for VAPT)
                log_message('error', 'Profile image upload error: ' . $e->getMessage());

                $this->session->set_flashdata(
                    'error',
                    'Something went wrong with profile image upload.'
                );

                redirect($_SERVER['HTTP_REFERER']);
                exit;
            }
        }

        // Update only logged-in user
        $upd = $this->Sitefunction->updateData(
            "users",
            "user_id",
            $user_id,
            $array_update
        );

        if (!$upd) {
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
            exit;
        }

        // Update session
        $session['firstname'] = $array_update['firstname'];
        $session['lastname']  = $array_update['lastname'];
        $session['USER_NAME'] = $array_update['firstname'] . " " . $array_update['lastname'];

        if (!empty($array_update['user_avatar'])) {
            $session['user_avatar'] = $array_update['user_avatar'];
        }

        $this->session->set_userdata('is_user_logged_in', $session);

        $this->session->set_flashdata('success', 'Profile updated successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function changePasswordStore()
    {
        // CSRF Validation
        //validateCsrf("custom_csrf_token_user_controller");

        // Check login
        $session = $this->session->userdata("is_user_logged_in");

        if (!$session || empty($session['USER_ID'])) {
            redirect("login");
            exit;
        }

        // Super Admin restriction
        if (isset($session['USER_ROLE']) && $session['USER_ROLE'] == 1) {
            redirect("/admin/dashboard");
            exit;
        }

        // Always take user_id from session (Prevent IDOR)
        $user_id = $session['USER_ID'];

        // Get inputs safely
        $old_password     = trim($this->input->post("old_password", TRUE));
        $new_password     = trim($this->input->post("new_password", TRUE));
        $confirm_password = trim($this->input->post("confirm_password", TRUE));

        // Basic validation
        if (empty($old_password) || empty($new_password) || empty($confirm_password)) {
            $this->session->set_flashdata('error', 'Please fill all the fields.');
            redirect("/admin/user/profile");
            exit;
        }

        // Confirm password match check
        if ($new_password !== $confirm_password) {
            $this->session->set_flashdata('error', 'New password and confirm password do not match.');
            redirect("/admin/user/profile");
            exit;
        }

        // Password policy validation
        $validation = validate_password($new_password);
        if ($validation !== true) {
            $this->session->set_flashdata('error', $validation);
            redirect("/admin/user/profile");
            exit;
        }

        //@kiran@22082026#passwordHashMigration - fetch by user_id only, verify old password via password_verify() (bcrypt hashes can't be matched in SQL)
        
        $user = $this->db
            ->select("user_id, password , email")
            ->where("user_id", $user_id)
            ->get("users")
            ->row();

        if (!$user || !$this->Sitefunction->verifyPassword($old_password, $user->password)) {
            $this->session->set_flashdata('error', 'Old password does not match.');
            redirect("/admin/user/profile");
            exit;
        }

        // Prevent same password reuse
        if ($this->Sitefunction->verifyPassword($new_password, $user->password)) {
            $this->session->set_flashdata(
                'error',
                'The new password cannot be the same as your old password.'
            );
            redirect("/admin/user/profile");
            exit;
        }

        $newPasswordEncrypt = $this->Sitefunction->hashPassword($new_password);

        //@bhavesh - 26022026 - password history check
        //@kiran@22082026#passwordHashMigration - 'password' is plaintext (verified against history hashes), 'oldPassword' is already a hash
        $passwordData = [
            'user_id' => $user_id,
            'password' => $new_password,
            'oldPassword' => $user->password
        ];
        $isPasswordUsed = $this->Sitefunction->verifyPasswordHistory($passwordData);
        if($isPasswordUsed == false){
            $this->session->set_flashdata('error', 'You cannot use your previous 5 passwords. Please try a different one.');
            redirect("/admin/user/profile");
            exit;
        }
        //@bhavesh - 26022026 - password history check end

        $array_update = [
            'password' => $newPasswordEncrypt,
            'password_updated_at' => CURRENT_DATETIME,
            'Authorization' => NULL // invalidate any active mobile/API session too
        ];

        $upd = $this->Sitefunction->updateData(
            "users",
            "email",
            $user->email,
            $array_update
        );

        if (!$upd) {
            $this->session->set_flashdata(
                'error',
                'Something went wrong while updating password.'
            );
            redirect("/admin/user/profile");
            exit;
        }

        // Activity Log
        $logData = [
            "action" => "Update",
            "table_name" => "users",
            "table_id" => $user_id,
            "log_type" => "user_password_change",
            "additional_data" => "Password changed by user.",
            "existing_entry" => null
        ];
        
        $this->ActivityLogModel->log_activity($logData);

        // Log this session out too, along with all other active sessions
        $this->session->sess_destroy();
        $message = 'Password changed successfully. Please log in again.';
        redirect('login?returnMsg=' . $message, 'refresh');
    }

    public function mandatoryNewPassword($encrypt_user_id){
        //$token = generate_csrf_token("custom_csrf_token_user_controller");
        //$data['csrf'] = $token;
        $data['user_id'] = $encrypt_user_id;
        $this->load->view("login/mandatory_password", $data);
    }
    
    public function mandatoryNewPasswordStore()
    {
        // CSRF Protection
        //validateCsrf("custom_csrf_token_user_controller");

        // Get user_id from session (Prevent IDOR)
        $user_id = $this->session->userdata('user_id');
        if(!$user_id){
            $user_id = $this->input->post("user_id", TRUE);
            $user_id = $this->Sitefunction->decrypt($user_id);
        }

        // Fetch POST data with XSS filtering
        $password     = $this->input->post("password", TRUE);
        $old_password = $this->input->post("old_password", TRUE);

        $encrypt_user_id = $this->Sitefunction->encrypt($user_id);
        $redirectURL = 'user/reset/mandatorypassword/'.$encrypt_user_id;

        if (empty($user_id) || empty($password) || empty($old_password)) {
            $this->session->set_flashdata('error', 'Invalid request.');
            return redirect($redirectURL);
        }

        // Validate password policy
        $validation = validate_password($password);
        if ($validation !== true) {
            $this->session->set_flashdata('error', $validation);
            return redirect($redirectURL);
        }

        // Use Query Builder (Prevents SQL Injection)
        $user = $this->db->select('password')
                        ->where('user_id', $user_id)
                        ->limit(1)
                        ->get('users')
                        ->row();

        if (!$user) {
            $this->session->set_flashdata('error', 'User not found.');
            return redirect($redirectURL);
        }

        //@kiran@22082026#passwordHashMigration - verify via password_verify(), bcrypt hashes are salted and never equality-matchable
        // Verify old password
        if (!$this->Sitefunction->verifyPassword($old_password, $user->password)) {
            $this->session->set_flashdata('error', 'Old password is incorrect.');
            return redirect($redirectURL);
        }

        // Prevent same password reuse
        if ($this->Sitefunction->verifyPassword($password, $user->password)) {
            $this->session->set_flashdata(
                'error',
                'The new password cannot be the same as your old password.'
            );
            return redirect($redirectURL);
        }

        // Call API (as per your existing logic)
        $this->load->model('AuditDashModel');
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($user_id);

        $params = [
            "user_id"     => $user_id,
            "oldpassword" => $old_password,
            "password"    => $password
        ];

        $url  = site_url() . "api/v1/user/changepass";
        $api_response = $this->Sitefunction->callAPI(
            "POST",
            $url,
            $params,
            $this->Authorization,
            'response'
        );

        if (!empty($api_response) && $api_response->status === 'success') {
            $this->session->set_flashdata('success', $api_response->message);
            $this->session->sess_destroy();
            return redirect('login');
        } else {
            $message = !empty($api_response->message)
                ? $api_response->message
                : 'Unable to change password. Please try again.';
            $this->session->set_flashdata('error', $message);
            return redirect($redirectURL);
        }
    }

}
?>