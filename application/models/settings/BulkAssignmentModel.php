<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@mitesh@26102026#BulkAssignment
class BulkAssignmentModel extends CI_Model
{
    const MAX_USERS = 500;
    const MAX_SQL_LENGTH = 10000;
    const MAX_CSV_LENGTH = 60000;
    const MAX_MODULE_CSV_LENGTH = 4000000;

    public function companyUsers($companyId)
    {
        $companyId = (int) $companyId;
        if ($companyId < 1) {
            return array();
        }

        $rows = $this->db
            ->select('user_id, firstname, lastname, user_role')
            ->from('users')
            ->where('company_id', $companyId)
            ->where('user_status', 0)
            ->where('deleted_at', DELETED_AT_DEFAULT_VAL)
            ->order_by('firstname', 'ASC')
            ->order_by('lastname', 'ASC')
            ->order_by('user_id', 'ASC')
            ->get()
            ->result();

        $users = array();
        foreach ($rows as $row) {
            $users[] = array(
                'id' => (int) $row->user_id,
                'label' => $this->userLabel($row),
            );
        }
        return $users;
    }

    public function ncUsersForModules($companyId, array $moduleIds)
    {
        $companyId = (int) $companyId;
        $moduleIds = $this->normalizeIds($moduleIds);
        if ($companyId < 1 || count($moduleIds) === 0) {
            return array();
        }
        $this->db
            ->select('user_id, firstname, lastname, user_role')
            ->from('users')
            ->where('company_id', $companyId)
            ->where('user_status', 0)
            ->where('deleted_at', DELETED_AT_DEFAULT_VAL)
            ->where('firstname !=', '')
            ->where('user_role >', 2)
            ->where('user_role !=', 4)
            ->where('(' . $this->moduleMatchSql($moduleIds) . ')', null, false)
            ->order_by('firstname', 'ASC')
            ->order_by('lastname', 'ASC')
            ->order_by('user_id', 'ASC');
        $rows = $this->db->get()->result();
        $users = array();
        foreach ($rows as $row) {
            $users[] = array(
                'id' => (int) $row->user_id,
                'label' => $this->userLabel($row),
            );
        }
        return $users;
    }

    public function moduleDepartments($companyId)
    {
        $companyId = (int) $companyId;
        if ($companyId < 1) {
            return array();
        }
        $rows = $this->db
            ->select('id, master_name')
            ->from('tbl_department_master')
            ->where('company_id', $companyId)
            ->where('deleted_at', DELETED_AT_DEFAULT_VAL)
            ->order_by('master_name', 'ASC')
            ->order_by('id', 'ASC')
            ->get()
            ->result();
        $departments = array();
        foreach ($rows as $row) {
            $departments[] = array(
                'id' => (int) $row->id,
                'name' => (string) $row->master_name,
            );
        }
        return $departments;
    }

    public function companyModules($companyId)
    {
        $companyId = (int) $companyId;
        if ($companyId < 1) {
            return array();
        }
        $rows = $this->db
            ->select('module_id, module_name, module_image, module_department')
            ->from('modules')
            ->where('company_id', $companyId)
            ->where('deleted_at', DELETED_AT_DEFAULT_VAL)
            ->where('module_status', 0)
            ->order_by('module_name', 'ASC')
            ->order_by('module_id', 'ASC')
            ->get()
            ->result();
        $modules = array();
        foreach ($rows as $row) {
            $modules[] = array(
                'id' => (int) $row->module_id,
                'name' => (string) $row->module_name,
                'image' => $this->moduleImageUrl($companyId, $row->module_image),
                'department_id' => (int) $row->module_department,
            );
        }
        return $modules;
    }

    public function companyMainForms($companyId, array $moduleIds)
    {
        $companyId = (int) $companyId;
        $moduleIds = $this->normalizeIds($moduleIds);
        if ($companyId < 1 || count($moduleIds) === 0) {
            return array();
        }
        $forms = array();
        foreach (array_chunk($moduleIds, 400) as $chunk) {
            foreach ($this->mainFormRows($companyId, $chunk) as $row) {
                $forms[] = $this->mainFormItem($companyId, $row);
            }
        }
        return $forms;
    }

    public function companySecondaryForms($companyId, array $moduleIds)
    {
        $companyId = (int) $companyId;
        $moduleIds = $this->normalizeIds($moduleIds);
        if ($companyId < 1 || count($moduleIds) === 0) {
            return array();
        }
        $groups = array();
        foreach (array_chunk($moduleIds, 400) as $chunk) {
            $this->collectSecondaryForms($groups, $companyId, $chunk);
        }
        return array_values($groups);
    }

    public function companyMainFormSections($companyId, array $moduleIds)
    {
        $companyId = (int) $companyId;
        $moduleIds = $this->normalizeIds($moduleIds);
        if ($companyId < 1 || count($moduleIds) === 0) {
            return array();
        }
        $groups = array();
        foreach (array_chunk($moduleIds, 400) as $chunk) {
            $this->collectMainFormSections($groups, $companyId, $chunk);
        }
        return $this->finishSectionGroups($groups);
    }

