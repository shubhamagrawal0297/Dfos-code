<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

//@mitesh@02092026#UserTaskActivityTransfer
class UserTaskTransferModel extends CI_Model
{
    const TYPE_TTM_ONLY = 'ttm_only';
    const TYPE_TTM_AND_ACTIVITIES = 'ttm_and_activities';
    const STATUS_SUCCESS = 'success';
    const STATUS_FAILED = 'failed';
    const DELETED_AT_ACTIVE = '0000-00-00 00:00:00';
    const COMPANY_ADMIN_ROLE = 2;

    private $scopedFormIds = null;

    public function __construct()
    {
        parent::__construct();
        $this->ensureLogTable();
    }

    public function getTransferTypes()
    {
        return array(
            self::TYPE_TTM_ONLY => 'Transfer TTM Tasks Only',
            self::TYPE_TTM_AND_ACTIVITIES => 'Transfer TTM Tasks + Activities',
        );
    }

    public function getFromUsers($companyId, $moduleId)
    {
        return $this->fetchCompanyUsers($companyId, $moduleId, false);
    }

    public function getToUsers($companyId, $moduleId)
    {
        return $this->fetchCompanyUsers($companyId, $moduleId, true);
    }

    public function getFromUsersForModules($companyId, $moduleIds)
    {
        return $this->fetchCompanyUsersForModules($companyId, $moduleIds, false);
    }

    public function getToUsersForModules($companyId, $moduleIds)
    {
        return $this->fetchCompanyUsersForModules($companyId, $moduleIds, true);
    }

    public function getFormViaFormModules($companyId)
    {
        $this->db->select('module_id, module_name');
        $this->db->from('modules');
        $this->db->where('company_id', (int) $companyId);
        $this->db->where('module_type', 'form_via_form');
        $this->db->where('module_status', 0);
        $this->db->where('deleted_at', self::DELETED_AT_ACTIVE);
        $this->db->order_by('module_name', 'ASC');

        return $this->db->get()->result();
    }

    public function getValidTransferModules($companyId, $moduleIds)
    {
        $requestedIds = $this->normalizeModuleIds($moduleIds);
        if (empty($requestedIds)) {
            return array();
        }

        $this->db->select('module_id, module_name');
        $this->db->from('modules');
        $this->db->where('company_id', (int) $companyId);
        $this->db->where('module_type', 'form_via_form');
        $this->db->where('module_status', 0);
        $this->db->where('deleted_at', self::DELETED_AT_ACTIVE);
        $this->db->where_in('module_id', $requestedIds);

        $rows = $this->db->get()->result();
        $byId = array();
        foreach ($rows as $row) {
            $byId[(int) $row->module_id] = $row;
        }

        $ordered = array();
        foreach ($requestedIds as $moduleId) {
            if (!isset($byId[$moduleId])) {
                return array();
            }
            $ordered[] = $byId[$moduleId];
        }

        return $ordered;
    }

    public function getModuleName($moduleId)
    {
        $moduleId = (int) $moduleId;
        if ($moduleId <= 0) {
            return '';
        }

        $row = $this->db->select('module_name')
            ->from('modules')
            ->where('module_id', $moduleId)
            ->get()
            ->row();

        return $row ? $row->module_name : ('Module #' . $moduleId);
    }

    public function getUserName($userId)
    {
        $userId = (int) $userId;
        if ($userId <= 0) {
            return '';
        }

        $row = $this->db->select('firstname, lastname')
            ->from('users')
            ->where('user_id', $userId)
            ->get()
            ->row();

        if (!$row) {
            return 'User #' . $userId;
        }

        return trim($row->firstname . ' ' . $row->lastname);
    }

