<?php
//@kiran@26112024#brokenaccesscontrol
class UrlAccessModel extends CI_Model
{

    protected $user_id;
    protected $module_id;
    protected $company_id;
    protected $user_role;

    const ROLE_SUPER_ADMIN = 1;
    const ROLE_COMPANY_ADMIN = 2;
    const ROLE_NORMAL_USER = 3;
    const ROLE_IT_ADMIN = 7;
    const ROLE_NORMAL_ADMIN = 5;

    public function __construct()
    {
        parent::__construct();
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'] ?? null;
        $this->company_id = $this->session->userdata('company_data')['company_id'] ?? null;
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'] ?? null;
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'] ?? null;
    }

    public function __destruct()
    {
        $this->db->close();
    }

    //@kiran@26112024#brokenaccesscontrol
    public function validateModuleSelected()
    {
        if (!$this->module_id) {
            $this->redirectToDashboard();
        }
    }

    //@kiran@26112024#brokenaccesscontrol
    public function validateModuleAccess($arg = null) {
        
        // @kiran@26122024 - Check if the module is selected, except for the module edit screen
        if (!empty($arg) && $arg['is_page'] == 'module') {
            $this->User->setSessionModuleId($this->user_id, null);
        }else{
            $this->validateModuleSelected();
        }

        switch ($this->user_role) {

            case self::ROLE_COMPANY_ADMIN:
                // Company Admin allows all
                return true;

            case self::ROLE_NORMAL_USER:
                // Normal User (Web) - Access Denied
                $this->redirectToDashboard();

            case self::ROLE_IT_ADMIN:
                // Check if the module is assigned
                if (!$this->isModuleAssigned($arg)) {
                    $this->redirectToDashboard();
                }
                return true;

            case self::ROLE_NORMAL_ADMIN:
                // Check if the module is assigned
                if (!$this->isModuleAssigned($arg)) {
                    $this->redirectToDashboard();
                }
                return true;

            default:
                // For any other role, deny access
                $this->redirectToDashboard();
        }
    }

    //@kiran@26112024#brokenaccesscontrol
    public function isModuleAssigned($arg = null)
    {
        $loginData = $this->Sitefunction->fetchDataSingleRow("users", ["user_id" => $this->user_id], "user_admin_modules") ?? false;
        $adminModules = $loginData->user_admin_modules ? array_filter(explode(',', $loginData->user_admin_modules)) : [];
        //@kiran@06052025-Improvement - Add option to select NA in admin for module purpose (00000 conditionn added)
        if (empty($adminModules) || (isset($adminModules[0]) && $adminModules[0] == '00000')) {
            return true; // No need to check broken access in case of there are not any modules assigned to IT admin
        }
        $moduleIDCheck = $arg['module_id'] ? $arg['module_id'] : $this->module_id;
        return in_array($moduleIDCheck, $adminModules);
    }

    //@mitesh@14112024#brokenaccesscontrol
    public function canAcessDigitalTwin($allowed_roles = array(2, 5, 7))
    {
        //2=Company Admin
        //5=Normal Admin
        //7=IT Admin
        if ($this->module_id) {
            //show_error('Access Forbidden', 403);
            //exit;
            $this->User->setSessionModuleId($this->user_id, null);
        }
        $this->checkRoleBasedAccess($allowed_roles);
    }

    //@mitesh@14112024#brokenaccesscontrol
    public function canDigitalTwinMatrixPage($allowed_roles = array(2, 5, 7, 8))
    {
        $this->checkRoleBasedAccess($allowed_roles);
    }

    //@mitesh@14112024#brokenaccesscontrol //@kiran@13012026#viewbotbuttonflowy - Stop session clear for this page IF $isnotclearsession = 1
    public function canAcessSettings($allowed_roles = array(2, 7) , $isnotclearsession = null)
    {
        //2=Company Admin
        //7=IT Admin
        if ($this->module_id && !$isnotclearsession) {
            $this->User->setSessionModuleId($this->user_id, null); // @maulik@11-12-2024 ## clear module_id from session
            // $this->redirectToDashboard();
        }
        $this->checkRoleBasedAccess($allowed_roles);
        $this->UserPersona->blockDirectAccessIfHidden('settings', 'settings_hide_from_sidebar'); //@mitesh@24082026#hideFromSidebar
    }