    public function normalizeIds($value)
    {
        $parts = is_array($value) ? $value : explode(',', (string) $value);
        $ids = array();
        $seen = array();
        foreach ($parts as $part) {
            $part = trim((string) $part);
            if (!preg_match('/^[0-9]+$/', $part)) {
                continue;
            }
            $id = (int) $part;
            if ($id < 1 || isset($seen[$id])) {
                continue;
            }
            $seen[$id] = true;
            $ids[] = $id;
        }
        return $ids;
    }

    public function validateSelectSql($sql)
    {
        $normalized = $this->normalizeSelectSql($sql);
        if (!$normalized['ok']) {
            return $normalized;
        }
        $blocked = $this->blockedSqlWord($normalized['sql']);
        if ($blocked === '') {
            return $normalized;
        }
        $error = 'Only a SELECT query is allowed. ' . $blocked . ' cannot be used here.';
        if ($blocked === 'SCHEMA') {
            $error = 'Only a SELECT against application tables is allowed.';
        }
        return array('ok' => false, 'sql' => '', 'error' => $error);
    }

    public function fetchNumericIds($sql)
    {
        $empty = array('ok' => false, 'error' => 'The query could not be run.', 'ids' => array(), 'non_numeric' => 0);
        $this->allowLongRun();
        $this->runQuery('SET SESSION MAX_EXECUTION_TIME = 120000');
        $result = $this->runQuery($sql);
        $error = $this->databaseError();
        $this->runQuery('SET SESSION MAX_EXECUTION_TIME = 0');
        if (!$result) {
            $empty['error'] = $error;
            return $empty;
        }
        return $this->idsFromResult($result);
    }

    public function ownedIds($target, $companyId, array $ids)
    {
        $ids = $this->normalizeIds($ids);
        $companyId = (int) $companyId;
        if ($companyId < 1 || count($ids) === 0) {
            return array();
        }
        if ($target === 'modules') {
            return $this->ownedModuleIds($companyId, $ids);
        }
        if ($target === 'forms') {
            return $this->ownedFormIds($companyId, $ids);
        }
        if ($target === 'nc_users') {
            return $this->ownedFormIds($companyId, $ids);
        }
        if ($target === 'sections') {
            return $this->ownedSectionIds($companyId, $ids);
        }
        return array();
    }

    public function activeUserIds($companyId, array $userIds)
    {
        $companyId = (int) $companyId;
        $userIds = $this->normalizeIds($userIds);
        if ($companyId < 1 || count($userIds) === 0) {
            return array();
        }
        return $this->idsInChunks($userIds, function ($chunk) use ($companyId) {
            $result = $this->db
                ->select('user_id')
                ->from('users')
                ->where('company_id', $companyId)
                ->where('user_status', 0)
                ->where('deleted_at', DELETED_AT_DEFAULT_VAL)
                ->where_in('user_id', $chunk)
                ->get();
            return $this->columnValues($result, 'user_id');
        });
    }

    public function assign($target, $companyId, array $userIds, array $recordIds)
    {
        $companyId = (int) $companyId;
        $userIds = $this->normalizeIds($userIds);
        $recordIds = $this->normalizeIds($recordIds);
        if ($target === 'modules') {
            return $this->assignModules($companyId, $userIds, $recordIds);
        }
        if ($target === 'forms') {
            return $this->assignForms($companyId, $userIds, $recordIds);
        }
        if ($target === 'nc_users') {
            return $this->assignNcUsers($companyId, $userIds, $recordIds);
        }
        if ($target === 'sections') {
            return $this->assignSections($companyId, $userIds, $recordIds);
        }
        $stats = $this->emptyStats();
        $stats['ok'] = false;
        return $stats;
    }

    public function mergeCsvIds($existing, array $newIds)
    {
        $original = $this->csvTokens($existing);
        $wasEmpty = count($original) === 0;
        $tokens = array();
        $known = array();
        foreach ($original as $token) {
            if (!preg_match('/^[0-9]+$/', $token)) {
                $tokens[] = $token;
                continue;
            }
            $existingId = (int) $token;
            if (isset($known[$existingId])) {
                continue;
            }
            $known[$existingId] = true;
            $tokens[] = (string) $existingId;
        }
        $added = 0;
        $skipped = 0;
        foreach ($newIds as $id) {
            $id = (int) $id;
            if ($id < 1) {
                continue;
            }
            if (isset($known[$id])) {
                $skipped++;
                continue;
            }
            $tokens[] = (string) $id;
            $known[$id] = true;
            $added++;
        }
        return array(
            'csv' => implode(',', $tokens),
            'added' => $added,
            'skipped' => $skipped,
            'was_empty' => $wasEmpty,
        );
    }

    private function assignModules($companyId, array $userIds, array $moduleIds)
    {
        return $this->inTransaction(function () use ($companyId, $userIds, $moduleIds) {
            $rows = $this->lockUsers($companyId, $userIds);
            return $this->applyLockedRows('modules', $rows, $moduleIds, 'user_modules', function ($row, $csv) use ($companyId) {
                return $this->updateBy('users', array(
                    'user_id' => (int) $row->user_id,
                    'company_id' => (int) $companyId,
                ), array('user_modules' => $csv));
            });
        });
    }

