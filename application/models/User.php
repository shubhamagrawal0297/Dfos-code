<?php

class User extends CI_Model
{
    protected $table_users = 'users';
    protected $table_user_department_locations = 'user_department_locations';
    protected $table_mom_persons = 'mom_persons';
    public function __construct()
    {
        parent::__construct();
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'] ?? null;
    }

    //@kiran@22082026#passwordHashMigration - password compared via password_verify() in PHP, not in SQL (bcrypt hashes are salted, never equality-matchable)
    public function login_admin($email, $password)
    {
        $res_login = $this->db
            ->where('email', trim($email))
            ->where("deleted_at", "0000-00-00 00:00:00")
            ->get($this->table_users);

        if ($res_login->num_rows() > 0) {
            $row = $res_login->row();
            if ($this->Sitefunction->verifyPassword(trim($password), $row->password)) {
                return $row;
            }
        }
        return false;
    }

    public function vendor_login($email, $mom_id)
    {
        $res_login = $this->db
            ->where('person_name', trim($email))
            ->where('mom_id', trim($mom_id))
            ->where("person_type", "Vendor_3p")
            ->get($this->table_mom_persons);

        if ($res_login->num_rows() > 0) {
            return $res_login->row();
        } else {
            return false;
        }
    }

    //@kiran@22082026#passwordHashMigration - password compared via password_verify() in PHP
    public function login_app_28032025($email, $password, $is_admin = null)
    {
        $email = trim($email);
        $password = trim($password);

        $this->db->select("user_id,firstname,lastname,email,user_avatar,user_type,mobile_number,company_id,user_role,selected_module_id,site_id,Authorization,is_new_password,group_id,password_updated_at,created_at,failed_attempts,last_failed_login,enable_mfa,enable_password,enable_sso,password"); // @gunjan@26092024 - added created_at column fot 90 days password policy //@gunjan@27092024 - added failed_attempts and last_failed_login column to check user login failed attempts //@gunjan@30092024 - added enable_infra column to check multifactor authentication //@gunjan@20102024 - added enable_password to check 90 days password update
        $this->db->where("(email = '" . $email . "' OR unique_id = '" . $email . "' OR employee_id = '" . $email . "')");
        $this->db->where("user_status", 0);
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        if (!$is_admin):
            $this->db->where_in("user_role", [3, 4, 5, 6, 7, 8]);
        endif;
        $res = $this->db->get("users");

        if (!$res->num_rows() > 0) {
            return;
        }

        $row = $res->row();
        if (!$this->Sitefunction->verifyPassword($password, $row->password)) {
            return;
        }
        unset($row->password);
        return $row;
    }

    //@kiran@28032025 - Deleted company check added in login screen
    //@kiran@22082026#passwordHashMigration - password compared via password_verify() in PHP, not in SQL (bcrypt hashes are salted, never equality-matchable)
    public function login_app($email, $password, $is_admin = null)
    {
        $email = trim($email);
        $password = trim($password);

        //@mitesh@12022026#For-HeroHMCLUser-added department column
        $this->db->select("u.user_id,u.firstname,u.lastname,u.email,u.user_avatar,u.user_type,u.mobile_number,u.company_id,u.user_role,u.selected_module_id,u.site_id,u.Authorization,u.is_new_password,u.is_reset_password,u.group_id,u.password_updated_at,u.created_at,u.failed_attempts,u.last_failed_login,u.enable_mfa,u.enable_password,u.enable_sso,u.theme_type,u.department,u.password"); // @gunjan@26092024 - added created_at column fot 90 days password policy //@gunjan@27092024 - added failed_attempts and last_failed_login column to check user login failed attempts //@gunjan@30092024 - added enable_infra column to check multifactor authentication //@gunjan@20102024 - added enable_password to check 90 days password update
        $this->db->from("users u");
        $this->db->join("companies c", "u.company_id = c.company_id", "left");
        //@kiran@21082026#sqlinjectionlogin - login field was concatenated into a single-string where(), which CI does not escape
        $this->db->group_start()
                 ->where("u.email", $email)
                 ->or_where("u.unique_id", $email)
                 ->or_where("u.employee_id", $email)
            ->group_end();
        //end@kiran
        $this->db->where("u.user_status", 0);
        $this->db->where("u.deleted_at", "0000-00-00 00:00:00");
        $this->db->where("c.deleted_at", "0000-00-00 00:00:00"); // Added company deleted_at check
        if (!$is_admin):
            $this->db->where_in("u.user_role", [3, 4, 5, 6, 7, 8]);
        endif;

        // Prefer active companies (0) when the same email exists across multiple companies.
        $this->db->order_by('c.company_status', 'ASC');
        $this->db->order_by('u.user_id', 'ASC');
        
        $res = $this->db->get();

        if (!$res->num_rows() > 0) {
            return;
        }

        $row = $res->row();
        if (!$this->Sitefunction->verifyPassword($password, $row->password)) {
            return;
        }
        unset($row->password);
        return $row;
    }

    //@kiran@21082026#mfaChallenge - MFA login challenge state, kept server-side
    //
    // The OTP screen used to post back an AES-CBC blob holding the whole user
    // row, and process_login() trusted it. These helpers replace that blob with
    // an opaque handle so the identity is only ever read from the database.

    /**
     * Rebuild the login payload process_login() expects, from the database.
     * Mirrors login_app()'s select list and its status guards, keyed on user_id.
     */
    public function getLoginDataById($user_id)
    {
        $this->db->select("u.user_id,u.firstname,u.lastname,u.email,u.user_avatar,u.user_type,u.mobile_number,u.company_id,u.user_role,u.selected_module_id,u.site_id,u.Authorization,u.is_new_password,u.is_reset_password,u.group_id,u.password_updated_at,u.created_at,u.enable_mfa,u.enable_password,u.enable_sso,u.theme_type,u.department");
        $this->db->from("users u");
        $this->db->join("companies c", "u.company_id = c.company_id", "left");
        $this->db->where("u.user_id", $user_id);
        $this->db->where("u.user_status", 0);
        $this->db->where("u.deleted_at", "0000-00-00 00:00:00");
        $this->db->where("c.deleted_at", "0000-00-00 00:00:00");
        $res = $this->db->get();

        if (!$res->num_rows() > 0) {
            return false;
        }

        $login_data = $res->row();

        // Same enrichment login_post() applies, since process_login() writes
        // user_avatar straight into the session.
        $login_data->user_avatar = $login_data->user_avatar != ''
            ? site_url() . IMAGES_UPLOAD_DISPLAY_PATH . "profile_pic/" . $login_data->user_avatar
            : site_url() . IMAGES_UPLOAD_DISPLAY_PATH . "user_avatar_default.png";

        return $login_data;
    }

    /**
     * Open a challenge for a user who has passed the password check.
     * Returns the opaque token handed to the client.
     */
    public function createMfaChallenge($user_id, $pending_token = null, $client_ip = null)
    {
        $challenge_token = bin2hex(random_bytes(32));

        // login_post() runs behind an internal cURL call, so ip_address() here is
        // the server itself. The caller passes the real client IP for the audit trail.
        $ip = $client_ip ? $client_ip : $this->input->ip_address();

        $this->db->insert('user_otps', array(
            'user_id'         => $user_id,
            'challenge_token' => $challenge_token,
            'pending_token'   => $pending_token,
            'otp'             => '',
            'otp_hash'        => null,
            'expires_at'      => date('Y-m-d H:i:s'), // replaced when the OTP is issued
            'used'            => 0,
            'attempts'        => 0,
            'resend_count'    => 0,
            'otp_sent_at'     => null,
            'ip_address'      => substr((string) $ip, 0, 45),
            'user_agent'      => substr((string) $this->input->user_agent(), 0, 255),
        ));

        return $challenge_token;
    }

    /**
     * Look up an open challenge. Returns FALSE for unknown, consumed or
     * malformed tokens, so a caller can treat all of them as "sign in again".
     */
    public function getMfaChallenge($challenge_token)
    {
        if (!is_string($challenge_token) || !preg_match('/^[a-f0-9]{64}$/', $challenge_token)) {
            return false;
        }

        $res = $this->db->where('challenge_token', $challenge_token)
                        ->where('used', 0)
                        ->limit(1)
                        ->get('user_otps');

        return $res->num_rows() > 0 ? $res->row() : false;
    }

    /**
     * Attach a freshly generated OTP to an open challenge (also used on resend).
     * Deliberately does NOT reset `attempts`: otherwise resending would reset the
     * guess counter and the attempt cap could be sidestepped indefinitely.
     */
    public function attachOtpToChallenge($id, $otp, $expires_at, $is_resend = false)
    {
        if ($is_resend) {
            $this->db->set('resend_count', 'resend_count + 1', false);
        }

        $this->db->where('id', $id)->update('user_otps', array(
            'otp'         => '',
            'otp_hash'    => hash('sha256', $otp),
            'expires_at'  => $expires_at,
            'otp_sent_at' => date('Y-m-d H:i:s'),
        ));
    }

    public function incrementMfaAttempts($id)
    {
        $this->db->set('attempts', 'attempts + 1', false)
                 ->where('id', $id)
                 ->update('user_otps');
    }

    /** Burn the challenge so it can never be replayed. */
    public function consumeMfaChallenge($id)
    {
        $this->db->where('id', $id)->update('user_otps', array(
            'used'          => 1,
            'used_at'       => date('Y-m-d H:i:s'),
            'otp_hash'      => null,
            'pending_token' => null,
        ));
    }

    /**
     * Activate the JWT that was minted at password-check time. Until this runs,
     * the token is not in users.Authorization and validateHeaderToken() rejects it.
     */
    public function activatePendingToken($user_id, $token)
    {
        if (!$token) {
            return;
        }

        $this->db->where('user_id', $user_id)
                 ->update('users', array('Authorization' => $token));
    }
    //end@kiran@21082026#mfaChallenge

    public function checkEmailRegistered($email) //Gmail Login
    {
        $res_login = $this->db
            ->where('email', trim($email))
            ->where("deleted_at", "0000-00-00 00:00:00")
            ->where("user_status", 0)
            //->where("(user_role = 3 OR user_role = 5 OR user_role = 6)")//@kiran@24032025#ssoMultiEmail
            ->get($this->table_users);

        if ($res_login->num_rows() > 0) {
            return $res_login->row();
        } else {
            return false;
        }
    }

    public function UserList($user_type = null)
    {
        $company_id = $this->session->userdata("company_data")['company_id'];
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];

        if ($user_role == 1) {
            $this->db->where("user_role !=", 1);
            $this->db->where("user_role !=", 2);
        } else if ($user_role == 2) {
            $this->db->where("user_role !=", 1);
            $this->db->where("user_role !=", 2);
        } else if ($user_role == 4) {
            $this->db->where("user_role !=", 1);
            $this->db->where("user_role !=", 2);
            $this->db->where("user_role !=", 4);
        } else if ($user_role == 5) {
            $this->db->where("(user_role = 3 OR user_role = 5 OR user_role = 6)");
        }

        if ($user_type != null) {
            $this->db->where("user_type", $user_type);
        }