    public function getLogs($companyId, $limit = 50)
    {
        if (!$this->db->table_exists('fvf_user_task_transfers')) {
            return array();
        }

        $this->db->select("
            t.id,
            t.from_user_id,
            t.to_user_id,
            t.module_id,
            t.transfer_type,
            t.ttm_count,
            t.activity_count,
            t.transferred_by,
            t.transferred_at,
            t.status,
            CONCAT(fu.firstname, ' ', fu.lastname) AS from_user_name,
            CONCAT(tu.firstname, ' ', tu.lastname) AS to_user_name,
            CONCAT(bu.firstname, ' ', bu.lastname) AS transferred_by_name,
            m.module_name
        ", false);
        $this->db->from('fvf_user_task_transfers t');
        $this->db->join('users fu', 'fu.user_id = t.from_user_id', 'left');
        $this->db->join('users tu', 'tu.user_id = t.to_user_id', 'left');
        $this->db->join('users bu', 'bu.user_id = t.transferred_by', 'left');
        $this->db->join('modules m', 'm.module_id = t.module_id', 'left');
        $this->db->where('t.company_id', (int) $companyId);
        $this->db->order_by('t.id', 'DESC');
        $this->db->limit((int) $limit);

        return $this->db->get()->result();
    }

    public function getMainFormsForModules($moduleIds)
    {
        $moduleIds = $this->normalizeModuleIds($moduleIds);
        if (empty($moduleIds)) {
            return array();
        }

        $this->db->select('fvf_main_form_id, fvf_main_form_name, module_id');
        $this->db->from('form_via_form_main_forms');
        $this->db->where_in('module_id', $moduleIds);
        $this->db->where('deleted_at', self::DELETED_AT_ACTIVE);
        $this->applyMainFormOnlyFilter();
        $this->db->order_by('created_at', 'DESC');

        return $this->db->get()->result();
    }

    public function getValidTransferForms($moduleIds, $formIds)
    {
        $requestedIds = $this->normalizeFormIds($formIds);
        if (empty($requestedIds)) {
            return array();
        }

        $rows = $this->getMainFormsForModules($moduleIds);
        $byId = array();
        foreach ($rows as $row) {
            $byId[(int) $row->fvf_main_form_id] = $row;
        }

        $ordered = array();
        foreach ($requestedIds as $formId) {
            if (!isset($byId[$formId])) {
                return array();
            }
            $ordered[] = $byId[$formId];
        }

        return $ordered;
    }

    public function expandFormIdsForModule($moduleId, $selectedFormIds)
    {
        $selectedIds = $this->normalizeFormIds($selectedFormIds);
        if (empty($selectedIds)) {
            return array();
        }

        $this->db->select('fvf_main_form_id');
        $this->db->from('form_via_form_main_forms');
        $this->db->where('module_id', (int) $moduleId);
        $this->db->where('deleted_at', self::DELETED_AT_ACTIVE);
        $this->db->group_start();
        $this->db->where_in('fvf_main_form_id', $selectedIds);
        $this->db->or_where_in('linked_main_form', $selectedIds);
        $this->db->group_end();

        $ids = array();
        foreach ($this->db->get()->result() as $row) {
            $ids[(int) $row->fvf_main_form_id] = (int) $row->fvf_main_form_id;
        }

        return array_values($ids);
    }

    public function previewTransfer($fromUserId, $toUserId, $transferType, $moduleId, $formIds = array())
    {
        return $this->runTransfer($fromUserId, $toUserId, $transferType, $moduleId, true, $formIds);
    }

    public function executeTransfer($fromUserId, $toUserId, $transferType, $moduleId, $companyId, $transferredBy, $formIds = array())
    {
        $this->db->trans_begin();

        try {
            $result = $this->runTransfer($fromUserId, $toUserId, $transferType, $moduleId, false, $formIds);
            if (empty($result['ok'])) {
                $this->db->trans_rollback();
                $this->insertLog($fromUserId, $toUserId, $transferType, $moduleId, $companyId, $transferredBy, $result, self::STATUS_FAILED, $result['message']);
                return $result;
            }

            $this->insertLog($fromUserId, $toUserId, $transferType, $moduleId, $companyId, $transferredBy, $result, self::STATUS_SUCCESS, '');

            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
                $result['ok'] = false;
                $result['message'] = 'Transfer could not be completed. Please try again.';
                return $result;
            }

            $this->db->trans_commit();
            return $result;
        } catch (Exception $e) {
            $this->db->trans_rollback();
            $failed = array(
                'ok' => false,
                'message' => 'Transfer failed. No assignment records were changed.',
                'ttm_count' => 0,
                'activity_count' => 0,
                'breakdown' => array(),
            );
            $this->insertLog($fromUserId, $toUserId, $transferType, $moduleId, $companyId, $transferredBy, $failed, self::STATUS_FAILED, $e->getMessage());
            return $failed;
        }
    }

    private function runTransfer($fromUserId, $toUserId, $transferType, $moduleId, $dryRun, $formIds = array())
    {
        $fromUserId = (int) $fromUserId;
        $toUserId = (int) $toUserId;
        $moduleId = (int) $moduleId;
        $includeActivities = ($transferType === self::TYPE_TTM_AND_ACTIVITIES);
        $this->setFormScope($moduleId, $formIds);

        $validationError = $this->validateTransferUsers($fromUserId, $toUserId, $moduleId);
        if ($validationError !== '') {
            return array(
                'ok' => false,
                'message' => $validationError,
                'ttm_count' => 0,
                'activity_count' => 0,
                'breakdown' => array(),
            );
        }

        $toUserName = $this->getUserName($toUserId);

        $breakdown = array(
            'nc' => $this->transferPendingNcAnswers($fromUserId, $toUserId, $moduleId, $dryRun),
            'sub_nc' => $this->transferPendingSubNcAnswers($fromUserId, $toUserId, $moduleId, $dryRun),
            'secondary_ifblock' => $this->transferIfblockUsers($fromUserId, $toUserId, $moduleId, $dryRun),
            'form_assigned_users' => $this->transferFormCsvColumn($fromUserId, $toUserId, $moduleId, 'assigned_users', $dryRun),
            'sub_form_assigned_users' => $this->transferSubFormAssignedUsers($fromUserId, $toUserId, $moduleId, $dryRun),
            'form_approver_users' => $this->transferFormCsvColumn($fromUserId, $toUserId, $moduleId, 'approver_users', $dryRun),
            'form_nc_approvers' => $this->transferFormCsvColumn($fromUserId, $toUserId, $moduleId, 'fvf_nc_approvers', $dryRun),
            'nc_approval_answers' => $this->transferPendingNcApprovalAnswers($fromUserId, $toUserId, $moduleId, $dryRun),
            'section_users' => $this->transferSectionUsers($fromUserId, $toUserId, $moduleId, $dryRun),
            'sequence_approvers' => $this->transferSequenceApprovers($fromUserId, $toUserId, $moduleId, $dryRun),
            'audit_approvers' => $this->transferPendingAuditApprovers($fromUserId, $toUserId, $moduleId, $dryRun),
            'audit_approver_list' => $this->transferPendingAuditApproverList($fromUserId, $toUserId, $moduleId, $dryRun),
            'nc_assign_areas' => $this->transferModuleUserAreas($fromUserId, $toUserId, $moduleId, $dryRun),
            'activities' => 0,
        );

        if ($includeActivities) {
            $breakdown['activities'] = $this->transferActivities($fromUserId, $toUserId, $toUserName, $moduleId, $dryRun);
        }

        $ttmCount = (int) $breakdown['nc']
            + (int) $breakdown['sub_nc']
            + (int) $breakdown['secondary_ifblock']
            + (int) $breakdown['form_assigned_users']
            + (int) $breakdown['sub_form_assigned_users']
            + (int) $breakdown['form_approver_users']
            + (int) $breakdown['form_nc_approvers']
            + (int) $breakdown['nc_approval_answers']
            + (int) $breakdown['section_users']
            + (int) $breakdown['sequence_approvers']
            + (int) $breakdown['audit_approvers']
            + (int) $breakdown['audit_approver_list']
            + (int) $breakdown['nc_assign_areas'];

        return array(
            'ok' => true,
            'message' => '',
            'ttm_count' => $ttmCount,
            'activity_count' => (int) $breakdown['activities'],
            'total_count' => $ttmCount + (int) $breakdown['activities'],
            'breakdown' => $breakdown,
            'include_activities' => $includeActivities,
        );
    }

