<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

//@mitesh@02092026#UserTaskActivityTransfer - read-only listing for preview cards
class UserTaskTransferPreviewModel extends CI_Model
{
    const DELETED_AT_ACTIVE = '0000-00-00 00:00:00';
    const MAX_ROWS = 1000;

    private $fieldCache = array();
    private $scopedFormIds = null;

    public function listGroupRecords($fromUserId, $moduleIds, $groupKey, $includeActivities, $formIds = array())
    {
        $fromUserId = (int) $fromUserId;
        $groupKey = (string) $groupKey;
        $titles = $this->groupTitles();
        if (!isset($titles[$groupKey])) {
            return array('ok' => false, 'message' => 'Invalid record group.');
        }
        if ($fromUserId <= 0) {
            return array('ok' => false, 'message' => 'Please select From User.');
        }
        if ($groupKey === 'activities' && !$includeActivities) {
            return $this->emptyList($titles[$groupKey]);
        }

        $ids = array();
        foreach ((array) $moduleIds as $moduleId) {
            $moduleId = (int) $moduleId;
            if ($moduleId > 0) {
                $ids[$moduleId] = $moduleId;
            }
        }
        $ids = array_values($ids);
        if (empty($ids)) {
            return array('ok' => false, 'message' => 'Please select at least one module.');
        }

        $rows = array();
        foreach ($ids as $moduleId) {
            $this->setFormScope($moduleId, $formIds);
            $rows = array_merge($rows, $this->listGroupForModule($fromUserId, $moduleId, $groupKey));
            if (count($rows) >= self::MAX_ROWS) {
                $rows = array_slice($rows, 0, self::MAX_ROWS);
                break;
            }
        }

        return array(
            'ok' => true,
            'title' => $titles[$groupKey],
            'hint' => $this->groupHint($groupKey),
            'truncated' => count($rows) >= self::MAX_ROWS,
            'count' => count($rows),
            'columns' => $this->columns(),
            'rows' => $rows,
        );
    }

    private function groupTitles()
    {
        return array(
            'nc' => 'NC tasks',
            'sub_nc' => 'Sub-form NC',
            'secondary_ifblock' => 'Secondary / if-block',
            'form_section_assignments' => 'Form / section assignments',
            'audit_nc_approvers' => 'Audit / NC approvers',
            'nc_assign_areas' => 'NC Assign areas',
            'activities' => 'Activities',
        );
    }

    private function columns()
    {
        return array(
            'module_name' => 'Module',
            'record_type' => 'Type',
            'form_id' => 'Form ID',
            'form_name' => 'Form name',
            'section_name' => 'Section',
            'item_name' => 'Question / item',
            'audit_id' => 'Audit ID (TTM #)',
            'status' => 'Status',
            'assigned_on' => 'Assigned on',
            'target_date' => 'Target date',
            'area_name' => 'Area / resource',
        );
    }

    private function emptyList($title)
    {
        return array(
            'ok' => true,
            'title' => $title,
            'hint' => '',
            'truncated' => false,
            'count' => 0,
            'columns' => $this->columns(),
            'rows' => array(),
        );
    }

    private function setFormScope($moduleId, $formIds)
    {
        $ids = array();
        foreach ((array) $formIds as $formId) {
            $formId = (int) $formId;
            if ($formId > 0) {
                $ids[$formId] = $formId;
            }
        }
        if (empty($ids)) {
            $this->scopedFormIds = null;
            return;
        }

        $this->load->model('UserTaskTransferModel');
        $this->scopedFormIds = $this->UserTaskTransferModel->expandFormIdsForModule($moduleId, array_values($ids));
    }

    private function liveFormJoinSql($formIdColumn)
    {
        $this->load->model('UserTaskTransferModel');
        return $this->UserTaskTransferModel->liveFormJoinSql($formIdColumn);
    }