    //@mitesh@25112024#brokenaccesscontrol
    public function canAcessUserPersona($allowed_roles = array(2))
    {
        //2=Company Admin
        //7=IT Admin
        if ($this->module_id) {
            $this->redirectToDashboard();
        }
        $this->checkRoleBasedAccess($allowed_roles);
    }

    //@mitesh@26112024#brokenaccesscontrol
    public function canAcessSetupInfra($allowed_roles = array(2, 5, 7))
    {
        //2=Company Admin
        //7=IT Admin
        if ($this->module_id) {
            $this->redirectToDashboard();
        }
        $this->checkRoleBasedAccess($allowed_roles);
        $this->UserPersona->blockDirectAccessIfHidden('setup_infra', 'setup_infra_hide_from_sidebar'); //@mitesh@24082026#hideFromSidebar
    }
    //@mitesh@26112024#brokenaccesscontrol
    public function canAcessDashboard($allowed_roles = array(2, 3, 5, 7))
    {
        //2=Company Admin
        //7=IT Admin
        if ($this->module_id) {
            $this->redirectToDashboard();
        }
        $this->checkRoleBasedAccess($allowed_roles);
    }

    public function canAccessDashboardPage($moduleData = null, $allowed_roles = array(2, 3, 5, 7, 8, 4, 6))
    {

        if (!$this->module_id) {
            $this->redirectToDashboard(); // Redirect to module list page
        }
        if (!$moduleData) {
            $moduleData = $this->Sitefunction->fetchDataSingleRow("modules", array("module_id" => $this->module_id), "module_id,company_id");
        }

        if ($this->user_role == self::ROLE_COMPANY_ADMIN) {
            if ($moduleData->company_id != $this->company_id) {
                $this->redirectToDashboard();
            } else {
                return true;
            }
        }

        $loginData = $this->Sitefunction->fetchDataSingleRow("users", ["user_id" => $this->user_id], "user_admin_modules,user_modules") ?? false;
        //$modulesAssigned = $this->user_role == self::ROLE_IT_ADMIN ? $loginData->user_admin_modules : $loginData->user_modules; //Line commented @kiran@11052025
        $modulesAssigned = $this->mergeModules($loginData->user_modules,$loginData->user_admin_modules); //@kiran@11052025 - Allow dashboard page for all type of user role
        $modulesAssignedEx = array_filter(explode(',', $modulesAssigned));
        if (!empty($modulesAssignedEx)) {
            if (!in_array($this->module_id, $modulesAssignedEx)) {
                $this->redirectToDashboard();
            }
        }
    }

    //@kiran@11052025 - Allow dashboard page for all type of user role
    function mergeModules($userModules=null,$adminModules=null){
        $array1 = explode(',', $userModules);
        $array2 = explode(',', $adminModules);
        $mergedArray = array_merge($array1, $array2);
        $uniqueArray = array_unique($mergedArray);
        $mergedString = implode(',', $uniqueArray);
        return $mergedString;
    }

    //@mitesh@14112024#brokenaccesscontrol
    public function checkRoleBasedAccess($allowed_roles)
    {
        if (!is_array($allowed_roles)) { //@kiran@05122024
            $allowed_roles = array($allowed_roles);
        }
        if (!in_array($this->user_role, $allowed_roles)) {
            $this->redirectToDashboard();
        }
    }

    function redirectToDashboard()
    {
        // $this->session->set_flashdata('error', 'Access denied for the requested page.');
        $this->User->setSessionModuleId($this->user_id, null);
        redirect("admin/dashboard?clear=1");
    }

    public function preventAccessForSuperAdmin($not_allowed_roles = array(1,2))
    {
        if (in_array($this->user_role, $not_allowed_roles)) {
            $this->redirectToDashboard();
        }
    }
    public function allowAccessForSuperAdmin($allowed_roles = array(1,2))
    {
        if (!in_array($this->user_role, $allowed_roles)) {
            $this->redirectToDashboard();
        }
    }

    public function canAccessDataAPI($user_id){
        $specialAccessData = $this->db->query("SELECT special_access FROM users WHERE user_id = ".$user_id)->row();
        if($specialAccessData && isset($specialAccessData->special_access) && $specialAccessData->special_access)
        {
            $specialAccessData = json_decode($specialAccessData->special_access);
            return $specialAccessData;
        }
        return false;
    }
}