    private function validateTransferUsers($fromUserId, $toUserId, $moduleId)
    {
        if ($fromUserId <= 0 || $toUserId <= 0) {
            return 'Please select both From User and To User.';
        }
        if ($fromUserId === $toUserId) {
            return 'From User and To User must be different.';
        }
        if ($moduleId <= 0) {
            return 'Please select a module before transferring tasks.';
        }

        $toUser = $this->db->select('user_id, user_status, deleted_at, user_modules')
            ->from('users')
            ->where('user_id', $toUserId)
            ->get()
            ->row();

        if (!$toUser) {
            return 'To User was not found.';
        }
        if ((string) $toUser->deleted_at !== self::DELETED_AT_ACTIVE) {
            return 'To User must be an existing active user.';
        }
        if ((int) $toUser->user_status !== 0) {
            return 'To User must be an active user.';
        }

        return '';
    }

    private function fetchCompanyUsers($companyId, $moduleId, $activeOnly)
    {
        $this->db->select("user_id, firstname, lastname, email, employee_id, user_status, deleted_at, CONCAT(firstname, ' ', lastname) AS name", false);
        $this->db->from('users');
        $this->db->where('company_id', (int) $companyId);
        $this->db->where('user_role !=', 1);
        $this->db->where("FIND_IN_SET(" . (int) $moduleId . ", user_modules) !=", 0, false);

        if ($activeOnly) {
            $this->db->where('deleted_at', self::DELETED_AT_ACTIVE);
            $this->db->where('user_status', 0);
        }

        $this->db->order_by('firstname', 'ASC');
        $this->db->order_by('lastname', 'ASC');

        return $this->db->get()->result();
    }

    private function fetchCompanyUsersForModules($companyId, $moduleIds, $activeOnly)
    {
        $moduleIds = $this->normalizeModuleIds($moduleIds);
        if (empty($moduleIds)) {
            return array();
        }

        $merged = array();
        foreach ($moduleIds as $moduleId) {
            foreach ($this->fetchCompanyUsers($companyId, $moduleId, $activeOnly) as $user) {
                $merged[(int) $user->user_id] = $user;
            }
        }

        $users = array_values($merged);
        usort($users, array($this, 'compareUsersByName'));
        return $users;
    }

    private function compareUsersByName($left, $right)
    {
        $leftName = isset($left->name) ? $left->name : '';
        $rightName = isset($right->name) ? $right->name : '';
        return strcasecmp($leftName, $rightName);
    }

    private function normalizeModuleIds($moduleIds)
    {
        $ids = array();
        foreach ((array) $moduleIds as $moduleId) {
            $moduleId = (int) $moduleId;
            if ($moduleId > 0) {
                $ids[$moduleId] = $moduleId;
            }
        }

        return array_values($ids);
    }

    private function normalizeFormIds($formIds)
    {
        $ids = array();
        foreach ((array) $formIds as $formId) {
            $formId = (int) $formId;
            if ($formId > 0) {
                $ids[$formId] = $formId;
            }
        }

        return array_values($ids);
    }

    private function applyMainFormOnlyFilter()
    {
        $this->db->group_start();
        $this->db->where('linked_main_form IS NULL', null, false);
        $this->db->or_where('linked_main_form', 0);
        $this->db->or_where('linked_main_form', '');
        $this->db->group_end();
    }

    private function setFormScope($moduleId, $formIds)
    {
        $formIds = $this->normalizeFormIds($formIds);
        if (empty($formIds)) {
            $this->scopedFormIds = null;
            return;
        }

        $this->scopedFormIds = $this->expandFormIdsForModule($moduleId, $formIds);
    }

    private function formInScopeSql($column)
    {
        if ($this->scopedFormIds === null) {
            return '';
        }
        if (empty($this->scopedFormIds)) {
            return ' AND 1 = 0';
        }

        $ids = implode(',', array_map('intval', $this->scopedFormIds));
        return ' AND ' . $column . ' IN (' . $ids . ')';
    }

    public function liveFormJoinSql($formIdColumn)
    {
        return ' INNER JOIN form_via_form_main_forms f ON f.fvf_main_form_id = ' . $formIdColumn
            . ' AND f.deleted_at = \'' . self::DELETED_AT_ACTIVE . '\'';
    }