    private function ifblockLiveSql()
    {
        $this->load->model('UserTaskTransferModel');
        return $this->UserTaskTransferModel->ifblockLiveSql();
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

    private function groupHint($groupKey)
    {
        if ($groupKey === 'secondary_ifblock') {
            return 'This card lists if-block user rows. Task To Me Secondary Form cards use the parent Audit ID (for example #85285). Search that number in Audit ID (TTM #). If a TTM card is missing here, the user is on the secondary form assigned-users list — open Form / section assignments and search the secondary form name.';
        }
        if ($groupKey === 'form_section_assignments') {
            return 'Form-level assignments. A secondary form assigned-user row can cover many Task To Me Secondary cards for that form. Search the form name from the TTM card.';
        }
        if ($groupKey === 'nc_assign_areas') {
            return 'These rows are areas mapped to the From User, not forms. Form ID and Form name stay empty. Use Area / resource to see which location will be copied to the To User.';
        }

        return 'Search by form name, form ID, or Audit ID (TTM #).';
    }

    private function listGroupForModule($fromUserId, $moduleId, $groupKey)
    {
        if ($groupKey === 'form_section_assignments') {
            return array_merge(
                $this->listFormCsv($fromUserId, $moduleId, 'assigned_users', 'Form assigned user'),
                $this->listSubFormAssigned($fromUserId, $moduleId),
                $this->listSectionUsers($fromUserId, $moduleId)
            );
        }
        if ($groupKey === 'audit_nc_approvers') {
            return array_merge(
                $this->listFormCsv($fromUserId, $moduleId, 'approver_users', 'Form audit approver'),
                $this->listFormCsv($fromUserId, $moduleId, 'fvf_nc_approvers', 'Form NC approver'),
                $this->listPendingNcApprovalAnswers($fromUserId, $moduleId),
                $this->listSequenceApprovers($fromUserId, $moduleId),
                $this->listPendingAuditApprovers($fromUserId, $moduleId),
                $this->listPendingAuditApproverList($fromUserId, $moduleId)
            );
        }

        $handlers = array(
            'nc' => 'listNcTasks',
            'sub_nc' => 'listSubNcTasks',
            'secondary_ifblock' => 'listIfblockUsers',
            'nc_assign_areas' => 'listNcAssignAreas',
            'activities' => 'listActivities',
        );
        if (!isset($handlers[$groupKey])) {
            return array();
        }

        $method = $handlers[$groupKey];
        return $this->{$method}($fromUserId, $moduleId);
    }

    private function listNcTasks($fromUserId, $moduleId)
    {
        $hasAnswerNcApprovers = $this->hasField('form_via_form_main_audit_answers', 'answer_nc_approvers');
        $ncApproverSelect = $hasAnswerNcApprovers ? 'ans.answer_nc_approvers' : "'' AS answer_nc_approvers";
        $ncApproverWhere = $hasAnswerNcApprovers
            ? 'OR FIND_IN_SET(?, REPLACE(IFNULL(ans.answer_nc_approvers, \'\'), \' \', \'\')) != 0'
            : '';
        $fieldName = $this->optionalSelect('form_via_form_main_audit_answers', 'ans', 'fvf_main_field_name', 'item_name');
        $sectionName = $this->optionalSelect('form_via_form_main_audit_answers', 'ans', 'fvf_section_name', 'section_name');
        $assignedOn = $this->optionalSelect('form_via_form_main_audit_answers', 'ans', 'task_assigned_at', 'assigned_on');
        $targetDate = $this->optionalSelect('form_via_form_main_audit_answers', 'ans', 'task_target_date', 'target_date');
        $createdAt = $this->optionalSelect('form_via_form_main_audit_answers', 'ans', 'created_at', 'created_at');
        $areaJoin = $this->locationJoin('a.area_id');

        $sql = "SELECT ans.fvf_main_ans_id, ans.task_responsibility_id, ans.workflow_userids, ans.nc_secondary_users,
                {$ncApproverSelect}, ans.task_status, {$fieldName}, {$sectionName}, {$assignedOn}, {$targetDate}, {$createdAt},
                a.fvf_main_audit_id, a.fvf_main_form_id, f.fvf_main_form_name, m.module_name, loc.location_name AS area_name
            FROM form_via_form_main_audit_answers ans
            INNER JOIN form_via_form_main_audits a ON a.fvf_main_audit_id = ans.fvf_main_audit_id
            {$this->liveFormJoinSql('a.fvf_main_form_id')}
            LEFT JOIN modules m ON m.module_id = a.module_id
            {$areaJoin}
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
            )
            LIMIT " . (int) self::MAX_ROWS;

        $bindings = array($moduleId, self::DELETED_AT_ACTIVE, self::DELETED_AT_ACTIVE, $fromUserId, $fromUserId, $fromUserId);
        if ($hasAnswerNcApprovers) {
            $bindings[] = $fromUserId;
        }

        $out = array();
        foreach ($this->db->query($sql, $bindings)->result() as $row) {
            $roles = array();
            if ((int) $row->task_responsibility_id === $fromUserId) {
                $roles[] = 'Task owner';
            }
            if ($this->csvHasUser($row->workflow_userids, $fromUserId)) {
                $roles[] = 'Workflow user';
            }
            if ($this->csvHasUser($row->nc_secondary_users, $fromUserId)) {
                $roles[] = 'Secondary user';
            }
            if ($hasAnswerNcApprovers && $this->csvHasUser($row->answer_nc_approvers, $fromUserId)) {
                $roles[] = 'NC answer approver';
            }
            $out[] = $this->mapRow(array(
                'module_name' => $row->module_name,
                'record_type' => empty($roles) ? 'NC task' : implode(', ', $roles),
                'form_id' => $row->fvf_main_form_id,
                'form_name' => $row->fvf_main_form_name,
                'section_name' => $row->section_name,
                'item_name' => $row->item_name,
                'audit_id' => $row->fvf_main_audit_id,
                'status' => $this->taskStatusLabel($row->task_status),
                'assigned_on' => $this->formatDate($row->assigned_on ? $row->assigned_on : $row->created_at),
                'target_date' => $this->formatDate($row->target_date),
                'area_name' => $row->area_name,
            ));
        }

        return $out;
    }