    private function assignForms($companyId, array $userIds, array $formIds)
    {
        return $this->inTransaction(function () use ($companyId, $userIds, $formIds) {
            $rows = $this->lockForms($companyId, $formIds);
            return $this->applyLockedRows('forms', $rows, $userIds, 'assigned_users', function ($row, $csv) use ($companyId) {
                return $this->updateBy('form_via_form_main_forms', array(
                    'fvf_main_form_id' => (int) $row->fvf_main_form_id,
                    'company_id' => (int) $companyId,
                ), array('assigned_users' => $csv));
            });
        });
    }

    private function assignNcUsers($companyId, array $userIds, array $formIds)
    {
        return $this->inTransaction(function () use ($companyId, $userIds, $formIds) {
            $forms = $this->lockNcForms($companyId, $formIds);
            $users = $this->lockNcCandidateUsers($companyId, $userIds);
            return $this->applyNcRows($companyId, $forms, $users);
        });
    }

    private function assignSections($companyId, array $userIds, array $sectionIds)
    {
        return $this->inTransaction(function () use ($companyId, $userIds, $sectionIds) {
            $rows = $this->lockSections($companyId, $sectionIds);
            return $this->applyLockedRows('sections', $rows, $userIds, 'fvf_section_users', function ($row, $csv) {
                return $this->updateBy('form_via_form_main_sections', array(
                    'fvf_section_id' => (int) $row->fvf_section_id,
                    'fvf_main_form_id' => (int) $row->fvf_main_form_id,
                ), array('fvf_section_users' => $csv));
            });
        });
    }

    private function inTransaction($callback)
    {
        $this->allowLongRun();
        $this->db->trans_start();
        $stats = $callback();
        $this->db->trans_complete();
        if (!is_array($stats)) {
            $stats = $this->emptyStats();
            $stats['ok'] = false;
        }
        if ($this->db->trans_status() === false) {
            $stats['ok'] = false;
        }
        return $stats;
    }

    private function applyLockedRows($target, $rows, array $newIds, $column, $updateRow)
    {
        $stats = $this->emptyStats();
        if (!is_array($rows)) {
            $stats['ok'] = false;
            return $stats;
        }
        if (count($rows) === 0) {
            $stats['ok'] = false;
            return $stats;
        }
        foreach ($rows as $row) {
            $saved = $this->saveMergedRow($target, $row, $newIds, $column, $updateRow, $stats);
            if (!$saved) {
                $stats['ok'] = false;
                break;
            }
        }
        return $stats;
    }

    private function saveMergedRow($target, $row, array $newIds, $column, $updateRow, array &$stats)
    {
        $current = isset($row->{$column}) ? $row->{$column} : null;
        $merged = $this->mergeCsvIds($current, $newIds);
        $stats['already_assigned'] += $merged['skipped'];
        if ($merged['added'] === 0) {
            return true;
        }
        if (strlen($merged['csv']) > $this->csvLimit($target)) {
            $stats['too_long']++;
            return true;
        }
        if ($this->limitsOpenAccess($target, $current, $merged)) {
            $stats['open_access_limited']++;
        }
        if (!$updateRow($row, $merged['csv'])) {
            return false;
        }
        $stats['records_updated']++;
        $stats['links_added'] += $merged['added'];
        return true;
    }

    private function limitsOpenAccess($target, $current, array $merged)
    {
        if ($merged['added'] < 1 || empty($merged['was_empty'])) {
            return false;
        }
        if ($target === 'modules') {
            return $current === '';
        }
        return true;
    }

    private function lockUsers($companyId, array $userIds)
    {
        return $this->lockChunks($userIds, function ($list) use ($companyId) {
            return 'SELECT user_id, user_modules FROM users WHERE company_id = ' . (int) $companyId
                . ' AND user_status = 0 AND deleted_at = ' . $this->db->escape(DELETED_AT_DEFAULT_VAL)
                . ' AND user_id IN (' . $list . ') FOR UPDATE';
        });
    }

    private function lockForms($companyId, array $formIds)
    {
        return $this->lockChunks($formIds, function ($list) use ($companyId) {
            return 'SELECT fvf_main_form_id, assigned_users FROM form_via_form_main_forms WHERE company_id = ' . (int) $companyId
                . ' AND deleted_at = ' . $this->db->escape(DELETED_AT_DEFAULT_VAL)
                . ' AND fvf_main_form_id IN (' . $list . ') FOR UPDATE';
        });
    }

    private function lockNcForms($companyId, array $formIds)
    {
        return $this->lockChunks($formIds, function ($list) use ($companyId) {
            return 'SELECT fvf_main_form_id, module_id, fvf_nc_users FROM form_via_form_main_forms WHERE company_id = ' . (int) $companyId
                . ' AND deleted_at = ' . $this->db->escape(DELETED_AT_DEFAULT_VAL)
                . ' AND fvf_main_form_id IN (' . $list . ') FOR UPDATE';
        });
    }