    public function ifblockLiveSql()
    {
        return array(
            'join' => ' INNER JOIN form_via_form_main_audits a ON a.fvf_main_audit_id = st.audit_id'
                . ' AND a.deleted_at = \'' . self::DELETED_AT_ACTIVE . '\''
                . ' LEFT JOIN form_via_form_main_forms pf ON pf.fvf_main_form_id = f.linked_main_form',
            'where' => ' AND (f.linked_main_form IS NULL OR f.linked_main_form = 0 OR f.linked_main_form = \'\' OR pf.deleted_at = \'' . self::DELETED_AT_ACTIVE . '\')',
        );
    }

    private function subFormParentScopeSql($subFormIdColumn)
    {
        if ($this->scopedFormIds === null) {
            return '';
        }
        if (empty($this->scopedFormIds)) {
            return ' AND 1 = 0';
        }

        $ids = implode(',', array_map('intval', $this->scopedFormIds));
        return ' AND ' . $subFormIdColumn . ' IN (SELECT sf.fvf_sub_form_id FROM form_via_form_sub_forms sf WHERE sf.fvf_main_form_id IN (' . $ids . '))';
    }

    private function transferPendingNcAnswers($fromUserId, $toUserId, $moduleId, $dryRun)
    {
        $hasAnswerNcApprovers = $this->db->field_exists('answer_nc_approvers', 'form_via_form_main_audit_answers');
        $ncApproverSelect = $hasAnswerNcApprovers ? 'ans.answer_nc_approvers' : "'' AS answer_nc_approvers";
        $ncApproverWhere = $hasAnswerNcApprovers
            ? 'OR FIND_IN_SET(?, REPLACE(IFNULL(ans.answer_nc_approvers, \'\'), \' \', \'\')) != 0'
            : '';

        $sql = "SELECT ans.fvf_main_ans_id, ans.task_responsibility_id, ans.workflow_userids, ans.nc_secondary_users, {$ncApproverSelect}
            FROM form_via_form_main_audit_answers ans
            INNER JOIN form_via_form_main_audits a ON a.fvf_main_audit_id = ans.fvf_main_audit_id
            {$this->liveFormJoinSql('a.fvf_main_form_id')}
            WHERE a.module_id = ?
            AND a.deleted_at = ?
            AND ans.deleted_at = ?
            AND ans.is_nc_marked = 1
            AND ans.task_status != 2
            {$this->formInScopeSql('a.fvf_main_form_id')}
            AND (
                ans.task_responsibility_id = ?
                OR FIND_IN_SET(?, REPLACE(IFNULL(ans.workflow_userids, ''), ' ', '')) != 0
                OR FIND_IN_SET(?, REPLACE(IFNULL(ans.nc_secondary_users, ''), ' ', '')) != 0
                {$ncApproverWhere}
            )";

        $bindings = array($moduleId, self::DELETED_AT_ACTIVE, self::DELETED_AT_ACTIVE, $fromUserId, $fromUserId, $fromUserId);
        if ($hasAnswerNcApprovers) {
            $bindings[] = $fromUserId;
        }
        $rows = $this->db->query($sql, $bindings)->result();
        if ($dryRun || empty($rows)) {
            return count($rows);
        }

        foreach ($rows as $row) {
            $update = array();
            if ((int) $row->task_responsibility_id === $fromUserId) {
                $update['task_responsibility_id'] = $toUserId;
            }
            $this->addCsvReplace($update, 'workflow_userids', $row->workflow_userids, $fromUserId, $toUserId);
            $this->addCsvReplace($update, 'nc_secondary_users', $row->nc_secondary_users, $fromUserId, $toUserId);
            if ($hasAnswerNcApprovers) {
                $this->addCsvReplace($update, 'answer_nc_approvers', $row->answer_nc_approvers, $fromUserId, $toUserId);
            }
            if (empty($update)) {
                continue;
            }
            $this->db->where('fvf_main_ans_id', (int) $row->fvf_main_ans_id);
            $this->db->update('form_via_form_main_audit_answers', $update);
        }

        return count($rows);
    }

    private function transferPendingSubNcAnswers($fromUserId, $toUserId, $moduleId, $dryRun)
    {
        if (!$this->db->table_exists('form_via_form_sub_audit_answers')) {
            return 0;
        }

        $sql = "SELECT sans.fvf_sub_ans_id, sans.task_responsibility_id
            FROM form_via_form_sub_audit_answers sans
            INNER JOIN form_via_form_sub_audits sa ON sa.fvf_sub_audit_id = sans.fvf_sub_audit_id
            INNER JOIN form_via_form_sub_forms sf ON sf.fvf_sub_form_id = sa.fvf_sub_form_id
            {$this->liveFormJoinSql('sf.fvf_main_form_id')}
            WHERE sa.module_id = ?
            AND sa.deleted_at = ?
            AND sans.is_nc_marked = 1
            AND sans.task_status != 2
            AND sans.task_responsibility_id = ?
            {$this->subFormParentScopeSql('sa.fvf_sub_form_id')}";

        $rows = $this->db->query($sql, array($moduleId, self::DELETED_AT_ACTIVE, $fromUserId))->result();
        if ($dryRun || empty($rows)) {
            return count($rows);
        }

        $ids = array_map(function ($row) {
            return (int) $row->fvf_sub_ans_id;
        }, $rows);
        $this->db->where_in('fvf_sub_ans_id', $ids);
        $this->db->update('form_via_form_sub_audit_answers', array('task_responsibility_id' => $toUserId));

        return count($rows);
    }