    private function listSubNcTasks($fromUserId, $moduleId)
    {
        if (!$this->db->table_exists('form_via_form_sub_audit_answers')) {
            return array();
        }

        $fieldName = $this->optionalSelect('form_via_form_sub_audit_answers', 'sans', 'fvf_sub_field_name', 'item_name');
        if ($fieldName === "'' AS item_name") {
            $fieldName = $this->optionalSelect('form_via_form_sub_audit_answers', 'sans', 'fvf_main_field_name', 'item_name');
        }
        $assignedOn = $this->optionalSelect('form_via_form_sub_audit_answers', 'sans', 'task_assigned_at', 'assigned_on');
        $targetDate = $this->optionalSelect('form_via_form_sub_audit_answers', 'sans', 'task_target_date', 'target_date');
        $createdAt = $this->optionalSelect('form_via_form_sub_audit_answers', 'sans', 'created_at', 'created_at');
        $subFormName = $this->optionalSelect('form_via_form_sub_forms', 'sf', 'fvf_sub_form_name', 'sub_form_name');

        $sql = "SELECT sans.fvf_sub_ans_id, sans.task_status, {$fieldName}, {$assignedOn}, {$targetDate}, {$createdAt},
                sa.fvf_sub_audit_id, sa.fvf_sub_form_id, sf.fvf_main_form_id, {$subFormName},
                f.fvf_main_form_name, m.module_name
            FROM form_via_form_sub_audit_answers sans
            INNER JOIN form_via_form_sub_audits sa ON sa.fvf_sub_audit_id = sans.fvf_sub_audit_id
            INNER JOIN form_via_form_sub_forms sf ON sf.fvf_sub_form_id = sa.fvf_sub_form_id
            {$this->liveFormJoinSql('sf.fvf_main_form_id')}
            LEFT JOIN modules m ON m.module_id = sa.module_id
            WHERE sa.module_id = ?
            AND sa.deleted_at = ?
            AND sans.is_nc_marked = 1
            AND sans.task_status != 2
            AND sans.task_responsibility_id = ?
            {$this->subFormParentScopeSql('sa.fvf_sub_form_id')}
            LIMIT " . (int) self::MAX_ROWS;

        $out = array();
        foreach ($this->db->query($sql, array($moduleId, self::DELETED_AT_ACTIVE, $fromUserId))->result() as $row) {
            $out[] = $this->mapRow(array(
                'module_name' => $row->module_name,
                'record_type' => 'Sub-form NC owner',
                'form_id' => $row->fvf_main_form_id,
                'form_name' => $row->fvf_main_form_name,
                'section_name' => isset($row->sub_form_name) ? $row->sub_form_name : '',
                'item_name' => $row->item_name,
                'audit_id' => $row->fvf_sub_audit_id,
                'status' => $this->taskStatusLabel($row->task_status),
                'assigned_on' => $this->formatDate($row->assigned_on ? $row->assigned_on : $row->created_at),
                'target_date' => $this->formatDate($row->target_date),
            ));
        }

        return $out;
    }