    private function lockNcCandidateUsers($companyId, array $userIds)
    {
        return $this->lockChunks($userIds, function ($list) use ($companyId) {
            return 'SELECT user_id, user_modules FROM users WHERE company_id = ' . (int) $companyId
                . ' AND user_status = 0 AND deleted_at = ' . $this->db->escape(DELETED_AT_DEFAULT_VAL)
                . " AND firstname != '' AND user_role > 2 AND user_role != 4"
                . ' AND user_id IN (' . $list . ') FOR UPDATE';
        });
    }

    private function applyNcRows($companyId, $forms, $users)
    {
        $stats = $this->emptyStats();
        if (!is_array($forms) || !is_array($users) || count($forms) === 0) {
            $stats['ok'] = false;
            return $stats;
        }
        $stats['module_skipped'] = 0;
        foreach ($forms as $form) {
            $split = $this->splitUsersByModule($users, (int) $form->module_id);
            $stats['module_skipped'] += $split['outside'];
            $saved = $this->saveMergedRow('nc_users', $form, $split['inside'], 'fvf_nc_users', function ($row, $csv) use ($companyId) {
                return $this->updateBy('form_via_form_main_forms', array(
                    'fvf_main_form_id' => (int) $row->fvf_main_form_id,
                    'company_id' => (int) $companyId,
                ), array('fvf_nc_users' => $csv));
            }, $stats);
            if (!$saved) {
                $stats['ok'] = false;
                break;
            }
        }
        return $stats;
    }

    private function splitUsersByModule($users, $moduleId)
    {
        $inside = array();
        $outside = 0;
        foreach ($users as $user) {
            if ($this->csvHasId($user->user_modules, $moduleId)) {
                $inside[] = (int) $user->user_id;
                continue;
            }
            $outside++;
        }
        return array('inside' => $inside, 'outside' => $outside);
    }

    private function csvHasId($csv, $id)
    {
        $id = (int) $id;
        if ($id < 1) {
            return false;
        }
        foreach ($this->csvTokens($csv) as $token) {
            if ((int) $token === $id) {
                return true;
            }
        }
        return false;
    }

    private function moduleMatchSql(array $moduleIds)
    {
        $parts = array();
        foreach ($moduleIds as $moduleId) {
            $parts[] = 'FIND_IN_SET(' . (int) $moduleId . ", REPLACE(user_modules, ' ', ''))";
        }
        return implode(' OR ', $parts);
    }

    private function lockSections($companyId, array $sectionIds)
    {
        return $this->lockChunks($sectionIds, function ($list) use ($companyId) {
            return 'SELECT s.fvf_section_id, s.fvf_main_form_id, s.fvf_section_users'
                . ' FROM form_via_form_main_sections s'
                . ' INNER JOIN form_via_form_main_forms f ON f.fvf_main_form_id = s.fvf_main_form_id'
                . ' WHERE f.company_id = ' . (int) $companyId
                . ' AND s.deleted_at = ' . $this->db->escape(DELETED_AT_DEFAULT_VAL)
                . ' AND f.deleted_at = ' . $this->db->escape(DELETED_AT_DEFAULT_VAL)
                . ' AND s.fvf_section_id IN (' . $list . ') FOR UPDATE';
        });
    }

    private function lockChunks(array $ids, $sqlForList)
    {
        $rows = array();
        $ids = $this->sortedIds($ids);
        foreach (array_chunk($ids, 400) as $chunk) {
            $result = $this->runQuery($sqlForList(implode(',', $chunk)));
            if (!$result) {
                return false;
            }
            foreach ($result->result() as $row) {
                $rows[] = $row;
            }
        }
        return $rows;
    }

    private function ownedModuleIds($companyId, array $ids)
    {
        return $this->idsInChunks($ids, function ($chunk) use ($companyId) {
            $result = $this->db
                ->select('module_id')
                ->from('modules')
                ->where('company_id', $companyId)
                ->where('deleted_at', DELETED_AT_DEFAULT_VAL)
                ->where_in('module_id', $chunk)
                ->get();
            return $this->columnValues($result, 'module_id');
        });
    }

    private function ownedFormIds($companyId, array $ids)
    {
        return $this->idsInChunks($ids, function ($chunk) use ($companyId) {
            $result = $this->db
                ->select('fvf_main_form_id')
                ->from('form_via_form_main_forms')
                ->where('company_id', $companyId)
                ->where('deleted_at', DELETED_AT_DEFAULT_VAL)
                ->where_in('fvf_main_form_id', $chunk)
                ->get();
            return $this->columnValues($result, 'fvf_main_form_id');
        });
    }

