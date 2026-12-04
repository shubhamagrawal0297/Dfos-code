<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@mitesh@26102026#BulkAssignment
class BulkAssignmentController extends CI_Controller
{
    private $company_id = 0;

    public function __construct()
    {
        parent::__construct();
        $session = $this->session->userdata('is_user_logged_in');
        if (!is_array($session) || empty($session['USER_ID'])) {
            redirect('login', 'refresh');
            return;
        }
        $this->load->model('settings/BulkAssignmentModel', 'bulk');
        $company = $this->session->userdata('company_data');
        $this->company_id = (is_array($company) && isset($company['company_id'])) ? (int) $company['company_id'] : 0;
    }

    public function index()
    {
        $this->ensureAccess();
        $data['users'] = $this->bulk->companyUsers($this->company_id);
        $data['departments'] = $this->bulk->moduleDepartments($this->company_id);
        $data['company_id'] = $this->company_id;
        $this->load->view('settings/bulk_assignment/index', $data);
    }

    public function modules()
    {
        $this->ensureAccess();
        $this->jsonResponse(true, '', array(
            'modules' => $this->bulk->companyModules($this->company_id),
        ));
    }

    public function mainForms()
    {
        $this->ensureAccess();
        $moduleIds = $this->bulk->normalizeIds($this->input->post('module_ids'));
        $this->jsonResponse(true, '', array(
            'forms' => $this->bulk->companyMainForms($this->company_id, $moduleIds),
        ));
    }

    public function secondaryForms()
    {
        $this->ensureAccess();
        $moduleIds = $this->bulk->normalizeIds($this->input->post('module_ids'));
        $this->jsonResponse(true, '', array(
            'groups' => $this->bulk->companySecondaryForms($this->company_id, $moduleIds),
        ));
    }

    public function formSections()
    {
        $this->ensureAccess();
        $moduleIds = $this->bulk->normalizeIds($this->input->post('module_ids'));
        $this->jsonResponse(true, '', array(
            'groups' => $this->bulk->companyMainFormSections($this->company_id, $moduleIds),
        ));
    }

    public function ncUsers()
    {
        $this->ensureAccess();
        $moduleIds = $this->bulk->normalizeIds($this->input->post('module_ids'));
        $this->jsonResponse(true, '', array(
            'users' => $this->bulk->ncUsersForModules($this->company_id, $moduleIds),
        ));
    }

    public function fetchIds()
    {
        $this->ensureAccess();
        $this->jsonResponse(false, 'Choose users and records on the assignment screen.', array(
            'ids' => '',
            'count' => 0,
        ));
    }

    public function assign()
    {
        $this->ensureAccess();
        $target = $this->postedTarget();
        if ($target === '') {
            $this->jsonResponse(false, 'Choose a valid assignment type.');
            return;
        }
        $requestedUsers = $this->bulk->normalizeIds($this->input->post('user_ids'));
        $requestedIds = $this->bulk->normalizeIds($this->input->post('ids'));
        $sizeError = $this->requestSizeError($target, $requestedUsers, $requestedIds);
        if ($sizeError !== '') {
            $this->jsonResponse(false, $sizeError);
            return;
        }
        $userIds = $this->bulk->activeUserIds($this->company_id, $requestedUsers);
        $ownedIds = $this->bulk->ownedIds($target, $this->company_id, $requestedIds);
        $missing = $this->missingSelectionError($target, $userIds, $ownedIds);
        if ($missing !== '') {
            $this->jsonResponse(false, $missing);
            return;
        }
        $stats = $this->bulk->assign($target, $this->company_id, $userIds, $ownedIds);
        $this->logBulkAssignment($target, $userIds, $ownedIds, $stats);
        $message = $this->assignMessage(
            $target,
            $stats,
            count($requestedUsers) - count($userIds),
            count($requestedIds) - count($ownedIds)
        );
        $this->jsonResponse($message['success'], $message['message']);
    }