    private function transferIfblockUsers($fromUserId, $toUserId, $moduleId, $dryRun)
    {
        if (!$this->db->table_exists('form_via_form_ifblock_status')) {
            return 0;
        }

        $live = $this->ifblockLiveSql();
        $sql = "SELECT st.id, st.ifblock_users
            FROM form_via_form_ifblock_status st
            INNER JOIN form_via_form_main_forms f ON f.fvf_main_form_id = st.form_id
            {$live['join']}
            WHERE f.module_id = ?
            AND f.deleted_at = ?
            {$live['where']}
            {$this->formInScopeSql('st.form_id')}
            AND st.ifblock_users IS NOT NULL
            AND st.ifblock_users != ''
            AND FIND_IN_SET(?, REPLACE(st.ifblock_users, ' ', '')) != 0";

        $rows = $this->db->query($sql, array($moduleId, self::DELETED_AT_ACTIVE, $fromUserId))->result();
        if ($dryRun || empty($rows)) {
            return count($rows);
        }

        foreach ($rows as $row) {
            $replaced = $this->replaceCsvUserId($row->ifblock_users, $fromUserId, $toUserId);
            if (!$replaced['changed']) {
                continue;
            }
            $this->db->where('id', (int) $row->id);
            $this->db->update('form_via_form_ifblock_status', array('ifblock_users' => $replaced['value']));
        }

        return count($rows);
    }

    private function transferFormCsvColumn($fromUserId, $toUserId, $moduleId, $column, $dryRun)
    {
        $allowedColumns = array('assigned_users', 'approver_users', 'fvf_nc_approvers');
        if (!in_array($column, $allowedColumns, true) || !$this->db->field_exists($column, 'form_via_form_main_forms')) {
            return 0;
        }

        $sql = "SELECT fvf_main_form_id, {$column} AS csv_value
            FROM form_via_form_main_forms
            WHERE module_id = ?
            AND deleted_at = ?
            {$this->formInScopeSql('fvf_main_form_id')}
            AND {$column} IS NOT NULL
            AND {$column} != ''
            AND FIND_IN_SET(?, REPLACE({$column}, ' ', '')) != 0";

        $rows = $this->db->query($sql, array($moduleId, self::DELETED_AT_ACTIVE, $fromUserId))->result();
        if ($dryRun || empty($rows)) {
            return count($rows);
        }

        foreach ($rows as $row) {
            $replaced = $this->replaceCsvUserId($row->csv_value, $fromUserId, $toUserId);
            if (!$replaced['changed']) {
                continue;
            }
            $this->db->where('fvf_main_form_id', (int) $row->fvf_main_form_id);
            $this->db->update('form_via_form_main_forms', array($column => $replaced['value']));
        }

        return count($rows);
    }

    private function transferSubFormAssignedUsers($fromUserId, $toUserId, $moduleId, $dryRun)
    {
        if (!$this->db->table_exists('form_via_form_sub_forms') || !$this->db->field_exists('assigned_users', 'form_via_form_sub_forms')) {
            return 0;
        }

        $sql = "SELECT sf.fvf_sub_form_id, sf.assigned_users
            FROM form_via_form_sub_forms sf
            {$this->liveFormJoinSql('sf.fvf_main_form_id')}
            WHERE sf.module_id = ?
            AND sf.deleted_at = ?
            {$this->formInScopeSql('sf.fvf_main_form_id')}
            AND sf.assigned_users IS NOT NULL
            AND sf.assigned_users != ''
            AND FIND_IN_SET(?, REPLACE(sf.assigned_users, ' ', '')) != 0";

        $rows = $this->db->query($sql, array($moduleId, self::DELETED_AT_ACTIVE, $fromUserId))->result();
        if ($dryRun || empty($rows)) {
            return count($rows);
        }

        foreach ($rows as $row) {
            $replaced = $this->replaceCsvUserId($row->assigned_users, $fromUserId, $toUserId);
            if (!$replaced['changed']) {
                continue;
            }
            $this->db->where('fvf_sub_form_id', (int) $row->fvf_sub_form_id);
            $this->db->update('form_via_form_sub_forms', array('assigned_users' => $replaced['value']));
        }

        return count($rows);
    }

    private function transferPendingNcApprovalAnswers($fromUserId, $toUserId, $moduleId, $dryRun)
    {
        if (!$this->db->field_exists('answer_nc_approvers', 'form_via_form_main_audit_answers')) {
            return 0;
        }

        $remarkFilter = '';
        if ($this->db->field_exists('is_remark_checked', 'form_via_form_main_audit_answers')) {
            $remarkFilter = 'AND ans.is_remark_checked = 1';
        }

        $ncApproverJoin = '';
        $ncApproverWhere = '';
        if ($this->db->table_exists('form_via_form_nc_approvers')) {
            $ncApproverJoin = 'LEFT JOIN form_via_form_nc_approvers nca ON nca.fvf_main_ans_id = ans.fvf_main_ans_id';
            $ncApproverWhere = 'AND nca.fvf_main_ans_id IS NULL';
        }

        $sql = "SELECT ans.fvf_main_ans_id, ans.answer_nc_approvers
            FROM form_via_form_main_audit_answers ans
            INNER JOIN form_via_form_main_audits a ON a.fvf_main_audit_id = ans.fvf_main_audit_id
            {$this->liveFormJoinSql('a.fvf_main_form_id')}
            {$ncApproverJoin}
            WHERE a.module_id = ?
            AND a.deleted_at = ?
            AND ans.deleted_at = ?
            AND ans.is_nc_marked = 1
            AND ans.task_status = 2
            {$this->formInScopeSql('a.fvf_main_form_id')}
            {$remarkFilter}
            {$ncApproverWhere}
            AND FIND_IN_SET(?, REPLACE(IFNULL(ans.answer_nc_approvers, ''), ' ', '')) != 0";

        $rows = $this->db->query($sql, array($moduleId, self::DELETED_AT_ACTIVE, self::DELETED_AT_ACTIVE, $fromUserId))->result();
        if ($dryRun || empty($rows)) {
            return count($rows);
        }

        foreach ($rows as $row) {
            $replaced = $this->replaceCsvUserId($row->answer_nc_approvers, $fromUserId, $toUserId);
            if (!$replaced['changed']) {
                continue;
            }
            $this->db->where('fvf_main_ans_id', (int) $row->fvf_main_ans_id);
            $this->db->update('form_via_form_main_audit_answers', array('answer_nc_approvers' => $replaced['value']));
        }

        return count($rows);
    }