    private function ownedSectionIds($companyId, array $ids)
    {
        return $this->idsInChunks($ids, function ($chunk) use ($companyId) {
            $result = $this->db
                ->select('s.fvf_section_id')
                ->from('form_via_form_main_sections s')
                ->join('form_via_form_main_forms f', 'f.fvf_main_form_id = s.fvf_main_form_id', 'inner')
                ->where('f.company_id', $companyId)
                ->where('s.deleted_at', DELETED_AT_DEFAULT_VAL)
                ->where('f.deleted_at', DELETED_AT_DEFAULT_VAL)
                ->where_in('s.fvf_section_id', $chunk)
                ->get();
            return $this->columnValues($result, 'fvf_section_id');
        });
    }

    private function idsInChunks(array $ids, $finder)
    {
        $found = array();
        foreach (array_chunk($ids, 400) as $chunk) {
            foreach ($finder($chunk) as $id) {
                $found[(int) $id] = true;
            }
        }
        $ordered = array();
        foreach ($ids as $id) {
            if (isset($found[$id])) {
                $ordered[] = $id;
            }
        }
        return $ordered;
    }

    private function columnValues($result, $column)
    {
        $values = array();
        if (!$result) {
            return $values;
        }
        foreach ($result->result() as $row) {
            $values[] = (int) $row->{$column};
        }
        return $values;
    }

    private function normalizeSelectSql($sql)
    {
        $failed = array('ok' => false, 'sql' => '', 'error' => '');
        if (!is_string($sql) || strpos($sql, "\0") !== false) {
            $failed['error'] = 'Enter one SELECT query.';
            return $failed;
        }
        $sql = trim($sql);
        if ($sql === '') {
            $failed['error'] = 'Enter one SELECT query.';
            return $failed;
        }
        if (strlen($sql) > self::MAX_SQL_LENGTH) {
            $failed['error'] = 'The query is too long. Shorten it and try again.';
            return $failed;
        }
        $sql = trim($this->stripSqlComments($sql));
        $sql = rtrim($sql, " \t\n\r;");
        if ($sql === '' || !preg_match('/^select\b/i', $sql)) {
            $failed['error'] = 'Only a SELECT query is allowed. UPDATE, DELETE, INSERT, and other statements cannot be run here.';
            return $failed;
        }
        $masked = $this->maskSqlStrings($sql);
        if (strpos($masked, ';') !== false) {
            $failed['error'] = 'Only one SELECT query is allowed. Remove any extra statements.';
            return $failed;
        }
        return array('ok' => true, 'sql' => $sql, 'error' => '');
    }

    private function blockedSqlWord($sql)
    {
        $masked = $this->maskSqlStrings($sql);
        $words = 'insert|update|delete|drop|alter|truncate|create|replace|grant|revoke|rename|call|execute|exec|into|outfile|dumpfile|load_file|load|lock|unlock|handler|prepare|deallocate|shutdown|kill|sleep|benchmark|set|analyze|analyse|optimize|repair|flush|reset|commit|rollback|savepoint|purge|change|install|uninstall|do';
        if (preg_match('/\b(' . $words . ')\b/i', $masked, $match)) {
            return strtoupper($match[1]);
        }
        if (preg_match('/\binformation_schema\b|\bperformance_schema\b|\bmysql\s*\./i', $masked)) {
            return 'SCHEMA';
        }
        return '';
    }

    private function idsFromResult($result)
    {
        $ids = array();
        $seen = array();
        $nonNumeric = 0;
        foreach ($result->result_array() as $row) {
            $parsed = $this->idsFromCell(reset($row));
            if (!$parsed['valid']) {
                $nonNumeric++;
                continue;
            }
            foreach ($parsed['ids'] as $id) {
                if (isset($seen[$id])) {
                    continue;
                }
                $seen[$id] = true;
                $ids[] = $id;
            }
        }
        if (count($ids) === 0) {
            $error = 'The query returned no rows.';
            if ($nonNumeric > 0) {
                $error = 'The query did not return numeric IDs. Put the ID in the first column, one ID per row.';
            }
            return array('ok' => false, 'error' => $error, 'ids' => array(), 'non_numeric' => $nonNumeric);
        }
        return array('ok' => true, 'error' => '', 'ids' => $ids, 'non_numeric' => $nonNumeric);
    }

    private function idsFromCell($value)
    {
        $value = trim((string) $value);
        if ($value === '') {
            return array('valid' => false, 'ids' => array());
        }
        $ids = array();
        foreach (explode(',', $value) as $part) {
            $part = trim($part);
            if (!preg_match('/^[0-9]+$/', $part)) {
                return array('valid' => false, 'ids' => array());
            }
            $id = (int) $part;
            if ($id < 1) {
                return array('valid' => false, 'ids' => array());
            }
            $ids[] = $id;
        }
        return array('valid' => true, 'ids' => $ids);
    }

    private function stripSqlComments($sql)
    {
        $length = strlen($sql);
        $out = '';
        $i = 0;
        while ($i < $length) {
            $chunk = $this->readSqlChunk($sql, $i);
            $out .= $chunk['text'];
            $i = $chunk['next'];
        }
        return $out;
    }