    private function listIfblockUsers($fromUserId, $moduleId)
    {
        if (!$this->db->table_exists('form_via_form_ifblock_status')) {
            return array();
        }

        $live = $this->ifblockLiveSql();
        $auditIdSelect = $this->hasField('form_via_form_ifblock_status', 'audit_id') ? 'st.audit_id' : '0 AS audit_id';
        $proxySelect = $this->hasField('form_via_form_main_audits', 'proxy_date') ? 'a.proxy_date' : "'' AS proxy_date";
        $areaJoin = $this->locationJoin('a.area_id');
        $sql = "SELECT st.id, {$auditIdSelect}, st.form_id, f.fvf_main_form_name, m.module_name,
                a.created_at AS audit_created_at, {$proxySelect},
                CONCAT(ur.firstname, ' ', ur.lastname) AS submitted_by,
                loc.location_name AS area_name
            FROM form_via_form_ifblock_status st
            INNER JOIN form_via_form_main_forms f ON f.fvf_main_form_id = st.form_id
            {$live['join']}
            LEFT JOIN modules m ON m.module_id = f.module_id
            LEFT JOIN users ur ON ur.user_id = a.user_id
            {$areaJoin}
            WHERE f.module_id = ?
            AND f.deleted_at = ?
            {$live['where']}
            AND st.ifblock_users IS NOT NULL
            AND st.ifblock_users != ''
            AND FIND_IN_SET(?, REPLACE(st.ifblock_users, ' ', '')) != 0
            {$this->formInScopeSql('st.form_id')}
            LIMIT " . (int) self::MAX_ROWS;

        $out = array();
        foreach ($this->db->query($sql, array($moduleId, self::DELETED_AT_ACTIVE, $fromUserId))->result() as $row) {
            $itemName = $row->submitted_by ? ('Submitted by ' . $row->submitted_by) : '';
            $out[] = $this->mapRow(array(
                'module_name' => $row->module_name,
                'record_type' => 'Secondary / if-block user',
                'form_id' => $row->form_id,
                'form_name' => $row->fvf_main_form_name,
                'item_name' => $itemName,
                'audit_id' => $row->audit_id,
                'status' => 'Assigned on secondary form',
                'assigned_on' => $this->formatDate($row->audit_created_at),
                'target_date' => $this->formatDate($row->proxy_date),
                'area_name' => $row->area_name,
            ));
        }

        return $out;
    }

    private function listFormCsv($fromUserId, $moduleId, $column, $recordType)
    {
        $allowed = array('assigned_users', 'approver_users', 'fvf_nc_approvers');
        if (!in_array($column, $allowed, true) || !$this->hasField('form_via_form_main_forms', $column)) {
            return array();
        }

        $createdAt = $this->optionalSelect('form_via_form_main_forms', 'f', 'created_at', 'created_at');
        $linkedSelect = $this->optionalSelect('form_via_form_main_forms', 'f', 'linked_main_form', 'linked_main_form');
        $sql = "SELECT f.fvf_main_form_id, f.fvf_main_form_name, {$createdAt}, {$linkedSelect}, m.module_name
            FROM form_via_form_main_forms f
            LEFT JOIN modules m ON m.module_id = f.module_id
            WHERE f.module_id = ?
            AND f.deleted_at = ?
            AND f.{$column} IS NOT NULL
            AND f.{$column} != ''
            AND FIND_IN_SET(?, REPLACE(f.{$column}, ' ', '')) != 0
            {$this->formInScopeSql('f.fvf_main_form_id')}
            LIMIT " . (int) self::MAX_ROWS;

        $out = array();
        foreach ($this->db->query($sql, array($moduleId, self::DELETED_AT_ACTIVE, $fromUserId))->result() as $row) {
            $typeLabel = $recordType;
            if ($column === 'assigned_users' && !empty($row->linked_main_form) && (int) $row->linked_main_form > 0) {
                $typeLabel = 'Secondary form assigned user (Task To Me Secondary tab)';
            }
            $out[] = $this->mapRow(array(
                'module_name' => $row->module_name,
                'record_type' => $typeLabel,
                'form_id' => $row->fvf_main_form_id,
                'form_name' => $row->fvf_main_form_name,
                'status' => 'Assigned on form',
                'assigned_on' => $this->formatDate($row->created_at),
            ));
        }

        return $out;
    }