    private function logBulkAssignment($target, array $userIds, array $recordIds, array $stats)
    {
        $tables = array(
            'modules' => 'users',
            'forms' => 'form_via_form_main_forms',
            'sections' => 'form_via_form_main_sections',
            'nc_users' => 'form_via_form_main_forms',
        );
        $saved = !empty($stats['ok']);
        $detail = 'company_id=' . (int) $this->company_id
            . ', target=' . $target
            . ', user_ids=' . implode(',', $userIds)
            . ', record_ids=' . implode(',', $recordIds)
            . ', records_updated=' . (int) $stats['records_updated']
            . ', links_added=' . (int) $stats['links_added']
            . ', already_assigned=' . (int) $stats['already_assigned']
            . ', open_access_limited=' . (int) $stats['open_access_limited']
            . ', too_long=' . (int) $stats['too_long']
            . ', module_skipped=' . (int) $stats['module_skipped'];
        $this->ActivityLogModel->log_activity(array(
            'action' => $saved ? 'update' : 'failed',
            'table_name' => isset($tables[$target]) ? $tables[$target] : '',
            'table_id' => (int) $this->company_id,
            'log_type' => 'bulk_assignment_' . $target,
            'additional_data' => $detail,
            'existing_entry' => null,
        ));
    }

    private function ensureAccess()
    {
        $this->UrlAccessModel->canAcessSettings(array(UrlAccessModel::ROLE_IT_ADMIN));
        if (!$this->UrlAccessModel->hasBulkAssignmentAccess()) {
            $this->UrlAccessModel->redirectToDashboard();
        }
    }

    private function postedTarget()
    {
        $target = $this->input->post('target');
        if ($target === 'modules' || $target === 'forms' || $target === 'sections' || $target === 'nc_users') {
            return $target;
        }
        return '';
    }

    private function requestSizeError($target, array $users, array $ids)
    {
        if (count($users) === 0) {
            return 'Select at least one user.';
        }
        if (count($users) > BulkAssignmentModel::MAX_USERS) {
            return 'Select ' . BulkAssignmentModel::MAX_USERS . ' users or fewer at a time.';
        }
        if (count($ids) === 0) {
            return 'Select at least one ' . $this->targetNoun($target) . '.';
        }
        return '';
    }

    private function missingSelectionError($target, array $users, array $ids)
    {
        if (count($users) === 0) {
            return 'None of the selected users are active in this company.';
        }
        if (count($ids) === 0) {
            return 'None of these IDs belong to an active ' . $this->targetNoun($target) . ' in this company.';
        }
        return '';
    }

    private function fetchMessage($target, array $ran, array $owned)
    {
        $noun = $this->targetNoun($target);
        $ready = count($owned);
        if ($ready === 0) {
            return 'None of these IDs belong to an active ' . $noun . ' in this company. Check company_id and deleted_at in the query.';
        }
        $parts = array($this->readySentence($ready, $noun));
        $ignored = count($ran['ids']) - $ready;
        if ($ignored === 1) {
            $parts[] = '1 ID was left out because it is not active in this company.';
        } elseif ($ignored > 1) {
            $parts[] = $ignored . ' IDs were left out because they are not active in this company.';
        }
        $nonNumeric = isset($ran['non_numeric']) ? (int) $ran['non_numeric'] : 0;
        if ($nonNumeric === 1) {
            $parts[] = '1 row was skipped because the first column was not a numeric ID.';
        } elseif ($nonNumeric > 1) {
            $parts[] = $nonNumeric . ' rows were skipped because the first column was not a numeric ID.';
        }
        return implode(' ', $parts);
    }

    private function readySentence($ready, $noun)
    {
        if ($ready === 1) {
            return '1 ' . $noun . ' ID is ready to assign.';
        }
        return $ready . ' ' . $noun . ' IDs are ready to assign.';
    }

    private function assignMessage($target, array $stats, $skippedUsers, $skippedIds)
    {
        if (empty($stats['ok'])) {
            return array(
                'success' => false,
                'message' => 'The assignment could not be saved. Refresh the page and try again.',
            );
        }
        $parts = array($this->resultLead($target, $stats));
        if ((int) $stats['links_added'] > 0 && (int) $stats['already_assigned'] > 0) {
            $parts[] = $this->alreadyAssignedSentence($target, (int) $stats['already_assigned']);
        }
        if ($skippedUsers > 0) {
            $parts[] = $this->skippedUserSentence($skippedUsers);
        }
        if ($skippedIds > 0) {
            $parts[] = $this->skippedIdSentence($skippedIds, $this->targetNoun($target));
        }
        if ((int) $stats['open_access_limited'] > 0) {
            $parts[] = $this->openAccessSentence($target, (int) $stats['open_access_limited']);
        }
        if ((int) $stats['too_long'] > 0) {
            $parts[] = $this->countWord((int) $stats['too_long'], 'record was', 'records were') . ' skipped because the assignment list would be too long.';
        }
        if ($target === 'nc_users' && (int) $stats['module_skipped'] > 0 && (int) $stats['links_added'] > 0) {
            $parts[] = 'Some selected users were not added to a form because they are not assigned to that form\'s module.';
        }
        return array('success' => true, 'message' => implode(' ', $parts));
    }