    private function readSqlChunk($sql, $i)
    {
        $ch = $sql[$i];
        $next = isset($sql[$i + 1]) ? $sql[$i + 1] : '';
        if ($ch === "'" || $ch === '"') {
            return $this->readQuoted($sql, $i, $ch);
        }
        if ($ch === '/' && $next === '*') {
            return $this->readBlockComment($sql, $i);
        }
        if ($this->isLineComment($sql, $i)) {
            return $this->readLineComment($sql, $i);
        }
        return array('text' => $ch, 'next' => $i + 1);
    }

    private function isLineComment($sql, $i)
    {
        if ($sql[$i] === '#') {
            return true;
        }
        if (substr($sql, $i, 2) !== '--') {
            return false;
        }
        $third = isset($sql[$i + 2]) ? $sql[$i + 2] : '';
        return $third === '' || ctype_space($third);
    }

    private function readQuoted($sql, $i, $quote)
    {
        $length = strlen($sql);
        $j = $i + 1;
        while ($j < $length) {
            if ($sql[$j] === $quote && isset($sql[$j + 1]) && $sql[$j + 1] === $quote) {
                $j += 2;
                continue;
            }
            if ($sql[$j] === '\\') {
                $j += 2;
                continue;
            }
            if ($sql[$j] === $quote) {
                $j++;
                break;
            }
            $j++;
        }
        return array('text' => substr($sql, $i, $j - $i), 'next' => $j);
    }

    private function readBlockComment($sql, $i)
    {
        $end = strpos($sql, '*/', $i + 2);
        $next = $end === false ? strlen($sql) : $end + 2;
        return array('text' => ' ', 'next' => $next);
    }

    private function readLineComment($sql, $i)
    {
        $rest = substr($sql, $i);
        $span = strcspn($rest, "\r\n");
        return array('text' => ' ', 'next' => $i + $span);
    }

    private function maskSqlStrings($sql)
    {
        $length = strlen($sql);
        $out = '';
        $i = 0;
        while ($i < $length) {
            $ch = $sql[$i];
            if ($ch !== "'" && $ch !== '"') {
                $out .= $ch;
                $i++;
                continue;
            }
            $chunk = $this->readQuoted($sql, $i, $ch);
            $out .= "''";
            $i = $chunk['next'];
        }
        return $out;
    }

    private function mainFormRows($companyId, array $moduleIds)
    {
        return $this->db
            ->select('f.fvf_main_form_id, f.fvf_main_form_name, f.module_id, m.module_name, m.module_image')
            ->from('form_via_form_main_forms f')
            ->join('modules m', 'm.module_id = f.module_id', 'inner')
            ->where('f.company_id', $companyId)
            ->where('m.company_id', $companyId)
            ->where('f.deleted_at', DELETED_AT_DEFAULT_VAL)
            ->where('m.deleted_at', DELETED_AT_DEFAULT_VAL)
            ->where('m.module_status', 0)
            ->where('f.is_secondary', 0)
            ->where('f.fvf_main_form_name !=', '')
            ->where('(f.linked_main_form IS NULL OR f.linked_main_form = 0)', null, false)
            ->where('(f.clone_reference_id IS NULL OR f.clone_reference_id = 0)', null, false)
            ->where_in('f.module_id', $moduleIds)
            ->order_by('m.module_name', 'ASC')
            ->order_by('f.fvf_main_form_name', 'ASC')
            ->order_by('f.fvf_main_form_id', 'ASC')
            ->get()
            ->result();
    }

    private function collectSecondaryForms(array &$groups, $companyId, array $moduleIds)
    {
        foreach ($this->secondaryFormRows($companyId, $moduleIds) as $row) {
            $this->addSecondaryRow($groups, $companyId, $row);
        }
    }

    private function secondaryFormRows($companyId, array $moduleIds)
    {
        return $this->db
            ->select('s.fvf_main_form_id AS secondary_id, s.fvf_main_form_name AS secondary_name, f.fvf_main_form_id AS main_form_id, f.fvf_main_form_name AS main_form_name, f.module_id, m.module_name, m.module_image', false)
            ->from('form_via_form_main_forms s')
            ->join('form_via_form_main_forms f', 'f.fvf_main_form_id = s.linked_main_form', 'inner')
            ->join('modules m', 'm.module_id = f.module_id', 'inner')
            ->where('s.company_id', $companyId)
            ->where('f.company_id', $companyId)
            ->where('m.company_id', $companyId)
            ->where('s.deleted_at', DELETED_AT_DEFAULT_VAL)
            ->where('f.deleted_at', DELETED_AT_DEFAULT_VAL)
            ->where('m.deleted_at', DELETED_AT_DEFAULT_VAL)
            ->where('m.module_status', 0)
            ->where('s.is_secondary', 1)
            ->where('s.fvf_main_form_name !=', '')
            ->where('f.is_secondary', 0)
            ->where('f.fvf_main_form_name !=', '')
            ->where('(f.linked_main_form IS NULL OR f.linked_main_form = 0)', null, false)
            ->where('(f.clone_reference_id IS NULL OR f.clone_reference_id = 0)', null, false)
            ->where_in('f.module_id', $moduleIds)
            ->order_by('m.module_name', 'ASC')
            ->order_by('f.fvf_main_form_name', 'ASC')
            ->order_by('f.fvf_main_form_id', 'ASC')
            ->order_by('s.form_sequence', 'ASC')
            ->order_by('s.fvf_main_form_id', 'ASC')
            ->get()
            ->result();
    }