    private function listSubFormAssigned($fromUserId, $moduleId)
    {
        if (!$this->db->table_exists('form_via_form_sub_forms') || !$this->hasField('form_via_form_sub_forms', 'assigned_users')) {
            return array();
        }

        $sql = "SELECT sf.fvf_sub_form_id, sf.fvf_sub_form_name, sf.fvf_main_form_id, f.fvf_main_form_name, m.module_name
            FROM form_via_form_sub_forms sf
            {$this->liveFormJoinSql('sf.fvf_main_form_id')}
            LEFT JOIN modules m ON m.module_id = sf.module_id
            WHERE sf.module_id = ?
            AND sf.deleted_at = ?
            AND sf.assigned_users IS NOT NULL
            AND sf.assigned_users != ''
            AND FIND_IN_SET(?, REPLACE(sf.assigned_users, ' ', '')) != 0
            {$this->formInScopeSql('sf.fvf_main_form_id')}
            LIMIT " . (int) self::MAX_ROWS;

        $out = array();
        foreach ($this->db->query($sql, array($moduleId, self::DELETED_AT_ACTIVE, $fromUserId))->result() as $row) {
            $out[] = $this->mapRow(array(
                'module_name' => $row->module_name,
                'record_type' => 'Sub-form assigned user',
                'form_id' => $row->fvf_main_form_id,
                'form_name' => $row->fvf_main_form_name,
                'section_name' => $row->fvf_sub_form_name,
                'status' => 'Assigned on sub-form',
            ));
        }

        return $out;
    }

    private function listPendingNcApprovalAnswers($fromUserId, $moduleId)
    {
        if (!$this->hasField('form_via_form_main_audit_answers', 'answer_nc_approvers')) {
            return array();
        }

        $remarkFilter = '';
        if ($this->hasField('form_via_form_main_audit_answers', 'is_remark_checked')) {
            $remarkFilter = 'AND ans.is_remark_checked = 1';
        }
        $ncApproverJoin = '';
        $ncApproverWhere = '';
        if ($this->db->table_exists('form_via_form_nc_approvers')) {
            $ncApproverJoin = 'LEFT JOIN form_via_form_nc_approvers nca ON nca.fvf_main_ans_id = ans.fvf_main_ans_id';
            $ncApproverWhere = 'AND nca.fvf_main_ans_id IS NULL';
        }

        $fieldName = $this->optionalSelect('form_via_form_main_audit_answers', 'ans', 'fvf_main_field_name', 'item_name');
        $sectionName = $this->optionalSelect('form_via_form_main_audit_answers', 'ans', 'fvf_section_name', 'section_name');
        $assignedOn = $this->optionalSelect('form_via_form_main_audit_answers', 'ans', 'task_assigned_at', 'assigned_on');

        $sql = "SELECT ans.fvf_main_ans_id, ans.task_status, {$fieldName}, {$sectionName}, {$assignedOn},
                a.fvf_main_audit_id, a.fvf_main_form_id, f.fvf_main_form_name, m.module_name
            FROM form_via_form_main_audit_answers ans
            INNER JOIN form_via_form_main_audits a ON a.fvf_main_audit_id = ans.fvf_main_audit_id
            {$this->liveFormJoinSql('a.fvf_main_form_id')}
            LEFT JOIN modules m ON m.module_id = a.module_id
            {$ncApproverJoin}
            WHERE a.module_id = ?
            AND a.deleted_at = ?
            AND ans.deleted_at = ?
            AND ans.is_nc_marked = 1
            AND ans.task_status = 2
            {$remarkFilter}
            {$ncApproverWhere}
            AND FIND_IN_SET(?, REPLACE(IFNULL(ans.answer_nc_approvers, ''), ' ', '')) != 0
            {$this->formInScopeSql('a.fvf_main_form_id')}
            LIMIT " . (int) self::MAX_ROWS;

        $out = array();
        foreach ($this->db->query($sql, array($moduleId, self::DELETED_AT_ACTIVE, self::DELETED_AT_ACTIVE, $fromUserId))->result() as $row) {
            $out[] = $this->mapRow(array(
                'module_name' => $row->module_name,
                'record_type' => 'Pending NC approver',
                'form_id' => $row->fvf_main_form_id,
                'form_name' => $row->fvf_main_form_name,
                'section_name' => $row->section_name,
                'item_name' => $row->item_name,
                'audit_id' => $row->fvf_main_audit_id,
                'status' => 'Closed NC, pending approval',
                'assigned_on' => $this->formatDate($row->assigned_on),
            ));
        }

        return $out;
    }