    private function transferSectionUsers($fromUserId, $toUserId, $moduleId, $dryRun)
    {
        if (!$this->db->table_exists('form_via_form_main_sections') || !$this->db->field_exists('fvf_section_users', 'form_via_form_main_sections')) {
            return 0;
        }

        $sql = "SELECT s.fvf_section_id, s.fvf_section_users
            FROM form_via_form_main_sections s
            INNER JOIN form_via_form_main_forms f ON f.fvf_main_form_id = s.fvf_main_form_id
            WHERE f.module_id = ?
            AND f.deleted_at = ?
            {$this->formInScopeSql('s.fvf_main_form_id')}
            AND s.fvf_section_users IS NOT NULL
            AND s.fvf_section_users != ''
            AND FIND_IN_SET(?, REPLACE(s.fvf_section_users, ' ', '')) != 0";

        $rows = $this->db->query($sql, array($moduleId, self::DELETED_AT_ACTIVE, $fromUserId))->result();
        if ($dryRun || empty($rows)) {
            return count($rows);
        }

        foreach ($rows as $row) {
            $replaced = $this->replaceCsvUserId($row->fvf_section_users, $fromUserId, $toUserId);
            if (!$replaced['changed']) {
                continue;
            }
            $this->db->where('fvf_section_id', (int) $row->fvf_section_id);
            $this->db->update('form_via_form_main_sections', array('fvf_section_users' => $replaced['value']));
        }

        return count($rows);
    }

    private function transferSequenceApprovers($fromUserId, $toUserId, $moduleId, $dryRun)
    {
        if (!$this->db->table_exists('form_via_form_main_approvers')) {
            return 0;
        }

        $sql = "SELECT p.id
            FROM form_via_form_main_approvers p
            INNER JOIN form_via_form_main_forms f ON f.fvf_main_form_id = p.form_id
            WHERE f.module_id = ?
            AND f.deleted_at = ?
            AND p.deleted_at = ?
            {$this->formInScopeSql('p.form_id')}
            AND p.approver_id = ?";

        $rows = $this->db->query($sql, array($moduleId, self::DELETED_AT_ACTIVE, self::DELETED_AT_ACTIVE, $fromUserId))->result();
        if ($dryRun || empty($rows)) {
            return count($rows);
        }

        $ids = array_map(function ($row) {
            return (int) $row->id;
        }, $rows);
        $this->db->where_in('id', $ids);
        $this->db->update('form_via_form_main_approvers', array('approver_id' => $toUserId));

        return count($rows);
    }

    private function transferPendingAuditApprovers($fromUserId, $toUserId, $moduleId, $dryRun)
    {
        $count = 0;

        $auditSql = "SELECT a.fvf_main_audit_id
            FROM form_via_form_main_audits a
            {$this->liveFormJoinSql('a.fvf_main_form_id')}
            WHERE a.module_id = ?
            AND a.deleted_at = ?
            AND a.approve_status = 0
            {$this->formInScopeSql('a.fvf_main_form_id')}
            AND a.approver_id = ?";
        $auditRows = $this->db->query($auditSql, array($moduleId, self::DELETED_AT_ACTIVE, $fromUserId))->result();
        $count += count($auditRows);
        if (!$dryRun && !empty($auditRows)) {
            $auditIds = array_map(function ($row) {
                return (int) $row->fvf_main_audit_id;
            }, $auditRows);
            $this->db->where_in('fvf_main_audit_id', $auditIds);
            $this->db->where('approver_id', $fromUserId);
            $this->db->update('form_via_form_main_audits', array('approver_id' => $toUserId));
        }

        if (!$this->db->table_exists('form_via_form_main_audit_approvers')) {
            return $count;
        }

        $seqSql = "SELECT ap.id
            FROM form_via_form_main_audit_approvers ap
            INNER JOIN form_via_form_main_audits a ON a.fvf_main_audit_id = ap.audit_id
            {$this->liveFormJoinSql('a.fvf_main_form_id')}
            WHERE a.module_id = ?
            AND a.deleted_at = ?
            AND a.approve_status = 0
            {$this->formInScopeSql('a.fvf_main_form_id')}
            AND ap.approver_id = ?
            AND (ap.approve_status = 0 OR ap.approve_status IS NULL)";
        $seqRows = $this->db->query($seqSql, array($moduleId, self::DELETED_AT_ACTIVE, $fromUserId))->result();
        $count += count($seqRows);
        if ($dryRun || empty($seqRows)) {
            return $count;
        }

        $ids = array_map(function ($row) {
            return (int) $row->id;
        }, $seqRows);
        $this->db->where_in('id', $ids);
        $this->db->update('form_via_form_main_audit_approvers', array('approver_id' => $toUserId));

        return $count;
    }