    private function addSecondaryRow(array &$groups, $companyId, $row)
    {
        $mainId = (int) $row->main_form_id;
        if (!isset($groups[$mainId])) {
            $groups[$mainId] = $this->secondaryGroup($companyId, $row);
        }
        $groups[$mainId]['secondary'][] = array(
            'id' => (int) $row->secondary_id,
            'name' => (string) $row->secondary_name,
        );
    }

    private function secondaryGroup($companyId, $row)
    {
        return array(
            'id' => (int) $row->main_form_id,
            'name' => (string) $row->main_form_name,
            'module_id' => (int) $row->module_id,
            'module_name' => (string) $row->module_name,
            'module_image' => $this->moduleImageUrl($companyId, $row->module_image),
            'secondary' => array(),
        );
    }

    private function collectMainFormSections(array &$groups, $companyId, array $moduleIds)
    {
        foreach ($this->mainFormSectionRows($companyId, $moduleIds) as $row) {
            $this->addMainFormSection($groups, $companyId, $row);
        }
    }

    private function mainFormSectionRows($companyId, array $moduleIds)
    {
        return $this->db
            ->select('sec.fvf_section_id AS section_id, sec.fvf_section_name AS section_name, sec.parent_section_id, sec.is_sub_section, sec.universal_tag_id, f.enable_sub_section, f.fvf_main_form_id AS main_form_id, f.fvf_main_form_name AS main_form_name, f.module_id, m.module_name, m.module_image', false)
            ->from('form_via_form_main_sections sec')
            ->join('form_via_form_main_forms f', 'f.fvf_main_form_id = sec.fvf_main_form_id', 'inner')
            ->join('modules m', 'm.module_id = f.module_id', 'inner')
            ->where('f.company_id', $companyId)
            ->where('m.company_id', $companyId)
            ->where('sec.deleted_at', DELETED_AT_DEFAULT_VAL)
            ->where('f.deleted_at', DELETED_AT_DEFAULT_VAL)
            ->where('m.deleted_at', DELETED_AT_DEFAULT_VAL)
            ->where('m.module_status', 0)
            ->where('f.is_secondary', 0)
            ->where('f.fvf_main_form_name !=', '')
            ->where('sec.fvf_section_name !=', '')
            ->where('(f.linked_main_form IS NULL OR f.linked_main_form = 0)', null, false)
            ->where('(f.clone_reference_id IS NULL OR f.clone_reference_id = 0)', null, false)
            ->where_in('f.module_id', $moduleIds)
            ->order_by('m.module_name', 'ASC')
            ->order_by('f.fvf_main_form_name', 'ASC')
            ->order_by('f.fvf_main_form_id', 'ASC')
            ->order_by('sec.order_sequence', 'ASC')
            ->order_by('sec.fvf_section_id', 'ASC')
            ->get()
            ->result();
    }

    private function addMainFormSection(array &$groups, $companyId, $row)
    {
        $mainId = (int) $row->main_form_id;
        if (!isset($groups[$mainId])) {
            $groups[$mainId] = array(
                'id' => $mainId,
                'name' => (string) $row->main_form_name,
                'module_id' => (int) $row->module_id,
                'module_name' => (string) $row->module_name,
                'module_image' => $this->moduleImageUrl($companyId, $row->module_image),
                'enable_sub_section' => (int) $row->enable_sub_section === 1 ? 1 : 0,
                'sections' => array(),
                'rows' => array(),
            );
        }
        $groups[$mainId]['rows'][] = $row;
    }

    private function finishSectionGroups(array $groups)
    {
        $ready = array();
        foreach ($groups as $group) {
            $item = $this->finishSectionGroup($group);
            if (count($item['sections']) > 0) {
                $ready[] = $item;
            }
        }
        return $ready;
    }

    private function finishSectionGroup(array $group)
    {
        $nest = (int) $group['enable_sub_section'] === 1;
        $group['sections'] = $this->sectionTree($group['rows'], $nest);
        unset($group['rows']);
        return $group;
    }

    private function sectionTree(array $rows, $nest)
    {
        if ($nest) {
            return $this->nestedSections($rows);
        }
        return $this->flatSections($rows);
    }

    private function flatSections(array $rows)
    {
        $sections = array();
        foreach ($rows as $row) {
            if ($this->isSubSectionRow($row)) {
                continue;
            }
            $sections[] = $this->sectionNode($row, array());
        }
        return $sections;
    }

    private function nestedSections(array $rows)
    {
        $parents = array();
        $children = array();
        $order = array();
        foreach ($rows as $row) {
            $this->placeSectionRow($row, $parents, $children, $order);
        }
        return $this->orderedSectionNodes($parents, $children, $order);
    }