    private function listSectionUsers($fromUserId, $moduleId)
    {
        if (!$this->db->table_exists('form_via_form_main_sections') || !$this->hasField('form_via_form_main_sections', 'fvf_section_users')) {
            return array();
        }

        $sql = "SELECT s.fvf_section_id, s.fvf_section_name, s.fvf_main_form_id, f.fvf_main_form_name, m.module_name
            FROM form_via_form_main_sections s
            INNER JOIN form_via_form_main_forms f ON f.fvf_main_form_id = s.fvf_main_form_id
            LEFT JOIN modules m ON m.module_id = f.module_id
            WHERE f.module_id = ?
            AND f.deleted_at = ?
            AND s.fvf_section_users IS NOT NULL
            AND s.fvf_section_users != ''
            AND FIND_IN_SET(?, REPLACE(s.fvf_section_users, ' ', '')) != 0
            {$this->formInScopeSql('s.fvf_main_form_id')}
            LIMIT " . (int) self::MAX_ROWS;

        $out = array();
        foreach ($this->db->query($sql, array($moduleId, self::DELETED_AT_ACTIVE, $fromUserId))->result() as $row) {
            $out[] = $this->mapRow(array(
                'module_name' => $row->module_name,
                'record_type' => 'Section assigned user',
                'form_id' => $row->fvf_main_form_id,
                'form_name' => $row->fvf_main_form_name,
                'section_name' => $row->fvf_section_name,
                'status' => 'Assigned on section',
            ));
        }

        return $out;
    }

    private function listSequenceApprovers($fromUserId, $moduleId)
    {
        if (!$this->db->table_exists('form_via_form_main_approvers')) {
            return array();
        }

        $sql = "SELECT p.id, p.form_id, f.fvf_main_form_name, m.module_name
            FROM form_via_form_main_approvers p
            INNER JOIN form_via_form_main_forms f ON f.fvf_main_form_id = p.form_id
            LEFT JOIN modules m ON m.module_id = f.module_id
            WHERE f.module_id = ?
            AND f.deleted_at = ?
            AND p.deleted_at = ?
            AND p.approver_id = ?
            {$this->formInScopeSql('p.form_id')}
            LIMIT " . (int) self::MAX_ROWS;

        $out = array();
        foreach ($this->db->query($sql, array($moduleId, self::DELETED_AT_ACTIVE, self::DELETED_AT_ACTIVE, $fromUserId))->result() as $row) {
            $out[] = $this->mapRow(array(
                'module_name' => $row->module_name,
                'record_type' => 'Sequence approver',
                'form_id' => $row->form_id,
                'form_name' => $row->fvf_main_form_name,
                'status' => 'Assigned as sequential approver',
            ));
        }

        return $out;
    }

