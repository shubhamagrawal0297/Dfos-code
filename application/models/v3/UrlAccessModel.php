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

        //@kiran@30092026 - Deleted module must not open from a direct URL
        $this->denyDeletedModuleAccess($arg);

        switch ($this->user_role) {

            case self::ROLE_COMPANY_ADMIN:
                // Company Admin allows all
                return true;

            case self::ROLE_NORMAL_USER:
                // Normal User (Web) - Access Denied
                $this->redirectToDashboard();
                return;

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

    //@kiran@30092026 - Deleted module must not open from a direct URL
    private function denyDeletedModuleAccess($arg)
    {
        if (!is_array($arg) || empty($arg['module_id'])) {
            return;
        }

        $module = $this->Sitefunction->fetchDataSingleRow(
            'modules',
            array(
                'module_id' => $arg['module_id'],
                'deleted_at' => '0000-00-00 00:00:00'
            ),
            'module_id'
        );
        if ($module) {
            return;
        }

        $this->session->set_flashdata('error', 'This module is no longer available.');
        redirect('admin/module/list/new', 'refresh');
        exit;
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
        $moduleIDCheck = (is_array($arg) && !empty($arg['module_id'])) ? $arg['module_id'] : $this->module_id;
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

    //@mitesh@02092026#UserTaskActivityTransfer - home sidebar, no module selection required
    //@mitesh@25112026#TaskTransferItAdminAccess - Single gate for page + preview/users/details/store
    public function canAccessTaskTransfer()
    {
        if ($this->module_id) {
            $this->User->setSessionModuleId($this->user_id, null);
        }
        // Company Admin always; IT Admin only when Digital Twin "Can Access Task Transfer" is on
        if (!$this->hasTaskTransferAccess()) {
            $this->redirectToDashboard();
        }
    }

    //@mitesh@25112026#TaskTransferItAdminAccess
    public function hasTaskTransferAccess()
    {
        if ((int) $this->user_role === self::ROLE_COMPANY_ADMIN) {
            return true;
        }
        if ((int) $this->user_role !== self::ROLE_IT_ADMIN) {
            return false;
        }
        $specialAccess = $this->canAccessDataAPI($this->user_id);
        return $specialAccess
            && isset($specialAccess->can_access_task_transfer)
            && (int) $specialAccess->can_access_task_transfer === 1;
    }

    public function hasBoldReportAssignAccess()
    {
        if ((int) $this->user_role === self::ROLE_COMPANY_ADMIN) {
            return true;
        }
        if ((int) $this->user_role !== self::ROLE_IT_ADMIN) {
            return false;
        }
        $specialAccess = $this->canAccessDataAPI($this->user_id);
        return $specialAccess
            && isset($specialAccess->can_access_bold_report_assign)
            && (int) $specialAccess->can_access_bold_report_assign === 1;
    }

    public function canAccessBoldReportAssign()
    {
        $this->canAcessSettings([self::ROLE_COMPANY_ADMIN, self::ROLE_IT_ADMIN]);
        if (!$this->hasBoldReportAssignAccess()) {
            $this->redirectToDashboard();
        }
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

    //@mitesh@23092026#ManageSupervisorJobsAccess
    public function hasManageSupervisorJobsAccess()
    {
        $specialAccess = $this->canAccessDataAPI($this->user_id);
        return $specialAccess
            && isset($specialAccess->can_access_manage_supervisor_jobs)
            && (int) $specialAccess->can_access_manage_supervisor_jobs === 1;
    }

    //@mitesh@26102026#BulkAssignment
    public function hasBulkAssignmentAccess()
    {
        if ((int) $this->user_role !== self::ROLE_IT_ADMIN) {
            return false;
        }
        $specialAccess = $this->canAccessDataAPI($this->user_id);
        return $specialAccess
            && isset($specialAccess->can_access_bulk_assignment)
            && (int) $specialAccess->can_access_bulk_assignment === 1;
    }

    //@kiran@24022026#newvapt2026 - Check workflow access
    public function validateFormAccess($form_id,$screen=null)
    {
        $form_id = (int)$form_id;

        $session = $this->session->userdata("is_user_logged_in");
        if (!$session || empty($session['USER_ID'])) {
            show_error('Unauthorized', 401);
            exit;
        }
        
        //@kiran@03032026
        $user_role = $session['USER_ROLE'];
        if(!$form_id && $screen == 'create'){
            if($user_role == 1 || $user_role == 2){
                return true;
            }
            if($user_role == 3){
                return false;
            }
            $group_id = $session['group_id'];
            if(!$group_id){
                return true;
            }
            $isAddNewWorkflowAvailable = $this->UserPersona->getAccessLevelData(array(
                "group_id" => $group_id,
                "screen_slug" => 'workflow_list',
                "access_level_slug" => 'workflow_list_add_workflow'
            ));
            if(!$isAddNewWorkflowAvailable){
                show_error('Unauthorized', 401);
                exit;
            }
            return true;
        }
        //end@kiran@03032026

        $this->load->model('FormViaFormMainModel');

        // 1️⃣ Get requested form
        $form = $this->db->select('fvf_main_form_id,linked_main_form,clone_reference_id,company_id,deleted_at,is_informationform')
            ->where('fvf_main_form_id', (int)$form_id)
            ->limit(1)
            ->get('form_via_form_main_forms')
            ->row();
        if (!$form) {
            show_404();
            exit;
        }

        $this->redirectSoftDeletedWorkflow($form);

        // 2️⃣ Determine main form ID
        if($form->clone_reference_id){
            $main_form_id = $form->clone_reference_id;
        }else if($form->linked_main_form){
            $main_form_id = $form->linked_main_form;
        }else{
            $main_form_id = $form->fvf_main_form_id;
        }

        if ((int)$main_form_id !== (int)$form->fvf_main_form_id) {
            $mainForm = $this->db->select('company_id,deleted_at,is_informationform')
                ->where('fvf_main_form_id', (int)$main_form_id)
                ->limit(1)
                ->get('form_via_form_main_forms')
                ->row();
            $this->redirectSoftDeletedWorkflow($mainForm);
        }

        // 3️⃣ Build permission array (same as listing)
        $array_arg = [
            'company_id' => $this->session->userdata('company_data')['company_id'],
            'module_id'  => $session['module_id'],
            'user_role'  => $session['USER_ROLE']
        ];
        
        // 4️⃣ Validate against listing permission
        $allowedMainForm = $this->FormViaFormMainModel->checkWorkflowAccess($main_form_id, $array_arg, 0);

        //@mitesh@10092026#ExcelUploadHiddenHead - excel-upload / mismatch view of a version form whose live head is Hidden (8)
        if (!$allowedMainForm && ($screen === 'excel_upload' || $screen === 'mismatch_pqcs_view')) {
            $allowedMainForm = $this->allowExcelUploadForHiddenHeadVersion($form, $array_arg);
        }

        if (!$allowedMainForm) {

            log_message(
                'error',
                "IDOR Attempt: User {$this->session->userdata('user_id')} 
                tried accessing Form {$form_id}"
            );

            show_404(); // hide existence
            exit;
        }

        return $form;
    }

    private function redirectSoftDeletedWorkflow($form)
    {
        if (!$this->isSoftDeletedWorkflow($form)) {
            return;
        }

        $companyData = $this->session->userdata('company_data');
        $companyId = is_array($companyData) ? ($companyData['company_id'] ?? 0) : 0;
        if ((int)$form->company_id !== (int)$companyId) {
            return;
        }

        //@kiran@02112026 - Information form is marked as deleted, so it should not be redirected to the form list page.
        if($form->is_informationform == 1){
            return;
        }

        $this->session->set_flashdata('error', 'This workflow is no longer accessible.');
        redirect('admin/formviaform/gui/flow');
    }

    private function isSoftDeletedWorkflow($form)
    {
        if (!$form || !isset($form->deleted_at)) {
            return false;
        }

        $deletedAt = (string)$form->deleted_at;
        return $deletedAt !== '' && $deletedAt !== '0000-00-00 00:00:00';
    }

    /**
     * Excel-upload only: live Hidden (8) forms stay blocked.
     * A version row (clone_reference_id > 0) of that Hidden head is allowed if the version itself
     * passes the same module/company listing checks (not Hidden, not secondary).
     */
    //@mitesh@10092026#ExcelUploadHiddenHead
    private function allowExcelUploadForHiddenHeadVersion($form, $array_arg)
    {
        $cloneRef = (int) $form->clone_reference_id;
        if ($cloneRef <= 0) {
            return false;
        }

        $head = $this->db->select('fvf_main_form_id, workflow_approve_status')
            ->where('fvf_main_form_id', $cloneRef)
            ->limit(1)
            ->get('form_via_form_main_forms')
            ->row();

        if (!$head || (int) $head->workflow_approve_status !== 8) {
            return false;
        }

        return $this->FormViaFormMainModel->checkWorkflowAccess(
            (int) $form->fvf_main_form_id,
            $array_arg,
            $cloneRef
        );
    }

}