    private function placeSectionRow($row, array &$parents, array &$children, array &$order)
    {
        $id = (int) $row->section_id;
        if ($this->isSubSectionRow($row)) {
            $children[(int) $row->parent_section_id][] = $this->sectionNode($row, array());
            return;
        }
        $order[] = $id;
        $parents[$id] = $row;
    }

    private function orderedSectionNodes(array $parents, array $children, array $order)
    {
        $sections = array();
        foreach ($order as $id) {
            $subs = isset($children[$id]) ? $children[$id] : array();
            $sections[] = $this->sectionNode($parents[$id], $subs);
            unset($children[$id]);
        }
        foreach ($children as $subs) {
            foreach ($subs as $sub) {
                $sections[] = $sub;
            }
        }
        return $sections;
    }

    private function isSubSectionRow($row)
    {
        if (!empty($row->is_sub_section)) {
            return true;
        }
        return (int) $row->parent_section_id > 0;
    }

    private function sectionNode($row, array $children)
    {
        return array(
            'id' => (int) $row->section_id,
            'name' => (string) $row->section_name,
            'universal_tag' => trim((string) $row->universal_tag_id),
            'subsections' => $children,
        );
    }

    private function mainFormItem($companyId, $row)
    {
        return array(
            'id' => (int) $row->fvf_main_form_id,
            'name' => (string) $row->fvf_main_form_name,
            'module_id' => (int) $row->module_id,
            'module_name' => (string) $row->module_name,
            'module_image' => $this->moduleImageUrl($companyId, $row->module_image),
        );
    }

    private function moduleImageUrl($companyId, $image)
    {
        $file = $this->moduleImageFile($image);
        if ($file === '') {
            return '';
        }
        $candidates = array(
            IMAGES_UPLOAD_DISPLAY_PATH . (int) $companyId . '/module-images/' . $file,
            'uploads/module_image/' . $file,
            'assets/image_used/module_icons/' . $file,
        );
        foreach ($candidates as $relative) {
            if (is_file(FCPATH . $relative)) {
                return site_url($relative);
            }
        }
        return '';
    }

    private function moduleImageFile($image)
    {
        $image = trim((string) $image);
        if ($image === '') {
            return '';
        }
        $file = basename(str_replace('\\', '/', $image));
        if ($file === '' || $file === '.' || $file === '..') {
            return '';
        }
        return $file;
    }

    private function csvLimit($target)
    {
        if ($target === 'modules') {
            return self::MAX_MODULE_CSV_LENGTH;
        }
        return self::MAX_CSV_LENGTH;
    }

    private function allowLongRun()
    {
        if (function_exists('set_time_limit')) {
            set_time_limit(300);
        }
    }

    private function runQuery($sql)
    {
        $debug = $this->db->db_debug;
        $this->db->db_debug = false;
        $result = $this->db->query($sql);
        $this->db->db_debug = $debug;
        return $result;
    }

    private function updateBy($table, array $where, array $data)
    {
        $debug = $this->db->db_debug;
        $this->db->db_debug = false;
        $this->db->where($where);
        $updated = $this->db->update($table, $data);
        $this->db->db_debug = $debug;
        return $updated !== false;
    }

    private function databaseError()
    {
        $error = $this->db->error();
        $message = is_array($error) && isset($error['message']) ? trim((string) $error['message']) : '';
        $message = trim(preg_replace('/\s+/', ' ', $message));
        if ($message === '') {
            return 'The query could not be run. Check the SELECT syntax and try again.';
        }
        if (strlen($message) > 300) {
            $message = substr($message, 0, 300);
        }
        return 'The query could not be run. ' . $message;
    }

    private function sortedIds(array $ids)
    {
        $ids = array_map('intval', $ids);
        sort($ids, SORT_NUMERIC);
        return $ids;
    }

    private function csvTokens($value)
    {
        if ($value === null) {
            return array();
        }
        $value = trim((string) $value);
        if ($value === '') {
            return array();
        }
        $tokens = array();
        foreach (explode(',', $value) as $part) {
            $part = trim($part);
            if ($part !== '') {
                $tokens[] = $part;
            }
        }
        return $tokens;
    }

    private function emptyStats()
    {
        return array(
            'ok' => true,
            'records_updated' => 0,
            'links_added' => 0,
            'already_assigned' => 0,
            'open_access_limited' => 0,
            'too_long' => 0,
            'module_skipped' => 0,
        );
    }

    private function userLabel($user)
    {
        $name = trim($user->firstname . ' ' . $user->lastname);
        if ($name === '') {
            $name = 'User ' . (int) $user->user_id;
        }
        $name .= ' (' . (int) $user->user_id . ')';
        return $name . ' - ' . $this->roleLabel((int) $user->user_role);
    }

    private function roleLabel($role)
    {
        $labels = array(
            2 => 'Company Admin',
            3 => 'User',
            5 => 'Normal Admin',
            7 => 'IT Admin',
            8 => 'Machine Manager',
        );
        if (isset($labels[$role])) {
            return $labels[$role];
        }
        return 'Role ' . $role;
    }
}