    private function listPendingAuditApprovers($fromUserId, $moduleId)
    {
        $areaJoin = $this->locationJoin('a.area_id');
        $sql = "SELECT a.fvf_main_audit_id, a.fvf_main_form_id, a.created_at, a.approve_status,
                f.fvf_main_form_name, m.module_name, loc.location_name AS area_name
            FROM form_via_form_main_audits a
            {$this->liveFormJoinSql('a.fvf_main_form_id')}
            LEFT JOIN modules m ON m.module_id = a.module_id
            {$areaJoin}
            WHERE a.module_id = ?
            AND a.deleted_at = ?
            AND a.approve_status = 0
            AND a.approver_id = ?
            {$this->formInScopeSql('a.fvf_main_form_id')}
            LIMIT " . (int) self::MAX_ROWS;

        $out = array();
        foreach ($this->db->query($sql, array($moduleId, self::DELETED_AT_ACTIVE, $fromUserId))->result() as $row) {
            $out[] = $this->mapRow(array(
                'module_name' => $row->module_name,
                'record_type' => 'Pending audit approver',
                'form_id' => $row->fvf_main_form_id,
                'form_name' => $row->fvf_main_form_name,
                'audit_id' => $row->fvf_main_audit_id,
                'status' => $this->approveStatusLabel($row->approve_status),
                'assigned_on' => $this->formatDate($row->created_at),
                'area_name' => $row->area_name,
            ));
        }

        if (!$this->db->table_exists('form_via_form_main_audit_approvers')) {
            return $out;
        }

        $seqSql = "SELECT ap.id, a.fvf_main_audit_id, a.fvf_main_form_id, a.created_at,
                f.fvf_main_form_name, m.module_name, loc.location_name AS area_name
            FROM form_via_form_main_audit_approvers ap
            INNER JOIN form_via_form_main_audits a ON a.fvf_main_audit_id = ap.audit_id
            {$this->liveFormJoinSql('a.fvf_main_form_id')}
            LEFT JOIN modules m ON m.module_id = a.module_id
            {$areaJoin}
            WHERE a.module_id = ?
            AND a.deleted_at = ?
            AND a.approve_status = 0
            AND ap.approver_id = ?
            AND (ap.approve_status = 0 OR ap.approve_status IS NULL)
            {$this->formInScopeSql('a.fvf_main_form_id')}
            LIMIT " . (int) self::MAX_ROWS;

        foreach ($this->db->query($seqSql, array($moduleId, self::DELETED_AT_ACTIVE, $fromUserId))->result() as $row) {
            $out[] = $this->mapRow(array(
                'module_name' => $row->module_name,
                'record_type' => 'Pending sequence audit approver',
                'form_id' => $row->fvf_main_form_id,
                'form_name' => $row->fvf_main_form_name,
                'audit_id' => $row->fvf_main_audit_id,
                'status' => 'Pending approval',
                'assigned_on' => $this->formatDate($row->created_at),
                'area_name' => $row->area_name,
            ));
        }

        return $out;
    }

    private function listPendingAuditApproverList($fromUserId, $moduleId)
    {
        if (!$this->hasField('form_via_form_main_audits', 'audit_approvers')) {
            return array();
        }

        $areaJoin = $this->locationJoin('a.area_id');
        $sql = "SELECT a.fvf_main_audit_id, a.fvf_main_form_id, a.created_at, a.approve_status,
                f.fvf_main_form_name, m.module_name, loc.location_name AS area_name
            FROM form_via_form_main_audits a
            {$this->liveFormJoinSql('a.fvf_main_form_id')}
            LEFT JOIN modules m ON m.module_id = a.module_id
            {$areaJoin}
            WHERE a.module_id = ?
            AND a.deleted_at = ?
            AND a.approve_status = 0
            AND a.audit_approvers IS NOT NULL
            AND a.audit_approvers != ''
            AND FIND_IN_SET(?, REPLACE(a.audit_approvers, ' ', '')) != 0
            {$this->formInScopeSql('a.fvf_main_form_id')}
            LIMIT " . (int) self::MAX_ROWS;

        $out = array();
        foreach ($this->db->query($sql, array($moduleId, self::DELETED_AT_ACTIVE, $fromUserId))->result() as $row) {
            $out[] = $this->mapRow(array(
                'module_name' => $row->module_name,
                'record_type' => 'Audit approver list',
                'form_id' => $row->fvf_main_form_id,
                'form_name' => $row->fvf_main_form_name,
                'audit_id' => $row->fvf_main_audit_id,
                'status' => $this->approveStatusLabel($row->approve_status),
                'assigned_on' => $this->formatDate($row->created_at),
                'area_name' => $row->area_name,
            ));
        }

        return $out;
    }

    private function listNcAssignAreas($fromUserId, $moduleId)
    {
        if (!$this->db->table_exists('user_areas')) {
            return array();
        }

        $areaJoin = $this->locationJoin('ua.area_id');
        $sql = "SELECT DISTINCT ua.area_id, loc.location_name AS area_name, m.module_name
            FROM user_areas ua
            LEFT JOIN modules m ON m.module_id = ?
            {$areaJoin}
            WHERE ua.user_id = ?
            AND ua.area_id > 0
            AND ua.area_id IN (
                SELECT DISTINCT a.area_id
                FROM form_via_form_main_audits a
                {$this->liveFormJoinSql('a.fvf_main_form_id')}
                WHERE a.module_id = ?
                AND a.deleted_at = ?
                AND a.area_id > 0
                {$this->formInScopeSql('a.fvf_main_form_id')}
            )
            LIMIT " . (int) self::MAX_ROWS;

        $out = array();
        foreach ($this->db->query($sql, array($moduleId, $fromUserId, $moduleId, self::DELETED_AT_ACTIVE))->result() as $row) {
            $out[] = $this->mapRow(array(
                'module_name' => $row->module_name,
                'record_type' => 'NC Assign area',
                'form_name' => 'Not a form (user area mapping)',
                'item_name' => 'Area ID ' . (int) $row->area_id,
                'status' => 'Area will be copied to To User; From User keeps it',
                'area_name' => $row->area_name,
            ));
        }

        return $out;
    }