    private function transferPendingAuditApproverList($fromUserId, $toUserId, $moduleId, $dryRun)
    {
        if (!$this->db->field_exists('audit_approvers', 'form_via_form_main_audits')) {
            return 0;
        }

        $sql = "SELECT a.fvf_main_audit_id, a.audit_approvers
            FROM form_via_form_main_audits a
            {$this->liveFormJoinSql('a.fvf_main_form_id')}
            WHERE a.module_id = ?
            AND a.deleted_at = ?
            AND a.approve_status = 0
            {$this->formInScopeSql('a.fvf_main_form_id')}
            AND a.audit_approvers IS NOT NULL
            AND a.audit_approvers != ''
            AND FIND_IN_SET(?, REPLACE(a.audit_approvers, ' ', '')) != 0";

        $rows = $this->db->query($sql, array($moduleId, self::DELETED_AT_ACTIVE, $fromUserId))->result();
        if ($dryRun || empty($rows)) {
            return count($rows);
        }

        foreach ($rows as $row) {
            $replaced = $this->replaceCsvUserId($row->audit_approvers, $fromUserId, $toUserId);
            if (!$replaced['changed']) {
                continue;
            }
            $this->db->where('fvf_main_audit_id', (int) $row->fvf_main_audit_id);
            $this->db->update('form_via_form_main_audits', array('audit_approvers' => $replaced['value']));
        }

        return count($rows);
    }

    private function transferModuleUserAreas($fromUserId, $toUserId, $moduleId, $dryRun)
    {
        if (!$this->db->table_exists('user_areas')) {
            return 0;
        }

        $sql = "SELECT DISTINCT ua.area_id
            FROM user_areas ua
            WHERE ua.user_id = ?
            AND ua.area_id > 0
            AND ua.area_id IN (
                SELECT DISTINCT a.area_id
                FROM form_via_form_main_audits a
                {$this->liveFormJoinSql('a.fvf_main_form_id')}
                WHERE a.module_id = ?
                AND a.deleted_at = ?
                {$this->formInScopeSql('a.fvf_main_form_id')}
                AND a.area_id > 0
            )";

        $rows = $this->db->query($sql, array($fromUserId, $moduleId, self::DELETED_AT_ACTIVE))->result();
        if ($dryRun || empty($rows)) {
            return count($rows);
        }

        foreach ($rows as $row) {
            $areaId = (int) $row->area_id;
            $exists = $this->db->select('user_id')
                ->from('user_areas')
                ->where('user_id', $toUserId)
                ->where('area_id', $areaId)
                ->get()
                ->row();
            if ($exists) {
                continue;
            }

            $source = $this->db->from('user_areas')
                ->where('user_id', $fromUserId)
                ->where('area_id', $areaId)
                ->get()
                ->row_array();
            if (!$source) {
                continue;
            }

            unset($source['id']);
            $source['user_id'] = $toUserId;
            $this->db->insert('user_areas', $source);
        }

        return count($rows);
    }

    private function transferActivities($fromUserId, $toUserId, $toUserName, $moduleId, $dryRun)
    {
        $sql = "SELECT a.fvf_main_audit_id
            FROM form_via_form_main_audits a
            {$this->liveFormJoinSql('a.fvf_main_form_id')}
            WHERE a.module_id = ?
            AND a.deleted_at = ?
            {$this->formInScopeSql('a.fvf_main_form_id')}
            AND a.user_id = ?";

        $rows = $this->db->query($sql, array($moduleId, self::DELETED_AT_ACTIVE, $fromUserId))->result();
        if ($dryRun || empty($rows)) {
            return count($rows);
        }

        $auditIds = array();
        foreach ($rows as $row) {
            $auditIds[] = (int) $row->fvf_main_audit_id;
        }

        $this->updateRowsInChunks('form_via_form_main_audits', 'fvf_main_audit_id', $auditIds, array('user_id' => $fromUserId), array('user_id' => $toUserId));
        $this->updateRowsInChunks('form_via_form_main_audit_answers', 'fvf_main_audit_id', $auditIds, array('user_id' => $fromUserId), array('user_id' => $toUserId));

        if ($this->db->table_exists('form_via_form_main_opt_quest_audits')) {
            $answerIds = array();
            foreach (array_chunk($auditIds, 500) as $chunk) {
                $answerSql = "SELECT fvf_main_ans_id FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id IN (" . implode(',', $chunk) . ")";
                $answers = $this->db->query($answerSql)->result();
                foreach ($answers as $answer) {
                    $answerIds[] = (int) $answer->fvf_main_ans_id;
                }
            }
            if (!empty($answerIds)) {
                $this->updateRowsInChunks('form_via_form_main_opt_quest_audits', 'fvf_main_ans_id', $answerIds, array('user_id' => $fromUserId), array('user_id' => $toUserId));
            }
        }

        if ($this->db->table_exists('fvf_combined')) {
            $this->updateRowsInChunks('fvf_combined', 'audit_id', $auditIds, array('user_id' => $fromUserId), array(
                'user_id' => $toUserId,
                'user_name' => $toUserName,
            ));
        }

        foreach ($auditIds as $auditId) {
            $this->Sitefunction->addQueueForFvfCombined($auditId, 'application/models/UserTaskTransferModel.php > transferActivities');
        }

        return count($rows);
    }

    private function addCsvReplace(&$update, $column, $csvValue, $fromUserId, $toUserId)
    {
        $replaced = $this->replaceCsvUserId($csvValue, $fromUserId, $toUserId);
        if ($replaced['changed']) {
            $update[$column] = $replaced['value'];
        }
    }