    private function resultLead($target, array $stats)
    {
        if ((int) $stats['links_added'] === 0 && (int) $stats['too_long'] > 0) {
            return 'No assignments were saved.';
        }
        if ($target === 'nc_users' && (int) $stats['links_added'] === 0 && (int) $stats['module_skipped'] > 0) {
            return 'No users were added. Each user is added only to forms for a module they are assigned to.';
        }
        if ($target === 'nc_users' && (int) $stats['links_added'] === 0) {
            return 'No changes were made. The selected users are already NC users on these forms.';
        }
        if ((int) $stats['links_added'] === 0) {
            return 'No changes were made. The selected IDs are already assigned.';
        }
        return $this->addedSentence($target, $stats);
    }

    private function addedSentence($target, array $stats)
    {
        $records = (int) $stats['records_updated'];
        $links = (int) $stats['links_added'];
        if ($target === 'modules') {
            return 'Updated ' . $this->countWord($records, 'user', 'users')
                . ' and added ' . $this->countWord($links, 'module link', 'module links') . '.';
        }
        if ($target === 'nc_users') {
            return 'The selected users were added as NC users on ' . $this->countWord($records, 'form', 'forms') . '.';
        }
        $recordName = $target === 'forms' ? array('form', 'forms') : array('section', 'sections');
        return 'Updated ' . $this->countWord($records, $recordName[0], $recordName[1])
            . ' and added ' . $this->countWord($links, 'user link', 'user links') . '.';
    }

    private function alreadyAssignedSentence($target, $count)
    {
        if ($target === 'nc_users') {
            return 'Users who were already NC users on a form were left as they are.';
        }
        return $this->countWord($count, 'existing assignment was', 'existing assignments were') . ' left unchanged.';
    }

    private function skippedUserSentence($count)
    {
        if ($count === 1) {
            return '1 selected user is not active in this company and was skipped.';
        }
        return $count . ' selected users are not active in this company and were skipped.';
    }

    private function skippedIdSentence($count, $noun)
    {
        if ($count === 1) {
            return '1 ID is not an active ' . $noun . ' in this company and was left out.';
        }
        return $count . ' IDs are not active ' . $noun . 's in this company and were left out.';
    }

    private function openAccessSentence($target, $count)
    {
        if ($target === 'modules') {
            return $this->moduleOpenAccessSentence($count);
        }
        if ($target === 'nc_users') {
            return $this->ncOpenAccessSentence($count);
        }
        $noun = $target === 'forms' ? 'form' : 'section';
        if ($count === 1) {
            return '1 ' . $noun . ' had no assigned users, so anyone who can open it could use it. It is now limited to the users on its list.';
        }
        return $count . ' ' . $noun . 's had no assigned users, so anyone who can open them could use them. They are now limited to the users on each list.';
    }

    private function moduleOpenAccessSentence($count)
    {
        if ($count === 1) {
            return '1 user had a blank module list and could open every module. That user is now limited to the modules on their list.';
        }
        return $count . ' users had a blank module list and could open every module. Those users are now limited to the modules on their list.';
    }

    private function ncOpenAccessSentence($count)
    {
        if ($count === 1) {
            return '1 form did not have any NC users before. Only the NC users on that form can handle NC now.';
        }
        return $count . ' forms did not have any NC users before. Only the NC users on those forms can handle NC now.';
    }

    private function targetNoun($target)
    {
        if ($target === 'forms' || $target === 'nc_users') {
            return 'form';
        }
        if ($target === 'sections') {
            return 'section';
        }
        return 'module';
    }

    private function countWord($count, $one, $many)
    {
        $count = (int) $count;
        return $count . ' ' . ($count === 1 ? $one : $many);
    }

    private function jsonResponse($success, $message, array $extra = array())
    {
        $payload = array_merge(array(
            'success' => $success === true,
            'message' => $message,
        ), $extra);
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($payload));
    }
}