    private function listActivities($fromUserId, $moduleId)
    {
        $areaJoin = $this->locationJoin('a.area_id');
        $sql = "SELECT a.fvf_main_audit_id, a.fvf_main_form_id, a.created_at, a.approve_status,
                f.fvf_main_form_name, m.module_name, loc.location_name AS area_name
            FROM form_via_form_main_audits a
            {$this->liveFormJoinSql('a.fvf_main_form_id')}
            LEFT JOIN modules m ON m.module_id = a.module_id
            {$areaJoin}
            WHERE a.module_id = ?
            AND a.deleted_at = ?
            AND a.user_id = ?
            {$this->formInScopeSql('a.fvf_main_form_id')}
            LIMIT " . (int) self::MAX_ROWS;

        $out = array();
        foreach ($this->db->query($sql, array($moduleId, self::DELETED_AT_ACTIVE, $fromUserId))->result() as $row) {
            $out[] = $this->mapRow(array(
                'module_name' => $row->module_name,
                'record_type' => 'Activity owner',
                'form_id' => $row->fvf_main_form_id,
                'form_name' => $row->fvf_main_form_name,
                'audit_id' => $row->fvf_main_audit_id,
                'status' => $this->approveStatusLabel($row->approve_status),
                'assigned_on' => $this->formatDate($row->created_at),
                'area_name' => $row->area_name,
            ));
        }

        return $out;
    }

    private function mapRow($values)
    {
        $row = array(
            'module_name' => '',
            'record_type' => '',
            'form_id' => '',
            'form_name' => '',
            'section_name' => '',
            'item_name' => '',
            'audit_id' => '',
            'status' => '',
            'assigned_on' => '',
            'target_date' => '',
            'area_name' => '',
        );
        foreach ($values as $key => $value) {
            if (!array_key_exists($key, $row)) {
                continue;
            }
            $row[$key] = ($value === null || $value === '') ? '' : $value;
        }

        return $row;
    }

    private function optionalSelect($table, $alias, $column, $asName)
    {
        if ($this->hasField($table, $column)) {
            return $alias . '.' . $column . ' AS ' . $asName;
        }

        return "'' AS " . $asName;
    }

    private function locationJoin($areaExpression)
    {
        if (!$this->db->table_exists('locations')) {
            return 'LEFT JOIN (SELECT NULL AS location_id, NULL AS location_name) loc ON 1 = 0';
        }

        return 'LEFT JOIN locations loc ON loc.location_id = ' . $areaExpression;
    }

    private function hasField($table, $column)
    {
        $key = $table . '.' . $column;
        if (!isset($this->fieldCache[$key])) {
            $this->fieldCache[$key] = $this->db->field_exists($column, $table);
        }

        return $this->fieldCache[$key];
    }

    private function csvHasUser($csv, $userId)
    {
        if ($csv === null || $csv === '') {
            return false;
        }

        $needle = (string) (int) $userId;
        $parts = explode(',', str_replace(' ', '', (string) $csv));
        return in_array($needle, $parts, true);
    }

    private function formatDate($value)
    {
        if ($value === null || $value === '' || $value === '0000-00-00' || $value === '0000-00-00 00:00:00') {
            return '';
        }
        $ts = strtotime($value);
        if ($ts === false) {
            return (string) $value;
        }
        if (strlen((string) $value) <= 10) {
            return date('d M Y', $ts);
        }

        return date('d M Y, h:i a', $ts);
    }

    private function taskStatusLabel($status)
    {
        $map = array(0 => 'Pending', 1 => 'Assigned', 2 => 'Closed', 3 => 'On hold');
        $status = (int) $status;

        return isset($map[$status]) ? $map[$status] : ('Status ' . $status);
    }

    private function approveStatusLabel($status)
    {
        $map = array(0 => 'Pending approval', 1 => 'Approved', 2 => 'Rejected');
        $status = (int) $status;

        return isset($map[$status]) ? $map[$status] : ('Status ' . $status);
    }
}