        $this->db->where("company_id", $company_id);
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $res = $this->db->get($this->table_users);

        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }

    public function checkEmployeeIdAlreadyExits($table, $fieldname, $id, $fieldname2, $id2)
    {
        $company_id = $this->session->userdata("company_data")['company_id'];

        $tablename = 'table_' . $table;
        $this->db->where($fieldname, $id);
        if ($fieldname2 != null && $id2 != null) {
            $this->db->where($fieldname2 . "!=", $id2);
        }
        $this->db->where("company_id", $company_id);
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $res = $this->db->get($this->$tablename)->row();
        //echo $this->db->last_query();
        return $res;
    }

    /**
     * Check if mobile number is already used by another active user.
     *
     * Rules:
     * 1) Used by a normal/non-IT-admin user (role != 7) in any company → block for everyone.
     * 2) Used by IT admin (role 7):
     *    - Allowed only when target role is also IT admin in a different company.
     *    - Blocked for any other role, and for IT admin in the same company.
     *
     * @param string   $mobile_number
     * @param int|null $exclude_user_id User to exclude (e.g. profile update)
     * @param int|null $user_role       Target user's role being created/updated
     * @param int|null $company_id      Target user's company_id
     * @return bool true = already in use (block), false = allowed
     */
    //@kiran@04082026#mobileOtpLogin - Global unique for non-IT-admin; IT-admin mobile reusable across companies for role 7 only
    public function isMobileNumberAlreadyInUse($mobile_number, $exclude_user_id = null, $user_role = null, $company_id = null)
    {
        $mobile_number = trim((string) $mobile_number);
        if ($mobile_number === '') {
            return false;
        }

        $targetRole = (int) $user_role;

        $this->db->select('u.user_id, u.user_role, u.company_id');
        $this->db->from($this->table_users . ' u');
        $this->db->join('companies c', 'c.company_id = u.company_id', 'inner');
        $this->db->where('u.deleted_at', DELETED_AT_DEFAULT_VAL);
        $this->db->where('c.deleted_at', DELETED_AT_DEFAULT_VAL);
        $this->db->where('u.mobile_number', $mobile_number);
        if ($exclude_user_id !== null && $exclude_user_id !== '') {
            $this->db->where('u.user_id !=', $exclude_user_id);
        }
        $existingUsers = $this->db->get()->result();

        if (empty($existingUsers)) {
            return false;
        }

        foreach ($existingUsers as $existing) {
            
            $existingRole = (int) $existing->user_role;

            // Rule 1: normal/non-IT-admin has this mobile anywhere → always block
            if ($existingRole !== 7) {
                return true;
            }

            // Rule 2: existing is IT admin
            // Non-IT-admin target cannot use an IT-admin mobile
            if ($targetRole !== 7) {
                return true;
            }

            // IT-admin target in the same company → block
            if ($company_id !== null && $company_id !== ''
                && (string) $existing->company_id === (string) $company_id) {
                return true;
            }

            // IT-admin target in a different company → this row does not block; check others
        }

        // Only IT admins in other companies hold this mobile, and target is IT admin → allow
        return false;
    }

    /**
     * Check if email is already used by another active user.
     *
     * Rules (same as mobile):
     * 1) Used by a normal/non-IT-admin user (role != 7) in any company → block for everyone.
     * 2) Used by IT admin (role 7):
     *    - Allowed only when target role is also IT admin in a different company.
     *    - Blocked for any other role, and for IT admin in the same company.
     *
     * @param string   $email
     * @param int|null $exclude_user_id User to exclude (e.g. update)
     * @param int|null $user_role       Target user's role being created/updated
     * @param int|null $company_id      Target user's company_id
     * @return bool true = already in use (block), false = allowed
     */
    //@kiran@04082026#mobileOtpLogin - Shared email uniqueness check (same rules as mobile)
    public function isEmailAlreadyInUse($email, $exclude_user_id = null, $user_role = null, $company_id = null)
    {
        $email = strtolower(trim((string) $email));
        if ($email === '') {
            return false;
        }

        $targetRole = (int) $user_role;

        $this->db->select('u.user_id, u.user_role, u.company_id');
        $this->db->from($this->table_users . ' u');
        $this->db->join('companies c', 'u.company_id = c.company_id', 'inner');
        $this->db->where('u.deleted_at', DELETED_AT_DEFAULT_VAL);
        $this->db->where('c.deleted_at', DELETED_AT_DEFAULT_VAL);
        $this->db->where('u.email', $email);
        if ($exclude_user_id !== null && $exclude_user_id !== '') {
            $this->db->where('u.user_id !=', $exclude_user_id);
        }
        $existingUsers = $this->db->get()->result();

        if (empty($existingUsers)) {
            return false;
        }

        foreach ($existingUsers as $existing) {
            $existingRole = (int) $existing->user_role;

            // Rule 1: normal/non-IT-admin has this email anywhere → always block
            if ($existingRole !== 7) {
                return true;
            }

            // Rule 2: existing is IT admin
            // Non-IT-admin target cannot use an IT-admin email
            if ($targetRole !== 7) {
                return true;
            }

            // IT-admin target in the same company → block
            if ($company_id !== null && $company_id !== ''
                && (string) $existing->company_id === (string) $company_id) {
                return true;
            }

            // IT-admin target in a different company → this row does not block; check others
        }

        // Only IT admins in other companies hold this email, and target is IT admin → allow
        return false;
    }

    public function getSelectedDepartmentLocation($user_id)
    {
        $res = $this->db->query("SELECT group_concat(department_id) as department_id, group_concat(location_id) as location_id FROM user_department_locations where user_id = '" . $user_id . "'");

        if ($res->num_rows() > 0) {
            return $res->result()[0];
        } else {
            return false;
        }
    }

    //@kiran@22082026#passwordHashMigration - password compared via password_verify() in PHP
    public function oldpasswordcheck($user_id, $password)
    {
        $res_login = $this->db
            ->where('user_id', trim($user_id))
            ->get($this->table_users);

        if ($res_login->num_rows() > 0) {
            $row = $res_login->row();
            if ($this->Sitefunction->verifyPassword(trim($password), $row->password)) {
                return $row;
            }
        }
        return false;
    }

    public function getUserSelectedDepartmentName($user_id)
    {
        $res = $this->db->query("SELECT group_concat(department_name) as department_name FROM departments WHERE department_id IN (SELECT department_id FROM $this->table_user_department_locations where user_id = '" . $user_id . "' AND deleted_at ='0000-00-00 00:00:00')");

        if ($res->num_rows() > 0) {
            return $res->result()[0]->department_name;
        } else {
            return false;
        }
    }
    public function getUserSelectedLocationName($user_id)
    {
        $res = $this->db->query("SELECT group_concat(location_name) as location_name FROM locations WHERE location_id IN (SELECT location_id FROM $this->table_user_department_locations where user_id = '" . $user_id . "' AND deleted_at ='0000-00-00 00:00:00')");

        if ($res->num_rows() > 0) {
            return $res->result()[0]->location_name;
        } else {
            return false;
        }
    }

    public function UserListLoginWiseWeb()
    {
        $company_id = $this->session->userdata("company_data")['company_id'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $site_id = $this->session->userdata("is_user_logged_in")['SITE_ID'];

        if ($user_role == 2) {
            $this->db->where("company_id", $company_id);
        } else if ($user_role == 3) {
            $this->db->where("company_id", $company_id);
        } else if ($user_role == 4) {
            $this->db->where("site_id", $site_id);
        } else if ($user_role == 5) {
            $this->db->where("plant_id", $plant_id);
        } else if ($user_role == 6) {
            $this->load->model("DashboardModel");
            $user_department_locations = $this->DashboardModel->getUserDepartmentLocation($user_id);
            $user_departments = $user_department_locations->department_id;
            $user_locations = $user_department_locations->location_id;
            $this->db->where("user_id IN (SELECT user_id FROM user_department_locations WHERE location_id IN (" . $user_locations . "))");
        }

        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $this->db->where("user_status", 0);
        $this->db->where("user_type", "Operator");
        $this->db->where("(user_role = 3 OR user_role = 5 OR user_role = 6)");
        $res = $this->db->get($this->table_users);

        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }

    public function getUserGroupsAndModules($module_id)
    {
        if ($module_id) {
            $module_id = implode(',', array_filter(explode(',', $module_id)));
        }

        $res = $this->db->query("SELECT group_concat(module_name) as module_name FROM modules WHERE module_id IN (" . $module_id . ")");

        if ($res->num_rows() > 0) {
            return $res->row();
        } else {
            return false;
        }
    }

    public function getPlantAdmins($company_id)
    {

        $userlist = $this->db->query("SELECT CONCAT(firstname,' ',lastname) as name,user_id FROM users WHERE company_id = '" . $company_id . "' AND user_role = 5 AND deleted_at = '0000-00-00 00:00:00' AND user_status = 0");

        if ($userlist->num_rows() > 0) {
            return $userlist->result();
        } else {
            return array();
        }
    }

    public function getUsernamesFromIds($userids)
    {
        if (!$userids) {
            return "";
        }
        $userids = trim($userids, ",");
        $userlist = $this->db->query("SELECT GROUP_CONCAT(CONCAT(firstname,' ',lastname)) as name,user_id FROM users WHERE user_id IN ($userids) AND deleted_at = '0000-00-00 00:00:00'");
        if ($userlist->num_rows() > 0) {
            return $userlist->row()->name;
        } else {
            return "";
        }
    }

    public function getUserdataFromIds($userids)
    {
        if (!$userids) {
            return "";
        }
        $userids = trim($userids, ",");
        $userlist = $this->db->query("SELECT CONCAT(CONCAT(firstname,' ',lastname)) as name,user_id,user_type FROM users WHERE user_id IN ($userids) AND deleted_at = '0000-00-00 00:00:00' AND user_status = 0");
        if ($userlist->num_rows() > 0) {
            return $userlist->result();
        } else {
            return array();
        }
    }

    public function getUserdataFromId($user_id)
    {
        if (!$user_id) {
            return "";
        }
        $userlist = $this->db->query("SELECT CONCAT(firstname,' ',lastname) as name,user_id,user_type,mobile_number FROM users WHERE user_id = " . $user_id . "");
        if ($userlist->num_rows() > 0) {
            return $userlist->row();
        } else {
            return "";
        }
    }

    public function getUserEmailFromIds($userids)
    {
        if (!$userids) {
            return "";
        }
        $userids = trim($userids, ",");
        $userlist = $this->db->query("SELECT GROUP_CONCAT(CONCAT(email)) as email,user_id FROM users WHERE user_id IN ($userids)");
        if ($userlist->num_rows() > 0) {
            return $userlist->row()->email;
        } else {
            return "";
        }
    }
    public function getUserResources($user_id = 0)
    {
        $this->db->select("*");
        $this->db->from('locations l');
        $this->db->join('user_department_locations dt', 'dt.location_id=l.location_id');
        $this->db->where('dt.user_id', $user_id);
        $res = $this->db->get();

        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return false;
        }
    }

    public function getUserlistResponsiblity($array_arg)
    {
        //@mitesh@26082025#FlowyUserNodeFilter - user_designation,department added in select list
        $sql = "SELECT CONCAT(firstname,' ',lastname) as name,user_id,user_type,user_designation,department FROM users where company_id = '" . $array_arg['company_id'] . "' AND (user_role > 2 AND user_role !=4) AND deleted_at = '0000-00-00 00:00:00' AND user_status = 0 AND firstname != ''";
        if ($array_arg['module_id']) {
            $sql .= " AND (FIND_IN_SET('" . $array_arg['module_id'] . "', user_modules))"; //OR user_modules = ''
        }
        //@kiran@07072023 - based on area selection set NC userlist
        if ($array_arg['area_id']):
            $sql .= " AND user_id IN (SELECT user_id FROM user_areas WHERE area_id = '" . $array_arg['area_id'] . "')";
        endif;
        if (isset($array_arg['formdata']) && $array_arg['formdata']):
            $fvf_nc_users = $array_arg['formdata']->fvf_nc_users;
            //if(!$array_arg['area_id'] && $fvf_nc_users)://@kiran@25042024#areawisencusers
            if ($fvf_nc_users): //@kiran@25042024#areawisencusers
                $sql .= " AND (user_id IN (" . $fvf_nc_users . "))";
            endif;
        endif;
        /*if(isset($array_arg['formdata']) && $array_arg['formdata']) {
            $fvf_nc_users = $array_arg['formdata']->fvf_nc_users;
            $sql .= " AND (user_id IN (".$fvf_nc_users."))";
            
            //check area assigned to user
            if($array_arg['area_id']):
                $sql .=" AND user_id IN (SELECT user_id FROM user_areas WHERE area_id = '".$array_arg['area_id']."')";
            endif;
        }*/
        $res = $this->db->query($sql);
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return array();
        }
    }

    //@mitesh@26082025#FlowyUserNodeFilter
    public function getUserDesignationAndDepartment($array_arg)
    {
        $sql = "SELECT ".$array_arg['column']." FROM users where company_id = '" . $array_arg['company_id'] . "' AND (user_role > 2 AND user_role !=4) AND deleted_at = '0000-00-00 00:00:00' AND user_status = 0 AND ".$array_arg['column']." IS NOT NULL AND ".$array_arg['column']."!=''";
        if ($array_arg['module_id']) {
            $sql .= " AND (FIND_IN_SET('" . $array_arg['module_id'] . "', user_modules))"; //OR user_modules = ''
        }
        //@kiran@07072023 - based on area selection set NC userlist
        if ($array_arg['area_id']):
            $sql .= " AND user_id IN (SELECT user_id FROM user_areas WHERE area_id = '" . $array_arg['area_id'] . "')";
        endif;
        if (isset($array_arg['formdata']) && $array_arg['formdata']):
            $fvf_nc_users = $array_arg['formdata']->fvf_nc_users;
            if ($fvf_nc_users): //@kiran@25042024#areawisencusers
                $sql .= " AND (user_id IN (" . $fvf_nc_users . "))";
            endif;
        endif;

        $sql.= " GROUP BY ".$array_arg['column']." ORDER BY ".$array_arg['column']." ASC";

        $res = $this->db->query($sql);
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return array();
        }
    }

    public function getNcuserLists()
    {

        $sql = "SELECT CONCAT(`firstname`,' ',`lastname`) as name, `email` FROM `users` WHERE (user_role > 2 AND user_role !=4) AND deleted_at = '0000-00-00 00:00:00' AND user_status = 0";


        $res = $this->db->query($sql);
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return array();
        }
    }




    public function getDistictCompanyIdLists()
    {

        $sql = "SELECT DISTINCT(`company_id`) FROM `users` GROUP BY `company_id`";
        $res = $this->db->query($sql);
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return array();
        }
    }


    public function getAllModuleIdLists($company_id)
    {

        $sql = "SELECT `module_id` FROM `modules` WHERE `company_id` = " . $company_id;
        $res = $this->db->query($sql);
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return array();
        }
    }



    public function saveGenerateJwtToken($tokenData)
    {
        $token = AUTHORIZATION::generateToken($tokenData);
        $res = $this->db->query("UPDATE users SET Authorization = '" . $token . "' WHERE user_id = '" . $tokenData['user_id'] . "'");
        return $token;
    }

    /**
     * IT Admin: one active session per email — clear JWT and push tokens on all company rows.
     */
    public function invalidateItAdminSessionsByEmail($email)
    {
        if (empty($email)) {
            return;
        }

        $this->db->where('email', $email)
                 ->where('user_role', 7)
                 ->where('deleted_at', '0000-00-00 00:00:00')
                 ->update('users', [
                     'Authorization'  => '',
                     'device_android' => '',
                     'device_iphone'  => '',
                 ]);
    }

    /**
     * IT Admin login: clear existing sessions on all company rows before issuing a new token.
     */
    public function clearItAdminSessionsBeforeLogin($userData)
    {
        if (empty($userData->email) || (int) ($userData->user_role ?? 0) !== 7) {
            return;
        }

        $this->invalidateItAdminSessionsByEmail($userData->email);
    }

    public function validateIsWebViewCall($arg)
    {
        $is_web_view = $this->session->userdata("is_user_logged_in")['is_web_view'];
        if ((!$arg['module_id'] || !$arg['Authorization']) && !$is_web_view) {
            return false;
        }
        if ($is_web_view) {
            return true;
        }
        $is_valid  = AUTHORIZATION::validateToken($arg['Authorization']);
        if (!$is_valid) {
            return false;
        }
        $module_data = $this->Sitefunction->fetchData("modules", array("module_id" => $arg['module_id']), "module_id,module_name,module_type,company_id")[0] ?? "";
        $module_session = $this->session->userdata("is_user_logged_in");
        $module_session['module_id'] = $module_data->module_id;
        $module_session['module_insert_id'] = $module_data->module_id;
        $module_session['module_name'] = $module_data->module_name;
        $module_session['module_type'] = $module_data->module_type;
        $module_session['is_web_view'] = 1;

        $company_data = $this->CommonConnectionModel->getIdWiseData("companies", "company_id", $module_data->company_id);
        $company_session = array("company_id" => $company_data->company_id, "company_name" => $company_data->company_name, "company_logo" => $company_data->company_logo, "super_dashboard_status" => $company_data->super_dashboard_status);
        $this->session->set_userdata('company_data', $company_session);

        $this->session->set_userdata('is_user_logged_in', $module_session);
        return true;
    }

    public function userAssignedAreas($user_id)
    {
        $userareas = $this->db->query("SELECT GROUP_CONCAT(area_id) as area_assigned,user_id FROM user_areas WHERE user_id = $user_id AND deleted_at IS NULL");
        if (!$userareas->num_rows() > 0) {
            return "";
        }
        return $userareas->row();
    }
    public function userAssignedPlants($user_id)
    {
        $userplants = $this->db->query("SELECT GROUP_CONCAT(plant_id) as plant_assigned,user_id,GROUP_CONCAT(DISTINCT site_id) as sites_assigned FROM user_plants WHERE user_id = $user_id AND deleted_at = '0000-00-00 00:00:00'");
        if (!$userplants->num_rows() > 0) {
            return "";
        }
        return $userplants->row();
    }
    /*  Get user assigned Lines List
    *   Created By: Vipin
    *   Created At: 03july2023
    */
    public function userAssignedLines($user_id)
    {
        $userareas = $this->db->query("SELECT GROUP_CONCAT(line_id) as line_assigned,user_id FROM user_lines WHERE user_id = $user_id AND deleted_at IS NULL");
        if (!$userareas->num_rows() > 0) {
            return "";
        }
        return $userareas->row();
    }
    public function departmentList_plant_wise($plant_id)
    {
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        if (!empty($plant_id)) {
            $this->db->select('*');
            $this->db->where("plant_id", $plant_id);
            if ($user_role == 6) {
                $this->db->where("department_id IN (SELECT department_id FROM user_department_locations WHERE user_id = '" . $user_id . "')");
            }
            $this->db->where("deleted_at", "0000-00-00 00:00:00");
            $this->db->where("status", 0);
            $res = $this->db->get("departments");
            if ($res->num_rows() > 0) {
                return $res->result();
            } else {
                return array();
            }
        }
    }

    public function lineList_department_wise($department_id)
    {
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        if (!empty($department_id)) {
            $this->db->select('*');
            $this->db->where_in("department_id", $department_id);
            // if($user_role == 6){
            //     $this->db->where("department_id IN (SELECT department_id FROM user_department_locations WHERE user_id = '".$user_id."')");
            // }
            $this->db->where("deleted_at", "0000-00-00 00:00:00");
            $this->db->where("status", 0);
            $res = $this->db->get("lines");
            if ($res->num_rows() > 0) {
                return $res->result();
            } else {
                return array();
            }
        }
    }

    /* New digital twin : Kiran : 16-09-22 */
    public function usersListDigitalTwinNew($arg)
    {
        //show users mapped with modules and site #Vipin@13Dec2023
        if ($arg['user_role'] == 5) {
            $admin_data = $this->db->select('user_modules')->get_where('users', array('user_id' => $this->user_id))->row_array();
            //@maulik@05092024 - // Exclude user roles 7 and 5
            $this->db->where_not_in("user_role", [7, 5]);
            $this->db->group_start();
            if ($arg['site_id']) {
                $this->db->where("site_id", $arg['site_id']);
            }
            $admin_modules = explode(',', $admin_data['user_modules']);
            foreach ($admin_modules as $admin_module) {
                $admin_module = (int) $admin_module;
                if ($admin_module > 0) {
                    $this->db->or_where('FIND_IN_SET(' . $admin_module . ', user_modules) >', 0);
                }
            }
            $this->db->group_end();
        }
        // @maulik@19072024 If user_role is 7, exclude users with user_role 7 from the list
        if ($arg['user_role'] == 7) {
            $this->db->where("user_role <>", 7);
        }
        //end@maulik
        // @maulik@12092024 ##user role search
        // @maulik@29102024 - ## show only enabled modules in modules list, module_status = 0
        $this->db->join('user_role', 'user_role.role_id = users.user_role', 'left');
        $this->db->select("users.*, user_role.role_name as user_role_name, (SELECT GROUP_CONCAT(module_name) FROM modules WHERE FIND_IN_SET(module_id, users.user_modules) AND deleted_at = '0000-00-00 00:00:00' AND module_status = 0) as user_modules_name");
        $this->db->where("company_id", $arg['company_id']);
        //commented by Vipin@13Dec2023
        // if($arg['site_id'] && $arg['user_role'] == 5){
        //     $this->db->where("site_id",$arg['site_id']);
        // }
        // @maulik@08112024 - ## add user_id field also when search user with their id
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        //@bhavesh24032025 - module filter
        if ($arg['module'] && !empty($arg['module'])) {
            $moduleIds = array();
            foreach ((array) $arg['module'] as $moduleId) {
                $moduleId = (int) $moduleId;
                if ($moduleId > 0) {
                    $moduleIds[] = $moduleId;
                }
            }
            if (count($moduleIds) > 0) {
                $mid = implode(',', $moduleIds);
                $this->db->where("CONCAT(',', users.user_modules, ',') REGEXP CONCAT(',(', REPLACE('" . $mid . "', ',', '|'), '),')", null, false);
            }
        }
        if ($arg['searchValue']) {
            // @maulik@13122024 ## add user_designation and role type for search
            //$this->db->having("(user_id LIKE '%" . $arg['searchValue'] . "%' OR firstname LIKE '%" . $arg['searchValue'] . "%' OR lastname LIKE '%" . $arg['searchValue'] . "%' OR CONCAT(firstname,' ',lastname) LIKE '%" . $arg['searchValue'] . "%' OR email LIKE '%" . $arg['searchValue'] . "%' OR employee_id LIKE '%" . $arg['searchValue'] . "%' OR user_modules_name LIKE '%" . $arg['searchValue'] . "%' OR user_type LIKE '%" . $arg['searchValue'] . "%' OR user_role.role_name LIKE '%" . $arg['searchValue'] . "%' OR user_designation LIKE '%" . $arg['searchValue'] . "%'  OR role_type LIKE '%" . $arg['searchValue'] . "%')");
            
            //@bhavesh@24032025 - not passing module search but making it seperate filter for module //@kiran@29032025 - replaced having with where
            $like = $this->db->escape('%' . (string) $arg['searchValue'] . '%');
            $this->db->where("(user_id LIKE $like OR firstname LIKE $like OR lastname LIKE $like OR email LIKE $like OR employee_id LIKE $like OR user_type LIKE $like OR user_role.role_name LIKE $like OR user_designation LIKE $like OR role_type LIKE $like)", null, false);
        }
        if ($arg['is_limit']) {
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }
        if ($arg['user_id']) {
            $this->db->where("user_id", $arg['user_id']);
        }
        $this->db->where("user_role > ", 2);
        //@bhavesh24032025 - for getting total number of records, will return just the number.
        if ($arg['is_total']) {
            return $this->db->count_all_results('users');
        }
        $this->db->order_by('user_id', 'DESC');
        $res = $this->db->get('users');

        if (!$res->num_rows() > 0) {
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();
        //@bhavesh24032025 - avoid using this type of total count, for better performance
        // if ($arg['is_total']) {
        //     return count($result);
        // }

        $data = array();
        foreach ($result as $value):
            $value->name = $value->firstname . " " . $value->lastname;
            $value->user_role_name = $this->Sitefunction->fetchData("user_role", array("role_id" => $value->user_role), "role_name")[0]->role_name ?? "";
            $value->user_qrcode_url = $value->user_qrcode && file_exists(QR_CODE_PATH . "users/" . $value->user_qrcode) ? site_url() . QR_CODE_PATH . "users/" . $value->user_qrcode : "";
            $data[] = $value;
        endforeach;

        return $data;
    }

    // @shiv.shankar - 23/11/26 - Added the function to get fix the filteration issue for the users list from digital twin man
    // @Nilesh@30112026##Digital Twin > Man filter was returning the wrong users.
    // The search box skipped user id, role name, designation, role type and department, and it also matched module names.
    // Search now matches user id, first name, last name, full name, email, employee id, user type, department, designation, role type and role name.
    // Module names stay on the Apply dropdown. A selected module matches when user_modules contains that module id.
    // Role 5 and role 7 keep the same list scope as usersListDigitalTwinNew. users.* is selected so the role join does not replace user columns.

    public function usersListDigitalTwinNewFilter($arg) {
        $this->applyDigitalTwinUserListFilters($arg);

        if (!empty($arg['is_total'])) {
            return (int) $this->db->count_all_results('users');
        }

        // users.* keeps role-table columns from replacing user columns after the role join.
        $this->db->select("users.*, (SELECT GROUP_CONCAT(module_name) FROM modules WHERE find_in_set(module_id, users.user_modules) AND deleted_at = '0000-00-00 00:00:00') as user_modules_name", false);
        if (!empty($arg['is_limit'])) {
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }
        $this->db->order_by('user_id', 'DESC');
        $res = $this->db->get('users');

        if ($res->num_rows() === 0) {
            return array();
        }

        return $this->mapDigitalTwinUserListRows($res->result());
    }

    // @Nilesh@30112026##Company, deleted, role scope, module Apply and search are applied together so the Man list and its total use the same filters.
    private function applyDigitalTwinUserListFilters($arg)
    {
        $this->applyDigitalTwinUserRoleScope($arg);
        $this->db->where("company_id", $arg['company_id']);
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $this->db->join('user_role', 'user_role.role_id = users.user_role', 'left');

        $moduleIds = $this->digitalTwinFilterModuleIds($arg['module'] ?? null);
        if (count($moduleIds) > 0) {
            $this->db->group_start();
            foreach ($moduleIds as $moduleId) {
                $this->db->or_where('FIND_IN_SET(' . $moduleId . ', users.user_modules) >', 0);
            }
            $this->db->group_end();
        }

        if (!empty($arg['user_id'])) {
            $this->db->where("users.user_id", $arg['user_id']);
        }

        $this->db->where("users.user_role >", 2);
        $this->applyDigitalTwinUserListSearch($arg);
    }

    // @Nilesh@30112026##Restored the old Man list scope that this filter had dropped.
    // Role 5 hides roles 5 and 7, then keeps the logged-in site or users who share one of that user's modules. Role 7 hides other role 7 users.
    private function applyDigitalTwinUserRoleScope($arg)
    {
        $loggedInRole = (int) ($arg['user_role'] ?? 0);
        if ($loggedInRole === 5) {
            $this->applyDigitalTwinRoleFiveScope($arg);
            return;
        }
        if ($loggedInRole === 7) {
            $this->db->where('users.user_role <>', 7);
        }
    }

    private function applyDigitalTwinRoleFiveScope($arg)
    {
        $adminModules = $this->digitalTwinLoggedInUserModuleIds();
        $this->db->where_not_in('users.user_role', array(7, 5));
        if (empty($arg['site_id']) && count($adminModules) === 0) {
            return;
        }

        $this->db->group_start();
        if (!empty($arg['site_id'])) {
            $this->db->where('users.site_id', $arg['site_id']);
        }
        foreach ($adminModules as $moduleId) {
            $this->db->or_where('FIND_IN_SET(' . $moduleId . ', users.user_modules) >', 0);
        }
        $this->db->group_end();
    }

    private function digitalTwinLoggedInUserModuleIds()
    {
        $adminUserId = (int) $this->user_id;
        if ($adminUserId <= 0) {
            return array();
        }

        $adminQuery = $this->db->query(
            'SELECT user_modules FROM users WHERE user_id = ' . $adminUserId . ' LIMIT 1'
        );
        if (!is_object($adminQuery) || $adminQuery->num_rows() === 0) {
            return array();
        }

        return $this->digitalTwinFilterModuleIds(explode(',', (string) $adminQuery->row()->user_modules));
    }

    // @Nilesh@30112026##Search was missing the columns shown on the Man list, so role, id, designation and department searches returned no match or the wrong rows.
    // It now matches user id, name, email, employee id, user type, department, designation, role type and role name. Module names are left to the Apply dropdown.
    private function applyDigitalTwinUserListSearch($arg)
    {
        if (!isset($arg['searchValue']) || trim((string) $arg['searchValue']) === '') {
            return;
        }

        $search = $this->db->escape(mb_strtolower(trim((string) $arg['searchValue']), 'UTF-8'));
        $this->db->where(
            "(INSTR(CAST(users.user_id AS CHAR), {$search}) > 0
            OR INSTR(LOWER(COALESCE(users.firstname, '')), {$search}) > 0
            OR INSTR(LOWER(COALESCE(users.lastname, '')), {$search}) > 0
            OR INSTR(LOWER(CONCAT(COALESCE(users.firstname, ''), ' ', COALESCE(users.lastname, ''))), {$search}) > 0
            OR INSTR(LOWER(COALESCE(users.email, '')), {$search}) > 0
            OR INSTR(LOWER(COALESCE(users.employee_id, '')), {$search}) > 0
            OR INSTR(LOWER(COALESCE(users.user_type, '')), {$search}) > 0
            OR INSTR(LOWER(COALESCE(users.department, '')), {$search}) > 0
            OR INSTR(LOWER(COALESCE(users.user_designation, '')), {$search}) > 0
            OR INSTR(LOWER(COALESCE(users.role_type, '')), {$search}) > 0
            OR INSTR(LOWER(COALESCE(user_role.role_name, '')), {$search}) > 0)",
            null,
            false
        );
    }

    // @Nilesh@30112026##Module Apply posts the selection as an array. Casting each id to int stops the query from searching the word Array and failing. An empty selection adds no module filter.
    private function digitalTwinFilterModuleIds($module)
    {
        $moduleIds = array();
        foreach ((array) $module as $moduleId) {
            $moduleId = (int) $moduleId;
            if ($moduleId > 0) {
                $moduleIds[] = $moduleId;
            }
        }
        return $moduleIds;
    }

    private function mapDigitalTwinUserListRows($result)
    {
        $roleNames = $this->digitalTwinUserRoleNames($result);
        $data = array();
        foreach ($result as $value):
            $roleId = (int) $value->user_role;
            $value->name = $value->firstname . " " . $value->lastname;
            $value->user_role_name = $roleNames[$roleId] ?? "";
            $value->user_qrcode_url = $value->user_qrcode && file_exists(QR_CODE_PATH . "users/" . $value->user_qrcode) ? site_url() . QR_CODE_PATH . "users/" . $value->user_qrcode : "";
            $data[] = $value;
        endforeach;

        return $data;
    }

    private function digitalTwinUserRoleNames($result)
    {
        $roleIds = array();
        foreach ($result as $value) {
            $roleId = (int) $value->user_role;
            if ($roleId > 0) {
                $roleIds[$roleId] = $roleId;
            }
        }
        if (count($roleIds) === 0) {
            return array();
        }

        $roleRows = $this->db->select('role_id, role_name')->where_in('role_id', array_values($roleIds))->get('user_role')->result();
        $roleNames = array();
        foreach ($roleRows as $roleRow) {
            $roleId = (int) $roleRow->role_id;
            if (!isset($roleNames[$roleId])) {
                $roleNames[$roleId] = $roleRow->role_name;
            }
        }

        return $roleNames;
    }

    public function resourcesFromUserModules($arg)
    {
        if (!$arg['user_modules']) {
            return array();
        }
        //@kiran@03092025 - Ensure user_modules is a string before explode
        if (is_string($arg['user_modules'])) {
            $arg['user_modules'] = implode(',',array_filter(explode(',', $arg['user_modules'])));
            if(empty($arg['user_modules'])){
                return array();
            }
        }
        //end@kiran
        $this->db->select("location_id as resource_id,location_name as resource_name");
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $this->db->where("location_status", 1);
        $moduleIds = array();
        foreach (explode(',', (string) $arg['user_modules']) as $moduleId) {
            $moduleId = (int) trim($moduleId);
            if ($moduleId > 0) {
                $moduleIds[] = $moduleId;
            }
        }
        if (count($moduleIds) === 0) {
            return array();
        }
        $this->db->where("location_id IN (SELECT location_id FROM machine_maps WHERE module_id IN (" . implode(',', $moduleIds) . ") AND deleted_at = '0000-00-00 00:00:00')", null, false);
        $res = $this->db->get('locations');
        if (!$res->num_rows() > 0) {
            return array();
        }
        return $res->result();
    }
    /*END*/




    public function SubUsersListDigitalTwinNew($arg)
    {

        $this->db->select("id,firstname,lastname,email,phone,is_assigned,created_at,updated_at");
        $this->db->where("deleted_at", "0000-00-00 00:00:00");

        if ($arg['searchValue']) {
            $like = $this->db->escape('%' . (string) $arg['searchValue'] . '%');
            $this->db->having("(firstname LIKE $like OR lastname LIKE $like OR CONCAT(firstname,' ',lastname) LIKE $like OR email LIKE $like)", null, false);
        }
        if ($arg['is_limit']) {
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }
        /*if($arg['id']){
            $this->db->where("id",$arg['id']);
        }*/
        //$this->db->where("user_role > ",2);
        $this->db->order_by('id', 'DESC');
        $res = $this->db->get('signup_temp');

        if (!$res->num_rows() > 0) {
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();

        if ($arg['is_total']) {
            return count($result);
        }

        $data = array();
        foreach ($result as $value):
            $value->name = $value->firstname . " " . $value->lastname;
            $data[] = $value;
        endforeach;

        return $data;
    }

    public function getUsernamesFromIdsNew($userids)
    {
        if (!$userids) {
            return "";
        }
        $userids = trim($userids, ",");
        $userlist = $this->db->query("SELECT GROUP_CONCAT(CONCAT(firstname,' ',lastname)) as name,user_id FROM users WHERE user_id IN ($userids) AND deleted_at = '0000-00-00 00:00:00'");
        if ($userlist->num_rows() > 0) {
            return $userlist->row()->name;
        } else {
            return "";
        }
    }
    /*@Nilesh @05-01-2024*/
    /*get module wise users list */
    public function get_users_module_wise($module_id, $user_role = 3, $user_ids = "")
    {
        $this->db->select("user_id,CONCAT(firstname,' ',lastname) as name,user_type,user_role");
        $this->db->from("users");
        $this->db->where("FIND_IN_SET('" . $module_id . "', `user_modules`)");
        $this->db->where("user_status", 0);
        if (!empty($user_ids)) {
            $this->db->where_in("user_id", $user_ids);
        }
        $this->db->where("user_role", $user_role);
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $this->db->order_by("firstname", 'ASC');
        $res = $this->db->get();
        return $res->num_rows() > 0 ? $res->result() : array();
    }
    /*get selected users list */
    public function getActiveUsers($userids)
    {
        $this->db->select("GROUP_CONCAT(CONCAT(firstname,' ',lastname)) as name");
        $this->db->from("users");
        $this->db->where_in("user_id", explode(",", $userids));
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $res = $this->db->get();
        return $res->num_rows() > 0 ? $res->row()->name : "";
    }
    public function getSelectedUsers($userids)
    {
        $this->db->select("user_id,CONCAT(firstname,' ',lastname) as name");
        $this->db->from("users");
        $this->db->where_in("user_id", explode(",", $userids));
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $res = $this->db->get();
        return $res->num_rows() > 0 ? $res->result() : array();
    }
    /*end*/

    // @maulik@06082024 - modified code
    public function loginWithExtenralDB($email, $password)
    {
        $arg = array(
            "db_host" => DFOS_DB_HOST,
            "db_user" => DFOS_DB_USER,
            "db_password" => DOFS_DB_PASSWORD,
            "db_name" => DFOS_DB_NAME
        );

        $connection = $this->get_connection($arg);
        if ($connection) {
            $email = trim($email);
            $password = trim($password);
            $parts = explode('@', $email);
            $domain = isset($parts[1]) ? $parts[1] : false;
            $domain_id = false;
            if ($domain) {
                // Check if the domain is present in the email_domains table
                $domainQuery = "SELECT id FROM email_domains WHERE domain = '$domain' AND deleted_at IS NULL";
                $domainResult = $connection->query($domainQuery);
                $domainResult = $domainResult->num_rows() > 0 ? $domainResult->row() : "";
                $domain_id = $domainResult->id;
            }

            $serverDataQuery = "SELECT * FROM database_server_data where is_used_for_oauth_login = 1";
            if ($domain_id) {
                $serverDataQuery .= " AND FIND_IN_SET('$domain_id', domain_ids) > 0";
            }

            $serverData = $connection->query($serverDataQuery);
            $serverData = $serverData->num_rows() > 0 ? $serverData->result() : "";

            if (empty($serverData)) {
                $serverDataQuery = "SELECT * FROM database_server_data where is_used_for_oauth_login = 1 AND domain_ids = ''";
                $serverData = $connection->query($serverDataQuery);
                $serverData = $serverData->num_rows() > 0 ? $serverData->result() : "";
            }

            if (!empty($serverData)) {
                foreach ($serverData as $server) {
                    $arg = array(
                        "db_host" => $server->server_host ?? '',
                        "db_user" => $server->server_user ?? '',
                        "db_password" => $server->server_password ?? '',
                        "db_name" => $server->server_database ?? '',
                    );

                    $prodDb = $this->get_connection($arg);

                    if ($prodDb) {
                        $prodDb->select("user_id,firstname,lastname,email,user_avatar,user_type,mobile_number,company_id");
                        $prodDb->where("password", $password);
                        $prodDb->where("(email = '" . $email . "' OR unique_id = '" . $email . "' OR employee_id = '" . $email . "')");
                        $prodDb->where("user_status", 0);
                        $prodDb->where("deleted_at", "0000-00-00 00:00:00");
                        $res = $prodDb->get("users");

                        if ($res->num_rows() > 0) {
                            return $res->row();
                        }
                    }
                }
            }
        }
        return false;
    }


    // mitesh code : working fine  
    // public function loginWithExtenralDB06082024($email, $password)
    // {
    //     $arg = array(
    //         "db_host"=>DFOS_DB_HOST,
    //         "db_user"=>DFOS_DB_USER,
    //         "db_password"=>DOFS_DB_PASSWORD,
    //         "db_name"=>DFOS_DB_NAME
    //     );

    //     $connection = $this->get_connection($arg);
    //     if($connection)
    //     {
    //         $email = trim($email);
    //         $password = trim($password);
    //         $parts = explode('@', $email);
    //         $domain = isset($parts[1])?$parts[1]:false;

    //         $serverDataQuery = "SELECT * FROM database_server_data where is_used_for_oauth_login = 1";

    //         if($domain)
    //         {
    //             $serverDataQuery .= " AND FIND_IN_SET('$domain', server_domain) > 0";
    //         }

    //         $serverData = $connection->query($serverDataQuery);
    //         $serverData = $serverData->num_rows() > 0 ? $serverData->result() : "";

    //         if(empty($serverData))
    //         {
    //             $serverDataQuery = "SELECT * FROM database_server_data where is_used_for_oauth_login = 1 AND server_domain = ''";
    //             $serverData = $connection->query($serverDataQuery);
    //             $serverData = $serverData->num_rows() > 0 ? $serverData->result() : "";
    //         }

    //         if(!empty($serverData))
    //         {
    //             foreach($serverData as $server)
    //             {
    //                 $arg = array(
    //                     "db_host"=>$server->server_host ?? '',
    //                     "db_user"=>$server->server_user ?? '',
    //                     "db_password"=>$server->server_password ?? '',
    //                     "db_name"=>$server->server_database ?? '',
    //                 );

    //                 $prodDb = $this->get_connection($arg);

    //                 if($prodDb)
    //                 {
    //                     $prodDb->select("user_id,firstname,lastname,email,user_avatar,user_type,mobile_number,company_id");
    //                     $prodDb->where("password",$password);
    //                     $prodDb->where("(email = '".$email."' OR unique_id = '".$email."' OR employee_id = '".$email."')");
    //                     $prodDb->where("user_status",0);
    //                     $prodDb->where("deleted_at","0000-00-00 00:00:00");
    //                     $res = $prodDb->get("users");

    //                     if($res->num_rows() > 0){
    //                         return $res->row();
    //                     }
    //                 }
    //             }
    //         }
    //     }
    //     return false;
    // }
    public function get_connection($arg = [])
    {
        $external_db_config = array(
            'hostname' => $arg['db_host'] ?? '',
            'username' => $arg['db_user'] ?? '',
            'password' => $arg['db_password'] ?? '',
            'database' => $arg['db_name'] ?? '',
            'dbdriver' => 'mysqli',  // or any other supported driver
            'dbprefix' => '',
            'pconnect' => FALSE,
            'db_debug' => FALSE,
            'cache_on' => FALSE,
            'cachedir' => '',
            'char_set' => 'utf8',
            'dbcollat' => 'utf8_general_ci',
            'swap_pre' => '',
            'encrypt' => FALSE,
            'compress' => FALSE,
            'stricton' => FALSE,
            'failover' => array(),
            'save_queries' => TRUE
        );
        // Load the Database Utility class
        $this->load->database();

        // Initialize a new database connection
        $external_db = $this->load->database($external_db_config, TRUE);

        // Check if the database connection is successful
        if ($external_db->initialize()) {
            return $external_db;
        } else {
            return false;
        }
    }

    /*
    ** function to save selected module id of user 
    ** Aim : To redirect user to intented (Previous) url after logged in, during that time have to get this stored
    ** module id of user and then save that module id into session so that remaining flow can work smoothly
    */
    public function setSessionModuleId($userId, $moduleId)
    {
        $this->db->where('user_id', $userId);
        $this->db->update($this->table_users, array('web_session_module_id' => $moduleId));

        //@kiran@06122024 -Update module session
        $module_session = $this->session->userdata("is_user_logged_in");
        $module_session['module_id'] = NULL;
        $module_session['module_name'] = NULL;
        $module_session['selected_module'] = NULL;
        $this->session->set_userdata('is_user_logged_in', $module_session);
    }

    public function getSessionModuleId($userId)
    {
        $this->db->select('web_session_module_id');
        $this->db->from($this->table_users);
        $this->db->where('user_id', $userId);
        return $this->db->get()->row();
    }

    //@kiran@20062024#userAdminModule - Check Login User Is Module Admin of current module
    public function checkModuleAdmin($arg = null)
    {
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $module_id = $arg && $arg['module_id'] ? $arg['module_id'] : $module_id;
        if ($user_role == 2) return true; //Company Admin
        if ($user_role == 3) return false; //Normal User
        if ($user_role == 8) return false; //Machine Manager //@kiran@15092025 - Bug - QA Server - For Machine manager role, extra tabs are visible in both UI's for process module
        if(!$module_id) return false; //@kiran@12082025-If module id is not set, then return false
        if ($user_id && $module_id && ($user_role == 5 || $user_role == 7)): // @#ITADMINCHANGES @maulik@18072024 - add it admin role same as normal admin
            $loginData = $this->Sitefunction->fetchData("users", ["user_id" => $user_id], "user_admin_modules")[0] ?? false;
            $adminModules = $loginData->user_admin_modules && is_string($loginData->user_admin_modules) ? array_filter(explode(',', $loginData->user_admin_modules)) : false;
            if ($adminModules && is_array($adminModules) && !in_array($module_id, $adminModules)):
                return false; // This module is not assigned to current login user....
            endif;
        endif;
        return true;
    }
    //End@kiran@20062024

    // @maulik@02082024 - get server names from database_server_data db
    public function getServerNames()
    {
        $arg = array(
            "db_host" => DFOS_DB_HOST,
            "db_user" => DFOS_DB_USER,
            "db_password" => DOFS_DB_PASSWORD,
            "db_name" => DFOS_DB_NAME
        );
        $connection = $this->get_connection($arg);
        if ($connection) {
            $serverDataQuery = "SELECT * FROM database_server_data";

            $serverData = $connection->query($serverDataQuery);
            $serverData = $serverData->num_rows() > 0 ? $serverData->result() : "";
            return $serverData ?? [];
        }
    }

    public function getDomainsList()
    {
        $arg = array(
            "db_host" => DFOS_DB_HOST,
            "db_user" => DFOS_DB_USER,
            "db_password" => DOFS_DB_PASSWORD,
            "db_name" => DFOS_DB_NAME
        );
        $connection = $this->get_connection($arg);
        if ($connection) {
            $serverDataQuery = "SELECT * FROM email_domains where deleted_at IS NULL order by id desc";

            $serverData = $connection->query($serverDataQuery);
            $serverData = $serverData->num_rows() > 0 ? $serverData->result() : "";
            return $serverData ?? [];
        }
    }

    public function getDomainById($domain_id)
    {
        $arg = array(
            "db_host" => DFOS_DB_HOST,
            "db_user" => DFOS_DB_USER,
            "db_password" => DOFS_DB_PASSWORD,
            "db_name" => DFOS_DB_NAME
        );
        $connection = $this->get_connection($arg);
        if ($connection) {
            $serverDataQuery = "SELECT * FROM email_domains where id = $domain_id";

            $serverData = $connection->query($serverDataQuery);
            $serverData = $serverData->num_rows() > 0 ? $serverData->row() : "";
            return $serverData ?? [];
        }
    }
    // end@maulik

    //@gunjan@27092024 -  reset_failed_attempts column while user login sucessfully
    public function reset_failed_attempts($user_id)
    {
        // Update the user record, setting failed_attempts to 0 and resetting last_failed_login
        $data = array(
            'failed_attempts' => 0,
            'last_failed_login' => NULL
        );
        $this->db->where('user_id', $user_id);
        $this->db->update('users', $data);
    }

    //@gunjan@30092024 -  increment_failed_attempts while user attempt login unsucessfully
    public function increment_failed_attempts($user_id)
    {
        // Get the current failed attempts for the user
        $this->db->select('failed_attempts');
        $this->db->where('user_id', $user_id);
        $user = $this->db->get('users')->row();

        if ($user) {
            // Increment the failed attempts and update the last_failed_login timestamp
            $failed_attempts = $user->failed_attempts + 1;

            $data = array(
                'failed_attempts' => $failed_attempts,
                'last_failed_login' => date('Y-m-d H:i:s')  // Update the current time of failed login
            );

            $this->db->where('user_id', $user_id);
            $this->db->update('users', $data);
        }
    }

    //@gunjan@14102024 - Complete login process
    public function process_loginBackup16Oct2024($login_data)
    {
        $login_data = (object) $login_data;

        $session_data = array(
            'USER_ID' => $login_data->user_id,
            'SITE_ID' => $login_data->site_id,
            'USER_NAME' => $login_data->firstname . " " . $login_data->lastname,
            'USER_EMAIL' => $login_data->email,
            'logged_in' => TRUE,
            'USER_ROLE' => $login_data->user_role,
            'user_avatar' => $login_data->user_avatar,
            'user_type' => $login_data->user_type,
            "token" => $login_data->Authorization,
            'group_id' => $login_data->group_id, //@maulik@29-08-2024 ##userpersona
            "last_password_update" => $login_data->password_updated_at //@kiran@23092024#usersessionlogout
        );
        // echo "<pre>";print_r($session_data);exit();
        $this->session->set_userdata('is_user_logged_in', $session_data);

        $company_data = $this->CommonConnectionModel->getIdWiseData("companies", "company_id", $login_data->company_id);
        //@gunjan@11062024-Add theme-color in company data session
        $company_session = array("company_id" => $login_data->company_id, "company_name" => $company_data->company_name, "company_logo" => $company_data->company_logo, "super_dashboard_status" => $company_data->super_dashboard_status, "theme_color" => $company_data->theme_color);
        $this->session->set_userdata('company_data', $company_session);

        $this->session->set_flashdata('success', 'Login Successfully.');

        //code added
        $logArr = array(
            'refuser_id' =>  $login_data->user_id,
            'email' => $login_data->email,
            'ip_address' => $this->input->ip_address(),
            'session_intial_datetime' => date('Y-m-d H:i:s')
        );


        $usrid = $this->CommonConnectionModel->insertLogs("login_logs", $logArr);

        $this->session->set_userdata('user_logs', array('logged_user_id' => $usrid));

        #Check if referrer_url (Previous url before login page) was set or nor
        $referrer_url = $this->session->userdata('referrer_url');
        if ($referrer_url) {
            $selectedModuleId = null;

            $urlParts = parse_url($referrer_url);
            $emailLogId = null;

            // Check if the URL has a query string
            if (isset($urlParts['query'])) {
                parse_str($urlParts['query'], $query);

                if (isset($query['module_id']) && $query['module_id']) { #At first check for module_id is exist in query string or not
                    // Retrieve the value of email_log_id parameter
                    $selectedModuleId = $query['module_id'];
                } else if (isset($query['session_module_id']) && $query['session_module_id']) { #@mitesh@13082024 - if session_module_id found from url and assign its value to selectedModulId (Case is :: when user click on email link having session_module_id then set its session acordingly)
                    // Retrieve the value of session_module_id parameter
                    $selectedModuleId = $query['session_module_id'];
                }
                // Check if email_log_id parameter exists in the query string
                else if (isset($query['email_log_id']) && $query['email_log_id']) {
                    // Retrieve the value of email_log_id parameter
                    $emailLogId = $query['email_log_id'];
                }
            }

            #As a priority we check that if link has query string value with key email_log_id exist or not
            #if exist then based on that we will get module_id from email_logs
            if ($emailLogId) {
                $emailLogData = $this->EmailModel->getEmailLog($emailLogId);
                if ($emailLogData && isset($emailLogData->module_id)) {
                    $selectedModuleId = $emailLogData->module_id;
                }
            } else if (!$selectedModuleId) {
                #get user last selected module id
                $webSessionModuleId = $this->User->getSessionModuleId($login_data->user_id);
                if ($webSessionModuleId && isset($webSessionModuleId->web_session_module_id)) {
                    $selectedModuleId = $webSessionModuleId->web_session_module_id;
                }
            }

            if ($selectedModuleId) {
                $moduleData = $this->CommonConnectionModel->getIdWiseData("modules", "module_id", $selectedModuleId);

                if ($moduleData) {
                    $sessionData = $this->session->userdata("is_user_logged_in");

                    #Set last selected module data into session
                    $sessionData['module_id'] = $moduleData->module_id;
                    $sessionData['module_insert_id'] = $moduleData->module_id;
                    $sessionData['module_name'] = $moduleData->module_name;
                    $sessionData['selected_module'] = $moduleData->module_type;
                    $sessionData['module_type'] = $moduleData->module_type;
                    $sessionData['module_group_id'] = $moduleData->module_group_id;
                    $sessionData['is_plant_asset'] = $moduleData->is_plant_asset;
                    $sessionData['is_aggregator'] = $moduleData->is_aggregator;
                    $sessionData['module_weld_dashboard'] = $moduleData->weld_insight_status;
                    $this->session->set_userdata('is_user_logged_in', $sessionData);
                    //redirect($referrer_url);
                    if (empty($login_data->type)) {
                        redirect($referrer_url);
                    } else {
                        return site_url($referrer_url);
                    }
                }
            } else {
                //@gunjan@26092024 - 90 days password Validation
                $encrypt_user_id = $this->checkPasswordChange($login_data);
                if ($encrypt_user_id) {
                    // redirect('user/reset/mandatorypassword/' . $encrypt_user_id);
                    // return site_url('user/reset/mandatorypassword/' . $encrypt_user_id);
                    if (empty($login_data->type)) {
                        redirect('user/reset/mandatorypassword/' . $encrypt_user_id);
                    } else {
                        return site_url('user/reset/mandatorypassword/' . $encrypt_user_id);
                    }
                } else {
                    // redirect("admin/dashboard");//@kiran@11072024 - IF module id not found in reference url then always direct user to dashboard screen
                    // return site_url('admin/dashboard');
                    if (empty($login_data->type)) {
                        redirect("admin/dashboard");
                    } else {
                        return site_url('admin/dashboard');
                    }
                }
                //@end
                //redirect($referrer_url); 

            }
            //@gunjan@26092024 - 90 days password Validation
            $encrypt_user_id = $this->checkPasswordChange($login_data);
            if ($encrypt_user_id) {
                // redirect('user/reset/mandatorypassword/' . $encrypt_user_id);
                // return site_url('user/reset/mandatorypassword/' . $encrypt_user_id);
                if (empty($login_data->type)) {
                    redirect('user/reset/mandatorypassword/' . $encrypt_user_id);
                } else {
                    return site_url('user/reset/mandatorypassword/' . $encrypt_user_id);
                }
            } else {
                // redirect("admin/dashboard");
                // return site_url('admin/dashboard');
                if (empty($login_data->type)) {
                    redirect("admin/dashboard");
                } else {
                    return site_url('admin/dashboard');
                }
            }
            //@end
        } else if ($login_data->user_role == 1) {
            //@gunjan@26092024 - 90 days password Validation
            $encrypt_user_id = $this->checkPasswordChange($login_data);
            if ($encrypt_user_id) {
                // redirect('user/reset/mandatorypassword/' . $encrypt_user_id);
                // return site_url('user/reset/mandatorypassword/' . $encrypt_user_id);
                if (empty($login_data->type)) {
                    redirect('user/reset/mandatorypassword/' . $encrypt_user_id);
                } else {
                    return site_url('user/reset/mandatorypassword/' . $encrypt_user_id);
                }
            } else {
                // redirect("admin/company/list");
                // return site_url('admin/company/list');
                if (empty($login_data->type)) {
                    redirect("admin/company/list");
                } else {
                    return site_url('admin/company/list');
                }
            }
            //@end
        } else if ($login_data->user_role == 7) {
            // redirect("admin/digital/twin");
            //@gunjan@26092024 - 90 days password Validation
            $encrypt_user_id = $this->checkPasswordChange($login_data);
            if ($encrypt_user_id) {
                if (empty($login_data->type)) {
                    redirect('user/reset/mandatorypassword/' . $encrypt_user_id);
                } else {
                    return site_url('user/reset/mandatorypassword/' . $encrypt_user_id);
                }
                // redirect('user/reset/mandatorypassword/' . $encrypt_user_id);
                // return site_url('user/reset/mandatorypassword/' . $encrypt_user_id);
            } else {
                if (empty($login_data->type)) {
                    redirect("admin/dashboard");
                } else {
                    return site_url('admin/dashboard');
                }
                // redirect("admin/dashboard"); // @maulik@18072024 - redirect to module list screen if user role is 7:IT Admin
                // return site_url('admin/dashboard');
            }
            //@end
        } else {
            //@gunjan@26092024 - 90 days password Validation
            $encrypt_user_id = $this->checkPasswordChange($login_data);
            if ($encrypt_user_id) {
                if (empty($login_data->type)) {
                    redirect('user/reset/mandatorypassword/' . $encrypt_user_id);
                } else {
                    return site_url('user/reset/mandatorypassword/' . $encrypt_user_id);
                }
            } else {
                // redirect("admin/dashboard");
                // return site_url('admin/dashboard');
                if (empty($login_data->type)) {
                    redirect("admin/dashboard");
                } else {
                    return site_url('admin/dashboard');
                }
            }
            //@end

        }
    }

    //@mitesh@19092026#ForceThemeType2 - theme_type must always be 2; heal DB if still on old UI
    public function ensureThemeTypeIsNewUi($login_data)
    {
        $themeType = isset($login_data->theme_type) ? (int) $login_data->theme_type : 0;
        if ($themeType === 2) {
            return 2;
        }

        $userId = isset($login_data->user_id) ? (int) $login_data->user_id : 0;
        if ($userId > 0) {
            $this->db->where('user_id', $userId)->update('users', ['theme_type' => 2]);
        }

        $login_data->theme_type = 2;
        return 2;
    }

    public function process_login($login_data)
    {
        $login_data = (object) $login_data;

        //@kiran@25082026#forcedPasswordReset - Web: no session until password is changed
        if (!$this->isNativeAppClient($login_data->device_type ?? null)) {
            $mandatoryRedirect = $this->redirectWebToMandatoryPasswordIfRequired($login_data);
            if ($mandatoryRedirect === true) {
                return;
            }
            if (is_string($mandatoryRedirect)) {
                return $mandatoryRedirect;
            }

            $ninetyDayRedirect = $this->redirectWebTo90DayPasswordIfRequired($login_data);
            if ($ninetyDayRedirect === true) {
                return;
            }
            if (is_string($ninetyDayRedirect)) {
                return $ninetyDayRedirect;
            }
        }

        $session_data = array(
            'USER_ID' => $login_data->user_id,
            'SITE_ID' => $login_data->site_id,
            'USER_NAME' => $login_data->firstname . " " . $login_data->lastname,
            'USER_EMAIL' => $login_data->email,
            'logged_in' => TRUE,
            'USER_ROLE' => $login_data->user_role,
            'user_avatar' => $login_data->user_avatar,
            'user_type' => $login_data->user_type,
            "token" => $login_data->Authorization,
            'group_id' => $login_data->group_id, //@maulik@29-08-2024 ##userpersona
            "last_password_update" => $login_data->password_updated_at, //@kiran@23092024#usersessionlogout
            'selected_theme' => $this->ensureThemeTypeIsNewUi($login_data), //@bhavesh@15072025- Add selected theme in session data //@mitesh@19092026#ForceThemeType2
            // @gunjan@10092024 - #vaptreport - Application is Vulnerable to Session Fixation
            'ipaddress' => $_SERVER['REMOTE_ADDR'],
            'useragent' => $_SERVER['HTTP_USER_AGENT'],
            'department' => $login_data->department //@mitesh@12022026#For-HeroHMCLUser
            //@end
        );

        //@kiran@25112024 - VAPT Session fixation issue resolved
        $this->session->sess_regenerate(TRUE);

        // echo "<pre>";print_r($session_data);exit();
        $this->session->set_userdata('is_user_logged_in', $session_data);

        $company_data = $this->CommonConnectionModel->getIdWiseData("companies", "company_id", $login_data->company_id);
        //@gunjan@11062024-Add theme-color in company data session//@kiran@23042025-Improvement - Welcome text color set option for either white or black
        $company_session = array("company_id" => $login_data->company_id, "company_name" => $company_data->company_name, "company_logo" => $company_data->company_logo, "super_dashboard_status" => $company_data->super_dashboard_status, "theme_color" => $company_data->theme_color,"font_color"=>$company_data->font_color);
        $this->session->set_userdata('company_data', $company_session);
        enable_announcement_popup();

        $this->session->set_flashdata('success', 'Login Successfully.');

        //code added
        $logArr = array(
            'refuser_id' =>  $login_data->user_id,
            'email' => $login_data->email,
            'ip_address' => $this->input->ip_address(),
            'session_intial_datetime' => date('Y-m-d H:i:s')
        );


        $usrid = $this->CommonConnectionModel->insertLogs("login_logs", $logArr);

        $this->session->set_userdata('user_logs', array('logged_user_id' => $usrid));

        #Check if referrer_url (Previous url before login page) was set or nor
        $referrer_url = $this->session->userdata('referrer_url');

        //@kiran@27022026#newvapt2026 - OTP send & verify (VAPT Hardened)
        if($login_data->is_mfa_login == 1){
            return true;
        }
        //end@kiran

        $grafanaReturn = $this->takeGrafanaAuthReturn();
        if ($grafanaReturn !== '') {
            if (empty($login_data->type)) {
                redirect($grafanaReturn);
            }
            return site_url($grafanaReturn);
        }

        //@kiran@10022026#impSecurityResetpassword
        if ($referrer_url && $this->isPasswordResetReferrer($referrer_url)) {
            $this->session->unset_userdata('referrer_url');
            $referrer_url = '';
        }
        //end@kiran

        if ($referrer_url) {
            $selectedModuleId = null;

            $urlParts = parse_url($referrer_url);
            $emailLogId = null;

            // Check if the URL has a query string
            if (isset($urlParts['query'])) {
                parse_str($urlParts['query'], $query);

                if (isset($query['module_id']) && $query['module_id']) { #At first check for module_id is exist in query string or not
                    // Retrieve the value of email_log_id parameter
                    $selectedModuleId = $query['module_id'];
                } else if (isset($query['session_module_id']) && $query['session_module_id']) { #@mitesh@13082024 - if session_module_id found from url and assign its value to selectedModulId (Case is :: when user click on email link having session_module_id then set its session acordingly)
                    // Retrieve the value of session_module_id parameter
                    $selectedModuleId = $query['session_module_id'];
                }
                // Check if email_log_id parameter exists in the query string
                else if (isset($query['email_log_id']) && $query['email_log_id']) {
                    // Retrieve the value of email_log_id parameter
                    $emailLogId = $query['email_log_id'];
                }
            }

            #As a priority we check that if link has query string value with key email_log_id exist or not
            #if exist then based on that we will get module_id from email_logs
            if ($emailLogId) {
                $emailLogData = $this->EmailModel->getEmailLog($emailLogId);
                if ($emailLogData && isset($emailLogData->module_id)) {
                    $selectedModuleId = $emailLogData->module_id;
                }
            } else if (!$selectedModuleId) {
                #get user last selected module id
                $webSessionModuleId = $this->User->getSessionModuleId($login_data->user_id);
                if ($webSessionModuleId && isset($webSessionModuleId->web_session_module_id)) {
                    $selectedModuleId = $webSessionModuleId->web_session_module_id;
                }
            }

            if ($selectedModuleId) {
                $moduleData = $this->CommonConnectionModel->getIdWiseData("modules", "module_id", $selectedModuleId);

                if ($moduleData) {
                    $sessionData = $this->session->userdata("is_user_logged_in");

                    //@kiran@01122025#showExpireOnModuleclick - Migration to add 'show_expiry_alert_on_click' column to 'modules' table
                    if($moduleData->show_expiry_alert_on_click == 1){
                        redirect('admin/dashboard/new?clear=1');
                    }
                    //end@kiran

                    #Set last selected module data into session
                    $sessionData['module_id'] = $moduleData->module_id;
                    $sessionData['module_insert_id'] = $moduleData->module_id;
                    $sessionData['module_name'] = $moduleData->module_name;
                    $sessionData['selected_module'] = $moduleData->module_type;
                    $sessionData['module_type'] = $moduleData->module_type;
                    $sessionData['module_group_id'] = $moduleData->module_group_id;
                    $sessionData['is_plant_asset'] = $moduleData->is_plant_asset;
                    $sessionData['is_aggregator'] = $moduleData->is_aggregator;
                    $sessionData['module_weld_dashboard'] = $moduleData->weld_insight_status;
                    $this->session->set_userdata('is_user_logged_in', $sessionData);
                    //redirect($referrer_url);
                    //@gunjan@16102024 - redirection will on basis of type if type=otp then it will return the url otherwise reirect the page directly
                    if (empty($login_data->type)) {
                        redirect($referrer_url);
                    } else {
                        return site_url($referrer_url);
                        //return $referrer_url;//@mitesh@29102024 - To fix the redirection
                    }
                    //@end
                }
            } else {
                //@gunjan@16102024 - redirection will on basis of type if type=otp then it will return the url otherwise reirect the page directly
                // redirect("admin/dashboard");//@kiran@11072024 - IF module id not found in reference url then always direct user to dashboard screen
                if (empty($login_data->type)) {
                    if($login_data->theme_type == 2) {
                        redirect("admin/dashboard/new"); //@bhavesh@15072025-new design dashboard redirection
                    } else {
                        redirect("admin/dashboard");    //@kiran@11072024 - IF module id not found in reference url then always direct user to dashboard screen
                    }
                    //redirect("admin/dashboard"); //@kiran@11072024 - IF module id not found in reference url then always direct user to dashboard screen
                } else {
                    if($login_data->theme_type == 2) {
                        return site_url("admin/dashboard/new"); //@bhavesh@15072025-new design dashboard redirection
                    } else {
                        return site_url('admin/dashboard'); //@kiran@11072024 - IF module id not found in reference url then always direct user to dashboard screen
                    }
                }
                //@end
                //redirect($referrer_url); 

            }
            //@gunjan@16102024 - redirection will on basis of type if type=otp then it will return the url otherwise reirect the page directly
            if (empty($login_data->type)) {
                if($login_data->theme_type == 2) {
                    redirect("admin/dashboard/new"); //@bhavesh@15072025-new design dashboard redirection
                } else {
                    redirect("admin/dashboard");
                }
            } else {
                if($login_data->theme_type == 2) {
                    return site_url("admin/dashboard/new"); //@bhavesh@15072025-new design dashboard redirection
                } else {
                    return site_url('admin/dashboard');
                }
            }
            //@end
        } else if ($login_data->user_role == 1) {
            //@gunjan@16102024 - redirection will on basis of type if type=otp then it will return the url otherwise reirect the page directly
            if (empty($login_data->type)) {
                redirect("admin/company/list");
            } else {
                return site_url('admin/company/list');
            }
            //@end
        } else if ($login_data->user_role == 7) {
            // redirect("admin/digital/twin");
            //@gunjan@16102024 - redirection will on basis of type if type=otp then it will return the url otherwise reirect the page directly
            if (empty($login_data->type)) {
                if($login_data->theme_type == 2) {
                    redirect("admin/dashboard/new"); //@bhavesh@15072025-new design dashboard redirection
                } else {
                    redirect("admin/dashboard"); // @maulik@18072024 - redirect to module list screen if user role is 7:IT Admin
                }
            } else {
                if($login_data->theme_type == 2) {
                    return site_url("admin/dashboard/new"); //@bhavesh@15072025-new design dashboard redirection
                } else {
                    return site_url('admin/dashboard'); // @maulik@18072024 - redirect to module list screen if user role is 7:IT Admin
                }
            }
            // redirect("admin/dashboard"); // @maulik@18072024 - redirect to module list screen if user role is 7:IT Admin
            // return site_url('admin/dashboard');
            //@end
        } else {
            //@gunjan@16102024 - redirection will on basis of type if type=otp then it will return the url otherwise reirect the page directly
            if (empty($login_data->type)) {
                if($login_data->theme_type == 2) {
                    redirect("admin/dashboard/new"); //@bhavesh@15072025-new design dashboard redirection
                } else {
                    redirect("admin/dashboard");
                }
            } else {
                if($login_data->theme_type == 2) {
                    return site_url("admin/dashboard/new"); //@bhavesh@15072025-new design dashboard redirection
                } else {
                    return site_url('admin/dashboard');
                }
            }
            //@end
        }
    }

    /**
     * User must complete a forced password change before continuing (web redirect or app is_new_password flow).
     * is_reset_password = 1 : admin-initiated reset (Digital Twin toggle, etc.)
     * is_new_password   = 1 : mandatory / first-login / expired password flag.
     */
    public function requiresForcedPasswordReset($user)
    {
        $resetRequired = isset($user->is_reset_password) && (int) $user->is_reset_password === 1;
        $newPasswordRequired = isset($user->is_new_password) && (int) $user->is_new_password === 1;

        return $resetRequired || $newPasswordRequired;
    }

    /**
     * Mint a one-time token and return the mandatory password-change URL.
     */
    public function issueLoginPasswordResetRedirect($user_id)
    {
        $token = bin2hex(random_bytes(32));

        $this->db->where('user_id', (int) $user_id)->update('users', [
            'reset_token'        => $token,
            'reset_token_expiry' => date('Y-m-d H:i:s', strtotime('+15 minutes')),
        ]);

        return site_url('user/reset/mandatorypassword/' . $token);
    }

    /**
     * True when the client is a native Android/iOS app (not the web login flow).
     */
    public function isNativeAppClient($deviceType)
    {
        return in_array(strtolower(trim((string) $deviceType)), ['android', 'iphone'], true);
    }

    /**
     * SSO / social sign-in (Outlook, Google, Apple, etc.) — not email/password login.
     */
    public function isSocialLoginType($loginType)
    {
        return in_array(strtolower(trim((string) $loginType)), ['outlook', 'google', 'apple', 'gmail'], true);
    }

    /**
     * True when the current flow is SSO/social (session, API login_type, or payload flag).
     */
    public function isSocialLoginContext($login_data = null)
    {
        if (!empty($this->session->userdata('is_sociallogin'))) {
            return true;
        }

        if ($login_data !== null) {
            $login_data = (object) $login_data;

            if (!empty($login_data->is_social_login) && (int) $login_data->is_social_login === 1) {
                return true;
            }

            if ($this->isSocialLoginType($login_data->login_type ?? null)) {
                return true;
            }
        }

        return false;
    }

    /**
     * SSO users must not be sent through local MFA / password-reset gates.
     */
    public function applySocialLoginApiFlags($login_data, $loginType = null)
    {
        $login_data = (object) $login_data;

        if ($loginType !== null) {
            $login_data->login_type = strtolower(trim((string) $loginType));
        }

        if (!$this->isSocialLoginContext($login_data)) {
            return $login_data;
        }

        $login_data->is_social_login   = 1;
        $login_data->is_new_password   = '0';
        $login_data->is_reset_password = '0';
        $login_data->enable_mfa        = '0';
        $login_data->enable_password   = '0';

        foreach (['dataValue', 'email_encrypted', 'masked_mobile', 'otp_session_token', 'mfa_otp_error'] as $field) {
            unset($login_data->$field);
        }

        return $login_data;
    }

    /**
     * Refresh is_reset_password / is_new_password from the database onto a login payload.
     */
    public function refreshPasswordResetFlags($login_data)
    {
        $login_data = (object) $login_data;
        $userId = (int) ($login_data->user_id ?? 0);
        if ($userId <= 0) {
            return $login_data;
        }

        $row = $this->db->select('is_reset_password, is_new_password')
            ->from('users')
            ->where('user_id', $userId)
            ->limit(1)
            ->get()
            ->row();

        if ($row) {
            $login_data->is_reset_password = $row->is_reset_password;
            $login_data->is_new_password   = $row->is_new_password;
        }

        return $login_data;
    }

    /**
     * Native apps: surface mandatory change via is_new_password + changepass (no web redirect).
     */
    public function applyNativePasswordResetFlags($login_data)
    {
        if ($this->isSocialLoginContext($login_data)) {
            return $this->applySocialLoginApiFlags($login_data);
        }

        $login_data = $this->refreshPasswordResetFlags($login_data);

        if ($this->requiresForcedPasswordReset($login_data)) {
            $login_data->is_new_password      = '1';
            $login_data->is_new_password_Msg  = "You need to update your password because this is the first time you're signing in, or because your password has expired.";
        }

        return $login_data;
    }

    /**
     * Clear partial login state so web users are not considered logged in before password reset.
     */
    private function clearPreAuthSessionState()
    {
        foreach ([
            'is_user_logged_in',
            'company_data',
            'otp_session_token',
            'otp_masked_mobile',
            'login_email_id',
            'login_user_id',
            'user_logs',
            'token',
        ] as $key) {
            $this->session->unset_userdata($key);
        }
    }

    /**
     * Web only: redirect to mandatory password screen without starting a user session.
     *
     * @return false|string|true false = not required; string = URL for MFA/API callers; true = redirect issued
     */
    public function redirectWebToMandatoryPasswordIfRequired($login_data)
    {
        $login_data = (object) $login_data;

        if ($this->isSocialLoginContext($login_data)) {
            return false;
        }

        if (isset($login_data->user_role) && (int) $login_data->user_role <= 2) {
            return false;
        }

        if ($this->isNativeAppClient($login_data->device_type ?? null)) {
            return false;
        }

        $login_data = $this->refreshPasswordResetFlags($login_data);

        if (!$this->requiresForcedPasswordReset($login_data)) {
            return false;
        }

        $resetUrl = $this->issueLoginPasswordResetRedirect($login_data->user_id);
        $this->clearPreAuthSessionState();
        $this->session->unset_userdata('referrer_url');
        $this->session->set_flashdata(
            'success',
            'Please change your password to continue.'
        );

        if (!empty($login_data->type)) {
            return $resetUrl;
        }

        redirect($resetUrl);
        return true;
    }

    /**
     * Web only: 90-day expired password — redirect without starting a session.
     *
     * @return false|string|true
     */
    public function redirectWebTo90DayPasswordIfRequired($login_data)
    {
        $login_data = (object) $login_data;

        if ($this->isSocialLoginContext($login_data)) {
            return false;
        }

        if (isset($login_data->user_role) && (int) $login_data->user_role <= 2) {
            return false;
        }

        if ($this->isNativeAppClient($login_data->device_type ?? null)) {
            return false;
        }

        if (empty($login_data->enable_password) || (int) $login_data->enable_password !== 1) {
            return false;
        }

        $encrypt_user_id = $this->checkPasswordChange($login_data);
        if (!$encrypt_user_id) {
            return false;
        }

        $newPasswordUrl = site_url('user/reset/newpassword/' . $encrypt_user_id);
        $this->clearPreAuthSessionState();
        $this->session->set_flashdata(
            'error',
            'Your password has expired as part of our 90-day security policy. Please update your password to continue accessing your account.'
        );

        if (!empty($login_data->type)) {
            return $newPasswordUrl;
        }

        redirect($newPasswordUrl);
        return true;
    }

    /** @deprecated Use redirectWebToMandatoryPasswordIfRequired */
    public function resolvePostLoginPasswordReset($login_data)
    {
        return $this->redirectWebToMandatoryPasswordIfRequired($login_data);
    }

    private function getMandatoryPasswordLoginRedirect($login_data)
    {
        if ($this->isSocialLoginContext($login_data)) {
            return false;
        }
        if (empty($login_data->is_new_password) || $login_data->is_new_password != 1) {
            return false;
        }
        if (isset($login_data->user_role) && (int) $login_data->user_role <= 2) {
            return false;
        }

        $this->session->unset_userdata('referrer_url');
        $this->session->set_flashdata('success', 'Your session has expired. Please change your password for your account security.');
        if (empty($login_data->type)) {
            redirect('admin/mandatoryPasswordAlert/');
            return true;
        }
        return site_url('admin/mandatoryPasswordAlert/');
    }

    public function takeGrafanaAuthReturn()
    {
        $path = (string) $this->session->userdata('grafana_auth_return');
        if (!$this->isGrafanaAuthorizePath($path)) {
            if ($path !== '') {
                $this->session->unset_userdata('grafana_auth_return');
            }
            return '';
        }
        $this->session->unset_userdata('grafana_auth_return');
        return $path;
    }

    private function isGrafanaAuthorizePath($path)
    {
        if (!is_string($path) || strpos($path, 'admin/grafana/authorize?') !== 0) {
            return false;
        }
        if (strpos($path, '://') !== false || strpos($path, "\n") !== false || strpos($path, "\r") !== false) {
            return false;
        }
        return true;
    }

    private function isPasswordResetReferrer($referrer_url)
    {
        $staleParts = array(
            'user/resetpassword',
            'user/reset/mandatorypassword',
            'user/reset/newpassword',
            'admin/mandatoryPasswordAlert',
        );
        foreach ($staleParts as $part) {
            if (strpos($referrer_url, $part) !== false) {
                return true;
            }
        }
        return false;
    }
    //@end

    //@gunjan@26092024 - 90 days password Validation
    public function checkPasswordChange($login_data)
    {
        $login_data = (object) $login_data;
        // Check if password_updated_at exists or fallback to created_at
        $checkPasswordDate = $login_data->password_updated_at ?? $login_data->created_at;

        // Check how many days have passed since password was last updated
        $passwordUpdatedAt = strtotime($checkPasswordDate);
        $currentDate = time();
        $daysSinceLastUpdate = ($currentDate - $passwordUpdatedAt) / (60 * 60 * 24); // Convert to days

        // If password is older than 90 days, redirect to reset password page
        if ($daysSinceLastUpdate > 90) {
            $this->session->set_flashdata('error', 'Your password has expired as part of our 90-day security policy. Please update your password to continue accessing your account.');

            // Encrypt user ID and redirect to password reset page
            $encrypt_user_id = $this->Sitefunction->encrypt($login_data->user_id);
            return  $encrypt_user_id;
        }
    }
    //@end

    //@kiran@03042025#companyselectscreenapp - Feature - Company Listing to be shown if IT Admin mapped with multiple companies - API
    function isCompanySelectScreenShow_08052025($userData){
        if (in_array($userData->user_role, [2, 7])) {
            $emailData = $this->db->from("users u")
                ->select('COUNT(u.email) as total_email')
                ->join("companies c", "c.company_id = u.company_id", "inner")
                ->where("u.email", $userData->email)
                ->where("u.deleted_at", "0000-00-00 00:00:00")
                ->where("u.user_status", 0)
                ->where_in("u.user_role", [2, 7])
                ->where("c.company_status", 0)
                ->where("c.deleted_at", "0000-00-00 00:00:00")
                ->get()
                ->row();
            if ($emailData && $emailData->total_email > 1) {
                return 1; //Show company select screen
            }
        }
        return 0; //Skip company select screen
    }

    //@kiran@08052025#companyselectscreenapp - Feature - Company Listing to be shown if IT Admin mapped with multiple companies - API #socialloginenable
    function isCompanySelectScreenShow($userData) {
        
        // Only proceed for specific user roles
        if (!in_array($userData->user_role, [2, 7])) {
            return 0;
        }

        // Get platform type from request headers
        //$headers = $this->input->request_headers();
        //$platform_type = $headers['platform_type'] ?? null;
        $platform_type = getHeaderDataByName("platform_type"); //@kiran@29012026#headernamechangephpfpm

        // Build query to count valid company associations
        $this->db->from("users u")
            ->select('COUNT(u.email) as total_email')
            ->join("companies c", "c.company_id = u.company_id", "inner")
            ->where("u.email", $userData->email)
            ->where("u.deleted_at", "0000-00-00 00:00:00")
            ->where("u.user_status", 0)
            ->where("c.company_status", 0)
            ->where("c.deleted_at", "0000-00-00 00:00:00");

        // @kiran@08052025 - Note: Company admin login disabled for App team (platform_type != 1)
        if ($platform_type != 1) { // App platform
            $this->db->where_in("u.user_role", [7]);
        } else {
            $this->db->where_in("u.user_role", [2, 7]);
        }

        $emailData = $this->db->get()->row();

        // Show company select screen if user has multiple valid company associations
        return ($emailData && $emailData->total_email > 1) ? 1 : 0;
    }
    
    //@kiran@040402025 - Improvement - Implement Outlook login reference URL redirection functionalit
    function redirectToRefererUrl($arg){
        $referrer_url = $arg['referrer_url'];
        $user_id = $arg['user_id'];
        $login_data = $arg['login_data'];
        //Set module in session
        $selectedModuleId = $this->getModuleIdFromReferrerUrl($referrer_url,$user_id);
        if ($selectedModuleId) {
            $this->setModuleSessionData($selectedModuleId);
        }
        //end
        if (empty($login_data->type)) {
            redirect($referrer_url);
        } else {
            return site_url($referrer_url);
        }
    }
    private function getModuleIdFromReferrerUrl($referrer_url,$user_id){
        $urlParts = parse_url($referrer_url);
        $selectedModuleId = null;
        $emailLogId = null;
        if (isset($urlParts['query'])) {
            parse_str($urlParts['query'], $query);
            // Check for module_id or session_module_id first
            if (!empty($query['module_id'])) {
                $selectedModuleId = $query['module_id'];
            } elseif (!empty($query['session_module_id'])) {
                $selectedModuleId = $query['session_module_id'];
            } elseif (!empty($query['email_log_id'])) {
                $emailLogId = $query['email_log_id'];
            }
        }
        // If we have email_log_id but no module_id yet
        if ($emailLogId && !$selectedModuleId) {
            $emailLogData = $this->EmailModel->getEmailLog($emailLogId);
            $selectedModuleId = $emailLogData->module_id ?? null;
        }
        // Fallback to user's last selected module
        if (!$selectedModuleId) {
            $webSessionModuleId = $this->User->getSessionModuleId($user_id);
            $selectedModuleId = $webSessionModuleId->web_session_module_id ?? null;
        }
        return $selectedModuleId;
    }
    private function setModuleSessionData($moduleId) {
        $moduleData = $this->CommonConnectionModel->getIdWiseData("modules", "module_id", $moduleId);
        if (!$moduleData) return false;
        $sessionData = $this->session->userdata("is_user_logged_in");
        $sessionData += [
            'module_id' => $moduleData->module_id,
            'module_insert_id' => $moduleData->module_id,
            'module_name' => $moduleData->module_name,
            'selected_module' => $moduleData->module_type,
            'module_type' => $moduleData->module_type,
            'module_group_id' => $moduleData->module_group_id,
            'is_plant_asset' => $moduleData->is_plant_asset,
            'is_aggregator' => $moduleData->is_aggregator,
            'module_weld_dashboard' => $moduleData->weld_insight_status
        ];
        $this->session->set_userdata('is_user_logged_in', $sessionData);
        return true;
    }
    public function checkPasswordExpired($login_data) {
        // Get relevant timestamp (prefers password_updated_at, falls back to created_at)
        $checkDate = $login_data->password_updated_at ?? $login_data->created_at ?? null;
        // Calculate days since last update
        $daysSinceUpdate = (time() - strtotime($checkDate)) / 86400;
        // Check 90-day policy
        if ($daysSinceUpdate > 90) {
            $encrypt_user_id = $this->Sitefunction->encrypt($login_data->user_id);
            return $encrypt_user_id;
        }
        return null;
    }
    //end

    //@kiran@08052025 - Social login user data api #socialloginenable
    public function getSocialUserDataApi($email) {
        // Get platform type from request headers
        //$headers = $this->input->request_headers();
        //$platform_type = $headers['platform_type'] ?? null;
        $platform_type = getHeaderDataByName("platform_type"); //@kiran@29012026#headernamechangephpfpm
    
        // Build the base query
        $this->db->select('u.*')
            ->from('users u')
            ->join('companies c', 'u.company_id = c.company_id', 'left')
            ->where('u.email', $email)
            ->where('u.user_status', 0) //@kiran@08072026#socialloginenable - Filter out users with user_status = 1
            ->where('c.deleted_at', '0000-00-00 00:00:00')
            ->where('u.deleted_at', '0000-00-00 00:00:00');
    
        // @kiran@08052025 - Apply platform-specific role filter #socialloginenable
        if ($platform_type != 1) {
            $this->db->where('user_role !=', 2);
        }

        //@kiran@24092026 - Prefer active companies (0) when the same email exists across multiple companies.
        $this->db->order_by('c.company_status', 'ASC');
        $this->db->order_by('u.user_id', 'ASC');
        
        // Execute query and get result
        $result = $this->db->get()->row();
    
        return $result ? $result : false;
    }

    //@kiran@27112025 - Encrypt email function for OTP resend API
    //@kiran@21082026#mfaChallenge - Removed encryptEmailsendOtp() and getDataEncryptKey().
    //Their only caller was CompanySelectionControllerApi::sendOTP(), which now uses
    //createMfaChallenge(). getDataEncryptKey() returned a hardcoded AES key, so deleting
    //it takes that key out of live code. Treat the old key as compromised and rotate
    //anything else that ever used it - it remains in git history.
}