    private function replaceCsvUserId($csv, $fromUserId, $toUserId)
    {
        if ($csv === null || $csv === '') {
            return array('changed' => false, 'value' => $csv);
        }

        $from = (string) (int) $fromUserId;
        $to = (string) (int) $toUserId;
        $parts = explode(',', (string) $csv);
        $out = array();
        $changed = false;

        foreach ($parts as $part) {
            $id = trim($part);
            if ($id === '') {
                continue;
            }
            if ($id === $from) {
                $id = $to;
                $changed = true;
            }
            if (!in_array($id, $out, true)) {
                $out[] = $id;
            }
        }

        return array(
            'changed' => $changed,
            'value' => implode(',', $out),
        );
    }

    private function updateRowsInChunks($table, $idColumn, $ids, $extraWhere, $update)
    {
        if (empty($ids)) {
            return;
        }

        foreach (array_chunk($ids, 500) as $chunk) {
            $this->db->where_in($idColumn, $chunk);
            foreach ($extraWhere as $column => $value) {
                $this->db->where($column, $value);
            }
            $this->db->update($table, $update);
        }
    }

    private function insertLog($fromUserId, $toUserId, $transferType, $moduleId, $companyId, $transferredBy, $result, $status, $errorMessage)
    {
        if (!$this->db->table_exists('fvf_user_task_transfers')) {
            return;
        }

        $this->db->insert('fvf_user_task_transfers', array(
            'company_id' => (int) $companyId,
            'module_id' => (int) $moduleId,
            'from_user_id' => (int) $fromUserId,
            'to_user_id' => (int) $toUserId,
            'transfer_type' => $transferType,
            'ttm_count' => isset($result['ttm_count']) ? (int) $result['ttm_count'] : 0,
            'activity_count' => isset($result['activity_count']) ? (int) $result['activity_count'] : 0,
            'breakdown_json' => json_encode(isset($result['breakdown']) ? $result['breakdown'] : array()),
            'transferred_by' => (int) $transferredBy,
            'transferred_at' => date('Y-m-d H:i:s'),
            'status' => $status,
            'error_message' => $errorMessage !== '' ? $errorMessage : null,
        ));

        //@mitesh@01122026#TaskTransferActivityLog
        $this->logTaskTransferActivity(
            (int) $this->db->insert_id(),
            $fromUserId,
            $toUserId,
            $transferType,
            $moduleId,
            $companyId,
            $result,
            $status,
            $errorMessage
        );
    }

    //@mitesh@01122026#TaskTransferActivityLog - Common activity_log format for each transfer attempt
    private function logTaskTransferActivity($logId, $fromUserId, $toUserId, $transferType, $moduleId, $companyId, $result, $status, $errorMessage)
    {
        $ttmCount = isset($result['ttm_count']) ? (int) $result['ttm_count'] : 0;
        $activityCount = isset($result['activity_count']) ? (int) $result['activity_count'] : 0;
        $breakdown = isset($result['breakdown']) ? $result['breakdown'] : array();

        $additionalData = 'company_id=' . (int) $companyId
            . ', module_id=' . (int) $moduleId
            . ', from_user_id=' . (int) $fromUserId
            . ', to_user_id=' . (int) $toUserId
            . ', transfer_type=' . $transferType
            . ', ttm_count=' . $ttmCount
            . ', activity_count=' . $activityCount
            . ', status=' . $status
            . ', breakdown=' . json_encode($breakdown);
        if ($errorMessage !== '') {
            $additionalData .= ', error=' . $errorMessage;
        }

        $logData = array(
            'action' => ($status === self::STATUS_SUCCESS) ? 'update' : 'failed',
            'table_name' => 'fvf_user_task_transfers',
            'table_id' => (int) $logId,
            'log_type' => 'task_transfer',
            'additional_data' => $additionalData,
            'existing_entry' => null,
        );
        $this->ActivityLogModel->log_activity($logData);
    }

    private function ensureLogTable()
    {
        if ($this->db->table_exists('fvf_user_task_transfers')) {
            return;
        }

        $this->load->dbforge();
        $this->dbforge->add_field(array(
            'id' => array('type' => 'INT', 'constraint' => 11, 'unsigned' => TRUE, 'auto_increment' => TRUE),
            'company_id' => array('type' => 'INT', 'constraint' => 11, 'null' => FALSE, 'default' => 0),
            'module_id' => array('type' => 'INT', 'constraint' => 11, 'null' => FALSE, 'default' => 0),
            'from_user_id' => array('type' => 'INT', 'constraint' => 11, 'null' => FALSE, 'default' => 0),
            'to_user_id' => array('type' => 'INT', 'constraint' => 11, 'null' => FALSE, 'default' => 0),
            'transfer_type' => array('type' => 'VARCHAR', 'constraint' => 32, 'null' => FALSE),
            'ttm_count' => array('type' => 'INT', 'constraint' => 11, 'null' => FALSE, 'default' => 0),
            'activity_count' => array('type' => 'INT', 'constraint' => 11, 'null' => FALSE, 'default' => 0),
            'breakdown_json' => array('type' => 'LONGTEXT', 'null' => TRUE),
            'transferred_by' => array('type' => 'INT', 'constraint' => 11, 'null' => FALSE, 'default' => 0),
            'transferred_at' => array('type' => 'DATETIME', 'null' => TRUE),
            'status' => array('type' => 'VARCHAR', 'constraint' => 20, 'null' => FALSE, 'default' => 'success'),
            'error_message' => array('type' => 'TEXT', 'null' => TRUE),
        ));
        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->create_table('fvf_user_task_transfers', TRUE);
    }
}
