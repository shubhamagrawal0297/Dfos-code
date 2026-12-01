<?php
/**
 * 
 */
class ExternalReportController extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
    }
    // public function addExternalReports()
    // {
    //     $this->UrlAccessModel->canAcessSettings([2,7]); //@mitesh@14112024#brokenaccesscontrol
    //     // add module_id filter #vipin@21Dec2023
    //     $report_id = $this->input->get("report_id");
    //     $module_id = $this->input->get("module_id") ?? 0;
    //     // echo '<pre>';print_r($module_id);exit;
    //     if ($report_id) {
    //         $edit_data = $this->Sitefunction->fetchData("tbl_external_reports", array("report_id" => $report_id));
    //         $data['edit_data'] = $edit_data[0];
    //         $module_id = $edit_data[0]->module_id;
    //     }
    //     $data['report_data'] = $this->Sitefunction->fetchData("tbl_external_reports", array("company_id" => $this->company_id, "module_id" => $module_id));
    //     // $data['report_data'] = $this->Sitefunction->getIdWiseDataAllData("tbl_external_reports","company_id",$this->company_id);
    //     /*
    //      *
    //      Fetch company modules (subhanshu)
    //     */

    //     // $data['modules_data'] = $this->Sitefunction->getIdWiseDataAllData("modules", "company_id", $this->company_id);
    //     // @maulik@02092024 - show module list that are assigned admin purpose only if user role is 7: IT Admin
    //     $user_role = $this->user_role;
    //     if($user_role == 7){
    //         $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$this->user_id);
    //         $user_admin_modules = $user_data->user_admin_modules ? $user_data->user_admin_modules : '';
    //         $arg = array("company_id"=>$this->company_id,'user_modules'=>$user_admin_modules);

    //         $modules_data = $this->ModuleModel->module_list($arg);
    //         $data['modules_data'] = $modules_data;    
    //     } else {
    //         // @Maulik@04-06-2024 - fetch only enabled modules
    //         $data['modules_data'] = $this->Sitefunction->fetchData("modules",array("company_id"=>$this->company_id, "deleted_at"=>"0000-00-00 00:00:00", "module_status"=>0));
    //     }
    //     // end@maulik
    //     // $data['modules_data'] = $this->Sitefunction->getIdWiseDataAllData("modules","company_id",$this->company_id); 
    //     $data['report_id'] = $report_id;
    //     $data['module_id'] = $module_id;

    //     $this->load->view("company/externla_reports/report_list", $data);
    // }

    public function addExternalReports()
    {
        $this->UrlAccessModel->canAcessSettings([2, 7]);
        
        $report_id = $this->input->get("report_id");
        $module_id = $this->externalReportFilterModuleId($this->input->get("module_id"));
        $filterToModule = $this->isSpecificExternalReportModule($module_id);

        if ($report_id) {
            $edit_data = $this->Sitefunction->fetchData("tbl_external_reports", ["report_id" => $report_id]);
            $data['edit_data'] = $edit_data[0];
            $module_id = $edit_data[0]->module_id;
            $filterToModule = true;
        }

        $data['report_data'] = $this->externalReportRows($module_id, $filterToModule);
        // echo '<pre>';print_r($this->input->is_ajax_request());exit;
        if ($this->input->is_ajax_request()) {
            // If it's an AJAX request, load only the table part
            echo $data;
            // $this->load->view("company/externla_reports/report_list", $data);
        } else {
            // Load the full page otherwise
            $user_role = $this->user_role;
            if ($user_role == 7) {
                $user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $this->user_id);
                $user_admin_modules = $user_data->user_admin_modules ? $user_data->user_admin_modules : '';
                $arg = ["company_id" => $this->company_id, 'user_modules' => $user_admin_modules];
                $modules_data = $this->ModuleModel->module_list($arg);
                $data['modules_data'] = $modules_data;
            } else {
                $data['modules_data'] = $this->Sitefunction->fetchData("modules", [
                    "company_id" => $this->company_id,
                    "deleted_at" => "0000-00-00 00:00:00",
                    "module_status" => 0
                ]);
            }

            $data['report_id'] = $report_id;
            $data['module_id'] = $module_id;
            $data['active_report'] = 'external';

            $this->load->view("company/externla_reports/report_list", $data);
        }
    }

    private function externalReportFilterModuleId($moduleId)
    {
        if ($moduleId === null || $moduleId === false || $moduleId === '' || $moduleId === '0' || $moduleId === 0) {
            return '';
        }
        return $moduleId;
    }

    private function isSpecificExternalReportModule($moduleId)
    {
        $moduleId = (string) $moduleId;
        return $moduleId !== '' && ctype_digit($moduleId);
    }

    private function externalReportRows($moduleId, $filterToModule)
    {
        $where = array("company_id" => $this->company_id);
        if ($filterToModule) {
            $where["module_id"] = $moduleId;
        }
        return $this->Sitefunction->fetchData("tbl_external_reports", $where);
    }

    public function externalReportStore()
    {
        $this->UrlAccessModel->canAcessSettings([2,7]); //@mitesh@14112024#brokenaccesscontrol
        // #Maulik#27-March-2024 unique report title company wise and remove delete report then insert new logic
        $report_title = $this->input->post("report_title");
        $report_url = $this->input->post("report_url");

        $module_id = $this->input->post("module_id");
        $report_id = $this->input->post("report_id");
        // #Maulik#26-March-2024 display linked external report in new tab
        //$is_display_in_new_tab = isset($_POST['is_display_in_new_tab']) ? 1 : 0;
        $is_display_in_new_tab = $this->input->post("is_display_in_new_tab");//@kiran@24092024#boldreportindfos

        if (trim((string) $report_title) === '' || trim((string) $report_url) === '') {
            $this->session->set_flashdata('error', 'please complete all fields.');
            $redirectUrl = 'admin/external/report/add?module_id=' . $module_id;
            if ($report_id) {
                $redirectUrl .= '&report_id=' . $report_id;
            }
            redirect($redirectUrl);
        }

        $existing_report = $this->db->get_where('tbl_external_reports', array('report_title' => $report_title, 'module_id' => $module_id))->row();

        // A report with the same title and company ID already exists
        if ($existing_report && $existing_report->report_id != $report_id) {
            $this->session->set_flashdata('error', 'Report with the same title already exists for this Module.');
        } else {
            // Continue with update or insert
            if ($report_id) {
                $update_data = array(
                    "module_id"=>$module_id ?? 0, 
                    "report_title" => $report_title ?? '', 
                    "report_url" => $report_url ?? '', 
                    "is_display_in_new_tab" => $is_display_in_new_tab ? $is_display_in_new_tab : 0,
                    "updated_at" => CURRENT_DATETIME,
                );
                $this->Sitefunction->updateData("tbl_external_reports", "report_id", $report_id, $update_data);
                $this->session->set_flashdata('success', 'Updated Successfully');
            } else {
                $insert_data = array(
                    "company_id" => $this->company_id,
                    "report_title" => $report_title ?? '',
                    "report_url" => $report_url ?? '',
                    "module_id" => $module_id ?? 0,
                    "created_at" => CURRENT_DATETIME,
                    "is_display_in_new_tab" => $is_display_in_new_tab ? $is_display_in_new_tab : 0,
                );
                $updated = $this->Sitefunction->insertData("tbl_external_reports", $insert_data);
                $this->session->set_flashdata('success', 'Inserted Successfully');
            }
        }
        redirect('admin/external/report/add?module_id=' . $module_id);
    }

    public function externalReportDelete()
    {
        $this->UrlAccessModel->canAcessSettings([2,7]); //@mitesh@14112024#brokenaccesscontrol
        $report_id = $this->input->get("id");
        $type = $this->input->get("type");
        if($report_id){
            $this->Sitefunction->deleteData("tbl_external_reports","report_id",$report_id);
            if($type == 'delete'){
                $this->session->set_flashdata('success', 'Deleted Successfully');
                redirect('admin/external/report/add');
            }
        }
    }

    public function reportView($id){
        $this->UrlAccessModel->canAcessSettings([2,7,8]); //@mitesh@14112024#brokenaccesscontrol
        $this->data['report_data'] = $this->Sitefunction->getIdWiseData("tbl_external_reports","report_id",$id);
        $this->load->view("company/externla_reports/report_view",$this->data);
    }

    public function externalReportAssignData()
    {
        $this->UrlAccessModel->canAccessBoldReportAssign();
        $report = $this->assignableExternalReport($this->input->get('report_id'));
        if ($report === null) {
            $this->assignJson(['status' => 'error', 'message' => 'Report not found.'], 404);
            return;
        }
        $moduleUsers = $this->moduleUsersForReport((int) $report->module_id);
        $access = $this->xreportAccess()->readAccess(
            $report->report_url,
            $this->assignActorEmail(),
            $this->moduleUserEmails($moduleUsers),
            $this->assignCandidateEmails($moduleUsers)
        );
        if (!$access['ok']) {
            $this->assignJson(['status' => 'error', 'message' => $access['message']], 502);
            return;
        }
        $this->assignJson([
            'status' => 'success',
            'message' => (string) ($access['message'] ?? ''),
            'report_title' => (string) $report->report_title,
            'module_name' => $this->linkedModuleName((int) $report->module_id),
            'users' => $this->assignUserRows($moduleUsers, $access['users']),
        ], 200);
    }

    public function externalReportAssignSave()
    {
        $this->UrlAccessModel->canAccessBoldReportAssign();
        $report = $this->assignableExternalReport($this->input->post('report_id'));
        if ($report === null) {
            $this->assignJson(['status' => 'error', 'message' => 'Report not found.'], 404);
            return;
        }
        $moduleUsers = $this->moduleUsersForReport((int) $report->module_id);
        $result = $this->xreportAccess()->syncAccess(
            $report->report_url,
            $this->assignActorEmail(),
            $this->selectedModulePeople($moduleUsers, $this->input->post('user_ids')),
            $this->assignCandidateEmails($moduleUsers)
        );
        $this->assignJson([
            'status' => $result['ok'] ? 'success' : 'error',
            'message' => $result['message'],
            'warnings' => $result['warnings'] ?? [],
        ], $result['ok'] ? 200 : 502);
    }

    private function xreportAccess()
    {
        $this->load->library('Xreport_client');
        return $this->xreport_client;
    }

    private function assignableExternalReport($reportId)
    {
        $reportId = (int) $reportId;
        if ($reportId <= 0) {
            return null;
        }
        $rows = $this->Sitefunction->fetchData('tbl_external_reports', [
            'report_id' => $reportId,
            'company_id' => $this->company_id,
        ]);
        if (empty($rows[0]) || (int) $rows[0]->module_id === 0) {
            return null;
        }
        return $rows[0];
    }

    private function linkedModuleName($moduleId)
    {
        if ($moduleId <= 0) {
            return '';
        }
        $module = $this->Sitefunction->getIdWiseData('modules', 'module_id', $moduleId);
        return $module ? (string) $module->module_name : '';
    }

    private function moduleUsersForReport($moduleId)
    {
        $moduleId = (string) (int) $moduleId;
        $this->db->select('user_id, firstname, lastname, email');
        $this->db->from('users');
        $this->db->where('company_id', $this->company_id);
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        $this->db->where('user_status', 0);
        $this->db->where('email !=', '');
        $this->db->where('FIND_IN_SET(' . $this->db->escape($moduleId) . ', user_modules) >', 0, false);
        $this->db->order_by('firstname', 'ASC');
        $this->db->order_by('lastname', 'ASC');
        return $this->db->get()->result();
    }

    private function moduleUserEmails(array $moduleUsers)
    {
        $emails = [];
        foreach ($moduleUsers as $user) {
            $emails[] = (string) $user->email;
        }
        return $emails;
    }

    private function assignCandidateEmails(array $moduleUsers)
    {
        return $this->uniqueAssignEmails(array_merge(
            $this->companyAdminEmails(),
            $this->moduleUserEmails($moduleUsers)
        ));
    }

    private function companyAdminEmails()
    {
        $this->db->select('email');
        $this->db->from('users');
        $this->db->where('company_id', $this->company_id);
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        $this->db->where('user_status', 0);
        $this->db->where('email !=', '');
        $this->db->where_in('user_role', [2, 7]);
        $this->db->order_by('user_id', 'ASC');
        $this->db->limit(20);
        $emails = [];
        foreach ($this->db->get()->result() as $row) {
            $emails[] = (string) $row->email;
        }
        return $emails;
    }

    private function uniqueAssignEmails(array $emails)
    {
        $seen = [];
        $unique = [];
        foreach ($emails as $email) {
            $key = strtolower(trim((string) $email));
            if ($key === '' || isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;
            $unique[] = $email;
        }
        return $unique;
    }

    private function assignUserRows(array $moduleUsers, array $accessByEmail)
    {
        $rows = [];
        foreach ($moduleUsers as $user) {
            $emailKey = strtolower(trim((string) $user->email));
            $access = $accessByEmail[$emailKey] ?? ['can_open' => false, 'in_xreport' => false, 'wider_access' => false];
            $name = trim($user->firstname . ' ' . $user->lastname);
            $rows[] = [
                'user_id' => (int) $user->user_id,
                'name' => $name !== '' ? $name : (string) $user->email,
                'email' => (string) $user->email,
                'checked' => !empty($access['can_open']),
                'in_xreport' => !empty($access['in_xreport']),
                'wider_access' => !empty($access['wider_access']),
            ];
        }
        return $rows;
    }

    private function selectedModulePeople(array $moduleUsers, $postedIds)
    {
        $selected = $this->selectedUserIdMap($postedIds);
        $people = [];
        foreach ($moduleUsers as $user) {
            $name = trim($user->firstname . ' ' . $user->lastname);
            $people[] = [
                'email' => (string) $user->email,
                'firstname' => (string) $user->firstname,
                'lastname' => (string) $user->lastname,
                'name' => $name !== '' ? $name : (string) $user->email,
                'selected' => isset($selected[(int) $user->user_id]),
            ];
        }
        return $people;
    }

    private function selectedUserIdMap($postedIds)
    {
        $raw = trim((string) $postedIds);
        if ($raw === '') {
            return [];
        }
        $map = [];
        foreach (explode(',', $raw) as $id) {
            $id = (int) $id;
            if ($id > 0) {
                $map[$id] = true;
            }
        }
        return $map;
    }

    private function assignActorEmail()
    {
        $session = $this->session->userdata('is_user_logged_in');
        return is_array($session) ? (string) ($session['USER_EMAIL'] ?? '') : '';
    }

    private function assignJson(array $payload, $statusCode)
    {
        $this->output
            ->set_status_header((int) $statusCode)
            ->set_content_type('application/json')
            ->set_output(json_encode($payload));
    }
}